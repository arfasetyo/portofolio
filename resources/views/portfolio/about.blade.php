@extends('layouts.app')

@section('title', 'About | Bimo — ' . $pribadi->nama)

@section('content')
    {{-- PAGE HERO --}}
    <section class="bg-cream py-14 sm:py-20 border-b border-cream-deep">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <p class="text-[11px] font-mono font-bold uppercase tracking-[0.2em] text-sage-dark">
                A LITTLE INTRODUCTION
            </p>
            <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight text-forest">
                More about <em class="font-serif italic font-normal text-sage-dark">me.</em>
            </h1>
            <p class="text-base sm:text-lg text-muted max-w-2xl leading-relaxed">
                Saya masih dalam proses belajar, dan setiap hal kecil yang saya pelajari menjadi langkah untuk berkembang.
            </p>
        </div>
    </section>

    {{-- WHO I AM --}}
    <section class="py-16 sm:py-20 bg-paper">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 items-start">
                <div class="md:col-span-5">
                    <div class="p-3 bg-sage rounded-sm max-w-sm shadow-sm">
                        <img src="{{ asset($pribadi->avatar ?: 'img/bimo.jpeg') }}" alt="Foto {{ $pribadi->nama }}"
                             class="w-full max-h-[420px] object-cover block" />
                    </div>
                </div>

                <div class="md:col-span-7 space-y-5">
                    <p class="text-[11px] font-mono font-bold uppercase tracking-[0.2em] text-sage-dark">WHO I AM</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-forest">
                        Halo, nama saya {{ $pribadi->nama }}.
                    </h2>

                    <div class="space-y-4 text-sm sm:text-base text-muted leading-relaxed">
                        @foreach ($pribadi->bio_lengkap ?? [$pribadi->bio_ringkas] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div class="pt-4 divide-y divide-cream-deep border-y border-cream-deep">
                        <div class="py-4">
                            <span class="block text-[10px] font-mono font-bold tracking-[0.15em] text-sage-dark uppercase mb-1">
                                CURRENT FOCUS
                            </span>
                            <strong class="text-forest text-sm sm:text-base">{{ $pribadi->fokus_utama }}</strong>
                        </div>
                        <div class="py-4">
                            <span class="block text-[10px] font-mono font-bold tracking-[0.15em] text-sage-dark uppercase mb-1">
                                MY APPROACH
                            </span>
                            <strong class="text-forest text-sm sm:text-base">{{ $pribadi->pendekatan }}</strong>
                        </div>
                        <div class="py-4 grid grid-cols-2 gap-4">
                            <div>
                                <span class="block text-[10px] font-mono font-bold tracking-[0.15em] text-sage-dark uppercase mb-1">
                                    DOMISILI
                                </span>
                                <strong class="text-forest text-sm">{{ $pribadi->domisili }}</strong>
                            </div>
                            <div>
                                <span class="block text-[10px] font-mono font-bold tracking-[0.15em] text-sage-dark uppercase mb-1">
                                    NIM
                                </span>
                                <strong class="text-forest text-sm font-mono">{{ $pribadi->nim }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SKILLS SECTION --}}
    <section class="py-16 sm:py-20 bg-cream border-y border-cream-deep">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div>
                <p class="text-[11px] font-mono font-bold uppercase tracking-[0.2em] text-sage-dark mb-2">
                    WHAT I'M LEARNING
                </p>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-forest">
                    Skills in progress<span class="text-sage-dark">.</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($spesialisasi as $skill)
                    <article class="bg-paper border border-cream-deep rounded-xl p-6 space-y-3">
                        <span class="inline-block text-xs font-mono font-bold text-sage-dark">{{ $skill->nomor }}</span>
                        <h3 class="text-lg font-bold text-forest">{{ $skill->judul }}</h3>
                        <p class="text-xs text-muted leading-relaxed">{{ $skill->detail }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- EDUCATION & EXPERIENCE --}}
    <section class="py-16 sm:py-20 bg-paper">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-10">
            <div class="space-y-6">
                <div>
                    <p class="text-[11px] font-mono font-bold uppercase tracking-[0.2em] text-sage-dark mb-1">ACADEMIC</p>
                    <h2 class="text-2xl font-extrabold text-forest">Pendidikan</h2>
                </div>
                <div class="space-y-4">
                    @foreach ($pendidikan as $edu)
                        <div class="p-5 rounded-xl bg-white border border-cream-deep space-y-1.5">
                            <span class="text-xs font-mono text-sage-dark font-semibold">{{ $edu->periode }}</span>
                            <h3 class="text-base font-bold text-forest">{{ $edu->jurusan }}</h3>
                            <div class="text-xs font-semibold text-ink">{{ $edu->instansi }}</div>
                            @if ($edu->deskripsi)
                                <p class="text-xs text-muted leading-relaxed pt-1">{{ $edu->deskripsi }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="space-y-6">
                <div>
                    <p class="text-[11px] font-mono font-bold uppercase tracking-[0.2em] text-sage-dark mb-1">JOURNEY</p>
                    <h2 class="text-2xl font-extrabold text-forest">Pengalaman &amp; Aktivitas</h2>
                </div>
                <div class="space-y-4">
                    @foreach ($pengalaman as $exp)
                        <div class="p-5 rounded-xl bg-white border border-cream-deep space-y-1.5">
                            <span class="text-xs font-mono text-sage-dark font-semibold">{{ $exp->periode }}</span>
                            <h3 class="text-base font-bold text-forest">{{ $exp->posisi }}</h3>
                            <div class="text-xs font-semibold text-ink">{{ $exp->instansi }}</div>
                            @if ($exp->deskripsi)
                                <p class="text-xs text-muted leading-relaxed pt-1">{{ $exp->deskripsi }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
