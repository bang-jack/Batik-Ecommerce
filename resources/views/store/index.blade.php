@extends('layouts.app')

@section('content')
<div x-data="ruangStore()" class="min-h-screen flex flex-col">

    <!-- Notifikasi Toast (Dengan Aksi Cepat ke Tas) -->
    <div x-show="toast.show" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4"
         class="fixed bottom-6 right-6 z-[80] bg-ruang-dark text-white px-5 py-3.5 rounded-xl shadow-2xl border border-white/15 flex items-center gap-3.5 max-w-sm">
        <span class="w-2.5 h-2.5 rounded-full shrink-0" :class="toast.type === 'danger' ? 'bg-red-500' : 'bg-emerald-400'"></span>
        <span class="text-xs font-semibold leading-snug" x-text="toast.message"></span>
        <button x-show="toast.showBagAction"
                @click="toast.show = false; bagDrawerOpen = true"
                class="ml-1 shrink-0 text-[11px] font-extrabold text-ruang-accent hover:underline">
            Lihat Tas &rarr;
        </button>
    </div>
    <!-- BACKDROP OPACITY SAAT SEARCH AKTIF -->
    <div x-show="searchOpen" x-cloak
         @click="searchOpen = false"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-30 bg-black/45 backdrop-blur-[2px]">
    </div>

    <!-- NAVBAR MINIMALIS -->
    <header class="sticky top-0 z-40 bg-ruang-bg/95 backdrop-blur border-b border-ruang-border">
        <div class="max-w-[1440px] mx-auto px-5 lg:px-12 h-[76px] flex items-center justify-between gap-5">
            <a href="#beranda" class="flex items-center gap-2.5 shrink-0" aria-label="RUANG beranda">
                <span class="w-8 h-8 rounded-lg bg-ruang-accent text-white font-black text-lg flex items-center justify-center">r</span>
                <span class="text-2xl font-black tracking-tight">ruang<span class="text-ruang-accent">.</span></span>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-ruang-dark/75">
                <a href="#beranda" class="hover:text-ruang-accent transition">Beranda</a>
                <a href="#collections" class="hover:text-ruang-accent transition">Koleksi</a>
                <a href="#katalog-produk" class="hover:text-ruang-accent transition">Produk</a>
                <a href="#cerita-ruang" class="hover:text-ruang-accent transition">Cerita</a>
            </nav>

            <div class="flex items-center gap-1.5 sm:gap-3">
                <!-- Tombol Search -->
                <button @click="toggleSearch()"
                        :class="searchOpen ? 'bg-ruang-dark text-white' : 'hover:bg-ruang-surface'"
                        class="w-10 h-10 flex items-center justify-center rounded-full transition" aria-label="Cari produk">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>
                </button>

                <!-- Tombol Wishlist -->
                <button @click="wishlistDrawerOpen = true" class="relative w-10 h-10 flex items-center justify-center rounded-full hover:bg-ruang-surface transition" aria-label="Wishlist">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M20.8 8.8c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.8 4.8 0 0 1 12 6.1a4.8 4.8 0 0 1 8.8 2.7Z"/></svg>
                    <span x-show="wishlist.length" x-text="wishlist.length" class="absolute -top-0.5 -right-0.5 min-w-4 h-4 px-1 rounded-full bg-ruang-accent text-white text-[9px] font-bold flex items-center justify-center"></span>
                </button>

                <!-- Tombol Tas Belanja -->
                <button @click="bagDrawerOpen = true" class="flex items-center gap-2 text-sm font-semibold px-3 py-2 rounded-full hover:bg-ruang-surface transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M6 7h12l1 13H5L6 7Z"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/></svg>
                    <span class="hidden sm:inline">Tas</span>
                    <span x-show="bagCount > 0" x-text="bagCount" class="bg-ruang-accent text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full"></span>
                </button>

                <!-- Tombol Logo User / Akun -->
                <button @click="handleUserIconClick()"
                        class="flex items-center gap-2 px-2.5 sm:px-3.5 py-2 rounded-full border border-ruang-border bg-white hover:border-ruang-dark transition"
                        aria-label="Akun pengguna">
                    <svg class="w-5 h-5 text-ruang-dark" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4.5 20a7.5 7.5 0 0 1 15 0"/>
                    </svg>
                    <span class="hidden md:inline text-xs font-bold max-w-[95px] truncate"
                        x-text="currentUser ? currentUser.first_name : 'Masuk'"></span>
                    <span x-show="currentUser" x-cloak class="w-2 h-2 rounded-full bg-emerald-500"></span>
                </button>

                <!-- Tombol Menu Mobile -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden w-10 h-10 rounded-full hover:bg-ruang-surface flex items-center justify-center" aria-label="Buka menu">
                    <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18"/></svg>
                </button>
            </div>
        </div>

        <!-- Bar Pencarian dengan Animasi -->
        <div x-show="searchOpen" x-cloak
             x-transition:enter="transition ease-out duration-250"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="border-t border-ruang-border bg-white px-5 lg:px-12 py-4 shadow-xl">
            <div class="max-w-[1440px] mx-auto relative">
                <div class="flex items-center gap-3">
                    <input x-ref="navSearch" x-model="searchQuery"
                           @keydown.escape="searchOpen = false"
                           @keydown.enter="searchOpen = false; document.getElementById('katalog-produk').scrollIntoView({behavior:'smooth'})"
                           type="search" placeholder="Cari nama produk, motif Parang, Kawung, atau kategori..."
                           class="w-full bg-ruang-bg border border-ruang-border rounded-xl px-4 py-3 text-sm outline-none focus:border-ruang-accent">
                    <button @click="searchOpen = false; document.getElementById('katalog-produk').scrollIntoView({behavior:'smooth'})"
                            class="bg-ruang-accent text-white text-xs font-bold px-5 py-3.5 rounded-xl hover:bg-ruang-accentHover transition shrink-0">
                        Cari
                    </button>
                </div>
                <p class="text-[11px] text-ruang-muted mt-2">Tekan Enter untuk langsung ke katalog atau klik area gelap di luar untuk menutup.</p>
            </div>
        </div>

        <!-- Navigasi Mobile -->
        <nav x-show="mobileMenuOpen" x-cloak x-transition class="md:hidden border-t border-ruang-border bg-white px-5 py-4 space-y-1">
            <a @click="mobileMenuOpen = false" href="#beranda" class="block py-2.5 text-sm font-semibold">Beranda</a>
            <a @click="mobileMenuOpen = false" href="#collections" class="block py-2.5 text-sm font-semibold">Koleksi</a>
            <a @click="mobileMenuOpen = false" href="#katalog-produk" class="block py-2.5 text-sm font-semibold">Produk</a>
            <a @click="mobileMenuOpen = false" href="#cerita-ruang" class="block py-2.5 text-sm font-semibold">Cerita RUANG</a>
            <button @click="mobileMenuOpen = false; motifDrawerOpen = true" class="block py-2.5 text-sm font-semibold">Panduan motif</button>
            <button @click="mobileMenuOpen = false; handleUserIconClick()" class="block py-2.5 text-sm font-bold text-ruang-accent">
                <span x-text="currentUser ? `Akun Saya (${currentUser.name})` : 'Masuk / Daftar Akun'"></span>
            </button>
        </nav>
    </header>

    <!-- HERO SECTION (AUTO SLIDESHOW PER 3.5 DETIK) -->

    <section id="beranda"
             @mouseenter="stopSlideshow()"
             @mouseleave="startSlideshow()"
             class="max-w-[1440px] w-full mx-auto px-6 lg:px-12 py-10 lg:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 space-y-6">
                <p class="text-xs font-bold tracking-[0.16em] text-ruang-accent uppercase flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-ruang-accent animate-pulse"></span>
                    <span x-text="slides[currentSlide].eyebrow"></span>
                </p>

                <h1 class="text-5xl sm:text-6xl xl:text-7xl font-black tracking-tight leading-[0.98] whitespace-pre-line transition-all duration-300"
                    x-text="slides[currentSlide].title"></h1>

                <p class="text-ruang-muted text-base sm:text-lg max-w-md whitespace-pre-line leading-relaxed"
                   x-text="slides[currentSlide].description"></p>

                <div class="pt-2 flex flex-wrap gap-3">
                    <a href="#katalog-produk"
                       x-bind:href="slides[currentSlide].url"
                       class="inline-flex items-center gap-3 bg-ruang-accent hover:bg-ruang-accentHover text-white font-semibold text-sm px-7 py-4 rounded-xl transition shadow-sm">
                        <span x-text="slides[currentSlide].cta"></span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div class="pt-6 border-t border-ruang-border max-w-md">
                    <p class="text-xs text-ruang-muted">Jiwa Indonesia. Ekspresi sehari-hari.<br>100% katun alami. 100% milikmu.</p>

                    <div class="mt-6 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-bold font-mono" x-text="'0' + (currentSlide + 1) + ' / 0' + slides.length"></span>
                            <div class="flex gap-1.5">
                                <template x-for="(slide, idx) in slides" :key="idx">
                                    <button @click="goToSlide(idx)"
                                            :class="currentSlide === idx ? 'w-8 bg-ruang-accent' : 'w-2 bg-ruang-border'"
                                            class="h-1.5 rounded-full transition-all duration-300"
                                            :aria-label="'Slide ' + (idx + 1)"></button>
                                </template>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button @click="prevSlide()" class="w-8 h-8 rounded-full border border-ruang-border hover:border-ruang-dark flex items-center justify-center text-xs transition" aria-label="Slide sebelumnya">&larr;</button>
                            <button @click="nextSlide()" class="w-8 h-8 rounded-full border border-ruang-border hover:border-ruang-dark flex items-center justify-center text-xs transition" aria-label="Slide berikutnya">&rarr;</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="relative rounded-2xl overflow-hidden bg-ruang-surface aspect-[4/5] shadow-md">
                    <template x-for="(slide, idx) in slides" :key="idx">
                        <img x-show="currentSlide === idx"
                             x-transition:enter="transition ease-out duration-700"
                             x-transition:enter-start="opacity-0 scale-105"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-500"
                             x-transition:leave-start="opacity-100"
                             x-transition:leave-end="opacity-0"
                             :src="slide.image"
                             :alt="slide.product_name"
                             class="absolute inset-0 w-full h-full object-cover">
                    </template>

                    <div class="absolute top-5 left-5 z-10 bg-white/95 backdrop-blur px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider uppercase flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-ruang-accent"></span>
                        <span x-text="slides[currentSlide].badge"></span>
                    </div>

                    <div class="absolute top-5 right-5 z-10 bg-white/95 backdrop-blur px-3 py-1.5 rounded-full text-[11px] font-mono font-bold">
                        <span x-text="slides[currentSlide].vol"></span>
                    </div>

                    <div class="absolute bottom-5 left-5 right-5 z-10 bg-white/95 backdrop-blur p-4 rounded-xl flex items-center justify-between shadow-lg">
                        <div>
                            <p class="text-[10px] font-bold tracking-[0.14em] text-ruang-muted uppercase" x-text="slides[currentSlide].product_label"></p>
                            <p class="text-sm font-extrabold tracking-tight mt-0.5" x-text="slides[currentSlide].product_name"></p>
                        </div>
                        <a href="#katalog-produk" x-bind:href="slides[currentSlide].url" class="w-9 h-9 rounded-full bg-ruang-dark text-white flex items-center justify-center hover:bg-ruang-accent transition">
                            &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Strip Keunggulan -->
    <div class="border-y border-ruang-border bg-ruang-surface/50">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-12 py-4 grid grid-cols-2 lg:grid-cols-4 gap-4 text-[11px] font-semibold tracking-[0.12em] uppercase text-ruang-muted">
            <div>&#9670; 100% KATUN ALAMI</div>
            <div>&#9670; WARISAN TANPA BATAS KAKU</div>
            <div>&#9670; DIRANCANG &amp; DIBUAT DI INDONESIA</div>
            <div>&#9670; DIBUAT UNTUK ROTASI HARIANMU</div>
        </div>
    </div>

    <!-- BAGIAN 01: KOLEKSI PILIHAN -->
    <section id="collections" class="max-w-[1440px] w-full mx-auto px-6 lg:px-12 py-20">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
            <div>
                <p class="text-xs font-bold tracking-[0.15em] text-ruang-accent uppercase mb-2">01 / KOLEKSI PILIHAN</p>
                <h2 class="text-3xl sm:text-5xl font-black tracking-tight">Beda agenda. Tetap satu akar.</h2>
            </div>
            <a href="#katalog-produk" @click="activeCategory = 'Semua Produk'" class="inline-flex items-center gap-2 text-sm font-bold bg-ruang-dark text-white px-5 py-3 rounded-xl hover:bg-ruang-accent transition">
                Lihat Semua Produk (<span x-text="allProducts.length"></span>) <span>&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <a href="#katalog-produk" @click="activeCategory = 'Pakaian'"
               class="lg:col-span-5 relative rounded-2xl overflow-hidden bg-ruang-surface aspect-[3/4] cursor-pointer group block">
                <img src="{{ asset('image/1.webp') }}" alt="Kemeja Batik Motif Burung" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <span class="absolute top-4 left-4 bg-white/90 text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full">KEMEJA MOTIF BURUNG</span>
                <span class="absolute top-4 right-4 bg-white/90 text-xs font-mono font-bold px-2.5 py-1 rounded">01</span>
                <div class="absolute bottom-5 left-5 bg-white/95 backdrop-blur p-4 rounded-xl shadow">
                    <h3 class="text-lg font-extrabold">Kemeja Motif Burung</h3>
                    <p class="text-xs text-ruang-muted">Kemeja santai dengan motif burung dan bunga.</p>
                </div>
            </a>

            <div class="lg:col-span-7 flex flex-col gap-6">
                <a href="#katalog-produk" @click="activeCategory = 'Pakaian'"
                   class="relative rounded-2xl overflow-hidden bg-ruang-surface h-72 sm:h-80 cursor-pointer group block">
                    <img src="{{ asset('image/2.webp') }}" alt="Outer Kimono Batik Motif Burung" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-4 left-4 bg-white/90 text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full">OUTER KIMONO</span>
                    <span class="absolute top-4 right-4 bg-white/90 text-xs font-mono font-bold px-2.5 py-1 rounded">02</span>
                    <div class="absolute bottom-5 left-5 bg-white/95 backdrop-blur p-4 rounded-xl shadow">
                        <h3 class="text-lg font-extrabold">Outer Kimono Motif Burung</h3>
                        <p class="text-xs text-ruang-muted">Outer hitam bermotif burung dan bunga.</p>
                    </div>
                </a>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 flex-1">
                    <a href="#katalog-produk" @click="activeCategory = 'Pakaian'"
                       class="relative rounded-2xl overflow-hidden bg-ruang-surface h-64 sm:h-72 cursor-pointer group block">
                        <img src="{{ asset('image/3.webp') }}" alt="Set Atasan dan Rok Batik Motif Burung Terakota" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <span class="absolute top-4 left-4 bg-white/90 text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full">SET BATIK TERAKOTA</span>
                        <span class="absolute top-4 right-4 bg-white/90 text-xs font-mono font-bold px-2.5 py-1 rounded">03</span>
                        <div class="absolute bottom-4 left-4 bg-white/95 backdrop-blur p-3.5 rounded-xl shadow">
                            <h3 class="text-base font-extrabold">Set Batik Motif Burung Terakota</h3>
                            <p class="text-xs text-ruang-muted">Atasan dan rok dengan motif burung.</p>
                        </div>
                    </a>

                    <a href="#katalog-produk" @click="activeCategory = 'Pakaian'"
                       class="relative rounded-2xl overflow-hidden bg-ruang-surface h-64 sm:h-72 cursor-pointer group block">
                        <img src="{{ asset('image/4.webp') }}" alt="Kain Batik Motif Burung Sogan" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <span class="absolute top-4 left-4 bg-white/90 text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full">DETAIL MOTIF SOGAN</span>
                        <span class="absolute top-4 right-4 bg-white/90 text-xs font-mono font-bold px-2.5 py-1 rounded">04</span>
                        <div class="absolute bottom-4 left-4 bg-white/95 backdrop-blur p-3.5 rounded-xl shadow">
                            <h3 class="text-base font-extrabold">Motif Batik Burung Sogan</h3>
                            <p class="text-xs text-ruang-muted">Detail motif burung dan bunga bernuansa sogan.</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- BAGIAN 02: CARD PRODUK (4 KOLOM SEJAJAR & LEBIH RINGKAS) -->
    <section id="katalog-produk" class="border-t border-ruang-border bg-white py-20">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                <div>
                    <p class="text-xs font-bold tracking-[0.15em] text-ruang-accent uppercase mb-2">02 / BUKAN SEKADAR MOTIF BIASA</p>
                    <h2 class="text-3xl sm:text-5xl font-black tracking-tight">Pilih bajumu. Lihat detailnya.</h2>
                </div>
                <p class="text-xs text-ruang-muted max-w-xs">Klik kartu baju yang kamu inginkan untuk membuka detail kain, zoom motif, pilihan ukuran, dan pemesanan.</p>
            </div>

            <!-- PENCARIAN, SORTIR, DAN FILTER WISHLIST -->
            <div class="grid grid-cols-1 md:grid-cols-[1fr_auto_auto] gap-3 mb-6">
                <div class="relative">
                    <input type="search" x-model="searchQuery" placeholder="Cari nama produk, motif, atau kategori..."
                           class="w-full border border-ruang-border rounded-xl px-4 py-3 text-sm outline-none focus:border-ruang-accent bg-ruang-bg">
                </div>
                <select x-model="sortBy" class="border border-ruang-border rounded-xl px-4 py-3 text-sm bg-white outline-none focus:border-ruang-accent">
                    <option value="default">Urutan default</option>
                    <option value="lowest">Harga terendah</option>
                    <option value="highest">Harga tertinggi</option>
                    <option value="name">Nama A–Z</option>
                </select>
                <button @click="showWishlistOnly = !showWishlistOnly"
                        :class="showWishlistOnly ? 'bg-ruang-accent text-white border-ruang-accent' : 'bg-white text-ruang-dark border-ruang-border'"
                        class="border rounded-xl px-4 py-3 text-sm font-semibold transition">
                    <span x-text="showWishlistOnly ? '♥ Wishlist aktif' : '♡ Wishlist saja'"></span>
                </button>
            </div>

            <div class="flex items-center justify-between gap-3 mb-5 text-xs text-ruang-muted">
                <p><span class="font-bold text-ruang-dark" x-text="filteredProducts.length"></span> produk ditemukan</p>
                <button x-show="searchQuery || showWishlistOnly || sortBy !== 'default' || activeCategory !== 'Semua Produk'" @click="resetCatalogFilters()" class="underline hover:text-ruang-accent">Reset filter</button>
            </div>

            <!-- Filter Kategori -->
            <div class="flex flex-wrap gap-2 mb-8">
                <template x-for="tab in categoryTabs" :key="tab">
                    <button @click="activeCategory = tab"
                            :class="activeCategory === tab ? 'bg-ruang-dark text-white border-ruang-dark' : 'bg-ruang-bg text-ruang-dark border-ruang-border hover:border-ruang-dark'"
                            class="px-4 py-2.5 rounded-xl border text-xs font-bold transition"
                            x-text="tab === 'Semua Produk' ? `Semua Produk (${allProducts.length})` : tab"></button>
                </template>
            </div>

            <!-- Grid Card Produk (4 Card Lurus / Sejajar) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                <template x-for="item in filteredProducts" :key="item.id">
                    <div @click="openProductCard(item)"
                         class="bg-ruang-bg rounded-xl border border-ruang-border overflow-hidden cursor-pointer group flex flex-col justify-between hover:shadow-lg hover:border-ruang-dark/30 transition duration-300">
                        <div>
                            <div class="relative aspect-[4/5] bg-ruang-surface overflow-hidden">
                                <img :src="item.image" :alt="item.name" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                <button @click.stop="toggleWishlist(item)" :aria-label="isWishlisted(item.id) ? 'Hapus dari wishlist' : 'Tambah ke wishlist'"
                                        class="absolute top-2.5 right-2.5 w-8 h-8 rounded-full bg-white/95 shadow flex items-center justify-center text-base hover:scale-105 transition">
                                    <span :class="isWishlisted(item.id) ? 'text-ruang-accent' : 'text-ruang-dark'" x-text="isWishlisted(item.id) ? '♥' : '♡'"></span>
                                </button>
                                <span class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur text-[9px] font-bold tracking-wider uppercase px-2.5 py-0.5 rounded-full" x-text="item.motif"></span>
                                <span class="absolute bottom-2.5 right-2.5 bg-ruang-dark/90 text-white text-[10px] font-semibold px-2.5 py-1 rounded-md opacity-0 group-hover:opacity-100 transition">
                                    Detail &rarr;
                                </span>
                            </div>

                            <div class="p-3.5 space-y-1.5">
                                <div class="flex items-center justify-between text-[10px] font-bold text-ruang-accent uppercase tracking-wider gap-1">
                                    <span class="truncate" x-text="item.category"></span>
                                    <span class="text-ruang-muted font-normal shrink-0" x-text="item.sizes.join('·')"></span>
                                </div>
                                <h3 class="text-base font-black tracking-tight group-hover:text-ruang-accent transition line-clamp-1" x-text="item.name"></h3>
                                <p class="text-[11px] text-ruang-muted line-clamp-2 leading-relaxed" x-text="item.description"></p>
                            </div>
                        </div>

                        <div class="px-3.5 pb-3.5 pt-2.5 border-t border-ruang-border/70 flex items-center justify-between gap-2">
                            <div>
                                <span class="text-[9px] text-ruang-muted block">Harga</span>
                                <span class="text-sm font-extrabold" x-text="'Rp' + item.price.toLocaleString('id-ID')"></span>
                            </div>
                            <button type="button"
                                    class="bg-ruang-dark group-hover:bg-ruang-accent text-white text-[11px] font-bold px-3 py-2 rounded-lg transition shrink-0">
                                Pilih &amp; Pesan
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            <div x-show="filteredProducts.length === 0" x-cloak class="text-center py-16 px-6 border border-dashed border-ruang-border rounded-2xl mt-4">
                <div class="text-3xl mb-3">⌕</div>
                <h3 class="text-lg font-black">Produk belum ditemukan</h3>
                <p class="text-xs text-ruang-muted mt-2">Coba kata kunci atau kategori yang berbeda.</p>
                <button @click="resetCatalogFilters()" class="mt-5 bg-ruang-dark text-white px-5 py-2.5 rounded-xl text-xs font-bold">Tampilkan semua produk</button>
            </div>
        </div>
    </section>

    <!-- BAGIAN 03: CERITA KAMI -->
    <section id="cerita-ruang" class="max-w-[1440px] w-full mx-auto px-6 lg:px-12 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 relative rounded-2xl overflow-hidden aspect-[4/3] bg-ruang-surface">
                <img src="{{ asset('image/4.webp') }}" alt="Detail Kain Batik Motif Burung Sogan" class="w-full h-full object-cover">
                <span class="absolute bottom-4 left-4 bg-ruang-dark/90 text-white text-[10px] font-bold tracking-widest uppercase px-3 py-1.5 rounded">
                    PROSES PERLAHAN &middot; KARAKTER ABADI
                </span>
            </div>
            <div class="lg:col-span-6 space-y-6">
                <p class="text-xs font-bold tracking-[0.15em] text-ruang-accent uppercase">03 / LEBIH DARI SEKADAR MOTIF</p>
                <h2 class="text-4xl sm:text-5xl font-black tracking-tight leading-tight">Bukan tren sesaat.<br>Benang yang menghubungkan kita.</h2>
                <p class="text-ruang-muted text-base leading-relaxed max-w-lg">
                    Dari goresan malam di Yogyakarta hingga jalanan yang kamu lalui setiap hari. Setiap motif membawa cerita, dan kami memberinya ruang lebih luas untuk bergerak.
                </p>
                <button @click="motifDrawerOpen = true" class="inline-flex items-center gap-2 bg-ruang-dark text-white text-xs font-bold px-6 py-3.5 rounded-xl hover:bg-ruang-accent transition">
                    Kenali yang kamu pakai <span>&rarr;</span>
                </button>
            </div>
        </div>
    </section>

    <!-- BAGIAN 04: CERITA MOTIF -->
    <section class="bg-ruang-surface/60 border-y border-ruang-border py-20">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
            <div class="max-w-2xl mb-10">
                <p class="text-xs font-bold tracking-[0.15em] text-ruang-accent uppercase mb-2">04 / MAKNA DI BALIK POLA</p>
                <h2 class="text-3xl sm:text-5xl font-black tracking-tight">Kenali motif. Kenali ceritanya.</h2>
                <p class="text-sm text-ruang-muted mt-4 leading-relaxed">Motif batik bukan hanya elemen visual. Setiap pola memiliki sejarah, filosofi, dan karakter yang bisa kamu kenali lebih dekat.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <article class="bg-white rounded-2xl overflow-hidden border border-ruang-border">
                    <img src="{{ asset('image/12.jpg') }}" alt="Kemeja dengan Motif Parang" class="w-full h-52 object-cover">
                    <div class="p-5"><p class="text-[10px] uppercase tracking-widest text-ruang-accent font-bold">FILOSOFI &amp; KETEGUHAN</p><h3 class="text-xl font-black mt-2">Parang</h3><p class="text-xs text-ruang-muted leading-relaxed mt-2">Pola berulang yang kerap dimaknai sebagai semangat, kesinambungan, dan keteguhan dalam menjalani kehidupan.</p></div>
                </article>
                <article class="bg-white rounded-2xl overflow-hidden border border-ruang-border">
                    <img src="{{ asset('image/9.jpg') }}" alt="Kemeja Batik Motif Kawung" class="w-full h-52 object-cover">
                    <div class="p-5"><p class="text-[10px] uppercase tracking-widest text-ruang-accent font-bold">KESEIMBANGAN</p><h3 class="text-xl font-black mt-2">Kawung</h3><p class="text-xs text-ruang-muted leading-relaxed mt-2">Susunan bentuk geometris yang sering dikaitkan dengan keseimbangan, kesederhanaan, dan pengendalian diri.</p></div>
                </article>
                <article class="bg-white rounded-2xl overflow-hidden border border-ruang-border">
                    <img src="{{ asset('image/6.webp') }}" alt="Kemeja Batik Motif Parang" class="w-full h-52 object-cover">
                    <div class="p-5"><p class="text-[10px] uppercase tracking-widest text-ruang-accent font-bold">KEHIDUPAN &amp; HARAPAN</p><h3 class="text-xl font-black mt-2">Motif Nusantara</h3><p class="text-xs text-ruang-muted leading-relaxed mt-2">Ragam corak dari berbagai daerah memperlihatkan kekayaan identitas dan kreativitas budaya Indonesia.</p></div>
                </article>
            </div>
            <button @click="motifDrawerOpen = true" class="mt-8 inline-flex items-center gap-2 text-sm font-bold text-ruang-accent hover:gap-3 transition-all">Buka ensiklopedia motif <span>&rarr;</span></button>
        </div>
    </section>

    <!-- BAGIAN 05: NILAI RUANG -->
    <section class="max-w-[1440px] mx-auto px-6 lg:px-12 py-20">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5 mb-10">
            <div><p class="text-xs font-bold tracking-[0.15em] text-ruang-accent uppercase mb-2">05 / DIBUAT DENGAN PERTIMBANGAN</p><h2 class="text-3xl sm:text-5xl font-black tracking-tight">Hal kecil yang berarti.</h2></div>
            <p class="text-sm text-ruang-muted max-w-md leading-relaxed">Kami ingin produk yang nyaman dipakai, mudah dipadukan, dan tetap menghargai cerita di balik kainnya.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-6 rounded-2xl bg-ruang-surface border border-ruang-border"><span class="text-2xl">&#10035;</span><h3 class="font-extrabold mt-4">Material pilihan</h3><p class="text-xs text-ruang-muted mt-2 leading-relaxed">Informasi bahan ditampilkan pada detail setiap produk agar kamu bisa memilih dengan lebih yakin.</p></div>
            <div class="p-6 rounded-2xl bg-ruang-surface border border-ruang-border"><span class="text-2xl">&#8962;</span><h3 class="font-extrabold mt-4">Akar lokal</h3><p class="text-xs text-ruang-muted mt-2 leading-relaxed">Mengangkat inspirasi motif dan keterampilan tekstil dari berbagai wilayah Indonesia.</p></div>
            <div class="p-6 rounded-2xl bg-ruang-surface border border-ruang-border"><span class="text-2xl">&#9671;</span><h3 class="font-extrabold mt-4">Gaya fleksibel</h3><p class="text-xs text-ruang-muted mt-2 leading-relaxed">Koleksi dirancang untuk menemani aktivitas harian hingga momen yang lebih khusus.</p></div>
            <div class="p-6 rounded-2xl bg-ruang-surface border border-ruang-border"><span class="text-2xl">&#9825;</span><h3 class="font-extrabold mt-4">Belanja terarah</h3><p class="text-xs text-ruang-muted mt-2 leading-relaxed">Gunakan pencarian, filter, panduan ukuran, dan wishlist sebelum menentukan pilihan.</p></div>
        </div>
    </section>

    @if($testimonials->isNotEmpty())
        <section class="bg-white border-y border-ruang-border py-16">
            <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
                <p class="text-xs font-bold tracking-[0.15em] text-ruang-accent uppercase mb-2">CERITA DARI PELANGGAN</p>
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight mb-8">Dipakai. Disukai. Diceritakan.</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($testimonials as $testimonial)
                        <article class="rounded-2xl bg-ruang-bg border border-ruang-border p-5">
                            <p class="text-amber-500 tracking-widest" aria-label="Rating {{ $testimonial->rating }} dari 5">{{ str_repeat('★', $testimonial->rating) }}{{ str_repeat('☆', 5 - $testimonial->rating) }}</p>
                            <p class="text-sm leading-relaxed mt-3">{{ $testimonial->message }}</p>
                            <p class="text-xs font-extrabold mt-4">{{ $testimonial->customer_name }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($articles->isNotEmpty())
        <section id="artikel" class="max-w-[1440px] mx-auto px-6 lg:px-12 py-16">
            <p class="text-xs font-bold tracking-[0.15em] text-ruang-accent uppercase mb-2">CATATAN RUANG.</p>
            <h2 class="text-3xl sm:text-4xl font-black tracking-tight mb-8">Cerita &amp; inspirasi</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($articles as $article)
                    <article class="bg-white rounded-2xl border border-ruang-border overflow-hidden">
                        @if($article->image_path)<img src="{{ asset('storage/'.$article->image_path) }}" alt="{{ $article->title }}" class="w-full h-48 object-cover">@endif
                        <div class="p-5">
                            <p class="text-[10px] text-ruang-muted">{{ $article->published_at?->format('d M Y') }}</p>
                            <h3 class="font-black text-lg mt-2">{{ $article->title }}</h3>
                            @if($article->excerpt)<p class="text-sm text-ruang-muted mt-2">{{ $article->excerpt }}</p>@endif
                            <a href="{{ route('articles.show', $article->slug) }}" class="inline-block mt-4 text-sm font-bold text-ruang-accent">Baca artikel &rarr;</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <!-- FOOTER GELAP EDITORIAL -->
    <footer class="bg-ruang-dark text-white mt-auto">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-12 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-16 border-b border-white/10">
                <div>
                    <div class="flex items-center gap-2.5 mb-4">
                        <span class="w-7 h-7 rounded-lg bg-ruang-accent text-white font-black text-base flex items-center justify-center">r</span>
                        <span class="text-xl font-black tracking-tight">ruang<span class="text-ruang-accent">.</span></span>
                    </div>
                    <p class="text-xs text-white/60 leading-relaxed">Sedikit warisan.<br>Sepenuhnya dirimu.</p>
                </div>

                <div>
                    <p class="text-[10px] font-bold tracking-[0.15em] text-white/40 uppercase mb-4">ROTASI BERIKUTNYA</p>
                    <ul class="space-y-2.5 text-xs text-white/80">
                        <li><a href="#katalog-produk" @click="activeCategory = 'Semua Produk'" class="hover:text-white">Semua produk</a></li>
                        <li><a href="#katalog-produk" @click="activeCategory = 'Pakaian'" class="hover:text-white">Pakaian</a></li>
                        <li><a href="#katalog-produk" @click="activeCategory = 'Aksesori'" class="hover:text-white">Aksesori</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-[10px] font-bold tracking-[0.15em] text-white/40 uppercase mb-4">TENTANG RUANG.</p>
                    <ul class="space-y-2.5 text-xs text-white/80">
                        <li><button @click="motifDrawerOpen = true" class="hover:text-white">Cerita kami</button></li>
                        <li><button @click="motifDrawerOpen = true" class="hover:text-white">Panduan motif</button></li>
                    </ul>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider mb-3">DIBUAT DI INDONESIA.<br>DIPAKAI DENGAN CARAMU.</p>
                    <p class="text-xs text-white/50">Pengiriman &amp; pengembalian &rarr;</p>
                </div>
            </div>

            <div class="py-10 flex items-center justify-between">
                <h2 class="text-4xl sm:text-6xl lg:text-8xl font-black tracking-tighter leading-none">
                    BERI RUANG<br>UNTUK AKARMU.
                </h2>
                <a href="#" class="w-14 h-14 rounded-full border border-white/20 flex items-center justify-center text-2xl hover:bg-ruang-accent hover:border-ruang-accent transition">
                    &nearr;
                </a>
            </div>

            <div class="pt-6 border-t border-white/10 flex flex-col sm:flex-row justify-between text-[10px] tracking-widest text-white/40 uppercase gap-4">
                <span>&copy; 2026 RUANG. BERAKAR DI SINI.</span>
                <span>BUKAN HANYA UNTUK ACARA FORMAL.</span>
                <a href="#" class="hover:text-white">KEMBALI KE ATAS &uarr;</a>
            </div>
        </div>
    </footer>

    <!-- ===================================================================== -->
    <!-- MODAL LOGIN & DAFTAR AKUN BARU (SIMPEL: GMAIL, NAMA, SANDI, KONFIRMASI)-->
    <!-- ===================================================================== -->
    <div x-show="authModalOpen" x-cloak
         @click.self="authModalOpen = false"
         class="fixed inset-0 z-[75] flex items-center justify-center bg-black/65 backdrop-blur-sm p-4">
        <div @click.stop
             class="bg-white w-full max-w-md rounded-2xl p-6 sm:p-8 max-h-[92vh] overflow-y-auto shadow-2xl relative">

            <button @click="authModalOpen = false"
                    class="absolute top-5 right-5 w-9 h-9 rounded-full bg-ruang-surface hover:bg-ruang-dark hover:text-white flex items-center justify-center text-lg transition">
                &times;
            </button>

            <div class="mb-6">
                <p class="text-[10px] font-bold tracking-[0.15em] text-ruang-accent uppercase">AKUN PELANGGAN RUANG.</p>
                <h3 class="text-2xl font-black tracking-tight mt-1"
                    x-text="authTab === 'login' ? 'Masuk ke Akunmu' : 'Buat Akun Baru'"></h3>
                <p class="text-xs text-ruang-muted mt-1"
                   x-text="pendingCheckoutAfterAuth
                        ? 'Masuk atau daftar akun dulu agar pesananmu bisa langsung diproses.'
                        : 'Kelola pesanan dan koleksi batik favoritmu dalam satu akun.'"></p>
            </div>

            <!-- Tab Switcher Login / Daftar -->
            <div class="grid grid-cols-2 gap-2 p-1 bg-ruang-surface rounded-xl mb-6">
                <button type="button" @click="authTab = 'login'"
                        :class="authTab === 'login' ? 'bg-white text-ruang-dark shadow-sm' : 'text-ruang-muted'"
                        class="py-2.5 rounded-lg text-xs font-bold transition">
                    Masuk Akun
                </button>
                <button type="button" @click="authTab = 'register'"
                        :class="authTab === 'register' ? 'bg-white text-ruang-dark shadow-sm' : 'text-ruang-muted'"
                        class="py-2.5 rounded-lg text-xs font-bold transition">
                    Daftar Akun Baru
                </button>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-700 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- FORM LOGIN -->
            <form x-show="authTab === 'login'"
                method="POST"
                action="{{ route('customer.login') }}"
                class="space-y-5">

                @csrf

                {{-- Header --}}
                <div class="text-center space-y-2 mb-6">
                    <h2 class="text-2xl font-semibold text-gray-900 tracking-tight">
                        Selamat Datang
                    </h2>
                    <p class="text-sm text-gray-500">
                        Masuk untuk melanjutkan ke akun Anda
                    </p>
                </div>

                {{-- Email --}}
                <div class="space-y-2">
                    <label for="login-email"
                        class="block text-sm font-medium text-gray-700">
                        Alamat Email
                    </label>

                    <input
                        id="login-email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="nama@gmail.com"
                        class="w-full px-4 py-3 text-sm text-gray-900
                            bg-white border border-gray-300 rounded-lg
                            outline-none transition-all
                            placeholder:text-gray-400
                            hover:border-gray-400
                            focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                {{-- Password --}}
                <div class="space-y-2">
                    <label for="login-password"
                        class="block text-sm font-medium text-gray-700">
                        Kata Sandi
                    </label>

                    <input
                        id="login-password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="w-full px-4 py-3 text-sm text-gray-900
                            bg-white border border-gray-300 rounded-lg
                            outline-none transition-all
                            placeholder:text-gray-400
                            hover:border-gray-400
                            focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                {{-- Login Button --}}
                <button
                    type="submit"
                    class="w-full flex items-center justify-center
                        bg-ruang-accent hover:bg-ruang-accentHover
                        text-white font-medium text-sm
                        py-3 rounded-full transition-all
                        shadow-sm hover:shadow-md">
                    Masuk
                </button>

                {{-- Divider --}}
                <div class="relative flex items-center py-2">
                    <div class="flex-grow border-t border-gray-200"></div>
                    <span class="px-4 text-xs text-gray-500 bg-white">
                        ATAU
                    </span>
                    <div class="flex-grow border-t border-gray-200"></div>
                </div>

                {{-- Google Login --}}
                <a href="{{ route('auth') }}"
                class="w-full flex items-center justify-center gap-3
                        bg-white border border-gray-300
                        hover:bg-gray-50 hover:border-gray-400
                        text-gray-700 font-medium text-sm
                        py-3 rounded-full transition-all
                        shadow-sm hover:shadow">

                    {{-- Official Google Icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="20"
                        height="20"
                        viewBox="0 0 48 48">

                        <path fill="#4285F4"
                            d="M43.6 24.5c0-1.4-.1-2.8-.4-4.1H24v7.8h11c-.5 2.5-1.9 4.6-4 6v5h6.5c3.8-3.5 6.1-8.6 6.1-14.7z"/>

                        <path fill="#34A853"
                            d="M24 44c5.5 0 10.1-1.8 13.5-4.8l-6.5-5c-1.8 1.2-4.1 1.9-7 1.9-5.3 0-9.8-3.6-11.4-8.4H5.9v5.2C9.3 39.5 16 44 24 44z"/>

                        <path fill="#FBBC05"
                            d="M12.6 27.7c-.4-1.2-.7-2.4-.7-3.7s.2-2.5.7-3.7v-5.2H5.9C4.5 17.9 3.7 21 3.7 24s.8 6.1 2.2 8.9l6.7-5.2z"/>

                        <path fill="#EA4335"
                            d="M24 11.6c3 0 5.7 1 7.8 3.1l5.8-5.8C34.1 5.6 29.5 4 24 4 16 4 9.3 8.5 5.9 15.1l6.7 5.2c1.6-4.8 6.1-8.7 11.4-8.7z"/>
                    </svg>

                    <span>Masuk dengan Google</span>
                </a>

                {{-- Footer --}}
                <p class="text-center text-xs text-gray-500 pt-2">
                    Dengan masuk, Anda menyetujui ketentuan penggunaan layanan kami.
                </p>

            </form>

            <!-- FORM DAFTAR AKUN BARU -->
            <form x-show="authTab === 'register'" method="POST" action="{{ route('customer.register') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold mb-1.5">Alamat Gmail *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@gmail.com"
                        class="w-full bg-ruang-bg border border-ruang-border rounded-xl px-4 py-3 text-sm outline-none focus:border-ruang-accent">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1.5">No HP *</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number') }}" required placeholder="ex: 085312342134"
                        class="w-full bg-ruang-bg border border-ruang-border rounded-xl px-4 py-3 text-sm outline-none focus:border-ruang-accent">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1.5">Nama Depan *</label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" required placeholder="Masukkan nama depan"
                        class="w-full bg-ruang-bg border border-ruang-border rounded-xl px-4 py-3 text-sm outline-none focus:border-ruang-accent">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1.5">Nama Belakang *</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" required placeholder="Masukkan nama belakang"
                        class="w-full bg-ruang-bg border border-ruang-border rounded-xl px-4 py-3 text-sm outline-none focus:border-ruang-accent">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1.5">Jenis Kelamin *</label>
                    <select name="gender" required class="w-full bg-ruang-bg border border-ruang-border rounded-xl px-4 py-3 text-sm bg-white">
                        <option value="">Pilih jenis kelamin</option>
                        <option value="male" @selected(old('gender') === 'male')>Pria</option>
                        <option value="female" @selected(old('gender') === 'female')>Wanita</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1.5">Kata Sandi *</label>
                    <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                        class="w-full bg-ruang-bg border border-ruang-border rounded-xl px-4 py-3 text-sm outline-none focus:border-ruang-accent">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1.5">Konfirmasi Kata Sandi *</label>
                    <input type="password" name="password_confirmation" required minlength="6" placeholder="Ulangi kata sandi"
                        class="w-full bg-ruang-bg border border-ruang-border rounded-xl px-4 py-3 text-sm outline-none focus:border-ruang-accent">
                </div>
                <button type="submit"
                        class="w-full bg-ruang-accent hover:bg-ruang-accentHover text-white font-bold text-sm py-3.5 rounded-xl transition shadow-md">
                    Daftar Akun &rarr;
                </button>
            </form>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- DRAWER PROFIL PENGGUNA (SAAT IKON USER DIKLIK SETELAH LOGIN)          -->
    <!-- ===================================================================== -->
    <div x-show="userDrawerOpen" x-cloak class="fixed inset-0 z-[70] flex justify-end bg-black/50 backdrop-blur-sm">
        <div @click.away="userDrawerOpen = false" class="bg-white w-full max-w-md h-full p-6 sm:p-8 flex flex-col justify-between shadow-2xl overflow-y-auto">
            <template x-if="currentUser">
                <div>
                    <div class="flex items-start justify-between pb-5 border-b border-ruang-border">
                        <div>
                            <p class="text-[10px] font-bold tracking-[0.15em] text-ruang-accent uppercase">PROFIL PELANGGAN</p>
                            <h3 class="text-2xl font-black mt-1" x-text="currentUser.name"></h3>
                        </div>
                        <button @click="userDrawerOpen = false" class="p-1.5 rounded-full hover:bg-ruang-surface text-xl">&times;</button>
                    </div>

                    <div class="mt-6 space-y-4">
                        <div class="bg-ruang-bg border border-ruang-border rounded-2xl p-4 space-y-3 text-xs">
                            <div>
                                <span class="text-ruang-muted block">Nama Akun</span>
                                <span class="font-bold text-ruang-dark" x-text="currentUser.name"></span>
                            </div>
                            <div>
                                <span class="text-ruang-muted block">Alamat Gmail</span>
                                <span class="font-bold text-ruang-dark" x-text="currentUser.email"></span>
                            </div>
                        </div>

                        <div class="bg-ruang-surface rounded-xl p-4 flex items-center justify-between text-xs">
                            <span class="font-semibold">Total Pesanan Selesai</span>
                            <span class="font-black text-base text-ruang-accent" x-text="orderHistory.length + ' Pesanan'"></span>
                        </div>
                        <a href="{{ route('customer.profile') }}" class="block rounded-xl border border-ruang-border px-4 py-3 text-xs font-bold hover:border-ruang-accent">Edit profil, alamat &amp; feedback &rarr;</a>
                        <a href="{{ route('customer.orders.index') }}" class="block rounded-xl border border-ruang-border px-4 py-3 text-xs font-bold hover:border-ruang-accent">Riwayat pesanan &amp; lacak resi &rarr;</a>
                    </div>
                </div>
            </template>

            <div class="space-y-2.5 pt-6 border-t border-ruang-border">
                <button @click="userDrawerOpen = false; bagDrawerOpen = true"
                        class="w-full bg-ruang-dark text-white font-bold text-xs py-3.5 rounded-xl hover:bg-ruang-accent transition">
                    Buka Tas Belanja (<span x-text="bagCount"></span>)
                </button>
                <form method="POST" action="{{ route('customer.logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full bg-red-50 text-red-600 border border-red-200 font-bold text-xs py-3 rounded-xl hover:bg-red-100 transition">
                        Keluar dari Akun
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL KONFIRMASI CHECKOUT & PEMBAYARAN (KHUSUS USER SUDAH LOGIN)      -->
    <!-- ===================================================================== -->
    <div x-show="checkoutModalOpen" x-cloak
         @click.self="checkoutModalOpen = false"
         class="fixed inset-0 z-[75] flex items-center justify-center bg-black/65 backdrop-blur-sm p-4">
        <div @click.stop
             class="bg-white w-full max-w-xl rounded-2xl p-6 sm:p-8 max-h-[92vh] overflow-y-auto shadow-2xl relative">
            <button @click="checkoutModalOpen = false"
                    class="absolute top-5 right-5 w-9 h-9 rounded-full bg-ruang-surface hover:bg-ruang-dark hover:text-white flex items-center justify-center text-lg transition">
                &times;
            </button>

            <p class="text-[10px] font-bold tracking-[0.15em] text-ruang-accent uppercase">RINGKASAN PESANAN</p>
            <h3 class="text-2xl font-black mt-1">Konfirmasi &amp; Checkout</h3>

            <template x-if="currentUser">
                <form @submit.prevent="completeOrder()" class="mt-5 space-y-4">
                    <!-- Informasi Pemesan & Alamat Pengiriman -->
                    <div class="bg-ruang-bg border border-ruang-border rounded-xl p-4 text-xs space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-ruang-accent uppercase tracking-wider text-[10px]">Data Penerima</span>
                            <span class="text-ruang-muted" x-text="currentUser.email"></span>
                        </div>
                        <p class="font-extrabold text-sm" x-text="currentUser.name"></p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-[11px] font-bold mb-1">No. WhatsApp *</label>
                                <input type="tel" required x-model="checkoutShipping.phone" placeholder="0812xxxxxxxx"
                                       class="w-full bg-white border border-ruang-border rounded-lg px-3 py-2 text-xs outline-none focus:border-ruang-accent">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold mb-1">Kota / Kabupaten *</label>
                                <input type="text" required x-model="checkoutShipping.city" placeholder="Contoh: Yogyakarta"
                                       class="w-full bg-white border border-ruang-border rounded-lg px-3 py-2 text-xs outline-none focus:border-ruang-accent">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold mb-1">Alamat Lengkap Pengiriman *</label>
                            <textarea rows="2" required x-model="checkoutShipping.address" placeholder="Nama jalan, nomor rumah, kecamatan, patokan lokasi..."
                                      class="w-full bg-white border border-ruang-border rounded-lg px-3 py-2 text-xs outline-none focus:border-ruang-accent"></textarea>
                        </div>
                    </div>

                    <!-- Daftar Baju yang Dipesan -->
                    <div class="border border-ruang-border rounded-xl p-4 space-y-2.5 max-h-40 overflow-y-auto">
                        <template x-for="(item, idx) in bag" :key="idx">
                            <div class="flex items-center justify-between text-xs">
                                <div>
                                    <span class="font-bold" x-text="item.name"></span>
                                    <span class="text-ruang-muted block" x-text="`${item.color} · Ukuran ${item.size} × ${item.qty}`"></span>
                                </div>
                                <span class="font-extrabold" x-text="'Rp' + (item.price * item.qty).toLocaleString('id-ID')"></span>
                            </div>
                        </template>
                    </div>

                    <!-- Metode Pembayaran UMKM -->
                    <div>
                        <label class="block text-xs font-bold mb-2">Metode Pembayaran</label>
                        <div class="grid grid-cols-3 gap-2 text-xs">
                            <button type="button" @click="paymentMethod = 'QRIS'"
                                    :class="paymentMethod === 'QRIS' ? 'bg-ruang-dark text-white border-ruang-dark' : 'bg-ruang-bg border-ruang-border'"
                                    class="py-2.5 px-3 rounded-xl border font-bold transition">QRIS Instan</button>
                            <button type="button" @click="paymentMethod = 'Transfer Bank'"
                                    :class="paymentMethod === 'Transfer Bank' ? 'bg-ruang-dark text-white border-ruang-dark' : 'bg-ruang-bg border-ruang-border'"
                                    class="py-2.5 px-3 rounded-xl border font-bold transition">Transfer Bank</button>
                            <button type="button" @click="paymentMethod = 'COD'"
                                    :class="paymentMethod === 'COD' ? 'bg-ruang-dark text-white border-ruang-dark' : 'bg-ruang-bg border-ruang-border'"
                                    class="py-2.5 px-3 rounded-xl border font-bold transition">COD</button>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="border-t border-ruang-border pt-3 space-y-1.5 text-xs">
                        <div class="flex justify-between text-ruang-muted">
                            <span>Subtotal Produk</span>
                            <span x-text="'Rp' + bagSubtotal.toLocaleString('id-ID')"></span>
                        </div>
                        <div class="flex justify-between text-ruang-muted">
                            <span>Ongkos Kirim</span>
                            <span x-text="bagSubtotal >= 750000 ? 'GRATIS' : 'Rp20.000'"></span>
                        </div>
                        <div class="flex justify-between text-base font-black pt-1">
                            <span>Total Pembayaran</span>
                            <span class="text-ruang-accent"
                                  x-text="'Rp' + (bagSubtotal + (bagSubtotal >= 750000 ? 0 : 20000)).toLocaleString('id-ID')"></span>
                        </div>
                    </div>

                    <button type="submit"
                            :disabled="orderSubmitting"
                            :class="orderSubmitting ? 'opacity-60 cursor-wait' : ''"
                            class="w-full bg-ruang-accent hover:bg-ruang-accentHover text-white font-bold text-sm py-4 rounded-xl transition shadow-md">
                        <span x-text="orderSubmitting ? 'Menyimpan pesanan...' : 'Buat Pesanan Sekarang →'"></span>
                    </button>
                </form>
            </template>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL MENU CARD PEMESANAN (TERBUKA SAAT KARTU BAJU DIKLIK)            -->
    <!-- ===================================================================== -->
    <div x-show="selectedProduct !== null" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 backdrop-blur-sm p-4">
        <div @click.away="if (!sizeGuideOpen) closeProductCard()"
             class="bg-white w-full max-w-5xl rounded-2xl p-6 sm:p-10 max-h-[92vh] overflow-y-auto shadow-2xl relative">

            <button @click="closeProductCard()"
                    class="absolute top-5 right-5 w-9 h-9 rounded-full bg-ruang-surface hover:bg-ruang-dark hover:text-white flex items-center justify-center text-lg transition">
                &times;
            </button>

            <template x-if="selectedProduct">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                    <!-- Kiri: Viewer Kain Interaktif -->
                    <div class="lg:col-span-6 space-y-4">
                        <div class="relative rounded-2xl overflow-hidden bg-ruang-surface aspect-square border border-ruang-border select-none"
                             @mousemove="handleZoomMove($event)"
                             @mouseleave="zoomActive = false">

                            <div class="absolute top-4 left-4 z-10 text-[11px] font-mono font-bold tracking-wider text-ruang-muted bg-white/80 backdrop-blur px-2.5 py-1 rounded">
                                STUDIO DETAIL — <span x-text="rotationAngle + '°'"></span>
                            </div>

                            <button @click="zoomActive = !zoomActive"
                                    :class="zoomActive ? 'bg-ruang-accent text-white' : 'bg-ruang-dark text-white'"
                                    class="absolute top-4 right-4 z-10 text-xs font-semibold px-3.5 py-2 rounded-lg flex items-center gap-1.5 shadow transition">
                                <span>&#128269;</span>
                                <span x-text="zoomActive ? 'Keluar zoom (2.5x)' : 'Perbesar kain'"></span>
                            </button>

                            <img :src="selectedProduct.image"
                                 :alt="selectedProduct.name"
                                 :style="zoomActive
                                    ? `transform: scale(2.5); transform-origin: ${zoomX}% ${zoomY}%;`
                                    : `transform: scale(${1 + Math.abs(Math.sin(rotationAngle * Math.PI / 180)) * 0.06}) rotateY(${rotationAngle}deg);`"
                                 class="w-full h-full object-cover transition-transform duration-150">

                            <div x-show="zoomActive" class="absolute bottom-4 left-4 bg-white/90 backdrop-blur px-3 py-1.5 rounded-lg text-xs font-medium">
                                Geser kursor untuk melihat serat katun &amp; detail motif (2.5x)
                            </div>
                        </div>

                        <div class="bg-ruang-bg p-3.5 rounded-xl border border-ruang-border flex items-center gap-4">
                            <span class="text-xs font-mono font-bold text-ruang-muted">0°</span>
                            <input type="range" min="0" max="360" x-model="rotationAngle"
                                   class="w-full accent-ruang-accent cursor-pointer">
                            <span class="text-xs font-mono font-bold text-ruang-muted">360°</span>
                        </div>
                    </div>

                    <!-- Kanan: Penjelasan Produk & Form Pemesanan -->
                    <div class="lg:col-span-6 space-y-5">
                        <div class="flex flex-wrap items-center gap-2 pr-8">
                            <span class="bg-ruang-surface text-[10px] font-bold tracking-wider uppercase px-2.5 py-1 rounded" x-text="selectedProduct.origin"></span>
                            <span class="bg-ruang-accent/10 text-ruang-accent text-[10px] font-bold tracking-wider uppercase px-2.5 py-1 rounded" x-text="selectedProduct.motif"></span>
                        </div>

                        <div>
                            <h3 class="text-2xl sm:text-3xl font-black tracking-tight" x-text="selectedProduct.name"></h3>
                            <p class="text-xs text-ruang-muted mt-1" x-text="selectedProduct.subtitle"></p>
                        </div>

                        <div class="flex items-baseline justify-between border-b border-ruang-border pb-4">
                            <span class="text-2xl font-extrabold text-ruang-dark" x-text="'Rp' + selectedProduct.price.toLocaleString('id-ID')"></span>
                            <span class="text-xs text-ruang-muted">Sudah termasuk pajak.</span>
                        </div>

                        <div class="bg-ruang-bg border border-ruang-border rounded-xl p-4 space-y-2.5">
                            <p class="text-[11px] font-bold tracking-wider uppercase text-ruang-accent">Penjelasan Baju Ini</p>
                            <p class="text-xs sm:text-sm text-ruang-dark/90 leading-relaxed" x-text="selectedProduct.description"></p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-2.5 border-t border-ruang-border text-xs">
                                <div>
                                    <span class="text-ruang-muted block">Bahan Kain:</span>
                                    <span class="font-semibold" x-text="selectedProduct.material"></span>
                                </div>
                                <div>
                                    <span class="text-ruang-muted block">Potongan (Fit):</span>
                                    <span class="font-semibold" x-text="selectedProduct.fit"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Pilih Warna -->
                        <div class="space-y-2">
                            <p class="text-xs font-bold">Pilih Warna: <span class="text-ruang-accent" x-text="modalColor"></span></p>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <template x-for="cw in selectedProduct.colorways" :key="cw.name">
                                    <button @click="modalColor = cw.name"
                                            :class="modalColor === cw.name ? 'ring-2 ring-offset-2 ring-ruang-dark bg-ruang-surface font-bold' : 'bg-white border-ruang-border'"
                                            class="flex items-center gap-2 px-3 py-1.5 rounded-lg border text-xs transition">
                                        <span class="w-4 h-4 rounded-full border border-black/15" :style="`background-color: ${cw.hex}`"></span>
                                        <span x-text="cw.name"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Pilih Ukuran -->
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-bold">Pilih Ukuran: <span class="text-ruang-accent" x-text="modalSize"></span></p>
                                <button type="button" @click.stop="sizeGuideOpen = true" class="text-xs font-semibold underline hover:text-ruang-accent">Panduan ukuran</button>
                            </div>
                            <div class="grid grid-cols-5 gap-2">
                                <template x-for="sz in selectedProduct.sizes" :key="sz">
                                    <button @click="modalSize = sz"
                                            :class="modalSize === sz ? 'bg-ruang-dark text-white border-ruang-dark' : 'bg-white text-ruang-dark border-ruang-border hover:border-ruang-dark'"
                                            class="py-2.5 rounded-lg border text-xs font-bold transition"
                                            x-text="sz"></button>
                                </template>
                            </div>
                        </div>

                        <!-- Tombol Tambah ke Tas -->
                        <div class="pt-1">
                            <button @click="addSelectedProductToBag()"
                                    class="w-full bg-ruang-accent hover:bg-ruang-accentHover text-white font-bold text-sm px-6 py-4 rounded-xl flex items-center justify-between transition shadow-md">
                                <span class="flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 7h12l1 13H5L6 7Z"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/></svg>
                                    Tambah ke Tas
                                </span>
                                <span x-text="'Rp' + selectedProduct.price.toLocaleString('id-ID')"></span>
                            </button>
                            <p class="text-center text-[11px] text-ruang-muted mt-2">Gratis ongkir min. belanja Rp750.000 &middot; Tukar ukuran mudah 14 hari</p>
                        </div>

                        <!-- Accordion Perawatan -->
                        <div class="border-t border-ruang-border pt-2" x-data="{ openCare: false }">
                            <button @click="openCare = !openCare" class="w-full flex justify-between items-center py-2 text-xs font-bold">
                                <span>Cara merawat batikmu</span>
                                <span x-text="openCare ? '−' : '+'"></span>
                            </button>
                            <p x-show="openCare" x-cloak class="text-xs text-ruang-muted pb-2 leading-relaxed" x-text="selectedProduct.care"></p>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL PANDUAN UKURAN (ISOLATED CLICK AGAR TIDAK MENUTUP MODAL PRODUK) -->
    <!-- ===================================================================== -->
    <div x-show="sizeGuideOpen" x-cloak
         @click.self="sizeGuideOpen = false"
         class="fixed inset-0 z-[60] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div @click.stop class="bg-white w-full max-w-lg rounded-2xl p-6 sm:p-8 shadow-2xl">
            <div class="flex items-start justify-between mb-6">
                <div>
                    <p class="text-[10px] font-bold tracking-[0.15em] text-ruang-accent uppercase">PANDUAN UKURAN RUANG.</p>
                    <h3 class="text-2xl font-black tracking-tight mt-1">Temukan potongan yang pas.</h3>
                </div>
                <button type="button" @click.stop="sizeGuideOpen = false" class="p-1.5 rounded-full hover:bg-ruang-surface text-xl">&times;</button>
            </div>

            <table class="w-full text-left text-xs border-collapse mb-5">
                <thead>
                    <tr class="border-b border-ruang-border text-ruang-muted">
                        <th class="py-2.5">Ukuran</th>
                        <th class="py-2.5">Lingkar Dada</th>
                        <th class="py-2.5">Panjang Baju</th>
                        <th class="py-2.5">Lebar Bahu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ruang-border">
                    @foreach($sizeChart as $row)
                        <tr :class="modalSize === '{{ $row['size'] }}' ? 'bg-ruang-surface font-bold' : ''">
                            <td class="py-3">{{ $row['size'] }}</td>
                            <td class="py-3">{{ $row['chest'] }} cm</td>
                            <td class="py-3">{{ $row['length'] }} cm</td>
                            <td class="py-3">{{ $row['shoulder'] }} cm</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p class="text-[11px] text-ruang-muted mb-5">
                Lingkar dada diukur melingkar penuh pada pakaian. Toleransi ukuran 1–2 cm karena proses jahit manual.
            </p>

            <button type="button" @click.stop="sizeGuideOpen = false" class="w-full bg-ruang-accent text-white font-bold text-sm py-3.5 rounded-xl hover:bg-ruang-accentHover transition">
                Pilih ukuran <span x-text="modalSize"></span>
            </button>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- DRAWER PANDUAN MOTIF                                                  -->
    <!-- ===================================================================== -->
    <div x-show="motifDrawerOpen" x-cloak class="fixed inset-0 z-50 flex justify-end bg-black/50 backdrop-blur-sm">
        <div @click.away="motifDrawerOpen = false" class="bg-ruang-bg w-full max-w-md h-full p-6 sm:p-8 flex flex-col justify-between overflow-y-auto shadow-2xl">
            <div>
                <div class="flex items-start justify-between mb-6">
                    <div>
                        <p class="text-[10px] font-bold tracking-[0.15em] text-ruang-accent uppercase">ARSIP BUDAYA RUANG.</p>
                        <h3 class="text-2xl font-black tracking-tight mt-1">Setiap motif punya cerita.</h3>
                        <p class="text-xs text-ruang-muted mt-1">Bukan sekadar pola, melainkan cara memandang dunia.</p>
                    </div>
                    <button @click="motifDrawerOpen = false" class="p-1.5 rounded-full hover:bg-ruang-surface text-xl">&times;</button>
                </div>

                <div class="flex gap-2 mb-6">
                    <template x-for="mKey in Object.keys(motifsData)" :key="mKey">
                        <button @click="activeMotif = mKey"
                                :class="activeMotif === mKey ? 'bg-ruang-dark text-white' : 'bg-white border border-ruang-border'"
                                class="px-3.5 py-2 rounded-lg text-xs font-bold transition"
                                x-text="mKey"></button>
                    </template>
                </div>

                <div class="bg-white rounded-2xl border border-ruang-border overflow-hidden">
                    <img :src="motifsData[activeMotif].image" :alt="activeMotif" class="w-full h-56 object-cover">
                    <div class="p-5 space-y-2">
                        <p class="text-[10px] font-bold tracking-widest text-ruang-accent uppercase" x-text="motifsData[activeMotif].origin"></p>
                        <h4 class="text-xl font-black" x-text="motifsData[activeMotif].title"></h4>
                        <p class="text-xs text-ruang-muted leading-relaxed" x-text="motifsData[activeMotif].meaning"></p>
                    </div>
                </div>
            </div>

            <button @click="motifDrawerOpen = false" class="mt-6 w-full bg-ruang-dark text-white text-xs font-bold py-3.5 rounded-xl">
                Kembali ke toko
            </button>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- DRAWER TAS BELANJA + CHECKOUT WAJIB LOGIN                             -->
    <!-- ===================================================================== -->
    <div x-show="bagDrawerOpen" x-cloak class="fixed inset-0 z-50 flex justify-end bg-black/50 backdrop-blur-sm">
        <div @click.away="bagDrawerOpen = false; pendingDeleteIndex = null" class="bg-white w-full max-w-md h-full p-6 sm:p-8 flex flex-col justify-between shadow-2xl overflow-y-auto">
            <div>
                <div class="flex items-start justify-between pb-4 border-b border-ruang-border">
                    <div>
                        <p class="text-[10px] font-bold tracking-[0.15em] text-ruang-accent uppercase">PESANANMU</p>
                        <h3 class="text-2xl font-black tracking-tight mt-0.5">Tas Belanja (<span x-text="bagCount"></span>)</h3>
                    </div>
                    <button @click="bagDrawerOpen = false; pendingDeleteIndex = null" class="p-1.5 rounded-full hover:bg-ruang-surface text-xl">&times;</button>
                </div>

                <!-- Notifikasi Konfirmasi Hapus Item -->
                <div x-show="pendingDeleteIndex !== null" x-cloak x-transition
                     class="mt-4 bg-red-50 border border-red-200 rounded-xl p-4 space-y-3">
                    <div class="flex items-start gap-2.5">
                        <span class="text-red-600 text-base leading-none">&#9888;</span>
                        <div>
                            <p class="text-xs font-extrabold text-red-900">Hapus baju ini dari tas belanja?</p>
                            <p class="text-[11px] text-red-700 mt-0.5"
                               x-text="pendingDeleteIndex !== null && bag[pendingDeleteIndex] ? `${bag[pendingDeleteIndex].name} (${bag[pendingDeleteIndex].size} · ${bag[pendingDeleteIndex].color}) akan dihapus dari pesananmu.` : ''"></p>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-2">
                        <button @click="cancelDelete()"
                                class="px-3 py-1.5 rounded-lg bg-white border border-red-200 text-xs font-bold text-ruang-dark hover:bg-ruang-surface transition">
                            Batal
                        </button>
                        <button @click="confirmDelete()"
                                class="px-3.5 py-1.5 rounded-lg bg-red-600 text-white text-xs font-bold hover:bg-red-700 transition">
                            Ya, Hapus
                        </button>
                    </div>
                </div>

                <!-- Tas Kosong -->
                <div x-show="bag.length === 0" class="py-20 text-center space-y-4">
                    <div class="w-12 h-12 mx-auto rounded-full bg-ruang-surface flex items-center justify-center text-xl">&#128717;</div>
                    <h4 class="text-xl font-extrabold">Masih ada ruang untuk gaya barumu.</h4>
                    <p class="text-xs text-ruang-muted max-w-xs mx-auto">Tas belanjamu masih kosong. Pilih baju batik favoritmu dari katalog kami.</p>
                    <a href="#katalog-produk" @click="bagDrawerOpen = false; activeCategory = 'Semua Produk'" class="inline-block bg-ruang-accent text-white text-xs font-bold px-6 py-3 rounded-xl">
                        Lihat Semua Produk &rarr;
                    </a>
                </div>

                <!-- Daftar Item di Tas -->
                <div x-show="bag.length > 0" class="mt-4 space-y-4">
                    <div class="bg-ruang-surface text-xs font-medium px-3.5 py-2.5 rounded-lg">
                        &#10003; Pilihan tepat. Sentuhan budaya yang pas untuk keseharianmu.
                    </div>

                    <template x-for="(item, index) in bag" :key="index">
                        <div :class="pendingDeleteIndex === index ? 'bg-red-50/50 border-red-200 px-3 rounded-xl' : 'border-ruang-border'"
                             class="flex gap-4 py-3 border-b transition">
                            <img :src="item.image" class="w-16 h-20 object-cover rounded-lg bg-ruang-surface">
                            <div class="flex-1">
                                <div class="flex justify-between items-start gap-2">
                                    <h4 class="text-xs font-bold" x-text="item.name"></h4>
                                    <button @click="requestDelete(index)" class="text-[11px] font-semibold text-red-600 hover:text-red-800">
                                        Hapus
                                    </button>
                                </div>
                                <p class="text-[11px] text-ruang-muted mt-0.5" x-text="item.color + ' · Ukuran ' + item.size"></p>
                                <div class="flex items-center justify-between mt-3">
                                    <span class="text-xs font-extrabold" x-text="'Rp' + (item.price * item.qty).toLocaleString('id-ID')"></span>
                                    <div class="flex items-center border border-ruang-border rounded-lg bg-white">
                                        <button @click="updateQty(index, -1)" class="px-2.5 py-1 text-xs font-bold hover:bg-ruang-surface">−</button>
                                        <span class="px-2 text-xs font-bold" x-text="item.qty"></span>
                                        <button @click="updateQty(index, 1)" class="px-2.5 py-1 text-xs font-bold hover:bg-ruang-surface">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div x-show="bag.length > 0" class="pt-4 border-t border-ruang-border space-y-3 mt-6">
                <div class="flex justify-between text-sm font-extrabold">
                    <span>Subtotal</span>
                    <span x-text="'Rp' + bagSubtotal.toLocaleString('id-ID')"></span>
                </div>
                <p class="text-[11px] text-ruang-muted" x-text="bagSubtotal >= 750000 ? 'Selamat! Kamu mendapatkan gratis ongkir.' : 'Tambah Rp' + (750000 - bagSubtotal).toLocaleString('id-ID') + ' lagi untuk gratis ongkir.'"></p>

                <!-- Tombol Checkout (Cek Login Dulu) -->
                <button @click="proceedToCheckout()"
                        class="w-full bg-ruang-accent text-white font-bold text-sm py-3.5 rounded-xl hover:bg-ruang-accentHover transition shadow-md">
                    <span x-text="currentUser ? 'Checkout Sekarang →' : 'Masuk / Daftar untuk Checkout →'"></span>
                </button>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- DRAWER WISHLIST                                                       -->
    <!-- ===================================================================== -->
    <div x-show="wishlistDrawerOpen" x-cloak x-transition class="fixed inset-0 z-[65] flex justify-end bg-black/50 backdrop-blur-sm">
        <div @click.away="wishlistDrawerOpen = false" class="bg-white w-full max-w-md h-full p-6 sm:p-8 flex flex-col shadow-2xl overflow-y-auto">
            <div class="flex items-start justify-between pb-5 border-b border-ruang-border">
                <div><p class="text-[10px] font-bold tracking-[0.15em] text-ruang-accent uppercase">PRODUK PILIHANMU</p><h3 class="text-2xl font-black mt-1">Wishlist (<span x-text="wishlist.length"></span>)</h3></div>
                <button @click="wishlistDrawerOpen = false" class="p-1.5 rounded-full hover:bg-ruang-surface text-xl">&times;</button>
            </div>
            <div x-show="wishlistProducts.length === 0" class="flex-1 flex flex-col items-center justify-center text-center py-12">
                <span class="text-4xl">♡</span><h4 class="font-extrabold text-lg mt-4">Belum ada produk tersimpan</h4><p class="text-xs text-ruang-muted mt-2 max-w-xs">Tekan ikon hati pada produk untuk menyimpannya di sini.</p>
                <button @click="wishlistDrawerOpen = false; document.getElementById('katalog-produk').scrollIntoView({behavior:'smooth'})" class="mt-5 bg-ruang-dark text-white rounded-xl px-5 py-3 text-xs font-bold">Jelajahi produk</button>
            </div>
            <div x-show="wishlistProducts.length > 0" class="flex-1 py-4 space-y-4">
                <template x-for="item in wishlistProducts" :key="item.id">
                    <div class="flex gap-4 border-b border-ruang-border pb-4">
                        <img :src="item.image" :alt="item.name" class="w-20 h-24 rounded-lg object-cover bg-ruang-surface">
                        <div class="flex-1 min-w-0"><h4 class="text-sm font-bold" x-text="item.name"></h4><p class="text-xs text-ruang-muted mt-1" x-text="item.category"></p><p class="text-sm font-extrabold mt-2" x-text="'Rp' + Number(item.price).toLocaleString('id-ID')"></p>
                            <div class="flex gap-3 mt-3"><button @click="openProductCard(item); wishlistDrawerOpen = false" class="text-xs font-bold text-ruang-accent">Lihat produk</button><button @click="toggleWishlist(item)" class="text-xs text-red-600 font-semibold">Hapus</button></div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>

<script>
    function ruangStore() {
        const baseProducts = @json($products);

        return {
            slides: @json($heroSlides),
            allProducts: baseProducts,
            motifsData: @json($motifs),
            currentSlide: 0,
            slideInterval: null,

            mobileMenuOpen: false,
            searchOpen: false,
            searchQuery: '',
            sortBy: 'default',
            showWishlistOnly: false,
            wishlistDrawerOpen: false,
            wishlist: [],

            // State Akun Pengguna & Checkout
            currentUser: @json($currentCustomer),
            registeredUsers: [],
            authModalOpen: {{ $errors->any() ? 'true' : 'false' }},
            authTab: 'login',
            userDrawerOpen: false,
            checkoutModalOpen: false,
            pendingCheckoutAfterAuth: false,
            paymentMethod: 'QRIS',
            orderHistory: [],
            orderSubmitting: false,
            loginForm: { email: '', password: '' },
            registerForm: {
                email: '',
                name: '',
                password: '',
                passwordConfirmation: ''
            },
            checkoutShipping: {
                phone: @json($currentCustomer['phone_number'] ?? ''),
                city: '',
                address: @json($currentCustomer['address'] ?? '')
            },

            // Filter Kategori Katalog Card
            activeCategory: 'Semua Produk',
            categoryTabs: ['Semua Produk', ...new Set(baseProducts.flatMap(product => product.tags))],

            // State Modal Card Pemesanan saat produk diklik
            selectedProduct: null,
            modalColor: '',
            modalSize: '',
            zoomActive: false,
            zoomX: 50,
            zoomY: 50,
            rotationAngle: 0,

            // Drawers & Modals lain
            sizeGuideOpen: false,
            motifDrawerOpen: false,
            activeMotif: 'Parang',
            bagDrawerOpen: false,

            // State Tas Belanja & Konfirmasi Hapus
            bag: [],
            pendingDeleteIndex: null,
            toast: { show: false, message: '', type: 'success', showBagAction: false },
            toastTimer: null,

            init() {
                try {
                    const savedWishlist = JSON.parse(localStorage.getItem('ruang_wishlist') || '[]');
                    this.wishlist = Array.isArray(savedWishlist) ? savedWishlist : [];

                    const savedOrders = JSON.parse(localStorage.getItem('ruang_orders') || '[]');
                    this.orderHistory = Array.isArray(savedOrders) ? savedOrders : [];
                } catch (error) {
                    this.wishlist = [];
                }

                this.$watch('wishlist', value => {
                    try { localStorage.setItem('ruang_wishlist', JSON.stringify(value)); } catch (error) {}
                });

                this.startSlideshow();
            },

            // Auto Slideshow Hero (3.5 detik per slide)
            startSlideshow() {
                this.stopSlideshow();
                if (this.slides.length <= 1) return;
                this.slideInterval = setInterval(() => {
                    this.nextSlide();
                }, 3500);
            },
            stopSlideshow() {
                if (this.slideInterval) {
                    clearInterval(this.slideInterval);
                    this.slideInterval = null;
                }
            },
            nextSlide() {
                this.currentSlide = (this.currentSlide + 1) % this.slides.length;
            },
            prevSlide() {
                this.currentSlide = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
            },
            goToSlide(idx) {
                this.currentSlide = idx;
                this.startSlideshow();
            },

            // Search dengan Backdrop Opacity
            toggleSearch() {
                this.searchOpen = !this.searchOpen;
                if (this.searchOpen) {
                    this.$nextTick(() => this.$refs.navSearch.focus());
                }
            },

            // Navigasi Akun User
            handleUserIconClick() {
                if (this.currentUser) {
                    this.userDrawerOpen = true;
                } else {
                    this.pendingCheckoutAfterAuth = false;
                    this.authTab = 'login';
                    this.authModalOpen = true;
                }
            },
            proceedToCheckout() {
                if (this.bag.length === 0) return;
                this.bagDrawerOpen = false;

                if (!this.currentUser) {
                    this.pendingCheckoutAfterAuth = true;
                    this.authTab = 'register';
                    this.authModalOpen = true;
                    this.triggerToast('Silakan daftar atau masuk akun dulu sebelum checkout.');
                    return;
                }

                this.checkoutModalOpen = true;
            },
            async completeOrder() {
                if (!this.currentUser || this.bag.length === 0 || this.orderSubmitting) return;

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                if (!csrfToken) {
                    this.triggerToast('Token keamanan tidak ditemukan. Muat ulang halaman dan coba kembali.', 'danger');
                    return;
                }

                this.orderSubmitting = true;
                try {
                    const response = await fetch('{{ route('customer.orders.store') }}', {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            items: this.bag.map(item => ({
                                product_id: item.product_id,
                                quantity: item.qty,
                                size: item.size,
                                color: item.color
                            })),
                            shipping: this.checkoutShipping,
                            payment_method: this.paymentMethod
                        })
                    });

                    let result;
                    try {
                        result = await response.json();
                    } catch (error) {
                        throw new Error('Respons checkout tidak dapat dibaca. Muat ulang halaman dan coba kembali.');
                    }

                    if (!response.ok) {
                        const validationMessage = result.errors
                            ? Object.values(result.errors).flat()[0]
                            : null;
                        throw new Error(validationMessage || result.message || 'Pesanan gagal dibuat.');
                    }

                    const newOrder = {
                        id: result.order_number,
                        date: new Date().toLocaleDateString('id-ID'),
                        items: [...this.bag],
                        shipping: { ...this.checkoutShipping },
                        total: result.total_amount,
                        paymentMethod: this.paymentMethod
                    };
                    this.orderHistory.unshift(newOrder);
                    try {
                        localStorage.setItem('ruang_orders', JSON.stringify(this.orderHistory));
                    } catch (storageError) {
                        console.warn('Pesanan tersimpan di server, tetapi riwayat lokal tidak dapat diperbarui.', storageError);
                    }

                    this.bag = [];
                    this.checkoutModalOpen = false;
                    this.triggerToast(`Pesanan ${newOrder.id} berhasil dibuat! Konfirmasi dikirim ke ${this.currentUser.email}.`);
                } catch (error) {
                    console.error('Checkout gagal:', error);
                    this.triggerToast(error.message || 'Pesanan gagal dibuat. Coba kembali.', 'danger');
                } finally {
                    this.orderSubmitting = false;
                }
            },

            get filteredProducts() {
                let products = [...this.allProducts];

                if (this.activeCategory !== 'Semua Produk') {
                    products = products.filter(p => Array.isArray(p.tags) && p.tags.includes(this.activeCategory));
                }

                if (this.searchQuery.trim()) {
                    const keyword = this.searchQuery.toLowerCase().trim();
                    products = products.filter(p => [p.name, p.category, p.motif, p.description, p.origin]
                        .filter(Boolean).some(value => String(value).toLowerCase().includes(keyword)));
                }

                if (this.showWishlistOnly) {
                    products = products.filter(p => this.wishlist.includes(p.id));
                }

                if (this.sortBy === 'lowest') products.sort((a, b) => Number(a.price) - Number(b.price));
                if (this.sortBy === 'highest') products.sort((a, b) => Number(b.price) - Number(a.price));
                if (this.sortBy === 'name') products.sort((a, b) => a.name.localeCompare(b.name, 'id'));
                return products;
            },
            get wishlistProducts() {
                return this.allProducts.filter(p => this.wishlist.includes(p.id));
            },
            isWishlisted(id) {
                return this.wishlist.includes(id);
            },
            toggleWishlist(item) {
                if (this.isWishlisted(item.id)) {
                    this.wishlist = this.wishlist.filter(id => id !== item.id);
                    this.triggerToast('Produk dihapus dari wishlist.', 'danger');
                } else {
                    this.wishlist.push(item.id);
                    this.triggerToast('Produk disimpan ke wishlist.');
                }
            },
            resetCatalogFilters() {
                this.searchQuery = '';
                this.sortBy = 'default';
                this.activeCategory = 'Semua Produk';
                this.showWishlistOnly = false;
            },
            get bagCount() {
                return this.bag.reduce((sum, item) => sum + item.qty, 0);
            },
            get bagSubtotal() {
                return this.bag.reduce((sum, item) => sum + (item.price * item.qty), 0);
            },
            triggerToast(message, type = 'success', showBagAction = false) {
                if (this.toastTimer) clearTimeout(this.toastTimer);
                this.toast = { show: true, message, type, showBagAction };
                this.toastTimer = setTimeout(() => {
                    this.toast.show = false;
                }, 4000);
            },
            openProductCard(item) {
                this.selectedProduct = item;
                this.modalColor = item.colorways[0].name;
                this.modalSize = item.sizes.includes('L') ? 'L' : item.sizes[0];
                this.zoomActive = false;
                this.rotationAngle = 0;
            },
            closeProductCard() {
                if (this.sizeGuideOpen) return;
                this.selectedProduct = null;
                this.zoomActive = false;
            },
            handleZoomMove(e) {
                if (!this.zoomActive) return;
                const rect = e.currentTarget.getBoundingClientRect();
                this.zoomX = ((e.clientX - rect.left) / rect.width) * 100;
                this.zoomY = ((e.clientY - rect.top) / rect.height) * 100;
            },
            addSelectedProductToBag() {
                if (!this.selectedProduct) return;
                const addedName = this.selectedProduct.name;
                const addedSize = this.modalSize;
                const addedColor = this.modalColor;

                const existing = this.bag.find(i =>
                    i.name === addedName &&
                    i.size === addedSize &&
                    i.color === addedColor
                );
                if (existing) {
                    existing.qty++;
                } else {
                    this.bag.push({
                        product_id: this.selectedProduct.id,
                        name: addedName,
                        color: addedColor,
                        size: addedSize,
                        price: this.selectedProduct.price,
                        qty: 1,
                        image: this.selectedProduct.image
                    });
                }

                this.closeProductCard();
                this.triggerToast(`Berhasil! ${addedName} (${addedSize}) dimasukkan ke tas.`, 'success', true);
            },
            updateQty(index, delta) {
                const nextQty = this.bag[index].qty + delta;
                if (nextQty <= 0) {
                    this.pendingDeleteIndex = index;
                } else {
                    this.bag[index].qty = nextQty;
                    if (this.pendingDeleteIndex === index) {
                        this.pendingDeleteIndex = null;
                    }
                }
            },
            requestDelete(index) {
                this.pendingDeleteIndex = index;
            },
            cancelDelete() {
                this.pendingDeleteIndex = null;
            },
            confirmDelete() {
                if (this.pendingDeleteIndex === null) return;
                const removedName = this.bag[this.pendingDeleteIndex].name;
                this.bag.splice(this.pendingDeleteIndex, 1);
                this.pendingDeleteIndex = null;
                this.triggerToast(`"${removedName}" dihapus dari Tas Belanja.`, 'danger');
            }
        }
    }
</script>
@endsection
