<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vocabulary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VocabularyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Vocabulary::query();
        
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('word', 'like', '%' . $request->search . '%')
                  ->orWhere('translation', 'like', '%' . $request->search . '%');
            });
        }
        
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }
        
        $vocabularies = $query->paginate(20);
        
        return view('admin.vocabulary.index', compact('vocabularies'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.vocabulary.create');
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
            'word' => 'required|string|max:255',
            'translation' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'voice_ar' => 'nullable|file|mimes:mp3,wav,ogg|max:5120',
            'voice_en' => 'nullable|file|mimes:mp3,wav,ogg|max:5120',
        ]);
        
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('images', 'public');
        }
        
        if ($request->hasFile('voice_ar')) {
            $validated['voice_ar'] = $request->file('voice_ar')->store('audio', 'public');
        }
        
        if ($request->hasFile('voice_en')) {
            $validated['voice_en'] = $request->file('voice_en')->store('audio', 'public');
        }
        
        Vocabulary::create($validated);
        
        return redirect()->route('admin.vocabulary.index')
                         ->with('success', 'Vocabulary item created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Vocabulary  $vocabulary
     * @return \Illuminate\Http\Response
     */
    public function show(Vocabulary $vocabulary)
    {
        return view('admin.vocabulary.show', compact('vocabulary'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Vocabulary  $vocabulary
     * @return \Illuminate\Http\Response
     */
    public function edit(Vocabulary $vocabulary)
    {
        return view('admin.vocabulary.edit', compact('vocabulary'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Vocabulary  $vocabulary
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Vocabulary $vocabulary)
    {
        $validated = $request->validate([
            'word' => 'required|string|max:255',
            'translation' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'voice_ar' => 'nullable|file|mimes:mp3,wav,ogg|max:5120',
            'voice_en' => 'nullable|file|mimes:mp3,wav,ogg|max:5120',
        ]);
        
        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($vocabulary->image) {
                Storage::disk('public')->delete($vocabulary->image);
            }
            $validated['image'] = $request->file('image')->store('images', 'public');
        }
        
        // Handle Arabic audio upload
        if ($request->hasFile('voice_ar')) {
            // Delete old audio if exists
            if ($vocabulary->voice_ar) {
                Storage::disk('public')->delete($vocabulary->voice_ar);
            }
            $validated['voice_ar'] = $request->file('voice_ar')->store('audio', 'public');
        }
        
        // Handle English audio upload
        if ($request->hasFile('voice_en')) {
            // Delete old audio if exists
            if ($vocabulary->voice_en) {
                Storage::disk('public')->delete($vocabulary->voice_en);
            }
            $validated['voice_en'] = $request->file('voice_en')->store('audio', 'public');
        }
        
        $vocabulary->update($validated);
        
        return redirect()->route('admin.vocabulary.index')
                         ->with('success', 'Vocabulary item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Vocabulary  $vocabulary
     * @return \Illuminate\Http\Response
     */
    public function destroy(Vocabulary $vocabulary)
    {
        // Delete associated files
        if ($vocabulary->image) {
            Storage::disk('public')->delete($vocabulary->image);
        }
        
        if ($vocabulary->voice_ar) {
            Storage::disk('public')->delete($vocabulary->voice_ar);
        }
        
        if ($vocabulary->voice_en) {
            Storage::disk('public')->delete($vocabulary->voice_en);
        }
        
        $vocabulary->delete();
        
        return redirect()->route('admin.vocabulary.index')
                         ->with('success', 'Vocabulary item deleted successfully.');
    }
}
