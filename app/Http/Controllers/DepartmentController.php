<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\ClassList;
use App\Models\Report;
use App\Models\Evaluation;
use App\Models\Category;
use App\Models\Questionnaire;
use App\Models\QuestList;
use App\Models\PhSchoolYr;
use App\Models\PhClassList;
use App\Models\Prerequisite;
use App\Models\Curriculum;
use App\Models\CurriSubject;
use App\Models\RequestGrade;
use App\Models\GradeList;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Sentiment\Analyzer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use DB;

class DepartmentController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        $programHead = $user->program_head;

        $dept= $programHead->department;

        $evaluation =
        DB::table('answers')
        ->select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
        ->where('class_list.program', $dept)
        ->groupBy('evaluation.school_year', 'evaluation.semester')
        ->get();

        return view('department_dash.profile.profile', compact('programHead', 'dept', 'evaluation'));
    }


    public function userlist()
{
    $user = Auth::user();
    $programHead = $user->program_head;
    $dept = $programHead->department;

    $users = DB::table('users')
        ->leftJoin('class_list', 'class_list.id_no', '=', 'users.id_number')
        ->where('class_list.program', $dept)
        ->where('users.user_type', 'Faculty')
        ->select('users.id', 'users.id_number', 'class_list.faculty')
        ->groupBy('users.id', 'users.id_number', 'class_list.faculty')
        ->get();

    return view('department_dash.user.user_dash', compact('users', 'dept'));
}


    public function fac_index()
    {
        $user = Auth::user();

        $programHead = $user->program_head;

        $dept= $programHead->department;

        $evaluation = Evaluation::select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'evaluation.evaluation_id', '=', 'class_list.evaluation_id')
        ->where('class_list.program', $dept)
        ->groupBy('evaluation.school_year', 'evaluation.semester')
        ->get();

        $listfaculty = [];

        // Fetch selected school year and semester from session
        $schoolYear = session('selected_school_year');
        $semester = session('selected_semester');

        if ($schoolYear && $semester) {
            $listfaculty = ClassList::select(
                'class_list.faculty',
                'class_list.program',
                DB::raw('MAX(evaluation.grade_edate) AS grade_edate'),
                DB::raw('COUNT(DISTINCT CASE WHEN grade_list.status = 0 THEN class_list.subject ELSE NULL END) AS status'),
                DB::raw('COUNT(DISTINCT CASE WHEN grade_list.status = 1 AND grade_list.verify = 0 THEN class_list.class_code ELSE NULL END) AS status_count')
            )
            ->leftJoin('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->leftJoin('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
            ->where('class_list.program', $dept)
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semester)
            ->groupBy('class_list.faculty', 'class_list.program')
            ->orderBy('class_list.faculty', 'ASC')
            ->get();
        }

        return view('department_dash.faculty.fac_sy',
        ['listfaculty' => $listfaculty,
        'schoolYear' => $schoolYear,
        'semester' => $semester], compact('programHead', 'dept', 'evaluation', 'user'));
    }

    public function faclist(Request $request)
    {
        $user = Auth::user();
        session(['selected_school_year' => $request->schoolYear]);
        session(['selected_semester' => $request->semester]);

        $user = Auth::user();
        $programHead = $user->program_head;
        $dept = $programHead->department;


        $schoolYear = $request->input('schoolYear');
        $semesters = $request->input('semester');

        $evaluation = Evaluation::select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'evaluation.evaluation_id', '=', 'class_list.evaluation_id')
        ->where('class_list.program', $dept)
        ->groupBy('evaluation.school_year', 'evaluation.semester')
        ->get();


        $listfaculty = ClassList::select(
            'class_list.faculty',
            'class_list.program',
            DB::raw('MAX(evaluation.grade_edate) AS grade_edate'),
            DB::raw('COUNT(DISTINCT CASE WHEN grade_list.status = 0 THEN class_list.subject ELSE NULL END) AS status'),
            DB::raw('COUNT(DISTINCT CASE WHEN grade_list.status = 1 AND grade_list.verify = 0 THEN class_list.class_code ELSE NULL END) AS status_count')
        )
        ->leftJoin('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->leftJoin('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
        ->where('class_list.program', $dept)
        ->where('evaluation.school_year', $schoolYear)
        ->where('evaluation.semester', $semesters)
        ->groupBy('class_list.faculty', 'class_list.program')
        ->orderBy('class_list.faculty', 'ASC')
        ->get();



        return view('department_dash.faculty.fac_sy', ['listfaculty' => $listfaculty, 'schoolYear' => $schoolYear, 'semester' => $semesters,], compact('evaluation', 'user'));
    }

    public function fac_subject($faculty, $program, $sy, $sem)
    {
        Session::put('selected_faculty', $faculty);
        Session::put('selected_sy', $sy);
        Session::put('selected_sem', $sem);
        Session::put('selected_course', $program);

        $school_year = Evaluation::where('school_year', $sy)->first();
        $semester = Evaluation::where('semester', $sem)->first();

        // Ensure both $school_year and $semester exist before accessing properties
        if (!$school_year || !$semester) {
            // Handle the case where either $school_year or $semester is not found
        }

        $syId = $school_year->school_year;
        $semId = $semester->semester;

        $subjects = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->join('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
            ->select('class_list.faculty', 'class_list.program', 'class_list.subject', 'class_list.subject_code', 'class_list.class_code', 'evaluation.school_year', 'evaluation.semester',
            DB::raw('MAX(class_list.cl_id) AS cl_id'),
            DB::raw('MIN(grade_list.status) AS status'),
            DB::raw('MIN(grade_list.verify) AS verify'),
            DB::raw('MAX(grade_list.deploy) AS deploy'),
            DB::raw('MAX(grade_list.req_id) AS req_id'))
            ->where('class_list.program', $program)
            ->where('class_list.faculty', $faculty)
            ->where('evaluation.school_year', $syId)
            ->where('evaluation.semester', $semId)
            ->groupBy('class_list.faculty', 'class_list.program', 'class_list.subject', 'class_list.subject_code', 'class_list.class_code', 'evaluation.school_year', 'evaluation.semester')
            ->get();


        return view('department_dash.faculty.fac_subject', ['faculty' => $faculty, 'program' => $program, 'subjects' => $subjects]);
    }

    public function getStudentData($faculty, $program, $sy, $sem, $code, $subcode, $subject)
    {
        // Fetch data from the database using Eloquent or DB::select based on your data structure
        $data = ClassList::select('class_list.*',
            'evaluation.school_year',
            'evaluation.semester',
            'grade_list.midterm',
            'grade_list.final',
            DB::raw('(grade_list.midterm + grade_list.final) / 2 as average_grade'),
            'grade_list.status',
            'grade_list.verify')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->join('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
            ->where('class_list.subject_code', $subcode)
            ->where('class_list.subject', $subject)
            ->where('class_list.class_code', $code)
            ->where('class_list.faculty', $faculty)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->orderBy('class_list.stud_lastname', 'ASC')
            ->get();


            foreach ($data as $student) {
                $averageGrade = $student->average_grade;

                $student->averageColor = ($student->averageGrade > 3.1) ? 'text-danger' : '';

                if (!empty($student->midterm) && !empty($student->final)) {
                    if ($averageGrade == 0.0) {
                        $student->passOrFail = 'Dropped';
                    } elseif ($student->final == 0.0) {
                        $student->passOrFail = 'Dropped';
                    } elseif ($averageGrade < 3.1) {
                        $student->passOrFail = 'Passed';
                    } else {
                        $student->passOrFail = 'Failed';
                    }
                } else {
                    // If either midterm or final grade is missing, set passOrFail to a default value or leave it empty
                    $student->passOrFail = '';
                }


                if($student->average_grade > 3.0) {
                    $student->average_grade = '5';
                } elseif ($student->final == 0.0) {
                    $student->average_grade = '0.0';
                }
            }

        return view('department_dash.faculty.fac_grade', compact('data', 'subcode', 'faculty', 'program', 'sy', 'sem', 'subject', 'code'));
    }



    public function update(Request $request)
    {
        $dh = Auth::user()->program_head;

        // Validate the form data
        $request->validate([
            'dh_firstname' => 'required|string|max:255',
            'dh_middlename' => 'nullable|string|max:255',
            'dh_lastname' => 'required|string|max:255',
        ]);


        // Update other information
        $dh->dh_firstname = $request->input('dh_firstname');
        $dh->dh_middlename = $request->input('dh_middlename');
        $dh->dh_lastname = $request->input('dh_lastname');

        $dh->save();

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    public function facultyList()
    {
        $user = Auth::user();

        $dept= $user->program_head->department;

        // DB::enableQueryLog();
        $detail = ClassList::select('class_list.faculty', 'class_list.program')
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('class_list.program', $dept)
        ->where('evaluation.status', 1)
        ->groupBy('class_list.faculty', 'class_list.program')
        ->orderBy('class_list.faculty', 'ASC')
        ->get();

        return view('department_dash.evaluation.faculty', compact('detail', 'user'));
    }

    public function subjects($faculty, $program)
    {
        $subjects = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->select('class_list.faculty', 'class_list.program', 'class_list.subject')
        ->where('class_list.program', $program)
        ->where('class_list.faculty', $faculty)
        ->where('evaluation.status', 1)
        ->groupBy('class_list.faculty', 'class_list.program', 'class_list.subject')
        ->get();

        $meanPerSub = DB::table('answers')
            ->select('class_list.subject', 'class_list.program',
            DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('class_list.faculty', $faculty)
            ->where('class_list.program', $program)
            ->where('evaluation.status', 1)
            ->groupBy('class_list.subject', 'class_list.program')
            ->get();

        $sum = $meanPerSub->sum('Mean');
        $subNum = $meanPerSub->count();

        $overall = $subNum > 0 ? $sum / $subNum : 0;

        return view('department_dash.evaluation.subjects', ['faculty' => $faculty, 'program' => $program, 'subjects' => $subjects, 'meanPerSub' => $meanPerSub, 'overall' => $overall]);
    }


    private function compressComment($comment)
    {
        // Split the comment into words
        $words = preg_split('/\s+/', $comment);

        return $words;
    }

    public function result($facultyName, $subjectName, $program) //RESULT PER FACULTY BASED ON THE STATUS
    {
        $reports = Report::all();

        // Fetch the faculty and subject based on their names
        $faculty = ClassList::where('faculty', $facultyName)
        ->first();

        $subject = ClassList::where('subject', $subjectName)
        ->first();

        $programs = ClassList::where('program', $program)
        ->first();

        if (!$faculty || $subject || $programs) {
            // Handle the case where the subject is not found
        }

        // Use the subject ID to fetch questions and means
        $facultyId = $faculty->faculty;
        $subjectId = $subject->subject;
        $programId = $programs->program;

        // Fetch the questions and their means
        $mean = DB::table('answers')
            ->select('evaluation.school_year', 'evaluation.semester', 'eval_question.question', 'eval_question.criteria',
            DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('eval_question', 'answers.question_id', '=', 'eval_question.question_id')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('class_list.faculty', $facultyId)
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
            ->where('class_list.faculty', $facultyId)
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
            ->where('class_list.faculty', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.status', 1)
            ->groupBy('comments.strength', 'comments.weak')
            ->get();

        // Calculate the mean for each question
        $totalMean = $mean->sum('Mean');
        $numQuestions = $mean->count();

        // Calculate the mean for each criteria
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
            ->where('class_list.faculty', $facultyId)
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
            ->where('class_list.faculty', $facultyId)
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
        ->where('class_list.faculty', $facultyId)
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
        ->where('class_list.faculty', $facultyId)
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
        ->where('class_list.faculty', $facultyId)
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
            ->where('class_list.faculty', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.status', 1)
            ->get();

            $concludeSentiment = $totalSentiment->first()->positive - $totalSentiment->first()->negative;

    return view('department_dash.evaluation.fac_result', ['concludeSentiment' => $concludeSentiment], compact('facultyId', 'subjectId', 'programId', 'program', 'reports', 'facultyName', 'subjectName', 'mean', 'criteriaMean', 'overallMean', 'details', 'responses', 'positives', 'negatives', 'neutrals', 'criteriaLabels', 'sectionMeans', 'sectionLabels', 'countStudent', 'totalSentiment', 'concludeSentiment', 'lowestCriteria', 'lowestMean', 'recommendations', 'suggestions', 'overallMeanCriteria'));
}


//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    public function dep_report($sy, $sem)
    {
        $user = Auth::user();

        $dept= $user->program_head->department;

        // Fetch the faculty and subject based on their names
        $school_yr = Evaluation::where('school_year', $sy)
        ->first();

        $semester = Evaluation::where('semester', $sem)
        ->first();

        if (!$school_yr || $semester) {
        }

        $syId = $school_yr->shcool_year;
        $semId = $semester->semester;

        $evalDel = DB::table('answers')
            ->select('evaluation.school_year', 'evaluation.semester')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('evaluation.school_year', $syId)
            ->where('evaluation.semester', $semId)
            ->where('class_list.program', $dept)
            ->groupBy('evaluation.school_year', 'evaluation.semester')
            ->get();

        $meanFac = DB::table('answers')
            ->select('class_list.faculty',
            DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->where('class_list.program', $dept)
            ->groupBy('class_list.faculty')
            ->orderBy('Mean', 'asc')
            ->get();

        // Initialize variables with default values
        $lowestFaculty = null;
        $highestFaculty = null;

        if ($meanFac->isNotEmpty()) {
            $lowestFaculty = $meanFac->first();
            $highestFaculty = $meanFac->last();
        }

        $completedStudents = DB::table('class_list')
            ->select('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->selectRaw('COUNT(class_list.subject) as total_subjects')
            ->leftJoin('answers', function ($join) {
                $join->on('class_list.cl_id', '=', 'answers.cl_id');
            })
            ->selectRaw('COUNT(answers.question_id) as answered_subjects')
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename')
            ->havingRaw('total_subjects = answered_subjects')
            ->get();

        $totalSubmitted = $completedStudents->count();


        // //FOR NON SUBMITTED EVALUATION
        $nonsubmitted = DB::table('class_list')
            ->select('id_no', 'stud_firstname', 'stud_lastname', 'stud_middlename')
            ->selectRaw('COUNT(subject) as total_subjects')
            ->leftJoin('answers', function ($join) {
                $join->on('class_list.cl_id', '=', 'answers.cl_id');
            })
            ->selectRaw('COUNT(answers.question_id) as answered_subjects')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('id_no', 'stud_firstname', 'stud_lastname', 'stud_middlename')
            ->havingRaw('total_subjects > answered_subjects OR answered_subjects IS NULL')
            ->get();


        // //TOTAL NON SUBMITTED EVALUATION
        $totalnonSubmitted = $nonsubmitted->count();

        $courses = DB::table('class_list')
            ->select('class_list.program', DB::raw('COUNT(DISTINCT class_list.id_no) as student'))
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('class_list.program')
            ->get();

        $counts = $courses->count();

        $faculty = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select(DB::raw('COUNT(faculty) AS totalFaculty'))
            ->where('class_list.program', $dept)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('class_list.faculty')
            ->get();;

        $totalFaculty = $faculty->count();

        $student = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select(DB::raw('COUNT(id_no) AS totalStudent'))
            ->where('class_list.program', $dept)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('class_list.id_no')
            ->get();

        $totalStudents = $student->count();


        return view('department_dash.report.dep_report', ['lowestFaculty' => $lowestFaculty, 'highestFaculty' => $highestFaculty, 'totalSubmitted' => $totalSubmitted, 'totalnonSubmitted' => $totalnonSubmitted] ,compact('user', 'evalDel', 'school_yr', 'semester', 'meanFac', 'courses', 'totalFaculty', 'totalStudents'));
    }

    public function faculty_list($sy, $sem)
    {
        $user = Auth::user();

        $dept= $user->program_head->department;

        // DB::enableQueryLog();
        $detail = ClassList::select('class_list.faculty', 'class_list.program', 'evaluation.school_year', 'evaluation.semester')
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('class_list.program', $dept)
        ->where('evaluation.school_year', $sy)
        ->where('evaluation.semester', $sem)
        ->groupBy('class_list.faculty', 'class_list.program', 'evaluation.school_year', 'evaluation.semester')
        ->orderBy('class_list.faculty', 'ASC')
        ->get();

        return view('department_dash.report.faculty_list', compact('detail', 'user', 'sy', 'sem'));
    }

    public function subject_load($faculty, $program, $sy, $sem)
    {
        $subjects = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select('class_list.faculty', 'class_list.program', 'class_list.subject', 'evaluation.school_year', 'evaluation.semester')
            ->where('class_list.program', $program)
            ->where('class_list.faculty', $faculty)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('class_list.faculty', 'class_list.program', 'class_list.subject', 'evaluation.school_year', 'evaluation.semester')
            ->get();

        $meanPerSub = DB::table('answers')
            ->select('class_list.subject', 'class_list.program',
            DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('class_list.faculty', $faculty)
            ->where('class_list.program', $program)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('class_list.subject', 'class_list.program')
            ->get();

        $sum = $meanPerSub->sum('Mean');
        $subNum = $meanPerSub->count();

        $overall = $subNum > 0 ? $sum / $subNum : 0;

        return view('department_dash.report.subject_load', ['faculty' => $faculty, 'program' => $program, 'subjects' => $subjects,  'meanPerSub' => $meanPerSub, 'overall' => $overall], compact('sy', 'sem'));
    }


    public function subject_report($facultyName, $subjectName, $program, $sy, $sem)
    {
        $reports = Report::all();

        // Fetch the faculty and subject based on their names
        $faculty = ClassList::where('faculty', $facultyName)
        ->first();

        $subject = ClassList::where('subject', $subjectName)
        ->first();

        $programs = ClassList::where('program', $program)
        ->first();

        if (!$faculty || $subject || $programs) {
            // Handle the case where the subject is not found
        }

        // Use the subject ID to fetch questions and means
        $facultyId = $faculty->faculty;
        $subjectId = $subject->subject;
        $programId = $programs->program;

        // Fetch the questions and their means
        $mean = DB::table('answers')
            ->select('evaluation.school_year', 'evaluation.semester', 'eval_question.question', 'eval_question.criteria',
            DB::raw('SUM(answers.answer) / COUNT(answers.question_id) AS Mean'))
            ->join('eval_question', 'answers.question_id', '=', 'eval_question.question_id')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('class_list.faculty', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('eval_question.criteria', 'eval_question.question', 'evaluation.school_year', 'evaluation.semester')
            ->get();

        //school year and semester for summary report
        $details = DB::table('answers')
            ->select('evaluation.school_year', 'evaluation.semester')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->where('class_list.faculty', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('evaluation.school_year', 'evaluation.semester')
            ->get();

        //for comment
        $responses = DB::table('answers')
            ->select('comments.strength', 'comments.weak')
            ->join('eval_question', 'answers.question_id', '=', 'eval_question.question_id')
            ->join('class_list', 'answers.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->join('comments', 'class_list.cl_id', '=', 'comments.cl_id')
            ->where('class_list.faculty', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('comments.strength', 'comments.weak')
            ->get();

        // Calculate the mean for each question
        $totalMean = $mean->sum('Mean');
        $numQuestions = $mean->count();

        // Calculate the mean for each criteria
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
            ->where('class_list.faculty', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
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
            ->where('class_list.faculty', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->groupBy('class_list.id_no')
            ->get();

        $countStudent = $studentSubmission->count();


        $positives = DB::table('comments')
        ->select('sentiment.word', 'sentiment.sentiment')
        ->join('class_list', 'comments.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
        ->join('sentiment', 'comments.comment_id', '=', 'sentiment.comment_id')
        ->where('class_list.faculty', $facultyId)
        ->where('class_list.subject', $subjectId)
        ->where('class_list.program', $programId)
        ->where('sentiment.sentiment', 1)
        ->where('evaluation.school_year', $sy)
        ->where('evaluation.semester', $sem)
        ->groupBy('sentiment.word')
        ->groupBy('sentiment.sentiment')
        ->get();

        $negatives = DB::table('comments')
        ->select('sentiment.word', 'sentiment.sentiment')
        ->join('class_list', 'comments.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
        ->join('sentiment', 'comments.comment_id', '=', 'sentiment.comment_id')
        ->where('class_list.faculty', $facultyId)
        ->where('class_list.subject', $subjectId)
        ->where('class_list.program', $programId)
        ->where('sentiment.sentiment', 2)
        ->where('evaluation.school_year', $sy)
        ->where('evaluation.semester', $sem)
        ->groupBy('sentiment.word')
        ->groupBy('sentiment.sentiment')
        ->get();

        $neutrals = DB::table('comments')
        ->select('sentiment.word', 'sentiment.sentiment')
        ->join('class_list', 'comments.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
        ->join('sentiment', 'comments.comment_id', '=', 'sentiment.comment_id')
        ->where('class_list.faculty', $facultyId)
        ->where('class_list.subject', $subjectId)
        ->where('class_list.program', $programId)
        ->where('sentiment.sentiment', 0)
        ->where('evaluation.school_year', $sy)
        ->where('evaluation.semester', $sem)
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
            ->where('class_list.faculty', $facultyId)
            ->where('class_list.subject', $subjectId)
            ->where('class_list.program', $programId)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->get();

            $concludeSentiment = $totalSentiment->first()->positive - $totalSentiment->first()->negative;

    return view('department_dash.report.result_sub', ['concludeSentiment' => $concludeSentiment], compact('facultyId', 'subjectId', 'programId', 'program', 'reports', 'facultyName', 'subjectName', 'mean', 'criteriaMean', 'overallMean', 'details', 'responses', 'positives', 'negatives', 'neutrals', 'criteriaLabels', 'sectionMeans', 'sectionLabels', 'countStudent', 'totalSentiment', 'concludeSentiment', 'lowestCriteria', 'lowestMean', 'recommendations', 'suggestions', 'overallMeanCriteria'));
}


    public function enroll_index()
    {
        $user = Auth::user();

        $programHead = $user->program_head;

        $dept= $programHead->department;

        $adds = ClassList::select('program')->where('program', $dept)->groupBy('program')->get();

        return view('department_dash.enrollment.index', compact('adds', 'user'));

    }

    public function enroll_students(Request $request)
    {
        $user = Auth::user();
        $programHead = $user->program_head;
        $dept = $programHead->department;

        $yearLevels = DB::table('class_list')->distinct()->pluck('year_level');

        $yearLevel = $request->input('year_level');

        $stud_list = ClassList::select('class_list.id_no', 'class_list.stud_lastname', 'class_list.stud_firstname', 'class_list.stud_middlename', 'class_list.year_level', DB::raw('MAX(class_list.class_code) AS class_code'))
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('class_list.program', $dept);

        if ($yearLevel) {
            $stud_list->where('year_level', $yearLevel);
        }


        $stud_list->groupBy('class_list.id_no', 'class_list.stud_lastname', 'class_list.stud_firstname', 'class_list.stud_middlename', 'class_list.year_level')
            ->orderBy('class_list.stud_lastname') // Sort by last name
            ->orderBy('class_list.stud_firstname'); // Then by first name if last names are the same

        $stud_list = $stud_list->get();

        return view('department_dash.enrollment.enroll_students', compact('stud_list', 'yearLevels', 'user'));
    }

    public function enroll_record($id)
    {
         // Fetch the enrollment record for the specific student
        $info = ClassList::where('id_no', $id)->first();

        $sub_grades = GradeList::select(
            'class_list.id_no',
            'class_list.stud_lastname',
            'class_list.stud_firstname',
            'class_list.stud_middlename',
            'class_list.faculty',
            'class_list.subject_code',
            'class_list.subject',
            'class_list.program',
            'class_list.year_level',
            'evaluation.school_year',
            'evaluation.semester',
            'grade_list.midterm',
            'grade_list.final',
            DB::raw('(grade_list.midterm + grade_list.final) / 2 as average_grade'),
        )
        ->join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('class_list.id_no', $id)
        ->where('grade_list.deploy', 1)
        ->groupBy(
            'class_list.id_no',
            'class_list.stud_lastname',
            'class_list.stud_firstname',
            'class_list.stud_middlename',
            'class_list.faculty',
            'class_list.subject_code',
            'class_list.subject',
            'class_list.program',
            'class_list.year_level',
            'evaluation.school_year',
            'evaluation.semester',
            'grade_list.midterm',
            'grade_list.final',
        )
        ->orderBy('class_list.year_level')
        ->orderBy('evaluation.semester')
        ->get();

        foreach ($sub_grades as $subject) {
            $averageGrade = $subject->average_grade;

            $subject->averageColor = ($subject->averageGrade > 3.1 || $subject->averageGrade == 0.0) ? 'text-danger' : '';


            if (!empty($subject->midterm) && !empty($subject->final)) {
                if ($averageGrade == 0.0) {
                    $subject->passOrFail = 'Dropped';
                } elseif ($subject->final == 0.0) {
                    $subject->passOrFail = 'Dropped';
                } elseif ($averageGrade < 3.1) {
                    $subject->passOrFail = 'Passed';
                } else {
                    $subject->passOrFail = 'Failed';
                }
            } else {
                // If either midterm or final grade is missing, set passOrFail to a default value or leave it empty
                $subject->passOrFail = '';
            }

            if($subject->average_grade > 3.0) {
                $subject->average_grade = '5';
            } elseif ($subject->final == 0.0) {
                $subject->average_grade = '0.0';
            }

        }

        // Group subjects by year level and semester
        $groupedSubjects = [];
        foreach ($sub_grades as $subject) {
            $groupedSubjects[$subject->year_level][$subject->semester][] = $subject;
        }


        // Pass both the student's details and enrollment record to the view
        return view('department_dash.enrollment.enroll_record', compact('info','groupedSubjects'));
    }

    //DIRI KAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA
    public function subject_list()
    {
        $user = Auth::user();
        $programHead = $user->program_head;
        $dept = $programHead->department;

        $sub = DB::table('class_list as cl')
            ->select('pr.subject_code', 'pr.subject', 'pr.units', 'pr.pre_requisite', DB::raw('MAX(pr.requisite_id) AS requisite_id'))
            ->join('prerequisite as pr', 'cl.program', '=', 'pr.program')
            ->where('cl.program', $dept)
            ->where('pr.program', $dept)
            ->groupBy('pr.subject_code', 'pr.subject', 'pr.units', 'pr.pre_requisite')
            ->get();

        return view('department_dash.enrollment.subject', compact('sub', 'user'));
    }


    public function updateSubject(Request $request, $subject)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'subject_code' => 'required',
            'subject' => 'required',
            'units' => 'required',
            'pre_requisite' => 'nullable',
        ]);

        $subject = Prerequisite::find($subject);

        // Update the subject data
        $subject->subject_code = $validatedData['subject_code'];
        $subject->subject = $validatedData['subject'];
        $subject->units = $validatedData['units'];
        $subject->pre_requisite = $validatedData['pre_requisite'];
        $subject->save();

        return redirect()->back()->with('success', 'Subject updated successfully');
    }

    public function storePreRequisite(Request $request)
    {
        $user = Auth::user();
        $programHead = $user->program_head;
        $dept = $programHead->department;

        $validatedData = $request->validate([
            'subject_code' => 'required|unique:prerequisite',
            'subject' => 'required',
            'units' => 'integer',
            'pre_requisite' => 'required',
        ]);

        // Assign the 'program' field from the department
        $validatedData['program'] = $dept;

        // Check if the record already exists
        $existingRecord = Prerequisite::where('subject_code', $validatedData['subject_code'])->first();

        if ($existingRecord) {
            return redirect()->back()->with('error', 'Pre-requisite with the same subject code already exists');
        }

        // Create a new PreRequisite record
        Prerequisite::create($validatedData);

        return redirect()->back()->with('success', 'Pre-requisite added successfully');
    }


    public function school_index()
    {
        $schoolyr = PhSchoolYr::all();
        return view('department_dash.enrollment.school_yr', compact('schoolyr'));
    }

    public function sy_store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'school_year' => 'required|string|max:15',
            'semester' => 'required|in:First,Second,Summer',
        ]);

        // Check if an evaluation with the same school_year and semester already exists
        $ph_evaluation = PhSchoolYr::where('school_year', $validatedData['school_year'])
            ->where('semester', $validatedData['semester'])
            ->first();

        if ($ph_evaluation) {
            return redirect('/evaluation')->with('error', 'School Year for the selected school year and semester already exists.');
        }

        // If no existing evaluation, create and save the new evaluation
        $ph = new PhSchoolYr();
        $ph->school_year = $validatedData['school_year'];
        $ph->semester = $validatedData['semester'];
        $ph->save();

        return redirect('/school_year')->with('success', 'School Year added successfully!');
    }

    public function sy_update(Request $request, $evalId)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'school_year' => 'required|string|max:15',
            'semester' => 'required|in:First,Second,Summer',
        ]);

        // Find the evaluation by ID
        $ph = PhSchoolYr::find($evalId);

        if (!$ph) {
            return redirect()->back()->with('error', 'School Year not found!');
        }

        // Update the evaluation attributes
        $ph->school_year = $validatedData['school_year'];
        $ph->semester = $validatedData['semester'];
        $ph->save();

        return response()->json(['message' => 'School Year updated successfully!']);
    }

    public function sy_archive(Request $request, $evalId)
    {

        $ph = PhSchoolYr::find($evalId);

        if (!$ph) {
            return redirect()->back()->with('error', 'School Year not found!');
        }

        $ph->delete();

        return redirect()->back()->with('success', 'School Year archived successfully!');
    }


    public function ph_classlist(Request $request)
    {
        set_time_limit(36000);

        $file = $request->file('file');

        // Check if a file was uploaded
        if ($file) {
            $extension = $file->getClientOriginalExtension();

            // Check if the uploaded file has an allowed extension
            if ($extension == 'xlsx' || $extension == 'xls') {
                $filename = $file->getClientOriginalName();
                $evalId = $request->input('ph_evalid');

                $duplicateRows = [];

                $spreadsheet = IOFactory::load($file);
                $worksheet = $spreadsheet->getActiveSheet();
                $data = $worksheet->toArray();

                foreach ($data as $row) {
                    // skip
                    if ($row[0] == 'Program') {
                        continue;
                    }

                    // Check if the data already exists in the database
                    $existingRecord = PhClassList::where([
                        'ph_evalid' => $evalId,
                        'program' => $row[0],
                        'major' => $row[1],
                        'year_level' => $row[2],
                        'section' => $row[3],
                        'faculty_id' => $row[4],
                        'faculty' => $row[5],
                        'subject_code' => $row[6],
                        'subject' => $row[7],
                        'id_no' => $row[8],
                        'stud_lastname' => $row[9],
                        'stud_firstname' => $row[10],
                        'stud_middlename' => $row[11],
                        'gender' => $row[12],
                        'contact_no' => $row[13],
                        'email_add' => $row[14],
                    ])->first();

                    if (!$existingRecord) {

                            $classList = PhClassList::create([
                                'ph_evalid' => $evalId,
                                'program' => $row[0],
                                'major' => $row[1],
                                'year_level' => $row[2],
                                'section' => $row[3],
                                'faculty_id' => $row[4],
                                'faculty' => $row[5],
                                'subject_code' => $row[6],
                                'subject' => $row[7],
                                'id_no' => $row[8],
                                'stud_lastname' => $row[9],
                                'stud_firstname' => $row[10],
                                'stud_middlename' => $row[11],
                                'gender' => $row[12],
                                'contact_no' => $row[13],
                                'email_add' => $row[14],
                            ]);

                        // GradeList::create([
                        //     'cl_id' => $classList->cl_id,
                        // ]);

                        $existingPrerequisite = Prerequisite::where('subject_code', $classList->subject_code)->where('subject', $classList->subject)->first();

                        if ($existingPrerequisite) {
                            $existingPrerequisite->update([
                                'subject_code', $classList->subject_code,
                                'subject' => $classList->subject,
                                'program' => $classList->program,
                                // Update other fields as needed
                            ]);
                        } else {
                            // Create a new prerequisite record
                            Prerequisite::create([
                                'subject_code' => $classList->subject_code,
                                'subject' => $classList->subject,
                                'program' => $classList->program,
                            ]);
                        }

                    } else {
                        $duplicateRows[] = $row;
                    }
                }

                if (!empty($duplicateRows)) {
                    return redirect()->back()
                        ->with('error', 'Data duplication, but some were stored, which were not duplicates.')
                        ->with('duplicateRows', $duplicateRows);
                }

                return redirect()->back()->with('success', 'Excel file uploaded and processed successfully.');
            } else {
                return redirect()->back()->with('error', 'Please upload a valid Excel file.');
            }
        } else {
            return redirect()->back()->with('error', 'No file uploaded.');
        }
    }


    public function curriculum_index()
    {
        $user = Auth::user();
        $curriculum = Curriculum::all();
        return view('department_dash.enrollment.curriculum', compact('curriculum', 'user'));
    }

    public function curriculum_store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:15',
        ]);

        // Check if an evaluation with the same school_year and semester already exists
        $name = Curriculum::where('name', $validatedData['name'])->first();

        if ($name) {
            return redirect('/curriculum')->with('error', 'Already Exists!');
        }

        // If no existing evaluation, create and save the new evaluation
        $name_sy = new Curriculum();
        $name_sy->name = $validatedData['name'];
        $name_sy->save();

        return redirect('/curriculum')->with('success', 'New Curriculum created successfully!');
    }

    public function curriculum_sub($name)
    {
        $user = Auth::user();
        $programHead = $user->program_head;
        $dept = $programHead->department;

        $curriculum = Curriculum::where('name', $name)->first();
        $curriculumId = $curriculum->curriculum_id;

        $subjects = Prerequisite::where('program', $dept)->get();

        $curriculumSubjects = CurriSubject::join('prerequisite', 'curriculum_subject.requisite_id', '=', 'prerequisite.requisite_id')
        ->where('prerequisite.program', $dept)
        ->get();

        return view('department_dash.enrollment.curri_sub', compact('name', 'subjects', 'curriculumId',  'curriculumSubjects'));
    }


    public function assign_subject(Request $request)
    {
        $request->validate([
            'curriculum_id' => 'required|exists:curriculum,curriculum_id',
            'semester' => 'required',
            'yearlevel' => 'required',
            'subjects' => 'required|array',
            'subjects.*' => 'exists:prerequisite,requisite_id', // Validation for each subject
        ]);

        // Retrieve form data
        $curriculumId = $request->input('curriculum_id');
        $semester = $request->input('semester');
        $yearLevel = $request->input('yearlevel');
        $subjects = $request->input('subjects');

        // Check if an evaluation with the same school_year and semester already exists
        foreach ($subjects as $subjectId) {
            $existing = CurriSubject::where('semester', $semester)
                ->where('yearlevel', $yearLevel)
                ->where('requisite_id', $subjectId)
                ->first();

            if ($existing) {
                return redirect('/curriculum')->with('error', 'Subject already assigned for this semester and year level!');
            }
        }

        // Save data to the database
        foreach ($subjects as $subjectId) {
            CurriSubject::create([
                'curriculum_id' => $curriculumId,
                'semester' => $semester,
                'yearlevel' => $yearLevel,
                'requisite_id' => $subjectId,
            ]);
        }

        return redirect()->back()->with('success', 'Subjects assigned successfully');
    }


    public function studentlist(Request $request)
{
    session(['selected_school_year' => $request->schoolYear]);
    session(['selected_semester' => $request->semester]);

    $user = Auth::user();
    $programHead = $user->program_head;
    $dept = $programHead->department;

    // Get the selected school year and semester from the request
    $schoolYear = $request->input('schoolYear');
    $semester = $request->input('semester');

    // Fetch evaluations based on the selected school year and semester
    $evaluation = Evaluation::all();

    // Retrieve distinct year levels and sections
    $yearLevels = DB::table('class_list')->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')->where('evaluation.school_year', $schoolYear)
                                         ->where('evaluation.semester', $semester)
                                         ->distinct()
                                         ->pluck('class_list.year_level');
    $sections = DB::table('class_list')->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')->where('evaluation.school_year', $schoolYear)
                                        ->where('evaluation.semester', $semester)
                                        ->distinct()
                                        ->pluck('class_list.section');

    $yearLevel = $request->input('year_level');
    $section = $request->input('section');

    // Retrieve student list based on selected school year, semester, year level, and section
    $stud_list = ClassList::select('class_list.id_no', 'class_list.stud_lastname', 'class_list.stud_firstname', 'class_list.stud_middlename', 'class_list.year_level', DB::raw('MAX(class_list.class_code) AS class_code'))
                          ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
                          ->where('class_list.program', $dept)
                          ->where('evaluation.school_year', $schoolYear)
                          ->where('evaluation.semester', $semester);

    if ($yearLevel) {
        $stud_list->where('year_level', $yearLevel);
    }

    if ($section) {
        $stud_list->where('section', $section);
    }

    $stud_list->groupBy('class_list.id_no', 'class_list.stud_lastname', 'class_list.stud_firstname', 'class_list.stud_middlename', 'class_list.year_level')
              ->orderBy('class_list.stud_lastname');

    $stud_list = $stud_list->get();

    return view('department_dash.enrollment.student', compact('stud_list', 'yearLevels', 'sections', 'evaluation', 'user'));
}



    public function request()
    {
        $user = Auth::user();

        $programHead = $user->program_head;
        $dept = $programHead->department;

        $list = RequestGrade::select(DB::raw('MAX(request_grade.req_id) AS req_id'), 'class_list.faculty', 'class_list.section', 'class_list.class_code', 'class_list.subject_code', 'class_list.subject', 'request_grade.approve', 'request_grade.created_at')
        ->join('grade_list', 'request_grade.req_id', '=', 'grade_list.req_id')
        ->join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('class_list.program', $dept)
        ->where('request_grade.status', 1)
        ->groupBy('class_list.faculty', 'class_list.section', 'class_list.class_code', 'class_list.subject_code', 'class_list.subject', 'request_grade.approve', 'request_grade.created_at')
        ->get();
        return view('department_dash.faculty.request', compact('list', 'user'));
    }

    public function getRequestDetails($reqId)
    {
        $request = RequestGrade::find($reqId);

        if (!$request) {
            return response()->json(['error' => 'Request not found'], 404);
        }

        $students = GradeList::join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
            ->where('grade_list.req_id', $reqId)
            ->get();

        return response()->json([
            'reason' => $request->reason,
            'students' => $students,
        ]);
    }


    public function updateStatus(Request $request)
    {
        $request->validate([
            'req_id' => 'required|exists:request_grade,req_id',
            'status' => 'required|in:1,2', // 1 for Decline, 2 for Approve
        ]);

        $reqId = $request->input('req_id');
        $status = $request->input('status');

        // Update the status in the request_grade table
        RequestGrade::join('grade_list', 'request_grade.req_id', '=', 'grade_list.req_id')->where('request_grade.req_id', $reqId)->update(['request_grade.approve' => $status,
        'request_grade.change' => 1,
        'grade_list.status' => 0,
        'grade_list.verify' => 0,
        'grade_list.deploy' => 0,]);

        return response()->json(['message' => 'Status updated successfully']);
    }


    public function verifiedGrade(Request $request)
    {
        // Validate the request if needed
        $request->validate([
            'cl_id' => 'required|exists:class_list,cl_id',
            // Add other validation rules as needed
        ]);

        // Continue with the logic if validation passes
        $clId = $request->input('cl_id');

        // Get the evaluation details for the given class
        $info = ClassList::where('cl_id', $clId)->with('evaluation')->first();

        if (!$info) {
            return response()->json(['error' => 'Evaluation details not found for the given class.']);
        }

        // Update the grade_list records with the request ID
        GradeList::join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('evaluation.school_year', $info->evaluation->school_year)
            ->where('evaluation.semester', $info->evaluation->semester)
            ->where('class_list.class_code', $info->class_code)
            ->where('class_list.subject_code', $info->subject_code)
            ->where('class_list.subject', $info->subject)
            ->update(['grade_list.verify' => 1]);

        return response()->json(['message' => 'Grades verified successfully']);
    }


    public function message_verified()
    {
        return view('department_dash.faculty.done');
    }


    public function studGrade($idno)
    {

        $info = ClassList::where('id_no', $idno)->first();

        $schoolYear = session('selected_school_year');
        $semester = session('selected_semester');

        $data = DB::table('grade_list')
        ->select(
            'evaluation.school_year',
            'evaluation.semester',
            'class_list.program',
            'class_list.year_level',
            'class_list.section',
            'class_list.stud_lastname',
            'class_list.stud_firstname',
            'class_list.faculty',
            'class_list.subject_code',
            'class_list.subject',
            'grade_list.midterm',
            'grade_list.final',
            DB::raw('(grade_list.midterm + grade_list.final) / 2 as average_grade'),
            DB::raw('MAX(grade_list.deploy) AS deploy'),
        )
        ->join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('class_list.id_no', $idno)
        ->where('evaluation.school_year', $schoolYear)
        ->where('evaluation.semester', $semester)
        ->where('grade_list.deploy', 1)
        ->groupBy(
            'evaluation.school_year',
            'evaluation.semester',
            'class_list.program',
            'class_list.year_level',
            'class_list.section',
            'class_list.stud_lastname',
            'class_list.stud_firstname',
            'class_list.faculty',
            'class_list.subject_code',
            'class_list.subject',
            'grade_list.midterm',
            'grade_list.final'
        )
        ->get();

        foreach ($data as $subject) {
            $averageGrade = $subject->average_grade;

            $subject->averageColor = ($averageGrade > 3.1 || $averageGrade == 0.0) ? 'text-danger' : '';


            if (!empty($subject->midterm) && !empty($subject->final)) {
                if ($averageGrade == 0.0) {
                    $subject->passOrFail = 'Dropped';
                } elseif ($subject->final == 0.0) {
                    $subject->passOrFail = 'Dropped';
                } elseif ($averageGrade < 3.1) {
                    $subject->passOrFail = 'Passed';
                } else {
                    $subject->passOrFail = 'Failed';
                }
            } else {
                // If either midterm or final grade is missing, set passOrFail to a default value or leave it empty
                $subject->passOrFail = '';
            }

            if($subject->average_grade > 3.0) {
                $subject->average_grade = '5';
            } elseif ($subject->final == 0.0) {
                $subject->average_grade = '0.0';
            }
        }

        //dd($data);

        return view('department_dash.enrollment.studentGrade', compact('info', 'data'));
    }


    public function faclistsub()
    {
        $user = Auth::user();

        $programHead = $user->program_head;

        $dept= $programHead->department;

        $evaluation = Evaluation::select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'evaluation.evaluation_id', '=', 'class_list.evaluation_id')
        ->where('class_list.program', $dept)
        ->groupBy('evaluation.school_year', 'evaluation.semester')
        ->get();

        $listfaculty = [];

        // Fetch selected school year and semester from session
        $schoolYear = session('selected_school_year');
        $semester = session('selected_semester');

        if ($schoolYear && $semester) {
            $listfaculty = ClassList::select(
                'class_list.faculty',
                DB::raw('MAX(class_list.faculty_id) AS faculty_id')
            )
            ->leftJoin('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('class_list.program', $dept)
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semester)
            ->groupBy('class_list.faculty')
            ->orderBy('class_list.faculty', 'ASC')
            ->get();
        }

        return view('department_dash.report.submission',
        ['listfaculty' => $listfaculty,
        'schoolYear' => $schoolYear,
        'semester' => $semester], compact('programHead', 'dept', 'evaluation', 'user'));
    }

    public function subfaclist(Request $request)
    {
        $user = Auth::user();
        session(['selected_school_year' => $request->schoolYear]);
        session(['selected_semester' => $request->semester]);

        $user = Auth::user();
        $programHead = $user->program_head;
        $dept = $programHead->department;


        $schoolYear = $request->input('schoolYear');
        $semesters = $request->input('semester');

        $evaluation = Evaluation::select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'evaluation.evaluation_id', '=', 'class_list.evaluation_id')
        ->where('class_list.program', $dept)
        ->groupBy('evaluation.school_year', 'evaluation.semester')
        ->get();


        $listfaculty = ClassList::select(
            'class_list.faculty',
            DB::raw('MAX(class_list.faculty_id) AS faculty_id')
        )
        ->leftJoin('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('class_list.program', $dept)
        ->where('evaluation.school_year', $schoolYear)
        ->where('evaluation.semester', $semesters)
        ->groupBy('class_list.faculty')
        ->orderBy('class_list.faculty', 'ASC')
        ->get();

        return view('department_dash.report.submission', ['listfaculty' => $listfaculty, 'schoolYear' => $schoolYear, 'semester' => $semesters,], compact('evaluation', 'user'));
    }

    public function submissionDetails($facid)
    {
        $info = ClassList::where('faculty_id', $facid)->first();

        $schoolYear = session('selected_school_year');
        $semester = session('selected_semester');

        $submission = DB::table('grade_list')
        ->select(
            'class_list.class_code',
            'class_list.subject_code',
            'class_list.subject',
            DB::raw('MAX(grade_list.status) AS status'),
            DB::raw('MAX(grade_list.verify) AS verify'),
            DB::raw('MAX(grade_list.deploy) AS deploy'),
        )
        ->join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('class_list.faculty_id', $facid)
        ->where('evaluation.school_year', $schoolYear)
        ->where('evaluation.semester', $semester)
        ->groupBy(
            'class_list.class_code',
            'class_list.subject_code',
            'class_list.subject',
        )
        ->get();

        return view('department_dash.report.submissionDetails', compact('submission', 'info'));
    }

    public function deanlistindex()
    {
        $user = Auth::user();

        $programHead = $user->program_head;

        $dept= $programHead->department;

        $dean = [];
        // Fetch selected school year and semester from session
        $schoolYear = session('selected_school_year');
        $semesters = session('selected_semester');

        $evaluation = Evaluation::select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'evaluation.evaluation_id', '=', 'class_list.evaluation_id')
        ->where('class_list.program', $dept)
        ->groupBy('evaluation.school_year', 'evaluation.semester')
        ->get();

        $dean = DB::table('grade_list')
            ->select(
                'class_list.id_no',
                'class_list.stud_lastname',
                'class_list.stud_firstname',
                'class_list.stud_middlename',
                'grade_list.final',
                'grade_list.midterm',
                DB::raw('COUNT(grade_list.finalGrade) as num_subjects'),
                DB::raw('(grade_list.midterm + grade_list.final) / 2 as average_grade')
            )
            ->join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('class_list.program', $dept)
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semesters)
            ->where('grade_list.deploy', 1)
            ->groupBy(
                'class_list.id_no',
                'class_list.stud_lastname',
                'class_list.stud_firstname',
                'class_list.stud_middlename',
                'grade_list.final',
                'grade_list.midterm',
            )
            ->get();

            foreach ($dean as $student) {
                $numSubjects = $student->num_subjects;
                $totalFinalGrade = 0;

                // Calculate totalFinalGrade by summing up average_grade for each student
                foreach ($dean as $s) {
                    if ($s->id_no == $student->id_no) {
                        $totalFinalGrade += $s->average_grade;
                    }
                }

                // Calculate average finalGrade (avoid division by zero)
                $averageFinalGrade = $numSubjects > 0 ? $totalFinalGrade / $numSubjects : 0;

                // Add the averageFinalGrade to the result object
                $student->average_finalGrade = $averageFinalGrade;
            }

        // Now $dean contains the result with average_finalGrade added for each student
        return view('department_dash.report.deanlist', ['dean' => $dean, 'schoolYear' => $schoolYear, 'semester' => $semesters], compact('user', 'evaluation'));
    }

    public function deanlist(Request $request)
    {
        $user = Auth::user();

        $programHead = $user->program_head;

        $dept= $programHead->department;

        session(['selected_school_year' => $request->schoolYear]);
        session(['selected_semester' => $request->semester]);

        $schoolYear = $request->input('schoolYear');
        $semesters = $request->input('semester');

        $evaluation = Evaluation::select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'evaluation.evaluation_id', '=', 'class_list.evaluation_id')
        ->where('class_list.program', $dept)
        ->groupBy('evaluation.school_year', 'evaluation.semester')
        ->get();

        $dean = DB::table('grade_list')
            ->select(
                'class_list.id_no',
                'class_list.stud_lastname',
                'class_list.stud_firstname',
                'class_list.stud_middlename',
                'grade_list.final',
                'grade_list.midterm',
                DB::raw('COUNT(grade_list.finalGrade) as num_subjects'),
                DB::raw('(grade_list.midterm + grade_list.final) / 2 as average_grade')
            )
            ->join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('class_list.program', $dept)
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semesters)
            ->where('grade_list.deploy', 1)
            ->groupBy(
                'class_list.id_no',
                'class_list.stud_lastname',
                'class_list.stud_firstname',
                'class_list.stud_middlename',
                'grade_list.final',
                'grade_list.midterm',
            )
            ->get();

            foreach ($dean as $student) {
                $numSubjects = $student->num_subjects;
                $totalFinalGrade = 0;

                // Calculate totalFinalGrade by summing up average_grade for each student
                foreach ($dean as $s) {
                    if ($s->id_no == $student->id_no) {
                        $totalFinalGrade += $s->average_grade;
                    }
                }

                // Calculate average finalGrade (avoid division by zero)
                $averageFinalGrade = $numSubjects > 0 ? $totalFinalGrade / $numSubjects : 0;

                // Add the averageFinalGrade to the result object
                $student->average_finalGrade = $averageFinalGrade;
            }

        // Now $dean contains the result with average_finalGrade added for each student

        return view('department_dash.report.deanlist', ['dean' => $dean, 'schoolYear' => $schoolYear, 'semester' => $semesters], compact('user', 'evaluation'));
    }

    public function deanDetails($stud_id)
    {
        $info = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')->where('class_list.id_no', $stud_id)->first();

        $schoolYear = session('selected_school_year');
        $semesters = session('selected_semester');

        $deanDetail = DB::table('grade_list')
            ->select(
                'class_list.subject_code',
                'class_list.subject',
                'class_list.faculty',
                'grade_list.final',
                'grade_list.midterm',
                DB::raw('(grade_list.midterm + grade_list.final) / 2 as average_grade')
            )
            ->join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('class_list.id_no', $stud_id)
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semesters)
            ->where('grade_list.deploy', 1)
            ->groupBy(
                'class_list.subject_code',
                'class_list.subject',
                'class_list.faculty',
                'grade_list.final',
                'grade_list.midterm',
            )
            ->get();


        return view('department_dash.report.deandetails', compact('deanDetail', 'info'));
    }


    public function gradesub()
    {
        $user = Auth::user();

        $programHead = $user->program_head;

        $dept= $programHead->department;

        $evaluation = Evaluation::select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'evaluation.evaluation_id', '=', 'class_list.evaluation_id')
        ->where('class_list.program', $dept)
        ->groupBy('evaluation.school_year', 'evaluation.semester')
        ->get();

        $gradesubmission = [];

        // Fetch selected school year and semester from session
        $schoolYear = session('selected_school_year');
        $semester = session('selected_semester');

        if ($schoolYear && $semester) {
            $gradesubmission = DB::table('grade_list')
            ->select(
                'class_list.class_code',
                'class_list.subject_code',
                'class_list.subject',
                'class_list.faculty',
                'grade_list.updated_at',
                DB::raw('MAX(grade_list.status) AS status'),
                DB::raw('MAX(grade_list.verify) AS verify'),
                DB::raw('MAX(grade_list.deploy) AS deploy'),
            )
            ->join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('class_list.program', $dept)
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semester)
            ->groupBy(
                'class_list.class_code',
                'class_list.subject_code',
                'class_list.subject',
                'class_list.faculty',
                'grade_list.updated_at',
            )
            ->orderBy('class_list.faculty')
            ->get();
        }

        return view('department_dash.report.grade',
        ['gradesubmission' => $gradesubmission,
        'schoolYear' => $schoolYear,
        'semester' => $semester], compact('programHead', 'dept', 'evaluation', 'user'));
    }

    public function gradesubmissions(Request $request)
    {
        $user = Auth::user();
        session(['selected_school_year' => $request->schoolYear]);
        session(['selected_semester' => $request->semester]);

        $user = Auth::user();
        $programHead = $user->program_head;
        $dept = $programHead->department;


        $schoolYear = $request->input('schoolYear');
        $semesters = $request->input('semester');

        $evaluation = Evaluation::select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'evaluation.evaluation_id', '=', 'class_list.evaluation_id')
        ->where('class_list.program', $dept)
        ->groupBy('evaluation.school_year', 'evaluation.semester')
        ->get();


        $gradesubmission = DB::table('grade_list')
            ->select(
                'class_list.class_code',
                'class_list.subject_code',
                'class_list.subject',
                'class_list.faculty',
                'grade_list.updated_at',
                DB::raw('MAX(grade_list.status) AS status'),
                DB::raw('MAX(grade_list.verify) AS verify'),
                DB::raw('MAX(grade_list.deploy) AS deploy'),
            )
            ->join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('class_list.program', $dept)
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semesters)
            ->groupBy(
                'class_list.class_code',
                'class_list.subject_code',
                'class_list.subject',
                'class_list.faculty',
                'grade_list.updated_at',
            )
            ->orderBy('class_list.faculty')
            ->get();

        return view('department_dash.report.grade', ['gradesubmission' => $gradesubmission, 'schoolYear' => $schoolYear, 'semester' => $semesters,], compact('evaluation', 'user'));
    }


    //new

