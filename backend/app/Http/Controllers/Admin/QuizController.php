<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $quizzes = Quiz::paginate(20);
        return view('admin.quizzes.index', compact('quizzes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.quizzes.create');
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
            'type' => 'required|string|max:255',
            'question_en' => 'required|string',
            'question_ar' => 'required|string',
            'choices' => 'required|array|min:2',
            'choices.*' => 'string',
            'correct_answer' => 'required|string',
            'category' => 'required|string|max:255',
        ]);
        
        // Convert choices array to JSON
        $validated['choices'] = json_encode($validated['choices']);
        
        Quiz::create($validated);
        
        return redirect()->route('admin.quizzes.index')
                         ->with('success', 'Quiz created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function show(Quiz $quiz)
    {
        // Decode choices JSON
        $quiz->choices = json_decode($quiz->choices);
        return view('admin.quizzes.show', compact('quiz'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function edit(Quiz $quiz)
    {
        // Decode choices JSON
        $quiz->choices = json_decode($quiz->choices);
        return view('admin.quizzes.edit', compact('quiz'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'question_en' => 'required|string',
            'question_ar' => 'required|string',
            'choices' => 'required|array|min:2',
            'choices.*' => 'string',
            'correct_answer' => 'required|string',
            'category' => 'required|string|max:255',
        ]);
        
        // Convert choices array to JSON
        $validated['choices'] = json_encode($validated['choices']);
        
        $quiz->update($validated);
        
        return redirect()->route('admin.quizzes.index')
                         ->with('success', 'Quiz updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function destroy(Quiz $quiz)
    {
        $quiz->delete();
        
        return redirect()->route('admin.quizzes.index')
                         ->with('success', 'Quiz deleted successfully.');
    }
}
