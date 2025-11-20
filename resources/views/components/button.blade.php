<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-yayasan-green border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yayasan-green/90 focus:bg-yayasan-green/90 active:bg-yayasan-green/80 focus:outline-none focus:ring-2 focus:ring-yayasan-green focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
