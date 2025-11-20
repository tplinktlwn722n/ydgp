<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with('user')->orderBy('date', 'desc')->orderBy('time_in', 'desc');

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        // Filter by user
        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $attendances = $query->paginate(20);
        $users = User::where('is_admin', false)->orderBy('name')->get();

        return view('admin.attendance.index', compact('attendances', 'users'));
    }

    public function export(Request $request)
    {
        $query = Attendance::with('user')->orderBy('date', 'desc');

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $attendances = $query->get();

        $filename = 'Daftar_Hadir_' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($attendances) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Headers
            fputcsv($file, ['No', 'Nama', 'Email', 'Tanggal', 'Jam Absensi', 'Status', 'Keterangan']);

            $no = 1;
            foreach ($attendances as $attendance) {
                fputcsv($file, [
                    $no++,
                    $attendance->user->name,
                    $attendance->user->email,
                    $attendance->date->format('d-m-Y'),
                    $attendance->time_in ? date('H:i', strtotime($attendance->time_in)) : '-',
                    ucfirst($attendance->status),
                    $attendance->notes ?? '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048',
        ]);

        try {
            $file = $request->file('file');
            $handle = fopen($file->getRealPath(), 'r');
            
            // Skip header row
            fgetcsv($handle);
            
            $imported = 0;
            $errors = [];
            
            while (($data = fgetcsv($handle)) !== false) {
                // Skip empty rows
                if (empty(array_filter($data))) {
                    continue;
                }
                
                // Format: No, Nama, Email, Tanggal, Jam Absensi, Status, Keterangan
                $email = $data[2] ?? null;
                $date = $data[3] ?? null;
                $time = $data[4] ?? null;
                $status = strtolower($data[5] ?? 'hadir');
                $notes = $data[6] ?? null;
                
                if (!$email || !$date || !$time) {
                    $errors[] = "Baris dengan email '$email' tidak lengkap";
                    continue;
                }
                
                // Find user by email
                $user = User::where('email', $email)->first();
                if (!$user) {
                    $errors[] = "User dengan email '$email' tidak ditemukan";
                    continue;
                }
                
                // Parse date (format: dd-mm-yyyy)
                try {
                    $dateObj = Carbon::createFromFormat('d-m-Y', $date);
                } catch (\Exception $e) {
                    $errors[] = "Format tanggal '$date' tidak valid untuk email '$email'";
                    continue;
                }
                
                // Check if already exists
                $existing = Attendance::where('user_id', $user->id)
                    ->whereDate('date', $dateObj)
                    ->first();
                    
                if ($existing) {
                    $errors[] = "Absensi untuk '$email' pada $date sudah ada";
                    continue;
                }
                
                // Create attendance
                Attendance::create([
                    'user_id' => $user->id,
                    'date' => $dateObj,
                    'time_in' => $time,
                    'status' => $status,
                    'notes' => $notes,
                ]);
                
                $imported++;
            }
            
            fclose($handle);
            
            $message = "Berhasil import $imported data absensi";
            if (count($errors) > 0) {
                $message .= ". Error: " . implode(', ', array_slice($errors, 0, 3));
            }
            
            return back()->with('success', $message);
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal import file: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->delete();

        return back()->with('success', 'Data absensi berhasil dihapus!');
    }
}


