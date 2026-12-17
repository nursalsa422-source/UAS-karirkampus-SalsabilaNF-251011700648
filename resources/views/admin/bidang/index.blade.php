<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Bidang - Admin KarirKampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Kelola Bidang Pekerjaan</h1>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-red-600 hover:underline">Logout</button>
            </form>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        <!-- Form Tambah Bidang -->
        <form action="{{ route('admin.bidang.store') }}" method="POST" class="flex gap-2 mb-6">
            @csrf
            <input type="text" name="nama_bidang" placeholder="Nama bidang baru (misal: Teknologi Informasi)" required
                   class="flex-1 border rounded px-3 py-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Tambah
            </button>
        </form>

        <!-- Tabel Daftar Bidang -->
        <table class="w-full border-collapse border border-gray-200 text-left">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border p-2 w-12">No</th>
                    <th class="border p-2">Nama Bidang</th>
                    <th class="border p-2">Slug</th>
                    <th class="border p-2 w-48">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bidang as $item)
                <tr>
                    <td class="border p-2">{{ $loop->iteration }}</td>
                    <td class="border p-2">
                        <form action="{{ route('admin.bidang.update', $item->id) }}" method="POST" class="flex gap-1">
                            @csrf
                            @method('PUT')
                            <input type="text" name="nama_bidang" value="{{ $item->nama_bidang }}" class="border rounded px-2 py-1 text-sm w-full">
                            <button type="submit" class="bg-yellow-500 text-white px-2 py-1 rounded text-xs">Simpan</button>
                        </form>
                    </td>
                    <td class="border p-2 text-gray-500 text-sm">{{ $item->slug }}</td>
                    <td class="border p-2">
                        <form action="{{ route('admin.bidang.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus bidang ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-xs">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="border p-4 text-center text-gray-500">Belum ada data bidang.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>