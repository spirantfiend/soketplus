<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title' => 'About Soket Plus',
                'slug' => 'about-us',
                'meta_title' => 'About Soket Plus — Electrical Manufacturing Leader in Bangladesh',
                'meta_description' => 'Learn about Soket Plus factory heritage, architectural switchgear manufacturing, and certified electrical distribution across Bangladesh.',
                'content' => "## Engineering Electrical Excellence\n\nSoket Plus is an authentic electrical manufacturing brand proudly established in Bangladesh. We produce high-grade architectural piano switches, frameless modular gang switches, heavy multi-bit extension sockets, universal batten holders, and rechargeable inverter emergency LED lighting.\n\n### Our Manufacturing Principles\n\n1. **High Copper Conductivity**: Every switchgear terminal and socket contact is engineered with virgin phosphor bronze and pure copper alloys to reduce resistance, eliminate arcing, and lower operating heat.\n2. **Flame-Retardant Polycarbonate (PC)**: Our outer casings and gang plates are pressed from UV-stabilized, high-impact polycarbonate rated for flame-retardant self-extinction.\n3. **Precision Mechanical Action**: Designed for over 40,000 continuous switching cycles with firm tactile response and zero bounce.\n\n### Direct Wholesale & Nationwide Contractor Logistics\n\nFrom our central distribution hub at Plot 42, Electric Avenue, Commercial Hub, Dhaka 1212, we dispatch nationwide orders across all 64 districts in Bangladesh with guaranteed manufacturer warranty coverage.",
                'is_published' => true,
            ],
            [
                'title' => 'Warranty & Replacement Policy',
                'slug' => 'warranty-policy',
                'meta_title' => 'Official Manufacturer Warranty & Replacement Terms — Soket Plus',
                'meta_description' => 'Read official warranty terms and replacement procedures for all Soket Plus electrical switches, holders, extension strips, and LED lighting.',
                'content' => "## Official Factory Warranty Guarantee\n\nEvery authentic product manufactured by Soket Plus carries an official manufacturer warranty. We take full responsibility for product engineering, mechanical endurance, and electrical safety.\n\n### Standard Coverage Windows\n\n- **Spirit Piano Switch Series**: 1 Year Replacement Warranty on mechanical contact failure.\n- **Harmony Modular Gang Series**: 1 Year Replacement Warranty on silver-alloy contact terminals.\n- **Universal Batten & Angle Holders**: 1 Year Replacement Warranty against thermal distortion.\n- **Multi-Bit Extension Sockets**: 1 Year Protection on internal brass busbars and master switchgear.\n- **Emergency Inverter LED Bulbs**: 1 Year Full Replacement on battery cell & driver electronics.\n\n### Easy Claim Process\n\nIf you experience an unexpected fault within your coverage period:\n1. Keep your invoice or order number handy.\n2. Contact our Customer Support Desk via phone at **+880 1408-992-449** or email **sales@soketplus.com**.\n3. Send the item to our Dhaka warehouse or visit an authorized regional dealer for prompt one-to-one replacement.",
                'is_published' => true,
            ],
            [
                'title' => 'Terms & Conditions',
                'slug' => 'terms-and-conditions',
                'meta_title' => 'Terms & Conditions of Electrical Supply — Soket Plus',
                'meta_description' => 'Official contractual terms, purchasing regulations, shipping procedures, and payment guidelines for Soket Plus store.',
                'content' => "## Terms of Service & Supply\n\nWelcome to Soket Plus (soketplus.com). By browsing our catalog, placing retail orders, or requesting contractor wholesale quotations, you agree to the following terms:\n\n### 1. Catalog Pricing & Authenticity\n\nAll prices listed in our catalog are in Bangladeshi Taka (BDT) and reflect official factory MRP or contractor wholesale rates. We guarantee 100% genuine Soket Plus manufactured products.\n\n### 2. Orders & Site Dispatch\n\nOrders submitted through our store are verified promptly. Orders within Dhaka are dispatched within 24 to 48 hours. District parcels outside Dhaka are fulfilled via insured logistics partners.\n\n### 3. Payment Methods\n\nWe support Cash on Delivery (COD), Mobile Banking (bKash & Nagad), and Corporate Bank Transfer to our official City Bank PLC account. Title to goods transfers upon full payment settlement.",
                'is_published' => true,
            ],
            [
                'title' => 'Privacy & Data Protection',
                'slug' => 'privacy-policy',
                'meta_title' => 'Customer Privacy Policy — Soket Plus',
                'meta_description' => 'Understand how Soket Plus securely stores and protects customer contact details, order addresses, and electrical project information.',
                'content' => "## Privacy Policy\n\nAt Soket Plus, protecting the confidentiality of your personal and commercial data is of paramount importance.\n\n### Information We Collect\n\nWhen you place an order or request wholesale quotations, we collect:\n- Customer Name, Email, and Phone Number for parcel dispatch and delivery SMS/call coordination.\n- Shipping and Site Delivery Address.\n- Optional Company Name and VAT/BIN number for commercial Mushak 6.3 invoices.\n\n### Absolute Non-Disclosure\n\nWe **NEVER** sell, lease, or expose your contact numbers or project specifications to external advertisers or telemarketers. Information is solely utilized for delivery logistics and official warranty records.",
                'is_published' => true,
            ],
            [
                'title' => 'Contact Us',
                'slug' => 'contact-us',
                'meta_title' => 'Contact Soket Plus — Electrical Support & Corporate Office',
                'meta_description' => 'Get in touch with Soket Plus technical support, factory customer care desk, contractor order logistics, and showroom visits.',
                'content' => "## Get in Touch with Soket Plus\n\nHave questions about our architectural switchgear, bulk contractor supply, or need technical assistance with electrical installation? Our engineering and sales teams are here to assist you.\n\n### Corporate Office & Central Warehouse\n- **Address**: Plot 42, Electric Avenue, Commercial Hub, Dhaka 1212, Bangladesh\n- **Direct Helpline**: +880 1408-992-449\n- **Wholesale & Orders Desk**: +880 1978-992-440\n- **Email**: sales@soketplus.com / support@soketplus.com\n- **Business Hours**: Saturday – Thursday: 9:00 AM – 7:00 PM\n\n### Contractor & Wholesale Desk\nFor large-scale building construction, apartment electrification, or industrial projects, contact our dedicated project managers for official wholesale catalogs and factory-direct price quotes.",
                'is_published' => true,
            ],
        ];

        foreach ($pages as $p) {
            Page::updateOrCreate(['slug' => $p['slug']], $p);
        }
    }
}
