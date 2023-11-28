<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ClassList;
use App\Models\Category;
use App\Models\QuestList;
use App\Models\Answer;
use App\Models\Comment;
use App\Models\Evaluation;

class StudEvalController extends Controller
{

    public function index()
    {
        // Get the currently logged-in student
        $user = Auth::user();
        $student = $user->id_number;

        // Get class lists based on evaluation status
        $classLists = ClassList::with('evaluation', 'answers')
            ->whereHas('evaluation', function ($query) {
                // Filter by evaluation status (e.g., status = 1 for active evaluations)
                $query->where('status', 1);
            })
            ->where('id_no', $student)
            ->get();

        return view('student_dash.stud_eval.eval', [
            'student' => $student,
            'classLists' => $classLists,
        ], compact('user'));
    }

    public function show($evaluation, $faculty, $sub, $sy, $sem)
{
    // Fetch the evaluation record based on school year and semester
    $evaluationRecord = Evaluation::where('school_year', $sy)->where('semester', $sem)->first();

    if (!$evaluationRecord) {
        // Handle the case where the evaluation record is not found
        // You might want to redirect or display an error message
    }

    $criterias = Category::all();

    $datas = QuestList::join('evaluation', 'eval_question.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('eval_question.evaluation_id', $evaluation)
        ->where('evaluation.school_year', $sy)
        ->where('evaluation.semester', $sem)
        ->get();

    $student = Auth::user()->id_number;

    // Fetch the student's answers for this faculty, subject, and evaluation
    $studentAnswers = Answer::whereHas('classList', function ($query) use ($faculty, $sub, $student, $evaluationRecord) {
        $query->where('faculty', $faculty)
            ->where('subject', $sub)
            ->where('id_no', $student)
            ->where('evaluation_id', $evaluationRecord->evaluation_id);
    })->get();

    // Fetch the comments associated with the answers
    $comments = Comment::whereIn('cl_id', $studentAnswers->pluck('cl_id'))->get();

    return view('student_dash.stud_eval.answer', [
        'faculty' => $faculty,
        'sub' => $sub,
        'student' => $student,
        'studentAnswers' => $studentAnswers,
        'comments' => $comments,
        'school_year' => $evaluationRecord->school_year,
        'semester' => $evaluationRecord->semester,
    ], compact('criterias', 'datas'));
}



}
