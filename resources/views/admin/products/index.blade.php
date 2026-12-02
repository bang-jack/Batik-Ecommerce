@extends('layouts.admin')

@section('page-title', 'Produk')

@section('content')
  <div class="title-wrapper pt-30 mb-20">
    <div class="row align-items-center">
      <div class="col">
        <h2>Produk</h2>
        <p class="text-muted mb-0">Kelola kartu produk yang tampil di katalog customer.</p>
      </div>
      <div class="col-auto">
        <a href="{{ route('admin.products.create') }}" class="main-btn primary-btn btn-hover" style="border-radius: 8px;">
          <i class="lni lni-plus me-1"></i> Tambah Produk
        </a>
      </div>
    </div>
  </div>

  @if(session('status'))
    <div class="alert alert-success border-0 shadow-sm">{{ session('status') }}</div>
  @endif

  <div class="card-style mb-30">
    <div class="row g-2 align-items-center mb-3 pb-2 border-bottom">
      <div class="col-md-6">
        <h6 class="mb-0" style="color: #1a2142; font-weight: 600;">Katalog Produk ({{ $products->total() }})</h6>
      </div>
      <div class="col-md-6 text-md-end">
        <input type="text" id="product-table-filter" class="form-control form-control-sm d-inline-block" style="max-width: 260px;" placeholder="Filter nama, motif, atau kategori..." />
      </div>
    </div>

    <div class="table-responsive">
      <table class="table align-middle" id="products-table">
        <thead>
          <tr>
            <th style="color: #8a93a8; font-size: 12px;">Gambar</th>
            <th style="color: #8a93a8; font-size: 12px;">Nama Produk</th>
            <th style="color: #8a93a8; font-size: 12px;">Kategori</th>
            <th style="color: #8a93a8; font-size: 12px;">Harga</th>
            <th style="color: #8a93a8; font-size: 12px;">Stok</th>
            <th style="color: #8a93a8; font-size: 12px;">Status</th>
            <th style="color: #8a93a8; font-size: 12px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($products as $product)
            @php($isLowStock = $product->stock <= ($product->low_stock_threshold ?? 5))
            <tr>
              <td>
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="54" height="60" style="object-fit: cover; border-radius: 8px; border: 1px solid #efefef;" />
              </td>
              <td>
                <strong style="color: #1a2142;">{{ $product->name }}</strong>
                <div class="text-muted text-sm">{{ $product->motif }}</div>
              </td>
              <td>{{ $product->category?->name ?? '-' }}</td>
              <td><strong>Rp {{ number_format((float) $product->price, 0, ',', '.') }}</strong></td>
              <td>
                <span class="{{ $isLowStock ? 'text-danger fw-bold' : '' }}">
                  {{ $product->stock }}
                </span>
                @if($isLowStock)
                  <small class="d-block text-danger" style="font-size: 11px;">Stok rendah</small>
                @endif
              </td>
              <td>
                <span class="status-btn {{ $product->is_active ? 'success-btn' : 'close-btn' }}">
                  {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
              </td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <a href="{{ route('admin.products.edit', $product) }}" class="main-btn light-btn btn-hover btn-sm">Edit</a>
                  <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini dari katalog?')">
                    @csrf
                    @method('DELETE')
                    <button class="main-btn danger-btn-outline btn-hover btn-sm" type="submit">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center text-muted py-5">
                Belum ada produk. Tambahkan produk untuk menampilkannya di katalog customer.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="mt-3">
      {{ $products->links('pagination::bootstrap-5') }}
    </div>
  </div>

  <script>
    document.getElementById('product-table-filter')?.addEventListener('input', function (e) {
      const q = e.target.value.toLowerCase().trim();
      document.querySelectorAll('#products-table tbody tr').forEach((row) => {
        if (row.children.length === 1) return;
        row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  </script>
@endsection