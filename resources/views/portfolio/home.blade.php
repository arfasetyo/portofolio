@extends('layouts.app')

@section('title', 'Bimo | Portfolio — ' . $pribadi->nama)

@section('content')
    {{-- 1. HERO SECTION --}}
    <section class="bg-cream py-16 sm:py-24 border-b border-cream-deep">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <p class="text-[11px] font-mono font-bold uppercase tracking-[0.2em] text-sage-dark">
                        HELLO, NICE TO MEET YOU
                    </p>

                    <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight text-forest leading-[1.08]">
                        Learning,<br />
                        Creating, <em class="font-serif italic font-normal text-sage-dark">Growing.</em>
                    </h1>

                    <p class="text-base sm:text-lg text-muted max-w-xl leading-relaxed">
                        {{ $pribadi->bio_ringkas }}
                    </p>

                    <div class="flex flex-wrap gap-2">
                        @foreach ($pribadi->badges ?? [] as $badge)
                            <span class="px-3 py-1 rounded-full bg-sage text-forest text-xs font-mono font-medium">
                                {{ $badge }}
                            </span>
                        @endforeach
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <a href="#projects"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded bg-forest text-white text-sm font-semibold hover:bg-forest-hover transition-colors">
                            <span>Lihat karya saya</span>
                            <span aria-hidden="true">&nearr;</span>
                        </a>
                        <a href="{{ route('about.index') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded border border-forest/30 text-forest text-sm font-semibold hover:bg-sage/60 transition-colors">
                            <span>Tentang saya</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 flex justify-center">
                    <div class="inline-block p-3.5 bg-sage rounded-sm shadow-md rotate-2 hover:rotate-0 transition-transform duration-300">
                        <img
                            src="{{ asset($pribadi->avatar ?: 'img/bimo.jpeg') }}"
                            alt="Foto {{ $pribadi->nama }}"
                            class="w-72 h-80 sm:w-80 sm:h-96 object-cover object-center block"
                        />
                        <div class="pt-3 text-center text-[10px] font-mono font-bold tracking-[0.15em] text-forest uppercase">
                            {{ $pribadi->status_kerja ?: 'STUDENT · BEGINNER DEVELOPER' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. INTRO STRIP --}}
    <section class="bg-forest text-cream py-5">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs sm:text-sm">
            <p class="font-medium">Curious mind. Beginner developer.</p>
            <p class="text-sage-mid font-mono">Always learning something new <span class="text-white">&#10035;</span></p>
        </div>
    </section>

    {{-- 3. PROJECTS SECTION --}}
    <section id="projects" class="py-16 sm:py-24 bg-paper">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <p class="text-[11px] font-mono font-bold uppercase tracking-[0.2em] text-sage-dark mb-2">
                        A FEW THINGS I'VE EXPLORED
                    </p>
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-forest">
                        Projects<span class="text-sage-dark">.</span>
                    </h2>
                </div>
                <a href="{{ route('projects.index') }}" class="text-sm font-semibold text-forest hover:text-sage-dark transition-colors">
                    Lihat semua proyek &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($featured as $project)
                    <article class="editorial-card rounded-xl p-6 flex flex-col">
                        <div class="text-[11px] font-mono font-bold tracking-[0.15em] text-sage-dark mb-4">
                            {{ $project->nomor }} / {{ strtoupper($project->kategori) }}
                        </div>

                        <div class="h-40 rounded-lg overflow-hidden bg-sage/50 mb-5 border border-cream-deep">
                            @if ($project->gambar)
                                <img src="{{ asset($project->gambar) }}" alt="{{ $project->nama }}" class="w-full h-full object-cover" />
                            @else
                                <div class="w-full h-full flex items-center justify-center font-mono text-2xl font-bold text-forest">
                                    {{ $project->singkatan }}
                                </div>
                            @endif
                        </div>

                        <h3 class="text-xl font-bold text-forest mb-2">{{ $project->nama }}</h3>
                        <p class="text-sm text-muted leading-relaxed mb-5 flex-1">
                            {{ $project->deskripsi }}
                        </p>

                        <div class="flex flex-wrap gap-1.5 pt-3 border-t border-cream-deep">
                            @foreach ($project->teknologi ?? [] as $tech)
                                <span class="px-2.5 py-0.5 bg-cream text-sage-dark text-[10px] font-mono font-bold uppercase tracking-wider rounded">
                                    {{ $tech }}
                                </span>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. SKILLS & APPROACH PREVIEW --}}
    <section class="py-16 sm:py-20 bg-cream border-y border-cream-deep">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <p class="text-[11px] font-mono font-bold uppercase tracking-[0.2em] text-sage-dark mb-2">
                        WHAT I'M LEARNING
                    </p>
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-forest">
                        Skills in progress<span class="text-sage-dark">.</span>
                    </h2>
                </div>
                <a href="{{ route('about.index') }}" class="text-sm font-semibold text-forest hover:text-sage-dark transition-colors">
                    Selengkapnya tentang saya &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($spesialisasi as $skill)
                    <article class="bg-paper border border-cream-deep rounded-xl p-6 space-y-3">
                        <span class="inline-block text-xs font-mono font-bold text-sage-dark">{{ $skill->nomor }}</span>
                        <h3 class="text-lg font-bold text-forest">{{ $skill->judul }}</h3>
                        <p class="text-xs text-muted leading-relaxed">{{ $skill->detail }}</p>
                        <div class="pt-2">
                            <div class="h-1.5 w-full bg-sage rounded-full overflow-hidden">
                                <div class="h-full bg-forest rounded-full" style="width: {{ $skill->level }}%"></div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. QUICK CONTACT CTA --}}
    <section class="py-16 sm:py-20 bg-paper">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
            <p class="text-[11px] font-mono font-bold uppercase tracking-[0.2em] text-sage-dark">
                LET'S CONNECT
            </p>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-forest">
                Say <em class="font-serif italic font-normal text-sage-dark">hello.</em>
            </h2>
            <p class="text-sm sm:text-base text-muted max-w-xl mx-auto">
                Punya pertanyaan, saran belajar, atau ingin berdiskusi seputar pengembangan website? Silakan kirim pesan melalui formulir kontak.
            </p>
            <div class="pt-2">
                <a href="{{ route('contact.create') }}"
                   class="inline-flex items-center gap-2 px-7 py-3 rounded bg-forest text-white text-sm font-semibold hover:bg-forest-hover transition-colors">
                    <span>Hubungi Saya</span>
                    <span aria-hidden="true">&nearr;</span>
                </a>
            </div>
        </div>
    </section>
@endsection
