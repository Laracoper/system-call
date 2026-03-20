<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function show($username)
    {
        $user = User::where('username', $username)->firstOrFail();

        $articles = $user->articles()
            ->where('is_published', true)
            ->latest()
            ->get();

        return Inertia::render('Profile/PublicShow', [
            'user' => $user,
            'articles' => $articles,
        ]);
    }

    public function edit(Request $request): Response
    {
        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // ЛОГИКА АВАТАРА
        if ($request->hasFile('avatar')) {
            // Удаляем старый файл, если он был
            if ($user->avatar) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar);
            }
            // Сохраняем новый
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        $user->save();

        // Сбрасываем кэш главной, чтобы аватар автора обновился в ленте
        \Illuminate\Support\Facades\Cache::forget('articles_home');

        return Redirect::route('profile.edit')->with('message', 'Профиль успешно обновлен!');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
