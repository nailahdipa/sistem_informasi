<?php

namespace App\Http\Controllers;

use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        if(auth()->user()->role == 'admin'){

            $data = Notification::where('role_tujuan','admin')
            ->latest()
            ->paginate(10);

        }else{

            $data = Notification::where('user_id', auth()->user()->id)
            ->latest()
            ->paginate(10);

        }

        return view('notification.index', compact('data'));
    }

    public function baca($id)
    {
        $notif = Notification::find($id);
    
        if($notif){
            $notif->status = 'dibaca';
            $notif->save();
    
            if($notif->link){
                return redirect($notif->link);
            }
        }
    
        return redirect('/notifikasi');
    }
}