<!DOCTYPE html>
<html>
<head>

<title>Sistem Informasi Pemantauan Dokumen</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f7f5;
font-family:Arial, Helvetica, sans-serif;
color:#2f3e35;
}

.navbar{
background:white;
box-shadow:0 2px 12px rgba(0,0,0,0.06);
padding:14px 0;
}

.navbar-brand{
color:#35523d !important;
font-weight:800;
}

.btn-login{
background:#557c63;
color:white;
border-radius:9px;
padding:8px 18px;
font-weight:600;
}

.btn-login:hover{
background:#456b54;
color:white;
}

.hero{
min-height:86vh;
display:flex;
align-items:center;
background:linear-gradient(135deg,#f4f7f5,#e9f2ec);
}

.badge-hero{
background:#e1eee6;
color:#557c63;
padding:8px 14px;
border-radius:20px;
font-size:14px;
font-weight:600;
display:inline-block;
margin-bottom:18px;
}

.hero-title{
font-size:48px;
font-weight:800;
color:#2f4f3a;
line-height:1.2;
}

.hero-text{
font-size:17px;
color:#666;
line-height:1.8;
margin-top:18px;
}

.btn-main{
background:#557c63;
color:white;
padding:12px 26px;
border-radius:10px;
font-weight:700;
}

.btn-main:hover{
background:#456b54;
color:white;
}

.btn-outline-main{
border:1px solid #557c63;
color:#557c63;
padding:12px 26px;
border-radius:10px;
font-weight:700;
}

.btn-outline-main:hover{
background:#557c63;
color:white;
}

.hero-panel{
background:white;
border-radius:24px;
padding:28px;
box-shadow:0 12px 35px rgba(0,0,0,0.10);
}

.feature-card{
border:none;
border-radius:18px;
box-shadow:0 5px 20px rgba(0,0,0,0.07);
transition:0.25s;
height:100%;
}

.feature-card:hover{
transform:translateY(-4px);
}

.icon-box{
width:56px;
height:56px;
border-radius:16px;
background:#e8f1eb;
display:flex;
align-items:center;
justify-content:center;
font-size:26px;
margin-bottom:15px;
}

.section-title{
font-weight:800;
color:#2f4f3a;
}

.workflow{
background:white;
padding:70px 0;
}

.step-card{
background:#f8faf9;
border-radius:18px;
padding:25px;
height:100%;
border:1px solid #eef1ef;
}

.step-number{
width:42px;
height:42px;
border-radius:50%;
background:#557c63;
color:white;
display:flex;
align-items:center;
justify-content:center;
font-weight:700;
margin-bottom:15px;
}

.footer{
background:#35523d;
color:white;
padding:22px 0;
font-size:14px;
}

@media(max-width:768px){
.hero-title{
font-size:34px;
}

.hero{
padding:50px 0;
}
}

</style>

</head>

<body>

<nav class="navbar">
<div class="container d-flex justify-content-between align-items-center">

<span class="navbar-brand">
Sistem Informasi Pemantauan Dokumen
</span>

<a href="/login" class="btn btn-login">
Login
</a>

</div>
</nav>


<section class="hero">
<div class="container">

<div class="row align-items-center g-5">

<div class="col-md-6">

<span class="badge-hero">
Sistem Digital Perizinan Dokumen
</span>

<h1 class="hero-title">
Pemantauan Dokumen Perizinan Lebih Mudah dan Terstruktur
</h1>

<p class="hero-text">
Sistem ini membantu perusahaan dan admin dalam mengelola pengajuan izin,
memantau status dokumen, melakukan verifikasi, serta menerima notifikasi
status secara cepat dan rapi.
</p>

<div class="d-flex gap-2 mt-4">

<a href="/login" class="btn btn-main">
Masuk ke Sistem
</a>

<a href="#fitur" class="btn btn-outline-main">
Lihat Fitur
</a>

</div>

</div>


<div class="col-md-6">

<div class="hero-panel">

<div class="row g-3">

<div class="col-md-6">
<div class="card feature-card p-4">
<div class="icon-box">📄</div>
<h5>Pengajuan Izin</h5>
<p class="text-muted mb-0">
Perusahaan dapat mengajukan izin dan mengunggah dokumen PDF.
</p>
</div>
</div>

<div class="col-md-6">
<div class="card feature-card p-4">
<div class="icon-box">✅</div>
<h5>Verifikasi Admin</h5>
<p class="text-muted mb-0">
Admin dapat menyetujui atau menolak pengajuan izin.
</p>
</div>
</div>

<div class="col-md-6">
<div class="card feature-card p-4">
<div class="icon-box">🔔</div>
<h5>Notifikasi</h5>
<p class="text-muted mb-0">
Status izin dan aktivitas penting tampil melalui notifikasi.
</p>
</div>
</div>

<div class="col-md-6">
<div class="card feature-card p-4">
<div class="icon-box">📊</div>
<h5>Dashboard</h5>
<p class="text-muted mb-0">
Pantau statistik izin secara ringkas dan informatif.
</p>
</div>
</div>

</div>

</div>

</div>

</div>

</div>
</section>


<section id="fitur" class="py-5">
<div class="container">

<div class="text-center mb-5">
<h2 class="section-title">
Fitur Utama Sistem
</h2>
<p class="text-muted">
Mendukung proses pengajuan, verifikasi, dan pemantauan dokumen perizinan.
</p>
</div>

<div class="row g-4">

<div class="col-md-4">
<div class="card feature-card p-4">
<div class="icon-box">🏢</div>
<h5>Manajemen Perusahaan</h5>
<p class="text-muted mb-0">
Admin dapat mengelola data perusahaan dan akun pengguna perusahaan.
</p>
</div>
</div>

<div class="col-md-4">
<div class="card feature-card p-4">
<div class="icon-box">📁</div>
<h5>Dokumen Terpusat</h5>
<p class="text-muted mb-0">
Dokumen pengajuan tersimpan rapi dan dapat diakses kembali saat diperlukan.
</p>
</div>
</div>

<div class="col-md-4">
<div class="card feature-card p-4">
<div class="icon-box">📌</div>
<h5>Status Real-Time</h5>
<p class="text-muted mb-0">
Perusahaan dapat melihat status pengajuan yang sedang diproses.
</p>
</div>
</div>

</div>

</div>
</section>


<section class="workflow">
<div class="container">

<div class="text-center mb-5">
<h2 class="section-title">
Alur Penggunaan
</h2>
<p class="text-muted">
Proses kerja sistem dibuat sederhana agar mudah digunakan.
</p>
</div>

<div class="row g-4">

<div class="col-md-3">
<div class="step-card">
<div class="step-number">1</div>
<h5>Login Akun</h5>
<p class="text-muted mb-0">
Admin dan perusahaan masuk menggunakan akun masing-masing.
</p>
</div>
</div>

<div class="col-md-3">
<div class="step-card">
<div class="step-number">2</div>
<h5>Ajukan Izin</h5>
<p class="text-muted mb-0">
Perusahaan mengisi data izin dan mengunggah dokumen PDF.
</p>
</div>
</div>

<div class="col-md-3">
<div class="step-card">
<div class="step-number">3</div>
<h5>Verifikasi</h5>
<p class="text-muted mb-0">
Admin memeriksa pengajuan dan menentukan status izin.
</p>
</div>
</div>

<div class="col-md-3">
<div class="step-card">
<div class="step-number">4</div>
<h5>Notifikasi</h5>
<p class="text-muted mb-0">
Perusahaan menerima informasi hasil verifikasi melalui notifikasi.
</p>
</div>
</div>

</div>

</div>
</section>


<footer class="footer">
<div class="container d-flex justify-content-between">

<span>
© Sistem Informasi Pemantauan Dokumen
</span>

<span>
Digitalisasi Pengelolaan Dokumen
</span>

</div>
</footer>

</body>
</html>