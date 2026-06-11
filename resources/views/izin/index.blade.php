@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

<div>
<h3 class="mb-1">Data Dokumen Pengajuan</h3>
<p class="text-muted mb-0">
Kelola dan pantau status dokumen perusahaan.
</p>
</div>

<div class="d-flex gap-2">

<a href="/izin/export-pdf?search={{ request('search') }}&status={{ request('status') }}"
class="btn btn-danger">
<i class="bi bi-file-earmark-pdf me-1"></i>
Export PDF
</a>

@if(auth()->user()->role == 'perusahaan')

<a href="/izin/create" class="btn btn-success">
+ Ajukan Dokumen
</a>

@endif

</div>

</div>


<div class="card mb-3">

<div class="card-body">

<form method="GET" action="/izin">

<div class="row g-2 align-items-center">

<div class="col-md-5">

<input type="text"
name="search"
class="form-control"
placeholder="Cari jenis dokumen, nomor dokumen, atau perusahaan..."
value="{{ request('search') }}">

</div>

<div class="col-md-2">

<button type="submit" class="btn btn-primary w-100">
Cari
</button>

</div>

@if(request('search') || request('status'))

<div class="col-md-2">

<a href="/izin" class="btn btn-secondary w-100">
Reset
</a>

</div>

@endif

</div>

</form>


@if(auth()->check() && (auth()->user()->role == 'admin' || auth()->user()->role == 'staff'))

<div class="mt-3 d-flex flex-wrap gap-2">

<a href="/izin"
class="btn btn-sm {{ request('status') == '' ? 'btn-dark' : 'btn-outline-secondary' }}">
Semua
</a>

<a href="/izin?status=Menunggu"
class="btn btn-sm {{ request('status') == 'Menunggu' ? 'btn-warning' : 'btn-outline-warning' }}">
Menunggu
</a>

<a href="/izin?status=Disetujui"
class="btn btn-sm {{ request('status') == 'Disetujui' ? 'btn-success' : 'btn-outline-success' }}">
Disetujui
</a>

<a href="/izin?status=Ditolak"
class="btn btn-sm {{ request('status') == 'Ditolak' ? 'btn-danger' : 'btn-outline-danger' }}">
Perlu Revisi
</a>

</div>

@endif

</div>

</div>


<div class="card">

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover align-middle text-center">

<thead class="table-light">

<tr>
<th width="60">No</th>
<th>Nama Perusahaan</th>
<th>Jenis Dokumen</th>
<th>Nomor</th>
<th>Tanggal</th>
<th>Status</th>
<th>Catatan Verifikasi</th>
<th>File</th>
<th>PDF</th>

@if(auth()->check() && (auth()->user()->role == 'admin' || auth()->user()->role == 'staff'))
<th width="130">Aksi</th>
@endif

</tr>

</thead>

<tbody>

@forelse($data as $row)

<tr>

<td>
{{ ($data->currentPage()-1) * $data->perPage() + $loop->iteration }}
</td>

<td class="text-start fw-semibold">
{{ $row->perusahaan->nama_perusahaan ?? '-' }}
</td>

<td class="text-start">
{{ $row->jenis_izin }}
</td>

<td>
{{ $row->nomor_izin }}
</td>

<td style="white-space:nowrap;">
{{ $row->tanggal_pengajuan }}
</td>

<td>

@if($row->status == 'Menunggu')

<span class="badge bg-warning text-dark">
Menunggu
</span>

@endif

@if($row->status == 'Disetujui')

<span class="badge bg-success">
Disetujui
</span>

@endif

@if($row->status == 'Ditolak')

<span class="badge bg-danger">
Perlu Revisi
</span>

@endif

</td>

<td class="text-start">

@if($row->catatan_verifikasi)

<span class="small">
{{ Str::limit($row->catatan_verifikasi, 60) }}
</span>

@else

<span class="text-muted small">
Belum ada catatan
</span>

@endif

</td>

<td style="white-space:nowrap;">

<a href="/storage/{{ $row->file_dokumen }}"
target="_blank"
class="btn btn-info btn-sm">
Lihat
</a>

</td>

<td style="white-space:nowrap;">

<a href="/izin/pdf/{{ $row->id }}"
class="btn btn-secondary btn-sm">
PDF
</a>

</td>

@if(auth()->check() && (auth()->user()->role == 'admin' || auth()->user()->role == 'staff'))

<td style="white-space:nowrap;">

@if($row->status == 'Menunggu')

<a href="/izin/verifikasi/{{ $row->id }}"
class="btn btn-primary btn-sm">
Verifikasi
</a>

@else

<a href="/izin/detail/{{ $row->id }}"
class="btn btn-outline-secondary btn-sm">
Detail
</a>

@endif

</td>

@endif

</tr>

@empty

<tr>
<td colspan="{{ auth()->check() && (auth()->user()->role == 'admin' || auth()->user()->role == 'staff') ? '10' : '9' }}"
class="text-muted py-4">

Belum ada data dokumen pengajuan.

</td>
</tr>

@endforelse

</tbody>

</table>

</div>

<div class="mt-3">

{{ $data->appends(request()->query())->links('pagination::bootstrap-5') }}

</div>

</div>

</div>

@endsection