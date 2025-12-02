<?php

namespace App\Http\Controllers;

use App\Models\Game;

class GamePlayController extends Controller
{
    public function show($id)
    {
        $game = Game::findOrFail($id);
        $embed = $game->embed_url ?? 'https://itch.io/embed/3652112';

        return view('play', compact('embed'));
    }
}