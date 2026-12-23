<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'site_name', 'value' => 'Soket Plus', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Premium Electrical & Electronics Engineering Store', 'group' => 'general'],
            ['key' => 'site_description', 'value' => 'Soket Plus is the leading supplier of commercial, industrial, and residential electrical switchgear, modular sockets, circuit protection, wiring, and smart automation.', 'group' => 'general'],
            ['key' => 'site_email', 'value' => 'sales@soketplus.com', 'group' => 'contact'],
            ['key' => 'support_phone', 'value' => '+880 1408-992449', 'group' => 'contact'],
            ['key' => 'whatsapp_number', 'value' => '+880 1408-992449', 'group' => 'contact'],
            ['key' => 'office_address', 'value' => 'Soket Plus', 'group' => 'contact'],
            
            // Localization & Currency
            ['key' => 'currency_code', 'value' => 'BDT', 'group' => 'localization'],
            ['key' => 'currency_symbol', 'value' => '৳', 'group' => 'localization'],
            ['key' => 'currency_position', 'value' => 'left', 'group' => 'localization'],
            
            // Shipping
            ['key' => 'standard_shipping_rate', 'value' => '80', 'group' => 'shipping'],
            ['key' => 'express_shipping_rate', 'value' => '150', 'group' => 'shipping'],
            ['key' => 'free_shipping_threshold', 'value' => '2500', 'group' => 'shipping'],
            
            // Payment Options
            ['key' => 'enable_cod', 'value' => '1', 'group' => 'payment'],
            ['key' => 'enable_bank_transfer', 'value' => '1', 'group' => 'payment'],
            ['key' => 'bank_details', 'value' => "Bank: IFIC\nAccount Name: Md. Abu Sayed Rana\nAccount Number: 0210323648811\nBranch: Garibe Newaz, Uttara", 'group' => 'payment'],
            
            // Electrician / Contractor Wholesale
            ['key' => 'enable_wholesale_inquiry', 'value' => '1', 'group' => 'features'],
            ['key' => 'announcement_bar_text', 'value' => '⚡ FLASH SALE: Get Up to 25% Off Schneider & Legrand Modular Switches | Free Delivery over ৳2,500', 'group' => 'features'],
        ];

        foreach ($settings as $item) {
            Setting::updateOrCreate(['key' => $item['key']], $item);
        }
    }
}
