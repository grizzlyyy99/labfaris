<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    \App\Models\Category::create(['name' => 'Elektronik']);
    \App\Models\Category::create(['name' => 'Furniture']);
    
    \App\Models\Room::create(['room_name' => 'Lab Komputer 1']);
    \App\Models\Room::create(['room_name' => 'Lab Multimedia']);
}
}
