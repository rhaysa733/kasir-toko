@extends('layouts.main', ['title' => 'Laporan Keuntungan'])

@section('title-content')
    <i class="fas fa-chart-line mr-2"></i> Laporan Keuntungan
@endsection

@section('content')
<div class="card card-primary card-outline shadow-sm">
    <div class="card-header bg-gradient-primary text-white">
        <h3 class="card-title">
            <i class="fas fa-calendar-alt mr-2"></i>
            Keuntungan Bulan {{ $bulanNama }} {{ $tahun }}
        </h3>
    </div>
    <div class="card-body">
        <!-- Ringkasan -->
        <div class="row mb-4 text-center">
            <div class="col-md-4">
                <div class="card bg-primary text-white shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-wallet fa-2x mb-2"></i>
                        <h6>Total Pendapatan</h6>
                        <h4>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-dark shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-boxes fa-2x mb-2"></i>
                        <h6>Total Modal</h6>
                        <h4>Rp {{ number_format($totalModal, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-chart-line fa-2x mb-2"></i>
                        <h6>Total Laba</h6>
                        <h3><b>Rp {{ number_format($totalLaba, 0, ',', '.') }}</b></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel -->
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-end">Harga Jual</th>
                        <th class="text-end">Harga Modal</th>
                        <th class="text-end">Pendapatan</th>
                        <th class="text-end">Laba</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($detail as $row)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $row->produk }}</td>
                            <td class="text-center">{{ $row->jumlah }}</td>
                            <td class="text-end">Rp {{ number_format($row->harga_jual, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($row->harga_modal, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($row->pendapatan, 0, ',', '.') }}</td>
                            <td class="text-end">
                                <span class="badge bg-success p-2">
                                    Rp {{ number_format($row->laba, 0, ',', '.') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                <i class="fas fa-info-circle"></i> Tidak ada transaksi
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
