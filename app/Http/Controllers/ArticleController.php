<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Hub;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $hubSlug = $request->input('hub');

        $query = Article::with(['author:id,name,username,avatar', 'hubs:id,name,slug'])
            ->where('is_published', true);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        if ($hubSlug) {
            $query->whereHas('hubs', function ($q) use ($hubSlug) {
                $q->where('slug', $hubSlug);
            });
        }

        // Используем хелпер для форматирования
        $articles = ($search || $hubSlug)
            ? $query->latest()->get()->map(fn($a) => $this->formatArticle($a))->toArray()
            : Cache::remember('articles_home', 3600, function () use ($query) {
                return $query->latest()->get()->map(fn($a) => $this->formatArticle($a))->toArray();
            });

        return Inertia::render('Articles/Index', [
            'articles' => $articles,
            'filters' => $request->only(['search', 'hub']),
            'hubs' => Hub::select('id', 'name', 'slug')->get(),
        ]);
    }

    public function show(Article $article)
    {
        // Мы убрали отсюда markAsRead, так как теперь за это отвечает колокольчик в Лейауте
        return Inertia::render('Articles/Show', [
            'article' => $article->load([
                'author:id,name,username,avatar',
                'comments.author:id,username,avatar',
                'hubs:id,name,slug'
            ])
        ]);
    }


    public function create()
    {
        return Inertia::render('Articles/Create', [
            'hubs' => Hub::select('id', 'name')->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|min:10',
            'hubs' => 'required|array|min:1',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        $path = $request->hasFile('cover_image')
            ? $request->file('cover_image')->store('covers', 'public')
            : null;

        $article = $request->user()->articles()->create([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'cover_image' => $path,
            'excerpt' => Str::limit(strip_tags($validated['body']), 150),
            'is_published' => true,
        ]);

        $article->hubs()->sync($request->hubs);
        Cache::forget('articles_home');

        return redirect()->route('home')->with('message', 'Статья успешно опубликована!');
    }

    public function edit(Article $article)
    {
        if (Auth::id() !== $article->user_id) abort(403);

        return Inertia::render('Articles/Edit', [
            'article' => $article->load('hubs:id'),
            'hubs' => Hub::select('id', 'name')->get()
        ]);
    }

    public function update(Request $request, Article $article)
    {
        if (Auth::id() !== $article->user_id) abort(403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|min:10',
            'hubs' => 'nullable|array',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($article->cover_image) Storage::disk('public')->delete($article->cover_image);
            $article->cover_image = $request->file('cover_image')->store('covers', 'public');
        }

        $article->update([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'excerpt' => Str::limit(strip_tags($validated['body']), 150),
        ]);

        if ($request->has('hubs')) $article->hubs()->sync($request->hubs);

        Cache::forget('articles_home');
        return redirect()->route('dashboard')->with('message', 'Запись обновлена!');
    }

    public function destroy(Article $article)
    {
        if (Auth::id() !== $article->user_id) abort(403);

        if ($article->cover_image) Storage::disk('public')->delete($article->cover_image);
        $article->delete();

        Cache::forget('articles_home');
        return back()->with('message', 'Статья удалена.');
    }

    private function formatArticle($article)
    {
        $article->cover_url = $article->cover_image ? asset('storage/' . $article->cover_image) : null;
        if ($article->author) {
            $article->author->avatar_url = $article->author->avatar ? asset('storage/' . $article->author->avatar) : null;
        }
        $article->rating = $article->votes()->sum('type');
        return $article;
    }
}
