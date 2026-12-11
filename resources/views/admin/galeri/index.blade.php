<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 text-stone-800 min-h-screen p-6">
    <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-sm p-6 space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold">Kelola Galeri</h1>
            <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded bg-stone-200 text-sm">Dashboard</a>
        </div>

        @if (session('success'))
            <div class="bg-emerald-100 text-emerald-800 text-sm p-3 rounded-lg">{{ session('success') }}</div>
        @endif

        <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-4 gap-3 border-b pb-6">
            @csrf
            <input type="text" name="judul" placeholder="Judul foto" required class="border rounded-lg px-3 py-2 text-sm">
            <input type="text" name="kategori" placeholder="Kategori (Pabrik/Event)" class="border rounded-lg px-3 py-2 text-sm">
            <input type="file" name="gambar" accept="image/*" required class="border rounded-lg px-3 py-2 text-sm">
            <button type="submit" class="bg-[#b91c1c] text-white rounded-lg px-4 py-2 text-sm font-semibold">Upload</button>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach ($galeris as $galeri)
                <div class="border rounded-xl p-3 space-y-2">
                    <img src="{{ asset('storage/' . $galeri->gambar) }}" alt="{{ $galeri->judul }}" class="w-full h-40 object-cover rounded-lg">
                    <div class="font-semibold text-sm">{{ $galeri->judul }}</div>
                    <form action="{{ route('admin.galeri.destroy', $galeri) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>