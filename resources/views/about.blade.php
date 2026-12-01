@extends('layouts.app')

@section('title', 'Tentang Kami - BookStoreLyn')

@section('content')
<div class="space-y-8">

    <!-- Page Header Card -->
    <section class="bg-white rounded-2xl border border-[#F0E2E7] p-6 sm:p-10 space-y-3">
        <span class="inline-flex items-center gap-1.5 bg-[#F5E5EA] text-[#51434A] px-3 py-1 rounded-full text-xs font-medium">
            <i class="fa-solid fa-book-bookmark text-[11px]"></i> Profil Toko Buku
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#51434A] tracking-tight">
            Tentang BookStoreLyn
        </h1>
        <p class="text-sm text-[#95858C] leading-relaxed max-w-2xl">
            Menghadirkan koleksi buku bacaan bermutu dan 100% original dengan pengalaman belanja online yang tenang, rapi, dan tepercaya bagi pembaca di seluruh Indonesia.
        </p>
    </section>

    <!-- Story & Visual Overview -->
    <section class="bg-white rounded-2xl border border-[#F0E2E7] p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 space-y-4">
            <h2 class="text-xl font-bold text-[#51434A]">
                Membangun Ekosistem Baca yang Nyaman dan Terpercaya
            </h2>
            <p class="text-sm text-[#51434A]/90 leading-relaxed">
                <strong>BookStoreLyn</strong> hadir untuk memudahkan para pencinta buku mendapatkan bacaan berkualitas dari penerbit resmi tanpa harus khawatir mengenai keaslian produk.
            </p>
            <p class="text-sm text-[#95858C] leading-relaxed">
                Kami menyediakan sistem pembayaran online praktis melalui <strong>Transfer Bank (BCA, Mandiri)</strong> dan <strong>QRIS / E-Wallet</strong>, didukung pengemasan rapi agar setiap buku tiba dalam kondisi prima.
            </p>

            <div class="pt-2 flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center gap-1.5 bg-[#FFF9FA] border border-[#F0E2E7] text-[#51434A] text-xs font-medium px-3 py-1.5 rounded-xl">
                    <i class="fa-solid fa-circle-check"></i> 100% Produk Original
                </span>
                <span class="inline-flex items-center gap-1.5 bg-[#FFF9FA] border border-[#F0E2E7] text-[#51434A] text-xs font-medium px-3 py-1.5 rounded-xl">
                    <i class="fa-solid fa-credit-card"></i> Pembayaran Online Praktis
                </span>
                <span class="inline-flex items-center gap-1.5 bg-[#FFF9FA] border border-[#F0E2E7] text-[#51434A] text-xs font-medium px-3 py-1.5 rounded-xl">
                    <i class="fa-solid fa-truck-fast"></i> Pengiriman Seluruh Indonesia
                </span>
            </div>
        </div>

        <div class="lg:col-span-5 space-y-4 bg-[#FFF9FA] rounded-2xl border border-[#F0E2E7] p-6">
            <blockquote class="text-sm font-medium text-[#51434A] leading-relaxed">
                "Buku adalah jendela dunia. Melalui BookStoreLyn, setiap lembaran inspirasi dapat Anda temukan dengan mudah dan nyaman."
            </blockquote>
            <p class="text-xs text-[#95858C]">&mdash; Tim Kurasi BookStoreLyn</p>

            <div class="grid grid-cols-3 gap-2.5 pt-4 border-t border-[#F0E2E7] text-center">
                <div class="bg-white rounded-xl p-3 border border-[#F0E2E7]">
                    <span class="block text-base font-bold text-[#51434A]">10.000+</span>
                    <span class="block text-[11px] text-[#95858C]">Buku Terjual</span>
                </div>
                <div class="bg-white rounded-xl p-3 border border-[#F0E2E7]">
                    <span class="block text-base font-bold text-[#51434A]">99.8%</span>
                    <span class="block text-[11px] text-[#95858C]">Kepuasan</span>
                </div>
                <div class="bg-white rounded-xl p-3 border border-[#F0E2E7]">
                    <span class="block text-base font-bold text-[#51434A]">50+ Kota</span>
                    <span class="block text-[11px] text-[#95858C]">Jangkauan</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 4-Step Shopping Guide -->
    <section class="bg-white rounded-2xl border border-[#F0E2E7] p-6 sm:p-8 space-y-6">
        <div class="space-y-1">
            <h2 class="text-lg font-bold text-[#51434A]">Cara Belanja di BookStoreLyn</h2>
            <p class="text-xs text-[#95858C]">Empat langkah sederhana dari memilih buku hingga pesanan dikirim</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-[#FFF9FA] p-5 rounded-xl border border-[#F0E2E7] space-y-2.5">
                <div class="w-8 h-8 rounded-lg bg-[#E8BFCB] text-[#51434A] flex items-center justify-center font-bold text-xs">1</div>
                <h3 class="font-semibold text-[#51434A] text-sm">Pilih Buku</h3>
                <p class="text-xs text-[#95858C] leading-relaxed">Cari dan pilih buku favorit dari berbagai kategori lalu tambahkan ke keranjang.</p>
            </div>
            <div class="bg-[#FFF9FA] p-5 rounded-xl border border-[#F0E2E7] space-y-2.5">
                <div class="w-8 h-8 rounded-lg bg-[#E8BFCB] text-[#51434A] flex items-center justify-center font-bold text-xs">2</div>
                <h3 class="font-semibold text-[#51434A] text-sm">Isi Alamat</h3>
                <p class="text-xs text-[#95858C] leading-relaxed">Lengkapi alamat pengiriman dan nomor telepon aktif untuk kurir.</p>
            </div>
            <div class="bg-[#FFF9FA] p-5 rounded-xl border border-[#F0E2E7] space-y-2.5">
                <div class="w-8 h-8 rounded-lg bg-[#E8BFCB] text-[#51434A] flex items-center justify-center font-bold text-xs">3</div>
                <h3 class="font-semibold text-[#51434A] text-sm">Pilih Pembayaran</h3>
                <p class="text-xs text-[#95858C] leading-relaxed">Pilih Transfer Bank (BCA, Mandiri) atau QRIS / E-Wallet yang tersedia.</p>
            </div>
            <div class="bg-[#FFF9FA] p-5 rounded-xl border border-[#F0E2E7] space-y-2.5">
                <div class="w-8 h-8 rounded-lg bg-[#E8BFCB] text-[#51434A] flex items-center justify-center font-bold text-xs">4</div>
                <h3 class="font-semibold text-[#51434A] text-sm">Dikemas &amp; Dikirim</h3>
                <p class="text-xs text-[#95858C] leading-relaxed">Pesanan dikemas rapi dengan pelindung ganda dan dikirim ke alamat Anda.</p>
            </div>
        </div>
    </section>

    <!-- Visi & Misi -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#F0E2E7] space-y-3">
            <div class="w-10 h-10 rounded-xl bg-[#F5E5EA] text-[#51434A] flex items-center justify-center text-base">
                <i class="fa-solid fa-eye"></i>
            </div>
            <h3 class="text-lg font-bold text-[#51434A]">Visi Kami</h3>
            <p class="text-sm text-[#95858C] leading-relaxed">
                Menjadi toko buku online yang tepercaya dan nyaman diakses, guna mendukung minat baca melalui penyediaan buku berkualitas, original, dan terjangkau.
            </p>
        </div>

        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#F0E2E7] space-y-3">
            <div class="w-10 h-10 rounded-xl bg-[#F5E5EA] text-[#51434A] flex items-center justify-center text-base">
                <i class="fa-solid fa-bullseye"></i>
            </div>
            <h3 class="text-lg font-bold text-[#51434A]">Misi Kami</h3>
            <ul class="space-y-2 text-sm text-[#95858C]">
                <li class="flex items-start gap-2">
                    <i class="fa-solid fa-check text-[#51434A] mt-1 text-xs"></i>
                    <span>Menjamin keaslian setiap buku langsung dari penerbit resmi.</span>
                </li>
                <li class="flex items-start gap-2">
                    <i class="fa-solid fa-check text-[#51434A] mt-1 text-xs"></i>
                    <span>Memberikan proses transaksi online yang sederhana dan aman.</span>
                </li>
                <li class="flex items-start gap-2">
                    <i class="fa-solid fa-check text-[#51434A] mt-1 text-xs"></i>
                    <span>Menyediakan pengemasan ekstra aman tanpa biaya tambahan.</span>
                </li>
            </ul>
        </div>
    </section>

    <!-- Store Info & CTA -->
    <section class="bg-white rounded-2xl border border-[#F0E2E7] p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="space-y-2">
            <h3 class="text-lg font-bold text-[#51434A]">Gerai BookStoreLyn Sentra Buku</h3>
            <div class="space-y-1 text-xs text-[#95858C]">
                <p><i class="fa-solid fa-location-dot text-[#51434A] mr-2"></i>Gedung Sentra Pustaka Lt. 3, Jl. MH Thamrin No. 45, Menteng, Jakarta Pusat 10350</p>
                <p><i class="fa-solid fa-clock text-[#51434A] mr-2"></i>Senin &ndash; Minggu (09.00 &ndash; 21.00 WIB)</p>
                <p><i class="fa-solid fa-phone text-[#51434A] mr-2"></i>(021) 555-0192 | WhatsApp: 0812-3456-7890</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('landing') }}" class="bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] font-semibold px-5 py-2.5 rounded-xl text-xs transition inline-flex items-center gap-2">
                <i class="fa-solid fa-book-open"></i>
                <span>Mulai Belanja</span>
            </a>
            <a href="{{ route('contact') }}" class="bg-[#F5E5EA] hover:bg-[#EBCBD5] text-[#51434A] font-semibold px-5 py-2.5 rounded-xl text-xs transition inline-flex items-center gap-2">
                <i class="fa-solid fa-envelope"></i>
                <span>Hubungi Admin</span>
            </a>
        </div>
    </section>

</div>
@endsection
