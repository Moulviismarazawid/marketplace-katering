@props(['disabled' => false])

@php
    $type = $attributes->get('type', 'text');
    $isPassword = $type === 'password';
@endphp

@if($isPassword)
    <div class="relative">
        <input @disabled($disabled) type="password" {{ $attributes->except('type')->merge(['class' => 'w-full px-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none pr-12']) }} style="border-color: #7D8D86; --tw-ring-color: #BCA88D" onfocus="this.style.borderColor='#BCA88D'" onblur="this.style.borderColor='#7D8D86'">
        <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700 transition-colors" onclick="togglePassword(this)">
            <i data-lucide="eye" class="w-5 h-5"></i>
        </button>
    </div>
@else
    <input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full px-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none']) }} style="border-color: #7D8D86; --tw-ring-color: #BCA88D" onfocus="this.style.borderColor='#BCA88D'" onblur="this.style.borderColor='#7D8D86'">
@endif

<script>
    function togglePassword(button) {
        const input = button.parentElement.querySelector('input');
        const icon = button.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.setAttribute('data-lucide', 'eye-off');
        } else {
            input.type = 'password';
            icon.setAttribute('data-lucide', 'eye');
        }
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }
</script>
