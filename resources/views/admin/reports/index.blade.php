@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    <div>
        <h2 class="text-2xl font-black tracking-tight text-slate-900">
            Reports
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Review reported users, projects, and reviews.
        </p>
    </div>

    <!-- Filters -->
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">

        <form method="GET" class="flex flex-col gap-3 sm:flex-row">

            <select
                name="status"
                class="rounded-xl border-slate-200 text-sm focus:border-orange-500 focus:ring-orange-500"
            >
                <option value="">All Reports</option>
                <option value="pending" @selected($status === 'pending')>
                    Pending
                </option>
                <option value="reviewing" @selected($status === 'reviewing')>
                    Reviewing
                </option>
                <option value="resolved" @selected($status === 'resolved')>
                    Resolved
                </option>
                <option value="dismissed" @selected($status === 'dismissed')>
                    Dismissed
                </option>
            </select>

            <button
                type="submit"
                class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-white hover:bg-slate-800"
            >
                Filter
            </button>

        </form>

    </div>

    <!-- Reports -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-slate-100">

                <thead class="bg-slate-50">

                    <tr>

                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Reporter
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Target
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Reason
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Status
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Date
                        </th>

                        <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100">

                @forelse($reports as $report)

                    <tr class="hover:bg-slate-50">

                        <!-- Reporter -->
                        <td class="px-6 py-5">

                            <p class="font-bold text-slate-900">
                                {{ $report->reporter_name ?? 'Unknown' }}
                            </p>

                            <p class="text-xs text-slate-500">
                                {{ $report->reporter_email }}
                            </p>

                        </td>

                        <!-- Target -->
                        <td class="px-6 py-5">

                            <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold uppercase text-slate-600">
                                {{ $report->target_type }}
                            </span>

                            <p class="mt-1 text-xs text-slate-500">
                                ID: {{ $report->target_id }}
                            </p>

                        </td>

                        <!-- Reason -->
                        <td class="px-6 py-5">

                            <p class="font-bold capitalize text-slate-900">
                                {{ str_replace('_', ' ', $report->reason) }}
                            </p>

                            @if($report->description)

                                <p class="mt-1 max-w-xs truncate text-xs text-slate-500">
                                    {{ $report->description }}
                                </p>

                            @endif

                        </td>

                        <!-- Status -->
                        <td class="px-6 py-5">

                            <form
                                method="POST"
                                action="{{ route('admin.reports.status', $report->id) }}"
                            >
                                @csrf
                                @method('PATCH')

                                <select
                                    name="status"
                                    onchange="this.form.submit()"
                                    class="rounded-lg border-slate-200 px-3 py-2 text-xs font-bold
                                    @if($report->status === 'pending')
                                        bg-amber-50 text-amber-700
                                    @elseif($report->status === 'reviewing')
                                        bg-blue-50 text-blue-700
                                    @elseif($report->status === 'resolved')
                                        bg-emerald-50 text-emerald-700
                                    @else
                                        bg-slate-100 text-slate-600
                                    @endif
                                    focus:border-orange-500 focus:ring-orange-500"
                                >

                                    <option value="pending" @selected($report->status === 'pending')}>
                                        Pending
                                    </option>

                                    <option value="reviewing" @selected($report->status === 'reviewing')}>
                                        Reviewing
                                    </option>

                                    <option value="resolved" @selected($report->status === 'resolved')}>
                                        Resolved
                                    </option>

                                    <option value="dismissed" @selected($report->status === 'dismissed')}>
                                        Dismissed
                                    </option>

                                </select>

                            </form>

                        </td>

                        <!-- Date -->
                        <td class="px-6 py-5 text-sm text-slate-500">
                            {{ \Carbon\Carbon::parse($report->created_at)->format('M d, Y') }}
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-5">

                            <div class="flex justify-end">

                                <form
                                    method="POST"
                                    action="{{ route('admin.reports.destroy', $report->id) }}"
                                    onsubmit="return confirm('Remove this report?')"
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

                        <td colspan="6" class="px-6 py-12 text-center">

                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">
                                ✓
                            </div>

                            <p class="mt-3 font-bold text-slate-900">
                                No reports found
                            </p>

                            <p class="mt-1 text-sm text-slate-500">
                                Your moderation queue is clear.
                            </p>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="border-t border-slate-100 px-6 py-4">
            {{ $reports->links() }}
        </div>

    </div>

</div>

@endsection