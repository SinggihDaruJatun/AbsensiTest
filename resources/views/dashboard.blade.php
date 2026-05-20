<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Dashboard Absensi') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-100 border border-green-200 text-green-800 shadow-sm flex items-center">
                    <svg class="w-6 h-6 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-100 border border-red-200 text-red-800 shadow-sm flex items-center">
                    <svg class="w-6 h-6 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-3xl border border-gray-100">
                <div class="p-8 sm:p-12 text-center">
                    <div class="w-24 h-24 mx-auto bg-indigo-100 rounded-full flex items-center justify-center mb-6 shadow-inner">
                        <svg class="w-12 h-12 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    
                    <h3 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-2">Halo, {{ Auth::user()->name }}!</h3>
                    <p class="text-gray-500 text-lg mb-10">Silakan lakukan absensi hari ini. Pastikan Anda berada dalam radius 50 meter dari kantor.</p>

                    @php
                        $todayIn = Auth::user()->attendances()->whereDate('created_at', today())->where('type', 'in')->first();
                        $todayOut = Auth::user()->attendances()->whereDate('created_at', today())->where('type', 'out')->first();
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-2xl mx-auto">
                        <!-- Card Absen Masuk -->
                        <div class="relative bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-100 p-6 rounded-2xl shadow-sm transition hover:shadow-md">
                            <h4 class="text-xl font-bold text-blue-800 mb-2">Absen Masuk</h4>
                            @if($todayIn)
                                <div class="text-sm text-green-600 font-semibold mb-4 flex items-center justify-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Sudah Absen ({{ $todayIn->created_at->format('H:i') }})
                                </div>
                                <button disabled class="w-full py-3 px-4 bg-gray-300 text-gray-500 rounded-xl font-semibold cursor-not-allowed">Selesai</button>
                            @else
                                <p class="text-sm text-blue-600 mb-4 h-5">Belum absen masuk</p>
                                <button onclick="requestLocation('in')" class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold transition shadow-md hover:shadow-lg active:scale-95 flex justify-center items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                                    Absen Masuk
                                </button>
                            @endif
                        </div>

                        <!-- Card Absen Pulang -->
                        <div class="relative bg-gradient-to-br from-rose-50 to-pink-50 border border-rose-100 p-6 rounded-2xl shadow-sm transition hover:shadow-md">
                            <h4 class="text-xl font-bold text-rose-800 mb-2">Absen Pulang</h4>
                            @if($todayOut)
                                <div class="text-sm text-green-600 font-semibold mb-4 flex items-center justify-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Sudah Absen ({{ $todayOut->created_at->format('H:i') }})
                                </div>
                                <button disabled class="w-full py-3 px-4 bg-gray-300 text-gray-500 rounded-xl font-semibold cursor-not-allowed">Selesai</button>
                            @else
                                <p class="text-sm text-rose-600 mb-4 h-5">Belum absen pulang</p>
                                <button onclick="requestLocation('out')" class="w-full py-3 px-4 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-semibold transition shadow-md hover:shadow-lg active:scale-95 flex justify-center items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    Absen Pulang
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- Hidden Form -->
                    <form id="attendance-form" action="{{ route('attendance.store') }}" method="POST" class="hidden">
                        @csrf
                        <input type="hidden" name="type" id="attendance-type">
                        <input type="hidden" name="latitude" id="attendance-lat">
                        <input type="hidden" name="longitude" id="attendance-lng">
                    </form>

                    <!-- Loading State -->
                    <div id="loading-overlay" class="fixed inset-0 bg-white/80 backdrop-blur-sm z-50 flex flex-col items-center justify-center hidden">
                        <div class="animate-spin rounded-full h-16 w-16 border-t-4 border-b-4 border-indigo-600 mb-4"></div>
                        <p class="text-lg font-semibold text-indigo-800">Sedang memverifikasi lokasi Anda...</p>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        function requestLocation(type) {
            const loadingOverlay = document.getElementById('loading-overlay');
            loadingOverlay.classList.remove('hidden');

            if (!navigator.geolocation) {
                loadingOverlay.classList.add('hidden');
                alert('Geolocation tidak didukung oleh browser Anda.');
                return;
            }

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    // Berhasil mendapatkan lokasi
                    document.getElementById('attendance-type').value = type;
                    document.getElementById('attendance-lat').value = position.coords.latitude;
                    document.getElementById('attendance-lng').value = position.coords.longitude;
                    
                    document.getElementById('attendance-form').submit();
                },
                function(error) {
                    loadingOverlay.classList.add('hidden');
                    let errorMsg = 'Gagal mendapatkan lokasi.';
                    if (error.code === error.PERMISSION_DENIED) {
                        errorMsg = 'Anda menolak akses lokasi. Izinkan akses lokasi di browser untuk absen.';
                    }
                    alert(errorMsg);
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        }
    </script>
</x-app-layout>
