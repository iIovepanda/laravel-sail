<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{

    public function create()
    {
        return view('post.create');
    }

    public function store (Request $request) {
        // バリデーションの追加
        $validated = $request->validate([
            'title' => 'required|max:20',
            'body' => 'required|max:400',
        ]);
        $validated['user_id'] = auth()->id();

        //$validated['user_id'] = Auth::id();

        $post = Post::create($validated);

        $request->session()->flash('message', '保存しました');
        return back();
    }

    public function index() {
        $posts = Post::with('user')->orderBy('created_at', 'desc')->get();
        return view('post.index', compact('posts'));
    }

    public function show(Post $post) {
        return view('post.show', compact('post'));
    }

    public function edit(Post $post) {
        return view('post.edit', compact('post'));
    }

    public function update (Request $request, Post $post) {
        // バリデーションの追加
        $validated = $request->validate([
            'title' => 'required|max:20',
            'body' => 'required|max:400',
        ]);
        $validated['user_id'] = auth()->id();

        $post->update($validated);

        //$validated['user_id'] = Auth::id();

        $post = Post::create($validated);

        $request->session()->flash('message', '更新しました');
        return back();
    }

    public function destroy(Request $request, Post $post) {
        $post->delete();
        $request->session()->flash('message', '削除しました');
        return redirect()->route('post.index');
    }
}
