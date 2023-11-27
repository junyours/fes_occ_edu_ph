<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QuestList;
use App\Models\Evaluation;
use DB;

class EvalQuestController extends Controller
{
    public function index($schoolYear, $semester)
{
    // Retrieve the evaluation for the specified school year and semester
    $evaluation = Evaluation::where('school_year', $schoolYear)->first();

    $sem = Evaluation::where('semester', $semester)->first();

    if (!$evaluation || !$sem) {

        return redirect()->back()->with('error', 'Evaluation Questionnaire not found!');
    }

    $sy = $evaluation->school_year;
    $semester = $sem->semester;

    // Retrieve the criteria and questions for the specified evaluation
    $evalquest = QuestList::where('school_year', $sy)
        ->where('semester', $semester)
        ->get();
    
    $adds = Evaluation::with('question')->where('statuspub', 0)->get();

   

    return view('components.evaluation.questionnaire_eval', compact('evalquest', 'adds'));
}

public function store(Request $request)
{
    $evaluationId = $request->input('evaluation');
    $usedQuestionnaireId = $request->input('school_year');

    // Retrieve the selected Evaluation data
    $selectedEvaluation = Evaluation::find($evaluationId);

    // Retrieve all related Used Questionnaire data based on the selected school_year
    $usedQuestionnaires = QuestList::where('evaluation_id', $usedQuestionnaireId)->get();

    if ($selectedEvaluation && $usedQuestionnaires->isNotEmpty()) {
        foreach ($usedQuestionnaires as $usedQuestionnaire) {
            // Check if the questionnaire already exists for the selected evaluation
            $existingQuestionnaire = QuestList::where('evaluation_id', $evaluationId)
                ->where('question_id', $usedQuestionnaire->question_id)
                ->first();

            if (!$existingQuestionnaire) {
                // Create a new EvalQuestion instance for each questionnaire
                $newQuestionnaire = new QuestList();

                // Set the attributes for the new questionnaire
                $newQuestionnaire->question_id = $usedQuestionnaire->question_id;
                $newQuestionnaire->question = $usedQuestionnaire->question;
                $newQuestionnaire->criteria_id = $usedQuestionnaire->criteria_id;
                $newQuestionnaire->criteria = $usedQuestionnaire->criteria;
                $newQuestionnaire->evaluation_id = $selectedEvaluation->evaluation_id;
                $newQuestionnaire->school_year = $selectedEvaluation->school_year;
                $newQuestionnaire->semester = $selectedEvaluation->semester;

                // Save the new questionnaire
                $newQuestionnaire->save();
            } else {
                // Return with an error message for duplicate questionnaires
                return redirect()->back()->with('error', 'This questionnaire is already added for this evaluation.');
            }
        }

        // Redirect or return a response as needed
        // For example:
        return redirect()->back()->with('success', 'New questionnaires created successfully!');
    }

    // Handle the case where the selections were invalid or data not found
    return redirect()->back()->with('error', 'Invalid selections or data not found!');
}

}

 // $evalquest = DB::table('answers')
    //     ->select('eval_question.question', 'eval_question.criteria', 'eval_question.question_id')
    //     ->join('eval_question', 'answers.question_id', '=', 'eval_question.question_id')
    //     ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
    //     ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
    //     ->where('evaluation.school_year', $sy)
    //     ->where('evaluation.semester', $semester)
    //     ->groupBy('eval_question.criteria', 'eval_question.question', 'eval_question.question_id')
    //     ->get();