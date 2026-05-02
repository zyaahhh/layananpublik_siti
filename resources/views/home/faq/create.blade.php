@extends('layouts.master')
@section('content')

<div class="content-wrapper">
    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- Judul -->
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold">Tambah Data FAQ</h1>
                </div>
                <!-- Breadcrumb -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard.index') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('faq.index') }}">FAQ</a>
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
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-header">
    <h3>Tambah FAQ</h3>
</div>
<div class="card-body">
<form action="{{ route('faq.store') }}" method="POST">
    @csrf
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
    <div class="mb-3">
        <label>Pertanyaan faq</label>
        <input type="text"
        placeholder="Masukkan Pertanyaan Faq"
               class="form-control"
               name="pertanyaan_faq"
               value="{{ old('pertanyaan_faq') }}">
        @error('pertanyaan_faq')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
    <div class="mb-3">
        <label>Jawaban faq</label>
        <textarea name="jawaban_faq"
        placeholder="Masukkan Jawaban Faq"
                  class="form-control"
                  rows="4">{{ old('jawaban_faq') }}</textarea>
        @error('jawaban_faq')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
    <div class="mb-3">
    <label>Tgl Dibuat</label>
    <input type="date"
           class="form-control"
           name="tgl_dibuat"
           value="{{ old('tgl_dibuat') }}">
    @error('tgl_dibuat')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
   <div class="mt-3">
    <button type="submit" class="btn btn-primary me-2">Simpan</button>
    <a href="{{ route('faq.index') }}" class="btn btn-success">Kembali ke index</a>
            </div>
          </form>
        </div>
      </div>
     </div>
    </div>
   </section>
</div>

@endsection