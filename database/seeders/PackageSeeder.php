<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Package::updateOrCreate(
            ['name' => 'Basic'],
            [
                'price' => 150000,
                'active_days' => 90,
                'invitation_quota' => 1,
                'features' => ['RSVP', 'Wishes', 'Maps', 'Gallery'],
            ]
        );

        \App\Models\Package::updateOrCreate(
            ['name' => 'Pro'],
            [
                'price' => 250000,
                'active_days' => 180,
                'invitation_quota' => 2,
                'features' => ['RSVP', 'Wishes', 'Maps', 'Gallery', 'Backsound', 'Love Story'],
            ]
        );

        \App\Models\Package::updateOrCreate(
            ['name' => 'Premium'],
            [
                'price' => 450000,
                'active_days' => 365,
                'invitation_quota' => 5,
                'features' => ['RSVP', 'Wishes', 'Maps', 'Gallery', 'Backsound', 'Love Story', 'Quotes', 'Countdown'],
            ]
        );
    }
}
