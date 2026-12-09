<?php

namespace App\Http\Controllers;

use App\Models\paket;
use Illuminate\Http\Request;

use function Laravel\Prompts\warning;

class PaketController extends Controller
{
    public function tambah()
    {
        return view('index');
    }
    public function index()
    {
        $pakets = paket::orderBy('id_paket','desc')->get();
        return view('index',compact('pakets'));
    }
    public function create()
    {
        return view('tambah');
    }
    public function paket(Request $request)
    {
        $request->validate([
            'kode_resi' => ['required|unique:tb_paket,kode_resi'],
            'nama_pengirim' => ['required'],
            'tujuan_kota' => ['required'],
            'berat_kg' => ['required'],
            'tgl_kirim' => ['required|integer|min:1']
        ]);
        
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
    public function hapus()
    {
        
    }
}
