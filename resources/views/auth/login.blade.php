<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-zinc-950 text-zinc-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Administrator - Global Risk Monitor</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind Asset via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Outfit', sans-serif;
        }
    </style>
</head>
<body class="h-full flex items-center justify-center p-6 bg-zinc-950">
    <div class="w-full max-w-md bg-zinc-900 border border-zinc-800 p-8 rounded-2xl shadow-xl space-y-6">
        <div class="text-center space-y-2">
            <div class="inline-flex p-3 bg-amber-500/10 text-amber-500 rounded-2xl">
                <!-- Lock Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h1 class="text-xl font-bold font-sans text-zinc-100 tracking-tight">Login Administrator</h1>
            <p class="text-xs text-zinc-500 font-sans">Masuk untuk mengelola integrasi dan sinkronisasi data API</p>
        </div>

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Validation Errors -->
            @if (isset($errors) && (is_array($errors) ? count($errors) > 0 : $errors->any()))
                <div class="p-3.5 bg-red-500/10 border border-red-500/20 rounded-xl text-xs text-red-400 space-y-1">
                    @foreach (is_array($errors) ? $errors : $errors->all() as $error)
                        <p class="font-medium font-sans">• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="space-y-1.5">
                <label for="email" class="text-[10px] font-bold text-zinc-400 uppercase tracking-wider font-sans">Alamat Email</label>
                <input type="email" name="email" id="email" required placeholder="admin@globalrisk.com" value="{{ old('email') }}"
                    class="w-full px-4 py-2.5 rounded-xl bg-zinc-950/40 border border-zinc-800 text-sm font-sans text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition duration-200" />
            </div>

            <div class="space-y-1.5">
                <label for="password" class="text-[10px] font-bold text-zinc-400 uppercase tracking-wider font-sans">Kata Sandi</label>
                <input type="password" name="password" id="password" required placeholder="••••••••"
                    class="w-full px-4 py-2.5 rounded-xl bg-zinc-950/40 border border-zinc-800 text-sm font-sans text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition duration-200" />
            </div>

            <div class="flex items-center justify-between pt-1">
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 text-amber-500 border-zinc-800 rounded bg-zinc-950 focus:ring-amber-500 focus:ring-offset-zinc-900" />
                    <label for="remember" class="text-xs text-zinc-400 font-sans">Ingat Saya</label>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-amber-500 hover:bg-amber-600 text-zinc-950 font-bold py-3 rounded-xl shadow-lg shadow-amber-500/10 transition duration-200 text-sm font-sans cursor-pointer">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="text-center pt-2">
            <a href="/" class="text-xs text-zinc-400 hover:text-zinc-200 font-medium font-sans flex items-center justify-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Peta Utama
            </a>
        </div>
    </div>
</body>
</html>
