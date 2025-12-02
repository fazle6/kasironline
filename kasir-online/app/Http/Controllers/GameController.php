<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GameController extends Controller
{
    // ADMIN: Daftar Game (Kelola)
    public function index()
    {
        $games = Game::latest()->paginate(20);
        return view('admin.games.index', compact('games'));
    }

    public function create()
    {
        return view('admin.games.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'itch_url'    => 'required|url|unique:games,itch_url',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_active'   => 'sometimes|boolean',
        ]);

        Game::create([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'itch_url'    => $request->itch_url,
            'price'       => $request->price,
            'description' => $request->description,
            'stock'       => 999,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()->route('games.index')->with('success', 'Game berhasil ditambahkan!');
    }

    public function edit(Game $game)
    {
        return view('admin.games.edit', compact('game'));
    }

    public function update(Request $request, Game $game)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'itch_url'    => 'required|url|unique:games,itch_url,' . $game->id,
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_active'   => 'sometimes|boolean',
        ]);

        $game->update([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'itch_url'    => $request->itch_url,
            'price'       => $request->price,
            'description' => $request->description,
            'is_active'   => $request->boolean('is_active', $game->is_active),
        ]);

        return redirect()->route('games.index')->with('success', 'Game berhasil diupdate!');
    }

    public function destroy(Game $game)
    {
        $game->delete();
        return back()->with('success', 'Game berhasil dihapus!');
    }

    // PUBLIC: Toko Game untuk Pembeli
    public function userStore()
    {
        $games = Game::where('is_active', true)->latest()->get();
        return view('admin.games.user', compact('games'));
    }

    public function userShow($slug)
    {
        $game = Game::where('slug', $slug)
                    ->where('is_active', true)
                    ->firstOrFail();

        // Kalau kamu sudah punya show.blade.php, pakai ini:
        return view('admin.games.show', compact('game'));

        // Kalau belum punya show.blade.php, sementara pakai ini aja:
        // return view('admin.games.user', compact('game'));
    }
}