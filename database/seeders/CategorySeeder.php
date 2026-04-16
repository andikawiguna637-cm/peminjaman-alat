<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Peralatan Elektronik',
                'code' => 'ELEC',
                'description' => 'Peralatan elektronik dan gadget',
            ],
            [
                'name' => 'Peralatan Kantor',
                'code' => 'OFFC',
                'description' => 'Peralatan kantor dan stationery',
            ],
            [
                'name' => 'Peralatan Olahraga',
                'code' => 'SPORT',
                'description' => 'Peralatan olahraga dan fitness',
            ],
            [
                'name' => 'Peralatan Musik',
                'code' => 'MUSIC',
                'description' => 'Peralatan musik dan audio',
            ],
            [
                'name' => 'Peralatan Dapur',
                'code' => 'KITCHEN',
                'description' => 'Peralatan dapur dan memasak',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
