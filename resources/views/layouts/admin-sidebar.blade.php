@php
    $isCatalogActive = request()->routeIs('admin.products*', 'admin.inventory*', 'admin.categories*', 'admin.brands*');
    $isSalesActive = request()->routeIs('admin.orders*', 'admin.returns*', 'admin.customers*', 'admin.reports*', 'admin.shipping*', 'admin.couriers*', 'admin.payments*', 'admin.quotes*');
    $isMarketingActive = request()->routeIs('admin.coupons*', 'admin.promotions*', 'admin.reviews*', 'admin.questions*', 'admin.banners*', 'admin.contacts*');
    $isContentActive = request()->routeIs('admin.guides*', 'admin.pages*', 'admin.media*', 'admin.homepage-builder*', 'admin.blog*');
    $isSystemActive = request()->routeIs('admin.users*', 'admin.settings*', 'admin.maintenance*');
@endphp

<div class="flex flex-col h-full bg-slate-900 text-slate-300 overflow-hidden select-none">
    <!-- Brand Header (Pinned at Top) -->
    <div class="h-20 flex items-center justify-between px-5 border-b border-slate-800 bg-slate-950/40 flex-shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
            <img loading="lazy" src="{{ asset('images/logo.png') }}" alt="Soket Plus" class="h-8 w-auto bg-white px-2 py-1 rounded-lg object-contain">
            <div>
                <div class="font-black text-sm text-white tracking-wider">SOKET PLUS</div>
                <div class="text-[9px] text-flare-400 font-bold uppercase tracking-widest">Backoffice Panel</div>
            </div>
        </a>

        @if($isMobile ?? false)
            <!-- Close Button on Mobile Drawer -->
            <button 
                @click="sidebarOpen = false" 
                type="button"
                class="md:hidden p-1.5 text-slate-400 hover:text-white rounded-lg transition"
                title="Close Menu"
            >
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        @endif
    </div>

@php
    $defaultOpenMenu = 'null';
    if ($isCatalogActive) $defaultOpenMenu = "'catalog'";
    elseif ($isSalesActive) $defaultOpenMenu = "'sales'";
    elseif ($isMarketingActive) $defaultOpenMenu = "'marketing'";
    elseif ($isContentActive) $defaultOpenMenu = "'content'";
    elseif ($isSystemActive) $defaultOpenMenu = "'system'";
