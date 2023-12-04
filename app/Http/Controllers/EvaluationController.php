<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Questionnaire;
use App\Models\ClassList;
use App\Models\User;
use App\Models\QuestList;
use App\Models\Filename;
use Illuminate\Http\Request;
//use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Mail\UserCredentialsMail;
use Illuminate\Support\Facades\Mail;


class EvaluationController extends Controller
{

        public function index()
        {
            $evaluations = Evaluation::with('question', 'filename')->get();
            $questions = Questionnaire::all();

            return view('components.evaluation.eval', compact('evaluations', 'questions'));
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



        public function store(Request $request)
        {
            // Validate the incoming request data
            $validatedData = $request->validate([
                'school_year' => 'required|string|max:15',
                'semester' => 'required|in:First,Second,Summer',
            ]);

            // Check if an evaluation with the same school_year and semester already exists
            $existingEvaluation = Evaluation::where('school_year', $validatedData['school_year'])
                ->where('semester', $validatedData['semester'])
                ->first();

            if ($existingEvaluation) {
                return redirect('/evaluation')->with('error', 'Evaluation for the selected school year and semester already exists.');
            }

            // If no existing evaluation, create and save the new evaluation
            $evaluation = new Evaluation();
            $evaluation->school_year = $validatedData['school_year'];
            $evaluation->semester = $validatedData['semester'];
            $evaluation->save();

            return redirect('/evaluation')->with('success', 'Evaluation added successfully!');
        }

        public function update(Request $request, $evaluationId)
        {
            // Validate the incoming request data
            $validatedData = $request->validate([
                'school_year' => 'required|string|max:15',
                'semester' => 'required|in:First,Second,Summer',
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
            $evaluation->school_year = $validatedData['school_year'];
            $evaluation->semester = $validatedData['semester'];
            $evaluation->status = $validatedData['status'];
            $evaluation->save();
        
            return response()->json(['message' => 'Evaluation updated successfully!']);
        }
        

        // public function updateStatus(Request $request)
        // {
        //     $schoolYear = $request->input('schoolYear');
        //     $status = $request->input('status');

        //     // Update statuses for all entries with the same school year
        //     Evaluation::where('school_year', $schoolYear)->update(['status' => $status]);

        //     return response()->json(['message' => 'Status updated for all entries with the same school year']);
        // }


        public function archive(Request $request, $evaluationId)
        {

            $evaluation = Evaluation::find($evaluationId);
    
            if (!$evaluation) {
                return redirect()->back()->with('error', 'Evaluation not found!');
            }

            $evaluation->delete();
    
            return redirect()->back()->with('success', 'Evaluation archived successfully!');
        }


        public function classList(Request $request)
        {
            $file = $request->file('file');
            
            // Check if a file was uploaded
            if ($file) {
                $extension = $file->getClientOriginalExtension();

                // Check if the uploaded file has an allowed extension
                if ($extension == 'xlsx' || $extension == 'xls') {
                    $filename = $file->getClientOriginalName();
                    $evaluationId = $request->input('evaluation_id');
                    
                    $original = Filename::create(['evaluation_id' => $evaluationId, 'filename' => $filename]);
                    $duplicateRows = [];
                    
                    $spreadsheet = IOFactory::load($file);
                    $worksheet = $spreadsheet->getActiveSheet();
                    $data = $worksheet->toArray();
                    
                    foreach ($data as $row) {
                        // skip
                        if ($row[0] == 'Program') {
                            continue;
                        }

                        $emailAddress = trim($row[11]);

                        // Validate the email address
                        if (!filter_var($emailAddress, FILTER_VALIDATE_EMAIL)) {
                            continue;
                        }

                        // Check if the data already exists in the database
                        $existingRecord = ClassList::where([
                            'evaluation_id' => $evaluationId,
                            'program' => $row[0],
                            'year_level' => $row[1],
                            'section' => $row[2],
                            'faculty' => $row[3],
                            'subject' => $row[4],
                            'id_no' => $row[5],
                            'stud_lastname' => $row[6],
                            'stud_firstname' => $row[7],
                            'stud_middlename' => $row[8],
                            'gender' => $row[9],
                            'contact_no' => $row[10],
                            'email_add' => $row[11],
                        ])->first();

                        if (!$existingRecord) {

                                ClassList::create([
                                    'evaluation_id' => $evaluationId,
                                    'program' => $row[0],
                                    'year_level' => $row[1],
                                    'section' => $row[2],
                                    'faculty' => $row[3],
                                    'subject' => $row[4],
                                    'id_no' => $row[5],
                                    'stud_lastname' => $row[6],
                                    'stud_firstname' => $row[7],
                                    'stud_middlename' => $row[8],
                                    'gender' => $row[9],
                                    'contact_no' => $row[10],
                                    'email_add' => $row[11],
                                ]);

                                $randomPassword = Str::random(8);
                                // Create a user
                                $user = User::create([
                                    'id_number' => $row[5], 
                                    'password' =>  bcrypt($randomPassword),
                                    'user_type' => 'Student',
                                ]);

                                // Send email to the user
                                Mail::to($emailAddress)->send(new UserCredentialsMail($user->id_number, $randomPassword));
   
                        } else {
                            $duplicateRows[] = $row;
                        }
                    }
                    
                    if (!empty($duplicateRows)) {
                        return redirect()->back()
                            ->with('error', 'Data duplication, but some were stored, which were not duplicates.')
                            ->with('duplicateRows', $duplicateRows);
                    }
                    
                    return redirect()->back()->with('success', 'Excel file uploaded and processed successfully.');
                } else {
                    return redirect()->back()->with('error', 'Please upload a valid Excel file.');
                }
            } else {
                return redirect()->back()->with('error', 'No file uploaded.');
            }
        }


    //     public function updateStatus(Request $request, $evaluation)
    // {
    //     // Validate the request if needed

    //     $evaluation = Evaluation::findOrFail($evaluation);
    //     $newStatus = $request->input('status');
    //     $evaluation->status = $newStatus;
    //     $evaluation->save();

    //     return response()->json(['status' => 'success', 'newStatus' => $newStatus]);
    // }

    // // Extract school_year and semester from the validated data
            // $schoolYear = $validatedData['school_year'];
            // $semesterId = $validatedData['semester'];

        
            // // Loop through selected questions and create an Evaluation record for each
            // foreach ($selectedCriterias as $criteriaId) {
            //     $evaluation = new Evaluation();
            //     $evaluation->school_year = $schoolYear;
            //     $evaluation->sem_id = $semesterId;
            //     $evaluation->save();
            // }
}