<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $perusahaan = $user->perusahaan;

        return view('profile.index', compact('user','perusahaan'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'nullable|min:6'
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if($request->password){
            $user->password = Hash::make($request->password);
        }

        $user->save();

        if($user->perusahaan){
            $user->perusahaan->update([
                'nama_perusahaan' => $request->nama_perusahaan,
                'alamat' => $request->alamat,
                'bidang_usaha' => $request->bidang_usaha,
                'telepon' => $request->telepon,
                'email' => $request->email_perusahaan
            ]);
        }

        return redirect('/profile')->with('success','Profile berhasil diperbarui');
    }
}