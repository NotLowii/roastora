<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>ROASTORA Admin — {{ $title ?? 'Dashboard' }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-stone-50 text-slate-900">

<div
    x-data="{ sidebarOpen: false }"
    class="min-h-screen"
>

    <!-- Mobile Overlay -->
    <div
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden"
        style="display: none;"
    ></div>

    <!-- Sidebar -->
    <aside
        class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:translate-x-0"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    >

        <!-- Brand -->
        <div class="flex h-20 items-center border-b border-slate-100 px-6">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center">
                <x-brand class="text-xl" />
            </a>
        </div>

        <!-- Admin Profile -->
        <div class="border-b border-slate-100 px-5 py-5">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 font-black text-orange-700">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <p class="truncate font-bold text-slate-900">
                        {{ Auth::user()->name }}
                    </p>

                    <p class="text-xs font-semibold uppercase tracking-wide text-orange-600">
                        Administrator
                    </p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto px-4 py-5">

            <p class="mb-3 px-3 text-xs font-bold uppercase tracking-wider text-slate-400">
                Overview
            </p>

            <div class="space-y-1">

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="{{ request()->routeIs('admin.dashboard')
                        ? 'bg-orange-50 text-orange-700'
                        : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}
                        flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>

            </div>

            <p class="mb-3 mt-8 px-3 text-xs font-bold uppercase tracking-wider text-slate-400">
                Management
            </p>

            <div class="space-y-1">

                <a
                    href="{{ route('admin.users.index') }}"
                    class="{{ request()->routeIs('admin.users.*')
                        ? 'bg-orange-50 text-orange-700'
                        : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}
                        flex items-center justify-between rounded-xl px-3 py-3 text-sm font-semibold transition"
                >
                    <span class="flex items-center gap-3">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zm11 10v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                        </svg>
                        Users
                    </span>

                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-bold">
                        {{ \App\Models\User::count() }}
                    </span>
                </a>

                <a
                    href="{{ route('admin.projects.index') }}"
                    class="{{ request()->routeIs('admin.projects.*')
                        ? 'bg-orange-50 text-orange-700'
                        : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}
                        flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M3 7a2 2 0 012-2h5l2 2h7a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                    </svg>
                    Projects
                </a>

                <a
                    href="{{ route('admin.reviews.index') }}"
                    class="{{ request()->routeIs('admin.reviews.*')
                        ? 'bg-orange-50 text-orange-700'
                        : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}
                        flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M7 8h10M7 12h6m8 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Reviews
                </a>

                <a
                    href="{{ route('admin.reports.index') }}"
                    class="{{ request()->routeIs('admin.reports.*')
                        ? 'bg-orange-50 text-orange-700'
                        : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}
                        flex items-center justify-between rounded-xl px-3 py-3 text-sm font-semibold transition"
                >
                    <span class="flex items-center gap-3">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M12 9v4m0 4h.01M10.29 3.86l-8.1 14a1 1 0 00.87 1.5h17.88a1 1 0 00.87-1.5l-8.1-14a1 1 0 00-1.74 0z"/>
                        </svg>
                        Reports
                    </span>

                    @php
                        $reportCount = \Illuminate\Support\Facades\DB::table('reports')
                            ->whereIn('status', ['pending', 'reviewing'])
                            ->count();
                    @endphp

                    @if($reportCount > 0)
                        <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-bold text-red-700">
                            {{ $reportCount }}
                        </span>
                    @endif
                </a>

                <a
                    href="{{ route('admin.categories.index') }}"
                    class="{{ request()->routeIs('admin.categories.*')
                        ? 'bg-orange-50 text-orange-700'
                        : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}
                        flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition"
                >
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
                            d="M4 7h16M4 12h16M4 17h16"
                        />
                    </svg>

                    Categories
                </a>

            </div>

            <p class="mb-3 mt-8 px-3 text-xs font-bold uppercase tracking-wider text-slate-400">
                Platform
            </p>

            <div class="space-y-1">

                <a
                    href="{{ route('home') }}"
                    class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 hover:text-slate-900"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M3 12h18M12 3v18"/>
                    </svg>
                    View Website
                </a>

                <a
                    href="{{ route('profile.edit') }}"
                    class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 hover:text-slate-900"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0"/>
                    </svg>
                    My Profile
                </a>

                

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left text-sm font-semibold text-slate-600 transition hover:bg-red-50 hover:text-red-600"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/>
                        </svg>
                        Log Out
                    </button>
                </form>

            </div>

        </nav>

        <!-- Sidebar Footer -->
        <div class="border-t border-slate-100 p-4">
            <div class="rounded-xl bg-orange-50 p-4">
                <p class="text-xs font-bold uppercase tracking-wide text-orange-700">
                    Roastora Admin
                </p>

                <p class="mt-1 text-xs leading-5 text-orange-900/70">
                    Manage your community and keep Roastora safe.
                </p>
            </div>
        </div>
    </aside>

    <!-- Main -->
    <div class="lg:pl-72">

        <!-- Top Bar -->
        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
            <div class="flex h-20 items-center justify-between px-4 sm:px-6 lg:px-8">

                <div class="flex items-center gap-3">

                    <button
                        @click="sidebarOpen = true"
                        class="rounded-xl p-2 text-slate-500 hover:bg-slate-100 lg:hidden"
                    >
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-orange-600">
                            Administration
                        </p>

                        <h1 class="text-xl font-black tracking-tight text-slate-900">
                            {{ $title ?? 'Dashboard' }}
                        </h1>
                    </div>

                </div>

                <div class="hidden items-center gap-3 sm:flex">

                    <div class="text-right">
                        <p class="text-sm font-bold text-slate-900">
                            {{ Auth::user()->name }}
                        </p>

                        <p class="text-xs text-slate-500">
                            {{ Auth::user()->email }}
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-100 font-black text-orange-700">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                </div>

            </div>
        </header>

        <main class="p-4 sm:p-6 lg:p-8">
            @if(session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot ?? '' }}
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>