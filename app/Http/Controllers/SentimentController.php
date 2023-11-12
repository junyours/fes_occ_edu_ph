<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sentiment;

class SentimentController extends Controller
{
    public function index()
    {
        $positive = Sentiment::where('sentiment', 1)->get();
        $negative = Sentiment::where('sentiment', 2)->get();
        $neutral = Sentiment::where('sentiment', 0)->get();
        return view('components.sentiment.sentiment', compact('positive', 'negative', 'neutral'));
    }

    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'word' => 'required|string|max:255',
        ]);

        // Create a new Category instance
        $sentiment = new Sentiment();
        $sentiment->word = $validatedData['word'];
        $sentiment->save();

        return redirect()->back()->with('success', 'Sentiment Term added successfully!');
    }

    public function update(Request $request)
    {
        $wordId = $request->input('wordId');
        $sentiment = $request->input('sentiment');

        // Update the sentiment in the database
        $word = Sentiment::find($wordId);

        if (!$word) {
            return response()->json(['error' => 'Word not found.']);
        }

        $word->sentiment = $sentiment;
        $word->save();

        // Return the updated word
        return response()->json(['updatedWord' => $word->word]);
    }
}
