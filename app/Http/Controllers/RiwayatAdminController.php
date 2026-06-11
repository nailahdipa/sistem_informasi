<?php

namespace App\Http\Controllers;

use App\Models\RiwayatAdmin;

class RiwayatAdminController extends Controller
{
    public function index()
    {
        $data = RiwayatAdmin::with('admin')
        ->latest()
        ->paginate(10);

        return view('riwayat_admin.index', compact('data'));
    }
}