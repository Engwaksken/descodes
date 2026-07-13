<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cohort;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CohortController extends Controller
{
    public function index()
    {
        $cohorts = Cohort::withCount('ventures')->orderByDesc('start_date')->get();

        return view('admin.cohorts.index', compact('cohorts'));
    }

    public function create()
    {
        return view('admin.cohorts.form', ['cohort' => new Cohort]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['name']);

        Cohort::create($data);

        return redirect()->route('admin.cohorts.index')->with('status', 'Cohort created.');
    }

    public function edit(Cohort $cohort)
    {
        return view('admin.cohorts.form', compact('cohort'));
    }

    public function update(Request $request, Cohort $cohort)
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['name']);

        $cohort->update($data);

        return redirect()->route('admin.cohorts.index')->with('status', 'Cohort updated.');
    }

    public function destroy(Cohort $cohort)
    {
        $cohort->delete();

        return redirect()->route('admin.cohorts.index')->with('status', 'Cohort deleted.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(array_keys(Cohort::statuses()))],
        ]);
    }
}
