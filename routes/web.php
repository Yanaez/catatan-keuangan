<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/transaksi', function () {
    $daftarTransaksi = DB::table('transaksi')
        ->orderByDesc('id')
        ->get();

    return view('transaksi', ['daftarTransaksi' => $daftarTransaksi]);
});

Route::post('/transaksi', function (Request $request) {
    $data = $request->validate([
        'tanggal' => ['required', 'date_format:Y-m-d'],
        'keterangan' => ['required', 'string', 'max:255'],
        'jenis' => ['required', 'in:Pemasukan,Pengeluaran'],
        'nominal' => ['required', 'integer', 'min:1'],
    ]);

    $waktu = now();
    $data['created_at'] = $waktu;
    $data['updated_at'] = $waktu;

    DB::table('transaksi')->insert($data);

    return redirect('/transaksi');
});

Route::get('/transaksi/{id}/edit', function ($id) {
    $transaksi = DB::table('transaksi')->where('id', $id)->first();

    abort_if($transaksi === null, 404);

    return view('transaksi-edit', ['transaksi' => $transaksi]);
})->whereNumber('id');

Route::put('/transaksi/{id}', function (Request $request, $id) {
    $barisTransaksi = DB::table('transaksi')->where('id', $id);

    abort_if(!$barisTransaksi->exists(), 404);

    $data = $request->validate([
        'tanggal' => ['required', 'date_format:Y-m-d'],
        'keterangan' => ['required', 'string', 'max:255'],
        'jenis' => ['required', 'in:Pemasukan,Pengeluaran'],
        'nominal' => ['required', 'integer', 'min:1'],
    ]);

    $data['updated_at'] = now();

    $barisTransaksi->update($data);

    return redirect('/transaksi');
})->whereNumber('id');
