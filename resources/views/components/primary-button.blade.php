<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2 rounded-md font-semibold text-sm main-btn focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 transition transform']) }}>
    {{ $slot }}
</button>
