<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::latest()->where('author_id', Auth::user()->id);
        if (request('keyword')) {
            $posts->where('title', 'like', '%' . request('keyword') . '%');
        }
        return view('dashboard.posts.index', [
            'posts' => $posts->paginate(6)->withQueryString(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('dashboard.posts.create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [ // Rules
                'title' => 'required|min:5|max:255|unique:posts,title',
                'category_id' => 'required|exists:categories,id',
                'body' => 'required|min:50',
            ],
            [ // Custom Messages
                'required' => ':attribute wajib diisi.',
                'min' => ':attribute minimal harus terdiri dari :min karakter.',
                'max' => ':attribute maksimal hanya boleh :max karakter.',
                'unique' => ':attribute sudah pernah digunakan.',
                'exists' => ':attribute tidak valid.',
            ],
            [ // Custom Attributes
                'title' => 'Judul',
                'category_id' => 'Kategori',
                'body' => 'Konten Artikel',
            ]
        );

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Simpan data jika lolos validasi
        Post::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'category_id' => $request->category_id,
            'body' => $request->body,
            'author_id' => Auth::user()->id,
        ]);

        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {

        return view('dashboard.posts.show', [
            'post' => $post,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('dashboard.posts.edit', [
            'post' => $post,
            'categories' => Category::all(),
        ]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|min:5|max:255|unique:posts,title,' . $post->id,
            'category_id' => 'required',
            'body' => 'required',
        ]);

        $post->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'category_id' => $request->category_id,
            'body' => $request->body,
            'author_id' => Auth::user()->id,
        ]);

        return redirect()->route('posts.index')->with('success', 'Post berhasil diperbarui!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')
            ->with('success', 'Post berhasil dihapus!');
    }
}
