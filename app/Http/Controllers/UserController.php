<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    /*
    |--------------------------------
    | HALAMAN DATA USER
    |--------------------------------
    */

    public function index()
    {

        $data = User::latest()->paginate(5);

        return view('user.index', compact('data'));

    }



    /*
    |--------------------------------
    | FORM TAMBAH USER
    |--------------------------------
    */

    public function create()
    {

        return view('user.create');

    }



    /*
    |--------------------------------
    | SIMPAN USER
    |--------------------------------
    */

    public function store(Request $request)
    {

        // VALIDASI

        $request->validate([

            'name' => 'required',

            'email' => 'required|email|unique:users,email',

            'password' => 'required|min:6',

            'role' => 'required'

        ],[

            'name.required' => 'Nama wajib diisi',

            'email.required' => 'Email wajib diisi',

            'email.email' => 'Format email tidak valid',

            'email.unique' => 'Email sudah digunakan',

            'password.required' => 'Password wajib diisi',

            'password.min' => 'Password minimal 6 karakter',

            'role.required' => 'Role wajib dipilih'

        ]);


        // SIMPAN USER

        User::create([

            'name' => $request->name,

            'email' => $request->email,

            'password' => Hash::make($request->password),

            'role' => $request->role

        ]);


        // REDIRECT

        return redirect('/user')
        ->with('success','Akun user berhasil ditambahkan');

    }



    /*
    |--------------------------------
    | HAPUS USER
    |--------------------------------
    */

    public function delete($id)
    {

        $user = User::find($id);


        if($user){

            $user->delete();

        }


        return redirect('/user')
        ->with('success','Akun user berhasil dihapus');

    }

}