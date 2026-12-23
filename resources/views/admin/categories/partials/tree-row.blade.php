@props(['categories', 'level' => 0])

@foreach($categories as $category)
    <tr class="hover:bg-slate-50/90 transition group">
        <!-- Name & Hierarchy Indentation -->
        <td class="py-3.5 px-6">
            <div class="flex items-center gap-2" style="padding-left: {{ $level * 24 }}px;">
                @if($level > 0)
                    <div class="text-slate-300 font-mono text-xs select-none">&bull;&mdash;</div>
                @endif

                <!-- Image / Icon Preview -->
                <div class="w-8 h-8 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center overflow-hidden flex-shrink-0">
                    @if($category->image)
                        <img loading="lazy" src="{{ asset($category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                    @elseif($category->icon)
                        <i data-lucide="{{ $category->icon }}" class="w-4 h-4 text-electric-600"></i>
                    @else
                        <i data-lucide="{{ $level === 0 ? 'folder' : 'corner-down-right' }}" class="w-4 h-4 text-slate-400"></i>
                    @endif
                </div>

                <div>
                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="font-bold text-slate-900 hover:text-electric-600 transition flex items-center gap-1.5">
                        <span>{{ $category->name }}</span>
                        @if($level === 0)
                            <span class="text-[9px] uppercase px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 font-extrabold tracking-wider">Root</span>
                        @else
                            <span class="text-[9px] uppercase px-1.5 py-0.5 rounded bg-blue-50 text-blue-600 font-extrabold tracking-wider">L{{ $level }}</span>
                        @endif
                    </a>
                    <div class="text-[10px] text-slate-400 font-mono">
                        /{{ $category->slug }}
                    </div>
                </div>
            </div>
        </td>

        <!-- Parent Category Badge -->
        <td class="py-3.5 px-4 text-slate-500">
            @if(isset($parentName))
                <span class="text-slate-700 font-semibold">{{ $parentName }}</span>
            @elseif($category->relationLoaded('parent') && $category->parent)
                <span class="text-slate-700 font-semibold">{{ $category->parent->name }}</span>
            @else
                <span class="text-slate-400 italic">None (Root)</span>
            @endif
        </td>

        <!-- Products Count -->
        <td class="py-3.5 px-4">
            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-black {{ $category->products_count > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-400' }}">
                <i data-lucide="package" class="w-3 h-3"></i>
                <span>{{ $category->products_count }}</span>
            </span>
        </td>

        <!-- Subcategories Direct Count -->
        <td class="py-3.5 px-4 text-slate-600 font-semibold">
            @if($category->childrenRecursive->count() > 0)
                <span class="text-indigo-600 font-bold bg-indigo-50 px-2 py-0.5 rounded-lg border border-indigo-100">
                    {{ $category->childrenRecursive->count() }} sub
                </span>
            @else
                <span class="text-slate-300">&mdash;</span>
            @endif
        </td>

        <!-- Sort Order -->
        <td class="py-3.5 px-4 font-mono text-slate-500">
            {{ $category->display_order }}
        </td>

        <!-- Status & Badges -->
        <td class="py-3.5 px-4">
            <div class="flex items-center gap-1.5">
                @if($category->is_active)
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Active
                    </span>
                @else
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-slate-100 text-slate-500 border border-slate-200">
                        Draft
                    </span>
                @endif

                @if($category->is_featured)
                    <span class="px-1.5 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-amber-50 text-amber-700 border border-amber-200" title="Featured on Homepage">
                        ★
                    </span>
                @endif
            </div>
        </td>

        <!-- Actions -->
        <td class="py-3.5 px-6 text-right">
            <div class="flex items-center justify-end gap-1.5">
                <!-- Add Direct Child -->
                <a href="{{ route('admin.categories.create', ['parent_id' => $category->id]) }}" 
                   class="p-1.5 text-slate-400 hover:text-electric-600 hover:bg-electric-50 rounded-lg transition"
                   title="Add child subcategory under this category">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                </a>

                <!-- Edit -->
                <a href="{{ route('admin.categories.edit', $category->id) }}" 
                   class="p-1.5 text-slate-400 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition"
                   title="Edit category">
                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                </a>

                <!-- Delete -->
                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Delete category \'{{ addslashes($category->name) }}\'? Any nested subcategories will be safely reassigned.');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Delete category">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </td>
    </tr>

    <!-- Recursive Call for Nested Subcategories (Unlimited Nesting) -->
    @if($category->childrenRecursive && $category->childrenRecursive->count() > 0)
        @include('admin.categories.partials.tree-row', [
            'categories' => $category->childrenRecursive,
            'level' => $level + 1,
            'parentName' => $category->name
        ])
    @endif
@endforeach
