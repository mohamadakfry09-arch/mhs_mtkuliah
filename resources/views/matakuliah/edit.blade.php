<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Edit Matakuliah</title>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow-lg">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Matakuliah</h2>

        <form action="{{ route('matakuliah.update', $matakuliah->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Kode MK</label>
                <input type="text" name="kode_mk" value="{{ $matakuliah->kode_mk }}" class="w-full border p-2 rounded bg-gray-50" readonly>
            </div>
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Nama Matakuliah</label>
                <input type="text" name="nama_mk" value="{{ $matakuliah->nama_mk }}" class="w-full border p-2 rounded focus:ring-2 focus:ring-indigo-500" required>
            </div>
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Jumlah SKS</label>
                <input type="number" name="sks" value="{{ $matakuliah->sks }}" class="w-full border p-2 rounded focus:ring-2 focus:ring-indigo-500" required>
            </div>
            
            <div class="flex gap-2 pt-4">
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 w-full font-bold transition">Simpan</button>
                <a href="{{ route('matakuliah.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 w-full text-center transition">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>