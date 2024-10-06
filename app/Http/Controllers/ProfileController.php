<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\ClassList;
use App\Models\GradeList;
use DB;

class ProfileController extends Controller
{
    public function index()
{
    $users = Auth::user()->id_number;

    // Retrieve class list data based on the user's id_number
    $info = ClassList::with('evaluation')->where('id_no', $users)->first();
   
    $subs = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
    ->where('class_list.id_no', $users)
    ->where('evaluation.r_status', 1)
    ->get();

    $gradelist = ClassList::select('evaluation.school_year', 'evaluation.semester')
        ->selectRaw('COUNT(subject) as total_subjects')
        ->leftJoin('answers', function ($join) {
            $join->on('class_list.cl_id', '=', 'answers.cl_id');
            })
        ->selectRaw('COUNT(answers.question_id) as answered_subjects')
        ->havingRaw('total_subjects = answered_subjects')
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->join('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
        ->where('id_no', $users)
        ->groupBy('evaluation.school_year', 'evaluation.semester')
        ->get();


    // Retrieve the curriculum level for the student if it exists
    // $curriculumLevel = $student->cl_id ? Curriculum::find($student->cl_id) : null;

    // // Initialize an empty array for restrictions
    // $restrictions = [];

    // // If a student exists, retrieve the restrictions
    // if ($curriculumLevel) {
    //     $restrictions = Restriction::with('faculty', 'subject')->where('student_id', $curriculumLevel->student_id)->get();
    // }

    // Retrieve enrolled subjects for the logged-in student

    return view('student_dash.student_profile.profile', compact('info', 'subs', 'gradelist'));
}



// public function subGrade(Request $request)
// {
//     $users = Auth::user()->id_number;

//     // Retrieve schoolYear and semester from the request
//     $schoolYear = $request->input('schoolYear');
//     $semester = $request->input('semester');

//     // Fetch sections and subjects based on school year and semester
//     $sub_grades = GradeList::select('class_list.section', 'class_list.faculty', 'class_list.subject_code', 'class_list.subject', 'grade_list.midterm', 'grade_list.final', DB::raw('(grade_list.midterm + grade_list.final) / 2 as average_grade'))
//         ->join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
//         ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
//         ->where('class_list.id_no', $users)
//         ->where('evaluation.school_year', $schoolYear)
//         ->where('evaluation.semester', $semester)
//         ->groupBy('class_list.section', 'class_list.faculty', 'class_list.subject_code', 'class_list.subject', 'grade_list.midterm', 'grade_list.final')
//         ->get();

//     // Calculate additional fields and prepare the data for JSON response
//     $subgradesData = [];

//     foreach ($sub_grades as $details) {
//         $averageGrade = $details->average_grade;

//         $details->averageColor = ($details->averageGrade > 3.1) ? 'text-danger' : '';

//             if (!empty($details->midterm) && !empty($details->final)) {
//                 $details->passOrFail = ($averageGrade < 3.1) ? 'Passed' : 'Failed';
//             } else {
//                 $details->passOrFail = '';
//             }

//             if (empty($details->midterm)) {
//                 $details->midterm = '';
//             }

//             if (empty($details->final)) {
//                 $details->final = '';
//             }

//             if($details->average_grade > 3.0) {
//                 $details->average_grade = '5';
//             }

//         // Add the current details to the data array
//         $subgradesData[] = $details;
//     }

//     return response()->json($subgradesData);
// }


// private function calculateConvertedGrade($grade)
// {
//         switch (true) {
//             case ($grade >= 95.0):
//                 return '1.0';
//                 break;
//             case ($grade >= 94.0):
//                 return '1.1';
//                 break;
//             case ($grade >= 93.0):
//                 return '1.2';
//                 break;
//             case ($grade >= 92.0):
//                 return'1.3';
//                 break;
//             case ($grade >= 91.0):
//                 return'1.4';
//                 break;
//             case ($grade >= 90.0):
//                 return'1.5';
//                 break;
//             case ($grade >= 89.0):
//                 return'1.6';
//                 break;  
//             case ($grade >= 88.0):
//                 return'1.7';
//                 break;
//             case ($grade >= 87.0):
//                 return'1.8';
//                 break;
//             case ($grade >= 86.0):
//                 return'1.9';
//                 break;
//             case ($grade >= 85.0):
//                 return'2.0';
//                 break;
//             case ($grade >= 84.0):
//                 return'2.1';
//                 break;
//             case ($grade >= 83.0):
//                 return'2.2';
//                 break;
//             case ($grade >= 82.0):
//                 return'2.3';
//                 break;
//             case ($grade >= 81.0):
//                 return'2.4';
//                 break;
//             case ($grade >= 80.0):
//                 return'2.5';
//                 break;
//             case ($grade >= 79.0):
//                 return'2.6';
//                 break;
//             case ($grade >= 78.0):
//                 return'2.7';
//                 break;
//             case ($grade >= 77.0):
//                 return'2.8';
//                 break;
//             case ($grade >= 76.0):
//                 return'2.9';
//                 break;
//             case ($grade >= 75.0):
//                 return'3.0';
//                 break;
//             case ($grade >= 74.0):
//                 return'5.0';
//                 break;
//             default:
//                 return'5.0'; 
//                 break;
//         }

//     return $convertedGrade;
// }

//     public function update(Request $request)
// {
//     $student = Auth::user()->student; // Retrieve the student associated with the authenticated user

//     // Validate the form data
//     $request->validate([
//         'profile_image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
//         'stud_firstname' => 'required|string|max:255',
//         'stud_middlename' => 'nullable|string|max:255',
//         'stud_lastname' => 'required|string|max:255',
//         'email' => 'required|string|email|max:255|unique:student_list,email',
//         // 'section' => 'required',
//     ]);

//     // Handle profile image upload
//     if ($request->hasFile('profile_image')) {
//         $imagePath = $request->file('profile_image')->store('public');
        
//         $imagePath = str_replace('public/', '', $imagePath);
        
//         $student->profile_image = $imagePath;
//     }


//     // Update other student information
//     $student->stud_firstname = $request->input('stud_firstname');
//     $student->stud_middlename = $request->input('stud_middlename');
//     $student->stud_lastname = $request->input('stud_lastname');
//     $student->email = $request->input('email');
//     //$student->cl_id = $request->input('section');

//     $student->save();

//     return redirect()->back()->with('success', 'Profile updated successfully.');
// }


}
