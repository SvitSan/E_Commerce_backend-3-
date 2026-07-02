@extends('layouts.app')

@section('page_title', 'Users')

@section('content')
<div class="fade-in space-y-6">
    <!-- Header -->
    <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">MANAGEMENT</p>
                <h1 class="mt-1 text-3xl font-bold text-white">Users Management</h1>
                <p class="mt-1 text-slate-400">Manage user accounts and permissions</p>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="tech-table tech-card-hover">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">User</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Email</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Role</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Joined</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-white">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse($users as $user)
                    <tr class="transition hover:bg-white/5">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-500 to-violet-600 text-sm font-bold text-white">
                                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                </div>
                                <span class="font-semibold text-white">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-400">{{ $user->email }}</td>
                        <td class="px-6 py-4">
                            <span class="badge {{ $user->role === 'admin' ? 'badge--warning' : 'badge--info' }}">
                                {{ ucfirst($user->role ?? 'customer') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-400">{{ $user->created_at?->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('users.show', $user) }}" class="inline-flex items-center gap-2 rounded-xl bg-cyan-500/10 px-3 py-1.5 text-xs font-semibold text-cyan-300 border border-cyan-500/20 transition hover:bg-cyan-500/20">
                                    <i class="fas fa-eye"></i>
                                    View
                                </a>
                                <a href="{{ route('users.edit', $user) }}" class="inline-flex items-center gap-2 rounded-xl bg-cyan-500/10 px-3 py-1.5 text-xs font-semibold text-cyan-300 border border-cyan-500/20 transition hover:bg-cyan-500/20">
                                    <i class="fas fa-edit"></i>
                                    Edit
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12">
                            <div class="tech-empty-state p-12 text-center">
                                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-white/5 text-slate-400 border border-white/10">
                                    <i class="fas fa-users text-2xl"></i>
                                </div>
                                <p class="font-semibold text-white">No users found</p>
                                <p class="mt-1 text-sm text-slate-400">Users will appear here once registered</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection