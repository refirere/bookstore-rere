@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_number . ' - BookStoreLyn')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Breadcrumb & Print -->
    <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
        <nav class="flex items-center gap-2 text-xs text-[#95858C]">
            <a href="{{ route('user.dashboard') }}" class="hover:text-[#51434A] transition inline-flex items-center gap-1.5 font-semibold text-[#51434A]">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Dashboard</span>
            </a>
            <i class="fa-solid fa-angle-right text-[10px]"></i>
            <span class="text-[#51434A] font-medium">Faktur {{ $order->order_number }}</span>
        </nav>

        <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 bg-white hover:bg-[#F5E5EA] border border-[#F0E2E7] text-[#51434A] font-semibold px-4 py-2 rounded-xl text-xs transition">
            <i class="fa-solid fa-print"></i>
            <span>Cetak Bukti Pesanan</span>
        </button>
    </div>

    <!-- Order Status Tracker -->
    <div class="bg-white rounded-2xl p-6 border border-[#F0E2E7] space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#F0E2E7]">
            <div>
                <span class="text-xs text-[#95858C] block">Nomor Referensi Pesanan</span>
                <h1 class="text-xl sm:text-2xl font-bold text-[#51434A]">{{ $order->order_number }}</h1>
                <p class="text-xs text-[#95858C] mt-0.5">Dipesan pada {{ $order->created_at->translatedFormat('l, d F Y - H:i') }} WIB</p>
            </div>
            <div>
                <span class="inline-block px-3.5 py-1.5 rounded-full font-semibold text-xs border {{ $order->status_badge_class }}">
                    Status: {{ $order->status }}
                </span>
            </div>
        </div>

        @php
            $steps = ['Menunggu Konfirmasi', 'Diproses', 'Dikirim', 'Selesai'];
            $currentIndex = array_search($order->status, $steps);
            if ($order->status === 'Dibatalkan') {
                $currentIndex = -1;
            }
        @endphp

        @if($order->status === 'Dibatalkan')
            <div class="bg-rose-50 border border-rose-200 rounded-xl p-4 text-xs text-rose-800 flex items-center gap-3">
                <i class="fa-solid fa-circle-xmark text-rose-600 text-base"></i>
                <div>
                    <span class="font-semibold block">Pesanan Ini Telah Dibatalkan</span>
                    <span>Stok buku telah dikembalikan ke katalog. Hubungi admin jika Anda membutuhkan bantuan.</span>
                </div>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 pt-1">
                @foreach($steps as $idx => $step)
                    @php
                        $isPassed = $currentIndex !== false && $currentIndex >= $idx;
                        $isCurrent = $currentIndex !== false && $currentIndex === $idx;
                    @endphp
                    <div class="flex items-center gap-3 p-3 rounded-xl border transition {{ $isCurrent ? 'bg-[#F5E5EA]/70 border-[#E8BFCB]' : ($isPassed ? 'bg-[#FFF9FA] border-[#F0E2E7]' : 'bg-slate-50/50 border-[#F0E2E7] opacity-60') }}">
                        <div class="w-7 h-7 rounded-lg flex items-center justify-center font-bold text-xs shrink-0 {{ $isPassed ? 'bg-[#E8BFCB] text-[#51434A]' : 'bg-slate-200 text-slate-500' }}">
                            @if($isPassed && !$isCurrent)
                                <i class="fa-solid fa-check"></i>
                            @else
                                {{ $idx + 1 }}
                            @endif
                        </div>
                        <div class="min-w-0">
                            <span class="block text-[11px] font-semibold text-[#51434A] truncate">{{ $step }}</span>
                            <span class="block text-[10px] text-[#95858C]">
                                @if($isCurrent) Sedang Berjalan @elseif($isPassed) Selesai @else Menunggu @endif
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Details Grid -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">

        <!-- Ordered Items (8 cols) -->
        <div class="md:col-span-8 bg-white rounded-2xl border border-[#F0E2E7] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0E2E7] bg-[#FFF9FA]">
                <h2 class="text-sm font-bold text-[#51434A]">Rincian Buku yang Dipesan</h2>
            </div>

            <div class="divide-y divide-[#F0E2E7] p-6">
                @foreach($order->items as $item)
                    <div class="flex items-center gap-4 py-3 first:pt-0 last:pb-0">
                        <div class="w-12 h-16 rounded-lg overflow-hidden bg-[#FFF9FA] shrink-0 border border-[#F0E2E7]">
                            <img src="{{ $item->book->image_url ?? 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=400&q=80' }}" alt="{{ $item->book_title }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0 space-y-0.5">
                            <h3 class="font-semibold text-[#51434A] text-sm truncate">{{ $item->book_title }}</h3>
                            <p class="text-xs text-[#95858C]">Harga Satuan: {{ $item->formatted_price }}</p>
                            <p class="text-xs text-[#95858C]">Jumlah: <strong class="text-[#51434A]">{{ $item->quantity }} eksemplar</strong></p>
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
                    <span>Subtotal Produk</span>
                    <span class="font-semibold text-[#51434A]">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between text-[#95858C]">
                    <span>Biaya Pengiriman</span>
                    <span class="font-semibold text-[#51434A]">Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}</span>
                </div>
                <div class="pt-2 border-t border-[#F0E2E7] flex items-center justify-between text-sm">
                    <span class="font-bold text-[#51434A]">Total Pembayaran</span>
                    <span class="font-bold text-[#51434A] text-lg">{{ $order->formatted_total }}</span>
                </div>
            </div>
        </div>

        <!-- Shipping & Payment Info (4 cols) -->
        <div class="md:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl p-6 border border-[#F0E2E7] space-y-4">
                <h2 class="text-sm font-bold text-[#51434A] pb-2.5 border-b border-[#F0E2E7]">Informasi Pengiriman</h2>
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
                <h2 class="text-sm font-bold text-[#51434A] pb-2.5 border-b border-[#F0E2E7]">Informasi Pembayaran</h2>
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

                    @if(str_contains($order->payment_method, 'BCA'))
                        <div class="bg-[#FFF9FA] border border-[#F0E2E7] rounded-xl p-3 text-[11px] text-[#51434A] space-y-1">
                            <span class="font-semibold block">Instruksi Transfer BCA</span>
                            <p class="leading-relaxed text-[#95858C]">
                                Transfer <strong class="text-[#51434A]">{{ $order->formatted_total }}</strong> ke Rekening BCA: <strong class="text-[#51434A]">882-019-4821</strong> a/n PT BookStoreLyn Indonesia.
                            </p>
                        </div>
                    @elseif(str_contains($order->payment_method, 'Mandiri'))
                        <div class="bg-[#FFF9FA] border border-[#F0E2E7] rounded-xl p-3 text-[11px] text-[#51434A] space-y-1">
                            <span class="font-semibold block">Instruksi Transfer Mandiri</span>
                            <p class="leading-relaxed text-[#95858C]">
                                Transfer <strong class="text-[#51434A]">{{ $order->formatted_total }}</strong> ke Rekening Mandiri: <strong class="text-[#51434A]">137-00-9821-4455</strong> a/n BookStoreLyn Store.
                            </p>
                        </div>
                    @elseif(str_contains($order->payment_method, 'QRIS'))
                        <div class="bg-[#FFF9FA] border border-[#F0E2E7] rounded-xl p-3 text-[11px] text-[#51434A] space-y-1">
                            <span class="font-semibold block">Instruksi QRIS / E-Wallet</span>
                            <p class="leading-relaxed text-[#95858C]">
                                Scan kode QRIS melalui GoPay, OVO, ShopeePay, atau DANA sebesar <strong class="text-[#51434A]">{{ $order->formatted_total }}</strong>.
                            </p>
                        </div>
                    @else
                        <div class="bg-[#FFF9FA] border border-[#F0E2E7] rounded-xl p-3 text-[11px] text-[#51434A] space-y-1">
                            <span class="font-semibold block">Pembayaran Online</span>
                            <p class="leading-relaxed text-[#95858C]">
                                Silakan selesaikan pembayaran sebesar <strong class="text-[#51434A]">{{ $order->formatted_total }}</strong> sesuai metode yang dipilih.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <a href="{{ route('contact') }}" class="w-full py-3 px-4 bg-[#F5E5EA] hover:bg-[#EBCBD5] text-[#51434A] font-semibold rounded-xl text-xs transition flex items-center justify-center gap-2 print:hidden">
                <i class="fa-solid fa-headset"></i>
                <span>Tanya Admin Mengenai Pesanan Ini</span>
            </a>
        </div>

    </div>

</div>
@endsection
