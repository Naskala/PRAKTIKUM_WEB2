<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $data = [
            'success' => true,
            'message' => 'Detail Data Mahasiswa/Siswa',
            'user' => [
                'nama'  => 'Muh Farhan', // <--- Ganti dengan nama lengkap kamu
                'kelas' => 'Praktikum Web 2',
                'tugas' => 'Membuat Endpoint API Sederhana'
            ]
        ];

        return response()->json($data, 200);
    }
}