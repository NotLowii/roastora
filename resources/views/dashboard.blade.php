<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Creator dashboard</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-950">Welcome back, {{ Auth::user()->name }} 👋</h1>
            </div>
            <a class="roast-button" href="{{ route('creator.projects.index') }}">+ New project</a>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([['3', 'Projects', '+1 this month'], ['12', 'Reviews', '+5 this month'], ['8.2', 'Average score', '+0.6 this month'], ['24', 'Profile views', '+14 this month']] as [$value, $label, $trend])
                    <div class="roast-card p-5"><p class="text-3xl font-black tracking-tight">{{ $value }}</p><p class="mt-1 text-sm font-semibold text-slate-700">{{ $label }}</p><p class="mt-4 text-xs font-medium text-emerald-600">{{ $trend }}</p></div>
                @endforeach
            </section>

            <section class="grid gap-6 lg:grid-cols-[1.45fr_0.85fr]">
                <div class="roast-card overflow-hidden"><div class="flex items-center justify-between border-b border-slate-100 px-6 py-5"><div><h2 class="font-bold">My projects</h2><p class="mt-1 text-sm text-slate-500">Track feedback and improvement.</p></div><a class="text-sm font-semibold text-orange-600" href="{{ route('creator.projects.index') }}">View all</a></div>
                    <div class="divide-y divide-slate-100">
                        @foreach ([['HabiTrack — Habit Tracking App', '8.2', '24 reviews'], ['DevPortfolio v2', '7.6', '16 reviews'], ['StudyFlow — Student Dashboard', '8.0', '18 reviews']] as [$name, $score, $reviews])
                            <div class="flex items-center gap-4 px-6 py-4"><div class="h-12 w-16 rounded-lg bg-[linear-gradient(135deg,#111827,#334155,#f97316)]"></div><div class="min-w-0 flex-1"><p class="truncate text-sm font-bold">{{ $name }}</p><p class="mt-1 text-xs text-slate-500">Updated recently</p></div><span class="rounded-md bg-emerald-50 px-2 py-1 text-sm font-bold text-emerald-700">{{ $score }}</span><span class="hidden text-xs text-slate-500 sm:block">{{ $reviews }}</span></div>
                        @endforeach
                    </div>
                </div>
                <div class="roast-card p-6"><p class="text-sm font-bold text-slate-950">Your latest scorecard</p><div class="mt-6 flex items-center justify-center"><x-score-ring score="8.2" /></div><div class="mt-6 border-t border-slate-100 pt-5"><p class="text-sm font-semibold">HabiTrack</p><p class="mt-1 text-xs text-slate-500">Up 1.4 points from Version 1</p><a class="mt-5 inline-flex text-sm font-semibold text-orange-600" href="#">View scorecard →</a></div></div>
            </section>
        </div>
    </div>
</x-app-layout>
