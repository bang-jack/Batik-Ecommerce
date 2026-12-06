<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Banner;
use App\Models\Product;
use App\Models\Testimonial;

class StoreController extends Controller
{
    public function index()
    {
        $heroSlides = [
            [
                'eyebrow' => 'TIDAK KAKU. LEBIH JADI DIRIMU.',
                'title' => "JIWA LAMA.\nSERAGAM\nBARU.",
                'description' => "Potongan santai dengan akar budaya yang kuat.\nTemukan pakaian yang mengikuti gerak harimu.",
                'cta' => 'Temukan koleksimu',
                'badge' => 'GAYA HARIAN BARU',
                'vol' => 'VOL. 01 / 03',
                'product_label' => 'PILIHAN UTAMA MINGGU INI',
                'product_name' => 'OUTER KIMONO MOTIF BURUNG',
                'image' => asset('image/2.webp'),
            ],
            [
                'eyebrow' => 'ROTASI HARIAN.',
                'title' => "BUDAYA.\nDI LUAR\nJAM FORMAL.",
                'description' => "Dari kelas pagi sampai ngopi malam.\nKarya pengrajin lokal yang pantas menemani rutinitasmu.",
                'cta' => 'Lihat seragam harian',
                'badge' => 'ESENSIAL HARIAN',
                'vol' => 'VOL. 02 / 03',
                'product_label' => 'PILIHAN UTAMA MINGGU INI',
                'product_name' => 'KEMEJA MOTIF BURUNG',
                'image' => asset('image/1.webp'),
            ],
            [
                'eyebrow' => 'WARISAN MODERN.',
                'title' => "WARISAN.\nTANPA\nATURAN KAKU.",
                'description' => "Ratusan tahun tradisi dengan sikap baru.\nBatik untuk keseharianmu, bukan sekadar acara undangan.",
                'cta' => 'Jelajahi rilisan baru',
                'badge' => 'KARYA ARSIP',
                'vol' => 'VOL. 03 / 03',
                'product_label' => 'PILIHAN UTAMA MINGGU INI',
                'product_name' => 'KEMEJA CAMP PARANG',
                'image' => asset('image/5.webp'),
            ],
        ];

        $banners = Banner::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        if ($banners->isNotEmpty()) {
            $heroSlides = $banners->values()->map(static fn (Banner $banner, int $index): array => [
                'eyebrow' => $banner->eyebrow ?: 'KOLEKSI RUANG.',
                'title' => $banner->title,
                'description' => $banner->description ?: '',
                'cta' => $banner->cta_label ?: 'Jelajahi koleksi',
                'url' => $banner->link_url ?: '#katalog-produk',
                'badge' => 'KAMPANYE PILIHAN',
                'vol' => 'VOL. '.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'product_label' => 'PILIHAN UTAMA MINGGU INI',
                'product_name' => $banner->title,
                'image' => $banner->image_url,
            ])->all();
        } else {
            $heroSlides = array_map(static fn (array $slide): array => $slide + ['url' => '#katalog-produk'], $heroSlides);
        }

        $products = Product::with('category')
            ->where('is_active', true)
            ->latest()
            ->get()
            ->map(static function (Product $product): array {
                $category = $product->category?->name ?? 'Lainnya';
                $tags = array_values(array_unique(array_filter(array_merge(
                    [$category],
                    $product->tags ?? []
                ))));

                return [
                    'id' => (int) $product->id,
                    'name' => $product->name,
                    'subtitle' => $product->subtitle ?? '',
                    'category' => $category,
                    'tags' => $tags,
                    'motif' => $product->motif ?? '',
                    'origin' => $product->origin ?? '',
                    'price' => (float) $product->price,
                    'material' => $product->material ?? '',
                    'fit' => $product->fit ?? '',
                    'care' => $product->care ?? '',
                    'description' => $product->description ?? '',
                    'image' => $product->image_url,
                    'colorways' => $product->colorways ?: [
                        ['name' => 'Warna utama', 'hex' => '#8A5A36'],
                    ],
                    'sizes' => $product->sizes ?: ['S', 'M', 'L'],
                ];
            });

        $sizeChart = [
            ['size' => 'S', 'chest' => 112, 'length' => 70, 'shoulder' => 49],
            ['size' => 'M', 'chest' => 118, 'length' => 73, 'shoulder' => 52],
            ['size' => 'L', 'chest' => 124, 'length' => 76, 'shoulder' => 55],
            ['size' => 'XL', 'chest' => 130, 'length' => 79, 'shoulder' => 58],
            ['size' => 'XXL', 'chest' => 136, 'length' => 82, 'shoulder' => 61],
        ];

        $motifs = [
            'Parang' => [
                'title' => 'Parang',
                'origin' => 'Yogyakarta & Surakarta',
                'meaning' => 'Garis diagonal berkesinambungan yang melambangkan ketangguhan, semangat pantang menyerah, dan gerak maju.',
                'image' => asset('image/6.webp'),
            ],
            'Kawung' => [
                'title' => 'Kawung',
                'origin' => 'Jawa Tengah',
                'meaning' => 'Pola geometris buah kolang-kaling empat sisi yang melambangkan keseimbangan, kejernihan pikiran, dan pengendalian diri.',
                'image' => asset('image/10.jpeg'),
            ],
            'Batik Tulis' => [
                'title' => 'Batik Tulis',
                'origin' => 'Warisan Canting Tangan',
                'meaning' => 'Teknik perintangan lilin malam secara manual menggunakan canting, menjadikan setiap goresan kain unik satu sama lain.',
                'image' => asset('image/4.webp'),
            ],
        ];

        $articles = Article::where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->limit(3)
            ->get();
        $testimonials = Testimonial::where('is_approved', true)->latest()->limit(6)->get();

        return view('store.index', compact('heroSlides', 'products', 'sizeChart', 'motifs', 'articles', 'testimonials'));
    }
}
