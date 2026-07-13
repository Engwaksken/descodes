<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function index()
    {
        $files = Media::latest()->get();

        return view('admin.media.index', compact('files'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,gif,webp,svg', 'max:8192'],
        ]);

        $upload = $request->file('file');
        $safeName = Str::slug(pathinfo($upload->getClientOriginalName(), PATHINFO_FILENAME));
        $filename = $safeName.'-'.time().'.'.$upload->getClientOriginalExtension();

        $path = $upload->storeAs('uploads', $filename, 'public');

        Media::create([
            'filename' => $filename,
            'original_name' => $upload->getClientOriginalName(),
            'path' => 'storage/'.$path,
            'filetype' => $upload->getClientOriginalExtension(),
            'filesize' => $upload->getSize(),
            'uploaded_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.media.index')->with('status', 'File uploaded successfully.');
    }

    public function destroy(Media $media)
    {
        Storage::disk('public')->delete(str_replace('storage/', '', $media->path));
        $media->delete();

        return redirect()->route('admin.media.index')->with('status', 'File deleted.');
    }
}
