<!-- resources/views/admin/produk/edit.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 text-stone-800 min-h-screen p-6">
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm p-6 space-y-4">
        <h1 class="text-xl font-bold">Edit Produk</h1>
        <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium mb-1">Nama Produk</label>
                <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" required class="w-full border rounded-lg px-3 py-2">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $produk->kategori) }}" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <input type="text" name="status" value="{{ old('status', $produk->status) }}" required class="w-full border rounded-lg px-3 py-2">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Kemasan</label>
                    <input type="text" name="kemasan" value="{{ old('kemasan', $produk->kemasan) }}" class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Harga</label>
                    <input type="number" name="harga" step="0.01" value="{{ old('harga', $produk->harga) }}" class="w-full border rounded-lg px-3 py-2">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="4" required class="w-full border rounded-lg px-3 py-2">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Gambar Baru (Opsional)</label>
                <input type="file" name="gambar" accept="image/*" class="w-full border rounded-lg px-3 py-2">
            </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.produk.index') }}" class="px-4 py-2 rounded-lg bg-stone-200 text-sm">Batal</a>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#b91c1c] text-white text-sm font-semibold">Update</button>
            </div>
        </form>
    </div>
</body>
</html>