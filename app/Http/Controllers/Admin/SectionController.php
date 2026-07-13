<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SectionController extends Controller
{
    public function index(Page $page)
    {
        $sections = $page->sections()->withCount('items')->get();
        $sectionTypes = Section::types();

        return view('admin.sections.index', compact('page', 'sections', 'sectionTypes'));
    }

    public function store(Request $request, Page $page)
    {
        $data = $request->validate([
            'section_key' => ['required', 'string', 'max:100'],
            'section_type' => ['required', 'string', Rule::in(array_keys(Section::types()))],
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $data['section_key'] = Str::slug($data['section_key'], '_');
        $data['page_id'] = $page->id;
        $data['sort_order'] = $data['sort_order'] ?? 10;

        $page->sections()->create($data);

        return redirect()->route('admin.pages.sections.index', $page)->with('status', 'Section added.');
    }

    public function update(Request $request, Page $page, Section $section)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? $section->sort_order;

        $section->update($data);

        return redirect()->route('admin.pages.sections.index', $page)->with('status', 'Section updated.');
    }

    public function destroy(Page $page, Section $section)
    {
        $section->delete();

        return redirect()->route('admin.pages.sections.index', $page)->with('status', 'Section deleted.');
    }
}
