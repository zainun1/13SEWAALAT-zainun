<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Brand -->
    <a href="/dashboard" class="brand-link">
        <span class="brand-text font-weight-light ml-2">Admin Panel</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- User Panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
               <a href="#" class="d-block">{{ session('nama') }}</a>
                <small class="text-light">Administrator</small>
            </div>
        </div>

        <!-- Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">

                <li class="nav-item">
                    <a href="/dashboard" class="nav-link">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- MASTER -->
                <li class="nav-header">MASTER DATA</li>

                <li class="nav-item">
                  <a href="{{ route('user.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Data User</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('dashboard.admin') }}" class="nav-link">
                        <i class="nav-icon fas fa-list"></i>
                        <p>Kategori</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/merk" class="nav-link">
                        <i class="nav-icon fas fa-tags"></i>
                        <p>Merk</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/kondisi" class="nav-link">
                        <i class="nav-icon fas fa-check-circle"></i>
                        <p>Kondisi</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/alat" class="nav-link">
                        <i class="nav-icon fas fa-tools"></i>
                        <p>Alat</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/penyewa" class="nav-link">
                        <i class="nav-icon fas fa-user-friends"></i>
                        <p>Penyewa</p>
                    </a>
                </li>

                <!-- TRANSAKSI -->
                <li class="nav-header">TRANSAKSI</li>

                <li class="nav-item">
                    <a href="/pemesanan" class="nav-link">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>Pemesanan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/pembayaran" class="nav-link">
                        <i class="nav-icon fas fa-money-bill"></i>
                        <p>Pembayaran</p>
                    </a>
                </li>

                <!-- ARTIKEL -->
                <li class="nav-header">ARTIKEL</li>

                <li class="nav-item">
                    <a href="/artikel" class="nav-link">
                        <i class="nav-icon fas fa-newspaper"></i>
                        <p>Artikel</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/komentar" class="nav-link">
                        <i class="nav-icon fas fa-comments"></i>
                        <p>Komentar</p>
                    </a>
                </li>

                <!-- LAPORAN -->
                <li class="nav-header">LAPORAN</li>

                <li class="nav-item">
                    <a href="/laporan/bulanan" class="nav-link">
                        <i class="nav-icon fas fa-file"></i>
                        <p>Laporan Bulanan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/laporan/tahunan" class="nav-link">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>Laporan Tahunan</p>
                    </a>
                </li>
<li class="nav-item">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="nav-link bg-transparent border-0 text-white">
            <i class="nav-icon fas fa-sign-out-alt"></i>
            <p>Keluar</p>
        </button>
    </form>
</li>
                <li class="nav-item">
                    <a href="/laporan/kas" class="nav-link">
                        <i class="nav-icon fas fa-coins"></i>
                        <p>Arus Kas</p>
                    </a>
                </li>

            </ul>
        </nav>

    </div>
</aside>