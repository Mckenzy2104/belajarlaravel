<!DOCTYPE html>
<html>
<head>
    <title>Login MyFlorist</title>
    @vite(['resources/css/app.css'])
</head>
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
<body class="min-h-screen flex items-center justify-center bg-gray-100 p-4">
    <form action="/login" method="POST" class="bg-white rounded-xl p-6 w-full max-w-sm space-y-3 shadow">
        @csrf
        <h1 class="text-2xl font-bold">Login MyFlorist</h1>
        <p class="text-sm text-gray-500">Masuk untuk mengelola produk.</p>

       @if ($errors->any())
    <div class="bg-red-100 text-red-800 p-2 rounded text-sm">{{ $errors->first() }}</div>
@endif

        <label class="block text-sm font-medium">Email</label>
        <input type="email" name="email" value="{{ old('email') }}"
            class="border border-gray-300 p-2 w-full rounded">

       <label class="block text-sm font-medium">Password</label>
<div class="relative">
    <input type="password" name="password" id="password"
        class="border border-gray-300 p-2 pr-10 w-full rounded">

    <button type="button" onclick="togglePassword()" aria-label="Tampilkan password"
        class="absolute inset-y-0 right-0 px-3 text-gray-500">
        <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
        </svg>
        <svg id="eyeOff" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 hidden">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
        </svg>
    </button>
</div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full">Masuk</button>
    </form>
</body>
</html>