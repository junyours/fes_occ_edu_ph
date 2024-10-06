<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Questionnaire;
use App\Models\ClassList;
use App\Models\User;
use App\Models\QuestList;
use App\Models\Filename;
use App\Models\GradeList;
use App\Models\Prerequisite;
use App\Models\PhSchoolYr;
use App\Models\PhClassList;
use Illuminate\Http\Request;
//use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Mail\UserCredentialsMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;


class EvaluationController extends Controller
{

        public function index()
        {
            $user = Auth::user();
            $evaluations = Evaluation::with('question', 'filename')->get();
            $questions = Questionnaire::all();

            return view('components.evaluation.eval', compact('evaluations', 'questions', 'user'));
        }

        public function getQuestions($evaluationId)
        {
            $evaluation = Evaluation::findOrFail($evaluationId);
            $questions = $evaluation->question;

            return response()->json($questions);
        }

        public function getFilename($evaluationId)
        {
            $evaluation = Evaluation::findOrFail($evaluationId);
            $filenames = $evaluation->filename()->pluck('filename')->toArray();

            if (!empty($filenames)) {
                return response()->json(['filenames' => $filenames]);
            } else {
                return response()->json(['filenames' => []]);
            }
        }



        public function updateStatus($evaluationId)
        {
            DB::beginTransaction();

            try {
                // Find the evaluation with the given ID
                $evaluation = Evaluation::findOrFail($evaluationId);

                // Check if there are questions associated with the evaluation
                if ($evaluation->question()->exists()) {
                    // Deactivate all evaluations except the selected one
                    Evaluation::where('evaluation_id', '<>', $evaluation->evaluation_id)->update(['status' => 0]);

                    // Activate the selected evaluation and its questions
                    $evaluation->update(['statuspub' => 1, 'status' => 1]);
                    $evaluation->question()->update(['status' => 1]);

                    DB::commit();

                    return response()->json(['message' => 'Evaluation published successfully']);
                } else {
                    DB::rollback();
                    return response()->json(['error' => 'Please add question first before to deploy this evaluation.']);
                }
            } catch (\Exception $e) {
                // An error occurred, rollback the transaction
                DB::rollback();

                return response()->json(['error' => 'Failed to update status']);
            }
        }




        public function update(Request $request, $evaluationId)
        {
            // Validate the incoming request data
            $validatedData = $request->validate([
                'status' => 'required|in:0,1',
            ]);
        
            // Find the evaluation by ID
            $evaluation = Evaluation::find($evaluationId);
        
            if (!$evaluation) {
                return redirect()->back()->with('error', 'Evaluation not found!');
            }
        
            // Check if the request is to set the status to active
            if ($validatedData['status'] == 1) {
                if ($evaluation->statuspub == 0) {
                
                    return response()->json(['error' => 'Status cannot be activate because the evaluation need to be deployed.'], 422);
                }
                // Find other evaluations with active status
                $otherActiveEvaluations = Evaluation::where('status', 1)->where('evaluation_id', '!=', $evaluationId)->first();
        
                // If there is other active evaluation, update it to inactive
                if ($otherActiveEvaluations) {
                    $otherActiveEvaluations->status = 0;
                    $otherActiveEvaluations->save();
                }
            }
        
            // Update the evaluation attributes
            $evaluation->status = $validatedData['status'];
            $evaluation->save();
        
            return response()->json(['message' => 'Evaluation updated successfully!']);
        }

        public function update_date(Request $request, $evaluationId)
        {
            // Validate the incoming request data
            $validatedData = $request->validate([
                'eval_edate' => 'required',
            ]);
        
            // Find the evaluation by ID
            $evaluation = Evaluation::find($evaluationId);
        
            if (!$evaluation) {
                return redirect()->back()->with('error', 'Date not found!');
            }
        
        
            // Update the evaluation attributes
            $evaluation->eval_edate = $validatedData['eval_edate'];
            $evaluation->save();
        
            return response()->json(['message' => 'Evaluation updated successfully!']);
        }
}