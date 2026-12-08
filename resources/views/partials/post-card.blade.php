<div class="card bg-base-100 shadow-sm">
    {{-- <figure>
        <img src="https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp" alt="Shoes" />
    </figure> --}}
    <div class="card-body">
        <h2 class="card-title">{{ $post->title }}</h2>
        <p>{{ Str::limit($post->body, 150) }}</p>
        <div class="card-actions justify-end">
            <a href="{{ route('posts.show', $post) }}" class="btn btn-primary">Loe edasi</a>
        </div>
    </div>
</div>
