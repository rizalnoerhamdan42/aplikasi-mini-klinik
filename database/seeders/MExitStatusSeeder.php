<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class MExitStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("m_exit_status")->insert([
            ["id_exit_status"=>1,"exit_status" => "Pulang"  ],
            ["id_exit_status"=>2,"exit_status" => "Rujuk"  ],
            ["id_exit_status"=>3,"exit_status" => "Kabur"  ],
        ]);
    }
}