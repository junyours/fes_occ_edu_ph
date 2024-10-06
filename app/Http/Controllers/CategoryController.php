<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'criteria' => 'required|string|max:255',
    ]);

    // Check if the criteria already exists
    $existingCriteria = Category::where('criteria', $validatedData['criteria'])->first();

    if ($existingCriteria) {
        // Return with an error message for duplicate criteria
        return response()->json(['error' => 'Criteria "' . $validatedData['criteria'] . '" already exists.'], 422);
    }

    // Create a new Category instance
    $criteria = new Category();
    $criteria->criteria = $validatedData['criteria'];
    $criteria->save();

    return response()->json(['success' => 'Criteria added successfully!']);
}


    public function index()
    {
        $user = Auth::user();
        $criterias = Category::all();
        return view('components.evaluation.criteria', compact('criterias', 'user'));
    }

    public function update(Request $request, $categoryId)
        {
            // Validate the incoming request data
            $validatedData = $request->validate([
                'criteria' => 'required|string|max:255',
            ]);

            // Find the department by ID
            $category = Category::find($categoryId);

            if (!$category) {
                return redirect()->back()->with('error', 'Criteria not found!');
            }

            // Update the department attributes
            $category->criteria = $validatedData['criteria'];
            $category->save();

            return response()->json(['message' => 'Criteria updateded successfully!']);
        }

        public function archive(Request $request, $categoryId)
        {

            $category = Category::find($categoryId);
    
            if (!$category) {
                return redirect()->back()->with('error', 'Criteria not found!');
            }
    
            $category->delete(); 
    
            return redirect()->back()->with('success', 'Criteria archived successfully!');
        }

        public function recom(Request $request)
        {
            $request->validate([
                'criteria_id' => 'required|exists:criteria,criteria_id',
                'recommendation' => 'nullable|string',
                'suggestion' => 'nullable|string',
            ]);
        
            $criteria = Category::findOrFail($request->input('criteria_id'));
        
            // Check if the recommendation or suggestion is provided before updating
            if ($request->filled('recommendation')) {
                $criteria->recommendation = $request->input('recommendation');
            }
        
            if ($request->filled('suggestion')) {
                $criteria->suggestion = $request->input('suggestion');
            }
        
            // If the criteria doesn't have recommendation or suggestion, create them
            if ($criteria->isDirty('recommendation') || $criteria->isDirty('suggestion')) {
                $criteria->save();
                return redirect()->back()->with('success', 'Recommendation and suggestion updated successfully');
            }
        
            return redirect()->back()->with('info', 'Criteria already has recommendation and suggestion');
        }
}
