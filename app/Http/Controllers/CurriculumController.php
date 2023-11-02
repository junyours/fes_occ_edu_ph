<?php

namespace App\Http\Controllers;

use App\Models\Curriculum;
use App\Models\YearLevel;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class CurriculumController extends Controller
{
    public function store(Request $request)
{
    // Validate the request data
    $validatedData = $request->validate([
        'section' => 'required|string|max:10',
        'course_name' => 'required',
        'year_level' => 'required',
        'selected_students' => 'required|array',
    ]);

    // Create a new curriculum entry
    $curriculum = new Curriculum();
    $curriculum->section = $validatedData['section'];
    $curriculum->course_id = $validatedData['course_name'];
    $curriculum->yl_id = $validatedData['year_level'];
    $curriculum->save();

    // Update the cl_id of selected students
    foreach ($validatedData['selected_students'] as $studentId) {
        $student = Student::find($studentId);
        if ($student) {
            $student->update(['cl_id' => $curriculum->cl_id]);
        }
    }

    // Redirect back or to a success page
    return redirect()->route('curriculums.index')->with('success', 'Curriculum added successfully');
}

    public function index()
        {
            $curriculums = Curriculum::with('course', 'yearlevel')->get();
            $years = YearLevel::all();
            $courses = Course::all();
            $students = Student::all();
            return view('components.acads.curriculum', compact('curriculums', 'years', 'courses', 'students')); 
        }

    public function update(Request $request, $curriculumId)
        {
            // Validate the incoming request data
            $validatedData = $request->validate([
                'section' => 'required|string|max:20',
                'course_name' => 'required',
                'year_level' => 'required',
            ]);

            // Find the curriculum by ID
            $curriculum = Curriculum::find($curriculumId);

            if (!$curriculum) {
                return redirect()->back()->with('error', 'Curriculum not found!');
            }

            // Update the curriculum attributes
            $curriculum->section = $validatedData['section'];
            $curriculum->course_id = $validatedData['course_name'];
            $curriculum->yl_id = $validatedData['year_level'];
            $curriculum->save();

            return response()->json(['message' => 'Curriculum updated successfully!']);
        }

        public function archive(Request $request, $curriculumId)
        {

            $curriculum = Curriculum::find($curriculumId);
    
            if (!$curriculum) {
                return redirect()->back()->with('error', 'Curriculum not found!');
            }
    
            $curriculum->delete(); // Soft delete the curriculum
    
            return redirect()->back()->with('success', 'Curriculum archived successfully!');
        }
}
