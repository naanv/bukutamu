@extends('layouts.app')

@section('content')
<h2>Dashboard Admin</h2>

<!-- Daftar Users -->
<div class="card mb-4">
    <div class="card-header">Daftar User</div>
    <div class="card-body">
        <a href="{{ route('admin.users.create') }}" class="btn btn-success mb-3">Tambah User</a>
        <a href="{{ route('admin.admins.create') }}" class="btn btn-success mb-3">Tambah Admin</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $index => $user)
                <tr>
                    <td>{{ $index+1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus user?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Daftar Pesan -->
<div class="card">
    <div class="card-header">Semua Pesan</div>
    <div class="card-body">
        @foreach($messages as $msg)
        <div class="card mb-2">
            <div class="card-body">
                <h5>{{ $msg->nama_tamu }} ({{ $msg->user->name }})</h5>
                <p>{{ $msg->pesan }}</p>
                <small>{{ $msg->created_at->diffForHumans() }}</small>
                <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" class="mt-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus pesan ini?')">Hapus Pesan</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection