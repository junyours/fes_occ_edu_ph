<?php

namespace App\Http\Controllers;

use App\Models\Questionnaire;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionnaireController extends Controller
{

    public function store(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'question' => 'required|string|max:255',
        'criteria' => 'required',
    ]);

    // Check for duplicate data
    $existingQuestionnaire = Questionnaire::where('question', $validatedData['question'])
        ->where('criteria_id', $validatedData['criteria'])
        ->first();

    if ($existingQuestionnaire) {
        return redirect()->back()->with('error', 'This question already exists for the selected criteria.');
    }

    // If not a duplicate, proceed with storing the data
    $questionnaire = new Questionnaire();
    $questionnaire->question = $validatedData['question'];
    $questionnaire->criteria_id = $validatedData['criteria'];
    $questionnaire->save();

    return redirect()->back()->with('success', 'Question added successfully!');
}



    public function index()
    {
        $user = Auth::user();
        $questions = Questionnaire::all();
        $criterias = Category::all(); 
        return view('components.evaluation.questionnaire', compact('questions', 'criterias', 'user'));
    }


    public function update(Request $request, $questionId)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'question' => 'required|string|max:255',
    ]);

    // Find the question by ID
    $question = Questionnaire::find($questionId);

    if (!$question) {
        return redirect()->back()->with('error', 'Question not found!');
    }

    // Update the question attributes
    $question->question = $validatedData['question'];
    $question->save();

    return redirect()->back()->with('success', 'Question updated successfully!');
}

    public function archive(Request $request, $questionId)
{

    $question = Questionnaire::find($questionId);

    if (!$question) {
        return redirect()->back()->with('error', 'Question not found!');
    }

    $question->delete(); // Soft delete the department

    return redirect()->back()->with('success', 'Question archived successfully!');
}
}