@endphp

    <!-- Collapsible Navigation Links (Scrollable Middle) -->
    <nav 
        class="flex-1 overflow-y-auto p-3 space-y-1.5 text-xs font-semibold sidebar-scroll"
        x-data="{
            openMenu: {{ $defaultOpenMenu }},
            toggle(menu) {
                this.openMenu = (this.openMenu === menu) ? null : menu;
            }
        }"
    >
        <!-- Top Single Link: Dashboard -->
        <a href="{{ route('admin.dashboard') }}" 
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard*') ? 'bg-electric-600 text-white font-black shadow-md' : 'text-slate-400 hover:bg-slate-800/80 hover:text-white' }}">
            <i data-lucide="layout-dashboard" class="w-4 h-4 {{ request()->routeIs('admin.dashboard*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span class="text-xs">Dashboard</span>
        </a>

        <!-- 1. Catalog & Stock (Category) -->
        <div class="pt-1">
            <button 
                type="button"
                @click="toggle('catalog')" 
                class="w-full flex items-center justify-between px-3 py-2 rounded-xl transition text-left cursor-pointer {{ $isCatalogActive ? 'text-white bg-slate-800/70 font-black' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}"
            >
                <div class="flex items-center gap-2.5">
                    <i data-lucide="box" class="w-4 h-4 text-electric-400"></i>
                    <span class="text-[11px] uppercase tracking-wider font-extrabold">Catalog & Stock</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="px-1.5 py-0.2 rounded bg-slate-800 text-[10px] text-slate-400 font-bold">4</span>
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'catalog' ? 'rotate-180 text-white' : 'text-slate-500'"></i>
                </div>
            </button>

            <div x-show="openMenu === 'catalog'" x-cloak class="mt-1 space-y-0.5 pl-3 ml-2 border-l border-slate-800/80 transition-all">
                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.products*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="package" class="w-3.5 h-3.5"></i>
                    <span>Products & Stock</span>
                </a>
                <a href="{{ route('admin.inventory.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.inventory.index') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="warehouse" class="w-3.5 h-3.5"></i>
                    <span>Inventory Ledger</span>
                </a>
                <a href="{{ route('admin.inventory.logs') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.inventory.logs') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="clipboard-list" class="w-3.5 h-3.5"></i>
                    <span>Global Stock Log</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.categories*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                    <span>Categories</span>
                </a>
                <a href="{{ route('admin.brands.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.brands*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="shield" class="w-3.5 h-3.5"></i>
                    <span>Brands</span>
                </a>
            </div>
        </div>

        <!-- 2. Sales & Logistics (Category) -->
        <div class="pt-1">
            <button 
                type="button"
                @click="toggle('sales')" 
                class="w-full flex items-center justify-between px-3 py-2 rounded-xl transition text-left cursor-pointer {{ $isSalesActive ? 'text-white bg-slate-800/70 font-black' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}"
            >
                <div class="flex items-center gap-2.5">
                    <i data-lucide="shopping-cart" class="w-4 h-4 text-emerald-400"></i>
                    <span class="text-[11px] uppercase tracking-wider font-extrabold">Sales & Logistics</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="px-1.5 py-0.2 rounded bg-slate-800 text-[10px] text-slate-400 font-bold">7</span>
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'sales' ? 'rotate-180 text-white' : 'text-slate-500'"></i>
                </div>
            </button>

            <div x-show="openMenu === 'sales'" x-cloak class="mt-1 space-y-0.5 pl-3 ml-2 border-l border-slate-800/80 transition-all">
                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.orders*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="shopping-bag" class="w-3.5 h-3.5"></i>
                    <span>Orders & Invoices</span>
                </a>
                <a href="{{ route('admin.returns.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.returns*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 text-rose-400"></i>
                    <span>Returns & Refunds</span>
                </a>
                <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.customers*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="users" class="w-3.5 h-3.5"></i>
                    <span>Customers</span>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.reports*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="bar-chart-3" class="w-3.5 h-3.5"></i>
                    <span>Financial Reports</span>
                </a>
                <a href="{{ route('admin.shipping.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.shipping.index') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                    <span>Shipping Methods</span>
                </a>
                <a href="{{ route('admin.shipping-zones.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.shipping-zones*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                    <span>Shipping Zones & Rates</span>
                </a>
                <a href="{{ route('admin.couriers.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.couriers*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="package-check" class="w-3.5 h-3.5"></i>
                    <span>Courier APIs</span>
                </a>
                <a href="{{ route('admin.payments.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.payments*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="credit-card" class="w-3.5 h-3.5"></i>
                    <span>Payments & Gateways</span>
                </a>
                <a href="{{ route('admin.quotes.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.quotes*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="briefcase" class="w-3.5 h-3.5"></i>
                    <span>Contractor Quotes</span>
                </a>
            </div>
        </div>

        <!-- 3. Marketing & Deals (Category) -->
        <div class="pt-1">
            <button 
                type="button"
                @click="toggle('marketing')" 
                class="w-full flex items-center justify-between px-3 py-2 rounded-xl transition text-left cursor-pointer {{ $isMarketingActive ? 'text-white bg-slate-800/70 font-black' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}"
            >
                <div class="flex items-center gap-2.5">
                    <i data-lucide="flame" class="w-4 h-4 text-flare-400"></i>
                    <span class="text-[11px] uppercase tracking-wider font-extrabold">Marketing & Deals</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="px-1.5 py-0.2 rounded bg-slate-800 text-[10px] text-slate-400 font-bold">6</span>
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'marketing' ? 'rotate-180 text-white' : 'text-slate-500'"></i>
                </div>
            </button>

            <div x-show="openMenu === 'marketing'" x-cloak class="mt-1 space-y-0.5 pl-3 ml-2 border-l border-slate-800/80 transition-all">
                <a href="{{ route('admin.coupons.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.coupons*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="tag" class="w-3.5 h-3.5"></i>
                    <span>Coupons</span>
                </a>
                <a href="{{ route('admin.promotions.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.promotions*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-flare-400"></i>
                    <span>Flash Deals & Promo</span>
                </a>
                <a href="{{ route('admin.banners.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.banners*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="image" class="w-3.5 h-3.5 text-flare-400"></i>
                    <span>Banner Manager</span>
                </a>
                <a href="{{ route('admin.reviews.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.reviews*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="star" class="w-3.5 h-3.5"></i>
                    <span>Customer Reviews</span>
                </a>
                <a href="{{ route('admin.questions.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.questions*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                    <span>Product Q&A</span>
                </a>
                <a href="{{ route('admin.contacts.index') }}" class="flex items-center justify-between px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.contacts*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <div class="flex items-center gap-2">
                        <i data-lucide="inbox" class="w-3.5 h-3.5 text-cyan-400"></i>
                        <span>Contact Inquiries</span>
                    </div>
                    @php $unreadContactsCount = \App\Models\Contact::unread()->count(); @endphp
                    @if($unreadContactsCount > 0)
                        <span class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-rose-500 text-white">
                            {{ $unreadContactsCount }}
                        </span>
                    @endif
                </a>
            </div>
        </div>

        <!-- 4. Content & Knowledge (Category) -->
        <div class="pt-1">
            <button 
                type="button"
                @click="toggle('content')" 
                class="w-full flex items-center justify-between px-3 py-2 rounded-xl transition text-left cursor-pointer {{ $isContentActive ? 'text-white bg-slate-800/70 font-black' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}"
            >
                <div class="flex items-center gap-2.5">
                    <i data-lucide="book-open" class="w-4 h-4 text-cyan-400"></i>
                    <span class="text-[11px] uppercase tracking-wider font-extrabold">Content & Knowledge</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="px-1.5 py-0.2 rounded bg-slate-800 text-[10px] text-slate-400 font-bold">4</span>
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'content' ? 'rotate-180 text-white' : 'text-slate-500'"></i>
                </div>
            </button>

            <div x-show="openMenu === 'content'" x-cloak class="mt-1 space-y-0.5 pl-3 ml-2 border-l border-slate-800/80 transition-all">
                <a href="{{ route('admin.blog.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.blog*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="file-edit" class="w-3.5 h-3.5"></i>
                    <span>Blog Posts</span>
                </a>
                <a href="{{ route('admin.guides.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.guides*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="book-marked" class="w-3.5 h-3.5"></i>
                    <span>Electrical Guides</span>
                </a>
                <a href="{{ route('admin.pages.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.pages*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                    <span>CMS Static Pages</span>
                </a>
                <a href="{{ route('admin.homepage-builder.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.homepage-builder*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="layout-template" class="w-3.5 h-3.5"></i>
                    <span>Homepage Builder</span>
                </a>
                <a href="{{ route('admin.media.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.media*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="image" class="w-3.5 h-3.5"></i>
                    <span>Media Library</span>
                </a>
            </div>
        </div>

        <!-- 5. System (Super Admin Only Category) -->
        @if(Auth::guard('admin')->user()?->isSuperAdmin())
            <div class="pt-1">
                <button 
                    type="button"
                    @click="toggle('system')" 
                    class="w-full flex items-center justify-between px-3 py-2 rounded-xl transition text-left cursor-pointer {{ $isSystemActive ? 'text-white bg-slate-800/70 font-black' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}"
                >
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="shield-check" class="w-4 h-4 text-purple-400"></i>
                        <span class="text-[11px] uppercase tracking-wider font-extrabold">System (Super Admin)</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="px-1.5 py-0.2 rounded bg-slate-800 text-[10px] text-purple-400 font-bold">3</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'system' ? 'rotate-180 text-white' : 'text-slate-500'"></i>
                    </div>
                </button>

                <div x-show="openMenu === 'system'" x-cloak class="mt-1 space-y-0.5 pl-3 ml-2 border-l border-slate-800/80 transition-all">
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.users*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                        <i data-lucide="user-cog" class="w-3.5 h-3.5"></i>
                        <span>Staff & Roles</span>
                    </a>
                    <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.settings*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                        <i data-lucide="settings" class="w-3.5 h-3.5"></i>
                        <span>Store Settings</span>
                    </a>
                    <a href="{{ route('admin.maintenance.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.maintenance*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                        <i data-lucide="wrench" class="w-3.5 h-3.5"></i>
                        <span>System Maintenance</span>
                    </a>
                    <a href="{{ route('admin.backups.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.backups*') ? 'bg-electric-600 text-white font-bold shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                        <i data-lucide="hard-drive" class="w-3.5 h-3.5"></i>
                        <span>System Backups</span>
                    </a>
                </div>
            </div>
        @endif
    </nav>

    <!-- Sidebar Footer (Pinned at Bottom) -->
    <div class="p-4 border-t border-slate-800 space-y-2 bg-slate-950/40 flex-shrink-0">
        <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-bold text-slate-400 hover:text-white hover:bg-slate-800 transition">
            <i data-lucide="external-link" class="w-4 h-4 text-electric-400"></i>
            <span>View Customer Store</span>
        </a>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-bold text-rose-400 hover:bg-rose-950/40 transition cursor-pointer">
                <i data-lucide="log-out" class="w-4 h-4"></i>
                <span>Sign Out</span>
            </button>
        </form>
    </div>
</div>
