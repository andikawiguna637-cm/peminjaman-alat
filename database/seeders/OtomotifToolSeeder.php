<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tool;
use Illuminate\Database\Seeder;

class OtomotifToolSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['code' => 'AUTO'],
            [
                'name' => 'Peralatan Otomotif',
                'description' => 'Peralatan servis dan perbaikan otomotif',
            ]
        );

        $tools = [
            [
                'name' => 'Obeng Set (+/-)',
                'code' => 'AUTO001',
                'stock' => 15,
                'available' => 15,
                'condition' => 'good',
                'description' => 'Set obeng plus dan minus untuk kebutuhan servis umum.',
            ],
            [
                'name' => 'Kunci Ring Pas Set',
                'code' => 'AUTO002',
                'stock' => 8,
                'available' => 8,
                'condition' => 'good',
                'description' => 'Set kunci ring pas ukuran 8 mm sampai 24 mm.',
            ],
            [
                'name' => 'Kunci Soket Set',
                'code' => 'AUTO003',
                'stock' => 10,
                'available' => 10,
                'condition' => 'good',
                'description' => 'Set kunci soket lengkap dengan ratchet.',
            ],
            [
                'name' => 'Dongkrak Buaya 2 Ton',
                'code' => 'AUTO004',
                'stock' => 4,
                'available' => 4,
                'condition' => 'good',
                'description' => 'Dongkrak buaya hidrolik kapasitas 2 ton.',
            ],
            [
                'name' => 'Kunci T Busi',
                'code' => 'AUTO005',
                'stock' => 12,
                'available' => 12,
                'condition' => 'good',
                'description' => 'Kunci T khusus untuk membuka dan memasang busi.',
            ],
            [
                'name' => 'Tang Kombinasi',
                'code' => 'AUTO006',
                'stock' => 14,
                'available' => 14,
                'condition' => 'good',
                'description' => 'Tang kombinasi untuk menjepit, memotong, dan membengkokkan.',
            ],
            [
                'name' => 'Kunci Inggris 12 Inch',
                'code' => 'AUTO007',
                'stock' => 9,
                'available' => 9,
                'condition' => 'good',
                'description' => 'Kunci inggris adjustable untuk berbagai ukuran baut.',
            ],
        ];

        foreach ($tools as $tool) {
            Tool::updateOrCreate(
                ['code' => $tool['code']],
                array_merge($tool, ['category_id' => $category->id])
            );
        }
    }
}
