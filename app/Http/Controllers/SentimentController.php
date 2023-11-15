<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sentiment;

class SentimentController extends Controller
{
    public function index()
    {
        $positive = Sentiment::select('word')->where('sentiment', 1)->groupBy('word')->get();
        $negative = Sentiment::select('word')->where('sentiment', 2)->groupBy('word')->get();
        $neutral = Sentiment::select('word')->where('sentiment', 0)->groupBy('word')->get();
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
        $word = $request->input('wordId');
        $sentiment = $request->input('sentiment');

        // Find all words with the given text
        $words = Sentiment::where('word', $word)->get();

        if ($words->isEmpty()) {
            return response()->json(['error' => 'Words not found.']);
        }

        // Update the sentiment for each word
        foreach ($words as $wordInstance) {
            $wordInstance->sentiment = $sentiment;
            $wordInstance->save();
        }

        // Return the updated word
        return response()->json(['updatedWord' => $word]);
    }

}
