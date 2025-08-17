<?php

namespace App\Http\Controllers;

use App\Entidades\Post;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Post::orderBy('created_at', 'desc')->get();

        return view('web.blog', compact('posts'));
    }
}
