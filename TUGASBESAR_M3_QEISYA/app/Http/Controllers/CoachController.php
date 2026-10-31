<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use Illuminate\Http\Request;

class CoachController extends Controller
{
    public function index(Request $request)
    {
        $cabor = $request->cabor;

        if ($cabor) {
            $coaches = Coach::where('cabor', $cabor)->orderBy('id', 'desc')->get();
        } else {
            $coaches = Coach::orderBy('id', 'desc')->get();
        }

        $cabors = ['Futsal', 'Bulu Tangkis', 'Bola Basket', 'Tenis Lapangan', 'Renang', 'Bola Voli'];

        $halaman = 'index';

        return view('coaches.index', compact('coaches', 'cabor', 'cabors', 'halaman'));
    }

    public function create()
    {
        $cabors = ['Futsal', 'Bulu Tangkis', 'Bola Basket', 'Tenis Lapangan', 'Renang', 'Bola Voli'];

        $coach = null;
        $halaman = 'create';

        return view('coaches.index', compact('cabors', 'coach', 'halaman'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:100',
            'no_lisensi' => 'required|max:50',
            'cabor' => 'required',
            'tarif_per_jam' => 'required|integer',
            'no_hp' => 'required|max:20',
        ]);

        $data = $request->only('nama', 'no_lisensi', 'cabor', 'tarif_per_jam', 'no_hp');
        Coach::create($data);

        return redirect()->route('coaches.index')->with('success', 'Data coach berhasil ditambahkan.');
    }

    public function show(Coach $coach)
    {
        $halaman = 'show';

        return view('coaches.index', compact('coach', 'halaman'));
    }

    public function edit(Coach $coach)
    {
        $cabors = ['Futsal', 'Bulu Tangkis', 'Bola Basket', 'Tenis Lapangan', 'Renang', 'Bola Voli'];

        $halaman = 'edit';

        return view('coaches.index', compact('coach', 'cabors', 'halaman'));
    }

    public function update(Request $request, Coach $coach)
    {
        $request->validate([
            'nama' => 'required|max:100',
            'no_lisensi' => 'required|max:50',
            'cabor' => 'required',
            'tarif_per_jam' => 'required|integer',
            'no_hp' => 'required|max:20',
        ]);

        $data = $request->only('nama', 'no_lisensi', 'cabor', 'tarif_per_jam', 'no_hp');
        $coach->update($data);

        return redirect()->route('coaches.index')->with('success', 'Data coach berhasil diperbarui.');
    }

    public function destroy(Coach $coach)
    {
        $coach->delete();

        return redirect()->route('coaches.index')->with('success', 'Data coach berhasil dihapus.');
    }
}
