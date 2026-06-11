<!DOCTYPE html>
<html>
<head>

<title>Login Sistem</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:linear-gradient(135deg,#eaf3ee,#f7faf8);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
font-family:Arial, Helvetica, sans-serif;
}

.login-wrapper{
width:900px;
background:white;
border-radius:18px;
overflow:hidden;
box-shadow:0 10px 35px rgba(0,0,0,0.12);
display:flex;
}

.login-left{
width:45%;
background:linear-gradient(180deg,#557c63,#6b8f71);
color:white;
padding:45px 35px;
display:flex;
flex-direction:column;
justify-content:center;
}

.login-left h3{
font-weight:700;
line-height:1.4;
}

.login-left p{
font-size:14px;
opacity:0.9;
margin-top:15px;
}

.login-icon{
width:70px;
height:70px;
background:rgba(255,255,255,0.2);
border-radius:18px;
display:flex;
align-items:center;
justify-content:center;
font-size:34px;
margin-bottom:25px;
}

.login-right{
width:55%;
padding:45px;
}

.login-title{
font-weight:700;
color:#35523d;
margin-bottom:5px;
}

.login-subtitle{
color:#777;
font-size:14px;
margin-bottom:28px;
}

.form-control{
padding:11px 13px;
border-radius:9px;
font-size:14px;
}

.form-control:focus{
border-color:#6b8f71;
box-shadow:0 0 0 0.2rem rgba(107,143,113,0.18);
}

.btn-login{
background:#557c63;
color:white;
border:none;
padding:11px;
border-radius:9px;
font-weight:600;
}

.btn-login:hover{
background:#466b54;
color:white;
}

.alert{
font-size:14px;
border-radius:9px;
}

.footer-text{
font-size:12px;
color:#999;
text-align:center;
margin-top:25px;
}

@media(max-width:768px){

.login-wrapper{
width:92%;
display:block;
}

.login-left{
width:100%;
padding:30px;
}

.login-right{
width:100%;
padding:30px;
}

}

</style>

</head>

<body>

<div class="login-wrapper">

<div class="login-left">

<div class="login-icon">
📄
</div>

<h3>
Sistem Informasi<br>
Pemantauan Dokumen
</h3>

<p>
Kelola pengajuan izin, verifikasi dokumen, dan pemantauan status secara lebih mudah dan terstruktur.
</p>

</div>


<div class="login-right">

<h4 class="login-title">
Masuk ke Sistem
</h4>

<p class="login-subtitle">
Silakan login menggunakan akun yang telah terdaftar.
</p>

@if(session('error'))

<div class="alert alert-danger">
{{ session('error') }}
</div>

@endif

<form method="POST" action="/login">

@csrf

<div class="mb-3">

<label class="form-label">
Email
</label>

<input type="email"
name="email"
class="form-control"
placeholder="Masukkan email"
required>

</div>


<div class="mb-4">

<label class="form-label">
Password
</label>

<input type="password"
name="password"
class="form-control"
placeholder="Masukkan password"
required>

</div>


<button class="btn btn-login w-100">
Login
</button>

</form>

<div class="footer-text">
© Sistem Informasi Pemantauan Dokumen
</div>

</div>

</div>

</body>
</html>