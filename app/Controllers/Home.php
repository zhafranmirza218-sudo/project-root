<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('home');
    }

    public function routing()
    {
        return view('routing');
    }

    public function controller()
    {
        $data = [
            'title' => 'Halaman Controller - Data Mahasiswa',
            'mahasiswa' => [
                [
                    'nama'  => 'pano patin',
                    'nim'   => '230101',
                    'prodi' => 'Informatika'
                ],
                [
                    'nama'  => 'Plnger ripa',
                    'nim'   => '230102',
                    'prodi' => 'Sistem Informasi'
                ],
                [
                    'nama'  => 'Paiq Aisyah',
                    'nim'   => '230103',
                    'prodi' => 'Teknik Komputer'
                ],
            ]
        ];

        return view('controller', $data);
    }

    public function view()
    {
        return view('view_page');
    }
}