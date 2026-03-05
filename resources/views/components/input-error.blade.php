@props(['messages'])

@if ($messages)
    <div class="flex items-center gap-1 mt-2 p-2 rounded-lg bg-red-50 border border-red-200">
        <i data-lucide="alert-circle" class="w-4 h-4 text-red-500 flex-shrink-0"></i>
        <ul {{ $attributes->merge(['class' => 'text-sm text-red-600']) }}>
            @foreach ((array) $messages as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
