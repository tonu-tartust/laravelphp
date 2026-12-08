<?php

use App\Models\Post;
use App\Models\User;

test('guests are redirected to login from every admin post route', function (string $method, string $route) {
    $post = Post::factory()->create();

    $this->{$method}(route($route, $post))->assertRedirect(route('login'));

    $this->assertModelExists($post);
})->with([
    ['get', 'admin.posts.index'],
    ['get', 'admin.posts.create'],
    ['post', 'admin.posts.store'],
    ['get', 'admin.posts.show'],
    ['get', 'admin.posts.edit'],
    ['put', 'admin.posts.update'],
    ['delete', 'admin.posts.destroy'],
]);

test('admin pages render for a logged in user', function (string $route) {
    $post = Post::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get(route($route, $post))
        ->assertOk();
})->with([
    'admin.posts.index',
    'admin.posts.create',
    'admin.posts.show',
    'admin.posts.edit',
]);

test('a post can be created', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('admin.posts.store'), ['title' => 'New title', 'body' => 'New body'])
        ->assertRedirect(route('admin.posts.index'))
        ->assertSessionHas('status', 'Postitus lisatud');

    $this->assertDatabaseHas('posts', ['title' => 'New title', 'body' => 'New body']);
});

test('a post can be updated', function () {
    $post = Post::factory()->create();

    $this->actingAs(User::factory()->create())
        ->put(route('admin.posts.update', $post), ['title' => 'Changed title', 'body' => 'Changed body'])
        ->assertRedirect(route('admin.posts.index'))
        ->assertSessionHas('status', 'Postitus muudetud');

    expect($post->refresh())
        ->title->toBe('Changed title')
        ->body->toBe('Changed body');
});

test('a post can be deleted', function () {
    $post = Post::factory()->create();

    $this->actingAs(User::factory()->create())
        ->delete(route('admin.posts.destroy', $post))
        ->assertRedirect(route('admin.posts.index'))
        ->assertSessionHas('status', 'Postitus kustutatud');

    $this->assertModelMissing($post);
});

test('invalid post data is rejected', function (array $data, string $field) {
    $this->actingAs(User::factory()->create())
        ->post(route('admin.posts.store'), $data)
        ->assertSessionHasErrors($field);

    $this->assertDatabaseEmpty('posts');
})->with([
    'missing title' => [['body' => 'Body'], 'title'],
    'title too long' => [['title' => str_repeat('a', 256), 'body' => 'Body'], 'title'],
    'missing body' => [['title' => 'Title'], 'body'],
]);

test('the edit form shows the error and keeps the typed text', function () {
    $post = Post::factory()->create();

    $this->actingAs(User::factory()->create())
        ->from(route('admin.posts.edit', $post))
        ->followingRedirects()
        ->put(route('admin.posts.update', $post), ['title' => '', 'body' => 'Half written text'])
        ->assertSee('The title field is required.')
        ->assertSee('Half written text');
});
