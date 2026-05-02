@extends('layouts.master')
@section('content')

<div class="content-wrapper">
    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- Judul -->
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold">Tambah Data Layanan</h1>
                </div>
                <!-- Breadcrumb -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard.index') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('layanan.index') }}">Layanan</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Tambah
                        </li>
                    </ol>
                </div>

            </div>
        </div>
    </div>

    <!-- Content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
               <div class="col-lg-12">
                <div class="card">
                <div class="card-header">
                    <h3>Tambah Layanan</h3>
                </div>
                        <div class="card-body">
                            <form action="{{ route('layanan.store') }}" method="POST">
                                @csrf
                            <div class="form-group">
                            <label>Tgl</label>
                            <input type="date"
                                   class="form-control"
                                   name="tgl"
                                   value="{{ old('tgl') }}">
                            @error('tgl')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                                <div class="form-group mb-3">
                                    <label>Nama Layanan</label>
                                    <input type="text"
                                           name="nama_layanan"
                                           class="form-control"
                                           placeholder="Masukkan Nama Layanan"
                                           value="{{ old('nama_layanan') }}">
                                    @error('nama_layanan')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label>Nama Admin</label>
                                    <select name="id_admin" class="form-control">
                                        <option value="">-- Pilih Admin --</option>
                                        @foreach($admin as $a)
                                            <option value="{{ $a->id }}" {{ old('id_admin') == $a->id ? 'selected' : '' }}>
                                                {{ $a->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_admin')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label>Deskripsi</label>
                                    <textarea name="deskripsi"
                                              class="form-control"
                                              rows="4"
                                              placeholder="Masukkan Deskripsi">{{ old('deskripsi') }}</textarea>
                                    @error('deskripsi')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label>Syarat</label>
                                    <textarea name="syarat"
                                              class="form-control"
                                              rows="4"
                                              placeholder="Masukkan Syarat">{{ old('syarat') }}</textarea>
                                    @error('syarat')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label>Alur</label>
                                    <textarea name="alur"
                                              class="form-control"
                                              rows="4"
                                              placeholder="Masukkan Alur">{{ old('alur') }}</textarea>
                                    @error('alur')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        Simpan
                                    </button>
                                    <a href="{{ route('layanan.index') }}" class="btn btn-secondary">
                                        Kembali
                                    </a>
                                </div>

                            </form>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>

</div>

@endsection