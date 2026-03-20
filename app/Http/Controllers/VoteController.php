<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class VoteController extends Controller
{
    public function vote(Request $request, Article $article)
    {
        $request->validate(['type' => 'required|in:1,-1']);

        Vote::updateOrCreate(
            ['user_id' => $request->user()->id, 'article_id' => $article->id],
            ['type' => $request->type]
        );

        $article->author->updateKarma();
        Cache::forget('articles_home');

        // ОТПРАВЛЯЕМ СООБЩЕНИЕ
        return back()->with('message', 'Ваш голос учтен!');
    }
}
