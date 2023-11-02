<?php

namespace App\Http\Controllers;

use App\Models\Category;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'criteria' => 'required|string|max:255',
        ]);

        // Create a new Category instance
        $criteria = new Category();
        $criteria->criteria = $validatedData['criteria'];
        $criteria->save();

        return redirect()->back()->with('success', 'Criteria added successfully!');
    }

    public function index()
    {
        $criterias = Category::all();
        return view('components.evaluation.criteria', compact('criterias'));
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
    
            $category->delete(); // Soft delete the criteria
    
            return redirect()->back()->with('success', 'Criteria archived successfully!');
        }
}
