@extends('layouts.app')

@section('content')

<h3 class="mb-4">Detail Dokumen Pengajuan</h3>

<div class="card shadow-sm">

<div class="card-body">

<table class="table">

<tr>
<th width="250">Perusahaan</th>
<td>{{ $data->perusahaan->nama_perusahaan ?? '-' }}</td>
</tr>

<tr>
<th>Jenis Dokumen</th>
<td>{{ $data->jenis_izin }}</td>
</tr>

<tr>
<th>Nomor Dokumen</th>
<td>{{ $data->nomor_izin }}</td>
</tr>

<tr>
<th>Tanggal Pengajuan</th>
<td>{{ $data->tanggal_pengajuan }}</td>
</tr>

<tr>
<th>Status Verifikasi</th>
<td>

@if($data->status == 'Menunggu')
<span class="badge bg-warning text-dark">
Menunggu Verifikasi
</span>
@endif

@if($data->status == 'Disetujui')
<span class="badge bg-success">
Disetujui
</span>
@endif

@if($data->status == 'Ditolak')
<span class="badge bg-danger">
Perlu Revisi
</span>
@endif

</td>
</tr>


<tr>
<th>Catatan Verifikasi</th>
<td>

@if($data->catatan_verifikasi)

<div class="alert 
@if($data->status == 'Disetujui')
alert-success
@elseif($data->status == 'Ditolak')
alert-danger
@else
alert-warning
@endif
mb-0">

<strong>Catatan:</strong><br>
{{ $data->catatan_verifikasi }}

</div>

@else

<span class="text-muted">
Belum ada catatan verifikasi.
</span>

@endif

</td>
</tr>

</table>

<hr>

<h5 class="mb-3">Preview Dokumen PDF</h5>

<iframe
src="/storage/{{ $data->file_dokumen }}"
width="100%"
height="600px"
style="border:1px solid #ccc;border-radius:8px;">
</iframe>

<div class="mt-4 d-flex gap-2">

<a href="/izin"
class="btn btn-secondary">
<i class="bi bi-arrow-left me-1"></i>
Kembali
</a>

<a href="/izin/download/{{ $data->file_dokumen }}"
class="btn btn-primary">
<i class="bi bi-download me-1"></i>
Download PDF
</a>

@if(auth()->check() && ($data->status == 'Menunggu') && (auth()->user()->role == 'admin' || auth()->user()->role == 'staff'))

<a href="/izin/verifikasi/{{ $data->id }}"
class="btn btn-success">
<i class="bi bi-check-circle me-1"></i>
Verifikasi
</a>

@endif

</div>

</div>

</div>

@endsection