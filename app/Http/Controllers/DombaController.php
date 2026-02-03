<?php

namespace App\Http\Controllers;

use App\Models\Domba;
use App\Models\RekamBobot;
use Illuminate\Http\Request;

class DombaController extends Controller
{
    public function index()
    {
        // Tambahkan pagination dengan 10 item per halaman
        $dombas = Domba::with(['rekamBobots' => function($query) {
            $query->latest()->take(1);
        }])->latest()->paginate(10);
        
        return view('domba.index', compact('dombas'));
    }

    public function create()
    {
        return view('domba.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_domba' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:jantan,betina',
            'tanggal_lahir' => 'nullable|date',
            'induk' => 'nullable|string|max:100',
            'catatan' => 'nullable|string'
        ]);

        Domba::create($request->all());

        return redirect()->route('domba.index')
            ->with('success', 'Data domba berhasil ditambahkan.');
    }

    public function show(Domba $domba)
    {
        // Tambahkan pagination untuk riwayat bobot
        $rekamBobots = $domba->rekamBobots()->latest()->paginate(10);
        
        $dataGrafik = $domba->rekamBobots()
            ->orderBy('tanggal_ukur')
            ->get(['tanggal_ukur', 'bobot'])
            ->map(function($item) {
                return [
                    'tanggal' => $item->tanggal_ukur->format('d-m-Y'),
                    'bobot' => $item->bobot
                ];
            });
            
        return view('domba.show', compact('domba', 'rekamBobots', 'dataGrafik'));
    }

    public function edit(Domba $domba)
    {
        return view('domba.edit', compact('domba'));
    }

    public function update(Request $request, Domba $domba)
    {
        $request->validate([
            'nama_domba' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:jantan,betina',
            'tanggal_lahir' => 'nullable|date',
            'induk' => 'nullable|string|max:100',
            'catatan' => 'nullable|string'
        ]);

        $domba->update($request->all());

        return redirect()->route('domba.index')
            ->with('success', 'Data domba berhasil diperbarui.');
    }

    public function destroy(Domba $domba)
    {
        $domba->delete();

        return redirect()->route('domba.index')
            ->with('success', 'Data domba berhasil dihapus.');
    }

    public function laporan()
    {
        $laporan = Domba::select('dombas.*')
            ->selectSub(function($query) {
                $query->select('bobot')
                    ->from('rekam_bobots')
                    ->whereColumn('domba_id', 'dombas.id')
                    ->orderByDesc('tanggal_ukur')
                    ->limit(1);
            }, 'bobot_terakhir')
            ->selectSub(function($query) {
                $query->select('tanggal_ukur')
                    ->from('rekam_bobots')
                    ->whereColumn('domba_id', 'dombas.id')
                    ->orderByDesc('tanggal_ukur')
                    ->limit(1);
            }, 'tanggal_ukur_terakhir')
            ->paginate(20); // Tambahkan pagination untuk laporan juga

        return view('domba.laporan', compact('laporan'));
    }
}