<?php

namespace App\Http\Controllers;

use App\Models\HazardReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class MadkaraController extends Controller
{
    // Koordinat Pusat Kota Madiun (Alun-Alun / Jl. Pahlawan)
    private float $madiunLat = -7.6298;
    private float $madiunLng = 111.5239;

    public function index(): View
    {
        $weather = $this->getMadiunWeather();
        $reports = HazardReport::whereIn('status', ['pending', 'verified'])
            ->latest()
            ->get();

        $stats = [
            'merah' => $reports->where('zone_level', 'merah')->count(),
            'kuning' => $reports->where('zone_level', 'kuning')->count(),
            'hijau' => $reports->where('zone_level', 'hijau')->count(),
            'total' => $reports->count(),
        ];

        return view('madkara.index', compact('weather', 'reports', 'stats'));
    }

    /**
     * @return array{condition: string, temp: int, rain_mm: float|int, is_raining: bool}
     */
    private function getMadiunWeather(): array
    {
        $apiKey = env('OPENWEATHER_API_KEY');
        if (!$apiKey || $apiKey === 'MASUKKAN_API_KEY_OPENWEATHER_DISINI') {
            return [
                'condition' => 'Cerah Berawan (Mode Simulasi)',
                'temp' => 29,
                'rain_mm' => 0,
                'is_raining' => false,
            ];
        }

        try {
            $response = Http::timeout(5)->get('https://api.openweathermap.org/data/2.5/weather', [
                'lat' => $this->madiunLat,
                'lon' => $this->madiunLng,
                'appid' => $apiKey,
                'units' => 'metric',
                'lang' => 'id',
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $rainVolume = $data['rain']['1h'] ?? 0;
                $weatherMain = strtolower($data['weather'][0]['main'] ?? '');

                return [
                    'condition' => ucfirst($data['weather'][0]['description'] ?? 'Normal'),
                    'temp' => (int) round($data['main']['temp'] ?? 28),
                    'rain_mm' => $rainVolume,
                    'is_raining' => ($rainVolume > 0 || str_contains($weatherMain, 'rain')),
                ];
            }
        } catch (\Throwable $e) {
            // Fallback jika koneksi API terputus atau key masih proses aktivasi
        }

        return [
            'condition' => 'Data Cuaca Offline',
            'temp' => 28,
            'rain_mm' => 0,
            'is_raining' => false,
        ];
    }

    /**
     * Sistem Cerdas: Rule-Based Decision Support System (DSS)
     *
     * @param  array{condition: string, temp: int, rain_mm: float|int, is_raining: bool}  $weather
     * @return array{score: int, zone: string}
     */
    private function calculateSmartRisk(string $category, array $weather): array
    {
        $baseScore = match ($category) {
            'kecelakaan' => 75,
            'genangan_air' => 60,
            'kemacetan' => 45,
            'jalan_rusak' => 35,
            default => 20,
        };

        $weatherFactor = 0;
        if ($weather['is_raining']) {
            if ($category === 'genangan_air' || $category === 'kecelakaan') {
                $weatherFactor = 30;
            } else {
                $weatherFactor = 15;
            }
        }

        $totalScore = min(100, $baseScore + $weatherFactor);

        if ($totalScore >= 75) {
            $zone = 'merah';
        } elseif ($totalScore >= 45) {
            $zone = 'kuning';
        } else {
            $zone = 'hijau';
        }

        return [
            'score' => $totalScore,
            'zone' => $zone,
        ];
    }

    public function storeReport(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reporter_name' => 'required|string|max:100',
            'location_name' => 'required|string|max:150',
            'category' => 'required|in:kemacetan,genangan_air,jalan_rusak,kecelakaan',
            'description' => 'required|string|max:500',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'photo' => 'nullable|image|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('reports', 'public');
        }

        $weather = $this->getMadiunWeather();
        $dssResult = $this->calculateSmartRisk($validated['category'], $weather);

        HazardReport::create([
            'reporter_name' => $validated['reporter_name'],
            'location_name' => $validated['location_name'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'photo_path' => $photoPath,
            'status' => 'verified',
            'risk_score' => $dssResult['score'],
            'zone_level' => $dssResult['zone'],
        ]);

        return redirect()->route('madkara.index')->with('success', 'Laporan berhasil diproses oleh Sistem Cerdas MADKARA!');
    }

    public function resolveReport(int|string $id): RedirectResponse
    {
        $report = HazardReport::findOrFail($id);
        $report->update(['status' => 'resolved', 'zone_level' => 'hijau']);

        return redirect()->route('madkara.index')->with('success', 'Status titik kerawanan telah ditandai selesai/aman.');
    }
}