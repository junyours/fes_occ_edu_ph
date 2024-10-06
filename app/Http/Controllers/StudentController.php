<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassList;
use App\Models\GradeList;
use App\Models\CurriSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $courses = DB::table('class_list')->distinct()->pluck('program');

        // Get filter parameters from the request
        $course = $request->input('course');

        $students = ClassList::join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->select('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_middlename', 'class_list.stud_lastname', 'class_list.email_add', 'class_list.program')
            ->where('evaluation.status', 1);

        // Apply filters if provided
        if ($course) {
            $students->where('program', $course);
        }

        $students->groupBy('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_middlename', 'class_list.stud_lastname', 'class_list.email_add', 'class_list.program')
            ->orderBy('class_list.stud_lastname', 'ASC');

        $students = $students->get();

        return view('components.student.student', compact('students', 'courses', 'user'));
    }

    public function update(Request $request, $stud_id)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'id_no' => 'required',
            'stud_firstname' => 'required',
            'stud_middlename' => 'nullable',
            'stud_lastname' => 'required',
            'email_add' => 'required',
        ]);

        // Find all students with the same id_no
        $students = ClassList::where('id_no', $stud_id)->get();

        if ($students->isEmpty()) {
            return response()->json(['error' => 'Students not found'], 404);
        }

        // Update each student's attributes
        foreach ($students as $student) {
            $student->id_no = $validatedData['id_no'];
            $student->stud_firstname = $validatedData['stud_firstname'];
            $student->stud_middlename = $validatedData['stud_middlename'];
            $student->stud_lastname = $validatedData['stud_lastname'];
            $student->email_add = $validatedData['email_add'];
            $student->save();
        }

        return response()->json(['message' => 'Student Details updated successfully!']);
    }



    public function prospectus()
    {
        $user = Auth::user();
        // Get the user's ID number
        $userId = Auth::user()->id_number;

        // Fetch the student's class list information
        $info = ClassList::where('id_no', $userId)->first();

        // Check if the student's class list information exists
        if (!$info) {
            abort(404); // or handle the case when the student's information is not found
        }

        // Get the program from the student's class list
        $program = $info->program;

        // Retrieve subjects from the curriculum that match the student's program
        $result = DB::table('curriculum_subject')
            ->select(
                'curr1.name AS curriculum',
                'curriculum_subject.yearlevel',
                'curriculum_subject.semester',
                'prerequisite.subject_code',
                'prerequisite.subject',
                'prerequisite.pre_requisite',
                'prerequisite.units',
                'prerequisite.program'
            )
            ->join('curriculum AS curr1', 'curr1.curriculum_id', '=', 'curriculum_subject.curriculum_id')
            ->join('prerequisite', 'curriculum_subject.requisite_id', '=', 'prerequisite.requisite_id')
            ->join('class_list', 'class_list.curriculum', '=', 'curr1.name')
            ->where('class_list.program', $program) // Filter by student's program
            ->groupBy(
                'curr1.name',
                'curriculum_subject.yearlevel',
                'curriculum_subject.semester',
                'prerequisite.subject_code',
                'prerequisite.subject',
                'prerequisite.pre_requisite',
                'prerequisite.units',
                'prerequisite.program'
            )
            ->orderBy('curriculum_subject.yearlevel')
            ->orderBy('curriculum_subject.semester')
            ->get();

        // Group subjects by year level and semester
        $groupedSubjects = [];
        foreach ($result as $subject) {
            $groupedSubjects[$subject->yearlevel][$subject->semester][] = $subject;
        }

        return view('student_dash.stud_eval.prospectus', compact('info', 'groupedSubjects', 'user'));
    }


    public function enrollment_record()
    {
        $user = Auth::user();
        // Get the user's ID number
        $userId = $user->id_number;


        $gradelist = ClassList::selectRaw('COUNT(class_list.subject_code) as total_subjects')
            ->leftJoin('answers', 'class_list.cl_id', '=', 'answers.cl_id')
            ->selectRaw('COUNT(answers.question_id) as answered_subjects')
            ->havingRaw('total_subjects > answered_subjects OR answered_subjects IS NULL')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->join('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
            ->where('class_list.id_no', $userId)
            ->get();

        $showModal = $gradelist->isNotEmpty();
        // Fetch the student's class list information
        $info = ClassList::where('id_no', $userId)->first();

       // dd($info);

        // Check if the student's class list information exists
        if (!$info) {
            abort(404); // or handle the case when the student's information is not found
        }

        // Get the program from the student's class list
        $program = $info->program;

        // Retrieve subjects from the curriculum that match the student's program
        $results = GradeList::select(
            'class_list.id_no',
            'class_list.stud_lastname',
            'class_list.stud_firstname',
            'class_list.stud_middlename',
            'class_list.faculty',
            'class_list.subject_code',
            'class_list.subject',
            'class_list.program',
            'class_list.year_level',
            'evaluation.school_year',
            'evaluation.semester',
            'grade_list.midterm',
            'grade_list.final',
            DB::raw('(grade_list.midterm + grade_list.final) / 2 as average_grade'),
            DB::raw('MAX(grade_list.deploy) AS deploy')
        )
        ->join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('class_list.id_no', $userId)
        ->where('grade_list.deploy', 1)
        ->groupBy(
            'class_list.id_no',
            'class_list.stud_lastname',
            'class_list.stud_firstname',
            'class_list.stud_middlename',
            'class_list.faculty',
            'class_list.subject_code',
            'class_list.subject',
            'class_list.program',
            'class_list.year_level',
            'evaluation.school_year',
            'evaluation.semester',
            'grade_list.midterm',
            'grade_list.final',
        )
        ->orderBy('class_list.year_level')
        ->orderBy('evaluation.semester')
        ->get();

        foreach ($results as $subject) {
            $averageGrade = $subject->average_grade;

            $subject->averageColor = ($averageGrade > 3.1 || $averageGrade == 0.0) ? 'text-danger' : '';


            if (!empty($subject->midterm) && !empty($subject->final)) {
                if ($averageGrade == 0.0) {
                    $subject->passOrFail = 'Dropped';
                } elseif ($subject->final == 0.0) {
                    $subject->passOrFail = 'Dropped';
                } elseif ($averageGrade < 3.1) {
                    $subject->passOrFail = 'Passed';
                } else {
                    $subject->passOrFail = 'Failed';
                }
            } else {
                // If either midterm or final grade is missing, set passOrFail to a default value or leave it empty
                $subject->passOrFail = '';
            }

            if($subject->average_grade > 3.1) {
                $subject->average_grade = '5';
            } elseif ($subject->final == 0.0) {
                $subject->average_grade = '0.0';
            }
        }

        // Group subjects by year level and semester
        $groupedSubjects = [];
        foreach ($results as $subject) {
            $groupedSubjects[$subject->year_level][$subject->semester][] = $subject;
        }

        return view('student_dash.student_profile.enrollment', compact('info', 'groupedSubjects', 'user', 'showModal'));
    }


public function gradesheet(Request $request)
{
    $user = Auth::user();
    $users = Auth::user()->id_number;

    $info = ClassList::where('id_no', $users)->get();

       // Retrieve school year and semester from query parameters
       $schoolYear = $request->query('school_year');
       $semester = $request->query('semester');


    $data = DB::table('grade_list')
    ->select(
        'evaluation.school_year',
        'evaluation.semester',
        'class_list.program',
        'class_list.year_level',
        'class_list.section',
        'class_list.stud_lastname',
        'class_list.stud_firstname',
        'class_list.faculty',
        'class_list.subject_code',
        'class_list.subject',
        'grade_list.midterm',
        'grade_list.final',
        DB::raw('MAX(grade_list.deploy) AS deploy'),
        DB::raw('(grade_list.midterm + grade_list.final) / 2 as average_grade')
    )
    ->join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
    ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
    ->where('class_list.id_no', $users)
    ->where('evaluation.school_year', $schoolYear)
    ->where('evaluation.semester', $semester)
    ->where('grade_list.deploy', 1)
    ->groupBy(
        'evaluation.school_year',
        'evaluation.semester',
        'class_list.program',
        'class_list.year_level',
        'class_list.section',
        'class_list.stud_lastname',
        'class_list.stud_firstname',
        'class_list.faculty',
        'class_list.subject_code',
        'class_list.subject',
        'grade_list.midterm',
        'grade_list.final',
    )
    ->get();

    foreach ($data as $subject) {
        $averageGrade = $subject->average_grade;

        $subject->averageColor = ($averageGrade > 3.1 || $averageGrade == 0.0) ? 'text-danger' : '';


        if (!empty($subject->midterm) && !empty($subject->final)) {
            if ($averageGrade == 0.0) {
                $subject->passOrFail = 'Dropped';
            } elseif ($subject->final == 0.0) {
                $subject->passOrFail = 'Dropped';
            } elseif ($averageGrade < 3.1) {
                $subject->passOrFail = 'Passed';
            } else {
                $subject->passOrFail = 'Failed';
            }
        } else {
            // If either midterm or final grade is missing, set passOrFail to a default value or leave it empty
            $subject->passOrFail = '';
        }

        if($subject->average_grade > 3.1) {
            $subject->average_grade = '5';
        } elseif ($subject->final == 0.0) {
            $subject->average_grade = '0.0';
        }
    }

    return view('student_dash.student_profile.gradesheet', compact('data', 'info', 'user'));
}
}
