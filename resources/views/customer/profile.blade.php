@extends('layouts.app')

@section('title', 'Profil Saya — RUANG.')

@section('content')
@php
  $fullName  = trim($customer->first_name . ' ' . $customer->last_name);
  $initials  = strtoupper(mb_substr($customer->first_name ?? 'P', 0, 1) . mb_substr($customer->last_name ?? '', 0, 1));
  $genderLabel = ['male' => 'Laki-laki', 'female' => 'Perempuan'][$customer->gender] ?? null;

  $fields = [
    'Nama'          => $customer->first_name,
    'No. telepon'   => $customer->phone_number,
    'Alamat'        => $customer->address,
    'Jenis kelamin' => $customer->gender,
  ];
  $filled   = collect($fields)->filter()->count();
  $progress = (int) round($filled / count($fields) * 100);
  $missing  = collect($fields)->filter(fn ($v) => blank($v))->keys();
@endphp

<main class="min-h-screen bg-ruang-bg px-4 py-8 sm:px-6 sm:py-12">
  <div class="mx-auto max-w-5xl">

    <a href="{{ route('index') }}" class="inline-flex items-center gap-1 text-sm font-bold text-ruang-accent hover:underline">&larr; Kembali ke toko</a>

    {{-- Status & error --}}
    <div class="mt-4 space-y-3">
      @if(session('status'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>
      @endif
      @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>
      @endif
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[300px_1fr]">

      {{-- ========== KOLOM KIRI ========== --}}
      <aside class="space-y-6">

        {{-- Kartu identitas --}}
        <section class="rounded-2xl border border-ruang-border bg-white p-6 text-center">
          <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-ruang-accent text-2xl font-black text-white">
            {{ $initials }}
          </div>
          <h1 class="mt-4 text-xl font-black leading-tight">{{ $fullName ?: 'Pelanggan RUANG.' }}</h1>
          <p class="mt-1 break-all text-sm text-ruang-muted">{{ $customer->email }}</p>
          @if($customer->created_at)
            <p class="mt-3 text-xs text-ruang-muted">Bergabung sejak {{ $customer->created_at->translatedFormat('F Y') }}</p>
          @endif

          {{-- Kelengkapan profil --}}
          <div class="mt-5 border-t border-ruang-border pt-5 text-left">
            <div class="flex items-center justify-between text-xs font-bold">
              <span>Kelengkapan profil</span>
              <span class="{{ $progress === 100 ? 'text-green-600' : 'text-ruang-accent' }}">{{ $progress }}%</span>
            </div>
            <div class="mt-2 h-2 overflow-hidden rounded-full bg-gray-100">
              <div class="h-full rounded-full {{ $progress === 100 ? 'bg-green-500' : 'bg-ruang-accent' }}" style="width: {{ $progress }}%"></div>
            </div>
            <p class="mt-2 text-xs text-ruang-muted">
              @if($missing->isEmpty())
                Profilmu sudah lengkap, siap untuk checkout.
              @else
                Lengkapi: {{ $missing->implode(', ') }}.
              @endif
            </p>
          </div>
        </section>

        {{-- Menu akun --}}
        <nav class="overflow-hidden rounded-2xl border border-ruang-border bg-white text-sm font-bold" aria-label="Menu akun">
          <a href="{{ url()->current() }}" class="flex items-center justify-between border-b border-ruang-border bg-orange-50/60 px-5 py-4 text-ruang-accent">
            Profil saya <span aria-hidden="true">&bull;</span>
          </a>
          <a href="{{ route('customer.orders.index') }}" class="flex items-center justify-between border-b border-ruang-border px-5 py-4 hover:bg-gray-50">
            Riwayat pesanan <span aria-hidden="true" class="text-ruang-muted">&rsaquo;</span>
          </a>
          <form method="POST" action="{{ route('customer.logout') }}">
            @csrf
            <button type="submit" class="w-full px-5 py-4 text-left text-ruang-muted hover:bg-red-50 hover:text-red-600">Keluar dari akun</button>
          </form>
        </nav>
      </aside>

      {{-- ========== KOLOM KANAN ========== --}}
      <div class="space-y-6">

        {{-- Ringkasan informasi --}}
        <section class="rounded-2xl border border-ruang-border bg-white p-6 sm:p-8">
          <h2 class="text-lg font-black">Informasi akun</h2>
          <dl class="mt-5 grid gap-x-8 gap-y-5 sm:grid-cols-2">
            <div>
              <dt class="text-xs text-ruang-muted">Nama lengkap</dt>
              <dd class="mt-1 text-sm font-bold">{{ $fullName ?: '-' }}</dd>
            </div>
            <div>
              <dt class="text-xs text-ruang-muted">Email</dt>
              <dd class="mt-1 break-all text-sm font-bold">{{ $customer->email }}</dd>
            </div>
            <div>
              <dt class="text-xs text-ruang-muted">No. telepon</dt>
              <dd class="mt-1 text-sm font-bold">{{ $customer->phone_number ?: '-' }}</dd>
            </div>
            <div>
              <dt class="text-xs text-ruang-muted">Jenis kelamin</dt>
              <dd class="mt-1 text-sm font-bold">{{ $genderLabel ?: '-' }}</dd>
            </div>
            <div class="sm:col-span-2">
              <dt class="text-xs text-ruang-muted">Alamat pengiriman</dt>
              <dd class="mt-1 whitespace-pre-line text-sm font-bold">{{ $customer->address ?: 'Belum diisi' }}</dd>
            </div>
          </dl>
        </section>

        {{-- Form ubah data --}}
        <form method="POST" action="{{ route('customer.profile.update') }}" class="rounded-2xl border border-ruang-border bg-white p-6 sm:p-8">
          @csrf @method('PUT')

          <h2 class="text-lg font-black">Ubah data diri</h2>
          <p class="mt-1 text-sm text-ruang-muted">Data ini dipakai untuk mengisi otomatis saat checkout.</p>

          <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <label class="text-xs font-bold">Nama depan
              <input name="first_name" required maxlength="100" placeholder="Contoh: Maya"
                     value="{{ old('first_name', $customer->first_name) }}"
                     class="mt-1 w-full rounded-lg border border-ruang-border px-3 py-3 text-sm font-normal focus:border-ruang-accent focus:outline-none focus:ring-2 focus:ring-ruang-accent/20">
            </label>
            <label class="text-xs font-bold">Nama belakang
              <input name="last_name" maxlength="100" placeholder="Contoh: Putri"
                     value="{{ old('last_name', $customer->last_name) }}"
                     class="mt-1 w-full rounded-lg border border-ruang-border px-3 py-3 text-sm font-normal focus:border-ruang-accent focus:outline-none focus:ring-2 focus:ring-ruang-accent/20">
            </label>

            <label class="text-xs font-bold">Email
              <input value="{{ $customer->email }}" disabled
                     class="mt-1 w-full cursor-not-allowed rounded-lg border border-ruang-border bg-gray-50 px-3 py-3 text-sm font-normal text-ruang-muted">
              <span class="mt-1 block font-normal text-ruang-muted">Email tidak dapat diubah.</span>
            </label>
            <label class="text-xs font-bold">No. telepon / WhatsApp
              <input name="phone_number" type="tel" inputmode="numeric" maxlength="13" placeholder="Contoh: 081234567890"
                     value="{{ old('phone_number', $customer->phone_number) }}"
                     class="mt-1 w-full rounded-lg border border-ruang-border px-3 py-3 text-sm font-normal focus:border-ruang-accent focus:outline-none focus:ring-2 focus:ring-ruang-accent/20">
              <span class="mt-1 block font-normal text-ruang-muted">Dipakai kurir untuk menghubungi kamu.</span>
            </label>

            <label class="text-xs font-bold">Jenis kelamin
              <select name="gender"
                      class="mt-1 w-full rounded-lg border border-ruang-border px-3 py-3 text-sm font-normal focus:border-ruang-accent focus:outline-none focus:ring-2 focus:ring-ruang-accent/20">
                <option value="">Pilih jenis kelamin</option>
                <option value="male" @selected(old('gender', $customer->gender) === 'male')>Laki-laki</option>
                <option value="female" @selected(old('gender', $customer->gender) === 'female')>Perempuan</option>
              </select>
            </label>

            <label class="text-xs font-bold sm:col-span-2">Alamat lengkap
              <textarea name="address" rows="3" maxlength="2000"
                        placeholder="Nama jalan, nomor rumah, RT/RW, kecamatan, kota, dan kode pos"
                        class="mt-1 w-full rounded-lg border border-ruang-border px-3 py-3 text-sm font-normal focus:border-ruang-accent focus:outline-none focus:ring-2 focus:ring-ruang-accent/20">{{ old('address', $customer->address) }}</textarea>
            </label>
          </div>

          <div class="mt-6 flex flex-wrap items-center justify-end gap-3 border-t border-ruang-border pt-5">
            <a href="{{ route('index') }}" class="rounded-xl border border-ruang-border px-5 py-3 text-sm font-bold text-ruang-muted hover:bg-gray-50">Batal</a>
            <button type="submit" class="rounded-xl bg-ruang-accent px-6 py-3 text-sm font-bold text-white hover:opacity-90">Simpan perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>
@endsection