<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>
        ROASTORA — Get Roasted. Get Rated. Get Better.
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>


<body class="bg-stone-50 font-sans text-slate-900 antialiased">


    {{-- =========================================================
         NAVIGATION
    ========================================================== --}}

    <header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/90 backdrop-blur-xl">

        <nav class="mx-auto flex h-[72px] max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">

            <a
                href="{{ route('home') }}"
                class="shrink-0"
            >
                <x-brand class="text-xl" />
            </a>


            <div class="hidden items-center gap-8 md:flex">

                <a
                    href="#how-it-works"
                    class="text-sm font-semibold text-slate-500 transition hover:text-orange-600"
                >
                    How it works
                </a>

                <a
                    href="#discover"
                    class="text-sm font-semibold text-slate-500 transition hover:text-orange-600"
                >
                    Discover
                </a>

                <a
                    href="{{ route('community.guidelines') }}"
                    class="text-sm font-semibold text-slate-500 transition hover:text-orange-600"
                >
                    Community
                </a>

                <a
                    href="{{ route('about') }}"
                    class="text-sm font-semibold text-slate-500 transition hover:text-orange-600"
                >
                    About
                </a>

            </div>


            <div class="flex items-center gap-2 sm:gap-3">

                @auth

                    <a
                        href="{{ route('dashboard') }}"
                        class="hidden rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:border-orange-200 hover:bg-orange-50 sm:inline-flex"
                    >
                        Dashboard
                    </a>

                    <a
                        href="{{ route('creator.projects.create') }}"
                        class="roast-button"
                    >
                        + New Project
                    </a>

                @else

                    <a
                        href="{{ route('login') }}"
                        class="hidden rounded-xl px-4 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-100 sm:inline-flex"
                    >
                        Log in
                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="roast-button"
                    >
                        Get Started
                    </a>

                @endauth

            </div>

        </nav>

    </header>


    <main>


        {{-- =========================================================
             HERO
        ========================================================== --}}

        <section class="relative overflow-hidden border-b border-slate-100 bg-white">

            <div class="pointer-events-none absolute inset-0">

                <div class="absolute -left-24 top-10 h-72 w-72 rounded-full bg-orange-200/40 blur-3xl"></div>

                <div class="absolute -right-28 top-24 h-80 w-80 rounded-full bg-amber-100/70 blur-3xl"></div>

                <div class="absolute bottom-[-120px] left-1/2 h-72 w-72 -translate-x-1/2 rounded-full bg-orange-100/50 blur-3xl"></div>

            </div>


            <div class="relative mx-auto grid max-w-7xl items-start gap-14 px-4 py-16 sm:px-6 lg:grid-cols-[1.05fr_.95fr] lg:px-8 lg:py-24">


                {{-- =====================================================
                     HERO TEXT
                ====================================================== --}}

                <div class="max-w-2xl">

                    <div class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-3.5 py-2 text-xs font-bold text-orange-700">

                        <span class="h-2 w-2 rounded-full bg-orange-500"></span>

                        Community-powered feedback

                    </div>


                    <h1 class="mt-6 text-5xl font-black leading-[0.98] tracking-[-0.04em] text-slate-950 sm:text-6xl lg:text-7xl">

                        Get roasted.

                        <br>

                        Get rated.

                        <br>

                        <span class="text-orange-500">
                            Get better.
                        </span>

                    </h1>


                    <p class="mt-6 max-w-xl text-base leading-8 text-slate-600 sm:text-lg">

                        Share your project, collect honest ratings and useful feedback,
                        then improve it with a community that actually wants to help.

                    </p>


                    <div class="mt-8 flex flex-wrap gap-3">

                        <a
                            href="{{ auth()->check() ? route('creator.projects.create') : route('register') }}"
                            class="roast-button"
                        >
                            🚀 Submit your project
                        </a>

                        <a
                            href="{{ route('explore') }}"
                            class="roast-button-outline"
                        >
                            Explore projects
                        </a>

                    </div>


                    {{-- REAL STATISTICS --}}
                    <div class="mt-10 flex flex-wrap items-center gap-x-8 gap-y-4 border-t border-slate-100 pt-7">

                        <div>

                            <p class="text-xl font-black text-slate-950">
                                {{ number_format($totalProjects) }}
                            </p>

                            <p class="mt-1 text-xs font-medium text-slate-500">
                                Public projects
                            </p>

                        </div>


                        <div>

                            <p class="text-xl font-black text-slate-950">
                                {{ number_format($totalReviews) }}
                            </p>

                            <p class="mt-1 text-xs font-medium text-slate-500">
                                Community reviews
                            </p>

                        </div>


                        <div>

                            <p class="text-xl font-black text-slate-950">
                                {{ $communityAverage }}
                            </p>

                            <p class="mt-1 text-xs font-medium text-slate-500">
                                Average score
                            </p>

                        </div>

                    </div>

                </div>


                {{-- =====================================================
                     REAL HERO PROJECT CAROUSEL
                ====================================================== --}}

                <div class="relative mx-auto w-full max-w-xl lg:max-w-none">

                    <div class="absolute -inset-5 rounded-[2.5rem] bg-orange-300/20 blur-3xl"></div>


                    @php
                        $heroProjects = $projects->take(6)->values();
                    @endphp


                    @if($heroProjects->count())

                        <div
                            id="hero-project-carousel"
                            class="relative overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-2xl"
                        >

                            {{-- =================================================
                                 TOP BAR
                            ================================================== --}}

                            <div class="flex items-center justify-between border-b border-slate-100 bg-white px-4 py-3">

                                <div class="flex items-center gap-1.5">

                                    <span class="h-2.5 w-2.5 rounded-full bg-red-300"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-yellow-300"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-green-300"></span>

                                </div>


                                <div class="rounded-full bg-slate-100 px-5 py-1.5 text-[10px] font-semibold text-slate-400">
                                    Roastora Community
                                </div>


                                <div class="flex items-center gap-1">

                                    <button
                                        type="button"
                                        id="hero-prev"
                                        class="flex h-7 w-7 items-center justify-center rounded-full text-slate-400 transition hover:bg-slate-100 hover:text-slate-900"
                                        aria-label="Previous project"
                                    >
                                        ‹
                                    </button>

                                    <button
                                        type="button"
                                        id="hero-next"
                                        class="flex h-7 w-7 items-center justify-center rounded-full text-slate-400 transition hover:bg-slate-100 hover:text-slate-900"
                                        aria-label="Next project"
                                    >
                                        ›
                                    </button>

                                </div>

                            </div>


                            {{-- =================================================
                                 SLIDE CONTAINER
                            ================================================== --}}

                            <div
                                id="hero-slides"
                                class="relative h-[555px] overflow-hidden bg-slate-50"
                            >

                                @foreach($heroProjects as $heroIndex => $heroProject)

                                    @php
                                        $heroVersion = $heroProject->versions
                                            ->where('is_current', true)
                                            ->first()
                                            ?? $heroProject->versions->first();

                                        $heroImage = $heroVersion?->media?->first();

                                        $heroReviews = $heroVersion?->reviews ?? collect();

                                        $heroScoreValue = $heroReviews->avg('overall_score');

                                        $heroScore = $heroScoreValue !== null
                                            ? number_format((float) $heroScoreValue, 1)
                                            : '—';

                                        $heroReviewCount = $heroReviews->count();
                                    @endphp


                                    <div
                                        class="hero-project-slide absolute inset-0 h-full w-full transition-all duration-700 ease-out"
                                        data-index="{{ $heroIndex }}"
                                        style="
                                            opacity: {{ $heroIndex === 0 ? '1' : '0' }};
                                            transform: {{ $heroIndex === 0 ? 'translateX(0)' : 'translateX(28px)' }};
                                            pointer-events: {{ $heroIndex === 0 ? 'auto' : 'none' }};
                                        "
                                    >

                                        <a
                                            href="{{ route('project.public', $heroProject) }}"
                                            class="block h-full"
                                        >

                                            <div class="h-full p-4 sm:p-5">

                                                <div class="flex h-full flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">


                                                    {{-- =================================================
                                                         PROJECT HEADER
                                                    ================================================== --}}

                                                    <div class="flex items-start justify-between gap-4">

                                                        <div class="min-w-0">

                                                            <span class="inline-flex rounded-lg bg-orange-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-orange-700">
                                                                {{ $heroProject->category?->name ?? 'Community Project' }}
                                                            </span>

                                                            <h2 class="mt-3 truncate text-lg font-black text-slate-950">
                                                                {{ $heroProject->title }}
                                                            </h2>

                                                            <p class="mt-1 text-xs text-slate-400">
                                                                by {{ $heroProject->owner?->name ?? 'Unknown creator' }}
                                                            </p>

                                                        </div>


                                                        <div class="shrink-0 rounded-xl bg-orange-50 px-3 py-2 text-right">

                                                            <p class="text-[10px] font-bold uppercase tracking-wide text-orange-500">
                                                                Score
                                                            </p>

                                                            <p class="mt-1 text-xl font-black text-orange-700">
                                                                {{ $heroScore }}
                                                            </p>

                                                        </div>

                                                    </div>


                                                    {{-- =================================================
                                                         PROJECT IMAGE
                                                    ================================================== --}}

                                                    <div class="mt-5 overflow-hidden rounded-2xl bg-slate-100">

                                                        @if($heroImage)

                                                            <img
                                                                src="{{ asset('storage/' . $heroImage->file_path) }}"
                                                                alt="{{ $heroProject->title }}"
                                                                class="block h-[250px] w-full object-cover object-center sm:h-[255px]"
                                                            >

                                                        @else

                                                            <div class="flex h-[250px] items-center justify-center bg-[linear-gradient(135deg,#111827,#334155,#f97316)] sm:h-[255px]">

                                                                <p class="px-6 text-center text-xl font-black text-white">
                                                                    {{ $heroProject->title }}
                                                                </p>

                                                            </div>

                                                        @endif

                                                    </div>


                                                    {{-- =================================================
                                                         SCORE / FEEDBACK
                                                    ================================================== --}}

                                                    <div class="mt-5 grid flex-1 gap-3 sm:grid-cols-[.8fr_1.2fr]">

                                                        <div class="rounded-2xl bg-slate-950 p-4 text-white">

                                                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                                                Community score
                                                            </p>

                                                            <p class="mt-1 text-3xl font-black">
                                                                {{ $heroScore }}

                                                                <span class="text-base text-slate-400">
                                                                    /10
                                                                </span>
                                                            </p>


                                                            <div class="mt-3 text-xs tracking-widest text-amber-400">

                                                                @if($heroScore !== '—')

                                                                    @for($i = 1; $i <= 5; $i++)

                                                                        {{ $i <= round(((float) $heroScore) / 2) ? '★' : '☆' }}

                                                                    @endfor

                                                                @else

                                                                    ☆☆☆☆☆

                                                                @endif

                                                            </div>


                                                            <p class="mt-4 text-xs text-slate-500">
                                                                {{ $heroReviewCount }}
                                                                {{ \Illuminate\Support\Str::plural('review', $heroReviewCount) }}
                                                            </p>

                                                        </div>


                                                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">

                                                            <div class="flex flex-wrap gap-2">

                                                                @foreach($heroProject->tags->take(3) as $tag)

                                                                    <span class="rounded-full bg-orange-50 px-2.5 py-1 text-[10px] font-bold text-orange-700">
                                                                        #{{ $tag->name }}
                                                                    </span>

                                                                @endforeach


                                                                @if($heroProject->tags->isEmpty())

                                                                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-600">
                                                                        Community project
                                                                    </span>

                                                                @endif

                                                            </div>


                                                            <p class="mt-4 line-clamp-4 text-xs leading-5 text-slate-500">
                                                                {{ $heroProject->feedback_request ?: $heroProject->description }}
                                                            </p>


                                                            <div class="mt-4 flex items-center gap-2 text-[10px] font-bold text-orange-600">

                                                                <span>
                                                                    View project
                                                                </span>

                                                                <span>
                                                                    →
                                                                </span>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                        </a>

                                    </div>

                                @endforeach

                            </div>


                            {{-- =================================================
                                 CAROUSEL DOTS
                            ================================================== --}}

                            @if($heroProjects->count() > 1)

                                <div class="absolute bottom-4 left-1/2 z-20 flex -translate-x-1/2 items-center gap-1.5 rounded-full bg-white/90 px-3 py-2 shadow-lg backdrop-blur">

                                    @foreach($heroProjects as $heroIndex => $heroProject)

                                        <button
                                            type="button"
                                            data-hero-dot="{{ $heroIndex }}"
                                            class="hero-dot h-1.5 rounded-full transition-all duration-300"
                                            style="
                                                width: {{ $heroIndex === 0 ? '24px' : '7px' }};
                                                background: {{ $heroIndex === 0 ? '#f97316' : '#cbd5e1' }};
                                            "
                                            aria-label="Show project {{ $heroIndex + 1 }}"
                                        ></button>

                                    @endforeach

                                </div>

                            @endif

                        </div>


                    @else

                        {{-- Empty state --}}
                        <div class="relative overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-2xl">

                            <div class="p-8">

                                <div class="rounded-2xl bg-slate-950 p-8 text-center text-white">

                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-500/15 text-2xl">
                                        🔥
                                    </div>

                                    <h2 class="mt-5 text-xl font-black">
                                        Your project could be here.
                                    </h2>

                                    <p class="mt-2 text-sm text-slate-400">
                                        Be the first creator to publish a project.
                                    </p>

                                </div>

                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </section>



        {{-- =========================================================
             DISCOVER BAR
        ========================================================== --}}

        <section class="border-b border-slate-100 bg-white">

            <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">

                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                    <div>

                        <p class="text-xs font-bold uppercase tracking-widest text-orange-600">
                            Discover
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Find projects that need a fresh pair of eyes.
                        </p>

                    </div>


                    <form
                        method="GET"
                        action="{{ route('explore') }}"
                        class="flex w-full max-w-xl items-center gap-2"
                    >

                        <div class="relative flex-1">

                            <svg
                                class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="m21 21-4.35-4.35m2.1-5.4a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"
                                />
                            </svg>

                            <input
                                name="search"
                                type="search"
                                value="{{ request('search') }}"
                                placeholder="Search projects, creators, categories..."
                                class="h-11 w-full rounded-xl border-slate-200 bg-slate-50 pl-10 pr-4 text-sm focus:border-orange-500 focus:bg-white focus:ring-orange-500"
                            >

                        </div>


                        <button
                            type="submit"
                            class="rounded-xl bg-slate-950 px-4 py-3 text-sm font-bold text-white transition hover:bg-slate-800"
                        >
                            Search
                        </button>

                    </form>

                </div>


                <div class="mt-4 flex gap-2 overflow-x-auto pb-1">

                    <a
                        href="{{ route('explore') }}"
                        class="shrink-0 rounded-full border border-orange-500 bg-orange-500 px-4 py-2 text-xs font-bold text-white"
                    >
                        All
                    </a>


                    @foreach($categories as $category)

                        <a
                            href="{{ route('explore', ['category' => $category->slug]) }}"
                            class="shrink-0 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-600 transition hover:border-orange-300 hover:text-orange-600"
                        >
                            {{ $category->name }}
                        </a>

                    @endforeach

                </div>

            </div>

        </section>



        {{-- =========================================================
             HOW IT WORKS
        ========================================================== --}}

        <section
            id="how-it-works"
            class="scroll-mt-24 bg-stone-50 py-20"
        >

            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <div class="max-w-2xl">

                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-orange-600">
                        Simple feedback loop
                    </p>

                    <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">
                        Build. Share. Learn. Repeat.
                    </h2>

                    <p class="mt-4 text-sm leading-7 text-slate-500 sm:text-base">
                        Roastora turns feedback into a simple loop that helps creators make visible progress.
                    </p>

                </div>


                <div class="mt-10 grid gap-5 md:grid-cols-3">

                    <article class="roast-card p-6">

                        <span class="text-xs font-black uppercase tracking-widest text-orange-600">
                            Step 01
                        </span>

                        <h3 class="mt-6 text-lg font-black text-slate-900">
                            Submit your work
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Upload screenshots, describe what you're building, and tell reviewers what you want to improve.
                        </p>

                    </article>


                    <article class="roast-card p-6">

                        <span class="text-xs font-black uppercase tracking-widest text-orange-600">
                            Step 02
                        </span>

                        <h3 class="mt-6 text-lg font-black text-slate-900">
                            Get rated and roasted
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Community members can score your project, give badges, and leave specific feedback.
                        </p>

                    </article>


                    <article class="roast-card p-6">

                        <span class="text-xs font-black uppercase tracking-widest text-orange-600">
                            Step 03
                        </span>

                        <h3 class="mt-6 text-lg font-black text-slate-900">
                            Improve your version
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Apply the feedback, publish another version, and watch your project improve.
                        </p>

                    </article>

                </div>

            </div>

        </section>



        {{-- =========================================================
             REAL PROJECT FEED
        ========================================================== --}}

        <section
            id="discover"
            class="scroll-mt-24 bg-white py-20"
        >

            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">

                    <div>

                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-orange-600">
                            Community feed
                        </p>

                        <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">
                            Projects worth reviewing
                        </h2>

                        <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-500">
                            Real projects currently published by the Roastora community.
                        </p>

                    </div>


                    <a
                        href="{{ route('explore') }}"
                        class="text-sm font-bold text-orange-600 transition hover:text-orange-700"
                    >
                        View all projects →
                    </a>

                </div>


                <div class="mt-10 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">

                    @forelse($projects as $project)

                        @php
                            $currentVersion = $project->versions
                                ->where('is_current', true)
                                ->first()
                                ?? $project->versions->first();

                            $firstImage = $currentVersion?->media?->first();

                            $projectReviews = $project->versions
                                ->flatMap(fn ($version) => $version->reviews);

                            $score = $projectReviews->avg('overall_score');

                            $score = $score !== null
                                ? number_format((float) $score, 1)
                                : '—';

                            $reviewCount = $projectReviews->count();
                        @endphp


                        <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                            <a
                                href="{{ route('project.public', $project) }}"
                                class="block"
                            >

                                <div class="relative overflow-hidden bg-slate-100">

                                    @if($firstImage)

                                        <img
                                            src="{{ asset('storage/' . $firstImage->file_path) }}"
                                            alt="{{ $project->title }}"
                                            class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105"
                                        >

                                    @else

                                        <div class="flex aspect-[4/3] items-center justify-center bg-[linear-gradient(135deg,#111827,#334155,#f97316)]">

                                            <p class="px-5 text-center text-xl font-black text-white">
                                                {{ $project->title }}
                                            </p>

                                        </div>

                                    @endif


                                    <div class="absolute left-3 top-3">

                                        <span class="rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-bold text-slate-700 shadow-sm">
                                            {{ $project->category?->name ?? 'Project' }}
                                        </span>

                                    </div>

                                </div>

                            </a>


                            <div class="p-5">

                                <div class="flex items-start justify-between gap-3">

                                    <div class="min-w-0">

                                        <a
                                            href="{{ route('project.public', $project) }}"
                                            class="truncate font-black text-slate-900 hover:text-orange-600"
                                        >
                                            {{ $project->title }}
                                        </a>

                                        <p class="mt-1 text-xs text-slate-500">
                                            by {{ $project->owner?->name ?? 'Unknown creator' }}
                                        </p>

                                    </div>


                                    <span class="shrink-0 rounded-lg bg-orange-50 px-2.5 py-1.5 text-sm font-black text-orange-700">
                                        {{ $score }}
                                    </span>

                                </div>


                                <p class="mt-3 line-clamp-2 text-xs leading-5 text-slate-500">
                                    {{ $project->description }}
                                </p>


                                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4">

                                    <span class="text-xs text-slate-400">
                                        {{ $reviewCount }}
                                        {{ \Illuminate\Support\Str::plural('review', $reviewCount) }}
                                    </span>


                                    <span class="text-xs tracking-widest text-amber-500">

                                        @if($score !== '—')

                                            @for($i = 1; $i <= 5; $i++)

                                                {{ $i <= round(((float) $score) / 2) ? '★' : '☆' }}

                                            @endfor

                                        @else

                                            ☆☆☆☆☆

                                        @endif

                                    </span>

                                </div>

                            </div>

                        </article>


                    @empty

                        <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-12 text-center">

                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-50 text-xl">
                                🔥
                            </div>

                            <h3 class="mt-5 font-black text-slate-900">
                                No public projects yet
                            </h3>

                            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                                Be the first creator to publish a project and start the community.
                            </p>

                            <a
                                href="{{ auth()->check() ? route('creator.projects.create') : route('register') }}"
                                class="roast-button mt-6 inline-flex"
                            >
                                Submit a project
                            </a>

                        </div>

                    @endforelse

                </div>


                <div class="mt-8 text-center">

                    <a
                        href="{{ route('explore') }}"
                        class="roast-button-outline inline-flex"
                    >
                        Explore all projects →
                    </a>

                </div>

            </div>

        </section>



        {{-- =========================================================
             COMMUNITY FEATURES
        ========================================================== --}}

        <section class="bg-slate-950 py-20 text-white">

            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <div class="grid gap-12 lg:grid-cols-[.8fr_1.2fr] lg:items-center">

                    <div>

                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-orange-400">
                            Why Roastora
                        </p>

                        <h2 class="mt-3 text-3xl font-black tracking-tight sm:text-4xl">
                            Feedback that feels like a community, not a checklist.
                        </h2>

                        <p class="mt-5 max-w-xl text-sm leading-7 text-slate-400">
                            Roastora is built around real project discussions. People can rate,
                            comment, reply, and help creators improve their next version.
                        </p>


                        <div class="mt-8">

                            <a
                                href="{{ auth()->check() ? route('creator.projects.create') : route('register') }}"
                                class="roast-button"
                            >
                                Start sharing →
                            </a>

                        </div>

                    </div>


                    <div class="grid gap-4 sm:grid-cols-2">

                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500/15 text-orange-400">
                                ★
                            </div>

                            <h3 class="mt-5 font-black">
                                1–10 ratings
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-slate-400">
                                Simple scores make project quality easy to understand.
                            </p>

                        </div>


                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500/15 text-orange-400">
                                🏅
                            </div>

                            <h3 class="mt-5 font-black">
                                Useful badges
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-slate-400">
                                Recognize strengths like UX, visuals, performance, and more.
                            </p>

                        </div>


                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500/15 text-orange-400">
                                💬
                            </div>

                            <h3 class="mt-5 font-black">
                                Real discussions
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-slate-400">
                                Comment and reply to reviews like a normal social conversation.
                            </p>

                        </div>


                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500/15 text-orange-400">
                                🔥
                            </div>

                            <h3 class="mt-5 font-black">
                                Honest feedback
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-slate-400">
                                Constructive criticism helps creators understand what users actually notice.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>



        {{-- =========================================================
             CTA
        ========================================================== --}}

        <section class="bg-white py-20">

            <div class="mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-orange-50 text-2xl">
                    🔥
                </div>


                <h2 class="mt-6 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">
                    Your next version can be better.
                </h2>


                <p class="mx-auto mt-4 max-w-2xl text-sm leading-7 text-slate-500 sm:text-base">
                    Put your work in front of people who can tell you what works,
                    what doesn't, and what to improve next.
                </p>


                <div class="mt-8 flex flex-wrap justify-center gap-3">

                    <a
                        href="{{ auth()->check() ? route('creator.projects.create') : route('register') }}"
                        class="roast-button"
                    >
                        🚀 Submit your project
                    </a>

                    <a
                        href="{{ route('explore') }}"
                        class="roast-button-outline"
                    >
                        Explore the community
                    </a>

                </div>

            </div>

        </section>

    </main>



    {{-- =========================================================
         FOOTER
    ========================================================== --}}

    <footer class="border-t border-slate-800 bg-slate-950 py-10 text-slate-400">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col justify-between gap-8 md:flex-row">

                <div>

                    <a href="{{ route('home') }}">
                        <x-brand class="text-white" />
                    </a>

                    <p class="mt-3 max-w-sm text-sm leading-6 text-slate-500">
                        Honest feedback for better projects.
                    </p>

                </div>


                <div class="grid grid-cols-2 gap-10 sm:grid-cols-3">

                    <div>

                        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">
                            Platform
                        </p>

                        <div class="mt-4 space-y-3 text-sm">

                            <a
                                href="{{ route('explore') }}"
                                class="block transition hover:text-white"
                            >
                                Explore
                            </a>

                            <a
                                href="{{ route('about') }}"
                                class="block transition hover:text-white"
                            >
                                About
                            </a>

                            <a
                                href="{{ route('community.guidelines') }}"
                                class="block transition hover:text-white"
                            >
                                Community
                            </a>

                        </div>

                    </div>


                    <div>

                        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">
                            Account
                        </p>

                        <div class="mt-4 space-y-3 text-sm">

                            @auth

                                <a
                                    href="{{ route('dashboard') }}"
                                    class="block transition hover:text-white"
                                >
                                    Dashboard
                                </a>

                                <a
                                    href="{{ route('creator.projects.create') }}"
                                    class="block transition hover:text-white"
                                >
                                    New Project
                                </a>

                            @else

                                <a
                                    href="{{ route('login') }}"
                                    class="block transition hover:text-white"
                                >
                                    Log in
                                </a>

                                <a
                                    href="{{ route('register') }}"
                                    class="block transition hover:text-white"
                                >
                                    Sign up
                                </a>

                            @endauth

                        </div>

                    </div>


                    <div>

                        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">
                            Legal
                        </p>

                        <div class="mt-4 space-y-3 text-sm">

                            <a
                                href="{{ route('community.guidelines') }}"
                                class="block transition hover:text-white"
                            >
                                Guidelines
                            </a>

                        </div>

                    </div>

                </div>

            </div>


            <div class="mt-10 flex flex-col justify-between gap-3 border-t border-white/10 pt-6 text-xs sm:flex-row">

                <p>
                    © {{ date('Y') }} Roastora. |

                    <a
                        href="https://louiecabardo.vercel.app"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="font-semibold text-slate-300 transition hover:text-orange-400"
                    >
                        Louie C. Cabardo
                    </a>
                </p>

                <p>
                    Built for creators, developers, designers, and students.
                </p>

            </div>

        </div>

    </footer>


    {{-- =========================================================
         HERO PROJECT ANIMATION
    ========================================================== --}}

    @if($heroProjects->count() > 1)

        <script>

            document.addEventListener('DOMContentLoaded', function () {

                const carousel =
                    document.getElementById('hero-project-carousel');

                if (!carousel) {
                    return;
                }


                const slides =
                    Array.from(
                        carousel.querySelectorAll(
                            '.hero-project-slide'
                        )
                    );


                const dots =
                    Array.from(
                        carousel.querySelectorAll(
                            '.hero-dot'
                        )
                    );


                const previousButton =
                    document.getElementById('hero-prev');


                const nextButton =
                    document.getElementById('hero-next');


                if (!slides.length) {
                    return;
                }


                let currentIndex = 0;

                let timer = null;

                let isHovering = false;

                let isAnimating = false;


                const duration = 3000;


                function setActiveDot(index) {

                    dots.forEach(
                        (dot, dotIndex) => {

                            if (dotIndex === index) {

                                dot.style.width = '24px';

                                dot.style.background =
                                    '#f97316';

                            } else {

                                dot.style.width = '7px';

                                dot.style.background =
                                    '#cbd5e1';

                            }

                        }
                    );

                }


                function showSlide(nextIndex, direction = 1) {

                    if (
                        isAnimating ||
                        nextIndex === currentIndex
                    ) {
                        return;
                    }


                    const currentSlide =
                        slides[currentIndex];


                    const nextSlide =
                        slides[nextIndex];


                    if (
                        !currentSlide ||
                        !nextSlide
                    ) {
                        return;
                    }


                    isAnimating = true;


                    /*
                     * Prepare incoming slide.
                     *
                     * It starts slightly to the side and invisible.
                     */
                    nextSlide.style.transition =
                        'none';

                    nextSlide.style.opacity =
                        '0';

                    nextSlide.style.transform =
                        `translateX(${direction > 0 ? '28px' : '-28px'})`;

                    nextSlide.style.pointerEvents =
                        'none';


                    /*
                     * Force browser to apply starting state
                     * before transition begins.
                     */
                    nextSlide.offsetHeight;


                    currentSlide.style.transition =
                        'opacity .7s ease, transform .7s ease';


                    nextSlide.style.transition =
                        'opacity .7s ease, transform .7s ease';


                    currentSlide.style.opacity =
                        '0';

                    currentSlide.style.transform =
                        `translateX(${direction > 0 ? '-28px' : '28px'})`;

                    currentSlide.style.pointerEvents =
                        'none';


                    nextSlide.style.opacity =
                        '1';

                    nextSlide.style.transform =
                        'translateX(0)';

                    nextSlide.style.pointerEvents =
                        'auto';


                    currentIndex =
                        nextIndex;


                    setActiveDot(
                        currentIndex
                    );


                    window.setTimeout(
                        function () {

                            slides.forEach(
                                (slide, index) => {

                                    if (
                                        index !== currentIndex
                                    ) {

                                        slide.style.pointerEvents =
                                            'none';

                                    }

                                }
                            );


                            isAnimating = false;

                        },
                        720
                    );

                }


                function nextSlide() {

                    const nextIndex =
                        (currentIndex + 1) %
                        slides.length;


                    showSlide(
                        nextIndex,
                        1
                    );

                }


                function previousSlide() {

                    const previousIndex =
                        (
                            currentIndex -
                            1 +
                            slides.length
                        ) %
                        slides.length;


                    showSlide(
                        previousIndex,
                        -1
                    );

                }


                function startTimer() {

                    window.clearInterval(
                        timer
                    );


                    timer =
                        window.setInterval(
                            function () {

                                if (
                                    !isHovering &&
                                    !isAnimating
                                ) {

                                    nextSlide();

                                }

                            },
                            duration
                        );

                }


                function stopTimer() {

                    window.clearInterval(
                        timer
                    );

                    timer = null;

                }


                nextButton?.addEventListener(
                    'click',
                    function (event) {

                        event.preventDefault();

                        event.stopPropagation();

                        nextSlide();

                        startTimer();

                    }
                );


                previousButton?.addEventListener(
                    'click',
                    function (event) {

                        event.preventDefault();

                        event.stopPropagation();

                        previousSlide();

                        startTimer();

                    }
                );


                dots.forEach(
                    function (dot, index) {

                        dot.addEventListener(
                            'click',
                            function (event) {

                                event.preventDefault();

                                event.stopPropagation();


                                const direction =
                                    index > currentIndex
                                        ? 1
                                        : -1;


                                showSlide(
                                    index,
                                    direction
                                );


                                startTimer();

                            }
                        );

                    }
                );


                carousel.addEventListener(
                    'mouseenter',
                    function () {

                        isHovering =
                            true;

                    }
                );


                carousel.addEventListener(
                    'mouseleave',
                    function () {

                        isHovering =
                            false;

                    }
                );


                /*
                 * Start automatic rotation.
                 */
                startTimer();


                /*
                 * Pause carousel when browser tab
                 * is not visible.
                 */
                document.addEventListener(
                    'visibilitychange',
                    function () {

                        if (
                            document.hidden
                        ) {

                            stopTimer();

                        } else {

                            startTimer();

                        }

                    }
                );

            });

        </script>

    @endif

</body>

</html>