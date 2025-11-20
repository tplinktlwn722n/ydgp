<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Success/Error Messages -->
            @if(session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
                <div class="flex">
                    <svg class="h-5 w-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
            @endif

            @if(session('error'))
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                <div class="flex">
                    <svg class="h-5 w-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                </div>
            </div>
            @endif

            <!-- Welcome Section with WhatsApp Button -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl mb-6">
                <div class="p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900 mb-1">Selamat Datang, {{ auth()->user()->name }}!</h1>
                            <p class="text-sm text-gray-500">Kelola kursus Anda dan tingkatkan keterampilan digital</p>
                        </div>
                        <a href="https://api.whatsapp.com/send?phone=6282123376300&text=Halo,%20saya%20{{ auth()->user()->name }}%20ingin%20konsultasi%20tentang%20kursus" target="_blank" class="inline-flex items-center justify-center px-5 py-2.5 bg-yayasan-orange text-white text-sm font-semibold rounded-lg hover:bg-yayasan-orange/90 transition-all duration-200 shadow-md hover:shadow-lg whitespace-nowrap">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                            </svg>
                            Konsultasi via WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <!-- Attendance Section -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 overflow-hidden shadow-sm sm:rounded-xl mb-6 border border-blue-100">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Absensi Hari Ini</h2>
                            <p class="text-sm text-gray-600">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY') }}</p>
                        </div>
                    </div>

                    @if($todayAttendance)
                        <div class="bg-white rounded-lg p-4 shadow-sm">
                            <div class="flex items-center justify-center">
                                <div class="text-center">
                                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-900 mb-2">Absensi Berhasil!</h3>
                                    <p class="text-gray-600 mb-4">Anda sudah melakukan absensi hari ini</p>
                                    <div class="bg-gray-50 rounded-lg p-4 inline-block">
                                        <p class="text-sm text-gray-500 mb-1">Jam Absensi</p>
                                        <p class="text-3xl font-bold text-gray-900">{{ date('H:i', strtotime($todayAttendance->time_in)) }}</p>
                                        <span class="inline-block mt-2 px-3 py-1 text-xs font-semibold rounded-full {{ $todayAttendance->status_badge }}">
                                            {{ ucfirst($todayAttendance->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="bg-white rounded-lg p-6 shadow-sm text-center">
                            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum Absen Hari Ini</h3>
                            <p class="text-gray-600 mb-4">Silakan lakukan absensi masuk untuk mencatat kehadiran Anda</p>
                            
                            <div id="location-error" class="hidden mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                                <p class="text-sm text-red-800"></p>
                            </div>

                            <form id="checkin-form" action="{{ route('attendance.checkin') }}" method="POST">
                                @csrf
                                <input type="hidden" name="latitude" id="latitude">
                                <input type="hidden" name="longitude" id="longitude">
                                <button type="submit" id="checkin-btn" style="padding: 12px 32px; background-color: #2563eb; color: white; font-weight: 600; border-radius: 8px; border: none; cursor: pointer; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); transition: all 0.2s;" onmouseover="this.style.backgroundColor='#1d4ed8'" onmouseout="this.style.backgroundColor='#2563eb'">
                                    <span id="checkin-text">Absen Masuk Sekarang</span>
                                    <span id="checkin-loading" style="display: none;">
                                        <svg style="animation: spin 1s linear infinite; width: 20px; height: 20px; display: inline-block; vertical-align: middle;" fill="none" viewBox="0 0 24 24">
                                            <circle style="opacity: 0.25;" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path style="opacity: 0.75;" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        Memproses...
                                    </span>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Enrolled Courses -->
            @if(isset($pendingEnrollments) && $pendingEnrollments->count() > 0)
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Menunggu Persetujuan</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($pendingEnrollments as $enrollment)
                    <div class="bg-yellow-50 border border-yellow-200 rounded-xl shadow-sm p-5">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-start flex-1">
                                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-base font-bold text-gray-900 mb-1">{{ $enrollment->course->title }}</h3>
                                    <p class="text-xs text-gray-600 leading-relaxed mb-2">Pendaftaran Anda sedang diproses oleh admin</p>
                                    <p class="text-xs text-gray-500">Daftar: {{ $enrollment->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700 ml-2 flex-shrink-0">
                                pending
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if($enrolledCourses->count() > 0)
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Kursus Saya</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($enrolledCourses as $course)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-200">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-start flex-1">
                                <div class="w-10 h-10 bg-gray-50 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                    <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-base font-bold text-gray-900 mb-1">{{ $course->title }}</h3>
                                    <p class="text-xs text-gray-500 leading-relaxed">{{ $course->description }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 ml-2 flex-shrink-0">
                                active
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Available Courses -->
            @if($availableCourses->count() > 0)
            <div>
                <h2 class="text-xl font-bold text-gray-900 mb-4">Kursus Lainnya</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($availableCourses as $course)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all duration-200">
                        <div class="p-5">
                            <h3 class="text-base font-bold text-gray-900 mb-2">{{ $course->title }}</h3>
                            <p class="text-xs text-gray-500 mb-3 leading-relaxed line-clamp-2">{{ $course->description }}</p>
                            
                            @if(is_array($course->features))
                                <ul class="space-y-1 mb-4">
                                    @foreach($course->features as $feature)
                                    <li class="flex items-start text-xs text-gray-600">
                                        <span class="text-yayasan-green mr-1.5">•</span>
                                        <span>{{ $feature }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            @endif
                            
                            <div class="border-t border-gray-100 pt-3 mt-3">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs text-gray-400">{{ $course->level }}</span>
                                    <span class="text-base font-bold text-gray-900">Rp {{ number_format($course->price, 0, ',', '.') }}</span>
                                </div>
                                <form action="{{ route('courses.enroll', $course) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full bg-yayasan-green text-white py-2.5 px-4 rounded-lg hover:bg-yayasan-green/90 transition-colors duration-200 font-semibold text-sm shadow-sm hover:shadow">
                                        Daftar Sekarang
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if($enrolledCourses->count() == 0 && $availableCourses->count() == 0)
            <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Kursus</h3>
                <p class="text-gray-500">Saat ini belum ada kursus yang tersedia. Silakan hubungi admin untuk informasi lebih lanjut.</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Custom Modal for Notifications -->
    <div id="customModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); z-index: 9999; justify-content: center; align-items: center;">
        <div style="background: white; border-radius: 12px; padding: 30px; max-width: 500px; width: 90%; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3); animation: modalSlideIn 0.3s ease-out;">
            <div style="text-align: center;">
                <div id="modalIcon" style="margin-bottom: 20px;"></div>
                <h3 id="modalTitle" style="font-size: 20px; font-weight: 700; color: #1f2937; margin-bottom: 15px;"></h3>
                <div id="modalMessage" style="font-size: 14px; color: #4b5563; line-height: 1.6; margin-bottom: 25px; text-align: left;"></div>
                <div style="display: flex; gap: 10px; justify-content: center;">
                    <button id="modalCancelBtn" onclick="closeCustomModal()" style="display: none; padding: 12px 24px; background-color: #e5e7eb; color: #374151; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                        Batal
                    </button>
                    <button id="modalOkBtn" onclick="confirmCustomModal()" style="padding: 12px 32px; background-color: #2563eb; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);">
                        OK
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-20px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        #modalOkBtn:hover {
            background-color: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
        }
        #modalCancelBtn:hover {
            background-color: #d1d5db;
        }
    </style>
    <script>
        let modalCallback = null;
        
        function showCustomModal(title, message, type = 'info', showCancel = false) {
            return new Promise((resolve) => {
                const modal = document.getElementById('customModal');
                const modalTitle = document.getElementById('modalTitle');
                const modalMessage = document.getElementById('modalMessage');
                const modalIcon = document.getElementById('modalIcon');
                const cancelBtn = document.getElementById('modalCancelBtn');
                const okBtn = document.getElementById('modalOkBtn');
                
                modalTitle.textContent = title;
                modalMessage.innerHTML = message.replace(/\n/g, '<br>');
                
                // Set icon based on type
                let iconHTML = '';
                if (type === 'warning') {
                    iconHTML = '<svg style="width: 64px; height: 64px; margin: 0 auto; color: #f59e0b;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>';
                    okBtn.style.backgroundColor = '#f59e0b';
                } else if (type === 'error') {
                    iconHTML = '<svg style="width: 64px; height: 64px; margin: 0 auto; color: #ef4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
                    okBtn.style.backgroundColor = '#ef4444';
                } else if (type === 'success') {
                    iconHTML = '<svg style="width: 64px; height: 64px; margin: 0 auto; color: #10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
                    okBtn.style.backgroundColor = '#10b981';
                } else {
                    iconHTML = '<svg style="width: 64px; height: 64px; margin: 0 auto; color: #2563eb;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
                    okBtn.style.backgroundColor = '#2563eb';
                }
                
                modalIcon.innerHTML = iconHTML;
                cancelBtn.style.display = showCancel ? 'block' : 'none';
                modal.style.display = 'flex';
                
                modalCallback = resolve;
            });
        }
        
        function closeCustomModal() {
            document.getElementById('customModal').style.display = 'none';
            if (modalCallback) {
                modalCallback(false);
                modalCallback = null;
            }
        }
        
        function confirmCustomModal() {
            document.getElementById('customModal').style.display = 'none';
            if (modalCallback) {
                modalCallback(true);
                modalCallback = null;
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            console.log('Attendance script loaded');
            
            // Geolocation for Check-in
            const checkinForm = document.getElementById('checkin-form');
            if (checkinForm) {
                console.log('Check-in form found');
                checkinForm.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    console.log('Check-in form submitted');
                    
                    const btn = document.getElementById('checkin-btn');
                    const btnText = document.getElementById('checkin-text');
                    const btnLoading = document.getElementById('checkin-loading');

                    if (!navigator.geolocation) {
                        await showCustomModal(
                            'Browser Tidak Didukung',
                            'Browser Anda tidak mendukung Geolocation.<br><br>Mohon gunakan browser yang mendukung lokasi GPS seperti:<br>• Google Chrome<br>• Mozilla Firefox<br>• Microsoft Edge',
                            'error'
                        );
                        return;
                    }

                    // Show confirmation dialog
                    const confirm = await showCustomModal(
                        'PERHATIAN!',
                        'Untuk melakukan absensi, Anda harus:<br><br>' +
                        '1. Mengaktifkan lokasi/GPS di perangkat Anda<br>' +
                        '2. Berada dalam radius 5 km dari lokasi:<br>' +
                        '   <strong>DUSUN SIMPAR, Panjalu, Ciamis</strong><br><br>' +
                        '<span style="color: #ef4444; font-weight: 600;">Jika lokasi tidak sesuai, absensi akan DITOLAK!</span><br><br>' +
                        'Lanjutkan absensi?',
                        'warning',
                        true
                    );
                    
                    if (!confirm) {
                        return;
                    }

                    // Disable button
                    btn.disabled = true;
                    btnText.style.display = 'none';
                    btnLoading.style.display = 'inline-block';

                    navigator.geolocation.getCurrentPosition(
                        async function(position) {
                            console.log('Got position:', position.coords.latitude, position.coords.longitude);
                            
                            // Calculate distance
                            const targetLat = -7.1183948;
                            const targetLong = 108.2657503;
                            
                            const R = 6371; // Earth radius in km
                            const dLat = (targetLat - position.coords.latitude) * Math.PI / 180;
                            const dLon = (targetLong - position.coords.longitude) * Math.PI / 180;
                            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                                     Math.cos(position.coords.latitude * Math.PI / 180) * Math.cos(targetLat * Math.PI / 180) *
                                     Math.sin(dLon/2) * Math.sin(dLon/2);
                            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
                            const distance = R * c;
                            
                            console.log('Distance:', distance);

                            if (distance > 5) {
                                await showCustomModal(
                                    'ABSENSI DITOLAK!',
                                    'Anda berada di luar jangkauan lokasi absensi.<br><br>' +
                                    '<strong>📍 Jarak Anda:</strong> ' + distance.toFixed(2) + ' km dari lokasi<br>' +
                                    '<strong>⚠️ Maksimal jarak:</strong> 5 km<br><br>' +
                                    'Mohon datang ke lokasi:<br>' +
                                    '<strong>DUSUN SIMPAR, Panjalu, Kec. Panjalu,<br>Kabupaten Ciamis, Jawa Barat 46264</strong>',
                                    'error'
                                );
                                
                                btn.disabled = false;
                                btnText.style.display = 'inline';
                                btnLoading.style.display = 'none';
                                return;
                            }

                            document.getElementById('latitude').value = position.coords.latitude;
                            document.getElementById('longitude').value = position.coords.longitude;
                            console.log('Submitting form...');
                            e.target.submit();
                        },
                        async function(error) {
                            console.log('Geolocation error:', error);
                            let message = '';
                            switch(error.code) {
                                case error.PERMISSION_DENIED:
                                    message = 'Anda menolak izin akses lokasi.<br><br>' +
                                              '<strong>Cara mengaktifkan lokasi:</strong><br>' +
                                              '1. Klik ikon gembok/info di address bar<br>' +
                                              '2. Pilih "Izinkan" untuk Location<br>' +
                                              '3. Refresh halaman ini (F5)<br>' +
                                              '4. Coba absen lagi';
                                    break;
                                case error.POSITION_UNAVAILABLE:
                                    message = 'Informasi lokasi tidak tersedia.<br><br>Pastikan GPS aktif di perangkat Anda.';
                                    break;
                                case error.TIMEOUT:
                                    message = 'Waktu permintaan lokasi habis.<br><br>Coba lagi dalam beberapa saat.';
                                    break;
                                default:
                                    message = 'Terjadi kesalahan saat mengakses lokasi.';
                            }
                            
                            await showCustomModal('Tidak Dapat Mengakses Lokasi', message, 'error');
                            btn.disabled = false;
                            btnText.style.display = 'inline';
                            btnLoading.style.display = 'none';
                        },
                        {
                            enableHighAccuracy: true,
                            timeout: 10000,
                            maximumAge: 0
                        }
                    );
                });
            }
        });
    </script>
</x-app-layout>