public function record_students(Request $request)
{
    $user = Auth::user();
    $dept = $user->program_head->department;
    $filterYear = $request->input('year_level');
    $search = $request->input('search');

    $query = ClassList::select(
            'class_list.id_no',
            'class_list.stud_lastname',
            'class_list.stud_firstname',
            'class_list.stud_middlename',
            DB::raw('MAX(class_list.year_level) AS year_level')
        )
        ->where('class_list.program', $dept);

    if ($filterYear) {
        $query->where('class_list.year_level', $filterYear);
    }

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('class_list.id_no', 'LIKE', "%$search%")
              ->orWhere('class_list.stud_lastname', 'LIKE', "%$search%")
              ->orWhere('class_list.stud_firstname', 'LIKE', "%$search%");
        });
    }

    $stud_list = $query->groupBy('class_list.id_no', 'class_list.stud_lastname', 'class_list.stud_firstname', 'class_list.stud_middlename')
        ->orderBy('class_list.stud_lastname')
        ->get();

    if ($request->has('ajax')) {
        return response()->json($stud_list->values());
    }

    $yearLevels = DB::table('class_list')->distinct()->pluck('year_level');
    return view('department_dash.enrollment.students_record', compact('stud_list', 'yearLevels', 'user', 'search', 'filterYear'));
}

