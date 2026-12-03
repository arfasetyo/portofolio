@extends('layouts.app')

@section('title', 'Projects | Bimo — ' . $pribadi->nama)

@section('content')
    {{-- PAGE HERO --}}
    <section class="bg-cream py-14 sm:py-20 border-b border-cream-deep">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <p class="text-[11px] font-mono font-bold uppercase tracking-[0.2em] text-sage-dark">
                A FEW THINGS I'VE EXPLORED
            </p>
            <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight text-forest">
                Projects &amp; <em class="font-serif italic font-normal text-sage-dark">Archive.</em>
            </h1>
            <p class="text-base sm:text-lg text-muted max-w-2xl leading-relaxed">
                Kumpulan proyek latihan, tugas kuliah, serta eksplorasi pengembangan website yang terhubung langsung dengan basis data Laravel.
            </p>
        </div>
    </section>

    {{-- PROJECT CARDS --}}
    <section class="py-16 bg-paper">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($portofolio as $project)
                    <article class="editorial-card rounded-xl p-6 flex flex-col space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-mono font-bold text-sage-dark">
                                {{ $project->nomor }} / {{ strtoupper($project->kategori) }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-mono font-semibold {{ $project->isActiveStatus() ? 'bg-sage text-forest' : 'bg-cream text-muted' }}">
                                {{ $project->status }}
                            </span>
                        </div>

                        @if ($project->gambar)
                            <div class="h-48 rounded-lg overflow-hidden bg-sage/40 border border-cream-deep">
                                <img src="{{ asset($project->gambar) }}" alt="{{ $project->nama }}" class="w-full h-full object-cover" />
                            </div>
                        @endif

                        <div>
                            <h2 class="text-2xl font-bold text-forest">{{ $project->nama }}</h2>
                            @if ($project->meta || $project->peran)
                                <p class="text-xs font-mono text-sage-dark mt-1">
                                    {{ $project->meta }} @if ($project->peran) &bull; {{ $project->peran }} @endif
                                </p>
                            @endif
                        </div>

                        <p class="text-sm text-muted leading-relaxed">{{ $project->deskripsi }}</p>

                        @if (!empty($project->fitur_kunci))
                            <ul class="space-y-1.5 text-xs text-ink list-disc list-inside bg-cream/60 p-4 rounded-lg border border-cream-deep">
                                @foreach ($project->fitur_kunci as $fitur)
                                    <li>{{ $fitur }}</li>
                                @endforeach
                            </ul>
                        @endif

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 mt-auto border-t border-cream-deep">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($project->teknologi ?? [] as $tech)
                                    <span class="px-2.5 py-0.5 bg-cream text-sage-dark text-[10px] font-mono font-bold uppercase rounded">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>
                            @if ($project->link_url)
                                <a href="{{ $project->link_url }}" target="_blank" rel="noopener noreferrer"
                                   class="text-xs font-semibold text-forest hover:text-sage-dark">
                                    {{ $project->link_text ?: 'Lihat' }} &nearr;
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- SPECIFICATION TABLE --}}
            <div class="space-y-4 pt-6">
                <div>
                    <p class="text-[11px] font-mono font-bold uppercase tracking-[0.2em] text-sage-dark mb-1">SUMMARY</p>
                    <h2 class="text-2xl font-extrabold text-forest">Matriks Spesifikasi Proyek</h2>
                </div>

                <div class="overflow-x-auto rounded-xl border border-cream-deep bg-white shadow-sm">
                    <table class="w-full text-left text-xs sm:text-sm min-w-[640px]">
                        <thead class="bg-cream text-forest font-mono uppercase text-[11px]">
                            <tr>
                                <th class="px-4 py-3">No</th>
                                <th class="px-4 py-3">Nama Proyek</th>
                                <th class="px-4 py-3">Kategori</th>
                                <th class="px-4 py-3">Teknologi</th>
                                <th class="px-4 py-3">Tahun</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-cream-deep">
                            @foreach ($portofolio as $project)
                                <tr class="hover:bg-paper">
                                    <td class="px-4 py-3 font-mono text-sage-dark font-bold">{{ $project->nomor }}</td>
                                    <td class="px-4 py-3 font-semibold text-forest">{{ $project->nama }}</td>
                                    <td class="px-4 py-3 text-muted">{{ $project->kategori }}</td>
                                    <td class="px-4 py-3 text-muted">{{ implode(', ', $project->teknologi ?? []) }}</td>
                                    <td class="px-4 py-3 font-mono text-muted">{{ $project->tahun }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-mono {{ $project->isActiveStatus() ? 'bg-sage text-forest' : 'bg-cream text-muted' }}">
                                            {{ $project->status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
