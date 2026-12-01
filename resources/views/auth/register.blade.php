@extends('layouts.app')

@section('title', 'Registrasi Akun Baru - BookStoreLyn')

@section('content')
<div class="max-w-lg mx-auto py-4">
    <div class="bg-white rounded-2xl border border-[#F0E2E7] p-6 sm:p-8 space-y-6 shadow-[0_1px_4px_rgba(81,67,74,0.04)]">
        <div class="text-center space-y-2">
            <div class="w-12 h-12 bg-[#F5E5EA] text-[#51434A] rounded-xl flex items-center justify-center mx-auto text-lg">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#51434A]">Registrasi Akun Baru</h1>
            <p class="text-xs text-[#95858C]">Daftar untuk mulai berbelanja buku di BookStoreLyn</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-semibold text-[#51434A] mb-1.5">Nama Lengkap</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#95858C]">
                        <i class="fa-regular fa-user text-sm"></i>
                    </div>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                        placeholder="Contoh: Budi Santoso"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] bg-[#FFF9FA] focus:bg-white text-sm text-[#51434A] transition outline-none">
                </div>
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-[#51434A] mb-1.5">Alamat Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#95858C]">
                        <i class="fa-regular fa-envelope text-sm"></i>
                    </div>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        placeholder="nama@email.com"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] bg-[#FFF9FA] focus:bg-white text-sm text-[#51434A] transition outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="phone" class="block text-xs font-semibold text-[#51434A] mb-1.5">No. WhatsApp / HP</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#95858C]">
                            <i class="fa-solid fa-phone text-xs"></i>
                        </div>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                            placeholder="08xxxxxxxxxx"
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] bg-[#FFF9FA] focus:bg-white text-sm text-[#51434A] transition outline-none">
                    </div>
                </div>

                <div>
                    <label for="address" class="block text-xs font-semibold text-[#51434A] mb-1.5">Kota / Alamat</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#95858C]">
                            <i class="fa-solid fa-location-dot text-xs"></i>
                        </div>
                        <input type="text" name="address" id="address" value="{{ old('address') }}"
                            placeholder="Kota pengiriman"
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] bg-[#FFF9FA] focus:bg-white text-sm text-[#51434A] transition outline-none">
                    </div>
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-[#51434A] mb-1.5">Kata Sandi (Minimal 6 Karakter)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#95858C]">
                        <i class="fa-solid fa-lock text-sm"></i>
                    </div>
                    <input type="password" name="password" id="password" required
                        placeholder="••••••••"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] bg-[#FFF9FA] focus:bg-white text-sm text-[#51434A] transition outline-none">
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-[#51434A] mb-1.5">Ulangi Kata Sandi</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#95858C]">
                        <i class="fa-solid fa-shield-halved text-sm"></i>
                    </div>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        placeholder="••••••••"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] bg-[#FFF9FA] focus:bg-white text-sm text-[#51434A] transition outline-none">
                </div>
            </div>

            <button type="submit" class="w-full py-3 px-4 bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] font-semibold rounded-xl text-sm transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-user-check text-xs"></i>
                <span>Daftar Akun Sekarang</span>
            </button>
        </form>

        <div class="text-center pt-4 border-t border-[#F0E2E7] text-xs text-[#95858C]">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-semibold text-[#51434A] hover:underline ml-1">
                Masuk ke akun Anda
            </a>
        </div>
    </div>
</div>
@endsection
