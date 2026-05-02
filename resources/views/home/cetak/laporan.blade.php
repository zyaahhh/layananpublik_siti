<!DOCTYPE html>
<html>
<head>
<title>Laporan Data</title>

<style>
body{
    font-family:"Times New Roman", serif;
    margin:30px 60px;
    font-size:14px;
    line-height:1.6;
}

.kop{
    border-bottom:3px solid black;
    padding-bottom:10px;
}

.kop-atas{
    display:flex;
    align-items:center;
}

.logo{
    width:130px;
}

.kop-text{
    text-align:center;
    flex:2;
}

.kop-text h2{
    margin:0;
    font-size:20px;
}

.kop-text h3{
    margin:2px 0;
    font-size:16px;
}

.kop-text p{
    margin:2px 0;
    font-size:12px;
}

.kop-bawah{
    display:flex;
    justify-content:space-between;
    font-size:12px;
    margin-top:5px;
    align-items:center;
    text-align:center;
}

.meta{
    margin-top:15px;
}

.meta p{
    margin:3px 0;
}

.paragraf{
    margin-top:15px;
    text-align:justify;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

table, th, td{
    border:1px solid black;
}

th{
    background:#f2f2f2;
}

th, td{
    padding:6px;
    font-size:13px;
}

.center{
    text-align:center;
}

.ttd{
    margin-top:60px;
    float:right;
    text-align:center;
    width:250px;
}
</style>
</head>

<body onload="window.print()">

<!-- KOP SURAT -->
<div class="kop">

    <div class="kop-atas">
        <img src="{{ asset('assets/dist/img/logo2.png') }}" class="logo">

        <div class="kop-text">
            <h2>KEMENTERIAN ENERGI DAN SUMBER DAYA MINERAL</h2>
            <h2>REPUBLIK INDONESIA</h2>
            <h3>BADAN GEOLOGI</h3>
            <h3>PUSAT SUMBER DAYA MINERAL BATUBARA DAN PANAS BUMI</h3>
            <p>Jl. Soekarno – Hatta No 444 Bandung</p>
        </div>
    </div>
    <div class="kop-bawah">
    <div style="width:33%; text-align:left;">Telp: 022-5202698</div>
    <div style="width:33%; text-align:center;">Fax: 022-5226263</div>
    <div style="width:33%; text-align:right;">Email: psdmbp2@esdm.go.id</div>
</div>

</div>

<!-- META -->
<div class="meta">
    <p>
        <b>Nomor</b> : T-440/TU.05/BGD.TU/2026
        <span style="float:right;">{{ date('d F Y') }}</span>
    </p>
    <p><b>Perihal</b> : Laporan Data {{ ucfirst($jenis) }}</p>
    <p><b>Lampiran</b> : -</p>
</div>

<!-- TUJUAN SURAT -->
<p class="paragraf">
Yth.<br>
Kepala Bagian<br>
Di Tempat
</p>

<!-- ISI -->
<p class="paragraf">
Dengan hormat,<br>
Berdasarkan kegiatan pengelolaan data <b>{{ $jenis }}</b>, bersama ini kami sampaikan laporan sebagai berikut:
</p>

<!-- TABEL PERTANYAAN -->
@if($jenis=='pertanyaan')
<table>
<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Masyarakat</th>
    <th>Admin</th>
    <th>Pertanyaan</th>
    <th>Jawaban</th>
    <th>Status</th>
</tr>

@foreach($pertanyaan as $p)
<tr>
    <td class="center">{{ $loop->iteration }}</td>
    <td class="center">{{ \Carbon\Carbon::parse($p->tgl)->format('d-m-Y') }}</td>
    <td>{{ $p->masyarakat->nama ?? '-' }}</td>
    <td>{{ $p->admin->nama ?? '-' }}</td>
    <td>{{ $p->isi_pertanyaan }}</td>
    <td>{{ $p->jawaban }}</td>
    <td class="center">{{ ucfirst($p->status) }}</td>
</tr>
@endforeach
</table>
@endif

<!-- TABEL LAYANAN -->
@if($jenis=='layanan')
<table>
<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Nama Layanan</th>
    <th>Admin</th>
    <th>Deskripsi</th>
    <th>Syarat</th>
    <th>Alur</th>
</tr>

@foreach($layanan as $l)
<tr>
    <td class="center">{{ $loop->iteration }}</td>
    <td class="center">{{ \Carbon\Carbon::parse($l->tgl)->format('d-m-Y') }}</td>
    <td>{{ $l->nama_layanan }}</td>
    <td>{{ $l->admin->nama ?? '-' }}</td>
    <td>{{ $l->deskripsi }}</td>
    <td>{{ $l->syarat }}</td>
    <td>{{ $l->alur }}</td>
</tr>
@endforeach
</table>
@endif

<!-- PENUTUP -->
<p class="paragraf">
Demikian laporan ini kami sampaikan untuk digunakan sebagaimana mestinya.
Atas perhatian dan kerja samanya kami ucapkan terima kasih.
</p>

<!-- TTD -->
<div class="ttd">
    <p>Bandung, {{ date('d F Y') }}</p>
    <br><br><br>
    <p><strong>(_____________________)</strong></p>
    <p>Penanggung Jawab</p>
</div>

</body>
</html>
