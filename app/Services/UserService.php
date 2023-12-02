<?php

// app/Services/UserService.php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserCredentialsMail;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function storeUser($idNumber)
    {
        // Ensure $idNumber is not null before proceeding
        if ($idNumber === null) {
            // Handle the case where $idNumber is null (e.g., log an error)
            return;
        }

        // Generate a random password
        $randomPassword = Str::random(8);
    
        // Retrieve the email address from the class_list table based on id_number
        $emailAddress = DB::table('class_list')->where('id_no', $idNumber)->value('email_add');
    
        // Create a new User instance
        $user = new User();
        $user->id_number = $idNumber;
        $user->password = bcrypt($randomPassword); // Hash the password
        $user->user_type = 'Student'; // Set user type to 'Student'
        $user->save();
    
        // Send the random password to the user via email
        if ($emailAddress) {
            Mail::to($emailAddress)->send(new UserCredentialsMail($idNumber, $randomPassword));
        }
    }
    
}



?>