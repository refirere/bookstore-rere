@extends('layouts.app')

@section('title', 'Checkout Pesanan - BookStoreLyn')

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb -->
    <nav class="flex flex-wrap items-center gap-2 text-xs text-[#95858C]">
        <a href="{{ route('landing') }}" class="hover:text-[#51434A] transition">Katalog Buku</a>
        <i class="fa-solid fa-angle-right text-[10px]"></i>
        <a href="{{ route('cart.index') }}" class="hover:text-[#51434A] transition">Keranjang Belanja</a>
        <i class="fa-solid fa-angle-right text-[10px]"></i>
        <span class="text-[#51434A] font-semibold">Formulir Checkout</span>
    </nav>

    <!-- Page Title -->
    <div>
        <h1 class="text-2xl font-bold text-[#51434A] leading-tight">Checkout &amp; Konfirmasi Pesanan</h1>
        <p class="text-xs sm:text-sm text-[#95858C] mt-1">Lengkapi alamat pengiriman dan pilih metode pembayaran Anda.</p>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Left: Shipping & Payment Method (8 cols) -->
            <div class="lg:col-span-8 space-y-6">

                <!-- 1. Alamat Pengiriman -->
                <div class="bg-white rounded-2xl p-6 border border-[#F0E2E7] space-y-5">
                    <div class="flex items-center gap-3 pb-3 border-b border-[#F0E2E7]">
                        <div class="w-7 h-7 rounded-lg bg-[#E8BFCB] text-[#51434A] flex items-center justify-center font-bold text-xs">1</div>
                        <h2 class="text-base font-bold text-[#51434A]">Alamat Pengiriman Buku</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="recipient_name" class="block text-xs font-semibold text-[#51434A] mb-1.5">Nama Penerima Paket</label>
                            <input type="text" name="recipient_name" id="recipient_name"
                                value="{{ old('recipient_name', $user->name) }}" required
                                placeholder="Nama lengkap penerima"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] bg-[#FFF9FA] focus:bg-white text-sm text-[#51434A] transition outline-none">
                        </div>

                        <div>
                            <label for="recipient_phone" class="block text-xs font-semibold text-[#51434A] mb-1.5">No. Telepon / WhatsApp Aktif</label>
                            <input type="text" name="recipient_phone" id="recipient_phone"
                                value="{{ old('recipient_phone', $user->phone) }}" required
                                placeholder="08xxxxxxxxxx"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] bg-[#FFF9FA] focus:bg-white text-sm text-[#51434A] transition outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="shipping_address" class="block text-xs font-semibold text-[#51434A] mb-1.5">Alamat Lengkap (Jalan, No. Rumah, RT/RW, Patokan)</label>
                        <textarea name="shipping_address" id="shipping_address" rows="3" required
                            placeholder="Contoh: Jl. Melati No. 15, RT 02/RW 04, Kel. Kebayoran"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] bg-[#FFF9FA] focus:bg-white text-sm text-[#51434A] transition outline-none">{{ old('shipping_address', $user->address) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="city" class="block text-xs font-semibold text-[#51434A] mb-1.5">Kota / Kabupaten</label>
                            <input type="text" name="city" id="city"
                                value="{{ old('city', 'Jakarta Selatan') }}" required
                                placeholder="Kota tujuan"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] bg-[#FFF9FA] focus:bg-white text-sm text-[#51434A] transition outline-none">
                        </div>

                        <div>
                            <label for="postal_code" class="block text-xs font-semibold text-[#51434A] mb-1.5">Kode Pos</label>
                            <input type="text" name="postal_code" id="postal_code"
                                value="{{ old('postal_code', '12150') }}"
                                placeholder="Contoh: 12150"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] bg-[#FFF9FA] focus:bg-white text-sm text-[#51434A] transition outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-xs font-semibold text-[#51434A] mb-1.5">Catatan untuk Kurir (Opsional)</label>
                        <input type="text" name="notes" id="notes"
                            value="{{ old('notes') }}"
                            placeholder="Contoh: Titip di pos security jika tidak ada di tempat"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] bg-[#FFF9FA] focus:bg-white text-sm text-[#51434A] transition outline-none">
                    </div>
                </div>

                <!-- 2. Pilihan Metode Pembayaran -->
                <div class="bg-white rounded-2xl p-6 border border-[#F0E2E7] space-y-5">
                    <div class="flex items-center gap-3 pb-3 border-b border-[#F0E2E7]">
                        <div class="w-7 h-7 rounded-lg bg-[#E8BFCB] text-[#51434A] flex items-center justify-center font-bold text-xs">2</div>
                        <div>
                            <h2 class="text-base font-bold text-[#51434A]">Metode Pembayaran Online</h2>
                            <p class="text-xs text-[#95858C]">Pilih transfer bank atau QRIS yang paling nyaman untuk Anda</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <label class="flex items-start gap-3.5 p-4 rounded-xl border border-[#F0E2E7] has-[:checked]:border-[#E8BFCB] has-[:checked]:bg-[#FFF9FA] hover:bg-[#FFF9FA] cursor-pointer transition">
                            <input type="radio" name="payment_method" value="Transfer Bank (BCA)" checked
                                class="mt-1 w-4 h-4 accent-[#51434A]">
                            <div class="space-y-1 flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-[#51434A] text-sm">Transfer Bank BCA</span>
                                    <span class="bg-[#F5E5EA] text-[#51434A] text-[10px] font-semibold px-2 py-0.5 rounded-full">Rekomendasi</span>
                                </div>
                                <p class="text-xs text-[#95858C]">
                                    No. Rekening: <strong class="text-[#51434A]">882-019-4821</strong> a/n PT BookStoreLyn Indonesia
                                </p>
                            </div>
                            <i class="fa-solid fa-building-columns text-base text-[#95858C] shrink-0 mt-0.5"></i>
                        </label>

                        <label class="flex items-start gap-3.5 p-4 rounded-xl border border-[#F0E2E7] has-[:checked]:border-[#E8BFCB] has-[:checked]:bg-[#FFF9FA] hover:bg-[#FFF9FA] cursor-pointer transition">
                            <input type="radio" name="payment_method" value="Transfer Bank (Mandiri)"
                                class="mt-1 w-4 h-4 accent-[#51434A]">
                            <div class="space-y-1 flex-1">
                                <span class="font-semibold text-[#51434A] text-sm block">Transfer Bank Mandiri</span>
                                <p class="text-xs text-[#95858C]">
                                    No. Rekening: <strong class="text-[#51434A]">137-00-9821-4455</strong> a/n BookStoreLyn Store
                                </p>
                            </div>
                            <i class="fa-solid fa-credit-card text-base text-[#95858C] shrink-0 mt-0.5"></i>
                        </label>

                        <label class="flex items-start gap-3.5 p-4 rounded-xl border border-[#F0E2E7] has-[:checked]:border-[#E8BFCB] has-[:checked]:bg-[#FFF9FA] hover:bg-[#FFF9FA] cursor-pointer transition">
                            <input type="radio" name="payment_method" value="QRIS / E-Wallet"
                                class="mt-1 w-4 h-4 accent-[#51434A]">
                            <div class="space-y-1 flex-1">
                                <span class="font-semibold text-[#51434A] text-sm block">QRIS / E-Wallet (GoPay, OVO, ShopeePay, DANA)</span>
                                <p class="text-xs text-[#95858C]">
                                    Instruksi pembayaran QRIS akan tersedia setelah pesanan dikonfirmasi.
                                </p>
                            </div>
                            <i class="fa-solid fa-qrcode text-base text-[#95858C] shrink-0 mt-0.5"></i>
                        </label>
                    </div>
                </div>

            </div>

            <!-- Right: Order Review (4 cols) -->
            <div class="lg:col-span-4">
                <div class="bg-white rounded-2xl p-6 border border-[#F0E2E7] space-y-5 lg:sticky lg:top-24">
                    <h2 class="text-base font-bold text-[#51434A] border-b border-[#F0E2E7] pb-3.5 flex items-center gap-2">
                        <i class="fa-solid fa-bag-shopping text-xs text-[#95858C]"></i>
                        <span>Ringkasan Belanja</span>
                    </h2>

                    <div class="space-y-3 max-h-60 overflow-y-auto pr-1">
                        @foreach($carts as $cart)
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-15 rounded-lg overflow-hidden bg-[#FFF9FA] shrink-0 border border-[#F0E2E7]">
                                    <img src="{{ $cart->book->image_url }}" alt="{{ $cart->book->title }}" class="w-full h-full object-cover">
                                </div>
                                <div class="min-w-0 flex-1 text-xs space-y-0.5">
                                    <h3 class="font-semibold text-[#51434A] truncate">{{ $cart->book->title }}</h3>
                                    <p class="text-[#95858C]">{{ $cart->quantity }} &times; {{ $cart->book->formatted_price }}</p>
                                    <p class="font-semibold text-[#51434A]">{{ $cart->formatted_subtotal }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-2.5 pt-4 border-t border-[#F0E2E7] text-xs">
                        <div class="flex items-center justify-between text-[#95858C]">
                            <span>Subtotal Buku</span>
                            <span class="font-semibold text-[#51434A]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-[#95858C]">
                            <span>Ongkos Kirim</span>
                            <span class="font-semibold text-[#51434A]">Rp {{ number_format($shippingFee, 0, ',', '.') }}</span>
                        </div>
                        <div class="pt-3 border-t border-[#F0E2E7] flex items-center justify-between text-sm">
                            <span class="font-bold text-[#51434A]">Total Tagihan</span>
                            <span class="font-bold text-[#51434A] text-lg">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 px-5 bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] font-semibold rounded-xl text-sm transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-check text-xs"></i>
                        <span>Konfirmasi &amp; Buat Pesanan</span>
                    </button>

                    <p class="text-center text-[11px] text-[#95858C]">
                        Dengan membuat pesanan, Anda menyetujui ketentuan pengiriman BookStoreLyn.
                    </p>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection
