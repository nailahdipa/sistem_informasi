<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{

    public function handle(Request $request, Closure $next): Response
    {

        // JIKA BELUM LOGIN

        if(!auth()->check()){

            return redirect('/login');

        }


        // JIKA BUKAN ADMIN

        if(auth()->user()->role != 'admin'){

            return redirect('/izin')
            ->with('error','Akses ditolak');

        }


        return $next($request);

    }

}