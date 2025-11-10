@extends('layouts.app')

@section('content')
<div class="container mx-auto">
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <main class="md:col-span-2">
      @foreach($posts as $post)
        <article class="p-4 border-b border-gray-700">
          <h2 class="font-bold text-lg text-blue-400">
            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
          </h2>
          <p class="text-gray-300 mt-2">{{ Str::limit($post->content, 200) }}</p>
          <div class="text-sm text-gray-500 mt-1">
            by {{ $post->user->name }} • {{ $post->created_at->diffForHumans() }}
          </div>
        </article>
      @endforeach

      <div class="mt-4">
        {{ $posts->links() }}
      </div>
    </main>

    <aside class="hidden md:block">
      <div class="bg-gray-800 p-3 rounded-xl">
        <h3 class="font-semibold text-white">Trending Topics</h3>
      </div>
    </aside>
  </div>
</div>
@endsection
