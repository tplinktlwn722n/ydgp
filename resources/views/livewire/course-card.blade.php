<div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow duration-300 border border-gray-100">
    <h3 class="text-xl font-bold text-yayasan-green mb-4">{{ $title }}</h3>
    
    <div class="mb-6">
        <p class="text-sm text-gray-600 mb-3">{{ $duration }}</p>
        <ul class="space-y-2">
            @foreach($features as $feature)
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-yayasan-orange mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-sm text-gray-700">{{ $feature }}</span>
                </li>
            @endforeach
        </ul>
    </div>
    
    <div class="border-t border-gray-200 pt-4 mt-4">
        <div class="flex items-center justify-between mb-4">
            <div>
                <p class="text-sm text-gray-600">Investasi</p>
                <p class="text-2xl font-bold text-yayasan-green">{{ $price }}</p>
            </div>
        </div>
        <button 
            wire:click="register" 
            class="w-full bg-yayasan-green hover:bg-yayasan-orange text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-300">
            Daftar Sekarang
        </button>
    </div>
</div>
