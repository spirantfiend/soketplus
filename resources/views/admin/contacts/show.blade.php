@extends('layouts.admin')

@section('title', 'Inquiry #' . $contact->id . ' — ' . $contact->name)

@section('content')
<div class="space-y-6 max-w-5xl">

    <!-- Top Navigation & Action Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.contacts.index') }}" class="p-2 bg-white hover:bg-slate-50 text-slate-600 rounded-xl border border-slate-200 transition shadow-xs">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                        Inquiry #{{ $contact->id }}
                    </h1>
                    @if($contact->is_read)
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <i data-lucide="check" class="w-3 h-3"></i> Read
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span> Unread
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-400 mt-0.5">
                    Received {{ $contact->created_at->format('F d, Y \a\t h:i A') }} ({{ $contact->created_at->diffForHumans() }})
                </p>
            </div>
        </div>

        <!-- Quick Top Action Buttons -->
        <div class="flex items-center gap-2">
            <!-- Toggle Read/Unread Form -->
            <form action="{{ route('admin.contacts.toggle-read', $contact) }}" method="POST">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 bg-white hover:bg-slate-50 text-slate-700 rounded-xl border border-slate-200 text-xs font-bold transition shadow-xs cursor-pointer">
                    <i data-lucide="{{ $contact->is_read ? 'mail' : 'mail-open' }}" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>{{ $contact->is_read ? 'Mark Unread' : 'Mark Read' }}</span>
                </button>
            </form>

            <!-- Delete Form -->
            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this inquiry?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl border border-rose-200 text-xs font-bold transition cursor-pointer">
                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                    <span>Delete</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Alert -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 text-xs font-semibold flex items-center gap-2">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

        <!-- Left / Center: Message Content (2 cols) -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Message Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
                
                <!-- Subject & Meta -->
                <div class="border-b border-slate-100 pb-5 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-electric-50 text-electric-700 border border-electric-200">
                            {{ $contact->subject ?: 'General Inquiry' }}
                        </span>
                        @if($contact->replied_at)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <i data-lucide="check-check" class="w-3.5 h-3.5"></i>
                                <span>Replied on {{ $contact->replied_at->format('M d, Y') }}</span>
                            </span>
                        @endif
                    </div>
                    <h2 class="text-lg font-black text-slate-900 mt-2">
                        {{ $contact->subject ?: 'Submission from ' . $contact->name }}
                    </h2>
                </div>

                <!-- Message Body -->
                <div class="prose prose-slate max-w-none text-slate-800 text-sm leading-relaxed whitespace-pre-wrap font-sans bg-slate-50/70 p-5 rounded-2xl border border-slate-100">
{{ $contact->message }}
                </div>

                <!-- Fast Communication Shortcuts -->
                <div class="pt-2 border-t border-slate-100 flex flex-wrap items-center gap-3">
                    <!-- Email Reply -->
                    <a 
                        href="mailto:{{ $contact->email }}?subject={{ urlencode('Re: ' . ($contact->subject ?: 'Your inquiry with Soket Plus')) }}&body={{ urlencode("\n\n---\nOriginal Message from " . $contact->name . ":\n" . $contact->message) }}" 
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl text-xs font-bold transition shadow-xs"
                    >
                        <i data-lucide="reply" class="w-4 h-4"></i>
                        <span>Reply via Email</span>
                    </a>

                    <!-- WhatsApp Reply (if phone available) -->
                    @if($contact->phone)
                        <a 
                            href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->phone) }}?text={{ urlencode('Hello ' . $contact->name . ', thank you for contacting Soket Plus regarding: ' . ($contact->subject ?: 'your inquiry') . '.') }}" 
                            target="_blank" 
                            rel="noopener noreferrer" 
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition shadow-xs"
                        >
                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                            <span>Chat on WhatsApp</span>
                        </a>
                        <a 
                            href="tel:{{ $contact->phone }}" 
                            class="inline-flex items-center gap-1.5 px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition"
                        >
                            <i data-lucide="phone" class="w-3.5 h-3.5 text-slate-500"></i>
                            <span>Call {{ $contact->phone }}</span>
                        </a>
                    @endif
                </div>

            </div>

            <!-- Internal Staff Notes & Resolution Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i data-lucide="clipboard-list" class="w-4 h-4 text-electric-600"></i>
                        <h3 class="text-sm font-black text-slate-900">Internal Staff Notes</h3>
                    </div>
                    <span class="text-[11px] text-slate-400">Visible only to admin team</span>
                </div>

                <form action="{{ route('admin.contacts.notes', $contact) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <textarea 
                            name="admin_notes" 
                            rows="3" 
                            placeholder="Add notes about customer follow-up, quotation sent, call logs..." 
                            class="w-full bg-slate-50 border border-slate-200 focus:bg-white focus:border-electric-600 focus:ring-1 focus:ring-electric-100 rounded-xl p-3 text-xs text-slate-900 placeholder-slate-400 transition"
                        >{{ old('admin_notes', $contact->admin_notes) }}</textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                        <label class="flex items-center gap-2 cursor-pointer text-xs text-slate-700">
                            <input 
                                type="checkbox" 
                                name="mark_replied" 
                                value="1" 
                                {{ $contact->replied_at ? 'checked' : '' }} 
                                class="rounded border-slate-300 text-electric-600 focus:ring-electric-500 w-4 h-4"
                            >
                            <span class="font-bold">Mark as Replied / Resolved</span>
                        </label>

                        <button 
                            type="submit" 
                            class="w-full sm:w-auto px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition cursor-pointer"
                        >
                            Save Notes
                        </button>
                    </div>
                </form>
            </div>

        </div>

        <!-- Right: Sender Profile & Metadata (1 col) -->
        <div class="space-y-6">

            <!-- Sender Information Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-5">
                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Sender Profile</div>

                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-electric-100 text-electric-700 flex items-center justify-center font-black text-lg">
                        {{ strtoupper(substr($contact->name, 0, 1)) }}
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900">{{ $contact->name }}</h4>
                        <span class="text-xs text-slate-500">Website Visitor</span>
                    </div>
                </div>

                <div class="space-y-3 pt-2 border-t border-slate-100 text-xs">
                    <!-- Email -->
                    <div class="space-y-0.5">
                        <div class="text-[10px] font-bold text-slate-400 uppercase">Email Address</div>
                        <a href="mailto:{{ $contact->email }}" class="text-electric-600 hover:underline font-medium break-all flex items-center gap-1.5">
                            <i data-lucide="mail" class="w-3.5 h-3.5 text-slate-400 shrink-0"></i>
                            <span>{{ $contact->email }}</span>
                        </a>
                    </div>

                    <!-- Phone -->
                    <div class="space-y-0.5">
                        <div class="text-[10px] font-bold text-slate-400 uppercase">Phone Number</div>
                        @if($contact->phone)
                            <div class="flex items-center gap-2">
                                <a href="tel:{{ $contact->phone }}" class="text-slate-800 hover:text-electric-600 font-mono font-bold">
                                    {{ $contact->phone }}
                                </a>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->phone) }}" target="_blank" class="text-emerald-600 hover:text-emerald-700" title="WhatsApp">
                                    <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
                                </a>
                            </div>
                        @else
                            <span class="text-slate-400 italic">Not provided</span>
                        @endif
                    </div>

                    <!-- IP Address -->
                    <div class="space-y-0.5">
                        <div class="text-[10px] font-bold text-slate-400 uppercase">Client IP Address</div>
                        <span class="font-mono text-slate-600 text-[11px]">{{ $contact->ip_address ?: 'Not recorded' }}</span>
                    </div>

                    <!-- Submitted At -->
                    <div class="space-y-0.5">
                        <div class="text-[10px] font-bold text-slate-400 uppercase">Date & Time</div>
                        <span class="text-slate-700">{{ $contact->created_at->format('M d, Y — h:i A') }}</span>
                    </div>
                </div>

            </div>

            <!-- Quick Guidelines -->
            <div class="bg-slate-900 text-white rounded-3xl p-6 space-y-3 shadow-lg">
                <div class="flex items-center gap-2 text-flare-400 text-xs font-black uppercase tracking-wider">
                    <i data-lucide="shield-alert" class="w-4 h-4"></i>
                    <span>Response Protocol</span>
                </div>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Soket Plus service standard guarantees official response to electrical contractor RFPs and customer inquiries within <strong>24 business hours</strong>.
                </p>
            </div>

        </div>

    </div>

</div>
@endsection
