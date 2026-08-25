@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    <div>
        <h2 class="text-2xl font-black tracking-tight text-slate-900">
            Reviews
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Monitor community feedback and remove inappropriate reviews.
        </p>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-slate-100">

                <thead class="bg-slate-50">

                    <tr>

                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Reviewer
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Score
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Comment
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

                @forelse($reviews as $review)

                    <tr class="hover:bg-slate-50">

                        <td class="px-6 py-5">

                            <p class="font-bold text-slate-900">
                                {{ $review->reviewer?->name ?? 'Unknown' }}
                            </p>

                            <p class="text-xs text-slate-500">
                                {{ $review->reviewer?->email }}
                            </p>

                        </td>

                        <td class="px-6 py-5">

                            <span class="inline-flex rounded-xl bg-orange-50 px-3 py-2 text-sm font-black text-orange-700">
                                {{ $review->overall_score }}/10
                            </span>

                        </td>

                        <td class="max-w-xl px-6 py-5">

                            <p class="line-clamp-3 text-sm leading-6 text-slate-600">
                                {{ $review->comment }}
                            </p>

                        </td>

                        <td class="px-6 py-5 text-sm text-slate-500">
                            {{ $review->created_at?->format('M d, Y') }}
                        </td>

                        <td class="px-6 py-5">

                            <div class="flex justify-end">

                                <form
                                    method="POST"
                                    action="{{ route('admin.reviews.destroy', $review) }}"
                                    onsubmit="return confirm('Delete this review?')"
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
                            No reviews found.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="border-t border-slate-100 px-6 py-4">
            {{ $reviews->links() }}
        </div>

    </div>

</div>

@endsection