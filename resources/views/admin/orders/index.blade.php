@extends('layouts.admin')

@section('title', 'List Pesanan Buku')
@section('page_title', 'List Pesanan Buku dari Berbagai User')
@section('page_description', 'Pantau dan perbarui status pesanan buku pelanggan toko')

@section('content')
<div class="space-y-6">

    <!-- Status Filter Tabs -->
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.orders.index', array_merge(request()->except(['status', 'page']), ['status' => 'all'])) }}"
            class="px-3.5 py-2 rounded-xl text-xs font-semibold transition border {{ request('status', 'all') === 'all' ? 'bg-[#EBCBD5] border-[#E8BFCB] text-[#51434A]' : 'bg-white border-[#F0E2E7] text-[#51434A] hover:bg-[#F5E5EA]/70' }}">
            Semua Pesanan ({{ $statusCounts['all'] }})
        </a>
        <a href="{{ route('admin.orders.index', array_merge(request()->except(['page']), ['status' => 'Menunggu Konfirmasi'])) }}"
            class="px-3.5 py-2 rounded-xl text-xs font-semibold transition border {{ request('status') === 'Menunggu Konfirmasi' ? 'bg-[#EBCBD5] border-[#E8BFCB] text-[#51434A]' : 'bg-white border-[#F0E2E7] text-[#51434A] hover:bg-[#F5E5EA]/70' }}">
            Menunggu Konfirmasi ({{ $statusCounts['Menunggu Konfirmasi'] }})
        </a>
        <a href="{{ route('admin.orders.index', array_merge(request()->except(['page']), ['status' => 'Diproses'])) }}"
            class="px-3.5 py-2 rounded-xl text-xs font-semibold transition border {{ request('status') === 'Diproses' ? 'bg-[#EBCBD5] border-[#E8BFCB] text-[#51434A]' : 'bg-white border-[#F0E2E7] text-[#51434A] hover:bg-[#F5E5EA]/70' }}">
            Diproses ({{ $statusCounts['Diproses'] }})
        </a>
        <a href="{{ route('admin.orders.index', array_merge(request()->except(['page']), ['status' => 'Dikirim'])) }}"
            class="px-3.5 py-2 rounded-xl text-xs font-semibold transition border {{ request('status') === 'Dikirim' ? 'bg-[#EBCBD5] border-[#E8BFCB] text-[#51434A]' : 'bg-white border-[#F0E2E7] text-[#51434A] hover:bg-[#F5E5EA]/70' }}">
            Sedang Dikirim ({{ $statusCounts['Dikirim'] }})
        </a>
        <a href="{{ route('admin.orders.index', array_merge(request()->except(['page']), ['status' => 'Selesai'])) }}"
            class="px-3.5 py-2 rounded-xl text-xs font-semibold transition border {{ request('status') === 'Selesai' ? 'bg-[#EBCBD5] border-[#E8BFCB] text-[#51434A]' : 'bg-white border-[#F0E2E7] text-[#51434A] hover:bg-[#F5E5EA]/70' }}">
            Selesai ({{ $statusCounts['Selesai'] }})
        </a>
        <a href="{{ route('admin.orders.index', array_merge(request()->except(['page']), ['status' => 'Dibatalkan'])) }}"
            class="px-3.5 py-2 rounded-xl text-xs font-semibold transition border {{ request('status') === 'Dibatalkan' ? 'bg-[#EBCBD5] border-[#E8BFCB] text-[#51434A]' : 'bg-white border-[#F0E2E7] text-[#51434A] hover:bg-[#F5E5EA]/70' }}">
            Dibatalkan ({{ $statusCounts['Dibatalkan'] }})
        </a>
    </div>

    <!-- Search Bar -->
    <div class="bg-white rounded-2xl p-5 border border-[#F0E2E7]">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            <div class="relative flex-1 min-w-[200px] max-w-lg">
                <i class="fa-solid fa-magnifying-glass text-xs text-[#95858C] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari No. Pesanan (ORD-...), nama penerima, atau nomor HP..."
                    class="w-full pl-9 pr-4 py-2 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-xs text-[#51434A] transition outline-none bg-[#FFF9FA] focus:bg-white">
            </div>

            <button type="submit" class="bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] font-semibold px-4 py-2 rounded-xl text-xs transition">
                Cari Pesanan
            </button>

            @if(request('search'))
                <a href="{{ route('admin.orders.index', ['status' => request('status', 'all')]) }}" class="text-xs font-medium text-[#95858C] hover:text-[#51434A] inline-flex items-center gap-1">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>Reset</span>
                </a>
            @endif
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-2xl border border-[#F0E2E7] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#F0E2E7] bg-[#FFF9FA]">
            <h2 class="text-sm font-bold text-[#51434A]">Daftar Transaksi Pesanan ({{ $orders->total() }})</h2>
        </div>

        @if($orders->isEmpty())
            <div class="p-12 text-center space-y-3">
                <div class="w-12 h-12 bg-[#F5E5EA] text-[#51434A] rounded-xl flex items-center justify-center mx-auto text-lg">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
                <h3 class="font-semibold text-[#51434A] text-sm">Tidak Ada Data Pesanan</h3>
                <p class="text-xs text-[#95858C]">Tidak ada pesanan buku yang sesuai dengan filter yang dipilih.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#FFF9FA] text-[#95858C] font-semibold uppercase tracking-wider border-b border-[#F0E2E7]">
                            <th class="py-3 px-5">No. Pesanan &amp; Waktu</th>
                            <th class="py-3 px-5">Penerima &amp; User</th>
                            <th class="py-3 px-5">Buku yang Dipesan</th>
                            <th class="py-3 px-5">Pembayaran</th>
                            <th class="py-3 px-5">Total Tagihan</th>
                            <th class="py-3 px-5">Status Pesanan</th>
                            <th class="py-3 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0E2E7] text-[#51434A]">
                        @foreach($orders as $order)
                            <tr class="hover:bg-[#FFF9FA]/70 transition">
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <span class="block font-semibold text-[#51434A]">{{ $order->order_number }}</span>
                                    <span class="text-[11px] text-[#95858C] block">{{ $order->created_at->format('d M Y, H:i') }}</span>
                                </td>

                                <td class="py-4 px-5">
                                    <span class="font-semibold text-[#51434A] block">{{ $order->recipient_name }}</span>
                                    <span class="text-[#95858C] text-[11px] block">{{ $order->recipient_phone }}</span>
                                    <span class="text-[#95858C] text-[10px] block truncate max-w-xs">{{ $order->city }}</span>
                                </td>

                                <td class="py-4 px-5 max-w-xs">
                                    <div class="space-y-0.5">
                                        @foreach($order->items as $item)
                                            <div class="truncate font-medium">
                                                {{ $item->book_title }} <span class="text-[#95858C] text-[11px]">({{ $item->quantity }}x)</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>

                                <td class="py-4 px-5 whitespace-nowrap">
                                    <span class="inline-block bg-[#FFF9FA] border border-[#F0E2E7] px-2.5 py-0.5 rounded-lg text-[11px] font-medium">
                                        {{ $order->payment_method }}
                                    </span>
                                    <span class="block text-[10px] text-[#95858C] mt-1">
                                        Status: <span class="{{ $order->payment_status === 'Dibayar' || $order->payment_status === 'Lunas saat Pengiriman' ? 'text-emerald-700 font-semibold' : 'text-[#51434A]' }}">{{ $order->payment_status }}</span>
                                    </span>
                                </td>

                                <td class="py-4 px-5 font-bold whitespace-nowrap">
                                    {{ $order->formatted_total }}
                                </td>

                                <td class="py-4 px-5 whitespace-nowrap">
                                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()"
                                            class="text-[11px] font-semibold px-2.5 py-1 rounded-full border outline-none cursor-pointer {{ $order->status_badge_class }}">
                                            <option value="Menunggu Konfirmasi" {{ $order->status === 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                                            <option value="Diproses" {{ $order->status === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                            <option value="Dikirim" {{ $order->status === 'Dikirim' ? 'selected' : '' }}>Dikirim (Kurir)</option>
                                            <option value="Selesai" {{ $order->status === 'Selesai' ? 'selected' : '' }}>Selesai (Lunas)</option>
                                            <option value="Dibatalkan" {{ $order->status === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                        </select>
                                    </form>
                                </td>

                                <td class="py-4 px-5 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex items-center gap-1.5 bg-[#F5E5EA] hover:bg-[#EBCBD5] text-[#51434A] font-semibold px-3 py-1.5 rounded-lg transition">
                                        <i class="fa-solid fa-file-invoice text-[11px]"></i>
                                        <span>Faktur</span>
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
