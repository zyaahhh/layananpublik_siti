@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Edit Data Masyarakat</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('dashboard.index')}}">Home</a></li>
              <li class="breadcrumb-item active">Masyarakat</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
   <section class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
            <div class="card-header">
                @if (session('success'))
                <div class="alert alert-info">
                    {{session('success')}}
                </div>
                @endif
                <h3>Edit Masyarakat</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('masyarakat.update', $masyarakat->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" name="nama"
                        value="{{ old('nama', $masyarakat->nama) }}" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <input type="text" class="form-control" name="alamat"
                        value="{{ old('alamat', $masyarakat->alamat) }}" />
                    </div>
                     <div class="mb-3">
                        <label class="form-label">No Telp</label>
                        <input type="number" class="form-control" name="no_telp"
                        value="{{ old('no_telp', $masyarakat->no_telp) }}" />
                    </div>
                  <button class="btn btn-primary">Simpan</button>
                  <a class="btn btn-success" href="{{ route('masyarakat.index') }}">Kembali ke index</a>
                </form>
            </div>
          </div>
          </div>
         </div>
        </section>
</div>
@endsection
