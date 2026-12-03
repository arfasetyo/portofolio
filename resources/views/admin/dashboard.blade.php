@extends('layouts.admin')

@section('title', 'Dashboard — Control Panel')
@section('header', 'Portfolio Overview')

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-cream-deep rounded-xl p-5 space-y-1">
            <div class="text-xs font-mono text-muted uppercase">Total Proyek</div>
            <div class="text-3xl font-extrabold text-forest">{{ $stats['projects'] }}</div>
            <div class="text-xs text-sage-dark font-mono">{{ $stats['featured_projects'] }} Unggulan</div>
        </div>
        <div class="bg-white border border-cream-deep rounded-xl p-5 space-y-1">
            <div class="text-xs font-mono text-muted uppercase">Skills</div>
            <div class="text-3xl font-extrabold text-forest">{{ $stats['skills'] }}</div>
            <div class="text-xs text-sage-dark font-mono">Skills in Progress</div>
        </div>
        <div class="bg-white border border-cream-deep rounded-xl p-5 space-y-1">
            <div class="text-xs font-mono text-muted uppercase">Pendidikan &amp; Pengalaman</div>
            <div class="text-3xl font-extrabold text-forest">{{ $stats['educations'] + $stats['experiences'] }}</div>
            <div class="text-xs text-muted font-mono">{{ $stats['experiences'] }} Exp &bull; {{ $stats['educations'] }} Edu</div>
        </div>
        <div class="bg-white border border-cream-deep rounded-xl p-5 space-y-1">
            <div class="text-xs font-mono text-muted uppercase">Pesan Masuk</div>
            <div class="text-3xl font-extrabold text-forest">{{ $stats['messages'] }}</div>
            <div class="text-xs text-sage-dark font-mono">{{ $stats['unread_messages'] }} Belum Dibaca</div>
        </div>
    </div>

    <div class="bg-white border border-cream-deep rounded-xl p-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-forest">Aksi Cepat</h2>
            <p class="text-xs text-muted">Kelola data portofolio {{ $profile->nama }}.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.profile.edit') }}" class="px-4 py-2 rounded-lg text-xs font-bold bg-cream border border-cream-deep text-forest hover:bg-sage">Edit Profil</a>
            <a href="{{ route('admin.projects.create') }}" class="px-4 py-2 rounded-lg text-xs font-bold bg-forest text-white hover:bg-forest-hover">+ Tambah Proyek</a>
            <a href="{{ route('admin.skills.create') }}" class="px-4 py-2 rounded-lg text-xs font-bold bg-cream border border-cream-deep text-forest hover:bg-sage">+ Tambah Skill</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white border border-cream-deep rounded-xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-forest">Pesan Kontak Terbaru</h2>
                <a href="{{ route('admin.messages.index') }}" class="text-xs font-mono text-sage-dark hover:underline">Lihat Semua &rarr;</a>
            </div>
            <div class="space-y-3">
                @forelse ($recentMessages as $msg)
                    <a href="{{ route('admin.messages.show', $msg) }}" class="block p-3.5 rounded-lg bg-paper border border-cream-deep hover:border-sage-dark transition-colors">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-semibold text-sm text-forest">{{ $msg->nama }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono {{ $msg->is_read ? 'bg-cream text-muted' : 'bg-sage text-forest font-bold' }}">
                                {{ $msg->is_read ? 'Dibaca' : 'Baru' }}
                            </span>
                        </div>
                        <div class="text-xs font-mono text-sage-dark mt-0.5">{{ strtoupper($msg->kategori) }} &bull; {{ $msg->email }}</div>
                        <p class="text-xs text-muted mt-1 line-clamp-1">{{ $msg->pesan }}</p>
                    </a>
                @empty
                    <p class="text-xs text-muted">Belum ada pesan masuk.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white border border-cream-deep rounded-xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-forest">Daftar Proyek</h2>
                <a href="{{ route('admin.projects.index') }}" class="text-xs font-mono text-sage-dark hover:underline">Kelola &rarr;</a>
            </div>
            <div class="space-y-3">
                @foreach ($projects as $prj)
                    <div class="p-3.5 rounded-lg bg-paper border border-cream-deep flex items-center justify-between gap-3">
                        <div>
                            <div class="font-semibold text-sm text-forest">{{ $prj->nama }}</div>
                            <div class="text-xs font-mono text-muted">{{ $prj->kategori }} &bull; {{ $prj->status }}</div>
                        </div>
                        <a href="{{ route('admin.projects.edit', $prj) }}" class="px-3 py-1 rounded text-xs font-mono text-forest border border-sage-mid hover:bg-sage">
                            Edit
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
