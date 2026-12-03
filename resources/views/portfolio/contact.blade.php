@extends('layouts.app')

@section('title', 'Contact | Bimo — ' . $pribadi->nama)

@section('content')
    {{-- CONTACT HERO --}}
    <section class="bg-cream py-14 sm:py-20 border-b border-cream-deep">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <p class="text-[11px] font-mono font-bold uppercase tracking-[0.2em] text-sage-dark">
                LET'S CONNECT
            </p>
            <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight text-forest">
                Say <em class="font-serif italic font-normal text-sage-dark">hello.</em>
            </h1>
            <p class="text-base sm:text-lg text-muted max-w-2xl leading-relaxed">
                Punya pertanyaan atau ingin menyapa? Kamu bisa menghubungi saya melalui formulir di bawah ini atau Instagram. Pesan akan langsung tersimpan ke database.
            </p>
        </div>
    </section>

    {{-- CONTACT CONTENT --}}
    <section class="py-16 sm:py-20 bg-paper">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                {{-- Left Info --}}
                <div class="md:col-span-5 space-y-6">
                    <div class="space-y-3">
                        <p class="text-[11px] font-mono font-bold uppercase tracking-[0.2em] text-sage-dark">GET IN TOUCH</p>
                        <h2 class="text-3xl font-extrabold text-forest">
                            Keep in touch<span class="text-sage-dark">.</span>
                        </h2>
                        <p class="text-sm text-muted leading-relaxed">
                            Saya masih terus belajar dan terbuka untuk bertukar informasi seputar dunia website, pemrograman, maupun kolaborasi proyek kuliah.
                        </p>
                    </div>

                    <div class="pt-4 border-t border-cream-deep space-y-4">
                        @if ($pribadi->instagram_url)
                            <div>
                                <span class="block text-[10px] font-mono font-bold tracking-[0.15em] text-sage-dark uppercase mb-1">
                                    INSTAGRAM
                                </span>
                                <a href="{{ $pribadi->instagram_url }}" target="_blank" rel="noopener noreferrer"
                                   class="text-sm font-bold text-forest hover:text-sage-dark transition-colors">
                                    @arfabimoo_ &nearr;
                                </a>
                            </div>
                        @endif

                        <div>
                            <span class="block text-[10px] font-mono font-bold tracking-[0.15em] text-sage-dark uppercase mb-1">
                                EMAIL
                            </span>
                            <a href="mailto:{{ $pribadi->email }}" class="text-sm font-bold text-forest hover:text-sage-dark transition-colors">
                                {{ $pribadi->email }}
                            </a>
                        </div>

                        @if ($pribadi->github_url)
                            <div>
                                <span class="block text-[10px] font-mono font-bold tracking-[0.15em] text-sage-dark uppercase mb-1">
                                    GITHUB
                                </span>
                                <a href="{{ $pribadi->github_url }}" target="_blank" rel="noopener noreferrer"
                                   class="text-sm font-bold text-forest hover:text-sage-dark transition-colors">
                                    {{ $pribadi->github_url }} &nearr;
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Right Form --}}
                <div class="md:col-span-7">
                    <div class="bg-white border border-cream-deep rounded-xl p-6 sm:p-8 shadow-sm space-y-5">
                        @if (session('contact_success'))
                            <div class="p-4 rounded-lg bg-sage/60 border border-sage-dark/30 text-forest text-sm font-medium">
                                &#10003; {{ session('contact_success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                                <div class="font-bold">Mohon periksa kembali isian formulir:</div>
                                <ul class="list-disc list-inside pl-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="hidden" name="source" value="contact" />

                            <div>
                                <label for="nama" class="block text-xs font-bold text-forest mb-1.5">Nama</label>
                                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required maxlength="150"
                                       placeholder="Nama kamu"
                                       class="w-full px-3.5 py-2.5 bg-paper border border-cream-deep rounded text-sm text-ink focus:outline-none focus:border-sage-dark" />
                            </div>

                            <div>
                                <label for="email" class="block text-xs font-bold text-forest mb-1.5">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="150"
                                       placeholder="nama@email.com"
                                       class="w-full px-3.5 py-2.5 bg-paper border border-cream-deep rounded text-sm text-ink focus:outline-none focus:border-sage-dark" />
                            </div>

                            <div>
                                <label for="kategori" class="block text-xs font-bold text-forest mb-1.5">Topik</label>
                                <select id="kategori" name="kategori"
                                        class="w-full px-3.5 py-2.5 bg-paper border border-cream-deep rounded text-sm text-ink focus:outline-none focus:border-sage-dark">
                                    <option value="diskusi" @selected(old('kategori') === 'diskusi')>Diskusi &amp; Belajar</option>
                                    <option value="proyek" @selected(old('kategori') === 'proyek')>Kolaborasi Proyek</option>
                                    <option value="karir" @selected(old('kategori') === 'karir')>Peluang Magang / Karir</option>
                                </select>
                            </div>

                            <div>
                                <label for="pesan" class="block text-xs font-bold text-forest mb-1.5">Pesan</label>
                                <textarea id="pesan" name="pesan" rows="5" required maxlength="5000"
                                          placeholder="Tulis pesan di sini..."
                                          class="w-full px-3.5 py-2.5 bg-paper border border-cream-deep rounded text-sm text-ink focus:outline-none focus:border-sage-dark">{{ old('pesan') }}</textarea>
                            </div>

                            <button type="submit"
                                    class="w-full py-3 px-6 rounded bg-forest text-white text-sm font-semibold hover:bg-forest-hover transition-colors cursor-pointer">
                                Kirim pesan &nearr;
                            </button>
                        </form>

                        <p class="text-[11px] text-muted">
                            Formulir ini terhubung langsung ke tabel <code class="font-mono text-forest">tbl_kontak</code> di database Laravel.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
