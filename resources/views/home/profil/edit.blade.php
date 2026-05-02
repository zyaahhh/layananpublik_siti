@extends('layouts.master')

@section('content')
<div class="content-wrapper">
<section class="content pt-3">
<div class="container-fluid">

<div class="card shadow-sm">
<div class="card-body">

<h5 class="font-weight-bold mb-3">Edit Profil</h5>

<form action="{{ route('profil.update') }}" method="POST">
@csrf
@method('PUT')

<div class="form-group mb-3">
<label>Nama Instansi</label>
<input type="text" name="nama_instansi"
class="form-control"
value="{{ $profil->nama_instansi }}">
</div>

<div class="form-group mb-3">
<label>Alamat</label>
<textarea name="alamat" class="form-control" rows="2">{{ $profil->alamat }}</textarea>
</div>

<div class="form-group mb-3">
<label>Deskripsi</label>
<textarea name="deskripsi" class="form-control" rows="3">{{ $profil->deskripsi }}</textarea>
</div>

<div class="form-group mb-3">
<label>Visi</label>
<textarea name="visi" class="form-control" rows="2">{{ $profil->visi }}</textarea>
</div>

<div class="form-group mb-3">
<label>Misi (pisahkan dengan enter)</label>
<textarea name="misi" class="form-control" rows="4">{{ $profil->misi }}</textarea>
</div>

<button class="btn btn-primary btn-sm">Update</button>
<a href="{{ route('profil.index') }}" class="btn btn-secondary btn-sm">Kembali</a>

</form>

</div>
</div>

</div>
</section>
</div>
@endsection