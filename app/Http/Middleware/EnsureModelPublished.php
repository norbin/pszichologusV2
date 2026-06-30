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
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $model = collect($request->route()->parameters())
            ->first(fn (mixed $parameter): bool => $parameter instanceof Model);

        if (! is_object($model)) {
            abort(403, 'The requested model was not found.');
        }

        if (! $model->published && (! Auth::check() || ! Auth::user()->isAdmin())) {
            abort(403, 'This page is not published.');
        }

        return $next($request);
    }
}
