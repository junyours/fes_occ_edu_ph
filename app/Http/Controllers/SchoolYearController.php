<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schoolyear;

class SchoolYearController extends Controller
{
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'schoolyear' => 'required|string|max:255',
        ]);

        // Create a new Department instance
        $schoolyear = new Schoolyear();
        $schoolyear->school_yr = $validatedData['schoolyear'];
        $schoolyear->save();

        return redirect()->back()->with('success', 'School Year added successfully!');
    }

    public function index()
        {
            $schoolyears = Schoolyear::all();
            return view('components.acads.schoolyear', compact('schoolyears'));
        }

    public function update(Request $request, $schoolyearId)
        {
            // Validate the incoming request data
            $validatedData = $request->validate([
                'schoolyear' => 'required|string|max:255',
            ]);

            $schoolyear = Schoolyear::find($schoolyearId);

            if (!$schoolyear) {
                return redirect()->back()->with('error', 'School Year not found!');
            }

            $schoolyear->school_yr = $validatedData['schoolyear'];
            $schoolyear->save();

            return response()->json(['message' => 'School Year updated successfully!']);
        }

        public function archive(Request $request, $schoolyearId)
        {

            $schoolyear = Schoolyear::find($schoolyearId);
    
            if (!$schoolyear) {
                return redirect()->back()->with('error', 'School Year not found!');
            }
    
            $schoolyear->delete();
    
            return redirect()->back()->with('success', 'School Year archived successfully!');
        }
}
