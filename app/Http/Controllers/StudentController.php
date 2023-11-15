<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassList;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = ClassList::join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->select('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_middlename', 'class_list.stud_lastname', 'class_list.email_add', 'class_list.program')
            ->where('evaluation.status', 1)
            ->groupBy('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_middlename', 'class_list.stud_lastname', 'class_list.email_add', 'class_list.program')
            ->orderBy('class_list.stud_lastname', 'ASC')
            ->paginate(20);

        return view('components.student.student', compact('students'));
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
    
        // Find the student by ID
        $student = ClassList::where('id_no', $stud_id)->first();

        if (!$student) {
            return response()->json(['error' => 'Student not found'], 404);
        }
    
        // Update the evaluation attributes
        $student->id_no = $validatedData['id_no'];
        $student->stud_firstname = $validatedData['stud_firstname'];
        $student->stud_middlename = $validatedData['stud_middlename'];
        $student->stud_lastname = $validatedData['stud_lastname'];
        $student->email_add = $validatedData['email_add'];
        $student->save();
    
        return response()->json(['message' => 'Student Details updated successfully!']);
    }
    
}
