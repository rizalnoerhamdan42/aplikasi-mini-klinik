<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class MDepartementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("m_departements")->insert([
            [
                "id_departement" => 1,
                "departement" => "Instalasi Rawat Jalan"
            ],
            [
                "id_departement" => 2,
                "departement" => "Instalasi Rawat Inap"
            ],
            [
                "id_departement" => 3,
                "departement" => "Instalasi Gawat Darurat"
            ],
            [
                "id_departement" => 4,
                "departement" => "Instalasi Farmasi"
            ],
            [
                "id_departement" => 5,
                "departement" => "Instalasi Radiologi"
            ]
        ]);
    }
}