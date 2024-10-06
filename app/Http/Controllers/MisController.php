<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ClassList;
use App\Models\Department;
use App\Models\Evaluation;
use App\Models\Guidance;
use App\Models\Mis;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Mail\UserCredentialsMail;
use App\Mail\FacultyCredentialMail;
use App\Mail\DepartmentCredentialMail;
use Illuminate\Support\Facades\Mail;

class MisController extends Controller
{
    public function store(Request $request)
{
    try {
        // Validate the common fields
        $validatedData = $request->validate([
            'id_number' => 'required|unique:users,id_number',
            'user_type' => 'required|in:Guidance,Student,Faculty,Program Head',
            'password' => 'required|string|min:6', // Assuming a password field is required
        ]);

        // Conditionally validate department and email for Program Head
        if ($request->input('user_type') === 'Program Head') {
            $request->validate([
                'department' => 'required|string',
                'email' => 'required|email',
            ]);
        }

        // Create a new user instance
        $user = new User();
        $user->id_number = $validatedData['id_number'];
        $user->password = bcrypt($request->input('password'));
        $user->user_type = $validatedData['user_type'];

        // Save the user data
        $user->save();

        // Check if the user type is "Program Head"
        if ($validatedData['user_type'] === 'Program Head') {
            // Store the program head's department in the departments table
            $department = new Department();
            $department->user_id = $user->id; // Assign the user_id to the department
            $department->department = $request->input('department');
            $department->email = $request->input('email');
            $department->save();

            Mail::to($department->email)->send(new DepartmentCredentialMail($user->id_number, $request->input('password')));
        }

        if ($validatedData['user_type'] === 'Guidance') {
            // Store the program head's department in the departments table
            $guidance = new Guidance();
            $guidance->user_id = $user->id; // Assign the user_id to the department
            $guidance->save();
        }

        // Return with success message
        return redirect()->back()->with('success', 'User added successfully.');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error: Please check your internet connection and try again later. ' . $e->getMessage());
    }
}


    public function index()
    {
        $user = Auth::user();
        $userIds = DB::table('users')->pluck('id_number');

        $guidanceQuery = DB::table('guidance')
            ->select(DB::raw("NULL AS id, gc_lastname AS lastname, gc_firstname AS firstname, 'Guidance' AS user_type, users.id_number AS id_number, users.pass_stats"))
            ->join('users', 'guidance.user_id', '=', 'users.id')
            ->whereNull('users.deleted_at');

        $misQuery = DB::table('mis')
            ->select(DB::raw("NULL AS id, mis_lastname AS lastname, mis_firstname AS firstname, 'MIS' AS user_type, users.id_number AS id_number, users.pass_stats"))
            ->join('users', 'mis.user_id', '=', 'users.id')
            ->whereNull('users.deleted_at');

        $registrarQuery = DB::table('registrar')
            ->select(DB::raw("NULL AS id, reg_lastname AS lastname, reg_firstname AS firstname, 'Registrar' AS user_type, users.id_number AS id_number, users.pass_stats"))
            ->join('users', 'registrar.user_id', '=', 'users.id')
            ->whereNull('users.deleted_at');

        $studentQuery = DB::table('class_list')
            ->select(DB::raw("NULL AS id, class_list.stud_lastname AS lastname, class_list.stud_firstname AS firstname, 'Student' AS user_type, users.id_number AS id_number, users.pass_stats"))
            ->join('users', 'class_list.id_no', '=', 'users.id_number')
            ->where('users.user_type', '=', 'Student')
            ->whereNull('users.deleted_at');

        $facultyQuery = DB::table('class_list')
            ->select(DB::raw("NULL AS id, faculty AS lastname, faculty AS firstname, 'Faculty' AS user_type, MAX(users.id_number) AS id_number, MAX(users.pass_stats) AS pass_stats"))
            ->join('users', 'class_list.faculty_id', '=', 'users.id')
            ->groupBy('faculty', 'users.pass_stats')
            ->whereNull('users.deleted_at');

        $departmentHeadQuery = DB::table('department_head')
            ->select(DB::raw("department_head.user_id AS id, dh_lastname AS lastname, dh_firstname AS firstname, 'Department Head' AS user_type, MAX(users.id_number) AS id_number, MAX(users.pass_stats) AS pass_stats"))
            ->join('users', 'department_head.user_id', '=', 'users.id')
            ->groupBy('department_head.user_id', 'dh_lastname', 'dh_firstname', 'users.pass_stats')
            ->whereNull('users.deleted_at');


        $users = $guidanceQuery
            ->union($misQuery)
            ->union($registrarQuery)
            ->union($studentQuery)
            ->union($facultyQuery)
            ->union($departmentHeadQuery)
            ->get();

        // Sort the users collection by user_type
        $users = $users->sortBy('user_type');

        $dept = ClassList::select('program')->groupBy('program')->get();
        return view('mis-dash.user.user', compact('users', 'dept', 'user'));
    }


