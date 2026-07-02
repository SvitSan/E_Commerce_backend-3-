@extends('layouts.app')

@section('title', 'Notifications')
@section('page_title', 'Notifications')

@section('content')
<div class="space-y-6">
    <div class="tech-panel p-6 md:p-8">
        <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">Activity</p>
                <h2 class="mt-1 text-2xl font-bold text-white">Recent Notifications</h2>
            </div>
            <span class="text-sm text-slate-400">{{ number_format($notifications->total()) }} total</span>
        </div>

        <div class="space-y-3">
            @forelse($notifications as $notification)
                <div class="rounded-2xl border border-white/5 bg-white/5 p-4 transition hover:border-cyan-400/25 hover:bg-white/10">
                    <div class="flex items-start gap-4">
                        <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl border border-cyan-500/20 bg-cyan-500/10 text-cyan-300">
                            <i class="fas fa-bell"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-semibold text-white">{{ $notification->title }}</h3>
                                @if(! $notification->is_read)
                                    <span class="rounded-full border border-cyan-400/20 bg-cyan-400/10 px-2 py-0.5 text-xs font-semibold text-cyan-300">Unread</span>
                                @endif
                            </div>
                            <p class="mt-1 text-sm leading-6 text-slate-400">{{ $notification->message }}</p>
                            <div class="mt-3 flex flex-wrap gap-3 text-xs text-slate-500">
                                <span>{{ $notification->created_at->diffForHumans() }}</span>
                                @if($notification->user)
                                    <span>{{ $notification->user->name }}</span>
                                @endif
                                <span>{{ str_replace('_', ' ', ucfirst($notification->type)) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-white/10 bg-white/5 p-10 text-center">
                    <i class="fas fa-bell-slash text-3xl text-slate-500"></i>
                    <p class="mt-3 text-sm text-slate-400">No notifications yet.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    </div>
</div>
@endsection
