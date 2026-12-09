<?php

namespace App\Http\Controllers;

use App\Models\paket;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index()
    {
        $pakets = paket::orderBy('id_paket','desc')->get();
        return view('index',compact('pakets'));
    }
    public function create()
    {
        return view('tambah');
    }
    public function simpan(Request $request)
    {
        paket::create([
            'kode_resil' => $request->kode_resil,
            'nama_pengirim' => $request->nama_pengirim,
            'tujuan_kota' => $request->tujuan_kota,
            'berat_kg' => $request->berat_kg,
            'tgl_kirim' => $request->tgl_kirim,
            'status' => $request->status ?? 'diproses',
        ]);
        return redirect('/tambah')->with('sukses','data paket berhasil ditambahkan');
    }
}
