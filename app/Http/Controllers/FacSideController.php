<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassList;
use App\Models\Evaluation;
use App\Models\GradeList;
use App\Models\RequestGrade;
use App\Models\Department;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Hash;
use DB;
use Twilio\Rest\Client;

class FacSideController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        $facultyUser = Auth::user();

        $schoolyr = Evaluation::all();
        $sections = [];

        // Fetch selected school year and semester from session
        $schoolYear = session('selected_school_year');
        $semester = session('selected_semester');

        // Fetch sections and subjects only if school year and semester are selected
        if ($schoolYear && $semester) {
            // Fetch sections and subjects based on stored school year and semester
            $sections = ClassList::select('evaluation.school_year', 'evaluation.semester', 'class_list.class_code', 'class_list.subject', 'class_list.subject_code',
                DB::raw('COUNT(DISTINCT CASE WHEN grade_list.status = 1 THEN class_list.class_code ELSE NULL END) AS status_count'))
                ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
                ->leftJoin('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
                ->where('class_list.faculty_id', $facultyUser->id_number)
                ->where('evaluation.school_year', $schoolYear)
                ->where('evaluation.semester', $semester)
                ->groupBy('evaluation.school_year', 'evaluation.semester', 'class_list.class_code', 'class_list.subject', 'class_list.subject_code')
                ->get();
        }

        return view('faculty_dash.grade.index', [
            'sections' => $sections,
            'schoolYr' => $schoolYear,
            'sems' => $semester,
        ], compact('schoolyr', 'user'));
    }


    public function getSections(Request $request)
    {
        $user = Auth::user();

        session(['selected_school_year' => $request->schoolYear]);
        session(['selected_semester' => $request->semester]);
        $facultyUser = Auth::user();

        $schoolyr = Evaluation::all();
        $schoolYear = $request->input('schoolYear');
        $semester = $request->input('semester');

        // Fetch sections and subjects based on school year and semester
        $sections = ClassList::select('evaluation.school_year', 'evaluation.semester', 'class_list.class_code', 'class_list.subject', 'class_list.subject_code',
        DB::raw('COUNT(DISTINCT CASE WHEN grade_list.status = 1 THEN class_list.class_code ELSE NULL END) AS status_count'))
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->leftJoin('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
            ->where('class_list.faculty_id', $facultyUser->id_number)
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semester)
            ->groupBy('evaluation.school_year', 'evaluation.semester', 'class_list.class_code', 'class_list.subject', 'class_list.subject_code')
            ->get();

        return view('faculty_dash.grade.index', [
            'sections' => $sections,
            'schoolYr' => $schoolYear,
            'sems' => $semester,
        ], compact('schoolyr', 'user'));
    }


    public function getList($schoolYear, $semester, $class, $subcode, $subject)
    {

        $facultyUser = Auth::user();

        $users = Auth::user()->id_number;

        $info = ClassList::where('faculty_id', $users)->get();

        $getList = ClassList::select(
            'evaluation.grade_sdate',
            'evaluation.grade_edate',
            'class_list.id_no',
            'class_list.stud_firstname',
            'class_list.stud_middlename',
            'class_list.stud_lastname',
            'class_list.section',
            'grade_list.midterm',
            'grade_list.final',
            'grade_list.verify',
            'grade_list.deploy',
            'request_grade.change',
            DB::raw('MAX(class_list.cl_id) as cl_id'),
            DB::raw('MAX(class_list.faculty_id) as faculty_id'),
            DB::raw('MAX(grade_list.status) as status'),
            DB::raw('(grade_list.midterm + grade_list.final) / 2 as average_grade')
        )
        ->leftJoin('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
        ->leftJoin('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->leftJoin('request_grade', 'grade_list.req_id', '=', 'request_grade.req_id')
        ->where('class_list.faculty_id', $facultyUser->id_number) // Assuming faculty_id is in the class_list table
        ->where('evaluation.school_year', $schoolYear)
        ->where('evaluation.semester', $semester)
        ->where('class_list.class_code', $class)
        ->where('class_list.subject_code', $subcode)
        ->where('class_list.subject', $subject)
        ->groupBy(
            'evaluation.grade_sdate',
            'evaluation.grade_edate',
            'class_list.id_no',
            'class_list.stud_firstname',
            'class_list.stud_middlename',
            'class_list.stud_lastname',
            'class_list.section',
            'grade_list.midterm',
            'grade_list.final',
            'grade_list.verify',
            'grade_list.deploy',
            'request_grade.change'
        )
        ->orderBy('class_list.stud_lastname', 'ASC')
        ->get();


            // dd($getList);
            foreach ($getList as $details) {
            $averageGrade = $details->average_grade;

            $details->averageColor = ($details->averageGrade > 3.1 || $details->averageGrade == 0.0) ? 'text-danger' : '';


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

            if($details->average_grade > 3.1) {
                $details->average_grade = '5';
            } elseif ($details->final == 0.0) {
                $details->average_grade = '0.0';
            }
            // $details->midtermColor = ($details->midterm > 3.1) ? 'text-danger' : '';

            // $details->finalColor = ($details->final < 75) ? 'text-danger' : '';

        }

        return view('faculty_dash.grade.student_list', compact('getList', 'schoolYear', 'semester', 'subject', 'subcode', 'class', 'info'));
    }

    public function uploadGrades(Request $request, $schoolYear, $semester, $subcode, $subject, $class)
    {
        $facultyUser = Auth::user();

        // Validate the uploaded file
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        try {
            // Load the Excel file using PhpSpreadsheet
            $spreadsheet = IOFactory::load(request()->file('file'));
            $sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

            // Remove the header row if it exists
            array_shift($sheetData);

            // Iterate through each row in the Excel data
            foreach ($sheetData as $row) {
                // Retrieve the cl_id based on id_no
                $classList = ClassList::join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
                    ->where('class_list.faculty_id', $facultyUser->id_number)
                    ->where('evaluation.school_year', $schoolYear)
                    ->where('evaluation.semester', $semester)
                    ->where('class_list.class_code', $class)
                    ->where('class_list.subject_code', $subcode)
                    ->where('class_list.subject', $subject)
                    ->where('class_list.id_no', $row['B'])
                    ->first();

                // Check if the id_no exists in class_list
                if ($classList) {
                    // Use the obtained cl_id to store the grades in grade_list
                    GradeList::updateOrCreate(
                        ['cl_id' => $classList->cl_id],
                        [
                            'midterm' => $row['F'],
                            'final' => $row['G'],
                        ]
                    );
                }
            }

            return redirect()->back()->with('success', 'Grades uploaded successfully.');
        } catch (\Exception $e) {
            // Handle exceptions
            return redirect()->back()->with('error', 'Error uploading grades: ' . $e->getMessage());
        }
    }




    public function facultyprofile()
    {
        // Get the authenticated faculty user
        $facultyUser = Auth::user();

        // Retrieve class list data based on the user's faculty_id
        $information = ClassList::with('evaluation')->where('faculty_id', $facultyUser->id_number)->first();

        return view('faculty_dash.profile', compact('information'));
    }


    public function updateGrades(Request $request)
    {
        // Validate the request data if needed

        $clId = $request->input('cl_id');
        $midtermGrade = $request->input('midterm_grade');
        $finalGrade = $request->input('final_grade');

        // Calculate the average grade based on the provided midterm and final grades
        $averageGrade = ($midtermGrade + $finalGrade) / 2;

        // Determine pass or fail based on the average grade
        $passOrFail = ($averageGrade < 3.1) ? 'Passed' : 'Failed';

        // Get the remarks based on your business logic (you can customize this part)
        //$remarks = ($averageGrade < 3.1) ? 'Needs improvement' : 'Good performance';

        // Perform the update in the database
        GradeList::where('cl_id', $clId)->update([
            'midterm' => $midtermGrade,
            'final' => $finalGrade,
            'finalGrade' => $averageGrade, // Save the final rating in the database
            'remarks' => $passOrFail, // Save the remarks in the database
        ]);

        return response()->json(['success' => true]);
    }


    public function submitRequest(Request $request)
    {
        // Validate the request if needed
        $request->validate([
            'cl_id' => 'required|exists:class_list,cl_id',
            'selected_students' => 'required|array',
            'selected_students.*' => 'exists:class_list,id_no',
            'reason' => 'required|string',
            // Add other validation rules as needed
        ]);

        // Continue with the logic if validation passes
        $clId = $request->input('cl_id');
        $selectedStudents = $request->input('selected_students');

        // Get the request_grade details
        $requestGrade = RequestGrade::create([
            'status' => 1,
            'reason' => $request->input('reason'), // Include the reason field
        ]);

        // Get the evaluation details for the given class
        $evaluationDetails = ClassList::where('cl_id', $clId)->with('evaluation')->first();

        if (!$evaluationDetails) {
            return response()->json(['error' => 'Evaluation details not found for the given class.']);
        }

        // Update the grade_list records with the request ID
        $updateStatus = GradeList::join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->where('evaluation.school_year', $evaluationDetails->evaluation->school_year)
            ->where('evaluation.semester', $evaluationDetails->evaluation->semester)
            ->where('class_list.class_code', $evaluationDetails->class_code)
            ->where('class_list.subject_code', $evaluationDetails->subject_code)
            ->where('class_list.subject', $evaluationDetails->subject)
            ->whereIn('class_list.id_no', $selectedStudents)
            ->update(['grade_list.req_id' => $requestGrade->req_id]);


           // dd($updateStatus);
        return response()->json(['message' => 'Request submitted successfully']);
    }


 // $facultyProgram = $evaluationDetails->program;

// $departmentHead = Department::where('department', $facultyProgram)->first();

// if (!$departmentHead) {
//     return response()->json(['error' => 'Department head not found for the given program.']);
// }

// $departmentHeadContact = $departmentHead->contact;

// // Send SMS using Twilio
// $twilio_sid = "AC6927e69610267307e69175398b4afbe8";
// $twilio_token = "98d3d3679e964aa161f9cbb1f8e80e69";
// $twilio_phone_number = '+18564698733';

// $client = new Client($twilio_sid, $twilio_token);

// $message = "A new request has been submitted."; // Customize this message as needed

// try {
//     $client->messages->create(
//         $departmentHeadContact,
//         [
//             'from' => $twilio_phone_number,
//             'body' => $message
//         ]
//     );
// } catch (\Exception $e) {
//     // Handle Twilio exception if necessary
//     return response()->json(['error' => 'Failed to send SMS.']);
// }



    public function submitGrade(Request $request)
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
            ->update(['grade_list.status' => 1]);

        return response()->json(['message' => 'Grades submitted successfully']);
    }

    public function message()
    {
        return view('faculty_dash.grade.done');
    }


    public function facchangepass(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'newpassword' => 'required|confirmed|min:8',
        ]);

        $user = Auth::user();

        if (Hash::check($request->input('current_password'), $user->password)) {
            $user->update([
                'password' => Hash::make($request->input('newpassword')),
                'pass_stats' => 1,
            ]);

            return response()->json(['success' => 'Password changed successfully.'], 200);
        } else {
            return response()->json(['error' => 'Current password is incorrect.'], 422);
        }
    }

    public function reg_index()
    {
        $user = Auth::user();
        $facultyUser = Auth::user();

        $schoolyr = Evaluation::all();
        $sections = [];

        // Fetch selected school year and semester from session
        $schoolYear = session('selected_school_year');
        $semester = session('selected_semester');

        // Fetch sections and subjects only if school year and semester are selected
        if ($schoolYear && $semester) {
            // Fetch sections and subjects based on stored school year and semester
            $sections = ClassList::select('evaluation.school_year', 'evaluation.semester', 'class_list.class_code', 'class_list.subject', 'class_list.subject_code',
                DB::raw('COUNT(DISTINCT CASE WHEN grade_list.status = 1 THEN class_list.class_code ELSE NULL END) AS status_count'))
                ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
                ->leftJoin('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
                ->where('class_list.faculty_id', $facultyUser->id_number)
                ->where('evaluation.school_year', $schoolYear)
                ->where('evaluation.semester', $semester)
                ->groupBy('evaluation.school_year', 'evaluation.semester', 'class_list.class_code', 'class_list.subject', 'class_list.subject_code')
                ->get();
        }

        return view('faculty_dash.grade.reg_index', [
            'sections' => $sections,
            'schoolYr' => $schoolYear,
            'sems' => $semester,
        ], compact('schoolyr', 'user'));
    }

    public function stud_list()
    {
        $user = Auth::user();

        session(['selected_school_year' => $request->schoolYear]);
        session(['selected_semester' => $request->semester]);
        $facultyUser = Auth::user();

        $schoolyr = Evaluation::all();
        $schoolYear = $request->input('schoolYear');
        $semester = $request->input('semester');

        // Fetch sections and subjects based on school year and semester
        $sections = ClassList::select('evaluation.school_year', 'evaluation.semester', 'class_list.class_code', 'class_list.subject', 'class_list.subject_code',
        DB::raw('COUNT(DISTINCT CASE WHEN grade_list.status = 1 THEN class_list.class_code ELSE NULL END) AS status_count'))
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->leftJoin('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
            ->where('class_list.faculty_id', $facultyUser->id_number)
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semester)
            ->groupBy('evaluation.school_year', 'evaluation.semester', 'class_list.class_code', 'class_list.subject', 'class_list.subject_code')
            ->get();

        return view('faculty_dash.grade.reg_index', [
            'sections' => $sections,
            'schoolYr' => $schoolYear,
            'sems' => $semester,
        ], compact('schoolyr', 'user'));
    }

    public function studgetList($schoolYear, $semester, $class, $subcode, $subject)
    {

        $facultyUser = Auth::user();

        $users = Auth::user()->id_number;

        $info = ClassList::where('faculty_id', $users)->get();

        $getList = ClassList::select(
            'evaluation.grade_sdate',
            'evaluation.grade_edate',
            'class_list.id_no',
            'class_list.stud_firstname',
            'class_list.stud_middlename',
            'class_list.stud_lastname',
            'class_list.section',
            'grade_list.midterm',
            'grade_list.final',
            'grade_list.verify',
            'grade_list.deploy',
            'request_grade.change',
            DB::raw('MAX(class_list.cl_id) as cl_id'),
            DB::raw('MAX(class_list.faculty_id) as faculty_id'),
            DB::raw('MAX(grade_list.status) as status'),
            DB::raw('(grade_list.midterm + grade_list.final) / 2 as average_grade')
        )
        ->leftJoin('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
        ->leftJoin('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
        ->leftJoin('request_grade', 'grade_list.req_id', '=', 'request_grade.req_id')
        ->where('class_list.faculty_id', $facultyUser->id_number) // Assuming faculty_id is in the class_list table
        ->where('evaluation.school_year', $schoolYear)
        ->where('evaluation.semester', $semester)
        ->where('class_list.class_code', $class)
        ->where('class_list.subject_code', $subcode)
        ->where('class_list.subject', $subject)
        ->groupBy(
            'evaluation.grade_sdate',
            'evaluation.grade_edate',
            'class_list.id_no',
            'class_list.stud_firstname',
            'class_list.stud_middlename',
            'class_list.stud_lastname',
            'class_list.section',
            'grade_list.midterm',
            'grade_list.final',
            'grade_list.verify',
            'grade_list.deploy',
            'request_grade.change'
        )
        ->orderBy('class_list.stud_lastname', 'ASC')
        ->get();


            // dd($getList);
            foreach ($getList as $details) {
            $averageGrade = $details->average_grade;

            $details->averageColor = ($details->averageGrade > 3.1 || $details->averageGrade == 0.0) ? 'text-danger' : '';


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

            if($details->average_grade > 3.1) {
                $details->average_grade = '5';
            } elseif ($details->final == 0.0) {
                $details->average_grade = '0.0';
            }
            // $details->midtermColor = ($details->midterm > 3.1) ? 'text-danger' : '';

            // $details->finalColor = ($details->final < 75) ? 'text-danger' : '';

        }

        return view('faculty_dash.grade.enrolled_student', compact('getList', 'schoolYear', 'semester', 'subject', 'subcode', 'class', 'info'));
    }
    public function getStudent(Request $request)
    {
        $user = Auth::user();

        session(['selected_school_year' => $request->schoolYear]);
        session(['selected_semester' => $request->semester]);
        $facultyUser = Auth::user();

        $schoolyr = Evaluation::all();
        $schoolYear = $request->input('schoolYear');
        $semester = $request->input('semester');

        // Fetch sections and subjects based on school year and semester
        $sections = ClassList::select('evaluation.school_year', 'evaluation.semester', 'class_list.class_code', 'class_list.subject', 'class_list.subject_code',
        DB::raw('COUNT(DISTINCT CASE WHEN grade_list.status = 1 THEN class_list.class_code ELSE NULL END) AS status_count'))
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->leftJoin('grade_list', 'class_list.cl_id', '=', 'grade_list.cl_id')
            ->where('class_list.faculty_id', $facultyUser->id_number)
            ->where('evaluation.school_year', $schoolYear)
            ->where('evaluation.semester', $semester)
            ->groupBy('evaluation.school_year', 'evaluation.semester', 'class_list.class_code', 'class_list.subject', 'class_list.subject_code')
            ->get();

        return view('faculty_dash.grade.reg_index', [
            'sections' => $sections,
            'schoolYr' => $schoolYear,
            'sems' => $semester,
        ], compact('schoolyr', 'user'));
    }



    public function fac_record_students(Request $request)
{
    $user = Auth::user();

    // get department based on logged-in faculty
    $dept = ClassList::where('faculty_id', $user->id_number)
        ->value('program');

    $filterYear = $request->input('year_level');
    $search     = $request->input('search');

    $query = ClassList::select(
            'id_no',
            'stud_lastname',
            'stud_firstname',
            'stud_middlename',
            DB::raw('MAX(year_level) as year_level')
        )
        ->where('program', $dept);

    if ($filterYear) {
        $query->where('year_level', $filterYear);
    }

    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('id_no', 'LIKE', "%{$search}%")
              ->orWhere('stud_lastname', 'LIKE', "%{$search}%")
              ->orWhere('stud_firstname', 'LIKE', "%{$search}%");
        });
    }

    $stud_list = $query
        ->groupBy('id_no', 'stud_lastname', 'stud_firstname', 'stud_middlename')
        ->orderBy('stud_lastname')
        ->get();

    if ($request->ajax()) {
        return response()->json($stud_list);
    }

    $yearLevels = ClassList::where('program', $dept)
        ->distinct()
        ->orderBy('year_level')
        ->pluck('year_level');

    return view(
        'faculty_dash.eval_grade.students_record',
        compact('stud_list', 'yearLevels', 'user', 'search', 'filterYear')
    );
}



public function fac_student_record($id)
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

    public function exportAllGrades(Request $request)
{
    try {
        $user = Auth::user();

        // 1. Get Department from class_list using faculty_id
        $dept = ClassList::where('faculty_id', $user->id_number)
            ->value('program');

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

        // 3. Fetch Grades with average calculation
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
                DB::raw('(COALESCE(grade_list.midterm, 0) + COALESCE(grade_list.final, 0)) / 2 AS average_calc')
            )
            ->join('class_list', 'grade_list.cl_id', '=', 'class_list.cl_id')
            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
            ->whereIn('class_list.id_no', $studentIds)
            ->where('grade_list.deploy', 1)
            ->orderBy('class_list.stud_lastname')
            ->get();

        // 4. Apply Pass / Fail / Dropped logic
        $data = $allGrades->map(function ($item) {
            $avg = $item->average_calc;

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
        return response()->json([
            'message' => $e->getMessage()
        ], 500);
    }
}



}
