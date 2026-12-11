<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $artikel->judul }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#fbf8f5] text-stone-800 min-h-screen p-6">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl border p-6 space-y-4">
        <a href="{{ route('home') }}" class="text-sm text-[#b91c1c] font-semibold">← Kembali ke Home</a>
        <div class="text-xs font-semibold text-stone-500">{{ $artikel->kategori }} • {{ $artikel->status }} • {{ $artikel->teknologi }}</div>
        <h1 class="text-2xl font-extrabold">{{ $artikel->judul }}</h1>
        @if ($artikel->gambar)
            <img src="{{ asset('storage/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}" class="w-full h-64 object-cover rounded-xl">
        @endif
        <p class="font-medium text-stone-700">{{ $artikel->ringkasan }}</p>
        <div class="text-stone-600 leading-relaxed whitespace-pre-line">{{ $artikel->konten }}</div>
    </div>
</body>
</html>