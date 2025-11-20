<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        
        // Get enrolled courses (only approved)
        $enrolledCourses = Course::whereHas('enrollments', function($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->where('approval_status', 'approved');
        })->get();
        
        // Get pending enrollments
        $pendingEnrollments = $user->enrollments()
            ->with('course')
            ->where('approval_status', 'pending')
            ->get();
        
        // Get available courses
        $availableCourses = Course::whereDoesntHave('enrollments', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->where('status', 'available')->get();
        
        // Get today's attendance
        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', Carbon::today())
            ->first();
        
        // Get recent attendances (last 7 days)
        $recentAttendances = Attendance::where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->take(7)
            ->get();
        
        return view('dashboard', compact('enrolledCourses', 'availableCourses', 'todayAttendance', 'recentAttendances', 'pendingEnrollments'));
    }
    
    public function enroll(Course $course)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        
        if ($course->isEnrolledBy($user->id)) {
            return back()->with('error', 'Anda sudah terdaftar di kursus ini');
        }

        // Create enrollment with pending status
        $user->enrollments()->create([
            'course_id' => $course->id,
            'status' => 'inactive',
            'approval_status' => 'pending',
        ]);

        // Redirect to WhatsApp for payment
        $phoneNumber = '6282123376300';
        $message = "Halo, saya {$user->name} ingin mendaftar kursus:\n\n"
            . "Kursus: {$course->title}\n"
            . "Harga: Rp " . number_format($course->price, 0, ',', '.') . "\n\n"
            . "Mohon informasi pembayaran untuk kursus ini.";
        
        $whatsappUrl = "https://api.whatsapp.com/send?phone={$phoneNumber}&text=" . urlencode($message);
        
        return redirect($whatsappUrl);
    }
    
    public function whatsappConsultation(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $message = $request->input('message', 'Halo, saya ingin konsultasi tentang kursus');
        
        // Format nomor WhatsApp
        $phoneNumber = '6282123376300'; // +62 821-2337-6300
        
        // Generate WhatsApp URL
        $whatsappUrl = "https://api.whatsapp.com/send?phone={$phoneNumber}&text=" . urlencode($message);
        
        return response()->json([
            'success' => true,
            'url' => $whatsappUrl,
            'message' => 'Redirecting to WhatsApp...'
        ]);
    }
}
