<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    use Sluggable;
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'cover_image',
        'excerpt',
        'body',
        'is_published'
    ];
    protected $appends = ['cover_url', 'rating'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title' // Берем данные из колонки 'title'
            ]
        ];
    }

    /**
     * Указываем Laravel использовать 'slug' вместо 'id' для поиска в БД.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // Связь: Статья принадлежит пользователю
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function getCoverUrlAttribute()
    {
        return $this->cover_image ? asset('storage/' . $this->cover_image) : null;
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    // Считаем сумму голосов (рейтинг статьи)
    public function getRatingAttribute()
    {
        return $this->votes()->sum('type');
    }

    public function hubs()
    {
        return $this->belongsToMany(Hub::class);
    }
}
