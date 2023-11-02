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
            ->get();;

        return view('components.student.student', compact('students'));
    }
    
}
