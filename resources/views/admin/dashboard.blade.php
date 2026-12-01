@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Ringkasan Toko Buku')
@section('page_description', 'Pantau kinerja penjualan, stok buku, dan pesanan pelanggan')

@section('content')
<div class="space-y-6">

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-[#F0E2E7] flex items-center justify-between gap-4">
            <div class="space-y-1 min-w-0">
                <span class="text-xs font-medium text-[#95858C] block">Total Pendapatan (Selesai)</span>
                <h2 class="text-xl font-bold text-[#51434A] truncate">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
                <span class="text-[11px] text-[#95858C] block">Penjualan terverifikasi</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-[#F5E5EA] text-[#51434A] flex items-center justify-center text-base shrink-0">
                <i class="fa-solid fa-rupiah-sign"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#F0E2E7] flex items-center justify-between gap-4">
            <div class="space-y-1 min-w-0">
                <span class="text-xs font-medium text-[#95858C] block">Total Pesanan</span>
                <h2 class="text-xl font-bold text-[#51434A]">{{ $totalOrders }}</h2>
                <span class="text-[11px] text-[#95858C] block">{{ $pendingOrders }} menunggu konfirmasi</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-[#F5E5EA] text-[#51434A] flex items-center justify-center text-base shrink-0">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#F0E2E7] flex items-center justify-between gap-4">
            <div class="space-y-1 min-w-0">
                <span class="text-xs font-medium text-[#95858C] block">Katalog Buku</span>
                <h2 class="text-xl font-bold text-[#51434A]">{{ $totalBooks }}</h2>
                <span class="text-[11px] text-[#95858C] block">{{ $totalCategories }} kategori</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-[#F5E5EA] text-[#51434A] flex items-center justify-center text-base shrink-0">
                <i class="fa-solid fa-book"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#F0E2E7] flex items-center justify-between gap-4">
            <div class="space-y-1 min-w-0">
                <span class="text-xs font-medium text-[#95858C] block">User Terdaftar</span>
                <h2 class="text-xl font-bold text-[#51434A]">{{ $totalUsers }}</h2>
                <span class="text-[11px] text-[#95858C] block">{{ $unreadMessages }} pesan belum dibaca</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-[#F5E5EA] text-[#51434A] flex items-center justify-center text-base shrink-0">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>
    </div>

    <!-- Quick Actions Bar -->
    <div class="bg-white rounded-2xl p-5 border border-[#F0E2E7] flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="space-y-0.5">
            <h3 class="text-sm font-bold text-[#51434A]">Aksi Cepat Pengelolaan Toko</h3>
            <p class="text-xs text-[#95858C]">Tambahkan buku baru, atur kategori, atau proses pesanan masuk.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.books.create') }}" class="bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] font-semibold px-4 py-2 rounded-xl text-xs transition inline-flex items-center gap-1.5">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Buku Baru</span>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="bg-[#FFF9FA] hover:bg-[#F5E5EA] text-[#51434A] border border-[#F0E2E7] font-semibold px-4 py-2 rounded-xl text-xs transition inline-flex items-center gap-1.5">
                <i class="fa-solid fa-layer-group"></i>
                <span>Kelola Kategori</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="bg-[#FFF9FA] hover:bg-[#F5E5EA] text-[#51434A] border border-[#F0E2E7] font-semibold px-4 py-2 rounded-xl text-xs transition inline-flex items-center gap-1.5">
                <i class="fa-solid fa-receipt"></i>
                <span>Proses Pesanan</span>
            </a>
        </div>
    </div>

    <!-- Recent Orders & Low Stock -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Recent Orders (8 cols) -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-[#F0E2E7] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0E2E7] flex items-center justify-between bg-[#FFF9FA]">
                <div>
                    <h3 class="text-sm font-bold text-[#51434A]">Pesanan Pelanggan Terbaru</h3>
                    <p class="text-xs text-[#95858C]">Pantau pesanan yang baru masuk</p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-[#51434A] hover:underline inline-flex items-center gap-1">
                    <span>Lihat Semua</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            @if($recentOrders->isEmpty())
                <div class="p-10 text-center text-xs text-[#95858C]">
                    Belum ada pesanan yang masuk saat ini.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-[#FFF9FA] text-[#95858C] font-semibold uppercase tracking-wider border-b border-[#F0E2E7]">
                                <th class="py-3 px-5">Pesanan</th>
                                <th class="py-3 px-5">Pelanggan</th>
                                <th class="py-3 px-5">Metode</th>
                                <th class="py-3 px-5">Total</th>
                                <th class="py-3 px-5">Status</th>
                                <th class="py-3 px-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0E2E7] text-[#51434A]">
                            @foreach($recentOrders as $order)
                                <tr class="hover:bg-[#FFF9FA]/70 transition">
                                    <td class="py-3.5 px-5 font-semibold whitespace-nowrap">
                                        {{ $order->order_number }}
                                        <span class="block text-[10px] text-[#95858C] font-normal">{{ $order->created_at->diffForHumans() }}</span>
                                    </td>
                                    <td class="py-3.5 px-5">
                                        <span class="font-medium block">{{ $order->recipient_name }}</span>
                                        <span class="block text-[10px] text-[#95858C]">{{ $order->recipient_phone }}</span>
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap">
                                        <span class="inline-block bg-[#FFF9FA] border border-[#F0E2E7] px-2 py-0.5 rounded-lg text-[11px]">
                                            {{ $order->payment_method }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 font-bold whitespace-nowrap">
                                        {{ $order->formatted_total }}
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap">
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-semibold border {{ $order->status_badge_class }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="bg-[#F5E5EA] hover:bg-[#EBCBD5] text-[#51434A] font-semibold px-3 py-1.5 rounded-lg text-xs transition">
                                            Detail &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Low Stock Warning (4 cols) -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-[#F0E2E7] p-5 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-[#F0E2E7]">
                <h3 class="text-sm font-bold text-[#51434A]">Stok Menipis</h3>
                <a href="{{ route('admin.books.index') }}" class="text-xs font-semibold text-[#51434A] hover:underline">Semua Buku</a>
            </div>

            @if($lowStockBooks->isEmpty())
                <div class="p-5 text-center text-xs text-[#95858C] bg-[#FFF9FA] border border-[#F0E2E7] rounded-xl">
                    Semua stok buku dalam jumlah aman (&gt; 5 eksemplar).
                </div>
            @else
                <div class="space-y-2.5">
                    @foreach($lowStockBooks as $lBook)
                        <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#FFF9FA] border border-[#F0E2E7]">
                            <div class="min-w-0">
                                <h4 class="font-semibold text-[#51434A] text-xs truncate">{{ $lBook->title }}</h4>
                                <span class="text-[11px] text-[#95858C] block truncate">{{ $lBook->author }}</span>
                            </div>
                            <div class="shrink-0 text-right">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $lBook->stock == 0 ? 'bg-rose-100 text-rose-700' : 'bg-[#F5E5EA] text-[#51434A]' }}">
                                    Sisa {{ $lBook->stock }}
                                </span>
                                <a href="{{ route('admin.books.edit', $lBook->id) }}" class="block text-[11px] text-[#51434A] hover:underline font-medium mt-1">
                                    Tambah Stok
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

</div>
@endsection
