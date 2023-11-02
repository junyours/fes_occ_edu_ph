<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ClassList; 

class SMSController extends Controller
{

public function sendSmsToUser(Request $request, $id_number)
{
    $user = User::where('id_number', $id_number)->first();

    if ($user) {
        $classInfo = ClassList::where('id_no', $id_number)->first();

        if ($classInfo) {
            $contactNo = $classInfo->contact_no;

            if ($contactNo) {
                $twilio = new Client(config('services.twilio.account_sid'), config('services.twilio.auth_token'));

                $messageBody = "ID Number: " . $user->id_number . ", Password: " . $user->password;

                $twilio->messages->create(
                    $contactNo,
                    [
                        'from' => config('services.twilio.from'),
                        'body' => $messageBody,
                    ]
                );

                return "SMS sent successfully!";
            } else {
                return "Contact number not found in class list.";
            }
        } else {
            return "User's class information not found in the 'class_list' table.";
        }
    } else {
        return "User not found in the 'users' table.";
    }
}

}
