@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

<div>
<h3 class="mb-1">Data Perusahaan</h3>
<p class="text-muted mb-0">Kelola data perusahaan yang terdaftar dalam sistem.</p>
</div>

<a href="/perusahaan/create" class="btn btn-success">
+ Tambah Perusahaan
</a>

</div>


<div class="card mb-3">

<div class="card-body">

<form method="GET" action="/perusahaan">

<div class="row g-2 align-items-center">

<div class="col-md-5">

<input type="text"
name="search"
class="form-control"
placeholder="Cari nama perusahaan..."
value="{{ request('search') }}">

</div>

<div class="col-md-2">

<button type="submit" class="btn btn-primary w-100">
Cari
</button>

</div>

@if(request('search'))

<div class="col-md-2">

<a href="/perusahaan" class="btn btn-secondary w-100">
Reset
</a>

</div>

@endif

</div>

</form>

</div>

</div>


<div class="card">

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover text-center align-middle">

<thead class="table-light">

<tr>

<th width="60">No</th>
<th>Nama</th>
<th>Alamat</th>
<th>Bidang Usaha</th>
<th>Telepon</th>
<th>Email</th>
<th width="160">Aksi</th>

</tr>

</thead>

<tbody>

@forelse($data as $d)

<tr>

<td>
{{ ($data->currentPage()-1) * $data->perPage() + $loop->iteration }}
</td>

<td class="text-start fw-semibold">
{{ $d->nama_perusahaan }}
</td>

<td class="text-start">
{{ $d->alamat }}
</td>

<td>
{{ $d->bidang_usaha }}
</td>

<td style="white-space:nowrap;">
{{ $d->telepon }}
</td>

<td style="word-break:break-word; min-width:200px;">
{{ $d->email }}
</td>

<td style="white-space:nowrap;">

<a href="/perusahaan/edit/{{ $d->id }}"
class="btn btn-warning btn-sm">
Edit
</a>

<button class="btn btn-danger btn-sm btn-delete"
data-id="{{ $d->id }}">
Hapus
</button>

</td>

</tr>

@empty

<tr>
<td colspan="7" class="text-muted py-4">
Belum ada data perusahaan.
</td>
</tr>

@endforelse

</tbody>

</table>

</div>


<div class="mt-3">

{{ $data->links('pagination::bootstrap-5') }}

</div>

</div>

</div>



<script>

document.querySelectorAll('.btn-delete').forEach(button => {

button.addEventListener('click', function() {

let id = this.getAttribute('data-id');

Swal.fire({

title: 'Hapus Data?',

text: 'Data perusahaan akan dihapus!',

icon: 'warning',

width: '400px',

showCancelButton: true,

confirmButtonColor: '#dc3545',

cancelButtonColor: '#6c757d',

confirmButtonText: 'Ya, Hapus',

cancelButtonText: 'Batal',

customClass:{
popup:'rounded-3',
confirmButton:'btn btn-danger',
cancelButton:'btn btn-secondary'
},

buttonsStyling:false

}).then((result)=>{

if(result.isConfirmed){

window.location="/perusahaan/delete/"+id;

}

});

});

});

</script>

@endsection