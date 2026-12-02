@extends('layouts.admin')

@section('page-title', 'Kategori')

@section('content')
  <div class="title-wrapper pt-30">
    <div class="row align-items-center">
      <div class="col"><h2>Kategori</h2><p class="text-muted">Kelola filter kategori yang tampil di katalog customer.</p></div>
      <div class="col-auto"><a href="{{ route('admin.categories.create') }}" class="main-btn primary-btn btn-hover">Tambah Kategori</a></div>
    </div>
  </div>

  @if(session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif

  <div class="card-style mb-30">
    <div class="table-responsive">
      <table class="table">
        <thead><tr><th>Nama</th><th>Slug</th><th>Jumlah Produk</th><th>Aksi</th></tr></thead>
        <tbody>
          @forelse($categories as $category)
            <tr>
              <td>{{ $category->name }}</td>
              <td>{{ $category->slug }}</td>
              <td>{{ $category->products_count }}</td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <a href="{{ route('admin.categories.edit', $category) }}" class="main-btn light-btn btn-hover btn-sm">Edit</a>
                  <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini? Produk di dalamnya tetap tersimpan.')">
                    @csrf
                    @method('DELETE')
                    <button class="main-btn danger-btn-outline btn-hover btn-sm" type="submit">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{ $categories->links('pagination::bootstrap-5') }}
  </div>
@endsection