public function ph_student_record($id)
    {
         $info = ClassList::where('id_no', $id)->first();

        $sub_grades = GradeList::select(
            'class_list.id_no',
            'class_list.stud_lastname',
            'class_list.stud_firstname',
            'class_list.stud_middlename',
            'class_list.faculty',
            'class_list.subject_code',
            'class_list.subject',
            'class_list.program',
            'class_list.year_level',
            'class_list.curriculum',
            'evaluation.school_year',
            'evaluation.semester',
            'grade_list.midterm',
            'grade_list.final',
            DB::raw('(grade_list.midterm + grade_list.final) / 2 as average_grade'),
        )
        ->join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('class_list.id_no', $id)
        ->where('grade_list.deploy', 1)
        ->groupBy(
            'class_list.id_no',
            'class_list.stud_lastname',
            'class_list.stud_firstname',
            'class_list.stud_middlename',
            'class_list.faculty',
            'class_list.subject_code',
            'class_list.subject',
            'class_list.program',
            'class_list.year_level',
            'class_list.curriculum',
            'evaluation.school_year',
            'evaluation.semester',
            'grade_list.midterm',
            'grade_list.final',
        )
        ->orderBy('class_list.year_level')
        ->orderBy('evaluation.semester')
        ->get();


        foreach ($sub_grades as $subject) {
            $averageGrade = $subject->average_grade;

            $subject->averageColor = ($subject->averageGrade > 3.1 || $subject->averageGrade == 0.0) ? 'text-danger' : '';


            if (!empty($subject->midterm) && !empty($subject->final)) {
                if ($averageGrade == 0.0) {
                    $subject->passOrFail = 'Dropped';
                } elseif ($subject->final == 0.0) {
                    $subject->passOrFail = 'Dropped';
                } elseif ($averageGrade < 3.1) {
                    $subject->passOrFail = 'Passed';
                } else {
                    $subject->passOrFail = 'Failed';
                }
            } else {
                $subject->passOrFail = '';
            }

            if($subject->average_grade > 3.0) {
                $subject->average_grade = '5';
            } elseif ($subject->final == 0.0) {
                $subject->average_grade = '0.0';
            }

        }

        $groupedSubjects = [];
        foreach ($sub_grades as $subject) {
            $groupedSubjects[$subject->year_level][$subject->semester][] = $subject;
        }


        // Pass both the student's details and enrollment record to the view
        return view('department_dash.enrollment.ph_student_record', compact('info','groupedSubjects'));
    }

