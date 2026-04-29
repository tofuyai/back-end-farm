<?php

namespace Database\Seeders;

use App\Enums\RepeatType;
use App\Enums\TaskType;
use App\Models\Cage;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();
        $cages = Cage::all();

        foreach ($cages as $cage) {
            Schedule::create([
                'cage_id' => $cage->id,
                'created_by' => $admin->id,
                'type' => TaskType::PAKAN,
                'title' => 'Pemberian Pakan Pagi - ' . $cage->name,
                'scheduled_time' => '08:00',
                'repeat_type' => RepeatType::DAILY,
            ]);

            Schedule::create([
                'cage_id' => $cage->id,
                'created_by' => $admin->id,
                'type' => TaskType::KEBERSIHAN,
                'title' => 'Pembersihan Kandang Mingguan - ' . $cage->name,
                'scheduled_time' => '10:00',
                'repeat_type' => RepeatType::WEEKLY,
                'day_of_week' => 1, // Senin
            ]);
        }
    }
}
