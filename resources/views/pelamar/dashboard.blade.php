<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pelamar - KarirKampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-5xl mx-auto space-y-6">
        <!-- Header -->
        <div class="bg-white p-6 rounded-lg shadow flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Dashboard Pelamar</h1>
                <p class="text-sm text-gray-500">Halo, {{ Auth::user()->name }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-red-600 hover:underline">Logout</button>
            </form>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-3 rounded">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-100 text-red-800 p-3 rounded">
                <ul class="list-disc pl-5 text-sm">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- 1. Profil Pelamar -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-lg font-bold mb-4 text-gray-800">1. Profil Mahasiswa / Pelamar</h2>
            <form action="{{ route('pelamar.profil') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">NIM</label>
                    <input type="text" name="nim" value="{{ old('nim', $pelamar->nim ?? '') }}" required placeholder="251011700648" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Jurusan / Prodi</label>
                    <input type="text" name="jurusan" value="{{ old('jurusan', $pelamar->jurusan ?? '') }}" required placeholder="Sistem Informasi" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $pelamar->no_hp ?? '') }}" required placeholder="0812..." class="w-full border rounded px-3 py-2">
                </div>
                <div class="md:col-span-3">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan Profil</button>
                </div>
            </form>
        </div>

        <!-- 2. Daftar Lowongan Tersedia -->
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 mb-4">
                <h2 class="text-lg font-bold text-gray-800">2. Lowongan Tersedia</h2>
                <form method="GET" action="{{ route('pelamar.dashboard') }}" class="flex gap-2">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari posisi..." class="border rounded px-3 py-1 text-sm">
                    <button type="submit" class="bg-gray-800 text-white px-3 py-1 rounded text-sm">Cari</button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($lowongan as $item)
                    <div class="border rounded p-4 flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start">
                                <h3 class="font-bold text-lg">{{ $item->judul }}</h3>
                                <span class="text-xs px-2 py-1 rounded bg-blue-100 text-blue-800 uppercase">{{ $item->tipe }}</span>
                            </div>
                            <p class="text-sm font-medium text-gray-700">{{ $item->perusahaan->nama_perusahaan ?? 'Perusahaan' }}</p>
                            <p class="text-xs text-gray-500 mb-2">{{ $item->bidang->nama_bidang }} • {{ $item->lokasi }} • Tutup: {{ $item->batas_waktu }}</p>
                            <p class="text-sm text-gray-600 mb-4">{{ $item->deskripsi }}</p>
                        </div>

                        @if(in_array($item->id, $idSudahDilamar))
                            <button disabled class="w-full bg-gray-300 text-gray-700 py-2 rounded text-sm font-medium cursor-not-allowed">
                                Sudah Dilamar
                            </button>
                        @else
                            <form action="{{ route('pelamar.lamar', $item->id) }}" method="POST" enctype="multipart/form-data" class="space-y-2 border-t pt-3">
                                @csrf
                                <label class="block text-xs font-medium text-gray-600">Upload CV (Format PDF, maks. 2MB)</label>
                                <input type="file" name="cv" accept="application/pdf" required class="w-full text-xs border rounded p-1">
                                <button type="submit" class="w-full bg-green-600 text-white py-2 rounded text-sm hover:bg-green-700">
                                    Kirim Lamaran
                                </button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-gray-500 col-span-2">Belum ada lowongan tersedia saat ini.</p>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $lowongan->links() }}
            </div>
        </div>

        <!-- 3. Riwayat Lamaran Saya -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-lg font-bold mb-4 text-gray-800">3. Riwayat Lamaran Saya</h2>
            <table class="w-full border-collapse border border-gray-200 text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="border p-2">Lowongan</th>
                        <th class="border p-2">Perusahaan</th>
                        <th class="border p-2">CV</th>
                        <th class="border p-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatLamaran as $lamar)
                        <tr>
                            <td class="border p-2 font-medium">{{ $lamar->lowongan->judul }}</td>
                            <td class="border p-2">{{ $lamar->lowongan->perusahaan->nama_perusahaan ?? '-' }}</td>
                            <td class="border p-2">
                                <a href="{{ asset('storage/' . $lamar->cv_path) }}" target="_blank" class="text-blue-600 underline">Lihat CV</a>
                            </td>
                            <td class="border p-2">
                                <span class="px-2 py-1 rounded text-xs font-bold uppercase bg-gray-100">{{ $lamar->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="border p-4 text-center text-gray-500">Belum ada riwayat lamaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>