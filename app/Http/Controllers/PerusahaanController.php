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

        if ($request->search) {
            $query->where('nama_perusahaan', 'like', '%' . $request->search . '%');
        }

        $data = $query->paginate(5);

        return view('perusahaan.index', compact('data'));
    }

    public function create()
    {
        // Hanya user perusahaan yang belum memiliki data perusahaan
        $users = User::where('role', 'perusahaan')
            ->whereDoesntHave('perusahaan')
            ->get();

        return view('perusahaan.create', compact('users'));
    }

    public function store(Request $request)
    {
        $user = User::find($request->user_id);

        $request->validate([
            'user_id' => 'required|unique:perusahaan,user_id',
            'nama_perusahaan' => 'required|unique:perusahaan,nama_perusahaan',
            'alamat' => 'required',
            'bidang_usaha' => 'required',
            'telepon' => 'required',
            'email' => 'required|email|unique:perusahaan,email'
        ], [
            'user_id.unique' => 'User perusahaan sudah terdaftar.',
            'nama_perusahaan.unique' => 'Nama perusahaan sudah digunakan.',
            'email.unique' => 'Email perusahaan sudah digunakan.'
        ]);

        // Validasi nama perusahaan harus sama dengan akun user
        if ($request->nama_perusahaan != $user->name) {
            return back()->withInput()->withErrors([
                'nama_perusahaan' => 'Nama perusahaan harus sama dengan nama akun user perusahaan.'
            ]);
        }

        // Validasi email harus sama dengan akun user
        if ($request->email != $user->email) {
            return back()->withInput()->withErrors([
                'email' => 'Email perusahaan harus sama dengan email akun user perusahaan.'
            ]);
        }

        Perusahaan::create([
            'user_id' => $request->user_id,
            'nama_perusahaan' => $request->nama_perusahaan,
            'alamat' => $request->alamat,
            'bidang_usaha' => $request->bidang_usaha,
            'telepon' => $request->telepon,
            'email' => $request->email
        ]);

        return redirect('/perusahaan')
            ->with('success', 'Data perusahaan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = Perusahaan::findOrFail($id);

        return view('perusahaan.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $perusahaan = Perusahaan::findOrFail($id);

        $request->validate([
            'nama_perusahaan' => 'required|unique:perusahaan,nama_perusahaan,' . $id,
            'alamat' => 'required',
            'bidang_usaha' => 'required',
            'telepon' => 'required',
            'email' => 'required|email|unique:perusahaan,email,' . $id
        ]);

        $perusahaan->update([
            'nama_perusahaan' => $request->nama_perusahaan,
            'alamat' => $request->alamat,
            'bidang_usaha' => $request->bidang_usaha,
            'telepon' => $request->telepon,
            'email' => $request->email
        ]);

        return redirect('/perusahaan')
            ->with('success', 'Data perusahaan berhasil diperbarui');
    }

    public function delete($id)
    {
        $perusahaan = Perusahaan::findOrFail($id);
        $perusahaan->delete();

        return redirect('/perusahaan')
            ->with('success', 'Data perusahaan berhasil dihapus');
    }
}