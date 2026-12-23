@extends('layouts.app')

@section('title', 'Contact & Technical Support — Soket Plus Bangladesh')
@section('meta_description', 'Contact Soket Plus customer service, engineering support, corporate office, and central logistics in Dhaka. Call +880 1408-992449 or WhatsApp for quick response.')

@section('structured_data')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "ContactPage",
  "name": "Soket Plus Contact & Customer Support",
  "description": "Get in touch with Soket Plus technical sales, customer support, and warehouse operations in Bangladesh.",
  "url": "{{ url()->current() }}",
  "mainEntity": {
    "@@type": "Organization",
    "name": "Soket Plus",
    "telephone": "{{ $contactInfo['phone'] }}",
    "email": "{{ $contactInfo['email'] }}",
    "address": {
      "@@type": "PostalAddress",
      "streetAddress": "Plot 42, Electric Avenue, Commercial Hub",
      "addressLocality": "Dhaka",
      "postalCode": "1212",
      "addressCountry": "BD"
    },
    "openingHours": "Sa-Th 09:00-20:00"
  }
}
</script>
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen py-8 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 sm:space-y-12">

        <!-- Breadcrumbs -->
        <nav class="flex items-center gap-2 text-xs text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-electric-600 transition">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="font-bold text-slate-800">Contact & Support</span>
        </nav>

        <!-- Page Header -->
        <div class="text-center max-w-3xl mx-auto space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-electric-50 border border-electric-200 text-electric-700 text-xs font-black tracking-wide uppercase">
                <i data-lucide="headphones" class="w-3.5 h-3.5 text-electric-600"></i>
                <span>Customer Care & Engineering Desk</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                Get in Touch with <span class="text-electric-600">Soket Plus</span>
            </h1>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                Whether you have questions about architectural piano switches, require B2B bulk electrical supplies, or need order support, our team in Dhaka is ready to help.
            </p>
        </div>

        <!-- Success Flash Message -->
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 sm:p-5 flex items-start gap-3 shadow-xs">
                <div class="p-1 bg-emerald-100 rounded-lg text-emerald-600 shrink-0 mt-0.5">
                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-emerald-900">Message Received Successfully!</h2>
                    <p class="text-xs text-emerald-700 mt-0.5">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- 4 Quick Channels Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            
            <!-- 1. Phone Card -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/90 shadow-xs hover:shadow-md hover:border-electric-300 transition-all flex flex-col justify-between group">
                <div class="space-y-3">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-electric-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i data-lucide="phone-call" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Direct Helpline</div>
                        <h2 class="text-lg font-black text-slate-900 mt-0.5">Phone Support</h2>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Talk directly to customer care & technical specialists.</p>
                    </div>
                    <div class="pt-2 space-y-1 text-xs">
                        <div class="font-bold text-slate-900 flex items-center justify-between">
                            <span>Main:</span>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactInfo['phone']) }}" class="text-electric-600 hover:underline font-mono font-bold">{{ $contactInfo['phone'] }}</a>
                        </div>
                        <div class="font-medium text-slate-600 flex items-center justify-between">
                            <span>Wholesale:</span>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactInfo['phone_secondary']) }}" class="text-slate-800 hover:text-electric-600 hover:underline font-mono">{{ $contactInfo['phone_secondary'] }}</a>
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactInfo['phone']) }}" class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 bg-electric-50 hover:bg-electric-600 text-electric-700 hover:text-white rounded-xl text-xs font-bold transition">
                        <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                        <span>Call Us Now</span>
                    </a>
                </div>
            </div>

            <!-- 2. WhatsApp Card -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/90 shadow-xs hover:shadow-md hover:border-emerald-300 transition-all flex flex-col justify-between group">
                <div class="space-y-3">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i data-lucide="message-circle" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Fastest Response</span>
                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Online
                            </span>
                        </div>
                        <h2 class="text-lg font-black text-slate-900 mt-0.5">WhatsApp Desk</h2>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Instant quote inquiries, photos, and order updates.</p>
                    </div>
                    <div class="pt-2 text-xs">
                        <div class="font-bold text-slate-900 flex items-center justify-between">
                            <span>Number:</span>
                            <span class="font-mono text-emerald-700 font-bold">{{ $contactInfo['whatsapp'] }}</span>
                        </div>
                        <div class="text-[11px] text-slate-400 mt-1">Average reply within 15 minutes during office hours.</div>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contactInfo['whatsapp']) }}?text={{ urlencode('Hello Soket Plus! I have an inquiry regarding your electrical products.') }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl text-xs font-bold transition shadow-xs">
                        <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                        <span>Chat on WhatsApp</span>
                    </a>
                </div>
            </div>

            <!-- 3. Email Card -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/90 shadow-xs hover:shadow-md hover:border-indigo-300 transition-all flex flex-col justify-between group">
                <div class="space-y-3">
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i data-lucide="mail" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Official Inquiries</div>
                        <h2 class="text-lg font-black text-slate-900 mt-0.5">Email Support</h2>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Submit RFP tenders, invoices, or customer service tickets.</p>
                    </div>
                    <div class="pt-2 space-y-1 text-xs">
                        <div class="font-semibold text-slate-800 flex items-center justify-between truncate">
                            <span class="text-slate-500">Sales:</span>
                            <a href="mailto:{{ $contactInfo['email'] }}" class="text-indigo-600 hover:underline font-mono text-[11px] truncate">{{ $contactInfo['email'] }}</a>
                        </div>
                        <div class="font-semibold text-slate-800 flex items-center justify-between truncate">
                            <span class="text-slate-500">Support:</span>
                            <a href="mailto:{{ $contactInfo['email_support'] }}" class="text-slate-700 hover:text-indigo-600 hover:underline font-mono text-[11px] truncate">{{ $contactInfo['email_support'] }}</a>
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <a href="mailto:{{ $contactInfo['email'] }}" class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 bg-indigo-50 hover:bg-indigo-600 text-indigo-700 hover:text-white rounded-xl text-xs font-bold transition">
                        <i data-lucide="send" class="w-3.5 h-3.5"></i>
                        <span>Send Email</span>
                    </a>
                </div>
            </div>

            <!-- 4. Business Hours & Office Card -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/90 shadow-xs hover:shadow-md hover:border-flare-300 transition-all flex flex-col justify-between group">
                <div class="space-y-3">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i data-lucide="clock" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Schedule</span>
                            @php
                                $bdDay = now('Asia/Dhaka')->dayOfWeek; // 5 is Friday
                                $bdHour = now('Asia/Dhaka')->hour;
                                $isOpen = ($bdDay !== 5) && ($bdHour >= 9 && $bdHour < 20);
                            @endphp
                            @if($isOpen)
                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Open Now
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Closed Now
                                </span>
                            @endif
                        </div>
                        <h2 class="text-lg font-black text-slate-900 mt-0.5">Business Hours</h2>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Office, warehouse dispatch, and customer counter.</p>
                    </div>
                    <div class="pt-1 space-y-1.5 text-xs text-slate-700">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold">Sat – Thu:</span>
                            <span class="font-medium text-slate-900">9:00 AM – 8:00 PM</span>
                        </div>
                        <div class="flex justify-between items-center text-slate-500">
                            <span class="font-semibold">Friday:</span>
                            <span class="text-[11px] text-amber-700 font-medium">Closed (Contractor on-call)</span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-slate-100 text-[11px] text-slate-400 flex items-center gap-1">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400 shrink-0"></i>
                    <span class="truncate">Dhaka 1212, Bangladesh</span>
                </div>
            </div>

        </div>

        <!-- Main Interactive Section: Contact Form + Google Map & Info -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Left: Contact Form (7 cols) -->
            <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-10 border border-slate-200 shadow-xs space-y-6">
                <div>
                    <div class="inline-flex items-center gap-1.5 text-xs font-bold text-electric-600 uppercase tracking-wider mb-1">
                        <i data-lucide="mail-check" class="w-4 h-4"></i>
                        <span>Online Inquiry Form</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                        Send Us a Direct Message
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Fill out the form below. Your request will be directly dispatched to our customer care and operations desk in Dhaka.
                    </p>
                </div>

                <!-- Validation Errors Alert -->
                @if(isset($errors) && $errors->any())
                    <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl p-4 text-xs space-y-1">
                        <div class="font-bold flex items-center gap-1.5">
                            <i data-lucide="alert-circle" class="w-4 h-4 text-rose-500"></i>
                            <span>Please correct the errors below:</span>
                        </div>
                        <ul class="list-disc list-inside pl-1 space-y-0.5 text-rose-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-4 sm:space-y-5">
                    @csrf

                    <!-- Anti-spam Honeypot -->
                    <div class="hidden" aria-hidden="true">
                        <input type="text" name="website_url_hp" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Full Name -->
                        <div class="space-y-1.5">
                            <label for="name" class="block text-xs font-bold text-slate-700">
                                Your Full Name <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    value="{{ old('name', auth()->user()?->name) }}" 
                                    required 
                                    placeholder="e.g. Engr. Tanvir Ahmed" 
                                    class="w-full bg-slate-50 border border-slate-300 focus:bg-white focus:border-electric-600 focus:ring-2 focus:ring-electric-100 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 placeholder-slate-400 transition"
                                >
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="user" class="w-4 h-4"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Email Address -->
                        <div class="space-y-1.5">
                            <label for="email" class="block text-xs font-bold text-slate-700">
                                Email Address <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    value="{{ old('email', auth()->user()?->email) }}" 
                                    required 
                                    placeholder="tanvir@example.com" 
                                    class="w-full bg-slate-50 border border-slate-300 focus:bg-white focus:border-electric-600 focus:ring-2 focus:ring-electric-100 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 placeholder-slate-400 transition"
                                >
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="mail" class="w-4 h-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Phone Number -->
                        <div class="space-y-1.5">
                            <label for="phone" class="block text-xs font-bold text-slate-700">
                                Phone Number <span class="text-slate-400 font-normal">(Optional for WhatsApp/Callback)</span>
                            </label>
                            <div class="relative">
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    name="phone" 
                                    value="{{ old('phone', auth()->user()?->phone) }}" 
                                    placeholder="+880 1700-000000" 
                                    class="w-full bg-slate-50 border border-slate-300 focus:bg-white focus:border-electric-600 focus:ring-2 focus:ring-electric-100 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 placeholder-slate-400 transition"
                                >
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="phone" class="w-4 h-4"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Department / Subject -->
                        <div class="space-y-1.5">
                            <label for="subject" class="block text-xs font-bold text-slate-700">
                                Subject / Inquiry Type
                            </label>
                            <div class="relative">
                                <select 
                                    id="subject" 
                                    name="subject" 
                                    class="w-full bg-slate-50 border border-slate-300 focus:bg-white focus:border-electric-600 focus:ring-2 focus:ring-electric-100 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 transition appearance-none cursor-pointer"
                                >
                                    <option value="General Inquiry" {{ old('subject') === 'General Inquiry' ? 'selected' : '' }}>General Inquiry</option>
                                    <option value="Contractor & Wholesale Bulk Quote" {{ old('subject') === 'Contractor & Wholesale Bulk Quote' ? 'selected' : '' }}>Contractor & Wholesale Bulk Quote</option>
                                    <option value="Technical Specifications & Installation" {{ old('subject') === 'Technical Specifications & Installation' ? 'selected' : '' }}>Technical Specifications & Installation</option>
                                    <option value="Order Tracking & Shipping Status" {{ old('subject') === 'Order Tracking & Shipping Status' ? 'selected' : '' }}>Order Tracking & Shipping Status</option>
                                    <option value="Warranty & Replacement Claim" {{ old('subject') === 'Warranty & Replacement Claim' ? 'selected' : '' }}>Warranty & Replacement Claim</option>
                                    <option value="Dealership & Partnership" {{ old('subject') === 'Dealership & Partnership' ? 'selected' : '' }}>Dealership & Partnership</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Message Body -->
                    <div class="space-y-1.5">
                        <label for="message" class="block text-xs font-bold text-slate-700">
                            Your Message or Specifications <span class="text-rose-500">*</span>
                        </label>
                        <textarea 
                            id="message" 
                            name="message" 
                            rows="5" 
                            required 
                            placeholder="Please provide details about your requirements, project location, or questions..." 
                            class="w-full bg-slate-50 border border-slate-300 focus:bg-white focus:border-electric-600 focus:ring-2 focus:ring-electric-100 rounded-2xl p-3.5 text-xs text-slate-900 placeholder-slate-400 transition resize-y"
                        >{{ old('message') }}</textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <button 
                            type="submit" 
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl text-xs font-extrabold shadow-md hover:shadow-lg transition-all active:scale-95 cursor-pointer"
                        >
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>Send Message</span>
                        </button>
                        <div class="flex items-center gap-2 text-[11px] text-slate-500 text-center sm:text-right">
                            <i data-lucide="shield-check" class="w-4 h-4 text-emerald-500 shrink-0"></i>
                            <span>Your contact details are encrypted and kept strictly confidential.</span>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Right: Address, Google Map & Fast Assistance (5 cols) -->
            <div class="lg:col-span-5 space-y-6">

                <!-- Physical Address & Google Map Card -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-5">
                    <div class="space-y-1">
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Corporate & Logistics Hub</div>
                        <h2 class="text-xl font-black text-slate-900">Headquarters & Showroom</h2>
                    </div>

                    <div class="space-y-3 text-xs text-slate-700">
                        <div class="flex items-start gap-3">
                            <div class="p-2 bg-slate-100 rounded-xl text-electric-600 shrink-0 mt-0.5">
                                <i data-lucide="map-pin" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <div class="font-bold text-slate-900">Registered Office & Experience Center:</div>
                                <p class="text-slate-600 mt-0.5 leading-relaxed">{{ $contactInfo['address'] }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="p-2 bg-slate-100 rounded-xl text-slate-600 shrink-0 mt-0.5">
                                <i data-lucide="warehouse" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <div class="font-bold text-slate-900">Central Factory & Warehouse:</div>
                                <p class="text-slate-600 mt-0.5 leading-relaxed">{{ $contactInfo['warehouse_address'] }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Google Map Responsive Embed -->
                    <div class="space-y-2 pt-2">
                        <div class="relative w-full h-64 sm:h-72 rounded-2xl overflow-hidden border border-slate-200 shadow-inner bg-slate-100 group">
                            <!-- Responsive Google Map Iframe for Dhaka Commercial Hub -->
                            <iframe 
                                title="Soket Plus Corporate Office Map"
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.9024424683054!2d90.3972633!3d23.777176!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c7715a40c607%3A0xd64f16a1d912106e!2sDhaka%2C%20Bangladesh!5e0!3m2!1sen!2sbd!4v1700000000000!5m2!1sen!2sbd" 
                                class="w-full h-full border-0" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade"
                            ></iframe>
                            <!-- Interactive overlay indicator -->
                            <div class="absolute bottom-2 left-2 right-2 bg-white/95 backdrop-blur-xs p-2.5 rounded-xl border border-slate-200/80 shadow-md flex items-center justify-between gap-2 text-xs">
                                <div class="flex items-center gap-2 truncate">
                                    <span class="w-2.5 h-2.5 rounded-full bg-electric-600 shrink-0"></span>
                                    <span class="font-bold text-slate-800 truncate">Soket Plus Operations Desk</span>
                                </div>
                                <a 
                                    href="https://maps.google.com/?q=23.777176,90.399452" 
                                    target="_blank" 
                                    rel="noopener noreferrer" 
                                    class="shrink-0 px-2.5 py-1 bg-electric-600 hover:bg-electric-700 text-white rounded-lg text-[11px] font-bold transition flex items-center gap-1"
                                >
                                    <span>Open Map</span>
                                    <i data-lucide="external-link" class="w-3 h-3"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Support Promises & Service Badges -->
                <div class="bg-gradient-to-br from-slate-900 to-slate-800 text-white rounded-3xl p-6 sm:p-8 space-y-4 shadow-xl">
                    <div class="flex items-center gap-2 text-flare-400 text-xs font-black uppercase tracking-wider">
                        <i data-lucide="zap" class="w-4 h-4"></i>
                        <span>The Soket Plus Guarantee</span>
                    </div>
                    <h2 class="text-lg font-black tracking-tight">Direct Factory Support & Integrity</h2>
                    <ul class="space-y-3 text-xs text-slate-300">
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="shield-check" class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5"></i>
                            <span><strong>100% Genuine Certified:</strong> Silver contact points, flame-retardant virgin polycarbonate.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="truck" class="w-4 h-4 text-cyan-400 shrink-0 mt-0.5"></i>
                            <span><strong>Rapid Courier Logistics:</strong> 24-48 hours delivery across all 64 districts in Bangladesh.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="rotate-ccw" class="w-4 h-4 text-rose-400 shrink-0 mt-0.5"></i>
                            <span><strong>Hassle-Free Warranty:</strong> Up to 5-year replacement guarantee on certified switchgear.</span>
                        </li>
                    </ul>
                </div>

            </div>

        </div>

    </div>
</div>
@endsection
