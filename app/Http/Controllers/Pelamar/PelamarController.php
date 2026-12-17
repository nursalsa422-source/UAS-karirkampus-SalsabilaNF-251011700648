<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\Pelamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelamarController extends Controller
{
    public function index(Request $request)
    {
        $pelamar = Pelamar::where('user_id', Auth::id())->first();

        $query = Lowongan::with(['perusahaan', 'bidang'])
            ->where('status', 'buka')
            ->whereDate('batas_waktu', '>=', now()->toDateString());

        if ($request->filled('q')) {
            $query->where('judul', 'like', '%' . $request->q . '%');
        }

        $lowongan = $query->latest()->paginate(6)->withQueryString();

        $riwayatLamaran = $pelamar
            ? Lamaran::with(['lowongan.perusahaan'])
                ->where('pelamar_id', $pelamar->id)
                ->latest()
                ->get()
            : collect();

        $idSudahDilamar = $riwayatLamaran->pluck('lowongan_id')->toArray();

        return view('pelamar.dashboard', compact('pelamar', 'lowongan', 'riwayatLamaran', 'idSudahDilamar'));
    }

    public function simpanProfil(Request $request)
    {
        $request->validate([
            'nim' => 'required|string|max:30',
            'jurusan' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
        ]);

        Pelamar::updateOrCreate(
            ['user_id' => Auth::id()],
            $request->only(['nim', 'jurusan', 'no_hp'])
        );

        return back()->with('success', 'Profil pelamar berhasil disimpan.');
    }

    public function lamar(Request $request, Lowongan $lowongan)
    {
        $pelamar = Pelamar::where('user_id', Auth::id())->first();
        if (! $pelamar) {
            return back()->with('error', 'Lengkapi profil pelamar terlebih dahulu sebelum melamar.');
        }

        // Aturan bisnis: cek apakah sudah pernah melamar lowongan ini
        $sudahMelamar = Lamaran::where('pelamar_id', $pelamar->id)
            ->where('lowongan_id', $lowongan->id)
            ->exists();

        if ($sudahMelamar) {
            return back()->with('error', 'Anda sudah pernah melamar lowongan ini.');
        }

        $request->validate([
            'cv' => 'required|file|mimes:pdf|max:2048',
        ]);

        $cvPath = $request->file('cv')->store('cv_pelamar', 'public');

        Lamaran::create([
            'lowongan_id' => $lowongan->id,
            'pelamar_id' => $pelamar->id,
            'cv_path' => $cvPath,
            'status' => 'menunggu',
        ]);

        return back()->with('success', 'Lamaran dan CV berhasil dikirim!');
    }
}