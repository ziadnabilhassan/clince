<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SubscriptionStatus;
use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RoleandpramtionSeeder;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with('domain')->latest()->get();

        return view('admin.tenants.index', compact('tenants'));
    }

    public function create()
    {
        $plans = Plan::where('is_active', 1)->latest()->get();

        return view('admin.tenants.create', compact('plans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'full_name' => 'required|string|max:255',
            'clinic_name' => 'required|string|max:255',
            'email' => 'required|email|unique:domains,email',
            'phone' => 'required|string|max:20',
            'domain' => 'required|string|unique:domains,domain',
            'password' => 'required|confirmed|min:6',
            'plan_id' => 'required|exists:plans,id',
        ]);

        $plan = Plan::findOrFail($request->plan_id);

        $tenant = Tenant::create([
            'first_name' => $request->first_name,
            'full_name' => $request->full_name,
            'clinic_name' => $request->clinic_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'is_active' => 1,
        ]);

        $tenant->domains()->create([
            'domain' => $request->domain,
            'email' => $request->email,
        ]);

        $tenant->run(function () use ($request) {

            $user = User::create([
                'name' => $request->full_name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
            ]);
            app(RoleandpramtionSeeder::class)->run();
            $user->assignRole('admin');

        });

        $startsAt = now();
        $endsAt = $this->calculateEndDate($startsAt, $plan);
        $price = $this->calculatePlanPrice($plan);

        Subscription::create([
            'tenant_id' => $tenant->id,
            'plan_id' => $plan->id,
            'status' => SubscriptionStatus::ACTIVE->value,
            'price' => $price,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
        ]);

        return redirect()
            ->route('tenants.show', $tenant->id)
            ->with('success', 'Tenant created successfully');
    }

    private function calculateEndDate($date, $plan)
    {
        return match ($plan->duration_type) {
            'day' => Carbon::parse($date)->addDays($plan->duration),
            'month' => Carbon::parse($date)->addMonths($plan->duration),
            'year' => Carbon::parse($date)->addYears($plan->duration),
            default => Carbon::parse($date)->addMonth(),
        };
    }

    private function calculatePlanPrice($plan)
    {
        return match ($plan->duration_type) {
            'day' => ($plan->price / 30) * $plan->duration,
            'month' => $plan->price * $plan->duration,
            'year' => $plan->price * ($plan->duration * 12),
            default => $plan->price,
        };
    }

    // TenantController.php

    public function show(string $id)
    {
        $tenant = Tenant::with(['domain', 'subscriptions.plan'])->findOrFail($id);
        $current = $tenant->subscriptions->where('status', 'active')->sortByDesc('id')->first();

        $plans = Plan::where('is_active', 1)->get();

        return view('admin.tenants.show', compact('tenant', 'current', 'plans'));
    }

    public function destroy(Request $request)
    {
        Tenant::findOrFail($request->id)->delete();

        return back()->with('success', 'Tenant deleted successfully');
    }

    public function disable($id)
    {
        Tenant::findOrFail($id)->update([
            'is_active' => 0,
        ]);

        return back()->with('success', 'Tenant disabled successfully');
    }

    public function active($id)
    {
        Tenant::findOrFail($id)->update([
            'is_active' => 1,
        ]);

        return back()->with('success', 'Tenant activated successfully');
    }

    public function changeSubscription(Request $request, Tenant $tenant)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $plan = Plan::findOrFail($request->plan_id);

        Subscription::where('tenant_id', $tenant->id)
            ->where('status', 'active')
            ->update([
                'status' => SubscriptionStatus::CANCELLED->value,
                'cancelled_at' => now(),
            ]);

        $startsAt = now();
        $endsAt = $this->calculateEndDate($startsAt, $plan);
        $price = $this->calculatePlanPrice($plan);

        Subscription::create([
            'tenant_id' => $tenant->id,
            'plan_id' => $plan->id,
            'status' => SubscriptionStatus::ACTIVE->value,
            'price' => $price,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
        ]);

        return back()->with('success', 'Subscription changed successfully');
    }

    public function cancelSubscription(Tenant $tenant)
    {
        Subscription::where('tenant_id', $tenant->id)
            ->where('status', 'active')
            ->update([
                'status' => SubscriptionStatus::CANCELLED->value,
                'cancelled_at' => now(),
            ]);

        return back()->with('success', 'Subscription cancelled');
    }
}
