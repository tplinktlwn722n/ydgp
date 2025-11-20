<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Enrollment::with(['user', 'course']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('approval_status', $request->status);
        }

        // Filter by course
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        $enrollments = $query->latest()->paginate(15);
        
        // Get all courses for filter dropdown
        $courses = \App\Models\Course::all();

        return view('admin.enrollments.index', compact('enrollments', 'courses'));
    }

    public function approve(Enrollment $enrollment)
    {
        $enrollment->update([
            'approval_status' => 'approved',
            'status' => 'active',
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Enrollment berhasil disetujui!');
    }

    public function reject(Request $request, Enrollment $enrollment)
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $enrollment->update([
            'approval_status' => 'rejected',
            'status' => 'inactive',
            'admin_notes' => $request->admin_notes,
        ]);

        return back()->with('success', 'Enrollment ditolak!');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return back()->with('success', 'Enrollment berhasil dihapus!');
    }

    public function export(Request $request)
    {
        $query = Enrollment::with(['user', 'course']);

        if ($request->filled('status')) {
            $query->where('approval_status', $request->status);
        }

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        $enrollments = $query->latest()->get();

        $filename = 'Daftar_Pendaftaran_' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($enrollments) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Headers
            fputcsv($file, ['No', 'Nama', 'Email', 'Kursus', 'Harga', 'Status', 'Tanggal Daftar', 'Tanggal Disetujui', 'Catatan Admin']);

            $no = 1;
            foreach ($enrollments as $enrollment) {
                fputcsv($file, [
                    $no++,
                    $enrollment->user->name,
                    $enrollment->user->email,
                    $enrollment->course->title,
                    $enrollment->course->price,
                    ucfirst($enrollment->approval_status),
                    $enrollment->created_at->format('d-m-Y H:i'),
                    $enrollment->approved_at ? $enrollment->approved_at->format('d-m-Y H:i') : '-',
                    $enrollment->admin_notes ?? '-',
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
                
                // Format: No, Nama, Email, Kursus, Harga, Status, Tanggal Daftar, Tanggal Disetujui, Catatan Admin
                $email = $data[2] ?? null;
                $courseTitle = $data[3] ?? null;
                $status = strtolower($data[5] ?? 'pending');
                $createdDate = $data[6] ?? null;
                $approvedDate = $data[7] ?? null;
                $adminNotes = $data[8] ?? null;
                
                if (!$email || !$courseTitle) {
                    $errors[] = "Baris dengan email '$email' tidak lengkap";
                    continue;
                }
                
                // Find user by email
                $user = User::where('email', $email)->first();
                if (!$user) {
                    $errors[] = "User dengan email '$email' tidak ditemukan";
                    continue;
                }
                
                // Find course by title
                $course = Course::where('title', $courseTitle)->first();
                if (!$course) {
                    $errors[] = "Kursus '$courseTitle' tidak ditemukan";
                    continue;
                }
                
                // Check if already exists
                $existing = Enrollment::where('user_id', $user->id)
                    ->where('course_id', $course->id)
                    ->first();
                    
                if ($existing) {
                    $errors[] = "Enrollment untuk '$email' pada kursus '$courseTitle' sudah ada";
                    continue;
                }
                
                // Parse dates
                $createdAt = null;
                $approvedAt = null;
                
                if ($createdDate && $createdDate !== '-') {
                    try {
                        $createdAt = Carbon::createFromFormat('d-m-Y H:i', $createdDate);
                    } catch (\Exception $e) {
                        $createdAt = now();
                    }
                } else {
                    $createdAt = now();
                }
                
                if ($approvedDate && $approvedDate !== '-') {
                    try {
                        $approvedAt = Carbon::createFromFormat('d-m-Y H:i', $approvedDate);
                    } catch (\Exception $e) {
                        $approvedAt = null;
                    }
                }
                
                // Create enrollment
                Enrollment::create([
                    'user_id' => $user->id,
                    'course_id' => $course->id,
                    'approval_status' => $status,
                    'status' => $status === 'approved' ? 'active' : 'inactive',
                    'admin_notes' => $adminNotes !== '-' ? $adminNotes : null,
                    'approved_at' => $approvedAt,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
                
                $imported++;
            }
            
            fclose($handle);
            
            $message = "Berhasil import $imported data pendaftaran";
            if (count($errors) > 0) {
                $message .= ". Error: " . implode(', ', array_slice($errors, 0, 3));
            }
            
            return back()->with('success', $message);
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal import file: ' . $e->getMessage());
        }
    }
}
