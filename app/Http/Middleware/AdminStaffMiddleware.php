<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminStaffMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {

        if(
            auth()->check() &&
            (
                auth()->user()->role == 'admin' ||
                auth()->user()->role == 'staff'
            )
        ){

            return $next($request);

        }

        abort(403);

    }
}