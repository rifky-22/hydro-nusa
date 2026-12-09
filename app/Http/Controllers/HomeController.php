<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman utama landing page HydroNusa.
     */
    public function index(): View
    {
        $features = [
            [
                'title' => 'Banyak Pilihan Warna',
                'description' => 'Tersedia warna matte dan pastel modern yang mudah dipadukan dengan gaya kerja, kuliah, maupun olahraga.',
                'image' => 'https://images.unsplash.com/photo-1625708458528-802ec79b1ed8?auto=format&fit=crop&w=600&q=80',
                'alt' => 'Pilihan warna botol minum HydroNusa oranye, toska, dan ungu pastel',
                'flip_mobile' => false,
            ],
            [
                'title' => 'Berbagai Ukuran',
                'description' => 'Hadir dalam kapasitas 350 ml yang ringkas, 600 ml untuk aktivitas harian, hingga 1.000 ml untuk kebutuhan minum seharian.',
                'image' => 'https://images.unsplash.com/photo-1676854121021-66b6a8ddb08d?auto=format&fit=crop&w=600&q=80',
                'alt' => 'Berbagai ukuran dan bentuk botol minum HydroNusa',
                'flip_mobile' => true,
            ],
            [
                'title' => 'Kuat dan tahan lama',
                'description' => 'Dibuat dari material food-grade tebal anti retak dan bebas BPA, tangguh untuk aktivitas outdoor maupun perjalanan.',
                'image' => 'https://images.unsplash.com/photo-1530711654140-23ef9ad45094?auto=format&fit=crop&w=600&q=80',
                'alt' => 'Botol minum tahan banting di jalur bebatuan alam terbuka',
                'flip_mobile' => false,
            ],
            [
                'title' => 'Garansi 1 tahun',
                'description' => 'Perlindungan garansi resmi 1 tahun penuh untuk penggantian tutup, seal silikon anti bocor, dan cacat produksi.',
                'image' => 'https://images.unsplash.com/photo-1544003484-3cd181d17917?auto=format&fit=crop&w=600&q=80',
                'alt' => 'Detail tutup presisi dan bodi botol minum berkualitas bergaransi',
                'flip_mobile' => true,
            ],
        ];

        $awards = [
            [
                'title' => 'Top Brand 2016-2020',
                'subtitle' => 'Kategori Peralatan Minum Keluarga',
                'theme' => 'amber',
            ],
            [
                'title' => 'Popular Brand Award 2016-2020',
                'subtitle' => 'Pilihan Konsumen Gaya Hidup Aktif',
                'theme' => 'teal',
            ],
            [
                'title' => 'Top Innovation 2016-2020',
                'subtitle' => 'Desain Tutup Anti-Tumpah Terbaik',
                'theme' => 'cyan',
            ],
        ];

        $marketplaces = [
            ['name' => 'Tokopedia', 'slug' => 'tokopedia', 'url' => '#tersedia', 'mobile_order' => 'order-1'],
            ['name' => 'Bukalapak', 'slug' => 'bukalapak', 'url' => '#tersedia', 'mobile_order' => 'order-2'],
            ['name' => 'Shopee', 'slug' => 'shopee', 'url' => '#tersedia', 'mobile_order' => 'order-3'],
            ['name' => 'Lazada', 'slug' => 'lazada', 'url' => '#tersedia', 'mobile_order' => 'order-5 md:order-4'],
            ['name' => 'Blibli', 'slug' => 'blibli', 'url' => '#tersedia', 'mobile_order' => 'order-4 md:order-5'],
        ];

        return view('home', compact('features', 'awards', 'marketplaces'));
    }

    /**
     * Tampilkan halaman katalog produk HydroNusa.
     */
    public function products(Request $request): View
    {
        $categories = ['Semua', 'Botol Harian', 'Tumbler', 'Sport', 'Botol Anak'];

        $products = [
            [
                'id' => 1,
                'name' => 'HydroNusa Pastel Matte 600 ml',
                'category' => 'Botol Harian',
                'capacity' => '600 ml',
                'price' => 119000,
                'price_formatted' => 'Rp 119.000',
                'badge' => 'Terlaris',
                'description' => 'Ringan dibawa ke kampus atau kantor dengan lapisan matte anti-slip dan tutup ulir rapat.',
                'image' => 'https://images.unsplash.com/photo-1625708458528-802ec79b1ed8?auto=format&fit=crop&w=600&q=80',
                'colors' => [
                    ['name' => 'Toska', 'hex' => '#14b8a6'],
                    ['name' => 'Koral', 'hex' => '#fb7185'],
                    ['name' => 'Lilac', 'hex' => '#c084fc'],
                ],
            ],
            [
                'id' => 2,
                'name' => 'HydroNusa ThermoLock 750 ml',
                'category' => 'Tumbler',
                'capacity' => '750 ml',
                'price' => 179000,
                'price_formatted' => 'Rp 179.000',
                'badge' => 'Baru',
                'description' => 'Dinding ganda insulasi vakum menjaga suhu dingin hingga 24 jam dan panas hingga 12 jam.',
                'image' => 'https://images.unsplash.com/photo-1544003484-3cd181d17917?auto=format&fit=crop&w=600&q=80',
                'colors' => [
                    ['name' => 'Charcoal', 'hex' => '#334155'],
                    ['name' => 'Navy', 'hex' => '#1e3a8a'],
                    ['name' => 'Sage', 'hex' => '#10b981'],
                ],
            ],
            [
                'id' => 3,
                'name' => 'HydroNusa Trail Sport 1.000 ml',
                'category' => 'Sport',
                'capacity' => '1.000 ml',
                'price' => 165000,
                'price_formatted' => 'Rp 165.000',
                'badge' => 'Outdoor',
                'description' => 'Kapasitas besar dengan loop pegangan kokoh dan bodi tahan benturan untuk hiking maupun gym.',
                'image' => 'https://images.unsplash.com/photo-1530711654140-23ef9ad45094?auto=format&fit=crop&w=600&q=80',
                'colors' => [
                    ['name' => 'Merah Bata', 'hex' => '#dc2626'],
                    ['name' => 'Hitam', 'hex' => '#0f172a'],
                    ['name' => 'Teal', 'hex' => '#0d9488'],
                ],
            ],
            [
                'id' => 4,
                'name' => 'HydroNusa Desk Minimal 500 ml',
                'category' => 'Botol Harian',
                'capacity' => '500 ml',
                'price' => 99000,
                'price_formatted' => 'Rp 99.000',
                'badge' => null,
                'description' => 'Desain ramping pas di cup holder mobil dan saku samping tas kerja.',
                'image' => 'https://images.unsplash.com/photo-1586277419671-f34cf56500a0?auto=format&fit=crop&w=600&q=80',
                'colors' => [
                    ['name' => 'Lavender', 'hex' => '#a855f7'],
                    ['name' => 'Mint', 'hex' => '#2dd4bf'],
                    ['name' => 'Putih', 'hex' => '#e2e8f0'],
                ],
            ],
            [
                'id' => 5,
                'name' => 'HydroNusa Kids Flip 350 ml',
                'category' => 'Botol Anak',
                'capacity' => '350 ml',
                'price' => 89000,
                'price_formatted' => 'Rp 89.000',
                'badge' => 'Aman BPA-Free',
                'description' => 'Ukuran ringkas dengan sedotan silikon lembut dan sistem flip sekali tekan yang mudah untuk anak.',
                'image' => 'https://images.unsplash.com/photo-1676854121021-66b6a8ddb08d?auto=format&fit=crop&w=600&q=80',
                'colors' => [
                    ['name' => 'Kuning', 'hex' => '#f59e0b'],
                    ['name' => 'Biru Langit', 'hex' => '#38bdf8'],
                    ['name' => 'Pink', 'hex' => '#f472b6'],
                ],
            ],
            [
                'id' => 6,
                'name' => 'HydroNusa Home Refill 1.000 ml',
                'category' => 'Tumbler',
                'capacity' => '1.000 ml',
                'price' => 185000,
                'price_formatted' => 'Rp 185.000',
                'badge' => 'Promo',
                'description' => 'Mulut botol lebar mudah dibersihkan dan pas untuk memasukkan es batu maupun irisan buah segar.',
                'image' => 'https://images.unsplash.com/photo-1605608800690-9e496dfdac1c?auto=format&fit=crop&w=600&q=80',
                'colors' => [
                    ['name' => 'Navy', 'hex' => '#1d4ed8'],
                    ['name' => 'Slate', 'hex' => '#475569'],
                    ['name' => 'Teal', 'hex' => '#0d9488'],
                ],
            ],
        ];

        $requestedCategory = $request->query('kategori', 'Semua');
        $initialCategory = in_array($requestedCategory, $categories, true) ? $requestedCategory : 'Semua';

        return view('products.index', compact('products', 'categories', 'initialCategory'));
    }

    /**
     * Simulasi login untuk demo portofolio dengan validasi Laravel.
     */
    public function loginDemo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        return back()->with('status', 'Selamat datang kembali, ' . $validated['email'] . '! (Mode demo portofolio)');
    }

    /**
     * Simulasi kirim pesan dari widget chat bantuan.
     */
    public function sendMessage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sender_name' => ['required', 'string', 'max:80'],
            'message' => ['required', 'string', 'max:500'],
        ], [
            'sender_name.required' => 'Nama Anda wajib diisi.',
            'message.required' => 'Pesan tidak boleh kosong.',
        ]);

        return back()->with('status', 'Terima kasih, ' . $validated['sender_name'] . '. Pesan Anda telah diterima tim HydroNusa.');
    }
}
