<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlphabetLetter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlphabetController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $letters = AlphabetLetter::paginate(20);
        return view('admin.alphabet.index', compact('letters'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.alphabet.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'letter' => 'required|string|max:10',
            'name_en' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'voice_ar' => 'nullable|file|mimes:mp3,wav,ogg|max:5120',
            'voice_en' => 'nullable|file|mimes:mp3,wav,ogg|max:5120',
        ]);
        
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('images/alphabet', 'public');
        }
        
        if ($request->hasFile('voice_ar')) {
            $validated['voice_ar'] = $request->file('voice_ar')->store('audio/alphabet', 'public');
        }
        
        if ($request->hasFile('voice_en')) {
            $validated['voice_en'] = $request->file('voice_en')->store('audio/alphabet', 'public');
        }
        
        AlphabetLetter::create($validated);
        
        return redirect()->route('admin.alphabet.index')
                         ->with('success', 'Alphabet letter created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AlphabetLetter  $alphabetLetter
     * @return \Illuminate\Http\Response
     */
    public function show(AlphabetLetter $alphabetLetter)
    {
        return view('admin.alphabet.show', compact('alphabetLetter'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AlphabetLetter  $alphabetLetter
     * @return \Illuminate\Http\Response
     */
    public function edit(AlphabetLetter $alphabetLetter)
    {
        return view('admin.alphabet.edit', compact('alphabetLetter'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AlphabetLetter  $alphabetLetter
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AlphabetLetter $alphabetLetter)
    {
        $validated = $request->validate([
            'letter' => 'required|string|max:10',
            'name_en' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'voice_ar' => 'nullable|file|mimes:mp3,wav,ogg|max:5120',
            'voice_en' => 'nullable|file|mimes:mp3,wav,ogg|max:5120',
        ]);
        
        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($alphabetLetter->image) {
                Storage::disk('public')->delete($alphabetLetter->image);
            }
            $validated['image'] = $request->file('image')->store('images/alphabet', 'public');
        }
        
        // Handle Arabic audio upload
        if ($request->hasFile('voice_ar')) {
            // Delete old audio if exists
            if ($alphabetLetter->voice_ar) {
                Storage::disk('public')->delete($alphabetLetter->voice_ar);
            }
            $validated['voice_ar'] = $request->file('voice_ar')->store('audio/alphabet', 'public');
        }
        
        // Handle English audio upload
        if ($request->hasFile('voice_en')) {
            // Delete old audio if exists
            if ($alphabetLetter->voice_en) {
                Storage::disk('public')->delete($alphabetLetter->voice_en);
            }
            $validated['voice_en'] = $request->file('voice_en')->store('audio/alphabet', 'public');
        }
        
        $alphabetLetter->update($validated);
        
        return redirect()->route('admin.alphabet.index')
                         ->with('success', 'Alphabet letter updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AlphabetLetter  $alphabetLetter
     * @return \Illuminate\Http\Response
     */
    public function destroy(AlphabetLetter $alphabetLetter)
    {
        // Delete associated files
        if ($alphabetLetter->image) {
            Storage::disk('public')->delete($alphabetLetter->image);
        }
        
        if ($alphabetLetter->voice_ar) {
            Storage::disk('public')->delete($alphabetLetter->voice_ar);
        }
        
        if ($alphabetLetter->voice_en) {
            Storage::disk('public')->delete($alphabetLetter->voice_en);
        }
        
        $alphabetLetter->delete();
        
        return redirect()->route('admin.alphabet.index')
                         ->with('success', 'Alphabet letter deleted successfully.');
    }
}