        public function archive(Request $request, $userId)
        {

            $user = User::find($userId);

            if (!$user) {
                return redirect()->back()->with('error', 'User not found!');
            }

            $user->delete(); // Soft delete the criteria

            return redirect()->back()->with('success', 'User archived successfully!');
        }

        public function mis_index()
    {
        // Retrieve the mis associated with the authenticated user
        $user = Auth()->user();
        $mis = $user->mis;


        // Pass the $mis variable to the view
        return view('mis-dash.profile', compact('mis'));
        }

        public function update(Request $request, $userId)
        {
            // Validate the incoming request data
            $validatedData = $request->validate([
                'id_number' => 'required|unique:users,id_number',
                'user_type' => 'required|in:Admin,Student,VPAA,Program Head',
            ]);

            // Find the curriculum by ID
            $user = User::find($userId);

            if (!$user) {
                return redirect()->back()->with('error', 'User not found!');
            }

            // Update the curriculum attributes
            $user->id_number = $validatedData['id_number'];
            $user->user_type = $validatedData['user_type'];
            $user->save();

            return response()->json(['message' => 'User updated successfully!']);
        }


        public function studList(Request $request)
        {

            $user = Auth::user();
            $schoolyr = Evaluation::all();

            $students = [];
            $courses = DB::table('class_list')->distinct()->pluck('program');

            $schoolYear = session('selected_school_year');
            $semester = session('selected_semester');
            // Get filter parameters from the request
            $course = $request->input('course');


            $students = ClassList::join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
                ->select('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_middlename', 'class_list.stud_lastname', 'class_list.email_add', 'class_list.program')
                ->where('evaluation.school_year', $schoolYear)
                ->where('evaluation.semester', $semester);

            // Apply filters if provided
            if ($course) {
                $students->where('program', $course);
            }

            $students->groupBy('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_middlename', 'class_list.stud_lastname', 'class_list.email_add', 'class_list.program')
                ->orderBy('class_list.stud_lastname', 'ASC');

            $students = $students->get();

            return view('mis-dash.user.mis_stud', ['students' => $students,
            'schoolYear' => $schoolYear,
            'semester' => $semester], compact('students', 'courses', 'user', 'schoolyr'));
            }

            public function studListpost(Request $request)
        {

            $user = Auth::user();
            session(['selected_school_year' => $request->schoolYear]);
            session(['selected_semester' => $request->semester]);

            $schoolyr = Evaluation::select('school_year', 'semester')->groupBy('school_year', 'semester')->get();
            $schoolYear = $request->input('schoolYear');
            $semester = $request->input('semester');
            $courses = DB::table('class_list')->distinct()->pluck('program');

            // Get filter parameters from the request
            $course = $request->input('course');

            $students = ClassList::join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
                ->select('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_middlename', 'class_list.stud_lastname', 'class_list.email_add', 'class_list.program')
                ->where('evaluation.school_year', $schoolYear)
                ->where('evaluation.semester', $semester);

            // Apply filters if provided
            if ($course) {
                $students->where('program', $course);
            }

            $students->groupBy('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_middlename', 'class_list.stud_lastname', 'class_list.email_add', 'class_list.program')
                ->orderBy('class_list.stud_lastname', 'ASC');

            $students = $students->get();

            return view('mis-dash.user.mis_stud',
            ['students' => $students,
            'schoolYear' => $schoolYear,
            'semester' => $semester,]
            , compact('students', 'courses', 'user', 'schoolyr'));
            }

            public function delete(Request $request)
            {
                $studentId = $request->input('id');

                try {
                    $students = ClassList::where('id_no', $studentId)->get();
                        foreach ($students as $student) {
                            $student->delete();
                        }
                    return response()->json(['message' => 'Student and associated details deleted successfully'], 200);
                } catch (\Exception $e) {
                    return response()->json(['message' => 'Error deleting student and associated details'], 500);
                }
            }


