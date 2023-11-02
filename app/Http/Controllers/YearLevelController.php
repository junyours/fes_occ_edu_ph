<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\YearLevel;

class YearLevelController extends Controller
{
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'year' => 'required|string|max:255',
        ]);

        // Create a new Department instance
        $year = new YearLevel();
        $year->year_level = $validatedData['year'];
        $year->save();

        return redirect()->back()->with('success', 'Year Level added successfully!');
    }

    public function index()
        {
            $years = YearLevel::all();
            return view('components.acads.yearlevel', compact('years'));
        }

        public function update(Request $request, $yearId)
        {
            // Validate the incoming request data
            $validatedData = $request->validate([
                'year' => 'required|string|max:255',
            ]);

            $year = YearLevel::find($yearId);

            if (!$year) {
                return redirect()->back()->with('error', 'Year Level not found!');
            }

            $year->year_level = $validatedData['year'];
            $year->save();

            return response()->json(['message' => 'Year Level updated successfully!']);
        }

        public function archive(Request $request, $yearId)
        {

            $year = YearLevel::find($yearId);
    
            if (!$year) {
                return redirect()->back()->with('error', 'Year not found!');
            }
    
            $year->delete();
    
            return redirect()->back()->with('success', 'Year archived successfully!');
        }
}
