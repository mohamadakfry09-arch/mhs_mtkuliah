<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Manajemen Matakuliah</title>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-5xl mx-auto bg-white p-8 rounded-xl shadow-lg">
        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <h2 class="text-3xl font-extrabold text-gray-800">Daftar Matakuliah</h2>
            <a href="{{ route('mahasiswa.index') }}" class="text-blue-600 hover:underline">Kelola Mahasiswa &rarr;</a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('matakuliah.store') }}" method="POST" class="mb-8 grid grid-cols-1 md:grid-cols-4 gap-4">
            @csrf
            <input type="text" name="kode_mk" placeholder="Kode MK" class="border p-2 rounded shadow-sm focus:ring-blue-500" required>
            <input type="text" name="nama_mk" placeholder="Nama Matakuliah" class="border p-2 rounded shadow-sm" required>
            <input type="number" name="sks" placeholder="SKS" class="border p-2 rounded shadow-sm" required>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition">Tambah</button>
        </form>

        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b-2 border-gray-200 text-left">
                    <th class="p-4">Kode MK</th>
                    <th class="p-4">Nama Matakuliah</th>
                    <th class="p-4 text-center">SKS</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($matakuliah as $mk)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 font-mono font-bold text-indigo-600">{{ $mk->kode_mk }}</td>
                    <td class="p-4 font-medium">{{ $mk->nama_mk }}</td>
                    <td class="p-4 text-center">{{ $mk->sks }}</td>
                    <td class="p-4 flex gap-3">
                        <a href="{{ route('matakuliah.edit', $mk->id) }}" class="text-yellow-600 hover:underline font-semibold">Edit</a>
                        <form action="{{ route('matakuliah.destroy', $mk->id) }}" method="POST" onsubmit="return confirm('Hapus matakuliah ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>