<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>

                <p class="text-sm font-medium text-orange-600">
                    Community Project
                </p>

                <h1 class="mt-1 text-2xl font-black tracking-tight text-slate-950">
                    {{ $project->title }}
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    by {{ $project->owner?->name ?? 'Unknown creator' }}
                </p>

            </div>

            <a
                href="{{ route('home') }}"
                class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50"
            >
                ← Back to Explore
            </a>

        </div>

    </x-slot>


    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>


    <div class="py-8">

        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- =========================================================
                 MESSAGES
            ========================================================== --}}

            @if(session('success'))

                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-700">
                    {{ session('success') }}
                </div>

            @endif


            @if($errors->any())

                <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4">

                    <p class="font-bold text-red-800">
                        Please fix the following:
                    </p>

                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">

                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif


            @php

                $currentVersion = $project->versions
                    ->where('is_current', true)
                    ->first();

                $media = $currentVersion?->media ?? collect();

                $reviews = $currentVersion?->reviews ?? collect();

                $averageScore = $reviews->avg('overall_score');

                $averageScore = $averageScore
                    ? number_format($averageScore, 1)
                    : '—';

                $alreadyReviewed = false;

                if (Auth::check() && $currentVersion) {

                    $alreadyReviewed = $currentVersion->reviews
                        ->contains('reviewer_id', Auth::id());

                }

                $isOwner = Auth::check() &&
                    Auth::id() === $project->user_id;

            @endphp


            {{-- =========================================================
                 PROJECT GALLERY
            ========================================================== --}}

            @if($media->count())

                {{-- =====================================================
                     NORMAL PROJECT GALLERY
                ====================================================== --}}

                <section class="roast-card overflow-hidden">

                    <div class="bg-slate-100 p-3">

                        @if($media->count() === 1)

                            @php
                                $item = $media->first();
                            @endphp

                            <button
                                type="button"
                                class="project-image-button group relative block w-full overflow-hidden rounded-2xl border-2 border-transparent bg-white text-left transition hover:border-orange-300 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200"
                                data-image-index="0"
                            >

                                <div class="flex max-h-[620px] items-center justify-center overflow-hidden bg-slate-50">

                                    <img
                                        src="{{ asset('storage/' . $item->file_path) }}"
                                        alt="{{ $item->caption ?: $project->title }}"
                                        class="max-h-[620px] w-full object-contain transition duration-300 group-hover:scale-[1.01]"
                                    >

                                </div>


                                <div class="pointer-events-none absolute inset-0 flex items-center justify-center bg-slate-950/0 transition group-hover:bg-slate-950/20">

                                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-white text-slate-900 opacity-0 shadow-xl transition duration-200 group-hover:opacity-100">

                                        <svg
                                            class="h-5 w-5"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="1.8"
                                                d="M15 15l5 5m-8-8a5 5 0 110-10 5 5 0 010 10zm0-7v4m-2-2h4"
                                            />
                                        </svg>

                                    </div>

                                </div>


                                <span class="absolute left-3 top-3 rounded-lg bg-slate-900/80 px-2.5 py-1.5 text-xs font-black text-white backdrop-blur">
                                    View image
                                </span>

                            </button>


                        @elseif($media->count() === 2)

                            <div class="grid gap-3 md:grid-cols-2">

                                @foreach($media as $index => $item)

                                    <button
                                        type="button"
                                        class="project-image-button group relative overflow-hidden rounded-2xl border-2 border-transparent bg-white transition hover:border-orange-300 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200"
                                        data-image-index="{{ $index }}"
                                    >

                                        <div class="flex h-[360px] items-center justify-center overflow-hidden bg-slate-50">

                                            <img
                                                src="{{ asset('storage/' . $item->file_path) }}"
                                                alt="{{ $item->caption ?: $project->title }}"
                                                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                            >

                                        </div>


                                        <div class="pointer-events-none absolute inset-0 flex items-center justify-center bg-slate-950/0 transition group-hover:bg-slate-950/25">

                                            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-white text-slate-900 opacity-0 shadow-lg transition group-hover:opacity-100">

                                                <svg
                                                    class="h-5 w-5"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="1.8"
                                                        d="M15 15l5 5m-8-8a5 5 0 110-10 5 5 0 010 10zm0-7v4m-2-2h4"
                                                    />
                                                </svg>

                                            </div>

                                        </div>


                                        <span class="absolute left-3 top-3 rounded-lg bg-slate-900/80 px-2.5 py-1.5 text-xs font-black text-white">
                                            {{ $index + 1 }}
                                        </span>

                                    </button>

                                @endforeach

                            </div>


                        @else

                            <div class="grid gap-3 md:grid-cols-[1.7fr_1fr]">

                                @php
                                    $firstItem = $media->first();
                                @endphp


                                {{-- Main --}}
                                <button
                                    type="button"
                                    class="project-image-button group relative overflow-hidden rounded-2xl border-2 border-transparent bg-white transition hover:border-orange-300 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200"
                                    data-image-index="0"
                                >

                                    <div class="flex h-[420px] items-center justify-center overflow-hidden bg-slate-50">

                                        <img
                                            src="{{ asset('storage/' . $firstItem->file_path) }}"
                                            alt="{{ $firstItem->caption ?: $project->title }}"
                                            class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                        >

                                    </div>


                                    <div class="pointer-events-none absolute inset-0 flex items-center justify-center bg-slate-950/0 transition group-hover:bg-slate-950/25">

                                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-white text-slate-900 opacity-0 shadow-xl transition group-hover:opacity-100">

                                            <svg
                                                class="h-5 w-5"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.8"
                                                    d="M15 15l5 5m-8-8a5 5 0 110-10 5 5 0 010 10zm0-7v4m-2-2h4"
                                                />
                                            </svg>

                                        </div>

                                    </div>


                                    <span class="absolute left-3 top-3 rounded-lg bg-slate-900/80 px-2.5 py-1.5 text-xs font-black text-white">
                                        1
                                    </span>

                                </button>


                                {{-- Other images --}}
                                <div class="grid gap-3">

                                    @foreach($media->skip(1)->take(3) as $index => $item)

                                        @php
                                            $realIndex = $index + 1;
                                        @endphp

                                        <button
                                            type="button"
                                            class="project-image-button group relative overflow-hidden rounded-2xl border-2 border-transparent bg-white transition hover:border-orange-300 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200"
                                            data-image-index="{{ $realIndex }}"
                                        >

                                            <div class="h-[132px] overflow-hidden bg-slate-50">

                                                <img
                                                    src="{{ asset('storage/' . $item->file_path) }}"
                                                    alt="{{ $item->caption ?: $project->title }}"
                                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                                >

                                            </div>


                                            @if($loop->last && $media->count() > 4)

                                                <div class="absolute inset-0 flex items-center justify-center bg-slate-950/55">

                                                    <span class="rounded-xl bg-white px-4 py-2 text-sm font-black text-slate-900">
                                                        +{{ $media->count() - 4 }} more
                                                    </span>

                                                </div>

                                            @endif


                                            <span class="absolute left-3 top-3 rounded-lg bg-slate-900/80 px-2.5 py-1.5 text-xs font-black text-white">
                                                {{ $realIndex + 1 }}
                                            </span>

                                        </button>

                                    @endforeach

                                </div>

                            </div>

                        @endif

                    </div>

                </section>


                {{-- =====================================================
                     PHOTO VIEWER
                     IMPORTANT:
                     This is OUTSIDE the gallery card.
                ====================================================== --}}

                <div
                    id="project-image-viewer"
                    aria-hidden="true"
                    style="
                        position: fixed;
                        inset: 0;
                        z-index: 2147483647;
                        display: none;
                        background: rgba(0,0,0,.96);
                    "
                >

                    {{-- =================================================
                         TOP RIGHT TOOLBAR
                    ================================================== --}}

                    <div
                        style="
                            position: absolute;
                            top: 20px;
                            right: 20px;
                            z-index: 2147483647;
                            display: flex;
                            align-items: center;
                            gap: 6px;
                            padding: 6px;
                            border-radius: 16px;
                            background: #050505;
                            box-shadow: 0 20px 50px rgba(0,0,0,.55);
                        "
                    >

                        {{-- Zoom out --}}
                        <button
                            type="button"
                            id="viewer-zoom-out"
                            style="
                                width: 42px;
                                height: 42px;
                                border: 0;
                                border-radius: 10px;
                                background: transparent;
                                color: #fff;
                                cursor: pointer;
                                font-size: 22px;
                                font-weight: 700;
                            "
                            aria-label="Zoom out"
                            title="Zoom out"
                        >
                            −
                        </button>


                        {{-- Zoom percent --}}
                        <button
                            type="button"
                            id="viewer-zoom-reset"
                            style="
                                min-width: 64px;
                                height: 42px;
                                padding: 0 10px;
                                border: 0;
                                border-radius: 10px;
                                background: transparent;
                                color: #fff;
                                cursor: pointer;
                                font-size: 13px;
                                font-weight: 800;
                            "
                            aria-label="Reset zoom"
                            title="Reset zoom"
                        >
                            100%
                        </button>


                        {{-- Zoom in --}}
                        <button
                            type="button"
                            id="viewer-zoom-in"
                            style="
                                width: 42px;
                                height: 42px;
                                border: 0;
                                border-radius: 10px;
                                background: transparent;
                                color: #fff;
                                cursor: pointer;
                                font-size: 22px;
                                font-weight: 700;
                            "
                            aria-label="Zoom in"
                            title="Zoom in"
                        >
                            +
                        </button>


                        {{-- Divider --}}
                        <div
                            style="
                                width: 1px;
                                height: 26px;
                                background: rgba(255,255,255,.18);
                                margin: 0 3px;
                            "
                        ></div>


                        {{-- Save --}}
                        <a
                            id="viewer-save"
                            href="#"
                            target="_blank"
                            rel="noopener noreferrer"
                            style="
                                height: 42px;
                                display: flex;
                                align-items: center;
                                gap: 8px;
                                padding: 0 12px;
                                border-radius: 10px;
                                background: transparent;
                                color: #fff;
                                text-decoration: none;
                                font-size: 13px;
                                font-weight: 800;
                                cursor: pointer;
                            "
                            title="Save image"
                        >

                            <svg
                                style="width:17px;height:17px;"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M12 3v12m0 0l-4-4m4 4l4-4M5 20h14"
                                />
                            </svg>

                            Save

                        </a>


                        {{-- Divider --}}
                        <div
                            style="
                                width: 1px;
                                height: 26px;
                                background: rgba(255,255,255,.18);
                                margin: 0 3px;
                            "
                        ></div>


                        {{-- CLOSE --}}
                        <button
                            type="button"
                            id="viewer-close"
                            style="
                                width: 42px;
                                height: 42px;
                                border: 0;
                                border-radius: 10px;
                                background: #fff;
                                color: #000;
                                cursor: pointer;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                            "
                            aria-label="Close"
                            title="Close"
                        >

                            <svg
                                style="width:20px;height:20px;"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2.5"
                                    d="M6 6l12 12M18 6L6 18"
                                />
                            </svg>

                        </button>

                    </div>


                    {{-- =================================================
                         IMAGE COUNTER
                    ================================================== --}}

                    <div
                        id="viewer-counter"
                        style="
                            position:absolute;
                            top:22px;
                            left:22px;
                            z-index:2147483647;
                            padding:9px 13px;
                            border-radius:10px;
                            background:rgba(255,255,255,.10);
                            color:#fff;
                            font-size:13px;
                            font-weight:800;
                            backdrop-filter:blur(12px);
                        "
                    >
                        1 / {{ $media->count() }}
                    </div>


                    {{-- =================================================
                         MAIN IMAGE STAGE
                    ================================================== --}}

                    <div
                        id="viewer-stage"
                        style="
                            position:absolute;
                            inset:0;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            padding:95px 90px 135px;
                            overflow:hidden;
                        "
                    >

                        {{-- Previous --}}
                        <button
                            type="button"
                            id="viewer-prev"
                            style="
                                position:absolute;
                                left:24px;
                                top:50%;
                                transform:translateY(-50%);
                                z-index:2147483646;
                                width:52px;
                                height:52px;
                                border:0;
                                border-radius:50%;
                                background:#fff;
                                color:#111;
                                cursor:pointer;
                                display:flex;
                                align-items:center;
                                justify-content:center;
                                box-shadow:0 15px 40px rgba(0,0,0,.4);
                            "
                            aria-label="Previous image"
                            title="Previous image"
                        >

                            <svg
                                style="width:25px;height:25px;"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2.5"
                                    d="M15 19l-7-7 7-7"
                                />
                            </svg>

                        </button>


                        {{-- Main image --}}
                        <img
                            id="viewer-image"
                            src=""
                            alt="{{ $project->title }}"
                            draggable="false"
                            style="
                                display:block;
                                max-width:100%;
                                max-height:100%;
                                width:auto;
                                height:auto;
                                object-fit:contain;
                                object-position:center;
                                user-select:none;
                                -webkit-user-drag:none;
                                transition:transform .18s ease;
                                transform:scale(1);
                            "
                        >


                        {{-- Next --}}
                        <button
                            type="button"
                            id="viewer-next"
                            style="
                                position:absolute;
                                right:24px;
                                top:50%;
                                transform:translateY(-50%);
                                z-index:2147483646;
                                width:52px;
                                height:52px;
                                border:0;
                                border-radius:50%;
                                background:#fff;
                                color:#111;
                                cursor:pointer;
                                display:flex;
                                align-items:center;
                                justify-content:center;
                                box-shadow:0 15px 40px rgba(0,0,0,.4);
                            "
                            aria-label="Next image"
                            title="Next image"
                        >

                            <svg
                                style="width:25px;height:25px;"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2.5"
                                    d="M9 5l7 7-7 7"
                                />
                            </svg>

                        </button>

                    </div>


                    {{-- =================================================
                         BOTTOM THUMBNAILS
                    ================================================== --}}

                    @if($media->count() > 1)

                        <div
                            style="
                                position:absolute;
                                left:50%;
                                bottom:18px;
                                transform:translateX(-50%);
                                z-index:2147483647;
                                max-width:80vw;
                                padding:7px;
                                display:flex;
                                gap:7px;
                                overflow-x:auto;
                                border-radius:16px;
                                background:rgba(5,5,5,.92);
                                box-shadow:0 20px 50px rgba(0,0,0,.5);
                            "
                        >

                            @foreach($media as $index => $item)

                                <button
                                    type="button"
                                    class="viewer-thumbnail"
                                    data-thumbnail-index="{{ $index }}"
                                    style="
                                        position:relative;
                                        flex:0 0 auto;
                                        width:74px;
                                        height:52px;
                                        padding:0;
                                        overflow:hidden;
                                        border:2px solid transparent;
                                        border-radius:10px;
                                        background:#111;
                                        opacity:.55;
                                        cursor:pointer;
                                    "
                                >

                                    <img
                                        src="{{ asset('storage/' . $item->file_path) }}"
                                        alt=""
                                        style="
                                            width:100%;
                                            height:100%;
                                            object-fit:cover;
                                            display:block;
                                        "
                                    >

                                </button>

                            @endforeach

                        </div>

                    @endif


                </div>

            @endif
            
            {{-- =========================================================
                 PROJECT DETAILS
            ========================================================== --}}

            <section class="roast-card overflow-hidden">

                <div class="p-6 sm:p-8">

                    <div class="flex flex-col justify-between gap-6 lg:flex-row">

                        <div class="min-w-0 flex-1">

                            <div class="flex flex-wrap items-center gap-2">

                                @if($project->category)

                                    <span class="rounded-lg bg-orange-50 px-3 py-1.5 text-xs font-bold text-orange-700">
                                        {{ $project->category->name }}
                                    </span>

                                @endif

                                <span class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                    Published
                                </span>

                                @if($currentVersion)

                                    <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600">
                                        Version {{ $currentVersion->version_number }}
                                    </span>

                                @endif

                            </div>


                            <h2 class="mt-4 text-2xl font-black text-slate-900">
                                {{ $project->title }}
                            </h2>


                            <p class="mt-4 text-sm leading-7 text-slate-600">
                                {{ $project->description }}
                            </p>


                            @if($project->tags->count())

                                <div class="mt-5 flex flex-wrap gap-2">

                                    @foreach($project->tags as $tag)

                                        <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                                            #{{ $tag->name }}
                                        </span>

                                    @endforeach

                                </div>

                            @endif

                        </div>


                        <div class="grid shrink-0 grid-cols-2 gap-3 sm:grid-cols-3 lg:w-[340px]">

                            <div class="rounded-2xl bg-orange-50 p-4">

                                <p class="text-xs font-bold uppercase tracking-wide text-orange-600">
                                    Score
                                </p>

                                <p class="mt-2 text-2xl font-black text-orange-900">
                                    {{ $averageScore }}
                                </p>

                            </div>


                            <div class="rounded-2xl bg-slate-50 p-4">

                                <p class="text-xs font-bold uppercase tracking-wide text-slate-400">
                                    Reviews
                                </p>

                                <p class="mt-2 text-2xl font-black text-slate-900">
                                    {{ $reviews->count() }}
                                </p>

                            </div>


                            <div class="rounded-2xl bg-slate-50 p-4">

                                <p class="text-xs font-bold uppercase tracking-wide text-slate-400">
                                    Version
                                </p>

                                <p class="mt-2 text-2xl font-black text-slate-900">
                                    {{ $currentVersion?->version_number ?? '—' }}
                                </p>

                            </div>

                        </div>

                    </div>


                    @if($currentVersion?->live_url || $currentVersion?->repository_url)

                        <div class="mt-6 flex flex-wrap gap-3 border-t border-slate-100 pt-6">

                            @if($currentVersion->live_url)

                                <a
                                    href="{{ $currentVersion->live_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                                >
                                    View Live Project ↗
                                </a>

                            @endif


                            @if($currentVersion->repository_url)

                                <a
                                    href="{{ $currentVersion->repository_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50"
                                >
                                    Repository ↗
                                </a>

                            @endif

                        </div>

                    @endif

                </div>

            </section>


            {{-- =========================================================
                 FEEDBACK REQUEST
            ========================================================== --}}

            @if($project->feedback_request || $currentVersion?->feedback_request)

                <section class="roast-card p-6 sm:p-8">

                    <div class="flex gap-4">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                            🔥
                        </div>

                        <div>

                            <p class="text-xs font-bold uppercase tracking-wide text-orange-600">
                                Creator wants your feedback
                            </p>

                            <p class="mt-2 text-sm leading-7 text-slate-700">
                                {{ $currentVersion?->feedback_request ?: $project->feedback_request }}
                            </p>

                        </div>

                    </div>

                </section>

            @endif


            {{-- =========================================================
                 COMMUNITY REVIEWS
            ========================================================== --}}

            <section class="grid gap-6 lg:grid-cols-[1fr_360px]">

                {{-- =====================================================
                     REVIEWS
                ====================================================== --}}

                <div class="roast-card overflow-hidden">

                    <div class="border-b border-slate-100 px-6 py-5">

                        <h2 class="font-black text-slate-900">
                            Community Roasts
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Honest feedback from the Roastora community.
                        </p>

                    </div>


                    <div class="divide-y divide-slate-100">

                        @forelse($reviews as $review)

                            <article class="p-6">

                                {{-- Review header --}}
                                <div class="flex items-start justify-between gap-4">

                                    <div class="flex min-w-0 items-center gap-3">

                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-orange-100 font-black text-orange-700">
                                            {{ strtoupper(substr($review->reviewer?->name ?? 'R', 0, 1)) }}
                                        </div>

                                        <div class="min-w-0">

                                            <p class="truncate font-bold text-slate-900">
                                                {{ $review->reviewer?->name ?? 'Reviewer' }}
                                            </p>

                                            <p class="text-xs text-slate-400">
                                                {{ $review->created_at?->diffForHumans() }}
                                            </p>

                                        </div>

                                    </div>


                                    <div class="shrink-0 text-right">

                                        <span class="inline-flex rounded-xl bg-orange-50 px-3 py-2 text-sm font-black text-orange-700">
                                            {{ number_format($review->overall_score, 1) }}/10
                                        </span>

                                        <div class="mt-2 text-xs tracking-wide text-amber-500">

                                            @for($i = 1; $i <= 5; $i++)

                                                {{ $i <= round($review->overall_score / 2) ? '★' : '☆' }}

                                            @endfor

                                        </div>

                                    </div>

                                </div>


                                {{-- Badges --}}
                                @if($review->badges->count())

                                    <div class="mt-4 flex flex-wrap gap-2">

                                        @foreach($review->badges as $badge)

                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">

                                                {{ $badge->icon ?: '🏅' }}

                                                {{ $badge->name }}

                                            </span>

                                        @endforeach

                                    </div>

                                @endif


                                {{-- Review --}}
                                @if($review->comment)

                                    <div class="mt-4 rounded-2xl bg-slate-50 p-4">

                                        <p class="text-sm leading-7 text-slate-700">
                                            {{ $review->comment }}
                                        </p>

                                    </div>

                                @endif


                                {{-- Category scores --}}
                                @if($review->scores->count())

                                    <div class="mt-5 space-y-4">

                                        @foreach($review->scores as $score)

                                            <div>

                                                <div class="flex items-center justify-between gap-4">

                                                    <p class="text-sm font-bold text-slate-700">
                                                        {{ $score->category?->name ?? 'Category' }}
                                                    </p>

                                                    <span class="text-sm font-black text-slate-900">
                                                        {{ $score->score }}/10
                                                    </span>

                                                </div>


                                                <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">

                                                    <div
                                                        class="h-full rounded-full bg-orange-500"
                                                        style="width: {{ $score->score * 10 }}%"
                                                    ></div>

                                                </div>

                                            </div>

                                        @endforeach

                                    </div>

                                @endif


                                {{-- Reply --}}
                                @auth

                                    @if(Auth::id() !== $review->reviewer_id)

                                        <button
                                            type="button"
                                            onclick="toggleReviewReply({{ $review->id }})"
                                            class="mt-4 inline-flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-bold text-orange-600 transition hover:bg-orange-50"
                                        >
                                            Reply
                                        </button>


                                        <form
                                            id="review-reply-{{ $review->id }}"
                                            method="POST"
                                            action="{{ route('reviewer.reviews.comments.store', $review) }}"
                                            class="mt-3 hidden rounded-2xl border border-slate-200 bg-white p-4"
                                        >

                                            @csrf

                                            <textarea
                                                name="body"
                                                rows="3"
                                                required
                                                placeholder="Write a reply..."
                                                class="w-full rounded-xl border-slate-200 text-sm leading-6 focus:border-orange-500 focus:ring-orange-500"
                                            ></textarea>

                                            <div class="mt-3 flex justify-end gap-2">

                                                <button
                                                    type="button"
                                                    onclick="toggleReviewReply({{ $review->id }})"
                                                    class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50"
                                                >
                                                    Cancel
                                                </button>

                                                <button
                                                    type="submit"
                                                    class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white hover:bg-slate-800"
                                                >
                                                    Reply
                                                </button>

                                            </div>

                                        </form>

                                    @endif

                                @endauth


                                {{-- Comments --}}
                                <div class="mt-6 border-t border-slate-100 pt-5">

                                    <div class="flex items-center justify-between">

                                        <p class="text-sm font-bold text-slate-800">
                                            Comments
                                        </p>

                                        <span class="text-xs text-slate-400">
                                            {{ $review->comments->count() }}
                                            {{ \Illuminate\Support\Str::plural('comment', $review->comments->count()) }}
                                        </span>

                                    </div>


                                    <div class="mt-4 space-y-4">

                                        @forelse($review->comments as $comment)

                                            <div class="rounded-2xl border border-slate-100 bg-white p-4">

                                                <div class="flex gap-3">

                                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-sm font-black text-orange-700">
                                                        {{ strtoupper(substr($comment->user?->name ?? 'U', 0, 1)) }}
                                                    </div>


                                                    <div class="min-w-0 flex-1">

                                                        <div class="flex items-start justify-between gap-3">

                                                            <div>

                                                                <p class="text-sm font-bold text-slate-900">
                                                                    {{ $comment->user?->name ?? 'User' }}
                                                                </p>

                                                                <p class="text-xs text-slate-400">
                                                                    {{ $comment->created_at?->diffForHumans() }}
                                                                </p>

                                                            </div>


                                                            @if(
                                                                Auth::id() === $comment->user_id ||
                                                                Auth::user()?->role === 'admin'
                                                            )

                                                                <form
                                                                    method="POST"
                                                                    action="{{ route('reviewer.review-comments.destroy', $comment) }}"
                                                                    onsubmit="return confirm('Delete this comment?')"
                                                                >

                                                                    @csrf
                                                                    @method('DELETE')

                                                                    <button
                                                                        type="submit"
                                                                        class="text-xs font-bold text-red-400 hover:text-red-600"
                                                                    >
                                                                        Delete
                                                                    </button>

                                                                </form>

                                                            @endif

                                                        </div>


                                                        <p class="mt-3 text-sm leading-6 text-slate-600">
                                                            {{ $comment->body }}
                                                        </p>


                                                        @auth

                                                            <button
                                                                type="button"
                                                                onclick="toggleCommentReply({{ $comment->id }})"
                                                                class="mt-3 text-xs font-bold text-orange-600 hover:text-orange-700"
                                                            >
                                                                Reply
                                                            </button>


                                                            <form
                                                                id="comment-reply-{{ $comment->id }}"
                                                                method="POST"
                                                                action="{{ route('reviewer.reviews.comments.store', $review) }}"
                                                                class="mt-3 hidden"
                                                            >

                                                                @csrf

                                                                <input
                                                                    type="hidden"
                                                                    name="parent_id"
                                                                    value="{{ $comment->id }}"
                                                                >

                                                                <textarea
                                                                    name="body"
                                                                    rows="2"
                                                                    required
                                                                    placeholder="Write a reply..."
                                                                    class="w-full rounded-xl border-slate-200 text-sm focus:border-orange-500 focus:ring-orange-500"
                                                                ></textarea>

                                                                <div class="mt-2 flex justify-end">

                                                                    <button
                                                                        type="submit"
                                                                        class="rounded-xl bg-orange-500 px-4 py-2 text-xs font-bold text-white hover:bg-orange-600"
                                                                    >
                                                                        Reply
                                                                    </button>

                                                                </div>

                                                            </form>

                                                        @endauth


                                                        @if($comment->replies->count())

                                                            <div class="mt-4 space-y-3 border-l-2 border-slate-100 pl-4">

                                                                @foreach($comment->replies as $reply)

                                                                    <div class="flex gap-3">

                                                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-xs font-black text-slate-600">
                                                                            {{ strtoupper(substr($reply->user?->name ?? 'U', 0, 1)) }}
                                                                        </div>


                                                                        <div class="min-w-0 flex-1 rounded-xl bg-slate-50 p-3">

                                                                            <div class="flex items-start justify-between gap-3">

                                                                                <div>

                                                                                    <p class="text-xs font-bold text-slate-900">
                                                                                        {{ $reply->user?->name ?? 'User' }}
                                                                                    </p>

                                                                                    <p class="text-[11px] text-slate-400">
                                                                                        {{ $reply->created_at?->diffForHumans() }}
                                                                                    </p>

                                                                                </div>


                                                                                @if(
                                                                                    Auth::id() === $reply->user_id ||
                                                                                    Auth::user()?->role === 'admin'
                                                                                )

                                                                                    <form
                                                                                        method="POST"
                                                                                        action="{{ route('reviewer.review-comments.destroy', $reply) }}"
                                                                                        onsubmit="return confirm('Delete this reply?')"
                                                                                    >

                                                                                        @csrf
                                                                                        @method('DELETE')

                                                                                        <button
                                                                                            type="submit"
                                                                                            class="text-[11px] font-bold text-red-400 hover:text-red-600"
                                                                                        >
                                                                                            Delete
                                                                                        </button>

                                                                                    </form>

                                                                                @endif

                                                                            </div>


                                                                            <p class="mt-2 text-xs leading-5 text-slate-600">
                                                                                {{ $reply->body }}
                                                                            </p>

                                                                        </div>

                                                                    </div>

                                                                @endforeach

                                                            </div>

                                                        @endif

                                                    </div>

                                                </div>

                                            </div>

                                        @empty

                                            <div class="rounded-2xl bg-slate-50 px-4 py-5 text-center">

                                                <p class="text-xs font-semibold text-slate-500">
                                                    No comments yet.
                                                </p>

                                                <p class="mt-1 text-xs text-slate-400">
                                                    Be the first to join the discussion.
                                                </p>

                                            </div>

                                        @endforelse

                                    </div>


                                    @auth

                                        <form
                                            method="POST"
                                            action="{{ route('reviewer.reviews.comments.store', $review) }}"
                                            class="mt-5 rounded-2xl bg-slate-50 p-4"
                                        >

                                            @csrf

                                            <textarea
                                                name="body"
                                                rows="3"
                                                required
                                                placeholder="Write a comment..."
                                                class="w-full rounded-xl border-slate-200 bg-white text-sm leading-6 focus:border-orange-500 focus:ring-orange-500"
                                            ></textarea>

                                            <div class="mt-3 flex justify-end">

                                                <button
                                                    type="submit"
                                                    class="rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-bold text-white hover:bg-slate-800"
                                                >
                                                    Comment
                                                </button>

                                            </div>

                                        </form>

                                    @endauth

                                </div>


                                {{-- Helpful / Report --}}
                                <div class="mt-5 flex flex-wrap items-center gap-2">

                                    <form
                                        method="POST"
                                        action="{{ route('reviews.helpful.store', $review) }}"
                                    >

                                        @csrf

                                        <button
                                            type="submit"
                                            class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-600 transition hover:bg-slate-50"
                                        >
                                            👍 Helpful
                                        </button>

                                    </form>


                                    <form
                                        method="POST"
                                        action="{{ route('reports.store', [
                                            'type' => 'review',
                                            'id' => $review->id,
                                        ]) }}"
                                    >

                                        @csrf

                                        <input
                                            type="hidden"
                                            name="reason"
                                            value="inappropriate_content"
                                        >

                                        <button
                                            type="submit"
                                            class="rounded-lg px-3 py-2 text-xs font-bold text-slate-400 transition hover:bg-red-50 hover:text-red-600"
                                        >
                                            Report
                                        </button>

                                    </form>

                                </div>

                            </article>


                        @empty

                            <div class="p-10 text-center">

                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-50 text-xl">
                                    🔥
                                </div>

                                <h3 class="mt-4 font-black text-slate-900">
                                    Be the first to roast this project
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    Give the creator an honest rating and useful feedback.
                                </p>

                            </div>

                        @endforelse

                    </div>

                </div>


                {{-- =====================================================
                     REVIEW FORM
                ====================================================== --}}

                <aside>

                    <div class="roast-card overflow-hidden">

                        <div class="border-b border-slate-100 px-6 py-5">

                            <div class="flex items-start justify-between gap-4">

                                <div>

                                    <h2 class="font-black text-slate-900">
                                        Rate & Roast
                                    </h2>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Be the first to give this project a score and honest feedback.
                                    </p>

                                </div>

                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-orange-50 text-lg">
                                    🔥
                                </div>

                            </div>

                        </div>


                        @if(!Auth::check())

                            <div class="p-6 text-center">

                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100">
                                    👋
                                </div>

                                <p class="mt-4 font-bold text-slate-900">
                                    Join the Roastora community
                                </p>

                                <p class="mt-1 text-sm leading-6 text-slate-500">
                                    Sign in to rate this project and leave feedback.
                                </p>

                            </div>


                        @elseif($isOwner)

                            <div class="p-6 text-center">

                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100">
                                    👋
                                </div>

                                <p class="mt-4 font-bold text-slate-900">
                                    This is your project
                                </p>

                                <p class="mt-1 text-sm leading-6 text-slate-500">
                                    You cannot rate or review your own project.
                                </p>

                            </div>


                        @elseif($alreadyReviewed)

                            <div class="p-6 text-center">

                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">
                                    ✓
                                </div>

                                <p class="mt-4 font-bold text-slate-900">
                                    You already reviewed this version
                                </p>

                                <p class="mt-2 text-sm leading-6 text-slate-500">
                                    You can still join the comments and reply to other users.
                                </p>

                            </div>


                        @else

                            <form
                                method="POST"
                                action="{{ route('reviewer.reviews.store', $currentVersion) }}"
                                class="p-6"
                            >

                                @csrf


                                {{-- Rating --}}
                                <div>

                                    <div class="flex items-center justify-between gap-3">

                                        <div>

                                            <label class="text-sm font-black text-slate-900">
                                                Your Rating
                                            </label>

                                            <p class="mt-1 text-xs text-slate-400">
                                                Choose a score from 1 to 10.
                                            </p>

                                        </div>

                                        <span
                                            id="rating-label"
                                            class="rounded-lg bg-orange-50 px-2.5 py-1.5 text-xs font-black text-orange-700"
                                        >
                                            Not rated
                                        </span>

                                    </div>


                                    <div
                                        id="rating-stars"
                                        class="mt-5 flex w-full items-center justify-between gap-1"
                                    >

                                        @for($score = 1; $score <= 10; $score++)

                                            <button
                                                type="button"
                                                data-score="{{ $score }}"
                                                aria-label="Rate {{ $score }} out of 10"
                                                class="rating-star flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-white text-xs font-black text-slate-600 transition-all duration-150 hover:border-orange-400 hover:bg-orange-50 hover:text-orange-600 sm:h-10 sm:w-10"
                                            >
                                                {{ $score }}
                                            </button>

                                        @endfor

                                    </div>


                                    <input
                                        type="hidden"
                                        id="overall_score"
                                        name="overall_score"
                                        value="{{ old('overall_score') }}"
                                        required
                                    >

                                </div>


                                {{-- Guide --}}
                                <div class="mt-4 rounded-xl bg-slate-50 px-4 py-3">

                                    <div class="flex items-center justify-between text-xs">

                                        <span class="font-semibold text-red-500">
                                            1 — Needs work
                                        </span>

                                        <span class="font-semibold text-amber-500">
                                            5 — Average
                                        </span>

                                        <span class="font-semibold text-emerald-600">
                                            10 — Excellent
                                        </span>

                                    </div>

                                </div>


                                {{-- Badges --}}
                                @if($badges->count())

                                    <div class="mt-7">

                                        <p class="text-sm font-black text-slate-900">
                                            Add a badge
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            Pick a badge that fits your review.
                                        </p>


                                        <div class="mt-4 flex flex-wrap gap-2">

                                            @foreach($badges as $badge)

                                                <label class="cursor-pointer">

                                                    <input
                                                        type="checkbox"
                                                        name="badge_ids[]"
                                                        value="{{ $badge->id }}"
                                                        class="peer sr-only"
                                                    >

                                                    <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-600 transition hover:border-orange-300 hover:bg-orange-50 peer-checked:border-orange-500 peer-checked:bg-orange-50 peer-checked:text-orange-700">

                                                        <span>
                                                            {{ $badge->icon ?: '🏅' }}
                                                        </span>

                                                        {{ $badge->name }}

                                                    </span>

                                                </label>

                                            @endforeach

                                        </div>

                                    </div>

                                @endif


                                {{-- Review comment --}}
                                <div class="mt-7">

                                    <div class="flex items-center justify-between">

                                        <label
                                            for="comment"
                                            class="text-sm font-black text-slate-900"
                                        >
                                            Write your review
                                        </label>

                                        <span class="text-xs text-slate-400">
                                            Optional
                                        </span>

                                    </div>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Tell the creator what works and what could be improved.
                                    </p>


                                    <textarea
                                        id="comment"
                                        name="comment"
                                        rows="5"
                                        maxlength="5000"
                                        placeholder="What do you like about this project? What would you improve?"
                                        class="mt-3 w-full resize-none rounded-xl border-slate-200 bg-white text-sm leading-6 placeholder:text-slate-400 focus:border-orange-500 focus:ring-orange-500"
                                    >{{ old('comment') }}</textarea>

                                </div>


                                <input
                                    type="hidden"
                                    name="status"
                                    value="published"
                                >


                                <button
                                    type="submit"
                                    class="roast-button mt-6 w-full justify-center"
                                >
                                    Submit Review 🔥
                                </button>


                                <p class="mt-3 text-center text-[11px] leading-5 text-slate-400">
                                    You can only rate this project once per version,
                                    but you can continue commenting in the discussion afterwards.
                                </p>

                            </form>

                        @endif

                    </div>

                </aside>

            </section>

        </div>

    </div>


    {{-- =========================================================
         PHOTO VIEWER JAVASCRIPT
    ========================================================== --}}

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const viewer =
                document.getElementById('project-image-viewer');

            const viewerImage =
                document.getElementById('viewer-image');

            const viewerClose =
                document.getElementById('viewer-close');

            const viewerPrev =
                document.getElementById('viewer-prev');

            const viewerNext =
                document.getElementById('viewer-next');

            const viewerZoomOut =
                document.getElementById('viewer-zoom-out');

            const viewerZoomIn =
                document.getElementById('viewer-zoom-in');

            const viewerZoomReset =
                document.getElementById('viewer-zoom-reset');

            const viewerSave =
                document.getElementById('viewer-save');

            const viewerCounter =
                document.getElementById('viewer-counter');

            const galleryButtons =
                document.querySelectorAll('.project-image-button');

            const thumbnails =
                document.querySelectorAll('.viewer-thumbnail');


            if (
                !viewer ||
                !viewerImage
            ) {
                return;
            }


            const images = [

                @foreach($media as $item)

                    {
                        src: @json(asset('storage/' . $item->file_path)),
                        name: @json($item->file_name ?: $project->title),
                    },

                @endforeach

            ];


            let currentIndex = 0;

            let zoom = 1;


            function updateViewer() {

                const image =
                    images[currentIndex];

                if (!image) {
                    return;
                }


                viewerImage.src =
                    image.src;

                viewerImage.alt =
                    image.name;


                viewerImage.style.transform =
                    `scale(${zoom})`;


                viewerCounter.textContent =
                    `${currentIndex + 1} / ${images.length}`;


                viewerSave.href =
                    image.src;


                viewerSave.setAttribute(
                    'download',
                    image.name || 'project-image'
                );


                thumbnails.forEach(
                    (thumbnail, index) => {

                        if (index === currentIndex) {

                            thumbnail.style.border =
                                '2px solid #f97316';

                            thumbnail.style.opacity =
                                '1';

                            thumbnail.style.boxShadow =
                                '0 0 0 2px rgba(249,115,22,.35)';

                        } else {

                            thumbnail.style.border =
                                '2px solid transparent';

                            thumbnail.style.opacity =
                                '.55';

                            thumbnail.style.boxShadow =
                                'none';

                        }

                    }
                );

            }


            function openViewer(index) {

                if (!images.length) {
                    return;
                }


                currentIndex =
                    Math.max(
                        0,
                        Math.min(
                            index,
                            images.length - 1
                        )
                    );


                zoom = 1;


                updateViewer();


                viewer.style.display =
                    'block';

                viewer.setAttribute(
                    'aria-hidden',
                    'false'
                );


                document.body.style.overflow =
                    'hidden';

            }


            function closeViewer() {

                viewer.style.display =
                    'none';

                viewer.setAttribute(
                    'aria-hidden',
                    'true'
                );


                viewerImage.src =
                    '';


                document.body.style.overflow =
                    '';

            }


            function nextImage() {

                if (images.length <= 1) {
                    return;
                }


                currentIndex =
                    (currentIndex + 1) %
                    images.length;


                zoom = 1;


                updateViewer();

            }


            function previousImage() {

                if (images.length <= 1) {
                    return;
                }


                currentIndex =
                    (
                        currentIndex -
                        1 +
                        images.length
                    ) %
                    images.length;


                zoom = 1;


                updateViewer();

            }


            function zoomIn() {

                zoom =
                    Math.min(
                        zoom + 0.25,
                        2
                    );


                updateViewer();

            }


            function zoomOut() {

                zoom =
                    Math.max(
                        zoom - 0.25,
                        1
                    );


                updateViewer();

            }


            function resetZoom() {

                zoom = 1;

                updateViewer();

            }


            {{-- Open gallery images --}}
            galleryButtons.forEach(
                (button) => {

                    button.addEventListener(
                        'click',
                        function () {

                            const index =
                                Number(
                                    this.dataset.imageIndex
                                );

                            openViewer(index);

                        }
                    );

                }
            );


            {{-- Close --}}
            viewerClose?.addEventListener(
                'click',
                function (event) {

                    event.preventDefault();

                    event.stopPropagation();

                    closeViewer();

                }
            );


            {{-- Previous --}}
            viewerPrev?.addEventListener(
                'click',
                function (event) {

                    event.preventDefault();

                    event.stopPropagation();

                    previousImage();

                }
            );


            {{-- Next --}}
            viewerNext?.addEventListener(
                'click',
                function (event) {

                    event.preventDefault();

                    event.stopPropagation();

                    nextImage();

                }
            );


            {{-- Zoom out --}}
            viewerZoomOut?.addEventListener(
                'click',
                function (event) {

                    event.preventDefault();

                    event.stopPropagation();

                    zoomOut();

                }
            );


            {{-- Zoom in --}}
            viewerZoomIn?.addEventListener(
                'click',
                function (event) {

                    event.preventDefault();

                    event.stopPropagation();

                    zoomIn();

                }
            );


            {{-- Zoom reset --}}
            viewerZoomReset?.addEventListener(
                'click',
                function (event) {

                    event.preventDefault();

                    event.stopPropagation();

                    resetZoom();

                }
            );


            {{-- Save --}}
            viewerSave?.addEventListener(
                'click',
                function (event) {

                    event.stopPropagation();

                }
            );


            {{-- Thumbnails --}}
            thumbnails.forEach(
                (thumbnail) => {

                    thumbnail.addEventListener(
                        'click',
                        function (event) {

                            event.preventDefault();

                            event.stopPropagation();


                            const index =
                                Number(
                                    this.dataset.thumbnailIndex
                                );


                            currentIndex =
                                index;


                            zoom = 1;


                            updateViewer();

                        }
                    );

                }
            );


            {{-- Click dark area to close --}}
            viewer.addEventListener(
                'click',
                function (event) {

                    if (
                        event.target === viewer ||
                        event.target.id ===
                        'viewer-stage'
                    ) {

                        closeViewer();

                    }

                }
            );


            {{-- Escape / keyboard --}}
            document.addEventListener(
                'keydown',
                function (event) {

                    if (
                        viewer.style.display !==
                        'block'
                    ) {
                        return;
                    }


                    if (
                        event.key ===
                        'Escape'
                    ) {

                        closeViewer();

                    }


                    if (
                        event.key ===
                        'ArrowLeft'
                    ) {

                        previousImage();

                    }


                    if (
                        event.key ===
                        'ArrowRight'
                    ) {

                        nextImage();

                    }

                }
            );


            {{-- Prevent image dragging --}}
            viewerImage.addEventListener(
                'dragstart',
                function (event) {

                    event.preventDefault();

                }
            );

        });


        {{-- =========================================================
             REPLY UI
        ========================================================== --}}


        function toggleReviewReply(reviewId) {

            const form =
                document.getElementById(
                    `review-reply-${reviewId}`
                );


            if (!form) {
                return;
            }


            form.classList.toggle(
                'hidden'
            );


            if (
                !form.classList.contains(
                    'hidden'
                )
            ) {

                form.querySelector(
                    'textarea'
                )?.focus();

            }

        }


        function toggleCommentReply(commentId) {

            const form =
                document.getElementById(
                    `comment-reply-${commentId}`
                );


            if (!form) {
                return;
            }


            form.classList.toggle(
                'hidden'
            );


            if (
                !form.classList.contains(
                    'hidden'
                )
            ) {

                form.querySelector(
                    'textarea'
                )?.focus();

            }

        }


        {{-- =========================================================
             RATING
        ========================================================== --}}

        document.addEventListener(
            'DOMContentLoaded',
            function () {

                const ratingButtons =
                    document.querySelectorAll(
                        '.rating-star'
                    );


                const ratingInput =
                    document.getElementById(
                        'overall_score'
                    );


                const ratingLabel =
                    document.getElementById(
                        'rating-label'
                    );


                ratingButtons.forEach(
                    (button) => {

                        button.addEventListener(
                            'click',
                            function () {

                                const score =
                                    Number(
                                        this.dataset.score
                                    );


                                if (ratingInput) {

                                    ratingInput.value =
                                        score;

                                }


                                if (ratingLabel) {

                                    ratingLabel.textContent =
                                        `${score}/10`;

                                }


                                ratingButtons.forEach(
                                    (item) => {

                                        const itemScore =
                                            Number(
                                                item.dataset.score
                                            );


                                        item.classList.remove(
                                            'border-orange-500',
                                            'bg-orange-500',
                                            'text-white',
                                            'border-slate-200',
                                            'bg-white',
                                            'text-slate-600'
                                        );


                                        if (
                                            itemScore <=
                                            score
                                        ) {

                                            item.classList.add(
                                                'border-orange-500',
                                                'bg-orange-500',
                                                'text-white'
                                            );

                                        } else {

                                            item.classList.add(
                                                'border-slate-200',
                                                'bg-white',
                                                'text-slate-600'
                                            );

                                        }

                                    }
                                );

                            }
                        );

                    }
                );

            }
        );

    </script>

</x-app-layout>