<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SvaraController extends Controller
{
 public function store(Request $request)
{
    // 1) Validate request
    $validated = $request->validate([
        'state'          => 'required|string',
        'city'           => 'required|string',
        'area'       => 'required|string',          // area
        'timetable'      => '',
        'first_name'     => 'required|string|max:100',
        'last_name'      => 'required|string|max:100',
        'phone'          => 'required|string|max:20',
        'email'          => 'required|email',
        'dob'            => 'nullable|date',
        'age'            => 'nullable|integer',
        'address'        => 'nullable|string',
        'mother_name'    => 'nullable|string',
        'father_name'    => 'nullable|string',
        'interest_music' => 'required|string',
        'enquiry_date'   => 'nullable|date',
        'rent_buy'       => 'nullable|string',
        'subject'        => 'nullable|string',
        'message'        => 'nullable|string',
        'enquiry_category' => 'nullable|string',
        'demo_taken'       => 'nullable|string',
        'follow_date'      => 'nullable|date',
        'next_date'        => 'nullable|date',
        'source'           => 'nullable|string',
    ]);
    
    
     // 1) build base username: firstname.lastname@svaramusical.in
    $first = Str::slug($validated['first_name'], '');
    $last  = Str::slug($validated['last_name'], '');
    $baseUser = strtolower($first . '.' . $last);

    $domain = '@svaramusical.in';
    $username = $baseUser . $domain;

   

        $plainPassword = $baseUser  . $domain;
       

    // 2) Build data (like buildSvaraEnquiryData)
    $enquiry_date_insert = $validated['enquiry_date'] ?? \Carbon\Carbon::now()->toDateString();

    $data = [];
    $data['affiliate_id']   = '2834'; // fixed for Svara
    $data['name']           = $validated['first_name'];
    $data['l_name']         = $validated['last_name'];

    $data['state']          = $validated['state'];
    $data['city']           = $validated['city'];
    $data['location']       = $validated['area'];

    $data['email']          = $validated['email'];
    $data['login_email']    = $validated['email'];
    $data['login_password']    = $plainPassword;
    $data['phone']          = $validated['phone'];

    $data['dob']            = $validated['dob'] ?? null;
    $data['address']        = $validated['address'] ?? null;
    $data['mother_name']    = $validated['mother_name'] ?? null;
    $data['father_name']    = $validated['father_name'] ?? null;
    $data['subject']        = $validated['interest_music'];
    // $data['rent_buy']       = $validated['rent_buy'] ?? null;

    $data['enquiry_date']   = $enquiry_date_insert;

    $data['message']        = $validated['message'] ?? null;

    $data['source']         = $validated['source'] ?? 'Web Form';
    $data['status']         = 'NEW';

    // 3) Insert enquiry
    $enquiryId = DB::table('app_program_enquiries')->insertGetId($data);

   


    // 6) Return JSON for Ajax
    return response()->json([
        'success' => 'success',
        'id'      => $enquiryId,
    ]);
}

}
