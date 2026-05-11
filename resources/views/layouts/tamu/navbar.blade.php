<nav class="main-header navbar navbar-expand navbar-white navbar-light shadow-sm">

    <!-- LEFT MENU (JANGAN DIUBAH) -->
    <ul class="navbar-nav">

        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('home') }}" class="nav-link">Home</a>
        </li>

        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('daftar.kategori') }}" class="nav-link">Kategori</a>
        </li>

        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('tentang') }}" class="nav-link">Tentang</a>
        </li>

        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('kontak') }}" class="nav-link">Kontak</a>
        </li>

        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('daftarisi') }}" class="nav-link">Daftar Isi</a>
        </li>

    </ul>
<div class="d-flex justify-content-end align-items-center mt-2 mr-3">

    <a href="{{ route('login.user') }}" class="btn btn-primary btn-sm mr-2">
        <i class="fas fa-user-shield"></i> Admin
    </a>

    <a href="{{ route('login.penyewa') }}" class="btn btn-success btn-sm mr-2">
        <i class="fas fa-users"></i> Penyewa
    </a>

    <a href="{{ route('register.penyewa') }}" class="btn btn-outline-dark btn-sm">
        <i class="fas fa-user-plus"></i> Daftar
    </a>

</div>
    <!-- RIGHT MENU (TAMBAHAN LOGIN) -->
    <ul class="navbar-nav ml-auto">

        <!-- SEARCH -->
        <li class="nav-item">
            <form action="{{ url('/tag') }}" method="GET" class="form-inline">
                <div class="input-group input-group-sm">
                    <input class="form-control form-control-navbar"
                           type="search"
                           name="tag"
                           placeholder="Cari artikel...">

                    <div class="input-group-append">
                        <button class="btn btn-navbar">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </li>

        <!-- LOGIN DROPDOWN -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="fas fa-user"></i> Login
            </a>

            <div class="dropdown-menu dropdown-menu-right">

                <a href="{{ route('login.user') }}" class="dropdown-item">
                    <i class="fas fa-user-shield mr-2"></i> Admin / Petugas
                </a>

                <div class="dropdown-divider"></div>

                <a href="{{ route('login.penyewa') }}" class="dropdown-item">
                    <i class="fas fa-users mr-2"></i> Penyewa
                </a>

                <a href="{{ route('register.penyewa') }}" class="dropdown-item">
                    <i class="fas fa-user-plus mr-2"></i> Daftar
                </a>

            </div>
        </li>

    </ul>
</nav>