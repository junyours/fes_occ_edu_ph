<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ClassList;
use App\Models\Department;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Support\Str;

class UserController extends Controller
{

    public function store(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'id_number' => 'required|unique:users,id_number',
        'user_type' => 'required|in:Admin,Student,VPAA,Program Head',
        'password' => 'required|string|min:6',
    ]);

    $hashedPassword = bcrypt($validatedData['password']);

    // Create a new User instance
    $user = new User();
    $user->id_number = $validatedData['id_number'];
    $user->password = $hashedPassword;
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
    $users = User::where('user_type', 'Student')
    ->orWhere('user_type', 'Program Head')
    ->get();

    $dept = ClassList::select('program')->groupBy('program')->get();
    return view('components.user.user', compact('users', 'dept'));
}

    public function changepass(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'newpassword' => 'required|confirmed|min:6',
        ]);
    
        $user = Auth::user();
    
        if (Hash::check($request->input('current_password'), $user->password)) {
            $user->update([
                'password' => Hash::make($request->input('newpassword')),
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
            'newpassword' => 'required|confirmed|min:6',
        ]);
    
        $user = Auth::user();
    
        if (Hash::check($request->input('current_password'), $user->password)) {
            $user->update([
                'password' => Hash::make($request->input('newpassword')),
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


}
