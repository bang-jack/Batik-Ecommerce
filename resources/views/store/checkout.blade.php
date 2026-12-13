@extends('layouts.app')

@section('title', 'Checkout — RUANG.')

@section('content')
<div x-data="checkoutPage(
  @js($products),
  @js([
    'name' => trim($customer->first_name.' '.$customer->last_name),
    'email' => $customer->email,
    'phone' => $customer->phone_number ?? '',
    'address' => $customer->address ?? '',
  ])
)" class="min-h-screen bg-ruang-bg text-ruang-dark">

  {{-- Header --}}
  <header class="sticky top-0 z-20 border-b border-ruang-border bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
      <a href="{{ route('index') }}" class="flex items-center gap-2.5 text-xl font-black tracking-tight" aria-label="Kembali ke RUANG">
        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-ruang-accent text-white">r</span>
        <span>ruang<span class="text-ruang-accent">.</span></span>
      </a>

      <div class="flex items-center gap-4">
        <span class="hidden items-center gap-1.5 rounded-full bg-ruang-bg px-3 py-1 text-xs font-semibold text-ruang-muted sm:inline-flex">
          <svg class="h-3.5 w-3.5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
          </svg>
          Checkout Aman
        </span>
        <a href="{{ route('index') }}" class="text-sm font-bold text-ruang-muted transition hover:text-ruang-accent">
          &larr; Kembali ke toko
        </a>
      </div>
    </div>
  </header>

  <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">
    {{-- Page Title --}}
    <div class="mb-8 flex flex-col justify-between gap-3 border-b border-ruang-border pb-6 sm:flex-row sm:items-end">
      <div>
        <p class="text-xs font-bold uppercase tracking-[.18em] text-ruang-accent">Pesanan RUANG.</p>
        <h1 class="mt-1.5 text-3xl font-black tracking-tight sm:text-4xl">Checkout</h1>
        <p class="mt-1.5 text-sm text-ruang-muted">Lengkapi data pembeli, alamat pengiriman, dan metode pembayaran.</p>
      </div>
      <template x-if="!orderResult && items.length > 0">
        <p class="text-xs font-semibold text-ruang-muted">
          Total <span class="font-black text-ruang-dark" x-text="totalQuantity"></span> item dalam tas belanja
        </p>
      </template>
    </div>

    {{-- Success State --}}
    <template x-if="orderResult">
      <section class="mx-auto max-w-xl rounded-2xl border border-green-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-green-50 text-green-700">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
          </svg>
        </div>
        <p class="mt-4 text-xs font-bold uppercase tracking-wider text-green-700">Pesanan berhasil dibuat</p>
        <h2 class="mt-1 text-2xl font-black tracking-tight" x-text="orderResult.order_number"></h2>
        <p class="mt-2 text-sm text-ruang-muted">Terima kasih! Pesananmu sedang kami proses dan konfirmasi akan dikirim ke kontak yang terdaftar.</p>
        <p x-show="orderResult.payment_error" x-text="orderResult.payment_error"
            class="mt-3 rounded-xl bg-amber-50 px-4 py-3 text-xs text-amber-800"></p>

        <div class="mt-6 space-y-2.5 rounded-xl bg-ruang-bg p-4 text-sm">
          <div class="flex items-center justify-between">
            <span class="text-ruang-muted">Status</span>
            <strong>Menunggu pembayaran</strong>
          </div>
          <div class="flex items-center justify-between border-t border-ruang-border pt-2.5">
            <span class="text-ruang-muted">Total pembayaran</span>
            <span class="text-base font-black text-ruang-dark" x-text="formatRupiah(orderResult.total_amount)"></span>
          </div>
        </div>

        <div class="mt-6 flex flex-wrap gap-3">
          <a :href="orderResult.order_url" class="inline-flex flex-1 items-center justify-center rounded-xl bg-ruang-dark px-5 py-3 text-sm font-bold text-white transition hover:bg-ruang-accent">
            Lihat detail pesanan
          </a>
          <a href="{{ route('index') }}" class="inline-flex items-center justify-center rounded-xl border border-ruang-border px-5 py-3 text-sm font-bold text-ruang-dark transition hover:border-ruang-accent hover:text-ruang-accent">
            Belanja lagi
          </a>
        </div>
      </section>
    </template>

    {{-- Checkout Form --}}
    <template x-if="!orderResult">
      <form @submit.prevent="submitOrder()" class="grid gap-6 lg:grid-cols-12 lg:items-start lg:gap-8">

        {{-- Left Column: Form Steps --}}
        <div class="space-y-6 lg:col-span-7">

          {{-- 01 / Data Pembeli --}}
          <section class="rounded-2xl border border-ruang-border bg-white p-5 shadow-xs sm:p-7">
            <div class="mb-5 flex items-center justify-between border-b border-ruang-border pb-4">
              <div>
                <p class="text-xs font-bold uppercase tracking-wider text-ruang-accent">01 / Data Pembeli</p>
                <h2 class="mt-1 text-lg font-black sm:text-xl">Kontak pemesan</h2>
              </div>
              <span class="rounded-lg bg-ruang-bg px-2.5 py-1 text-[11px] font-bold text-ruang-muted">Wajib</span>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
              <label class="block text-sm font-semibold">
                Nama lengkap <span class="text-red-600">*</span>
                <input type="text" x-model="buyer.name" required maxlength="200" autocomplete="name"
                       placeholder="Nama sesuai KTP / penerima"
                       class="mt-1.5 w-full rounded-xl border border-ruang-border bg-white px-4 py-2.5 text-sm font-normal outline-none transition focus:border-ruang-accent focus:ring-2 focus:ring-ruang-accent/15">
              </label>

              <label class="block text-sm font-semibold">
                Nomor WhatsApp aktif <span class="text-red-600">*</span>
                <input type="tel" x-model="buyer.phone" required maxlength="30" autocomplete="tel"
                       placeholder="0812xxxxxxxx"
                       class="mt-1.5 w-full rounded-xl border border-ruang-border bg-white px-4 py-2.5 text-sm font-normal outline-none transition focus:border-ruang-accent focus:ring-2 focus:ring-ruang-accent/15">
              </label>

              <label class="block text-sm font-semibold sm:col-span-2">
                Email <span class="font-normal text-ruang-muted">(opsional, untuk bukti pesanan)</span>
                <input type="email" x-model="buyer.email" maxlength="255" autocomplete="email"
                       placeholder="nama@email.com"
                       class="mt-1.5 w-full rounded-xl border border-ruang-border bg-white px-4 py-2.5 text-sm font-normal outline-none transition focus:border-ruang-accent focus:ring-2 focus:ring-ruang-accent/15">
              </label>
            </div>
          </section>

          {{-- 02 / Pengiriman (Alamat Lengkap UMKM Standar) --}}
          <section class="rounded-2xl border border-ruang-border bg-white p-5 shadow-xs sm:p-7">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-2 border-b border-ruang-border pb-4">
              <div>
                <p class="text-xs font-bold uppercase tracking-wider text-ruang-accent">02 / Pengiriman</p>
                <h2 class="mt-1 text-lg font-black sm:text-xl">Alamat lengkap tujuan</h2>
              </div>
              {{-- Label Alamat --}}
              <div class="flex items-center gap-1.5">
                <template x-for="labelOption in ['Rumah', 'Kantor', 'Kos']" :key="labelOption">
                  <button type="button"
                          @click="shipping.label = labelOption"
                          :class="shipping.label === labelOption ? 'border-ruang-dark bg-ruang-dark text-white' : 'border-ruang-border bg-white text-ruang-muted hover:border-ruang-accent'"
                          class="rounded-lg border px-3 py-1 text-xs font-bold transition"
                          x-text="labelOption"></button>
                </template>
              </div>
            </div>

            {{-- Opsi Penerima Berbeda (Kirim sebagai kado / dropship) --}}
            <label class="mb-5 flex cursor-pointer items-center gap-2.5 rounded-xl bg-ruang-bg px-4 py-3 text-xs font-semibold text-ruang-dark">
              <input type="checkbox" x-model="shipping.sameAsBuyer" class="accent-ruang-accent">
              <span>Nama &amp; nomor penerima sama dengan data pembeli</span>
            </label>

            <div x-show="!shipping.sameAsBuyer" x-transition class="mb-4 grid gap-4 rounded-xl border border-dashed border-ruang-border p-4 sm:grid-cols-2">
              <label class="block text-sm font-semibold">
                Nama penerima <span class="text-red-600">*</span>
                <input type="text" x-model="shipping.recipientName" :required="!shipping.sameAsBuyer" maxlength="150"
                       placeholder="Nama penerima paket"
                       class="mt-1.5 w-full rounded-xl border border-ruang-border bg-white px-4 py-2.5 text-sm font-normal outline-none transition focus:border-ruang-accent focus:ring-2 focus:ring-ruang-accent/15">
              </label>
              <label class="block text-sm font-semibold">
                WhatsApp / HP penerima <span class="text-red-600">*</span>
                <input type="tel" x-model="shipping.recipientPhone" :required="!shipping.sameAsBuyer" maxlength="30"
                       placeholder="0812xxxxxxxx"
                       class="mt-1.5 w-full rounded-xl border border-ruang-border bg-white px-4 py-2.5 text-sm font-normal outline-none transition focus:border-ruang-accent focus:ring-2 focus:ring-ruang-accent/15">
              </label>
            </div>

            <div class="space-y-4">
                <div class="relative" @click.outside="destinationResults = []">
                    <label class="block text-sm font-semibold">
                    Kelurahan / Kecamatan / Kode Pos <span class="text-red-600">*</span>
                    <input type="text" x-model="destinationQuery" @input.debounce.400ms="searchDestination()" autocomplete="off"
                            placeholder="Ketik min. 3 huruf, contoh: caturtunggal atau 55281"
                            class="mt-1.5 w-full rounded-xl border border-ruang-border bg-white px-4 py-2.5 text-sm font-normal outline-none transition focus:border-ruang-accent focus:ring-2 focus:ring-ruang-accent/15">
                    </label>
                    <p x-show="searchingDestination" class="mt-1 text-xs text-ruang-muted">Mencari lokasi...</p>
                    <p x-show="destinationError" x-text="destinationError" class="mt-1 text-xs text-red-700"></p>
                    <p x-show="shipping.destination" class="mt-1 text-xs font-semibold text-green-700">✓ Tujuan dipilih</p>
                    <ul x-show="destinationResults.length" class="absolute z-10 mt-1 max-h-60 w-full overflow-y-auto rounded-xl border border-ruang-border bg-white shadow-lg">
                    <template x-for="d in destinationResults" :key="d.id">
                        <li><button type="button" @click="selectDestination(d)" class="w-full px-4 py-2.5 text-left text-sm hover:bg-ruang-bg" x-text="d.label"></button></li>
                    </template>
                    </ul>
                </div>

                <label class="block text-sm font-semibold">
                    Alamat lengkap (Jalan, No. Rumah, RT/RW, Blok) <span class="text-red-600">*</span>
                    <textarea x-model="shipping.street" required maxlength="1000" rows="3" autocomplete="street-address"
                            placeholder="Contoh: Jl. Kaliurang KM 6,5 No. 14, RT 03/RW 02"
                            class="mt-1.5 w-full resize-y rounded-xl border border-ruang-border bg-white px-4 py-2.5 text-sm font-normal outline-none transition focus:border-ruang-accent focus:ring-2 focus:ring-ruang-accent/15"></textarea>
                </label>

                <label class="block text-sm font-semibold">
                    Patokan / Catatan untuk kurir <span class="font-normal text-ruang-muted">(opsional)</span>
                    <input type="text" x-model="shipping.landmark" maxlength="255"
                        class="mt-1.5 w-full rounded-xl border border-ruang-border bg-white px-4 py-2.5 text-sm font-normal outline-none transition focus:border-ruang-accent focus:ring-2 focus:ring-ruang-accent/15">
                </label>

                {{-- Layanan pengiriman --}}
                <div x-show="shipping.destination">
                    <p class="text-sm font-semibold">Layanan pengiriman <span class="text-red-600">*</span></p>
                    <p x-show="loadingOptions" class="mt-1 text-xs text-ruang-muted">Menghitung ongkos kirim...</p>
                    <p x-show="optionsError" x-text="optionsError" class="mt-1 text-xs text-red-700"></p>
                    <div class="mt-2 grid gap-2">
                    <template x-for="opt in shippingOptions" :key="opt.courier + opt.service">
                        <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border p-3 text-sm"
                            :class="isSelectedOption(opt) ? 'border-ruang-dark ring-1 ring-ruang-dark' : 'border-ruang-border'">
                        <span class="flex items-center gap-2.5">
                            <input type="radio" name="shipping_option" class="accent-ruang-accent" :checked="isSelectedOption(opt)" @change="shipping.option = opt">
                            <span>
                            <strong x-text="opt.courier"></strong> <span class="text-ruang-muted" x-text="opt.service"></span>
                            <span class="block text-xs text-ruang-muted" x-text="opt.etd ? 'Estimasi ' + opt.etd : ''"></span>
                            </span>
                        </span>
                        <strong x-text="formatRupiah(opt.cost)"></strong>
                        </label>
                    </template>
                    </div>
                </div>
            </div>

            {{-- Preview Ringkasan Alamat --}}
            <div x-show="formattedAddressPreview" class="mt-5 rounded-xl border border-ruang-border bg-ruang-bg p-4 text-xs leading-relaxed">
              <p class="font-bold uppercase tracking-wider text-ruang-muted">Pratinjau alamat pengiriman</p>
              <p class="mt-1.5 font-semibold text-ruang-dark" x-text="formattedAddressPreview"></p>
            </div>
          </section>

          {{-- 03 / Pembayaran --}}
          <section hidden class="rounded-2xl border border-ruang-border bg-white p-5 shadow-xs sm:p-7">
            <div class="mb-5 border-b border-ruang-border pb-4">
              <p class="text-xs font-bold uppercase tracking-wider text-ruang-accent">03 / Pembayaran</p>
              <h2 class="mt-1 text-lg font-black sm:text-xl">Pilih metode pembayaran</h2>
            </div>


            <div
                x-data="{
                    methods: @js($methods_data),
                    selectedMethod: null,
                    isOpen: false,

                    selectMethod(method) {
                        this.selectedMethod = method;
                        this.payment.method = method;   // state induk (checkoutPage)
                        this.isOpen = false;
                    }
                }"
                class="relative"
            >
                {{-- Selected Method Preview --}}
                <label class="mb-2 block text-sm font-medium text-ruang-dark">
                    Metode Pembayaran
                </label>

                <button
                    type="button"
                    @click="isOpen = !isOpen"
                    @click.outside="isOpen = false"
                    class="flex w-full items-center justify-between rounded-xl border border-ruang-border bg-white p-4 text-left transition hover:border-ruang-accent"
                    :class="isOpen ? 'border-ruang-dark ring-1 ring-ruang-dark' : ''"
                >
                    <div class="flex items-center gap-3">

                        {{-- Selected Logo --}}
                        <template x-if="selectedMethod">
                            <img
                                :src="selectedMethod.logo_url"
                                :alt="selectedMethod.display_name"
                                class="h-10 w-10 rounded-lg object-contain"
                            >
                        </template>

                        {{-- Placeholder --}}
                        <template x-if="!selectedMethod">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-ruang-bg">
                                <span class="text-xs text-ruang-muted">PAY</span>
                            </div>
                        </template>

                        {{-- Selected Name --}}
                        <div>
                            <p
                                class="text-sm font-semibold text-ruang-dark"
                                x-text="selectedMethod?.display_name ?? 'Pilih metode pembayaran (opsional)'"
                            ></p>

                            <p
                                class="text-xs text-ruang-muted"
                                x-text="selectedMethod ? selectedMethod.payment_type.toUpperCase() : 'Belum dipilih'"
                            ></p>
                        </div>
                    </div>

                    <svg
                        class="h-5 w-5 text-ruang-muted transition"
                        :class="isOpen ? 'rotate-180' : ''"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M19 9l-7 7-7-7"
                        />
                    </svg>
                </button>

                {{-- Dropdown Options --}}
                <div
                    x-show="isOpen"
                    x-transition
                    @click.outside="isOpen = false"
                    class="absolute z-30 mt-2 w-full overflow-hidden rounded-xl border border-ruang-border bg-white shadow-lg"
                    style="display: none;"
                >
                    <template x-for="method in methods" :key="method.payment_type + method.bank_code">

                        <button
                            type="button"
                            @click="selectMethod(method)"
                            class="flex w-full items-center justify-between border-b border-ruang-border p-4 text-left transition last:border-0 hover:bg-ruang-bg"
                            :class="selectedMethod === method ? 'bg-ruang-bg' : ''"
                        >
                            <div class="flex items-center gap-3">

                                <img
                                    :src="method.logo_url"
                                    :alt="method.display_name"
                                    class="h-10 w-10 rounded-lg object-contain"
                                >

                                <div>
                                    <p
                                        class="text-sm font-semibold text-ruang-dark"
                                        x-text="method.display_name"
                                    ></p>

                                    <p
                                        class="text-xs text-ruang-muted"
                                        x-text="method.payment_type.toUpperCase()"
                                    ></p>
                                </div>
                            </div>

                            <svg
                                x-show="selectedMethod === method"
                                class="h-5 w-5 text-ruang-accent"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 13l4 4L19 7"
                                />
                            </svg>
                        </button>

                    </template>
                </div>

                <input
                    type="hidden"
                    name="payment_type"
                    :value="selectedMethod?.payment_type ?? ''"
                    required
                >

                <input
                    type="hidden"
                    name="channel_code"
                    :value="selectedMethod?.bank_code ?? ''"
                >

            </div>

            <p class="mt-4 rounded-xl bg-amber-50 px-4 py-3 text-xs leading-relaxed text-amber-800">
              Catatan: Pembayaran akan diproses setelah pesanan dibuat.
            </p>
          </section>
        </div>

        {{-- Right Column: Sticky Order Summary --}}
        <aside class="lg:sticky lg:top-24 lg:col-span-5">
          <section class="rounded-2xl border border-ruang-border bg-white p-5 shadow-xs sm:p-7">
            <div class="mb-5 border-b border-ruang-border pb-4">
              <p class="text-xs font-bold uppercase tracking-wider text-ruang-accent">04 / Ringkasan</p>
              <h2 class="mt-1 text-lg font-black sm:text-xl">Pesananmu</h2>
            </div>

            <p x-show="message" x-text="message" role="alert" class="mb-4 rounded-xl border border-red-200 bg-red-50 p-3.5 text-sm text-red-700"></p>

            <template x-if="items.length === 0">
              <div class="rounded-xl bg-ruang-bg p-5 text-center text-sm text-ruang-muted">
                <p>Tas belanjamu masih kosong.</p>
                <a href="{{ route('index') }}" class="mt-2 inline-block font-bold text-ruang-accent underline">Kembali ke toko untuk memilih produk</a>
              </div>
            </template>

            {{-- Item List --}}
            <div x-show="items.length > 0" class="max-h-96 space-y-4 overflow-y-auto pr-1">
              <template x-for="(item, index) in items" :key="`${item.product_id}-${item.color}-${item.size}`">
                <article class="flex gap-3.5 border-b border-ruang-border pb-4 last:border-b-0 last:pb-0">
                  <img :src="product(item)?.image || item.image"
                       :alt="product(item)?.name || item.name"
                       class="h-20 w-16 shrink-0 rounded-xl border border-ruang-border bg-ruang-bg object-cover">

                  <div class="min-w-0 flex-1">
                    <div class="flex items-start justify-between gap-2">
                      <p class="truncate text-sm font-bold" x-text="product(item)?.name || item.name || 'Produk tidak tersedia'"></p>
                      <button type="button" @click="removeItem(index)" class="shrink-0 text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                    </div>

                    <p class="mt-1 inline-block rounded-md bg-ruang-bg px-2 py-0.5 text-xs text-ruang-muted"
                       x-text="`${item.color} · Ukuran ${item.size}`"></p>

                    <p x-show="itemError(item)" class="mt-1 text-xs font-medium text-red-700" x-text="itemError(item)"></p>

                    <div class="mt-2.5 flex items-center justify-between gap-2">
                      <div class="inline-flex items-center rounded-lg border border-ruang-border bg-white">
                        <button type="button" @click="changeQuantity(index, -1)" :aria-label="`Kurangi ${item.name}`"
                                class="flex h-7 w-7 items-center justify-center text-sm font-bold text-ruang-dark transition hover:bg-ruang-bg">−</button>
                        <span class="min-w-7 text-center text-xs font-bold" x-text="item.qty"></span>
                        <button type="button" @click="changeQuantity(index, 1)" :aria-label="`Tambah ${item.name}`"
                                :disabled="item.qty >= (product(item)?.stock || 0)"
                                class="flex h-7 w-7 items-center justify-center text-sm font-bold text-ruang-dark transition hover:bg-ruang-bg disabled:opacity-40">+</button>
                      </div>
                      <strong class="text-sm font-black" x-text="formatRupiah((product(item)?.price || 0) * item.qty)"></strong>
                    </div>
                  </div>
                </article>
              </template>
            </div>

            {{-- Cost Breakdown --}}
            <div class="mt-5 space-y-2.5 border-t border-ruang-border pt-4 text-sm">
              <div class="flex justify-between text-ruang-muted">
                <span>Subtotal produk</span>
                <span class="font-medium text-ruang-dark" x-text="formatRupiah(subtotal)"></span>
              </div>
              <div class="flex justify-between text-ruang-muted">
                <span>Voucher / diskon</span>
                <span>Rp0</span>
              </div>
              <div class="flex justify-between text-ruang-muted">
                <span>Ongkos kirim</span>
                <span x-text="shipping.option ? formatRupiah(shippingCost) : 'Pilih layanan'"></span>
              </div>
              <div class="flex justify-between text-ruang-muted">
                <span>Biaya layanan</span>
                <span>Rp0</span>
              </div>

              <div class="flex items-center justify-between border-t border-ruang-border pt-3.5 text-base font-black">
                <span>Total akhir</span>
                <span class="text-lg" x-text="formatRupiah(subtotal + shippingCost)"></span>
              </div>

              <p x-show="subtotal > 0 && subtotal < 750000" class="rounded-lg bg-ruang-bg px-3 py-2 text-xs text-ruang-muted">
                Belanja <strong class="text-ruang-dark" x-text="formatRupiah(750000 - subtotal)"></strong> lagi untuk mendapatkan <strong class="text-green-700">Gratis Ongkir</strong>.
              </p>
            </div>

            {{-- Confirmation & Submit --}}
            <label class="mt-5 flex cursor-pointer items-start gap-2.5 text-xs leading-relaxed text-ruang-muted">
              <input type="checkbox" x-model="termsAccepted" required class="mt-0.5 accent-ruang-accent">
              <span>Saya memastikan detail produk, nomor WhatsApp, dan alamat pengiriman sudah benar.</span>
            </label>

            <button type="submit" :disabled="submitting || !canSubmit"
                    class="mt-5 w-full rounded-xl bg-ruang-accent px-5 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-ruang-accentHover disabled:cursor-not-allowed disabled:opacity-50">
              <span x-text="submitting ? 'Menyimpan pesanan...' : 'Buat pesanan sekarang'"></span>
            </button>

            <p class="mt-3 text-center text-xs text-ruang-muted">
              Butuh ubah pesanan? <a href="{{ route('index') }}" class="font-bold text-ruang-accent underline">Kembali ke toko</a>
            </p>
          </section>
        </aside>
      </form>
    </template>
  </main>
