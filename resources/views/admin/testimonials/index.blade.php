@extends('layouts.admin')

@section('page-title', 'Feedback & Testimoni')

@section('content')
  <div class="title-wrapper pt-30 mb-20"><h2>Feedback &amp; Testimoni</h2><p class="text-muted mb-0">Tinjau feedback pelanggan sebelum ditampilkan kepada publik.</p></div>
  @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
  <div class="card-style mb-30">
    <div class="table-responsive"><table class="table align-middle">
      <thead><tr><th>Pelanggan</th><th>Jenis</th><th>Rating</th><th>Feedback</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse($testimonials as $testimonial)
          <tr>
            <td>{{ $testimonial->customer_name }}<div class="text-muted small">{{ $testimonial->created_at->format('d M Y') }}</div></td>
            <td><span class="status-btn info-btn">{{ ucfirst($testimonial->category ?? 'Umum') }}</span></td>
            <td>{{ str_repeat('★', $testimonial->rating) }}{{ str_repeat('☆', 5 - $testimonial->rating) }}</td>
            <td style="white-space:normal;min-width:260px">{{ $testimonial->message }}</td>
            <td><span class="status-btn {{ $testimonial->is_approved ? 'success-btn' : 'warning-btn' }}">{{ $testimonial->is_approved ? 'Tampil' : 'Menunggu' }}</span></td>
            <td><div class="d-flex gap-2">
              <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}">@csrf @method('PUT')<input type="hidden" name="is_approved" value="{{ $testimonial->is_approved ? 0 : 1 }}"><button class="main-btn {{ $testimonial->is_approved ? 'light-btn' : 'primary-btn' }} btn-hover btn-sm">{{ $testimonial->is_approved ? 'Sembunyikan' : 'Setujui' }}</button></form>
              <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('Hapus feedback ini?')">@csrf @method('DELETE')<button class="main-btn danger-btn-outline btn-hover btn-sm">Hapus</button></form>
            </div></td>
          </tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-4">Belum ada feedback pelanggan.</td></tr>@endforelse
      </tbody>
    </table></div>
    {{ $testimonials->links('pagination::bootstrap-5') }}
  </div>
@endsection
