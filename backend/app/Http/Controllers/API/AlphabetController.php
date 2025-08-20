<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\AlphabetLetter;
use Illuminate\Http\Request;

class AlphabetController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $letters = AlphabetLetter::all();
        return response()->json($letters);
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
            'letter' => 'required|string',
            'name_en' => 'required|string',
            'voice_ar' => 'nullable|string',
            'voice_en' => 'nullable|string',
            'image' => 'nullable|string',
        ]);

        $letter = AlphabetLetter::create($validated);
        return response()->json($letter, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AlphabetLetter  $alphabetLetter
     * @return \Illuminate\Http\Response
     */
    public function show(AlphabetLetter $alphabetLetter)
    {
        return response()->json($alphabetLetter);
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
            'letter' => 'string',
            'name_en' => 'string',
            'voice_ar' => 'nullable|string',
            'voice_en' => 'nullable|string',
            'image' => 'nullable|string',
        ]);

        $alphabetLetter->update($validated);
        return response()->json($alphabetLetter);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AlphabetLetter  $alphabetLetter
     * @return \Illuminate\Http\Response
     */
    public function destroy(AlphabetLetter $alphabetLetter)
    {
        $alphabetLetter->delete();
        return response()->json(null, 204);
    }
}
