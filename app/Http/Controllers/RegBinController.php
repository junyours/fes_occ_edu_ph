<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Questionnaire;
use App\Models\Evaluation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegBinController extends Controller
{
    public function criteria(Request $request)
    {
        $user = Auth::user();
        $criterias = Category::onlyTrashed()->get();
        $questions = Questionnaire::with('criteria')->onlyTrashed()->get();
        $evaluations = Evaluation::onlyTrashed()->get();
        $users = User::onlyTrashed()->get();
        return view('registrar_dash.bin.reg_archive', compact('criterias', 'questions', 'evaluations', 'users', 'user'));
    }

    public function restore($criteriaId)
    {
        $criterias = Category::withTrashed()->find($criteriaId)->restore();

        return back()->with('success', 'Criteria restore successfully');
    }

    public function criteria_delete($criteriaId)
    {
        $criterias = Category::withTrashed()->where('criteria_id', $criteriaId)->first();

        if ($criterias) {
            $criterias->forceDelete();
        }

        return back();
    }

    public function question($questionId)
    {
        $questions = Questionnaire::withTrashed()->find($questionId)->restore();

        return back()->with('success', 'Question restore successfully');
    }

    public function question_delete($questionId)
    {
        $questions = Questionnaire::withTrashed()->where('question_id', $questionId)->first();

        if ($questions) {
            $questions->forceDelete();
        }

        return back();
    }

    public function evaluation($evaluationId)
    {
        $evaluations = Evaluation::withTrashed()->find($evaluationId)->restore();

        return back()->with('success', 'Evaluation restore successfully');
    }

    public function evaluation_delete($evaluationId)
    {
        $evaluations = Evaluation::withTrashed()->where('evaluation_id', $evaluationId)->first();

        if ($evaluations) {
            $evaluations->forceDelete();
        }

        return back();
    }
    

    public function user($userId)
    {
        $users = User::withTrashed()->find($userId)->restore();

        return back()->with('success', 'User restore successfully');
    }

    public function user_delete($userId)
    {
        $user = User::withTrashed()->where('id', $userId)->first();

        if ($user) {
            $user->forceDelete();
        }

        return back();
    }
}
