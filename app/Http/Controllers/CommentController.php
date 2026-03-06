<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $validate = $request->validate([
            'body' => 'required|string'
        ]);

        $comment = new Comment();
        $comment->body = $validate['body'];
        $comment->user_id = Auth::id();
        $comment->post_id = $post->id;
        $comment->save();

        return back();
    }

    public function destroy(Post $post, Comment $comment)
    {
        if(Auth::user()->cannot('delete', $comment)){
            return redirect()->route('index');
        }

        $comment->delete();
        return back();
    }

}
