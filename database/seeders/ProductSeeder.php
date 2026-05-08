<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // --- KATEGORI 1: NASI & HIDANGAN UTAMA ---
            [
                'category_id' => 1,
                'name'        => 'Nasi Kucing Ayam Suwir',
                'price'       => 8000,
                'description' => 'Nasi hangat dengan ayam suwir gurih, sederhana tapi bikin nagih.',
                'image'       => 'images/kucing.png',
                'stock'       => 50,
            ],
            [
                'category_id' => 1,
                'name'        => 'Nasi Kucing Sambal Teri',
                'price'       => 6000,
                'description' => 'Nasi hangat dengan sambal teri pedas gurih, kecil tapi nagih.',
                'image'       => 'images/teri.png',
                'stock'       => 50,
            ],
            [
                'category_id' => 1,
                'name'        => 'Nasi Bakar Ayam',
                'price'       => 12000,
                'description' => 'Aroma daun pisang yang dibakar berpadu dengan ayam suwir berbumbu.',
                'image'       => 'images/bakar ayam.png',
                'stock'       => 30,
            ],
            [
                'category_id' => 1,
                'name'        => 'Nasi Bakar Teri',
                'price'       => 10000,
                'description' => 'Nasi berbumbu dengan isian teri pedas gurih, dibungkus daun pisang lalu dibakar harum.',
                'image'       => 'images/bakar teri.png',
                'stock'       => 30,
            ],
            [
                'category_id' => 1,
                'name'        => 'Nasi Uduk',
                'price'       => 6000,
                'description' => 'Aroma santan yang harum berpadu dengan lauk sederhana, favorit sepanjang masa.',
                'image'       => 'images/uduk.png',
                'stock'       => 40,
            ],
            [
                'category_id' => 1,
                'name'        => 'Nasi Kuning',
                'price'       => 6000,
                'description' => 'Warna kuning menggoda dengan aroma rempah harum, hidangan sederhana yang istimewa.',
                'image'       => 'images/kuning.png',
                'stock'       => 40,
            ],

            // --- KATEGORI 2: ANEKA SATE (GRILL) ---
            [
                'category_id' => 2,
                'name'        => 'Sate Kulit Madu',
                'price'       => 8000,
                'description' => 'Kulit ayam krispi dengan glaze madu hutan asli yang manis gurih.',
                'image'       => 'images/sate madu.png',
                'stock'       => 60,
            ],
            [
                'category_id' => 2,
                'name'        => 'Sate Usus Mala',
                'price'       => 7000,
                'description' => 'Usus ayam rempah dengan sensasi pedas getir khas Sichuan.',
                'image'       => 'images/sate usus.png',
                'stock'       => 60,
            ],
            [
                'category_id' => 2,
                'name'        => 'Sate Maranggi',
                'price'       => 15000,
                'description' => 'Potongan tenderloin sapi dengan bumbu maranggi premium yang meresap.',
                'image'       => 'images/s.png',
                'stock'       => 25,
            ],
            [
                'category_id' => 2,
                'name'        => 'Sate Lilit Tenggiri',
                'price'       => 12000,
                'description' => 'Ikan tenggiri segar dengan parutan kelapa muda dan bumbu rempah Bali.',
                'image'       => 'images/lilit.png',
                'stock'       => 30,
            ],

            // --- KATEGORI 3: BACEM & GORENGAN ---
            [
                'category_id' => 3,
                'name'        => 'Puyuh Bacem',
                'price'       => 7000,
                'description' => 'Telur puyuh yang dimasak perlahan dengan gula jawa asli hingga meresap.',
                'image'       => 'images/puyuh.png',
                'stock'       => 45,
            ],
            [
                'category_id' => 3,
                'name'        => 'Tahu Truffle',
                'price'       => 10000,
                'description' => 'Tahu sutra krispi dengan sentuhan minyak truffle aromatik yang mewah.',
                'image'       => 'images/tahu.png',
                'stock'       => 30,
            ],
            [
                'category_id' => 3,
                'name'        => 'Tempe Bakar',
                'price'       => 6000,
                'description' => 'Tempe kedelai lokal dengan olesan kecap jahe yang dibakar harum.',
                'image'       => 'images/tempe.png',
                'stock'       => 50,
            ],
            [
                'category_id' => 3,
                'name'        => 'Bakwan Krispi',
                'price'       => 8000,
                'description' => 'Sayuran organik dengan tepung premium yang renyah dan gurih.',
                'image'       => 'images/bakwan.png',
                'stock'       => 50,
            ],

            // --- KATEGORI 4: MINUMAN SIGNATURE ---
            [
                'category_id' => 4,
                'name'        => 'Kopi Joss Premium',
                'price'       => 15000,
                'description' => 'Kopi Arabika grade 1 dengan arang kayu pilihan, autentik Yogyakarta.',
                'image'       => 'images/uwuh.png',
                'stock'       => 100,
            ],
            [
                'category_id' => 4,
                'name'        => 'Wedang Uwuh Royal',
                'price'       => 18000,
                'description' => 'Racikan rempah raja-raja dengan gula batu organik untuk kesehatan.',
                'image'       => 'images/jahe.png',
                'stock'       => 100,
            ],
            [
                'category_id' => 4,
                'name'        => 'Susu Jahe Merah',
                'price'       => 16000,
                'description' => 'Jahe merah segar yang dibakar, dipadu dengan susu segar pilihan.',
                'image'       => 'images/o.png',
                'stock'       => 80,
            ],
            [
                'category_id' => 4,
                'name'        => 'Es Gula Asem',
                'price'       => 14000,
                'description' => 'Segarnya asam jawa murni dengan pemanis madu alami.',
                'image'       => 'images/asem.png',
                'stock'       => 80,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}