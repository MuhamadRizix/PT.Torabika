<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 text-stone-800 min-h-screen p-6">
    <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-sm p-6 space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold">Laporan Project & Produk</h1>
            <div class="flex gap-2">
                <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded bg-stone-200 text-sm">Dashboard</a>
                <a href="{{ route('admin.report.pdf') }}" class="px-4 py-2 rounded bg-[#b91c1c] text-white text-sm font-semibold">Download PDF</a>
            </div>
        </div>

        <div>
            <h2 class="font-bold mb-2">Daftar Project ({{ $artikels->count() }})</h2>
            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach ($artikels as $artikel)
                    <li>{{ $artikel->judul }} — <strong>{{ $artikel->status }}</strong> ({{ $artikel->teknologi }})</li>
                @endforeach
            </ul>
        </div>

        <div>
            <h2 class="font-bold mb-2">Daftar Produk ({{ $produks->count() }})</h2>
            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach ($produks as $produk)
                    <li>{{ $produk->nama_produk }} — {{ $produk->kategori }} ({{ $produk->kemasan }})</li>
                @endforeach
            </ul>
        </div>
    </div>
</body>
</html>