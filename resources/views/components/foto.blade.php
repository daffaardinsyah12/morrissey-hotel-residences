@props(['name', 'alt' => ''])
@if(file_exists(public_path('images/hotel/'.$name)))
    <img src="{{ asset('images/hotel/'.$name) }}" alt="{{ $alt }}" loading="lazy" {{ $attributes->merge(['class' => 'w-full object-cover']) }}>
@else
    <div role="img" aria-label="{{ $alt }}" {{ $attributes->merge(['class' => 'w-full']) }} style="background:linear-gradient(135deg,#274C19 0%,#4F9130 60%,#98C77C 100%)"></div>
@endif
