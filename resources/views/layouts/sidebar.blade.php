<aside class="main-sidebar elevation-4">

    <!-- Brand -->
    <div class="brand-link text-center py-3">
        <img src="{{ asset('assets/dist/img/psdmbp2.png') }}"
             alt="Logo PSDMBP"
             style="width:45px;">
        <div style="color:#f4c430; font-weight:600; font-size:14px; margin-top:8px;">
            SISTEM INFORMASI LAYANAN<br>
            PSDMBP
        </div>
    </div>
    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">
                <li class="nav-item">
                    <a href="{{route('dashboard.index')}}"
                       class="nav-link {{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item has-treeview
                    {{ request()->routeIs('admin.*','masyarakat.*','layanan.*','faq.*','pertanyaan.*') ? 'menu-open' : '' }}">
                    <a href="#"
                       class="nav-link {{ request()->routeIs('admin.*','masyarakat.*','layanan.*','faq.*','pertanyaan.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-database"></i>
                        <p>
                           Menu Utama
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.index') }}"
                               class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                                <i class="fas fa-user nav-icon"></i>
                                <p>Kelola Data Admin</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('masyarakat.index') }}"
                               class="nav-link {{ request()->routeIs('masyarakat.*') ? 'active' : '' }}">
                                <i class="fas fa-users nav-icon"></i>
                                <p>Kelola Data Masyarakat</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('layanan.index') }}"
                               class="nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}">
                                <i class="fas fa-clipboard-list nav-icon"></i>
                                <p>Kelola Data Layanan </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('faq.index')}}"
                               class="nav-link {{ request()->routeIs('faq.*') ? 'active' : '' }}">
                                <i class="fas fa-question-circle nav-icon"></i>
                                <p>Kelola Data FAQ</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('pertanyaan.index')}}"
                               class="nav-link {{ request()->routeIs('pertanyaan.*') ? 'active' : '' }}">
                                <i class="fas fa-comments nav-icon"></i>
                                <p>Kelola Data Pertanyaan</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="{{route('laporan.pertanyaan')}}"
                        class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <i class="fas fa-print nav-icon"></i>
                      <p>Cetak Laporan</p>
                </a>
            </li>
                <li class="nav-item has-treeview
                    {{ request()->routeIs('profil.*') ? 'menu-open' : '' }}">
                    <a href="#"
                       class="nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-cog"></i>
                        <p>
                            Pengaturan Sistem
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{route('profil.index')}}"
                               class="nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}">
                                <i class="fas fa-building nav-icon"></i>
                                <p>Profil Perusahaan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('actionLogout')}}"
                               class="nav-link logout-btn">
                                <i class="fas fa-sign-out-alt nav-icon"></i>
                                <p>Logout</p>
                            </a>
                        </li>

                    </ul>
                </li>

            </ul>
        </nav>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  // Tangkap klik link logout
  document.querySelectorAll('a[href="{{ route('actionLogout') }}"]').forEach(function(el) {
    el.addEventListener('click', function(e) {
      e.preventDefault();

      Swal.fire({
        title: 'Yakin mau logout?',
        text: "Kamu akan keluar dari sistem!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Logout!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = "{{ route('actionLogout') }}";
        }
      });
    });
  });
</script>
    </div>
</aside>
