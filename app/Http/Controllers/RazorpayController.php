<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Razorpay\Api\Api;

class RazorpayController extends Controller
{

    public function subscribe(Company $company)
    {
        return view('subscribe', ['company' => $company]);
    }


    public function createCompanyOrder(Request $request)
    {
        $company = Company::findOrFail($request->company_id);

        $api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));

        $order = $api->order->create([
            'amount' => $company->plan->price * 100,
            'currency' => 'INR',
            'receipt' => 'order_' . uniqid(),
            'notes' => [
                'company_id' => $company->id,
            ],
        ]);

        return response()->json([
            'order_id' => $order->id,
            'key' => env('RAZORPAY_KEY_ID'),
            'amount' => $company->plan->price * 100,
        ]);
    }

    public function webhook(Request $request)
    {
        $data = $request->all();
        $companyId = $data['payload']['payment']['entity']['notes']['company_id'];

        $company = Company::find($companyId);

        $company->update([
            'status' => 'active',
            'subscription_expiry' => now()->addYear(),
        ]);

        return response()->json(['status' => 'success']);
    }
}
