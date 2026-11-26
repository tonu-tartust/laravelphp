<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class PublicController extends Controller
{
    public function index(): View
    {
        $posts = Post::paginate(20);

        return view('welcome', compact('posts'));
    }

    public function buttons()
    {
        return view('buttons');
    }
}
