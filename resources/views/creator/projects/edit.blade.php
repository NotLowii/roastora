<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>

                <p class="text-sm font-bold uppercase tracking-wide text-orange-600">
                    Creator
                </p>

                <h1 class="mt-1 text-2xl font-black tracking-tight text-slate-950">
                    Edit Project
                </h1>

                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                    Update your project information, feedback request, tags,
                    review categories, and visibility.
                </p>

            </div>


            <a
                href="{{ route('creator.projects.show', $project) }}"
                class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50"
            >
                ← Back to Project
            </a>

        </div>

    </x-slot>


    <div class="py-8 sm:py-10">

        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- =====================================================
                 SUCCESS MESSAGE
            ====================================================== --}}

            @if(session('success'))

                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-700">
                    {{ session('success') }}
                </div>

            @endif


            {{-- =====================================================
                 VALIDATION ERRORS
            ====================================================== --}}

            @if($errors->any())

                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5">

                    <div class="flex gap-3">

                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-100 font-black text-red-600">
                            !
                        </div>

                        <div>

                            <p class="font-black text-red-800">
                                Please fix the following
                            </p>

                            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">

                                @foreach($errors->all() as $error)

                                    <li>
                                        {{ $error }}
                                    </li>

                                @endforeach

                            </ul>

                        </div>

                    </div>

                </div>

            @endif


            @php

                $selectedTags = old(
                    'tag_ids',
                    $project->tags->pluck('id')->toArray()
                );

                $selectedReviewCategories = old(
                    'review_category_ids',
                    $project->reviewCategories->pluck('id')->toArray()
                );

                $selectedCategory = old(
                    'category_id',
                    $project->category_id
                );

                $selectedVisibility = old(
                    'visibility',
                    $project->visibility
                );

                $currentVersion = $project->versions
                    ->where('is_current', true)
                    ->first();

                $currentMedia = $currentVersion?->media ?? collect();

            @endphp


            <form
                method="POST"
                action="{{ route('creator.projects.update', $project) }}"
                enctype="multipart/form-data"
                class="space-y-6"
            >

                @csrf

                @method('PATCH')


                {{-- =====================================================
                     PROJECT INFORMATION
                ====================================================== --}}

                <section class="roast-card overflow-hidden">

                    <div class="border-b border-slate-100 px-6 py-5 sm:px-8">

                        <div class="flex items-center gap-3">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                                01
                            </div>

                            <div>

                                <h2 class="font-black text-slate-900">
                                    Project Information
                                </h2>

                                <p class="mt-1 text-sm text-slate-500">
                                    Update the basic information for your project.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="space-y-5 p-6 sm:p-8">

                        {{-- Title --}}
                        <div>

                            <label
                                for="title"
                                class="mb-2 block text-sm font-bold text-slate-700"
                            >
                                Project title
                            </label>

                            <input
                                id="title"
                                type="text"
                                name="title"
                                value="{{ old('title', $project->title) }}"
                                required
                                maxlength="255"
                                placeholder="e.g. Campus Event Booking System"
                                class="w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500"
                            >

                        </div>


                        {{-- Description --}}
                        <div>

                            <div class="flex items-center justify-between gap-3">

                                <label
                                    for="description"
                                    class="mb-2 block text-sm font-bold text-slate-700"
                                >
                                    Description
                                </label>

                                <span class="text-xs text-slate-400">
                                    Describe your project
                                </span>

                            </div>

                            <textarea
                                id="description"
                                name="description"
                                rows="6"
                                required
                                maxlength="20000"
                                placeholder="Explain what your project is, what problem it solves, and what you built..."
                                class="w-full resize-y rounded-xl border-slate-200 bg-white px-4 py-3 text-sm leading-6 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                            >{{ old('description', $project->description) }}</textarea>

                        </div>


                        {{-- Category --}}
                        <div>

                            <label
                                for="category_id"
                                class="mb-2 block text-sm font-bold text-slate-700"
                            >
                                Category
                            </label>

                            <select
                                id="category_id"
                                name="category_id"
                                class="w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500"
                            >

                                <option value="">
                                    Select a category
                                </option>

                                @foreach($categories as $category)

                                    <option
                                        value="{{ $category->id }}"
                                        @selected((string) $selectedCategory === (string) $category->id)
                                    >
                                        {{ $category->name }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                </section>


                {{-- =====================================================
                    PROJECT GALLERY
                ====================================================== --}}

                <section class="roast-card overflow-hidden">

                    <div class="border-b border-slate-100 px-6 py-5 sm:px-8">

                        @php
                            $currentVersion = $project->versions
                                ->where('is_current', true)
                                ->first();

                            $currentMedia = $currentVersion?->media
                                ?->sortBy('sort_order')
                                ?? collect();
                        @endphp

                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                            <div class="flex items-center gap-3">

                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                                    02
                                </div>

                                <div>

                                    <h2 class="font-black text-slate-900">
                                        Project Gallery
                                    </h2>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Add more screenshots to your project.
                                    </p>

                                </div>

                            </div>

                            <span
                                id="edit-image-count"
                                class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-black text-slate-500"
                            >
                                {{ $currentMedia->count() }} / 8 images
                            </span>

                        </div>

                    </div>


                    <div class="p-6 sm:p-8">

                        {{-- =================================================
                            CURRENT IMAGES
                        ================================================== --}}

                        @if($currentMedia->count())

                            <div>

                                <div class="mb-4">

                                    <h3 class="text-sm font-black text-slate-900">
                                        Current screenshots
                                    </h3>

                                    <p class="mt-1 text-xs text-slate-400">
                                        These images are already saved to your project.
                                    </p>

                                </div>


                                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

                                    @foreach($currentMedia as $index => $media)

                                        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                                            <div class="relative">

                                                <img
                                                    src="{{ asset('storage/' . $media->file_path) }}"
                                                    alt="{{ $media->caption ?: $project->title }}"
                                                    class="aspect-square w-full object-cover"
                                                >

                                                @if($index === 0)

                                                    <span class="absolute left-3 top-3 rounded-full bg-orange-500 px-2.5 py-1.5 text-[10px] font-black text-white shadow-sm">
                                                        COVER
                                                    </span>

                                                @endif

                                            </div>

                                            <div class="px-3 py-3">

                                                <p class="truncate text-xs font-bold text-slate-700">
                                                    {{ $media->file_name ?: 'Project image' }}
                                                </p>

                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                            </div>

                        @else

                            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">

                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-50 text-xl">
                                    🖼️
                                </div>

                                <p class="mt-4 font-black text-slate-900">
                                    No screenshots yet
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Add your first screenshots below.
                                </p>

                            </div>

                        @endif


                        {{-- =================================================
                            ADD NEW IMAGES
                        ================================================== --}}

                        <div class="mt-8 border-t border-slate-100 pt-8">

                            <div class="mb-4">

                                <h3 class="text-sm font-black text-slate-900">
                                    Add more screenshots
                                </h3>

                                <p class="mt-1 text-xs text-slate-400">
                                    Select multiple images or drag and drop them here.
                                </p>

                            </div>


                            {{-- IMPORTANT:
                                This is a LABEL, so clicking works even if JS fails. --}}
                            <label
                                for="edit-images"
                                id="edit-drop-zone"
                                class="group block cursor-pointer rounded-3xl border-2 border-dashed border-slate-200 bg-slate-50/70 p-8 text-center transition duration-200 hover:border-orange-300 hover:bg-orange-50/40 sm:p-10"
                            >

                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-100 text-orange-600 transition group-hover:scale-105">

                                    <svg
                                        class="h-7 w-7"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.8"
                                            d="M12 16V4m0 0L8 8m4-4l4 4M5 20h14a2 2 0 002-2v-1a2 2 0 00-2-2h-2m-10 0H5a2 2 0 00-2 2v1a2 2 0 002 2z"
                                        />
                                    </svg>

                                </div>


                                <p class="mt-4 font-black text-slate-900">
                                    Drop new screenshots here
                                </p>

                                <p
                                    id="edit-drop-message"
                                    class="mt-1 text-sm text-slate-500"
                                >
                                    Or click to browse your computer
                                </p>

                                <p class="mt-4 text-xs text-slate-400">
                                    JPG, PNG or WebP · Maximum 5 MB each · Maximum 8 total
                                </p>

                                {{-- Hidden input --}}
                                <input
                                    id="edit-images"
                                    type="file"
                                    name="images[]"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                    multiple
                                    class="sr-only"
                                >

                            </label>


                            {{-- =================================================
                                NEW IMAGE PREVIEW
                            ================================================== --}}

                            <div
                                id="edit-image-preview"
                                class="mt-6 hidden"
                            >

                                <div class="mb-4 flex items-center justify-between gap-3">

                                    <div>

                                        <h3 class="text-sm font-black text-slate-900">
                                            New screenshots
                                        </h3>

                                        <p class="mt-1 text-xs text-slate-400">
                                            These will be added when you save your changes.
                                        </p>

                                    </div>

                                    <button
                                        id="edit-clear-images"
                                        type="button"
                                        class="rounded-lg px-3 py-2 text-xs font-bold text-red-500 transition hover:bg-red-50"
                                    >
                                        Clear
                                    </button>

                                </div>


                                <div
                                    id="edit-image-grid"
                                    class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4"
                                ></div>

                            </div>

                        </div>

                    </div>

                </section>


                {{-- =====================================================
                     LINKS
                ====================================================== --}}

                <section class="roast-card overflow-hidden">

                    <div class="border-b border-slate-100 px-6 py-5 sm:px-8">

                        <div class="flex items-center gap-3">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                                03
                            </div>

                            <div>

                                <h2 class="font-black text-slate-900">
                                    Project Links
                                </h2>

                                <p class="mt-1 text-sm text-slate-500">
                                    Manage links associated with this project version.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="rounded-b-xl bg-orange-50 px-6 py-5 sm:px-8">

                        <p class="text-sm font-bold text-orange-800">
                            Version links are managed separately
                        </p>

                        <p class="mt-1 text-xs leading-5 text-orange-700">
                            Your current controller stores live and repository URLs on
                            project versions, not directly on the project itself.
                        </p>

                        @if($currentVersion)

                            <div class="mt-4 space-y-3">

                                @if($currentVersion->live_url)

                                    <div class="rounded-xl border border-orange-100 bg-white px-4 py-3">

                                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">
                                            Live Project
                                        </p>

                                        <a
                                            href="{{ $currentVersion->live_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="mt-1 block truncate text-sm font-bold text-orange-600 hover:text-orange-700"
                                        >
                                            {{ $currentVersion->live_url }}
                                        </a>

                                    </div>

                                @endif


                                @if($currentVersion->repository_url)

                                    <div class="rounded-xl border border-orange-100 bg-white px-4 py-3">

                                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">
                                            Repository
                                        </p>

                                        <a
                                            href="{{ $currentVersion->repository_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="mt-1 block truncate text-sm font-bold text-orange-600 hover:text-orange-700"
                                        >
                                            {{ $currentVersion->repository_url }}
                                        </a>

                                    </div>

                                @endif

                            </div>

                        @else

                            <p class="mt-2 text-xs text-orange-700">
                                No project version exists yet.
                            </p>

                        @endif

                    </div>

                </section>


                {{-- =====================================================
                     FEEDBACK REQUEST
                ====================================================== --}}

                <section class="roast-card overflow-hidden">

                    <div class="border-b border-slate-100 px-6 py-5 sm:px-8">

                        <div class="flex items-center gap-3">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                                04
                            </div>

                            <div>

                                <h2 class="font-black text-slate-900">
                                    Ask for Feedback
                                </h2>

                                <p class="mt-1 text-sm text-slate-500">
                                    Tell reviewers what you want them to focus on.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="p-6 sm:p-8">

                        <textarea
                            id="feedback_request"
                            name="feedback_request"
                            rows="4"
                            maxlength="5000"
                            placeholder="Example: Please focus on UI/UX, mobile responsiveness, navigation, and whether the overall experience feels intuitive."
                            class="w-full resize-y rounded-xl border-slate-200 bg-white px-4 py-3 text-sm leading-6 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                        >{{ old('feedback_request', $project->feedback_request) }}</textarea>


                        <div class="mt-3 flex flex-wrap gap-2">

                            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500">
                                UI / UX
                            </span>

                            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500">
                                Design
                            </span>

                            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500">
                                Usability
                            </span>

                            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500">
                                Overall experience
                            </span>

                        </div>

                    </div>

                </section>


                {{-- =====================================================
                     REVIEW CATEGORIES
                ====================================================== --}}

                <section class="roast-card overflow-hidden">

                    <div class="border-b border-slate-100 px-6 py-5 sm:px-8">

                        <div class="flex items-center gap-3">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                                05
                            </div>

                            <div>

                                <h2 class="font-black text-slate-900">
                                    Review Categories
                                </h2>

                                <p class="mt-1 text-sm text-slate-500">
                                    Choose the areas reviewers should rate.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="p-6 sm:p-8">

                        @if($reviewCategories->count())

                            <div class="grid gap-3 sm:grid-cols-2">

                                @foreach($reviewCategories as $reviewCategory)

                                    <label class="cursor-pointer">

                                        <input
                                            type="checkbox"
                                            name="review_category_ids[]"
                                            value="{{ $reviewCategory->id }}"
                                            class="peer sr-only"
                                            @checked(
                                                in_array(
                                                    $reviewCategory->id,
                                                    $selectedReviewCategories
                                                )
                                            )
                                        >

                                        <div class="rounded-2xl border border-slate-200 bg-white p-4 transition hover:border-orange-300 hover:bg-orange-50/50 peer-checked:border-orange-500 peer-checked:bg-orange-50">

                                            <div class="flex items-start gap-3">

                                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-xs font-black text-slate-500 peer-checked:bg-orange-100 peer-checked:text-orange-600">
                                                    ✓
                                                </div>

                                                <div class="min-w-0">

                                                    <p class="font-bold text-slate-900">
                                                        {{ $reviewCategory->name }}
                                                    </p>

                                                    @if($reviewCategory->description)

                                                        <p class="mt-1 text-xs leading-5 text-slate-500">
                                                            {{ $reviewCategory->description }}
                                                        </p>

                                                    @endif

                                                </div>

                                            </div>

                                        </div>

                                    </label>

                                @endforeach

                            </div>

                        @else

                            <div class="rounded-2xl bg-slate-50 p-5 text-center">

                                <p class="text-sm font-semibold text-slate-600">
                                    No review categories available.
                                </p>

                            </div>

                        @endif

                    </div>

                </section>


                {{-- =====================================================
                     TAGS
                ====================================================== --}}

                <section class="roast-card overflow-hidden">

                    <div class="border-b border-slate-100 px-6 py-5 sm:px-8">

                        <div class="flex items-center gap-3">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                                06
                            </div>

                            <div>

                                <h2 class="font-black text-slate-900">
                                    Tags
                                </h2>

                                <p class="mt-1 text-sm text-slate-500">
                                    Help people discover your project.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="p-6 sm:p-8">

                        @if($tags->count())

                            <div class="flex flex-wrap gap-3">

                                @foreach($tags as $tag)

                                    <label class="cursor-pointer">

                                        <input
                                            type="checkbox"
                                            name="tag_ids[]"
                                            value="{{ $tag->id }}"
                                            class="peer sr-only"
                                            @checked(
                                                in_array(
                                                    $tag->id,
                                                    $selectedTags
                                                )
                                            )
                                        >

                                        <span class="inline-flex items-center rounded-full border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-600 transition hover:border-orange-300 hover:bg-orange-50 peer-checked:border-orange-500 peer-checked:bg-orange-50 peer-checked:text-orange-700">

                                            #{{ $tag->name }}

                                        </span>

                                    </label>

                                @endforeach

                            </div>

                        @else

                            <p class="rounded-2xl bg-slate-50 px-5 py-4 text-sm text-slate-500">
                                No tags available.
                            </p>

                        @endif

                    </div>

                </section>


                {{-- =====================================================
                     VISIBILITY
                ====================================================== --}}

                <section class="roast-card overflow-hidden">

                    <div class="border-b border-slate-100 px-6 py-5 sm:px-8">

                        <div class="flex items-center gap-3">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                                07
                            </div>

                            <div>

                                <h2 class="font-black text-slate-900">
                                    Visibility
                                </h2>

                                <p class="mt-1 text-sm text-slate-500">
                                    Decide who can discover your project.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="grid gap-4 p-6 sm:grid-cols-2 sm:p-8">

                        {{-- PUBLIC --}}
                        <label class="cursor-pointer">

                            <input
                                type="radio"
                                name="visibility"
                                value="public"
                                class="peer sr-only"
                                @checked($selectedVisibility === 'public')
                            >

                            <div class="h-full rounded-2xl border border-slate-200 p-5 transition hover:border-orange-300 peer-checked:border-orange-500 peer-checked:bg-orange-50">

                                <div class="flex items-start gap-3">

                                    <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                        🌎
                                    </div>

                                    <div>

                                        <p class="font-black text-slate-900">
                                            Public
                                        </p>

                                        <p class="mt-1 text-sm leading-6 text-slate-500">
                                            Anyone in Roastora can discover, rate,
                                            and review your project after publishing.
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </label>


                        {{-- PRIVATE --}}
                        <label class="cursor-pointer">

                            <input
                                type="radio"
                                name="visibility"
                                value="private"
                                class="peer sr-only"
                                @checked($selectedVisibility === 'private')
                            >

                            <div class="h-full rounded-2xl border border-slate-200 p-5 transition hover:border-orange-300 peer-checked:border-orange-500 peer-checked:bg-orange-50">

                                <div class="flex items-start gap-3">

                                    <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                                        🔒
                                    </div>

                                    <div>

                                        <p class="font-black text-slate-900">
                                            Private
                                        </p>

                                        <p class="mt-1 text-sm leading-6 text-slate-500">
                                            Keep this project hidden from the public.
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </label>

                    </div>

                </section>


                {{-- =====================================================
                     PROJECT STATUS
                ====================================================== --}}

                <section class="roast-card overflow-hidden">

                    <div class="border-b border-slate-100 px-6 py-5 sm:px-8">

                        <div class="flex items-center gap-3">

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                                08
                            </div>

                            <div>

                                <h2 class="font-black text-slate-900">
                                    Project Status
                                </h2>

                                <p class="mt-1 text-sm text-slate-500">
                                    Your current publishing status.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="p-6 sm:p-8">

                        <div class="flex flex-col gap-4 rounded-2xl bg-slate-50 p-5 sm:flex-row sm:items-center sm:justify-between">

                            <div>

                                <p class="text-xs font-bold uppercase tracking-wide text-slate-400">
                                    Current status
                                </p>

                                <div class="mt-2 flex flex-wrap items-center gap-2">

                                    @if($project->status === 'published')

                                        <span class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-black text-emerald-700">
                                            Published
                                        </span>

                                    @elseif($project->status === 'archived')

                                        <span class="rounded-lg bg-slate-200 px-3 py-1.5 text-xs font-black text-slate-700">
                                            Archived
                                        </span>

                                    @else

                                        <span class="rounded-lg bg-orange-50 px-3 py-1.5 text-xs font-black text-orange-700">
                                            Draft
                                        </span>

                                    @endif


                                    @if($project->published_at)

                                        <span class="text-xs text-slate-400">
                                            Published {{ $project->published_at->diffForHumans() }}
                                        </span>

                                    @endif

                                </div>

                            </div>


                            <a
                                href="{{ route('creator.projects.show', $project) }}"
                                class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-100"
                            >
                                View Project
                            </a>

                        </div>

                    </div>

                </section>


                {{-- =====================================================
                     ACTIONS
                ====================================================== --}}

                <div class="flex flex-col-reverse gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <p class="max-w-xl text-xs leading-5 text-slate-400">
                        Saving changes will update your existing project.
                        Publishing status will not be changed here.
                    </p>


                    <div class="flex gap-3">

                        <a
                            href="{{ route('creator.projects.show', $project) }}"
                            class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-center text-sm font-bold text-slate-700 transition hover:bg-slate-50"
                        >
                            Cancel
                        </a>


                        <button
                            type="submit"
                            class="roast-button"
                        >
                            Save Changes
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>


<script>
    document.addEventListener('DOMContentLoaded', function () {

        const input = document.getElementById('edit-images');
        const dropZone = document.getElementById('edit-drop-zone');
        const dropMessage = document.getElementById('edit-drop-message');
        const preview = document.getElementById('edit-image-preview');
        const grid = document.getElementById('edit-image-grid');
        const clearButton = document.getElementById('edit-clear-images');
        const count = document.getElementById('edit-image-count');

        if (!input || !dropZone || !preview || !grid) {
            console.error('Gallery elements not found.');
            return;
        }

        const existingCount = {{ $currentMedia->count() }};
        const MAX_IMAGES = 8;
        const MAX_FILE_SIZE = 5 * 1024 * 1024;

        let selectedFiles = [];


        function fileKey(file) {
            return [
                file.name,
                file.size,
                file.lastModified
            ].join('_');
        }


        function isValidImage(file) {

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            return (
                allowedTypes.includes(file.type) &&
                file.size <= MAX_FILE_SIZE
            );
        }


        /*
        |--------------------------------------------------------------------------
        | IMPORTANT
        | Keep the actual File objects inside the input.
        |--------------------------------------------------------------------------
        */

        function syncInput() {

            const dataTransfer = new DataTransfer();

            selectedFiles.forEach(function (file) {
                dataTransfer.items.add(file);
            });

            input.files = dataTransfer.files;
        }


        function updateCounter() {

            const total =
                existingCount + selectedFiles.length;

            count.textContent =
                `${total} / ${MAX_IMAGES} images`;

            if (selectedFiles.length > 0) {
                preview.classList.remove('hidden');
            } else {
                preview.classList.add('hidden');
            }
        }


        function renderImages() {

            grid.innerHTML = '';

            selectedFiles.forEach(function (file, index) {

                const reader = new FileReader();

                reader.onload = function (event) {

                    const card = document.createElement('div');

                    card.className =
                        'group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm';

                    card.innerHTML = `
                        <div class="relative overflow-hidden">

                            <img
                                src="${event.target.result}"
                                alt="New screenshot ${index + 1}"
                                class="aspect-square w-full object-cover transition duration-300 group-hover:scale-105"
                            >

                            <span class="absolute left-3 top-3 rounded-full bg-emerald-500 px-2.5 py-1.5 text-[10px] font-black text-white shadow-sm">
                                NEW
                            </span>

                            <button
                                type="button"
                                data-index="${index}"
                                class="edit-remove-image absolute right-3 top-3 flex h-8 w-8 items-center justify-center rounded-full bg-slate-900/80 text-sm font-bold text-white backdrop-blur transition hover:bg-red-600"
                                title="Remove image"
                            >
                                ×
                            </button>

                        </div>

                        <div class="px-3 py-3">

                            <p class="truncate text-xs font-bold text-slate-700">
                                ${file.name}
                            </p>

                            <p class="mt-1 text-[11px] text-slate-400">
                                ${(file.size / 1024 / 1024).toFixed(2)} MB
                            </p>

                        </div>
                    `;

                    grid.appendChild(card);
                };

                reader.readAsDataURL(file);
            });

            updateCounter();
        }


        function addFiles(fileList) {

            const incomingFiles =
                Array.from(fileList);

            const availableSlots =
                MAX_IMAGES -
                existingCount -
                selectedFiles.length;


            if (availableSlots <= 0) {

                alert(
                    'This project already has the maximum of 8 images.'
                );

                return;
            }


            const validFiles = [];


            incomingFiles.forEach(function (file) {

                if (!isValidImage(file)) {
                    return;
                }


                const duplicate =
                    selectedFiles.some(function (existing) {

                        return (
                            fileKey(existing) ===
                            fileKey(file)
                        );

                    });


                if (!duplicate) {
                    validFiles.push(file);
                }

            });


            if (!validFiles.length) {

                alert(
                    'Please choose JPG, PNG, or WebP images under 5 MB.'
                );

                return;
            }


            selectedFiles = [
                ...selectedFiles,
                ...validFiles.slice(0, availableSlots)
            ];


            /*
            | IMPORTANT:
            | Do not clear input.value here.
            | The actual File objects must remain attached
            | to the form when it is submitted.
            */

            syncInput();

            renderImages();
        }


        /*
        |--------------------------------------------------------------------------
        | Allow selecting the same file again
        |--------------------------------------------------------------------------
        |
        | Instead of clearing the input AFTER selection,
        | clear it BEFORE the file picker opens.
        |
        */

        input.addEventListener('click', function () {
            this.value = '';
        });


        /*
        |--------------------------------------------------------------------------
        | Normal file selection
        |--------------------------------------------------------------------------
        */

        input.addEventListener('change', function (event) {

            addFiles(event.target.files);

        });


        /*
        |--------------------------------------------------------------------------
        | Drag & Drop
        |--------------------------------------------------------------------------
        */

        ['dragenter', 'dragover'].forEach(function (eventName) {

            dropZone.addEventListener(
                eventName,
                function (event) {

                    event.preventDefault();
                    event.stopPropagation();

                    dropZone.classList.add(
                        'border-orange-400',
                        'bg-orange-50'
                    );

                    if (dropMessage) {
                        dropMessage.textContent =
                            'Release to add your screenshots';
                    }

                }
            );

        });


        ['dragleave', 'drop'].forEach(function (eventName) {

            dropZone.addEventListener(
                eventName,
                function (event) {

                    event.preventDefault();
                    event.stopPropagation();

                    dropZone.classList.remove(
                        'border-orange-400',
                        'bg-orange-50'
                    );

                    if (dropMessage) {
                        dropMessage.textContent =
                            'Or click to browse your computer';
                    }

                }
            );

        });


        dropZone.addEventListener(
            'drop',
            function (event) {

                addFiles(
                    event.dataTransfer.files
                );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Remove newly selected image
        |--------------------------------------------------------------------------
        */

        grid.addEventListener(
            'click',
            function (event) {

                const button =
                    event.target.closest(
                        '.edit-remove-image'
                    );


                if (!button) {
                    return;
                }


                event.preventDefault();
                event.stopPropagation();


                const index =
                    Number(button.dataset.index);


                selectedFiles.splice(
                    index,
                    1
                );


                syncInput();

                renderImages();

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Clear newly selected images
        |--------------------------------------------------------------------------
        */

        if (clearButton) {

            clearButton.addEventListener(
                'click',
                function (event) {

                    event.preventDefault();

                    selectedFiles = [];

                    syncInput();

                    renderImages();

                }
            );

        }


        updateCounter();

    });
</script>

</x-app-layout>