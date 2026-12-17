<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Transaksi</title>
</head>

<body>
    <h1>Edit Transaksi</h1>

    @if ($errors->any())
        <p role="alert">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="/transaksi/{{ $transaksi->id }}">
        @csrf
        @method('PUT')

        <p>
            <label>
                Tanggal
                <input type="date" name="tanggal" value="{{ old('tanggal', $transaksi->tanggal) }}" required>
            </label>
        </p>

        <p>
            <label>
                Keterangan
                <input type="text" name="keterangan" value="{{ old('keterangan', $transaksi->keterangan) }}"
                    required>
            </label>
        </p>

        <p>
            <label>
                Jenis
                <select name="jenis" required>
                    <option value="Pemasukan" @selected(old('jenis', $transaksi->jenis) === 'Pemasukan')>
                        Pemasukan
                    </option>
                    <option value="Pengeluaran" @selected(old('jenis', $transaksi->jenis) === 'Pengeluaran')>
                        Pengeluaran
                    </option>
                </select>
            </label>
        </p>

        <p>
            <label>
                Nominal (Rp)
                <input type="number" name="nominal" min="1" value="{{ old('nominal', $transaksi->nominal) }}"
                    required>
            </label>
        </p>

        <button type="submit">Simpan perubahan</button>
        <a href="/transaksi">Batal</a>
    </form>
</body>

</html>
