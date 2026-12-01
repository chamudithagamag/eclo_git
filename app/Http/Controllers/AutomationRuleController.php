<?php

namespace App\Http\Controllers;

use App\Models\AutomationRule;
use App\Models\Courier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AutomationRuleController extends Controller
{
    public function index(): View
    {
        $rules = AutomationRule::with('courier')->orderBy('id')->get();

        return view('automation-rules.index', compact('rules'));
    }

    public function create(): View
    {
        $couriers = Courier::orderBy('name')->get();

        return view('automation-rules.create', compact('couriers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        AutomationRule::create($data);

        return redirect()->route('automation-rules.index')->with('success', 'Automation rule created.');
    }

    public function destroy(AutomationRule $automationRule): RedirectResponse
    {
        $automationRule->delete();

        return redirect()->route('automation-rules.index')->with('success', 'Automation rule removed.');
    }

    public function toggle(AutomationRule $automationRule): RedirectResponse
    {
        $automationRule->update(['is_active' => ! $automationRule->is_active]);

        return back()->with('success', 'Automation rule updated.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'field' => ['required', 'in:weight'],
            'operator' => ['required', 'in:>,<,>=,<=,='],
            'value' => ['required', 'numeric', 'min:0'],
            'courier_id' => ['required', 'exists:couriers,id'],
        ]) + ['action' => 'assign_courier', 'is_active' => true];
    }
}
