@extends('layouts.app')

@section('title', 'Hubungi Kami - BookStoreLyn')

@section('content')
<div class="space-y-8">

    <!-- Header Card -->
    <section class="bg-white rounded-2xl border border-[#F0E2E7] p-6 sm:p-8 space-y-2">
        <span class="inline-flex items-center gap-1.5 bg-[#F5E5EA] text-[#51434A] px-3 py-1 rounded-full text-xs font-medium">
            <i class="fa-solid fa-headset text-[11px]"></i> Bantuan &amp; Layanan Pelanggan
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#51434A] tracking-tight">
            Hubungi Admin BookStoreLyn
        </h1>
        <p class="text-sm text-[#95858C] max-w-2xl">
            Punya pertanyaan seputar stok buku, konfirmasi pembayaran online, atau status pengiriman? Kirimkan pesan langsung kepada tim admin kami.
        </p>
    </section>

    <!-- Main Contact Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left: Contact Channels & Operating Hours (5 cols) -->
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-white rounded-2xl p-6 border border-[#F0E2E7] space-y-5">
                <div>
                    <h2 class="text-base font-bold text-[#51434A]">Saluran Komunikasi Resmi</h2>
                    <p class="text-xs text-[#95858C] mt-0.5">Kami siap merespons pada jam operasional toko.</p>
                </div>

                <div class="space-y-3 text-xs">
                    <div class="flex items-start gap-3 p-3.5 rounded-xl bg-[#FFF9FA] border border-[#F0E2E7]">
                        <div class="w-9 h-9 rounded-lg bg-[#F5E5EA] text-[#51434A] flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <span class="block text-[#95858C]">Email Dukungan</span>
                            <span class="font-semibold text-[#51434A] text-sm">support@bookstorelyn.id</span>
                            <span class="block text-[#95858C] text-[11px] mt-0.5">Respons maksimal 1 &times; 24 jam</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3.5 rounded-xl bg-[#FFF9FA] border border-[#F0E2E7]">
                        <div class="w-9 h-9 rounded-lg bg-[#F5E5EA] text-[#51434A] flex items-center justify-center shrink-0">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                        </div>
                        <div>
                            <span class="block text-[#95858C]">WhatsApp Pelanggan</span>
                            <span class="font-semibold text-[#51434A] text-sm">+62 812-3456-7890</span>
                            <span class="block text-[#95858C] text-[11px] mt-0.5">Senin &ndash; Minggu: 09.00 &ndash; 21.00 WIB</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3.5 rounded-xl bg-[#FFF9FA] border border-[#F0E2E7]">
                        <div class="w-9 h-9 rounded-lg bg-[#F5E5EA] text-[#51434A] flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <span class="block text-[#95858C]">Alamat Toko Utama</span>
                            <span class="font-semibold text-[#51434A] text-sm">Gedung Sentra Pustaka Lt. 3</span>
                            <span class="block text-[#95858C] text-[11px] mt-0.5">Jl. MH Thamrin No. 45, Menteng, Jakarta Pusat 10350</span>
                        </div>
                    </div>
                </div>

                @if($isOperatingHours ?? false)
                    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-xs text-emerald-900 space-y-1">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span>Admin Sedang Online</span>
                            </span>
                            <span class="bg-emerald-600 text-white font-semibold text-[10px] px-2 py-0.5 rounded-full uppercase">Aktif</span>
                        </div>
                        <p class="text-emerald-800 leading-relaxed text-[11px]">
                            Jam operasional: 09.00 &ndash; 21.00 WIB (Saat ini: {{ $currentTime ?? now('Asia/Jakarta')->format('H:i') }} WIB).
                        </p>
                    </div>
                @else
                    <div class="bg-[#FFF9FA] border border-[#F0E2E7] rounded-xl p-4 text-xs text-[#51434A] space-y-1">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold flex items-center gap-2">
                                <i class="fa-solid fa-moon text-[#95858C]"></i>
                                <span>Di Luar Jam Kerja Admin</span>
                            </span>
                            <span class="bg-[#F5E5EA] text-[#51434A] font-semibold text-[10px] px-2 py-0.5 rounded-full uppercase">Offline</span>
                        </div>
                        <p class="text-[#95858C] leading-relaxed text-[11px]">
                            Jam operasional: 09.00 &ndash; 21.00 WIB (Saat ini: {{ $currentTime ?? now('Asia/Jakarta')->format('H:i') }} WIB). Pesan Anda tetap diterima dan akan dibalas pada jam kerja berikutnya.
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right: Message Form (7 cols) -->
        <div class="lg:col-span-7">
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-[#F0E2E7] space-y-5">
                <div>
                    <h2 class="text-base font-bold text-[#51434A]">Formulir Kirim Pesan ke Admin</h2>
                    <p class="text-xs text-[#95858C] mt-0.5">Silakan isi formulir berikut dengan pertanyaan atau masukan Anda.</p>
                </div>

                <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-xs font-semibold text-[#51434A] mb-1.5">Nama Lengkap</label>
                            <input type="text" name="name" id="name"
                                value="{{ old('name', Auth::check() ? Auth::user()->name : '') }}" required
                                placeholder="Nama Anda"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] bg-[#FFF9FA] focus:bg-white text-sm text-[#51434A] transition outline-none">
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-semibold text-[#51434A] mb-1.5">Alamat Email</label>
                            <input type="email" name="email" id="email"
                                value="{{ old('email', Auth::check() ? Auth::user()->email : '') }}" required
                                placeholder="email@domain.com"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] bg-[#FFF9FA] focus:bg-white text-sm text-[#51434A] transition outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="phone" class="block text-xs font-semibold text-[#51434A] mb-1.5">No. Telepon / WhatsApp (Opsional)</label>
                            <input type="text" name="phone" id="phone"
                                value="{{ old('phone', Auth::check() ? Auth::user()->phone : '') }}"
                                placeholder="08xxxxxxxxxx"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] bg-[#FFF9FA] focus:bg-white text-sm text-[#51434A] transition outline-none">
                        </div>

                        <div>
                            <label for="subject" class="block text-xs font-semibold text-[#51434A] mb-1.5">Topik / Subjek</label>
                            <input type="text" name="subject" id="subject"
                                value="{{ old('subject') }}" required
                                placeholder="Contoh: Tanya Stok Novel"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] bg-[#FFF9FA] focus:bg-white text-sm text-[#51434A] transition outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-semibold text-[#51434A] mb-1.5">Isi Pesan</label>
                        <textarea name="message" id="message" rows="5" required
                            placeholder="Tuliskan pertanyaan atau pesan Anda secara rinci..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] bg-[#FFF9FA] focus:bg-white text-sm text-[#51434A] transition outline-none">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-3 px-5 bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] font-semibold rounded-xl text-sm transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane text-xs"></i>
                        <span>Kirim Pesan ke Admin</span>
                    </button>

                    @if(!($isOperatingHours ?? false))
                        <p class="text-center text-[11px] text-[#95858C]">
                            Pesan yang dikirim di luar jam kerja akan dibalas pada jam operasional berikutnya.
                        </p>
                    @endif
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
