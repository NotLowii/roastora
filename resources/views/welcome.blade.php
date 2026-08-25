<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ROASTORA — Get Roasted. Get Rated. Get Better.</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans">
    <header class="border-b border-slate-100 bg-white/90 backdrop-blur">
        <nav class="mx-auto flex h-20 max-w-7xl items-center justify-between px-5 lg:px-8">
            <x-brand class="text-xl" />
            <div class="hidden items-center gap-9 text-base font-medium text-slate-600 md:flex">
                <a class="hover:text-orange-600" href="#how-it-works">How it works</a>
                <a class="hover:text-orange-600" href="#projects">Explore</a>
                <a class="hover:text-orange-600" href="{{ route('community.guidelines') }}">Community</a>
            </div>
            <div class="flex items-center gap-3">
                @auth
                    <a class="roast-button-outline hidden sm:inline-flex" href="{{ route('dashboard') }}">Dashboard</a>
                @else
                    <a class="hidden text-base font-semibold text-slate-700 sm:block" href="{{ route('login') }}">Log in</a>
                    <a class="roast-button px-4 py-2.5 text-sm" href="{{ route('register') }}">Sign up</a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        <section class="relative overflow-hidden bg-[radial-gradient(circle_at_10%_25%,#fff1e8,transparent_28%),linear-gradient(110deg,#ffffff_0%,#fffaf6_100%)]">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-16 lg:grid-cols-2 lg:px-8 lg:py-24">
                <div class="max-w-xl">
                    <span class="inline-flex rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">Community-powered feedback</span>
                    <h1 class="mt-6 text-5xl font-black leading-[1.03] tracking-tight text-slate-950 sm:text-6xl">
                        Get Roasted.<br>Get Rated.<br><span class="text-orange-500">Get Better.</span>
                    </h1>
                    <p class="mt-6 max-w-lg text-base leading-7 text-slate-600">Submit your project and get structured, actionable feedback from developers, designers, and creators. Improve it, then ship better.</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a class="roast-button" href="{{ auth()->check() ? route('creator.projects.index') : route('register') }}">↥ Submit your project</a>
                        <a class="roast-button-outline" href="#projects">Explore projects</a>
                    </div>
                    <div class="mt-12 grid grid-cols-3 gap-4 border-t border-orange-100 pt-7 text-sm">
                        <div><p class="text-xl font-bold text-slate-950">12K+</p><p class="text-slate-500">Projects reviewed</p></div>
                        <div><p class="text-xl font-bold text-slate-950">85K+</p><p class="text-slate-500">Reviews given</p></div>
                        <div><p class="text-xl font-bold text-slate-950">4.8/5</p><p class="text-slate-500">Community rating</p></div>
                    </div>
                </div>
                <div class="relative mx-auto w-full max-w-lg lg:max-w-none">
                    <div class="absolute -inset-4 rounded-[2rem] bg-orange-300/25 blur-3xl"></div>
                    <div class="relative rotate-[-4deg] rounded-[1.6rem] border border-slate-700 bg-slate-950 p-5 shadow-2xl transition duration-500 hover:rotate-0">
                        <div class="flex items-center justify-between border-b border-slate-700 pb-4 text-xs text-slate-300"><x-brand class="text-sm text-white" /><span>☰</span></div>
                        <div class="grid gap-5 pt-6 sm:grid-cols-[1fr_auto]">
                            <div><p class="text-lg font-bold text-white">Your Project<br>Scorecard</p><p class="mt-2 text-xs text-slate-400">Structured feedback from the community.</p></div>
                            <x-score-ring score="8.2" size="small" />
                        </div>
                        <div class="mt-6 flex flex-wrap gap-2"><x-feedback-badge label="Great UX" /><x-feedback-badge label="Strong Visual Hierarchy" /><x-feedback-badge type="warning" label="Mobile issue" /></div>
                        <div class="mt-6 rounded-xl border border-slate-700 bg-slate-900 p-4">
                            @foreach ([['Design', 85], ['Functionality', 80], ['Usability', 85], ['Performance', 75]] as [$label, $score])
                                <div class="mb-3 last:mb-0"><div class="mb-1 flex justify-between text-xs text-slate-300"><span>{{ $label }}</span><span>{{ number_format($score / 10, 1) }}</span></div><div class="h-1.5 overflow-hidden rounded-full bg-slate-700"><div class="h-full rounded-full bg-orange-500" style="width: {{ $score }}%"></div></div></div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="how-it-works" class="mx-auto max-w-7xl px-5 py-16 lg:px-8">
            <div class="text-center"><p class="text-sm font-bold uppercase tracking-widest text-orange-600">A better feedback loop</p><h2 class="mt-3 text-3xl font-bold tracking-tight">Built for constructive momentum.</h2></div>
            <div class="mt-10 grid gap-5 md:grid-cols-3">
                @foreach ([['01', 'Submit your work', 'Share a project, screenshots, and the feedback you want.'], ['02', 'Get structured feedback', 'Receive scores, badges, and practical comments.'], ['03', 'Improve and share', 'Publish a new version and celebrate your score growth.']] as [$number, $title, $body])
                    <article class="roast-card p-6"><span class="text-sm font-black text-orange-500">{{ $number }}</span><h3 class="mt-6 text-lg font-bold">{{ $title }}</h3><p class="mt-2 text-sm leading-6 text-slate-500">{{ $body }}</p></article>
                @endforeach
            </div>
        </section>

        <section id="projects" class="bg-slate-50 py-16">
            <div class="mx-auto max-w-7xl px-5 lg:px-8"><div class="flex items-end justify-between"><div><p class="text-sm font-bold uppercase tracking-widest text-orange-600">Discover</p><h2 class="mt-2 text-3xl font-bold tracking-tight">Projects needing your eye</h2></div><a class="hidden text-sm font-semibold text-orange-600 sm:block" href="#">View all projects →</a></div>
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([['FinBeat', 'Personal Finance Tracker', '8.6'], ['Taskly', 'Project Management Tool', '8.1'], ['Snapfolio', 'Photo Portfolio', '9.0'], ['CodeSnippet', 'Developer Hub', '7.9']] as [$name, $description, $score])
                    <article class="roast-card overflow-hidden"><div class="aspect-[4/3] bg-[linear-gradient(135deg,#0f172a,#1e293b_52%,#f97316)] p-4"><div class="h-full rounded-lg border border-white/10 bg-slate-950/40 p-3"><div class="h-2 w-1/2 rounded bg-orange-400/70"></div><div class="mt-4 grid grid-cols-3 gap-2"><span class="h-12 rounded bg-sky-400/30"></span><span class="h-12 rounded bg-white/10"></span><span class="h-12 rounded bg-white/10"></span></div></div></div><div class="p-4"><div class="flex justify-between gap-3"><div><h3 class="font-bold">{{ $name }}</h3><p class="mt-1 text-xs text-slate-500">{{ $description }}</p></div><span class="text-sm font-bold text-orange-600">{{ $score }}</span></div><div class="mt-4 flex items-center justify-between"><span class="text-xs text-slate-500">Web app · 18 reviews</span><span class="text-sm text-orange-500">★★★★★</span></div></div></article>
                @endforeach
            </div></div>
        </section>
    </main>
    <footer class="bg-slate-950 py-10 text-slate-400"><div class="mx-auto flex max-w-7xl flex-col justify-between gap-5 px-5 text-sm sm:flex-row lg:px-8"><x-brand class="text-white" /><p>© {{ date('Y') }} Roastora. Honest feedback for better projects.</p></div></footer>
</body>
</html>
