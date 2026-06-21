public function search(Request $request)
{
    $request->validate([
        'jenis_kos' => 'required|in:putra,putri,campur',
        'radius' => 'integer|min:1|max:10',
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
    ]);

    $latitude = $request->latitude;
    $longitude = $request->longitude;
    $radius = $request->radius ?? 5;
    
    $kosTerdekat = Kos::where('status', 'active')
        ->when($request->jenis_kos != 'campur', function($q) use ($request) {
            return $q->whereIn('jenis_kos', [$request->jenis_kos, 'campur']);
        })
        ->get()
        ->map(function($kos) use ($latitude, $longitude) {
            $jarak = $this->hitungJarak(
                $latitude, $longitude,
                $kos->latitude, $kos->longitude
            );
            $kos->jarak_terhitung = round($jarak, 2);
            return $kos;
        })
        ->filter(fn($k) => $k->jarak_terhitung <= $radius)
        ->sortBy('jarak_terhitung')
        ->values();

    return response()->json([
        'kos' => $kosTerdekat,
        'radius' => $radius,
        'center' => [
            'latitude' => $latitude,
            'longitude' => $longitude,
        ]
    ]);
}