@extends('layouts.master')
@section('content')

<div class="content-wrapper">
    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- Judul -->
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold">Tambah Data Pertanyaan</h1>
                </div>
                <!-- Breadcrumb -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard.index') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('pertanyaan.index') }}">Pertanyaan</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Tambah
                        </li>
                    </ol>
                </div>

            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Tambah Pertanyaan</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('pertanyaan.store') }}" method="POST">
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
                         <div class="form-group">
                                <label>Nama Masyarakat</label>
                                <select name="id_masyarakat" class="form-control">
                                    <option value="">-- Pilih Masyarakat --</option>
                                    @foreach($masyarakat as $m)
                                        <option value="{{ $m->id }}">
                                            {{ $m->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_masyarakat')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                    <div class="form-group">
                        <label>Nama Admin</label>
                        <select name="id_admin" class="form-control">
                            <option value="">-- Pilih Admin --</option>
                            @foreach($admin as $a)
                                <option value="{{ $a->id }}">
                                    {{ $a->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_admin')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                        <div class="form-group">
                            <label>Isi Pertanyaan</label>
                            <textarea name="isi_pertanyaan"
                            placeholder="Masukkan Isi Pertanyaan"
                                      class="form-control"
                                      rows="4">{{ old('isi_pertanyaan') }}</textarea>
                            @error('isi_pertanyaan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Jawaban (Opsional)</label>
                            <textarea name="jawaban"
                            placeholder="Masukkan Jawaban"
                                      class="form-control"
                                      rows="4">{{ old('jawaban') }}</textarea>
                            @error('jawaban')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <input type="text"
                                   class="form-control"
                                   value="Menunggu (Otomatis)"
                                   readonly>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>
                        <a href="{{ route('pertanyaan.index') }}"
                           class="btn btn-secondary">
                            Kembali
                        </a>

                    </form>

                </div>

            </div>

        </div>
    </section>

</div>
@endsection