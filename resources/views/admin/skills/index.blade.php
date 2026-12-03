@extends('layouts.admin')

@section('title', 'Kelola Skill — Control Panel')
@section('header', 'Skill & 4-Quarter Game Plan')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-xs sm:text-sm text-muted">Kelola keahlian basket, web development, serta metodologi kerja.</p>
        <a href="{{ route('admin.skills.create') }}" class="px-4 py-2.5 rounded-lg text-xs sm:text-sm font-bold text-white bg-forest hover:bg-forest-hover text-white transition-all shadow-sm">
            + Tambah Skill
        </a>
    </div>

    <div class="overflow-x-auto rounded-2xl bg-white border border-cream-deep shadow-sm">
        <table class="w-full text-left text-xs sm:text-sm min-w-[640px]">
            <thead class="bg-paper/80 border-b border-cream-deep text-sage-dark font-mono uppercase text-xs">
                <tr>
                    <th class="p-4">Kategori</th>
                    <th class="p-4">Judul</th>
                    <th class="p-4">Rating</th>
                    <th class="p-4">Urutan</th>
                    <th class="p-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5 text-muted">
                @forelse ($skills as $skill)
                    <tr class="hover:bg-white/[0.03]">
                        <td class="p-4 font-mono text-xs text-sage-dark uppercase">{{ $skill->kategori }}</td>
                        <td class="p-4">
                            <div class="font-semibold text-forest">{{ $skill->judul }}</div>
                            <div class="text-xs text-muted line-clamp-1">{{ $skill->detail }}</div>
                        </td>
                        <td class="p-4 font-mono text-sage-dark font-bold">{{ $skill->level }}%</td>
                        <td class="p-4 font-mono">{{ $skill->urutan }}</td>
                        <td class="p-4 text-right space-x-2">
                            <a href="{{ route('admin.skills.edit', $skill) }}" class="inline-block px-3 py-1 rounded text-xs font-mono text-sage-dark border border-sharks-teal/30 hover:bg-sharks-teal/15">Edit</a>
                            <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus skill ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 rounded text-xs font-mono text-rose-300 border border-rose-500/30 hover:bg-rose-950/50 cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-muted">Belum ada data skill.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
