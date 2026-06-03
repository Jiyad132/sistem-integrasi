<?php

namespace App\Http\Middleware;

use App\Models\InventoryNotification;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ShareUnreadNotifications
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            $notifications = InventoryNotification::with('product')->where('is_read', false)->latest()->take(5)->get();
            View::share('lowStockNotifications', $notifications);
            View::share('lowStockNotificationCount', InventoryNotification::where('is_read', false)->count());
        }

        return $next($request);
    }
}
