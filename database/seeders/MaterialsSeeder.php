<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialsSeeder extends Seeder
{
    public function run(): void
    {
        Material::create([
            'title' => 'Financial Basics',
            'content' => 'https://docs.google.com/presentation/d/1S6NZL8AHonsOz23TOZFs1ZDQcAioUX_b-TRVZ_uUDTg/edit?usp=sharing',
            'type' => 'embed',
            'order' => 1,
        ]);

        Material::create([
            'title' => 'Getting Started with Vue.js',
            'content' => 'Vue.js is a progressive JavaScript framework for building user interfaces. It is designed to be incrementally adoptable and focuses on the view layer only.',
            'type' => 'text',
            'order' => 2,
        ]);

        Material::create([
            'title' => 'Understanding Inertia.js',
            'content' => 'Inertia.js is a JavaScript library that lets you quickly build modern single-page apps without setting up a complex client-side framework.',
            'type' => 'text',
            'order' => 3,
        ]);
    }
}
