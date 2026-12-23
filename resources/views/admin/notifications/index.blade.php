@extends('layouts.admin')

@section('title', 'Admin Notifications — Soket Plus')
@section('page_title', 'System Notifications')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-black text-slate-900">All Notifications</h2>
        @if(Auth::guard('admin')->user()->unreadNotifications->count() > 0)
        <form action="{{ route('admin.notifications.markAllAsRead') }}" method="POST">
            @csrf
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded-xl text-xs font-bold hover:bg-slate-900 transition">
                Mark All as Read
            </button>
        </form>
        @endif
    </div>

    @if($notifications->count() > 0)
        <div class="space-y-4">
            @foreach($notifications as $notification)
                <div class="p-4 rounded-2xl border flex gap-4 {{ $notification->read_at ? 'bg-white border-slate-200' : 'bg-slate-50 border-electric-200 shadow-sm' }}">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 
                        @if($notification->data['type'] == 'success') bg-emerald-100 text-emerald-600
                        @elseif($notification->data['type'] == 'error') bg-rose-100 text-rose-600
                        @elseif($notification->data['type'] == 'warning') bg-amber-100 text-amber-600
                        @else bg-electric-100 text-electric-600 @endif
                    ">
                        <i data-lucide="{{ $notification->data['icon'] ?? 'bell' }}" class="w-5 h-5"></i>
                    </div>
                    <div class="flex-1 flex flex-col justify-center">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h4 class="text-sm font-bold {{ $notification->read_at ? 'text-slate-700' : 'text-slate-900' }}">{{ $notification->data['title'] }}</h4>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $notification->data['message'] }}</p>
                            </div>
                            <div class="text-right shrink-0 space-y-2">
                                <div class="text-[10px] font-medium text-slate-400">{{ $notification->created_at->diffForHumans() }}</div>
                                @if(!$notification->read_at)
                                    <form action="{{ route('admin.notifications.read', $notification->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-[10px] font-bold text-electric-600 hover:text-electric-700">Mark as Read</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                        @if(!empty($notification->data['url']))
                            <div class="mt-2">
                                <a href="{{ $notification->data['url'] }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-electric-600 hover:text-electric-700">
                                    View Action <i data-lucide="chevron-right" class="w-3 h-3"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        
        @if($notifications->hasPages())
            <div class="mt-6">
                {{ $notifications->links() }}
            </div>
        @endif
    @else
        <div class="text-center py-12 text-slate-500 bg-white rounded-3xl border border-slate-200">
            <i data-lucide="bell-off" class="w-12 h-12 mx-auto text-slate-300 mb-3"></i>
            <p class="text-sm font-bold text-slate-700">No Notifications</p>
            <p class="text-xs text-slate-500 mt-1">You are all caught up! There are no system notifications right now.</p>
        </div>
    @endif
</div>
@endsection
