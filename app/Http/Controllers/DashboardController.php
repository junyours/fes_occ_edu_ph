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

        //TOTAL STUDENT
        // $totalStudent = DB::table('student_list')
        // ->select(DB::raw('COUNT(student_list.student_id) AS totalStudent'))
        // ->get();

        $student = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select(DB::raw('COUNT(id_no) AS totalStudent'))
            ->where('evaluation.status', 1)
            ->groupBy('class_list.id_no')
            ->get();

        $totalStudents = $student->count();

        // //TOTAL FACULTY
        // $totalFaculty = DB::table('faculty_list')
        // ->select(DB::raw('COUNT(faculty_list.faculty_id) AS totalFaculty'))
        // ->get();


        $faculty = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select(DB::raw('COUNT(faculty) AS totalFaculty'))
            ->where('evaluation.status', 1)
            ->groupBy('class_list.faculty')
            ->get();;

        $totalFaculty = $faculty->count();


        $courses = DB::table('class_list')
        ->select('program', DB::raw('COUNT(DISTINCT id_no) as student'))
        ->groupBy('program')
        ->get();

        $counts = $courses->count();
        // Prepare the data for the Area Chart
        $data = [
            ['Program', 'Students'],
        ];

        foreach ($courses as $course) {
            $data[] = [$course->program, $course->student];
        }

        $jsonData = json_encode($data);

        



        // //TOTAL COURSE
        // $totalCourse = DB::table('courses')
        // ->select(DB::raw('COUNT(courses.course_id) AS totalCourse'))
        // ->get();

        //SUBMITTED
        $completedStudents = DB::table('class_list')
            ->select('id_no', 'stud_firstname', 'stud_lastname', 'stud_middlename')
            ->selectRaw('COUNT(DISTINCT subject) as total_subjects')
            ->leftJoin('answers', function ($join) {
                $join->on('class_list.cl_id', '=', 'answers.cl_id');
            })
            ->selectRaw('COUNT(DISTINCT answers.question_id) as answered_subjects')
            ->groupBy('id_no', 'stud_firstname', 'stud_lastname', 'stud_middlename')
            ->havingRaw('total_subjects = answered_subjects')
            ->get();

        $totalSubmitted = $completedStudents->count();
        

        // //FOR NON SUBMITTED EVALUATION
        $nonsubmitted = DB::table('answers')
        ->select(DB::raw('COUNT(answers.cl_id) AS nonsubmitted'))
        ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('evaluation.status', 1)
        ->whereNull('answers.answer_id')
        ->get();

        // //TOTAL NON SUBMITTED EVALUATION
        $totalnonSubmitted = $nonsubmitted->sum('nonsubmitted');

        return view('components.layout.dashboard', compact('totalStudents', 'totalFaculty', 'totalSubmitted', 'totalnonSubmitted', 'jsonData', 'counts'));
    }

        public function studentDashboard()
    {
        $user = Auth::user();

        $users = $user->id_number;

        // Retrieve class list data based on the user's id_number
        $info = ClassList::where('id_no', $users)->first();

        $evaluations = Evaluation::where('status', 1)->get();

        return view('student_dash.stud_dashboard', compact('info', 'evaluations', 'user'));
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
        return view('department_dash.dep_dashboard', compact('evals', 'totalFaculty', 'user'));
    }
}

