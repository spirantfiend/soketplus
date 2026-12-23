@extends('layouts.admin')

@section('title', 'Contact Submissions & Inquiries')

@section('content')
<div class="space-y-6">

    <!-- Header & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">Contact Submissions</h1>
                @if($stats['unread'] > 0)
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-500 text-white animate-pulse">
                        {{ $stats['unread'] }} Unread
                    </span>
                @endif
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Messages, contractor inquiries, and support tickets submitted through the website contact form.
            </p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('contact') }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl border border-slate-200 transition shadow-xs">
                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                <span>View Contact Page</span>
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <!-- Total Inquiries -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total</span>
                <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                    <i data-lucide="inbox" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-slate-900 mt-2">{{ number_format($stats['total']) }}</div>
            <div class="text-[11px] text-slate-400 mt-1">All time submissions</div>
        </div>

        <!-- Unread Messages -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-rose-500 uppercase tracking-wider">Unread</span>
                <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                    <i data-lucide="mail-warning" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-rose-600 mt-2">{{ number_format($stats['unread']) }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Requires staff attention</div>
        </div>

        <!-- Read / Handled -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Processed</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="mail-check" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-emerald-600 mt-2">{{ number_format($stats['read']) }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Reviewed or replied</div>
        </div>

        <!-- Today's Inquiries -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-electric-600 uppercase tracking-wider">Today</span>
                <div class="w-8 h-8 rounded-lg bg-electric-50 text-electric-600 flex items-center justify-center">
                    <i data-lucide="calendar" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-electric-600 mt-2">{{ number_format($stats['today']) }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Submitted today</div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('admin.contacts.index') }}" class="flex flex-col md:flex-row items-center gap-3">
            
            <!-- Search Input -->
            <div class="relative flex-1 w-full">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Search by name, email, phone, or keywords..." 
                    class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-electric-600 focus:ring-1 focus:ring-electric-100 rounded-xl pl-9 pr-4 py-2 text-xs text-slate-900 placeholder-slate-400"
                >
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                </div>
            </div>

            <!-- Status Tabs -->
            <div class="flex items-center gap-1.5 w-full md:w-auto">
                <a href="{{ route('admin.contacts.index', array_merge(request()->except('status', 'page'), [])) }}" class="px-3 py-2 rounded-xl text-xs font-bold transition {{ !request()->filled('status') ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    All
                </a>
                <a href="{{ route('admin.contacts.index', array_merge(request()->except('status', 'page'), ['status' => 'unread'])) }}" class="px-3 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 {{ request('status') === 'unread' ? 'bg-rose-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    <span>Unread</span>
                    @if($stats['unread'] > 0)
                        <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-rose-200 text-rose-800 font-extrabold">{{ $stats['unread'] }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.contacts.index', array_merge(request()->except('status', 'page'), ['status' => 'read'])) }}" class="px-3 py-2 rounded-xl text-xs font-bold transition {{ request('status') === 'read' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Read
                </a>
            </div>

            <button type="submit" class="w-full md:w-auto px-4 py-2 bg-electric-600 hover:bg-electric-700 text-white text-xs font-bold rounded-xl transition cursor-pointer">
                Filter
            </button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.contacts.index') }}" class="w-full md:w-auto px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition text-center">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Contact Submissions Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-black uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">Status</th>
                        <th class="py-3.5 px-4">Sender</th>
                        <th class="py-3.5 px-4">Subject & Message Preview</th>
                        <th class="py-3.5 px-4">Date</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($contacts as $contact)
                        <tr class="hover:bg-slate-50/80 transition {{ !$contact->is_read ? 'bg-rose-50/20 font-semibold' : '' }}">
                            
                            <!-- Status Indicator -->
                            <td class="py-3.5 px-4 text-center">
                                @if(!$contact->is_read)
                                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-rose-500 ring-4 ring-rose-100" title="Unread Message"></span>
                                @else
                                    <i data-lucide="check" class="w-4 h-4 text-slate-400 mx-auto" title="Read"></i>
                                @endif
                            </td>

                            <!-- Sender Info -->
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $contact->name }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5 space-y-0.5">
                                    <div class="flex items-center gap-1">
                                        <i data-lucide="mail" class="w-3 h-3 text-slate-400"></i>
                                        <a href="mailto:{{ $contact->email }}" class="hover:text-electric-600 transition">{{ $contact->email }}</a>
                                    </div>
                                    @if($contact->phone)
                                        <div class="flex items-center gap-1 text-slate-600">
                                            <i data-lucide="phone" class="w-3 h-3 text-slate-400"></i>
                                            <a href="tel:{{ $contact->phone }}" class="hover:text-electric-600 transition font-mono">{{ $contact->phone }}</a>
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->phone) }}" target="_blank" rel="noopener noreferrer" class="ml-1 text-emerald-600 hover:text-emerald-700" title="Chat on WhatsApp">
                                                <i data-lucide="message-circle" class="w-3 h-3"></i>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <!-- Subject & Message Preview -->
                            <td class="py-3.5 px-4 max-w-md">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold {{ $contact->subject ? 'bg-electric-50 text-electric-700 border border-electric-200' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $contact->subject ?: 'General Inquiry' }}
                                    </span>
                                    @if($contact->replied_at)
                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <i data-lucide="check-check" class="w-3 h-3"></i> Replied
                                        </span>
                                    @endif
                                </div>
                                <div class="text-xs text-slate-600 mt-1 line-clamp-2 leading-relaxed">
                                    {{ $contact->message }}
                                </div>
                            </td>

                            <!-- Date & Time -->
                            <td class="py-3.5 px-4 whitespace-nowrap text-slate-500">
                                <div class="font-medium text-slate-800">{{ $contact->created_at->format('M d, Y') }}</div>
                                <div class="text-[11px] text-slate-400">{{ $contact->created_at->format('h:i A') }}</div>
                                <div class="text-[10px] text-slate-400 mt-0.5">{{ $contact->created_at->diffForHumans() }}</div>
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <!-- View Details -->
                                    <a href="{{ route('admin.contacts.show', $contact) }}" class="p-1.5 text-slate-600 hover:text-electric-600 hover:bg-slate-100 rounded-lg transition" title="View Message">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>

                                    <!-- Toggle Read/Unread Form -->
                                    <form action="{{ route('admin.contacts.toggle-read', $contact) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="p-1.5 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition cursor-pointer" title="{{ $contact->is_read ? 'Mark as Unread' : 'Mark as Read' }}">
                                            <i data-lucide="{{ $contact->is_read ? 'mail' : 'mail-open' }}" class="w-4 h-4"></i>
                                        </button>
                                    </form>

                                    <!-- Delete Form -->
                                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this submission?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer" title="Delete">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                    <i data-lucide="inbox" class="w-6 h-6"></i>
                                </div>
                                <div class="font-bold text-slate-700">No contact submissions found</div>
                                <p class="text-xs text-slate-400 mt-1">There are no inquiries matching your filter criteria.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($contacts->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $contacts->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
