<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Investor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InvestorController extends Controller
{
    public function index(Request $request)
    {
        $query = Investor::latest();

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $investors = $query->get();
        $statuses = Investor::statuses();

        return view('admin.investors.index', compact('investors', 'statuses'));
    }

    public function create()
    {
        return view('admin.investors.form', [
            'investor' => new Investor,
            'types' => Investor::types(),
            'statuses' => Investor::statuses(),
        ]);
    }

    public function store(Request $request)
    {
        Investor::create($this->validated($request));

        return redirect()->route('admin.investors.index')->with('status', 'Investor added.');
    }

    public function edit(Investor $investor)
    {
        return view('admin.investors.form', [
            'investor' => $investor,
            'types' => Investor::types(),
            'statuses' => Investor::statuses(),
        ]);
    }

    public function update(Request $request, Investor $investor)
    {
        $investor->update($this->validated($request));

        return redirect()->route('admin.investors.index')->with('status', 'Investor updated.');
    }

    public function destroy(Investor $investor)
    {
        $investor->delete();

        return redirect()->route('admin.investors.index')->with('status', 'Investor deleted.');
    }

    public function approve(Investor $investor)
    {
        $investor->update(['status' => 'approved']);

        return back()->with('status', "'{$investor->name}' approved.");
    }

    public function reject(Investor $investor)
    {
        $investor->update(['status' => 'rejected']);

        return back()->with('status', "'{$investor->name}' rejected.");
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
            'investor_type' => ['required', Rule::in(array_keys(Investor::types()))],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'string', 'max:255'],
            'focus_areas' => ['nullable', 'string'],
            'bio' => ['nullable', 'string'],
            'status' => ['required', Rule::in(array_keys(Investor::statuses()))],
        ]);
    }
}
