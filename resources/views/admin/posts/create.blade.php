@extends('partials.layout')

@section('content')
    <h1 class="text-2xl font-bold my-4">Uus postitus</h1>

    <form method="POST" action="{{ route('admin.posts.store') }}">
        @csrf
        @include('admin.posts._form')

        <div class="flex gap-2 my-4">
            <button class="btn btn-primary">Salvesta</button>
            <a href="{{ route('admin.posts.index') }}" class="btn">Tagasi</a>
        </div>
    </form>
@endsection
