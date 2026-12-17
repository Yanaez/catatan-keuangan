<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catatan Uang Harian</title>
    <style>
        body {
            font-family: system-ui, sans-serif;
            margin: 16px;
        }

        main {
            max-width: 560px;
            margin: 0 auto;
        }

        article {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 12px;
        }
    </style>
</head>

<body>
    <main>
        <h1>Daftar Transaksi</h1>

        @foreach ($daftarTransaksi as $transaksi)
            <article>
                <h2>{{ $transaksi->keterangan }}</h2>
                <p>{{ $transaksi->tanggal }} · {{ $transaksi->jenis }}</p>
                <p>Rp {{ number_format($transaksi->nominal, 0, ',', '.') }}</p>
                <a href="/transaksi/{{ $transaksi->id }}/edit">Edit</a>
            </article>
        @endforeach

        @if ($errors->any())
            <p role="alert">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="/transaksi">
            @csrf

            <p>
                <label>
                    Tanggal
                    <input type="date" name="tanggal" required>
                </label>
            </p>

            <p>
                <label>
                    Keterangan
                    <input type="text" name="keterangan" required>
                </label>
            </p>

            <p>
                <label>
                    Jenis
                    <select name="jenis">
                        <option value="Pemasukan">Pemasukan</option>
                        <option value="Pengeluaran">Pengeluaran</option>
                    </select>
                </label>
            </p>

            <p>
                <label>
                    Nominal (Rp)
                    <input type="number" name="nominal" min="1" required>
                </label>
            </p>

            <button type="submit">Simpan</button>
        </form>
    </main>
</body>

</html>
