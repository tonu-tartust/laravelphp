@extends('partials.layout')

@section('content')
    <div class="my-4">
        {{ $posts->links() }}
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
        @foreach ($posts as $post)
            @include('partials.post-card')
        @endforeach
    </div>
@endsection
