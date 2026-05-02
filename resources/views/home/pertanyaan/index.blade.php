@extends('layouts.master')
@section('content')

<div class="content-wrapper">

    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold">Data Pertanyaan</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard.index') }}">
                                <i class="fas fa-home"></i> Home
                            </a>
                        </li>
                        <li class="breadcrumb-item active">Pertanyaan</li>
                    </ol>
                </div>

            </div>
        </div>
    </div>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="card">
                <!-- HEADER -->
                <div class="card-header d-flex align-items-center">
                    <h3 class="card-title">Table Pertanyaan</h3>
                    <div class="ml-auto d-flex align-items-center">
                        <form action="{{ route('pertanyaan.index') }}" method="GET"
                              class="form-inline mr-2 mb-0">
                            <input type="text"
                                   name="search"
                                   class="form-control form-control-sm mr-2"
                                   placeholder="Search"
                                   value="{{ request('search') }}">
                            <button class="btn btn-sm btn-secondary">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                        <a href="{{ route('pertanyaan.create') }}"
                           class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah Pertanyaan
                        </a>
                    </div>
                </div>
                <!-- BODY -->
                <div class="card-body table-responsive">
                    <style>
                        .table td,
                        .table th {
                            vertical-align: top !important;
                        }
                    </style>
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Tgl</th>
                                <th>Nama Masyarakat</th>
                                <th>Nama Admin</th>
                                <th width="15%">Isi Pertanyaan</th>
                                <th width="15%">Jawaban</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($pertanyaan as $item)
                                <tr>

                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->tgl }}</td>

                                    <td>
                                        {{ $item->masyarakat->nama ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->admin->nama ?? '-' }}
                                    </td>

                                    <!-- FIX UTAMA DI SINI -->
                                    <td style="vertical-align: top;">
                                        {!! nl2br(e($item->isi_pertanyaan)) !!}
                                    </td>

                                    <td style="vertical-align: top;">
                                        {!! nl2br(e($item->jawaban ?? '-')) !!}
                                    </td>

                                    <td>
                                        @if($item->status == 'menunggu')
                                            <span class="badge badge-warning">Menunggu</span>
                                        @else
                                            <span class="badge badge-success">Sudah</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex justify-content-center">

                                            <a href="{{ route('pertanyaan.edit', $item->id) }}"
                                               class="btn btn-warning btn-sm mr-1">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('pertanyaan.destroy', $item->id) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Apakah anda yakin mau hapus?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">
                                        Data Pertanyaan belum tersedia
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </section>

</div>

@endsection
