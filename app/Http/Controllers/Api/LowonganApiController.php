<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LowonganResource;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LowonganApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Lowongan::with(['perusahaan', 'bidang']);

        if ($request->filled('q')) {
            $query->where('judul', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        $lowongan = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar lowongan berhasil diambil.',
            'data' => LowonganResource::collection($lowongan),
            'meta' => [
                'current_page' => $lowongan->currentPage(),
                'last_page' => $lowongan->lastPage(),
                'total' => $lowongan->total(),
            ],
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'perusahaan_id' => 'required|exists:perusahaan,id',
            'bidang_id' => 'required|exists:bidang,id',
            'judul' => 'required|string|max:150',
            'tipe' => 'required|in:magang,kerja',
            'lokasi' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'batas_waktu' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'data' => $validator->errors(),
            ], 422);
        }

        $lowongan = Lowongan::create($validator->validated() + ['status' => 'buka']);
        $lowongan->load(['perusahaan', 'bidang']);

        return response()->json([
            'success' => true,
            'message' => 'Lowongan berhasil ditambahkan.',
            'data' => new LowonganResource($lowongan),
        ], 201);
    }

    public function show($id)
    {
        $lowongan = Lowongan::with(['perusahaan', 'bidang'])->find($id);

        if (! $lowongan) {
            return response()->json([
                'success' => false,
                'message' => 'Lowongan tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail lowongan berhasil diambil.',
            'data' => new LowonganResource($lowongan),
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $lowongan = Lowongan::find($id);

        if (! $lowongan) {
            return response()->json([
                'success' => false,
                'message' => 'Lowongan tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'judul' => 'sometimes|required|string|max:150',
            'tipe' => 'sometimes|required|in:magang,kerja',
            'lokasi' => 'sometimes|required|string|max:150',
            'deskripsi' => 'sometimes|required|string',
            'batas_waktu' => 'sometimes|required|date',
            'status' => 'sometimes|required|in:buka,tutup',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'data' => $validator->errors(),
            ], 422);
        }

        $lowongan->update($validator->validated());
        $lowongan->load(['perusahaan', 'bidang']);

        return response()->json([
            'success' => true,
            'message' => 'Lowongan berhasil diperbarui.',
            'data' => new LowonganResource($lowongan),
        ], 200);
    }

    public function destroy($id)
    {
        $lowongan = Lowongan::find($id);

        if (! $lowongan) {
            return response()->json([
                'success' => false,
                'message' => 'Lowongan tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        $lowongan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Lowongan berhasil dihapus.',
            'data' => null,
        ], 200);
    }

    // Endpoint aturan bisnis: tutup lowongan yang sudah lewat batas waktu atau secara manual
    public function tutup($id)
    {
        $lowongan = Lowongan::find($id);

        if (! $lowongan) {
            return response()->json([
                'success' => false,
                'message' => 'Lowongan tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        $lowongan->update(['status' => 'tutup']);
        $lowongan->load(['perusahaan', 'bidang']);

        return response()->json([
            'success' => true,
            'message' => 'Status lowongan berhasil ditutup.',
            'data' => new LowonganResource($lowongan),
        ], 200);
    }
}