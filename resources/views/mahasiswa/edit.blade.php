<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Edit Mahasiswa</title>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow-lg">
        <h2 class="text-2xl font-bold mb-6">Edit Data Mahasiswa</h2>

        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block mb-1 font-semibold">NIM</label>
                <input type="text" name="nim" value="{{ $mahasiswa->nim }}" class="w-full border p-2 rounded bg-gray-50" readonly>
            </div>
            <div>
                <label class="block mb-1 font-semibold">Nama</label>
                <input type="text" name="nama" value="{{ $mahasiswa->nama }}" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="block mb-1 font-semibold">Jurusan</label>
                <input type="text" name="jurusan" value="{{ $mahasiswa->jurusan }}" class="w-full border p-2 rounded" required>
            </div>
            
            <div class="flex gap-2">
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 w-full font-bold">Simpan Perubahan</button>
                <a href="{{ route('mahasiswa.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 w-full text-center">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>