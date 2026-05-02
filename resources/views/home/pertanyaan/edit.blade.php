@extends('layouts.master')
@section('content')

<div class="content-wrapper">

    <!-- HEADER -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold">Edit Data Pertanyaan</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard.index') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('pertanyaan.index') }}">Pertanyaan</a>
                        </li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>

            </div>
        </div>
    </div>

    <!-- CONTENT -->
    <section class="content">
        <div class="container-fluid">

            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">Form Edit Pertanyaan</h3>
                </div>

                <div class="card-body">

                    {{-- ALERT --}}
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('pertanyaan.update', $pertanyaan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- TANGGAL --}}
                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="date"
                                   name="tgl"
                                   class="form-control"
                                   value="{{ old('tgl', $pertanyaan->tgl ? \Carbon\Carbon::parse($pertanyaan->tgl)->format('Y-m-d') : '') }}">
                        </div>

                        {{-- MASYARAKAT --}}
                        <div class="form-group">
                            <label>Nama Masyarakat</label>
                            <select name="id_masyarakat" class="form-control">
                                <option value="">-- Pilih Masyarakat --</option>
                                @foreach($masyarakat as $m)
                                    <option value="{{ $m->id }}"
                                        {{ old('id_masyarakat', $pertanyaan->id_masyarakat) == $m->id ? 'selected' : '' }}>
                                        {{ $m->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- ADMIN --}}
                        <div class="form-group">
                            <label>Nama Admin</label>
                            <select name="id_admin" class="form-control">
                                <option value="">-- Pilih Admin --</option>
                                @foreach($admin as $a)
                                    <option value="{{ $a->id }}"
                                        {{ old('id_admin', $pertanyaan->id_admin) == $a->id ? 'selected' : '' }}>
                                        {{ $a->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- PERTANYAAN --}}
                        <div class="form-group">
                            <label>Isi Pertanyaan</label>
                            <textarea name="isi_pertanyaan"
                                      class="form-control"
                                      rows="4">{{ old('isi_pertanyaan', $pertanyaan->isi_pertanyaan) }}</textarea>
                        </div>

                        {{-- JAWABAN --}}
                        <div class="form-group">
                            <label>Jawaban</label>
                            <textarea name="jawaban"
                                      class="form-control"
                                      rows="4">{{ old('jawaban', $pertanyaan->jawaban) }}</textarea>
                        </div>

                        {{-- STATUS --}}
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="Menunggu"
                                    {{ old('status', $pertanyaan->status) == 'Menunggu' ? 'selected' : '' }}>
                                    Menunggu
                                </option>
                                <option value="Sudah"
                                    {{ old('status', $pertanyaan->status) == 'Sudah' ? 'selected' : '' }}>
                                    Sudah
                                </option>
                            </select>
                        </div>

                        {{-- BUTTON --}}
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>

                            <a href="{{ route('pertanyaan.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </section>

</div>

@endsection