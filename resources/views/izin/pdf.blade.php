<!DOCTYPE html>
<html>
<head>

<title>Data Izin</title>

<style>

body{
font-family: Arial;
}

table{
width:100%;
border-collapse: collapse;
margin-top:20px;
}

table, th, td{
border:1px solid black;
padding:10px;
}

h2{
text-align:center;
}

</style>

</head>
<body>

<h2>Data Pengajuan Izin</h2>

<table>

<tr>
<th>Nama Perusahaan</th>
<td>{{ $data->perusahaan->nama_perusahaan }}</td>
</tr>

<tr>
<th>Jenis Izin</th>
<td>{{ $data->jenis_izin }}</td>
</tr>

<tr>
<th>Nomor Izin</th>
<td>{{ $data->nomor_izin }}</td>
</tr>

<tr>
<th>Tanggal Pengajuan</th>
<td>{{ $data->tanggal_pengajuan }}</td>
</tr>

<tr>
<th>Status</th>
<td>{{ $data->status }}</td>
</tr>

</table>

</body>
</html>