<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Teknologi Informasi',
            'Pendidikan',
            'Kesehatan',
            'Ekonomi',
            'Hukum',
            'Sosial',
            'Humaniora',
            'Teknik',
            'Pertanian',
            'Kedokteran',
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category)],
                [
                    'name' => $category,
                    'description' => "Kategori $category untuk jurnal akademik",
                    'status' => true,
                ]
            );
        }
    }
}
