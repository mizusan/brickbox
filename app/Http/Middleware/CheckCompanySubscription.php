<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Filament\Facades\Filament;

class CheckCompanySubscription
{
    public function handle(Request $request, Closure $next): Response
    {

        if ($request->routeIs('filament.company.pages.payment')) {
            return $next($request);
        }

        if ($request->routeIs('filament.company.pages.dashboard')) {
            return $next($request);
        }
        $user = Filament::auth()->user();

        // If not logged in or doesn't have company
        if (!$user || !$user->company) {
            return redirect()->route('filament.company.pages.payment');
        }

        $company = $user->company;

        // No plan selected yet
        if (!$company->plan_id) {
            return redirect()->route('filament.company.pages.payment')
                ->with('warning', 'Please select a subscription plan.');
        }

        // Not active
        if ($company->payment_status !== 'active') {
            return redirect()->route('filament.company.pages.payment')
                ->with('warning', 'Your subscription is not active.');
        }

        // Expired subscription
        if ($company->subscription_expiry && now()->greaterThan($company->subscription_expiry)) {
            return redirect()->route('filament.company.pages.payment')
                ->with('warning', 'Your subscription has expired. Renew now.');
        }

        return $next($request);
    }
}
