<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Kedai SanSan</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen flex items-center justify-center bg-zinc-950 text-zinc-100 p-4">
    <div class="w-full max-w-sm">
        <div class="text-center mb-8">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="w-10 h-10 mx-auto mb-4 text-amber-400">
                <path d="M3 11h18a9 9 0 0 1-18 0Z" />
                <path d="M9 21h6" />
                <path d="M9 3c0 1.5 1 1.5 1 3" />
                <path d="M14 3c0 1.5 1 1.5 1 3" />
            </svg>
            <p class="text-xs tracking-[0.3em] text-amber-400 uppercase">Selamat datang</p>
            <h1 class="font-serif text-3xl font-semibold tracking-[0.2em] uppercase mt-2">Kedai SanSan</h1>
            <div class="w-12 h-px bg-amber-400/60 mx-auto mt-3"></div>
            <p class="text-sm text-zinc-400 mt-3">Kelola menu, stok, dan penjualan kedai.</p>
        </div>

        <form action="/login" method="POST"
            class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 space-y-4 shadow-2xl">
            @csrf

            @if ($errors->any())
                <div class="bg-red-950 border border-red-900 text-red-300 p-3 rounded-lg text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-zinc-300 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    placeholder="nama@email.com"
                    oninvalid="this.setCustomValidity('Email wajib diisi dengan format yang benar')"
                    oninput="this.setCustomValidity('')"
                    class="bg-zinc-950 border border-zinc-700 text-zinc-100 placeholder-zinc-500 p-2.5 w-full rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400">
            </div>

            <div>
                <label class="block text-sm font-medium text-zinc-300 mb-1">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required
                        placeholder="Masukkan password"
                        oninvalid="this.setCustomValidity('Password wajib diisi')"
                        oninput="this.setCustomValidity('')"
                        class="bg-zinc-950 border border-zinc-700 text-zinc-100 placeholder-zinc-500 p-2.5 pr-10 w-full rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400">

                    <button type="button" onclick="togglePassword()" aria-label="Tampilkan password"
                        class="absolute inset-y-0 right-0 px-3 text-zinc-400 hover:text-amber-400">
                        <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        <svg id="eyeOff" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 hidden">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-amber-400 hover:bg-amber-300 text-zinc-950 font-semibold py-2.5 rounded-lg transition">
                Masuk
            </button>
        </form>

        <p class="text-center text-xs text-zinc-600 mt-6">Kedai SanSan &copy; 2026</p>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeOff = document.getElementById('eyeOff');
            const tampil = input.type === 'password';

            input.type = tampil ? 'text' : 'password';
            eyeOpen.classList.toggle('hidden', tampil);
            eyeOff.classList.toggle('hidden', !tampil);
        }
    </script>
</body>
</html>