<?php

namespace App\Http\Controllers;

use App\Models\BuyGroup;
use App\Models\Category;
use App\Models\Order;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

/**
 * Modul Malik: Katalog lengkap, pencarian item barang, dan halaman detail grup beli.
 */
class CatalogController extends Controller
{
    public function catalog(Request $request, PricingService $pricing): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'kategori' => trim((string) $request->query('kategori', '')),
            'status' => trim((string) $request->query('status', 'all')),
            'min_price' => $request->filled('min_price') ? max(0, (int) $request->query('min_price')) : null,
            'max_price' => $request->filled('max_price') ? max(0, (int) $request->query('max_price')) : null,
            'sort' => in_array($request->query('sort'), ['closing_soon', 'newest', 'price_asc', 'price_desc'], true)
                ? $request->query('sort')
                : 'closing_soon',
        ];

        $query = BuyGroup::query()
            ->with(['product.category', 'discountTiers', 'activeOrders'])
            ->where('status', '!=', 'cancelled')
            ->whereHas('product', fn ($q) => $q->where('status', 'active'));

        if ($filters['q'] !== '') {
            $kw = $filters['q'];
            $query->whereHas('product', fn ($pq) => $pq->where('name', 'like', "%{$kw}%")->orWhere('description', 'like', "%{$kw}%"));
        }

        if ($filters['kategori'] !== '') {
            $cat = $filters['kategori'];
            $query->whereHas('product.category', function ($cq) use ($cat) {
                $cq->where('slug', $cat)->orWhereRaw('LOWER(name) = ?', [mb_strtolower($cat)]);
            });
        }

        if (in_array($filters['status'], ['active', 'scheduled', 'closed'], true)) {
            $query->where('status', $filters['status']);
        }

        $collection = $query->get()->map(function (BuyGroup $g) use ($pricing) {
            $g->computed_summary = $pricing->summarizeGroup($g);

            return $g;
        });

        if ($filters['min_price'] !== null) {
            $collection = $collection->filter(fn (BuyGroup $g) => $g->computed_summary['unit_price'] >= $filters['min_price']);
        }
        if ($filters['max_price'] !== null) {
            $collection = $collection->filter(fn (BuyGroup $g) => $g->computed_summary['unit_price'] <= $filters['max_price']);
        }

        $sorted = match ($filters['sort']) {
            'newest' => $collection->sortByDesc('created_at')->values(),
            'price_asc' => $collection->sortBy(fn (BuyGroup $g) => $g->computed_summary['unit_price'])->values(),
            'price_desc' => $collection->sortByDesc(fn (BuyGroup $g) => $g->computed_summary['unit_price'])->values(),
            default => $collection->sortBy(function (BuyGroup $g) {
                $rank = match ($g->status) {
                    'active' => 0,
                    'scheduled' => 1,
                    default => 2,
                };

                return sprintf('%d-%012d', $rank, $g->ends_at?->timestamp ?? 0);
            })->values(),
        };

        $perPage = 9;
        $page = max(1, (int) $request->query('page', 1));
        $groups = new LengthAwarePaginator(
            $sorted->forPage($page, $perPage)->values(),
            $sorted->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $categories = Category::query()->select('name', 'slug', 'icon')->orderBy('name')->get();

        $viewerOrderMap = $request->user()
            ? Order::query()->where('user_id', $request->user()->id)->get()->keyBy('buy_group_id')
            : [];

        return view('public.catalog', compact('groups', 'filters', 'categories', 'viewerOrderMap'));
    }

    public function showGroup(Request $request, BuyGroup $buyGroup, PricingService $pricing): View
    {
        $buyGroup->load(['product.category', 'discountTiers', 'activeOrders']);

        $product = $buyGroup->product;
        if (! $product) {
            abort(404);
        }

        $viewerOrder = null;
        if ($user = $request->user()) {
            $viewerOrder = Order::query()
                ->where('buy_group_id', $buyGroup->id)
                ->where('user_id', $user->id)
                ->first();
        }

        $defaultQty = ($viewerOrder && $viewerOrder->status === 'joined')
            ? (int) $viewerOrder->quantity
            : (int) old('quantity', 1);

        $summary = $pricing->summarizeGroup($buyGroup, $viewerOrder, max(1, $defaultQty));

        $tiersJson = $buyGroup->discountTiers->map(fn ($t) => [
            'min' => (int) $t->min_threshold,
            'percent' => (int) $t->discount_percent,
        ])->values();

        $isAdmin = (bool) $request->user()?->isAdmin();

        return view('public.group-detail', compact(
            'buyGroup',
            'product',
            'viewerOrder',
            'defaultQty',
            'summary',
            'tiersJson',
            'isAdmin'
        ));
    }
}
