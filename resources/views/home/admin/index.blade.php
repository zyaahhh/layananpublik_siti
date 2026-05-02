@extends('layouts.master')
@section('content')

<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- Judul -->
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold">Data Admin</h1>
                </div>
                <!-- Breadcrumb -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard.index') }}">
                                <i class="fas fa-home"></i> Home
                            </a>
                        </li>
                        <li class="breadcrumb-item active">Admin</li>
                    </ol>
                </div>

            </div>
        </div>
    </div>
    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            @if (session('success'))
                <div class="alert alert-info">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card">
<div class="card-header d-flex align-items-center">
    <h3 class="card-title">Table Admin</h3>

    <form action="{{ route('admin.index') }}" method="GET" class="form-inline ml-auto mr-2">
        <input type="text" name="search"
               class="form-control form-control-sm mr-2"
               placeholder="Search"
               value="{{ request('search') }}">
        <button type="submit" class="btn btn-sm btn-secondary">
            <i class="fas fa-search"></i>
        </button>
    </form>

    <a href="{{ route('admin.create') }}"
       class="btn btn-primary btn-sm">
        <i class="fas fa-plus"></i> Tambah Admin
    </a>
</div>

                 <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>No Telp</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($admin as $a)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $a->nama }}</td>
                                    <td>{{ $a->username }}</td>
                                    <td>{{ $a->no_telp }}</td>
                                    <td class="text-center">
                                        <a class="btn btn-warning btn-sm mr-1"
                                           href="{{ route('admin.edit', $a->id) }}">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <a class="btn btn-danger btn-sm"
                                           href="{{ route('admin.destroy', $a->id) }}"
                                           onclick="return confirm('Apakah anda yakin mau hapus?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        Data Admin belum tersedia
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
