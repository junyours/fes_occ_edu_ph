<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\Department;
use App\Models\Comment;
use App\Models\ClassList;
use App\Models\QuestList;
use App\Models\Answer;
use App\Models\Report;
use App\Models\Category;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Auth;

class FacultyController extends Controller
{
//     public function store(Request $request)
//     {
//    // Validate the incoming request data
//     $validatedData = $request->validate([
//         'fac_firstname' => 'required|string|max:30',
//         'fac_lastname' => 'required|string|max:30',
//         'fac_middlename' => 'nullable|string|max:30',
//         'gender' => 'required|in:Male,Female',
//         'email' => 'required|unique:faculty_list,email',
//         'department' => 'required',
//     ]);

//     // Create a new Faculty instance
//     $faculty = new Faculty();
//     $faculty->fac_firstname = $validatedData['fac_firstname'];
//     $faculty->fac_lastname = $validatedData['fac_lastname'];
//     $faculty->fac_middlename = $validatedData['fac_middlename'];
//     $faculty->email = $validatedData['email'];
//     $faculty->gender = $validatedData['gender'];
//     $faculty->department_id = $validatedData['department'];
//     $faculty->save();

//     return redirect()->back()->with('success', 'Faculty added successfully!');
//     }

    public function index()
    {
        // $faculties = Faculty::with('department')->get();
        // $departments = Department::all();
        $user = Auth::user();
        $faculties = ClassList::join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->select('class_list.faculty_id', DB::raw('MAX(class_list.faculty) AS faculty'), DB::raw('MAX(class_list.program) as program'))
            ->where('evaluation.status', 1)
            ->groupBy('class_list.faculty_id')
            ->orderBy('faculty')
            ->get();

        return view('components.faculty.faculty', compact('faculties', 'user'));
    }

    private function compressComment($comment)
    {
        // Split the comment into words
        $words = preg_split('/\s+/', $comment);

        return $words;
    }

