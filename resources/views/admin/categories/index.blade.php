@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    <!-- Header -->
    <div>
        <h2 class="text-2xl font-black tracking-tight text-slate-900">
            Categories
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Manage the categories available when users create projects.
        </p>
    </div>

    <!-- Add Category -->
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <div class="mb-5">

            <h3 class="font-black text-slate-900">
                Add Category
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                New categories will automatically appear in the Create Project form.
            </p>

        </div>

        <form
            method="POST"
            action="{{ route('admin.categories.store') }}"
            class="grid gap-4 lg:grid-cols-[1fr_1fr_auto]"
        >

            @csrf

            <div>

                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Category Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    placeholder="e.g. Web Development"
                    class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-orange-500"
                >

            </div>

            <div>

                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Description
                </label>

                <input
                    type="text"
                    name="description"
                    value="{{ old('description') }}"
                    placeholder="Short category description"
                    class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-orange-500"
                >

            </div>

            <div class="flex items-end">

                <button
                    type="submit"
                    class="w-full rounded-xl bg-orange-500 px-5 py-3 text-sm font-bold text-white hover:bg-orange-600 lg:w-auto"
                >
                    + Add Category
                </button>

            </div>

        </form>

    </section>

    <!-- Categories -->
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5">

            <h3 class="font-black text-slate-900">
                Existing Categories
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Categories currently available to creators.
            </p>

        </div>

        <div class="divide-y divide-slate-100">

            @forelse($categories as $category)

                <div
                    x-data="{ editing: false }"
                    class="px-6 py-5"
                >

                    <!-- Normal View -->
                    <div
                        x-show="!editing"
                        class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
                    >

                        <div>

                            <div class="flex items-center gap-3">

                                <h4 class="font-bold text-slate-900">
                                    {{ $category->name }}
                                </h4>

                                <span class="rounded-lg bg-orange-50 px-2.5 py-1 text-xs font-bold text-orange-700">
                                    {{ $category->projects_count }}
                                    {{ Str::plural('project', $category->projects_count) }}
                                </span>

                            </div>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ $category->description ?: 'No description.' }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                Slug: {{ $category->slug }}
                            </p>

                        </div>

                        <div class="flex gap-2">

                            <button
                                type="button"
                                @click="editing = true"
                                class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50"
                            >
                                Edit
                            </button>

                            @if($category->projects_count === 0)

                                <form
                                    method="POST"
                                    action="{{ route('admin.categories.destroy', $category) }}"
                                    onsubmit="return confirm('Delete this category?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="rounded-lg px-3 py-2 text-xs font-bold text-red-600 hover:bg-red-50"
                                    >
                                        Delete
                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>

                    <!-- Edit View -->
                    <div
                        x-show="editing"
                        style="display: none;"
                    >

                        <form
                            method="POST"
                            action="{{ route('admin.categories.update', $category) }}"
                            class="space-y-4"
                        >

                            @csrf
                            @method('PUT')

                            <div class="grid gap-4 md:grid-cols-2">

                                <div>

                                    <label class="mb-2 block text-sm font-bold text-slate-700">
                                        Category Name
                                    </label>

                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ $category->name }}"
                                        required
                                        class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-orange-500"
                                    >

                                </div>

                                <div>

                                    <label class="mb-2 block text-sm font-bold text-slate-700">
                                        Description
                                    </label>

                                    <input
                                        type="text"
                                        name="description"
                                        value="{{ $category->description }}"
                                        class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-orange-500"
                                    >

                                </div>

                            </div>

                            <div class="flex gap-2">

                                <button
                                    type="submit"
                                    class="rounded-xl bg-orange-500 px-4 py-2.5 text-sm font-bold text-white hover:bg-orange-600"
                                >
                                    Save Changes
                                </button>

                                <button
                                    type="button"
                                    @click="editing = false"
                                    class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50"
                                >
                                    Cancel
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            @empty

                <div class="px-6 py-12 text-center">

                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-50 text-xl">
                        +
                    </div>

                    <p class="mt-4 font-bold text-slate-900">
                        No categories yet
                    </p>

                    <p class="mt-1 text-sm text-slate-500">
                        Add your first project category above.
                    </p>

                </div>

            @endforelse

        </div>

        @if($categories->hasPages())

            <div class="border-t border-slate-100 px-6 py-4">
                {{ $categories->links() }}
            </div>

        @endif

    </section>

</div>

@endsection