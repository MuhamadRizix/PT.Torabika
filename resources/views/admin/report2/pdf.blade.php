<!-- resources/views/admin/report/pdf.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan PT Torabika</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #222; }
        h1 { color: #b91c1c; margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; margin-bottom: 20px; }
        th, td { border: 1px solid #05ec05; padding: 6px 8px; text-align: left; }
        th { background: #0414f1; }
    </style>
</head>
<body>
    <h1>{{ $profil->nama_perusahaan ?? 'PT Torabika Eka Semesta' }}</h1>
    <p>{{ $profil->tagline ?? '' }}</p>

    <h3>Data Project</h3>
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Status</th>
                <th>Teknologi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($artikels as $artikel)
                <tr>
                    <td>{{ $artikel->judul }}</td>
                    <td>{{ $artikel->status }}</td>
                    <td>{{ $artikel->teknologi }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Data Produk</h3>
    <table>
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Kemasan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($produks as $produk)
                <tr>
                    <td>{{ $produk->nama_produk }}</td>
                    <td>{{ $produk->kategori }}</td>
                    <td>{{ $produk->kemasan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>