@extends('layouts.app')

@section('title', 'BookStoreLyn - Toko Buku Online')

@section('content')
<div class="space-y-8">

    <!-- Clean Editorial Hero Card -->
    <section class="bg-white rounded-2xl border border-[#F0E2E7] p-6 sm:p-8 shadow-[0_1px_4px_rgba(81,67,74,0.04)]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <!-- Left: Copy & Search -->
            <div class="lg:col-span-7 space-y-5">
                <div class="inline-flex items-center gap-2 bg-[#F5E5EA] text-[#51434A] px-3 py-1 rounded-full text-xs font-medium">
                    <i class="fa-solid fa-book-bookmark text-[11px]"></i>
                    <span>Koleksi Buku 100% Original</span>
                </div>

                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[#51434A] tracking-tight leading-snug">
                    Temukan Bacaan Terbaik untuk Setiap Momen
                </h1>

                <p class="text-sm text-[#95858C] leading-relaxed max-w-xl">
                    Jelajahi pilihan buku fiksi, pengembangan diri, sains, hingga bisnis dengan proses pemesanan yang ringkas dan pembayaran online yang aman.
                </p>

                <!-- Search Form -->
                <form action="{{ route('landing') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 pt-1">
                    <div class="relative flex-1 flex items-center">
                        <i class="fa-solid fa-magnifying-glass text-xs text-[#95858C] absolute left-3.5 pointer-events-none"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari judul buku, penulis, atau penerbit..."
                            class="w-full pl-9 pr-9 py-2.5 text-sm text-[#51434A] placeholder-[#95858C] bg-[#FFF9FA] border border-[#F0E2E7] rounded-xl focus:outline-none focus:border-[#E8BFCB] focus:bg-white transition">
                        @if(request('search'))
                            <a href="{{ route('landing', request()->except(['search', 'page'])) }}" class="absolute right-3 text-[#95858C] hover:text-[#51434A]" title="Hapus pencarian">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </a>
                        @endif
                    </div>

                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif

                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] text-sm font-semibold transition inline-flex items-center justify-center gap-2 shrink-0">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        <span>Cari Buku</span>
                    </button>
                </form>

                <!-- Key Service Strips -->
                <div class="pt-1 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-[#95858C]">
                    <span class="inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-check text-[#51434A]"></i> Penerbit Resmi
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-credit-card text-[#51434A]"></i> Transfer &amp; QRIS
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-box text-[#51434A]"></i> Pengemasan Aman
                    </span>
                </div>
            </div>

            <!-- Right: Featured Book Spotlight -->
            <div class="lg:col-span-5">
                @php
                    $featuredBook = $books->firstWhere('is_featured', true) ?? $books->first();
                @endphp
                @if($featuredBook)
                    <div class="bg-[#FFF9FA] rounded-2xl border border-[#F0E2E7] p-5 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 bg-[#F5E5EA] text-[#51434A] text-[11px] font-semibold px-2.5 py-1 rounded-full">
                                <i class="fa-solid fa-star text-[10px]"></i> Buku Pilihan
                            </span>
                            <span class="text-xs text-[#95858C] truncate">{{ $featuredBook->category->name ?? 'Pilihan Editor' }}</span>
                        </div>

                        <div class="flex items-start gap-4">
                            <a href="{{ route('books.detail', $featuredBook->id) }}" class="w-24 h-32 rounded-xl overflow-hidden bg-white border border-[#F0E2E7] shrink-0 block">
                                <img src="{{ $featuredBook->image_url }}" alt="{{ $featuredBook->title }}" class="w-full h-full object-cover">
                            </a>
                            <div class="min-w-0 flex-1 space-y-1.5">
                                <h2 class="font-semibold text-[#51434A] text-base leading-snug line-clamp-2">
                                    <a href="{{ route('books.detail', $featuredBook->id) }}" class="hover:underline">{{ $featuredBook->title }}</a>
                                </h2>
                                <p class="text-xs text-[#95858C] truncate">{{ $featuredBook->author }}</p>
                                <p class="text-base font-bold text-[#51434A] pt-1">{{ $featuredBook->formatted_price }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 pt-1">
                            <a href="{{ route('books.detail', $featuredBook->id) }}" class="flex-1 text-center bg-white hover:bg-[#F5E5EA] text-[#51434A] border border-[#F0E2E7] font-semibold py-2 px-3 rounded-xl text-xs transition">
                                Lihat Detail
                            </a>
                            @auth
                                @if(!Auth::user()->isAdmin() && $featuredBook->stock > 0)
                                    <form action="{{ route('cart.add', $featuredBook->id) }}" method="POST" class="shrink-0">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="py-2 px-3.5 rounded-xl bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] text-xs font-semibold transition inline-flex items-center gap-1.5" title="Tambah ke Keranjang">
                                            <i class="fa-solid fa-cart-plus text-xs"></i>
                                            <span>Keranjang</span>
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Catalog Filter Bar & Sorting -->
    <section class="space-y-5">
        <div class="bg-white rounded-2xl border border-[#F0E2E7] p-4 sm:p-5 space-y-4">
            <!-- Category Pills -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('landing', array_merge(request()->except(['category', 'page']))) }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-medium transition border {{ !request('category') ? 'bg-[#EBCBD5] border-[#E8BFCB] text-[#51434A] font-semibold' : 'bg-[#FFF9FA] border-[#F0E2E7] text-[#51434A] hover:bg-[#F5E5EA]' }}">
                    <span>Semua Kategori</span>
                    <span class="text-[11px] text-[#95858C]">({{ $categories->sum('books_count') }})</span>
                </a>

                @foreach($categories as $cat)
                    <a href="{{ route('landing', array_merge(request()->except(['page']), ['category' => $cat->slug])) }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-medium transition border {{ request('category') === $cat->slug ? 'bg-[#EBCBD5] border-[#E8BFCB] text-[#51434A] font-semibold' : 'bg-[#FFF9FA] border-[#F0E2E7] text-[#51434A] hover:bg-[#F5E5EA]' }}">
                        <span>{{ $cat->name }}</span>
                        <span class="text-[11px] text-[#95858C]">({{ $cat->books_count }})</span>
                    </a>
                @endforeach
            </div>

            <!-- Count & Sort Controls -->
            <div class="pt-3 border-t border-[#F0E2E7] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="text-xs text-[#95858C]">
                    Menampilkan <strong class="text-[#51434A] font-semibold">{{ $books->total() }}</strong> judul buku
                    @if(request('category'))
                        pada kategori <strong class="text-[#51434A] font-semibold">"{{ $categories->firstWhere('slug', request('category'))->name ?? request('category') }}"</strong>
                    @endif
                    @if(request('search'))
                        dengan kata kunci <strong class="text-[#51434A] font-semibold">"{{ request('search') }}"</strong>
                    @endif
                </div>

                <div class="flex items-center gap-3 self-end sm:self-auto">
                    <form action="{{ route('landing') }}" method="GET" class="flex items-center gap-2">
                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <label for="sort" class="text-xs font-medium text-[#95858C] whitespace-nowrap">Urutkan:</label>
                        <select name="sort" id="sort" onchange="this.form.submit()" class="bg-[#FFF9FA] border border-[#F0E2E7] text-[#51434A] text-xs font-medium rounded-xl px-3 py-1.5 outline-none focus:border-[#E8BFCB]">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                            <option value="title_asc" {{ request('sort') == 'title_asc' ? 'selected' : '' }}>Judul (A-Z)</option>
                        </select>
                    </form>

                    @if(request('search') || request('category') || request('sort'))
                        <a href="{{ route('landing') }}" class="text-xs font-medium text-[#95858C] hover:text-[#51434A] flex items-center gap-1" title="Reset filter">
                            <i class="fa-solid fa-rotate-left"></i>
                            <span>Reset</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Books Grid -->
        @if($books->isEmpty())
            <div class="bg-white rounded-2xl p-12 text-center border border-[#F0E2E7] space-y-4">
                <div class="w-14 h-14 bg-[#F5E5EA] text-[#51434A] rounded-2xl flex items-center justify-center mx-auto text-xl">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <div class="space-y-1">
                    <h3 class="text-base font-semibold text-[#51434A]">Tidak Ada Buku yang Ditemukan</h3>
                    <p class="text-xs text-[#95858C] max-w-md mx-auto">
                        Coba gunakan kata kunci lain atau pilih kategori berbeda untuk melihat koleksi buku yang tersedia.
                    </p>
                </div>
                <div class="pt-1">
                    <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] text-xs font-semibold px-4 py-2.5 rounded-xl transition">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Lihat Semua Katalog</span>
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @foreach($books as $book)
                    <div class="bg-white rounded-2xl border border-[#F0E2E7] overflow-hidden hover:border-[#E8BFCB] transition flex flex-col justify-between group shadow-[0_1px_3px_rgba(81,67,74,0.03)]">
                        <div>
                            <!-- Cover Image -->
                            <div class="relative aspect-[4/5] overflow-hidden bg-[#FFF9FA] border-b border-[#F0E2E7]">
                                <a href="{{ route('books.detail', $book->id) }}" class="block w-full h-full">
                                    <img src="{{ $book->image_url }}" alt="{{ $book->title }}"
                                        class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-300">
                                </a>

                                <!-- Stock Badge -->
                                <div class="absolute top-2.5 left-2.5">
                                    @if($book->stock > 0)
                                        <span class="bg-white/95 text-[#51434A] border border-[#F0E2E7] text-[11px] font-medium px-2.5 py-0.5 rounded-full">
                                            Stok {{ $book->stock }}
                                        </span>
                                    @else
                                        <span class="bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-medium px-2.5 py-0.5 rounded-full">
                                            Habis
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Card Content -->
                            <div class="p-4 space-y-1.5">
                                <span class="inline-block text-[11px] font-medium text-[#95858C]">
                                    {{ $book->category->name ?? 'Umum' }}
                                </span>

                                <h3 class="font-semibold text-[#51434A] text-sm leading-snug line-clamp-2">
                                    <a href="{{ route('books.detail', $book->id) }}" class="hover:underline">{{ $book->title }}</a>
                                </h3>

                                <p class="text-xs text-[#95858C] line-clamp-1">
                                    {{ $book->author }}
                                </p>

                                <div class="pt-1">
                                    <span class="text-base font-bold text-[#51434A]">{{ $book->formatted_price }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Actions -->
                        <div class="p-4 pt-0">
                            @if($book->stock > 0)
                                @auth
                                    @if(Auth::user()->isAdmin())
                                        <a href="{{ route('admin.books.edit', $book->id) }}" class="w-full flex items-center justify-center gap-1.5 bg-[#F5E5EA] hover:bg-[#EBCBD5] text-[#51434A] text-xs font-semibold py-2.5 rounded-xl transition">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                            <span>Edit Buku</span>
                                        </a>
                                    @else
                                        <div class="grid grid-cols-2 gap-2">
                                            <form action="{{ route('cart.add', $book->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="w-full flex items-center justify-center gap-1.5 bg-[#FFF9FA] hover:bg-[#F5E5EA] text-[#51434A] border border-[#F0E2E7] text-xs font-semibold py-2 rounded-xl transition" title="Tambah ke Keranjang">
                                                    <i class="fa-solid fa-cart-plus text-[11px]"></i>
                                                    <span>Keranjang</span>
                                                </button>
                                            </form>

                                            <form action="{{ route('cart.add', $book->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="quantity" value="1">
                                                <input type="hidden" name="action" value="buy_now">
                                                <button type="submit" class="w-full flex items-center justify-center gap-1.5 bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] text-xs font-semibold py-2 rounded-xl transition">
                                                    <i class="fa-solid fa-bag-shopping text-[11px]"></i>
                                                    <span>Beli</span>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="w-full flex items-center justify-center gap-1.5 bg-[#F5E5EA] hover:bg-[#EBCBD5] text-[#51434A] text-xs font-semibold py-2.5 rounded-xl transition">
                                        <i class="fa-solid fa-cart-shopping text-[11px]"></i>
                                        <span>Masuk untuk Membeli</span>
                                    </a>
                                @endauth
                            @else
                                <button disabled class="w-full bg-slate-100 text-[#95858C] text-xs font-medium py-2.5 rounded-xl cursor-not-allowed">
                                    Stok Buku Habis
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pt-4">
                {{ $books->links() }}
            </div>
        @endif
    </section>

    <!-- Value Strip -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-2">
        <div class="bg-white p-4 rounded-2xl border border-[#F0E2E7] flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-[#F5E5EA] text-[#51434A] flex items-center justify-center text-sm shrink-0">
                <i class="fa-solid fa-certificate"></i>
            </div>
            <div>
                <h4 class="font-semibold text-[#51434A] text-xs">100% Original</h4>
                <p class="text-[11px] text-[#95858C]">Langsung dari penerbit resmi</p>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#F0E2E7] flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-[#F5E5EA] text-[#51434A] flex items-center justify-center text-sm shrink-0">
                <i class="fa-solid fa-credit-card"></i>
            </div>
            <div>
                <h4 class="font-semibold text-[#51434A] text-xs">Transfer &amp; QRIS</h4>
                <p class="text-[11px] text-[#95858C]">Pembayaran online praktis</p>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#F0E2E7] flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-[#F5E5EA] text-[#51434A] flex items-center justify-center text-sm shrink-0">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <div>
                <h4 class="font-semibold text-[#51434A] text-xs">Packing Aman</h4>
                <p class="text-[11px] text-[#95858C]">Bubble wrap pelindung ekstra</p>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#F0E2E7] flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-[#F5E5EA] text-[#51434A] flex items-center justify-center text-sm shrink-0">
                <i class="fa-solid fa-headset"></i>
            </div>
            <div>
                <h4 class="font-semibold text-[#51434A] text-xs">Layanan Ramah</h4>
                <p class="text-[11px] text-[#95858C]">Bantuan admin responsif</p>
            </div>
        </div>
    </section>

</div>
@endsection
