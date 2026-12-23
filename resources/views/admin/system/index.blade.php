@extends('layouts.admin')

@section('page_title', 'System Maintenance & Diagnostics')

@section('content')
<div class="space-y-8">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">System Telemetry & Cache Operations</h2>
            <p class="text-xs text-slate-500">Run safe Artisan cache purges, inspect runtime server environment, and verify storage symlinks.</p>
        </div>
    </div>

    <!-- Health Telemetry Grid -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <h3 class="font-black text-slate-900 text-sm">Server & Runtime Telemetry</h3>
                <p class="text-xs text-slate-400">Current host runtime specifications</p>
            </div>
            <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Operational</span>
            </span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">PHP Engine</span>
                <span class="text-sm font-black text-slate-900 mt-1 block">v{{ $diagnostics['php_version'] }}</span>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">Laravel Framework</span>
                <span class="text-sm font-black text-slate-900 mt-1 block">v{{ $diagnostics['laravel_version'] }}</span>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">Database</span>
                <span class="text-sm font-black text-slate-900 mt-1 block flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <span>{{ strtoupper($diagnostics['db_connection']) }}</span>
                </span>
                <span class="text-[9px] text-slate-400 truncate block mt-0.5">{{ $diagnostics['db_name'] }}</span>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">Memory Allocation</span>
                <span class="text-sm font-black text-slate-900 mt-1 block">{{ $diagnostics['memory_limit'] }}</span>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">Available Disk</span>
                <span class="text-sm font-black text-emerald-700 mt-1 block">{{ $diagnostics['disk_free_gb'] }} GB</span>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">Environment</span>
                <span class="text-sm font-black text-slate-900 mt-1 block uppercase">{{ $diagnostics['app_env'] }}</span>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between text-xs text-slate-500 pt-2 border-t border-slate-100 gap-2">
            <span>Operating System: <strong>{{ $diagnostics['server_os'] }}</strong></span>
            <span>Host Time: <strong>{{ $diagnostics['server_time'] }}</strong></span>
            <span>Debug Status: <strong>{{ $diagnostics['app_debug'] }}</strong></span>
        </div>
    </div>

    <!-- Maintenance Action Operations -->
    <div>
        <h3 class="text-base font-black text-slate-900 tracking-tight mb-4">Artisan Maintenance Operations</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            
            <!-- 1. Clear Blade Views -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <i data-lucide="layout" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="font-black text-slate-900 text-xs">Purge Blade Template Cache</h4>
                            <span class="font-mono text-[10px] text-slate-400">php artisan view:clear</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-3">Forces recompilation of all Blade templates. Run after editing theme files or layouts.</p>
                </div>

                <form action="{{ route('admin.maintenance.action') }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="clear_views">
                    <button type="submit" class="w-full py-2 px-3 bg-slate-100 hover:bg-slate-900 hover:text-white rounded-xl text-xs font-bold text-slate-700 transition flex items-center justify-center gap-1.5">
                        <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                        <span>Clear Views</span>
                    </button>
                </form>
            </div>

            <!-- 2. Clear Application Cache -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                            <i data-lucide="database" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="font-black text-slate-900 text-xs">Flush Application Cache</h4>
                            <span class="font-mono text-[10px] text-slate-400">php artisan cache:clear</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-3">Flushes cached database queries, computed discount tables, and session data.</p>
                </div>

                <form action="{{ route('admin.maintenance.action') }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="clear_cache">
                    <button type="submit" class="w-full py-2 px-3 bg-slate-100 hover:bg-slate-900 hover:text-white rounded-xl text-xs font-bold text-slate-700 transition flex items-center justify-center gap-1.5">
                        <i data-lucide="zap" class="w-3.5 h-3.5"></i>
                        <span>Flush Cache</span>
                    </button>
                </form>
            </div>

            <!-- 3. Clear Route Cache -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center">
                            <i data-lucide="route" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="font-black text-slate-900 text-xs">Purge Route Cache</h4>
                            <span class="font-mono text-[10px] text-slate-400">php artisan route:clear</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-3">Refreshes Laravel's internal route routing tables when new endpoints or controllers are created.</p>
                </div>

                <form action="{{ route('admin.maintenance.action') }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="clear_routes">
                    <button type="submit" class="w-full py-2 px-3 bg-slate-100 hover:bg-slate-900 hover:text-white rounded-xl text-xs font-bold text-slate-700 transition flex items-center justify-center gap-1.5">
                        <i data-lucide="refresh-ccw" class="w-3.5 h-3.5"></i>
                        <span>Purge Routes</span>
                    </button>
                </form>
            </div>

            <!-- 4. Clear Config Cache -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <i data-lucide="sliders" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="font-black text-slate-900 text-xs">Purge Config Cache</h4>
                            <span class="font-mono text-[10px] text-slate-400">php artisan config:clear</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-3">Forces re-reading of `.env` configuration keys and payment gateway secrets.</p>
                </div>

                <form action="{{ route('admin.maintenance.action') }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="clear_config">
                    <button type="submit" class="w-full py-2 px-3 bg-slate-100 hover:bg-slate-900 hover:text-white rounded-xl text-xs font-bold text-slate-700 transition flex items-center justify-center gap-1.5">
                        <i data-lucide="settings" class="w-3.5 h-3.5"></i>
                        <span>Reload Config</span>
                    </button>
                </form>
            </div>

            <!-- 5. Verify Storage Link -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <i data-lucide="link" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="font-black text-slate-900 text-xs">Verify Storage Symlink</h4>
                            <span class="font-mono text-[10px] text-slate-400">php artisan storage:link</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-3">Recreates public storage symlinks to ensure uploaded customer and product files are accessible.</p>
                </div>

                <form action="{{ route('admin.maintenance.action') }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="storage_link">
                    <button type="submit" class="w-full py-2 px-3 bg-slate-100 hover:bg-slate-900 hover:text-white rounded-xl text-xs font-bold text-slate-700 transition flex items-center justify-center gap-1.5">
                        <i data-lucide="paperclip" class="w-3.5 h-3.5"></i>
                        <span>Re-Link Storage</span>
                    </button>
                </form>
            </div>

            <!-- 6. Total Optimize Clear -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center">
                            <i data-lucide="trash-2" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="font-black text-slate-900 text-xs">Full Optimize Purge</h4>
                            <span class="font-mono text-[10px] text-slate-400">php artisan optimize:clear</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-3">Atomic full purge of views, cache, config, and routes in one pass.</p>
                </div>

                <form action="{{ route('admin.maintenance.action') }}" method="POST" onsubmit="return confirm('Purge all system caches?');">
                    @csrf
                    <input type="hidden" name="action" value="optimize_clear">
                    <button type="submit" class="w-full py-2 px-3 bg-rose-50 hover:bg-rose-600 hover:text-white rounded-xl text-xs font-bold text-rose-700 transition flex items-center justify-center gap-1.5">
                        <i data-lucide="flame" class="w-3.5 h-3.5"></i>
                        <span>Atomic Full Purge</span>
                    </button>
                </form>
            </div>

        </div>
    </div>

</div>
@endsection
