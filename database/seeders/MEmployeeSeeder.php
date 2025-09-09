<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MEmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $maleNames   = ['Andi', 'Budi', 'Cahyo', 'Dedi', 'Eko', 'Fajar', 'Galih', 'Hendra'];
        $femaleNames = ['Ayu', 'Bella', 'Citra', 'Dewi', 'Eka', 'Fitri', 'Gita', 'Hana'];

        // ambil id gender (gunakan nama jika mau lebih aman)
        $genderFemaleId = DB::table('m_genders')->where('id_gender', 1)->value('id_gender');
        $genderMaleId   = DB::table('m_genders')->where('id_gender', 2)->value('id_gender');

        $employeeTypeId = DB::table('m_employee_types')->where('id_employee_type', 1)->value('id_employee_type');

        $data = [];

        // cari id terakhir dari tabel employees (agar tidak bentrok bila manual)
        $i = DB::table('m_employees')->max('id_employee') ?? 0;

        // Ambil semua poli dari DB
        $rooms = DB::table('m_rooms')->get();

        foreach ($rooms as $room) {
            $parts = $this->getDoctorTitleParts($room->room);
            $prefix = $parts['prefix']; // ex: 'dr.' or 'drg.'
            $suffix = $parts['suffix']; // ex: 'Sp.A' or '' (empty)

            // nama laki-laki
            $randomMale = $maleNames[array_rand($maleNames)];
            $fullNameMale = trim($prefix . ' ' . $randomMale) . ($suffix ? ', ' . $suffix : '');

            $data[] = [
                'id_employee'           => ++$i,
                'name'                  => $fullNameMale,
                'fk_id_employee_type'   => $employeeTypeId,
                'fk_id_gender'          => $genderMaleId,
            ];

            // nama perempuan
            $randomFemale = $femaleNames[array_rand($femaleNames)];
            $fullNameFemale = trim($prefix . ' ' . $randomFemale) . ($suffix ? ', ' . $suffix : '');

            $data[] = [
                'id_employee'           => ++$i,
                'name'                  => $fullNameFemale,
                'fk_id_employee_type'   => $employeeTypeId,
                'fk_id_gender'          => $genderFemaleId,
            ];
        }

        DB::table('m_employees')->insert($data);
    }

    /**
     * Kembalikan prefix & suffix berdasarkan nama room.
     * Menggunakan stripos supaya kompatibel PHP 7.4
     *
     * @return array ['prefix' => 'dr.', 'suffix' => 'Sp.A']
     */
    private function getDoctorTitleParts(string $room): array
    {
        $r = $room;

        // default
        $prefix = 'dr.';
        $suffix = '';

        if (stripos($r, 'gigi') !== false) {
            $prefix = 'drg.';
            $suffix = '';
        } elseif (stripos($r, 'anak') !== false) {
            $prefix = 'dr.';
            $suffix = 'Sp.A';
        } elseif (stripos($r, 'kandungan') !== false) {
            $prefix = 'dr.';
            $suffix = 'Sp.OG';
        } elseif (stripos($r, 'bedah') !== false) {
            $prefix = 'dr.';
            $suffix = 'Sp.B';
        } elseif (stripos($r, 'saraf') !== false) {
            $prefix = 'dr.';
            $suffix = 'Sp.S';
        } elseif (stripos($r, 'jantung') !== false) {
            $prefix = 'dr.';
            $suffix = 'Sp.JP';
        } elseif (stripos($r, 'mata') !== false) {
            $prefix = 'dr.';
            $suffix = 'Sp.M';
        } elseif (stripos($r, 'tht') !== false) {
            $prefix = 'dr.';
            $suffix = 'Sp.THT-KL';
        } elseif (stripos($r, 'kulit') !== false) {
            $prefix = 'dr.';
            $suffix = 'Sp.KK';
        } elseif (stripos($r, 'psikiatri') !== false) {
            $prefix = 'dr.';
            $suffix = 'Sp.KJ';
        } elseif (stripos($r, 'rehabilitasi') !== false) {
            $prefix = 'dr.';
            $suffix = 'Sp.KFR';
        } elseif (stripos($r, 'gizi') !== false) {
            $prefix = 'dr.';
            $suffix = 'Sp.GK';
        } else {
            // default tetap dr. tanpa suffix
            $prefix = 'dr.';
            $suffix = '';
        }

        return ['prefix' => $prefix, 'suffix' => $suffix];
    }
}