            public function mis_update(Request $request, $stud_id)
            {
                // Validate the incoming request data
                $validatedData = $request->validate([
                    'id_no' => 'required',
                    'stud_firstname' => 'required',
                    'stud_middlename' => 'nullable',
                    'stud_lastname' => 'required',
                    'email_add' => 'required|email',
                ]);

                // Find all students with the same id_no
                $students = ClassList::where('id_no', $stud_id)->get();

                if ($students->isEmpty()) {
                    return response()->json(['error' => 'Students not found'], 404);
                }

                // Determine if the email has been updated
                $emailUpdated = $validatedData['email_add'] !== $students->first()->email_add;

                // Generate a random password
                $randomPassword = Str::random(8);

                // Initialize a flag to track if the email has been sent
                $emailSent = false;

                // Send email only once to each unique email address
                foreach ($students as $student) {
                    // Update each student's attributes
                    $student->id_no = $validatedData['id_no'];
                    $student->stud_firstname = $validatedData['stud_firstname'];
                    $student->stud_middlename = $validatedData['stud_middlename'];
                    $student->stud_lastname = $validatedData['stud_lastname'];

                    // Only update the email if it has changed
                    if ($emailUpdated) {
                        $student->email_add = $validatedData['email_add'];
                    }

                    $student->save();

                    // Check if user already exists
                    $existingUser = User::where('id_number', $stud_id)->first();

                    if (!$existingUser) {
                        // If user doesn't exist, create a new one
                        $user = User::create([
                            'id_number' => $stud_id,
                            'password' => bcrypt($randomPassword),
                            'user_type' => 'Student',
                        ]);
                    } else {
                        // If user already exists, update the password
                        $existingUser->password = bcrypt($randomPassword);
                        $existingUser->save();
                    }

                    // Send email with user credentials if the email has been updated and not sent yet
                    if ($emailUpdated && !$emailSent) {
                        Mail::to($validatedData['email_add'])->send(new UserCredentialsMail($stud_id, $randomPassword));
                        $emailSent = true; // Set the flag to true after sending the email
                    }
                }

                return response()->json(['message' => 'Student Details updated successfully!']);
            }


    public function sendUserCredentialsEmail($id_number)
{
    $user = User::select('class_list.email_add', 'users.id_number', 'class_list.id_no', 'users.lastname', 'users.firstname', 'users.user_type')
        ->join('class_list', 'users.id_number', '=', 'class_list.id_no')
        ->where('class_list.id_no', $id_number)
        ->first();

    if ($user) {
        $defaultPassword = '@occ_2003';

        Mail::to($user->email_add)->send(new UserCredentialsMail($user->id_no, $defaultPassword));

        return response()->json(['message' => 'Email sent successfully']);
    } else {
        return response()->json(['message' => 'User not found'], 404);
    }
}


    public function facList(Request $request)
    {

        $user = Auth::user();

        $faculty = ClassList::join('evaluation', 'class_list.evaluation_id','=' , 'evaluation.evaluation_id')
            ->select('class_list.faculty_id', 'class_list.faculty', 'class_list.faculty_email')
            ->groupBy('class_list.faculty_id', 'class_list.faculty', 'class_list.faculty_email')
            ->orderBy('class_list.faculty', 'ASC')
            ->get();

        return view('mis-dash.user.mis_faculty', compact('faculty', 'user'));
    }


    public function fac_update(Request $request, $fac_id)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'faculty_id' => 'required',
        'faculty' => 'required',
        'faculty_email' => 'required|email',
    ]);

    // Find all faculty with the same faculty_id
    $faculty = ClassList::where('faculty_id', $fac_id)->get();

    if ($faculty->isEmpty()) {
        return response()->json(['error' => 'Faculty not found'], 404);
    }

    // Determine if the email has been updated
    $emailUpdated = $validatedData['faculty_email'] !== $faculty->first()->faculty_email;

    // Generate a random password
    $randomPassword = Str::random(8);

    // Initialize a flag to track if the email has been sent
    $emailSent = false;

    foreach ($faculty as $fac) {
        // Update each faculty's attributes
        $fac->faculty_id = $validatedData['faculty_id'];
        $fac->faculty = $validatedData['faculty'];

        // Only update the email if it has changed
        if ($emailUpdated) {
            $fac->faculty_email = $validatedData['faculty_email'];
        }

        $fac->save();

        // Check if user already exists
        $existingUser = User::where('id_number', $fac_id)->first();

        if (!$existingUser) {
            // If user doesn't exist, create a new one
            $user = User::create([
                'id_number' => $fac_id,
                'password' => bcrypt($randomPassword),
                'user_type' => 'Faculty',
            ]);
        } else {
            // If user already exists, update the password
            $existingUser->password = bcrypt($randomPassword);
            $existingUser->save();
        }

        // Send email with user credentials if the email has been updated and not sent yet
        if ($emailUpdated && !$emailSent) {
            Mail::to($validatedData['faculty_email'])->send(new FacultyCredentialMail($fac_id, $randomPassword));
            $emailSent = true; // Set the flag to true after sending the email
        }
    }

    return response()->json(['message' => 'Faculty Details updated successfully!']);
}


}
