<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-yayasan-green/5 via-white to-yayasan-orange/5">
    <div class="w-full sm:max-w-md px-6 py-8 bg-white shadow-xl overflow-hidden sm:rounded-2xl border border-gray-100">
        <!-- Logo -->
        <div class="flex justify-center mb-8">
            {{ $logo }}
        </div>
        
        {{ $slot }}
    </div>
</div>
