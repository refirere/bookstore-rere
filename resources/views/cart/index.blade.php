@extends('layouts.app')

@section('title', 'Keranjang Belanja - BookStoreLyn')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#51434A] leading-tight">Keranjang Belanja</h1>
            <p class="text-xs sm:text-sm text-[#95858C] mt-1">Periksa daftar buku yang ingin Anda pesan sebelum melanjutkan ke pembayaran.</p>
        </div>

        @if($carts->isNotEmpty())
            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengosongkan seluruh isi keranjang?')">
                @csrf
                <button type="submit" class="text-xs font-semibold text-rose-700 hover:bg-rose-50 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-rose-200 bg-white transition">
                    <i class="fa-regular fa-trash-can"></i>
                    <span>Kosongkan Keranjang</span>
                </button>
            </form>
        @endif
    </div>

    @if($carts->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center border border-[#F0E2E7] max-w-lg mx-auto space-y-4">
            <div class="w-14 h-14 bg-[#F5E5EA] text-[#51434A] rounded-2xl flex items-center justify-center mx-auto text-xl">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <div class="space-y-1">
                <h2 class="text-base font-bold text-[#51434A]">Keranjang Belanja Anda Masih Kosong</h2>
                <p class="text-xs text-[#95858C] leading-relaxed">
                    Anda belum menambahkan buku ke keranjang. Jelajahi katalog kami untuk menemukan buku pilihan Anda.
                </p>
            </div>
            <div class="pt-1">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] text-xs font-semibold px-5 py-2.5 rounded-xl transition">
                    <i class="fa-solid fa-compass"></i>
                    <span>Jelajahi Katalog Buku</span>
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Left: Cart Items (8 cols) -->
            <div class="lg:col-span-8 bg-white rounded-2xl border border-[#F0E2E7] overflow-hidden">
                <div class="px-5 py-4 border-b border-[#F0E2E7] flex items-center justify-between bg-[#FFF9FA]">
                    <span class="text-sm font-semibold text-[#51434A] flex items-center gap-2">
                        <i class="fa-solid fa-layer-group text-xs text-[#95858C]"></i>
                        <span>Daftar Buku ({{ $carts->count() }} item)</span>
                    </span>
                    <a href="{{ route('landing') }}" class="text-xs font-semibold text-[#51434A] hover:underline flex items-center gap-1">
                        <i class="fa-solid fa-plus text-[10px]"></i>
                        <span>Tambah Buku Lain</span>
                    </a>
                </div>

                <div class="divide-y divide-[#F0E2E7]">
                    @foreach($carts as $cart)
                        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-[#FFF9FA]/60 transition">
                            <div class="flex items-center gap-4 flex-1 min-w-0">
                                <a href="{{ route('books.detail', $cart->book_id) }}" class="w-16 h-20 rounded-xl overflow-hidden bg-[#FFF9FA] shrink-0 border border-[#F0E2E7]">
                                    <img src="{{ $cart->book->image_url }}" alt="{{ $cart->book->title }}" class="w-full h-full object-cover">
                                </a>
                                <div class="space-y-1 min-w-0">
                                    <span class="inline-block text-[11px] font-medium text-[#95858C]">
                                        {{ $cart->book->category->name ?? 'Buku' }}
                                    </span>
                                    <h3 class="font-semibold text-[#51434A] text-sm truncate">
                                        <a href="{{ route('books.detail', $cart->book_id) }}" class="hover:underline">{{ $cart->book->title }}</a>
                                    </h3>
                                    <p class="text-xs text-[#95858C]">{{ $cart->book->author }}</p>
                                    <p class="text-xs font-semibold text-[#51434A] sm:hidden">{{ $cart->book->formatted_price }}</p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-5 w-full sm:w-auto shrink-0 pt-2 sm:pt-0 border-t sm:border-0 border-[#F0E2E7]">
                                <div class="hidden sm:block text-right">
                                    <span class="text-[11px] text-[#95858C] block">Harga Satuan</span>
                                    <span class="text-xs font-semibold text-[#51434A]">{{ $cart->book->formatted_price }}</span>
                                </div>

                                <form action="{{ route('cart.update', $cart->id) }}" method="POST" class="flex items-center border border-[#F0E2E7] rounded-xl p-0.5 bg-[#FFF9FA]">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" name="quantity" value="{{ max(1, $cart->quantity - 1) }}"
                                        class="w-7 h-7 rounded-lg bg-white hover:bg-[#F5E5EA] text-[#51434A] flex items-center justify-center text-xs transition {{ $cart->quantity <= 1 ? 'opacity-40 cursor-not-allowed' : '' }}"
                                        {{ $cart->quantity <= 1 ? 'disabled' : '' }}>
                                        <i class="fa-solid fa-minus text-[10px]"></i>
                                    </button>
                                    <span class="w-9 text-center font-semibold text-xs text-[#51434A]">{{ $cart->quantity }}</span>
                                    <button type="submit" name="quantity" value="{{ $cart->quantity + 1 }}"
                                        class="w-7 h-7 rounded-lg bg-white hover:bg-[#F5E5EA] text-[#51434A] flex items-center justify-center text-xs transition {{ $cart->quantity >= $cart->book->stock ? 'opacity-40 cursor-not-allowed' : '' }}"
                                        {{ $cart->quantity >= $cart->book->stock ? 'disabled' : '' }}>
                                        <i class="fa-solid fa-plus text-[10px]"></i>
                                    </button>
                                </form>

                                <div class="text-right min-w-[90px]">
                                    <span class="text-[11px] text-[#95858C] block sm:hidden">Total</span>
                                    <span class="text-sm font-bold text-[#51434A]">{{ $cart->formatted_subtotal }}</span>
                                </div>

                                <form action="{{ route('cart.remove', $cart->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-[#95858C] hover:text-rose-700 rounded-lg hover:bg-rose-50 transition" title="Hapus dari keranjang">
                                        <i class="fa-regular fa-trash-can text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Right: Order Summary (4 cols) -->
            <div class="lg:col-span-4">
                <div class="bg-white rounded-2xl p-6 border border-[#F0E2E7] space-y-5 lg:sticky lg:top-24">
                    <h2 class="text-base font-bold text-[#51434A] border-b border-[#F0E2E7] pb-3.5 flex items-center gap-2">
                        <i class="fa-solid fa-receipt text-xs text-[#95858C]"></i>
                        <span>Ringkasan Pesanan</span>
                    </h2>

                    <div class="space-y-2.5 text-xs">
                        <div class="flex items-center justify-between text-[#95858C]">
                            <span>Subtotal Buku ({{ $carts->sum('quantity') }} eks)</span>
                            <span class="font-semibold text-[#51434A]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex items-center justify-between text-[#95858C]">
                            <span>Estimasi Ongkos Kirim</span>
                            <span class="font-semibold text-[#51434A]">Rp {{ number_format($shippingFee, 0, ',', '.') }}</span>
                        </div>

                        <div class="pt-3 border-t border-[#F0E2E7] flex items-center justify-between text-sm">
                            <span class="font-bold text-[#51434A]">Total Pembayaran</span>
                            <span class="font-bold text-[#51434A] text-lg">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="bg-[#FFF9FA] border border-[#F0E2E7] rounded-xl p-3.5 space-y-1 text-xs">
                        <div class="font-semibold text-[#51434A] flex items-center gap-1.5">
                            <i class="fa-solid fa-credit-card text-[11px]"></i>
                            <span>Pembayaran Online Tersedia</span>
                        </div>
                        <p class="text-[#95858C] leading-relaxed text-[11px]">
                            Mendukung Transfer Bank (BCA &amp; Mandiri) dan QRIS / E-Wallet.
                        </p>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="w-full py-3 px-5 bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] font-semibold rounded-xl text-sm transition flex items-center justify-center gap-2">
                        <span>Lanjut ke Checkout</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>

                    <p class="text-center text-[11px] text-[#95858C]">
                        Transaksi aman &bull; Buku 100% original
                    </p>
                </div>
            </div>

        </div>
    @endif

</div>
@endsection
