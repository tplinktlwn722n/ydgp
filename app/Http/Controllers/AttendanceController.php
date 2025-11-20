<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function checkIn(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $user = Auth::user();
        $today = Carbon::today();

        // Check if already checked in today
        $existingAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if ($existingAttendance) {
            return back()->with('error', 'Anda sudah melakukan absensi hari ini!');
        }

        // Location coordinates: DUSUN SIMPAR
        $targetLat = -7.1183948;
        $targetLong = 108.2657503;
        $maxDistance = 5; // km

        // Calculate distance using Haversine formula
        $distance = $this->calculateDistance(
            $request->latitude,
            $request->longitude,
            $targetLat,
            $targetLong
        );

        if ($distance > $maxDistance) {
            return back()->with('error', 'Anda berada di luar jangkauan lokasi absensi! Jarak Anda: ' . number_format($distance, 2) . ' km');
        }

        // Create new attendance
        Attendance::create([
            'user_id' => $user->id,
            'date' => $today,
            'time_in' => Carbon::now()->format('H:i:s'),
            'status' => 'hadir',
            'notes' => 'Lat: ' . $request->latitude . ', Long: ' . $request->longitude . ' (Jarak: ' . number_format($distance, 2) . ' km)',
        ]);

        return back()->with('success', 'Absensi berhasil dicatat!');
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Radius bumi dalam kilometer

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
