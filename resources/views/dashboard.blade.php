@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

<div>
<h3 class="mb-1">
@if(auth()->user()->role == 'admin')
Dashboard Admin
@elseif(auth()->user()->role == 'staff')
Dashboard Staff
@else
Dashboard Perusahaan
@endif
</h3>

<p class="text-muted mb-0">
Ringkasan pemantauan dokumen, izin, dan surat pemanggilan.
</p>
</div>

</div>


<div class="row g-3">

@if(auth()->user()->role == 'admin')

<div class="col-md-3">
<div class="card stat-card border-0 shadow-sm">
<div class="card-body">
<div class="d-flex justify-content-between align-items-center">
<div>
<p class="text-muted mb-1">Total Perusahaan</p>
<h3 class="mb-0">{{ $totalPerusahaan }}</h3>
</div>
<div class="stat-icon bg-primary-soft">
🏢
</div>
</div>
</div>
</div>
</div>

@endif


<div class="col-md-3">
<div class="card stat-card border-0 shadow-sm">
<div class="card-body">
<div class="d-flex justify-content-between align-items-center">
<div>
<p class="text-muted mb-1">Total Izin</p>
<h3 class="mb-0">{{ $totalIzin }}</h3>
</div>
<div class="stat-icon bg-info-soft">
📄
</div>
</div>
</div>
</div>
</div>


<div class="col-md-3">
<div class="card stat-card border-0 shadow-sm">
<div class="card-body">
<div class="d-flex justify-content-between align-items-center">
<div>
<p class="text-muted mb-1">Menunggu</p>
<h3 class="mb-0">{{ $izinMenunggu }}</h3>
</div>
<div class="stat-icon bg-warning-soft">
⏳
</div>
</div>
</div>
</div>
</div>


<div class="col-md-3">
<div class="card stat-card border-0 shadow-sm">
<div class="card-body">
<div class="d-flex justify-content-between align-items-center">
<div>
<p class="text-muted mb-1">Disetujui</p>
<h3 class="mb-0">{{ $izinDisetujui }}</h3>
</div>
<div class="stat-icon bg-success-soft">
✅
</div>
</div>
</div>
</div>
</div>


<div class="col-md-3">
<div class="card stat-card border-0 shadow-sm">
<div class="card-body">
<div class="d-flex justify-content-between align-items-center">
<div>
<p class="text-muted mb-1">Ditolak</p>
<h3 class="mb-0">{{ $izinDitolak }}</h3>
</div>
<div class="stat-icon bg-danger-soft">
❌
</div>
</div>
</div>
</div>
</div>


<div class="col-md-3">
<div class="card stat-card border-0 shadow-sm">
<div class="card-body">
<div class="d-flex justify-content-between align-items-center">
<div>
<p class="text-muted mb-1">Total Surat</p>
<h3 class="mb-0">{{ $totalSurat }}</h3>
</div>
<div class="stat-icon bg-purple-soft">
✉️
</div>
</div>
</div>
</div>
</div>


<div class="col-md-3">
<div class="card stat-card border-0 shadow-sm">
<div class="card-body">
<div class="d-flex justify-content-between align-items-center">
<div>
<p class="text-muted mb-1">Belum Dipanggil</p>
<h3 class="mb-0">{{ $suratBelumDipanggil }}</h3>
</div>
<div class="stat-icon bg-warning-soft">
📬
</div>
</div>
</div>
</div>
</div>


<div class="col-md-3">
<div class="card stat-card border-0 shadow-sm">
<div class="card-body">
<div class="d-flex justify-content-between align-items-center">
<div>
<p class="text-muted mb-1">Sudah Dipanggil</p>
<h3 class="mb-0">{{ $suratSudahDipanggil }}</h3>
</div>
<div class="stat-icon bg-success-soft">
📨
</div>
</div>
</div>
</div>
</div>

</div>


<div class="row mt-4 g-3">

<div class="col-md-4">
<div class="card border-0 shadow-sm h-100">

<div class="card-header bg-white fw-semibold">
Statistik Status Izin
</div>

<div class="card-body text-center">

<div style="width:260px;margin:auto;">
<canvas id="chartIzin"></canvas>
</div>

</div>

</div>
</div>


<div class="col-md-8">
<div class="card border-0 shadow-sm h-100">

<div class="card-header bg-white fw-semibold">

@if(auth()->user()->role == 'admin' || auth()->user()->role == 'staff')
Pengajuan Izin Terbaru
@else
Pengajuan Izin Saya
@endif

</div>

<div class="card-body">

<table class="table table-hover align-middle text-center">

<thead class="table-light">
<tr>
<th>No</th>
<th>Jenis Izin</th>
<th>Nomor</th>
<th>Tanggal</th>
<th>Status</th>
</tr>
</thead>

<tbody>

@forelse($izinTerbaru as $d)

<tr>

<td>{{ $loop->iteration }}</td>

<td class="text-start">{{ $d->jenis_izin }}</td>

<td>{{ $d->nomor_izin }}</td>

<td style="white-space:nowrap;">
{{ $d->tanggal_pengajuan }}
</td>

<td>

@if($d->status == 'Menunggu')

<span class="badge bg-warning">
Menunggu
</span>

@elseif($d->status == 'Disetujui')

<span class="badge bg-success">
Disetujui
</span>

@else

<span class="badge bg-danger">
Ditolak
</span>

@endif

</td>

</tr>

@empty

<tr>
<td colspan="5" class="text-muted py-4">
Belum ada data pengajuan izin.
</td>
</tr>

@endforelse

</tbody>

</table>

</div>

</div>
</div>

</div>


<style>

.stat-card{
border-radius:14px;
transition:0.25s;
}

.stat-card:hover{
transform:translateY(-3px);
}

.stat-icon{
width:46px;
height:46px;
border-radius:12px;
display:flex;
align-items:center;
justify-content:center;
font-size:22px;
}

.bg-primary-soft{
background:#e7f0ff;
}

.bg-info-soft{
background:#e6f7fb;
}

.bg-warning-soft{
background:#fff4d8;
}

.bg-success-soft{
background:#e6f4ea;
}

.bg-danger-soft{
background:#fdeaea;
}

.bg-purple-soft{
background:#efe7ff;
}

.card-header{
border-bottom:1px solid #eef0ee;
}

</style>


<script>

document.addEventListener("DOMContentLoaded", function(){

const ctx = document.getElementById('chartIzin').getContext('2d');

new Chart(ctx, {

type:'doughnut',

data:{

labels:['Menunggu','Disetujui','Ditolak'],

datasets:[{

data:[
{{ $izinMenunggu }},
{{ $izinDisetujui }},
{{ $izinDitolak }}
],

backgroundColor:[
'#ffc107',
'#198754',
'#dc3545'
],

borderWidth:0

}]

},

options:{
responsive:true,
maintainAspectRatio:true,
cutout:'65%'
}

});

});

</script>

@endsection