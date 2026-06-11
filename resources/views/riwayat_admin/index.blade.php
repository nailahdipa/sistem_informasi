@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

<div>

<h3 class="mb-1">Riwayat Aktivitas</h3>

<p class="text-muted mb-0">
Riwayat aktivitas admin dan staff dalam sistem.
</p>

</div>

</div>


<div class="card">

<div class="card-body">

@if($data->count() == 0)

<div class="text-center py-5">

<h5 class="text-muted">
Belum ada riwayat aktivitas
</h5>

<p class="text-muted mb-0">
Aktivitas admin dan staff akan muncul di halaman ini.
</p>

</div>

@else

<div class="table-responsive">

<table class="table table-hover align-middle text-center">

<thead class="table-light">

<tr>
<th width="60">No</th>
<th>Petugas</th>
<th>Aktivitas</th>
<th>Keterangan</th>
<th width="170">Waktu</th>
</tr>

</thead>

<tbody>

@foreach($data as $d)

<tr>

<td>
{{ ($data->currentPage()-1) * $data->perPage() + $loop->iteration }}
</td>


<!-- NAMA PETUGAS -->

<td>

@if($d->admin)

<div class="fw-semibold">
{{ $d->admin->name }}
</div>

<small class="text-muted">
{{ ucfirst($d->admin->role) }}
</small>

@else

<span class="text-muted">
User Tidak Ditemukan
</span>

@endif

</td>


<!-- AKTIVITAS -->

<td>

@if($d->aktivitas == 'Menyetujui Izin')

<span class="badge bg-success">
Menyetujui Izin
</span>

@elseif($d->aktivitas == 'Menolak Izin')

<span class="badge bg-danger">
Menolak Izin
</span>

@else

<span class="badge bg-primary">
{{ $d->aktivitas }}
</span>

@endif

</td>


<!-- KETERANGAN -->

<td class="text-start">
{{ $d->keterangan }}
</td>


<!-- WAKTU -->

<td style="white-space:nowrap;">
{{ $d->created_at->diffForHumans() }}
</td>

</tr>

@endforeach

</tbody>

</table>

</div>

<div class="mt-3">
{{ $data->links('pagination::bootstrap-5') }}
</div>

@endif

</div>

</div>

@endsection