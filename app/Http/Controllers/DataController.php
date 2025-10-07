<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataController extends Controller
{
    // Menampilkan form daftar tamu
    public function form() {
        return view('daftar'); 
    }

    // Proses data tamu dan simpan ke session
    public function proses(Request $request) {
        $nama = $request->input('nama');
        $umur = $request->input('umur');
        $alamat = $request->input('alamat');

        // Ambil data lama dari session
        $tamu = session()->get('tamu', []);

        // Tambahkan data baru
        $tamu[] = [
            'nama' => $nama,
            'umur' => $umur,
            'alamat' => $alamat
        ];

        // Simpan kembali ke session
        session(['tamu' => $tamu]);

        return redirect('/daftar-tamu');
    }

    // Menampilkan daftar tamu
    public function daftar() {
        // Ambil semua data tamu dari session
        $tamu = session()->get('tamu', []);

        return view('daftar_tamu', compact('tamu'));
    }
}
