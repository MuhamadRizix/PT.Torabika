<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Perusahaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 text-stone-800 min-h-screen p-6">
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold">Profil Perusahaan</h1>
            <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded bg-stone-200 text-sm">Dashboard</a>
        </div>

        @if (session('success'))
            <div class="bg-emerald-100 text-emerald-800 text-sm p-3 rounded-lg">{{ session('success') }}</div>
        @endif

        <form action="{{ route('admin.profil.update', $profil) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium mb-1">Nama Perusahaan</label>
                <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan', $profil->nama_perusahaan) }}" required class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Tagline</label>
                <input type="text" name="tagline" value="{{ old('tagline', $profil->tagline) }}" class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Tentang</label>
                <textarea name="tentang" rows="4" required class="w-full border rounded-lg px-3 py-2">{{ old('tentang', $profil->tentang) }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $profil->email) }}" class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Telepon</label>
                    <input type="text" name="telepon" value="{{ old('telepon', $profil->telepon) }}" class="w-full border rounded-lg px-3 py-2">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Alamat</label>
                <input type="text" name="alamat" value="{{ old('alamat', $profil->alamat) }}" class="w-full border rounded-lg px-3 py-2">
            </div>
            <div class="flex justify-end">
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#b91c1c] text-white text-sm font-semibold">Simpan Profil</button>
            </div>
        </form>
    </div>
</body>
</html>