@extends('layouts.app')

@section('title', 'Profil Pelanggan — RUANG.')

@section('content')
  <main class="min-h-screen bg-ruang-bg px-5 py-10">
    <div class="max-w-3xl mx-auto">
      <a href="{{ route('index') }}" class="text-sm font-bold text-ruang-accent">&larr; Kembali ke toko</a>
      <div class="flex flex-wrap justify-between items-end gap-4 mt-4 mb-8">
        <div><p class="text-xs uppercase tracking-widest text-ruang-accent font-bold">Akun pelanggan</p><h1 class="text-3xl font-black mt-1">Profil &amp; Feedback</h1></div>
        <a href="{{ route('customer.orders.index') }}" class="rounded-xl bg-ruang-dark px-5 py-3 text-white text-sm font-bold">Riwayat Pesanan</a>
      </div>
      @if(session('status'))<div class="mb-5 rounded-xl bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>@endif
      @if($errors->any())<div class="mb-5 rounded-xl bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>@endif
      <form method="POST" action="{{ route('customer.profile.update') }}" class="bg-white rounded-2xl border border-ruang-border p-6 sm:p-8">
        @csrf @method('PUT')
        <h2 class="text-lg font-black mb-5">Data diri &amp; alamat pengiriman</h2>
        <div class="grid sm:grid-cols-2 gap-4">
          <label class="text-xs font-bold">Nama depan<input class="mt-1 w-full rounded-lg border border-ruang-border px-3 py-3 font-normal" name="first_name" placeholder="Contoh: Maya" required maxlength="100" value="{{ old('first_name', $customer->first_name) }}"></label>
          <label class="text-xs font-bold">Nama belakang<input class="mt-1 w-full rounded-lg border border-ruang-border px-3 py-3 font-normal" name="last_name" placeholder="Contoh: Putri" maxlength="100" value="{{ old('last_name', $customer->last_name) }}"></label>
          <label class="text-xs font-bold">Email<input class="mt-1 w-full rounded-lg border border-ruang-border px-3 py-3 font-normal bg-gray-50" value="{{ $customer->email }}" placeholder="nama@email.com" disabled></label>
          <label class="text-xs font-bold">No. telepon<input class="mt-1 w-full rounded-lg border border-ruang-border px-3 py-3 font-normal" name="phone_number" maxlength="13" placeholder="Contoh: 081234567890" value="{{ old('phone_number', $customer->phone_number) }}"></label>
          <label class="text-xs font-bold sm:col-span-2">Alamat lengkap<textarea class="mt-1 w-full rounded-lg border border-ruang-border px-3 py-3 font-normal" name="address" rows="3" maxlength="2000" placeholder="Nama jalan, nomor rumah, kecamatan, kota, dan kode pos">{{ old('address', $customer->address) }}</textarea></label>
          <label class="text-xs font-bold">Jenis kelamin
            <select class="mt-1 w-full rounded-lg border border-ruang-border px-3 py-3 font-normal" name="gender"><option value="">Pilih jenis kelamin</option><option value="male" @selected(old('gender', $customer->gender) === 'male')>Laki-laki</option><option value="female" @selected(old('gender', $customer->gender) === 'female')>Perempuan</option></select>
          </label>
        </div>
        <button class="mt-5 rounded-xl bg-ruang-accent px-5 py-3 text-sm font-bold text-white">Simpan Profil</button>
      </form>

      <form method="POST" action="{{ route('customer.testimonials.store') }}" class="mt-6 bg-white rounded-2xl border border-ruang-border p-6 sm:p-8">
        @csrf
        <h2 class="text-lg font-black mb-1">Bagikan pengalaman belanjamu</h2>
        <p class="text-sm text-ruang-muted mb-5">Testimoni ditampilkan setelah ditinjau admin.</p>
        <label class="block text-xs font-bold mb-1" for="category">Jenis feedback</label>
        <select id="category" name="category" required class="mb-4 w-full rounded-lg border border-ruang-border px-3 py-3 text-sm sm:max-w-xs">
          <option value="" disabled>Pilih jenis feedback</option>
          <option value="umum" @selected(old('category', 'umum') === 'umum')>Umum</option>
          <option value="produk" @selected(old('category') === 'produk')>Produk</option>
          <option value="pengiriman" @selected(old('category') === 'pengiriman')>Pengiriman</option>
        </select>
        <fieldset class="mb-4">
          <legend class="block text-xs font-bold mb-2">Rating</legend>
          <div class="flex flex-row-reverse justify-end gap-1 text-3xl star-rating" aria-label="Pilih rating">
            @for($rating = 5; $rating >= 1; $rating--)
              <input class="sr-only" type="radio" id="rating-{{ $rating }}" name="rating" value="{{ $rating }}" @checked(old('rating', 5) == $rating) required />
              <label for="rating-{{ $rating }}" title="{{ $rating }} bintang">★</label>
            @endfor
          </div>
        </fieldset>
        <label class="block text-xs font-bold mb-1" for="message">Feedback</label>
        <textarea id="message" name="message" rows="4" minlength="10" maxlength="2000" required class="w-full rounded-lg border border-ruang-border px-3 py-3 text-sm" placeholder="Ceritakan pengalamanmu, saran, atau kendala yang kamu alami...">{{ old('message') }}</textarea>
        @error('message')<small class="text-red-600">{{ $message }}</small>@enderror
        <button class="mt-4 rounded-xl bg-ruang-dark px-5 py-3 text-sm font-bold text-white">Kirim Feedback</button>
      </form>
    </div>
  </main>
@endsection

@push('styles')
<style>
  .star-rating label, .order-star-rating label { color: #d6d6d6; cursor: pointer; transition: color .15s ease; }
  .star-rating input:checked ~ label, .star-rating label:hover,
  .star-rating label:hover ~ label,
  .order-star-rating input:checked ~ label, .order-star-rating label:hover,
  .order-star-rating label:hover ~ label { color: #f59e0b; }
</style>
@endpush
