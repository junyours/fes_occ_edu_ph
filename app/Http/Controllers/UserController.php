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
// use Illuminate\Support\Str;

class UserController extends Controller
{

    public function store(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'id_number' => 'required|unique:users,id_number',
        'user_type' => 'required|in:Admin,Student,VPAA,Program Head',
    ]);

    // Set the default password for the "Student" user type
    $defaultPassword = $validatedData['user_type'] === 'Student' ? bcrypt('@occ_2003') : bcrypt($request->input('password'));

    // Create a new User instance
    $user = new User();
    $user->id_number = $validatedData['id_number'];
    $user->password = $defaultPassword; // Set the default password here
    $user->user_type = $validatedData['user_type'];
    $user->save();

    // Check if the user type is "Program Head"
    if ($validatedData['user_type'] === 'Program Head') {
        $request->validate([
            'department' => 'required|string',
        ]);

        // Create a new Department instance
        $department = new Department();
        $department->user_id = $user->id;
        $department->department = $request->input('department');
        $department->save();
    }

    return redirect()->back()->with('success', 'User added successfully');
}


    public function index()
{
    $user = User::all();
    $users = User::where('user_type', 'Student')
    ->orWhere('user_type', 'Program Head')
    ->get();

    $dept = ClassList::select('program')->groupBy('program')->get();
    return view('components.user.user', compact('users', 'dept', 'user'));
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
    
            return redirect()->route('profile.index')->with('success', 'Password changed successfully.');
        } else {
            return redirect()->route('profile.index')->with('error', 'Current password is incorrect.');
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
    
            return redirect()->route('profile.department')->with('success', 'Password changed successfully.');
        } else {
            return redirect()->route('profile.department')->with('error', 'Current password is incorrect.');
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



}
