@extends('partials.layout')

@section('content')
    <h1 class="text-2xl font-bold my-4">{{ $post->title }}</h1>
    <p class="whitespace-pre-line">{{ $post->body }}</p>

    <div class="flex gap-2 my-4">
        <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-warning">Muuda</a>
        <a href="{{ route('admin.posts.index') }}" class="btn">Tagasi</a>
    </div>
@endsection
