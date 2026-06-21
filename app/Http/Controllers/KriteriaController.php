<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    /**
     * Menampilkan daftar semua kriteria.
     */
    public function index()
    {
        $kriteria = Kriteria::orderBy('urutan')->get();
        return view('kriteria.index', compact('kriteria'));
    }

    /**
     * Form tambah kriteria baru.
     */
    public function create()
    {
        return view('kriteria.create');
    }

    /**
     * Simpan kriteria baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|unique:kriteria|max:255',
            'tipe' => 'required|in:cost,benefit',
            'satuan' => 'nullable|max:50',
            'bobot_default' => 'required|integer|min:0|max:100',
            'deskripsi' => 'nullable',
        ]);

        // Tentukan urutan berikutnya
        $maxUrutan = Kriteria::max('urutan') ?? 0;

        Kriteria::create([
            'nama' => $request->nama,
            'tipe' => $request->tipe,
            'satuan' => $request->satuan,
            'bobot_default' => $request->bobot_default,
            'deskripsi' => $request->deskripsi,
            'urutan' => $maxUrutan + 1,
            'is_active' => true,
        ]);

        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil ditambahkan.');
    }

    /**
     * Form edit kriteria.
     */
    public function edit(Kriteria $kriteria)
    {
        return view('kriteria.edit', compact('kriteria'));
    }

    /**
     * Update data kriteria.
     */
    public function update(Request $request, Kriteria $kriteria)
    {
        $request->validate([
            'nama' => 'required|unique:kriteria,nama,' . $kriteria->id . '|max:255',
            'tipe' => 'required|in:cost,benefit',
            'satuan' => 'nullable|max:50',
            'bobot_default' => 'required|integer|min:0|max:100',
            'deskripsi' => 'nullable',
        ]);

        $kriteria->update($request->only(['nama', 'tipe', 'satuan', 'bobot_default', 'deskripsi']));

        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil diperbarui.');
    }

    /**
     * Hapus kriteria.
     */
    public function destroy(Kriteria $kriteria)
    {
        $kriteria->delete();
        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil dihapus.');
    }

    /**
     * Update bobot massal (fungsi yang sudah ada sebelumnya).
     */
    public function updateBobot(Request $request)
    {
        $request->validate([
            'bobot' => 'required|array',
            'bobot.*' => 'integer|min:0|max:100',
        ]);

        $total = array_sum($request->bobot);
        if ($total != 100) {
            return back()->withErrors(['total' => 'Total bobot harus 100%.'])->withInput();
        }

        foreach ($request->bobot as $id => $bobot) {
            Kriteria::where('id', $id)->update(['bobot_default' => $bobot]);
        }

        return back()->with('success', 'Bobot kriteria berhasil diperbarui.');
    }
}