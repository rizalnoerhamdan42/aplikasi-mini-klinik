<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class MRoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departement_id = DB::table('m_departements')->where('id_departement', 1)->value('id_departement');
        
        $polyName = [
            'Medical Check Up',
            'Poli Umum',
            'Poli Gigi',
            'Poli Anak',
            'Poli Kandungan',
            'Poli Bedah',
            'Poli Saraf',
            'Poli Jantung',
            'Poli Mata',
            'Poli THT',
            'Poli Kulit & Kelamin',
            'Poli Psikiatri',
            'Poli Rehabilitasi Medik',
            'Poli Gizi',
            'Poli Lansia',
            'Poli TB & DOTS',
        ];

        $data = [];
       
        foreach ($polyName as $room) {
            $data[] = [
                
                'room'       => $room,
                'fk_id_departement'  => $departement_id 
            ];
        }

        DB::table('m_rooms')->insert($data);

    }
}