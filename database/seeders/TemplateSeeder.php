<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Template::updateOrCreate(
            ['key' => 'default'],
            [
                'name' => 'Standard Modern',
                'category' => 'Premium',
                'preview_url' => '/previews/default.jpg',
                'is_active' => true,
            ]
        );

        \App\Models\Template::updateOrCreate(
            ['key' => 'floral_white'],
            [
                'name' => 'Floral White',
                'category' => 'Floral',
                'preview_url' => '/previews/floral.jpg',
                'is_active' => true,
            ]
        );

        \App\Models\Template::updateOrCreate(
            ['key' => 'elegant_gold'],
            [
                'name' => 'Elegant Gold',
                'category' => 'Premium',
                'preview_url' => 'https://placehold.co/800x600/fdfbf7/b45309?text=Elegant+Gold',
                'is_active' => true,
            ]
        );

        \App\Models\Template::updateOrCreate(
            ['key' => 'rustic_wood'],
            [
                'name' => 'Rustic Wood',
                'category' => 'Rustic',
                'preview_url' => 'https://placehold.co/800x600/f4eee8/78350f?text=Rustic+Wood',
                'is_active' => true,
            ]
        );

        \App\Models\Template::updateOrCreate(
            ['key' => 'minimalist_modern'],
            [
                'name' => 'Minimalist Modern',
                'category' => 'Modern',
                'preview_url' => 'https://placehold.co/800x600/ffffff/18181b?text=Minimalist+Modern',
                'is_active' => true,
            ]
        );

        \App\Models\Template::updateOrCreate(
            ['key' => 'tropical_garden'],
            [
                'name' => 'Tropical Garden',
                'category' => 'Nature',
                'preview_url' => 'https://placehold.co/800x600/f0fdf4/166534?text=Tropical+Garden',
                'is_active' => true,
            ]
        );
    }
}
