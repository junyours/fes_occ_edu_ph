<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Semester;

class SemesterController extends Controller
{
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'semester' => 'required|string|max:255',
        ]);

        $semester = new Semester();
        $semester->semester = $validatedData['semester'];
        $semester->save();

        return redirect()->back()->with('success', 'Semester added successfully!');
    }

    public function index()
        {
            $semesters = Semester::all();
            return view('components.acads.semester', compact('semesters'));
        }

    public function update(Request $request, $semesterId)
        {
            // Validate the incoming request data
            $validatedData = $request->validate([
                'semester' => 'required|string|max:255',
            ]);

            $semester = Semester::find($semesterId);

            if (!$semester) {
                return redirect()->back()->with('error', 'Semester not found!');
            }

            $semester->semester = $validatedData['semester'];
            $semester->save();

            return response()->json(['message' => 'Semester updated successfully!']);
        }

    public function archive(Request $request, $semesterId)
        {

            $semester = Semester::find($semesterId);
    
            if (!$semester) {
                return redirect()->back()->with('error', 'Semester not found!');
            }
    
            $semester->delete(); // Soft delete the department
    
            return redirect()->back()->with('success', 'Semester archived successfully!');
        }
}
