@extends('layouts.admin')

@section('page-title', 'Artikel')

@section('content')
  <div class="title-wrapper pt-30 mb-20">
    <div class="row align-items-center">
      <div class="col"><h2>Artikel</h2><p class="text-muted mb-0">Kelola cerita dan artikel yang tampil di toko.</p></div>
      <div class="col-auto"><a href="{{ route('admin.articles.create') }}" class="main-btn primary-btn btn-hover">Tambah Artikel</a></div>
    </div>
  </div>
  @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
  <div class="card-style mb-30">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>Judul</th><th>Status</th><th>Diterbitkan</th><th>Aksi</th></tr></thead>
        <tbody>
          @forelse($articles as $article)
            <tr>
              <td><strong>{{ $article->title }}</strong><div class="text-muted small">/artikel/{{ $article->slug }}</div></td>
              <td><span class="status-btn {{ $article->is_published ? 'success-btn' : 'close-btn' }}">{{ $article->is_published ? 'Terbit' : 'Draft' }}</span></td>
              <td>{{ $article->published_at?->format('d M Y H:i') ?? '-' }}</td>
              <td><div class="d-flex gap-2">
                <a href="{{ route('admin.articles.edit', $article) }}" class="main-btn light-btn btn-hover btn-sm">Edit</a>
                <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Hapus artikel ini?')">@csrf @method('DELETE')<button class="main-btn danger-btn-outline btn-hover btn-sm">Hapus</button></form>
              </div></td>
            </tr>
          @empty<tr><td colspan="4" class="text-center text-muted py-4">Belum ada artikel.</td></tr>@endforelse
        </tbody>
      </table>
    </div>
    {{ $articles->links('pagination::bootstrap-5') }}
  </div>
@endsection
