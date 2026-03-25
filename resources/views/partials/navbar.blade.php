<nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNavbar">
    <div class="container-fluid px-5 py-4">
        <!-- Logo -->
        <a class="navbar-brand" href="/">
            <img src="{{ asset('images/persib-logo.png') }}" alt="Persib Bandung" height="60">
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Content -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <!-- Center Menu -->
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link px-4" href="/">BERANDA</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-4" href="/jadwal">JADWAL</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-4" href="/member">MEMBER</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-4" href="/media">MEDIA</a>
                </li>
                
                <!-- Dropdown: Tentang Klub -->
                <li class="nav-item dropdown">
                    <a class="nav-link px-4 dropdown-toggle-custom" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        TENTANG KLUB <i class="bi bi-chevron-down ms-1"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-persib">
                        <li><a class="dropdown-item" href="/sejarah">SEJARAH</a></li>
                        <li><a class="dropdown-item" href="/pemain">PEMAIN</a></li>
                        <li><a class="dropdown-item" href="/mitra">MITRA</a></li>
                        <li><a class="dropdown-item" href="/klasemen">KLASEMEN</a></li>
                    </ul>
                </li>

                <!-- Dropdown: Lainnya -->
                <li class="nav-item dropdown">
                    <a class="nav-link px-4 dropdown-toggle-custom" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        LAINNYA <i class="bi bi-chevron-down ms-1"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-persib">
                        <li><a class="dropdown-item" href="/hubungi-kami">HUBUNGI KAMI</a></li>
                        <li><a class="dropdown-item" href="/syarat-ketentuan">SYARAT DAN KETENTUAN</a></li>
                    </ul>
                </li>
            </ul>

            <!-- Login Button -->
            <div class="d-flex">
                <a href="/login" class="btn btn-login px-4 py-2">Login</a>
            </div>
        </div>
    </div>

    <!-- Decorative Blue Wave -->
    <div class="navbar-wave"></div>
</nav>