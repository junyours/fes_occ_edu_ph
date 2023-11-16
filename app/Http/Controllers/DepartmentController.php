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
    
    public function result($facultyName, $subjectName, $program) //RESULT PER FACULTY BASED ON THE STATUS
    {
        $reports = Report::all();

        // Fetch the faculty and subject based on their names
        $faculty = ClassList::where('faculty', $facultyName)
        ->first();

        $subject = ClassList::where('subject', $subjectName)
        ->first();

        $programs = ClassList::where('program', $program)
        ->first();

        if (!$faculty || $subject || $programs) {
            // Handle the case where the subject is not found
        }

        // Use the subject ID to fetch questions and means
        $facultyId = $faculty->faculty;
        $subjectId = $subject->subject;
        $programId = $programs->program;

        // Fetch the questions and their means
        $mean = DB::table('answers')
            ->select('evaluation.school_year', 'evaluation.semester', 'eval_question.question', 'eval_question.criteria', 
            DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('eval_question', 'answers.question_id', '=', 'eval_question.question_id')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('class_list.faculty', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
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
            ->where('class_list.program', $programId)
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
            ->where('class_list.program', $programId)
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

        $criteriaLabels = $mean->pluck('criteria')->unique()->values()->all();


        $sumMean = $criteriaMean->sum();
        $countMean = $criteriaMean->count();
        
        // Calculate the overall mean
        $overallMeanCriteria = $countMean > 0 ? $sumMean / $countMean : 0; //Criteria

        $overallMean = $numQuestions > 0 ? $totalMean / $numQuestions : 0; //Question (i used this one)

        $sectionMeans = DB::table('answers')
            ->select('class_list.section', DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('eval_question', 'answers.question_id', '=', 'eval_question.question_id')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('class_list.faculty', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.status', 1)
            ->groupBy('class_list.section')
            ->get();

        // Calculate the mean for each section
        $sectionMeans = $sectionMeans->groupBy('section')
            ->map(function ($groupedItems) {
                return $groupedItems->avg('Mean');
            });

        $sectionLabels = $sectionMeans->keys()->all();

        $studentSubmission = DB::table('answers')
            ->select(DB::raw('COUNT(class_list.id_no) AS noOfStudents'))
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('class_list.faculty', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.status', 1)
            ->groupBy('class_list.id_no')
            ->get();
            
        $countStudent = $studentSubmission->count();


        $positives = DB::table('comments')
        ->select('sentiment.word', 'sentiment.sentiment')
        ->join('class_list', 'comments.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
        ->join('sentiment', 'comments.comment_id', '=', 'sentiment.comment_id')
        ->where('class_list.faculty', $facultyId)
        ->where('class_list.subject', $subjectId)
        ->where('class_list.program', $programId)
        ->where('sentiment.sentiment', 1)
        ->where('evaluation.status', 1)
        ->groupBy('sentiment.word')
        ->groupBy('sentiment.sentiment')
        ->get();

        $negatives = DB::table('comments')
        ->select('sentiment.word', 'sentiment.sentiment')
        ->join('class_list', 'comments.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
        ->join('sentiment', 'comments.comment_id', '=', 'sentiment.comment_id')
        ->where('class_list.faculty', $facultyId)
        ->where('class_list.subject', $subjectId)
        ->where('class_list.program', $programId)
        ->where('sentiment.sentiment', 2)
        ->where('evaluation.status', 1)
        ->groupBy('sentiment.word')
        ->groupBy('sentiment.sentiment')
        ->get();

        $neutrals = DB::table('comments')
        ->select('sentiment.word', 'sentiment.sentiment')
        ->join('class_list', 'comments.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
        ->join('sentiment', 'comments.comment_id', '=', 'sentiment.comment_id')
        ->where('class_list.faculty', $facultyId)
        ->where('class_list.subject', $subjectId)
        ->where('class_list.program', $programId)
        ->where('sentiment.sentiment', 0)
        ->where('evaluation.status', 1)
        ->groupBy('sentiment.word')
        ->groupBy('sentiment.sentiment')
        ->get();

        $totalSentiment = DB::table('comments')
            ->select(
                DB::raw('COUNT(CASE WHEN sentiment.sentiment = 1 THEN 1 END) AS positive'),
                DB::raw('COUNT(CASE WHEN sentiment.sentiment = 2 THEN 1 END) AS negative')
            )
            ->join('class_list', 'comments.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->join('sentiment', 'comments.comment_id', '=', 'sentiment.comment_id')
            ->where('class_list.faculty', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.status', 1)
            ->get();

            $concludeSentiment = $totalSentiment->first()->positive - $totalSentiment->first()->negative;
 
    return view('components.faculty.result', ['concludeSentiment' => $concludeSentiment], compact('facultyId', 'subjectId', 'programId', 'program', 'reports', 'facultyName', 'subjectName', 'mean', 'criteriaMean', 'overallMean', 'details', 'responses', 'positives', 'negatives', 'neutrals', 'criteriaLabels', 'sectionMeans', 'sectionLabels', 'countStudent', 'totalSentiment', 'concludeSentiment'));
}
}

