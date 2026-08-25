@props(['score' => 8.2, 'size' => 'large'])

@php
    $dimension = $size === 'small' ? 'h-20 w-20 text-2xl' : 'h-36 w-36 text-5xl';
@endphp

<div {{ $attributes->merge(['class' => 'relative grid '.$dimension.' place-items-center rounded-full bg-[conic-gradient(#f97316_0deg_295deg,#334155_295deg_315deg,#1e293b_315deg_360deg)] p-1']) }}>
    <div class="grid h-full w-full place-items-center rounded-full bg-slate-950 text-white">
        <span class="font-black tracking-tight">{{ number_format($score, 1) }}</span>
        <span class="-mt-3 text-[10px] font-medium uppercase tracking-widest text-orange-300">Score</span>
    </div>
</div>
