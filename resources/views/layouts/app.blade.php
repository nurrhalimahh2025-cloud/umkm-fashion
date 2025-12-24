<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Local Fashion Sell - @yield('title')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <style>
        :root {
            /* Cute Soft Pink Palette (Kawaii) */
            --pink-primary: #ffb7c5; /* Sakura Pink */
            --pink-dark: #ff8da1;    /* Darker Pastel Pink */
            --pink-soft: #fff0f5;    /* Lavender Blush */
            --pink-bg: #fff9fb;      /* Very subtle pink background */
            --text-dark: #5a4a4e;    /* Warm brownish gray */
            --text-gray: #8d7b7f;    /* Soft gray */
            --bg-white: #ffffff;
            --border-light: #ffe4e1; /* Misty Rose */
            --radius-main: 25px;     /* Super rounded corners */
            --radius-sm: 15px;
            --font-main: 'Nunito', 'Segoe UI', sans-serif; /* Friendly rounded font */
            --shadow-soft: 0 8px 25px rgba(255, 183, 197, 0.25);
        }

        @auth
            @if(Auth::user()->role === 'admin')
            :root {
                /* Admin Blue Theme Override */
                --pink-primary: #7ec8e3; /* Soft Blue */
                --pink-dark: #5cb3cc;    /* Darker Blue */
                --pink-soft: #e8f4f8;    /* Very Light Blue */
                --pink-bg: #f0f9ff;      /* Blueish White Background */
                --pink-darker: #2b5f82;  /* Navy Blue */
                --text-dark: #2b5f82;    /* Navy Blue Text */
                
                --shadow-soft: 0 8px 25px rgba(126, 200, 227, 0.25);
                
                /* Gradient override if needed */
                --gradient-primary: linear-gradient(135deg, #7ec8e3, #5cb3cc);
            }
            
            body {
                background-image: radial-gradient(circle at 10% 20%, rgb(240, 249, 255) 0%, rgb(255, 255, 255) 90%);
            }
            
            /* Admin Footer Override */
            .footer h5, 
            .footer .text-muted.small.leading-relaxed {
                color: white !important;
            }
            
            .footer h5 {
                font-weight: 900 !important; /* Extra Bold for Admin */
            }
            
            .footer .btn-sm {
                color: white !important;
                border-color: white !important;
            }
            
            .footer .btn-sm:hover {
                background-color: rgba(255,255,255,0.2) !important;
            }
            @endif
        @endauth
        
        body {
            font-family: var(--font-main);
            background-color: var(--pink-bg);
            color: var(--text-dark);
            background-image: radial-gradient(circle at 10% 20%, rgb(255, 240, 245) 0%, rgb(255, 249, 251) 90%);
        }
        
        .navbar-custom {
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: var(--shadow-soft);
            padding: 15px 0;
            border-bottom: 2px solid var(--pink-soft);
            backdrop-filter: blur(10px);
            position: relative;
            z-index: 1050;
        }
        
        .navbar-custom .dropdown-menu {
            z-index: 1060;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 24px;
            color: var(--text-dark) !important;
            letter-spacing: -0.5px;
        }

        .nav-link {
            color: var(--text-dark) !important;
            font-weight: 700;
            font-size: 15px;
            text-transform: capitalize; /* Friendly case */
            padding: 8px 20px !important;
            border-radius: 20px;
            transition: all 0.3s;
        }
        
        .nav-link:hover {
            color: var(--pink-dark) !important;
            background-color: var(--pink-soft);
        }
        
        .card-custom {
            background: white;
            border: 2px solid white;
            border-radius: var(--radius-main);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); /* Bouncy effect */
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(220, 200, 210, 0.1);
        }
        
        .card-custom:hover {
            box-shadow: var(--shadow-soft);
            transform: translateY(-5px) scale(1.02);
            border-color: var(--pink-primary);
        }
        
        .btn-pink {
            background-color: var(--pink-primary);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 700;
            font-size: 14px;
            box-shadow: 0 4px 10px rgba(255, 183, 197, 0.4);
            transition: all 0.3s;
        }

        .btn-pink:hover {
            background-color: var(--pink-dark);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(255, 141, 161, 0.5);
        }

        .btn-pink-outline {
            background-color: white;
            color: var(--pink-dark);
            border: 2px solid var(--pink-primary);
            padding: 10px 28px;
            border-radius: 50px;
            font-weight: 700;
            transition: all 0.3s;
        }

        .btn-pink-outline:hover {
            background-color: var(--pink-soft);
            color: var(--pink-dark);
            transform: translateY(-2px);
        }
        
        .table-custom {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(255, 102, 178, 0.1);
        }
        
        .table-custom thead {
            background: linear-gradient(135deg, var(--pink-dark), var(--pink-darker));
            color: white;
        }
        
        .footer {
            background: var(--gradient-primary);
            color: white;
            padding: 30px 0;
            margin-top: 50px;
            box-shadow: 0 -10px 20px rgba(255, 154, 158, 0.1);
        }
        
        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }
        
        .category-badge {
            background-color: var(--pink-medium);
            color: var(--pink-darker);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 500;
        }
        
        .alert-custom {
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .welcome-section {
            background: white;
            border-radius: 20px;
            padding: 30px;
            color: var(--pink-deep);
            margin-bottom: 30px;
            box-shadow: var(--shadow-soft);
            border: 1px solid rgba(255, 255, 255, 0.8);
            position: relative;
            overflow: hidden;
        }
        
        .welcome-section::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 5px;
            background: var(--gradient-primary);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fas fa-heart me-2"></i>Huntrix Fashion
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <!-- Right Side Of Navbar -->
                <ul class="navbar-nav ms-auto align-items-center">
                    <!-- Unified Marketplace Menu -->
                    @if(!Auth::check() || Auth::user()->role !== 'admin')
                    <li class="nav-item me-2">
                        <a class="nav-link" href="{{ url('/') }}" title="Home">
                            <i class="fas fa-home"></i>
                        </a>
                    </li>
                    @endif
                    

                    
                    @auth
                        @if(Auth::user()->role === 'admin')
                        <li class="nav-item me-2">
                            <a class="nav-link" href="{{ route('admin.products.index') }}">
                                <i class="fas fa-store me-1"></i>Sell
                            </a>
                        </li>
                        @else
                        <!-- User Menus -->
                        <li class="nav-item me-1">
                            <a class="nav-link" href="{{ route('products.index') }}" title="Produk">
                                <i class="fas fa-store text-pink-primary" style="font-size: 1.2rem;"></i>
                            </a>
                        </li>
                        <li class="nav-item me-1">
                            <a class="nav-link position-relative" href="{{ route('cart.index') }}" title="Keranjang">
                                <i class="fas fa-shopping-cart text-pink-primary" style="font-size: 1.2rem;"></i>
                                @if(count((array) session('cart')) > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-pink text-white" style="font-size: 0.6em;">
                                        {{ count((array) session('cart')) }}
                                    </span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item me-2">
                            <a class="nav-link" href="{{ route('payments.index') }}" title="Pembayaran">
                                <i class="fas fa-wallet text-pink-primary" style="font-size: 1.2rem;"></i>
                            </a>
                        </li>
                        <li class="nav-item me-2">
                            <a class="nav-link" href="{{ route('orders.index') }}" title="Pembelian">
                                <i class="fas fa-shopping-bag text-pink-primary" style="font-size: 1.2rem;"></i>
                            </a>
                        </li>
                        <li class="nav-item me-2">
                            <a class="nav-link position-relative" href="{{ route('chat.index') }}" title="Pesan">
                                <i class="fas fa-comment-dots text-pink-primary" style="font-size: 1.2rem;"></i>
                                @if($unread_chats > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6em;">
                                        {{ $unread_chats }}
                                    </span>
                                @endif
                            </a>
                        </li>
                        @endif
                    @endauth

                    @auth
                        @if(Auth::user()->role === 'admin')
                        <li class="nav-item me-2">
                            <a class="nav-link" href="{{ route('admin.report') }}"><i class="fas fa-chart-line me-1"></i>Laporan</a>
                        </li>
                        <li class="nav-item me-2">
                            <a class="nav-link position-relative" href="{{ route('admin.chat.index') }}">
                                <i class="fas fa-comments me-1"></i>Chat
                                @if($unread_chats > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6em;">
                                        {{ $unread_chats }}
                                    </span>
                                @endif
                            </a>
                        </li>
                        @endif
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-2 overflow-hidden border border-white shadow-sm" style="width: 32px; height: 32px; background-color: #ffb7c5; color: white;">
                                    @if(Auth::user()->avatar)
                                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-100 h-100 object-fit-cover" alt="Avatar">
                                    @else
                                        <i class="fas fa-user"></i>
                                    @endif
                                </div>
                                <span class="fw-bold">{{ Auth::user()->name }}</span>
                            </a>

                            <div class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 p-3" style="min-width: 260px;" aria-labelledby="navbarDropdown">
                                <!-- User Info Header -->
                                <div class="text-center pb-3 mb-2 border-bottom">
                                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2 overflow-hidden border border-2 border-white shadow-sm" style="width: 70px; height: 70px; background: linear-gradient(135deg, #ffb7c5, #ff8da1);">
                                        @if(Auth::user()->avatar)
                                            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-100 h-100 object-fit-cover" alt="Avatar">
                                        @else
                                            <i class="fas fa-user fa-2x text-white"></i>
                                        @endif
                                    </div>
                                    <h6 class="fw-bold mb-0 text-truncate px-3">{{ Auth::user()->name }}</h6>
                                    <small class="text-muted text-truncate d-block px-3">{{ Auth::user()->email }}</small>
                                </div>
                                
                                @if(Auth::user()->role !== 'admin')
                                <a class="dropdown-item rounded-3 py-2 mb-1" href="{{ route('profile.edit') }}">
                                    <i class="fas fa-user-edit me-2 text-pink-primary" style="width: 20px;"></i> Edit Profil
                                </a>
                                @endif
                                
                                <!-- Logout Button -->
                                <div class="pt-2 mt-2 border-top">
                                    <a class="dropdown-item d-flex align-items-center justify-content-center py-2 rounded-3 text-danger fw-bold hover-bg-danger-soft" 
                                       href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                       style="background-color: #fff0f0;">
                                        <i class="fas fa-sign-out-alt me-2"></i> Keluar
                                    </a>
                                </div>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </li>
                    @endauth

                    @guest
                        @if (Route::has('login'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                            </li>
                        @endif

                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">{{ __('Daftar') }}</a>
                            </li>
                        @endif
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @yield('content')
        </div>
    </main>

    <footer class="footer mt-auto" style="background-color: {{ (Auth::check() && Auth::user()->role === 'admin') ? '#0d6efd' : '#fff9fb' }}; border-top: 1px solid {{ (Auth::check() && Auth::user()->role === 'admin') ? '#0d6efd' : '#ffe4e1' }}; padding-top: 60px; padding-bottom: 30px;">
        <div class="container">
            <div class="row gy-5">
                <!-- Brand & About -->
                <!-- Brand & About -->
                <!-- Brand & About -->
                <div class="col-lg-5 col-md-6">
                    <h5 class="fw-bold mb-3" style="color: {{ (Auth::check() && Auth::user()->role === 'admin') ? '#ffffff' : '#ff8da1' }}; letter-spacing: -0.5px;">
                        <i class="fas fa-heart me-2"></i>Huntrix Fashion
                    </h5>
                    <p class="small leading-relaxed mb-4" style="line-height: 1.8; color: black !important;">
                        Kebanggaan <strong>Fashion Lokal Indonesia</strong> dengan gaya *cute* dan *aesthetic*. 
                        Semua produk dipilih dengan penuh cinta untuk menemani hari-harimu.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-sm btn-outline-pink rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; border-color: #ffb7c5; color: {{ (Auth::check() && Auth::user()->role === 'admin') ? '#ffffff' : '#ff8da1' }};">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="btn btn-sm btn-outline-pink rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; border-color: #ffb7c5; color: {{ (Auth::check() && Auth::user()->role === 'admin') ? '#ffffff' : '#ff8da1' }};">
                            <i class="fab fa-tiktok"></i>
                        </a>
                        <a href="#" class="btn btn-sm btn-outline-pink rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; border-color: #ffb7c5; color: {{ (Auth::check() && Auth::user()->role === 'admin') ? '#ffffff' : '#ff8da1' }};">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>

                <!-- Contact & Info -->
                <div class="col-lg-5 col-md-12 ms-auto mt-4 mt-lg-0">
                    <h6 class="fw-bold mb-4" style="color: {{ (Auth::check() && Auth::user()->role === 'admin') ? '#ffffff' : '#ff8da1' }};">Hubungi Kami</h6>
                    <div class="d-flex flex-column gap-3 small text-muted">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-map-marker-alt mt-1 me-3 text-pink-primary"></i>
                            <div>
                                <strong class="d-block text-dark">Alamat Toko</strong>
                                Jl. Parakan No. 127, Kecamatan Kertek,<br> Wonosobo, 12150
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-envelope me-3 text-pink-primary"></i>
                            <div>
                                <strong class="d-block text-dark">Email Support</strong>
                                hello@huntrix.com
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-phone-alt me-3 text-pink-primary"></i>
                            <div>
                                <strong class="d-block text-dark">WhatsApp Admin</strong>
                                +62 812 3456 7890
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <hr class="my-5" style="border-color: #ffe4e1; opacity: 0.5;">

            <!-- Bottom Footer -->
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start small text-muted">
                    &copy; {{ date('Y') }} <strong>Huntrix Fashion</strong>. All rights reserved.
                </div>
                <div class="col-md-6 text-center text-md-end small text-muted">
                    Made with <i class="fas fa-heart text-pink-primary mx-1"></i> in Indonesia
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                var alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    var bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });
        
        // Confirm delete
        function confirmDelete(event) {
            if (!confirm('Apakah Anda yakin ingin menghapus produk ini?')) {
                event.preventDefault();
            }
        }
    </script>
    
    @stack('scripts')
</body>
</html>