@extends('layouts.app')

@section('content')

<div class="mb-4">

<h3 class="mb-1">Tambah Akun User</h3>

<p class="text-muted mb-0">
Tambahkan akun Admin, Staff, atau Perusahaan.
</p>

</div>


<form action="/user/store" method="POST">

@csrf

<div class="card">

<div class="card-body">

<div class="row">


<!-- NAMA -->

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Nama User
</label>

<input type="text"
name="name"
class="form-control"
placeholder="Masukkan nama user"
required>

</div>


<!-- EMAIL -->

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Email
</label>

<input type="email"
name="email"
class="form-control"
placeholder="Masukkan email"
required>

</div>


<!-- PASSWORD -->

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Password
</label>

<input type="password"
name="password"
class="form-control"
placeholder="Masukkan password"
required>

</div>


<!-- ROLE -->

<div class="col-md-6 mb-4">

<label class="form-label fw-semibold">
Role
</label>

<select name="role" class="form-control" required>

<option value="">
-- Pilih Role --
</option>

<option value="admin">
Admin
</option>

<option value="staff">
Staff
</option>

<option value="perusahaan">
Perusahaan
</option>

</select>

</div>

</div>


<!-- BUTTON -->

<div class="d-flex gap-2">

<button class="btn btn-primary px-4">
Simpan
</button>

<a href="/user" class="btn btn-secondary px-4">
Kembali
</a>

</div>

</div>

</div>

</form>

@endsection     