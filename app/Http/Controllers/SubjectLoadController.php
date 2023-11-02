<?php

namespace App\Http\Controllers;

use App\Models\SubjectLoad;
use App\Models\Faculty;
use App\Models\Subject;
use App\Models\YearLevel;
use App\Models\Semester;
use Illuminate\Http\Request;

class SubjectLoadController extends Controller
{
    public function store(Request $request)
    {
   // Validate the incoming request data
    $validatedData = $request->validate([
    'subject' => 'required',
    'instructor' => 'required',
    ]);

    // Create a new SubjectLoad instance
    $load = new SubjectLoad();
    $load->subject_id = $validatedData['subject'];
    $load->instructor_id = $validatedData['instructor'];
    $load->save();

    return redirect()->back()->with('success', 'Assigning Subjects was successfully!');
    }


    public function index()
    {
        $loads = SubjectLoad::with(['instructor', 'subject'])->get(); 
        $faculties = Faculty::all();
        $subjects = Subject::all();
        $years = YearLevel::all();
        $sems = Semester::all();
        return view('layout.faculty.subload', compact('loads', 'faculties', 'subjects', 'years', 'sems'));
    }

    public function getSubjects($yearId, $semId)
{
    $subjects = Subject::where('year_id', $yearId)
                       ->where('sem_id', $semId)
                       ->get();
    return response()->json($subjects);
}



}
