<?php

namespace Database\Seeders;

use App\Models\BuyGroup;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderEvent;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Jangan pernah membuat akun demonstrasi di lingkungan produksi
        if (app()->isProduction()) {
            return;
        }

        $now = Carbon::now('Asia/Jakarta');

        // 1. Akun Admin Pengelola Toko & 6 Akun Pembeli (2 Peran Saja)
        $admin = User::query()->create([
            'name' => 'Admin GroupBuy (Percik)',
            'email' => 'admin@groupbuy.test',
            'password' => 'password',
            'role' => 'admin',
            'status' => 'active',
            'phone' => '081210001000',
            'address' => 'Gudang & Operasional GroupBuy, Jakarta Pusat',
        ]);

        $buyers = collect([
            ['name' => 'Yusuf Satyanegara', 'email' => 'pembeli1@groupbuy.test', 'phone' => '081330003001', 'address' => 'Jl. Cempaka Putih Tengah No. 12, Jakarta Pusat'],
            ['name' => 'Andi Saputra', 'email' => 'pembeli2@groupbuy.test', 'phone' => '081330003002', 'address' => 'Jl. Tebet Timur Dalam No. 21, Jakarta Selatan'],
            ['name' => 'Siti Aulia', 'email' => 'pembeli3@groupbuy.test', 'phone' => '081330003003', 'address' => 'Jl. Buah Batu No. 84, Bandung'],
            ['name' => 'Budi Hartono', 'email' => 'pembeli4@groupbuy.test', 'phone' => '081330003004', 'address' => 'Jl. Diponegoro No. 33, Surabaya'],
            ['name' => 'Rina Putri', 'email' => 'pembeli5@groupbuy.test', 'phone' => '081330003005', 'address' => 'Jl. Pemuda No. 19, Semarang'],
            ['name' => 'Dedi Kurniawan', 'email' => 'pembeli6@groupbuy.test', 'phone' => '081330003006', 'address' => 'Jl. Veteran No. 7, Malang'],
        ])->map(fn (array $b) => User::query()->create(array_merge($b, [
            'password' => 'password',
            'role' => 'user',
            'status' => 'active',
        ])));

        // 2. 6 Kategori Produk Global (Toko Tunggal Dikelola Admin)
        $catTas = Category::query()->create(['name' => 'Tas & Pakaian', 'slug' => 'tas-pakaian', 'icon' => 'shirt', 'description' => 'Tas ransel, jaket, dan payung harian']);
        $catBekal = Category::query()->create(['name' => 'Rumah & Bekal', 'slug' => 'rumah-bekal', 'icon' => 'box', 'description' => 'Botol minum dan wadah bekal makan']);
        $catTulis = Category::query()->create(['name' => 'Alat Tulis', 'slug' => 'alat-tulis', 'icon' => 'book', 'description' => 'Buku catatan dan perlengkapan kuliah']);
        $catKopi = Category::query()->create(['name' => 'Makanan & Minuman', 'slug' => 'makanan-minuman', 'icon' => 'coffee', 'description' => 'Kopi kemasan dan minuman praktis']);
        $catElektronik = Category::query()->create(['name' => 'Elektronik', 'slug' => 'elektronik', 'icon' => 'laptop', 'description' => 'Audio, lampu belajar, dan pengisi daya']);
        $catKomputer = Category::query()->create(['name' => 'Aksesori Komputer', 'slug' => 'aksesori-komputer', 'icon' => 'grid', 'description' => 'Keyboard, mouse, stand laptop, dan hub']);

        // 3. 14 Produk Bergambar PNG (Nano Banana)
        $pRansel = Product::query()->create([
            'category_id' => $catTas->id,
            'name' => 'Ransel Kampus 20 L',
            'slug' => 'ransel-kampus-20-l',
            'image_path' => 'images/products/ransel-kampus.png',
            'description' => 'Ransel harian kapasitas 20 liter tahan cipratan air dengan kompartemen laptop 15,6 inci berlapis busa.',
            'price' => 100000,
            'physical_stock' => 60,
            'reserved_stock' => 0,
            'status' => 'active',
        ]);

        $pHeadphone = Product::query()->create([
            'category_id' => $catElektronik->id,
            'name' => 'Headphone Wireless Peredam Bising',
            'slug' => 'headphone-wireless-anc',
            'image_path' => 'images/products/headphone-anc.png',
            'description' => 'Headphone nirkabel Bluetooth 5.3 dengan peredam bising aktif, baterai tahan 35 jam, dan bantalan telinga lembut.',
            'price' => 250000,
            'physical_stock' => 45,
            'reserved_stock' => 0,
            'status' => 'active',
        ]);

        $pBotol = Product::query()->create([
            'category_id' => $catBekal->id,
            'name' => 'Botol Minum Termal 1 L BPA Free',
            'slug' => 'botol-minum-termal-1l',
            'image_path' => 'images/products/botol-termal.png',
            'description' => 'Botol stainless steel dinding ganda menjaga suhu dingin 24 jam dan hangat 12 jam tanpa embun luar.',
            'price' => 60000,
            'physical_stock' => 90,
            'reserved_stock' => 0,
            'status' => 'active',
        ]);

        $pKeyboard = Product::query()->create([
            'category_id' => $catKomputer->id,
            'name' => 'Keyboard Mekanik Ringkas 75%',
            'slug' => 'keyboard-mekanik-75',
            'image_path' => 'images/products/keyboard-mekanik.png',
            'description' => 'Keyboard mekanik tata letak 75% dengan switch taktil senyap, koneksi kabel USB-C lepas pasang.',
            'price' => 420000,
            'physical_stock' => 35,
            'reserved_stock' => 0,
            'status' => 'active',
        ]);

        $pLampu = Product::query()->create([
            'category_id' => $catElektronik->id,
            'name' => 'Lampu Belajar LED Lipat 3 Warna',
            'slug' => 'lampu-belajar-led-lipat',
            'image_path' => 'images/products/lampu-meja.png',
            'description' => 'Lampu meja belajar hemat daya dengan tiga suhu warna cahaya yang nyaman bagi mata saat membaca malam.',
            'price' => 120000,
            'physical_stock' => 50,
            'reserved_stock' => 0,
            'status' => 'active',
        ]);

        $pBuku = Product::query()->create([
            'category_id' => $catTulis->id,
            'name' => 'Paket 3 Buku Catatan Dotted A5',
            'slug' => 'paket-buku-catatan-dotted-A5',
            'image_path' => 'images/products/buku-catatan.png',
            'description' => 'Tiga buku catatan sampul tebal kertas 100 gsm titik halus anti tembus tinta untuk catatan kuliah.',
            'price' => 75000,
            'physical_stock' => 20, // dengan cadangan 12 -> tersedia 8 (stok menipis <= 10!)
            'reserved_stock' => 0,
            'status' => 'active',
        ]);

        $pKotakBekal = Product::query()->create([
            'category_id' => $catBekal->id,
            'name' => 'Kotak Bekal Stainless Sekat 3',
            'slug' => 'kotak-bekal-stainless-sekat-3',
            'image_path' => 'images/products/kotak-bekal.png',
            'description' => 'Kotak makan siang anti tumpah dengan tiga sekat stainless 304 dan pengunci rapat empat sisi.',
            'price' => 85000,
            'physical_stock' => 40,
            'reserved_stock' => 0,
            'status' => 'active',
        ]);

        $pStand = Product::query()->create([
            'category_id' => $catKomputer->id,
            'name' => 'Stand Laptop Aluminium Lipat',
            'slug' => 'stand-laptop-aluminium-lipat',
            'image_path' => 'images/products/stand-laptop.png',
            'description' => 'Penyangga laptop aluminium kokoh dengan 6 tingkat kemiringan ergonomis dan sirkulasi udara terbuka.',
            'price' => 150000,
            'physical_stock' => 26, // dengan cadangan 18 -> tersedia 8 (stok menipis!)
            'reserved_stock' => 0,
            'status' => 'active',
        ]);

        $pJaket = Product::query()->create([
            'category_id' => $catTas->id,
            'name' => 'Jaket Windbreaker Kampus Anti Angin',
            'slug' => 'jaket-windbreaker-kampus',
            'image_path' => 'images/products/jaket-parasut.png',
            'description' => 'Jaket ringan tahan angin dengan saku beritsleting dan tudung lipat praktis untuk perjalanan harian.',
            'price' => 180000,
            'physical_stock' => 40,
            'reserved_stock' => 0,
            'status' => 'active',
        ]);

        $pPowerbank = Product::query()->create([
            'category_id' => $catElektronik->id,
            'name' => 'Powerbank Fast Charge 20.000 mAh',
            'slug' => 'powerbank-fast-charge-20000',
            'image_path' => 'images/products/powerbank-20k.png',
            'description' => 'Pengisi daya portabel 22,5W dengan layar persentase digital serta dua port USB-C dan USB-A.',
            'price' => 220000,
            'physical_stock' => 32,
            'reserved_stock' => 0,
            'status' => 'active',
        ]);

        $pMouse = Product::query()->create([
            'category_id' => $catKomputer->id,
            'name' => 'Mouse Wireless Ergonomis Silent',
            'slug' => 'mouse-wireless-ergonomis-silent',
            'image_path' => 'images/products/mouse-ergonomis.png',
            'description' => 'Mouse nirkabel klik senyap 90% lebih hening untuk perpustakaan dan ruang kerja bersama.',
            'price' => 90000,
            'physical_stock' => 38,
            'reserved_stock' => 0,
            'status' => 'active',
        ]);

        $pUsbHub = Product::query()->create([
            'category_id' => $catKomputer->id,
            'name' => 'USB-C Hub Multiport 7-in-1',
            'slug' => 'usb-c-hub-7in1',
            'image_path' => 'images/products/usb-hub.png',
            'description' => 'Adaptor USB-C bodi aluminium dilengkapi HDMI 4K, pembaca kartu SD, PD 100W, dan 3 port USB 3.0.',
            'price' => 200000,
            'physical_stock' => 30,
            'reserved_stock' => 0,
            'status' => 'active',
        ]);

        $pKopi = Product::query()->create([
            'category_id' => $catKopi->id,
            'name' => 'Kopi Arabika Gayo Giling Medium 500 g',
            'slug' => 'kopi-arabika-gayo-500g',
            'image_path' => 'images/products/kopi-arabika.png',
            'description' => 'Kopi arabika Aceh Gayo sangrai medium dengan katup satu arah menjaga kesegaran aroma.',
            'price' => 110000,
            'physical_stock' => 44,
            'reserved_stock' => 0,
            'status' => 'active',
        ]);

        $pPayung = Product::query()->create([
            'category_id' => $catTas->id,
            'name' => 'Payung Lipat Otomatis Anti UV',
            'slug' => 'payung-lipat-otomatis-uv',
            'image_path' => 'images/products/payung-lipat.png',
            'description' => 'Payung lipat buka-tutup satu tombol dengan rangka 8 rusuk tahan angin dan lapisan pelindung UV.',
            'price' => 70000,
            'physical_stock' => 48,
            'reserved_stock' => 0,
            'status' => 'active',
        ]);

        $addDefaultTiers = function (BuyGroup $group): void {
            foreach ([
                ['min_threshold' => 5, 'discount_percent' => 5],
                ['min_threshold' => 10, 'discount_percent' => 10],
                ['min_threshold' => 20, 'discount_percent' => 20],
            ] as $t) {
                if ($t['min_threshold'] <= $group->quota) {
                    $group->discountTiers()->create($t);
                }
            }
        };

        // 4. GRUP AKTIF (8 Grup dengan skenario bisnis lengkap)
        // G1: Ransel Kampus 20 L — Rp100.000, 16 dari 20 unit (80%, diskon 10%, Rp90.000, kurang 4 unit ke 20%)
        $gRansel = BuyGroup::query()->create([
            'product_id' => $pRansel->id,
            'base_price' => 100000,
            'discount_basis' => 'unit',
            'quota' => 20,
            'starts_at' => $now->copy()->subDays(2),
            'ends_at' => $now->copy()->addHours(10),
            'status' => 'active',
        ]);
        $addDefaultTiers($gRansel);
        foreach ([[1, 4], [2, 4], [3, 4], [4, 4]] as [$bIdx, $qty]) {
            $this->seedActiveOrder($gRansel, $buyers[$bIdx], $qty, $now->copy()->subHours(12 - $bIdx));
        }

        // G2: Headphone Wireless — Rp250.000, 8 dari 15 unit (53,3%, diskon 5%, Rp237.500)
        $gHeadphone = BuyGroup::query()->create([
            'product_id' => $pHeadphone->id,
            'base_price' => 250000,
            'discount_basis' => 'unit',
            'quota' => 15,
            'starts_at' => $now->copy()->subDays(1),
            'ends_at' => $now->copy()->addDays(2)->addHours(4),
            'status' => 'active',
        ]);
        $addDefaultTiers($gHeadphone);
        foreach ([[0, 2], [2, 3], [5, 3]] as [$bIdx, $qty]) {
            $this->seedActiveOrder($gHeadphone, $buyers[$bIdx], $qty, $now->copy()->subHours(8));
        }

        // G3: Botol Minum Termal 1 L — Rp60.000, 16 dari 30 unit (53,3%, diskon 10%, Rp54.000, kurang 4 unit ke 20%)
        $gBotol = BuyGroup::query()->create([
            'product_id' => $pBotol->id,
            'base_price' => 60000,
            'discount_basis' => 'unit',
            'quota' => 30,
            'starts_at' => $now->copy()->subDays(2),
            'ends_at' => $now->copy()->addDays(3)->addHours(2),
            'status' => 'active',
        ]);
        $addDefaultTiers($gBotol);
        foreach ([[1, 5], [2, 5], [3, 6]] as [$bIdx, $qty]) {
            $this->seedActiveOrder($gBotol, $buyers[$bIdx], $qty, $now->copy()->subHours(15));
        }

        // G4: Keyboard Mekanik 75% — Mode PESERTA UNIK (4 peserta unik -> kurang 1 peserta ke diskon 5%)
        $gKeyboard = BuyGroup::query()->create([
            'product_id' => $pKeyboard->id,
            'base_price' => 420000,
            'discount_basis' => 'participant',
            'quota' => 20,
            'starts_at' => $now->copy()->subDay(),
            'ends_at' => $now->copy()->addDays(2),
            'status' => 'active',
        ]);
        $gKeyboard->discountTiers()->createMany([
            ['min_threshold' => 5, 'discount_percent' => 5],
            ['min_threshold' => 10, 'discount_percent' => 12],
        ]);
        foreach ([[1, 2], [2, 2], [3, 2], [4, 1]] as [$bIdx, $qty]) {
            $this->seedActiveOrder($gKeyboard, $buyers[$bIdx], $qty, $now->copy()->subHours(6));
        }

        // G5: Lampu Belajar LED — 9 dari 20 unit (kurang 1 unit ke diskon 10%)
        $gLampu = BuyGroup::query()->create([
            'product_id' => $pLampu->id,
            'base_price' => 120000,
            'discount_basis' => 'unit',
            'quota' => 20,
            'starts_at' => $now->copy()->subDays(2),
            'ends_at' => $now->copy()->addDay()->addHours(6),
            'status' => 'active',
        ]);
        $addDefaultTiers($gLampu);
        foreach ([[0, 3], [4, 3], [5, 3]] as [$bIdx, $qty]) {
            $this->seedActiveOrder($gLampu, $buyers[$bIdx], $qty, $now->copy()->subHours(9));
        }

        // G6: Buku Catatan Dotted A5 — KUOTA PENUH (12 dari 12 unit)
        $gBuku = BuyGroup::query()->create([
            'product_id' => $pBuku->id,
            'base_price' => 75000,
            'discount_basis' => 'unit',
            'quota' => 12,
            'starts_at' => $now->copy()->subDays(2),
            'ends_at' => $now->copy()->addHours(18),
            'status' => 'active',
        ]);
        $addDefaultTiers($gBuku);
        foreach ([[1, 4], [2, 4], [3, 4]] as [$bIdx, $qty]) {
            $this->seedActiveOrder($gBuku, $buyers[$bIdx], $qty, $now->copy()->subHours(5));
        }

        // G7 & G8: Hampir Mencapai Diskon Berikutnya
        $gKotak = BuyGroup::query()->create([
            'product_id' => $pKotakBekal->id,
            'base_price' => 85000,
            'discount_basis' => 'unit',
            'quota' => 20,
            'starts_at' => $now->copy()->subDay(),
            'ends_at' => $now->copy()->addDays(4),
            'status' => 'active',
        ]);
        $addDefaultTiers($gKotak);
        $this->seedActiveOrder($gKotak, $buyers[1], 4, $now->copy()->subHours(4));

        $gStand = BuyGroup::query()->create([
            'product_id' => $pStand->id,
            'base_price' => 150000,
            'discount_basis' => 'unit',
            'quota' => 20,
            'starts_at' => $now->copy()->subDay(),
            'ends_at' => $now->copy()->addDays(3),
            'status' => 'active',
        ]);
        $addDefaultTiers($gStand);
        foreach ([[2, 6], [3, 6], [4, 6]] as [$bIdx, $qty]) {
            $this->seedActiveOrder($gStand, $buyers[$bIdx], $qty, $now->copy()->subHours(7));
        }

        // 5. GRUP SEGERA DIBUKA / TERJADWAL (2 Grup — dapat diuji fitur Ubah Aturan sebelum ada pesanan)
        $gJaket = BuyGroup::query()->create([
            'product_id' => $pJaket->id,
            'base_price' => 180000,
            'discount_basis' => 'unit',
            'quota' => 25,
            'starts_at' => $now->copy()->addDay()->setTime(9, 0),
            'ends_at' => $now->copy()->addDays(5)->setTime(21, 0),
            'status' => 'scheduled',
        ]);
        $addDefaultTiers($gJaket);

        $gPowerbank = BuyGroup::query()->create([
            'product_id' => $pPowerbank->id,
            'base_price' => 220000,
            'discount_basis' => 'unit',
            'quota' => 20,
            'starts_at' => $now->copy()->addDays(2)->setTime(10, 0),
            'ends_at' => $now->copy()->addDays(6)->setTime(20, 0),
            'status' => 'scheduled',
        ]);
        $addDefaultTiers($gPowerbank);

        // 6. GRUP SELESAI DENGAN PESANAN SIAP BAYAR, BUKTI MENUNGGU VERIFIKASI ADMIN, SIAP KIRIM, DIKIRIM, & SELESAI
        $proofFilename = 'payment-proofs/demo-bukti-simulasi.png';
        $this->writeSampleProofPng($proofFilename);

        // Closed 1 (ditutup 3 jam lalu): Mouse Wireless Rp90.000, 12 unit => diskon 10% => Rp81.000/unit
        $gMouseClosed = BuyGroup::query()->create([
            'product_id' => $pMouse->id,
            'base_price' => 90000,
            'discount_basis' => 'unit',
            'quota' => 20,
            'starts_at' => $now->copy()->subDays(3),
            'ends_at' => $now->copy()->subHours(3),
            'status' => 'closed',
            'closed_at' => $now->copy()->subHours(3),
            'final_participants_count' => 3,
            'final_units_count' => 12,
            'final_discount_percent' => 10,
            'final_unit_price' => 81000,
        ]);
        $addDefaultTiers($gMouseClosed);

        // Pesanan pembeli1 siap dibayar (awaiting_payment)
        $ordToPay = Order::query()->create([
            'order_number' => 'GB-' . $now->format('Ymd') . '-PAY01',
            'buy_group_id' => $gMouseClosed->id,
            'user_id' => $buyers[0]->id,
            'product_name_snapshot' => $pMouse->name,
            'base_unit_price' => 90000,
            'final_discount_percent' => 10,
            'final_unit_price' => 81000,
            'quantity' => 2,
            'total_amount' => 162000,
            'recipient_name' => $buyers[0]->name,
            'recipient_phone' => $buyers[0]->phone,
            'shipping_address' => $buyers[0]->address,
            'status' => 'awaiting_payment',
            'payment_due_at' => $now->copy()->addHours(21),
            'created_at' => $now->copy()->subDays(2),
        ]);
        OrderEvent::query()->create([
            'order_id' => $ordToPay->id,
            'actor_type' => 'system',
            'event_type' => 'group_closed',
            'from_status' => 'joined',
            'to_status' => 'awaiting_payment',
            'description' => 'Grup ditutup dengan diskon 10% (Rp81.000/unit). Menunggu unggah bukti pembayaran.',
            'created_at' => $now->copy()->subHours(3),
        ]);

        // Pesanan pembeli2 dengan BUKTI PEMBAYARAN MENUNGGU PEMERIKSAAN ADMIN (payment_review)
        $ordReview = Order::query()->create([
            'order_number' => 'GB-' . $now->format('Ymd') . '-REV02',
            'buy_group_id' => $gMouseClosed->id,
            'user_id' => $buyers[1]->id,
            'product_name_snapshot' => $pMouse->name,
            'base_unit_price' => 90000,
            'final_discount_percent' => 10,
            'final_unit_price' => 81000,
            'quantity' => 4,
            'total_amount' => 324000,
            'recipient_name' => $buyers[1]->name,
            'recipient_phone' => $buyers[1]->phone,
            'shipping_address' => $buyers[1]->address,
            'status' => 'payment_review',
            'payment_due_at' => $now->copy()->addHours(21),
            'created_at' => $now->copy()->subDays(2),
        ]);
        Payment::query()->create([
            'order_id' => $ordReview->id,
            'attempt_number' => 1,
            'submitted_amount' => 324000,
            'sender_note' => 'Transfer Simulasi a.n. Andi Saputra',
            'proof_path' => $proofFilename,
            'status' => 'pending',
            'created_at' => $now->copy()->subHour(),
        ]);
        OrderEvent::query()->create([
            'order_id' => $ordReview->id,
            'actor_id' => $buyers[1]->id,
            'actor_type' => 'buyer',
            'event_type' => 'proof_uploaded',
            'from_status' => 'awaiting_payment',
            'to_status' => 'payment_review',
            'description' => 'Mengunggah bukti pembayaran percobaan ke-1 sebesar Rp324.000.',
            'created_at' => $now->copy()->subHour(),
        ]);

        // Pesanan pembeli3 sudah LUNAS HARI INI dan menunggu dikirim oleh Admin
        $ordPaidToday = Order::query()->create([
            'order_number' => 'GB-' . $now->format('Ymd') . '-LNS03',
            'buy_group_id' => $gMouseClosed->id,
            'user_id' => $buyers[2]->id,
            'product_name_snapshot' => $pMouse->name,
            'base_unit_price' => 90000,
            'final_discount_percent' => 10,
            'final_unit_price' => 81000,
            'quantity' => 6,
            'total_amount' => 486000,
            'recipient_name' => $buyers[2]->name,
            'recipient_phone' => $buyers[2]->phone,
            'shipping_address' => $buyers[2]->address,
            'status' => 'paid',
            'stock_deducted' => true,
            'payment_due_at' => $now->copy()->addHours(21),
            'paid_at' => $now->copy()->subMinutes(45),
            'created_at' => $now->copy()->subDays(2),
        ]);
        Payment::query()->create([
            'order_id' => $ordPaidToday->id,
            'attempt_number' => 1,
            'submitted_amount' => 486000,
            'sender_note' => 'Transfer a.n. Siti Aulia',
            'proof_path' => $proofFilename,
            'status' => 'approved',
            'reviewed_by' => $admin->id,
            'reviewed_at' => $now->copy()->subMinutes(45),
        ]);

        // Closed 2 (kemarin — Kopi Arabika Gayo Rp110.000, 20 unit => diskon 20% => Rp88.000)
        $gKopiClosed = BuyGroup::query()->create([
            'product_id' => $pKopi->id,
            'base_price' => 110000,
            'discount_basis' => 'unit',
            'quota' => 20,
            'starts_at' => $now->copy()->subDays(5),
            'ends_at' => $now->copy()->subDay()->subHours(5),
            'status' => 'closed',
            'closed_at' => $now->copy()->subDay()->subHours(5),
            'final_participants_count' => 3,
            'final_units_count' => 20,
            'final_discount_percent' => 20,
            'final_unit_price' => 88000,
        ]);
        $addDefaultTiers($gKopiClosed);

        // Pesanan LUNAS siap dikirim oleh Admin
        Order::query()->create([
            'order_number' => 'GB-' . $now->copy()->subDay()->format('Ymd') . '-BKL01',
            'buy_group_id' => $gKopiClosed->id,
            'user_id' => $buyers[3]->id,
            'product_name_snapshot' => $pKopi->name,
            'base_unit_price' => 110000,
            'final_discount_percent' => 20,
            'final_unit_price' => 88000,
            'quantity' => 5,
            'total_amount' => 440000,
            'recipient_name' => $buyers[3]->name,
            'recipient_phone' => $buyers[3]->phone,
            'shipping_address' => $buyers[3]->address,
            'status' => 'paid',
            'stock_deducted' => true,
            'paid_at' => $now->copy()->subDay()->subHours(2),
            'created_at' => $now->copy()->subDays(4),
        ]);

        // Pesanan DIKIRIM untuk pembeli1 (siap diuji konfirmasi diterima oleh pembeli)
        Order::query()->create([
            'order_number' => 'GB-' . $now->copy()->subDay()->format('Ymd') . '-BKL02',
            'buy_group_id' => $gKopiClosed->id,
            'user_id' => $buyers[0]->id,
            'product_name_snapshot' => $pKopi->name,
            'base_unit_price' => 110000,
            'final_discount_percent' => 20,
            'final_unit_price' => 88000,
            'quantity' => 5,
            'total_amount' => 440000,
            'recipient_name' => $buyers[0]->name,
            'recipient_phone' => $buyers[0]->phone,
            'shipping_address' => $buyers[0]->address,
            'status' => 'shipped',
            'stock_deducted' => true,
            'paid_at' => $now->copy()->subDay()->subHours(3),
            'courier_name' => 'JNE Reguler',
            'tracking_number' => 'JNE9023481120',
            'shipped_at' => $now->copy()->subHours(16),
            'created_at' => $now->copy()->subDays(4),
        ]);

        // Closed 3 (3 hari lalu — Payung Lipat Rp70.000, 10 unit => diskon 10% => Rp63.000)
        $gPayungClosed = BuyGroup::query()->create([
            'product_id' => $pPayung->id,
            'base_price' => 70000,
            'discount_basis' => 'unit',
            'quota' => 20,
            'starts_at' => $now->copy()->subDays(7),
            'ends_at' => $now->copy()->subDays(3)->subHours(6),
            'status' => 'closed',
            'closed_at' => $now->copy()->subDays(3)->subHours(6),
            'final_participants_count' => 2,
            'final_units_count' => 10,
            'final_discount_percent' => 10,
            'final_unit_price' => 63000,
        ]);
        $addDefaultTiers($gPayungClosed);

        Order::query()->create([
            'order_number' => 'GB-' . $now->copy()->subDays(3)->format('Ymd') . '-DONE1',
            'buy_group_id' => $gPayungClosed->id,
            'user_id' => $buyers[4]->id,
            'product_name_snapshot' => $pPayung->name,
            'base_unit_price' => 70000,
            'final_discount_percent' => 10,
            'final_unit_price' => 63000,
            'quantity' => 10,
            'total_amount' => 630000,
            'recipient_name' => $buyers[4]->name,
            'recipient_phone' => $buyers[4]->phone,
            'shipping_address' => $buyers[4]->address,
            'status' => 'completed',
            'stock_deducted' => true,
            'paid_at' => $now->copy()->subDays(3)->subHours(2),
            'courier_name' => 'SiCepat REG',
            'tracking_number' => 'SCP0049182231',
            'shipped_at' => $now->copy()->subDays(2),
            'completed_at' => $now->copy()->subDay(),
            'created_at' => $now->copy()->subDays(6),
        ]);

        // Closed 4 (2 hari lalu — USB-C Hub Rp200.000, 10 unit => diskon 10% => Rp180.000)
        $gUsbClosed = BuyGroup::query()->create([
            'product_id' => $pUsbHub->id,
            'base_price' => 200000,
            'discount_basis' => 'unit',
            'quota' => 20,
            'starts_at' => $now->copy()->subDays(6),
            'ends_at' => $now->copy()->subDays(2)->subHours(5),
            'status' => 'closed',
            'closed_at' => $now->copy()->subDays(2)->subHours(5),
            'final_participants_count' => 2,
            'final_units_count' => 10,
            'final_discount_percent' => 10,
            'final_unit_price' => 180000,
        ]);
        $addDefaultTiers($gUsbClosed);

        Order::query()->create([
            'order_number' => 'GB-' . $now->copy()->subDays(2)->format('Ymd') . '-TCZ01',
            'buy_group_id' => $gUsbClosed->id,
            'user_id' => $buyers[5]->id,
            'product_name_snapshot' => $pUsbHub->name,
            'base_unit_price' => 200000,
            'final_discount_percent' => 10,
            'final_unit_price' => 180000,
            'quantity' => 5,
            'total_amount' => 900000,
            'recipient_name' => $buyers[5]->name,
            'recipient_phone' => $buyers[5]->phone,
            'shipping_address' => $buyers[5]->address,
            'status' => 'completed',
            'stock_deducted' => true,
            'paid_at' => $now->copy()->subDays(2)->subHours(2),
            'courier_name' => 'J&T Express',
            'tracking_number' => 'JP7719283910',
            'shipped_at' => $now->copy()->subDays(2),
            'completed_at' => $now->copy()->subDay(),
            'created_at' => $now->copy()->subDays(5),
        ]);

        // 7. Sinkronkan reserved_stock secara presisi dari seluruh pesanan yang masih mencadangkan stok
        foreach (Product::query()->get() as $prod) {
            $reserved = (int) Order::query()
                ->whereIn('status', ['joined', 'awaiting_payment', 'payment_review'])
                ->where('stock_released', false)
                ->where('stock_deducted', false)
                ->whereHas('buyGroup', fn ($q) => $q->where('product_id', $prod->id))
                ->sum('quantity');

            $prod->update(['reserved_stock' => $reserved]);
        }
    }

    private function seedActiveOrder(BuyGroup $group, User $buyer, int $qty, Carbon $at): Order
    {
        $group->loadMissing('product');
        $order = Order::query()->create([
            'order_number' => 'GB-' . $at->format('Ymd') . '-' . strtoupper(substr(md5($group->id . '-' . $buyer->id), 0, 5)),
            'buy_group_id' => $group->id,
            'user_id' => $buyer->id,
            'product_name_snapshot' => $group->product->name,
            'base_unit_price' => $group->base_price,
            'quantity' => $qty,
            'recipient_name' => $buyer->name,
            'recipient_phone' => $buyer->phone,
            'shipping_address' => $buyer->address,
            'status' => 'joined',
            'created_at' => $at,
            'updated_at' => $at,
        ]);

        OrderEvent::query()->create([
            'order_id' => $order->id,
            'actor_id' => $buyer->id,
            'actor_type' => 'buyer',
            'event_type' => 'joined',
            'from_status' => null,
            'to_status' => 'joined',
            'description' => "Bergabung ke grup beli sebanyak {$qty} unit.",
            'created_at' => $at,
        ]);

        return $order;
    }

    /**
     * Membuat gambar PNG bukti transfer simulasi yang valid dan tersimpan secara privat.
     */
    private function writeSampleProofPng(string $relativePath): void
    {
        if (function_exists('imagecreatetruecolor')) {
            $im = imagecreatetruecolor(480, 300);
            $bg = imagecolorallocate($im, 244, 247, 252);
            $navy = imagecolorallocate($im, 11, 33, 73);
            $blue = imagecolorallocate($im, 29, 78, 216);
            $white = imagecolorallocate($im, 255, 255, 255);
            imagefilledrectangle($im, 0, 0, 480, 300, $bg);
            imagefilledrectangle($im, 24, 24, 456, 76, $navy);
            imagefilledrectangle($im, 24, 76, 456, 276, $white);
            imagestring($im, 5, 42, 42, 'BUKTI PEMBAYARAN SIMULASI GROUPBUY', $white);
            imagestring($im, 4, 42, 102, 'Rekening Tujuan : BCA 1234567890 (Simulasi UAS)', $navy);
            imagestring($im, 4, 42, 132, 'Pengirim        : Andi Saputra', $navy);
            imagestring($im, 5, 42, 168, 'Nominal Lunas   : Rp324.000', $blue);
            imagestring($im, 3, 42, 216, 'Status: Simulasi Tugas Kuliah Kelompok Percik', $navy);

            ob_start();
            imagepng($im);
            $bytes = ob_get_clean();
            imagedestroy($im);
        } else {
            $bytes = $this->buildPurePhpReceiptPng(420, 260);
        }

        Storage::disk('local')->put($relativePath, $bytes);
    }

    private function buildPurePhpReceiptPng(int $w, int $h): string
    {
        $raw = '';
        for ($y = 0; $y < $h; $y++) {
            $raw .= "\x00";
            for ($x = 0; $x < $w; $x++) {
                $inCard = ($x >= 20 && $x < $w - 20 && $y >= 18 && $y < $h - 18);
                if (! $inCard) {
                    $raw .= "\xE2\xE8\xF0";
                } elseif ($y < 66) {
                    $raw .= "\x0B\x21\x49";
                } elseif ($y >= 156 && $y < 194 && $x >= 38 && $x < $w - 38) {
                    $raw .= "\xDB\xEA\xFE";
                } elseif (in_array($y, [92, 93, 94, 114, 115, 116, 136, 137, 138, 214, 215], true) && $x >= 38 && $x < $w - 80) {
                    $raw .= "\x64\x74\x8B";
                } elseif ($y >= 170 && $y <= 179 && $x >= 56 && $x < 230) {
                    $raw .= "\x1D\x4E\xD8";
                } else {
                    $raw .= "\xFF\xFF\xFF";
                }
            }
        }

        $chunk = fn (string $type, string $data): string => pack('N', strlen($data))
            . $type . $data . pack('N', crc32($type . $data));

        $ihdr = pack('NNCCCCC', $w, $h, 8, 2, 0, 0, 0);
        $idat = zlib_encode($raw, ZLIB_ENCODING_DEFLATE, 6);

        return "\x89PNG\r\n\x1a\n"
            . $chunk('IHDR', $ihdr)
            . $chunk('IDAT', $idat)
            . $chunk('IEND', '');
    }
}
