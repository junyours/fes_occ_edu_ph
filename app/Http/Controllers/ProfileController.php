<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\ClassList;

class ProfileController extends Controller
{
    public function index()
{
    $users = Auth::user()->id_number;

    // Retrieve class list data based on the user's id_number
    $info = ClassList::with('evaluation')->where('id_no', $users)->first();
   
    $subs = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
    ->where('class_list.id_no', $users)
    ->where('evaluation.status', 1)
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

    return view('student_dash.student_profile.profile', compact('info', 'subs'));
}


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
