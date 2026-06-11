@extends('layouts.app')

@section('content')

<div class="mb-4">

<h3 class="mb-1">Ajukan Dokumen</h3>

<p class="text-muted mb-0">
Isi form berikut untuk mengajukan dokumen perusahaan.
</p>

</div>


<form action="/izin/store" method="POST" enctype="multipart/form-data">

@csrf

<div class="card">

<div class="card-body">

<div class="row">


<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Perusahaan
</label>

<select name="perusahaan_id" class="form-control" required>

<option value="">
-- Pilih Perusahaan --
</option>

@foreach($perusahaan as $p)

<option value="{{ $p->id }}">
{{ $p->nama_perusahaan }}
</option>

@endforeach

</select>

</div>


<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Jenis Dokumen
</label>

<input type="text"
name="jenis_izin"
class="form-control"
placeholder="Masukkan jenis dokumen"
required>

</div>


<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Nomor Dokumen
</label>

<input type="text"
name="nomor_izin"
class="form-control"
placeholder="Masukkan nomor dokumen"
required>

</div>


<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Tanggal Pengajuan
</label>

<input type="date"
name="tanggal_pengajuan"
class="form-control"
required>

</div>


<div class="col-md-12 mb-4">

<label class="form-label fw-semibold">
Upload Dokumen PDF
</label>

<input type="file"
name="file_dokumen"
class="form-control"
accept="application/pdf"
required>

<small class="text-muted">
File dokumen wajib dalam format PDF dengan ukuran maksimal 2MB.
</small>

</div>

</div>


<div class="d-flex gap-2">

<button class="btn btn-success px-4">
<i class="bi bi-upload me-1"></i>
Ajukan Dokumen
</button>

<a href="/izin" class="btn btn-secondary px-4">
<i class="bi bi-arrow-left me-1"></i>
Kembali
</a>

</div>

</div>

</div>

</form>

@endsection