<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Informasi E-Voting Pemilihan Ketua dan Wakil Ketua Badan Eksekutif Mahasiswa (BEM)">
    <meta name="author" content="Universitas E-Voting">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - E-Voting BEM</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Style CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    @yield('styles')
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <i class="fa-solid fa-check-to-slot me-2"></i>
                <span>E-VOTE BEM</span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <!-- Jika Login Sebagai Mahasiswa -->
                    @if(Auth::guard('mahasiswa')->check())
                        <li class="nav-item">
                            <a class="nav-link text-white me-3" href="{{ route('dashboard') }}">
                                <i class="fa-solid fa-house me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white me-3" href="{{ route('realcount') }}">
                                <i class="fa-solid fa-chart-pie me-1"></i> Real Count
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white fw-bold bg-white bg-opacity-10 px-3 py-2 rounded" href="#" id="studentDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-user-circle me-1"></i> {{ Auth::guard('mahasiswa')->user()->nama }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2" aria-labelledby="studentDropdown">
                                <li class="dropdown-header text-dark">
                                    <div class="fw-bold">{{ Auth::guard('mahasiswa')->user()->nim }}</div>
                                    <small class="text-muted">{{ Auth::guard('mahasiswa')->user()->prodi }}</small>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-dark d-flex align-items-center" href="{{ route('password.change') }}">
                                        <i class="fa-solid fa-key me-2"></i> Ganti Password
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger d-flex align-items-center" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fa-solid fa-sign-out-alt me-2"></i> Logout
                                    </a>
                                </li>
                            </ul>
                        </li>
                    
                    <!-- Jika Login Sebagai Admin -->
                    @elseif(Auth::guard('admin')->check())
                        <li class="nav-item">
                            <a class="nav-link text-white me-2 fw-bold" href="{{ route('admin.dashboard') }}">
                                <i class="fa-solid fa-gauge me-1"></i> Admin Panel
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white me-2" href="{{ route('admin.mahasiswa') }}">
                                <i class="fa-solid fa-users me-1"></i> Kelola Mahasiswa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white me-2" href="{{ route('admin.kandidat') }}">
                                <i class="fa-solid fa-user-tie me-1"></i> Kelola Kandidat
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white me-2" href="{{ route('admin.jadwal') }}">
                                <i class="fa-solid fa-calendar-days me-1"></i> Kelola Jadwal
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white me-3" href="{{ route('realcount') }}">
                                <i class="fa-solid fa-chart-pie me-1"></i> Real Count
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white fw-bold bg-white bg-opacity-10 px-3 py-2 rounded" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-user-shield me-1"></i> Admin ({{ Auth::guard('admin')->user()->username }})
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2" aria-labelledby="adminDropdown">
                                <li>
                                    <a class="dropdown-item text-danger d-flex align-items-center" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fa-solid fa-sign-out-alt me-2"></i> Logout
                                    </a>
                                </li>
                            </ul>
                        </li>
                    
                    <!-- Jika Belum Login -->
                    @else
                        <li class="nav-item">
                            <a class="nav-link text-white me-3" href="{{ route('realcount') }}">
                                <i class="fa-solid fa-chart-pie me-1"></i> Real Count
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-light fw-bold px-4 rounded-pill shadow-sm" href="{{ route('login') }}">
                                <i class="fa-solid fa-sign-in-alt me-1"></i> Login
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hidden Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    <!-- Main Content -->
    <main class="py-5 flex-shrink-0">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer py-3 bg-white text-center">
        <div class="container">
            <span class="text-muted">&copy; {{ date('Y') }} Komisi Pemilihan Umum Mahasiswa (KPUM). All Rights Reserved.</span>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS (with Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery (Required for AJAX Auto-Refresh) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    @yield('scripts')
</body>
</html>
