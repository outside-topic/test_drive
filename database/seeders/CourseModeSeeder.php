<?php

namespace Database\Seeders;

use App\Models\CourseMode;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseModeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        CourseMode::factory()->create([
            'name' => 'Self Paced',
            'description' => 'This is the description',
            'status' => true
        ]);

        CourseMode::factory()->create([
            'name' => 'Live Session',
            'description' => 'This is the description',
            'status' => true
        ]);

    }
}
