<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ClassList;
use App\Models\Evaluation;
use App\Models\Faculty;
use App\Models\QuestList;
use App\Models\Comment;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Sentiment\Analyzer;
use PDF;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */


     public function nonSubmitted(Request $request)
    {
        $sysem = Evaluation::where('status', 1)->get();

        $courses = DB::table('class_list')->distinct()->pluck('program');
        $yearLevels = DB::table('class_list')->distinct()->pluck('year_level');
        $sections = DB::table('class_list')->distinct()->pluck('section');

        // Get filter parameters from the request
        $course = $request->input('course');
        $yearLevel = $request->input('year_level');
        $section = $request->input('section');
        // Get filter parameters from the request

        $non_submitted = DB::table('class_list')
        ->select('id_no', 'program', 'section', 'year_level', 'stud_firstname', 'stud_lastname', 'stud_middlename')
        ->selectRaw("GROUP_CONCAT(DISTINCT CONCAT(subject_code, ' - ', subject)) as subjects_with_no_answer")
        ->selectRaw('COUNT(DISTINCT subject) as total_subjects')
        ->selectRaw('COUNT(DISTINCT answers.question_id) as answered_subjects')
        ->leftJoin('answers', 'class_list.cl_id', '=', 'answers.cl_id')
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('evaluation.status', 1);

        // Apply filters if provided
        if ($course) {
            $non_submitted->where('program', $course);
        }

        if ($yearLevel) {
            $non_submitted->where('year_level', $yearLevel);
        }

        if ($section) {
            $non_submitted->where('section', $section);
        }

        $non_submitted->orderBy('stud_lastname')
            ->groupBy('id_no', 'program', 'section', 'year_level', 'stud_firstname', 'stud_lastname', 'stud_middlename')
            ->havingRaw('total_subjects > answered_subjects OR answered_subjects IS NULL')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('answers')
                    ->whereRaw('answers.cl_id = class_list.cl_id');
            });

        $non_submitted = $non_submitted->get();

        return view('components.report.non_submitted', compact('non_submitted', 'courses', 'yearLevels', 'sections', 'sysem'));
    }


    public function submitted(Request $request)
    {
        $sysem = Evaluation::where('status', 1)->get();
        // Fetch distinct values for course, year level, and section
        $courses = DB::table('class_list')->distinct()->pluck('program');
        $yearLevels = DB::table('class_list')->distinct()->pluck('year_level');
        $sections = DB::table('class_list')->distinct()->pluck('section');

        // Get filter parameters from the request
        $course = $request->input('course');
        $yearLevel = $request->input('year_level');
        $section = $request->input('section');

        $lists = DB::table('class_list')
            ->select('id_no', 'stud_firstname', 'stud_lastname', 'stud_middlename', 'program', 'section', 'year_level')
            ->selectRaw('COUNT(subject) as total_subjects')
            ->leftJoin('answers', function ($join) {
                $join->on('class_list.cl_id', '=', 'answers.cl_id');
            })
            ->selectRaw('COUNT(answers.question_id) as answered_subjects')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('evaluation.status', 1);

        // Apply filters if provided
        if ($course) {
            $lists->where('program', $course);
        }

        if ($yearLevel) {
            $lists->where('year_level', $yearLevel);
        }

        if ($section) {
            $lists->where('section', $section);
        }

        $lists->groupBy('id_no', 'stud_firstname', 'stud_lastname', 'stud_middlename', 'program', 'section', 'year_level')
            ->havingRaw('total_subjects = answered_subjects')
            ->orderBy('stud_lastname');

        $lists = $lists->get();

        return view('components.report.view_liststud', compact('lists', 'courses', 'yearLevels', 'sections', 'sysem'));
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

//REPORT PER SY AND SEMESTER
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    public function report()
    {
        $user = Auth::user();
        $evaluation = DB::table('answers')
        ->select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
        ->groupBy('evaluation.school_year', 'evaluation.semester')
        ->get();

        return view('components.report_per_yr.report', compact('evaluation', 'user'));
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
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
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
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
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
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('id_no', 'stud_firstname', 'stud_lastname', 'stud_middlename')
            ->havingRaw('total_subjects > answered_subjects OR answered_subjects IS NULL')
            ->get();


        // //TOTAL NON SUBMITTED EVALUATION
        $totalnonSubmitted = $nonsubmitted->count();

        $courses = DB::table('class_list')
        ->select('class_list.program', DB::raw('COUNT(DISTINCT class_list.id_no) as student'))
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('evaluation.school_year', $sy)
        ->where('evaluation.semester', $sem)
        ->groupBy('class_list.program')
        ->get();

        $counts = $courses->count();

        $faculty = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select(DB::raw('COUNT(faculty) AS totalFaculty'))
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('class_list.faculty')
            ->get();;

        $totalFaculty = $faculty->count();

        $student = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select(DB::raw('COUNT(id_no) AS totalStudent'))
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('class_list.id_no')
            ->get();

        $totalStudents = $student->count();

        return view('components.report_per_yr.report_detail', ['lowestFaculty' => $lowestFaculty, 'highestFaculty' => $highestFaculty, 'totalSubmitted' => $totalSubmitted, 'totalnonSubmitted' => $totalnonSubmitted] ,compact('evalDel', 'school_yr', 'semester', 'meanFac', 'courses', 'totalFaculty', 'totalStudents'));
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
            ->select('class_list.faculty', 'evaluation.school_year', 'evaluation.semester', DB::raw('MAX(class_list.program) as program'))
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('class_list.faculty', 'evaluation.school_year', 'evaluation.semester')
            ->orderBy('class_list.faculty')
            ->get();


        return view('components.report_per_yr.fac_list', compact('faculties', 'school_yr', 'semester'));
    }

    public function subject_list($faculty, $sy, $sem)
    {
        //Fetch the faculty and subject based on their names
        $school_yr = Evaluation::where('school_year', $sy)
        ->first();

        $semester = Evaluation::where('semester', $sem)
        ->first();

        if (!$school_yr || $semester) {
        }

        $syId = $school_yr->school_year;
        $semId = $semester->semester;

        $subjects = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select('class_list.faculty', 'class_list.program', 'class_list.subject', 'evaluation.school_year', 'evaluation.semester')
            ->where('class_list.faculty', $faculty)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('class_list.faculty', 'class_list.program', 'class_list.subject', 'evaluation.school_year', 'evaluation.semester')
            ->get();

        $sy = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select('evaluation.school_year', 'evaluation.semester')
            ->where('class_list.faculty', $faculty)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('evaluation.school_year', 'evaluation.semester')
            ->get();


        $meanPerSub = DB::table('answers')
            ->select('class_list.subject', 'class_list.program',
            DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('class_list.faculty', $faculty)
            ->where('evaluation.school_year', $syId)
            ->where('evaluation.semester', $semId)
            ->groupBy('class_list.subject', 'class_list.program')
            ->get();

        $sum = $meanPerSub->sum('Mean');
        $subNum = $meanPerSub->count();

        $overall = $subNum > 0 ? $sum / $subNum : 0;

        return view('components.report_per_yr.fac_load', ['faculty' => $faculty, 'subjects' => $subjects, 'meanPerSub' => $meanPerSub, 'sy' => $sy, 'sem' => $sem, 'overall' => $overall]);
    }

    public function subDetails($facultyName, $subjectName, $sy, $sem, $program)
    {
        // Fetch the faculty and subject based on their names
        $faculty = ClassList::where('faculty', $facultyName)
        ->first();

        $subject = ClassList::where('subject', $subjectName)
        ->first();

        $programs = ClassList::where('program', $program)
        ->first();

        $school_yr = Evaluation::where('school_year', $sy)
        ->first();

        $semester = Evaluation::where('semester', $sem)
        ->first();

        if (!$faculty || !$subject || !$programs || !$school_yr || !$semester) {
            // Handle the case where the subject is not found
        }

        // Use the subject ID to fetch questions and means
        $facultyId = $faculty->faculty;
        $subjectId = $subject->subject;
        $syId = $school_yr->school_year;
        $semId = $semester->semester;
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
            ->where('evaluation.school_year', $syId)
            ->where('evaluation.semester', $semId)
            ->where('class_list.program', $programId)
            ->groupBy('eval_question.criteria', 'eval_question.question', 'evaluation.school_year', 'evaluation.semester')
            ->get();

        //school year and semester for summary report
        $details = DB::table('answers')
            ->select('evaluation.school_year', 'evaluation.semester')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('class_list.faculty', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('evaluation.school_year', $syId)
            ->where('evaluation.semester', $semId)
            ->where('class_list.program', $programId)
            ->groupBy('evaluation.school_year', 'evaluation.semester')
            ->get();

        //for comment
        $responses = DB::table('answers')
            ->select('comments.strength', 'comments.weak')
            ->join('eval_question', 'answers.question_id', '=', 'eval_question.question_id')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->join('comments', 'class_list.cl_id', '=', 'comments.cl_id')
            ->where('class_list.faculty', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('evaluation.school_year', $syId)
            ->where('evaluation.semester', $semId)
            ->where('class_list.program', $programId)
            ->groupBy('comments.strength', 'comments.weak')
            ->get();

        // Calculate the mean for each question
        $totalMean = $mean->sum('Mean');
        $numQuestions = $mean->count();

        //mean for each criteria
        $criteriaMean = $mean->groupBy('criteria')
        ->map(function ($groupedItems) {
            return $groupedItems->avg('Mean');
        });

        $criteriaLabels = $mean->pluck('criteria')->unique()->values()->all();

        // criteria with the lowest mean
        $lowestMean = $criteriaMean->min();
        $lowestCriteria = $criteriaMean->filter(function ($value) use ($lowestMean) {
        return $value == $lowestMean;
        })->keys()->all();

        //recommendation and suggestion for the criteria with the lowest mean
        $lowestCriteriaData = Category::whereIn('criteria', $lowestCriteria)->get();

        $recommendations = $suggestions = [];

        foreach($lowestCriteriaData as $data){
            $recommendations[] = $data->recommendation ?? 'No recommendation available';
            $suggestions[] = $data->suggestion ?? 'No suggestion available';
        }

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
            ->where('evaluation.school_year', $syId)
            ->where('evaluation.semester', $semId)
            ->where('class_list.program', $programId)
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
            ->where('evaluation.school_year', $syId)
            ->where('evaluation.semester', $semId)
            ->where('class_list.program', $programId)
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
        ->where('evaluation.school_year', $syId)
        ->where('evaluation.semester', $semId)
        ->where('class_list.program', $programId)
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
        ->where('evaluation.school_year', $syId)
        ->where('evaluation.semester', $semId)
        ->where('class_list.program', $programId)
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
        ->where('evaluation.school_year', $syId)
        ->where('evaluation.semester', $semId)
        ->where('class_list.program', $programId)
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
            ->where('evaluation.school_year', $syId)
            ->where('evaluation.semester', $semId)
            ->where('class_list.program', $programId)
            ->get();

            $concludeSentiment = $totalSentiment->first()->positive - $totalSentiment->first()->negative;

    return view('components.report_per_yr.sub_detail', ['concludeSentiment' => $concludeSentiment], compact('facultyId', 'subjectId', 'programId', 'syId', 'semId', 'facultyName', 'subjectName', 'program', 'mean', 'criteriaMean', 'overallMean', 'details', 'responses', 'positives', 'negatives', 'neutrals', 'criteriaLabels', 'sectionMeans', 'sectionLabels', 'countStudent', 'totalSentiment', 'concludeSentiment', 'lowestCriteria', 'lowestMean', 'recommendations', 'suggestions', 'overallMeanCriteria'));
}

    public function trans_list($facultyName, $subjectName, $program, $sy, $sem)
    {

        $faculty = ClassList::where('faculty', $facultyName)->first();
        $subject = ClassList::where('subject', $subjectName)->first();
        $programs = ClassList::where('program', $program)->first();
        $school_yr = Evaluation::where('school_year', $sy)->first();
        $semester = Evaluation::where('semester', $sem)->first();

        if (!$faculty || !$subject || !$programs || !$school_yr || !$semester) {
            // Handle the case where the subject is not found
        }

        // Use the subject ID to fetch questions and means
        $facultyId = $faculty->faculty;
        $subjectId = $subject->subject;
        $programId = $programs->program;
        $syId = $school_yr->school_year;
        $semId = $semester->semester;

        $transactions = DB::table('answers')
            ->select('answers.transaction_number', 'evaluation.evaluation_id', 'class_list.faculty', 'class_list.subject', 'class_list.program', 'evaluation.school_year', 'evaluation.semester')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('class_list.faculty', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.school_year', $syId)
            ->where('evaluation.semester', $semId)
            ->groupBy('answers.transaction_number', 'evaluation.evaluation_id', 'class_list.faculty', 'class_list.subject', 'class_list.program', 'evaluation.school_year', 'evaluation.semester')
            ->get();

        return view('components.report_per_yr.trans_list', ['transactions' => $transactions]);
    }


    public function trans_list_details($transactionNum, $evaluation, $faculty, $sub, $program, $sy, $sem)
    {
        $details = DB::table('answers')
            ->select('answers.transaction_number')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('answers.transaction_number', $transactionNum)
            ->groupBy('answers.transaction_number')
            ->first();


        $datas = QuestList::join('answers', 'eval_question.question_id', '=', 'answers.question_id')
            ->join('evaluation', 'eval_question.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('answers.transaction_number', $transactionNum)
            ->where('eval_question.evaluation_id', $evaluation)
            ->get();

        $comments = Comment::whereIn('cl_id', $datas->pluck('cl_id'))->get();


        return view('components.report_per_yr.trans_detail', ['details' => $details, 'evaluation' => $evaluation, 'faculty' => $faculty, 'sub' => $sub, 'program' => $program, 'sy' => $sy, 'sem' => $sem], compact('datas', 'comments'));
    }

    public function student_list(Request $request, $sy, $sem)
    {
        $school_yr = Evaluation::where('school_year', $sy)->first();
        $semester = Evaluation::where('semester', $sem)->first();

        if (!$school_yr || !$semester) {
        }

        $courses = DB::table('class_list')->distinct()->pluck('program');

        // Get filter parameters from the request
        $course = $request->input('course');

        $students = ClassList::join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->select('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_middlename', 'class_list.stud_lastname', 'class_list.email_add', 'class_list.program')
            ->whereIn('evaluation.school_year', $school_yr)
            ->whereIn('evaluation.semester', $semester);

        if ($course) {
            $students->where('program', $course);
        }

        $students->groupBy('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_middlename', 'class_list.stud_lastname', 'class_list.email_add', 'class_list.program')
            ->orderBy('class_list.stud_lastname', 'ASC');

        $students = $students->get();


        return view('components.report_per_yr.student_list', compact('students', 'sy', 'sem','courses'));
    }

    public function lists(Request $request, $sy, $sem)
    {

        $courses = DB::table('class_list')->distinct()->pluck('program');
        $yearLevels = DB::table('class_list')->distinct()->pluck('year_level');
        $sections = DB::table('class_list')->distinct()->pluck('section');

        // Get filter parameters from the request
        $course = $request->input('course');
        $yearLevel = $request->input('year_level');
        $section = $request->input('section');
        // Get filter parameters from the request

        $non_submitted = DB::table('class_list')
            ->select('id_no', 'program', 'section', 'year_level', 'stud_firstname', 'stud_lastname', 'stud_middlename')
            ->selectRaw("GROUP_CONCAT(DISTINCT subject) as subjects_with_no_answer")
            ->selectRaw('COUNT(DISTINCT subject) as total_subjects')
            ->selectRaw('COUNT(DISTINCT answers.question_id) as answered_subjects')
            ->leftJoin('answers', 'class_list.cl_id', '=', 'answers.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem);

        // Apply filters if provided
        if ($course) {
            $non_submitted->where('program', $course);
        }

        if ($yearLevel) {
            $non_submitted->where('year_level', $yearLevel);
        }

        if ($section) {
            $non_submitted->where('section', $section);
        }

        $non_submitted->orderBy('stud_lastname')
            ->groupBy('id_no', 'program', 'section', 'year_level', 'stud_firstname', 'stud_lastname', 'stud_middlename')
            ->havingRaw('total_subjects > answered_subjects OR answered_subjects IS NULL')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('answers')
                    ->whereRaw('answers.cl_id = class_list.cl_id');
            });

        $non_submitted = $non_submitted->get();

        return view('components.report_per_yr.sub_non_list', compact('non_submitted', 'courses', 'yearLevels', 'sections'));
    }


    public function sublists(Request $request, $sy, $sem)
    {

       // Fetch distinct values for course, year level, and section
       $courses = DB::table('class_list')->distinct()->pluck('program');
       $yearLevels = DB::table('class_list')->distinct()->pluck('year_level');
       $sections = DB::table('class_list')->distinct()->pluck('section');

       // Get filter parameters from the request
       $course = $request->input('course');
       $yearLevel = $request->input('year_level');
       $section = $request->input('section');

       $lists = DB::table('class_list')
           ->select('id_no', 'stud_firstname', 'stud_lastname', 'stud_middlename', 'program', 'section', 'year_level')
           ->selectRaw('COUNT(subject) as total_subjects')
           ->leftJoin('answers', function ($join) {
               $join->on('class_list.cl_id', '=', 'answers.cl_id');
           })
           ->selectRaw('COUNT(answers.question_id) as answered_subjects')
           ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
           ->where('evaluation.school_year', $sy)
        ->where('evaluation.semester', $sem);

       // Apply filters if provided
       if ($course) {
           $lists->where('program', $course);
       }

       if ($yearLevel) {
           $lists->where('year_level', $yearLevel);
       }

       if ($section) {
           $lists->where('section', $section);
       }

       $lists->groupBy('id_no', 'stud_firstname', 'stud_lastname', 'stud_middlename', 'program', 'section', 'year_level')
           ->havingRaw('total_subjects = answered_subjects');

       $lists = $lists->get();

        return view('components.report_per_yr.sub_list', compact('lists', 'courses', 'yearLevels', 'sections'));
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
