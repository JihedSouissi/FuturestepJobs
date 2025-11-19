@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'bg-gray-800 border-gray-600 text-white focus:border-yellow-400 focus:ring-yellow-400 rounded-md shadow-sm']) !!}>
