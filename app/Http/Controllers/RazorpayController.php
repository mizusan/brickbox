<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;
use Razorpay\Api\Utility;

class RazorpayController extends Controller
{
    public function subscribe(Company $company)
    {
        $plans = Plan::all();
        return view('subscribe', compact('company', 'plans'));
    }

    public function createCompanyOrder(Request $request)
    {
        $request->validate([
            'company_id' => 'required',
            'plan_id' => 'required'
        ]);

        $plan = Plan::findOrFail($request->plan_id);

        $api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));

        // Create Razorpay Order
        $order = $api->order->create([
            'amount' => $plan->price * 100,
            'currency' => 'INR',
            'receipt' => 'order_' . uniqid(),
            'notes' => [
                'company_id' => $request->company_id,
                'plan_id' => $plan->id,
            ],
        ]);

        return response()->json([
            'order_id' => $order->id,
            'key' => env('RAZORPAY_KEY_ID'),
            'amount' => $plan->price * 100,
        ]);
    }

    public function webhook(Request $request)
    {
        $webhookSecret = env('RAZORPAY_WEBHOOK_SECRET');
        $signature = $request->header('X-Razorpay-Signature');

        try {
            $utility = new Utility();
            $utility->verifyWebhookSignature(
                $request->getContent(),
                $signature,
                $webhookSecret
            );
        } catch (\Exception $e) {
            Log::error("Webhook verification failed: " . $e->getMessage());
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        Log::info('Razorpay Webhook Verified Successfully', $request->all());

        $data = $request->all();
        $companyId = $data['payload']['payment']['entity']['notes']['company_id'];
        $planId = $data['payload']['payment']['entity']['notes']['plan_id'];

        $company = Company::find($companyId);

        $company->update([
            'plan_id' => $planId,
            'payment_status' => 'active',
            'subscription_expiry' => now()->addYear(),
        ]);

        Log::info("Webhook Processed for Company ID: $companyId | Plan ID: $planId");

        return response()->json(['status' => 'success'], 200);
    }
}
