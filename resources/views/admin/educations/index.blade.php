@extends('layouts.admin')

@section('title', 'Kelola Pendidikan — Control Panel')
@section('header', 'Riwayat Pendidikan')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-xs sm:text-sm text-muted">Kelola riwayat akademik kampus dan sekolah.</p>
        <a href="{{ route('admin.educations.create') }}" class="px-4 py-2.5 rounded-lg text-xs sm:text-sm font-bold text-white bg-forest hover:bg-forest-hover text-white transition-all shadow-sm">
            + Tambah Pendidikan
        </a>
    </div>

    <div class="overflow-x-auto rounded-2xl bg-white border border-cream-deep shadow-sm">
        <table class="w-full text-left text-xs sm:text-sm min-w-[640px]">
            <thead class="bg-paper/80 border-b border-cream-deep text-sage-dark font-mono uppercase text-xs">
                <tr>
                    <th class="p-4">Urutan</th>
                    <th class="p-4">Jurusan / Program</th>
                    <th class="p-4">Instansi</th>
                    <th class="p-4">Periode</th>
                    <th class="p-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5 text-muted">
                @forelse ($educations as $edu)
                    <tr class="hover:bg-white/[0.03]">
                        <td class="p-4 font-mono text-forest">{{ $edu->urutan }}</td>
                        <td class="p-4 font-semibold text-forest">{{ $edu->jurusan }}</td>
                        <td class="p-4">{{ $edu->instansi }}</td>
                        <td class="p-4 font-mono text-xs text-sage-dark">{{ $edu->periode }}</td>
                        <td class="p-4 text-right space-x-2">
                            <a href="{{ route('admin.educations.edit', $edu) }}" class="inline-block px-3 py-1 rounded text-xs font-mono text-sage-dark border border-sharks-teal/30 hover:bg-sharks-teal/15">Edit</a>
                            <form action="{{ route('admin.educations.destroy', $edu) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus data pendidikan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 rounded text-xs font-mono text-rose-300 border border-rose-500/30 hover:bg-rose-950/50 cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-muted">Belum ada data pendidikan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
