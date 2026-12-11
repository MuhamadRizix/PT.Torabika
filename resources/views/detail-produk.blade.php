<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $produk->nama_produk }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#fbf8f5] text-stone-800 min-h-screen p-6">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl border p-6 space-y-4">
        <a href="{{ route('home') }}" class="text-sm text-[#b91c1c] font-semibold">← Kembali ke Home</a>
        <div class="text-xs font-semibold text-[#b91c1c]">{{ $produk->kategori }} • {{ $produk->status }}</div>
        <h1 class="text-2xl font-extrabold">{{ $produk->nama_produk }}</h1>
        @if ($produk->gambar)
            <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}" class="w-full h-64 object-cover rounded-xl">
        @endif
        @if ($produk->kemasan)
            <p class="text-sm text-stone-600"><strong>Kemasan:</strong> {{ $produk->kemasan }}</p>
        @endif
        @if (!is_null($produk->harga))
            <p class="text-sm text-stone-600"><strong>Harga:</strong> Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
        @endif
        <div class="text-stone-600 leading-relaxed whitespace-pre-line">{{ $produk->deskripsi }}</div>
    </div>
</body>
</html>