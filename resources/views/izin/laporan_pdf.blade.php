<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">

<title>Laporan Pengajuan Izin</title>

<style>
body{
font-family:Arial, sans-serif;
font-size:13px;
color:#333;
}

.judul{
text-align:center;
margin-bottom:25px;
}

.judul h2{
margin:0;
font-size:22px;
}

.judul p{
margin-top:5px;
font-size:13px;
color:#666;
}

table{
width:100%;
border-collapse:collapse;
margin-top:10px;
}

table th{
background:#557c63;
color:white;
padding:9px;
border:1px solid #dcdcdc;
font-size:12px;
}

table td{
padding:8px;
border:1px solid #dcdcdc;
font-size:12px;
vertical-align:top;
}

.footer{
margin-top:30px;
font-size:12px;
text-align:right;
color:#666;
}
</style>

</head>

<body>

<div class="judul">
<h2>Laporan Pengajuan Izin</h2>
<p>Sistem Informasi Pemantauan Dokumen</p>
</div>

<table>
<thead>
<tr>
<th width="35">No</th>
<th>Perusahaan</th>
<th>Jenis Izin</th>
<th>Nomor Izin</th>
<th>Tanggal</th>
<th>Status</th>
</tr>
</thead>

<tbody>

@forelse($data as $d)

<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $d->perusahaan->nama_perusahaan ?? '-' }}</td>
<td>{{ $d->jenis_izin }}</td>
<td>{{ $d->nomor_izin }}</td>
<td>{{ $d->tanggal_pengajuan }}</td>
<td>{{ $d->status }}</td>
</tr>

@empty

<tr>
<td colspan="6" style="text-align:center;padding:20px;">
Tidak ada data pengajuan izin
</td>
</tr>

@endforelse

</tbody>
</table>

<div class="footer">
Dicetak pada: {{ date('d M Y H:i') }}
</div>

</body>
</html>