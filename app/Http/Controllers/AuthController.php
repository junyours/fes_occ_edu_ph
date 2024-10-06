<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class AuthController extends Controller
{
    function login(){
        return view('auth.login');
    }

    // function registration(){
    //     return view('auth.registration');
    // }

    function loginPost(Request $request){
        $request->validate([
            'id_number' => 'required',
            'password' => 'required'
        ]);
    
        $credentials = $request->only('id_number', 'password');
        
        if(Auth::attempt($credentials)){
            $user = Auth::user();
            
            // Check user type and redirect accordingly
            switch ($user->user_type) {
                case 'Guidance':
                    return redirect()->intended(route('admin.dashboard'));
                case 'Student':
                    return redirect()->intended(route('student.dashboard'));
                case 'Program Head':
                    return redirect()->intended(route('ph.dashboard'));
                case 'Faculty':
                    return redirect()->intended(route('fac.dashboard'));
                case 'Registrar':
                    return redirect()->intended(route('reg.dashboard'));
                case 'MIS':
                    return redirect()->intended(route('mis.dashboard'));
                default:
                    return redirect(route('login'))->with("error", "Unknown user type");
            }
        }
        
        return redirect(route('login'))->with("error", "Login Details are not valid");
    }
    
    // function registrationPost(Request $request){
    //     $request->validate([
    //         'name'=>'required',
    //         'email'=>'required|email|unique:users',
    //         'password'=>'required'
    //     ]);

    //     $data['name'] = $request->name;
    //     $data['email'] = $request->email;
    //     $data['password'] = Hash::make($request->password);
    //     $user = User::create($data);
    //     if(!$user){
    //         return redirect(route('registration'))->with("error", "Registration failed, try again.");
    //     }
    //     return redirect(route('login'))->with("success", "Registration successful");
    // }

    public function logout(Request $request)
    {
        // Flush the session data.
        Session::flush();

        // Logout the currently logged-in user.
        Auth::logout();

        // Redirect the user to the login page.
        return redirect()->route('login');
    }

    function forgot()
    {
        return view('auth.forgot');
    }

    public function updatePassword(Request $request)
    {
        // Validate request data
        $request->validate([
            'id_number' => 'required|exists:users,id_number', // Assuming 'users' table and 'id_number' column
            'new_password' => 'required|min:12|confirmed', // Assuming confirmation field is 'confirm_password'
        ]);

        // Find user by ID number
        $user = User::where('id_number', $request->id_number)->first();

        // Update user's password
        $user->password = Hash::make($request->new_password);
        $user->save();

        // Redirect back with success message
        return redirect()->back()->with('success', 'Password updated successfully.');
    }

}
