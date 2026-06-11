<?php

namespace App\Http\Controllers;

use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\Http\Request;

class PerusahaanController extends Controller
{

    public function index(Request $request)
    {
        $query = Perusahaan::query();

        if($request->search){

            $query->where('nama_perusahaan','like','%'.$request->search.'%');

        }

        $data = $query->paginate(5);

        return view('perusahaan.index', compact('data'));
    }


    public function create()
    {
        $users = User::where('role','perusahaan')->get();

        return view('perusahaan.create', compact('users'));
    }


    public function store(Request $request)
    {
        Perusahaan::create([
            'user_id' => $request->user_id,
            'nama_perusahaan' => $request->nama_perusahaan,
            'alamat' => $request->alamat,
            'bidang_usaha' => $request->bidang_usaha,
            'telepon' => $request->telepon,
            'email' => $request->email
        ]);

        return redirect('/perusahaan')
        ->with('success','Data perusahaan berhasil ditambahkan');
    }


    public function edit($id)
    {
        $data = Perusahaan::find($id);

        return view('perusahaan.edit', compact('data'));
    }


    public function update(Request $request, $id)
    {
        $perusahaan = Perusahaan::find($id);

        $perusahaan->update([
            'nama_perusahaan' => $request->nama_perusahaan,
            'alamat' => $request->alamat,
            'bidang_usaha' => $request->bidang_usaha,
            'telepon' => $request->telepon,
            'email' => $request->email
        ]);

        return redirect('/perusahaan')
        ->with('success','Data perusahaan berhasil diperbarui');
    }


    public function delete($id)
    {
        $perusahaan = Perusahaan::find($id);

        if($perusahaan){
            $perusahaan->delete();
        }

        return redirect('/perusahaan')
        ->with('success','Data perusahaan berhasil dihapus');
    }

}