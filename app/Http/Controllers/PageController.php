<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function dashboard(Request $request)
    {
        $username = $request->input('username', 'Firsandi');

        $jadwal = [
            'Monday' => [
                ['mata_kuliah' => 'Metodologi Penelitian', 'jam' => '10:40 - 12:20', 'ruang' => 'A3.3 - Gedung 24A', 'jenis' => 'Kuliah'],
            ],
            'Tuesday' => [
                ['mata_kuliah' => 'Pemrograman SQL', 'jam' => '07:00 - 08:40', 'ruang' => 'A3.4 - Gedung 24A', 'jenis' => 'Kuliah'],
                ['mata_kuliah' => 'Manajemen dan Kewirausahaan', 'jam' => '08:50 - 10:30', 'ruang' => 'C 2.3 - Gedung 24C', 'jenis' => 'Kuliah'],
                ['mata_kuliah' => 'Enterprise Architecture', 'jam' => '12:30 - 14:10', 'ruang' => 'A3.3 - Gedung 24A', 'jenis' => 'Kuliah'],
            ],
            'Wednesday' => [
                ['mata_kuliah' => 'Tata Kelola TI', 'jam' => '07:00 - 08:40', 'ruang' => 'A3.1 - Perpustakaan Gedung 2', 'jenis' => 'Kuliah'],
                ['mata_kuliah' => 'Manajemen Proyek TI', 'jam' => '08:50 - 10:30', 'ruang' => 'A3.3 - Gedung 24A', 'jenis' => 'Kuliah'],
                ['mata_kuliah' => 'Pemrograman SQL (Praktikum)', 'jam' => '18:00 - 21:40', 'ruang' => 'B1 - Gedung 24A', 'jenis' => 'Praktikum'],
            ],
            'Thursday' => [
                ['mata_kuliah' => 'UI/UX Desain', 'jam' => '08:50 - 10:30', 'ruang' => 'C 2.4 - Gedung 24A', 'jenis' => 'Kuliah'],
                ['mata_kuliah' => 'Pemrograman Berbasis Web', 'jam' => '10:40 - 12:20', 'ruang' => 'A3.4 - Gedung 24A', 'jenis' => 'Kuliah'],
                ['mata_kuliah' => 'Administrasi Sistem', 'jam' => '12:30 - 14:10', 'ruang' => 'A3.4 - Gedung 24A', 'jenis' => 'Kuliah'],
            ],
            'Friday' => [
                ['mata_kuliah' => 'UI/UX Desain (Praktikum)', 'jam' => '08:50 - 10:30', 'ruang' => 'A3.4 - Gedung 24A', 'jenis' => 'Praktikum'],
                ['mata_kuliah' => 'Pemrograman Berbasis Web (Praktikum)', 'jam' => '10:40 - 12:20', 'ruang' => 'A3.4 - Gedung 24A', 'jenis' => 'Praktikum'],
            ],
        ];

        $hariIni = date('l'); 
        $jadwalHariIni = $jadwal[$hariIni] ?? [];

        

        $ringkasanMingguan = collect($jadwal)->map(fn($list) => count($list))->toArray();

        return view('dashboard', compact('username','hariIni','jadwalHariIni','ringkasanMingguan'));
    }

    public function profile(Request $request)
    {
        $username = $request->query('username');

        return view('profile', compact('username'));
    }

    public function pengelolaan()
{
    $kehadiranKelas = [
        ['kelas'=>'A','mata_kuliah'=>'Pemrograman SQL','jenis'=>'Praktikum','hadir'=>7,'sakit'=>0,'ijin'=>0,'alpha'=>3],
        ['kelas'=>'A','mata_kuliah'=>'Pemrograman Berbasis Web','jenis'=>'Praktikum','hadir'=>10,'sakit'=>0,'ijin'=>0,'alpha'=>0],
        ['kelas'=>'B','mata_kuliah'=>'UI/UX Desain','jenis'=>'Praktikum','hadir'=>10,'sakit'=>0,'ijin'=>0,'alpha'=>0],
        ['kelas'=>'C','mata_kuliah'=>'Metodologi Penelitian','jenis'=>'Tatap Muka','hadir'=>10,'sakit'=>0,'ijin'=>0,'alpha'=>0],
        ['kelas'=>'A','mata_kuliah'=>'Enterprise Architecture','jenis'=>'Tatap Muka','hadir'=>9,'sakit'=>0,'ijin'=>0,'alpha'=>1],
        ['kelas'=>'A','mata_kuliah'=>'Manajemen dan Kewirausahaan','jenis'=>'Tatap Muka','hadir'=>9,'sakit'=>0,'ijin'=>0,'alpha'=>1],
        ['kelas'=>'A','mata_kuliah'=>'Tata Kelola TI','jenis'=>'Tatap Muka','hadir'=>8,'sakit'=>1,'ijin'=>0,'alpha'=>1],
        ['kelas'=>'A','mata_kuliah'=>'Manajemen Proyek TI','jenis'=>'Tatap Muka','hadir'=>10,'sakit'=>0,'ijin'=>0,'alpha'=>0],
    ];

    foreach ($kehadiranKelas as &$k) {
        $total = ($k['hadir'] + $k['sakit'] + $k['ijin'] + $k['alpha']) ?: 0;
        $k['persentase'] = $total ? ($k['hadir'] / $total) * 100 : 0;
    }
    unset($k);

    $jadwal = [
        'Monday' => [['mata_kuliah'=>'Metodologi Penelitian','jam'=>'10:40 - 12:20','ruang'=>'A3.3 - Gedung 24A','jenis'=>'Kuliah']],
        'Tuesday' => [
            ['mata_kuliah'=>'Pemrograman SQL','jam'=>'07:00 - 08:40','ruang'=>'A3.4 - Gedung 24A','jenis'=>'Kuliah'],
            ['mata_kuliah'=>'Manajemen dan Kewirausahaan','jam'=>'08:50 - 10:30','ruang'=>'C 2.3 - Gedung 24C','jenis'=>'Kuliah'],
            ['mata_kuliah'=>'Enterprise Architecture','jam'=>'12:30 - 14:10','ruang'=>'A3.3 - Gedung 24A','jenis'=>'Kuliah'],
        ],
        'Wednesday' => [
            ['mata_kuliah'=>'Tata Kelola TI','jam'=>'07:00 - 08:40','ruang'=>'A3.1 - Perpustakaan Gedung 2','jenis'=>'Kuliah'],
            ['mata_kuliah'=>'Manajemen Proyek TI','jam'=>'08:50 - 10:30','ruang'=>'A3.3 - Gedung 24A','jenis'=>'Kuliah'],
            ['mata_kuliah'=>'Pemrograman SQL (Praktikum)','jam'=>'18:00 - 21:40','ruang'=>'B1 - Gedung 24A','jenis'=>'Praktikum'],
        ],
        'Thursday' => [
            ['mata_kuliah'=>'UI/UX Desain','jam'=>'08:50 - 10:30','ruang'=>'C 2.4 - Gedung 24A','jenis'=>'Kuliah'],
            ['mata_kuliah'=>'Pemrograman Berbasis Web','jam'=>'10:40 - 12:20','ruang'=>'A3.4 - Gedung 24A','jenis'=>'Kuliah'],
            ['mata_kuliah'=>'Administrasi Sistem','jam'=>'12:30 - 14:10','ruang'=>'A3.4 - Gedung 24A','jenis'=>'Kuliah'],
        ],
        'Friday' => [
            ['mata_kuliah'=>'UI/UX Desain (Praktikum)','jam'=>'08:50 - 10:30','ruang'=>'A3.4 - Gedung 24A','jenis'=>'Praktikum'],
            ['mata_kuliah'=>'Pemrograman Berbasis Web (Praktikum)','jam'=>'10:40 - 12:20','ruang'=>'A3.4 - Gedung 24A','jenis'=>'Praktikum'],
        ],
    ];

    // Mapping nama hari Inggris → Indonesia
    $hariMap = ['Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat'];
    $jadwalMingguan = [];
    foreach ($jadwal as $dayEn => $list) {
        $hariId = $hariMap[$dayEn] ?? $dayEn;
        foreach ($list as $item) {
            $jadwalMingguan[] = array_merge(['hari'=>$hariId], $item);
        }
    }

    // Kirim data ke view pengelolaan.blade.php
    return view('pengelolaan', compact('kehadiranKelas','jadwalMingguan'));
}


    


}

