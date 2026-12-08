<?php

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Sequence;

function createNumberedPosts(int $count): void
{
    Post::factory()
        ->count($count)
        ->sequence(fn (Sequence $sequence): array => [
            'title' => sprintf('Post number %03d', $sequence->index + 1),
            'created_at' => now()->subDay()->addMinutes($sequence->index),
        ])
        ->create();
}

test('home page shows twenty posts and a daisyui pagination menu', function () {
    createNumberedPosts(21);

    $response = $this->get('/');

    $response
        ->assertOk()
        ->assertSeeInOrder(['Post number 021', 'Post number 002'])
        ->assertDontSee('Post number 001')
        ->assertSee('<span class="join-item btn btn-primary" aria-current="page">1</span>', false)
        ->assertSee('rel="next" class="join-item btn"', false);
});

test('second page shows the remaining posts and marks itself as current', function () {
    createNumberedPosts(21);

    $response = $this->get('/?page=2');

    $response
        ->assertOk()
        ->assertSee('Post number 001')
        ->assertDontSee('Post number 002')
        ->assertSee('<span class="join-item btn btn-primary" aria-current="page">2</span>', false)
        ->assertSee('rel="prev" class="join-item btn"', false)
        ->assertDontSee('rel="next"', false);
});

test('pagination menu is hidden when all posts fit on one page', function () {
    createNumberedPosts(20);

    $response = $this->get('/');

    $response
        ->assertOk()
        ->assertDontSee('role="navigation"', false);
});

test('simple pagination uses the daisyui view', function () {
    createNumberedPosts(3);

    $links = (string) Post::query()->simplePaginate(2)->links();

    expect($links)
        ->toContain('<span class="join-item btn btn-disabled" aria-disabled="true">')
        ->toContain('rel="next" class="join-item btn"');
});
