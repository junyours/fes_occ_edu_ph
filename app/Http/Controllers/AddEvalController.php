<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Questionnaire;
use App\Models\Category;
use App\Models\QuestList;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Auth;

class AddEvalController extends Controller
{


        public function index()
    {
        $user = Auth::user();
        $adds = Evaluation::with('question')->where('statuspub', 0)->get();
        //$semesters = Semester::all();
        $questions = Questionnaire::with('criteria')->get();
        $criterias = Category::all();
        $evalquest = QuestList::select('school_year', 'semester', 'status')
            ->groupBy('school_year', 'semester', 'status')
            ->get();

        $used = QuestList::select('evaluation_id', 'school_year', 'semester')
            ->where('status', 1)
            ->groupBy('evaluation_id', 'school_year', 'semester')
            ->get();

        // $data = DB::table('evaluation_list')
        // ->join('semester', 'evaluation_list.sem_id', '=', 'semester.sem_id')
        // ->join('criteria', 'evaluation_list.criteria_id', '=', 'criteria.criteria_id')
        // ->join('questions', 'criteria.criteria_id', '=', 'questions.criteria_id')
        // ->select('evaluation_list.evaluation_id', 'semester.semester', 'criteria.criteria', 'questions.question')
        // ->get();

        return view('components.evaluation.eval_question', compact('adds', 'criterias', 'questions', 'evalquest', 'used', 'user'));
    }


    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'questions' => 'required|array', // Questions in array
            'questions.*' => 'exists:questions,question_id',
            'evaluation' => 'required|exists:evaluation,evaluation_id',
        ]);

        $evalId = $validatedData['evaluation'];

        $evaluation = Evaluation::find($evalId);

        if (!$evaluation) {
            return redirect('/add')->with('error', 'Selected evaluation does not exist.');
        }

        $schoolYear = $evaluation->school_year;
        $semester = $evaluation->semester;

        foreach ($validatedData['questions'] as $selectedQuestionId) {
            $selectedQuestion = Questionnaire::find($selectedQuestionId);

            if (!$selectedQuestion) {
                return redirect('/add')->with('error', 'Selected question does not exist.');
            }

            // Check if the question already exists in QuestList for the given evaluation
            $existingQuestion = QuestList::where('evaluation_id', $evalId)
                ->where('question_id', $selectedQuestion->question_id)
                ->first();

            if (!$existingQuestion) {
                $questList = new QuestList();
                $questList->evaluation_id = $evalId;
                $questList->question_id = $selectedQuestion->question_id;
                $questList->question = $selectedQuestion->question;
                $questList->criteria_id = $selectedQuestion->criteria_id;
                $questList->criteria = $selectedQuestion->criteria->criteria;
                $questList->school_year = $schoolYear;
                $questList->semester = $semester;
                $questList->save();
            } else {
                return redirect('/add')->with('error', 'This question is already added for this evaluation.');
            }
        }

        return redirect('/add')->with('success', 'Evaluation Questionnaire added successfully!');
    }

        

        public function update(Request $request, $evaluationId)
        {
            // Validate the incoming request data
            $validatedData = $request->validate([
                'school_year' => 'required|string|max:15',
                'semester' => 'required',
            ]);

            $evaluation = Evaluation::find($evaluationId);

            if (!$evaluation) {
                return redirect()->back()->with('error', 'Evaluation not found!');
            }

            $evaluation->school_year = $validatedData['school_year'];
            $evaluation->sem_id = $validatedData['semester'];
            $evaluation->save();

            return response()->json(['message' => 'Evaluation updated successfully!']);
        }

        public function archive(Request $request, $evaluationId)
        {

            $evaluation = Evaluation::find($evaluationId);
    
            if (!$evaluation) {
                return redirect()->back()->with('error', 'Evaluation not found!');
            }
    
            $evaluation->delete(); // Soft delete the evaluation
    
            return redirect()->back()->with('success', 'Evaluation archived successfully!');
        }
}
