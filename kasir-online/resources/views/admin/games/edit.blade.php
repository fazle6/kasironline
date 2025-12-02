@extends('layouts.app')
@section('title', 'Edit Game')

@section('content')
<div class="container-fluid py-4">
    <h1 class="h3 mb-4">Edit Game</h1>

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ url('/games/'.$game->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label>Nama Game</label>
                    <input type="text" name="name" class="form-control" value="{{ $game->name }}" required>
                </div>
                <div class="mb-3">
                    <label>Link itch.io</label>
                    <input type="url" name="itch_url" class="form-control" value="{{ $game->itch_url }}" required>
                </div>
                <div class="mb-3">
                    <label>Harga (Rp)</label>
                    <input type="number" name="price" class="form-control" value="{{ $game->price }}" required>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="4">{{ $game->description }}</textarea>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" {{ $game->is_active ? 'checked' : '' }}>
                    <label class="form-check-label">Aktif (tampil di toko)</label>
                </div>
                <button type="submit" class="btn btn-success">Update Game</button>
                <a href="{{ url('/games') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection