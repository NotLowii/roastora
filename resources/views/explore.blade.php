<x-app-layout>

    <x-slot name="header">

        <div>
            <p class="text-sm font-medium text-orange-600">
                Community
            </p>

            <h1 class="mt-1 text-2xl font-black tracking-tight text-slate-950">
                Explore projects
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Discover projects, give ratings, and leave honest feedback.
            </p>
        </div>

    </x-slot>

    <div class="py-8">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">

                @forelse($projects as $project)

                    @php
                        $currentVersion = $project->versions
                            ->where('is_current', true)
                            ->first();

                        $firstImage = $currentVersion?->media?->first();
                    @endphp

                    <article class="roast-card overflow-hidden">

                        @if($firstImage)

                            <img
                                src="{{ asset('storage/' . $firstImage->file_path) }}"
                                alt="{{ $project->title }}"
                                class="aspect-[16/10] w-full object-cover"
                            >

                        @else

                            <div class="flex aspect-[16/10] items-center justify-center bg-[linear-gradient(135deg,#111827,#334155,#f97316)]">

                                <h2 class="px-6 text-center text-2xl font-black text-white">
                                    {{ $project->title }}
                                </h2>

                            </div>

                        @endif

                        <div class="p-5">

                            <div class="flex items-start justify-between gap-3">

                                <div class="min-w-0">

                                    <h2 class="truncate text-lg font-black text-slate-900">
                                        {{ $project->title }}
                                    </h2>

                                    <p class="mt-1 text-xs font-semibold text-orange-600">
                                        by {{ $project->owner?->name ?? 'Unknown' }}
                                    </p>

                                </div>

                                @if($project->category)

                                    <span class="shrink-0 rounded-lg bg-orange-50 px-2.5 py-1 text-xs font-bold text-orange-700">
                                        {{ $project->category->name }}
                                    </span>

                                @endif

                            </div>

                            <p class="mt-3 line-clamp-3 text-sm leading-6 text-slate-600">
                                {{ $project->description }}
                            </p>

                            <div class="mt-5 flex items-center justify-between">

                                <span class="text-xs text-slate-500">
                                    Published {{ $project->published_at?->diffForHumans() }}
                                </span>

                                <a
                                    href="{{ route('project.public', $project) }}"
                                    class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white hover:bg-slate-800"
                                >
                                    View & Roast
                                </a>

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="col-span-full roast-card p-12 text-center">

                        <h2 class="text-xl font-black text-slate-900">
                            No public projects yet
                        </h2>

                        <p class="mt-2 text-sm text-slate-500">
                            Published projects will appear here.
                        </p>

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