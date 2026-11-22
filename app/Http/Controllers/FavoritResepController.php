<?php

namespace App\Http\Controllers;

use App\Models\FavoritResep;
use Illuminate\Http\Request;

class FavoritResepController extends Controller
{
    public function toggle($resepId)
    {
        $userId = auth()->id();
        $favorit = FavoritResep::where('user_id', $userId)
                    ->where('resep_id', $resepId)
                    ->first();

        if ($favorit) {
            $favorit->delete();
            return redirect()->back()->with('success', 'Resep dihapus dari favorit.');
        }

        FavoritResep::create([
            'user_id' => $userId,
            'resep_id' => $resepId,
        ]);

        return redirect()->back()->with('success', 'Resep berhasil ditambahkan ke favorit!');
    }
}