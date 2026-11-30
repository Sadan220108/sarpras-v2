@extends('layouts.app')
@section('title', 'Pengguna')
@section('content')
<div class="top">
    <h1>Pengguna</h1>
    <a href="{{ route('admin.users.create') }}" class="btn blue">+ Tambah akun</a>
</div>
<div class="card scroll">
    <table class="tbl">
        <tr><th>Nama</th><th>Email</th><th>Peran</th><th>Jabatan</th><th>Unit</th><th></th></tr>
        @foreach ($users as $u)
            <tr class="hov">
                <td><b>{{ $u->name }}</b></td>
                <td>{{ $u->email }}</td>
                <td>{{ $roles[$u->role] ?? $u->role }}</td>
                <td>{{ $u->jabatan }}</td>
                <td>{{ $u->unit }}</td>
                <td class="aksi">
                    <a class="link" href="{{ route('admin.users.edit', $u) }}">Ubah</a>
                    @if ($u->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}"
                              onsubmit="return confirm('Hapus akun {{ e($u->name) }}? Tindakan ini tidak bisa dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="link danger">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
</div>
@endsection