<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensi = Absensi::with(['siswa', 'ekstrakurikuler'])->get();

        return view('absensi.index', compact('absensi'));
    }

    public function create()
    {
        $siswa = Siswa::all();
        $ekstrakurikuler = Ekstrakurikuler::all();

        return view('absensi.create', compact('siswa', 'ekstrakurikuler'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required',
            'id_ekskul' => 'required',
            'tanggal' => 'required|date',
            'status_hadir' => 'required',
        ]);

        Absensi::create([
            'id_siswa' => $request->id_siswa,
            'id_ekskul' => $request->id_ekskul,
            'tanggal' => $request->tanggal,
            'status_hadir' => $request->status_hadir,
        ]);

        return redirect()->route('absensi.index')
            ->with('success', 'Data absensi berhasil ditambahkan.');
    }

    public function show(Absensi $absensi)
    {
        $absensi->load(['siswa', 'ekstrakurikuler']);

        return view('absensi.show', compact('absensi'));
    }

    public function edit(Absensi $absensi)
    {
        $siswa = Siswa::all();
        $ekstrakurikuler = Ekstrakurikuler::all();

        return view('absensi.edit', compact(
            'absensi',
            'siswa',
            'ekstrakurikuler'
        ));
    }

    public function update(Request $request, Absensi $absensi)
    {
        $request->validate([
            'id_siswa' => 'required',
            'id_ekskul' => 'required',
            'tanggal' => 'required|date',
            'status_hadir' => 'required',
        ]);

        $absensi->update([
            'id_siswa' => $request->id_siswa,
            'id_ekskul' => $request->id_ekskul,
            'tanggal' => $request->tanggal,
            'status_hadir' => $request->status_hadir,
        ]);

        return redirect()->route('absensi.index')
            ->with('success', 'Data absensi berhasil diubah.');
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();

        return redirect()->route('absensi.index')
            ->with('success', 'Data absensi berhasil dihapus.');
    }
}