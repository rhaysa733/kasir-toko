@extends('layouts.laporan', ['title' => 'Laporan Bulanan'])

@section('content')
<style>
    /* Biru soft custom */
    .bg-soft-blue {
        background-color: #ee8480ff !important; /* merah muda*/
        color: #f7aeaeff !important; /* teks merah lebih muda */
    }
    .text-soft-blue {
        color: #f7aeaeff !important;
    }
</style>

<div class="container mt-4">
    <h2 class="text-center mb-3 text-merah">
        Laporan Bulanan
    </h2>

    <p class="text-center text-muted">
        Bulan : <strong>{{ $bulan }} {{ request()->tahun }}</strong>
    </p>

    {{-- Tabel Laporan --}}
    <div class="card shadow-lg border-0 mb-4">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover text-center mb-0">
                <thead class="bg-soft-blue">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Total Transaksi</th>
                        <th class="text-success">Transaksi Berhasil</th>
                        <th class="text-danger">Transaksi Batal</th>
                        <th>Total (Berhasil)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($penjualan as $key => $row)
                        @php
                            $transaksi_batal = $row->jumlah_transaksi - $row->jumlah_transaksi_berhasil;
                        @endphp
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $row->tgl }}</td>
                            <td>{{ $row->jumlah_transaksi }}</td>
                            <td class="text-success"><strong>{{ $row->jumlah_transaksi_berhasil }}</strong></td>
                            <td class="text-danger"><strong>{{ $transaksi_batal }}</strong></td>
                            <td class="text-soft-blue"><strong>{{ number_format($row->jumlah_total, 0, ',', '.') }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-light">
                    <tr>
                        <th colspan="3" class="text-right">Jumlah Total</th>
                        <th class="text-success">{{ $penjualan->sum('jumlah_transaksi_berhasil') }}</th>
                        <th class="text-danger">{{ $penjualan->sum('jumlah_transaksi') - $penjualan->sum('jumlah_transaksi_berhasil') }}</th>
                        <th class="text-soft-blue">{{ number_format($totalBulanan, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Ringkasan Bulanan --}}
    <div class="row mt-4">
        <div class="col-md-6 offset-md-3">
            <div class="card shadow border-0">
                <div class="card-header bg-merah">
                    <h5 class="mb-0">Ringkasan Bulanan</h5>
                </div>
                <div class="card-body">
                    <p><strong>Total Transaksi:</strong> {{ $penjualan->sum('jumlah_transaksi') }}</p>
                    <p class="text-success"><strong>Transaksi Berhasil:</strong> {{ $penjualan->sum('jumlah_transaksi_berhasil') }}</p>
                    <p class="text-danger"><strong>Transaksi Batal:</strong> {{ $penjualan->sum('jumlah_transaksi') - $penjualan->sum('jumlah_transaksi_berhasil') }}</p>
                    <p class="text-soft-blue"><strong>Total Pendapatan:</strong> {{ number_format($totalBulanan, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Catatan --}}
    <div class="mt-3 text-center">
        <p><small class="text-muted">
            * Laporan bulanan hanya menghitung total dari transaksi yang berhasil.<br>
            * Transaksi dengan status <span class="text-danger">BATAL</span> tidak dihitung dalam total pendapatan.
        </small></p>
    </div>
</div>
