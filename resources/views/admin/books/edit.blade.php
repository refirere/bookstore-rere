@extends('layouts.admin')

@section('title', 'Edit Buku: ' . $book->title)
@section('page_title', 'Perbarui Data Buku')
@section('page_description', 'Ubah informasi judul, pengarang, harga, stok, atau cover buku')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    <div>
        <a href="{{ route('admin.books.index') }}" class="text-xs font-semibold text-[#95858C] hover:text-[#51434A] transition inline-flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar Buku</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-[#F0E2E7]">
        <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
                <div class="md:col-span-4">
                    <label for="category_id" class="block text-xs font-semibold text-[#51434A] mb-1.5">
                        Kategori Buku <span class="text-rose-500">*</span>
                    </label>
                    <select name="category_id" id="category_id" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-sm text-[#51434A] transition outline-none bg-[#FFF9FA] focus:bg-white">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-8">
                    <label for="title" class="block text-xs font-semibold text-[#51434A] mb-1.5">
                        Judul Buku <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-sm text-[#51434A] transition outline-none font-medium bg-[#FFF9FA] focus:bg-white">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label for="author" class="block text-xs font-semibold text-[#51434A] mb-1.5">
                        Nama Penulis <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="author" id="author" value="{{ old('author', $book->author) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-sm text-[#51434A] transition outline-none bg-[#FFF9FA] focus:bg-white">
                </div>

                <div>
                    <label for="publisher" class="block text-xs font-semibold text-[#51434A] mb-1.5">Penerbit</label>
                    <input type="text" name="publisher" id="publisher" value="{{ old('publisher', $book->publisher) }}"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-sm text-[#51434A] transition outline-none bg-[#FFF9FA] focus:bg-white">
                </div>

                <div>
                    <label for="isbn" class="block text-xs font-semibold text-[#51434A] mb-1.5">Nomor ISBN</label>
                    <input type="text" name="isbn" id="isbn" value="{{ old('isbn', $book->isbn) }}"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-sm text-[#51434A] transition outline-none bg-[#FFF9FA] focus:bg-white">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="price" class="block text-xs font-semibold text-[#51434A] mb-1.5">
                        Harga Buku (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center font-semibold text-[#95858C] text-xs">Rp</span>
                        <input type="number" name="price" id="price" value="{{ old('price', $book->price) }}" min="0" required
                            class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-sm text-[#51434A] transition outline-none font-semibold bg-[#FFF9FA] focus:bg-white">
                    </div>
                </div>

                <div>
                    <label for="stock" class="block text-xs font-semibold text-[#51434A] mb-1.5">
                        Jumlah Stok Buku <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $book->stock) }}" min="0" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-sm text-[#51434A] transition outline-none font-semibold bg-[#FFF9FA] focus:bg-white">
                </div>
            </div>

            <div class="p-5 rounded-2xl bg-[#FFF9FA] border border-[#F0E2E7] space-y-4">
                <div class="flex items-start gap-4">
                    <div class="w-16 h-22 rounded-xl overflow-hidden bg-white shrink-0 border border-[#F0E2E7]">
                        <img src="{{ $book->image_url }}" alt="Preview" class="w-full h-full object-cover">
                    </div>
                    <div class="space-y-1">
                        <span class="block text-xs font-semibold text-[#51434A]">Ganti Sampul Buku (Opsional)</span>
                        <p class="text-[11px] text-[#95858C]">Biarkan kosong jika tidak ingin mengubah gambar sampul saat ini.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#51434A] mb-1.5">Unggah File Baru</label>
                        <input type="file" name="image_file" accept="image/*"
                            class="w-full text-xs text-[#95858C] file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#E8BFCB] file:text-[#51434A] hover:file:bg-[#DFADBD] file:cursor-pointer border border-[#F0E2E7] rounded-xl bg-white p-1">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#51434A] mb-1.5">Atau Perbarui Tautan URL Gambar</label>
                        <input type="url" name="image_url" value="{{ old('image_url', str_starts_with($book->image ?? '', 'http') ? $book->image : '') }}"
                            placeholder="https://..."
                            class="w-full px-3.5 py-2 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-xs text-[#51434A] transition outline-none bg-white">
                    </div>
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-[#51434A] mb-1.5">Sinopsis &amp; Deskripsi Buku</label>
                <textarea name="description" id="description" rows="5"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-sm text-[#51434A] transition outline-none bg-[#FFF9FA] focus:bg-white">{{ old('description', $book->description) }}</textarea>
            </div>

            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $book->is_featured) ? 'checked' : '' }}
                    class="w-4 h-4 rounded border-[#F0E2E7] accent-[#51434A]">
                <label for="is_featured" class="text-xs font-medium text-[#51434A] cursor-pointer">
                    Jadikan Buku Unggulan (Featured / Pilihan Editor)
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#F0E2E7]">
                <a href="{{ route('admin.books.index') }}" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-[#95858C] hover:bg-[#F5E5EA] hover:text-[#51434A] transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-semibold bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] transition inline-flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Perubahan Buku</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
