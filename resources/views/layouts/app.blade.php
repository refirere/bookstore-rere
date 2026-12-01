<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="application-name" content="BookStoreLyn">
    <meta name="publisher" content="BookStoreLyn (PustakaKita)">
    <title>@yield('title', 'BookStoreLyn - Toko Buku Online')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        lyn: {
                            primary: '#E8BFCB',
                            'primary-hover': '#DFADBD',
                            secondary: '#F5E5EA',
                            bg: '#FFF9FA',
                            surface: '#FFFFFF',
                            text: '#51434A',
                            muted: '#95858C',
                            border: '#F0E2E7',
                            active: '#EBCBD5',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: #FFF9FA;
            color: #51434A;
        }
    </style>
</head>
<body class="bg-[#FFF9FA] text-[#51434A] min-h-screen flex selection:bg-[#E8BFCB] selection:text-[#51434A]">

    <!-- Mobile Sidebar Backdrop -->
    <div id="app-sidebar-backdrop" onclick="toggleAppSidebar(false)" class="fixed inset-0 bg-[#51434A]/30 backdrop-blur-[1px] z-40 hidden lg:hidden print:hidden"></div>

    <!-- Left Vertical Sidebar -->
    <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-[#F0E2E7] flex flex-col transform -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen transition-transform duration-200 ease-in-out shrink-0 print:hidden">
        <!-- Brand Header -->
        <div class="h-16 px-5 border-b border-[#F0E2E7] flex items-center justify-between shrink-0">
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-xl bg-[#F5E5EA] border border-[#F0E2E7] text-[#51434A] flex items-center justify-center transition group-hover:bg-[#EBCBD5]">
                    <i class="fa-solid fa-book-open text-sm"></i>
                </div>
                <div class="leading-tight">
                    <span class="block text-base font-bold tracking-tight text-[#51434A]">BookStoreLyn</span>
                    <span class="block text-[11px] font-medium text-[#95858C]">Toko Buku Online</span>
                </div>
            </a>
            <button type="button" onclick="toggleAppSidebar(false)" class="lg:hidden p-1.5 rounded-lg text-[#95858C] hover:text-[#51434A] hover:bg-[#F5E5EA]" aria-label="Tutup menu">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <!-- Sidebar Navigation -->
        <nav class="flex-1 overflow-y-auto px-3.5 py-5 space-y-6">
            <!-- Group: Toko -->
            <div class="space-y-1">
                <div class="px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#95858C]">
                    Toko Buku
                </div>

                <a href="{{ route('landing') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('landing') || request()->routeIs('books.detail') ? 'bg-[#EBCBD5] text-[#51434A] font-semibold' : 'text-[#51434A]/80 hover:bg-[#F5E5EA]/70 hover:text-[#51434A] font-medium' }}">
                    <i class="fa-solid fa-compass w-4 text-center text-xs {{ request()->routeIs('landing') || request()->routeIs('books.detail') ? 'text-[#51434A]' : 'text-[#95858C]' }}"></i>
                    <span>Katalog Buku</span>
                </a>

                <a href="{{ route('about') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('about') ? 'bg-[#EBCBD5] text-[#51434A] font-semibold' : 'text-[#51434A]/80 hover:bg-[#F5E5EA]/70 hover:text-[#51434A] font-medium' }}">
                    <i class="fa-solid fa-circle-info w-4 text-center text-xs {{ request()->routeIs('about') ? 'text-[#51434A]' : 'text-[#95858C]' }}"></i>
                    <span>Tentang Kami</span>
                </a>

                <a href="{{ route('contact') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('contact') ? 'bg-[#EBCBD5] text-[#51434A] font-semibold' : 'text-[#51434A]/80 hover:bg-[#F5E5EA]/70 hover:text-[#51434A] font-medium' }}">
                    <i class="fa-solid fa-envelope w-4 text-center text-xs {{ request()->routeIs('contact') ? 'text-[#51434A]' : 'text-[#95858C]' }}"></i>
                    <span>Hubungi Kami</span>
                </a>
            </div>

            <!-- Group: Akun & Belanja -->
            <div class="space-y-1">
                <div class="px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#95858C]">
                    {{ Auth::check() ? 'Akun & Belanja' : 'Akses Akun' }}
                </div>

                @auth
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition text-[#51434A]/80 hover:bg-[#F5E5EA]/70 hover:text-[#51434A] font-medium">
                            <i class="fa-solid fa-shield-halved w-4 text-center text-xs text-[#95858C]"></i>
                            <span>Panel Admin</span>
                        </a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('user.*') ? 'bg-[#EBCBD5] text-[#51434A] font-semibold' : 'text-[#51434A]/80 hover:bg-[#F5E5EA]/70 hover:text-[#51434A] font-medium' }}">
                            <i class="fa-solid fa-box-open w-4 text-center text-xs {{ request()->routeIs('user.*') ? 'text-[#51434A]' : 'text-[#95858C]' }}"></i>
                            <span>Pesanan &amp; Profil</span>
                        </a>

                        <a href="{{ route('cart.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('cart.*') || request()->routeIs('checkout.*') ? 'bg-[#EBCBD5] text-[#51434A] font-semibold' : 'text-[#51434A]/80 hover:bg-[#F5E5EA]/70 hover:text-[#51434A] font-medium' }}">
                            <span class="flex items-center gap-3">
                                <i class="fa-solid fa-cart-shopping w-4 text-center text-xs {{ request()->routeIs('cart.*') || request()->routeIs('checkout.*') ? 'text-[#51434A]' : 'text-[#95858C]' }}"></i>
                                <span>Keranjang</span>
                            </span>
                            @if(($cartCount ?? 0) > 0)
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-[#E8BFCB] text-[#51434A]">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('login') ? 'bg-[#EBCBD5] text-[#51434A] font-semibold' : 'text-[#51434A]/80 hover:bg-[#F5E5EA]/70 hover:text-[#51434A] font-medium' }}">
                        <i class="fa-solid fa-right-to-bracket w-4 text-center text-xs {{ request()->routeIs('login') ? 'text-[#51434A]' : 'text-[#95858C]' }}"></i>
                        <span>Masuk</span>
                    </a>

                    <a href="{{ route('register') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('register') ? 'bg-[#EBCBD5] text-[#51434A] font-semibold' : 'text-[#51434A]/80 hover:bg-[#F5E5EA]/70 hover:text-[#51434A] font-medium' }}">
                        <i class="fa-solid fa-user-plus w-4 text-center text-xs {{ request()->routeIs('register') ? 'text-[#51434A]' : 'text-[#95858C]' }}"></i>
                        <span>Daftar Akun</span>
                    </a>
                @endauth
            </div>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-[#F0E2E7] space-y-2.5 shrink-0">
            @auth
                <div class="flex items-center gap-2.5 px-2.5 py-2 rounded-xl bg-[#FFF9FA] border border-[#F0E2E7]">
                    <div class="w-8 h-8 rounded-lg bg-[#F5E5EA] text-[#51434A] flex items-center justify-center text-xs font-bold shrink-0">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <span class="block text-xs font-semibold text-[#51434A] truncate">{{ Auth::user()->name }}</span>
                        <span class="block text-[10px] text-[#95858C] uppercase tracking-wide">{{ Auth::user()->role }}</span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-[#95858C] hover:text-rose-700 hover:bg-rose-50 transition">
                        <i class="fa-solid fa-right-from-bracket w-4 text-center"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            @else
                <div class="px-3 py-2.5 rounded-xl bg-[#FFF9FA] border border-[#F0E2E7] text-[11px] text-[#95858C] leading-relaxed">
                    <span class="block font-semibold text-[#51434A] mb-0.5">Buku 100% Original</span>
                    Transfer Bank &amp; QRIS tersedia untuk transaksi aman.
                </div>
            @endauth
        </div>
    </aside>

    <!-- Right Content Shell -->
    <div class="flex-1 min-w-0 flex flex-col min-h-screen">
        <!-- Top Header Bar -->
        <header class="h-16 bg-white/95 backdrop-blur-sm border-b border-[#F0E2E7] px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3 sticky top-0 z-30 print:hidden">
            <div class="flex items-center gap-3 flex-1 min-w-0">
                <button type="button" onclick="toggleAppSidebar(true)" class="lg:hidden p-2 rounded-xl border border-[#F0E2E7] bg-white text-[#51434A] hover:bg-[#F5E5EA] transition shrink-0" aria-label="Buka menu navigasi">
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>

                <!-- Quick Search Bar -->
                <form action="{{ route('landing') }}" method="GET" class="flex-1 max-w-md hidden sm:flex items-center relative">
                    <i class="fa-solid fa-magnifying-glass text-xs text-[#95858C] absolute left-3.5 pointer-events-none"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari judul buku, penulis, atau penerbit..."
                        class="w-full pl-9 pr-4 py-2 text-xs text-[#51434A] placeholder-[#95858C] bg-[#FFF9FA] border border-[#F0E2E7] rounded-xl focus:outline-none focus:border-[#E8BFCB] focus:bg-white transition">
                </form>

                <!-- Mobile Brand Name -->
                <a href="{{ route('landing') }}" class="sm:hidden font-bold text-base text-[#51434A] truncate">
                    BookStoreLyn
                </a>
            </div>

            <!-- Right Header Controls -->
            <div class="flex items-center gap-2.5 shrink-0">
                @auth
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold bg-[#F5E5EA] hover:bg-[#EBCBD5] text-[#51434A] border border-[#F0E2E7] transition">
                            <i class="fa-solid fa-shield-halved text-[11px]"></i>
                            <span>Panel Admin</span>
                        </a>
                    @else
                        <a href="{{ route('cart.index') }}" class="relative inline-flex items-center justify-center w-9 h-9 rounded-xl border border-[#F0E2E7] bg-white hover:bg-[#F5E5EA] text-[#51434A] transition" title="Keranjang Belanja">
                            <i class="fa-solid fa-cart-shopping text-sm"></i>
                            @if(($cartCount ?? 0) > 0)
                                <span class="absolute -top-1.5 -right-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#E8BFCB] border border-white text-[#51434A] text-[10px] font-bold flex items-center justify-center">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>
                        <a href="{{ route('user.dashboard') }}" class="hidden md:inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold bg-[#F5E5EA] hover:bg-[#EBCBD5] text-[#51434A] border border-[#F0E2E7] transition">
                            <i class="fa-regular fa-user text-[11px]"></i>
                            <span>{{ Auth::user()->name }}</span>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 rounded-xl text-xs font-semibold text-[#51434A] hover:bg-[#F5E5EA] transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] transition">
                        Daftar
                    </a>
                @endauth
            </div>
        </header>

        <!-- Global Alert Messages -->
        @if(session('success') || session('error') || $errors->any())
            <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-5 space-y-3 print:hidden">
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-circle-check text-emerald-600 shrink-0"></i>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 p-1">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-rose-50 border border-rose-200 text-rose-900 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-circle-exclamation text-rose-600 shrink-0"></i>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-800 p-1">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 rounded-xl text-xs sm:text-sm">
                        <div class="flex items-center gap-2 font-semibold mb-1">
                            <i class="fa-solid fa-triangle-exclamation text-amber-600"></i>
                            <span>Periksa kembali isian formulir Anda:</span>
                        </div>
                        <ul class="list-disc list-inside text-xs space-y-0.5 text-amber-800">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        <!-- Main Body Content -->
        <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            @yield('content')
        </main>

        <!-- Minimal Bookstore Footer -->
        <footer class="bg-white border-t border-[#F0E2E7] mt-auto print:hidden">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 pb-6 border-b border-[#F0E2E7]">
                    <div class="space-y-2.5">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-[#F5E5EA] text-[#51434A] flex items-center justify-center text-xs">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                            <span class="font-bold text-base text-[#51434A]">BookStoreLyn</span>
                        </div>
                        <p class="text-xs text-[#95858C] leading-relaxed">
                            Toko buku online dengan koleksi bacaan pilihan dan 100% original dari penerbit resmi.
                        </p>
                    </div>

                    <div class="space-y-2">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-[#51434A]">Navigasi</h4>
                        <ul class="space-y-1.5 text-xs text-[#95858C]">
                            <li><a href="{{ route('landing') }}" class="hover:text-[#51434A] transition">Katalog Buku</a></li>
                            <li><a href="{{ route('about') }}" class="hover:text-[#51434A] transition">Tentang Kami</a></li>
                            <li><a href="{{ route('contact') }}" class="hover:text-[#51434A] transition">Hubungi Kami</a></li>
                            @auth
                                @if(!Auth::user()->isAdmin())
                                    <li><a href="{{ route('cart.index') }}" class="hover:text-[#51434A] transition">Keranjang Belanja</a></li>
                                @endif
                            @endauth
                        </ul>
                    </div>

                    <div class="space-y-2">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-[#51434A]">Layanan</h4>
                        <ul class="space-y-1.5 text-xs text-[#95858C]">
                            <li>Buku 100% Original</li>
                            <li>Pembayaran Transfer &amp; QRIS</li>
                            <li>Pengemasan Aman ke Seluruh Indonesia</li>
                        </ul>
                    </div>

                    <div class="space-y-2">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-[#51434A]">Kontak</h4>
                        <p class="text-xs text-[#95858C] leading-relaxed">
                            Gedung Sentra Pustaka Lt. 3, Jl. MH Thamrin No. 45, Jakarta Pusat
                        </p>
                        <p class="text-xs text-[#95858C]">support@bookstorelyn.id</p>
                        <p class="text-xs text-[#95858C]">(021) 555-0192 / 0812-3456-7890</p>
                    </div>
                </div>

                <div class="pt-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#95858C]">
                    <p>&copy; {{ date('Y') }} BookStoreLyn. Seluruh hak cipta dilindungi.</p>
                    <span>Jam Operasional: 09.00 &ndash; 21.00 WIB</span>
                </div>
            </div>
        </footer>
    </div>

    <script>
        function toggleAppSidebar(open) {
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('app-sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
