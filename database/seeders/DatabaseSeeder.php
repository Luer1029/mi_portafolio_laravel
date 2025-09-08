<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\Project::create([
            'title' => 'Mi Primer Proyecto',
            'description' => 'Este es un proyecto de ejemplo creado con Laravel.',
            'technologies' => 'Laravel, PHP, MySQL',
            'link' => 'https://ejemplo.com'
        ]);
    }
}
