<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrainingProgramsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
     public function run()
    {
        DB::table('training_programs')->insert([

            [
                'program_name' => 'FR HMV',
                'duration_days' => 30,
                'reserve_quota_percent' => 25,
                'frequency_days' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'program_name' => 'REF HMV',
                'duration_days' => 3,
                'reserve_quota_percent' => 25,
                'frequency_days' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'program_name' => 'FR LMV',
                'duration_days' => 30,
                'reserve_quota_percent' => 25,
                'frequency_days' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'program_name' => 'F/A',
                'duration_days' => 1,
                'reserve_quota_percent' => 25,
                'frequency_days' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'program_name' => 'HAZ',
                'duration_days' => 3,
                'reserve_quota_percent' => 25,
                'frequency_days' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
