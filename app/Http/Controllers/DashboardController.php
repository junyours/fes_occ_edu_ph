<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Evaluation;
use App\Models\User;
use App\Models\ClassList;
use App\Models\RequestGrade;
use App\Models\Faculty;
use App\Models\Department;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use DB;

class DashboardController extends Controller
{
    public function adminDashboard()
    {

        $user = Auth::user();

        $evaluations = Evaluation::where('status', 1)->first();

        $student = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select(DB::raw('COUNT(id_no) AS totalStudent'))
            ->where('evaluation.status', 1)
            ->groupBy('class_list.id_no')
            ->get();

        $totalStudents = $student->count();

        $faculty = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select(DB::raw('COUNT(faculty) AS totalFaculty'))
            ->where('evaluation.status', 1)
            ->groupBy('class_list.faculty')
            ->get();;

        $totalFaculty = $faculty->count();

        $courses = DB::table('class_list')
        ->select('class_list.program', DB::raw('COUNT(DISTINCT class_list.id_no) as student'))
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('evaluation.status', 1)
        ->groupBy('class_list.program')
        ->get();

        $counts = $courses->count();

        //SUBMITTED
        $completedStudents = DB::table('class_list')
            ->select('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->selectRaw('COUNT(class_list.subject) as total_subjects')
            ->leftJoin('answers', function ($join) {
                $join->on('class_list.cl_id', '=', 'answers.cl_id');
            })
            ->selectRaw('COUNT(answers.question_id) as answered_subjects')
            ->where('evaluation.status', 1)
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
            ->where('evaluation.status', 1)
            ->groupBy('id_no', 'stud_firstname', 'stud_lastname', 'stud_middlename')
            ->havingRaw('total_subjects > answered_subjects OR answered_subjects IS NULL')
            ->get();


        // //TOTAL NON SUBMITTED EVALUATION
        $totalnonSubmitted = $nonsubmitted->count();


        $meanFac = DB::table('answers')
            ->select('class_list.faculty',
            DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('evaluation.status', 1)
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


        $completedStudentsProgram = ClassList::select('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename', 'class_list.program')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->selectRaw('COUNT(class_list.subject) as total_subjects')
            ->leftJoin('answers', function ($join) {
                $join->on('class_list.cl_id', '=', 'answers.cl_id');
            })
            ->selectRaw('COUNT(answers.question_id) as answered_subjects')
            ->where('evaluation.status', 1)
            ->groupBy('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename', 'class_list.program')
            ->havingRaw('total_subjects = answered_subjects')
            ->get();


        $nonSubmittedStudentsProgram = ClassList::select('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename', 'class_list.program')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->selectRaw('COUNT(class_list.subject) as total_subjects')
            ->leftJoin('answers', function ($join) {
                $join->on('class_list.cl_id', '=', 'answers.cl_id');
            })
            ->selectRaw('COUNT(answers.question_id) as answered_subjects')
            ->where('evaluation.status', 1)
            ->groupBy('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename', 'class_list.program')
            ->havingRaw('total_subjects > answered_subjects OR answered_subjects IS NULL')
            ->get();

        // Calculate submitted counts by year level
        $submittedCounts = [];
        foreach ($completedStudentsProgram as $student) {
            $programs = $student->program;
            if (!isset($submittedCounts[$programs])) {
                $submittedCounts[$programs] = 0;
            }
            $submittedCounts[$programs]++;
        }

        // Calculate non-submitted counts by year level
        $nonSubmittedCounts = [];
        foreach ($nonSubmittedStudentsProgram as $student) {
            $programs = $student->program;
            if (!isset($nonSubmittedCounts[$programs])) {
                $nonSubmittedCounts[$programs] = 0;
            }
            $nonSubmittedCounts[$programs]++;
        }

        // Compute overall submitted and non-submitted counts
        $overallSubmitted = array_sum($submittedCounts);
        $overallNonSubmitted = array_sum($nonSubmittedCounts);

        // Prepare chart data
        $program = array_unique(array_merge(array_keys($submittedCounts), array_keys($nonSubmittedCounts)));
        sort($program); // Sort year levels in ascending order

        $submittedData = [];
        $nonSubmittedData = [];

        foreach ($program as $programs) {
            $submittedData[] = $submittedCounts[$programs] ?? 0;
            $nonSubmittedData[] = $nonSubmittedCounts[$programs] ?? 0;
        }

        // Append overall counts to the data arrays
        $program[] = 'Overall';
        $submittedData[] = $overallSubmitted;
        $nonSubmittedData[] = $overallNonSubmitted;

        return view('components.layout.dashboard',['program' => $program, 'submittedData' => $submittedData, 'nonSubmittedData' => $nonSubmittedData, 'lowestFaculty' => $lowestFaculty, 'highestFaculty' => $highestFaculty, 'totalSubmitted' => $totalSubmitted, 'totalnonSubmitted' => $totalnonSubmitted, 'completedStudents' => $completedStudents, 'totalSubmitted' => $totalSubmitted, 'nonsubmitted' => $nonsubmitted, 'totalnonSubmitted' => $totalnonSubmitted] , compact('totalStudents', 'totalFaculty', 'totalSubmitted', 'totalnonSubmitted', 'meanFac', 'courses', 'counts', 'evaluations', 'user'));
    }


        public function studentDashboard()
    {
        $user = Auth::user();

        $users = $user->id_number;

        // Retrieve class list data based on the user's id_number
        $info = ClassList::where('id_no', $users)->first();

        $evaluations = Evaluation::where('status', 1)->get();

        $complete = DB::table('class_list')
            ->select('evaluation.status', 'evaluation.school_year', 'evaluation.semester')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->selectRaw('COUNT(class_list.subject) as total_subjects')
            ->leftJoin('answers', function ($join) {
                $join->on('class_list.cl_id', '=', 'answers.cl_id');
            })
            ->selectRaw('COUNT(answers.question_id) as answered_subjects')
            ->where('evaluation.status', 1)
            ->where('class_list.id_no', $users)
            ->groupBy('evaluation.status', 'evaluation.school_year', 'evaluation.semester')
            ->havingRaw('total_subjects = answered_subjects')
            ->get();

        return view('student_dash.stud_dashboard', compact('info', 'evaluations', 'user', 'complete'));
    }

        public function departmentDashboard()
    {
        $user = Auth::user();

        $users = $user->program_head->department;

        $request = RequestGrade::join('grade_list', 'request_grade.req_id', '=', 'grade_list.req_id')
        ->join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
        ->where('request_grade.approve', 0)
        ->where('class_list.program', $users)
        ->get();

        $evals = Evaluation::where('status', 1)->get();

        $faculty = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select(DB::raw('COUNT(faculty) AS totalFaculty'))
            ->where('evaluation.status', 1)
            ->where('class_list.program', $users)
            ->groupBy('class_list.faculty')
            ->get();;

        $totalFaculty = $faculty->count();

        $meanFac = DB::table('answers')
            ->select('class_list.faculty',
            DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('evaluation.status', 1)
            ->where('class_list.program', $users)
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


        // Fetching the first record from the Evaluation model
        $evaluation = Evaluation::first();

        // Check if $evaluation is not null before accessing its properties
        $start = $evaluation ? $evaluation->grade_sdate : null;
        $end = $evaluation ? $evaluation->grade_edate : null;

        $completedStudents = ClassList::select('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename', 'class_list.year_level')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->selectRaw('COUNT(class_list.subject) as total_subjects')
            ->leftJoin('answers', function ($join) {
                $join->on('class_list.cl_id', '=', 'answers.cl_id');
            })
            ->selectRaw('COUNT(answers.question_id) as answered_subjects')
            ->where('evaluation.status', 1)
            ->where('class_list.program', $users)
            ->groupBy('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename', 'class_list.year_level')
            ->havingRaw('total_subjects = answered_subjects')
            ->get();

        // Execute the query to fetch non-submitted students
        $nonSubmittedStudents = ClassList::select('id_no', 'stud_firstname', 'stud_lastname', 'stud_middlename', 'year_level')
            ->selectRaw('COUNT(subject) as total_subjects')
            ->leftJoin('answers', function ($join) {
                $join->on('class_list.cl_id', '=', 'answers.cl_id');
            })
            ->selectRaw('COUNT(answers.question_id) as answered_subjects')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('evaluation.status', 1)
            ->where('class_list.program', $users)
            ->groupBy('id_no', 'stud_firstname', 'stud_lastname', 'stud_middlename', 'year_level')
            ->havingRaw('total_subjects > answered_subjects OR answered_subjects IS NULL')
            ->get();

        // Calculate submitted counts by year level
        $submittedCounts = [];
        foreach ($completedStudents as $student) {
            $yearLevel = $student->year_level;
            if (!isset($submittedCounts[$yearLevel])) {
                $submittedCounts[$yearLevel] = 0;
            }
            $submittedCounts[$yearLevel]++;
        }

        // Calculate non-submitted counts by year level
        $nonSubmittedCounts = [];
        foreach ($nonSubmittedStudents as $student) {
            $yearLevel = $student->year_level;
            if (!isset($nonSubmittedCounts[$yearLevel])) {
                $nonSubmittedCounts[$yearLevel] = 0;
            }
            $nonSubmittedCounts[$yearLevel]++;
        }

        // Compute overall submitted and non-submitted counts
        $overallSubmitted = array_sum($submittedCounts);
        $overallNonSubmitted = array_sum($nonSubmittedCounts);

        // Prepare chart data
        $yearLevels = array_unique(array_merge(array_keys($submittedCounts), array_keys($nonSubmittedCounts)));
        sort($yearLevels); // Sort year levels in ascending order

        $submittedData = [];
        $nonSubmittedData = [];

        foreach ($yearLevels as $yearLevel) {
            $submittedData[] = $submittedCounts[$yearLevel] ?? 0;
            $nonSubmittedData[] = $nonSubmittedCounts[$yearLevel] ?? 0;
        }

        // Append overall counts to the data arrays
        $yearLevels[] = 'Overall';
        $submittedData[] = $overallSubmitted;
        $nonSubmittedData[] = $overallNonSubmitted;

        return view('department_dash.dep_dashboard', ['yearLevels' => $yearLevels, 'submittedData' => $submittedData, 'nonSubmittedData' => $nonSubmittedData, 'lowestFaculty' => $lowestFaculty, 'highestFaculty' => $highestFaculty], compact('evals', 'totalFaculty', 'user', 'meanFac', 'request', 'start', 'end'));
    }

    public function faculty_dash()
{
    $user = Auth::user();

    // Fetching the first record from the Evaluation model
    $evaluation = Evaluation::first();

    // Check if $evaluation is not null before accessing its properties
    $start = $evaluation ? $evaluation->grade_sdate : null;
    $end = $evaluation ? $evaluation->grade_edate : null;

    $subject = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->leftJoin('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
        ->select(DB::raw('COUNT(DISTINCT CASE WHEN grade_list.status = 0 THEN class_list.subject ELSE NULL END) AS status_count'))
        //->where('evaluation.r_status', 1)
        ->where('class_list.faculty_id', $user->id_number)
        ->groupBy('class_list.subject_code')
        ->get();

    $totalSubjectt = $subject->count();

    $submission = DB::table('grade_list')
        ->select(
            'class_list.class_code',
            'class_list.subject_code',
            'class_list.subject',
            DB::raw('MAX(grade_list.status) AS status'),
            DB::raw('MAX(grade_list.verify) AS verify'),
            DB::raw('MAX(grade_list.deploy) AS deploy'),
        )
        ->join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('class_list.faculty_id', $user->id_number)
        ->where('evaluation.r_status', 1)
        ->groupBy(
            'class_list.class_code',
            'class_list.subject_code',
            'class_list.subject',
        )
        ->get();


    return view('faculty_dash.fac_dashboard', compact('user', 'start', 'end', 'totalSubjectt', 'submission'));
}


    public function registrar_dash()
    {
        $user = Auth::user();

        $student = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select(DB::raw('COUNT(id_no) AS totalStudent'))
            ->where('evaluation.r_status', 1)
            ->groupBy('class_list.id_no')
            ->get();

        $totalStudentEnrolled = $student->count();

        $faculty = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select(DB::raw('COUNT(faculty_id) AS totalFaculty'))
            ->where('evaluation.r_status', 1)
            ->groupBy('class_list.faculty')
            ->get();;

        $totalFaculty = $faculty->count();

        //SUBMITTED
        $completedFaculty = DB::table('class_list')
            ->select('class_list.faculty_id', 'class_list.faculty')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->leftJoin('grade_list', function ($join) {
                $join->on('class_list.cl_id', '=', 'grade_list.cl_id');
            })
            ->selectRaw('COUNT(class_list.subject_code) as total_subjects')
            ->selectRaw('SUM(CASE WHEN grade_list.verify = 1 THEN 1 ELSE 0 END) as verified_sub')
            ->where('evaluation.r_status', 1)
            ->groupBy('class_list.faculty_id', 'class_list.faculty')
            ->havingRaw('total_subjects = verified_sub')
            ->get();

        $totalSubmitted = $completedFaculty->count();

        // //FOR NON SUBMITTED
        $nonsubmittedFaculty = DB::table('class_list')
            ->select('class_list.faculty_id', 'class_list.faculty')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->leftJoin('grade_list', function ($join) {
                $join->on('class_list.cl_id', '=', 'grade_list.cl_id');
            })
            ->selectRaw('COUNT(class_list.subject_code) as total_subjects')
            ->selectRaw('SUM(CASE WHEN grade_list.verify = 1 THEN 1 ELSE 0 END) as verified_sub')
            ->where('evaluation.r_status', 1)
            ->groupBy('class_list.faculty_id', 'class_list.faculty')
            ->havingRaw('total_subjects > verified_sub OR verified_sub IS NULL')
            ->get();

        // //TOTAL NON SUBMITTED
        $totalnonSubmitted = $nonsubmittedFaculty->count();


        $courses = DB::table('class_list')
        ->select('class_list.program', DB::raw('COUNT(DISTINCT class_list.id_no) as student'))
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('evaluation.r_status', 1)
        ->groupBy('class_list.program')
        ->get();

        $counts = $courses->count();

        return view('registrar_dash.reg_dashboard', compact('user', 'totalStudentEnrolled', 'totalFaculty', 'totalSubmitted', 'totalnonSubmitted', 'courses', 'completedFaculty'));
    }

    public function guidanceprofile()
    {
        return view('components.layout.profile');
    }
    public function mis_dash()
    {
        $user = Auth::user();

        $evaluations = Evaluation::where('status', 1)->first();

        $student = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select(DB::raw('COUNT(id_no) AS totalStudent'))
            ->groupBy('class_list.id_no')
            ->get();

        $totalStudents = $student->count();

        $faculty = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select(DB::raw('COUNT(faculty) AS totalFaculty'))
            ->groupBy('class_list.faculty')
            ->get();;

        $totalFaculty = $faculty->count();

        $users = DB::table('users')
                ->select(DB::raw('COUNT(id_number) AS totalUsers'));

        $totalUsers = $users->count();

        $courses = DB::table('class_list')
        ->select('class_list.program', DB::raw('COUNT(DISTINCT class_list.id_no) as student'))
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->groupBy('class_list.program')
        ->get();

        $counts = $courses->count();
        return view('mis-dash.mis_dashboard', compact('totalStudents', 'totalFaculty', 'courses', 'counts', 'evaluations', 'user', 'totalUsers'));
    }

}


//TOTAL STUDENT
        // $totalStudent = DB::table('student_list')
        // ->select(DB::raw('COUNT(student_list.student_id) AS totalStudent'))
        // ->get();

   // //TOTAL FACULTY
        // $totalFaculty = DB::table('faculty_list')
        // ->select(DB::raw('COUNT(faculty_list.faculty_id) AS totalFaculty'))
        // ->get();
