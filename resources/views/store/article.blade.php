@extends('layouts.app')

@section('title', $article->title.' — RUANG.')

@section('content')
  <main class="min-h-screen bg-ruang-bg px-5 py-12">
    <article class="max-w-3xl mx-auto">
      <a href="{{ route('index') }}#artikel" class="text-sm font-bold text-ruang-accent">&larr; Kembali ke toko</a>
      @if($article->image_path)<img src="{{ asset('storage/'.$article->image_path) }}" alt="{{ $article->title }}" class="mt-6 w-full max-h-[440px] object-cover rounded-2xl">@endif
      <p class="text-xs uppercase tracking-widest text-ruang-accent font-bold mt-8">Cerita RUANG.</p>
      <h1 class="text-4xl sm:text-5xl font-black mt-2">{{ $article->title }}</h1>
      <p class="text-sm text-ruang-muted mt-3">{{ $article->published_at?->format('d M Y') }}</p>
      @if($article->excerpt)<p class="text-lg font-semibold mt-8">{{ $article->excerpt }}</p>@endif
      <div class="mt-6 text-base leading-8 whitespace-pre-line">{{ $article->body }}</div>
    </article>
  </main>
@endsection
