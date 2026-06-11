<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Perusahaan;
use App\Models\Izin;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    public function index()
    {

        if(auth()->user()->role == 'admin' || auth()->user()->role == 'staff'){

            $totalPerusahaan = Perusahaan::count();

            $totalIzin = Izin::count();

            $izinMenunggu = Izin::where('status','Menunggu')->count();

            $izinDisetujui = Izin::where('status','Disetujui')->count();

            $izinDitolak = Izin::where('status','Ditolak')->count();

            $izinTerbaru = Izin::with('perusahaan')
            ->latest()
            ->take(5)
            ->get();

            $izinBulanan = Izin::select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->pluck('total','bulan')
            ->toArray();

        }else{

            $totalPerusahaan = 0;

            $totalIzin = Izin::where('user_id', auth()->user()->id)->count();

            $izinMenunggu = Izin::where('user_id', auth()->user()->id)
            ->where('status','Menunggu')
            ->count();

            $izinDisetujui = Izin::where('user_id', auth()->user()->id)
            ->where('status','Disetujui')
            ->count();

            $izinDitolak = Izin::where('user_id', auth()->user()->id)
            ->where('status','Ditolak')
            ->count();

            $izinTerbaru = Izin::with('perusahaan')
            ->where('user_id', auth()->user()->id)
            ->latest()
            ->take(5)
            ->get();

            $izinBulanan = Izin::select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->where('user_id', auth()->user()->id)
            ->whereYear('created_at', date('Y'))
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->pluck('total','bulan')
            ->toArray();

        }


        $bulanLabels = [
            'Jan','Feb','Mar','Apr','Mei','Jun',
            'Jul','Agu','Sep','Okt','Nov','Des'
        ];

        $izinBulananData = [];

        for($i = 1; $i <= 12; $i++){

            $izinBulananData[] = $izinBulanan[$i] ?? 0;

        }


        if(auth()->user()->role == 'admin'){

            return view('dashboard_admin', compact(
                'totalPerusahaan',
                'totalIzin',
                'izinMenunggu',
                'izinDisetujui',
                'izinDitolak',
                'izinTerbaru',
                'bulanLabels',
                'izinBulananData'
            ));

        }elseif(auth()->user()->role == 'staff'){

            return view('dashboard_staff', compact(
                'totalPerusahaan',
                'totalIzin',
                'izinMenunggu',
                'izinDisetujui',
                'izinDitolak',
                'izinTerbaru',
                'bulanLabels',
                'izinBulananData'
            ));

        }else{

            return view('dashboard_perusahaan', compact(
                'totalPerusahaan',
                'totalIzin',
                'izinMenunggu',
                'izinDisetujui',
                'izinDitolak',
                'izinTerbaru',
                'bulanLabels',
                'izinBulananData'
            ));

        }

    }

}