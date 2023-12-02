<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\ClassList;
use App\Models\Report;
use App\Models\Evaluation;
use App\Models\Category;
use Illuminate\Support\Facades\Http;
use Sentiment\Analyzer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use DB;
 
class DepartmentController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        $programHead = $user->program_head;
        
        $dept= $programHead->department;

        $evaluation = DB::table('answers')
        ->select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
        ->where('class_list.program', $dept)
        ->groupBy('evaluation.school_year', 'evaluation.semester')
        ->get();

        return view('department_dash.profile.profile', compact('programHead', 'dept', 'evaluation'));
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
        ->orderBy('class_list.faculty', 'ASC')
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

        $meanPerSub = DB::table('answers')
            ->select('class_list.subject', 'class_list.program', 
            DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('class_list.faculty', $faculty)
            ->where('class_list.program', $program)
            ->where('evaluation.status', 1)
            ->groupBy('class_list.subject', 'class_list.program')
            ->get();

        $sum = $meanPerSub->sum('Mean');
        $subNum = $meanPerSub->count();

        $overall = $subNum > 0 ? $sum / $subNum : 0; 

        return view('department_dash.evaluation.subjects', ['faculty' => $faculty, 'program' => $program, 'subjects' => $subjects, 'meanPerSub' => $meanPerSub, 'overall' => $overall]);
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
            ->select('comments.strength', 'comments.weak')
            ->join('eval_question', 'answers.question_id', '=', 'eval_question.question_id')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->join('comments', 'class_list.cl_id', '=', 'comments.cl_id')
            ->where('class_list.faculty', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.status', 1)
            ->groupBy('comments.strength', 'comments.weak')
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

        // criteria with the lowest mean
        $lowestMean = $criteriaMean->min();
        $lowestCriteria = $criteriaMean->filter(function ($value) use ($lowestMean) {
        return $value == $lowestMean;
        })->keys()->all();

        // Retrieve the recommendation and suggestion for the criteria with the lowest mean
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
 
    return view('department_dash.evaluation.fac_result', ['concludeSentiment' => $concludeSentiment], compact('facultyId', 'subjectId', 'programId', 'program', 'reports', 'facultyName', 'subjectName', 'mean', 'criteriaMean', 'overallMean', 'details', 'responses', 'positives', 'negatives', 'neutrals', 'criteriaLabels', 'sectionMeans', 'sectionLabels', 'countStudent', 'totalSentiment', 'concludeSentiment', 'lowestCriteria', 'lowestMean', 'recommendations', 'suggestions', 'overallMeanCriteria'));
}


//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    public function dep_report($sy, $sem)
    {
        $user = Auth::user();
        
        $dept= $user->program_head->department;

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
            ->where('class_list.program', $dept)
            ->groupBy('evaluation.school_year', 'evaluation.semester')
            ->get();

        $meanFac = DB::table('answers')
            ->select('class_list.faculty', 
            DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->where('class_list.program', $dept)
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
            ->where('class_list.program', $dept)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('class_list.faculty')
            ->get();;

        $totalFaculty = $faculty->count();

        $student = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select(DB::raw('COUNT(id_no) AS totalStudent'))
            ->where('class_list.program', $dept)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('class_list.id_no')
            ->get();

        $totalStudents = $student->count();


        return view('department_dash.report.dep_report', ['lowestFaculty' => $lowestFaculty, 'highestFaculty' => $highestFaculty, 'totalSubmitted' => $totalSubmitted, 'totalnonSubmitted' => $totalnonSubmitted] ,compact('user', 'evalDel', 'school_yr', 'semester', 'meanFac', 'courses', 'totalFaculty', 'totalStudents'));
    }

    public function faculty_list($sy, $sem)
    {
        $user = Auth::user();
        
        $dept= $user->program_head->department;

        // DB::enableQueryLog();
        $detail = ClassList::select('class_list.faculty', 'class_list.program', 'evaluation.school_year', 'evaluation.semester')
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('class_list.program', $dept)
        ->where('evaluation.school_year', $sy)
        ->where('evaluation.semester', $sem)
        ->groupBy('class_list.faculty', 'class_list.program', 'evaluation.school_year', 'evaluation.semester')
        ->orderBy('class_list.faculty', 'ASC')
        ->get();

        return view('department_dash.report.faculty_list', compact('detail', 'user', 'sy', 'sem'));
    }

    public function subject_load($faculty, $program, $sy, $sem)
    {
        $subjects = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select('class_list.faculty', 'class_list.program', 'class_list.subject', 'evaluation.school_year', 'evaluation.semester')
            ->where('class_list.program', $program)
            ->where('class_list.faculty', $faculty)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('class_list.faculty', 'class_list.program', 'class_list.subject', 'evaluation.school_year', 'evaluation.semester')
            ->get();

        $meanPerSub = DB::table('answers')
            ->select('class_list.subject', 'class_list.program', 
            DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('class_list.faculty', $faculty)
            ->where('class_list.program', $program)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('class_list.subject', 'class_list.program')
            ->get();

        $sum = $meanPerSub->sum('Mean');
        $subNum = $meanPerSub->count();

        $overall = $subNum > 0 ? $sum / $subNum : 0; 

        return view('department_dash.report.subject_load', ['faculty' => $faculty, 'program' => $program, 'subjects' => $subjects,  'meanPerSub' => $meanPerSub, 'overall' => $overall], compact('sy', 'sem'));
    }


    public function subject_report($facultyName, $subjectName, $program, $sy, $sem)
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
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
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
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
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
            ->where('class_list.program', $programId)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('comments.strength', 'comments.weak')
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

        // criteria with the lowest mean
        $lowestMean = $criteriaMean->min();
        $lowestCriteria = $criteriaMean->filter(function ($value) use ($lowestMean) {
        return $value == $lowestMean;
        })->keys()->all();

        // Retrieve the recommendation and suggestion for the criteria with the lowest mean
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
            ->where('class_list.program', $programId)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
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
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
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
        ->where('evaluation.school_year', $sy)
        ->where('evaluation.semester', $sem)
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
        ->where('evaluation.school_year', $sy)
        ->where('evaluation.semester', $sem)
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
        ->where('evaluation.school_year', $sy)
        ->where('evaluation.semester', $sem)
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
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->get();

            $concludeSentiment = $totalSentiment->first()->positive - $totalSentiment->first()->negative;
 
    return view('department_dash.report.result_sub', ['concludeSentiment' => $concludeSentiment], compact('facultyId', 'subjectId', 'programId', 'program', 'reports', 'facultyName', 'subjectName', 'mean', 'criteriaMean', 'overallMean', 'details', 'responses', 'positives', 'negatives', 'neutrals', 'criteriaLabels', 'sectionMeans', 'sectionLabels', 'countStudent', 'totalSentiment', 'concludeSentiment', 'lowestCriteria', 'lowestMean', 'recommendations', 'suggestions', 'overallMeanCriteria'));
}


}

