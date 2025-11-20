@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-300 focus:border-yayasan-green focus:ring-yayasan-green rounded-md shadow-sm']) !!}>
