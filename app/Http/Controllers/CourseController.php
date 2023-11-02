<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Department;
use App\Models\Subject;

class CourseController extends Controller
{
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'course' => 'required|string|max:255',
            'c-description' => 'nullable|string|max:255',
            'c-depart' => 'required|numeric', // Assuming 'c-depart' represents the selected department_id
        ]);

        $course = new Course();
        $course->course_name = $validatedData['course'];
        $course->course_description = $validatedData['c-description'];
        $course->department_id = $validatedData['c-depart']; // Set the department_id
        $course->save();

        return redirect()->back()->with('success', 'Course added successfully!');
    }

    public function index()
    {
        $courses = Course::all();
        $departments = Department::all(); // Fetch the departments from the database
        return view('components.acads.course', compact('courses', 'departments'));
    }

    public function update(Request $request, $courseId)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'course' => 'required|string|max:255',
            'c-description' => 'nullable|string|max:255',
            'c-depart' => 'required|numeric',
        ]);

        // Find the course by ID
        $course = Course::find($courseId);

        if (!$course) {
            return redirect()->back()->with('error', 'Course not found!');
        }

        // Update the course attributes
        $course->course_name = $validatedData['course'];
        $course->course_description = $validatedData['c-description'];
        $course->department_id = $validatedData['c-depart']; // Update the department_id
        $course->save();

        return response()->json(['message' => 'Course updated successfully!']);
    }

    public function archive(Request $request, $courseId)
        {

            $course = Course::find($courseId);
    
            if (!$course) {
                return redirect()->back()->with('error', 'Course not found!');
            }
    
            $course->delete(); // Soft delete the department
    
            return redirect()->back()->with('success', 'Course archived successfully!');
        }

        public function showSubjects($course_id)
        {
            // Fetch the subjects for the selected course using $course_id
            $subjects = Subject::where('course_id', $course_id)->get();

            // Pass the $subjects to a view and display them
            return view('components.acads.subject', ['subjects' => $subjects]);
        }

}
