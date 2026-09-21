<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;

class EkstrakurikulerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ekstrakurikuler = Ekstrakurikuler::with([
            'anggota',
            'absensi',
            'pembina',
            'jadwal'
        ])->get();

        return response()->json([
            'success' => true,
            'message' => 'Data ekstrakurikuler berhasil diambil',
            'data' => $ekstrakurikuler
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ekskul' => 'required|string|max:100',
            'id_pembina'  => 'required|exists:pembina,id_pembina',
        ]);

        $ekstrakurikuler = Ekstrakurikuler::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data ekstrakurikuler berhasil ditambahkan',
            'data'    => $ekstrakurikuler
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $ekstrakurikuler = Ekstrakurikuler::with([
            'anggota',
            'absensi',
            'pembina',
            'jadwal'
        ])->find($id);

        if (!$ekstrakurikuler) {
            return response()->json([
                'success' => false,
                'message' => 'Data ekstrakurikuler tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail data ekstrakurikuler berhasil diambil',
            'data'    => $ekstrakurikuler
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $ekstrakurikuler = Ekstrakurikuler::find($id);

        if (!$ekstrakurikuler) {
            return response()->json([
                'success' => false,
                'message' => 'Data ekstrakurikuler tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'nama_ekskul' => 'sometimes|required|string|max:100',
            'id_pembina'  => 'sometimes|required|exists:pembina,id_pembina',
        ]);

        $ekstrakurikuler->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data ekstrakurikuler berhasil diupdate',
            'data'    => $ekstrakurikuler
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $ekstrakurikuler = Ekstrakurikuler::find($id);

        if (!$ekstrakurikuler) {
            return response()->json([
                'success' => false,
                'message' => 'Data ekstrakurikuler tidak ditemukan'
            ], 404);
        }

        $ekstrakurikuler->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data ekstrakurikuler berhasil dihapus'
        ], 200);
    }
}