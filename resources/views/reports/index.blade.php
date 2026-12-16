@extends('layouts.app')

@section('content')
<section class="pt-28 md:pt-36 pb-12 md:pb-16 bg-gradient-to-br from-faith-cream via-background to-faith-cream-dark"><div class="container mx-auto px-4 max-w-4xl text-center"><p class="text-sm md:text-base font-semibold tracking-widest uppercase text-primary mb-3">Our Reports<h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-5 leading-tight">Impact Reports &amp; Programme Documentation</h1><p class="text-lg md:text-xl text-muted-foreground leading-relaxed">A record of every programme Faith &amp; Fun Global Foundation has delivered — its reach, its outcomes, and the lives it has touched.</p></div></section><section class="py-16 md:py-20">
<div class="container mx-auto px-4">
@if ($reports->isEmpty())
<div class="text-center py-16 text-muted-foreground">Impact reports will be published here soon.</div>
@else
<div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3 max-w-6xl mx-auto">
@foreach ($reports as $report)
<a aria-label="{{ $report->title }}. {{ $report->excerpt }} Read full report." class="group block focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 focus-visible:ring-offset-background rounded-2xl" href="{{ $report->external_url ?: $report->url }}">
<div class="rounded-lg border text-card-foreground shadow-sm h-full overflow-hidden border-border/60 hover:shadow-xl hover:-translate-y-1 group-focus-visible:shadow-xl transition-all duration-300 bg-card">
<div class="relative aspect-[16/10] overflow-hidden bg-muted">
@if ($report->cover_url)
<img src="{{ $report->cover_url }}" alt="{{ $report->title }} cover image" loading=lazy class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
@endif
@if ($report->tag)
<div class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent hover:bg-primary/80 absolute top-4 left-4 bg-primary text-primary-foreground border-0">{{ $report->tag }}</div>
@endif
</div>
<div class=p-6>
<div class="flex items-center gap-2 text-sm text-muted-foreground mb-3">
<svg xmlns=http://www.w3.org/2000/svg width=24 height=24 viewBox="0 0 24 24" fill=none stroke=currentColor stroke-width=2 stroke-linecap=round stroke-linejoin=round class="lucide lucide-calendar w-4 h-4" aria-hidden=true> <path d="M8 2v4"> </path> <path d="M16 2v4"> </path> <rect width=18 height=18 x=3 y=4 rx=2> </rect> <path d="M3 10h18"> </path> </svg>
<span>{{ $report->date_label ?: optional($report->published_at)->format('j F Y') }}</span>
</div>
<h2 class="text-xl md:text-2xl font-bold mb-3 leading-snug group-hover:text-primary transition-colors">{{ $report->title }}</h2>
<p class="text-muted-foreground leading-relaxed mb-5">{{ $report->excerpt }}</p>
@if (!empty($report->stats))
<div class="grid grid-cols-3 gap-2 mb-6 pt-4 border-t border-border">
@foreach ($report->stats as $stat)
<div class=text-center>
<div class="text-lg md:text-xl font-bold text-primary">{{ $stat['value'] ?? '' }}</div>
<div class="text-xs text-muted-foreground leading-tight mt-1">{{ $stat['label'] ?? '' }}</div>
</div>
@endforeach
</div>
@endif
<span data-report-source=read_button class="inline-flex items-center gap-2 font-semibold text-primary group-hover:gap-3 transition-all">Read Report <svg xmlns=http://www.w3.org/2000/svg width=24 height=24 viewBox="0 0 24 24" fill=none stroke=currentColor stroke-width=2 stroke-linecap=round stroke-linejoin=round class="lucide lucide-arrow-right w-4 h-4" aria-hidden=true> <path d="M5 12h14"> </path> <path d="m12 5 7 7-7 7"> </path> </svg>
</span>
</div>
</div>
</a>
@endforeach
</div>
@endif
</div>
</section>
@endsection
