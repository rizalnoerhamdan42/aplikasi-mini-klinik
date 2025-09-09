<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class MEmployeeTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('m_employee_types')->insert([
            [
                "id_employee_type" => 1,
                "employee_type" => "Dokter",
            ],
            [
                "id_employee_type" => 2,
                "employee_type" => "Perawat",
            ],
            [
                "id_employee_type" => 3,
                "employee_type" => "Apoteker ",
            ],
            [
                "id_employee_type" => 4,
                "employee_type" => "Fisioterapis ",
            ],
            [
                "id_employee_type" => 5,
                "employee_type" => "Adnministrasi",
            ],

        ]);
    }
}