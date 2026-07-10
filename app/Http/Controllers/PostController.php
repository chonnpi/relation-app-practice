<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    //投稿一覧ページ
    public function index(Request $request)
    {
        $query = Post::with('tags')->withCount('comments');
        //タグの絞り込み
        if ($request->has('tag')) {
            $tagName = $request->tag;
            $query->whereHas('tags', function ($q) use ($tagName) {
                $q->where('name', $tagName);
            });
        }

        $posts = $query->latest()->get();

        return view('posts.index', compact('posts'));
    }

    //詳細表示
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }
}
