<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'type' => 'required|in:in,out'
        ]);

        $officeLat = config('office.latitude');
        $officeLon = config('office.longitude');
        $radius = config('office.radius');

        $distance = $this->calculateDistance($request->latitude, $request->longitude, $officeLat, $officeLon);

        if ($distance > $radius) {
            return back()->with('error', 'Absensi gagal! Anda berada ' . round($distance) . ' meter dari kantor. Jarak maksimal adalah ' . $radius . ' meter.');
        }

        // Cek jika sudah absen hari ini
        $todayAttendance = Auth::user()->attendances()
            ->whereDate('created_at', today())
            ->where('type', $request->type)
            ->first();

        if ($todayAttendance) {
            $typeIndo = $request->type === 'in' ? 'masuk' : 'pulang';
            return back()->with('error', 'Anda sudah melakukan absen ' . $typeIndo . ' hari ini.');
        }

        Auth::user()->attendances()->create([
            'type' => $request->type,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'distance_from_office' => $distance,
        ]);

        $typeIndo = $request->type === 'in' ? 'Masuk' : 'Pulang';
        return back()->with('success', "Absen $typeIndo berhasil! Jarak Anda: " . round($distance) . " meter dari titik pusat.");
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // Radius in meters
        
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat / 2) * sin($dLat / 2) + 
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * 
             sin($dLon / 2) * sin($dLon / 2);
             
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        return $earthRadius * $c;
    }
}
