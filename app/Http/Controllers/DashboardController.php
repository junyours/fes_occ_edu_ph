<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Evaluation;
use App\Models\User;
use App\Models\ClassList;
use App\Models\Restriction;
use App\Models\Faculty;
use App\Models\Department;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use DB;

class DashboardController extends Controller
{
    public function adminDashboard()
    {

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
        

        return view('components.layout.dashboard',['lowestFaculty' => $lowestFaculty, 'highestFaculty' => $highestFaculty, 'totalSubmitted' => $totalSubmitted, 'totalnonSubmitted' => $totalnonSubmitted, 'completedStudents' => $completedStudents, 'totalSubmitted' => $totalSubmitted, 'nonsubmitted' => $nonsubmitted, 'totalnonSubmitted' => $totalnonSubmitted] , compact('totalStudents', 'totalFaculty', 'totalSubmitted', 'totalnonSubmitted', 'meanFac', 'courses', 'counts', 'evaluations'));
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

        return view('department_dash.dep_dashboard', ['lowestFaculty' => $lowestFaculty, 'highestFaculty' => $highestFaculty], compact('evals', 'totalFaculty', 'user', 'meanFac'));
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