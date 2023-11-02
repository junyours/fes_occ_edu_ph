<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Questionnaire;
use App\Models\Evaluation;
use App\Models\User;

class BinController extends Controller
{
    public function criteria(Request $request)
    {
        $criterias = Category::onlyTrashed()->get();
        $questions = Questionnaire::with('criteria')->onlyTrashed()->get();
        $evaluations = Evaluation::onlyTrashed()->get();
        $users = User::onlyTrashed()->get();
        return view('components.bin.archive', compact('criterias', 'questions', 'evaluations', 'users'));
    }

    public function restore($criteriaId)
    {
        $criterias = Category::withTrashed()->find($criteriaId)->restore();

        return back()->with('success', 'Criteria restore successfully');
    }

    public function question($questionId)
    {
        $questions = Questionnaire::withTrashed()->find($questionId)->restore();

        return back()->with('success', 'Question restore successfully');
    }

    public function evaluation($evaluationId)
    {
        $evaluations = Evaluation::withTrashed()->find($evaluationId)->restore();

        return back()->with('success', 'Evaluation restore successfully');
    }

    public function user($userId)
    {
        $users = User::withTrashed()->find($userId)->restore();

        return back()->with('success', 'User restore successfully');
    }

}
