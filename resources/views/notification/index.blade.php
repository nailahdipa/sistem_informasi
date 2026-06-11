@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

<div>
<h3 class="mb-1">Notifikasi</h3>
<p class="text-muted mb-0">
Lihat seluruh aktivitas dan informasi terbaru sistem.
</p>
</div>

</div>


<div class="card">

<div class="card-body">

@if($data->count() == 0)

<div class="empty-notif text-center py-5">

<div class="notif-empty-icon mb-3">
<i class="bi bi-bell"></i>
</div>

<h5 class="fw-semibold">
Belum ada notifikasi
</h5>

<p class="text-muted mb-0">
Notifikasi terbaru akan muncul di halaman ini.
</p>

</div>

@else

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead class="table-light text-center">

<tr>
<th width="60">No</th>
<th>Pesan</th>
<th width="120">Status</th>
<th width="170">Waktu</th>
<th width="100">Aksi</th>
</tr>

</thead>

<tbody>

@foreach($data as $n)

<tr class="{{ $n->status == 'belum_dibaca' ? 'notif-unread' : '' }}">

<td class="text-center fw-semibold">

{{ ($data->currentPage()-1) * $data->perPage() + $loop->iteration }}

</td>

<td>

<div class="d-flex align-items-start gap-3">

<div class="notif-icon
{{ $n->status == 'belum_dibaca' ? 'notif-icon-new' : 'notif-icon-read' }}">

@if($n->status == 'belum_dibaca')
<i class="bi bi-bell-fill"></i>
@else
<i class="bi bi-check-circle-fill"></i>
@endif

</div>

<div>

@if($n->status == 'belum_dibaca')

<div class="fw-semibold text-dark">
{{ $n->pesan }}
</div>

@else

<div class="text-muted">
{{ $n->pesan }}
</div>

@endif

</div>

</div>

</td>

<td class="text-center">

@if($n->status == 'belum_dibaca')

<span class="badge bg-danger">
Baru
</span>

@else

<span class="badge bg-success">
Dibaca
</span>

@endif

</td>

<td class="text-center text-muted"
style="white-space:nowrap;">

{{ $n->created_at->diffForHumans() }}

</td>

<td class="text-center">

<a href="/notifikasi/baca/{{ $n->id }}"
class="btn btn-primary btn-sm">

<i class="bi bi-eye"></i>

</a>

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


<style>

.notif-unread{
background:#fffdf5;
}

.notif-icon{
width:42px;
height:42px;
border-radius:12px;
display:flex;
align-items:center;
justify-content:center;
font-size:18px;
flex-shrink:0;
}

.notif-icon-new{
background:#fff3cd;
color:#d39e00;
}

.notif-icon-read{
background:#e8f5e9;
color:#198754;
}

.notif-empty-icon{
width:70px;
height:70px;
background:#f1f5f3;
border-radius:18px;
display:flex;
align-items:center;
justify-content:center;
font-size:30px;
color:#557c63;
margin:auto;
}

.empty-notif h5{
color:#35523d;
}

</style>

@endsection