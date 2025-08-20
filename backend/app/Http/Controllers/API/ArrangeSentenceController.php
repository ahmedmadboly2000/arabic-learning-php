<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\ArrangeSentence;
use Illuminate\Http\Request;

class ArrangeSentenceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sentences = ArrangeSentence::all();
        return response()->json($sentences);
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
            'type' => 'required|string',
            'category' => 'required|string',
            'correct' => 'required|string',
            'shuffled' => 'required|array',
        ]);

        $sentence = ArrangeSentence::create($validated);
        return response()->json($sentence, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ArrangeSentence  $arrangeSentence
     * @return \Illuminate\Http\Response
     */
    public function show(ArrangeSentence $arrangeSentence)
    {
        return response()->json($arrangeSentence);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ArrangeSentence  $arrangeSentence
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ArrangeSentence $arrangeSentence)
    {
        $validated = $request->validate([
            'type' => 'string',
            'category' => 'string',
            'correct' => 'string',
            'shuffled' => 'array',
        ]);

        $arrangeSentence->update($validated);
        return response()->json($arrangeSentence);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ArrangeSentence  $arrangeSentence
     * @return \Illuminate\Http\Response
     */
    public function destroy(ArrangeSentence $arrangeSentence)
    {
        $arrangeSentence->delete();
        return response()->json(null, 204);
    }
}
