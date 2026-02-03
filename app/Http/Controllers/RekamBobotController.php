<?php

namespace App\Http\Controllers;

use App\Models\Domba;
use App\Models\RekamBobot;
use Illuminate\Http\Request;

class RekamBobotController extends Controller
{
    public function create(Domba $domba)
    {
        return view('rekam-bobot.create', compact('domba'));
    }

    public function store(Request $request, Domba $domba)
    {
        $request->validate([
            'bobot' => 'required|numeric|min:0|max:500',
            'tanggal_ukur' => 'required|date',
            'kondisi_kesehatan' => 'nullable|string|max:255',
            'pemberian_pakan' => 'nullable|string|max:255'
        ]);

        $rekamBobot = new RekamBobot($request->all());
        $domba->rekamBobots()->save($rekamBobot);

        return redirect()->route('domba.show', $domba)
            ->with('success', 'Rekam bobot berhasil ditambahkan.');
    }

    public function edit(Domba $domba, RekamBobot $rekamBobot)
    {
        return view('rekam-bobot.edit', compact('domba', 'rekamBobot'));
    }

    public function update(Request $request, Domba $domba, RekamBobot $rekamBobot)
    {
        $request->validate([
            'bobot' => 'required|numeric|min:0|max:500',
            'tanggal_ukur' => 'required|date',
            'kondisi_kesehatan' => 'nullable|string|max:255',
            'pemberian_pakan' => 'nullable|string|max:255'
        ]);

        $rekamBobot->update($request->all());

        return redirect()->route('domba.show', $domba)
            ->with('success', 'Rekam bobot berhasil diperbarui.');
    }

    public function destroy(Domba $domba, RekamBobot $rekamBobot)
    {
        $rekamBobot->delete();

        return redirect()->route('domba.show', $domba)
            ->with('success', 'Rekam bobot berhasil dihapus.');
    }
}