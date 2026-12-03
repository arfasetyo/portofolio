<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'bimo. — Personal Portfolio')</title>
    <meta name="description" content="@yield('description', 'Portofolio resmi ' . $pribadi->nama . ' — ' . $pribadi->tagline)" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Newsreader:ital,opsz,wght@1,6..72,400;1,6..72,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper text-ink font-sans antialiased min-h-screen flex flex-col">

    {{-- Top Navigation --}}
    <header class="sticky top-0 z-50 bg-cream/95 backdrop-blur-md border-b border-cream-deep">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight text-forest hover:text-sage-dark transition-colors">
                bimo<span class="text-sage-dark">.</span>
            </a>

            <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                <a href="{{ route('home') }}"
                   class="px-3.5 py-1.5 rounded-full transition-colors {{ request()->routeIs('home') ? 'bg-forest text-cream' : 'text-forest hover:bg-sage/60' }}">
                    Home
                </a>
                <a href="{{ route('about.index') }}"
                   class="px-3.5 py-1.5 rounded-full transition-colors {{ request()->routeIs('about.*') ? 'bg-forest text-cream' : 'text-forest hover:bg-sage/60' }}">
                    About
                </a>
                <a href="{{ route('projects.index') }}"
                   class="px-3.5 py-1.5 rounded-full transition-colors {{ request()->routeIs('projects.*') ? 'bg-forest text-cream' : 'text-forest hover:bg-sage/60' }}">
                    Projects
                </a>
                <a href="{{ route('contact.create') }}"
                   class="px-3.5 py-1.5 rounded-full transition-colors {{ request()->routeIs('contact.*') ? 'bg-forest text-cream' : 'text-forest hover:bg-sage/60' }}">
                    Contact
                </a>
                <a href="{{ route('admin.login') }}"
                   class="ml-2 px-3 py-1.5 rounded-full text-xs font-mono text-sage-dark border border-sage-mid hover:bg-sage transition-colors">
                    Control Panel
                </a>
            </nav>

            <button id="mobile-menu-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false"
                    class="md:hidden inline-flex items-center justify-center p-2 rounded-lg border border-forest/20 text-forest hover:bg-sage/60 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        {{-- Mobile Nav --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-cream-deep bg-cream px-4 py-3 space-y-1 text-sm font-medium">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('home') ? 'bg-forest text-cream' : 'text-forest' }}">Home</a>
            <a href="{{ route('about.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('about.*') ? 'bg-forest text-cream' : 'text-forest' }}">About</a>
            <a href="{{ route('projects.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('projects.*') ? 'bg-forest text-cream' : 'text-forest' }}">Projects</a>
            <a href="{{ route('contact.create') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('contact.*') ? 'bg-forest text-cream' : 'text-forest' }}">Contact</a>
            <a href="{{ route('admin.login') }}" class="block px-3 py-2 rounded-lg font-mono text-xs text-sage-dark">Control Panel &rarr;</a>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-forest text-cream py-8 mt-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <p class="font-bold">{{ $pribadi->footer_text ?? 'bimo. — personal portfolio' }}</p>
            <div class="flex items-center gap-4 text-sage-mid">
                @if ($pribadi->instagram_url)
                    <a href="{{ $pribadi->instagram_url }}" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">Instagram</a>
                @endif
                @if ($pribadi->github_url)
                    <a href="{{ $pribadi->github_url }}" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">GitHub</a>
                @endif
                <span>{{ $pribadi->copyright_text ?? '© 2026 Bimo. Made while learning.' }}</span>
            </div>
        </div>
    </footer>

</body>
</html>
