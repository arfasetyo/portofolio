@extends('layouts.admin')

@section('title', 'Detail Pesan — Control Panel')
@section('header', 'Detail Pesan Masuk')

@section('content')
    <div class="bg-white border border-cream-deep shadow-sm bg-white border border-cream-deep shadow-sm-accent rounded-2xl p-6 sm:p-8 max-w-3xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-cream-deep pb-4">
            <div>
                <h2 class="text-xl font-bold text-forest">{{ $message->nama }}</h2>
                <div class="text-xs font-mono text-sage-dark">{{ $message->email }} @if($message->telepon) &bull; {{ $message->telepon }} @endif</div>
            </div>
            <span class="px-3 py-1 rounded text-xs font-mono {{ $message->is_read ? 'bg-white/10 text-muted' : 'bg-forest/20 text-sage-dark font-bold' }}">
                {{ $message->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 text-xs font-mono">
            <div class="p-3 rounded-xl bg-paper border border-cream-deep">
                <span class="text-muted block">Kategori:</span>
                <span class="text-forest uppercase font-bold">{{ $message->kategori }}</span>
            </div>
            <div class="p-3 rounded-xl bg-paper border border-cream-deep">
                <span class="text-muted block">Bidang Terkait:</span>
                <span class="text-forest uppercase font-bold">{{ $message->layanan }}</span>
            </div>
        </div>

        <div class="p-5 rounded-xl bg-paper border border-cream-deep text-sm text-forest leading-relaxed whitespace-pre-line">
            {{ $message->pesan }}
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
            <a href="{{ route('admin.messages.index') }}" class="px-4 py-2 rounded-lg text-xs font-semibold text-forest bg-paper border border-cream-deep hover:border-white/30">
                &larr; Kembali ke Inbox
            </a>

            <div class="flex gap-2">
                <form action="{{ route('admin.messages.toggle-read', $message) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-4 py-2 rounded-lg text-xs font-mono text-sage-dark border border-sharks-teal/30 hover:bg-sharks-teal/15 cursor-pointer">
                        Tandai {{ $message->is_read ? 'Belum Dibaca' : 'Sudah Dibaca' }}
                    </button>
                </form>

                <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-lg text-xs font-mono text-rose-300 border border-rose-500/30 hover:bg-rose-950/50 cursor-pointer">
                        Hapus Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
