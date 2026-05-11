<aside class="main-sidebar sidebar-dark-info elevation-4">

    <!-- Brand -->
    <a href="/penyewa/dashboard" class="brand-link">
        <span class="brand-text font-weight-light ml-2">Panel Penyewa</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- User Info -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
                <a href="#" class="d-block">
                    {{ auth('penyewa')->user()->nama ?? 'Penyewa' }}
                </a>
                <small class="text-light">Member</small>
            </div>
        </div>

        <!-- Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="/penyewa/dashboard" class="nav-link">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Pemesanan -->
                <li class="nav-header">TRANSAKSI</li>

                <li class="nav-item">
                    <a href="/penyewa/pemesanan" class="nav-link">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>Riwayat Pemesanan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/penyewa/pemesanan/create" class="nav-link">
                        <i class="nav-icon fas fa-plus-circle"></i>
                        <p>Buat Pemesanan</p>
                    </a>
                </li>

                <!-- Pembayaran -->
                <li class="nav-item">
                    <a href="/penyewa/pembayaran" class="nav-link">
                        <i class="nav-icon fas fa-money-bill"></i>
                        <p>Pembayaran</p>
                    </a>
                </li>

                <!-- Profil -->
                <li class="nav-header">AKUN</li>

                <li class="nav-item">
                    <a href="/penyewa/profil" class="nav-link">
                        <i class="nav-icon fas fa-user"></i>
                        <p>Profil Saya</p>
                    </a>
                </li>

            </ul>
        </nav>

    </div>
</aside>