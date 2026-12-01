@extends('layouts.admin')

@section('title', 'List User Terdaftar')
@section('page_title', 'List User yang Sudah Terdaftar')
@section('page_description', 'Kelola dan pantau seluruh pengguna terdaftar pada aplikasi toko buku')

@section('content')
<div class="space-y-6">

    <!-- Search & Filter Controls -->
    <div class="bg-white rounded-2xl p-5 border border-[#F0E2E7] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-wrap items-center gap-3 flex-1">
            <div class="relative flex-1 min-w-[200px] max-w-md">
                <i class="fa-solid fa-magnifying-glass text-xs text-[#95858C] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama, email, atau nomor HP user..."
                    class="w-full pl-9 pr-4 py-2 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-xs text-[#51434A] transition outline-none bg-[#FFF9FA] focus:bg-white">
            </div>

            <select name="role" onchange="this.form.submit()" class="bg-[#FFF9FA] border border-[#F0E2E7] text-[#51434A] text-xs font-medium rounded-xl px-3.5 py-2 outline-none focus:border-[#E8BFCB]">
                <option value="">Semua Peran (Role)</option>
                <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>User (Pelanggan)</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin (Pengelola)</option>
            </select>

            <button type="submit" class="bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] font-semibold px-4 py-2 rounded-xl text-xs transition">
                Filter
            </button>

            @if(request('search') || request('role'))
                <a href="{{ route('admin.users.index') }}" class="text-xs font-medium text-[#95858C] hover:text-[#51434A] inline-flex items-center gap-1">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>Reset</span>
                </a>
            @endif
        </form>

        <div class="text-xs text-[#95858C] shrink-0">
            Total Terdaftar: <strong class="text-[#51434A] font-semibold">{{ $users->total() }} User</strong>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border border-[#F0E2E7] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#F0E2E7] bg-[#FFF9FA]">
            <h2 class="text-sm font-bold text-[#51434A]">Daftar Pengguna Aplikasi</h2>
        </div>

        @if($users->isEmpty())
            <div class="p-12 text-center space-y-3">
                <div class="w-12 h-12 bg-[#F5E5EA] text-[#51434A] rounded-xl flex items-center justify-center mx-auto text-lg">
                    <i class="fa-solid fa-users-slash"></i>
                </div>
                <h3 class="font-semibold text-[#51434A] text-sm">Tidak Ada Data User</h3>
                <p class="text-xs text-[#95858C]">Tidak ditemukan user yang cocok dengan kriteria pencarian Anda.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#FFF9FA] text-[#95858C] font-semibold uppercase tracking-wider border-b border-[#F0E2E7]">
                            <th class="py-3 px-5">Informasi User</th>
                            <th class="py-3 px-5">Peran</th>
                            <th class="py-3 px-5">Kontak / Telepon</th>
                            <th class="py-3 px-5">Alamat Domisili</th>
                            <th class="py-3 px-5 text-center">Total Pesanan</th>
                            <th class="py-3 px-5 text-right">Terdaftar Pada</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0E2E7] text-[#51434A]">
                        @foreach($users as $u)
                            <tr class="hover:bg-[#FFF9FA]/70 transition">
                                <td class="py-3.5 px-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl flex items-center justify-center font-bold text-xs shrink-0 bg-[#F5E5EA] text-[#51434A]">
                                            {{ strtoupper(substr($u->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <span class="font-semibold text-[#51434A] block">{{ $u->name }}</span>
                                            <span class="text-[#95858C] text-[11px] block">{{ $u->email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-5 whitespace-nowrap">
                                    @if($u->isAdmin())
                                        <span class="inline-flex items-center gap-1 bg-[#EBCBD5] text-[#51434A] font-semibold px-2.5 py-0.5 rounded-full text-[10px] uppercase">
                                            <i class="fa-solid fa-shield-halved text-[9px]"></i> Admin
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 bg-[#F5E5EA] text-[#51434A] font-semibold px-2.5 py-0.5 rounded-full text-[10px] uppercase">
                                            <i class="fa-solid fa-user text-[9px]"></i> User
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 whitespace-nowrap">
                                    <span class="font-medium">{{ $u->phone ?? '-' }}</span>
                                </td>
                                <td class="py-3.5 px-5 max-w-xs text-[#95858C]">
                                    <span class="truncate block" title="{{ $u->address }}">
                                        {{ $u->address ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                    <span class="inline-block bg-[#FFF9FA] border border-[#F0E2E7] text-[#51434A] font-semibold px-2.5 py-0.5 rounded-full text-[11px]">
                                        {{ $u->orders_count }} pesanan
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap text-[#95858C]">
                                    {{ $u->created_at->translatedFormat('d M Y, H:i') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-5 border-t border-[#F0E2E7]">
                {{ $users->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
