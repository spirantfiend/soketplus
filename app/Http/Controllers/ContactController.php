<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Setting;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display the contact & support page.
     */
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        $contactInfo = [
            'phone' => $settings['support_phone'] ?? '+880 1408-992449',
            'phone_secondary' => '+880 9638-268150',
            'whatsapp' => $settings['whatsapp_number'] ?? '+880 1408-992449',
            'email' => $settings['site_email'] ?? 'sales@soketplus.com',
            'email_support' => 'support@soketplus.com',
            'address' => 'Plot 42, Electric Avenue, Commercial Hub, Dhaka 1212, Bangladesh',
            'warehouse_address' => 'Central Logistics & Distribution Hub, Savar Industrial Zone, Dhaka',
            'hours_weekday' => 'Saturday – Thursday: 9:00 AM – 8:00 PM',
            'hours_weekend' => 'Friday: Closed (Emergency & Contractor Desk On-Call)',
        ];

        return view('contact', compact('contactInfo'));
    }

    /**
     * Store a contact form submission.
     */
    public function store(Request $request)
    {
        // Simple honeypot anti-spam protection
        if ($request->filled('website_url_hp')) {
            return back()->with('success', 'Thank you for reaching out! Your message has been received.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:25',
            'subject' => 'nullable|string|max:150',
            'message' => 'required|string|max:3000',
        ]);

        $validated['ip_address'] = $request->ip();
        $validated['is_read'] = false;

        Contact::create($validated);

        return back()->with('success', 'Thank you for contacting Soket Plus! Your message has been received. Our support team will get in touch with you shortly.');
    }
}
