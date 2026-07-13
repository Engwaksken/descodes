<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cohort;
use App\Models\Venture;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VentureController extends Controller
{
    public function index(Request $request)
    {
        $query = Venture::with('cohort')->withCount('mentors')->latest();

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $ventures = $query->get();
        $statuses = Venture::statuses();

        return view('admin.ventures.index', compact('ventures', 'statuses'));
    }

    public function create()
    {
        return view('admin.ventures.form', [
            'venture' => new Venture,
            'cohorts' => Cohort::orderBy('name')->get(),
            'sectors' => Venture::sectors(),
            'stages' => Venture::stages(),
            'statuses' => Venture::statuses(),
        ]);
    }

    public function store(Request $request)
    {
        Venture::create($this->validated($request));

        return redirect()->route('admin.ventures.index')->with('status', 'Venture added.');
    }

    public function edit(Venture $venture)
    {
        return view('admin.ventures.form', [
            'venture' => $venture,
            'cohorts' => Cohort::orderBy('name')->get(),
            'sectors' => Venture::sectors(),
            'stages' => Venture::stages(),
            'statuses' => Venture::statuses(),
        ]);
    }

    public function update(Request $request, Venture $venture)
    {
        $venture->update($this->validated($request));

        return redirect()->route('admin.ventures.index')->with('status', 'Venture updated.');
    }

    public function destroy(Venture $venture)
    {
        $venture->delete();

        return redirect()->route('admin.ventures.index')->with('status', 'Venture deleted.');
    }

    public function approve(Venture $venture)
    {
        $venture->update(['status' => 'approved']);

        return back()->with('status', "'{$venture->name}' approved.");
    }

    public function reject(Venture $venture)
    {
        $venture->update(['status' => 'rejected']);

        return back()->with('status', "'{$venture->name}' rejected.");
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'founder_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'sector' => ['nullable', 'string', 'max:100'],
            'stage' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'cohort_id' => ['nullable', 'exists:cohorts,id'],
            'status' => ['required', Rule::in(array_keys(Venture::statuses()))],
        ]);
    }
}
