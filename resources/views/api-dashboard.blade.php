<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Lowongan (API) - KarirKampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-5xl mx-auto space-y-6">
        <div class="bg-white p-6 rounded-lg shadow flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Daftar Lowongan (Integrasi API v1)</h1>
                <p class="text-sm text-gray-500">Data diambil secara dinamis dari <code>/api/v1/lowongan</code> via <code>fetch()</code></p>
            </div>
            <button onclick="loadLowongan()" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                Refresh Data
            </button>
        </div>

        <!-- Indikator Loading -->
        <div id="loading" class="text-center py-8 text-gray-600 font-medium">
            Memuat data dari API...
        </div>

        <!-- Pesan Error -->
        <div id="error" class="hidden bg-red-100 text-red-800 p-4 rounded"></div>

        <!-- Container Data -->
        <div id="list-lowongan" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>
    </div>

    <script>
        async function loadLowongan() {
            const loadingEl = document.getElementById('loading');
            const errorEl = document.getElementById('error');
            const listEl = document.getElementById('list-lowongan');

            loadingEl.classList.remove('hidden');
            errorEl.classList.add('hidden');
            listEl.innerHTML = '';

            try {
                const res = await fetch('/api/v1/lowongan');
                if (!res.ok) throw new Error('Gagal mengambil data (HTTP ' + res.status + ')');

                const json = await res.json();
                loadingEl.classList.add('hidden');

                if (!json.data || json.data.length === 0) {
                    listEl.innerHTML = '<p class="text-gray-500 col-span-2 text-center">Belum ada lowongan tersedia.</p>';
                    return;
                }

                json.data.forEach(item => {
                    listEl.innerHTML += `
                        <div class="bg-white p-5 rounded-lg shadow border">
                            <div class="flex justify-between items-start mb-2">
                                <h2 class="font-bold text-lg text-gray-800">${item.judul}</h2>
                                <span class="text-xs px-2 py-1 rounded uppercase font-semibold ${item.status === 'buka' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                    ${item.status}
                                </span>
                            </div>
                            <p class="text-sm font-medium text-blue-700">${item.perusahaan ?? '-'}</p>
                            <p class="text-xs text-gray-500 mb-3">${item.bidang ?? '-'} • ${item.tipe.toUpperCase()} • ${item.lokasi} • Tutup: ${item.batas_waktu}</p>
                            <p class="text-sm text-gray-600">${item.deskripsi}</p>
                        </div>
                    `;
                });
            } catch (err) {
                loadingEl.classList.add('hidden');
                errorEl.textContent = 'Terjadi kesalahan: ' + err.message;
                errorEl.classList.remove('hidden');
            }
        }

        document.addEventListener('DOMContentLoaded', loadLowongan);
    </script>
</body>
</html>