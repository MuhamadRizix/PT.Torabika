<!-- resources/views/admin/produk/index.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 text-stone-800 min-h-screen p-6">
    <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-sm p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold">Kelola Produk</h1>
            <div class="flex gap-2">
                <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded bg-stone-200 text-sm">Dashboard</a>
                <a href="{{ route('admin.produk.create') }}" class="px-4 py-2 rounded bg-[#b91c1c] text-white text-sm font-semibold">+ Tambah Produk</a>
            </div>
        </div>

        @if (session('success'))
            <div class="bg-emerald-100 text-emerald-800 text-sm p-3 rounded-lg">{{ session('success') }}</div>
        @endif

        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="border-b text-left">
                    <th class="py-2">Nama Produk</th>
                    <th class="py-2">Kategori</th>
                    <th class="py-2">Kemasan</th>
                    <th class="py-2 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produks as $produk)
                    <tr class="border-b">
                        <td class="py-2.5 font-medium">{{ $produk->nama_produk }}</td>
                        <td class="py-2.5">{{ $produk->kategori }}</td>
                        <td class="py-2.5">{{ $produk->kemasan }}</td>
                        <td class="py-2.5 text-right space-x-2">
                            <a href="{{ route('admin.produk.edit', $produk) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.produk.destroy', $produk) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus produk ini?')" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>