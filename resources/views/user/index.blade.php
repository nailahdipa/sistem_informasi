@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

<div>
<h3 class="mb-1">Kelola User</h3>
<p class="text-muted mb-0">Kelola akun admin, staff, dan perusahaan yang dapat mengakses sistem.</p>
</div>

<a href="/user/create" class="btn btn-success">
+ Tambah Akun
</a>

</div>


<div class="card">

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover text-center align-middle">

<thead class="table-light">

<tr>
<th width="60">No</th>
<th>Nama</th>
<th>Email</th>
<th>Role</th>
<th width="120">Aksi</th>
</tr>

</thead>

<tbody>

@forelse($data as $user)

<tr>

<td>
{{ ($data->currentPage()-1) * $data->perPage() + $loop->iteration }}
</td>

<td class="text-start fw-semibold">
{{ $user->name }}
</td>

<td class="text-start">
{{ $user->email }}
</td>

<td>

@if($user->role == 'admin')

<span class="badge bg-dark">
Admin
</span>

@elseif($user->role == 'staff')

<span class="badge bg-success">
Staff
</span>

@else

<span class="badge bg-primary">
Perusahaan
</span>

@endif

</td>

<td>

<a href="/user/delete/{{ $user->id }}"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus akun ini?')">
Hapus
</a>

</td>

</tr>

@empty

<tr>
<td colspan="5" class="text-muted py-4">
Belum ada data user.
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

@endsection