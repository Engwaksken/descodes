<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Models\SectionItem;
use Illuminate\Http\Request;

class SectionItemController extends Controller
{
    public function index(Section $section)
    {
        $items = $section->items()->get();
        $iconOptions = SectionItem::iconOptions();

        return view('admin.items.index', compact('section', 'items', 'iconOptions'));
    }

    public function store(Request $request, Section $section)
    {
        $data = $this->validated($request);
        $data['section_id'] = $section->id;
        $data['sort_order'] = $data['sort_order'] ?? 10;

        $section->items()->create($data);

        return redirect()->route('admin.sections.items.index', $section)->with('status', 'Item added.');
    }

    public function update(Request $request, Section $section, SectionItem $item)
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');

        $item->update($data);

        return redirect()->route('admin.sections.items.index', $section)->with('status', 'Item updated.');
    }

    public function destroy(Section $section, SectionItem $item)
    {
        $item->delete();

        return redirect()->route('admin.sections.items.index', $section)->with('status', 'Item deleted.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:20'],
            'image' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ]);
    }
}
