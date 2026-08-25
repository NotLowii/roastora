<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

            <div>

                <p class="text-sm font-medium text-orange-600">
                    Creator dashboard
                </p>

                <h1 class="mt-1 text-2xl font-black tracking-tight text-slate-950">
                    Welcome back, {{ Auth::user()->name }} 👋
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Share your work, collect honest feedback, and improve your projects.
                </p>

            </div>

            <a
                href="{{ route('creator.projects.create') }}"
                class="roast-button inline-flex items-center justify-center"
            >
                + New project
            </a>

        </div>

    </x-slot>

    <div class="py-8 sm:py-10">

        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            <!-- Stats -->
            <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

                <div class="roast-card p-5">

                    <p class="text-3xl font-black tracking-tight">
                        {{ $projectCount }}
                    </p>

                    <p class="mt-1 text-sm font-semibold text-slate-700">
                        My Projects
                    </p>

                    <p class="mt-3 text-xs font-medium text-slate-500">
                        Projects submitted
                    </p>

                </div>

                <div class="roast-card p-5">

                    <p class="text-3xl font-black tracking-tight">
                        {{ $totalReviews }}
                    </p>

                    <p class="mt-1 text-sm font-semibold text-slate-700">
                        Reviews
                    </p>

                    <p class="mt-3 text-xs font-medium text-slate-500">
                        Community feedback
                    </p>

                </div>

                <div class="roast-card p-5">

                    <p class="text-3xl font-black tracking-tight">
                        {{ $averageScore > 0 ? $averageScore : '—' }}
                    </p>

                    <p class="mt-1 text-sm font-semibold text-slate-700">
                        Average Score
                    </p>

                    <p class="mt-3 text-xs font-medium text-emerald-600">
                        Across your reviews
                    </p>

                </div>

                <div class="roast-card p-5">

                    <p class="text-3xl font-black tracking-tight">
                        {{ $projects->where('status', 'published')->count() }}
                    </p>

                    <p class="mt-1 text-sm font-semibold text-slate-700">
                        Published
                    </p>

                    <p class="mt-3 text-xs font-medium text-slate-500">
                        Visible to the community
                    </p>

                </div>

            </section>

            <section class="grid gap-6 lg:grid-cols-[1fr_340px]">

                <!-- Main Feed -->
                <div class="space-y-6">

                    <!-- Composer -->
                    <div class="roast-card p-5 sm:p-6">

                        <div class="flex gap-4">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-100 font-black text-orange-700">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>

                            <div class="min-w-0 flex-1">

                                <p class="font-bold text-slate-900">
                                    Share a project with the Roastora community
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Upload your work, explain what you want feedback on, and let people roast it.
                                </p>

                                <div class="mt-5">

                                    <a
                                        href="{{ route('creator.projects.create') }}"
                                        class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:border-orange-200 hover:bg-orange-50 hover:text-orange-700"
                                    >
                                        + Create a project
                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- Project Feed -->
                    <div class="space-y-5">

                        @forelse($projects as $project)

                            <article class="roast-card overflow-hidden">

                                <!-- Post Header -->
                                <div class="flex items-center justify-between px-5 py-5 sm:px-6">

                                    <div class="flex items-center gap-3">

                                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-100 font-black text-orange-700">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                        </div>

                                        <div>

                                            <p class="font-bold text-slate-900">
                                                {{ Auth::user()->name }}
                                            </p>

                                            <p class="text-xs text-slate-500">
                                                {{ $project->created_at?->diffForHumans() }}
                                            </p>

                                        </div>

                                    </div>

                                    <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold capitalize text-slate-600">
                                        {{ $project->status }}
                                    </span>

                                </div>

                                <!-- Project Preview -->
                                <div class="mx-5 overflow-hidden rounded-2xl bg-slate-100 sm:mx-6">

                                    <div class="flex aspect-[16/8] items-center justify-center bg-[linear-gradient(135deg,#111827,#334155,#f97316)]">

                                        <div class="px-6 text-center">

                                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-white/60">
                                                ROASTORA PROJECT
                                            </p>

                                            <h2 class="mt-2 text-2xl font-black text-white sm:text-3xl">
                                                {{ $project->title }}
                                            </h2>

                                            @if($project->category)
                                                <p class="mt-2 text-sm font-semibold text-white/70">
                                                    {{ $project->category->name }}
                                                </p>
                                            @endif

                                        </div>

                                    </div>

                                </div>

                                <!-- Project Content -->
                                <div class="px-5 py-5 sm:px-6">

                                    <h2 class="text-lg font-black text-slate-900">
                                        {{ $project->title }}
                                    </h2>

                                    <p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600">
                                        {{ $project->description }}
                                    </p>

                                    <div class="mt-5 flex flex-wrap items-center gap-2">

                                        @if($project->category)

                                            <span class="rounded-lg bg-orange-50 px-3 py-1.5 text-xs font-bold text-orange-700">
                                                {{ $project->category->name }}
                                            </span>

                                        @endif

                                        <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600">
                                            {{ $project->versions->count() }} version(s)
                                        </span>

                                    </div>

                                    <!-- Actions -->
                                    <div class="mt-5 flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">

                                        <div class="flex gap-2">

                                            <a
                                                href="{{ route('creator.projects.show', $project) }}"
                                                class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                                            >
                                                View Project
                                            </a>

                                            <a
                                                href="{{ route('creator.projects.edit', $project) }}"
                                                class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:border-orange-200 hover:bg-orange-50 hover:text-orange-700"
                                            >
                                                Manage
                                            </a>

                                        </div>

                                        <span class="text-xs font-medium text-slate-400">
                                            Ask the community for honest feedback
                                        </span>

                                    </div>

                                </div>

                            </article>

                        @empty

                            <div class="roast-card p-10 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-orange-50 text-2xl">
                                    🔥
                                </div>

                                <h2 class="mt-5 text-xl font-black text-slate-900">
                                    Your first roast starts here
                                </h2>

                                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                                    Post a project, upload screenshots, and let other members rate, review, and roast your work.
                                </p>

                                <a
                                    href="{{ route('creator.projects.create') }}"
                                    class="roast-button mt-6 inline-flex"
                                >
                                    Create your first project
                                </a>

                            </div>

                        @endforelse

                    </div>

                </div>

                <!-- Right Sidebar -->
                <aside class="space-y-6">

                    <!-- Latest Feedback -->
                    <div class="roast-card overflow-hidden">

                        <div class="border-b border-slate-100 px-5 py-5">

                            <h2 class="font-black text-slate-900">
                                Latest Feedback
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                Recent community activity
                            </p>

                        </div>

                        <div class="divide-y divide-slate-100">

                            @forelse($latestReviews as $review)

                                <div class="px-5 py-4">

                                    <div class="flex items-center justify-between gap-3">

                                        <p class="truncate text-sm font-bold text-slate-900">
                                            {{ $review->project_title }}
                                        </p>

                                        <span class="rounded-lg bg-emerald-50 px-2 py-1 text-xs font-black text-emerald-700">
                                            {{ $review->overall_score }}/10
                                        </span>

                                    </div>

                                    <p class="mt-2 line-clamp-2 text-xs leading-5 text-slate-500">
                                        {{ $review->comment }}
                                    </p>

                                    <p class="mt-2 text-[11px] font-medium text-slate-400">
                                        {{ \Carbon\Carbon::parse($review->created_at)->diffForHumans() }}
                                    </p>

                                </div>

                            @empty

                                <div class="px-5 py-8 text-center text-sm text-slate-500">
                                    No reviews yet.
                                </div>

                            @endforelse

                        </div>

                    </div>

                    <!-- Tips -->
                    <div class="roast-card p-5">

                        <p class="text-sm font-black text-slate-900">
                            Get better feedback
                        </p>

                        <div class="mt-4 space-y-3 text-sm text-slate-600">

                            <div class="flex gap-3">
                                <span class="font-bold text-orange-500">01</span>
                                <p>Upload clear screenshots of your project.</p>
                            </div>

                            <div class="flex gap-3">
                                <span class="font-bold text-orange-500">02</span>
                                <p>Tell reviewers what you want them to focus on.</p>
                            </div>

                            <div class="flex gap-3">
                                <span class="font-bold text-orange-500">03</span>
                                <p>Use the feedback to improve your next version.</p>
                            </div>

                        </div>

                    </div>

                </aside>

            </section>

        </div>

    </div>

</x-app-layout>