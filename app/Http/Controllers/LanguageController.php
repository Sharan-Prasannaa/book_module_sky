<?php

namespace App\Http\Controllers;

use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $languages = Language::latest()->get();
        return view('languages.index', compact('languages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('languages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:3|max:100',
            'code' => 'required|string|max:10',
        ]);

        Language::create($request->all());

        return redirect()->route('languages.index')->with('success','Language created successfully');
    }

    public function edit(Language $language)
    {
        return view('languages.edit', compact('language'));
    }

    /**
     * Update the specified resource in storage.
     */
     public function update(Request $request, Language $language)
    {
        $request->validate([
            'name' => 'required|string|min:3|max:100',
            'code' => 'required|string|max:10',
        ]);

        $language->update($request->all());

        return redirect()->route('languages.index')->with('success','Language Updated successfully');
    }

    public function destroy(Language $language)
    {
        $language->delete();
        return back();
    }
}
