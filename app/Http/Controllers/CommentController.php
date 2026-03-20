<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use App\Notifications\NewCommentNotification;
use Illuminate\Http\Request;


class CommentController extends Controller
{
    public function store(Request $request, Article $article)
    {
        $validated = $request->validate([
            'body' => 'required|string|min:2|max:1000',
        ]);

        $comment = $article->comments()->create([
            'body' => $validated['body'],
            'user_id' => $request->user()->id,
        ]);

        if ($article->user_id !== $request->user()->id) {
            $article->author->notify(new NewCommentNotification($comment));
        }

        return back()->with('message', 'Комментарий успешно опубликован!');
    }
}
