<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mediacenter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str; 

class MediacenterController extends Controller
{
    public function index()
    {
        $mediacenters = Mediacenter::with('author')->latest()->get();
        return view('backend.mediacenter.index', compact('mediacenters'));
    }

    public function create()
    {
        return view('backend.mediacenter.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'slug' => 'nullable|unique:mediacenters,slug', 
            'description' => 'nullable', 
        ]);

        Mediacenter::create([
            'title' => $request->title,
            'slug' => $request->slug ?? Str::slug($request->title), 
            'description' => $request->description,
            'author_id' => Auth::id(),
        ]);

        return redirect()->route('admin.mediacenter.create')
            ->with('success', 'Mediacenter entry created successfully.');
    }

    public function edit(Mediacenter $mediacenter)
    {
        return view('backend.mediacenter.edit', compact('mediacenter'));
    }

    public function update(Request $request, Mediacenter $mediacenter)
    {
        $request->validate([
            'title' => 'required',
            'slug' => 'nullable|unique:mediacenters,slug,' . $mediacenter->id,
            'description' => 'nullable', 
        ]);

        $mediacenter->update([
            'title' => $request->title,
            'slug' => $request->slug ?? Str::slug($request->title),
            'description' => $request->description,
        ]);

        return redirect()->route('mediacenter.index')
            ->with('success', 'Mediacenter entry updated successfully.');
    }

    public function destroy(Mediacenter $mediacenter)
    {
        $mediacenter->delete();
        return redirect()->route('mediacenter.index')
            ->with('success', 'Mediacenter entry deleted successfully.');
    }

    public function show(Mediacenter $mediacenter)
    {
        return view('backend.mediacenter.show', compact('mediacenter'));
    }
}