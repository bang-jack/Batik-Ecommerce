<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $clothing = Category::firstOrCreate(
            ['slug' => 'pakaian'],
            ['name' => 'Pakaian', 'description' => 'Pakaian batik untuk penggunaan harian.']
        );
        $accessories = Category::firstOrCreate(
            ['slug' => 'aksesori'],
            ['name' => 'Aksesori', 'description' => 'Aksesori batik.']
        );

        $products = [
            [
                'category_id' => $clothing->id,
                'name' => 'Kemeja Camp Parang Hitam',
                'slug' => 'kemeja-camp-parang-hitam',
                'sku' => 'BATIK-001',
                'subtitle' => 'Kemeja lengan pendek bermotif parang.',
                'motif' => 'Parang',
                'origin' => 'YOGYAKARTA, INDONESIA',
                'price' => 389000,
                'material' => '100% Katun Combed 24s (Adem & Menyerap Keringat)',
                'fit' => 'Boxy Oversized Fit dengan Kerah Camp',
                'care' => 'Cuci tangan lembut dengan air dingin dan deterjen ringan. Jemur di tempat teduh agar warna alami tetap terjaga.',
                'description' => 'Kemeja camp lengan pendek berwarna hitam dengan motif parang bernuansa sogan.',
                'image_path' => 'image/5.webp',
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'colorways' => [
                    ['name' => 'Arang / Gading', 'hex' => '#262322'],
                    ['name' => 'Cokelat Sogan', 'hex' => '#8A5A36'],
                    ['name' => 'Biru Nila', 'hex' => '#1F3A52'],
                ],
                'tags' => ['Pakaian'],
            ],
            [
                'category_id' => $clothing->id,
                'name' => 'Outer Kimono Batik Motif Burung',
                'slug' => 'outer-kimono-batik-motif-burung',
                'sku' => 'BATIK-002',
                'subtitle' => 'Outer kimono hitam dengan motif burung dan bunga.',
                'motif' => 'Burung & Bunga',
                'origin' => 'PEKALONGAN, INDONESIA',
                'price' => 529000,
                'material' => '100% Katun Twill Celup Alam',
                'fit' => 'Relaxed Kimono Outer dengan Tali Lepas-Pasang',
                'care' => 'Cuci terpisah pada pencucian pertama. Hindari pemutih dan setrika dengan suhu sedang dari bagian dalam.',
                'description' => 'Outer kimono hitam dengan detail motif burung dan bunga berwarna sogan.',
                'image_path' => 'image/2.webp',
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colorways' => [
                    ['name' => 'Indigo Pekat', 'hex' => '#1B2E4B'],
                    ['name' => 'Hitam Malam', 'hex' => '#181818'],
                ],
                'tags' => ['Pakaian'],
            ],
            [
                'category_id' => $clothing->id,
                'name' => 'Kemeja Batik Kawung Sogan',
                'slug' => 'kemeja-batik-kawung-sogan',
                'sku' => 'BATIK-003',
                'subtitle' => 'Kemeja bermotif kawung dengan warna sogan.',
                'motif' => 'Kawung Geometris Mataram',
                'origin' => 'SOLO & YOGYAKARTA',
                'price' => 349000,
                'material' => '100% Katun Primisima Halus',
                'fit' => 'Relaxed Regular Fit',
                'care' => 'Cuci lembut menggunakan tangan atau mesin mode delicate. Jemur terbalik agar motif tetap tajam.',
                'description' => 'Kemeja batik berlengan pendek dengan pola kawung berwarna krem di atas kain sogan.',
                'image_path' => 'image/10.jpeg',
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'colorways' => [
                    ['name' => 'Putih Tulang / Tanah', 'hex' => '#D8CFC2'],
                    ['name' => 'Cokelat Sogan', 'hex' => '#8A5A36'],
                ],
                'tags' => ['Pakaian'],
            ],
            [
                'category_id' => $clothing->id,
                'name' => 'Set Atasan dan Rok Batik Burung Terakota',
                'slug' => 'set-atasan-rok-batik-burung-terakota',
                'sku' => 'BATIK-004',
                'subtitle' => 'Set atasan dan rok dengan motif burung bernuansa terakota.',
                'motif' => 'Sido Mukti Kontemporer',
                'origin' => 'YOGYAKARTA, INDONESIA',
                'price' => 419000,
                'material' => '100% Katun-Rayon Jatuh & Sejuk',
                'fit' => 'Loose Resort Fit',
                'care' => 'Gunakan sabun lerak atau deterjen cair lembut. Keringkan dengan diangin-anginkan.',
                'description' => 'Set atasan lengan pendek dan rok bermotif burung dengan warna dasar terakota.',
                'image_path' => 'image/3.webp',
                'sizes' => ['M', 'L', 'XL'],
                'colorways' => [
                    ['name' => 'Sogan Terakota', 'hex' => '#A64B2A'],
                    ['name' => 'Pasir Hangat', 'hex' => '#C9B79C'],
                ],
                'tags' => ['Pakaian'],
            ],
            [
                'category_id' => $clothing->id,
                'name' => 'Kemeja Batik Motif Burung Krem',
                'slug' => 'kemeja-batik-motif-burung-krem',
                'sku' => 'BATIK-005',
                'subtitle' => 'Kemeja lengan pendek bermotif burung bernuansa krem.',
                'motif' => 'Burung & Bunga',
                'origin' => 'IMOGIRI, YOGYAKARTA',
                'price' => 890000,
                'material' => '100% Katun Primisima Grade A (Pewarna Alam)',
                'fit' => 'Tailored Streetwear Cut (Nomor Seri Terbatas)',
                'care' => 'Wajib dicuci tangan menggunakan lerak khusus batik. Jangan diperas terlalu kuat dan hindari sinar matahari langsung.',
                'description' => 'Kemeja lengan pendek berwarna krem dengan ilustrasi burung dan bunga bernuansa cokelat.',
                'image_path' => 'image/1.webp',
                'sizes' => ['M', 'L', 'XL'],
                'colorways' => [
                    ['name' => 'Sogan & Indigo Alam', 'hex' => '#4A3728'],
                ],
                'tags' => ['Pakaian'],
            ],
            [
                'category_id' => $accessories->id,
                'name' => 'Blangkon Batik Modang HK',
                'slug' => 'blangkon-batik-modang-hk',
                'sku' => 'BATIK-006',
                'subtitle' => 'Blangkon dengan motif batik Modang berwarna sogan.',
                'motif' => 'Modang',
                'origin' => 'JAWA, INDONESIA',
                'price' => 365000,
                'material' => 'Kain batik',
                'fit' => 'Model blangkon tradisional',
                'care' => 'Cuci terpisah dengan air dingin dan deterjen lembut (lerak). Jemur di tempat teduh.',
                'description' => 'Blangkon bermotif batik Modang dengan warna dasar hitam dan aksen sogan.',
                'image_path' => 'image/9.jpg',
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colorways' => [
                    ['name' => 'Hitam Sogan', 'hex' => '#262626'],
                ],
                'tags' => ['Aksesori'],
            ],
        ];

        foreach ($products as $product) {
            $product += [
                'stock' => 10,
                'low_stock_threshold' => 5,
                'is_active' => true,
            ];

            if (! Product::withTrashed()->where('slug', $product['slug'])->exists()) {
                Product::create($product);
            }
        }
    }
}
