<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guidance;

use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Sentiment\Analyzer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use DB;

class GuidanceController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $guidance = $user->guidance;

        return view('components.profile.profile', compact('guidance'));
    }

    public function update(Request $request)
    {

         
        $gc = Auth::user()->guidance;

        // Validate the form data
        $request->validate([
            'gc_firstname' => 'required|string|max:255',
            'gc_middlename' => 'nullable|string|max:255',
            'gc_lastname' => 'required|string|max:255',
        ]);


        // Update other information
        $gc->gc_firstname = $request->input('gc_firstname');
        $gc->gc_middlename = $request->input('gc_middlename');
        $gc->gc_lastname = $request->input('gc_lastname');

        $gc->save();

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
}
