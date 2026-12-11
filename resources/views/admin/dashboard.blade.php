<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 text-stone-800 min-h-screen p-6">
    <div class="max-w-5xl mx-auto space-y-6">
        <div class="bg-white rounded-xl p-4 shadow-sm flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl font-bold text-[#b91c1c]">Dashboard Admin</h1>
            <div class="flex items-center gap-3 text-sm">
                <a href="{{ route('home') }}" class="px-3 py-1.5 rounded bg-stone-100">Lihat Web</a>
                <a href="{{ route('admin.artikel.index') }}" class="px-3 py-1.5 rounded bg-[#b91c1c] text-white">Kelola Project</a>
                <a href="{{ route('admin.produk.index') }}" class="px-3 py-1.5 rounded bg-stone-800 text-white">Kelola Produk</a>
                <a href="{{ route('admin.profil.index') }}" class="px-3 py-1.5 rounded bg-stone-200">Profil</a>
                <a href="{{ route('admin.galeri.index') }}" class="px-3 py-1.5 rounded bg-stone-200">Galeri</a>
                <a href="{{ route('admin.report.index') }}" class="px-3 py-1.5 rounded bg-stone-200">Report</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded bg-red-100 text-red-700">Logout</button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl shadow-sm">
                <div class="text-xs text-stone-500">Total Project</div>
                <div class="text-2xl font-bold">{{ $stats['total_project'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm">
                <div class="text-xs text-stone-500">Project Selesai</div>
                <div class="text-2xl font-bold">{{ $stats['project_selesai'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm">
                <div class="text-xs text-stone-500">Total Produk</div>
                <div class="text-2xl font-bold">{{ $stats['total_produk'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm">
                <div class="text-xs text-stone-500">Total Galeri</div>
                <div class="text-2xl font-bold">{{ $stats['total_galeri'] }}</div>
            </div>
        </div>
    </div>
</body>
</html>