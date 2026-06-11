@extends('layouts.app')

@section('content')

<div class="container mt-4">

<h3 class="mb-4">Edit Data Perusahaan</h3>

<div class="card shadow-sm">
<div class="card-body">

<form action="/perusahaan/update/{{ $data->id }}" method="POST">
@csrf

<div class="row mb-3">
<div class="col-md-6">
<label class="form-label">Nama Perusahaan</label>
<input type="text" name="nama_perusahaan" class="form-control"
value="{{ $data->nama_perusahaan }}">
</div>

<div class="col-md-6">
<label class="form-label">Bidang Usaha</label>
<input type="text" name="bidang_usaha" class="form-control"
value="{{ $data->bidang_usaha }}">
</div>
</div>

<div class="row mb-3">
<div class="col-md-6">
<label class="form-label">Alamat</label>
<input type="text" name="alamat" class="form-control"
value="{{ $data->alamat }}">
</div>

<div class="col-md-6">
<label class="form-label">Telepon</label>
<input type="text" name="telepon" class="form-control"
value="{{ $data->telepon }}">
</div>
</div>

<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control"
value="{{ $data->email }}">
</div>

<button class="btn btn-success">
Update Data
</button>

<a href="/perusahaan" class="btn btn-secondary">
Kembali
</a>

</form>

</div>
</div>

</div>

@endsection