<?php

namespace Database\Seeders;

use App\Enums\CleanlinessStatus;
use App\Models\Cage;
use Illuminate\Database\Seeder;

class CageSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            Cage::create([
                'name' => 'Kandang ' . chr(64 + $i) . '1',
                'capacity' => 2,
                'cleanliness_status' => CleanlinessStatus::BERSIH,
                'notes' => 'Kandang standar produksi',
            ]);
        }
    }
}
