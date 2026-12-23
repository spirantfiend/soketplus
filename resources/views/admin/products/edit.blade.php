@extends('layouts.admin')

@section('page_title', 'Edit Product: ' . $product->name)

@section('content')
<div class="max-w-5xl mx-auto space-y-6" x-data="{
    activeTab: 'general',
    selectedCategory: '{{ old('category_id', $product->category_id) }}',
    schemas: {{ json_encode($categorySchemas ?? new stdClass()) }},
    get currentSchema() {
        if (!this.selectedCategory) return [];
        let catSchema = this.schemas[this.selectedCategory];
        return typeof catSchema === 'string' ? JSON.parse(catSchema) : (catSchema || []);
    },
    get schemaKeys() {
        return this.currentSchema.map(a => a.name);
    },
    productSpecs: {{ json_encode($product->specifications ?? new stdClass()) }},
    specs: {{ json_encode(collect($product->specifications ?? [])->map(fn($v, $k) => ['key' => $k, 'value' => is_array($v) ? implode(', ', $v) : $v])->values()) }},
    init() {
        this.$watch('selectedCategory', () => {
            this.specs = this.specs.filter(s => !this.schemaKeys.includes(s.key));
        });
        setTimeout(() => {
            this.specs = this.specs.filter(s => !this.schemaKeys.includes(s.key));
        }, 100);
    },
    variants: {{ json_encode($product->variants->map(function($v) {
        return [
            'id' => $v->id,
            'name' => $v->name,
            'sku' => $v->sku,
            'price' => $v->price,
            'stock_quantity' => $v->stock_quantity,
            'color' => $v->color,
            'size' => $v->size,
            'amp_rating' => $v->amp_rating,
            'voltage' => $v->voltage,
            'wattage' => $v->wattage,
            'is_active' => $v->is_active ? true : false,
        ];
    })->values()) }},
    addSpec() {
        this.specs.push({ key: '', value: '' });
    },
    removeSpec(index) {
        this.specs.splice(index, 1);
    },
    addVariant() {
        this.variants.push({
            id: null, name: '', sku: '', price: '', stock_quantity: 0,
            color: '', size: '', amp_rating: '', voltage: '', wattage: '', is_active: true
        });
    },
    removeVariant(index) {
        this.variants.splice(index, 1);
    }
}">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Modify Electrical Product</h2>
            <p class="text-xs text-slate-500">Update specifications, commercial prices, logistics, and merchandising parameters.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('shop.show', $product->slug) }}" target="_blank" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition flex items-center gap-1.5">
                <i data-lucide="external-link" class="w-3.5 h-3.5"></i> View on Storefront
            </a>
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                &larr; Back to Products
            </a>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex items-center gap-2 border-b border-slate-200 pb-2 overflow-x-auto text-xs font-bold">
        <button type="button" @click="activeTab = 'general'" :class="activeTab === 'general' ? 'bg-electric-600 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-3.5 py-2 rounded-xl transition cursor-pointer flex items-center gap-1.5 whitespace-nowrap">
            <i data-lucide="info" class="w-4 h-4"></i> General & Classification
        </button>
        <button type="button" @click="activeTab = 'pricing'" :class="activeTab === 'pricing' ? 'bg-electric-600 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-3.5 py-2 rounded-xl transition cursor-pointer flex items-center gap-1.5 whitespace-nowrap">
            <i data-lucide="tag" class="w-4 h-4"></i> Pricing & Stock
        </button>
        <button type="button" @click="activeTab = 'specs'" :class="activeTab === 'specs' ? 'bg-electric-600 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-3.5 py-2 rounded-xl transition cursor-pointer flex items-center gap-1.5 whitespace-nowrap">
            <i data-lucide="zap" class="w-4 h-4"></i> Electrical Specifications
        </button>
        <button type="button" @click="activeTab = 'dimensions'" :class="activeTab === 'dimensions' ? 'bg-electric-600 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-3.5 py-2 rounded-xl transition cursor-pointer flex items-center gap-1.5 whitespace-nowrap">
            <i data-lucide="box" class="w-4 h-4"></i> Dimensions & Warranty
        </button>
        <button type="button" @click="activeTab = 'media'" :class="activeTab === 'media' ? 'bg-electric-600 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-3.5 py-2 rounded-xl transition cursor-pointer flex items-center gap-1.5 whitespace-nowrap">
            <i data-lucide="video" class="w-4 h-4"></i> Media & Docs
        </button>
        <button type="button" @click="activeTab = 'variations'" :class="activeTab === 'variations' ? 'bg-electric-600 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-3.5 py-2 rounded-xl transition cursor-pointer flex items-center gap-1.5 whitespace-nowrap">
            <i data-lucide="copy" class="w-4 h-4"></i> Variations
        </button>
        <button type="button" @click="activeTab = 'seo'" :class="activeTab === 'seo' ? 'bg-electric-600 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-3.5 py-2 rounded-xl transition cursor-pointer flex items-center gap-1.5 whitespace-nowrap">
            <i data-lucide="globe" class="w-4 h-4"></i> SEO & Badges
        </button>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- TAB 1: General & Classification -->
        <div x-show="activeTab === 'general'" class="space-y-6">
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
                <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">Product Identification</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Product Name *</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full text-xs p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">SKU / Item Code *</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="w-full text-xs p-3 font-mono border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Barcode (EAN/UPC)</label>
                        <input type="text" name="barcode" value="{{ old('barcode', $product->barcode) }}" class="w-full text-xs p-3 font-mono border border-slate-300 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Model Number</label>
                        <input type="text" name="model_number" value="{{ old('model_number', $product->model_number) }}" class="w-full text-xs p-3 font-mono border border-slate-300 rounded-xl" placeholder="e.g. SKT-2026-P01">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Product Type</label>
                        <select name="product_type" class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                            <option value="simple" {{ old('product_type', $product->product_type) == 'simple' ? 'selected' : '' }}>Simple Product</option>
                            <option value="variable" {{ old('product_type', $product->product_type) == 'variable' ? 'selected' : '' }}>Variable Product</option>
                            <option value="bundle" {{ old('product_type', $product->product_type) == 'bundle' ? 'selected' : '' }}>Wholesale Bundle / Pack</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 pt-2 border-t border-slate-100">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Primary Category *</label>
                        <select name="category_id" x-model="selectedCategory" required class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Subcategory</label>
                        <select name="subcategory_id" class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                            <option value="">None / Top Level</option>
                            @foreach($categories as $cat)
                                @if($cat->children->isNotEmpty())
                                    <optgroup label="{{ $cat->name }}">
                                        @foreach($cat->children as $child)
                                            <option value="{{ $child->id }}" {{ old('subcategory_id', $product->subcategory_id) == $child->id ? 'selected' : '' }}>{{ $child->name }}</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Brand / Manufacturer</label>
                        <select name="brand_id" class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                            <option value="">None / Generic</option>
                            @foreach($brands as $b)
                                <option value="{{ $b->id }}" {{ old('brand_id', $product->brand_id) == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Country of Origin</label>
                        <input type="text" name="country_of_origin" value="{{ old('country_of_origin', $product->country_of_origin ?? 'Bangladesh') }}" class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                    </div>
                </div>

                <div class="space-y-4 pt-2 border-t border-slate-100">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Short Description (Card Blurb)</label>
                        <textarea name="short_description" rows="2" class="w-full text-xs p-3 border border-slate-300 rounded-xl">{{ old('short_description', $product->short_description) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Full Description</label>
                        <textarea name="description" rows="5" class="w-full text-xs p-3 border border-slate-300 rounded-xl font-mono text-[11px]">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: Pricing & Stock -->
        <div x-show="activeTab === 'pricing'" class="space-y-6" x-cloak>
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
                <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">Pricing & Commercial Tiers</h3>
                
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Retail MRP (৳) *</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="w-full text-xs p-3 font-bold border border-slate-300 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Sale Price (৳)</label>
                        <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" class="w-full text-xs p-3 border border-slate-300 rounded-xl" placeholder="Promotional">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Compare At (৳)</label>
                        <input type="number" step="0.01" name="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price) }}" class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Wholesale (B2B) ৳</label>
                        <input type="number" step="0.01" name="wholesale_price" value="{{ old('wholesale_price', $product->wholesale_price) }}" class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Factory Cost ৳</label>
                        <input type="number" step="0.01" name="cost_price" value="{{ old('cost_price', $product->cost_price) }}" class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 pt-4 border-t border-slate-100">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">VAT / Tax Rate (%)</label>
                        <input type="number" step="0.01" name="tax_rate" value="{{ old('tax_rate', $product->tax_rate ?? '0.00') }}" class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Stock Quantity *</label>
                        <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" required class="w-full text-xs p-3 font-bold border border-slate-300 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Low-Stock Alert Trigger *</label>
                        <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}" required class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Stock Status</label>
                        <select name="stock_status" class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                            <option value="in_stock" {{ old('stock_status', $product->stock_status) == 'in_stock' ? 'selected' : '' }}>In Stock</option>
                            <option value="out_of_stock" {{ old('stock_status', $product->stock_status) == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                            <option value="backorder" {{ old('stock_status', $product->stock_status) == 'backorder' ? 'selected' : '' }}>Backorder Available</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 3: Electrical Specifications -->
        <div x-show="activeTab === 'specs'" class="space-y-6" x-cloak>
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
                <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">Electrical Engineering Parameters</h3>
                
                <template x-if="currentSchema.length > 0">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pb-4 border-b border-slate-100">
                        <template x-for="(attr, idx) in currentSchema" :key="idx">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    <span x-text="attr.name"></span>
                                    <span x-show="attr.is_required" class="text-rose-500">*</span>
                                </label>
                                
                                <input type="hidden" name="spec_keys[]" :value="attr.name">
                                
                                <!-- Text / Number -->
                                <template x-if="attr.type === 'text' || attr.type === 'number'">
                                    <input :type="attr.type" name="spec_values[]" x-model="productSpecs[attr.name]" class="w-full text-xs p-3 border border-slate-300 rounded-xl" :placeholder="attr.name" :required="attr.is_required">
                                </template>
                                
                                <!-- Boolean -->
                                <template x-if="attr.type === 'boolean'">
                                    <select name="spec_values[]" x-model="productSpecs[attr.name]" class="w-full text-xs p-3 border border-slate-300 rounded-xl" :required="attr.is_required">
                                        <option value="">-- Select --</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </template>

                                <!-- Select -->
                                <template x-if="attr.type === 'select'">
                                    <select name="spec_values[]" x-model="productSpecs[attr.name]" class="w-full text-xs p-3 border border-slate-300 rounded-xl" :required="attr.is_required">
                                        <option value="">-- Select --</option>
                                        <template x-for="opt in attr.options.split(',')" :key="opt">
                                            <option :value="opt.trim()" x-text="opt.trim()"></option>
                                        </template>
                                    </select>
                                </template>
                            </div>
                        </template>
                    </div>
                </template>

                <template x-if="currentSchema.length === 0">
                    <div class="p-4 bg-amber-50 text-amber-800 text-xs rounded-xl border border-amber-200 mb-4 flex items-center gap-2">
                        <i data-lucide="info" class="w-4 h-4"></i> No structured specification schema defined for this category. Use the custom keys below.
                    </div>
                </template>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-100">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Key Features (One per line)</label>
                        <textarea name="features_text" rows="4" class="w-full text-xs p-3 border border-slate-300 rounded-xl font-mono text-[11px]">{{ old('features_text', is_array($product->features) ? implode("\n", $product->features) : '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Suitable Applications (One per line)</label>
                        <textarea name="applications_text" rows="4" class="w-full text-xs p-3 border border-slate-300 rounded-xl font-mono text-[11px]">{{ old('applications_text', is_array($product->applications) ? implode("\n", $product->applications) : '') }}</textarea>
                    </div>
                </div>

                <!-- Custom Specifications Key-Value Pairs -->
                <div class="pt-4 border-t border-slate-100 space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-slate-700">Custom Technical Key-Value Specs</label>
                        <button type="button" @click="addSpec()" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">
                            + Add Specification
                        </button>
                    </div>
                    <div class="space-y-2">
                        <template x-for="(spec, index) in specs" :key="index">
                            <div class="flex items-center gap-2">
                                <input type="text" name="spec_keys[]" x-model="spec.key" placeholder="Key (e.g. Breaking Capacity)" class="flex-1 text-xs p-2.5 border border-slate-300 rounded-xl">
                                <input type="text" name="spec_values[]" x-model="spec.value" placeholder="Value (e.g. 6kA)" class="flex-1 text-xs p-2.5 border border-slate-300 rounded-xl">
                                <button type="button" @click="removeSpec(index)" class="p-2.5 text-rose-500 hover:bg-rose-50 rounded-xl transition">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 4: Dimensions & Warranty -->
        <div x-show="activeTab === 'dimensions'" class="space-y-6" x-cloak>
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
                <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">Physical Dimensions & Logistics</h3>
                
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Weight (kg)</label>
                        <input type="number" step="0.01" name="weight" value="{{ old('weight', $product->weight) }}" class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Length (cm)</label>
                        <input type="number" step="0.01" name="length" value="{{ old('length', $product->length) }}" class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Width (cm)</label>
                        <input type="number" step="0.01" name="width" value="{{ old('width', $product->width) }}" class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Height (cm)</label>
                        <input type="number" step="0.01" name="height" value="{{ old('height', $product->height) }}" class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-100 items-center">
                    <div>
                        <label class="flex items-center gap-2 cursor-pointer pt-2">
                            <input type="checkbox" name="warranty" value="1" {{ old('warranty', $product->warranty) ? 'checked' : '' }} class="w-4 h-4 text-electric-600 rounded border-slate-300">
                            <span class="text-xs font-bold text-slate-700">Official Factory Warranty Covered</span>
                        </label>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Warranty Period & Terms</label>
                        <input type="text" name="warranty_period" value="{{ old('warranty_period', $product->warranty_period) }}" class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 5: Media & Documents -->
        <div x-show="activeTab === 'media'" class="space-y-6" x-cloak>
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
                <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">Media & Engineering Documentation</h3>
                
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Product Video URL (YouTube / Vimeo / MP4)</label>
                    <input type="url" name="video_url" value="{{ old('video_url', $product->video_url) }}" class="w-full text-xs p-3 border border-slate-300 rounded-xl" placeholder="https://www.youtube.com/watch?v=...">
                    <p class="text-[11px] text-slate-400 mt-1">Video embed shown in technical overview tab on storefront.</p>
                </div>

                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 text-xs text-slate-600 space-y-2">
                    <div class="font-bold text-slate-800 flex items-center gap-2">
                        <i data-lucide="image" class="w-4 h-4 text-electric-600"></i> Primary & Gallery Image Assets
                    </div>
                    <p>Current primary image: <span class="font-mono text-electric-600 font-bold">{{ $product->primary_image_url }}</span></p>
                </div>
            </div>
        </div>

        <!-- TAB: Variations -->
        <div x-show="activeTab === 'variations'" class="space-y-6" x-cloak>
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-900">Product Variations</h3>
                    <button type="button" @click="addVariant()" class="px-3 py-1.5 bg-electric-100 hover:bg-electric-200 text-electric-700 text-xs font-bold rounded-lg transition flex items-center gap-1">
                        <i data-lucide="plus" class="w-3 h-3"></i> Add Variant
                    </button>
                </div>

                <div class="space-y-4">
                    <template x-for="(variant, index) in variants" :key="index">
                        <div class="p-4 border border-slate-200 rounded-2xl bg-slate-50 space-y-4 relative">
                            <button type="button" @click="removeVariant(index)" class="absolute top-4 right-4 text-rose-500 hover:bg-rose-100 p-1.5 rounded-lg transition">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                            
                            <input type="hidden" :name="`variants[${index}][id]`" x-model="variant.id">
                            
                            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 pr-10">
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Variant Name *</label>
                                    <input type="text" :name="`variants[${index}][name]`" x-model="variant.name" required class="w-full text-xs p-2.5 border border-slate-300 rounded-xl" placeholder="e.g. 10A White">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">SKU</label>
                                    <input type="text" :name="`variants[${index}][sku]`" x-model="variant.sku" class="w-full text-xs p-2.5 font-mono border border-slate-300 rounded-xl">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                                    <select :name="`variants[${index}][is_active]`" x-model="variant.is_active" class="w-full text-xs p-2.5 border border-slate-300 rounded-xl">
                                        <option :value="1">Active</option>
                                        <option :value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Price (৳) *</label>
                                    <input type="number" step="0.01" :name="`variants[${index}][price]`" x-model="variant.price" required class="w-full text-xs p-2.5 border border-slate-300 rounded-xl">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Stock *</label>
                                    <input type="number" :name="`variants[${index}][stock_quantity]`" x-model="variant.stock_quantity" required class="w-full text-xs p-2.5 border border-slate-300 rounded-xl">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Color/Finish</label>
                                    <input type="text" :name="`variants[${index}][color]`" x-model="variant.color" class="w-full text-xs p-2.5 border border-slate-300 rounded-xl">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Amp Rating</label>
                                    <input type="text" :name="`variants[${index}][amp_rating]`" x-model="variant.amp_rating" class="w-full text-xs p-2.5 border border-slate-300 rounded-xl" placeholder="e.g. 13A">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Size/Voltage</label>
                                    <input type="text" :name="`variants[${index}][size]`" x-model="variant.size" class="w-full text-xs p-2.5 border border-slate-300 rounded-xl" placeholder="Size/Voltage info">
                                </div>
                            </div>
                        </div>
                    </template>
                    
                    <div x-show="variants.length === 0" class="text-center py-8 text-slate-500 text-xs">
                        No variations created yet. Click "Add Variant" to create options like different colors, sizes, or amp ratings.
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 6: SEO & Merchandising Flags -->
        <div x-show="activeTab === 'seo'" class="space-y-6" x-cloak>
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
                <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">Search Engine Optimization</h3>
                
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $product->meta_title) }}" class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Meta Description</label>
                    <textarea name="meta_description" rows="2" class="w-full text-xs p-3 border border-slate-300 rounded-xl">{{ old('meta_description', $product->meta_description) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Meta Keywords (Comma separated)</label>
                    <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $product->meta_keywords) }}" class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                </div>

                <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 pt-4 pb-2 border-b border-slate-100">Status & Merchandising Badges</h3>
                
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                    <label class="flex items-center gap-2 p-3 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="w-4 h-4 text-electric-600 rounded">
                        <span class="text-xs font-bold text-slate-700">Active Status</span>
                    </label>
                    <label class="flex items-center gap-2 p-3 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="w-4 h-4 text-electric-600 rounded">
                        <span class="text-xs font-bold text-slate-700">Featured Pick</span>
                    </label>
                    <label class="flex items-center gap-2 p-3 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer">
                        <input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }} class="w-4 h-4 text-electric-600 rounded">
                        <span class="text-xs font-bold text-slate-700">Best Seller</span>
                    </label>
                    <label class="flex items-center gap-2 p-3 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer">
                        <input type="checkbox" name="is_new_arrival" value="1" {{ old('is_new_arrival', $product->is_new_arrival) ? 'checked' : '' }} class="w-4 h-4 text-electric-600 rounded">
                        <span class="text-xs font-bold text-slate-700">New Arrival</span>
                    </label>
                    <label class="flex items-center gap-2 p-3 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer">
                        <input type="checkbox" name="is_deal" value="1" {{ old('is_deal', $product->is_deal) ? 'checked' : '' }} class="w-4 h-4 text-flare-600 rounded">
                        <span class="text-xs font-bold text-slate-700">Flash Sale Deal</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Submit Actions -->
        <div class="flex items-center justify-between pt-4 border-t border-slate-200">
            <a href="{{ route('admin.products.index') }}" class="px-5 py-3 rounded-xl border border-slate-300 text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                Cancel
            </a>
            <button type="submit" class="px-8 py-3 bg-electric-600 hover:bg-electric-700 text-white rounded-xl text-xs font-black uppercase tracking-wider transition shadow-lg shadow-electric-600/30 flex items-center gap-2">
                <i data-lucide="check" class="w-4 h-4"></i>
                <span>Update Complete Product</span>
            </button>
        </div>
    </form>
</div>
@endsection
