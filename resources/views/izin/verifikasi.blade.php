@extends('layouts.app')

@section('content')

<div class="mb-4">

<h3 class="mb-1">Verifikasi Dokumen Pengajuan</h3>

<p class="text-muted mb-0">
Periksa detail dokumen, status, dan catatan kekurangan sebelum menyimpan hasil verifikasi.
</p>

</div>


<div class="row g-3">

<div class="col-md-5">

<div class="card mb-3">

<div class="card-header bg-white fw-semibold">
Detail Perusahaan & Dokumen
</div>

<div class="card-body">

<p class="mb-2">
<strong>Perusahaan:</strong><br>
{{ $data->perusahaan->nama_perusahaan ?? '-' }}
</p>

<p class="mb-2">
<strong>Jenis Dokumen:</strong><br>
{{ $data->jenis_izin }}
</p>

<p class="mb-2">
<strong>Nomor Dokumen:</strong><br>
{{ $data->nomor_izin }}
</p>

<p class="mb-2">
<strong>Tanggal Pengajuan:</strong><br>
{{ $data->tanggal_pengajuan }}
</p>

<p class="mb-2">
<strong>Status Saat Ini:</strong><br>

@if($data->status == 'Menunggu')
<span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
@elseif($data->status == 'Disetujui')
<span class="badge bg-success">Disetujui</span>
@else
<span class="badge bg-danger">Perlu Revisi</span>
@endif

</p>

<p class="mb-0">
<strong>Dokumen PDF:</strong><br>
<a href="/storage/{{ $data->file_dokumen }}" target="_blank" class="btn btn-info btn-sm mt-2">
<i class="bi bi-file-earmark-pdf me-1"></i>
Buka Dokumen
</a>
</p>

</div>

</div>


<div class="card">

<div class="card-header bg-white fw-semibold">
Catatan Verifikasi Sebelumnya
</div>

<div class="card-body">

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

{{ $data->catatan_verifikasi }}

</div>

@else

<div class="alert alert-secondary mb-0">
Belum ada catatan verifikasi sebelumnya.
</div>

@endif

</div>

</div>

</div>


<div class="col-md-7">

<div class="card mb-3">

<div class="card-header bg-white fw-semibold">
Preview Dokumen
</div>

<div class="card-body">

<iframe
src="/storage/{{ $data->file_dokumen }}"
width="100%"
height="420px"
style="border:1px solid #ddd;border-radius:8px;">
</iframe>

</div>

</div>


<div class="card">

<div class="card-header bg-white fw-semibold">
Form Hasil Verifikasi
</div>

<div class="card-body">

<form action="/izin/update_status/{{ $data->id }}" method="POST">

@csrf

<div class="mb-3">

<label class="form-label fw-semibold">
Status Verifikasi
</label>

<select name="status" class="form-control" required>

<option value="">
-- Pilih Status --
</option>

<option value="Disetujui" {{ old('status', $data->status) == 'Disetujui' ? 'selected' : '' }}>
Disetujui
</option>

<option value="Ditolak" {{ old('status', $data->status) == 'Ditolak' ? 'selected' : '' }}>
Perlu Revisi
</option>

</select>

</div>


<div class="mb-3">

<label class="form-label fw-semibold">
Catatan Kekurangan / Hasil Verifikasi
</label>

<textarea name="catatan_verifikasi"
class="form-control"
rows="5"
placeholder="Contoh: Dokumen NPWP belum lengkap / Dokumen sudah sesuai."
required>{{ old('catatan_verifikasi', $data->catatan_verifikasi) }}</textarea>

<small class="text-muted">
Catatan ini akan dikirim ke perusahaan melalui notifikasi website dan email.
</small>

</div>


<div class="d-flex gap-2">

<button class="btn btn-primary px-4">
<i class="bi bi-check-circle me-1"></i>
Simpan Verifikasi
</button>

<a href="/izin/detail/{{ $data->id }}" class="btn btn-info px-4 text-white">
<i class="bi bi-eye me-1"></i>
Detail
</a>

<a href="/izin" class="btn btn-secondary px-4">
<i class="bi bi-arrow-left me-1"></i>
Kembali
</a>

</div>

</form>

</div>

</div>

</div>

</div>

@endsection