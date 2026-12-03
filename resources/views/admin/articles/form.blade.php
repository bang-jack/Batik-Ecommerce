@extends('layouts.admin')

@section('page-title', $article ? 'Edit Artikel' : 'Tambah Artikel')

@section('content')
  <div class="title-wrapper pt-30 mb-20"><h2>{{ $article ? 'Edit Artikel' : 'Tambah Artikel' }}</h2></div>
  <form method="POST" enctype="multipart/form-data" action="{{ $article ? route('admin.articles.update', $article) : route('admin.articles.store') }}">
    @csrf @if($article) @method('PUT') @endif
    <div class="card-style mb-30">
      <div class="input-style-1"><label for="title">Judul</label><input id="title" name="title" value="{{ old('title', $article?->title) }}" placeholder="Contoh: Filosofi Motif Batik Kawung" required>@error('title')<small class="text-danger">{{ $message }}</small>@enderror</div>
      <div class="input-style-1"><label for="excerpt">Ringkasan</label><textarea id="excerpt" name="excerpt" rows="2" placeholder="Ringkas isi artikel dalam satu atau dua kalimat...">{{ old('excerpt', $article?->excerpt) }}</textarea>@error('excerpt')<small class="text-danger">{{ $message }}</small>@enderror</div>
      <div class="input-style-1"><label for="body">Isi artikel</label><textarea id="body" name="body" rows="12" placeholder="Tulis isi artikel lengkap di sini..." required>{{ old('body', $article?->body) }}</textarea>@error('body')<small class="text-danger">{{ $message }}</small>@enderror</div>
      <div class="input-style-1"><label for="image">Gambar (opsional, maks. 5 MB)</label><input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">@error('image')<small class="text-danger d-block">{{ $message }}</small>@enderror
        @if($article?->image_path)<img class="mt-2 rounded" src="{{ asset('storage/'.$article->image_path) }}" alt="" style="max-width:220px">@endif
      </div>
      <label class="form-check mb-4"><input class="form-check-input" type="checkbox" name="is_published" value="1" @checked(old('is_published', $article?->is_published ?? false))><span class="form-check-label">Terbitkan artikel di toko</span></label>
      <button class="main-btn primary-btn btn-hover">{{ $article ? 'Simpan Perubahan' : 'Simpan Artikel' }}</button>
      <a href="{{ route('admin.articles.index') }}" class="main-btn light-btn btn-hover">Batal</a>
    </div>
  </form>
@endsection
