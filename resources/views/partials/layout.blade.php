<!DOCTYPE html>
<html lang="en" data-theme="cyberpunk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blog</title>
    @vite('resources/css/app.css')
</head>
<body>
    @include('partials.nav')
    <div class="container mx-auto">
        @if (session('status'))
            <div role="alert" class="alert alert-success my-4">
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
