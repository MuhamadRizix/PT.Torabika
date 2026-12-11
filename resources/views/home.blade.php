<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profil->nama_perusahaan ?? 'PT Torabika Eka Semesta' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#fbf8f5] text-stone-800 min-h-screen flex flex-col">

    <header class="bg-[#b91c1c] text-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <div>
                <div class="font-bold text-lg">{{ $profil->nama_perusahaan ?? 'PT Torabika Eka Semesta' }}</div>
                <div class="text-xs text-red-100">{{ $profil->tagline ?? 'Bersama Membangun Rasa, Menembus Dunia' }}</div>
            </div>
            <nav class="flex items-center gap-5 text-sm font-medium">
                <a href="{{ route('home') }}" class="underline underline-offset-4">Home</a>
                <a href="#project" class="hover:text-red-200">Project</a>
                <a href="#produk" class="hover:text-red-200">Produk</a>
                <a href="#tentang" class="hover:text-red-200">About</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="bg-white/15 px-3 py-1.5 rounded-lg">Admin</a>
                @else
                    <a href="{{ route('login') }}" class="bg-white/15 px-3 py-1.5 rounded-lg">Login</a>
                @endauth
            </nav>
        </div>
    </header>

    <section class="bg-gradient-to-r from-[#881337] via-[#b91c1c] to-[#92400e] text-white py-12 px-4 text-center">
        <h1 class="text-3xl md:text-4xl font-extrabold">Portfolio Project & Katalog Produk</h1>
        <p class="text-amber-100 italic mt-2">{{ $profil->tagline ?? 'Inovasi Tanpa Henti untuk Masa Depan Lebih Baik' }}</p>
    </section>

    <div class="max-w-4xl w-full mx-auto px-4 -mt-6">
        <form action="{{ route('home') }}" method="GET" class="flex bg-white rounded-xl shadow overflow-hidden border">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari berdasarkan Title, Deskripsi, Kategori, dan Teknologi..." class="w-full px-4 py-3 text-sm focus:outline-none">
            <button type="submit" class="bg-[#b91c1c] text-white px-6 font-semibold text-sm">Cari</button>
        </form>
    </div>

    <main class="max-w-6xl w-full mx-auto px-4 py-10 space-y-12 flex-1">
        <section id="project">
            <h2 class="text-2xl font-bold mb-5">Portfolio Project</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse ($artikels as $artikel)
                    <article class="bg-white rounded-2xl shadow-sm border overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="h-44 bg-stone-200">
                                @if ($artikel->gambar)
                                    <img src="{{ asset('storage/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="p-5 space-y-2">
                                <span class="inline-block text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $artikel->status === 'Selesai' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $artikel->status }}
                                </span>
                                <h3 class="font-bold text-lg">{{ $artikel->judul }}</h3>
                                <p class="text-sm text-stone-600">{{ $artikel->ringkasan }}</p>
                                @if ($artikel->teknologi)
                                    <p class="text-xs font-semibold text-stone-800">Tech : <span class="font-normal">{{ $artikel->teknologi }}</span></p>
                                @endif
                            </div>
                        </div>
                        <div class="px-5 pb-5">
                            <a href="{{ route('artikel.detail', $artikel->slug) }}" class="block text-center bg-[#b91c1c] text-white font-semibold py-2 rounded-lg text-sm">
                                Detail Project
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="col-span-full text-stone-500">Belum ada data project.</p>
                @endforelse
            </div>
        </section>

        <section id="produk">
            <h2 class="text-2xl font-bold mb-5">Katalog Produk</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse ($produks as $produk)
                    <article class="bg-white rounded-2xl shadow-sm border p-5 flex flex-col justify-between">
                        <div class="space-y-2">
                            <div class="text-xs text-[#b91c1c] font-semibold">{{ $produk->kategori }}</div>
                            <h3 class="font-bold text-lg">{{ $produk->nama_produk }}</h3>
                            <p class="text-sm text-stone-600">{{ $produk->deskripsi }}</p>
                            @if ($produk->kemasan)
                                <p class="text-xs text-stone-500">Kemasan: {{ $produk->kemasan }}</p>
                            @endif
                        </div>
                        <div class="pt-4">
                            <a href="{{ route('produk.detail', $produk->slug) }}" class="inline-block text-sm font-semibold text-[#b91c1c] hover:underline">
                                Lihat Detail Produk →
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="col-span-full text-stone-500">Belum ada data produk.</p>
                @endforelse
            </div>
        </section>

        <section id="tentang" class="bg-white rounded-2xl border p-6 space-y-2">
            <h2 class="text-xl font-bold">Tentang {{ $profil->nama_perusahaan ?? 'Perusahaan' }}</h2>
            <p class="text-sm text-stone-600">{{ $profil->tentang ?? '' }}</p>
        </section>
    </main>

    <footer class="bg-[#b91c1c] text-white text-xs py-4 px-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <span>© {{ date('Y') }} {{ $profil->nama_perusahaan ?? 'PT Torabika Eka Semesta' }}. All Rights Reserved.</span>
            <span class="italic">Selalu Ada untuk Anda</span>
        </div>
    </footer>
</body>
</html>