<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MGenderSeeder extends Seeder
{
  
    public function run(): void
    {
        DB::table("m_genders")->insert([
            ["id_gender"=>1,"gender" => "Perempuan" , "gender_initial" => "P" ],
            ["id_gender"=>2,"gender" => "Laki-laki" , "gender_initial" => "L"],
        ]);
    }
}