<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\ClassList;
use App\Models\User;
use App\Models\Filename;
use App\Models\GradeList;
use App\Models\Prerequisite;
use App\Models\Curriculum;
use App\Models\CurriSubject;
use App\Models\Registrar;
use App\Models\RequestGrade;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Mail\UserCredentialsMail;
use App\Mail\FacultyCredentialMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Session;


class RegistrarController extends Controller
{
    public function reg_index()
    {
        $user = Auth::user();
        $sy = Evaluation::all();

        return view('registrar_dash.uploading.sy', compact('sy', 'user'));
    }

    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'school_year' => 'required|string|max:15',
            'semester' => 'required|in:First,Second,Summer',
        ]);

        // Check if an evaluation with the same school_year and semester already exists
        $existingEvaluation = Evaluation::where('school_year', $validatedData['school_year'])
            ->where('semester', $validatedData['semester'])
            ->first();

        if ($existingEvaluation) {
            return redirect('/registrar-sy')->with('error', 'Selected school year and semester already exists.');
        }

        // If no existing evaluation, create and save the new evaluation
        $evaluation = new Evaluation();
        $evaluation->school_year = $validatedData['school_year'];
        $evaluation->semester = $validatedData['semester'];
        $evaluation->save();

        return redirect('/registrar-sy')->with('success', 'School Year added successfully!');
    }

    public function update(Request $request, $schoolyearId)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'school_year' => 'required|string|max:15',
            'semester' => 'required|in:First,Second,Summer',
            'r_status' => 'required|in:0,1',
        ]);

        // Find the evaluation by ID
        $evaluation = Evaluation::find($schoolyearId);

        if (!$evaluation) {
            return redirect()->back()->with('error', 'Evaluation not found!');
        }

        // Check if the request is to set the status to active
        if ($validatedData['r_status'] == 1) {
            if ($evaluation->r_pub == 0) {

                return response()->json(['error' => 'Status cannot be activate because the evaluation need to be deployed.'], 422);
            }
            // Find other evaluations with active status
            $otherActiveEvaluations = Evaluation::where('r_status', 1)->where('evaluation_id', '!=', $schoolyearId)->first();

            // If there is other active evaluation, update it to inactive
            if ($otherActiveEvaluations) {
                $otherActiveEvaluations->r_status = 0;
                $otherActiveEvaluations->save();
            }
        }


        // Update the evaluation attributes
        $evaluation->school_year = $validatedData['school_year'];
        $evaluation->semester = $validatedData['semester'];
        $evaluation->r_status = $validatedData['r_status'];
        $evaluation->save();

        return response()->json(['message' => 'Evaluation updated successfully!']);
    }

    public function archive(Request $request, $evaluationId)
    {

        $evaluation = Evaluation::find($evaluationId);

        if (!$evaluation) {
            return redirect()->back()->with('error', 'Evaluation not found!');
        }

        $evaluation->delete();

        return redirect()->back()->with('success', 'Evaluation archived successfully!');
    }


    public function getFilename($evaluationId)
    {
        $evaluation = Evaluation::findOrFail($evaluationId);
        $filenames = $evaluation->filename()->pluck('filename')->toArray();

        if (!empty($filenames)) {
            return response()->json(['filenames' => $filenames]);
        } else {
            return response()->json(['filenames' => []]);
        }
    }


    public function updateStatus($evaluationId)
    {
        DB::beginTransaction();

        try {
            // Find the evaluation with the given ID
            $evaluation = Evaluation::findOrFail($evaluationId);

            // Check if there is a filename associated with the evaluation
            if (!is_null($evaluation->filename)) {
                // Deactivate all evaluations except the selected one
                Evaluation::where('evaluation_id', '<>', $evaluation->evaluation_id)->update(['r_status' => 0]);

                // Activate the selected evaluation
                $evaluation->update(['r_pub' => 1, 'r_status' => 1]);

                DB::commit();

                return response()->json(['message' => 'School Year published successfully']);
            } else {
                DB::rollback();
                return response()->json(['error' => 'Please upload first before deploying this school year.']);
            }
        } catch (\Exception $e) {
            // An error occurred, rollback the transaction
            DB::rollback();

            return response()->json(['error' => 'Failed to update status']);
        }
    }


    public function classList(Request $request)
{
    set_time_limit(36000);

    $files = $request->file('files');

    // Check if files were uploaded
    if ($files) {
        // Iterate through each file
        foreach ($files as $file) {
            // Your existing logic to process each file goes here
            $extension = $file->getClientOriginalExtension();

            // Check if the uploaded file has an allowed extension
            if ($extension == 'xlsx' || $extension == 'xls') {
                $filename = $file->getClientOriginalName();
                $evaluationId = $request->input('evaluation_id');

                $original = Filename::create(['evaluation_id' => $evaluationId, 'filename' => $filename]);
                $duplicateRows = [];

                $spreadsheet = IOFactory::load($file);
                $worksheet = $spreadsheet->getActiveSheet();
                $data = $worksheet->toArray();

                foreach ($data as $row) {
                    // skip
                    if ($row[0] == 'Curriculum') {
                        continue;
                    }

                     // Trim email addresses
                    $emailFaculty = trim($row[10]);
                    $emailAddress = trim($row[17]);

                    // Handle "NONE" as no email provided
                    if ($emailFaculty === 'NONE') {
                        $emailFaculty = null;
                    }
                    if ($emailAddress === 'NONE') {
                        $emailAddress = null;
                    }

                    // Validate email addresses if provided
                    if ($emailFaculty !== null && !filter_var($emailFaculty, FILTER_VALIDATE_EMAIL)) {
                        continue;
                    }
                    if ($emailAddress !== null && !filter_var($emailAddress, FILTER_VALIDATE_EMAIL)) {
                        continue;
                    }

                    // Check if the data already exists in the database
                    $existingRecord = ClassList::where([
                        'evaluation_id' => $evaluationId,
                        'class_code' => $row[5],
                        'subject_code' => $row[6],
                        'id_no' => $row[11],
                    ])->first();

                    if (!$existingRecord) {
                        $classList = ClassList::create([
                            'evaluation_id' => $evaluationId,
                            'curriculum' => $row[0],
                            'program' => $row[1],
                            'major' => $row[2],
                            'year_level' => $row[3],
                            'section' => $row[4],
                            'class_code' => $row[5],
                            'subject_code' => $row[6],
                            'subject' => $row[7],
                            'faculty_id' => $row[8],
                            'faculty' => $row[9],
                            'faculty_email' => $emailFaculty,
                            'id_no' => $row[11],
                            'stud_lastname' => $row[12],
                            'stud_firstname' => $row[13],
                            'stud_middlename' => $row[14],
                            'gender' => $row[15],
                            'contact_no' => $row[16],
                            'email_add' => $emailAddress,
                        ]);

                        $randomPassword = Str::random(8);

                        // Check if the student user already exists
                        $studentUser = User::where('id_number', $row[11])->first();

                        if (!$studentUser && $emailAddress !== null) {
                            // Create a user
                            $user = User::create([
                                'id_number' => $row[11],
                                'password' =>  bcrypt($randomPassword),
                                'user_type' => 'Student',
                            ]);

                            // Send email to the user
                            Mail::to($emailAddress)->send(new UserCredentialsMail($user->id_number, $randomPassword));
                        }

                        // Check if the faculty user already exists
                        $facultyUser = User::where('id_number', $row[8])->first();

                        if (!$facultyUser && $emailFaculty !== null) {
                            // Create a user
                            $user = User::create([
                                'id_number' => $row[8],
                                'password' =>  bcrypt($randomPassword),
                                'user_type' => 'Faculty',
                            ]);

                            // Send email to the user
                            Mail::to($emailFaculty)->send(new FacultyCredentialMail($user->id_number, $randomPassword));
                        }


                        GradeList::create([
                            'cl_id' => $classList->cl_id,
                        ]);

                        try {
                            // Always create a new prerequisite record
                            Prerequisite::create([
                                'subject_code' => $classList->subject_code,
                                'subject' => $classList->subject,
                                'program' => $classList->program,
                            ]);
                        } catch (\Illuminate\Database\QueryException $e) {
                            // If a duplicate entry error is encountered, do nothing and continue
                            if ($e->errorInfo[1] != 1062) {
                                throw $e; // rethrow the exception if it's not related to duplicate entry
                            }
                        }

                        $existingCurriculum = Curriculum::where('name', $classList->curriculum)->first();

                        if ($existingCurriculum) {
                            $existingCurriculum->update([
                                'name', $classList->curriculum,
                                // Update other fields as needed
                            ]);
                        } else {
                            // Create a new prerequisite record
                            Curriculum::create([
                                'name' => $classList->curriculum,
                            ]);
                        }
                    } else {
                        $duplicateRows[] = $row;
                    }
                }
            } else {
                return redirect()->back()->with('error', 'Please upload valid Excel files.');
            }
        }

        if (!empty($duplicateRows)) {
            return redirect()->back()
                ->with('error', 'Data duplication, but some were stored, which were not duplicates.')
                ->with('duplicateRows', $duplicateRows);
        }

        return redirect()->back()->with('success', 'Excel files uploaded and processed successfully.');
    } else {
        return redirect()->back()->with('error', 'No files uploaded.');
    }
}


    public function index()
    {
        $user = Auth::user();
        $schoolyr = Evaluation::all();
        $list = [];

        $evaluation = Evaluation::all();

        $schoolYear = session('selected_school_year');
        $semester = session('selected_semester');

        if ($schoolYear && $semester) {
            $list =ClassList::select('class_list.faculty_id', 'class_list.faculty',
                DB::raw('COUNT(DISTINCT CASE WHEN grade_list.verify = 1 AND grade_list.deploy = 0 THEN class_list.class_code ELSE NULL END) AS status_count'))
                ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
                ->leftJoin('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
                ->where('evaluation.school_year', $schoolYear)
                ->where('evaluation.semester', $semester)
                ->groupBy('class_list.faculty_id', 'class_list.faculty')
                ->get();
        }

        return view('registrar_dash.grades.index', ['list' => $list,
        'schoolYear' => $schoolYear,
        'semester' => $semester], compact('schoolyr', 'evaluation', 'user'));
    }

    public function facultyList(Request $request)
    {

        $user = Auth::user();
        session(['selected_school_year' => $request->schoolYear]);
        session(['selected_semester' => $request->semester]);

        $schoolyr = Evaluation::select('school_year', 'semester')->groupBy('school_year', 'semester')->get();
        $schoolYear = $request->input('schoolYear');
        $semester = $request->input('semester');


        $evaluation = Evaluation::all();
        // Fetch faculty list based on school year and semester
        $list =ClassList::select('class_list.faculty_id', 'class_list.faculty',
            DB::raw('COUNT(DISTINCT CASE WHEN grade_list.verify = 1 AND grade_list.deploy = 0 THEN class_list.class_code ELSE NULL END) AS status_count'))
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->leftJoin('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semester)
            ->groupBy('class_list.faculty_id', 'class_list.faculty')
            ->get();

        // Pass data to the view
        return view('registrar_dash.grades.index', [
            'list' => $list,
            'schoolYear' => $schoolYear,
            'semester' => $semester,
        ], compact('schoolyr', 'evaluation', 'user'));
    }

    // public function facultyList($schoolYr, $sems)
    // {
    //     $evaluation = Evaluation::where('school_year', $schoolYr)->where('semester', $sems)->get();

    //     $list = ClassList::select('class_list.faculty_id', 'class_list.faculty', 'class_list.program')
    //     ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
    //     ->where('evaluation.school_year', $schoolYr)
    //     ->where('evaluation.semester', $sems)
    //     ->groupBy('class_list.faculty_id', 'class_list.faculty', 'class_list.program')
    //     ->get();
    //     return view('registrar_dash.grades.fac_list', compact('list', 'evaluation', 'schoolYr', 'sems'));
    // }


    public function fac_subject_list($faculty, $schoolYr, $sems)
    {

        Session::put('selected_faculty', $faculty);
        Session::put('selected_sy', $schoolYr);
        Session::put('selected_sem', $sems);

        $school_year = Evaluation::where('school_year', $schoolYr)->first();
        $semester = Evaluation::where('semester', $sems)->first();

        // Ensure both $school_year and $semester exist before accessing properties
        if (!$school_year || !$semester) {
            // Handle the case where either $school_year or $semester is not found
        }

        $syId = $school_year->school_year;
        $semId = $semester->semester;

        $subjects = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->leftJoin('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
            ->select('class_list.faculty', 'class_list.program', 'class_list.subject', 'class_list.subject_code', 'class_list.class_code', 'evaluation.school_year', 'evaluation.semester',
            DB::raw('MAX(class_list.cl_id) as cl_id'),
            DB::raw('MAX(grade_list.status) AS status'),
            DB::raw('MIN(grade_list.verify) AS verify'),
            DB::raw('MIN(grade_list.deploy) AS deploy'))
            ->where('class_list.faculty', $faculty)
            ->where('evaluation.school_year', $syId)
            ->where('evaluation.semester', $semId)
            ->groupBy('class_list.faculty', 'class_list.program', 'class_list.subject', 'class_list.subject_code', 'class_list.class_code', 'evaluation.school_year', 'evaluation.semester')
            ->get();

            //dd($subjects);

        return view('registrar_dash.grades.sub_list', ['faculty' => $faculty, 'subjects' => $subjects]);
    }


    public function getStudentGrade($faculty, $sy, $sem, $clcode, $subcode, $subject)
    {
        // Fetch data from the database using Eloquent or DB::select based on your data structure
        $data = ClassList::select('class_list.*',
            'evaluation.school_year',
            'evaluation.semester',
            'grade_list.midterm',
            'grade_list.final',
            DB::raw('(grade_list.midterm + grade_list.final) / 2 as average_grade'),
            'grade_list.status',
            'grade_list.verify',
            'grade_list.deploy')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->join('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
            ->where('class_list.subject', $subject)
            ->where('class_list.subject_code', $subcode)
            ->where('class_list.faculty', $faculty)
            ->where('class_list.class_code', $clcode)
            ->where('evaluation.school_year', $sy)
            ->where('evaluation.semester', $sem)
            ->where('grade_list.verify', 1)
            ->orderBy('class_list.stud_lastname', 'ASC')
            ->get();

            // dd($data);
            foreach ($data as $details) {
                $averageGrade = $details->average_grade;

                $details->averageColor = ($averageGrade > 3.1) ? 'text-danger' : '';

                if (!empty($details->midterm) && !empty($details->final)) {
                    if ($averageGrade == 0.0) {
                        $details->passOrFail = 'Dropped';
                    } elseif ($details->final == 0.0) {
                        $details->passOrFail = 'Dropped';
                    } elseif ($averageGrade < 3.1) {
                        $details->passOrFail = 'Passed';
                    } else {
                        $details->passOrFail = 'Failed';
                    }
                } else {
                    // If either midterm or final grade is missing, set passOrFail to a default value or leave it empty
                    $details->passOrFail = '';
                }
                // Fix the variable name here
                if ($details->average_grade > 3.0) {
                    $details->average_grade = '5';
                } elseif ($details->final == 0.0) {
                    $details->average_grade = '0.0';
                }
            }


        return view('registrar_dash.grades.stud_grade', compact('data' , 'faculty',  'sy', 'sem', 'subcode', 'subject', 'clcode'));
    }


    public function deployedGrade(Request $request)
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
            ->update(['grade_list.deploy' => 1]);

        return response()->json(['message' => 'Grades deployed successfully!']);
    }


    public function update_date(Request $request, $evaluationId)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'grade_sdate' => 'required',
            'grade_edate' => 'required',
        ]);

        // Find the evaluation by ID
        $grade = Evaluation::find($evaluationId);

        if (!$grade) {
            return redirect()->back()->with('error', 'Date not found!');
        }

        // Update the evaluation attributes
        $grade->grade_sdate = $validatedData['grade_sdate'];
        $grade->grade_edate = $validatedData['grade_edate'];
        $grade->save();

        GradeList::whereHas('classList', function ($query) use ($grade) {
            $query->where('evaluation_id', $grade->evaluation_id);
        })->update([
            'status' => 0,
            'verify' => 0,
            'deploy' => 0,
        ]);

        return response()->json(['message' => 'Date updated successfully!']);
    }

    public function reopen(Request $request, $evalId)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'grade_sdate' => 'required',
            'grade_edate' => 'required',
        ]);

        // Find the evaluation by ID
        $grade = Evaluation::find($evalId);

        if (!$grade) {
            return redirect()->back()->with('error', 'Date not found!');
        }

        // Update the evaluation attributes
        $grade->grade_sdate = $validatedData['grade_sdate'];
        $grade->grade_edate = $validatedData['grade_edate'];
        $grade->save();

        return response()->json(['message' => 'Date updated successfully!']);
    }

    public function registrar_index()
    {
        $user = Auth::user();

        $registrar = $user->registrar;

        return view('registrar_dash.profile.profile', compact('registrar'));
    }

    public function registrar_update(Request $request)
    {

        $registrar = Auth::user()->registrar;

        // Validate the form data
        $request->validate([
            'reg_firstname' => 'required|string|max:255',
            'reg_middlename' => 'nullable|string|max:255',
            'reg_lastname' => 'required|string|max:255',
        ]);


        // Update other information
        $registrar->reg_firstname = $request->input('reg_firstname');
        $registrar->reg_middlename = $request->input('reg_middlename');
        $registrar->reg_lastname = $request->input('reg_lastname');

        $registrar->save();

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    public function message()
    {
        return view('registrar_dash.grades.done');
    }

    public function stud_index()
    {

        $section = ClassList::select('section')->groupBy('section')->get();
        $classCode = ClassList::select('class_code')->groupBy('class_code')->get();
        $subjectCode = ClassList::select('subject_code')->groupBy('subject_code')->get();
        $subject = ClassList::select('subject')->groupBy('subject')->get();

        $user = Auth::user();
        $schoolyr = Evaluation::all();
        $list = [];

        $schoolYear = session('selected_school_year');
        $semester = session('selected_semester');

        if ($schoolYear && $semester) {
            $list = ClassList::select('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename', 'class_list.program', 'class_list.major', 'class_list.program')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semester)
            ->groupBy('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename', 'class_list.program', 'class_list.major', 'class_list.program')
            ->get();

        }
        return view('registrar_dash.people.index', ['list' => $list,
        'schoolYr' => $schoolYear,
        'sems' => $semester],
        compact('schoolyr', 'user', 'section', 'classCode', 'subjectCode', 'subject'));
    }

    public function enroll_student(Request $request)
    {

        $section = ClassList::select('section')->groupBy('section')->get();
        $classCode = ClassList::select('class_code')->groupBy('class_code')->get();
        $subjectCode = ClassList::select('subject_code')->groupBy('subject_code')->get();
        $subject = ClassList::select('subject')->groupBy('subject')->get();


        $user = Auth::user();
        session(['selected_school_year' => $request->schoolYear]);
        session(['selected_semester' => $request->semester]);

        $schoolyr = Evaluation::all();
        $schoolYear = $request->input('schoolYear');
        $semester = $request->input('semester');


        $list = ClassList::select('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename', 'class_list.program', 'class_list.major', 'class_list.program')
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('evaluation.school_year', $schoolYear)
        ->where('evaluation.semester', $semester)
        ->groupBy('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename', 'class_list.program', 'class_list.major', 'class_list.program')
        ->get();
        return view('registrar_dash.people.index', [
            'list' => $list,
            'schoolYr' => $schoolYear,
            'sems' => $semester,
        ], compact('schoolyr', 'user', 'section', 'classCode', 'subjectCode', 'subject'));
    }

    public function openGrade($reqId){
        RequestGrade::where('req_id', $reqId)->update(['change' => 1]);
        GradeList::where('req_id', $reqId)->update(['status' => 0,
        'verify' => 0,
        'deploy' => 0,]);
        return redirect()->back()->with('success', 'Request updated successfully!');
    }

    public function listofenrolled()
    {
        $user = Auth::user();

        $list = ClassList::select('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename', 'class_list.program', 'class_list.major', 'class_list.program')
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->groupBy('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename', 'class_list.program', 'class_list.major', 'class_list.program')
        ->orderBy('class_list.stud_lastname', 'ASC')
        ->get();
        return view('registrar_dash.people.liststud', compact('list', 'user'));
    }

    public function getSubject($studentId)
    {
        $schoolYear = session('selected_school_year');
        $semester = session('selected_semester');

        $subjects = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('class_list.id_no', $studentId)
        ->where('evaluation.school_year', $schoolYear)
        ->where('evaluation.semester', $semester)
        ->get();

        $section = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select('class_list.section')
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semester)
            ->groupBy('class_list.section')
            ->get();

        $classCode = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select('class_list.class_code')
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semester)
            ->groupBy('class_list.class_code')
            ->get();

        $faculty = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->select('class_list.faculty_id', 'class_list.faculty')
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semester)
            ->groupBy('class_list.faculty_id', 'class_list.faculty')
            ->get();

        return view('registrar_dash.people.editstud', compact('subjects', 'section', 'classCode', 'faculty'));
    }


    public function updateSubject(Request $request, $subjectId)
{
        // Validate the request data
        $validatedData = $request->validate([
            'class_code' => 'required|string',
            'section' => 'required|string',
            'faculty_id' => 'required|string',
            'faculty_name' => 'required|string',
        ]);

        // Find the subject by its ID
        $subject = ClassList::findOrFail($subjectId);

        // Update the subject with the validated data
        $subject->update([
            'class_code' => $validatedData['class_code'],
            'section' => $validatedData['section'],
            'faculty_id' => $validatedData['faculty_id'], // Update faculty ID
            'faculty' => $validatedData['faculty_name'], // Update faculty name
        ]);

        // Redirect back with success message
        return redirect()->back()->with('success', 'Subject updated successfully.');
    }

    public function deleteSubject($subjectId)
    {
        // Find the subject by its ID
        $subject = ClassList::findOrFail($subjectId);

        // Delete the subject
        $subject->delete();

        // Redirect back with success message
        return redirect()->back()->with('success', 'Subject deleted successfully.');
    }


    public function getStudentSubjects(Request $request, $studentId)
    {
        $schoolYear = session('selected_school_year');
        $semester = session('selected_semester');

        $section = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
                            ->select('class_list.section')
                            ->where('class_list.id_no', $studentId)
                            ->where('evaluation.school_year', $schoolYear)
                            ->where('evaluation.semester', $semester)
                            ->groupBy('class_list.section')
                            ->get();

        $classCode = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
                                ->select('class_list.class_code')
                                ->where('class_list.id_no', $studentId)
                                ->where('evaluation.school_year', $schoolYear)
                                ->where('evaluation.semester', $semester)
                                ->groupBy('class_list.class_code')
                                ->get();

        $faculty = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
                                ->select('class_list.faculty_id', 'class_list.faculty')
                                ->where('class_list.id_no', $studentId)
                                ->where('evaluation.school_year', $schoolYear)
                                ->where('evaluation.semester', $semester)
                                ->groupBy('class_list.faculty_id', 'class_list.faculty')
                                ->get();

        $subjects = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
                                ->where('class_list.id_no', $studentId)
                                ->where('evaluation.school_year', $schoolYear)
                                ->where('evaluation.semester', $semester)
                                ->get(['subject', 'section', 'class_code']);

        return response()->json([
            'subjects' => $subjects,
            'section' => $section,
            'classCode' => $classCode,
            'faculty' => $faculty
        ]);
    }

    public function updateSubjects(Request $request)
    {
        // Retrieve data from the request
        $studentId = $request->input('student_id');
        $updatedSubjects = $request->input('subjects'); // Assuming this is an array of updated subjects with their details

        // Perform update operations
        foreach ($updatedSubjects as $subject) {
            $classCode = $subject['class_code'];
            $section = $subject['section'];
            $facultyId = $subject['faculty_id'];

            // Find the subject by subject code and student ID and update its details
            ClassList::where('id_no', $studentId)
                ->where('subject_code', $subject['subject_code'])
                ->update([
                    'class_code' => $classCode,
                    'section' => $section,
                    'faculty_id' => $facultyId
                ]);
        }

        // Return success response
        return response()->json(['message' => 'Subjects updated successfully']);
    }



    public function reg_enroll_record($id)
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
        return view('registrar_dash.people.stud_record', compact('info','groupedSubjects'));
    }


    public function change_grade()
    {
        $list = RequestGrade::select(DB::raw('MAX(request_grade.req_id) AS req_id'), DB::raw('MAX(evaluation.evaluation_id) AS evaluation_id'), 'evaluation.school_year', 'evaluation.semester', 'class_list.faculty', 'class_list.section', 'class_list.class_code', 'class_list.subject_code', 'class_list.subject', 'request_grade.approve', 'request_grade.change', 'request_grade.created_at')
        ->join('grade_list', 'request_grade.req_id', '=', 'grade_list.req_id')
        ->join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('request_grade.approve', 2)
        ->groupBy( 'evaluation.school_year', 'evaluation.semester', 'class_list.faculty', 'class_list.section', 'class_list.class_code', 'class_list.subject_code', 'class_list.subject', 'request_grade.approve', 'request_grade.change', 'request_grade.created_at')
        ->get();

        return view('registrar_dash.grades.change', compact('list'));
    }

    public function updateGradeDates(Request $request)
    {
        $evaluationId = $request->input('evaluation');

        //dd($evaluationId);
        $requestData = $request->validate([
            'evaluation' => 'required|exists:evaluation,evaluation_id',
            'grade_sdate' => 'required|date',
            'grade_edate' => 'required|date|after:grade_sdate',
        ]);

        $gradeSDate = $requestData['grade_sdate'];
        $gradeEDate = $requestData['grade_edate'];

        // Retrieve the evaluation record based on the selected school year
        $evaluation = Evaluation::findOrFail($evaluationId);

        // Update the grade start and end dates
        $evaluation->join('class_list', 'evaluation.evaluation_id', '=', 'class_list.evaluation_id')->join('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
        ->join('request_grade', 'grade_list.req_id', '=', 'request_grade.req_id')
        ->update([
            'evaluation.grade_sdate' => $gradeSDate,
            'evaluation.grade_edate' => $gradeEDate,
            'request_grade.change' => 1,
            'grade_list.status' => 0,
            'grade_list.verify' => 0,
            'grade_list.deploy' => 0,
        ]);

        // Optionally, you can add a success message or handle redirection
        return redirect()->back()->with('success', 'Grade dates updated successfully.');
    }


    public function submittedFaculty()
    {
        $sysem = Evaluation::where('status', 1)->get();

        $completedFaculty = DB::table('class_list')
            ->select('class_list.faculty_id', 'class_list.faculty')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->leftJoin('grade_list', function ($join) {
                $join->on('class_list.cl_id', '=', 'grade_list.cl_id');
            })
            ->selectRaw('COUNT(class_list.subject_code) as total_subjects')
            ->selectRaw('SUM(CASE WHEN grade_list.verify = 1 THEN 1 ELSE 0 END) as verified_sub')
            ->groupBy('class_list.faculty_id', 'class_list.faculty')
            ->havingRaw('total_subjects = verified_sub')
            ->get();

        return view('registrar_dash.report.submitted', compact('completedFaculty', 'sysem'));
    }


    public function nonsubmittedFaculty()
    {
        $sysem = Evaluation::where('status', 1)->get();

        $noncompletedFaculty = DB::table('class_list')
            ->select('class_list.faculty_id', 'class_list.faculty')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->leftJoin('grade_list', function ($join) {
                $join->on('class_list.cl_id', '=', 'grade_list.cl_id');
            })
            ->selectRaw("GROUP_CONCAT(DISTINCT CONCAT(subject_code, ' - ', subject)) as subjects_with_no_gradesheet")
            ->selectRaw('COUNT(class_list.subject_code) as total_subjects')
            ->selectRaw('SUM(CASE WHEN grade_list.verify = 1 THEN 1 ELSE 0 END) as verified_sub')
            ->groupBy('class_list.faculty_id', 'class_list.faculty')
            ->havingRaw('total_subjects > verified_sub OR verified_sub IS NULL')
            ->get();

        return view('registrar_dash.report.nonsubmitted', compact('noncompletedFaculty', 'sysem'));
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

    public function promotional()
    {
        $user = Auth::user();

        $schoolyr = Evaluation::all();
        $results = [];

        $schoolYear = session('selected_school_year');
        $semester = session('selected_semester');

        $results = DB::table('class_list')
            ->select('class_list.program',
                'class_list.major',
                'class_list.year_level',
                'class_list.id_no',
                'class_list.stud_lastname',
                'class_list.stud_firstname',
                'class_list.stud_middlename',
                'class_list.gender',
                'class_list.subject_code',
                'class_list.subject',
                'grade_list.midterm',
                'grade_list.final',
                DB::raw('(grade_list.midterm + grade_list.final) / 2 as average_grade'))
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->leftJoin('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
            ->where('grade_list.deploy', 1)
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semester)
            ->get();


            foreach ($results as $pro) {
                $averageGrade = $pro->average_grade;

                $pro->averageColor = ($averageGrade > 3.1 || $averageGrade == 0.0) ? 'text-danger' : '';


                if (!empty($pro->midterm) && !empty($pro->final)) {
                    if ($averageGrade == 0.0) {
                        $pro->passOrFail = 'Dropped';
                    } elseif ($pro->final == 0.0) {
                        $pro->passOrFail = 'Dropped';
                    } elseif ($averageGrade < 3.1) {
                        $pro->passOrFail = 'Passed';
                    } else {
                        $pro->passOrFail = 'Failed';
                    }
                } else {
                    // If either midterm or final grade is missing, set passOrFail to a default value or leave it empty
                    $pro->passOrFail = '';
                }

                if($pro->average_grade > 3.0) {
                    $pro->average_grade = '5';
                } elseif ($pro->final == 0.0) {
                    $pro->average_grade = '0.0';
                }

            }

            // Calculate rowspan
            $prev_student_id = null;
            $rowspan = [];
            $current_rowspan = 0;

            foreach ($results as $key => $result) {
                if ($prev_student_id !== $result->id_no) {
                    $prev_student_id = $result->id_no;
                    $rowspan[$key] = 1;
                    $current_rowspan = 1;
                } else {
                    $rowspan[$key] = 0;
                    $current_rowspan++;
                    $rowspan[$key - $current_rowspan + 1] = $current_rowspan;
                }
            }


        return view('registrar_dash.grades.promotional', compact('results', 'rowspan', 'schoolyr'));
    }

    public function promotionalpost(Request $request)
    {
        $user = Auth::user();
        session(['selected_school_year' => $request->schoolYear]);
        session(['selected_semester' => $request->semester]);

        $schoolyr = Evaluation::select('school_year', 'semester')->groupBy('school_year', 'semester')->get();
        $schoolYear = $request->input('schoolYear');
        $semester = $request->input('semester');

        $results = DB::table('class_list')
            ->select('class_list.program',
                'class_list.major',
                'class_list.year_level',
                'class_list.id_no',
                'class_list.stud_lastname',
                'class_list.stud_firstname',
                'class_list.stud_middlename',
                'class_list.gender',
                'class_list.subject_code',
                'class_list.subject',
                'grade_list.midterm',
                'grade_list.final',
                DB::raw('(grade_list.midterm + grade_list.final) / 2 as average_grade'))
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->leftJoin('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
            ->where('grade_list.deploy', 1)
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semester)
            ->get();

            foreach ($results as $pro) {
                $averageGrade = $pro->average_grade;

                $pro->averageColor = ($averageGrade > 3.1 || $averageGrade == 0.0) ? 'text-danger' : '';


                if (!empty($pro->midterm) && !empty($pro->final)) {
                    if ($averageGrade == 0.0) {
                        $pro->passOrFail = 'Dropped';
                    } elseif ($pro->final == 0.0) {
                        $pro->passOrFail = 'Dropped';
                    } elseif ($averageGrade < 3.1) {
                        $pro->passOrFail = 'Passed';
                    } else {
                        $pro->passOrFail = 'Failed';
                    }
                } else {
                    // If either midterm or final grade is missing, set passOrFail to a default value or leave it empty
                    $pro->passOrFail = '';
                }

                if($pro->average_grade > 3.0) {
                    $pro->average_grade = '5';
                } elseif ($pro->final == 0.0) {
                    $pro->average_grade = '0.0';
                }

            }

            // Calculate rowspan
            $prev_student_id = null;
            $rowspan = [];
            $current_rowspan = 0;

            foreach ($results as $key => $result) {
                if ($prev_student_id !== $result->id_no) {
                    $prev_student_id = $result->id_no;
                    $rowspan[$key] = 1;
                    $current_rowspan = 1;
                } else {
                    $rowspan[$key] = 0;
                    $current_rowspan++;
                    $rowspan[$key - $current_rowspan + 1] = $current_rowspan;
                }
            }


        return view('registrar_dash.grades.promotional', [
            'results' => $results,
            'schoolYear' => $schoolYear,
            'semester' => $semester,
        ], compact('results', 'rowspan', 'user', 'schoolyr'));
    }

    public function exportToExcel(Request $request)
    {

        $schoolYear = session('selected_school_year');
        $semester = session('selected_semester');
        // Retrieve the data that you want to export
        $results = DB::table('class_list')
            ->select('class_list.program',
                'class_list.major',
                'class_list.year_level',
                'class_list.id_no',
                'class_list.stud_lastname',
                'class_list.stud_firstname',
                'class_list.stud_middlename',
                'class_list.gender',
                'class_list.subject_code',
                'class_list.subject',
                'grade_list.midterm',
                'grade_list.final',
                DB::raw('(grade_list.midterm + grade_list.final) / 2 as average_grade'))
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->leftJoin('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
            ->where('grade_list.deploy', 1)
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semester)
            ->get();

            foreach ($results as $pro) {
                $averageGrade = $pro->average_grade;

                $pro->averageColor = ($averageGrade > 3.1 || $averageGrade == 0.0) ? 'text-danger' : '';


                if (!empty($pro->midterm) && !empty($pro->final)) {
                    if ($averageGrade == 0.0) {
                        $pro->passOrFail = 'Dropped';
                    } elseif ($pro->final == 0.0) {
                        $pro->passOrFail = 'Dropped';
                    } elseif ($averageGrade < 3.1) {
                        $pro->passOrFail = 'Passed';
                    } else {
                        $pro->passOrFail = 'Failed';
                    }
                } else {
                    // If either midterm or final grade is missing, set passOrFail to a default value or leave it empty
                    $pro->passOrFail = '';
                }

                if($pro->average_grade > 3.0) {
                    $pro->average_grade = '5';
                } elseif ($pro->final == 0.0) {
                    $pro->average_grade = '0.0';
                }

            }

        // Call the exportExcel function and pass $results as argument
        $fileName = $this->exportExcel($results);

        // Download the Excel file
        return response()->download($fileName)->deleteFileAfterSend(true);
    }

// Function to handle export functionality
public function exportExcel($results)
{
    // Create a new Spreadsheet object
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Set headers
    $headers = [
        'Program Name',
        'Major',
        'Year Level',
        'ID Number',
        'Last Name',
        'First Name',
        'Middle Name',
        'Gender',
        'Subject Code',
        'Subject',
        'Grade',
        'Remarks',
    ];
    $sheet->fromArray([$headers], null, 'A1');

    // Add data
    $row = 2;
    foreach ($results as $pro) {
        $rowData = [
            $pro->program,
            $pro->major,
            $pro->year_level,
            $pro->id_no,
            $pro->stud_lastname,
            $pro->stud_firstname,
            $pro->stud_middlename,
            $pro->gender,
            $pro->subject_code,
            $pro->subject,
            $pro->average_grade,
            $pro->passOrFail,
        ];
        $sheet->fromArray([$rowData], null, 'A' . $row);
        $row++;
    }

    // Auto-fit column widths
    foreach(range('A', 'L') as $column) {
        $sheet->getColumnDimension($column)->setAutoSize(true);
    }

    // Set the file name and save the file
    $directory = public_path('exports');
    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }

    $fileName = $directory . '/promotional_report.xlsx';
    $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
    $writer->save($fileName);

    // Return the file name
    return $fileName;
}


    public function deanlistindexes()
    {
        $user = Auth::user();

        $dean = [];
        // Fetch selected school year and semester from session
        $schoolYear = session('selected_school_year');
        $semesters = session('selected_semester');

        $evaluation = Evaluation::select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'evaluation.evaluation_id', '=', 'class_list.evaluation_id')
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
        return view('registrar_dash.report.dean', ['dean' => $dean, 'schoolYear' => $schoolYear, 'semester' => $semesters], compact('user', 'evaluation'));
    }

    public function deanslist(Request $request)
    {
        $user = Auth::user();

        session(['selected_school_year' => $request->schoolYear]);
        session(['selected_semester' => $request->semester]);

        $schoolYear = $request->input('schoolYear');
        $semesters = $request->input('semester');

        $evaluation = Evaluation::select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'evaluation.evaluation_id', '=', 'class_list.evaluation_id')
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

        return view('registrar_dash.report.dean', ['dean' => $dean, 'schoolYear' => $schoolYear, 'semester' => $semesters], compact('user', 'evaluation'));
    }

    public function deanDetail($stud_id)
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


        return view('registrar_dash.report.deanDetail', compact('deanDetail', 'info'));
    }


    public function faclistsub()
    {
        $user = Auth::user();


        $evaluation = Evaluation::select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'evaluation.evaluation_id', '=', 'class_list.evaluation_id')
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
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semester)
            ->groupBy('class_list.faculty')
            ->orderBy('class_list.faculty', 'ASC')
            ->get();
        }

        return view('registrar_dash.report.faculty',
        ['listfaculty' => $listfaculty,
        'schoolYear' => $schoolYear,
        'semester' => $semester], compact('evaluation', 'user'));
    }

    public function subfaclist(Request $request)
    {
        $user = Auth::user();
        session(['selected_school_year' => $request->schoolYear]);
        session(['selected_semester' => $request->semester]);

        $user = Auth::user();

        $schoolYear = $request->input('schoolYear');
        $semesters = $request->input('semester');

        $evaluation = Evaluation::select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'evaluation.evaluation_id', '=', 'class_list.evaluation_id')
        ->groupBy('evaluation.school_year', 'evaluation.semester')
        ->get();


        $listfaculty = ClassList::select(
            'class_list.faculty',
            DB::raw('MAX(class_list.faculty_id) AS faculty_id')
        )
        ->leftJoin('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->where('evaluation.school_year', $schoolYear)
        ->where('evaluation.semester', $semesters)
        ->groupBy('class_list.faculty')
        ->orderBy('class_list.faculty', 'ASC')
        ->get();

        return view('registrar_dash.report.faculty', ['listfaculty' => $listfaculty, 'schoolYear' => $schoolYear, 'semester' => $semesters,], compact('evaluation', 'user'));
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

        return view('registrar_dash.report.facultyDetail', compact('submission', 'info'));
    }


    public function gradesubs()
    {
        $user = Auth::user();

        $evaluation = Evaluation::select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'evaluation.evaluation_id', '=', 'class_list.evaluation_id')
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

        return view('registrar_dash.report.grade',
        ['gradesubmission' => $gradesubmission,
        'schoolYear' => $schoolYear,
        'semester' => $semester], compact('evaluation', 'user'));
    }

    public function gradesubmission(Request $request)
    {
        $user = Auth::user();
        session(['selected_school_year' => $request->schoolYear]);
        session(['selected_semester' => $request->semester]);

        $schoolYear = $request->input('schoolYear');
        $semesters = $request->input('semester');

        $evaluation = Evaluation::select('evaluation.school_year', 'evaluation.semester')
        ->join('class_list', 'evaluation.evaluation_id', '=', 'class_list.evaluation_id')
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

        return view('registrar_dash.report.grade', ['gradesubmission' => $gradesubmission, 'schoolYear' => $schoolYear, 'semester' => $semesters,], compact('evaluation', 'user'));
    }


    //new List of Students

    public function studList()
    {
        $user = Auth::user();

        $list = ClassList::select('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename', 'class_list.program', 'class_list.major', 'class_list.program')
        ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->groupBy('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename', 'class_list.program', 'class_list.major', 'class_list.program')
        ->orderBy('class_list.stud_lastname', 'ASC')
        ->get();
        return view('registrar_dash.people.studlist', compact('list', 'user'));
    }

    public function reg_student_record($id)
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


        return view('registrar_dash.people.student_record', compact('info','groupedSubjects'));
    }


}
