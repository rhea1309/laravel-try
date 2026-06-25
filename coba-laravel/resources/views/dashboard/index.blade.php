@extends('layouts.app')

@section('content')

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card card-stats shadow-sm p-3">
            <h6>Hadir</h6>
            <h3 class="text-success">18</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stats shadow-sm p-3">
            <h6>Terlambat</h6>
            <h3 class="text-warning">2</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stats shadow-sm p-3">
            <h6>Izin</h6>
            <h3 class="text-primary">1</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stats shadow-sm p-3">
            <h6>Alfa</h6>
            <h3 class="text-danger">0</h3>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h5>Daftar Absensi</h5>

        <table class="table table-hover mt-3">
            <thead>
                <tr>
                    <th>Nama Siswa</th>
                    <th>Jam Masuk</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Sekar Dewi</td>
                    <td>07:00</td>
                    <td><span class="badge bg-success">Hadir</span></td>
                </tr>
                <tr>
                    <td>Fikri Maulana</td>
                    <td>07:15</td>
                    <td><span class="badge bg-warning">Terlambat</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection
