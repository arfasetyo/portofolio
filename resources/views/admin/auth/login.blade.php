<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Control Panel — Bimo Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-ink font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md space-y-6">
        <div class="text-center space-y-2">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-forest text-cream font-extrabold text-2xl shadow-sm">
                b.
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-forest">
                Control Panel
            </h1>
            <p class="text-xs font-mono text-sage-dark uppercase tracking-widest">
                bimo. &bull; Personal Portfolio
            </p>
        </div>

        <div class="bg-white border border-cream-deep rounded-2xl p-6 sm:p-8 shadow-sm space-y-5">
            @if (session('success'))
                <div class="p-3 rounded-lg bg-sage/60 border border-sage-dark/30 text-forest text-xs">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-forest mb-1.5">Email Admin</label>
                    <input type="email" id="email" name="email" value="{{ old('email', app()->isLocal() ? 'admin@bimo.my.id' : '') }}" required autofocus
                        class="w-full px-4 py-2.5 bg-paper border border-cream-deep rounded-lg text-ink text-sm focus:outline-none focus:border-sage-dark" />
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-forest mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-2.5 bg-paper border border-cream-deep rounded-lg text-ink text-sm focus:outline-none focus:border-sage-dark" />
                </div>

                <label class="flex items-center gap-2 text-xs text-muted cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="accent-forest" />
                    <span>Ingat sesi login saya</span>
                </label>

                <button type="submit" class="w-full py-3 px-6 rounded-lg font-bold text-sm text-white bg-forest hover:bg-forest-hover transition-colors cursor-pointer">
                    Masuk ke Control Panel &rarr;
                </button>
            </form>

            @if (app()->isLocal())
                <div class="p-3 rounded-lg bg-cream border border-cream-deep text-[11px] font-mono text-muted space-y-1">
                    <div class="text-forest font-bold">Default Local Credentials:</div>
                    <div>Email: <span class="text-ink">admin@bimo.my.id</span></div>
                    <div>Password: <span class="text-ink">password123</span></div>
                </div>
            @endif
        </div>

        <div class="text-center">
            <a href="{{ route('home') }}" class="text-xs font-mono text-sage-dark hover:underline">&larr; Kembali ke Portofolio Publik</a>
        </div>
    </div>

</body>
</html>
