<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::withCount('sections')->orderBy('menu_order')->get();

        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.form', ['page' => new Page]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:150', 'unique:pages,slug'],
            'meta_description' => ['nullable', 'string', 'max:300'],
        ]);

        $data['slug'] = Str::slug($data['slug']);
        $data['show_in_menu'] = true;
        $data['is_published'] = true;
        $data['menu_order'] = 99;

        Page::create($data);

        return redirect()->route('admin.pages.index')->with('status', "Page '{$data['title']}' created. Now add content sections to it.");
    }

    public function edit(Page $page)
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:150', Rule::unique('pages', 'slug')->ignore($page->id)],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'menu_order' => ['nullable', 'integer'],
            'show_in_menu' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = Str::slug($data['slug']);
        $data['show_in_menu'] = $request->boolean('show_in_menu');
        $data['is_published'] = $request->boolean('is_published');
        $data['menu_order'] = $data['menu_order'] ?? 0;

        $page->update($data);

        return redirect()->route('admin.pages.index')->with('status', 'Page updated.');
    }

    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()->route('admin.pages.index')->with('status', 'Page deleted.');
    }
}
