<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project / Artikel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 text-stone-800 min-h-screen p-6">
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm p-6 space-y-4">
        <h1 class="text-xl font-bold">Edit Project / Artikel</h1>
        <form action="{{ route('admin.artikel.update', $artikel) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium mb-1">Judul</label>
                <input type="text" name="judul" value="{{ old('judul', $artikel->judul) }}" required class="w-full border rounded-lg px-3 py-2">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $artikel->kategori) }}" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <select name="status" class="w-full border rounded-lg px-3 py-2">
                        <option value="Selesai" @selected($artikel->status === 'Selesai')>Selesai</option>
                        <option value="Proses" @selected($artikel->status === 'Proses')>Proses</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Teknologi</label>
                <input type="text" name="teknologi" value="{{ old('teknologi', $artikel->teknologi) }}" class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Ringkasan</label>
                <input type="text" name="ringkasan" value="{{ old('ringkasan', $artikel->ringkasan) }}" required class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Konten Lengkap</label>
                <textarea name="konten" rows="5" required class="w-full border rounded-lg px-3 py-2">{{ old('konten', $artikel->konten) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Gambar Baru (Opsional)</label>
                <input type="file" name="gambar" accept="image/*" class="w-full border rounded-lg px-3 py-2">
            </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.artikel.index') }}" class="px-4 py-2 rounded-lg bg-stone-200 text-sm">Batal</a>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#b91c1c] text-white text-sm font-semibold">Update</button>
            </div>
        </form>
    </div>
</body>
</html>