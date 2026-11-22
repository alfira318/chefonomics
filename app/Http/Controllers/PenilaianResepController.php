<?php

namespace App\Http\Controllers;

use App\Models\PenilaianResep;
use App\Models\Resep;
use Illuminate\Http\Request;

class PenilaianResepController extends Controller
{
    public function store(Request $request, $resepId)
    {
        $request->validate([
            'nilai' => 'required|integer|min:0|max:100',
            'catatan' => 'nullable|string',
            'status' => 'required|in:pending,revisi,acc',
        ]);

        PenilaianResep::create([
            'resep_id' => $resepId,
            'guru_id' => auth()->id(),
            'nilai' => $request->nilai,
            'catatan' => $request->catatan,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Penilaian resep berhasil disimpan!');
    }
}