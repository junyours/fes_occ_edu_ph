<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\ClassList;
use App\Models\Report;
use Illuminate\Support\Facades\Http;
use Sentiment\Analyzer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use DB;
 
class DepartmentController extends Controller
{

    public function index()
    {
        $dept = Auth::user()->program_head;

        return view('department_dash.profile.profile', compact('dept'));
    }


    public function update(Request $request)
    {
        $dh = Auth::user()->program_head;

        // Validate the form data
        $request->validate([
            'dh_firstname' => 'required|string|max:255',
            'dh_middlename' => 'nullable|string|max:255',
            'dh_lastname' => 'required|string|max:255',
        ]);


        // Update other information
        $dh->dh_firstname = $request->input('dh_firstname');
        $dh->dh_middlename = $request->input('dh_middlename');
        $dh->dh_lastname = $request->input('dh_lastname');

        $dh->save();

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    public function facultyList()
    {
        $user = Auth::user();
        
        $dept= $user->program_head->department;

        // DB::enableQueryLog();
        $detail = ClassList::select('class_list.faculty', 'class_list.program')
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('class_list.program', $dept)
        ->where('evaluation.status', 1)
        ->groupBy('class_list.faculty', 'class_list.program')
        ->get();

        return view('department_dash.evaluation.faculty', compact('detail', 'user'));
    }

    public function subjects($faculty, $program)
    {
        $subjects = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->select('class_list.faculty', 'class_list.program', 'class_list.subject')
        ->where('class_list.program', $program)
        ->where('class_list.faculty', $faculty)
        ->where('evaluation.status', 1)
        ->groupBy('class_list.faculty', 'class_list.program', 'class_list.subject')
        ->get();

        return view('department_dash.evaluation.subjects', ['faculty' => $faculty, 'program' => $program, 'subjects' => $subjects]);
    }


    private function compressComment($comment)
    {
        // Split the comment into words
        $words = preg_split('/\s+/', $comment);
    
        return $words;
    }
    
    public function result($facultyName, $subjectName)
    {
            $reports = Report::all();
    
            // Fetch the faculty and subject based on their names
            $faculty = ClassList::where('faculty', $facultyName)
            ->first();
    
            $subject = ClassList::where('subject', $subjectName)
            ->first();
    
            if (!$faculty || $subject) {
                // Handle the case where the subject is not found
            }
    
            // Use the subject ID to fetch questions and means
            $facultyId = $faculty->faculty;
            $subjectId = $subject->subject;
    
            // Fetch the questions and their means
            $mean = DB::table('answers')
                ->select('evaluation.school_year', 'evaluation.semester', 'eval_question.question', 'eval_question.criteria', 
                DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
                ->join('eval_question', 'answers.question_id', '=', 'eval_question.question_id')
                ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
                ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
                ->where('class_list.faculty', $facultyId)
                ->where('class_list.subject', $subjectId)
                ->where('evaluation.status', 1)
                ->groupBy('eval_question.criteria', 'eval_question.question', 'evaluation.school_year', 'evaluation.semester')
                ->get();
    
            //school year and semester for summary report
            $details = DB::table('answers')
                ->select('evaluation.school_year', 'evaluation.semester')
                ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
                ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
                ->where('class_list.faculty', $facultyId)
                ->where('class_list.subject', $subjectId)
                ->where('evaluation.status', 1)
                ->groupBy('evaluation.school_year', 'evaluation.semester')
                ->get();
    
            //for comment
            $responses = DB::table('answers')
                ->select('comments.comment')
                ->join('eval_question', 'answers.question_id', '=', 'eval_question.question_id')
                ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
                ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
                ->join('comments', 'class_list.cl_id', '=', 'comments.cl_id')
                ->where('class_list.faculty', $facultyId)
                ->where('class_list.subject', $subjectId)
                ->where('evaluation.status', 1)
                ->groupBy('comments.comment')
                ->get();
    
            // Calculate the mean for each question
            $totalMean = $mean->sum('Mean');
            $numQuestions = $mean->count();
    
            // Calculate the mean for each criteria
            $criteriaMean = $mean->groupBy('criteria')
            ->map(function ($groupedItems) {
                return $groupedItems->avg('Mean');
            });
    
            $sumMean = $criteriaMean->sum();
            $countMean = $criteriaMean->count();
            
            // Calculate the overall mean
            $overallMeanCriteria = $countMean > 0 ? $sumMean / $countMean : 0; //Criteria
    
            $overallMean = $numQuestions > 0 ? $totalMean / $numQuestions : 0; //Question (i used this one)
    
    
            $comments = DB::table('comments')
            ->select('comment')
            ->join('class_list', 'comments.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('class_list.faculty', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('evaluation.status', 1)
            ->get();
    
    
            $analyzer = new Analyzer();
    
            $sentiments = [];
    
            foreach ($comments as $comment) {
                $sentimentScore = $analyzer->getSentiment($comment->comment);
    
                $commentText = $comment->comment;
    
                if ($sentimentScore >= 0.2) {
                    $sentiments[] = ['comment' => $commentText, 'sentiment' => 'Good'];
                } else {
                    $sentiments[] = ['comment' => $commentText, 'sentiment' => 'Bad'];
                }
            }
    
    
        // // Extract and combine repeated words from all comments
        // $allWords = [];
        // foreach ($comments as $comment) {
        //     $words = $this->compressComment($comment->comment);
        //     $allWords = array_merge($allWords, $words);
        // }
    
        // // Find unique repeated words
        // $repeatedWords = array_unique(array_diff_assoc($allWords, array_unique($allWords)));
    
    
        // foreach ($comments as $response) {
        //     $text = $response->comment;
        //     $analysis = SentimentAnalysis::analyze($text);
        
        //     if ($analysis->isPositive()) {
        //         // The comment is positive
        //     } elseif ($analysis->isNegative()) {
        //         // The comment is negative
        //     } else {
        //         // The comment is neutral or mixed
        //     }
        // }
     
        return view('department_dash.evaluation.fac_result', compact('reports', 'faculty', 'subject', 'facultyName', 'subjectName', 'mean', 'criteriaMean', 'overallMean', 'details', 'responses', 'comments', 'sentiments'));
    }
}

