<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>KRS - {{ $mahasiswa->nama }}</title>
</head>
<body class="bg-gray-100 p-5">
    <div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg overflow-hidden">
        
        <div class="bg-blue-600 p-6 text-white">
            <h2 class="text-xl font-bold uppercase tracking-wide">Kartu Rencana Studi (KRS)</h2>
            <div class="mt-2 flex justify-between text-sm opacity-90">
                <span>Nama: <strong>{{ $mahasiswa->nama }}</strong></span>
                <span>NIM: <strong>{{ $mahasiswa->nim }}</strong></span>
            </div>
        </div>

        <div class="p-6">
            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-700 border-l-4 border-green-500 text-sm italic">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('mahasiswa.pilihMK', $mahasiswa->id) }}" method="POST" class="mb-6 flex gap-2">
                @csrf
                <select name="matakuliah_id" class="flex-1 border p-2 rounded text-sm outline-none focus:border-blue-500" required>
                    <option value="">-- Pilih Matakuliah --</option>
                    @foreach($matakuliah as $mk)
                        <option value="{{ $mk->id }}">{{ $mk->nama_mk }} ({{ $mk->sks }} SKS)</option>
                    @endforeach
                </select>
                <button class="bg-blue-600 text-white px-4 py-2 rounded text-sm font-bold hover:bg-blue-700 transition">
                    + Ambil
                </button>
            </form>

            <table class="w-full border-collapse border border-gray-200 text-sm">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="border p-3 text-left">Mata Kuliah</th>
                        <th class="border p-3 text-center w-20">SKS</th>
                        <th class="border p-3 text-center w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalSks = 0; @endphp
                    @forelse($mahasiswa->matakuliah as $item)
                        @php $totalSks += $item->sks; @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="border p-3">{{ $item->nama_mk }}</td>
                            <td class="border p-3 text-center font-bold">{{ $item->sks }}</td>
                            <td class="border p-3 text-center">
                                <form action="{{ route('mahasiswa.hapusMK', [$mahasiswa->id, $item->id]) }}" method="POST" onsubmit="return confirm('Batalkan matakuliah ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-bold uppercase text-[10px] tracking-tighter">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="border p-6 text-center text-gray-400">Belum ada matakuliah dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-gray-50 font-bold">
                    <tr>
                        <td class="border p-3 text-right">Total SKS</td>
                        <td class="border p-3 text-center text-blue-600">{{ $totalSks }}</td>
                        <td class="border p-3 bg-white"></td>
                    </tr>
                </tfoot>
            </table>

            <div class="mt-6 flex justify-between">
                <a href="{{ route('mahasiswa.index') }}" class="text-blue-600 text-xs hover:underline flex items-center">
                    &larr; Kembali ke Daftar
                </a>
                <button onclick="window.print()" class="text-xs text-gray-400 hover:text-gray-600 italic">
                    Cetak Halaman
                </button>
            </div>
        </div>
    </div>
</body>
</html>