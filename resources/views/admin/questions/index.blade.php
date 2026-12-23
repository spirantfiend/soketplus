@extends('layouts.admin')

@section('page_title', 'Product Q&A Moderation')

@section('content')
<div class="space-y-6" x-data="{ answeringQuestion: null }">

    <!-- Header & KPIs -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Product Questions</h2>
            <p class="text-xs text-slate-500">Answer customer questions directly on product pages to boost conversion rates.</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-black uppercase text-slate-400">Total Questions</div>
            <div class="text-xl font-black text-slate-900">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-black uppercase text-emerald-600">Answered & Public</div>
            <div class="text-xl font-black text-emerald-600">{{ $stats['answered'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-black uppercase text-amber-600">Unanswered</div>
            <div class="text-xl font-black text-amber-600">{{ $stats['unanswered'] }}</div>
        </div>
    </div>

    <!-- Filters & Search Form -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row gap-3 items-center justify-between">
        <form method="GET" action="{{ route('admin.questions.index') }}" class="flex flex-wrap items-center gap-2 w-full">
            <div class="relative flex-1 min-w-[200px]">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Search questions or products..." 
                    class="w-full text-xs pl-8 pr-4 py-2 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500"
                >
                <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5"></i>
            </div>

            <select name="status" class="text-xs px-3 py-2 border border-slate-200 rounded-xl focus:outline-hidden">
                <option value="">All Statuses</option>
                <option value="unanswered" {{ request('status') === 'unanswered' ? 'selected' : '' }}>Unanswered</option>
                <option value="answered" {{ request('status') === 'answered' ? 'selected' : '' }}>Answered</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-slate-800 transition">
                Filter
            </button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.questions.index') }}" class="px-3 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Table of Questions -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <table class="w-full text-xs text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                <tr>
                    <th class="py-4 px-6">Product & Customer</th>
                    <th class="py-4 px-4 w-1/3">Question</th>
                    <th class="py-4 px-4 w-1/3">Your Answer</th>
                    <th class="py-4 px-4 text-center">Status</th>
                    <th class="py-4 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($questions as $q)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            @if($q->product)
                                <a href="{{ route('shop.show', $q->product->slug) }}" target="_blank" class="font-bold text-slate-900 hover:text-electric-600 flex items-center gap-1.5 mb-1.5 border-b border-slate-100 pb-1.5">
                                    <span class="truncate max-w-[150px]">{{ $q->product->name }}</span>
                                    <i data-lucide="external-link" class="w-3 h-3 text-slate-400"></i>
                                </a>
                            @endif
                            <div class="font-bold text-slate-700">{{ $q->customer_name ?: 'Anonymous' }}</div>
                            <div class="text-[10px] text-slate-400">{{ $q->customer_email ?: 'No email provided' }}</div>
                            <div class="text-[9px] text-slate-300 mt-1">{{ $q->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="py-4 px-4">
                            <p class="text-slate-800 font-medium leading-relaxed">{{ $q->question }}</p>
                        </td>
                        <td class="py-4 px-4">
                            @if($q->answer)
                                <p class="text-slate-600 leading-relaxed">{{ $q->answer }}</p>
                                <div class="text-[9px] text-slate-400 mt-1">Answered {{ $q->answered_at?->format('M d, Y H:i') }}</div>
                            @else
                                <span class="text-amber-500 italic font-medium">Awaiting Answer</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-center">
                            @if($q->is_approved && $q->answer)
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">Public</span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-500">Hidden</span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2">
                                <button 
                                    type="button" 
                                    @click="answeringQuestion = {{ json_encode($q) }}"
                                    class="p-1.5 rounded-lg border border-electric-200 text-electric-600 hover:bg-electric-50 transition"
                                    title="Reply to Question"
                                >
                                    <i data-lucide="message-square" class="w-4 h-4"></i>
                                </button>

                                <form action="{{ route('admin.questions.toggle', $q->id) }}" method="POST">
                                    @csrf
                                    <button 
                                        type="submit" 
                                        title="{{ $q->is_approved ? 'Hide from public' : 'Publish to product page' }}" 
                                        class="p-1.5 rounded-lg border {{ $q->is_approved ? 'border-amber-200 text-amber-600 hover:bg-amber-50' : 'border-emerald-200 text-emerald-600 hover:bg-emerald-50' }} transition"
                                    >
                                        <i data-lucide="{{ $q->is_approved ? 'eye-off' : 'eye' }}" class="w-4 h-4"></i>
                                    </button>
                                </form>

                                <form action="{{ route('admin.questions.destroy', $q->id) }}" method="POST" onsubmit="return confirm('Permanently delete this question?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete Question" class="p-1.5 rounded-lg border border-rose-200 text-rose-500 hover:bg-rose-50 transition">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400 text-xs">
                            No product questions found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($questions->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $questions->links() }}
            </div>
        @endif
    </div>

    <!-- Answer Modal -->
    <div x-show="answeringQuestion" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-5 shadow-2xl border border-slate-100" @click.away="answeringQuestion = null">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-sm font-black text-slate-900 flex items-center gap-2">
                    <i data-lucide="message-circle" class="w-4 h-4 text-electric-600"></i>
                    <span>Answer Customer Question</span>
                </h3>
                <button type="button" @click="answeringQuestion = null" class="p-1 text-slate-400 hover:text-slate-700">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="bg-slate-50 p-3 rounded-xl border border-slate-200 text-xs">
                <strong class="text-slate-700 block mb-1">Customer Asked:</strong>
                <p class="text-slate-900" x-text="answeringQuestion?.question"></p>
            </div>

            <form :action="'{{ url('admin/questions') }}/' + (answeringQuestion ? answeringQuestion.id : '') + '/answer'" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Your Answer *</label>
                    <textarea name="answer" rows="4" required class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500" placeholder="Type your official answer here..." x-text="answeringQuestion?.answer"></textarea>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_approved" id="edit_active" value="1" :checked="answeringQuestion?.is_approved || !answeringQuestion?.answer" class="w-4 h-4 rounded text-electric-600">
                    <label for="edit_active" class="text-xs font-bold text-slate-700">Publish this answer publicly</label>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="answeringQuestion = null" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-electric-600 text-white rounded-xl text-xs font-bold hover:bg-electric-700">Submit Answer</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
