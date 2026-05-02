@extends('layouts.master')
@section('content')

<div class="content-wrapper">
<div class="content-header">
<div class="container-fluid">
<h1 class="font-weight-bold">Cetak Laporan</h1>
</div>
</div>
<section class="content">
<div class="container-fluid">
@php
$bulan = [
1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
];
@endphp
<!-- CETAK PERTANYAAN -->
<div class="card">
<div class="card-header">
<h3 class="card-title">Filter Laporan Pertanyaan</h3>
</div>
<div class="card-body">
<form action="{{ route('laporan.cetak') }}" method="GET" target="_blank">
<input type="hidden" name="jenis" value="pertanyaan">
<div class="row">
<div class="col-md-4">
<label>Bulan</label>
<select name="bulan" class="form-control">
<option value="">Semua</option>
@foreach($bulan as $key=>$nama)
<option value="{{ $key }}">{{ $nama }}</option>
@endforeach
</select>
</div>
<div class="col-md-4">
<label>Tahun</label>
<select name="tahun" class="form-control">
<option value="">Semua</option>
@for($i=date('Y');$i>=2022;$i--)
<option value="{{ $i }}">{{ $i }}</option>
@endfor
</select>
</div>
<div class="col-md-4">
<label>Admin</label>
<select name="admin_id" class="form-control">
<option value="">Semua Admin</option>
@foreach($admin as $a)
<option value="{{ $a->id }}">{{ $a->nama }}</option>
@endforeach
</select>
</div>
</div>
<br>
<button class="btn btn-success">
<i class="fas fa-print"></i> Cetak Pertanyaan
</button>
</form>
</div>
</div>

    <!-- CETAK LAYANAN -->
    <div class="card">
    <div class="card-header">
    <h3 class="card-title">Filter Laporan Layanan</h3>
    </div>
    <div class="card-body">
    <form action="{{ route('laporan.cetak') }}" method="GET" target="_blank">
    <input type="hidden" name="jenis" value="layanan">
    <div class="row">
    <div class="col-md-4">
    <label>Bulan</label>
    <select name="bulan" class="form-control">
    <option value="">Semua</option>
    @foreach($bulan as $key=>$nama)
    <option value="{{ $key }}">{{ $nama }}</option>
    @endforeach
    </select>
    </div>
    <div class="col-md-4">
    <label>Tahun</label>
    <select name="tahun" class="form-control">
    <option value="">Semua</option>
    @for($i=date('Y');$i>=2022;$i--)
    <option value="{{ $i }}">{{ $i }}</option>
    @endfor
    </select>
    </div>
    <div class="col-md-4">
    <label>Admin</label>
    <select name="admin_id" class="form-control">
    <option value="">Semua Admin</option>
    @foreach($admin as $a)
    <option value="{{ $a->id }}">{{ $a->nama }}</option>
    @endforeach
    </select>
    </div>
    </div>
    <br>

    <button class="btn btn-success">
    <i class="fas fa-print"></i> Cetak Layanan
    </button>
    </form>
    </div>
    </div>
    </div>
    </section>

    </div>

    @endsection
