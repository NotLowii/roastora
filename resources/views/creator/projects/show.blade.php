<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div class="min-w-0">

                <div class="flex flex-wrap items-center gap-2">

                    <p class="text-sm font-bold uppercase tracking-wide text-orange-600">
                        My Project
                    </p>

                    <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold capitalize text-slate-600">
                        {{ $project->status }}
                    </span>

                </div>

                <h1 class="mt-1 truncate text-2xl font-black tracking-tight text-slate-950">
                    {{ $project->title }}
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Manage your screenshots, versions, publishing, and community feedback.
                </p>

            </div>


            <div class="flex flex-wrap gap-2">

                <a
                    href="{{ route('creator.projects.edit', $project) }}"
                    class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50"
                >
                    Edit
                </a>


                @if($project->status === 'draft')

                    <form
                        method="POST"
                        action="{{ route('creator.projects.publish', $project) }}"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="roast-button"
                        >
                            Publish
                        </button>

                    </form>

                @elseif($project->status === 'published')

                    <form
                        method="POST"
                        action="{{ route('creator.projects.archive', $project) }}"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50"
                        >
                            Archive
                        </button>

                    </form>

                @endif

            </div>

        </div>

    </x-slot>


    <div class="py-8 sm:py-10">

        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">

            @if(session('success'))

                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-700">
                    {{ session('success') }}
                </div>

            @endif


            {{-- =====================================================
                 PROJECT OVERVIEW
            ====================================================== --}}

            <section class="roast-card overflow-hidden">

                <div class="grid gap-0 lg:grid-cols-[1fr_280px]">

                    <div class="p-6 sm:p-8">

                        <div class="flex flex-wrap items-center gap-2">

                            @if($project->category)

                                <span class="rounded-lg bg-orange-50 px-3 py-1.5 text-xs font-bold text-orange-700">
                                    {{ $project->category->name }}
                                </span>

                            @endif

                            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold capitalize text-slate-600">
                                {{ $project->visibility }}
                            </span>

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

                                    <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                                        #{{ $tag->name }}
                                    </span>

                                @endforeach

                            </div>

                        @endif


                        @if($project->feedback_request)

                            <div class="mt-6 rounded-2xl bg-orange-50 p-5">

                                <p class="text-xs font-black uppercase tracking-wide text-orange-600">
                                    Feedback Request
                                </p>

                                <p class="mt-2 text-sm leading-6 text-orange-950">
                                    {{ $project->feedback_request }}
                                </p>

                            </div>

                        @endif

                    </div>


                    <div class="grid grid-cols-2 border-t border-slate-100 bg-slate-50 sm:grid-cols-4 lg:grid-cols-2 lg:border-l lg:border-t-0">

                        <div class="border-b border-r border-slate-100 p-5 lg:border-r-0">

                            <p class="text-xs font-bold uppercase tracking-wide text-slate-400">
                                Versions
                            </p>

                            <p class="mt-2 text-3xl font-black text-slate-900">
                                {{ $project->versions->count() }}
                            </p>

                        </div>


                        @php
                            $currentVersion = $project->versions
                                ->where('is_current', true)
                                ->first();

                            $currentImages = $currentVersion?->media ?? collect();

                            $reviewCount = $project->versions
                                ->sum(
                                    fn ($version) =>
                                        $version->reviews->count()
                                );
                        @endphp


                        <div class="border-b border-slate-100 p-5">

                            <p class="text-xs font-bold uppercase tracking-wide text-slate-400">
                                Photos
                            </p>

                            <p class="mt-2 text-3xl font-black text-slate-900">
                                {{ $currentImages->count() }}
                            </p>

                        </div>


                        <div class="border-r border-slate-100 p-5 lg:border-r-0">

                            <p class="text-xs font-bold uppercase tracking-wide text-slate-400">
                                Reviews
                            </p>

                            <p class="mt-2 text-3xl font-black text-slate-900">
                                {{ $reviewCount }}
                            </p>

                        </div>


                        <div class="p-5">

                            <p class="text-xs font-bold uppercase tracking-wide text-slate-400">
                                Current
                            </p>

                            <p class="mt-2 text-3xl font-black text-slate-900">
                                v{{ $currentVersion?->version_number ?? '—' }}
                            </p>

                        </div>

                    </div>

                </div>

            </section>


            {{-- =====================================================
                 CURRENT VERSION GALLERY
            ====================================================== --}}

            @if($currentVersion)

                <section class="roast-card overflow-hidden">

                    <div class="flex flex-col justify-between gap-4 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center">

                        <div>

                            <div class="flex items-center gap-3">

                                <h2 class="font-black text-slate-900">
                                    {{ $currentVersion->version_label ?: 'Version ' . $currentVersion->version_number }}
                                </h2>

                                <span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700">
                                    Current
                                </span>

                            </div>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ $currentImages->count() }}
                                {{ \Illuminate\Support\Str::plural('screenshot', $currentImages->count()) }}
                            </p>

                        </div>


                        <div class="flex gap-2">

                            @if($currentVersion->live_url)

                                <a
                                    href="{{ $currentVersion->live_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50"
                                >
                                    Live Site ↗
                                </a>

                            @endif

                            @if($currentVersion->repository_url)

                                <a
                                    href="{{ $currentVersion->repository_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50"
                                >
                                    Repository ↗
                                </a>

                            @endif

                        </div>

                    </div>


                    @if($currentImages->count())

                        <div class="grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-3">

                            @foreach($currentImages as $index => $media)

                                <div class="group overflow-hidden rounded-2xl border border-slate-100 bg-slate-50">

                                    <div class="relative overflow-hidden">

                                        <img
                                            src="{{ asset('storage/' . $media->file_path) }}"
                                            alt="{{ $media->caption ?: $project->title }}"
                                            class="aspect-video w-full object-cover transition duration-300 group-hover:scale-105"
                                        >

                                        <span class="absolute left-3 top-3 rounded-lg bg-slate-900/75 px-2.5 py-1.5 text-xs font-black text-white backdrop-blur">
                                            {{ $index + 1 }}
                                        </span>

                                    </div>


                                    @if($media->caption)

                                        <div class="px-4 py-3">

                                            <p class="text-xs leading-5 text-slate-500">
                                                {{ $media->caption }}
                                            </p>

                                        </div>

                                    @endif

                                </div>

                            @endforeach

                        </div>

                    @else

                        <div class="p-10 text-center">

                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-50 text-xl">
                                📸
                            </div>

                            <p class="mt-4 font-bold text-slate-900">
                                No screenshots yet
                            </p>

                            <p class="mt-1 text-sm text-slate-500">
                                Edit the project to add screenshots to this version.
                            </p>

                        </div>

                    @endif

                </section>

            @endif


            {{-- =====================================================
                 REVIEWS
            ====================================================== --}}

            <section class="roast-card overflow-hidden">

                <div class="border-b border-slate-100 px-6 py-5">

                    <h2 class="font-black text-slate-900">
                        Community Feedback
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        See how people are rating and reviewing your project.
                    </p>

                </div>


                <div class="divide-y divide-slate-100">

                    @forelse($currentVersion?->reviews ?? [] as $review)

                        <article class="p-6">

                            <div class="flex items-start justify-between gap-4">

                                <div>

                                    <p class="font-bold text-slate-900">
                                        {{ $review->reviewer?->name ?? 'Reviewer' }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $review->created_at?->diffForHumans() }}
                                    </p>

                                </div>


                                <div class="text-right">

                                    <span class="rounded-xl bg-orange-50 px-3 py-2 text-sm font-black text-orange-700">
                                        {{ number_format($review->overall_score, 1) }}/10
                                    </span>

                                    <div class="mt-2 text-xs tracking-wide text-amber-500">

                                        @for($i = 1; $i <= 5; $i++)

                                            {{ $i <= round($review->overall_score / 2) ? '★' : '☆' }}

                                        @endfor

                                    </div>

                                </div>

                            </div>


                            @if($review->badges->count())

                                <div class="mt-4 flex flex-wrap gap-2">

                                    @foreach($review->badges as $badge)

                                        <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                            {{ $badge->icon ?: '🏅' }}
                                            {{ $badge->name }}
                                        </span>

                                    @endforeach

                                </div>

                            @endif


                            @if($review->comment)

                                <div class="mt-4 rounded-2xl bg-slate-50 p-4">

                                    <p class="text-sm leading-7 text-slate-700">
                                        {{ $review->comment }}
                                    </p>

                                </div>

                            @endif

                        </article>

                    @empty

                        <div class="px-6 py-12 text-center">

                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-50 text-xl">
                                🔥
                            </div>

                            <p class="mt-4 font-bold text-slate-900">
                                No reviews yet
                            </p>

                            <p class="mt-1 text-sm text-slate-500">
                                Publish your project so the community can rate and roast it.
                            </p>

                        </div>

                    @endforelse

                </div>

            </section>


            {{-- =====================================================
                 VERSION HISTORY
            ====================================================== --}}

            @if($project->versions->count() > 1)

                <section class="roast-card overflow-hidden">

                    <div class="border-b border-slate-100 px-6 py-5">

                        <h2 class="font-black text-slate-900">
                            Version History
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Track how your project has evolved.
                        </p>

                    </div>


                    <div class="divide-y divide-slate-100">

                        @foreach($project->versions->sortByDesc('version_number') as $version)

                            <div class="flex flex-col justify-between gap-4 px-6 py-5 sm:flex-row sm:items-center">

                                <div>

                                    <div class="flex flex-wrap items-center gap-2">

                                        <p class="font-bold text-slate-900">
                                            {{ $version->version_label ?: 'Version ' . $version->version_number }}
                                        </p>

                                        @if($version->is_current)

                                            <span class="rounded-lg bg-emerald-50 px-2 py-1 text-xs font-bold text-emerald-700">
                                                Current
                                            </span>

                                        @endif

                                    </div>

                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $version->media->count() }}
                                        {{ \Illuminate\Support\Str::plural('photo', $version->media->count()) }}
                                    </p>

                                </div>

                                <span class="text-xs text-slate-400">
                                    v{{ $version->version_number }}
                                </span>

                            </div>

                        @endforeach

                    </div>

                </section>

            @endif

        </div>

    </div>

</x-app-layout>