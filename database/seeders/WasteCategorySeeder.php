<?php

namespace Database\Seeders;

use App\Models\WasteCategory;
use Illuminate\Database\Seeder;

class WasteCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Sampah Organik',
                'slug' => 'sampah-organik',
                'description' => 'Sampah alami yang mudah terurai seperti daun dan sisa makanan.',
            ],
            [
                'name' => 'Sampah Anorganik',
                'slug' => 'sampah-anorganik',
                'description' => 'Sampah yang sulit terurai seperti plastik, kaca, dan logam.',
            ],
            [
                'name' => 'Sampah B3',
                'slug' => 'sampah-b3',
                'description' => 'Sampah bahan berbahaya dan beracun seperti baterai dan limbah kimia.',
            ],
            [
                'name' => 'Sampah Residu',
                'slug' => 'sampah-residu',
                'description' => 'Sampah yang tidak dapat didaur ulang.',
            ],
            [
                'name' => 'Sampah Elektronik',
                'slug' => 'sampah-elektronik',
                'description' => 'Sampah perangkat elektronik yang rusak atau tidak digunakan.',
            ],
        ];

        foreach ($categories as $category) {
            WasteCategory::updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}