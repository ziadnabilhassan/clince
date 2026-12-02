<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::latest()->get();

        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.plans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'slug'          => 'nullable|string|max:255|unique:plans,slug',
            'price'         => 'required|numeric|min:0',
            'duration'      => 'required|integer|min:1',
            'duration_type' => 'required|in:day,month,year',
            'is_active'     => 'required|boolean',
        ]);

        Plan::create([
            'name'          => $request->name,
            'slug'          => Str::slug($request->name),
            'price'         => $request->price,
            'duration'      => $request->duration,
            'duration_type' => $request->duration_type,
            'is_active'     => $request->is_active,
        ]);

        return redirect()
            ->route('plans.index')
            ->with('success', 'Plan created successfully');
    }

    public function edit(string $id)
    {
        $plan = Plan::findOrFail($id);

        return view('admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, string $id)
    {
        $plan = Plan::findOrFail($id);

        $request->validate([
            'name'          => 'required|string|max:255',
            'slug'          => 'required|string|max:255|unique:plans,slug,' . $plan->id,
            'price'         => 'required|numeric|min:0',
            'duration'      => 'required|integer|min:1',
            'duration_type' => 'required|in:day,month,year',
            'is_active'     => 'required|boolean',
        ]);

        $plan->update([
            'name'          => $request->name,
            'slug'          => Str::slug($request->slug),
            'price'         => $request->price,
            'duration'      => $request->duration,
            'duration_type' => $request->duration_type,
            'is_active'     => $request->is_active,
        ]);

        return redirect()
            ->route('plans.index')
            ->with('success', 'Plan updated successfully');
    }

    public function destroy(Request $request)
    {
        Plan::findOrFail($request->id)->delete();

        return back()->with('success', 'Plan deleted successfully');
    }
}