<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BidangController extends Controller
{
    public function index()
    {
        $bidang = Bidang::latest()->get();
        return view('admin.bidang.index', compact('bidang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bidang' => 'required|string|max:100|unique:bidang,nama_bidang',
        ]);

        Bidang::create([
            'nama_bidang' => $request->nama_bidang,
            'slug' => Str::slug($request->nama_bidang),
        ]);

        return back()->with('success', 'Bidang berhasil ditambahkan.');
    }

    public function update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'nama_bidang' => 'required|string|max:100|unique:bidang,nama_bidang,' . $bidang->id,
        ]);

        $bidang->update([
            'nama_bidang' => $request->nama_bidang,
            'slug' => Str::slug($request->nama_bidang),
        ]);

        return back()->with('success', 'Bidang berhasil diperbarui.');
    }

    public function destroy(Bidang $bidang)
    {
        if ($bidang->lowongan()->exists()) {
            return back()->with('error', 'Bidang tidak bisa dihapus karena masih dipakai oleh lowongan.');
        }

        $bidang->delete();
        return back()->with('success', 'Bidang berhasil dihapus.');
    }
}