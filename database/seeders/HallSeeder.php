<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Hall;

class HallSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hall_seed = [
            ['id' => 1, 'lecture_hall_name' => 'Dewan Kuliah 1', 'lecture_hall_place' => 'Block A'],
            ['id' => 2, 'lecture_hall_name' => 'Dewan Kuliah 2', 'lecture_hall_place' => 'Block B'],
            ['id' => 3, 'lecture_hall_name' => 'Dewan Seminar', 'lecture_hall_place' => 'Main Building'],
            ['id' => 4, 'lecture_hall_name' => 'Makmal Komputer', 'lecture_hall_place' => 'Block C'],
            ['id' => 5, 'lecture_hall_name' => 'Auditorium Utama', 'lecture_hall_place' => 'Block D'],
        ];

        foreach ($hall_seed as $data) {
            Hall::firstOrCreate($data);
        }


    }
}
