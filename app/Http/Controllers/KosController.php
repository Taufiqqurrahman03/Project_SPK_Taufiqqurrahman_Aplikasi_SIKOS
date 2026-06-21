<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\SubKriteria;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\KosImport;

class KosController extends Controller
{
    public function index(Request $request)
    {
        $kampusList = \DB::table('kampus')->get();
        $selectedKampus = null;
        $centerLat = null;
        $centerLng = null;

        $query = Kos::where('status', 'active');

        // Filter jenis kos
        if ($request->filled('jenis_kos') && in_array($request->jenis_kos, ['putra', 'putri', 'campur'])) {
            $query->where('jenis_kos', $request->jenis_kos);
        }

        // Filter harga
        if ($request->filled('harga_range')) {
            switch ($request->harga_range) {
                case 'murah':
                    $query->where('harga_sewa', '<', 1500000);
                    break;
                case 'sedang':
                    $query->whereBetween('harga_sewa', [1500000, 2500000]);
                    break;
                case 'mahal':
                    $query->where('harga_sewa', '>', 2500000);
                    break;
            }
        }

        // Jika ada input kampus_id
        if ($request->filled('kampus_id')) {
            $selectedKampus = \DB::table('kampus')->find($request->kampus_id);
            if ($selectedKampus) {
                $centerLat = $selectedKampus->latitude;
                $centerLng = $selectedKampus->longitude;
            }
        }
        // Jika gunakan lokasi GPS
        elseif ($request->filled('latitude') && $request->filled('longitude')) {
            $centerLat = $request->latitude;
            $centerLng = $request->longitude;
        }

        $kos = $query->get();

        // Jika ada pusat koordinat, hitung jarak
        if ($centerLat && $centerLng) {
            $radius = $request->input('radius', 0);
            $kos = $kos->map(function ($item) use ($centerLat, $centerLng) {
                $jarak = $this->hitungJarak(
                    $centerLat, $centerLng,
                    $item->latitude, $item->longitude
                );
                $item->jarak = round($jarak, 2);
                return $item;
            });

            if ($radius > 0) {
                $kos = $kos->filter(fn($k) => $k->jarak <= $radius);
            }

            $kos = $kos->sortBy('jarak')->values();
        }

        // Paginasi manual
        $page = $request->get('page', 1);
        $perPage = 10;
        $total = $kos->count();
        $kos = new \Illuminate\Pagination\LengthAwarePaginator(
            $kos->forPage($page, $perPage),
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('kos.index', compact('kos', 'kampusList', 'selectedKampus', 'centerLat', 'centerLng'));
    }

    private function hitungJarak($lat1, $lon1, $lat2, $lon2)
    {
        $r = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2)**2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2)**2;
        return $r * 2 * atan2(sqrt($a), sqrt(1-$a));
    }

    public function create()
    {
        $subFasilitas = SubKriteria::where('kriteria_nama', 'Fasilitas')->get();
        $subKeamanan = SubKriteria::where('kriteria_nama', 'Keamanan')->get();
        $subWifi = SubKriteria::where('kriteria_nama', 'WiFi')->get();
        $subFleksibilitas = SubKriteria::where('kriteria_nama', 'Fleksibilitas')->get();

        return view('kos.create', compact(
            'subFasilitas', 'subKeamanan', 'subWifi', 'subFleksibilitas'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|unique:kos',
            'alamat' => 'required',
            'harga_sewa' => 'required|numeric',
            'jarak_kampus' => 'required|numeric',
            'ukuran_kamar' => 'required|numeric',
            'deskripsi' => 'nullable',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'kontak_pemilik' => 'nullable',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'jenis_kos' => 'nullable|in:putra,putri,campur',
            'kampus_tujuan' => 'nullable',
            'sub_kriteria' => 'nullable|array',
            'sub_kriteria.*' => 'exists:sub_kriteria,id',
        ]);

        // Hitung skor dari sub-kriteria yang dipilih
        $skorFasilitas = $this->hitungSkorDariSubKriteria($request->sub_kriteria ?? [], 'Fasilitas');
        $skorKeamanan = $this->hitungSkorDariSubKriteria($request->sub_kriteria ?? [], 'Keamanan');
        $skorWifi = $this->hitungSkorDariSubKriteria($request->sub_kriteria ?? [], 'WiFi');
        $skorFleksibilitas = $this->hitungSkorDariSubKriteria($request->sub_kriteria ?? [], 'Fleksibilitas');

        $validated['fasilitas_score'] = min($skorFasilitas, 10);
        $validated['keamanan_score'] = min($skorKeamanan, 10);
        $validated['wifi_score'] = min($skorWifi, 10);
        $validated['fleksibilitas_score'] = min($skorFleksibilitas, 10);

        if ($request->hasFile('image_path')) {
            $path = $request->file('image_path')->store('kos-images', 'public');
            $validated['image_path'] = $path;
        }

        $kos = Kos::create($validated);
        $kos->subKriterias()->sync($request->sub_kriteria ?? []);

        return redirect()->route('kos.index')->with('success', 'Kos berhasil ditambahkan.');
    }

    public function show(Kos $kos)
    {
        $kos->load('subKriterias');
        return view('kos.show', compact('kos'));
    }

    public function edit(Kos $kos)
    {
        $kos->load('subKriterias');
        $subFasilitas = SubKriteria::where('kriteria_nama', 'Fasilitas')->get();
        $subKeamanan = SubKriteria::where('kriteria_nama', 'Keamanan')->get();
        $subWifi = SubKriteria::where('kriteria_nama', 'WiFi')->get();
        $subFleksibilitas = SubKriteria::where('kriteria_nama', 'Fleksibilitas')->get();

        // Ambil id sub-kriteria yang sudah dipilih
        $selectedSubIds = $kos->subKriterias->pluck('id')->toArray();

        return view('kos.edit', compact(
            'kos', 'subFasilitas', 'subKeamanan', 'subWifi', 'subFleksibilitas', 'selectedSubIds'
        ));
    }

    public function update(Request $request, Kos $kos)
    {
        $validated = $request->validate([
            'nama' => 'required|unique:kos,nama,'.$kos->id,
            'alamat' => 'required',
            'harga_sewa' => 'required|numeric',
            'jarak_kampus' => 'required|numeric',
            'ukuran_kamar' => 'required|numeric',
            'deskripsi' => 'nullable',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'kontak_pemilik' => 'nullable',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'jenis_kos' => 'nullable|in:putra,putri,campur',
            'kampus_tujuan' => 'nullable',
            'sub_kriteria' => 'nullable|array',
            'sub_kriteria.*' => 'exists:sub_kriteria,id',
        ]);

        // Hitung ulang skor
        $skorFasilitas = $this->hitungSkorDariSubKriteria($request->sub_kriteria ?? [], 'Fasilitas');
        $skorKeamanan = $this->hitungSkorDariSubKriteria($request->sub_kriteria ?? [], 'Keamanan');
        $skorWifi = $this->hitungSkorDariSubKriteria($request->sub_kriteria ?? [], 'WiFi');
        $skorFleksibilitas = $this->hitungSkorDariSubKriteria($request->sub_kriteria ?? [], 'Fleksibilitas');

        $validated['fasilitas_score'] = min($skorFasilitas, 10);
        $validated['keamanan_score'] = min($skorKeamanan, 10);
        $validated['wifi_score'] = min($skorWifi, 10);
        $validated['fleksibilitas_score'] = min($skorFleksibilitas, 10);

        if ($request->hasFile('image_path')) {
            $path = $request->file('image_path')->store('kos-images', 'public');
            $validated['image_path'] = $path;
        }

        $kos->update($validated);
        $kos->subKriterias()->sync($request->sub_kriteria ?? []);

        return redirect()->route('kos.index')->with('success', 'Kos berhasil diperbarui.');
    }

    public function destroy(Kos $kos)
    {
        $kos->delete();
        return redirect()->route('kos.index')->with('success', 'Kos dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:xlsx,xls']);
        Excel::import(new KosImport, $request->file('file'));
        return back()->with('success', 'Data kos berhasil diimport.');
    }

    /**
     * Hitung total poin dari sub-kriteria yang dipilih untuk suatu kriteria.
     */
    private function hitungSkorDariSubKriteria(array $subIds, string $kriteriaNama): float
    {
        return SubKriteria::whereIn('id', $subIds)
            ->where('kriteria_nama', $kriteriaNama)
            ->sum('poin');
    }
}