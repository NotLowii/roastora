@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <h2 class="text-2xl font-black tracking-tight text-slate-900">
                Users
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Manage Roastora accounts and user roles.
            </p>
        </div>

    </div>

    <!-- Filters -->
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">

        <form method="GET" class="grid gap-3 md:grid-cols-[1fr_180px_auto]">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Search name or email..."
                class="rounded-xl border-slate-200 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500"
            >

            <select
                name="role"
                class="rounded-xl border-slate-200 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500"
            >
                <option value="">All Roles</option>
                <option value="admin" @selected($role === 'admin')>Admin</option>
                <option value="creator" @selected($role === 'creator')>Creator</option>
                <option value="reviewer" @selected($role === 'reviewer')>Reviewer</option>
                <option value="user" @selected($role === 'user')>User</option>
            </select>

            <button
                type="submit"
                class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-white hover:bg-slate-800"
            >
                Search
            </button>

        </form>

    </div>

    <!-- Table -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-slate-100">

                <thead class="bg-slate-50">

                    <tr>

                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            User
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Role
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Joined
                        </th>

                        <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100">

                @forelse($users as $user)

                    <tr class="hover:bg-slate-50">

                        <td class="px-6 py-5">

                            <div class="flex items-center gap-3">

                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 font-black text-orange-700">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>

                                <div>

                                    <p class="font-bold text-slate-900">
                                        {{ $user->name }}
                                    </p>

                                    <p class="text-sm text-slate-500">
                                        {{ $user->email }}
                                    </p>

                                </div>

                            </div>

                        </td>

                        <td class="px-6 py-5">

                            <form
                                method="POST"
                                action="{{ route('admin.users.role', $user) }}"
                                class="flex items-center gap-2"
                            >
                                @csrf
                                @method('PATCH')

                                <select
                                    name="role"
                                    onchange="this.form.submit()"
                                    class="rounded-lg border-slate-200 bg-white px-3 py-2 text-xs font-bold focus:border-orange-500 focus:ring-orange-500"
                                >
                                    <option value="admin" @selected($user->role === 'admin')>Admin</option>
                                    <option value="creator" @selected($user->role === 'creator')>Creator</option>
                                    <option value="reviewer" @selected($user->role === 'reviewer')>Reviewer</option>
                                    <option value="user" @selected($user->role === 'user')>User</option>
                                </select>

                            </form>

                        </td>

                        <td class="px-6 py-5 text-sm text-slate-500">
                            {{ $user->created_at?->format('M d, Y') }}
                        </td>

                        <td class="px-6 py-5">

                            @if($user->id !== Auth::id())

                                <form
                                    method="POST"
                                    action="{{ route('admin.users.destroy', $user) }}"
                                    onsubmit="return confirm('Delete this user? This action cannot be undone.')"
                                    class="flex justify-end"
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

                            @else

                                <span class="text-xs font-bold text-slate-400">
                                    Current account
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-sm text-slate-500">
                            No users found.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="border-t border-slate-100 px-6 py-4">
            {{ $users->links() }}
        </div>

    </div>

</div>

@endsection