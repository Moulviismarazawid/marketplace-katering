@props(['loading' => false])

<button
    type="submit"
    {{ $attributes->merge([
        'class' => 'w-full px-4 py-3 rounded-xl font-semibold text-sm text-white transition-all duration-200 flex items-center justify-center gap-2'
    ]) }}

    style="background:#3E3F29"

    onmouseover="if(!this.disabled){this.style.background='#7D8D86'}"
    onmouseout="if(!this.disabled){this.style.background='#3E3F29'}"

    onclick="var btn=this;setTimeout(function(){btn.disabled=true;btn.innerHTML='<svg class=\'w-4 h-4 animate-spin\' viewBox=\'0 0 24 24\' fill=\'none\'><circle class=\'opacity-25\' cx=\'12\' cy=\'12\' r=\'10\' stroke=\'currentColor\' stroke-width=\'4\'></circle><path class=\'opacity-75\' fill=\'currentColor\' d=\'M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z\'></path></svg> Memproses...';},10)"
>
    {{ $slot }}
</button>