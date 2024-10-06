<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ClassList;
use App\Models\Department;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Mail\UserCredentialsMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{

    public function store(Request $request)
    {
        try {
            // Validate the incoming request data
            $validatedData = $request->validate([
                'id_number' => 'required|unique:users,id_number',
                'user_type' => 'required|in:MIS,Guidance,Student,Faculty,Program Head',
            ]);

            // Check if the user type is "Student"
            if ($validatedData['user_type'] === 'Student') {

                // Check if a user with the same id_number already exists
                $existingUser = User::where('id_number', $validatedData['id_number'])->first();

                // Only process the student logic if it's the selected user type and the user doesn't exist
                if (!$existingUser) {

                    $randomPassword = Str::random(8);

                    // Retrieve the email address from the class_list table based on id_number
                    $emailAddress = DB::table('class_list')->where('id_no', $validatedData['id_number'])->value('email_add');

                    // Send the random password to the user via email
                    Mail::to($emailAddress)->send(new UserCredentialsMail($validatedData['id_number'], $randomPassword));

                    // Create a new User instance
                    $user = new User();
                    $user->id_number = $validatedData['id_number'];
                    $user->password = bcrypt($randomPassword);
                    $user->user_type = $validatedData['user_type'];
                    $user->save();

                    // Return with success message
                    return redirect()->back()->with('success', 'User added successfully. An email with the login credentials has been sent.');
                } else {
                    // If the user already exists, you may want to handle this case appropriately (e.g., show an error message)
                    return redirect()->back()->with('error', 'User with the same id_number already exists.');
                }

                } elseif ($validatedData['user_type'] === 'Program Head') {
                $request->validate([
                    'department' => 'required|string',
                ]);

                // Store the user in the users table
                $user = new User();
                $user->id_number = $validatedData['id_number'];
                $user->password = bcrypt($request->input('password')); // Assuming you have a password field in your request
                $user->user_type = $validatedData['user_type'];
                $user->save();

                // Store the program head's department in the departments table
                $department = new Department();
                $department->user_id = $user->id; // Assign the user_id to the department
                $department->department = $request->input('department');
                $department->save();

                // Return with success message
                return redirect()->back()->with('success', 'User (Program Head) added successfully.');
            }

            // Return with success message for non-student user types
            return redirect()->back()->with('success', 'User added successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: Please check your internet connection and try again later' . $e->getMessage());
        }
    }


    public function index()
    {
        $userIds = DB::table('users')->pluck('id_number');

        $users = DB::table('users')
        ->leftJoin('class_list', 'class_list.id_no', '=', 'users.id_number')
        ->leftJoin('department_head', 'department_head.user_id', '=', 'users.id')
        ->whereIn('users.id_number', $userIds)
        ->whereNull('users.deleted_at')
        ->where(function($query) {
            $query->where('users.user_type', 'Student')
                ->orWhere('users.user_type', 'Program Head');
        })
        ->select('users.id', 'users.id_number', 'class_list.stud_lastname', 'class_list.stud_firstname', 'users.user_type', 'department_head.dh_firstname', 'department_head.dh_lastname')
        ->groupBy('users.id', 'class_list.stud_lastname', 'class_list.stud_firstname', 'users.id_number', 'users.user_type', 'department_head.dh_firstname', 'department_head.dh_lastname')
        ->get();



        $dept = ClassList::select('program')->groupBy('program')->get();
        return view('components.user.user', compact('users', 'dept'));
    }

    public function changepass(Request $request)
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

    public function depchangepass(Request $request)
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


    public function admin_pass()
    {
        return view('components.profile.profile');
    }

    public function adminpass(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'newpassword' => 'required|confirmed|min:12',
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


        public function archive(Request $request, $userId)
        {

            $user = User::find($userId);

            if (!$user) {
                return redirect()->back()->with('error', 'User not found!');
            }

            $user->delete(); // Soft delete the criteria

            return redirect()->back()->with('success', 'User archived successfully!');
        }


        public function sendUserCredentialsEmail($id_number)
    {
        $user = User::select('class_list.email_add', 'users.id_number', 'class_list.id_no')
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


        public function sendCredentialsToAll()
    {
        $users = User::select('class_list.email_add', 'users.id_number', 'class_list.id_no')
        ->join('class_list', 'users.id_number', '=', 'class_list.id_no')
        ->groupBy('class_list.id_no', 'class_list.email_add')
        ->get();


        foreach ($users as $user) {
            $defaultPassword = '@occ_2003';
            Mail::to($user->email_add)->send(new UserCredentialsMail($user->id_number, $defaultPassword));
        }

        return redirect()->back()->with('success', 'Credentials sent to all users email.');
    }

        public function sendCredentialsToSelected(Request $request)
    {
        $selectedUserIds = $request->input('selectedUserIds');

        if (empty($selectedUserIds)) {
            return response()->json(['message' => 'No users selected']);
        }

        $users = User::select('class_list.email_add', 'users.id_number', 'class_list.id_no')
            ->join('class_list', 'users.id_number', '=', 'class_list.id_no')
            ->whereIn('users.id' , $selectedUserIds)
            ->groupBy('class_list.id_no', 'class_list.email_add')
            ->get();

        // dd($users);

        // Loop through selectedUserIds and send credentials to selected users
        foreach ($users as $user) {

            $defaultPassword = '@occ_2003';
            Mail::to($user->email_add)->send(new UserCredentialsMail($user->id_number, $defaultPassword));
        }

        return response()->json(['message' => 'Credentials sent successfully']);
    }

    public function mis_pass()
    {
        return view('mis-dash.profile');
    }

    public function mispass(Request $request)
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

    public function reg_pass()
    {
        return view('registrar_dash.profile.profile');
    }

    public function regpass(Request $request)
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

}
