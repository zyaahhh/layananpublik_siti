@extends('layouts.master')
@section('content')

<div class="content-wrapper">

    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold">Edit Data FAQ</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard.index') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('faq.index') }}">FAQ</a>
                        </li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>

            </div>
        </div>
    </div>

    <!-- Content -->
    <section class="content">
        <div class="container-fluid">

            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">Form Edit FAQ</h3>
                </div>

                <div class="card-body">

                    <form action="{{ route('faq.update', $faq->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label>Tanggal Dibuat</label>
                            <input type="date"
                                   name="tgl_dibuat"
                                   class="form-control"
                                   value="{{ old('tgl_dibuat', $faq->tgl_dibuat) }}">
                        </div>
                       
                         <div class="form-group">
                            <label>Nama Admin</label>
                            <select name="id_admin" class="form-control">
                                <option value="">-- Pilih Admin --</option>
                                @foreach($admin as $a)
                                    <option value="{{ $a->id }}"
                                        {{ (int)$faq->id_admin === (int)$a->id ? 'selected' : '' }}>
                                        {{ $a->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Pertanyaan FAQ</label>
                            <input type="text"
                                   name="pertanyaan_faq"
                                   class="form-control"
                                   value="{{ old('pertanyaan_faq', $faq->pertanyaan_faq) }}">
                        </div>

                        <div class="form-group">
                            <label>Jawaban FAQ</label>
                            <textarea name="jawaban_faq"
                                      class="form-control"
                                      rows="4">{{ old('jawaban_faq', $faq->jawaban_faq) }}</textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>

                        <a href="{{ route('faq.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </section>

</div>

@endsection