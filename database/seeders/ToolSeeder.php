<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tool;
use App\Models\Category;

class ToolSeeder extends Seeder
{
    public function run(): void
    {
        $tools = [
            [
                'name' => 'Laptop Dell XPS 13',
                'code' => 'LPT001',
                'category_id' => 1, // Elektronik
                'stock' => 5,
                'available' => 5,
                'condition' => 'good',
                'description' => 'Laptop Dell XPS 13 dengan spesifikasi tinggi untuk presentasi',
            ],
            [
                'name' => 'Proyektor Epson EB-X41',
                'code' => 'PRJ001',
                'category_id' => 1, // Elektronik
                'stock' => 3,
                'available' => 3,
                'condition' => 'good',
                'description' => 'Proyektor untuk presentasi dan meeting',
            ],
            [
                'name' => 'Printer Canon PIXMA',
                'code' => 'PRN001',
                'category_id' => 2, // Kantor
                'stock' => 2,
                'available' => 2,
                'condition' => 'fair',
                'description' => 'Printer multifungsi untuk keperluan kantor',
            ],
            [
                'name' => 'Meja Lipat',
                'code' => 'TBL001',
                'category_id' => 2, // Kantor
                'stock' => 10,
                'available' => 10,
                'condition' => 'good',
                'description' => 'Meja lipat portable untuk event',
            ],
            [
                'name' => 'Kursi Lipat',
                'code' => 'CHR001',
                'category_id' => 2, // Kantor
                'stock' => 20,
                'available' => 20,
                'condition' => 'good',
                'description' => 'Kursi lipat portable untuk event',
            ],
            [
                'name' => 'Basketball',
                'code' => 'BBL001',
                'category_id' => 3, // Olahraga
                'stock' => 5,
                'available' => 5,
                'condition' => 'good',
                'description' => 'Bola basket standar profesional',
            ],
            [
                'name' => 'Badminton Racket',
                'code' => 'BDM001',
                'category_id' => 3, // Olahraga
                'stock' => 8,
                'available' => 8,
                'condition' => 'good',
                'description' => 'Raket badminton berkualitas tinggi',
            ],
            [
                'name' => 'Guitar Akustik',
                'code' => 'GTR001',
                'category_id' => 4, // Musik
                'stock' => 3,
                'available' => 3,
                'condition' => 'good',
                'description' => 'Gitar akustik untuk acara musik',
            ],
            [
                'name' => 'Keyboard Musical',
                'code' => 'KBD001',
                'category_id' => 4, // Musik
                'stock' => 2,
                'available' => 2,
                'condition' => 'fair',
                'description' => 'Keyboard musik 61 keys',
            ],
            [
                'name' => 'Rice Cooker',
                'code' => 'RCO001',
                'category_id' => 5, // Dapur
                'stock' => 4,
                'available' => 4,
                'condition' => 'good',
                'description' => 'Penanak nasi elektrik untuk acara',
            ],
        ];

        foreach ($tools as $tool) {
            Tool::create($tool);
        }
    }
}
