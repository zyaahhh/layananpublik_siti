@extends('layouts.master')
@section('content')

<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- Judul -->
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold">Edit Data Layanan</h1>
                </div>
                <!-- Breadcrumb -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard.index') }}">
                                <i class=""></i> Home
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('layanan.index') }}">Layanan</a>
                        </li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            <div class="card">

                <div class="card-header">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    <h3 class="card-title">Form Edit Layanan</h3>
                </div>

                <div class="card-body">
                    <form action="{{ route('layanan.update', $layanan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                         <div class="mb-3">
                <label>Tgl</label>
                <input type="date" 
                    class="form-control" 
                    name="tgl"
                    value="{{ old('tgl', $layanan->tgl) }}">
            </div>
                        <div class="mb-3">
                            <label>Nama Layanan</label>
                            <input type="text"
                                   class="form-control"
                                   name="nama_layanan"
                                   value="{{ old('nama_layanan', $layanan->nama_layanan) }}">
                        </div>

                        <div class="form-group">
                            <label>Nama Admin</label>
                            <select name="id_admin" class="form-control">
                                <option value="">-- Pilih Admin --</option>
                                @foreach($admin as $a)
                                    <option value="{{ $a->id }}"
                                        {{ $layanan->id_admin == $a->id ? 'selected' : '' }}>
                                        {{ $a->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_admin')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi"
                                      class="form-control"
                                      rows="4">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label>Syarat</label>
                            <textarea name="syarat"
                                      class="form-control"
                                      rows="4">{{ old('syarat', $layanan->syarat) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label>Alur</label>
                            <textarea name="alur"
                                      class="form-control"
                                      rows="4">{{ old('alur', $layanan->alur) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                         Simpan</button>

                        <a href="{{ route('layanan.index') }}"
                           class="btn btn-success">
                            Kembali ke Index
                        </a>

                    </form>
                </div>

            </div>

        </div>
    </section>

</div>

@endsection