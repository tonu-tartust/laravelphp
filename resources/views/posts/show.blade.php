@extends('partials.layout')

@section('content')
    <h1 class="text-2xl font-bold my-4">{{ $post->title }}</h1>
    <p class="whitespace-pre-line">{{ $post->body }}</p>

    <div class="my-4">
        <a href="{{ route('home') }}" class="btn">Tagasi avalehele</a>
    </div>
@endsection