</div>

<script>
  function checkoutPage(products, initialCustomer) {
    return {
      products,
      items: [],
      buyer: { name: initialCustomer.name || '', email: initialCustomer.email || '', phone: initialCustomer.phone || '' },
      shipping: {
        label: 'Rumah', sameAsBuyer: true, recipientName: '', recipientPhone: '',
        street: initialCustomer.address || '', landmark: '',
        destination: null,   // {id, label, ...} dari Search Destination
        option: null         // {courier, service, cost, etd}
      },
      destinationQuery: '', destinationResults: [], searchingDestination: false, destinationError: '',
      shippingOptions: [], loadingOptions: false, optionsError: '',
      payment: { method: null },
      termsAccepted: false,
      submitting: false,
      message: '',
      orderResult: null,

      init() {
        try {
          const saved = JSON.parse(localStorage.getItem('ruang_bag') || '[]');
          if (!Array.isArray(saved)) throw new Error('Format tas belanja tidak valid.');
          this.items = saved.filter(item => item && Number.isInteger(Number(item.product_id)) && Number.isInteger(Number(item.qty)) && Number(item.qty) > 0);
        } catch (error) {
          this.message = 'Tas belanja tidak dapat dibaca. Kembali ke toko dan coba lagi.';
        }
      },

      /* ---- helper request (CSRF + JSON + pesan error seragam) ---- */
      async request(url, options = {}) {
        const response = await fetch(url, {
          credentials: 'same-origin',
          ...options,
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            ...(options.headers || {})
          }
        });
        const result = await response.json().catch(() => ({}));
        if (!response.ok) {
          const validationMessage = result.errors ? Object.values(result.errors).flat()[0] : null;
          throw new Error(validationMessage || result.message || 'Permintaan gagal.');
        }
        return result;
      },

      /* ---- keranjang ---- */
      product(item) { return this.products[item.product_id] || null; },
      itemError(item) {
        const product = this.product(item);
        if (!product) return 'Produk sudah tidak tersedia. Hapus item ini untuk melanjutkan.';
        if (item.qty > product.stock) return 'Jumlah melebihi stok yang tersedia.';
        return '';
      },
      saveBag() {
        try { localStorage.setItem('ruang_bag', JSON.stringify(this.items)); }
        catch (error) { this.message = 'Tas belanja tidak dapat disimpan di browser ini.'; }
      },
      changeQuantity(index, delta) {
        const next = Number(this.items[index].qty) + delta;
        if (next < 1) return this.removeItem(index);
        this.items[index].qty = next;
        this.saveBag();
        this.loadShippingOptions();   // berat berubah -> hitung ulang ongkir
      },
      removeItem(index) {
        this.items.splice(index, 1);
        this.saveBag();
        this.loadShippingOptions();
      },
      get totalQuantity() { return this.items.reduce((sum, item) => sum + Number(item.qty || 0), 0); },
      get subtotal() { return this.items.reduce((sum, item) => sum + ((this.product(item)?.price || 0) * item.qty), 0); },
      get shippingCost() { return this.shipping.option ? Number(this.shipping.option.cost) : 0; },

      /* ---- tujuan & ongkir ---- */
      isSelectedOption(opt) {
        return !!this.shipping.option && this.shipping.option.courier === opt.courier && this.shipping.option.service === opt.service;
      },
      async searchDestination() {
        const q = this.destinationQuery.trim();
        // Pengguna mengetik ulang -> pilihan sebelumnya tidak berlaku
        if (this.shipping.destination && q !== this.shipping.destination.label) {
          this.shipping.destination = null; this.shipping.option = null; this.shippingOptions = [];
        }
        this.destinationError = '';
        if (q.length < 3) { this.destinationResults = []; return; }
        this.searchingDestination = true;
        try {
          const result = await this.request(`{{ route('customer.shipping.destinations') }}?keyword=${encodeURIComponent(q)}`);
          this.destinationResults = result.data || [];
          if (!this.destinationResults.length) this.destinationError = 'Lokasi tidak ditemukan. Coba nama kelurahan, kecamatan, atau kode pos.';
        } catch (error) {
          this.destinationError = error.message;
        } finally {
          this.searchingDestination = false;
        }
      },
      selectDestination(destination) {
        this.shipping.destination = destination;
        this.destinationQuery = destination.label;
        this.destinationResults = [];
        this.loadShippingOptions();
      },
      async loadShippingOptions() {
        this.shipping.option = null; this.shippingOptions = []; this.optionsError = '';
        if (!this.shipping.destination || !this.items.length) return;
        this.loadingOptions = true;
        try {
          const result = await this.request('{{ route('customer.shipping.options') }}', {
            method: 'POST',
            body: JSON.stringify({
              destination_id: this.shipping.destination.id,
              items: this.items.map(i => ({ product_id: i.product_id, quantity: i.qty }))
            })
          });
          this.shippingOptions = result.options || [];
          if (!this.shippingOptions.length) this.optionsError = 'Belum ada layanan pengiriman untuk tujuan ini.';
        } catch (error) {
          this.optionsError = error.message;
        } finally {
          this.loadingOptions = false;
        }
      },

      /* ---- alamat ---- */
      get activeRecipientPhone() {
        const raw = (!this.shipping.sameAsBuyer && this.shipping.recipientPhone.trim()) ? this.shipping.recipientPhone : this.buyer.phone;
        return raw.replace(/[\s-]/g, '');   // RajaOngkir: diawali 0/62, tanpa spasi atau +
      },
      get streetAddress() {
        const landmark = this.shipping.landmark.trim();
        return this.shipping.street.trim() + (landmark ? ` (Patokan: ${landmark})` : '');
      },
      get formattedAddressPreview() {
        const d = this.shipping.destination;
        if (!d || !this.shipping.street.trim()) return '';
        const recipient = (!this.shipping.sameAsBuyer && this.shipping.recipientName.trim())
          ? ` Penerima: ${this.shipping.recipientName.trim()} (${this.activeRecipientPhone}) — ` : ' ';
        return `[${this.shipping.label}]${recipient}${this.streetAddress}, ${d.label}`;
      },
      get canSubmit() {
        return this.items.length > 0
          && this.items.every(item => !this.itemError(item))
          && !!this.shipping.destination && !!this.shipping.option;
      },

      /* ---- submit ---- */
      async submitOrder() {
        if (this.submitting || !this.canSubmit) return;
        this.submitting = true;
        this.message = '';
        try {
          const result = await this.request('{{ route('customer.orders.store') }}', {
            method: 'POST',
            body: JSON.stringify({
              items: this.items.map(item => ({ product_id: item.product_id, quantity: item.qty, size: item.size, color: item.color })),
              buyer: { name: this.buyer.name.trim(), email: this.buyer.email.trim() || null },
              shipping: {
                phone: this.activeRecipientPhone,
                recipient_name: this.shipping.sameAsBuyer ? this.buyer.name.trim() : this.shipping.recipientName.trim(),
                destination_id: this.shipping.destination.id,
                destination_label: this.shipping.destination.label,
                address: this.streetAddress,
                courier: this.shipping.option.courier,
                service: this.shipping.option.service
              },
              payment_type: this.payment.method?.payment_type || null,
              channel_code: this.payment.method?.bank_code || null,
              terms_accepted: this.termsAccepted
            })
          });
          this.orderResult = result;
          if (result.payment) { window.location.href = result.order_url; return; }   // langsung ke instruksi bayar
          this.items = [];
          localStorage.removeItem('ruang_bag');
        } catch (error) {
          this.message = error.message || 'Pesanan gagal dibuat. Silakan coba kembali.';
        } finally {
          this.submitting = false;
        }
      }
    };
  }
  function formatRupiah(amount) { return 'Rp' + Number(amount).toLocaleString('id-ID'); }
</script>
@endsection
