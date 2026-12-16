@extends('layouts.app')

@section('content')
    <main>
        <section class="pt-32 pb-12 md:pt-40 md:pb-16 bg-gradient-to-b from-primary/10 to-background relative overflow-hidden">
            <div class="absolute top-20 right-10 w-64 h-64 bg-secondary/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-10 left-10 w-48 h-48 bg-accent/20 rounded-full blur-3xl"></div>
            <div class="container mx-auto px-4 relative z-10">
                <div class="text-center max-w-4xl mx-auto">
                    <div class="inline-flex items-center gap-2 bg-primary/10 text-primary px-4 py-2 rounded-full mb-6">
                        <span class="text-sm font-semibold">{{ setting('site_name', 'Faith & Fun Global Foundation') }}</span>
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-foreground mb-6 leading-tight">{{ $page->title }}</h1>
                </div>
            </div>
        </section>

        <section class="py-12 md:py-20">
            <div class="container mx-auto px-4 max-w-4xl">
                <article class="bg-card rounded-3xl p-6 md:p-10 border border-border shadow-soft prose-content">
                    {!! $page->content !!}
                </article>
                <div class="mt-8 text-sm text-muted-foreground">
                    Last updated {{ $page->updated_at?->format('j F Y') }}
                </div>
            </div>
        </section>
    </main>
@endsection
