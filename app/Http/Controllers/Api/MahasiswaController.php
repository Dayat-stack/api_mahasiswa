<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    // READ - GET
    public function index()
    {
        $mahasiswa = Mahasiswa::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $mahasiswa
        ]);
    }

    // CREATE - POST
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|unique:mahasiswas,nim',
            'nama' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'email' => 'required|email|unique:mahasiswas,email'
        ]);

        $mahasiswa = Mahasiswa::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data mahasiswa berhasil ditambahkan!',
            'data' => $mahasiswa
        ], 201);
    }

    // READ DETAIL - GET
    public function show(string $id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data mahasiswa tidak ditemukan!'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $mahasiswa
        ]);
    }

    // UPDATE - PUT/PATCH
    public function update(Request $request, string $id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data mahasiswa tidak ditemukan!'
            ], 404);
        }

        $validated = $request->validate([
            'nim' => [
                'required',
                Rule::unique('mahasiswas', 'nim')->ignore($mahasiswa->id)
            ],
            'nama' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('mahasiswas', 'email')->ignore($mahasiswa->id)
            ]
        ]);

        $mahasiswa->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data mahasiswa berhasil diperbarui!',
            'data' => $mahasiswa
        ]);
    }

    // DELETE - DELETE
    public function destroy(string $id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data mahasiswa tidak ditemukan!'
            ], 404);
        }

        $mahasiswa->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data mahasiswa berhasil dihapus!'
        ]);
    }
}
