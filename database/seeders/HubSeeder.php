<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HubSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hubs = [
            ['name' => 'Программирование', 'slug' => 'programming'],
            ['name' => 'Дизайн', 'slug' => 'design'],
            ['name' => 'Железо', 'slug' => 'hardware'],
            ['name' => 'Администрирование', 'slug' => 'admin'],
        ];
        foreach ($hubs as $hub) \App\Models\Hub::create($hub);
    }
}
