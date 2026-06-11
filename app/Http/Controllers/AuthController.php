<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    /*
    |--------------------------------
    | HALAMAN LOGIN
    |--------------------------------
    */

    public function login()
    {

        return view('login');

    }



    /*
    |--------------------------------
    | PROSES LOGIN
    |--------------------------------
    */

    public function loginProses(Request $request)
    {

        $credentials = $request->only('email','password');

        if(Auth::attempt($credentials)){

            if(Auth::user()->role == 'admin'){

                return redirect('/dashboard');

            }

            if(Auth::user()->role == 'staff'){

                return redirect('/dashboard');

            }

            if(Auth::user()->role == 'perusahaan'){

                return redirect('/dashboard');

            }

        }

        return back()->with('error','Email atau Password salah');

    }



    /*
    |--------------------------------
    | LOGOUT
    |--------------------------------
    */

    public function logout()
    {

        Auth::logout();

        return redirect('/login');

    }

}