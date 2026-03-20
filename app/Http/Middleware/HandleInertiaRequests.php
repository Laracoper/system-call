<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
                'unread_count' => $request->user() ? $request->user()->unreadNotifications()->count() : 0,
                // Добавляем сами уведомления
                'notifications' => $request->user()
                    ? $request->user()->unreadNotifications()->latest()->limit(5)->get()
                    : [],
            ],
            // Передаем всплывающие сообщения (Flash)
            'flash' => [
                'message' => fn() => $request->session()->get('message'),
            ],
        ];
    }
}
