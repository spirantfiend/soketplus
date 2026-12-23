@if(isset($section) && !$section->is_active)
    @php return; @endphp
@endif

<!-- Section 10 — Why Soket Plus (6 Trust Pillars) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-6">
            <span class="text-xs font-bold text-electric-600 uppercase tracking-wider">Factory Guarantee & Standards</span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Why Choose Soket Plus</h2>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4 p-5 sm:p-6 bg-white rounded-3xl border border-slate-200 shadow-xs">
            <!-- 1. Genuine Products -->
            <div class="p-3 rounded-2xl bg-slate-50/70 hover:bg-electric-50/50 transition group flex flex-col items-center text-center">
                <div class="w-11 h-11 rounded-2xl bg-electric-100 text-electric-600 flex items-center justify-center mb-2.5 group-hover:scale-110 transition-transform">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
                <h4 class="text-xs font-bold text-slate-900">Genuine Products</h4>
                <p class="text-[11px] text-slate-500 mt-1">100% factory original BDS & IEC certified stock</p>
            </div>

            <!-- 2. Competitive Pricing -->
            <div class="p-3 rounded-2xl bg-slate-50/70 hover:bg-flare-50/50 transition group flex flex-col items-center text-center">
                <div class="w-11 h-11 rounded-2xl bg-flare-100 text-flare-600 flex items-center justify-center mb-2.5 group-hover:scale-110 transition-transform">
                    <i data-lucide="badge-percent" class="w-5 h-5"></i>
                </div>
                <h4 class="text-xs font-bold text-slate-900">Competitive Pricing</h4>
                <p class="text-[11px] text-slate-500 mt-1">Tiered contractor wholesale & direct factory MRP</p>
            </div>

            <!-- 3. Fast Delivery -->
            <div class="p-3 rounded-2xl bg-slate-50/70 hover:bg-blue-50/50 transition group flex flex-col items-center text-center">
                <div class="w-11 h-11 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center mb-2.5 group-hover:scale-110 transition-transform">
                    <i data-lucide="truck" class="w-5 h-5"></i>
                </div>
                <h4 class="text-xs font-bold text-slate-900">Fast Delivery</h4>
                <p class="text-[11px] text-slate-500 mt-1">Rapid delivery direct to sites & electrical retail shops</p>
            </div>

            <!-- 4. Secure Payment -->
            <div class="p-3 rounded-2xl bg-slate-50/70 hover:bg-emerald-50/50 transition group flex flex-col items-center text-center">
                <div class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-2.5 group-hover:scale-110 transition-transform">
                    <i data-lucide="lock" class="w-5 h-5"></i>
                </div>
                <h4 class="text-xs font-bold text-slate-900">Secure Payment</h4>
                <p class="text-[11px] text-slate-500 mt-1">Cash on Delivery, bKash, Nagad & bank wire options</p>
            </div>

            <!-- 5. Warranty Support -->
            <div class="p-3 rounded-2xl bg-slate-50/70 hover:bg-amber-50/50 transition group flex flex-col items-center text-center">
                <div class="w-11 h-11 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center mb-2.5 group-hover:scale-110 transition-transform">
                    <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                </div>
                <h4 class="text-xs font-bold text-slate-900">Warranty Support</h4>
                <p class="text-[11px] text-slate-500 mt-1">Hassle-free manufacturer replacement guarantee</p>
            </div>

            <!-- 6. Customer Assistance -->
            <div class="p-3 rounded-2xl bg-slate-50/70 hover:bg-purple-50/50 transition group flex flex-col items-center text-center">
                <div class="w-11 h-11 rounded-2xl bg-purple-100 text-purple-600 flex items-center justify-center mb-2.5 group-hover:scale-110 transition-transform">
                    <i data-lucide="headphones" class="w-5 h-5"></i>
                </div>
                <h4 class="text-xs font-bold text-slate-900">Customer Assistance</h4>
                <p class="text-[11px] text-slate-500 mt-1">Direct technical engineer hotline & WhatsApp support</p>
            </div>
        </div>
    </section>