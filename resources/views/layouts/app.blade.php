<!DOCTYPE html>
<html>
<head>

<title>Sistem Informasi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
background:#f4f7f5;
font-family:Arial, Helvetica, sans-serif;
overflow-x:hidden;
}

.navbar-custom{
background:#557c63;
height:55px;
box-shadow:0 2px 10px rgba(0,0,0,0.15);
z-index:999;
}

.navbar-brand{
font-size:18px;
font-weight:700;
letter-spacing:0.5px;
display:flex;
align-items:center;
height:100%;
}

.navbar-right{
display:flex;
align-items:center;
gap:15px;
}

.notif-dropdown{
position:relative;
}

.notif-button{
background:rgba(255,255,255,0.18);
color:white;
border:none;
border-radius:8px;
padding:7px 12px;
font-size:16px;
position:relative;
}

.notif-button:hover{
background:rgba(255,255,255,0.28);
}

.notif-count{
position:absolute;
top:-7px;
right:-7px;
background:#dc3545;
color:white;
font-size:10px;
border-radius:50%;
min-width:18px;
height:18px;
display:flex;
align-items:center;
justify-content:center;
}

.notif-menu{
display:none;
position:absolute;
right:0;
top:42px;
width:330px;
background:white;
border-radius:10px;
box-shadow:0 6px 20px rgba(0,0,0,0.18);
z-index:1000;
overflow:hidden;
}

.notif-dropdown:hover .notif-menu{
display:block;
}

.notif-header{
background:#f1f5f3;
padding:12px 15px;
font-weight:700;
color:#35523d;
border-bottom:1px solid #e0e0e0;
}

.notif-item{
display:block;
padding:12px 15px;
text-decoration:none;
color:#333;
border-bottom:1px solid #eee;
font-size:14px;
}

.notif-item:hover{
background:#f8f9fa;
color:#333;
}

.notif-item.unread{
background:#fff7e6;
font-weight:600;
}

.notif-time{
display:block;
font-size:12px;
color:#777;
margin-top:4px;
}

.notif-footer{
display:block;
padding:10px 15px;
text-align:center;
text-decoration:none;
color:#557c63;
font-weight:600;
font-size:14px;
background:#fafafa;
}

.profile-dropdown{
position:relative;
}

.profile-button{
background:rgba(255,255,255,0.18);
color:white;
border:none;
border-radius:8px;
padding:7px 12px;
font-size:14px;
display:flex;
align-items:center;
gap:8px;
}

.profile-button:hover{
background:rgba(255,255,255,0.28);
}

.profile-avatar{
width:28px;
height:28px;
border-radius:50%;
background:white;
color:#557c63;
display:flex;
align-items:center;
justify-content:center;
font-weight:700;
}

.profile-menu{
display:none;
position:absolute;
right:0;
top:42px;
width:220px;
background:white;
border-radius:10px;
box-shadow:0 6px 20px rgba(0,0,0,0.18);
z-index:1000;
overflow:hidden;
}

.profile-dropdown:hover .profile-menu{
display:block;
}

.profile-header{
padding:12px 15px;
background:#f1f5f3;
border-bottom:1px solid #e0e0e0;
}

.profile-header strong{
display:block;
font-size:14px;
color:#35523d;
}

.profile-header small{
font-size:12px;
color:#666;
}

.profile-item{
display:block;
padding:11px 15px;
text-decoration:none;
color:#333;
font-size:14px;
border-bottom:1px solid #eee;
}

.profile-item:hover{
background:#f8f9fa;
color:#333;
}

.profile-logout{
color:#dc3545;
font-weight:600;
}

