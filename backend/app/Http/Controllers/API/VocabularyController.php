<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Vocabulary;
use Illuminate\Http\Request;

class VocabularyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $vocabularies = Vocabulary::all();
        return response()->json($vocabularies);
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
            'word' => 'required|string',
            'translation' => 'required|string',
            'category' => 'required|string',
            'image' => 'nullable|string',
            'voice_ar' => 'nullable|string',
            'voice_en' => 'nullable|string',
        ]);

        $vocabulary = Vocabulary::create($validated);
        return response()->json($vocabulary, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Vocabulary  $vocabulary
     * @return \Illuminate\Http\Response
     */
    public function show(Vocabulary $vocabulary)
    {
        return response()->json($vocabulary);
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
            'word' => 'string',
            'translation' => 'string',
            'category' => 'string',
            'image' => 'nullable|string',
            'voice_ar' => 'nullable|string',
            'voice_en' => 'nullable|string',
        ]);

        $vocabulary->update($validated);
        return response()->json($vocabulary);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Vocabulary  $vocabulary
     * @return \Illuminate\Http\Response
     */
    public function destroy(Vocabulary $vocabulary)
    {
        $vocabulary->delete();
        return response()->json(null, 204);
    }

    /**
     * Get vocabulary by category.
     *
     * @param  string  $category
     * @return \Illuminate\Http\Response
     */
    public function byCategory($category)
    {
        $vocabularies = Vocabulary::where('category', $category)->get();
        return response()->json($vocabularies);
    }
}
