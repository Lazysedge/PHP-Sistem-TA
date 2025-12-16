<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\PenetapanPenguji;
use App\Models\DetailPenguji;
use Illuminate\Http\Request;

class PenetapanPengujiController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::first(); // contoh, nanti dari auth
        $dosen = Dosen::all();

        return view('penetapan.index', compact('mahasiswa', 'dosen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_ujian' => 'required|date',
            'penguji' => 'required|array|min:2'
        ]);

        $penetapan = PenetapanPenguji::create([
            'mahasiswa_id' => 1,
            'tanggal_ujian' => $request->tanggal_ujian,
            'status' => 'Ditetapkan'
        ]);

        foreach ($request->penguji as $dosenId) {
            DetailPenguji::create([
                'penetapan_id' => $penetapan->id,
                'dosen_id' => $dosenId
            ]);
        }

        return redirect()->back()->with('success', 'Penetapan berhasil disimpan');
    }
}
