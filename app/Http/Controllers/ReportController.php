<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ClassList;
use App\Models\Evaluation;
use App\Models\Faculty;
use App\Models\QuestList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Sentiment\Analyzer;
use PDF;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */

     private function compressComment($comment)
    {
        // Split the comment into words
        $words = preg_split('/\s+/', $comment);

        return $words;
    }

    public function index($facultyName, $subjectName)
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
            ->where('evaluation.status', 1)
            ->get();

            $concludeSentiment = $totalSentiment->first()->positive - $totalSentiment->first()->negative;
 
    return view('components.faculty.result', ['concludeSentiment' => $concludeSentiment], compact('facultyId', 'subjectId', 'reports', 'facultyName', 'subjectName', 'mean', 'criteriaMean', 'overallMean', 'details', 'responses', 'positives', 'negatives', 'neutrals', 'criteriaLabels', 'sectionMeans', 'sectionLabels', 'countStudent', 'totalSentiment', 'concludeSentiment'));
}


    
    public function nonSubmitted()
    {

        $non_submitted = DB::table('class_list')
            ->select('id_no', 'program', 'section', 'stud_firstname', 'stud_lastname', 'stud_middlename')
            ->selectRaw("GROUP_CONCAT(DISTINCT subject) as subjects_with_no_answer")
            ->selectRaw('COUNT(DISTINCT subject) as total_subjects')
            ->selectRaw('COUNT(DISTINCT answers.question_id) as answered_subjects')
            ->leftJoin('answers', 'class_list.cl_id', '=', 'answers.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('evaluation.status', 1)
            ->orderBy('stud_lastname')
            ->groupBy('id_no', 'program', 'section', 'stud_firstname', 'stud_lastname', 'stud_middlename')
            ->havingRaw('total_subjects > answered_subjects OR answered_subjects IS NULL')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('answers')
                    ->whereRaw('answers.cl_id = class_list.cl_id');
            })
            ->get();

    
    

            return view('components.report.non_submitted', compact('non_submitted'));
    }

    public function submitted()
    {
        $lists = DB::table('class_list')
            ->select('id_no', 'stud_firstname', 'stud_lastname', 'stud_middlename')
            ->selectRaw('COUNT(subject) as total_subjects')
            ->leftJoin('answers', function ($join) {
                $join->on('class_list.cl_id', '=', 'answers.cl_id');
            })
            ->selectRaw('COUNT(answers.question_id) as answered_subjects')
            ->groupBy('id_no', 'stud_firstname', 'stud_lastname', 'stud_middlename')
            ->havingRaw('total_subjects = answered_subjects')
            ->get();
        
        return view('components.report.view_liststud', compact('lists'));
    }


    public function exportPdf(Request $request)
    {
        $lists = DB::table('class_list') 
            ->select('id_no', 'stud_firstname', 'stud_lastname', 'stud_middlename')
            ->selectRaw('COUNT(DISTINCT subject) as total_subjects')
            ->leftJoin('answers', function ($join) {
                $join->on('class_list.cl_id', '=', 'answers.cl_id');
            })
            ->selectRaw('COUNT(DISTINCT answers.question_id) as answered_subjects')
            ->groupBy('id_no', 'stud_firstname', 'stud_lastname', 'stud_middlename')
            ->havingRaw('total_subjects = answered_subjects')
            ->get();

        $pdf = PDF::loadView('components.report.export_submitted', compact('lists'));

        return $pdf->download('exported_data.pdf');
    }


    public function report()
    {
        $evaluation = DB::table('answers')
        ->select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
        ->groupBy('evaluation.school_year', 'evaluation.semester')
        ->get();

        return view('components.report.report', compact('evaluation'));
    }

    public function reportDetails($sy, $sem)
    {
        // Fetch the faculty and subject based on their names
        $school_yr = Evaluation::where('school_year', $sy)
        ->first();

        $semester = Evaluation::where('semester', $sem)
        ->first();

        if (!$school_yr || $semester) {
        }

        $syId = $school_yr->shcool_year;
        $semId = $semester->semester;

        $evalDel = DB::table('answers')
        ->select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
        ->where('evaluation.school_year', $syId)
        ->where('evaluation.semester', $semId)
        ->groupBy('evaluation.school_year', 'evaluation.semester')
        ->get();

        $meanFac = DB::table('answers')
            ->select('class_list.faculty', 
            DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->whereIn('evaluation.school_year', $school_yr)
            ->whereIn('evaluation.semester', $semester)
            ->groupBy('class_list.faculty')
            ->orderBy('Mean', 'asc') 
            ->get();

        // Initialize variables with default values
        $lowestFaculty = null;
        $highestFaculty = null;

        if ($meanFac->isNotEmpty()) {
            $lowestFaculty = $meanFac->first();
            $highestFaculty = $meanFac->last();
        }

        $completedStudents = DB::table('class_list')
            ->select('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->selectRaw('COUNT(class_list.subject) as total_subjects')
            ->leftJoin('answers', function ($join) {
                $join->on('class_list.cl_id', '=', 'answers.cl_id');
            })
            ->selectRaw('COUNT(answers.question_id) as answered_subjects')
            ->whereIn('evaluation.school_year', $school_yr)
            ->whereIn('evaluation.semester', $semester)
            ->groupBy('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename')
            ->havingRaw('total_subjects = answered_subjects')
            ->get();

        $totalSubmitted = $completedStudents->count();
        

        // //FOR NON SUBMITTED EVALUATION
        $nonsubmitted = DB::table('class_list')
            ->select('id_no', 'stud_firstname', 'stud_lastname', 'stud_middlename')
            ->selectRaw('COUNT(subject) as total_subjects')
            ->leftJoin('answers', function ($join) {
                $join->on('class_list.cl_id', '=', 'answers.cl_id');
            })
            ->selectRaw('COUNT(answers.question_id) as answered_subjects')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->whereIn('evaluation.school_year', $school_yr)
            ->whereIn('evaluation.semester', $semester)
            ->groupBy('id_no', 'stud_firstname', 'stud_lastname', 'stud_middlename')
            ->havingRaw('total_subjects > answered_subjects OR answered_subjects IS NULL')
            ->get();
    

        // //TOTAL NON SUBMITTED EVALUATION
        $totalnonSubmitted = $nonsubmitted->count();

        $courses = DB::table('class_list')
        ->select('class_list.program', DB::raw('COUNT(DISTINCT class_list.id_no) as student'))
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->whereIn('evaluation.school_year', $school_yr)
        ->whereIn('evaluation.semester', $semester)
        ->groupBy('class_list.program')
        ->get();

        $counts = $courses->count();

        $faculty = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select(DB::raw('COUNT(faculty) AS totalFaculty'))
            ->whereIn('evaluation.school_year', $school_yr)
            ->whereIn('evaluation.semester', $semester)
            ->groupBy('class_list.faculty')
            ->get();;

        $totalFaculty = $faculty->count();

        
        return view('components.report.report_detail', ['lowestFaculty' => $lowestFaculty, 'highestFaculty' => $highestFaculty, 'totalSubmitted' => $totalSubmitted, 'totalnonSubmitted' => $totalnonSubmitted] ,compact('evalDel', 'school_yr', 'semester', 'meanFac', 'courses', 'totalFaculty'));
    }

    public function fac_list($sy, $sem)
    {
        // Fetch the faculty and subject based on their names
        $school_yr = Evaluation::where('school_year', $sy)
        ->first();

        $semester = Evaluation::where('semester', $sem)
        ->first();

        if (!$school_yr || $semester) {
        }


        $faculties = ClassList::join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->select('class_list.faculty', 'evaluation.school_year', 'evaluation.semester')
            ->whereIn('evaluation.school_year', $school_yr)
            ->whereIn('evaluation.semester', $semester)
            ->groupBy('class_list.faculty', 'evaluation.school_year', 'evaluation.semester')
            ->orderBy('class_list.faculty')
            ->get();


        return view('components.report.fac_list', compact('faculties', 'school_yr', 'semester'));
    }

    public function subject_list($faculty, $sy, $sem)
    {
        // Fetch the faculty and subject based on their names
        $school_yr = Evaluation::where('school_year', $sy)
        ->first();

        $semester = Evaluation::where('semester', $sem)
        ->first();

        if (!$school_yr || $semester) {
        }

        $subjects = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select('class_list.faculty', 'class_list.program', 'class_list.subject')
            ->where('class_list.faculty', $faculty)
            ->whereIn('evaluation.school_year', $school_yr)
            ->whereIn('evaluation.semester', $semester)
            ->groupBy('class_list.faculty', 'class_list.program', 'class_list.subject')
            ->get();

        $sy = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select('evaluation.school_year', 'evaluation.semester')
            ->where('class_list.faculty', $faculty)
            ->whereIn('evaluation.school_year', $school_yr)
            ->whereIn('evaluation.semester', $semester)
            ->groupBy('evaluation.school_year', 'evaluation.semester')
            ->get();
 

        $meanPerSub = DB::table('answers')
            ->select('class_list.subject',
            DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('class_list.faculty', $faculty)
            ->whereIn('evaluation.school_year', $school_yr)
            ->whereIn('evaluation.semester', $semester)
            ->groupBy('class_list.subject')
            ->get();

        return view('components.report.fac_load', ['faculty' => $faculty, 'subjects' => $subjects, 'meanPerSub' => $meanPerSub, 'sy' => $sy]);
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


        // $analyzer = new Analyzer();

        // $sentiments = [];

        // foreach ($comments as $comment) {
        //     $sentimentScore = $analyzer->getSentiment($comment->comment);

        //     $commentText = $comment->comment;

        //     if ($sentimentScore >= 0.2) {
        //         $sentiments[] = ['comment' => $commentText, 'sentiment' => 'Good'];
        //     } else {
        //         $sentiments[] = ['comment' => $commentText, 'sentiment' => 'Bad'];
        //     }
        // }
