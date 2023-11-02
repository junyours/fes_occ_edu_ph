<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Course;
use App\Models\YearLevel;
use App\Models\Semester;
use App\Http\Controllers\YearLevelController;
use App\Http\Controllers\SemesterController;


class SubjectController extends Controller
{
    public function store(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'subject_code' => 'required|string|max:255',
        'subject_name' => 'required|string|max:255',
        'course_name' => 'required|numeric',
        'year_level' => 'required|numeric',
        'semester' => 'required|numeric',
    ]);

    $subject = new Subject();
    $subject->subject_code = $validatedData['subject_code'];
    $subject->subject_name = $validatedData['subject_name'];
    $subject->course_id = $validatedData['course_name'];
    $subject->yl_id = $validatedData['year_level'];
    $subject->sem_id = $validatedData['semester']; 
    $subject->save();

    // Get all subject names from your database
    $subjectNames = Subject::pluck('subject_name')->toArray();


    return redirect()->back()->with('success', 'Subject added successfully!');
}



public function index()
    {
        $subjects = Subject::all();
        $courses = Course::all();
        $years = YearLevel::all();
        $semesters = Semester::all(); 
        $subjectNames = Subject::pluck('subject_name')->toArray(); // Add this line to fetch subject names

        return view('components.acads.subject', [
            'courses' => $courses,
            'semesters' => $semesters,
            'years' => $years,
            'subjects' => $subjects,
            'subjectNames' => $subjectNames, // Add this line to pass subjectNames to the view
        ]);
    }

public function update(Request $request, $subjectId)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'subject_code' => 'required|string|max:255',
            'subject_name' => 'required|string|max:255',
            'course' => 'required|string',
            'year' => 'required|numeric',
            'sem' => 'required|numeric',
        ]);

        // Find the course by ID
        $subject = Subject::find($subjectId);

        if (!$subject) {
            return redirect()->back()->with('error', 'Subject not found!');
        }

        // Update the course attributes
        $subject->subject_code = $validatedData['subject_code'];
        $subject->subject_name = $validatedData['subject_name'];
        $subject->course_id = $validatedData['course'];
        $subject->yl_id = $validatedData['year'];
        $subject->sem_id = $validatedData['sem'];
        $subject->save();

        return response()->json(['message' => 'Subject updated successfully!']);
    }

    public function archive(Request $request, $subjectId)
        {

            $subject = Subject::find($subjectId);
    
            if (!$subject) {
                return redirect()->back()->with('error', 'Subject not found!');
            }
    
            $subject->delete();
    
            return redirect()->back()->with('success', 'Subject archived successfully!');
        }

        public function getSubjectsByCourse($course)
        {
            // Query the database to retrieve subjects with the specified course_id
            $subjects = Subject::where('course_id', $course)->get();

            // Return the subjects as JSON
            return response()->json($subjects);
        }

}
