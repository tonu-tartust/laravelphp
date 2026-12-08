<?php

use App\Models\User;

test('guests see login and register links but no admin links', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('href="'.route('login').'"', false)
        ->assertSee('href="'.route('register').'"', false)
        ->assertDontSee(route('admin.posts.index'))
        ->assertDontSee(route('logout'));
});

test('logged in users see admin, profile and logout links', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('home'))
        ->assertOk()
        ->assertSee('href="'.route('admin.posts.index').'"', false)
        ->assertSee('href="'.route('admin.posts.create').'"', false)
        ->assertSee('href="'.route('profile.edit').'"', false)
        ->assertSee('action="'.route('logout').'"', false)
        ->assertDontSee('href="'.route('login').'"', false);
});

test('the menu item of the current page is highlighted', function (string $route) {
    $this->actingAs(User::factory()->create())
        ->get(route($route))
        ->assertSee('href="'.route($route).'" class="menu-active"', false);
})->with([
    'home',
    'buttons',
    'admin.posts.index',
    'admin.posts.create',
]);
