<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dessert;

class DessertSeeder extends Seeder
{
    public function run(): void
    {
        $dataDessert = [
            [
                'nama_dessert' => 'Chocolate Cake',
                'gambar' => null,
                'komposisi' => 'Tepung, cokelat, telur, gula, dan mentega',
                'harga' => 35000,
                'kategori' => 'Cake',
            ],
            [
                'nama_dessert' => 'Strawberry Pudding',
                'gambar' => null,
                'komposisi' => 'Susu, agar-agar, gula, dan stroberi',
                'harga' => 18000,
                'kategori' => 'Pudding',
            ],
            [
                'nama_dessert' => 'Vanilla Ice Cream',
                'gambar' => null,
                'komposisi' => 'Susu, krim, gula, dan vanila',
                'harga' => 15000,
                'kategori' => 'Ice Cream',
            ],
            [
                'nama_dessert' => 'Cheese Croissant',
                'gambar' => null,
                'komposisi' => 'Tepung, mentega, susu, dan keju',
                'harga' => 22000,
                'kategori' => 'Pastry',
            ],
            [
                'nama_dessert' => 'Chocolate Cookies',
                'gambar' => null,
                'komposisi' => 'Tepung, cokelat, gula, dan telur',
                'harga' => 12000,
                'kategori' => 'Cookies',
            ],
        ];

        foreach ($dataDessert as $dessert) {
            Dessert::updateOrCreate(
                ['nama_dessert' => $dessert['nama_dessert']],
                $dessert
            );
        }
    }
}
