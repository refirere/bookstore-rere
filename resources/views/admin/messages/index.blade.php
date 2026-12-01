@extends('layouts.admin')

@section('title', 'Pesan Kontak dari User')
@section('page_title', 'Pesan Masuk dari Pelanggan')
@section('page_description', 'Kelola pesan, pertanyaan, dan masukan yang dikirim melalui formulir kontak')

@section('content')
<div class="space-y-6">

    <!-- Status Tabs -->
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.messages.index') }}"
            class="px-3.5 py-2 rounded-xl text-xs font-semibold transition border {{ !request('status') || request('status') === 'all' ? 'bg-[#EBCBD5] border-[#E8BFCB] text-[#51434A]' : 'bg-white border-[#F0E2E7] text-[#51434A] hover:bg-[#F5E5EA]/70' }}">
            Semua Pesan
        </a>
        <a href="{{ route('admin.messages.index', ['status' => 'unread']) }}"
            class="px-3.5 py-2 rounded-xl text-xs font-semibold transition border {{ request('status') === 'unread' ? 'bg-[#EBCBD5] border-[#E8BFCB] text-[#51434A]' : 'bg-white border-[#F0E2E7] text-[#51434A] hover:bg-[#F5E5EA]/70' }}">
            Belum Dibaca
        </a>
        <a href="{{ route('admin.messages.index', ['status' => 'replied']) }}"
            class="px-3.5 py-2 rounded-xl text-xs font-semibold transition border {{ request('status') === 'replied' ? 'bg-[#EBCBD5] border-[#E8BFCB] text-[#51434A]' : 'bg-white border-[#F0E2E7] text-[#51434A] hover:bg-[#F5E5EA]/70' }}">
            Sudah Dibalas
        </a>
    </div>

    <!-- Messages Container -->
    <div class="bg-white rounded-2xl border border-[#F0E2E7] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#F0E2E7] bg-[#FFF9FA]">
            <h2 class="text-sm font-bold text-[#51434A]">Total Pesan: {{ $messages->total() }} Pesan</h2>
        </div>

        @if($messages->isEmpty())
            <div class="p-12 text-center space-y-3">
                <div class="w-12 h-12 bg-[#F5E5EA] text-[#51434A] rounded-xl flex items-center justify-center mx-auto text-lg">
                    <i class="fa-solid fa-inbox"></i>
                </div>
                <h3 class="font-semibold text-[#51434A] text-sm">Tidak Ada Pesan Masuk</h3>
                <p class="text-xs text-[#95858C]">Kotak pesan saat ini kosong.</p>
            </div>
        @else
            <div class="divide-y divide-[#F0E2E7]">
                @foreach($messages as $msg)
                    <div class="p-6 space-y-4 hover:bg-[#FFF9FA]/60 transition">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl flex items-center justify-center text-xs shrink-0 {{ $msg->status === 'unread' ? 'bg-amber-100 text-amber-800' : 'bg-[#F5E5EA] text-[#51434A]' }}">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="font-semibold text-[#51434A] text-sm">{{ $msg->name }}</h3>
                                        @if($msg->user_id)
                                            <span class="bg-[#F5E5EA] text-[#51434A] text-[10px] font-semibold px-2 py-0.5 rounded-full">User Terdaftar</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-[#95858C]">{{ $msg->email }} &bull; {{ $msg->phone ?? 'Tanpa nomor HP' }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2.5">
                                <span class="text-xs text-[#95858C] whitespace-nowrap">{{ $msg->created_at->translatedFormat('d M Y, H:i') }}</span>
                                @if($msg->status === 'unread')
                                    <span class="bg-amber-100 text-amber-800 font-semibold px-2.5 py-0.5 rounded-full text-[10px] uppercase">Belum Dibaca</span>
                                @elseif($msg->status === 'replied')
                                    <span class="bg-emerald-100 text-emerald-800 font-semibold px-2.5 py-0.5 rounded-full text-[10px] uppercase">Sudah Dibalas</span>
                                @else
                                    <span class="bg-[#F5E5EA] text-[#51434A] font-semibold px-2.5 py-0.5 rounded-full text-[10px] uppercase">Dibaca</span>
                                @endif
                            </div>
                        </div>

                        <div class="bg-[#FFF9FA] p-4 rounded-xl border border-[#F0E2E7] space-y-1 text-xs">
                            <span class="font-semibold text-[#51434A] block text-sm">Topik: {{ $msg->subject }}</span>
                            <p class="text-[#51434A]/90 leading-relaxed whitespace-pre-line">{{ $msg->message }}</p>
                        </div>

                        @if($msg->reply)
                            <div class="bg-[#F5E5EA]/50 p-4 rounded-xl border border-[#F0E2E7] space-y-1 text-xs">
                                <span class="font-semibold text-[#51434A] flex items-center gap-1.5">
                                    <i class="fa-solid fa-reply text-[11px]"></i>
                                    <span>Balasan Admin:</span>
                                </span>
                                <p class="text-[#51434A] leading-relaxed">{{ $msg->reply }}</p>
                            </div>
                        @endif

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                @if($msg->status === 'unread')
                                    <form action="{{ route('admin.messages.read', $msg->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs font-semibold text-[#95858C] hover:text-[#51434A] inline-flex items-center gap-1.5 transition">
                                            <i class="fa-regular fa-envelope-open"></i>
                                            <span>Tandai Sudah Dibaca</span>
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <button type="button" onclick="document.getElementById('replyBox-{{ $msg->id }}').classList.toggle('hidden')"
                                class="bg-[#F5E5EA] hover:bg-[#EBCBD5] text-[#51434A] font-semibold px-4 py-2 rounded-xl text-xs transition inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-reply text-[11px]"></i>
                                <span>{{ $msg->reply ? 'Edit Balasan' : 'Balas Pesan Ini' }}</span>
                            </button>
                        </div>

                        <div id="replyBox-{{ $msg->id }}" class="hidden pt-3 border-t border-[#F0E2E7]">
                            <form action="{{ route('admin.messages.reply', $msg->id) }}" method="POST" class="space-y-3">
                                @csrf
                                <label class="block text-xs font-semibold text-[#51434A]">Balasan untuk {{ $msg->name }}:</label>
                                <textarea name="reply" rows="3" required
                                    placeholder="Tuliskan jawaban atau konfirmasi untuk user di sini..."
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-[#F0E2E7] focus:border-[#E8BFCB] text-xs text-[#51434A] outline-none bg-[#FFF9FA] focus:bg-white">{{ $msg->reply }}</textarea>
                                <div class="flex justify-end gap-2">
                                    <button type="button" onclick="document.getElementById('replyBox-{{ $msg->id }}').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-[#95858C] hover:bg-[#F5E5EA] hover:text-[#51434A] transition">
                                        Tutup
                                    </button>
                                    <button type="submit" class="bg-[#E8BFCB] hover:bg-[#DFADBD] text-[#51434A] font-semibold px-4 py-2 rounded-xl text-xs transition">
                                        Kirim Balasan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="p-5 border-t border-[#F0E2E7]">
                {{ $messages->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
