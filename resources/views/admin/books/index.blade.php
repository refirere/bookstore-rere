@extends('layouts.admin')

@section('title', 'Kelola Data Buku')
@section('page_title', 'Katalog Data Buku')
@section('page_description', 'Kelola seluruh inventaris buku, harga, stok, dan kategori')

@section('content')
<div class="space-y-6">

    <!-- Search, Filter & Add -->
    <div class="bg-white rounded-2xl p-5 border border-[#F0E2E7] flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <form action="{{ route('admin.books.index') }}" method="GET" class="flex flex-wrap items-center gap-3 flex-1">
            <div class="relative flex-1 min-w-[200px] max-w-md">
                <i class="fa-solid fa-magnifying-glass text-xs text-[#95858C] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari judul, pengarang, penerbit..."
                    class="w-full pl-9 pr-4 py-2 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-xs text-[#51434A] transition outline-none bg-[#FFF9FA] focus:bg-white">
            </div>

            <select name="category_id" onchange="this.form.submit()" class="bg-[#FFF9FA] border border-[#F0E2E7] text-[#51434A] text-xs font-medium rounded-xl px-3.5 py-2 outline-none focus:border-[#E8BFCB]">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="bg-[#F5E5EA] hover:bg-[#EBCBD5] text-[#51434A] font-semibold px-4 py-2 rounded-xl text-xs transition">
                Cari
            </button>

            @if(request('search') || request('category_id'))
                <a href="{{ route('admin.books.index') }}" class="text-xs font-medium text-[#95858C] hover:text-[#51434A] inline-flex items-center gap-1">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>Reset</span>
                </a>
            @endif
        </form>

        <div class="shrink-0">
            <a href="{{ route('admin.books.create') }}" class="w-full lg:w-auto inline-flex items-center justify-center gap-2 bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] font-semibold px-4 py-2.5 rounded-xl text-xs transition">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Buku Baru</span>
            </a>
        </div>
    </div>

    <!-- Books Table -->
    <div class="bg-white rounded-2xl border border-[#F0E2E7] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#F0E2E7] bg-[#FFF9FA]">
            <h2 class="text-sm font-bold text-[#51434A]">Total Koleksi: {{ $books->total() }} Judul Buku</h2>
        </div>

        @if($books->isEmpty())
            <div class="p-12 text-center space-y-4">
                <div class="w-12 h-12 bg-[#F5E5EA] text-[#51434A] rounded-xl flex items-center justify-center mx-auto text-lg">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <div class="space-y-1">
                    <h3 class="font-semibold text-[#51434A] text-sm">Tidak Ada Data Buku</h3>
                    <p class="text-xs text-[#95858C] max-w-sm mx-auto">
                        Katalog masih kosong atau tidak ada buku yang cocok dengan filter pencarian.
                    </p>
                </div>
                <a href="{{ route('admin.books.create') }}" class="inline-flex items-center gap-2 bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] text-xs font-semibold px-4 py-2.5 rounded-xl transition">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Buku Pertama</span>
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#FFF9FA] text-[#95858C] font-semibold uppercase tracking-wider border-b border-[#F0E2E7]">
                            <th class="py-3 px-5">Buku</th>
                            <th class="py-3 px-5">Kategori</th>
                            <th class="py-3 px-5">Penulis &amp; Penerbit</th>
                            <th class="py-3 px-5">Harga</th>
                            <th class="py-3 px-5 text-center">Stok</th>
                            <th class="py-3 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0E2E7] text-[#51434A]">
                        @foreach($books as $book)
                            <tr class="hover:bg-[#FFF9FA]/70 transition">
                                <td class="py-3.5 px-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-11 h-15 rounded-lg overflow-hidden bg-[#FFF9FA] shrink-0 border border-[#F0E2E7]">
                                            <img src="{{ $book->image_url }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                                        </div>
                                        <div class="min-w-0 max-w-xs space-y-0.5">
                                            <h4 class="font-semibold text-[#51434A] text-sm truncate">{{ $book->title }}</h4>
                                            <span class="text-[11px] text-[#95858C] font-mono block">ISBN: {{ $book->isbn ?? '-' }}</span>
                                            @if($book->is_featured)
                                                <span class="inline-block bg-[#F5E5EA] text-[#51434A] text-[10px] font-semibold px-2 py-0.5 rounded-full">
                                                    Unggulan
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-5 whitespace-nowrap">
                                    <span class="inline-block bg-[#FFF9FA] border border-[#F0E2E7] text-[#51434A] font-medium px-2.5 py-0.5 rounded-full text-[11px]">
                                        {{ $book->category->name ?? 'Tanpa Kategori' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5">
                                    <span class="font-medium text-[#51434A] block">{{ $book->author }}</span>
                                    <span class="text-[11px] text-[#95858C] block">{{ $book->publisher ?? '-' }}</span>
                                </td>
                                <td class="py-3.5 px-5 font-bold whitespace-nowrap">
                                    {{ $book->formatted_price }}
                                </td>
                                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                    @if($book->stock > 5)
                                        <span class="bg-[#F5E5EA] text-[#51434A] font-semibold px-2.5 py-0.5 rounded-full text-[11px]">
                                            {{ $book->stock }} eks
                                        </span>
                                    @elseif($book->stock > 0)
                                        <span class="bg-amber-50 text-amber-800 border border-amber-200 font-semibold px-2.5 py-0.5 rounded-full text-[11px]">
                                            Sisa {{ $book->stock }}
                                        </span>
                                    @else
                                        <span class="bg-rose-50 text-rose-700 border border-rose-200 font-semibold px-2.5 py-0.5 rounded-full text-[11px]">
                                            Habis
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-1.5">
                                    <a href="{{ route('admin.books.edit', $book->id) }}" class="inline-flex items-center gap-1 bg-[#F5E5EA] hover:bg-[#EBCBD5] text-[#51434A] font-semibold px-3 py-1.5 rounded-lg text-xs transition">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>Edit</span>
                                    </a>

                                    <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku \'{{ $book->title }}\'?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1 bg-white hover:bg-rose-50 border border-rose-200 text-rose-700 font-semibold px-3 py-1.5 rounded-lg text-xs transition">
                                            <i class="fa-regular fa-trash-can"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-5 border-t border-[#F0E2E7]">
                {{ $books->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
