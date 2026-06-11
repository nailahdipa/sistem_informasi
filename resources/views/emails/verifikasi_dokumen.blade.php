<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Hasil Verifikasi Dokumen</title>
</head>

<body style="font-family: Arial, sans-serif; background:#f4f7f5; padding:20px;">

<div style="max-width:650px; margin:auto; background:white; padding:25px; border-radius:10px; border:1px solid #ddd;">

<h2 style="color:#557c63; margin-top:0;">
Hasil Verifikasi Dokumen
</h2>

<p>
Yth. <strong>{{ $data->perusahaan->nama_perusahaan ?? 'Perusahaan' }}</strong>,
</p>

<p>
Dokumen pengajuan Anda telah diverifikasi oleh petugas.
</p>

<table style="width:100%; border-collapse:collapse; margin-top:20px;">

<tr>
<td style="padding:8px; border:1px solid #ddd; font-weight:bold;">Jenis Dokumen</td>
<td style="padding:8px; border:1px solid #ddd;">{{ $data->jenis_izin }}</td>
</tr>

<tr>
<td style="padding:8px; border:1px solid #ddd; font-weight:bold;">Nomor Dokumen</td>
<td style="padding:8px; border:1px solid #ddd;">{{ $data->nomor_izin }}</td>
</tr>

<tr>
<td style="padding:8px; border:1px solid #ddd; font-weight:bold;">Status</td>
<td style="padding:8px; border:1px solid #ddd;">
@if($data->status == 'Disetujui')
Disetujui
@elseif($data->status == 'Ditolak')
Perlu Revisi
@else
Menunggu Verifikasi
@endif
</td>
</tr>

<tr>
<td style="padding:8px; border:1px solid #ddd; font-weight:bold;">Catatan Verifikasi</td>
<td style="padding:8px; border:1px solid #ddd;">
{{ $data->catatan_verifikasi ?? '-' }}
</td>
</tr>

</table>

<p style="margin-top:20px;">
Silakan login ke sistem untuk melihat detail dokumen dan tindak lanjut verifikasi.
</p>

<a href="{{ url('/izin/detail/'.$data->id) }}"
style="display:inline-block; background:#557c63; color:white; padding:10px 18px; text-decoration:none; border-radius:6px; margin-top:10px;">
Lihat Detail Dokumen
</a>

<p style="margin-top:30px; font-size:13px; color:#777;">
Email ini dikirim otomatis oleh Sistem Informasi Pemantauan Dokumen.
</p>

</div>

</body>
</html>