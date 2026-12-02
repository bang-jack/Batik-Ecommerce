@extends('layouts.admin')

@section('page-title', $title)

@section('content')
  <div class="title-wrapper pt-30 mb-20">
    <div class="row align-items-center">
      <div class="col-md-8">
        <div class="title">
          <h2>{{ $title }}</h2>
          <p class="text-muted mb-0">{{ $description }}</p>
        </div>
      </div>
      <div class="col-md-4 text-md-end mt-2 mt-md-0">
        <div class="dashboard-breadcrumb">
          Dashboard <span class="sep">/</span> <span class="active">{{ $title }}</span>
        </div>
      </div>
    </div>
  </div>

  <div class="card-style mb-30">
    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
      <h6 class="mb-0" style="color: #1a2142; font-weight: 600;">Daftar {{ $title }}</h6>
      <span class="badge bg-light text-dark border">Total: {{ $items->total() }} data</span>
    </div>

    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            @foreach($columns as $label => $field)
              <th scope="col" style="color: #8a93a8; font-size: 12px; font-weight: 600;">{{ $label }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @forelse($items as $item)
            <tr>
              @foreach($columns as $field)
                @php($value = data_get($item, $field))
                <td style="font-size: 13.5px; color: #262d3f;">
                  @if($value === null || $value === '')
                    <span class="text-muted">-</span>
                  @elseif(in_array($field, ['price', 'amount', 'total_amount'], true))
                    <strong>Rp {{ number_format((float) $value, 0, ',', '.') }}</strong>
                  @elseif($field === 'image_path')
                    <img src="{{ asset('storage/' . ltrim($value, '/')) }}" alt="" width="52" height="52" style="object-fit: cover; border-radius: 8px; border: 1px solid #efefef;" />
                  @elseif(in_array($field, ['is_active', 'is_published'], true))
                    <span class="status-btn {{ $value ? 'success-btn' : 'close-btn' }}">
                      {{ $field === 'is_published' ? ($value ? 'Terbit' : 'Draft') : ($value ? 'Aktif' : 'Nonaktif') }}
                    </span>
                  @elseif($field === 'status')
                    <span class="status-btn {{ in_array(strtolower((string) $value), ['paid', 'completed', 'success', 'published'], true) ? 'success-btn' : (in_array(strtolower((string) $value), ['pending', 'processing'], true) ? 'warning-btn' : 'primary-btn') }}">{{ ucfirst((string) $value) }}</span>
                  @elseif(in_array($field, ['created_at', 'updated_at', 'paid_at'], true))
                    {{ \Illuminate\Support\Carbon::parse($value)->format('d M Y H:i') }}
                  @else
                    {{ $value }}
                  @endif
                </td>
              @endforeach
            </tr>
          @empty
            <tr>
              <td colspan="{{ count($columns) }}" class="text-center text-muted py-5">
                <i class="lni lni-inbox d-block mb-2" style="font-size: 28px; color: #8a93a8;"></i>
                Belum ada data pada modul ini.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="mt-3">
      {{ $items->links('pagination::bootstrap-5') }}
    </div>
  </div>
@endsection