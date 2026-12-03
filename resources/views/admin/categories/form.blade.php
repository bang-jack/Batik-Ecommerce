@extends('layouts.admin')

@section('page-title', $category ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
  <div class="title-wrapper pt-30">
    <h2>{{ $category ? 'Edit Kategori' : 'Tambah Kategori' }}</h2>
  </div>
  <div class="card-style mb-30">
    <form method="POST" action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
      @csrf
      @if($category)
        @method('PUT')
      @endif
      <div class="input-style-1">
        <label for="name">Nama kategori</label>
        <input id="name" name="name" value="{{ old('name', $category?->name) }}" placeholder="Contoh: Pakaian atau Aksesori" required />
        @error('name')<small class="text-danger">{{ $message }}</small>@enderror
      </div>
      <div class="input-style-1">
        <label for="description">Deskripsi (opsional)</label>
        <textarea id="description" name="description" rows="3" placeholder="Tuliskan deskripsi singkat kategori ini...">{{ old('description', $category?->description) }}</textarea>
        @error('description')<small class="text-danger">{{ $message }}</small>@enderror
      </div>
      <button class="main-btn primary-btn btn-hover" type="submit">{{ $category ? 'Simpan Perubahan' : 'Tambah Kategori' }}</button>
      <a href="{{ route('admin.categories.index') }}" class="main-btn light-btn btn-hover">Batal</a>
    </form>
  </div>
@endsection
