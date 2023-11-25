<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassList;
use Illuminate\Http\Request;
use DB;

class StudentController extends Controller
{
    public function index(Request $request)
    {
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

        return view('components.student.student', compact('students', 'courses'));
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

    
}
