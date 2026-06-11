@extends('layouts.app')

@section('content')

<div class="mb-4">

<h3 class="mb-1">Tambah Perusahaan</h3>

<p class="text-muted mb-0">
Tambahkan data perusahaan baru ke dalam sistem.
</p>

</div>


<form action="/perusahaan/store" method="POST">

@csrf

<div class="card">

<div class="card-body">


<div class="row">


<!-- USER PERUSAHAAN -->

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
User Perusahaan
</label>

<select name="user_id" class="form-control" required>

<option value="">
-- Pilih User Perusahaan --
</option>

@foreach($users as $u)

<option value="{{ $u->id }}">
{{ $u->name }} - {{ $u->email }}
</option>

@endforeach

</select>

</div>



<!-- NAMA PERUSAHAAN -->

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Nama Perusahaan
</label>

<input type="text"
name="nama_perusahaan"
class="form-control"
placeholder="Masukkan nama perusahaan"
required>

</div>



<!-- BIDANG USAHA -->

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Bidang Usaha
</label>

<input type="text"
name="bidang_usaha"
class="form-control"
placeholder="Contoh: Teknologi, Perdagangan"
required>

</div>



<!-- TELEPON -->

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Telepon
</label>

<input type="text"
name="telepon"
class="form-control"
placeholder="Masukkan nomor telepon"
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
placeholder="Masukkan email perusahaan"
required>

</div>



<!-- ALAMAT -->

<div class="col-md-12 mb-4">

<label class="form-label fw-semibold">
Alamat
</label>

<textarea name="alamat"
class="form-control"
rows="4"
placeholder="Masukkan alamat perusahaan"
required></textarea>

</div>

</div>



<!-- BUTTON -->

<div class="d-flex gap-2">

<button class="btn btn-primary px-4">
Simpan
</button>

<a href="/perusahaan" class="btn btn-secondary px-4">
Kembali
</a>

</div>

</div>

</div>

</form>

@endsection