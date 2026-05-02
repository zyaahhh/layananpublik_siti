@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Tambah Data Masyarakat</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('dashboard.index')}}">Home</a></li>
              <li class="breadcrumb-item active">Masyarakat</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
     <section class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
            <div class="card-header">
                <h3>Table Masyarakat
                </h3>
            </div>
            <div class="card-body">
                <form action="{{route('masyarakat.store')}}" method="post">
  <form action="{{route('masyarakat.store')}}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for=""class="form-label">Nama</label>
        <input type="text" class="form-control" name="nama" id=""
        aria-describedby="helpid" placeholder="Masukkan Nama"value="{{old('nama')}}" />
    </div>
        @error('nama')
         <div class="alert alert-danger ">{{$message}}</div>
         @enderror
         <div class="mb-3">
        <label for=""class="form-label">Alamat</label>
        <input type="text" class="form-control" name="alamat" id=""
        aria-describedby="helpid" placeholder="Masukkan Alamat"value="{{old('alamat')}}" />
    </div>
        @error('alamat')
         <div class="alert alert-danger ">{{$message}}</div>
         @enderror
          <div class="mb-3">
        <label for=""class="form-label">No Telp</label>
        <input type="number" class="form-control" name="no_telp" id=""
        aria-describedby="helpid" placeholder="Masukkan No Telp"value="{{old('no_telp')}}" />
    </div>
        @error('no_telp')
         <div class="alert alert-danger ">{{$message}}</div>
         @enderror
        <button class="btn btn-primary">Simpan</button>
        <a class="btn btn-success" href="{{route('masyarakat.index')}}">Kembali ke index</a>
        </form>
        </div>
    </div>
    </div>
    </div>
 </section>
</div>
@endsection
