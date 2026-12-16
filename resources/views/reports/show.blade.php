@extends('layouts.app')

@section('content')
    <main>
        <section class="pt-28 md:pt-36 pb-12 md:pb-16 bg-gradient-to-br from-faith-cream via-background to-faith-cream-dark">
            <div class="container mx-auto px-4 max-w-4xl">
                <a href="/reports" class="inline-flex items-center gap-2 text-sm font-semibold text-primary hover:gap-3 transition-all mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left w-4 h-4"><path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path></svg>
                    Back to Reports
                </a>
                <div class="flex flex-wrap items-center gap-3 mb-4">
                    @if ($report->tag)
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold bg-primary text-primary-foreground">{{ $report->tag }}</span>
                    @endif
                    @if ($report->date_label || $report->published_at)
                        <span class="text-sm text-muted-foreground">{{ $report->date_label ?: $report->published_at->format('j F Y') }}</span>
                    @endif
                </div>
                <h1 class="text-3xl md:text-5xl font-extrabold text-foreground mb-5 leading-tight">{{ $report->title }}</h1>
                @if ($report->excerpt)
                    <p class="text-lg md:text-xl text-muted-foreground leading-relaxed">{{ $report->excerpt }}</p>
                @endif
            </div>
        </section>

        <section class="py-12 md:py-16">
            <div class="container mx-auto px-4 max-w-4xl">
                @if ($report->cover_url)
                    <div class="rounded-3xl overflow-hidden shadow-card mb-10">
                        <img src="{{ $report->cover_url }}" alt="{{ $report->title }} cover image" class="w-full h-auto object-cover">
                    </div>
                @endif

                @if (! empty($report->stats))
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-10">
                        @foreach ($report->stats as $stat)
                            <div class="bg-card rounded-2xl p-6 border border-border text-center hover:shadow-card transition-all duration-300">
                                <span class="block text-3xl md:text-4xl font-extrabold text-primary mb-1">{{ $stat['value'] ?? '' }}</span>
                                <span class="block text-sm font-semibold text-foreground">{{ $stat['label'] ?? '' }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <article class="bg-card rounded-3xl p-6 md:p-10 border border-border shadow-soft prose-content">
                    @if ($report->body)
                        {!! $report->body !!}
                    @else
                        <p>{{ $report->excerpt }}</p>
                    @endif
                </article>

                <div class="flex flex-wrap items-center gap-4 mt-10">
                    @if ($report->pdf_url)
                        <a href="{{ $report->pdf_url_resolved }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-semibold bg-primary text-primary-foreground hover:bg-primary/90 shadow-soft hover:shadow-glow-orange hover:-translate-y-0.5 h-12 rounded-xl px-8 text-base">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-check w-5 h-5"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="m9 15 2 2 4-4"></path></svg>
                            Download Report (PDF)
                        </a>
                    @endif
                    @if ($report->external_url)
                        <a href="{{ $report->external_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-semibold border-2 border-primary bg-transparent text-primary hover:bg-primary hover:text-primary-foreground h-12 rounded-xl px-8 text-base">View Report Online</a>
                    @endif
                    <a href="/contact?form=donation" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-semibold border-2 border-primary bg-transparent text-primary hover:bg-primary hover:text-primary-foreground h-12 rounded-xl px-8 text-base">Support Our Work</a>
                </div>
            </div>
        </section>
    </main>
@endsection
