<?php

use App\Models\Post;

test('home page cards show a shortened body and link to the post', function () {
    $post = Post::factory()->create(['body' => str_repeat('a', 150).'hidden ending']);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee(str_repeat('a', 150).'...')
        ->assertDontSee('hidden ending')
        ->assertSee('href="'.route('posts.show', $post).'"', false);
});

test('guests can read the whole post', function () {
    $post = Post::factory()->create(['body' => str_repeat('a', 150).'visible ending']);

    $this->get(route('posts.show', $post))
        ->assertOk()
        ->assertSee($post->title)
        ->assertSee('visible ending')
        ->assertSee('href="'.route('home').'"', false);
});
