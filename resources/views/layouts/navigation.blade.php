<nav
    x-data="{ open: false }"
    class="fixed inset-x-0 top-0 z-50 border-b border-slate-100 bg-white/95 backdrop-blur"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="flex h-20 items-center justify-between">

            {{-- =====================================================
                 LEFT SIDE
            ====================================================== --}}

            <div class="flex items-center">

                {{-- Logo --}}
                <div class="shrink-0">

                    @auth

                        <a href="{{ route('dashboard') }}">
                            <x-brand class="text-xl" />
                        </a>

                    @else

                        <a href="{{ route('home') }}">
                            <x-brand class="text-xl" />
                        </a>

                    @endauth

                </div>


                {{-- Desktop navigation --}}
                <div class="hidden items-center gap-8 sm:ms-12 sm:flex">

                    @auth

                        <x-nav-link
                            :href="route('dashboard')"
                            :active="request()->routeIs('dashboard')"
                        >
                            {{ __('Dashboard') }}
                        </x-nav-link>

                        <a
                            href="{{ route('home') }}"
                            class="inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-base font-medium text-slate-500 transition hover:border-orange-500 hover:text-orange-600"
                        >
                            Explore
                        </a>

                        <a
                            href="{{ route('creator.projects.index') }}"
                            class="inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-base font-medium text-slate-500 transition hover:border-orange-500 hover:text-orange-600"
                        >
                            My Projects
                        </a>

                    @else

                        <a
                            href="{{ route('home') }}"
                            class="inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-base font-medium text-slate-500 transition hover:border-orange-500 hover:text-orange-600"
                        >
                            Explore
                        </a>

                        <a
                            href="{{ route('about') }}"
                            class="inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-base font-medium text-slate-500 transition hover:border-orange-500 hover:text-orange-600"
                        >
                            About
                        </a>

                    @endauth

                </div>

            </div>


            {{-- =====================================================
                 RIGHT SIDE
            ====================================================== --}}

            <div class="hidden items-center gap-3 sm:flex">

                @auth

                    {{-- New Project --}}
                    <a
                        href="{{ route('creator.projects.create') }}"
                        class="roast-button"
                    >
                        + New Project
                    </a>


                    {{-- User menu --}}
                    <div class="ms-3">

                        <x-dropdown align="right" width="64">

                            <x-slot name="trigger">

                                <button
                                    class="inline-flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-3 py-2 transition hover:border-orange-200 hover:bg-orange-50/50 focus:outline-none"
                                >

                                    {{-- Avatar --}}
                                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-orange-100 font-black text-orange-700">

                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                                    </div>


                                    {{-- User information --}}
                                    <div class="text-left">

                                        <p class="text-sm font-bold text-slate-800">
                                            {{ Auth::user()->name }}
                                        </p>

                                        <p class="text-xs text-slate-500">
                                            {{ ucfirst(Auth::user()->role ?? 'User') }}
                                        </p>

                                    </div>


                                    {{-- Chevron --}}
                                    <svg
                                        class="h-4 w-4 text-slate-400"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>

                                </button>

                            </x-slot>


                            <x-slot name="content">

                                <x-dropdown-link :href="route('profile.edit')">
                                    Profile
                                </x-dropdown-link>


                                @if(Auth::user()->role === 'admin')

                                    <x-dropdown-link :href="route('admin.dashboard')">
                                        Administration
                                    </x-dropdown-link>

                                @endif


                                <div class="border-t border-slate-100"></div>


                                <form
                                    method="POST"
                                    action="{{ route('logout') }}"
                                >

                                    @csrf

                                    <x-dropdown-link
                                        :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                    >
                                        Log Out
                                    </x-dropdown-link>

                                </form>

                            </x-slot>

                        </x-dropdown>

                    </div>

                @else

                    {{-- Guest --}}
                    <a
                        href="{{ route('login') }}"
                        class="rounded-xl px-4 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-50 hover:text-orange-600"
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


            {{-- =====================================================
                 MOBILE BUTTON
            ====================================================== --}}

            <div class="flex items-center sm:hidden">

                <button
                    @click="open = !open"
                    type="button"
                    class="inline-flex items-center justify-center rounded-xl p-2 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700 focus:outline-none"
                >

                    <svg
                        x-show="!open"
                        class="h-6 w-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />
                    </svg>


                    <svg
                        x-show="open"
                        class="h-6 w-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />
                    </svg>

                </button>

            </div>

        </div>

    </div>


    {{-- =============================================================
         MOBILE MENU
    ============================================================= --}}

    <div
        x-show="open"
        x-transition
        class="border-t border-slate-100 bg-white sm:hidden"
        style="display: none;"
    >

        <div class="space-y-1 px-4 pb-4 pt-3">

            @auth

                <x-responsive-nav-link
                    :href="route('dashboard')"
                    :active="request()->routeIs('dashboard')"
                >
                    Dashboard
                </x-responsive-nav-link>


                <x-responsive-nav-link
                    :href="route('home')"
                >
                    Explore
                </x-responsive-nav-link>


                <x-responsive-nav-link
                    :href="route('creator.projects.index')"
                >
                    My Projects
                </x-responsive-nav-link>


                <x-responsive-nav-link
                    :href="route('creator.projects.create')"
                >
                    + New Project
                </x-responsive-nav-link>

            @else

                <x-responsive-nav-link
                    :href="route('home')"
                >
                    Explore
                </x-responsive-nav-link>


                <x-responsive-nav-link
                    :href="route('about')"
                >
                    About
                </x-responsive-nav-link>


                <x-responsive-nav-link
                    :href="route('login')"
                >
                    Log in
                </x-responsive-nav-link>


                <x-responsive-nav-link
                    :href="route('register')"
                >
                    Get Started
                </x-responsive-nav-link>

            @endauth

        </div>


        @auth

            <div class="border-t border-slate-100 px-4 py-4">

                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-100 font-black text-orange-700">

                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                    </div>

                    <div>

                        <p class="font-bold text-slate-900">
                            {{ Auth::user()->name }}
                        </p>

                        <p class="text-sm text-slate-500">
                            {{ Auth::user()->email }}
                        </p>

                    </div>

                </div>


                <div class="mt-3 space-y-1">

                    <x-responsive-nav-link
                        :href="route('profile.edit')"
                    >
                        Profile
                    </x-responsive-nav-link>


                    @if(Auth::user()->role === 'admin')

                        <x-responsive-nav-link
                            :href="route('admin.dashboard')"
                        >
                            Administration
                        </x-responsive-nav-link>

                    @endif


                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                    >

                        @csrf

                        <x-responsive-nav-link
                            :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                        >
                            Log Out
                        </x-responsive-nav-link>

                    </form>

                </div>

            </div>

        @endauth

    </div>

</nav>