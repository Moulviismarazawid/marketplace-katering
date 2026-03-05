<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 rounded-xl font-semibold text-sm uppercase tracking-widest transition ease-in-out duration-150']) }} style="background: #7D8D86; color: white" onmouseover="this.style.background='#3E3F29'" onmouseout="this.style.background='#7D8D86'">
    {{ $slot }}
</button>
