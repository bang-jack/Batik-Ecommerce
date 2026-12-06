<header class="sticky top-0 z-30 border-b border-ruang-border bg-white/95 backdrop-blur">
  <div class="mx-auto flex h-16 max-w-5xl items-center justify-between gap-4 px-4 sm:px-6">
    <a href="{{ route('index') }}" class="flex items-center gap-2.5 text-xl font-black tracking-tight shrink-0" aria-label="RUANG beranda">
      <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-ruang-accent text-white">r</span>
      <span>ruang<span class="text-ruang-accent">.</span></span>
    </a>

    <nav class="flex items-center gap-2 sm:gap-3 text-xs sm:text-sm font-bold">
      <a href="{{ route('index') }}" class="rounded-lg px-3 py-2 text-ruang-muted transition hover:bg-ruang-bg hover:text-ruang-dark">
        &larr; Kembali ke toko
      </a>
      @auth('customer')
        <a href="{{ route('customer.profile') }}"
           class="rounded-lg px-3 py-2 transition {{ request()->routeIs('customer.profile') ? 'bg-ruang-surface text-ruang-accent' : 'text-ruang-dark hover:bg-ruang-bg' }}">
          Profil
        </a>
        <a href="{{ route('customer.orders.index') }}"
           class="rounded-lg px-3 py-2 transition {{ request()->routeIs('customer.orders.*') ? 'bg-ruang-surface text-ruang-accent' : 'text-ruang-dark hover:bg-ruang-bg' }}">
          Pesanan
        </a>
      @endauth
    </nav>
  </div>
</header>
