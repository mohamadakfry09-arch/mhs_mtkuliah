<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Manajemen Mahasiswa - Akademik</title>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-6xl mx-auto bg-white p-8 rounded-xl shadow-lg">
        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <h2 class="text-3xl font-extrabold text-gray-800">Daftar Mahasiswa</h2>
            <div class="flex gap-4">
                <a href="{{ route('matakuliah.index') }}" class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-lg font-semibold hover:bg-indigo-200 transition">
                    Kelola Matakuliah &rarr;
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-gray-50 p-6 rounded-lg mb-8 border border-gray-200">
            <h3 class="text-sm font-bold uppercase text-gray-500 mb-4">Tambah Mahasiswa Baru</h3>
            <form action="{{ route('mahasiswa.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                @csrf
                <input type="text" name="nim" placeholder="NIM (Contoh: 202401)" class="border p-2 rounded shadow-sm focus:ring-2 focus:ring-blue-500 outline-none" required>
                <input type="text" name="nama" placeholder="Nama Lengkap" class="border p-2 rounded shadow-sm focus:ring-2 focus:ring-blue-500 outline-none" required>
                <input type="text" name="jurusan" placeholder="Jurusan" class="border p-2 rounded shadow-sm focus:ring-2 focus:ring-blue-500 outline-none" required>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-200 shadow-md">
                    + Tambah Data
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100 border-b-2 border-gray-200 text-left text-gray-600 uppercase text-xs">
                        <th class="p-4 tracking-wider">NIM</th>
                        <th class="p-4 tracking-wider">Nama Mahasiswa</th>
                        <th class="p-4 tracking-wider">Jurusan</th>
                        <th class="p-4 tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($mahasiswa as $m)
                    <tr class="hover:bg-blue-50 transition">
                        <td class="p-4 font-mono text-blue-600 font-bold">{{ $m->nim }}</td>
                        <td class="p-4 text-gray-800 font-medium">{{ $m->nama }}</td>
                        <td class="p-4 text-gray-600">{{ $m->jurusan }}</td>
                        <td class="p-4">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route('mahasiswa.krs', $m->id) }}" class="bg-emerald-500 text-white px-3 py-1 rounded text-sm font-bold hover:bg-emerald-600 shadow-sm transition">
                                    Pilih MK
                                </a>
                                
                                <a href="{{ route('mahasiswa.edit', $m->id) }}" class="bg-amber-500 text-white px-3 py-1 rounded text-sm font-bold hover:bg-amber-600 shadow-sm transition">
                                    Edit
                                </a>
                                
                                <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mahasiswa ini?')">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm font-bold hover:bg-red-600 shadow-sm transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-8 text-center text-gray-400 italic">Belum ada data mahasiswa.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>