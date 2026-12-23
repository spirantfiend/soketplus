@extends('layouts.admin')

@section('page_title', 'Staff & User Access Control')

@section('content')
<div class="space-y-8" x-data="{ createModal: false, editModal: false, editingUser: null }">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Administrative Staff & Permissions</h2>
            <p class="text-xs text-slate-500">Configure operator access levels, role boundaries (Super Admin, Manager, Logistics, Support), and credentials.</p>
        </div>

        <button 
            type="button" 
            @click="createModal = true" 
            class="px-4 py-2.5 bg-electric-600 hover:bg-electric-700 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-1.5"
        >
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Add Staff Member</span>
        </button>
    </div>

    <!-- Role Explanation Banner -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <div class="p-3.5 bg-purple-50 border border-purple-200/80 rounded-2xl">
            <span class="text-[10px] font-black uppercase tracking-wider text-purple-700">Super Admin</span>
            <p class="text-xs text-purple-900 font-bold mt-0.5">System Sovereignty</p>
            <p class="text-[11px] text-purple-700 mt-0.5">Sole access to staff roles, store settings & system cache purges.</p>
        </div>

        <div class="p-3.5 bg-indigo-50 border border-indigo-200/80 rounded-2xl">
            <span class="text-[10px] font-black uppercase tracking-wider text-indigo-700">Sub-Admin</span>
            <p class="text-xs text-indigo-900 font-bold mt-0.5">Operations Executive</p>
            <p class="text-[11px] text-indigo-700 mt-0.5">Controls products, orders, reports, blog & CMS. Sensitive staff/system hidden.</p>
        </div>

        <div class="p-3.5 bg-blue-50 border border-blue-200/80 rounded-2xl">
            <span class="text-[10px] font-black uppercase tracking-wider text-blue-700">Manager</span>
            <p class="text-xs text-blue-900 font-bold mt-0.5">Catalog & Marketing</p>
            <p class="text-[11px] text-blue-700 mt-0.5">Manages inventory, flash deals, coupons and customer reviews.</p>
        </div>

        <div class="p-3.5 bg-emerald-50 border border-emerald-200/80 rounded-2xl">
            <span class="text-[10px] font-black uppercase tracking-wider text-emerald-700">Fulfillment</span>
            <p class="text-xs text-emerald-900 font-bold mt-0.5">Warehouse & Logistics</p>
            <p class="text-[11px] text-emerald-700 mt-0.5">Dispatches orders, assigns courier tracking & audits physical stock.</p>
        </div>

        <div class="p-3.5 bg-amber-50 border border-amber-200/80 rounded-2xl">
            <span class="text-[10px] font-black uppercase tracking-wider text-amber-700">Support</span>
            <p class="text-xs text-amber-900 font-bold mt-0.5">Customer Care</p>
            <p class="text-[11px] text-amber-700 mt-0.5">Moderates buyer reviews and handles contractor RFQ inquiries.</p>
        </div>
    </div>

    <!-- Staff Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <table class="w-full text-xs text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                <tr>
                    <th class="py-4 px-6">Staff Member</th>
                    <th class="py-4 px-4">Login Email</th>
                    <th class="py-4 px-4">Assigned Role</th>
                    <th class="py-4 px-4">Account Status</th>
                    <th class="py-4 px-4">Created Date</th>
                    <th class="py-4 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $u)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-slate-900 text-white font-black text-xs flex items-center justify-center">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="font-bold text-slate-900 flex items-center gap-1.5">
                                        <span>{{ $u->name }}</span>
                                        @if(Auth::guard('admin')->id() === $u->id)
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase bg-electric-100 text-electric-700">You</span>
                                        @endif
                                    </div>
                                    <div class="text-[10px] text-slate-400">Staff #ADM-{{ str_pad($u->id, 3, '0', STR_PAD_LEFT) }}</div>
                                </div>
                            </div>
                        </td>

                        <td class="py-4 px-4 font-mono font-medium text-slate-700">
                            {{ $u->email }}
                        </td>

                        <td class="py-4 px-4">
                            @php
                                $rolePills = [
                                    'super_admin' => 'bg-purple-100 text-purple-800 border-purple-200',
                                    'sub_admin' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                                    'manager' => 'bg-blue-100 text-blue-800 border-blue-200',
                                    'fulfillment' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                    'support' => 'bg-amber-100 text-amber-800 border-amber-200',
                                ];
                            @endphp
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider border {{ $rolePills[$u->role] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ str_replace('_', ' ', $u->role) }}
                            </span>
                        </td>

                        <td class="py-4 px-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $u->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                {{ $u->is_active ? 'Active' : 'Deactivated' }}
                            </span>
                        </td>

                        <td class="py-4 px-4 text-slate-500 font-medium">
                            {{ $u->created_at->format('M d, Y') }}
                        </td>

                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button 
                                    type="button" 
                                    @click="editingUser = { id: {{ $u->id }}, name: '{{ addslashes($u->name) }}', email: '{{ $u->email }}', role: '{{ $u->role }}', is_active: {{ $u->is_active ? 'true' : 'false' }} }; editModal = true;"
                                    class="p-1.5 text-slate-400 hover:text-slate-900 rounded-lg hover:bg-slate-100 transition"
                                    title="Edit Staff Member"
                                >
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </button>

                                @if($u->id !== 1 && Auth::guard('admin')->id() !== $u->id)
                                    <form action="{{ route('admin.users.toggle', $u->id) }}" method="POST">
                                        @csrf
                                        <button 
                                            type="submit" 
                                            class="p-1.5 {{ $u->is_active ? 'text-amber-500 hover:text-amber-700' : 'text-emerald-500 hover:text-emerald-700' }} rounded-lg hover:bg-slate-100 transition"
                                            title="{{ $u->is_active ? 'Deactivate User' : 'Activate User' }}"
                                        >
                                            <i data-lucide="{{ $u->is_active ? 'pause-circle' : 'play-circle' }}" class="w-4 h-4"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Permanently remove this staff user?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-rose-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition" title="Delete User">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Create Staff Modal -->
    <div 
        x-show="createModal" 
        x-cloak 
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4"
    >
        <div 
            @click.outside="createModal = false"
            class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-slate-100 space-y-5"
        >
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-black text-slate-900 text-base">Add New Staff Member</h3>
                <button @click="createModal = false" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Full Name</label>
                    <input type="text" name="name" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:ring-2 focus:ring-electric-500">
                </div>

                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Email Address</label>
                    <input type="email" name="email" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:ring-2 focus:ring-electric-500">
                </div>

                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Temporary Password</label>
                    <input type="password" name="password" required minlength="8" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:ring-2 focus:ring-electric-500">
                </div>

                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Access Role</label>
                    <select name="role" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:ring-2 focus:ring-electric-500">
                        <option value="sub_admin">Sub-Admin (Operations Executive — Sensitive Settings & Staff Restricted)</option>
                        <option value="manager">Manager (Catalog, Orders, Marketing)</option>
                        <option value="fulfillment">Fulfillment (Orders, Inventory, Shipping)</option>
                        <option value="support">Support (Reviews, Customer Quotes)</option>
                        <option value="super_admin">Super Admin (Unrestricted System Access)</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="is_active" id="create_active" value="1" checked class="rounded border-slate-300 text-electric-600 focus:ring-electric-500">
                    <label for="create_active" class="text-xs font-bold text-slate-700">Account is Active Immediately</label>
                </div>

                <div class="pt-4 flex items-center justify-end gap-2 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="px-4 py-2.5 rounded-xl font-bold text-xs text-slate-600 hover:bg-slate-100 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl font-bold text-xs text-white bg-electric-600 hover:bg-electric-700 shadow-md transition">Create Staff Member</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Staff Modal -->
    <div 
        x-show="editModal" 
        x-cloak 
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4"
    >
        <div 
            @click.outside="editModal = false"
            class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-slate-100 space-y-5"
        >
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-black text-slate-900 text-base">Edit Staff Member</h3>
                <button @click="editModal = false" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/users') }}/' + (editingUser ? editingUser.id : '')" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Full Name</label>
                    <input type="text" name="name" x-model="editingUser.name" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:ring-2 focus:ring-electric-500">
                </div>

                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Email Address</label>
                    <input type="email" name="email" x-model="editingUser.email" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:ring-2 focus:ring-electric-500">
                </div>

                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Reset Password (leave blank to keep current)</label>
                    <input type="password" name="password" minlength="8" placeholder="••••••••" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:ring-2 focus:ring-electric-500">
                </div>

                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Access Role</label>
                    <select name="role" x-model="editingUser.role" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:ring-2 focus:ring-electric-500">
                        <option value="sub_admin">Sub-Admin (Operations Executive)</option>
                        <option value="manager">Manager</option>
                        <option value="fulfillment">Fulfillment</option>
                        <option value="support">Support</option>
                        <option value="super_admin">Super Admin</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="is_active" id="edit_active" value="1" :checked="editingUser?.is_active" class="rounded border-slate-300 text-electric-600 focus:ring-electric-500">
                    <label for="edit_active" class="text-xs font-bold text-slate-700">Account is Active</label>
                </div>

                <div class="pt-4 flex items-center justify-end gap-2 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="px-4 py-2.5 rounded-xl font-bold text-xs text-slate-600 hover:bg-slate-100 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl font-bold text-xs text-white bg-electric-600 hover:bg-electric-700 shadow-md transition">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
