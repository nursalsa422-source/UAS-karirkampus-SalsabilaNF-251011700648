<?php

namespace App\Http\Controllers\Perusahaan;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerusahaanController extends Controller
{
    public function index()
    {
        // Tutup otomatis lowongan yang sudah lewat batas_waktu
        Lowongan::where('status', 'buka')
            ->whereDate('batas_waktu', '<', now()->toDateString())
            ->update(['status' => 'tutup']);

        $perusahaan = Perusahaan::where('user_id', Auth::id())->first();
        $bidang = Bidang::all();
        $lowongan = $perusahaan
            ? Lowongan::with(['bidang', 'lamaran.pelamar.user'])
                ->where('perusahaan_id', $perusahaan->id)
                ->latest()
                ->get()
            : collect();

        return view('perusahaan.dashboard', compact('perusahaan', 'bidang', 'lowongan'));
    }

    public function simpanProfil(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:150',
            'alamat' => 'required|string',
            'website' => 'nullable|string|max:150',
            'deskripsi' => 'nullable|string',
        ]);

        Perusahaan::updateOrCreate(
            ['user_id' => Auth::id()],
            $request->only(['nama_perusahaan', 'alamat', 'website', 'deskripsi'])
        );

        return back()->with('success', 'Profil perusahaan berhasil disimpan.');
    }

    public function storeLowongan(Request $request)
    {
        $perusahaan = Perusahaan::where('user_id', Auth::id())->first();
        if (! $perusahaan) {
            return back()->with('error', 'Lengkapi profil perusahaan terlebih dahulu sebelum membuat lowongan.');
        }

        $request->validate([
            'bidang_id' => 'required|exists:bidang,id',
            'judul' => 'required|string|max:150',
            'tipe' => 'required|in:kerja,magang',
            'lokasi' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'batas_waktu' => 'required|date|after_or_equal:today',
        ]);

        Lowongan::create([
            'perusahaan_id' => $perusahaan->id,
            'bidang_id' => $request->bidang_id,
            'judul' => $request->judul,
            'tipe' => $request->tipe,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'batas_waktu' => $request->batas_waktu,
            'status' => 'buka',
        ]);

        return back()->with('success', 'Lowongan baru berhasil dipublikasikan.');
    }

    public function updateStatusLamaran(Request $request, Lamaran $lamaran)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,diterima,ditolak',
        ]);

        $lamaran->update(['status' => $request->status]);

        return back()->with('success', 'Status lamaran berhasil diperbarui.');
    }
}