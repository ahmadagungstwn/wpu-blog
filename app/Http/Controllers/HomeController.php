<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;

class HomeController extends Controller
{
    //

    public function home()
    {
        return view('home', ['title' => 'Home']);
    }

    public function blog()
    {
        // $posts = Post::with('author', 'category')->latest()->get(); // eager loading
        $posts = Post::latest()
            ->filter(request(['search', 'category', 'author']))
            ->paginate(12)
            ->withQueryString();
        return view('blog', [
            'title' => 'Blog',
            'posts' => $posts,
        ]);
    }

    public function detail(Post $post)
    {
        return view('detail-blog', [
            'title' => $post->title,
            'post' => $post,
        ]);
    }

    // public function author(User $user)
    // {
    //     // $user->load(['posts.category', 'posts.author']); // eager loading
    //     return view('blog', [
    //         'title' => 'Post by ' . $user->name,
    //         'posts' => $user->posts,
    //     ]);
    // }

    public function about()
    {
        return view('about', [
            'title' => 'About',
        ]);
    }

    public function contact()
    {
        return view('contact', [
            'title' => 'Contact',
        ]);
    }

    // public function category(Category $category)
    // {
    //     // cara n + 1 kalau pakai with Digunakan saat membuat query baru untuk model, sebelum data diambil
    //     // $posts = $category
    //     //     ->posts()
    //     //     ->with(['author', 'category'])
    //     //     ->get();

    //     // cara n + 1 kalau pakai load Digunakan setelah data model sudah diambil.
    //     // $category->load(['posts.author', 'posts.category']);
    //     // $posts = $category->posts;

    //     return view('blog', [
    //         'title' => $category->name,
    //         'posts' => $category->posts,
    //     ]);
    // }
}
