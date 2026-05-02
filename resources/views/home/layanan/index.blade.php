@extends('layouts.master')
@section('content')

<div class="content-wrapper">

    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold">Data Layanan</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard.index') }}">
                                <i class="fas fa-home"></i> Home
                            </a>
                        </li>
                        <li class="breadcrumb-item active">Data Layanan</li>
                    </ol>
                </div>

            </div>
        </div>
    </div>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            <!-- ALERT -->
            @if (session('success'))
                <div class="alert alert-info m-3">
                    {{ session('success') }}
                </div>
            @endif
            <div class="card">

                <div class="card-header d-flex align-items-center">

                    <h3 class="card-title mb-0">Table Layanan</h3>

                    <div class="ml-auto d-flex align-items-center">

                        <form action="{{ route('layanan.index') }}" method="GET" class="form-inline mr-2 mb-0">
                            <input type="text" name="search"
                                   class="form-control form-control-sm mr-2"
                                   placeholder="Search"
                                   value="{{ request('search') }}">

                            <button type="submit" class="btn btn-sm btn-secondary">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>

                        <a href="{{ route('layanan.create') }}"
                           class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah Layanan
                        </a>

                    </div>
                </div>

                <style>
                    table td, table th {
                        vertical-align: top !important;
                    }

                    td {
                        line-height: 1.5;
                    }
                </style>

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover">

                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th width="12%">Tgl</th>
                                <th width="15%">Nama Layanan</th>
                                <th width="15%">Nama Admin</th>
                                <th width="15%">Deskripsi</th>
                                <th width="20%">Syarat</th>
                                <th width="20%">Alur</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($layanan as $l)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($l->tgl)->format('d-m-Y') }}
                                    </td>

                                    <td>{{ $l->nama_layanan }}</td>

                                    <td>{{ $l->admin->nama ?? '-' }}</td>

                                    <td>
                                        {!! nl2br(e($l->deskripsi)) !!}
                                    </td>

                                    <td>
                                        {!! nl2br(e($l->syarat)) !!}
                                    </td>

                                    <td>
                                        {!! nl2br(e($l->alur)) !!}
                                    </td>

                                    <td class="align-top">
                                        <div class="d-flex justify-content-between align-items-start" style="gap:10px;">

                                            <a href="{{ route('layanan.edit', $l->id) }}"
                                               class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                               style="width:36px; height:36px;">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('layanan.destroy', $l->id) }}"
                                                  method="POST" class="m-0">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm d-flex align-items-center justify-content-center"
                                                        style="width:36px; height:36px;"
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
                                        Data Layanan belum tersedia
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
