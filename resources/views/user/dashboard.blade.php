@extends('layouts.app')

@section('title', 'Dashboard Pelanggan - BookStoreLyn')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div class="bg-white rounded-2xl p-6 border border-[#F0E2E7] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <span class="inline-block text-[11px] font-semibold text-[#51434A] bg-[#F5E5EA] px-2.5 py-0.5 rounded-full">
                Dashboard Pelanggan
            </span>
            <h1 class="text-xl sm:text-2xl font-bold text-[#51434A]">Halo, {{ $user->name }}!</h1>
            <p class="text-xs sm:text-sm text-[#95858C]">
                Kelola informasi akun dan pantau status pesanan buku Anda di sini.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('landing') }}" class="bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] font-semibold px-4 py-2.5 rounded-xl text-xs transition inline-flex items-center gap-2">
                <i class="fa-solid fa-book-open"></i>
                <span>Belanja Buku</span>
            </a>
            <a href="{{ route('contact') }}" class="bg-[#FFF9FA] hover:bg-[#F5E5EA] text-[#51434A] border border-[#F0E2E7] font-semibold px-4 py-2.5 rounded-xl text-xs transition inline-flex items-center gap-2">
                <i class="fa-solid fa-headset"></i>
                <span>Butuh Bantuan?</span>
            </a>
        </div>
    </div>

    <!-- Profile & Quick Stats -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <!-- Profile Card (4 cols) -->
        <div class="lg:col-span-4 bg-white rounded-2xl p-6 border border-[#F0E2E7] space-y-4">
            <div class="flex items-center gap-3 pb-3.5 border-b border-[#F0E2E7]">
                <div class="w-11 h-11 rounded-xl bg-[#F5E5EA] text-[#51434A] flex items-center justify-center font-bold text-sm shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <h2 class="font-bold text-[#51434A] text-sm truncate">{{ $user->name }}</h2>
                    <p class="text-xs text-[#95858C] truncate">{{ $user->email }}</p>
                </div>
            </div>

            <div class="space-y-2.5 text-xs">
                <div class="p-3 rounded-xl bg-[#FFF9FA] border border-[#F0E2E7]">
                    <span class="block text-[#95858C] text-[11px]">Nomor Telepon</span>
                    <span class="font-semibold text-[#51434A]">{{ $user->phone ?? 'Belum ditambahkan' }}</span>
                </div>
                <div class="p-3 rounded-xl bg-[#FFF9FA] border border-[#F0E2E7]">
                    <span class="block text-[#95858C] text-[11px]">Alamat Pengiriman Default</span>
                    <span class="font-semibold text-[#51434A]">{{ $user->address ?? 'Belum ditambahkan' }}</span>
                </div>
                <div class="p-3 rounded-xl bg-[#FFF9FA] border border-[#F0E2E7]">
                    <span class="block text-[#95858C] text-[11px]">Terdaftar Sejak</span>
                    <span class="font-semibold text-[#51434A]">{{ $user->created_at->translatedFormat('d F Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Stats Cards (8 cols) -->
        <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl p-6 border border-[#F0E2E7] flex flex-col justify-between space-y-4">
                <div class="w-10 h-10 rounded-xl bg-[#F5E5EA] text-[#51434A] flex items-center justify-center text-sm">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
                <div>
                    <span class="text-xs text-[#95858C] block">Total Pesanan</span>
                    <span class="text-2xl font-bold text-[#51434A] mt-1 block">{{ $orders->total() }}</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-[#F0E2E7] flex flex-col justify-between space-y-4">
                <div class="w-10 h-10 rounded-xl bg-[#F5E5EA] text-[#51434A] flex items-center justify-center text-sm">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
                <div>
                    <span class="text-xs text-[#95858C] block">Pesanan Aktif</span>
                    <span class="text-2xl font-bold text-[#51434A] mt-1 block">{{ $activeOrdersCount }}</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-[#F0E2E7] flex flex-col justify-between space-y-4">
                <div class="w-10 h-10 rounded-xl bg-[#F5E5EA] text-[#51434A] flex items-center justify-center text-sm">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <div>
                    <span class="text-xs text-[#95858C] block">Total Pembelian Selesai</span>
                    <span class="text-xl font-bold text-[#51434A] mt-1 block">Rp {{ number_format($totalSpent, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Order History Table -->
    <div class="bg-white rounded-2xl border border-[#F0E2E7] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#F0E2E7] flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-[#FFF9FA]">
            <div>
                <h2 class="text-base font-bold text-[#51434A]">Riwayat Pesanan Buku</h2>
                <p class="text-xs text-[#95858C]">Daftar transaksi yang pernah Anda lakukan di BookStoreLyn</p>
            </div>
            <a href="{{ route('landing') }}" class="text-xs font-semibold text-[#51434A] hover:underline inline-flex items-center gap-1">
                <span>Pesan Buku Baru</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        @if($orders->isEmpty())
            <div class="p-12 text-center space-y-4">
                <div class="w-12 h-12 bg-[#F5E5EA] text-[#51434A] rounded-xl flex items-center justify-center mx-auto text-lg">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <div class="space-y-1">
                    <h3 class="font-semibold text-[#51434A] text-sm">Belum Ada Riwayat Pesanan</h3>
                    <p class="text-xs text-[#95858C] max-w-sm mx-auto">
                        Anda belum pernah membuat pesanan buku. Jelajahi katalog kami untuk mulai berbelanja.
                    </p>
                </div>
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] text-xs font-semibold px-4 py-2.5 rounded-xl transition">
                    Mulai Belanja Sekarang
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#FFF9FA] text-[#95858C] font-semibold uppercase tracking-wider border-b border-[#F0E2E7]">
                            <th class="py-3.5 px-5">No. Pesanan</th>
                            <th class="py-3.5 px-5">Tanggal</th>
                            <th class="py-3.5 px-5">Daftar Buku</th>
                            <th class="py-3.5 px-5">Metode Bayar</th>
                            <th class="py-3.5 px-5">Total Harga</th>
                            <th class="py-3.5 px-5">Status</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0E2E7] text-[#51434A]">
                        @foreach($orders as $order)
                            <tr class="hover:bg-[#FFF9FA]/70 transition">
                                <td class="py-4 px-5 font-semibold whitespace-nowrap">
                                    {{ $order->order_number }}
                                </td>
                                <td class="py-4 px-5 text-[#95858C] whitespace-nowrap">
                                    {{ $order->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="py-4 px-5 max-w-xs">
                                    <div class="space-y-0.5">
                                        @foreach($order->items as $item)
                                            <div class="truncate font-medium">
                                                {{ $item->book_title }} <span class="text-[#95858C]">({{ $item->quantity }}x)</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium bg-[#FFF9FA] border border-[#F0E2E7] px-2.5 py-1 rounded-lg">
                                        {{ $order->payment_method }}
                                    </span>
                                </td>
                                <td class="py-4 px-5 font-bold whitespace-nowrap">
                                    {{ $order->formatted_total }}
                                </td>
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-1 rounded-full font-semibold text-[11px] border {{ $order->status_badge_class }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="py-4 px-5 text-right whitespace-nowrap">
                                    <a href="{{ route('user.order.detail', $order->id) }}" class="inline-flex items-center gap-1.5 bg-[#F5E5EA] hover:bg-[#EBCBD5] text-[#51434A] font-semibold px-3 py-1.5 rounded-lg transition">
                                        <i class="fa-solid fa-file-invoice text-[11px]"></i>
                                        <span>Detail</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-5 border-t border-[#F0E2E7]">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
