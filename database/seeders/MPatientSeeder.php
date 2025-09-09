<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MPatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patients = [];

        // Daftar alamat random Indonesia
        $addresses = [
            'Jl. Merdeka No. 10, Jakarta Pusat',
            'Jl. Diponegoro No. 25, Bandung',
            'Jl. Sudirman No. 45, Yogyakarta',
            'Jl. Gatot Subroto No. 88, Medan',
            'Jl. Ahmad Yani No. 12, Surabaya',
            'Jl. Gajah Mada No. 33, Semarang',
            'Jl. Malioboro No. 5, Yogyakarta',
            'Jl. Sisingamangaraja No. 22, Denpasar',
            'Jl. Basuki Rahmat No. 14, Malang',
            'Jl. Hasanuddin No. 9, Makassar',
        ];

        // Nama-nama Indonesia (perempuan & laki-laki)
        $femaleNames = [
            'Ayu Lestari', 'Dewi Kartika', 'Siti Nurhaliza', 'Fitri Handayani', 
            'Ratna Sari', 'Maya Wulandari', 'Putri Andini', 'Intan Permata',
            'Rina Marlina', 'Nina Anjani'
        ];

        $maleNames = [
            'Budi Santoso', 'Agus Setiawan', 'Joko Prabowo', 'Andi Saputra',
            'Rizky Ramadhan', 'Hendra Gunawan', 'Dedi Firmansyah', 'Arif Kurniawan',
            'Fajar Nugroho', 'Ilham Pratama'
        ];

        for ($i = 1; $i <= 10; $i++) {
            $gender = ($i % 2 == 0) ? 1 : 2; // 1 = Perempuan, 2 = Laki-laki

            $patients[] = [
                'nik' => str_pad((string)rand(1000000000000000, 9999999999999999), 16, '0', STR_PAD_LEFT),
                'medical_record_number' => str_pad($i, 6, '0', STR_PAD_LEFT),
                'name' => $gender == 1 
                    ? $femaleNames[array_rand($femaleNames)] 
                    : $maleNames[array_rand($maleNames)],
                'fk_id_gender' => $gender,
                'birth_date' => now()->subYears(rand(1, 70))->format('Y-m-d'),
                'phone' => '08' . rand(100000000, 999999999),
                'address' => $addresses[array_rand($addresses)],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('m_patients')->insert($patients);
    }
}