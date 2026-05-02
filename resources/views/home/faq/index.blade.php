@extends('layouts.master')
@section('content')

<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- Judul Halaman -->
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold">Data FAQ</h1>
                </div>
                <!-- Breadcrumb -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard.index') }}">
                                <i class="fas fa-home"></i> Home
                            </a>
                        </li>
                        <li class="breadcrumb-item active">FAQ</li>
                    </ol>
                </div>

            </div>
        </div>
    </div>
    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            <!-- Alert -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="card">
                <!-- Card Header -->
              <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Table FAQ</h3>
                <div class="ml-auto d-flex align-items-center">
                    <form action="{{ route('faq.index') }}" method="GET" class="form-inline mr-2 mb-0">
                        <input type="text"
                            name="search"
                            class="form-control form-control-sm mr-2"
                            placeholder="Search"
                            value="{{ request('search') }}">
                        <button class="btn btn-sm btn-secondary">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                    <a href="{{ route('faq.create') }}"
                    class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah FAQ
                    </a>
                </div>
            </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Admin</th>
                                <th width="15%">Pertanyaan FAQ</th>
                                <th width="20%">Jawaban FAQ</th>
                                <th>Tanggal Dibuat</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($faq as $f)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $f->admin->nama ?? '-' }}</td>

                                    <td class="align-middle">
                                        {!! nl2br(e($f->pertanyaan_faq)) !!}
                                    </td>

                                    <td class="align-middle">
                                        {!! nl2br(e($f->jawaban_faq)) !!}
                                    </td>

                                    <td>
                                        {{ $f->tgl_dibuat }}
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex justify-content-center">

                                            <a href="{{ route('faq.edit', $f->id) }}"
                                               class="btn btn-warning btn-sm mr-1">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('faq.destroy', $f->id) }}"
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
                                    <td colspan="6" class="text-center">
                                        Data FAQ belum tersedia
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
