<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\Department;
use App\Models\Comment;
use App\Models\ClassList;
use App\Models\QuestList;
use App\Models\Answer;
use Illuminate\Http\Request;
use DB;

class FacultyController extends Controller
{
//     public function store(Request $request)
//     {
//    // Validate the incoming request data
//     $validatedData = $request->validate([
//         'fac_firstname' => 'required|string|max:30',
//         'fac_lastname' => 'required|string|max:30',
//         'fac_middlename' => 'nullable|string|max:30',
//         'gender' => 'required|in:Male,Female',
//         'email' => 'required|unique:faculty_list,email',
//         'department' => 'required',
//     ]);

//     // Create a new Faculty instance
//     $faculty = new Faculty();
//     $faculty->fac_firstname = $validatedData['fac_firstname'];
//     $faculty->fac_lastname = $validatedData['fac_lastname'];
//     $faculty->fac_middlename = $validatedData['fac_middlename'];
//     $faculty->email = $validatedData['email'];
//     $faculty->gender = $validatedData['gender'];
//     $faculty->department_id = $validatedData['department'];
//     $faculty->save();

//     return redirect()->back()->with('success', 'Faculty added successfully!');
//     }

    public function index()
    {
        // $faculties = Faculty::with('department')->get();
        // $departments = Department::all();

        $faculties = ClassList::join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->select('class_list.faculty')
            ->where('evaluation.status', 1)
            ->groupBy('class_list.faculty')
            ->orderBy('class_list.faculty')
            ->get();

        return view('components.faculty.faculty', compact('faculties'));
    }

    public function show(Faculty $faculties)
    {
        return view('layout.faculty.faculty', compact('faculties'));
    }

    public function getDepartmentName($department_id) {
        $department = Department::find($department_id);
        return response()->json($department);
    }


    public function update(Request $request, $facultyId)
        {
            // Validate the incoming request data
            $validatedData = $request->validate([
                'fac_firstname' => 'required|string|max:30',
                'fac_lastname' => 'required|string|max:30',
                'fac_middlename' => 'nullable|string|max:30',
                'email' => 'required|unique:faculty_list,email',
                'gender' => 'required|in:Male,Female',
                'department' => 'required',
            ]);

            // Find the faculty by ID
            $faculty = Faculty::find($facultyId);

            if (!$faculty) {
                return redirect()->back()->with('error', 'Faculty not found!');
            }

            // Update the faculty attributes
            $faculty->fac_firstname = $validatedData['fac_firstname'];
            $faculty->fac_lastname = $validatedData['fac_lastname'];
            $faculty->fac_middlename = $validatedData['fac_middlename'];
            $faculty->email = $validatedData['email'];
            $faculty->gender = $validatedData['gender'];
            $faculty->department_id = $validatedData['department'];
            $faculty->save();

            return response()->json(['message' => 'Faculty updated successfully!']);
        }

        public function archive(Request $request, $facultyId)
        {

            $faculty = Faculty::find($facultyId);
    
            if (!$faculty) {
                return redirect()->back()->with('error', 'Faculty not found!');
            }
    
            $faculty->delete(); // Soft delete the faculty
    
            return redirect()->back()->with('success', 'Faculty archived successfully!');
        }

        public function showSubjects($faculty)
    {
        $subjects = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select('class_list.faculty', 'class_list.program', 'class_list.subject')
            ->where('class_list.faculty', $faculty)
            ->where('evaluation.status', 1)
            ->groupBy('class_list.faculty', 'class_list.program', 'class_list.subject')
            ->get();

        $sy = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select('evaluation.school_year', 'evaluation.semester')
            ->where('class_list.faculty', $faculty)
            ->where('evaluation.status', 1)
            ->groupBy('evaluation.school_year', 'evaluation.semester')
            ->get();
 

        $meanPerSub = DB::table('answers')
            ->select('class_list.subject', 
            DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('class_list.faculty', $faculty)
            ->where('evaluation.status', 1)
            ->groupBy('class_list.subject')
            ->get();

        return view('components.faculty.subload', ['faculty' => $faculty, 'subjects' => $subjects, 'meanPerSub' => $meanPerSub, 'sy' => $sy]);
    }


    public function transaction($facultyName, $subjectName)
    {
        $faculty = ClassList::where('faculty', $facultyName)
        ->first();

        $subject = ClassList::where('subject', $subjectName)
        ->first();

        if (!$faculty || $subject) {
            // Handle the case where the faculty and subject is not found
        }

        $facultyId = $faculty->faculty;
        $subjectId = $subject->subject;

        $transactions = DB::table('answers')
            ->select('answers.transaction_number')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('class_list.faculty', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('evaluation.status', 1)
            ->groupBy('answers.transaction_number')
            ->get();


        return view('components.faculty.transaction', ['transactions' => $transactions]);
    }

    public function transDetails($transactionNum)
    {
        $details = DB::table('answers')
            ->select('answers.transaction_number')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('answers.transaction_number', $transactionNum)
            ->where('evaluation.status', 1)
            ->groupBy('answers.transaction_number')
            ->first();


        $datas = QuestList::join('answers', 'eval_question.question_id', '=', 'answers.question_id')->where('answers.transaction_number', $transactionNum)->get();

        $comments = Comment::whereIn('cl_id', $datas->pluck('cl_id'))->get();


        return view('components.faculty.trans_details', ['details' => $details], compact('datas', 'comments'));
    }

        
}