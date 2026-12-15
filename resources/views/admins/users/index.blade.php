
@extends('admins.layouts.app')

@section('title', 'Kelola Akun User')

@section('content')

<div class="page-header">
    <div>
        <div class="breadcrumb">Admin / Kelola Akun User</div>
        <h1>Kelola Akun User</h1>
        <p>Kelola data akun pengguna website Peken Mojo.</p>
    </div>
</div>

{{-- STATISTIK --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-top">
            <small>Total Akun User</small>
            <div class="stat-icon">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>
        <h2>{{ $totalUser }}</h2>
    </div>
</div>

{{-- NOTIFIKASI --}}
@if(session('success'))
    <div class="alert-success">
        <i class="fa-solid fa-circle-check"></i>
        {{ session('success') }}
    </div>
@endif

{{-- TABEL USER --}}
<div class="content-card">

    <div class="card-heading">
        <div>
            <h3>Daftar Pengguna</h3>
            <p class="table-description">
                Informasi seluruh akun pengguna Peken Mojo.
            </p>
        </div>
    </div>

    {{-- SEARCH DAN FILTER --}}
    <form action="{{ route('admin.users.index') }}"
          method="GET"
          class="filter-bar">

        <div class="search-input">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input
                type="text"
                name="search"
                placeholder="Cari nama atau email..."
                value="{{ request('search') }}">
        </div>

        <select name="role">
            <option value="">Semua Role</option>
            <option value="user"
                {{ request('role') == 'user' ? 'selected' : '' }}>
                User
            </option>
        </select>

        <button type="submit" class="btn-primary">
            Cari
        </button>

    </form>

    {{-- TABEL --}}
    <div class="table-wrapper">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pengguna</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Role</th>
                    <th>Tanggal Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($users as $user)

                    <tr>
                        <td>
                            {{ $users->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <div class="user-name">
                                <div class="user-avatar">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>

                                <strong>{{ $user->name }}</strong>
                            </div>
                        </td>

                        <td>{{ $user->email }}</td>

                        <td>{{ $user->no_hp ?? '-' }}</td>

                        <td>
                            <span class="role-badge">User</span>
                        </td>

                        <td>
                            {{ $user->created_at->format('d M Y') }}
                        </td>

                        <td>
                            <div class="action-group">

                                <a href="{{ route('admin.users.show', $user->id) }}"
                                   class="action-btn"
                                   title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>


                                <form action="{{ route('admin.users.destroy', $user->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus akun ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="action-btn delete-btn"
                                            title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty-data">
                            <i class="fa-solid fa-users"></i>
                            <p>Belum ada akun pengguna.</p>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="pagination-wrapper">
        <span>
            Menampilkan {{ $users->firstItem() ?? 0 }}
            - {{ $users->lastItem() ?? 0 }}
            dari {{ $users->total() }} pengguna
        </span>

        {{ $users->links() }}
    </div>

</div>

@endsection
