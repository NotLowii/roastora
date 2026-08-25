@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    <div>
        <h2 class="text-2xl font-black tracking-tight text-slate-900">
            Projects
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Manage projects submitted by the Roastora community.
        </p>
    </div>

    <!-- Filters -->
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">

        <form method="GET" class="grid gap-3 md:grid-cols-[1fr_180px_auto]">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Search projects..."
                class="rounded-xl border-slate-200 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500"
            >

            <input
                type="text"
                name="status"
                value="{{ $status }}"
                placeholder="Status"
                class="rounded-xl border-slate-200 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500"
            >

            <button
                type="submit"
                class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-white hover:bg-slate-800"
            >
                Search
            </button>

        </form>

    </div>

    <!-- Projects -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-slate-100">

                <thead class="bg-slate-50">

                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Project
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Owner
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Status
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Created
                        </th>

                        <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                            Actions
                        </th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100">

                @forelse($projects as $project)

                    <tr class="hover:bg-slate-50">

                        <td class="px-6 py-5">

                            <p class="font-bold text-slate-900">
                                {{ $project->title }}
                            </p>

                            <p class="mt-1 max-w-md truncate text-sm text-slate-500">
                                {{ $project->description }}
                            </p>

                        </td>

                        <td class="px-6 py-5">
                            <p class="font-semibold text-slate-900">
                                {{ $project->owner?->name ?? 'Unknown' }}
                            </p>

                            <p class="text-xs text-slate-500">
                                {{ $project->owner?->email }}
                            </p>
                        </td>

                        <td class="px-6 py-5">

                            <form
                                method="POST"
                                action="{{ route('admin.projects.status', $project) }}"
                            >
                                @csrf
                                @method('PATCH')

                                <input
                                    type="text"
                                    name="status"
                                    value="{{ $project->status }}"
                                    onchange="this.form.submit()"
                                    class="w-32 rounded-lg border-slate-200 px-3 py-2 text-xs font-bold focus:border-orange-500 focus:ring-orange-500"
                                >

                            </form>

                        </td>

                        <td class="px-6 py-5 text-sm text-slate-500">
                            {{ $project->created_at?->format('M d, Y') }}
                        </td>

                        <td class="px-6 py-5">

                            <div class="flex justify-end">

                                <form
                                    method="POST"
                                    action="{{ route('admin.projects.destroy', $project) }}"
                                    onsubmit="return confirm('Delete this project? This action cannot be undone.')"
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

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">
                            No projects found.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="border-t border-slate-100 px-6 py-4">
            {{ $projects->links() }}
        </div>

    </div>

</div>

@endsection