.sidebar{
width:210px;
height:calc(100vh - 55px);
background:linear-gradient(180deg,#6b8f71,#56735c);
position:fixed;
top:55px;
left:0;
padding:20px 15px 10px 15px;
box-shadow:2px 0 12px rgba(0,0,0,0.08);
display:flex;
flex-direction:column;
}

.sidebar a{
display:flex;
align-items:center;
justify-content:space-between;
gap:10px;
color:white;
text-decoration:none;
padding:11px 13px;
margin-bottom:10px;
border-radius:10px;
font-size:15px;
font-weight:500;
transition:all 0.25s ease;
}

.sidebar a span:first-child{
display:flex;
align-items:center;
gap:9px;
}

.sidebar i{
font-size:16px;
line-height:1;
}

.sidebar a:hover{
background:rgba(255,255,255,0.18);
transform:translateX(4px);
color:white;
}

.sidebar a.active{
background:rgba(255,255,255,0.25);
color:white;
font-weight:700;
border:1px solid rgba(255,255,255,0.18);
}

.notif-badge{
background:#dc3545;
color:white;
font-size:11px;
padding:3px 7px;
border-radius:20px;
min-width:22px;
text-align:center;
}

.logout-area{
margin-top:auto;
margin-bottom:0;
}

.logout-btn{
background:#dc3545;
justify-content:flex-start !important;
}

.logout-btn:hover{
background:#bb2d3b !important;
transform:none !important;
}

.content{
margin-left:210px;
padding:70px 25px 25px 25px;
}

.card{
border:none;
border-radius:12px;
box-shadow:0 2px 8px rgba(0,0,0,0.06);
}

.table{
background:white;
border-radius:8px;
overflow:hidden;
font-size:14px;
}

.table th{
padding:9px 7px;
vertical-align:middle;
font-size:14px;
}

.table td{
padding:7px 6px;
vertical-align:middle;
font-size:14px;
}

.btn{
border-radius:7px;
}

.table .btn{
padding:4px 9px;
font-size:13px;
border-radius:6px;
}

.badge{
font-size:12px;
padding:5px 8px;
}

h3{
font-size:22px;
font-weight:700;
margin-bottom:14px;
}

.form-control{
font-size:14px;
padding:8px 12px;
}

</style>

</head>

<body>

@php

use App\Models\Notification;

$jumlahNotif = 0;
$notifTerbaru = collect();

if(Auth::check()){

    if(Auth::user()->role == 'admin'){

        $jumlahNotif = Notification::where('role_tujuan','admin')
        ->where('status','belum_dibaca')
        ->count();

        $notifTerbaru = Notification::where('role_tujuan','admin')
        ->latest()
        ->take(5)
        ->get();

    }else{

        $jumlahNotif = Notification::where('user_id',Auth::user()->id)
        ->where('status','belum_dibaca')
        ->count();

        $notifTerbaru = Notification::where('user_id',Auth::user()->id)
        ->latest()
        ->take(5)
        ->get();

    }

}

@endphp


<nav class="navbar navbar-custom navbar-dark fixed-top">

<div class="container-fluid px-4 d-flex justify-content-between">

<span class="navbar-brand">
Sistem Informasi Pemantauan Dokumen
</span>

<div class="navbar-right">

<div class="notif-dropdown">

<button class="notif-button">
<i class="bi bi-bell-fill"></i>

@if($jumlahNotif > 0)
<span class="notif-count">
{{ $jumlahNotif }}
</span>
@endif

</button>

<div class="notif-menu">

<div class="notif-header">
Notifikasi Terbaru
</div>

@if($notifTerbaru->count() > 0)

@foreach($notifTerbaru as $notif)

<a href="/notifikasi/baca/{{ $notif->id }}"
class="notif-item {{ $notif->status == 'belum_dibaca' ? 'unread' : '' }}">

{{ $notif->pesan }}

<span class="notif-time">
{{ $notif->created_at->diffForHumans() }}
</span>

</a>

@endforeach

@else

<div class="notif-item">
Belum ada notifikasi
</div>

@endif

<a href="/notifikasi" class="notif-footer">
Lihat Semua Notifikasi
</a>

</div>

</div>


<div class="profile-dropdown">

<button class="profile-button">

<span class="profile-avatar">
{{ strtoupper(substr(Auth::user()->name,0,1)) }}
</span>

<span>
{{ Auth::user()->name }}
</span>

</button>

<div class="profile-menu">

<div class="profile-header">
<strong>{{ Auth::user()->name }}</strong>
<small>{{ Auth::user()->email }}</small>
</div>

<a href="/profile" class="profile-item">
<i class="bi bi-person-circle me-2"></i>Profile
</a>

<a href="/logout" class="profile-item profile-logout">
<i class="bi bi-box-arrow-right me-2"></i>Logout
</a>

</div>

</div>

</div>

</div>

</nav>


<div class="sidebar">

<a href="{{ route('dashboard') }}"
class="{{ request()->is('dashboard') ? 'active' : '' }}">
<span><i class="bi bi-speedometer2"></i>Dashboard</span>
</a>


@if(Auth::user()->role == 'admin')

<a href="/perusahaan"
class="{{ request()->is('perusahaan*') ? 'active' : '' }}">
<span><i class="bi bi-building"></i>Perusahaan</span>
</a>

<a href="/user"
class="{{ request()->is('user*') ? 'active' : '' }}">
<span><i class="bi bi-people"></i>Kelola User</span>
</a>

<a href="/izin"
class="{{ request()->is('izin*') ? 'active' : '' }}">
<span><i class="bi bi-clipboard-check"></i>Verifikasi Dokumen</span>
</a>

<a href="/riwayat-admin"
class="{{ request()->is('riwayat-admin*') ? 'active' : '' }}">
<span><i class="bi bi-clock-history"></i>Riwayat Aktivitas</span>
</a>

<a href="/notifikasi"
class="{{ request()->is('notifikasi*') ? 'active' : '' }}">
<span><i class="bi bi-bell"></i>Notifikasi</span>

@if($jumlahNotif > 0)
<span class="notif-badge">
{{ $jumlahNotif }}
</span>
@endif

</a>

@endif


@if(Auth::user()->role == 'staff')

<a href="/izin"
class="{{ request()->is('izin*') ? 'active' : '' }}">
<span><i class="bi bi-clipboard-check"></i>Verifikasi Dokumen</span>
</a>

<a href="/riwayat-admin"
class="{{ request()->is('riwayat-admin*') ? 'active' : '' }}">
<span><i class="bi bi-clock-history"></i>Riwayat Aktivitas</span>
</a>

<a href="/notifikasi"
class="{{ request()->is('notifikasi*') ? 'active' : '' }}">
<span><i class="bi bi-bell"></i>Notifikasi</span>

@if($jumlahNotif > 0)
<span class="notif-badge">
{{ $jumlahNotif }}
</span>
@endif

</a>

@endif


@if(Auth::user()->role == 'perusahaan')

<a href="/izin"
class="{{ request()->is('izin*') ? 'active' : '' }}">
<span><i class="bi bi-folder2-open"></i>Dokumen Saya</span>
</a>

<a href="/notifikasi"
class="{{ request()->is('notifikasi*') ? 'active' : '' }}">
<span><i class="bi bi-bell"></i>Notifikasi</span>

@if($jumlahNotif > 0)
<span class="notif-badge">
{{ $jumlahNotif }}
</span>
@endif

</a>

@endif


<div class="logout-area">

<a href="/logout" class="logout-btn">
<span><i class="bi bi-box-arrow-right"></i>Logout</span>
</a>

</div>

</div>


<div class="content">

@yield('content')

</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))

<script>
Swal.fire({
icon:'success',
title:'Berhasil',
text:'{{ session('success') }}',
showConfirmButton:false,
timer:2000
})
</script>

@endif

@if(session('error'))

<script>
Swal.fire({
icon:'error',
title:'Gagal',
text:'{{ session('error') }}',
showConfirmButton:false,
timer:2000
})
</script>

@endif

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>
</html>