public function exportAllDepartmentGrades(Request $request)
{
    try {
        $user = Auth::user();

        // 1. Get Department Safely
        $dept = $user->program_head->department ?? null;
        if (!$dept) {
            return response()->json(['error' => 'Department not found'], 400);
        }

        $filterYear = $request->input('year_level');

        // 2. Fetch all student IDs in the department
        $query = ClassList::where('program', $dept);
        if (!empty($filterYear)) {
            $query->where('year_level', $filterYear);
        }
        $studentIds = $query->distinct()->pluck('id_no');

        if ($studentIds->isEmpty()) {
            return response()->json([], 200);
        }

        // 3. Fetch Grades with the math for average_grade
        $allGrades = GradeList::select(
                'class_list.id_no',
                'class_list.stud_lastname',
                'class_list.stud_firstname',
                'class_list.faculty',
                'class_list.subject_code',
                'class_list.subject',
                'class_list.year_level',
                'class_list.curriculum',
                'evaluation.semester',
                'grade_list.midterm',
                'grade_list.final',
                DB::raw('(COALESCE(grade_list.midterm, 0) + COALESCE(grade_list.final, 0)) / 2 as average_calc')
            )
            ->join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->whereIn('class_list.id_no', $studentIds)
            ->where('grade_list.deploy', 1)
            ->orderBy('class_list.stud_lastname')
            ->get();

        // 4. Transform data to include your Pass/Fail logic
        $data = $allGrades->map(function($item) {
            $avg = $item->average_calc;

            // Logic for Pass/Fail/Dropped
            if ($avg == 0.0 || $item->final == 0.0) {
                $item->status = 'Dropped';
                $item->display_grade = '0.0';
            } elseif ($avg < 3.1) {
                $item->status = 'Passed';
                $item->display_grade = number_format($avg, 1);
            } else {
                $item->status = 'Failed';
                $item->display_grade = '5.0';
            }
            return $item;
        });

        return response()->json($data->groupBy('id_no'));

    } catch (\Exception $e) {
        // This sends the actual error message to your browser console
        return response()->json(['message' => $e->getMessage()], 500);
    }
}
}

