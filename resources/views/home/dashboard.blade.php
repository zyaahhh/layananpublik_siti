@extends('layouts.master')

@section('content')
<div class="content-wrapper">
<style>
body {
  background-color: #f8fafc;
}

/* CARD */
.dashboard-card {
  border-radius: 16px;
  border: none;
  border: 1px solid #e5e7eb;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
  transition: 0.25s;
}

.dashboard-card:hover {
  transform: translateY(-6px);
  border-color: #3b82f6;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
  cursor: pointer;
}

/* ICON */
.icon-box {
  width: 70px;
  height: 70px;
  border-radius: 16px;
  background: #e0edff;
  color: #3b82f6;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 26px;
}

/* TABLE */
.table td, .table th {
  padding: 12px;
}

.table-hover tbody tr:hover {
  background-color: #f1f5f9;
}

/* CARD CUSTOM */
.custom-card {
  border-radius: 14px;
  border: none;
  border: 1px solid #e5e7eb; 
  box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.card-header {
  border-radius: 14px 14px 0 0 !important;
}
.custom-table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  border-radius: 12px;
  overflow: hidden;
  background: #ffffff;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

/* HEADER */
.custom-table thead th {
  background: #f9fafb;
  font-weight: 600;
  text-align: center;
  padding: 14px;
  border-bottom: 2px solid #e5e7eb;
}

/* BODY */
.custom-table td {
  padding: 12px;
  border-bottom: 1px solid #f1f5f9;
}

/* GARIS VERTIKAL */
.custom-table td,
.custom-table th {
  border-right: 1px solid #f1f5f9;
}

.custom-table td:last-child,
.custom-table th:last-child {
  border-right: none;
}

/* ZEBRA STRIPE */
.custom-table tbody tr:nth-child(even) {
  background-color: #fcfcfc;
}

/* HOVER EFFECT */
.custom-table tbody tr {
  transition: 0.2s;
}

.custom-table tbody tr:hover {
  background-color: #eef6ff;
  transform: scale(1.002);
}

/* BORDER LUAR HALUS */
.custom-table {
  border: 1px solid #e5e7eb;
}

/* RESPONSIVE FIX */
.table-responsive {
  border-radius: 12px;
  overflow: hidden;
}
</style>
  <!-- HEADER -->
  <div class="content-header">
    <div class="container-fluid py-4 px-4">
      <h2 class="font-weight-bold mb-1">Dashboard Admin</h2>
      <p class="text-muted mb-0">Sistem Informasi Layanan Publik</p>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid px-4">

      @php
        $cards = [
          ['icon'=>'fa-users','total'=>$totalMasyarakat,'label'=>'Masyarakat','route'=>'masyarakat.index'],
          ['icon'=>'fa-clipboard-list','total'=>$totalLayanan,'label'=>'Layanan','route'=>'layanan.index'],
          ['icon'=>'fa-question-circle','total'=>$totalFaq,'label'=>'FAQ','route'=>'faq.index'],
          ['icon'=>'fa-comments','total'=>$totalPertanyaan,'label'=>'Pertanyaan','route'=>'pertanyaan.index'],
        ];
      @endphp

      <!-- CARD -->
      <div class="row">
        @foreach($cards as $c)
        <div class="col-lg-3 col-md-6 mb-4">

          <a href="{{ route($c['route']) }}" class="text-decoration-none text-dark">
            <div class="card dashboard-card h-100 text-center p-4">

              <!-- ICON -->
              <div class="icon-box mx-auto mb-3">
                <i class="fas {{ $c['icon'] }}"></i>
              </div>

              <!-- TOTAL -->
              <h3 class="font-weight-bold mb-1">{{ $c['total'] }}</h3>

              <!-- LABEL -->
              <p class="text-muted mb-0">Jumlah {{ $c['label'] }}</p>

            </div>
          </a>

        </div>
        @endforeach
      </div>

      <div class="card custom-card mt-4">
        <div class="card-header bg-warning">
          <h5 class="mb-0 font-weight-bold">History Terakhir Pertanyaan</h5>
        </div>

        <div class="card-body table-responsive">
         <table class="table custom-table text-sm">
            <thead class="text-center">
              <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Admin</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse($history_pertanyaan as $i => $p)
              <tr>
                <td class="text-center">{{ $i+1 }}</td>
                <td>{{ $p->tgl }}</td>
                <td>{{ $p->masyarakat->nama ?? '-' }}</td>
                <td>{{ $p->admin->nama ?? '-' }}</td>
                <td class="text-center">
                  @if($p->status == 'menunggu')
                    <span class="badge badge-warning badge-pill px-3 py-2">Menunggu</span>
                  @elseif($p->status == 'sudah')
                    <span class="badge badge-success badge-pill px-3 py-2">Selesai</span>
                  @else
                    <span class="badge badge-secondary badge-pill px-3 py-2">
                      {{ ucfirst($p->status) }}
                    </span>
                  @endif
                </td>
              </tr>

              @empty
              <tr>
                <td colspan="5" class="text-center text-muted py-4">
                  <i class="fas fa-folder-open"></i><br>
                  Belum ada data
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <!-- HISTORY LAYANAN -->
      <div class="card custom-card mt-4">
        <div class="card-header bg-warning">
          <h5 class="mb-0 font-weight-bold">History Terakhir Layanan</h5>
        </div>

        <div class="card-body table-responsive">
          <table class="table custom-table text-sm">
            <thead class="text-center">
              <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Layanan</th>
                <th>Admin</th>
                <th>Deskripsi</th>
                <th>Syarat</th>
                <th>Alur</th>
              </tr>
            </thead>
            <tbody>
              @forelse($history_layanan as $i => $l)
              <tr>
                <td class="text-center">{{ $i+1 }}</td>
                <td>{{ $l->tgl }}</td>
                <td>{{ $l->nama_layanan }}</td>
                <td>{{ $l->admin->nama ?? '-' }}</td>
                <td>{{ Str::limit($l->deskripsi, 40) }}</td>
                <td>{{ Str::limit($l->syarat, 40) }}</td>
                <td>{{ Str::limit($l->alur, 40) }}</td>
              </tr>

              @empty
              <tr>
                <td colspan="7" class="text-center text-muted py-4">
                  <i class="fas fa-folder-open"></i><br>
                  Belum ada data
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
