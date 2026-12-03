@props(['color' => 'slate'])
@php
    $map = [
        'slate' => 'bg-slate-100 text-slate-700 ring-slate-200',
        'amber' => 'bg-amber-50 text-amber-800 ring-amber-200',
        'sky' => 'bg-sky-50 text-sky-800 ring-sky-200',
        'emerald' => 'bg-emerald-50 text-emerald-800 ring-emerald-200',
        'rose' => 'bg-rose-50 text-rose-800 ring-rose-200',
        'violet' => 'bg-violet-50 text-violet-800 ring-violet-200',
    ];
@endphp
<span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $map[$color] ?? $map['slate'] }}">{{ $slot }}</span>
