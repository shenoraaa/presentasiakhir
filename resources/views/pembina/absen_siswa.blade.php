@extends('pembina.layout', ['title' => 'Rekap Absensi Siswa'])

@section('content')
<h4 class="mb-3 fw-bold">Rekap Absensi Siswa</h4>

<div class="border-0 shadow-sm card rounded-4">
    <div class="card-body">

        {{-- FILTER BULAN (STATIC) --}}
        <form class="mb-3 d-flex align-items-center gap-2">
            <label class="fw-bold">Pilih Bulan:</label>
            <input type="month" class="form-control w-auto">
            <button class="btn btn-primary" type="button">Filter</button>
        </form>

        {{-- BUTTON DOWNLOAD (STATIC) --}}
        <form class="mb-3">
            <button type="button" class="btn btn-success">
                Download Excel
            </button>
        </form>

        <table class="table table-hover mt-3">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Ekstrakulikuler</th>
                    <th>Kehadiran</th>
                    <th>Keterangan</th>
                    <th>Foto</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                {{-- Contoh data statis --}}
                <tr>
                    <td>1</td>
                    <td>Rizky Saputra</td>
                    <td>Paskibra</td>
                    <td class="fw-bold text-success">Hadir</td>
                    <td>-</td>
                    <td><img src="https://via.placeholder.com/80" class="img-thumbnail" width="80"></td>
                    <td>10-12-2025</td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Andi Wijaya</td>
                    <td>Basket</td>
                    <td class="fw-bold text-danger">Tidak Hadir</td>
                    <td>Tanpa keterangan</td>
                    <td><span class="text-muted">Tidak ada foto</span></td>
                    <td>10-12-2025</td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>Bagas R.</td>
                    <td>Pramuka</td>
                    <td class="fw-bold text-warning">Izin</td>
                    <td>Keperluan keluarga</td>
                    <td><img src="https://via.placeholder.com/80" class="img-thumbnail" width="80"></td>
                    <td>10-12-2025</td>
                </tr>

                <tr>
                    <td colspan="7" class="text-center text-muted">— Data Lainnya —</td>
                </tr>
            </tbody>
        </table>

    </div>
</div>
@endsection
