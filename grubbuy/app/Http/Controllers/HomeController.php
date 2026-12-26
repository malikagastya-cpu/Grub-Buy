<?php

namespace App\Http\Controllers;

use App\Models\BuyGroup;
use App\Models\Category;
use App\Models\Order;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request, PricingService $pricing): View
    {
        $activeTab = in_array($request->query('tab'), ['active', 'scheduled', 'closed'], true)
            ? $request->query('tab')
            : 'active';

        $selectedCategory = trim((string) $request->query('kategori', ''));

        $categories = Category::query()
            ->select('name', 'slug', 'icon')
            ->orderBy('name')
            ->get();

        $groupsQuery = BuyGroup::query()
            ->with(['product.category', 'discountTiers', 'activeOrders'])
            ->whereHas('product', fn ($q) => $q->where('status', 'active'));

        if ($selectedCategory !== '') {
            $groupsQuery->whereHas('product.category', function ($q) use ($selectedCategory) {
                $q->where('slug', $selectedCategory)
                    ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($selectedCategory)]);
            });
        }

        if ($activeTab === 'scheduled') {
            $groupsQuery->where('status', 'scheduled')->orderBy('starts_at');
        } elseif ($activeTab === 'closed') {
            $groupsQuery->where('status', 'closed')->orderByDesc('closed_at');
        } else {
            $groupsQuery->where('status', 'active')->orderBy('ends_at');
        }

        $mainGroups = $groupsQuery->limit(6)->get();

        $displayedIds = $mainGroups->pluck('id')->all();
        $nearlyNextTierGroups = BuyGroup::query()
            ->with(['product.category', 'discountTiers', 'activeOrders'])
            ->where('status', 'active')
            ->whereNotIn('id', $displayedIds)
            ->whereHas('product', fn ($q) => $q->where('status', 'active'))
            ->get()
            ->filter(function (BuyGroup $g) use ($pricing) {
                $sum = $pricing->summarizeGroup($g);

                return $sum['next_tier'] !== null
                    && ! $sum['next_tier_unreachable']
                    && $sum['needed_for_next'] > 0
                    && $sum['needed_for_next'] <= 5;
            })
            ->take(3)
            ->values();

        $viewerOrderMap = $request->user()
            ? Order::query()->where('user_id', $request->user()->id)->get()->keyBy('buy_group_id')
            : [];

        $tabCounts = [
            'active' => BuyGroup::query()
                ->where('status', 'active')
                ->whereHas('product', fn ($q) => $q->where('status', 'active'))
                ->count(),
            'scheduled' => BuyGroup::query()
                ->where('status', 'scheduled')
                ->whereHas('product', fn ($q) => $q->where('status', 'active'))
                ->count(),
            'closed' => BuyGroup::query()
                ->where('status', 'closed')
                ->count(),
        ];

        return view('public.home', compact(
            'activeTab',
            'selectedCategory',
            'categories',
            'mainGroups',
            'nearlyNextTierGroups',
            'viewerOrderMap',
            'tabCounts'
        ));
    }
}
