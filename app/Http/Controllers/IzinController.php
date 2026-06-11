<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Izin;
use App\Models\Perusahaan;
use App\Models\Notification;
use App\Models\RiwayatAdmin;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerifikasiDokumenMail;

class IzinController extends Controller
{
    public function index(Request $request)
    {
        $query = Izin::with('perusahaan');

        if(auth()->user()->role == 'perusahaan'){
            $query->where('user_id', auth()->user()->id);
        }

        if($request->search){
            $query->where(function($q) use ($request){
                $q->where('jenis_izin','like','%'.$request->search.'%')
                ->orWhere('nomor_izin','like','%'.$request->search.'%')
                ->orWhereHas('perusahaan', function($p) use ($request){
                    $p->where('nama_perusahaan','like','%'.$request->search.'%');
                });
            });
        }

        if($request->status){
            $query->where('status',$request->status);
        }

        $data = $query->latest()->paginate(5);

        return view('izin.index', compact('data'));
    }


    public function create()
    {
        $perusahaan = Perusahaan::all();

        return view('izin.create', compact('perusahaan'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'perusahaan_id' => 'required',
            'jenis_izin' => 'required',
            'nomor_izin' => 'required',
            'tanggal_pengajuan' => 'required',
            'file_dokumen' => 'required|mimes:pdf|max:2048'
        ],[
            'file_dokumen.mimes' => 'File harus berupa PDF',
            'file_dokumen.max' => 'Ukuran file maksimal 2MB'
        ]);

        $file = $request->file('file_dokumen');

        $namaFile = time().'_'.$file->getClientOriginalName();

        $file->move(public_path('storage/dokumen'), $namaFile);

        $izin = Izin::create([
            'user_id' => auth()->user()->id,
            'perusahaan_id' => $request->perusahaan_id,
            'jenis_izin' => $request->jenis_izin,
            'nomor_izin' => $request->nomor_izin,
            'tanggal_pengajuan' => $request->tanggal_pengajuan,
            'file_dokumen' => 'dokumen/'.$namaFile,
            'status' => 'Menunggu',
            'catatan_verifikasi' => null
        ]);

        Notification::create([
            'pesan' => auth()->user()->name.' mengajukan dokumen baru: '.$izin->jenis_izin,
            'role_tujuan' => 'admin',
            'user_id' => null,
            'status' => 'belum_dibaca',
            'link' => '/izin/detail/'.$izin->id
        ]);

        return redirect('/izin')
        ->with('success','Dokumen berhasil diajukan');
    }


    public function verifikasi($id)
    {
        $data = Izin::with('perusahaan')->find($id);

        return view('izin.verifikasi', compact('data'));
    }


    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required',
            'catatan_verifikasi' => 'required'
        ],[
            'status.required' => 'Status verifikasi wajib dipilih',
            'catatan_verifikasi.required' => 'Catatan verifikasi wajib diisi'
        ]);

        $data = Izin::with('perusahaan')->find($id);

        $data->status = $request->status;

        $data->catatan_verifikasi = $request->catatan_verifikasi;

        $data->save();

        if($request->status == 'Disetujui'){

            $aktivitas = 'Menyetujui Dokumen';

            $pesan = 'Dokumen '.$data->jenis_izin.' telah disetujui. Catatan: '.$request->catatan_verifikasi;

        }else{

            $aktivitas = 'Memberi Catatan Revisi Dokumen';

            $pesan = 'Dokumen '.$data->jenis_izin.' perlu revisi. Catatan: '.$request->catatan_verifikasi;

        }

        RiwayatAdmin::create([
            'admin_id' => auth()->user()->id,
            'izin_id' => $data->id,
            'aktivitas' => $aktivitas,
            'keterangan' => auth()->user()->name.' memverifikasi dokumen '.$data->jenis_izin.' dengan status '.$request->status.'. Catatan: '.$request->catatan_verifikasi
        ]);

        Notification::create([
            'pesan' => $pesan,
            'role_tujuan' => 'perusahaan',
            'user_id' => $data->user_id,
            'status' => 'belum_dibaca',
            'link' => '/izin/detail/'.$data->id
        ]);


        /*
        |--------------------------------
        | KIRIM EMAIL KE PERUSAHAAN
        |--------------------------------
        */

        if($data->perusahaan && $data->perusahaan->email){

            Mail::to($data->perusahaan->email)
            ->send(new VerifikasiDokumenMail($data));

        }


        return redirect('/izin')
        ->with('success','Verifikasi dokumen berhasil disimpan dan email telah dikirim');
    }


    public function setujui($id)
    {
        return redirect('/izin/verifikasi/'.$id);
    }


    public function tolak($id)
    {
        return redirect('/izin/verifikasi/'.$id);
    }


    public function detail($id)
    {
        $data = Izin::with('perusahaan')->find($id);

        return view('izin.detail', compact('data'));
    }


    public function downloadPdf($id)
    {
        $data = Izin::with('perusahaan')->find($id);

        $pdf = Pdf::loadView('izin.pdf', compact('data'));

        return $pdf->download('dokumen_'.$data->id.'.pdf');
    }


    public function exportPdf(Request $request)
    {
        $query = Izin::with('perusahaan');

        if(auth()->user()->role == 'perusahaan'){
            $query->where('user_id', auth()->user()->id);
        }

        if($request->search){
            $query->where(function($q) use ($request){
                $q->where('jenis_izin','like','%'.$request->search.'%')
                ->orWhere('nomor_izin','like','%'.$request->search.'%')
                ->orWhereHas('perusahaan', function($p) use ($request){
                    $p->where('nama_perusahaan','like','%'.$request->search.'%');
                });
            });
        }

        if($request->status){
            $query->where('status',$request->status);
        }

        $data = $query->latest()->get();

        $pdf = Pdf::loadView('izin.laporan_pdf', compact('data'));

        return $pdf->download('laporan_dokumen_pengajuan.pdf');
    }
}