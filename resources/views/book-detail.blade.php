@extends('layouts.app')

@section('title', $book->title . ' - BookStoreLyn')

@section('content')
<div class="space-y-8">

    <!-- Breadcrumb -->
    <nav class="flex flex-wrap items-center gap-2 text-xs text-[#95858C]">
        <a href="{{ route('landing') }}" class="hover:text-[#51434A] transition inline-flex items-center gap-1.5">
            <i class="fa-solid fa-house text-[11px]"></i>
            <span>Katalog Buku</span>
        </a>
        <i class="fa-solid fa-angle-right text-[10px]"></i>
        <a href="{{ route('landing', ['category' => $book->category->slug ?? '']) }}" class="hover:text-[#51434A] transition">
            {{ $book->category->name ?? 'Kategori' }}
        </a>
        <i class="fa-solid fa-angle-right text-[10px]"></i>
        <span class="text-[#51434A] font-semibold truncate max-w-xs sm:max-w-md">{{ $book->title }}</span>
    </nav>

    <!-- Main Detail Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left: Book Cover Card (4 cols) -->
        <div class="lg:col-span-4 space-y-4">
            <div class="bg-white rounded-2xl p-5 border border-[#F0E2E7] space-y-4">
                <div class="relative w-full rounded-xl overflow-hidden border border-[#F0E2E7] bg-[#FFF9FA] aspect-[3/4]">
                    <img src="{{ $book->image_url }}" alt="{{ $book->title }}" class="w-full h-full object-cover">

                    @if($book->is_featured)
                        <div class="absolute top-3 right-3">
                            <span class="bg-[#F5E5EA] text-[#51434A] border border-[#F0E2E7] text-[11px] font-semibold px-2.5 py-1 rounded-full inline-flex items-center gap-1">
                                <i class="fa-solid fa-star text-[10px]"></i> Pilihan
                            </span>
                        </div>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-2.5 text-xs">
                    <div class="bg-[#FFF9FA] p-3 rounded-xl border border-[#F0E2E7] flex items-center gap-2.5">
                        <i class="fa-solid fa-shield-halved text-[#51434A]"></i>
                        <div>
                            <span class="block font-semibold text-[#51434A] text-[11px]">100% Original</span>
                            <span class="block text-[10px] text-[#95858C]">Penerbit Resmi</span>
                        </div>
                    </div>
                    <div class="bg-[#FFF9FA] p-3 rounded-xl border border-[#F0E2E7] flex items-center gap-2.5">
                        <i class="fa-solid fa-truck-fast text-[#51434A]"></i>
                        <div>
                            <span class="block font-semibold text-[#51434A] text-[11px]">Kirim Aman</span>
                            <span class="block text-[10px] text-[#95858C]">Bubble Wrap</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Center/Right: Info, Purchase Box & Synopsis (8 cols) -->
        <div class="lg:col-span-8 space-y-6">
            <!-- Header & Purchase Card -->
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-[#F0E2E7] space-y-6">
                <div class="space-y-3 pb-5 border-b border-[#F0E2E7]">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-medium text-[#51434A] bg-[#F5E5EA] px-3 py-1 rounded-full">
                            {{ $book->category->name ?? 'Kategori' }}
                        </span>

                        @if($book->stock > 0)
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                <span>Stok Tersedia: {{ $book->stock }} eks</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-rose-700 bg-rose-50 border border-rose-200 px-3 py-1 rounded-full">
                                <i class="fa-solid fa-circle-xmark"></i>
                                <span>Stok Buku Habis</span>
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-bold text-[#51434A] leading-tight">
                        {{ $book->title }}
                    </h1>

                    <p class="text-sm text-[#95858C]">
                        Penulis: <span class="font-semibold text-[#51434A]">{{ $book->author }}</span>
                    </p>

                    <div class="pt-1">
                        <span class="text-2xl font-bold text-[#51434A]">{{ $book->formatted_price }}</span>
                    </div>
                </div>

                <!-- Purchase Controls -->
                @if($book->stock > 0)
                    @auth
                        @if(Auth::user()->isAdmin())
                            <div class="bg-[#FFF9FA] border border-[#F0E2E7] rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <span class="text-xs text-[#51434A] font-medium">Anda masuk sebagai Administrator Toko.</span>
                                <a href="{{ route('admin.books.edit', $book->id) }}" class="inline-flex items-center justify-center gap-2 bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] text-xs font-semibold px-4 py-2.5 rounded-xl transition">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    <span>Edit Data Buku</span>
                                </a>
                            </div>
                        @else
                            <form action="{{ route('cart.add', $book->id) }}" method="POST" class="space-y-4">
                                @csrf
                                <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                                    <div class="space-y-1">
                                        <label for="quantity" class="block text-xs font-medium text-[#95858C]">Jumlah Pesanan</label>
                                        <div class="inline-flex items-center border border-[#F0E2E7] rounded-xl p-1 bg-[#FFF9FA]">
                                            <button type="button" onclick="decrementQty()" class="w-8 h-8 rounded-lg bg-white hover:bg-[#F5E5EA] text-[#51434A] flex items-center justify-center transition">
                                                <i class="fa-solid fa-minus text-xs"></i>
                                            </button>
                                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $book->stock }}"
                                                class="w-12 text-center bg-transparent text-sm font-semibold text-[#51434A] outline-none">
                                            <button type="button" onclick="incrementQty({{ $book->stock }})" class="w-8 h-8 rounded-lg bg-white hover:bg-[#F5E5EA] text-[#51434A] flex items-center justify-center transition">
                                                <i class="fa-solid fa-plus text-xs"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-3 sm:self-end">
                                        <button type="submit" name="action" value="add_cart" class="w-full py-3 px-4 rounded-xl font-semibold text-xs bg-[#F5E5EA] hover:bg-[#EBCBD5] text-[#51434A] transition flex items-center justify-center gap-2">
                                            <i class="fa-solid fa-cart-plus"></i>
                                            <span>Tambah ke Keranjang</span>
                                        </button>

                                        <button type="submit" name="action" value="buy_now" class="w-full py-3 px-4 rounded-xl font-semibold text-xs bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] transition flex items-center justify-center gap-2">
                                            <i class="fa-solid fa-bag-shopping"></i>
                                            <span>Beli Langsung Sekarang</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        @endif
                    @else
                        <div class="bg-[#FFF9FA] p-4 rounded-xl border border-[#F0E2E7] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <p class="text-xs text-[#51434A]">
                                Masuk ke akun Anda untuk menambahkan buku ke keranjang atau memesan langsung.
                            </p>
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] font-semibold px-5 py-2.5 rounded-xl text-xs transition shrink-0">
                                <i class="fa-solid fa-right-to-bracket"></i>
                                <span>Masuk Sekarang</span>
                            </a>
                        </div>
                    @endauth
                @else
                    <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-xl p-4 text-xs font-medium">
                        Stok buku sedang habis saat ini. Silakan periksa kembali nanti atau hubungi admin.
                    </div>
                @endif

                <!-- Specifications Grid -->
                <div class="pt-4 border-t border-[#F0E2E7] space-y-3">
                    <h2 class="text-xs font-semibold text-[#51434A] uppercase tracking-wider">Spesifikasi Buku</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                        <div class="p-3 rounded-xl bg-[#FFF9FA] border border-[#F0E2E7]">
                            <span class="block text-[#95858C] text-[11px]">Penerbit</span>
                            <span class="font-semibold text-[#51434A] mt-0.5 block truncate">{{ $book->publisher ?? 'Penerbit Mitra' }}</span>
                        </div>
                        <div class="p-3 rounded-xl bg-[#FFF9FA] border border-[#F0E2E7]">
                            <span class="block text-[#95858C] text-[11px]">ISBN</span>
                            <span class="font-semibold text-[#51434A] mt-0.5 block font-mono truncate">{{ $book->isbn ?? '-' }}</span>
                        </div>
                        <div class="p-3 rounded-xl bg-[#FFF9FA] border border-[#F0E2E7]">
                            <span class="block text-[#95858C] text-[11px]">Bahasa</span>
                            <span class="font-semibold text-[#51434A] mt-0.5 block">Bahasa Indonesia</span>
                        </div>
                        <div class="p-3 rounded-xl bg-[#FFF9FA] border border-[#F0E2E7]">
                            <span class="block text-[#95858C] text-[11px]">Pembayaran</span>
                            <span class="font-semibold text-[#51434A] mt-0.5 block">BCA, Mandiri, QRIS</span>
                        </div>
                    </div>
                </div>

                <!-- Synopsis -->
                <div class="pt-4 border-t border-[#F0E2E7] space-y-2.5">
                    <h2 class="text-xs font-semibold text-[#51434A] uppercase tracking-wider">Sinopsis &amp; Deskripsi</h2>
                    <div class="text-sm text-[#51434A] leading-relaxed whitespace-pre-line">
                        {{ $book->description ?? 'Belum ada sinopsis lengkap untuk judul buku ini.' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Books -->
    @if(isset($relatedBooks) && $relatedBooks->isNotEmpty())
        <section class="bg-white rounded-2xl p-6 border border-[#F0E2E7] space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-[#F0E2E7]">
                <div>
                    <h2 class="text-base font-bold text-[#51434A]">Buku Terkait</h2>
                    <p class="text-xs text-[#95858C]">Pilihan bacaan lain dalam kategori serupa</p>
                </div>
                <a href="{{ route('landing', ['category' => $book->category->slug ?? '']) }}" class="text-xs font-semibold text-[#51434A] hover:underline inline-flex items-center gap-1">
                    <span>Lihat Semua</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($relatedBooks as $rBook)
                    <div class="bg-[#FFF9FA] rounded-xl border border-[#F0E2E7] overflow-hidden hover:border-[#E8BFCB] transition flex flex-col justify-between group">
                        <div>
                            <div class="aspect-[4/5] overflow-hidden bg-white border-b border-[#F0E2E7]">
                                <a href="{{ route('books.detail', $rBook->id) }}" class="block w-full h-full">
                                    <img src="{{ $rBook->image_url }}" alt="{{ $rBook->title }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-300">
                                </a>
                            </div>
                            <div class="p-3.5 space-y-1">
                                <h3 class="font-semibold text-[#51434A] text-sm line-clamp-1">
                                    <a href="{{ route('books.detail', $rBook->id) }}" class="hover:underline">{{ $rBook->title }}</a>
                                </h3>
                                <p class="text-xs text-[#95858C] truncate">{{ $rBook->author }}</p>
                                <p class="font-bold text-sm text-[#51434A] pt-1">{{ $rBook->formatted_price }}</p>
                            </div>
                        </div>
                        <div class="p-3.5 pt-0">
                            <a href="{{ route('books.detail', $rBook->id) }}" class="block text-center w-full py-2 bg-white hover:bg-[#F5E5EA] text-[#51434A] text-xs font-semibold rounded-xl transition border border-[#F0E2E7]">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

</div>

<script>
    function decrementQty() {
        const input = document.getElementById('quantity');
        let val = parseInt(input.value) || 1;
        if (val > 1) {
            input.value = val - 1;
        }
    }

    function incrementQty(max) {
        const input = document.getElementById('quantity');
        let val = parseInt(input.value) || 1;
        if (val < max) {
            input.value = val + 1;
        }
    }
</script>
@endsection
