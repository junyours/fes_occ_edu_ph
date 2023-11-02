<?php

namespace App\Http\Controllers;

use App\Models\Restriction;
use App\Models\Evaluation;
use App\Models\Curriculum;
use App\Models\Faculty;
use App\Models\Subject;
use App\Models\YearLevel;
use Illuminate\Http\Request;
use DB;


class RestrictionController extends Controller
{
    public function index(Request $request)
{
    // Retrieve the selected school year and semester ID from the request
    // $schoolYear = $request->input('school_year');
    // $semesterId = $request->input('semester_id');

    // Fetch the data based on the selected filters
    $restrictions = Restriction::with('faculty')
        ->join('evaluation_list', 'restriction_list.evaluation_id', '=', 'evaluation_list.evaluation_id')
        ->join('semester', 'evaluation_list.sem_id', '=', 'semester.sem_id')
        ->get();

    $activeEvaluations = Evaluation::with('semester')->where('status', 1)->get();
    $curriculums = Curriculum::with('course', 'yearlevel')->get();
    $faculties = Faculty::all();
    $subjects = Subject::all();

    return view('components.evaluation.restriction', compact('restrictions', 'activeEvaluations', 'curriculums', 'faculties', 'subjects'));
}


    public function store(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'evaluation' => 'required',
        'faculty' => 'required',
        'subject' => 'required',
    ]);

    // Retrieve the selected 'school_year' (evaluation)
    $selectedSchoolYear = $validatedData['evaluation'];

    // Find the Evaluation model based on the selected 'school_year'
    $evaluation = Evaluation::where('school_year', $selectedSchoolYear)->first();

    if (!$evaluation) {
        // Handle the case where the evaluation doesn't exist
        return redirect()->back()->with('error', 'Selected evaluation does not exist.');
    }

    // Retrieve the selected student IDs from the form
    $selectedStudents = $request->input('students');
    $facultyId = $validatedData['faculty'];
    $subjectId = $validatedData['subject'];

    // Check if the same combination already exists in the database
    $existingDetails = Restriction::where('evaluation_id', $evaluation->evaluation_id)
        ->whereIn('student_id', $selectedStudents)
        ->where('faculty_id', $facultyId)
        ->where('subject_id', $subjectId)
        ->count();

    if ($existingDetails > 0) {
        // The same combination already exists, display an error message
        return redirect()->back()->with('error', 'The selected/inputed data is already exists.');
    }

    foreach ($selectedStudents as $studentId) {
        $restriction = new Restriction();
        $restriction->evaluation_id = $evaluation->evaluation_id;
        $restriction->student_id = $studentId;
        $restriction->faculty_id = $facultyId;
        $restriction->subject_id = $subjectId;
        $restriction->save();
    }

    return redirect()->back()->with('success', 'Restrictions added successfully!');
}



        public function getStudents(Request $request)
    {
        $selectedSection = $request->input('section');

        // Query the database to fetch students based on the selected section
        $students = DB::table('student_list')
            ->where('cl_id', $selectedSection)
            ->get();

        return response()->json(['students' => $students]);
    }


        public function show($faculty_id)
    {
            // Fetch the faculty's subjects based on $faculty_id
            $faculty = Faculty::findOrFail($faculty_id);

            $subjects = $faculty->subjects()
                ->distinct()
                ->select('subjects.*') 
                ->get();

            // $students = Restriction::with('student')
            // ->get();

            return view('components.evaluation.view_restrict', ['faculties' => $faculty, 'subject' => $subjects]);
    }


        public function showList()
    {
            return view('components.evaluation.view_liststud');

    }

}