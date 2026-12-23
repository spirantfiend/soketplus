<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $settings = [
            'cod_enabled' => Setting::get('payment_cod_enabled', '1') === '1',
            'bkash_enabled' => Setting::get('payment_bkash_enabled', '1') === '1',
            'bkash_number' => Setting::get('payment_bkash_number', '01408-992449'),
            'bkash_type' => Setting::get('payment_bkash_type', 'Merchant'),
            'bkash_instructions' => Setting::get('payment_bkash_instructions', 'Go to bKash App > Make Payment > Enter Merchant Number 01408-992449 > Counter 1 > Enter Amount > Confirm with PIN. Save your Transaction ID (TrxID).'),
            'nagad_enabled' => Setting::get('payment_nagad_enabled', '1') === '1',
            'nagad_number' => Setting::get('payment_nagad_number', '01408-992449'),
            'nagad_instructions' => Setting::get('payment_nagad_instructions', 'Go to Nagad App > Merchant Pay > Enter Number 01408-992449 > Enter Amount > Confirm with PIN. Save TrxID.'),
            'bank_enabled' => Setting::get('payment_bank_enabled', '1') === '1',
            'bank_name' => Setting::get('payment_bank_name', 'The City Bank PLC'),
            'bank_account_name' => Setting::get('payment_bank_account_name', 'Soket Plus Electrical Limited'),
            'bank_account_number' => Setting::get('payment_bank_account_number', '1102938475001'),
            'bank_branch' => Setting::get('payment_bank_branch', 'Gulshan Avenue Branch, Dhaka'),
            'bank_routing' => Setting::get('payment_bank_routing', '225261489'),
        ];

        return view('admin.payments.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $fields = [
            'payment_cod_enabled' => $request->has('cod_enabled') ? '1' : '0',
            'payment_bkash_enabled' => $request->has('bkash_enabled') ? '1' : '0',
            'payment_bkash_number' => $request->input('bkash_number', '01408-992449'),
            'payment_bkash_type' => $request->input('bkash_type', 'Merchant'),
            'payment_bkash_instructions' => $request->input('bkash_instructions', ''),
            'payment_nagad_enabled' => $request->has('nagad_enabled') ? '1' : '0',
            'payment_nagad_number' => $request->input('nagad_number', '01408-992449'),
            'payment_nagad_instructions' => $request->input('nagad_instructions', ''),
            'payment_bank_enabled' => $request->has('bank_enabled') ? '1' : '0',
            'payment_bank_name' => $request->input('bank_name', 'The City Bank PLC'),
            'payment_bank_account_name' => $request->input('bank_account_name', 'Soket Plus Electrical Limited'),
            'payment_bank_account_number' => $request->input('bank_account_number', '1102938475001'),
            'payment_bank_branch' => $request->input('bank_branch', 'Gulshan Avenue Branch, Dhaka'),
            'payment_bank_routing' => $request->input('bank_routing', '225261489'),
        ];

        foreach ($fields as $key => $value) {
            Setting::set($key, $value, 'payments');
        }

        return back()->with('success', 'Payment gateway instructions and account credentials updated successfully.');
    }
}
