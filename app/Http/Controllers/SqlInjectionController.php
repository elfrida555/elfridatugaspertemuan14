<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SqlInjectionController extends Controller
{
    public function index()
    {
        return view('sql-injection', [
            'data' => [],
            'method' => null,
            'nama' => ''
        ]);
    }

    // Contoh kode rentan SQL Injection
    public function vulnerable(Request $request)
    {
        $nama = $request->nama;

        $data = DB::select(
            "SELECT * FROM mahasiswas WHERE nama LIKE '%$nama%'"
        );

        return view('sql-injection', [
            'data' => $data,
            'method' => 'Raw SQL (Rentan)',
            'nama' => $nama
        ]);
    }

    // Contoh kode aman menggunakan parameter binding
    public function secure(Request $request)
    {
        $nama = $request->nama;

        $data = DB::select(
            "SELECT * FROM mahasiswas WHERE nama LIKE ?",
            ['%' . $nama . '%']
        );

        return view('sql-injection', [
            'data' => $data,
            'method' => 'Parameter Binding (Aman)',
            'nama' => $nama
        ]);
    }
}
