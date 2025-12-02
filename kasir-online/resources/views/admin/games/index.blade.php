{{-- resources/views/admin/games/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Kelola Game Digital')

@section('content')
<div class="container-fluid py-4">

    <!-- Header + Tombol Tambah -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Kelola Game Digital</h1>
        <a href="{{ route('games.create') }}" class="btn btn-success shadow">
            <i class="fas fa-plus me-2"></i> Tambah Game
        </a>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Daftar Game -->
    <div class="card shadow border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Nama Game</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($games as $i => $game)
                            <tr>
                                <td class="ps-4">{{ $games->firstItem() + $i }}</td>
                                <td>
                                    <strong>{{ $game->name }}</strong>
                                    @if($game->description)
                                        <br><small class="text-muted">{{ Str::limit($game->description, 60) }}</small>
                                    @endif
                                </td>
                                <td class="text-success fw-bold">Rp {{ number_format($game->price) }}</td>
                                <td>
                                    @if($game->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('games.edit', $game) }}" class="btn btn-warning btn-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('games.destroy', $game) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin hapus {{ addslashes($game->name) }}?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fas fa-gamepad fa-4x mb-3 d-block"></i>
                                    Belum ada game.<br>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($games->hasPages())
            <div class="card-footer bg-white border-0">
                {{ $games->links() }}
            </div>
        @endif
    </div>

</div>
@endsection