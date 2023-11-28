<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Evaluation;
use App\Models\Answer;
use App\Models\Comment;
use App\Models\QuestList;
use App\Models\ClassList;
use App\Models\Sentiment;
use Illuminate\Support\Facades\Auth;
// use Stichoza\GoogleTranslate\GoogleTranslate;
// use Text_LanguageDetect;
use DB;

class StudEvalQuestController extends Controller
{
    public function index($evaluation, $faculty, $sub, $sy, $sem)
    {
        $del = Evaluation::where('school_year', $sy)->where('semester', $sem)->first();
        //$questions = Questionnaire::all();
        $criterias = Category::all(); 
        //$evaluations = Evaluation::all();
        $datas = QuestList::join('evaluation', 'eval_question.evaluation_id', '=', 'evaluation.evaluation_id')->where('eval_question.evaluation_id', $evaluation)->get();
        $classList = ClassList::all();


        return view('student_dash.stud_eval.questions', 
        ['evaluation' => $evaluation,
        'faculty' => $faculty,
        'sub' => $sub,
        'del' => $del],
        compact('criterias', 'datas', 'classList'));
    }

    public function done()
    {
        return view('student_dash.stud_eval.done');
    }

    public function submitEvaluation(Request $request)
{
    // Validate the form data
    $validatedData = $request->validate([
        'ratings.*' => 'required|numeric|min:1|max:5',
        'strength' => 'required|string|max:255',
        'weak' => 'required|string|max:255',
    ]);

    $transactionNum = 'NMB-EVAL-' . uniqid();

    // Get the restriction ID from the form data
    $restrictionId = $request->input('cl_id');
    $strong = $validatedData['strength']; 
    $weak = $validatedData['weak'];       

    // Check if a comment with the same cl_id already exists
    $existingComment = Comment::where('cl_id', $restrictionId)->first();

    if (!$existingComment) {
        // Initialize the GoogleTranslate object
        // $translate = new GoogleTranslate();

        // Set the source language to auto-detect and target language to English
        // $translate->setSource('auto');
        // $translate->setTarget('en');

        // Translate the comment to English
        // $translatedStrong = $translate->translate($strong);
        // $translatedWeak = $translate->translate($weak);

        // Store the translated comment in the database
        $commentModel = Comment::create([
            'cl_id' => $restrictionId,
            'strength' => $strong,
            'weak' => $weak,
        ]);

        // Extract words from the comment
        $commentWords = str_word_count($strong . ' ' . $weak, 1);

        // Filter stop words (you can define your own list)
        $stopWords = [
            'a', 'an', 'the',
            'and', 'or', 'but',
            'is', 'are', 'am',
            'in', 'on', 'at',
            'to', 'from', 'with'
        ];

        $filteredWords = array_diff($commentWords, $stopWords);

        foreach ($filteredWords as $word) {
            // Check if the word already exists in sentiments
            $existingSentiment = Sentiment::where('word', $word)->first();

            if ($existingSentiment) {
                // Update sentiment of the new data based on the existing word
                Sentiment::create([
                    'comment_id' => $commentModel->comment_id,
                    'word' => $word,
                    'sentiment' => $existingSentiment->sentiment,
                ]);
            } else {
                // Add word to sentiments table with default sentiment
                Sentiment::create([
                    'comment_id' => $commentModel->comment_id,
                    'word' => $word,
                    'sentiment' => 0,
                ]);
            }
        }
    } else {
        // Comment with the same cl_id already exists, show an alert
        return redirect()->back()->with('error', 'Evaluation for this subject has already been submitted.');
    }

    // Check if an answer with the same cl_id already exists
    $existingAnswer = Answer::where('cl_id', $restrictionId)->first();

    if (!$existingAnswer) {
        foreach ($validatedData['ratings'] as $questionId => $rating) {
            Answer::create([
                'cl_id' => $restrictionId,
                'question_id' => $questionId,
                'answer' => $rating,
                'transaction_number' => $transactionNum,
            ]);
        }
    } else {
        // Answer with the same cl_id already exists, show an alert
        return redirect()->back()->with('error', 'Evaluation for this subject has already been submitted.');
    }

    return redirect('/done-eval')->with('success', 'Evaluation submitted successfully.');
}


    
    // private function translateCommentToEnglish($comment)
    // {
    //     // Initialize the LanguageDetect object
    //     $languageDetect = new Text_LanguageDetect();
    
    //     // Detect the language of the comment
    //     $detectedLanguage = $languageDetect->detectSimple($comment);
    
    //     // Initialize the GoogleTranslate object
    //     $translate = new GoogleTranslate();
    
    //     // Set the source and target languages
    //     $translate->setSource($detectedLanguage);
    //     $translate->setTarget('en');
    
    //     // Translate the comment
    //     $translatedComment = $translate->translate($comment);
    
    //     return $translatedComment;
    // }


    // public function translateComment(Request $request)
    // {
    //     // Get the comment from the request
    //     $comment = $request->input('comment');

    //     // Set the target language to English
    //     $targetLanguage = 'en';

    //     // Perform translation with automatic source language detection
    //     $translator = new GoogleTranslate($targetLanguage);
    //     $translatedComment = $translator->translate($comment);

    //     // Return the translated comment or use it as needed
    //     return response()->json(['translated_comment' => $translatedComment]);
    // }


    // public function translateComment(Request $request)
    // {
    //     $textToTranslate = $request->input('text');
    
    //     $translator = new GoogleTranslate();
    //     $translatedText = $translator->setSource('auto')->setTarget('en')->translate($textToTranslate);
    
    //     return response()->json(['translation' => $translatedText]);
    // }


    // $datas = DB::table('question_list')
        // ->join('evaluation_list', 'evaluation_list.evaluation_id', '=', 'question_list.evaluation_id')
        // ->select('evaluation_list.school_year', 'question_list.question_id', 'question_list.question', 'question_list.criteria_id', 'question_list.criteria')
        // ->where('evaluation_list.status', '1')
        // ->orderBy('question_list.criteria_id')
        // ->get();

        // Initialize an empty associative array to hold grouped data.
        //$groupedData = [];

        // Loop through the data retrieved from the complex query.
        // foreach ($data as $item) {
        //     $criteria = $item->criteria;
        //     $question = $item->question;
            
        //      // If the $criteria key doesn't exist in the $groupedData array, create it as an empty array.
        //     if (!isset($groupedData[$criteria])) {
        //         $groupedData[$criteria] = [];
        //     }

        //     // Append the $question to the array associated with the $criteria key.
        //     $groupedData[$criteria][] = $question;
        // }


}
