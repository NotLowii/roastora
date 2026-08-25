<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>

                <p class="text-sm font-bold uppercase tracking-wide text-orange-600">
                    Creator
                </p>

                <h1 class="mt-1 text-2xl font-black tracking-tight text-slate-950">
                    My Projects
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Manage your projects, versions, screenshots, and feedback.
                </p>

            </div>

            <a
                href="{{ route('creator.projects.create') }}"
                class="roast-button"
            >
                + New Project
            </a>

        </div>

    </x-slot>


    <div class="py-8 sm:py-10">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if(session('success'))

                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-700">
                    {{ session('success') }}
                </div>

            @endif


            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">

                @forelse($projects as $project)

                    @php

                        $currentVersion = $project->versions
                            ->where('is_current', true)
                            ->first();

                        $images = $currentVersion?->media ?? collect();

                        $reviewCount = $project->versions
                            ->sum(
                                fn ($version) =>
                                    $version->reviews->count()
                            );

                    @endphp


                    <article class="roast-card group overflow-hidden">

                        {{-- =================================================
                             IMAGE GALLERY
                        ================================================== --}}

                        @if($images->count())

                            <div class="relative overflow-hidden bg-slate-100">

                                <div class="grid aspect-[16/10] grid-cols-2 gap-1">

                                    @foreach($images->take(4) as $image)

                                        <div class="overflow-hidden">

                                            <img
                                                src="{{ asset('storage/' . $image->file_path) }}"
                                                alt="{{ $project->title }}"
                                                class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.02]"
                                            >

                                        </div>

                                    @endforeach

                                </div>


                                @if($images->count() > 4)

                                    <div class="absolute bottom-3 right-3 rounded-full bg-slate-900/80 px-3 py-1.5 text-xs font-bold text-white backdrop-blur">
                                        +{{ $images->count() - 4 }} more
                                    </div>

                                @endif


                                <div class="absolute left-3 top-3">

                                    <span class="rounded-lg bg-slate-900/75 px-2.5 py-1.5 text-xs font-bold capitalize text-white backdrop-blur">
                                        {{ $project->status }}
                                    </span>

                                </div>

                            </div>

                        @else

                            <div class="relative flex aspect-[16/10] items-center justify-center bg-[linear-gradient(135deg,#111827,#334155,#f97316)]">

                                <div class="px-6 text-center">

                                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-white/60">
                                        ROASTORA PROJECT
                                    </p>

                                    <p class="mt-2 text-xl font-black text-white">
                                        {{ $project->title }}
                                    </p>

                                </div>

                                <div class="absolute left-3 top-3">

                                    <span class="rounded-lg bg-white/15 px-2.5 py-1.5 text-xs font-bold capitalize text-white backdrop-blur">
                                        {{ $project->status }}
                                    </span>

                                </div>

                            </div>

                        @endif


                        {{-- =================================================
                             CONTENT
                        ================================================== --}}

                        <div class="p-5">

                            <div class="flex items-start justify-between gap-3">

                                <div class="min-w-0">

                                    <h2 class="truncate text-lg font-black text-slate-900">
                                        {{ $project->title }}
                                    </h2>

                                    @if($project->category)

                                        <p class="mt-1 text-xs font-bold text-orange-600">
                                            {{ $project->category->name }}
                                        </p>

                                    @endif

                                </div>

                            </div>


                            <p class="mt-3 line-clamp-3 text-sm leading-6 text-slate-500">
                                {{ $project->description }}
                            </p>


                            {{-- Stats --}}
                            <div class="mt-5 grid grid-cols-3 gap-2">

                                <div class="rounded-xl bg-slate-50 p-3 text-center">

                                    <p class="text-lg font-black text-slate-900">
                                        {{ $images->count() }}
                                    </p>

                                    <p class="text-[11px] font-semibold text-slate-400">
                                        Photos
                                    </p>

                                </div>

                                <div class="rounded-xl bg-slate-50 p-3 text-center">

                                    <p class="text-lg font-black text-slate-900">
                                        {{ $project->versions->count() }}
                                    </p>

                                    <p class="text-[11px] font-semibold text-slate-400">
                                        Versions
                                    </p>

                                </div>

                                <div class="rounded-xl bg-slate-50 p-3 text-center">

                                    <p class="text-lg font-black text-slate-900">
                                        {{ $reviewCount }}
                                    </p>

                                    <p class="text-[11px] font-semibold text-slate-400">
                                        Reviews
                                    </p>

                                </div>

                            </div>


                            {{-- Actions --}}
                            <div class="mt-5 flex gap-2">

                                <a
                                    href="{{ route('creator.projects.show', $project) }}"
                                    class="flex-1 rounded-xl bg-slate-900 px-4 py-2.5 text-center text-sm font-bold text-white transition hover:bg-slate-800"
                                >
                                    Manage
                                </a>

                                <a
                                    href="{{ route('creator.projects.edit', $project) }}"
                                    class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:border-orange-200 hover:bg-orange-50 hover:text-orange-700"
                                >
                                    Edit
                                </a>

                            </div>

                        </div>

                    </article>


                @empty

                    <div class="col-span-full">

                        <div class="roast-card p-12 text-center sm:p-16">

                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-orange-50 text-2xl">
                                🔥
                            </div>

                            <h2 class="mt-5 text-xl font-black text-slate-900">
                                Your first project starts here
                            </h2>

                            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                                Upload screenshots, show the community what you built,
                                and start collecting honest feedback.
                            </p>

                            <a
                                href="{{ route('creator.projects.create') }}"
                                class="roast-button mt-6 inline-flex"
                            >
                                Create Project
                            </a>

                        </div>

                    </div>

                @endforelse

            </div>


            @if($projects->hasPages())

                <div class="mt-8">
                    {{ $projects->links() }}
                </div>

            @endif

        </div>

    </div>

</x-app-layout>