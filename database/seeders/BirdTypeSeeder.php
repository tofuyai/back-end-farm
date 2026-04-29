<?php

namespace Database\Seeders;

use App\Models\BirdType;
use Illuminate\Database\Seeder;

class BirdTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Murai Batu', 'description' => 'Burung kicau populer'],
            ['name' => 'Lovebird', 'description' => 'Burung hias warna-warni'],
            ['name' => 'Kenari', 'description' => 'Burung kicau kecil'],
        ];

        foreach ($types as $type) {
            BirdType::create($type);
        }
    }
}
