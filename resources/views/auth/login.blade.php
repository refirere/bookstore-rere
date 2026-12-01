@extends('layouts.app')

@section('title', 'Masuk - BookStoreLyn')

@section('content')
<div class="max-w-4xl mx-auto py-4">
    <div class="bg-white rounded-2xl border border-[#F0E2E7] overflow-hidden grid grid-cols-1 lg:grid-cols-12 shadow-[0_1px_4px_rgba(81,67,74,0.04)]">

        <!-- Left Info Column (5 cols) -->
        <div class="lg:col-span-5 bg-[#F5E5EA]/60 border-b lg:border-b-0 lg:border-r border-[#F0E2E7] p-6 sm:p-8 flex flex-col justify-between space-y-6">
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 bg-white border border-[#F0E2E7] px-3 py-1 rounded-full text-xs font-medium text-[#51434A]">
                    <i class="fa-solid fa-book-open text-[11px]"></i>
                    <span>BookStoreLyn</span>
                </div>

                <h2 class="text-xl sm:text-2xl font-bold text-[#51434A] leading-snug">
                    Jendela Literasi Terpercaya
                </h2>

                <p class="text-xs sm:text-sm text-[#95858C] leading-relaxed">
                    Masuk ke akun Anda untuk mengelola pesanan, menyimpan keranjang belanja, dan menikmati kemudahan pembayaran online.
                </p>
            </div>

            <div class="space-y-2.5 text-xs">
                <div class="flex items-center gap-3 bg-white p-3 rounded-xl border border-[#F0E2E7]">
                    <div class="w-8 h-8 rounded-lg bg-[#F5E5EA] text-[#51434A] flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-credit-card"></i>
                    </div>
                    <div>
                        <span class="block font-semibold text-[#51434A]">Pembayaran Online Praktis</span>
                        <span class="block text-[11px] text-[#95858C]">Transfer Bank &amp; QRIS E-Wallet</span>
                    </div>
                </div>

                <div class="flex items-center gap-3 bg-white p-3 rounded-xl border border-[#F0E2E7]">
                    <div class="w-8 h-8 rounded-lg bg-[#F5E5EA] text-[#51434A] flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <span class="block font-semibold text-[#51434A]">100% Buku Original</span>
                        <span class="block text-[11px] text-[#95858C]">Langsung dari penerbit resmi</span>
                    </div>
                </div>

                <div class="flex items-center gap-3 bg-white p-3 rounded-xl border border-[#F0E2E7]">
                    <div class="w-8 h-8 rounded-lg bg-[#F5E5EA] text-[#51434A] flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>
                    <div>
                        <span class="block font-semibold text-[#51434A]">Pengiriman Cepat &amp; Aman</span>
                        <span class="block text-[11px] text-[#95858C]">Pengemasan rapi ke seluruh Indonesia</span>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-[#F0E2E7] flex items-center justify-between text-[11px] text-[#95858C]">
                <span>&copy; {{ date('Y') }} BookStoreLyn</span>
                <span class="inline-flex items-center gap-1 text-[#51434A] font-medium">
                    <i class="fa-solid fa-lock text-[10px]"></i> Aman
                </span>
            </div>
        </div>

        <!-- Right Login Form (7 cols) -->
        <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between space-y-6">
            <div class="space-y-5">
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-[#51434A]">Selamat Datang Kembali!</h1>
                    <p class="text-xs text-[#95858C] mt-1">Masukkan email dan kata sandi akun Anda untuk melanjutkan.</p>
                </div>

                <!-- Login Form -->
                <form action="{{ route('login') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold text-[#51434A] mb-1.5">Alamat Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#95858C]">
                                <i class="fa-regular fa-envelope text-sm"></i>
                            </div>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                                placeholder="nama@email.com"
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-sm text-[#51434A] transition outline-none bg-[#FFF9FA] focus:bg-white">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-[#51434A] mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#95858C]">
                                <i class="fa-solid fa-lock text-sm"></i>
                            </div>
                            <input type="password" name="password" id="password" required
                                placeholder="••••••••"
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-sm text-[#51434A] transition outline-none bg-[#FFF9FA] focus:bg-white">
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs pt-0.5">
                        <label class="flex items-center gap-2 cursor-pointer text-[#95858C] select-none">
                            <input type="checkbox" name="remember" class="rounded border-[#F0E2E7] text-[#51434A] focus:ring-[#E8BFCB] w-4 h-4 cursor-pointer">
                            <span>Ingat sesi masuk saya</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-3 px-4 bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] font-semibold rounded-xl text-sm transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-right-to-bracket text-xs"></i>
                        <span>Masuk ke Akun</span>
                    </button>
                </form>
            </div>

            <div class="text-center pt-4 border-t border-[#F0E2E7] text-xs text-[#95858C]">
                Belum memiliki akun?
                <a href="{{ route('register') }}" class="font-semibold text-[#51434A] hover:underline ml-1">
                    Daftar Akun Baru &rarr;
                </a>
            </div>
        </div>

    </div>
</div>

@endsection
