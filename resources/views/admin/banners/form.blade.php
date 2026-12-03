@extends('layouts.admin')

@section('page-title', $banner ? 'Edit Banner' : 'Tambah Banner')

@section('content')
  <div class="title-wrapper pt-30 mb-20"><h2>{{ $banner ? 'Edit Banner' : 'Tambah Banner' }}</h2></div>
  <form method="POST" enctype="multipart/form-data" action="{{ $banner ? route('admin.banners.update', $banner) : route('admin.banners.store') }}">
    @csrf @if($banner) @method('PUT') @endif
    <div class="card-style mb-30">
      <div class="input-style-1"><label for="title">Judul utama</label><input id="title" name="title" value="{{ old('title', $banner?->title) }}" placeholder="Contoh: Koleksi Batik Terbaru" required>@error('title')<small class="text-danger">{{ $message }}</small>@enderror</div>
      <div class="input-style-1"><label for="eyebrow">Teks kecil di atas judul</label><input id="eyebrow" name="eyebrow" value="{{ old('eyebrow', $banner?->eyebrow) }}" placeholder="Contoh: EDISI TERBATAS">@error('eyebrow')<small class="text-danger">{{ $message }}</small>@enderror</div>
      <div class="input-style-1"><label for="description">Deskripsi</label><textarea id="description" name="description" rows="3" placeholder="Tuliskan penawaran atau pesan singkat banner...">{{ old('description', $banner?->description) }}</textarea>@error('description')<small class="text-danger">{{ $message }}</small>@enderror</div>
      <div class="row">
        <div class="col-md-6"><div class="input-style-1"><label for="cta_label">Label tombol</label><input id="cta_label" name="cta_label" value="{{ old('cta_label', $banner?->cta_label) }}" placeholder="Contoh: Belanja Sekarang">@error('cta_label')<small class="text-danger">{{ $message }}</small>@enderror</div></div>
        <div class="col-md-6"><div class="input-style-1"><label for="link_url">Tujuan tombol (URL atau anchor)</label><input id="link_url" name="link_url" value="{{ old('link_url', $banner?->link_url) }}" placeholder="#katalog-produk atau https://...">@error('link_url')<small class="text-danger">{{ $message }}</small>@enderror</div></div>
      </div>
      <div class="row">
        <div class="col-md-6"><div class="input-style-1"><label for="sort_order">Urutan tampil</label><input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $banner?->sort_order ?? 0) }}" placeholder="Contoh: 1" required>@error('sort_order')<small class="text-danger">{{ $message }}</small>@enderror</div></div>
        <div class="col-md-6"><div class="input-style-1"><label for="image">Gambar (maks. 5 MB)</label><input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" {{ $banner ? '' : 'required' }}>@error('image')<small class="text-danger d-block">{{ $message }}</small>@enderror
          @if($banner)<img src="{{ $banner->image_url }}" alt="" class="mt-2 rounded" style="max-width:220px">@endif
        </div></div>
      </div>
      <label class="form-check mb-4"><input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner?->is_active ?? true))><span class="form-check-label">Tampilkan di halaman toko</span></label>
      <button class="main-btn primary-btn btn-hover">{{ $banner ? 'Simpan Perubahan' : 'Simpan Banner' }}</button>
      <a href="{{ route('admin.banners.index') }}" class="main-btn light-btn btn-hover">Batal</a>
    </div>
  </form>
@endsection
