@extends('layouts.app')

@section('title', $article->title.' — RUANG.')

@section('content')
  @include('store.partials.subpage-header')

  <main class="min-h-screen bg-ruang-bg px-4 py-8 sm:px-6 sm:py-12">
    <article class="max-w-3xl mx-auto rounded-2xl border border-ruang-border bg-white p-6 sm:p-10 shadow-xs">
      <a href="{{ route('index') }}#artikel" class="inline-flex items-center gap-1.5 text-sm font-bold text-ruang-accent hover:underline">&larr; Kembali ke toko</a>
      @if($article->image_path)<img src="{{ asset('storage/'.$article->image_path) }}" alt="{{ $article->title }}" class="mt-6 w-full max-h-[440px] object-cover rounded-2xl border border-ruang-border">@endif
      <p class="text-xs uppercase tracking-widest text-ruang-accent font-bold mt-8">Cerita RUANG.</p>
      <h1 class="text-3xl sm:text-5xl font-black tracking-tight mt-2">{{ $article->title }}</h1>
      <p class="text-sm text-ruang-muted mt-3">{{ $article->published_at?->format('d M Y') }}</p>
      @if($article->excerpt)<p class="text-lg font-semibold mt-8 leading-relaxed text-ruang-dark">{{ $article->excerpt }}</p>@endif
      <div class="mt-6 text-base leading-8 whitespace-pre-line text-ruang-dark/90">{{ $article->body }}</div>
    </article>
  </main>
@endsection
