@extends('layouts.admin')

@section('content')

<div class="space-y-8">

    <!-- Welcome -->
    <div>
        <p class="text-sm font-medium text-slate-500">
            Welcome back, {{ Auth::user()->name }}.
        </p>

        <h2 class="mt-1 text-2xl font-black tracking-tight text-slate-900">
            Roastora Overview
        </h2>

        <p class="mt-2 text-sm text-slate-500">
            Monitor your community, projects, reviews, and moderation queue.
        </p>
    </div>

    <!-- Stats -->
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">

        @foreach([
            ['Total Users', $totalUsers, 'Users'],
            ['Projects', $totalProjects, 'Projects'],
            ['Reviews', $totalReviews, 'Reviews'],
            ['Reviews Today', $reviewsToday, 'Today'],
            ['Open Reports', $openReports, 'Needs attention'],
        ] as [$label, $value, $small])

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

                <p class="text-xs font-bold uppercase tracking-wide text-slate-400">
                    {{ $label }}
                </p>

                <p class="mt-3 text-3xl font-black tracking-tight text-slate-900">
                    {{ number_format($value) }}
                </p>

                <p class="mt-1 text-xs font-medium text-slate-500">
                    {{ $small }}
                </p>

            </div>

        @endforeach

    </div>

    <!-- Quick Actions -->
    <section>
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-black text-slate-900">
                    Quick Management
                </h2>

                <p class="text-sm text-slate-500">
                    Quickly access the most important admin tools.
                </p>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <a
                href="{{ route('admin.users.index') }}"
                class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-orange-200 hover:shadow-md"
            >
                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8z"/>
                    </svg>
                </div>

                <h3 class="font-bold text-slate-900">
                    Manage Users
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    View users and manage account roles.
                </p>
            </a>

            <a
                href="{{ route('admin.projects.index') }}"
                class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-orange-200 hover:shadow-md"
            >
                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M3 7a2 2 0 012-2h5l2 2h7a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                    </svg>
                </div>

                <h3 class="font-bold text-slate-900">
                    Manage Projects
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Review published community projects.
                </p>
            </a>

            <a
                href="{{ route('admin.reviews.index') }}"
                class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-orange-200 hover:shadow-md"
            >
                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M7 8h10M7 12h6m8 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>

                <h3 class="font-bold text-slate-900">
                    Manage Reviews
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Monitor community feedback.
                </p>
            </a>

            <a
                href="{{ route('admin.reports.index') }}"
                class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-orange-200 hover:shadow-md"
            >
                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M12 9v4m0 4h.01M10.29 3.86l-8.1 14a1 1 0 00.87 1.5h17.88a1 1 0 00.87-1.5l-8.1-14a1 1 0 00-1.74 0z"/>
                    </svg>
                </div>

                <h3 class="font-bold text-slate-900">
                    Moderation Reports
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Review flagged accounts and content.
                </p>
            </a>

        </div>
    </section>

    <!-- Recent Data -->
    <div class="grid gap-6 xl:grid-cols-2">

        <!-- Recent Users -->
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">

                <div>
                    <h2 class="font-black text-slate-900">
                        Recent Users
                    </h2>

                    <p class="text-sm text-slate-500">
                        Latest registered accounts
                    </p>
                </div>

                <a
                    href="{{ route('admin.users.index') }}"
                    class="text-sm font-bold text-orange-600 hover:text-orange-700"
                >
                    View all
                </a>

            </div>

            <div class="divide-y divide-slate-100">

                @forelse($recentUsers as $user)

                    <div class="flex items-center justify-between gap-4 px-6 py-4">

                        <div class="min-w-0">
                            <p class="truncate font-bold text-slate-900">
                                {{ $user->name }}
                            </p>

                            <p class="truncate text-sm text-slate-500">
                                {{ $user->email }}
                            </p>
                        </div>

                        <span class="rounded-lg bg-orange-50 px-2.5 py-1 text-xs font-bold text-orange-700">
                            {{ $user->role }}
                        </span>

                    </div>

                @empty

                    <div class="px-6 py-10 text-center text-sm text-slate-500">
                        No users yet.
                    </div>

                @endforelse

            </div>

        </section>

        <!-- Recent Projects -->
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">

                <div>
                    <h2 class="font-black text-slate-900">
                        Recent Projects
                    </h2>

                    <p class="text-sm text-slate-500">
                        Latest submitted projects
                    </p>
                </div>

                <a
                    href="{{ route('admin.projects.index') }}"
                    class="text-sm font-bold text-orange-600 hover:text-orange-700"
                >
                    View all
                </a>

            </div>

            <div class="divide-y divide-slate-100">

                @forelse($recentProjects as $project)

                    <div class="flex items-center justify-between gap-4 px-6 py-4">

                        <div class="min-w-0">

                            <p class="truncate font-bold text-slate-900">
                                {{ $project->title }}
                            </p>

                            <p class="truncate text-sm text-slate-500">
                                by {{ $project->owner?->name ?? 'Unknown' }}
                            </p>

                        </div>

                        <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600">
                            {{ $project->status }}
                        </span>

                    </div>

                @empty

                    <div class="px-6 py-10 text-center text-sm text-slate-500">
                        No projects yet.
                    </div>

                @endforelse

            </div>

        </section>

    </div>

</div>

@endsection