@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->order_number)
@section('page_title', 'Faktur & Pengelolaan Pesanan')
@section('page_description', 'Kelola pengiriman, verifikasi pembayaran online, dan status pesanan')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Back & Print -->
    <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
        <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-[#95858C] hover:text-[#51434A] transition inline-flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar Pesanan</span>
        </a>
        <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 bg-white hover:bg-[#F5E5EA] border border-[#F0E2E7] text-[#51434A] font-semibold px-4 py-2 rounded-xl text-xs transition">
            <i class="fa-solid fa-print"></i>
            <span>Cetak Bukti Transaksi</span>
        </button>
    </div>

    <!-- Status Updater Card -->
    <div class="bg-white rounded-2xl p-6 border border-[#F0E2E7] space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#F0E2E7]">
            <div>
                <span class="text-xs text-[#95858C] block">Nomor Referensi Transaksi</span>
                <h2 class="text-xl sm:text-2xl font-bold text-[#51434A]">{{ $order->order_number }}</h2>
                <span class="text-xs text-[#95858C]">Dibuat pada {{ $order->created_at->translatedFormat('l, d F Y - H:i') }} WIB</span>
            </div>
            <div>
                <span class="inline-block px-3.5 py-1.5 rounded-full font-semibold text-xs border {{ $order->status_badge_class }}">
                    Status Saat Ini: {{ $order->status }}
                </span>
            </div>
        </div>

        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="bg-[#FFF9FA] p-5 rounded-xl border border-[#F0E2E7] space-y-4 print:hidden">
            @csrf
            @method('PATCH')

            <h3 class="text-xs font-semibold text-[#51434A] uppercase tracking-wider">
                Perbarui Status Pesanan &amp; Pembayaran
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-[#51434A] mb-1.5">Status Alur Pengiriman</label>
                    <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-xs font-semibold text-[#51434A] bg-white outline-none">
                        <option value="Menunggu Konfirmasi" {{ $order->status === 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                        <option value="Diproses" {{ $order->status === 'Diproses' ? 'selected' : '' }}>Diproses (Packing Gudang)</option>
                        <option value="Dikirim" {{ $order->status === 'Dikirim' ? 'selected' : '' }}>Dikirim (Sedang dalam Perjalanan Kurir)</option>
                        <option value="Selesai" {{ $order->status === 'Selesai' ? 'selected' : '' }}>Selesai (Barang Tiba &amp; Pembayaran Diterima)</option>
                        <option value="Dibatalkan" {{ $order->status === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#51434A] mb-1.5">Status Pembayaran Tagihan</label>
                    <select name="payment_status" class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-xs font-semibold text-[#51434A] bg-white outline-none">
                        <option value="Pending" {{ $order->payment_status === 'Pending' ? 'selected' : '' }}>Pending (Menunggu Pembayaran Online)</option>
                        <option value="Dibayar" {{ $order->payment_status === 'Dibayar' || $order->payment_status === 'Lunas saat Pengiriman' ? 'selected' : '' }}>Dibayar (Pembayaran Terverifikasi)</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] font-semibold px-5 py-2.5 rounded-xl text-xs transition inline-flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Pembaruan Status</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Order Items & Shipping Info -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
        <!-- Ordered Items (8 cols) -->
        <div class="md:col-span-8 bg-white rounded-2xl border border-[#F0E2E7] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0E2E7] bg-[#FFF9FA]">
                <h3 class="text-sm font-bold text-[#51434A]">Rincian Buku dalam Pesanan Ini</h3>
            </div>

            <div class="p-6 divide-y divide-[#F0E2E7]">
                @foreach($order->items as $item)
                    <div class="flex items-center gap-4 py-3 first:pt-0 last:pb-0">
                        <div class="w-12 h-16 rounded-lg overflow-hidden bg-[#FFF9FA] shrink-0 border border-[#F0E2E7]">
                            <img src="{{ $item->book->image_url ?? 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=400&q=80' }}" alt="{{ $item->book_title }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0 space-y-0.5">
                            <h4 class="font-semibold text-[#51434A] text-sm truncate">{{ $item->book_title }}</h4>
                            <p class="text-xs text-[#95858C]">Harga Satuan: {{ $item->formatted_price }}</p>
                            <p class="text-xs text-[#95858C]">Banyaknya: <strong class="text-[#51434A]">{{ $item->quantity }} eksemplar</strong></p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-[11px] text-[#95858C] block">Subtotal</span>
                            <span class="font-bold text-[#51434A] text-sm">{{ $item->formatted_subtotal }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-[#FFF9FA] p-6 border-t border-[#F0E2E7] space-y-2 text-xs">
                <div class="flex items-center justify-between text-[#95858C]">
                    <span>Subtotal Buku</span>
                    <span class="font-semibold text-[#51434A]">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between text-[#95858C]">
                    <span>Ongkos Kirim Kurir</span>
                    <span class="font-semibold text-[#51434A]">Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}</span>
                </div>
                <div class="pt-2 border-t border-[#F0E2E7] flex items-center justify-between text-sm">
                    <span class="font-bold text-[#51434A]">Total Tagihan Pesanan</span>
                    <span class="font-bold text-[#51434A] text-lg">{{ $order->formatted_total }}</span>
                </div>
            </div>
        </div>

        <!-- Customer & Payment Info (4 cols) -->
        <div class="md:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl p-6 border border-[#F0E2E7] space-y-4">
                <h3 class="text-sm font-bold text-[#51434A] pb-2.5 border-b border-[#F0E2E7]">Tujuan Pengiriman</h3>
                <div class="space-y-3 text-xs">
                    <div>
                        <span class="block text-[#95858C] text-[11px]">Nama Penerima</span>
                        <span class="font-semibold text-[#51434A] text-sm">{{ $order->recipient_name }}</span>
                    </div>
                    <div>
                        <span class="block text-[#95858C] text-[11px]">Nomor Telepon</span>
                        <span class="font-medium text-[#51434A]">{{ $order->recipient_phone }}</span>
                    </div>
                    <div>
                        <span class="block text-[#95858C] text-[11px]">Alamat Lengkap</span>
                        <span class="font-medium text-[#51434A] leading-relaxed block">{{ $order->shipping_address }}</span>
                        <span class="text-[#95858C]">{{ $order->city }} {{ $order->postal_code }}</span>
                    </div>
                    @if($order->notes)
                        <div class="pt-2 border-t border-[#F0E2E7]">
                            <span class="block text-[#95858C] text-[11px]">Catatan</span>
                            <span class="italic text-[#51434A] bg-[#FFF9FA] p-2.5 rounded-xl block border border-[#F0E2E7] mt-1">{{ $order->notes }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-[#F0E2E7] space-y-4">
                <h3 class="text-sm font-bold text-[#51434A] pb-2.5 border-b border-[#F0E2E7]">Pembayaran</h3>
                <div class="space-y-3 text-xs">
                    <div>
                        <span class="block text-[#95858C] text-[11px]">Metode Pembayaran</span>
                        <span class="font-semibold text-[#51434A]">{{ $order->payment_method }}</span>
                    </div>
                    <div>
                        <span class="block text-[#95858C] text-[11px]">Status Pembayaran</span>
                        <span class="font-semibold {{ $order->payment_status === 'Lunas saat Pengiriman' || $order->payment_status === 'Dibayar' ? 'text-emerald-700' : 'text-amber-700' }}">
                            {{ $order->payment_status }}
                        </span>
                    </div>
                    <div>
                        <span class="block text-[#95858C] text-[11px]">Akun Pemesan</span>
                        <span class="font-medium text-[#51434A]">{{ $order->user->name ?? 'Guest' }} ({{ $order->user->email ?? '-' }})</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
