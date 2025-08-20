<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vocabulary;
use App\Models\Quiz;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_vocabulary' => Vocabulary::count(),
            'total_quizzes' => Quiz::count(),
            'categories' => Vocabulary::distinct('category')->count('category'),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
