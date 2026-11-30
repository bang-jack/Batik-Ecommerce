<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PagesController extends Controller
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

        $products = [
            [
                'id' => 1,
                'name' => 'Kemeja Camp Parang Hitam',
                'subtitle' => 'Kemeja lengan pendek bermotif parang.',
                'category' => 'Pakaian',
                'tags' => ['Semua Produk', 'Pakaian'],
                'motif' => 'Parang',
                'origin' => 'YOGYAKARTA, INDONESIA',
                'price' => 389000,
                'material' => '100% Katun Combed 24s (Adem & Menyerap Keringat)',
                'fit' => 'Boxy Oversized Fit dengan Kerah Camp',
                'care' => 'Cuci tangan lembut dengan air dingin dan deterjen ringan. Jemur di tempat teduh agar warna alami tetap terjaga.',
                'description' => 'Kemeja camp lengan pendek berwarna hitam dengan motif parang bernuansa sogan.',
                'image' => asset('image/5.webp'),
                'colorways' => [
                    ['name' => 'Arang / Gading', 'hex' => '#262322'],
                    ['name' => 'Cokelat Sogan', 'hex' => '#8A5A36'],
                    ['name' => 'Biru Nila', 'hex' => '#1F3A52'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
            ],
            [
                'id' => 2,
                'name' => 'Outer Kimono Batik Motif Burung',
                'subtitle' => 'Outer kimono hitam dengan motif burung dan bunga.',
                'category' => 'Pakaian',
                'tags' => ['Semua Produk', 'Pakaian'],
                'motif' => 'Burung & Bunga',
                'origin' => 'PEKALONGAN, INDONESIA',
                'price' => 529000,
                'material' => '100% Katun Twill Celup Alam',
                'fit' => 'Relaxed Kimono Outer dengan Tali Lepas-Pasang',
                'care' => 'Cuci terpisah pada pencucian pertama. Hindari pemutih dan setrika dengan suhu sedang dari bagian dalam.',
                'description' => 'Outer kimono hitam dengan detail motif burung dan bunga berwarna sogan.',
                'image' => asset('image/2.webp'),
                'colorways' => [
                    ['name' => 'Indigo Pekat', 'hex' => '#1B2E4B'],
                    ['name' => 'Hitam Malam', 'hex' => '#181818'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            [
                'id' => 3,
                'name' => 'Kemeja Batik Kawung Sogan',
                'subtitle' => 'Kemeja bermotif kawung dengan warna sogan.',
                'category' => 'Pakaian',
                'tags' => ['Semua Produk', 'Pakaian'],
                'motif' => 'Kawung Geometris Mataram',
                'origin' => 'SOLO & YOGYAKARTA',
                'price' => 349000,
                'material' => '100% Katun Primisima Halus',
                'fit' => 'Relaxed Regular Fit',
                'care' => 'Cuci lembut menggunakan tangan atau mesin mode delicate. Jemur terbalik agar motif tetap tajam.',
                'description' => 'Kemeja batik berlengan pendek dengan pola kawung berwarna krem di atas kain sogan.',
                'image' => asset('image/9.jpg'),
                'colorways' => [
                    ['name' => 'Putih Tulang / Tanah', 'hex' => '#D8CFC2'],
                    ['name' => 'Cokelat Sogan', 'hex' => '#8A5A36'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
            ],
            [
                'id' => 4,
                'name' => 'Set Atasan dan Rok Batik Burung Terakota',
                'subtitle' => 'Set atasan dan rok dengan motif burung bernuansa terakota.',
                'category' => 'Pakaian',
                'tags' => ['Semua Produk', 'Pakaian'],
                'motif' => 'Sido Mukti Kontemporer',
                'origin' => 'YOGYAKARTA, INDONESIA',
                'price' => 419000,
                'material' => '100% Katun-Rayon Jatuh & Sejuk',
                'fit' => 'Loose Resort Fit',
                'care' => 'Gunakan sabun lerak atau deterjen cair lembut. Keringkan dengan diangin-anginkan.',
                'description' => 'Set atasan lengan pendek dan rok bermotif burung dengan warna dasar terakota.',
                'image' => asset('image/3.webp'),
                'colorways' => [
                    ['name' => 'Sogan Terakota', 'hex' => '#A64B2A'],
                    ['name' => 'Pasir Hangat', 'hex' => '#C9B79C'],
                ],
                'sizes' => ['M', 'L', 'XL'],
            ],
            [
                'id' => 5,
                'name' => 'Kemeja Batik Motif Burung Krem',
                'subtitle' => 'Kemeja lengan pendek bermotif burung bernuansa krem.',
                'category' => 'Pakaian',
                'tags' => ['Semua Produk', 'Pakaian'],
                'motif' => 'Burung & Bunga',
                'origin' => 'IMOGIRI, YOGYAKARTA',
                'price' => 890000,
                'material' => '100% Katun Primisima Grade A (Pewarna Alam)',
                'fit' => 'Tailored Streetwear Cut (Nomor Seri Terbatas)',
                'care' => 'Wajib dicuci tangan menggunakan lerak khusus batik. Jangan diperas terlalu kuat dan hindari sinar matahari langsung.',
                'description' => 'Kemeja lengan pendek berwarna krem dengan ilustrasi burung dan bunga bernuansa cokelat.',
                'image' => asset('image/1.webp'),
                'colorways' => [
                    ['name' => 'Sogan & Indigo Alam', 'hex' => '#4A3728'],
                ],
                'sizes' => ['M', 'L', 'XL'],
            ],
        ];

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
                'image' => asset('image/12.jpg'),
            ],
            'Kawung' => [
                'title' => 'Kawung',
                'origin' => 'Jawa Tengah',
                'meaning' => 'Pola geometris buah kolang-kaling empat sisi yang melambangkan keseimbangan, kejernihan pikiran, dan pengendalian diri.',
                'image' => asset('image/9.jpg'),
            ],
            'Batik Tulis' => [
                'title' => 'Batik Tulis',
                'origin' => 'Warisan Canting Tangan',
                'meaning' => 'Teknik perintangan lilin malam secara manual menggunakan canting, menjadikan setiap goresan kain unik satu sama lain.',
                'image' => asset('image/4.webp'),
            ],
        ];

        $customer = Auth::guard('customer')->user();

        $currentCustomer = $customer ? [
            'id' => $customer->id,
            'first_name' => $customer->first_name,
            'last_name' => $customer->last_name,
            'email' => $customer->email,
            'phone_number' => $customer->phone_number,
        ] : null;

        return view('store.index', [
            'currentCustomer' => $currentCustomer,
            'products' => $products,     // your existing products array/collection
            'heroSlides' => $heroSlides, // your existing slides array
            'motifs' => $motifs,         // your existing motifs array
            'sizeChart' => $sizeChart,   // your existing size chart array
            // ...your existing view data ($products, $heroSlides, $motifs, $sizeChart)
        ]);
    }
}