    public function report($facultyName, $subjectName, $program) //RESULT PER FACULTY BASED ON THE STATUS
    {
        $reports = Report::all();

        $name = ClassList::select('faculty')->where('faculty_id', $facultyName)->first();

        // Fetch the faculty and subject based on their names
        $faculty = ClassList::where('faculty_id', $facultyName)
        ->first();

        $subject = ClassList::where('subject', $subjectName)
        ->first();

        $programs = ClassList::where('program', $program)
        ->first();

        if (!$faculty || $subject || $programs) {
            // Handle the case where the subject is not found
        }

        // Use the subject ID to fetch questions and means
        $facultyId = $faculty->faculty_id;
        $subjectId = $subject->subject;
        $programId = $programs->program;

        // Fetch the questions and their means
        $mean = DB::table('answers')
            ->select('evaluation.school_year', 'evaluation.semester', 'eval_question.question', 'eval_question.criteria', 
            DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('eval_question', 'answers.question_id', '=', 'eval_question.question_id')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('class_list.faculty_id', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.status', 1)
            ->groupBy('eval_question.criteria', 'eval_question.question', 'evaluation.school_year', 'evaluation.semester')
            ->get();

        //school year and semester for summary report
        $details = DB::table('answers')
            ->select('evaluation.school_year', 'evaluation.semester')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('class_list.faculty_id', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.status', 1)
            ->groupBy('evaluation.school_year', 'evaluation.semester')
            ->get();

        //for comment
        $responses = DB::table('answers')
            ->select('comments.strength', 'comments.weak')
            ->join('eval_question', 'answers.question_id', '=', 'eval_question.question_id')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->join('comments', 'class_list.cl_id', '=', 'comments.cl_id')
            ->where('class_list.faculty_id', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.status', 1)
            ->groupBy('comments.strength', 'comments.weak')
            ->get();

        //mean for each question
        $totalMean = $mean->sum('Mean');
        $numQuestions = $mean->count();

        // mean for each criteria
        $criteriaMean = $mean->groupBy('criteria')
        ->map(function ($groupedItems) {
            return $groupedItems->avg('Mean');
        });

        $criteriaLabels = $mean->pluck('criteria')->unique()->values()->all();

        // criteria with the lowest mean
        $lowestMean = $criteriaMean->min();
        $lowestCriteria = $criteriaMean->filter(function ($value) use ($lowestMean) {
        return $value == $lowestMean;
        })->keys()->all();

        // Retrieve the recommendation and suggestion for the criteria with the lowest mean
        $lowestCriteriaData = Category::whereIn('criteria', $lowestCriteria)->get();

        $recommendations = $suggestions = [];

        foreach($lowestCriteriaData as $data){
            $recommendations[] = $data->recommendation ?? 'No recommendation available';
            $suggestions[] = $data->suggestion ?? 'No suggestion available';
        }

        // $recommendation = $lowestCriteriaData->recommendation ?? 'No recommendation available';
        // $suggestion = $lowestCriteriaData->suggestion ?? 'No suggestion available';


        $sumMean = $criteriaMean->sum();
        $countMean = $criteriaMean->count();
        
        // Calculate the overall mean
        $overallMeanCriteria = $countMean > 0 ? $sumMean / $countMean : 0; //Criteria

        $overallMean = $numQuestions > 0 ? $totalMean / $numQuestions : 0; //Question (i used this one)

        $sectionMeans = DB::table('answers')
            ->select('class_list.section', DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('eval_question', 'answers.question_id', '=', 'eval_question.question_id')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('class_list.faculty_id', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.status', 1)
            ->groupBy('class_list.section')
            ->get();

        // Calculate the mean for each section
        $sectionMeans = $sectionMeans->groupBy('section')
            ->map(function ($groupedItems) {
                return $groupedItems->avg('Mean');
            });

        $sectionLabels = $sectionMeans->keys()->all();

        $studentSubmission = DB::table('answers')
            ->select(DB::raw('COUNT(class_list.id_no) AS noOfStudents'))
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('class_list.faculty_id', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.status', 1)
            ->groupBy('class_list.id_no')
            ->get();
            
        $countStudent = $studentSubmission->count();


        $positives = DB::table('comments')
        ->select('sentiment.word', 'sentiment.sentiment')
        ->join('class_list', 'comments.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
        ->join('sentiment', 'comments.comment_id', '=', 'sentiment.comment_id')
        ->where('class_list.faculty_id', $facultyId)
        ->where('class_list.subject', $subjectId)
        ->where('class_list.program', $programId)
        ->where('sentiment.sentiment', 1)
        ->where('evaluation.status', 1)
        ->groupBy('sentiment.word')
        ->groupBy('sentiment.sentiment')
        ->get();

        $negatives = DB::table('comments')
        ->select('sentiment.word', 'sentiment.sentiment')
        ->join('class_list', 'comments.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
        ->join('sentiment', 'comments.comment_id', '=', 'sentiment.comment_id')
        ->where('class_list.faculty_id', $facultyId)
        ->where('class_list.subject', $subjectId)
        ->where('class_list.program', $programId)
        ->where('sentiment.sentiment', 2)
        ->where('evaluation.status', 1)
        ->groupBy('sentiment.word')
        ->groupBy('sentiment.sentiment')
        ->get();

        $neutrals = DB::table('comments')
        ->select('sentiment.word', 'sentiment.sentiment')
        ->join('class_list', 'comments.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
        ->join('sentiment', 'comments.comment_id', '=', 'sentiment.comment_id')
        ->where('class_list.faculty_id', $facultyId)
        ->where('class_list.subject', $subjectId)
        ->where('class_list.program', $programId)
        ->where('sentiment.sentiment', 0)
        ->where('evaluation.status', 1)
        ->groupBy('sentiment.word')
        ->groupBy('sentiment.sentiment')
        ->get();

        $totalSentiment = DB::table('comments')
            ->select(
                DB::raw('COUNT(CASE WHEN sentiment.sentiment = 1 THEN 1 END) AS positive'),
                DB::raw('COUNT(CASE WHEN sentiment.sentiment = 2 THEN 1 END) AS negative')
            )
            ->join('class_list', 'comments.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->join('sentiment', 'comments.comment_id', '=', 'sentiment.comment_id')
            ->where('class_list.faculty_id', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.status', 1)
            ->get();

            $concludeSentiment = $totalSentiment->first()->positive - $totalSentiment->first()->negative;
 
    return view('components.faculty.result', ['concludeSentiment' => $concludeSentiment], compact('name', 'facultyId', 'subjectId', 'programId', 'program', 'reports', 'facultyName', 'subjectName', 'mean', 'criteriaMean', 'overallMean', 'details', 'responses', 'positives', 'negatives', 'neutrals', 'criteriaLabels', 'sectionMeans', 'sectionLabels', 'countStudent', 'totalSentiment', 'concludeSentiment', 'recommendations', 'suggestions', 'lowestCriteria', 'lowestMean', 'overallMeanCriteria'));
}


    public function show(Faculty $faculties)
    {
        return view('layout.faculty.faculty', compact('faculties'));
    }

    public function getDepartmentName($department_id) {
        $department = Department::find($department_id);
        return response()->json($department);
    }


    public function update(Request $request, $facultyId)
        {
            // Validate the incoming request data
            $validatedData = $request->validate([
                'fac_firstname' => 'required|string|max:30',
                'fac_lastname' => 'required|string|max:30',
                'fac_middlename' => 'nullable|string|max:30',
                'email' => 'required|unique:faculty_list,email',
                'gender' => 'required|in:Male,Female',
                'department' => 'required',
            ]);

            // Find the faculty by ID
            $faculty = Faculty::find($facultyId);

            if (!$faculty) {
                return redirect()->back()->with('error', 'Faculty not found!');
            }

            // Update the faculty attributes
            $faculty->fac_firstname = $validatedData['fac_firstname'];
            $faculty->fac_lastname = $validatedData['fac_lastname'];
            $faculty->fac_middlename = $validatedData['fac_middlename'];
            $faculty->email = $validatedData['email'];
            $faculty->gender = $validatedData['gender'];
            $faculty->department_id = $validatedData['department'];
            $faculty->save();

            return response()->json(['message' => 'Faculty updated successfully!']);
        }

        public function archive(Request $request, $facultyId)
        {

            $faculty = Faculty::find($facultyId);
    
            if (!$faculty) {
                return redirect()->back()->with('error', 'Faculty not found!');
            }
    
            $faculty->delete(); // Soft delete the faculty
    
            return redirect()->back()->with('success', 'Faculty archived successfully!');
        }

        public function showSubjects($faculty, $program)
    {
        $subjects = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select('class_list.faculty_id', DB::raw('MAX(class_list.faculty) AS faculty'), 'class_list.program', 'class_list.subject')
            ->where('class_list.faculty_id', $faculty)
            ->where('evaluation.status', 1)
            ->groupBy('class_list.faculty_id', 'class_list.program', 'class_list.subject')
            ->get();

        $sy = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select('evaluation.school_year', 'evaluation.semester')
            ->where('class_list.faculty_id', $faculty)
            ->where('class_list.program', $program)
            ->where('evaluation.status', 1)
            ->groupBy('evaluation.school_year', 'evaluation.semester')
            ->get();
 

        $meanPerSub = DB::table('answers')
            ->select('class_list.subject', 'class_list.program', 
            DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('class_list.faculty_id', $faculty)
            ->where('evaluation.status', 1)
            ->groupBy('class_list.subject', 'class_list.program')
            ->get();

        $sum = $meanPerSub->sum('Mean');
        $subNum = $meanPerSub->count();

        $overall = $subNum > 0 ? $sum / $subNum : 0; 

        return view('components.faculty.subload', ['faculty' => $faculty, 'subjects' => $subjects, 'meanPerSub' => $meanPerSub, 'sy' => $sy, 'program' => $program, 'overall' => $overall]);
    }


    public function transaction($facultyName, $subjectName, $program)
    {

        $faculty = ClassList::where('faculty_id', $facultyName)->first();
        $subject = ClassList::where('subject', $subjectName)->first();

        $programs = ClassList::where('program', $program)
        ->first();

        if (!$faculty || $subject || $programs) {
            // Handle the case where the subject is not found
        }

        // Use the subject ID to fetch questions and means
        $facultyId = $faculty->faculty_id;
        $subjectId = $subject->subject;
        $programId = $programs->program;

        $transactions = DB::table('answers')
            ->select('answers.transaction_number', 'evaluation.evaluation_id', 'class_list.faculty', 'class_list.subject')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('class_list.faculty_id', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.status', 1)
            ->groupBy('answers.transaction_number', 'evaluation.evaluation_id', 'class_list.faculty', 'class_list.subject')
            ->get();

        return view('components.faculty.transaction', ['transactions' => $transactions]);
    }


    public function transDetails($transactionNum, $evaluation, $faculty, $sub)
    {
        $details = DB::table('answers')
            ->select('answers.transaction_number')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('answers.transaction_number', $transactionNum)
            ->where('evaluation.status', 1)
            ->groupBy('answers.transaction_number')
            ->first();


        $datas = QuestList::join('answers', 'eval_question.question_id', '=', 'answers.question_id')
        ->join('evaluation', 'eval_question.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('answers.transaction_number', $transactionNum)
        ->where('eval_question.evaluation_id', $evaluation)
        ->get();

        $comments = Comment::whereIn('cl_id', $datas->pluck('cl_id'))->get();


        return view('components.faculty.trans_details', ['details' => $details, 'evaluation' => $evaluation, 'faculty' => $faculty, 'sub' => $sub], compact('datas', 'comments'));
    }

        
}