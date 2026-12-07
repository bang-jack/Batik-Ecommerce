@extends('layouts.admin')

@section('page-title', $product ? 'Edit Produk' : 'Tambah Produk')

@section('content')
  @php
    $sizeOptions = ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL'];
    $selectedSizes = old('sizes', $product ? ($product->sizes ?? []) : ['S', 'M', 'L', 'XL']);
    if (is_string($selectedSizes)) {
        $selectedSizes = array_values(array_filter(array_map('trim', preg_split('/[,;\r\n]+/', $selectedSizes))));
    }
    $materialOptions = ['Katun', 'Katun Primisima', 'Katun Primisima Grade A', 'Katun Combed 24s', 'Katun Twill', 'Katun-Rayon', 'Sutera', 'Linen', 'Polyester', 'Batik'];
    $fitOptions = ['Regular Fit', 'Slim Fit', 'Relaxed Fit', 'Loose Fit', 'Oversized Fit', 'Boxy Fit', 'Tailored Fit', 'Kemeja Traditional', 'Model Tradisional'];
    $colorwaysInput = old('colorways', $product
        ? collect($product->colorways ?? [])->pluck('name')->implode("\n")
        : 'Hitam Sogan');
    $colorwaysInput = collect(preg_split('/\r\n|\r|\n/', $colorwaysInput))
        ->map(fn ($line) => trim(explode('|', $line, 2)[0]))
        ->implode("\n");
    $extraTags = $product
        ? array_filter($product->tags ?? [], fn ($tag) => $tag !== $product->category?->name)
        : [];
  @endphp

  <div class="title-wrapper pt-30 mb-20">
    <div class="row align-items-center">
      <div class="col-md-8">
        <h2>{{ $product ? 'Edit Produk' : 'Tambah Produk Baru' }}</h2>
        <p class="text-muted mb-0">Informasi ini dipakai langsung pada kartu dan detail produk di katalog customer.</p>
      </div>
      <div class="col-md-4 text-md-end mt-2 mt-md-0">
        <div class="dashboard-breadcrumb">
          Produk <span class="sep">/</span> <span class="active">{{ $product ? 'Edit' : 'Tambah' }}</span>
        </div>
      </div>
    </div>
  </div>

  <form method="POST" action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf
    @if($product)
      @method('PUT')
    @endif

    <div class="row">
      {{-- Kolom Kiri: Detail Utama Produk --}}
      <div class="col-lg-8">
        <div class="card-style mb-30">
          <h6 class="mb-3 pb-2 border-bottom" style="color: #1a2142; font-weight: 600;">Informasi Dasar Produk</h6>
          <div class="row">
            <div class="col-md-6">
              <div class="input-style-1">
                <label for="name">Nama produk</label>
                <input id="name" name="name" value="{{ old('name', $product?->name) }}" placeholder="Contoh: Kemeja Batik Kawung" required />
                @error('name')<small class="text-danger">{{ $message }}</small>@enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="input-style-1">
                <label for="subtitle">Subjudul kartu</label>
                <input id="subtitle" name="subtitle" value="{{ old('subtitle', $product?->subtitle) }}" placeholder="Contoh: Kemeja lengan pendek dengan motif kawung" />
                @error('subtitle')<small class="text-danger">{{ $message }}</small>@enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="input-style-1">
                <label for="motif">Motif</label>
                <input id="motif" name="motif" value="{{ old('motif', $product?->motif) }}" placeholder="Contoh: Kawung, Parang, Sekar Jagad" required />
                @error('motif')<small class="text-danger">{{ $message }}</small>@enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="input-style-1">
                <label for="origin">Nama brand / merek</label>
                <input id="origin" name="origin" value="{{ old('origin', $product?->origin) }}" placeholder="Contoh: RUANG. Batik" required />
                @error('origin')<small class="text-danger">{{ $message }}</small>@enderror
              </div>
            </div>
            <div class="col-12">
              <div class="input-style-1">
                <label for="description">Deskripsi kartu produk</label>
                <textarea id="description" name="description" rows="3" placeholder="Jelaskan tampilan, karakter motif, dan keunggulan produk..." required>{{ old('description', $product?->description) }}</textarea>
                @error('description')<small class="text-danger">{{ $message }}</small>@enderror
              </div>
            </div>
          </div>
        </div>

        <div class="card-style mb-30">
          <h6 class="mb-3 pb-2 border-bottom" style="color: #1a2142; font-weight: 600;">Spesifikasi Bahan &amp; Variasi</h6>
          <div class="row">
            <div class="col-md-6">
              <div class="input-style-1">
                <label for="material">Bahan kain</label>
                <select id="material" name="material" required>
                  <option value="">Pilih bahan kain</option>
                  @foreach($materialOptions as $option)
                    <option value="{{ $option }}" @selected(old('material', $product?->material) === $option || str_starts_with((string) old('material', $product?->material), $option))>{{ $option }}</option>
                  @endforeach
                  @if(old('material', $product?->material) && ! in_array(old('material', $product?->material), $materialOptions, true))
                    <option value="{{ old('material', $product?->material) }}" selected>{{ old('material', $product?->material) }}</option>
                  @endif
                </select>
                @error('material')<small class="text-danger">{{ $message }}</small>@enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="input-style-1">
                <label for="fit">Potongan / fit</label>
                <select id="fit" name="fit" required>
                  <option value="">Pilih potongan / fit</option>
                  @foreach($fitOptions as $option)
                    <option value="{{ $option }}" @selected(old('fit', $product?->fit) === $option || str_starts_with((string) old('fit', $product?->fit), $option))>{{ $option }}</option>
                  @endforeach
                  @if(old('fit', $product?->fit) && ! in_array(old('fit', $product?->fit), $fitOptions, true))
                    <option value="{{ old('fit', $product?->fit) }}" selected>{{ old('fit', $product?->fit) }}</option>
                  @endif
                </select>
                @error('fit')<small class="text-danger">{{ $message }}</small>@enderror
              </div>
            </div>
            <div class="col-12">
              <div class="input-style-1">
                <label for="care">Cara perawatan</label>
                <textarea id="care" name="care" rows="2" placeholder="Contoh: Cuci tangan dengan air dingin dan deterjen lembut." required>{{ old('care', $product?->care) }}</textarea>
                @error('care')<small class="text-danger">{{ $message }}</small>@enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="input-style-1">
                <label>Ukuran tersedia</label>
                <div class="d-flex flex-wrap gap-2" id="size-options">
                  @foreach($sizeOptions as $size)
                    <label class="size-choice">
                      <input type="checkbox" name="sizes[]" value="{{ $size }}" @checked(in_array($size, $selectedSizes, true)) />
                      <span>{{ $size }}</span>
                    </label>
                  @endforeach
                </div>
                @error('sizes')<small class="text-danger d-block">{{ $message }}</small>@enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="input-style-1">
                <label for="colorways">Pilihan warna</label>
                <textarea id="colorways" name="colorways" rows="3" placeholder="Contoh: Hitam Sogan" required>{{ $colorwaysInput }}</textarea>
                <small class="text-muted">Masukkan satu nama warna per baris.</small>
                @error('colorways')<small class="text-danger d-block">{{ $message }}</small>@enderror
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Kolom Kanan: Kategori, Harga, Stok & Gambar --}}
      <div class="col-lg-4">
        <div class="card-style mb-30">
          <h6 class="mb-3 pb-2 border-bottom" style="color: #1a2142; font-weight: 600;">Organisasi &amp; Harga</h6>
          <div class="input-style-1">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id" required>
              <option value="">Pilih kategori</option>
              @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>{{ $category->name }}</option>
              @endforeach
            </select>
            @error('category_id')<small class="text-danger">{{ $message }}</small>@enderror
            @if($categories->isEmpty())
              <small class="text-muted">Belum ada kategori. <a href="{{ route('admin.categories.create') }}">Tambah kategori</a>.</small>
            @endif
          </div>

          <div class="input-style-1">
            <label for="sku">SKU (opsional)</label>
            <input id="sku" name="sku" value="{{ old('sku', $product?->sku) }}" placeholder="Contoh: BATIK-001" />
            @error('sku')<small class="text-danger">{{ $message }}</small>@enderror
          </div>

          <div class="input-style-1">
            <label for="price">Harga (Rp)</label>
            <input id="price" name="price" type="number" min="0" step="1000" value="{{ old('price', $product?->price) }}" placeholder="Contoh: 250000" required />
            @error('price')<small class="text-danger">{{ $message }}</small>@enderror
          </div>

          <div class="row">
            <div class="col-6">
              <div class="input-style-1">
                <label for="stock">Stok</label>
                <input id="stock" name="stock" type="number" min="0" value="{{ old('stock', $product?->stock ?? 0) }}" placeholder="Contoh: 10" required />
                @error('stock')<small class="text-danger">{{ $message }}</small>@enderror
              </div>
            </div>
            <div class="col-6">
              <div class="input-style-1">
                <label for="low_stock_threshold">Batas rendah</label>
                <input id="low_stock_threshold" name="low_stock_threshold" type="number" min="0" value="{{ old('low_stock_threshold', $product?->low_stock_threshold ?? 5) }}" placeholder="Contoh: 5" required />
                @error('low_stock_threshold')<small class="text-danger">{{ $message }}</small>@enderror
              </div>
            </div>
          </div>

          <div class="input-style-1">
            <label for="tags">Tag filter tambahan</label>
            <input id="tags" name="tags" value="{{ old('tags', implode(', ', $extraTags)) }}" placeholder="Koleksi Baru, Best Seller" />
            <small class="text-muted">Kategori otomatis menjadi filter katalog.</small>
            @error('tags')<small class="text-danger">{{ $message }}</small>@enderror
          </div>
        </div>

        <div class="card-style mb-30">
          <h6 class="mb-3 pb-2 border-bottom" style="color: #1a2142; font-weight: 600;">Gambar &amp; Publikasi</h6>
          <div class="input-style-1">
            <label for="image">Gambar produk</label>
            <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" {{ $product ? '' : 'required' }} />
            <small class="text-muted d-block mt-1">JPG, PNG, atau WEBP; maksimum 5 MB.</small>
            @error('image')<small class="text-danger d-block">{{ $message }}</small>@enderror

            <div class="mt-3">
              <img id="image-preview"
                   src="{{ $product ? $product->image_url : '' }}"
                   alt="Pratinjau gambar"
                   class="rounded border"
                   style="width: 100%; max-height: 200px; object-fit: cover; {{ $product ? '' : 'display: none;' }}" />
            </div>
          </div>

          <div class="mb-3">
            <label class="form-check">
              <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $product?->is_active ?? true)) />
              <span class="form-check-label">Tampilkan produk di toko customer</span>
            </label>
          </div>

          <div class="d-grid gap-2">
            <button class="main-btn primary-btn btn-hover" type="submit">{{ $product ? 'Simpan Perubahan' : 'Tambah Produk' }}</button>
            <a href="{{ route('admin.products.index') }}" class="main-btn light-btn btn-hover text-center">Batal</a>
          </div>
        </div>
      </div>
    </div>
  </form>

  <script>
    document.getElementById('image')?.addEventListener('change', function (e) {
      const file = e.target.files?.[0];
      const preview = document.getElementById('image-preview');
      if (file && preview) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
      }
    });
  </script>

  <style>
    .size-choice { cursor: pointer; }
    .size-choice input { position: absolute; opacity: 0; pointer-events: none; }
    .size-choice span {
      display: inline-flex; align-items: center; justify-content: center;
      min-width: 48px; height: 38px; padding: 0 10px;
      border: 1px solid #dfe2ea; border-radius: 8px;
      color: #637381; font-size: 13px; font-weight: 700;
    }
    .size-choice input:checked + span { background: #365cf5; border-color: #365cf5; color: #fff; }
  </style>
@endsection