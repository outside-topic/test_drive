<?php

namespace Database\Seeders;

use App\Models\Accreditation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AccreditationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Accreditation::create([
            'title' => "ASIC - UK",
            'logo' => "images/asic.png",
            'url' => 'https://asic.uk',
            'description' => 'This is a description content',
            'status' => true
        ]);

        Accreditation::create([
            'title' => "AAA - UK",
            'logo' => "images/iso.png",
            'url' => 'https://aaa.uk',
            'description' => 'This is a description content',
            'status' => true
        ]);
    }
}
