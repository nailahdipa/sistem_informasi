@extends('layouts.app')

@section('content')

<h3>Profile Akun</h3>

<form action="/profile/update" method="POST">

@csrf

<div class="card mb-4">

<div class="card-header">
Data Akun
</div>

<div class="card-body">

<div class="mb-3">
<label>Nama User</label>
<input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
</div>

<div class="mb-3">
<label>Email Login</label>
<input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
</div>

<div class="mb-3">
<label>Password Baru</label>
<input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
</div>

</div>

</div>


@if($perusahaan)

<div class="card mb-4">

<div class="card-header">
Data Perusahaan
</div>

<div class="card-body">

<div class="mb-3">
<label>Nama Perusahaan</label>
<input type="text" name="nama_perusahaan" class="form-control" value="{{ $perusahaan->nama_perusahaan }}">
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat" class="form-control" rows="3">{{ $perusahaan->alamat }}</textarea>
</div>

<div class="mb-3">
<label>Bidang Usaha</label>
<input type="text" name="bidang_usaha" class="form-control" value="{{ $perusahaan->bidang_usaha }}">
</div>

<div class="mb-3">
<label>Telepon</label>
<input type="text" name="telepon" class="form-control" value="{{ $perusahaan->telepon }}">
</div>

<div class="mb-3">
<label>Email Perusahaan</label>
<input type="email" name="email_perusahaan" class="form-control" value="{{ $perusahaan->email }}">
</div>

</div>

</div>

@endif


<button class="btn btn-primary">
Simpan Perubahan
</button>

<a href="/dashboard" class="btn btn-secondary">
Kembali
</a>

</form>

@endsection