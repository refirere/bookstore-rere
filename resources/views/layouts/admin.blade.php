<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="application-name" content="BookStoreLyn Admin">
    <title>@yield('title', 'Admin Panel') - BookStoreLyn</title>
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
<body class="bg-[#FFF9FA] text-[#51434A] flex min-h-screen selection:bg-[#E8BFCB] selection:text-[#51434A]">

    <!-- Mobile Sidebar Backdrop -->
    <div id="admin-sidebar-backdrop" onclick="toggleAdminSidebar(false)" class="fixed inset-0 bg-[#51434A]/30 backdrop-blur-[1px] z-40 hidden lg:hidden print:hidden"></div>

    <!-- Left Vertical Admin Sidebar -->
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-[#F0E2E7] flex flex-col transform -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen transition-transform duration-200 ease-in-out shrink-0 print:hidden">
        <!-- Logo Area -->
        <div class="h-16 px-5 border-b border-[#F0E2E7] flex items-center justify-between shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-xl bg-[#F5E5EA] border border-[#F0E2E7] text-[#51434A] flex items-center justify-center transition group-hover:bg-[#EBCBD5]">
                    <i class="fa-solid fa-book-open text-sm"></i>
                </div>
                <div class="leading-tight">
                    <span class="block text-base font-bold tracking-tight text-[#51434A]">BookStoreLyn</span>
                    <span class="block text-[11px] font-medium text-[#95858C]">Admin Panel</span>
                </div>
            </a>
            <button type="button" onclick="toggleAdminSidebar(false)" class="lg:hidden p-1.5 rounded-lg text-[#95858C] hover:text-[#51434A] hover:bg-[#F5E5EA]" aria-label="Tutup menu">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 overflow-y-auto py-5 px-3.5 space-y-6">
            <div class="space-y-1">
                <div class="px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#95858C]">
                    Menu Utama
                </div>

                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#EBCBD5] text-[#51434A] font-semibold' : 'text-[#51434A]/80 hover:bg-[#F5E5EA]/70 hover:text-[#51434A] font-medium' }}">
                    <i class="fa-solid fa-chart-pie w-4 text-center text-xs {{ request()->routeIs('admin.dashboard') ? 'text-[#51434A]' : 'text-[#95858C]' }}"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('admin.categories.*') ? 'bg-[#EBCBD5] text-[#51434A] font-semibold' : 'text-[#51434A]/80 hover:bg-[#F5E5EA]/70 hover:text-[#51434A] font-medium' }}">
                    <i class="fa-solid fa-layer-group w-4 text-center text-xs {{ request()->routeIs('admin.categories.*') ? 'text-[#51434A]' : 'text-[#95858C]' }}"></i>
                    <span>Kategori Buku</span>
                </a>

                <a href="{{ route('admin.books.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('admin.books.*') ? 'bg-[#EBCBD5] text-[#51434A] font-semibold' : 'text-[#51434A]/80 hover:bg-[#F5E5EA]/70 hover:text-[#51434A] font-medium' }}">
                    <i class="fa-solid fa-book w-4 text-center text-xs {{ request()->routeIs('admin.books.*') ? 'text-[#51434A]' : 'text-[#95858C]' }}"></i>
                    <span>Data Buku</span>
                </a>
            </div>

            <div class="space-y-1">
                <div class="px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#95858C]">
                    Aktivitas &amp; User
                </div>

                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('admin.users.*') ? 'bg-[#EBCBD5] text-[#51434A] font-semibold' : 'text-[#51434A]/80 hover:bg-[#F5E5EA]/70 hover:text-[#51434A] font-medium' }}">
                    <i class="fa-solid fa-users w-4 text-center text-xs {{ request()->routeIs('admin.users.*') ? 'text-[#51434A]' : 'text-[#95858C]' }}"></i>
                    <span>List User Terdaftar</span>
                </a>

                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('admin.orders.*') ? 'bg-[#EBCBD5] text-[#51434A] font-semibold' : 'text-[#51434A]/80 hover:bg-[#F5E5EA]/70 hover:text-[#51434A] font-medium' }}">
                    <i class="fa-solid fa-bag-shopping w-4 text-center text-xs {{ request()->routeIs('admin.orders.*') ? 'text-[#51434A]' : 'text-[#95858C]' }}"></i>
                    <span>List Pesanan Buku</span>
                </a>

                <a href="{{ route('admin.messages.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('admin.messages.*') ? 'bg-[#EBCBD5] text-[#51434A] font-semibold' : 'text-[#51434A]/80 hover:bg-[#F5E5EA]/70 hover:text-[#51434A] font-medium' }}">
                    <i class="fa-solid fa-envelope-open-text w-4 text-center text-xs {{ request()->routeIs('admin.messages.*') ? 'text-[#51434A]' : 'text-[#95858C]' }}"></i>
                    <span>Pesan dari User</span>
                </a>
            </div>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-[#F0E2E7] space-y-1.5 shrink-0">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-[#51434A] hover:bg-[#F5E5EA]/70 transition">
                <i class="fa-solid fa-store w-4 text-center text-[#95858C]"></i>
                <span>Lihat Toko Publik</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-[#95858C] hover:text-rose-700 hover:bg-rose-50 transition text-left">
                    <i class="fa-solid fa-right-from-bracket w-4 text-center"></i>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Header Bar -->
        <header class="h-16 bg-white/95 backdrop-blur-sm border-b border-[#F0E2E7] px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 sticky top-0 z-30 print:hidden">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleAdminSidebar(true)" class="lg:hidden p-2 rounded-xl border border-[#F0E2E7] bg-white text-[#51434A] hover:bg-[#F5E5EA] transition shrink-0" aria-label="Buka menu admin">
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-bold text-[#51434A] leading-tight truncate">@yield('page_title', 'Dashboard')</h1>
                    <p class="text-xs text-[#95858C] truncate hidden sm:block">@yield('page_description', 'Kelola data toko buku Anda dengan mudah')</p>
                </div>
            </div>

            <!-- Admin Profile Badge -->
            <div class="flex items-center gap-3 shrink-0">
                <div class="text-right hidden sm:block">
                    <span class="block text-xs font-semibold text-[#51434A] leading-tight">{{ Auth::user()->name }}</span>
                    <span class="block text-[11px] text-[#95858C]">{{ Auth::user()->email }}</span>
                </div>
                <div class="w-9 h-9 rounded-xl bg-[#F5E5EA] border border-[#F0E2E7] text-[#51434A] font-bold flex items-center justify-center text-xs">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        @if(session('success') || session('error') || $errors->any())
            <div class="px-4 sm:px-6 lg:px-8 pt-5 space-y-3 print:hidden">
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
                            <span>Ada kesalahan pada data yang Anda kirimkan:</span>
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

        <!-- Page Content -->
        <main class="px-4 sm:px-6 lg:px-8 py-6 sm:py-8 flex-1">
            @yield('content')
        </main>
    </div>

    <script>
        function toggleAdminSidebar(open) {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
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
