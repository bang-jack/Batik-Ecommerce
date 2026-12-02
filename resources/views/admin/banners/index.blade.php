@extends('layouts.admin')

@section('page-title', 'Banner')

@section('content')
  <div class="title-wrapper pt-30 mb-20">
    <div class="row align-items-center">
      <div class="col"><h2>Banner</h2><p class="text-muted mb-0">Atur slide promosi utama pada halaman toko.</p></div>
      <div class="col-auto"><a href="{{ route('admin.banners.create') }}" class="main-btn primary-btn btn-hover">Tambah Banner</a></div>
    </div>
  </div>
  @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
  <div class="card-style mb-30">
    <div class="table-responsive"><table class="table align-middle">
      <thead><tr><th>Gambar</th><th>Judul</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse($banners as $banner)
          <tr>
            <td><img src="{{ $banner->image_url }}" alt="" width="90" height="60" style="object-fit:cover;border-radius:8px"></td>
            <td><strong>{{ $banner->title }}</strong><div class="text-muted small">{{ $banner->eyebrow }}</div></td>
            <td>{{ $banner->sort_order }}</td>
            <td><span class="status-btn {{ $banner->is_active ? 'success-btn' : 'close-btn' }}">{{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td><div class="d-flex gap-2">
              <a href="{{ route('admin.banners.edit', $banner) }}" class="main-btn light-btn btn-hover btn-sm">Edit</a>
              <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" onsubmit="return confirm('Hapus banner ini?')">@csrf @method('DELETE')<button class="main-btn danger-btn-outline btn-hover btn-sm">Hapus</button></form>
            </div></td>
          </tr>
        @empty<tr><td colspan="5" class="text-center text-muted py-4">Belum ada banner. Toko akan memakai banner bawaan sampai banner baru ditambahkan.</td></tr>@endforelse
      </tbody>
    </table></div>
    {{ $banners->links('pagination::bootstrap-5') }}
  </div>
@endsection
