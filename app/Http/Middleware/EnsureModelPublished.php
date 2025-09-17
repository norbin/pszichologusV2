<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureModelPublished
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $model = $request->route()->parameter('page') ?? $request->route()->parameter('article'); // Directly access the model passed by route

        if (! is_object($model)) {
            abort(403, 'The requested model was not found.');
        }

        if (! $model->published && (! Auth::check() || ! Auth::user()->isAdmin())) {
            abort(403, 'This page is not published.');
        }

        return $next($request);
    }
}
