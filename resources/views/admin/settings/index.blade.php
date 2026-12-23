@extends('layouts.admin')

@section('page_title', 'Store Configuration Settings')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div>
        <h2 class="text-xl font-black text-slate-900 tracking-tight">Platform Configuration</h2>
        <p class="text-xs text-slate-500">Manage store identity, shipping rates, corporate bank account, and logistics policies.</p>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6 text-xs">
        @csrf

        <!-- 1. Store Identity -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">1. Store Identity & Branding</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Store Name</label>
                    <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'Soket Plus' }}" class="w-full p-2.5 border border-slate-300 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Tagline</label>
                    <input type="text" name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}" class="w-full p-2.5 border border-slate-300 rounded-xl">
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Announcement Bar Alert Text</label>
                <input type="text" name="announcement_bar_text" value="{{ $settings['announcement_bar_text'] ?? '' }}" class="w-full p-2.5 border border-slate-300 rounded-xl">
            </div>
        </div>

        <!-- 2. Contacts & Corporate Desk -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">2. Customer Support & Hotline</h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Support Phone Hotline</label>
                    <input type="text" name="support_phone" value="{{ $settings['support_phone'] ?? '' }}" class="w-full p-2.5 border border-slate-300 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">WhatsApp Business</label>
                    <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '' }}" class="w-full p-2.5 border border-slate-300 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Official Sales Email</label>
                    <input type="email" name="site_email" value="{{ $settings['site_email'] ?? '' }}" class="w-full p-2.5 border border-slate-300 rounded-xl">
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Commercial Office Address</label>
                <input type="text" name="office_address" value="{{ $settings['office_address'] ?? '' }}" class="w-full p-2.5 border border-slate-300 rounded-xl">
            </div>
        </div>

        <!-- 3. Logistics & Delivery Rates -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">3. Shipping Rates & Thresholds (৳)</h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Standard Delivery Fee (৳)</label>
                    <input type="number" step="0.01" name="standard_shipping_rate" value="{{ $settings['standard_shipping_rate'] ?? '80' }}" class="w-full p-2.5 border border-slate-300 rounded-xl font-bold">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Express Site Courier Fee (৳)</label>
                    <input type="number" step="0.01" name="express_shipping_rate" value="{{ $settings['express_shipping_rate'] ?? '150' }}" class="w-full p-2.5 border border-slate-300 rounded-xl font-bold">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Free Delivery Threshold (৳)</label>
                    <input type="number" step="0.01" name="free_shipping_threshold" value="{{ $settings['free_shipping_threshold'] ?? '2500' }}" class="w-full p-2.5 border border-slate-300 rounded-xl font-bold">
                </div>
            </div>
        </div>

        <!-- 4. Corporate Bank Wire Details -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">4. Corporate Bank Wire Instructions</h3>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Bank Account & Routing Information (Shown to Customers on Checkout)</label>
                <textarea name="bank_details" rows="5" class="w-full p-3 font-mono border border-slate-300 rounded-xl text-xs">{{ $settings['bank_details'] ?? '' }}</textarea>
            </div>
        </div>

        <!-- 5. SMTP Mail Server -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">5. SMTP Mail Server Configuration</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">SMTP Host</label>
                    <input type="text" name="smtp_host" value="{{ $settings['smtp_host'] ?? env('MAIL_HOST', 'smtp.mailgun.org') }}" class="w-full p-2.5 border border-slate-300 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">SMTP Port</label>
                    <input type="text" name="smtp_port" value="{{ $settings['smtp_port'] ?? env('MAIL_PORT', 587) }}" class="w-full p-2.5 border border-slate-300 rounded-xl">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">SMTP Username</label>
                    <input type="text" name="smtp_username" value="{{ $settings['smtp_username'] ?? env('MAIL_USERNAME') }}" class="w-full p-2.5 border border-slate-300 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">SMTP Password</label>
                    <input type="password" name="smtp_password" value="{{ $settings['smtp_password'] ?? env('MAIL_PASSWORD') }}" class="w-full p-2.5 border border-slate-300 rounded-xl">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Encryption (tls/ssl)</label>
                    <input type="text" name="smtp_encryption" value="{{ $settings['smtp_encryption'] ?? env('MAIL_ENCRYPTION', 'tls') }}" class="w-full p-2.5 border border-slate-300 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Mail From Address</label>
                    <input type="email" name="mail_from_address" value="{{ $settings['mail_from_address'] ?? env('MAIL_FROM_ADDRESS') }}" class="w-full p-2.5 border border-slate-300 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Mail From Name</label>
                    <input type="text" name="mail_from_name" value="{{ $settings['mail_from_name'] ?? env('MAIL_FROM_NAME', 'Soket Plus') }}" class="w-full p-2.5 border border-slate-300 rounded-xl">
                </div>
            </div>
        </div>

        <!-- Save Button -->
        <div>
            <button type="submit" class="w-full py-4 bg-electric-600 hover:bg-electric-700 text-white rounded-2xl font-bold text-xs uppercase tracking-wider transition shadow-lg shadow-electric-600/30">
                Save Platform Configuration
            </button>
        </div>

    </form>

</div>
@endsection
