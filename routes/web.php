<?php

use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;
use Firefly\FilamentBlog\Models\Post;

// Landing Page (dinamis dari database)
Route::get('/', [LandingController::class, 'index']);

// Blog
Route::get('/blog', function () {
    $posts = Post::query()
        ->with(['categories', 'user', 'tags'])
        ->published()
        ->latest()
        ->paginate(10);
    return view('filament-blog::blogs.index', [
        'posts' => $posts,
    ]);
});
