<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected $fillable = [
        'name',      // Имя/Никнейм
        'username',  // Добавим никнейм (если в миграции было просто name, используй его)
        'email',
        'password',
        'bio',       // О себе
        'avatar',    // Аватар
    ];

    protected $appends = ['avatar_url'];

    public function getAvatarUrlAttribute()
    {
        return $this->avatar ? asset('storage/' . $this->avatar) : null;
    }

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function updateKarma()
    {
        // Карма = сумма всех лайков/дизлайков под всеми статьями юзера
        $this->karma = \App\Models\Vote::whereHas('article', function ($q) {
            $q->where('user_id', $this->id);
        })->sum('type');
        $this->save();
    }
}
