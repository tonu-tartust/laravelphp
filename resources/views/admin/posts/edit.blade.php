@extends('partials.layout')

@section('content')
    <h1 class="text-2xl font-bold my-4">Muuda postitust</h1>

    <form method="POST" action="{{ route('admin.posts.update', $post) }}">
        @csrf
        @method('PUT')
        @include('admin.posts._form')

        <div class="flex gap-2 my-4">
            <button class="btn btn-primary">Salvesta</button>
            <a href="{{ route('admin.posts.index') }}" class="btn">Tagasi</a>
        </div>
    </form>
@endsection
