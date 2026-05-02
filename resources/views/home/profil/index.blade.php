@extends('layouts.master')

@section('content')
<div class="content-wrapper">
<section class="content pt-3">
<div class="container-fluid">
<div class="card shadow-sm">
<div class="card-body">
    <div class="position-relative text-center mb-4">
        <div style="position:absolute; right:0; top:0;">
            <a href="{{ route('profil.edit') }}" class="btn btn-warning btn-sm">
                <i class="fas fa-pen"></i> Edit Profil
            </a>
        </div>
        <img src="{{ asset('assets/dist/img/psdmbp.png') }}" 
             alt="Logo PSDMBP"
             style="height:100px;" class="mb-3">
        <h4 class="font-weight-bold" style="letter-spacing:0.5px;">
            {{ $profil->nama_instansi ?? '-' }}
        </h4>

    </div>

    <hr>
    <div class="mb-3">
        <h6 class="font-weight-bold">Alamat</h6>
        <p style="font-size:15px;">
            {{ $profil->alamat ?? '-' }}
        </p>
    </div>
    <div class="mb-3">
        <h6 class="font-weight-bold">Deskripsi</h6>
        <p style="font-size:15px; text-align:justify;">
            {{ $profil->deskripsi ?? '-' }}
        </p>
    </div>
    <div class="mb-3">
        <h6 class="font-weight-bold">Visi</h6>
        <p style="font-size:15px;">
            {{ $profil->visi ?? '-' }}
        </p>
    </div>
    <div>
    <h6 class="font-weight-bold">Misi</h6>

    @if(!empty($profil->misi))
        @php
            $misi = array_filter(explode("\n", $profil->misi));
        @endphp

        <ol style="font-size:15px; padding-left:20px;">
            @foreach($misi as $item)
                <li class="mb-2">{{ trim($item) }}</li>
            @endforeach
        </ol>
    @else
        <p>-</p>
    @endif
</div>

</div>
</div>
</div>
</section>
</div>
@endsection