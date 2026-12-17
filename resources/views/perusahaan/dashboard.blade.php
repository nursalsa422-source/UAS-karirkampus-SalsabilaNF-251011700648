<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Perusahaan - KarirKampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-5xl mx-auto space-y-6">
        <!-- Header -->
        <div class="bg-white p-6 rounded-lg shadow flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Dashboard Perusahaan</h1>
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

        <!-- 1. Form Profil Perusahaan -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-lg font-bold mb-4 text-gray-800">1. Profil Perusahaan</h2>
            <form action="{{ route('perusahaan.profil') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Perusahaan</label>
                    <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan', $perusahaan->nama_perusahaan ?? '') }}" required class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Website (Opsional)</label>
                    <input type="text" name="website" value="{{ old('website', $perusahaan->website ?? '') }}" placeholder="https://..." class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Alamat Lengkap</label>
                    <input type="text" name="alamat" value="{{ old('alamat', $perusahaan->alamat ?? '') }}" required class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Deskripsi Singkat</label>
                    <input type="text" name="deskripsi" value="{{ old('deskripsi', $perusahaan->deskripsi ?? '') }}" class="w-full border rounded px-3 py-2">
                </div>
                <div class="md:col-span-2">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan Profil</button>
                </div>
            </form>
        </div>

        <!-- 2. Form Buat Lowongan Baru -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-lg font-bold mb-4 text-gray-800">2. Pasang Lowongan Baru</h2>
            <form action="{{ route('perusahaan.lowongan.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Judul Posisi</label>
                    <input type="text" name="judul" placeholder="Contoh: Junior Web Developer" required class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Bidang Pekerjaan</label>
                    <select name="bidang_id" required class="w-full border rounded px-3 py-2">
                        <option value="">-- Pilih Bidang --</option>
                        @foreach($bidang as $b)
                            <option value="{{ $b->id }}">{{ $b->nama_bidang }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tipe</label>
                    <select name="tipe" required class="w-full border rounded px-3 py-2">
                        <option value="magang">Magang</option>
                        <option value="kerja">Kerja Penuh Waktu</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Lokasi</label>
                    <input type="text" name="lokasi" placeholder="Contoh: Jakarta Timur" required class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Batas Waktu Lamar</label>
                    <input type="date" name="batas_waktu" required class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Deskripsi & Kualifikasi</label>
                    <input type="text" name="deskripsi" placeholder="Syarat singkat pelamar..." required class="w-full border rounded px-3 py-2">
                </div>
                <div class="md:col-span-2">
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">+ Publikasikan Lowongan</button>
                </div>
            </form>
        </div>

        <!-- 3. Daftar Lowongan & Pelamar Masuk -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-lg font-bold mb-4 text-gray-800">3. Lowongan Saya & Pelamar Masuk</h2>
            @forelse($lowongan as $item)
                <div class="border rounded p-4 mb-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-bold text-lg">{{ $item->judul }} <span class="text-xs px-2 py-1 rounded bg-gray-200 uppercase">{{ $item->tipe }}</span></h3>
                            <p class="text-sm text-gray-600">{{ $item->bidang->nama_bidang }} • {{ $item->lokasi }} • Tutup: {{ $item->batas_waktu }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs rounded font-bold {{ $item->status == 'buka' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ strtoupper($item->status) }}
                        </span>
                    </div>

                    <div class="mt-3 pt-3 border-t">
                        <p class="text-sm font-semibold mb-2">Pelamar Masuk ({{ $item->lamaran->count() }}):</p>
                        @forelse($item->lamaran as $lamar)
                            <div class="flex justify-between items-center bg-gray-50 p-2 rounded mb-2 text-sm">
                                <div>
                                    <span class="font-medium">{{ $lamar->pelamar->user->name }}</span>
                                    (NIM: {{ $lamar->pelamar->nim }} - {{ $lamar->pelamar->jurusan }})
                                    — <a href="{{ asset('storage/' . $lamar->cv_path) }}" target="_blank" class="text-blue-600 underline">Lihat CV</a>
                                </div>
                                <form action="{{ route('perusahaan.lamaran.status', $lamar->id) }}" method="POST" class="flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="border rounded px-2 py-1 text-xs">
                                        @foreach(['menunggu', 'diproses', 'diterima', 'ditolak'] as $st)
                                            <option value="{{ $st }}" {{ $lamar->status == $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="bg-gray-800 text-white px-2 py-1 rounded text-xs">Update</button>
                                </form>
                            </div>
                        @empty
                            <p class="text-xs text-gray-500">Belum ada pelamar untuk lowongan ini.</p>
                        @endforelse
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada lowongan yang dibuat.</p>
            @endforelse
        </div>
    </div>
</body>
</html>