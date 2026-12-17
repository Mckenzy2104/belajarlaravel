<nav class="flex justify-between items-center bg-zinc-900 border-b border-zinc-800 px-4 sm:px-8 py-3">
    <div class="flex items-center gap-4 sm:gap-6">
        <span class="font-serif text-lg font-semibold tracking-[0.25em] text-amber-400 uppercase">Kedai SanSan</span>
        <div class="flex items-center gap-1 text-sm">
            <a href="/products"
                class="px-3 py-1.5 rounded-lg transition {{ request()->is('products*') ? 'bg-amber-400/10 text-amber-400' : 'text-zinc-400 hover:text-zinc-100' }}">
                Menu
            </a>
            <a href="/transactions"
                class="px-3 py-1.5 rounded-lg transition {{ request()->is('transactions') ? 'bg-amber-400/10 text-amber-400' : 'text-zinc-400 hover:text-zinc-100' }}">
                Transaksi
            </a>
            <a href="/transactions/history"
                class="px-3 py-1.5 rounded-lg transition {{ request()->is('transactions/history') ? 'bg-amber-400/10 text-amber-400' : 'text-zinc-400 hover:text-zinc-100' }}">
                History
            </a>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <span class="text-sm text-zinc-400">{{ auth()->user()->name }}</span>
        <form action="/logout" method="POST" onsubmit="return confirm('Yakin ingin keluar?')">
            @csrf
            <button type="submit"
                class="text-sm border border-red-900 text-red-300 hover:bg-red-950 px-3 py-1 rounded-lg transition">
                Logout
            </button>
        </form>
    </div>
</nav>