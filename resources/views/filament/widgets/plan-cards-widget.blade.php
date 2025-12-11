<x-filament::section class="space-y-6">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold">Choose Your Subscription Plan</h1>
        <p class="text-gray-600 mt-2">Upgrade to unlock full business features</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        @php
        $sortedPlans = $plans->sortBy(function ($plan) {
        return match (strtolower($plan->name)) {
        'basic' => 1,
        'pro' => 2,
        'premium' => 3,
        default => 4,
        };
        });

        $currentPlanRank = $company && $company->plan
        ? match (strtolower($company->plan->name)) {
        'basic' => 1,
        'pro' => 2,
        'premium' => 3,
        default => 0,
        }
        : 0;
        @endphp

        @foreach($sortedPlans as $plan)
        @php
        $planRank = match (strtolower($plan->name)) {
        'basic' => 1,
        'pro' => 2,
        'premium' => 3,
        default => 4,
        };
        @endphp

        <x-filament::card class="text-center hover:shadow-lg transition p-6">

            <h3 class="text-2xl font-bold mb-3">
                @switch(strtolower($plan->name))
                @case('basic') 🥉 Bronze - Basic @break
                @case('pro') 🥈 Silver - Pro @break
                @case('premium') 🥇 Gold - Premium @break
                @default {{ $plan->name }}
                @endswitch
            </h3>

            <p class="text-3xl font-bold text-primary-600 mb-4">₹{{ $plan->price }}</p>

            {{-- BUTTON LOGIC --}}
            @if($currentPlanRank === $planRank)
            <x-filament::badge color="success" class="block mb-3">Current Plan</x-filament::badge>
            <x-filament::button disabled class="w-full">Active</x-filament::button>

            @elseif($currentPlanRank > $planRank)
            <x-filament::button disabled color="gray" class="w-full">Not Available</x-filament::button>

            @else
            
            <x-filament::button color="primary" class="w-full" wire:click="alert('hh')">
                Upgrade
            </x-filament::button>

            @endif

        </x-filament::card>
        @endforeach

    </div>
    @push('page.footer')
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>
        window.payNow = function(planId) {

            fetch("{{ route('razorpay.createOrder') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    },
                    body: JSON.stringify({
                        company_id: "{{ $company->id }}",
                        plan_id: planId,
                    }),
                })
                .then(res => res.json())
                .then(data => {
                    const rzp = new Razorpay({
                        key: data.key,
                        amount: data.amount,
                        currency: "INR",
                        name: "{{ $company->name }}",
                        order_id: data.order_id,
                        handler: () => window.location.href = "{{ route('filament.company.pages.dashboard') }}",
                    });

                    rzp.open();
                });
        }
    </script>


    @endpush

</x-filament::section>