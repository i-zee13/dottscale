@php $label = $label ?? ''; $tone = $tone ?? 'dark'; @endphp
<div class="font-primary inline-block {{ $tone === 'light' ? 'bg-bodybg/10 text-bodybg/70' : 'bg-bodybg/20 text-bodybg' }} backdrop-blur-[40px] text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-2 lg:mb-4 uppercase tracking-[2px]">
    <p><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> {{ $label }}</p>
</div>
