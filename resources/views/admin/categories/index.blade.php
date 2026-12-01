@extends('layouts.admin')

@section('title', 'Kelola Kategori Buku')
@section('page_title', 'Kategori Buku')
@section('page_description', 'Tambah, edit, dan kelola kategori untuk pengelompokan buku')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    <!-- Add Category Form (4 cols) -->
    <div class="lg:col-span-4 bg-white rounded-2xl p-6 border border-[#F0E2E7] space-y-5">
        <div class="pb-3 border-b border-[#F0E2E7]">
            <h2 class="text-base font-bold text-[#51434A]">Tambah Kategori Baru</h2>
            <p class="text-xs text-[#95858C] mt-0.5">Buat kategori baru untuk katalog buku</p>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-semibold text-[#51434A] mb-1.5">Nama Kategori</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                    placeholder="Contoh: Novel Remaja, Teknologi AI"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-sm text-[#51434A] transition outline-none bg-[#FFF9FA] focus:bg-white">
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-[#51434A] mb-1.5">Deskripsi Singkat (Opsional)</label>
                <textarea name="description" id="description" rows="3"
                    placeholder="Penjelasan singkat mengenai kategori buku ini..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-sm text-[#51434A] transition outline-none bg-[#FFF9FA] focus:bg-white">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="w-full py-2.5 px-4 bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] font-semibold rounded-xl text-xs transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-check"></i>
                <span>Simpan Kategori Baru</span>
            </button>
        </form>
    </div>

    <!-- Categories Table (8 cols) -->
    <div class="lg:col-span-8 bg-white rounded-2xl border border-[#F0E2E7] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#F0E2E7] bg-[#FFF9FA]">
            <h2 class="text-base font-bold text-[#51434A]">Daftar Kategori Buku ({{ $categories->total() }})</h2>
            <p class="text-xs text-[#95858C]">Semua kategori buku yang aktif di katalog BookStoreLyn</p>
        </div>

        @if($categories->isEmpty())
            <div class="p-12 text-center text-xs text-[#95858C]">
                Belum ada kategori buku yang dibuat.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#FFF9FA] text-[#95858C] font-semibold uppercase tracking-wider border-b border-[#F0E2E7]">
                            <th class="py-3 px-5">Nama Kategori</th>
                            <th class="py-3 px-5">Slug URL</th>
                            <th class="py-3 px-5">Deskripsi</th>
                            <th class="py-3 px-5 text-center">Jumlah Buku</th>
                            <th class="py-3 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0E2E7] text-[#51434A]">
                        @foreach($categories as $category)
                            <tr class="hover:bg-[#FFF9FA]/70 transition">
                                <td class="py-3.5 px-5 font-semibold whitespace-nowrap">
                                    {{ $category->name }}
                                </td>
                                <td class="py-3.5 px-5 text-[#95858C] font-mono text-[11px]">
                                    {{ $category->slug }}
                                </td>
                                <td class="py-3.5 px-5 text-[#95858C] max-w-xs">
                                    {{ Str::limit($category->description ?? '-', 50) }}
                                </td>
                                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                    <span class="inline-block bg-[#F5E5EA] text-[#51434A] font-semibold px-2.5 py-0.5 rounded-full text-[11px]">
                                        {{ $category->books_count }} buku
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-1.5">
                                    <button type="button"
                                        onclick="openEditCategoryModal({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ addslashes($category->description ?? '') }}')"
                                        class="inline-flex items-center gap-1 bg-[#F5E5EA] hover:bg-[#EBCBD5] text-[#51434A] font-semibold px-3 py-1.5 rounded-lg text-xs transition">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>Edit</span>
                                    </button>

                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori \'{{ $category->name }}\'?')">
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
                {{ $categories->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Modal Edit Kategori -->
<div id="editCategoryModal" class="fixed inset-0 bg-[#51434A]/40 backdrop-blur-[1px] z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-5 border border-[#F0E2E7] shadow-lg">
        <div class="flex items-center justify-between pb-3 border-b border-[#F0E2E7]">
            <h3 class="text-base font-bold text-[#51434A]">Edit Kategori Buku</h3>
            <button type="button" onclick="closeEditCategoryModal()" class="text-[#95858C] hover:text-[#51434A] p-1">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <form id="editCategoryForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="edit_name" class="block text-xs font-semibold text-[#51434A] mb-1.5">Nama Kategori</label>
                <input type="text" name="name" id="edit_name" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-sm text-[#51434A] transition outline-none bg-[#FFF9FA] focus:bg-white">
            </div>

            <div>
                <label for="edit_description" class="block text-xs font-semibold text-[#51434A] mb-1.5">Deskripsi Singkat</label>
                <textarea name="description" id="edit_description" rows="3"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-sm text-[#51434A] transition outline-none bg-[#FFF9FA] focus:bg-white"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeEditCategoryModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-[#95858C] hover:bg-[#F5E5EA] hover:text-[#51434A] transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] transition">
                    Perbarui Kategori
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditCategoryModal(id, name, description) {
        document.getElementById('editCategoryForm').action = '/admin/categories/' + id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_description').value = description;
        document.getElementById('editCategoryModal').classList.remove('hidden');
    }

    function closeEditCategoryModal() {
        document.getElementById('editCategoryModal').classList.add('hidden');
    }
</script>
@endsection
