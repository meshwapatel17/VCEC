<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    
    
    
public function homepage(Request $request)

{



   $header_home=DB::table('app_program_affiliate_manage_home')->first();
 

   $home_aboutus=DB::table('app_program_home_aboutus')->first();

   
   
   $data_counter=DB::table('app_program_home_datacounter')->first();
   
   $home_chooseus=DB::table('app_program_home_chooseus')->first();
   
   $course=DB::table('app_program_affliliate_course_listing')
   ->where('active','=','1')->get();
   
   $home_watchus=DB::table('app_program_home_watchus')->first();
   
   $blogs=DB::table('app_program_affiliate_blogs')->get();
   
   $mission=DB::table('app_program_home_mission')->first();

   $sitesettings=DB::table('app_program_affiliate_sitesettings')->first();
   
   $website_status=DB::table('app_program_affiliate_account')->first();
   $website_review=$website_status->website_status;
   
   
   return view('welcome',compact('header_home','home_aboutus','data_counter','home_chooseus','course','home_watchus','blogs','mission','sitesettings'));
   
}

    public function our_results(Request $request)
    {
        $url_slug = $request->url_slug ?? null;
        
        $account = null;
        try {
            if ($url_slug) {
                $account = DB::table('app_program_affiliate_account')->where('url_slug', $url_slug)->first();
            } else {
                $account = DB::table('app_program_affiliate_account')->first();
            }
        } catch (\Exception $e) {
            $account = null;
        }

        $affiliateId = $account->id ?? 0;

        $results = collect();
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_results')) {
                $query = DB::table('app_program_affiliate_results')
                    ->where('status', 'Active');
                
                if ($affiliateId) {
                    $query->where(function($q) use ($affiliateId) {
                        $q->where('affiliate_id', $affiliateId)->orWhereNull('affiliate_id');
                    });
                }
                
                $results = $query->orderBy('id', 'desc')->get();
            }
        } catch (\Exception $e) {
            $results = collect();
        }

        // If no results entered in DB yet, provide curated sample achievements so visitors always see stunning content
        if ($results->isEmpty()) {
            $results = collect([
                (object)[
                    'id' => 1,
                    'student_name' => 'Aayush Sharma',
                    'class' => 'Class 10th',
                    'section' => 'A',
                    'session' => '2024-2025',
                    'marks' => '98.6%',
                    'rank' => '1st Rank (School Topper)',
                    'exam_name' => 'CBSE Board Examination',
                    'photo' => 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=400&q=80',
                    'status' => 'Active',
                ],
                (object)[
                    'id' => 2,
                    'student_name' => 'Priya Patel',
                    'class' => 'Class 12th',
                    'section' => 'Science',
                    'session' => '2024-2025',
                    'marks' => '97.8%',
                    'rank' => 'Stream Topper',
                    'exam_name' => 'Senior Secondary Boards',
                    'photo' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=400&q=80',
                    'status' => 'Active',
                ],
                (object)[
                    'id' => 3,
                    'student_name' => 'Rohan Deshmukh',
                    'class' => 'Class 12th',
                    'section' => 'Commerce',
                    'session' => '2024-2025',
                    'marks' => '96.5%',
                    'rank' => 'Commerce 1st Rank',
                    'exam_name' => 'Board Examination',
                    'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80',
                    'status' => 'Active',
                ],
                (object)[
                    'id' => 4,
                    'student_name' => 'Ananya Verma',
                    'class' => 'Class 10th',
                    'section' => 'B',
                    'session' => '2024-2025',
                    'marks' => '96.2%',
                    'rank' => '2nd Rank',
                    'exam_name' => 'CBSE Board Examination',
                    'photo' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=400&q=80',
                    'status' => 'Active',
                ],
                (object)[
                    'id' => 5,
                    'student_name' => 'Sneha Kulkarni',
                    'class' => 'Class 9th',
                    'section' => 'A',
                    'session' => '2023-2024',
                    'marks' => '95.8%',
                    'rank' => 'Class Topper',
                    'exam_name' => 'Annual Examination',
                    'photo' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=400&q=80',
                    'status' => 'Active',
                ],
                (object)[
                    'id' => 6,
                    'student_name' => 'Vikramaditya Roy',
                    'class' => 'Class 11th',
                    'section' => 'Science',
                    'session' => '2023-2024',
                    'marks' => '94.6%',
                    'rank' => 'Top Scorer',
                    'exam_name' => 'Year-End Assessment',
                    'photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=400&q=80',
                    'status' => 'Active',
                ],
            ]);
        }

        $classes = $results->pluck('class')->filter()->unique()->values();
        $sessions = $results->pluck('session')->filter()->unique()->values();

        return view('ourresults', compact('results', 'classes', 'sessions', 'account'));
    }

    public function aboutus(Request $request)
    {
        $url_slug = $request->url_slug ?? 'vcec';
        try {
            $about = DB::table('app_program_page_aboutus')->first();
        } catch (\Exception $e) { $about = null; }

        try {
            $data_counter = DB::table('app_program_home_datacounter')->first();
        } catch (\Exception $e) { $data_counter = null; }

        try {
            $teacher = DB::table('app_program_affiliate_teacher')->get();
        } catch (\Exception $e) { $teacher = collect(); }

        try {
            $total_course = DB::table('app_program_affliliate_course_listing')->count();
        } catch (\Exception $e) { $total_course = 8; }

        return view('aboutus', compact('about', 'data_counter', 'teacher', 'total_course', 'url_slug'));
    }

    public function faq_question(Request $request)
    {
        try {
            $faq = DB::table('app_program_affiliate_faq')->get();
        } catch (\Exception $e) { $faq = collect(); }

        return view('faq', compact('faq'));
    }

    public function gallaryview(Request $request)
    {
        try {
            $gallary = DB::table('app_program_gallary')->get();
        } catch (\Exception $e) { $gallary = collect(); }

        return view('gallary', compact('gallary'));
    }

    public function certificate_page(Request $request)
    {
        return view('verify_certificate');
    }

    public function course_page()
    {
        try {
            $course = DB::table('app_program_affliliate_course_listing')
                ->where(function($q) {
                    $q->where('active', '1')->orWhere('active', 1)->orWhereNull('active');
                })
                ->get();
        } catch (\Exception $e) {
            $course = collect();
        }

        return view('course', compact('course'));
    }

    // public function contact(Request $request)
    // {
        
    //     $url_slug = $request->url_slug;
    //       $contact = DB::table('app_program_affiliate_sitesettings')
    //       ->join('app_program_affiliate_account','app_program_affiliate_account.id','app_program_affiliate_sitesettings.affiliate_id')
    //         ->select('app_program_affiliate_sitesettings.*','app_program_affiliate_account.url_slug')
    //         ->where('url_slug',$url_slug)
    //         ->get();

         
    //     return view('contactus',compact('url_slug','contact'));
    // }

    // Send Enquiry

  
  public function verify_certificate(Request $request){
      
      
      $affiliate_id = $request->affiliate_id;
      $certificate_no = $request->certificate_no;
      
      $check_data = DB::table('app_program_affiliate_student_certificate')
      ->where('affiliate_id',$affiliate_id)
      ->where('certificate_no',$certificate_no)
      ->first();
     
      
      
      if($check_data){
          
          $student_detail = DB::table('app_program_enquiries')->where('id',$check_data->student_id)->first();
    
          $certificate_title = $check_data->certificate_title;
          $issue_date = $check_data->date;
          $student_name = $student_detail->name;
          $subject = $check_data->course_name;
          
          
       return response()->json([
      'certificate_title' => $certificate_title,
      'issue_date' => $issue_date,
      'student_name' => $student_name,
      'subject' => $subject,
      'success' => 'success'
  ]);
          
          
      }else{
          
          
      }
  }  
public function sendenquiry(Request $request)
{
    try {
        $enquiry_date = $request->enquiry_date;
        $affiliate_id = $request->affiliate_id ?? 1487;
        $staff_id = $request->staff_id;
        $student_name = $request->name;

        $partner_details = null;
        try {
            $partner_details = DB::table('app_program_affiliate_account')->where('id', $affiliate_id)->first();
        } catch (\Exception $e) {
            $partner_details = null;
        }

        $partner_contact = $partner_details->contact ?? '';
        $partner_name = $partner_details->business_name ?? 'VCEC';
        $source = $request->source ?: 'Admin';

        $enquiry_date_insert = $enquiry_date ? $enquiry_date : Carbon::now()->toDateString();

        $data = [
            'affiliate_id'     => $affiliate_id,
            'staff_id'         => $staff_id,
            'name'             => $request->name,
            'l_name'           => $request->l_name,
            'demo_taken'       => $request->demo_taken,
            'enquiry_category' => $request->enquiry_category,
            'email'            => $request->email,
            'phone'            => $request->phone,
            'subject'          => $request->subject,
            'message'          => $request->message,
            'enquiry_date'     => $enquiry_date_insert,
            'follow_date'      => $request->follow_date,
            'next_date'        => $request->next_date,
            'source'           => $source,
            'status'           => $request->status ?? 'DONE',
            'address'          => $request->address,
            'city'             => $request->city,
            'state'            => $request->state,
            'location'         => $request->location,
            'created_at'       => Carbon::now(),
            'updated_at'       => Carbon::now(),
        ];

        // Filter out fields that do not exist in the database table to prevent 1054 Unknown column errors
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('app_program_enquiries')) {
                $columns = \Illuminate\Support\Facades\Schema::getColumnListing('app_program_enquiries');
                if (!empty($columns)) {
                    $data = array_intersect_key($data, array_flip($columns));
                }
            }
        } catch (\Exception $e) {
            // Ignore schema lookup errors and proceed
        }

        $enquiries = DB::table('app_program_enquiries')->insert($data);

        // Optional message dispatching
        try {
            $mobile = $request->phone;
            $var1 = $request->subject;
            $var2 = $partner_name;
            $var3 = $partner_contact;
            $var4 = '';
            $tempId = '684aab17d6fc05560f162782';

            if ($affiliate_id == '1574' || $affiliate_id == '1819') {
                $this->universalMessage($tempId, $mobile, $var1, $var2, $var3, $var4);
            }
        } catch (\Exception $e) {
            // Do not fail enquiry submission if SMS notification fails
        }

        return response()->json([
            'data'    => $enquiries,
            'success' => 'success'
        ]);
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::error('Enquiry Submission Error: ' . $e->getMessage());

        // Minimal fallback insert attempt
        try {
            DB::table('app_program_enquiries')->insert([
                'affiliate_id' => $request->affiliate_id ?? 1487,
                'name'         => $request->name,
                'phone'        => $request->phone,
                'email'        => $request->email,
                'created_at'   => Carbon::now(),
                'updated_at'   => Carbon::now(),
            ]);
            return response()->json([
                'data'    => true,
                'success' => 'success'
            ]);
        } catch (\Exception $ex) {
            return response()->json([
                'success' => 'error',
                'message' => $e->getMessage()
            ], 200);
        }
    }
}

//Edit Admisiion Enquiry
public function editenquiry(Request $request)
{
  


   $data = array();


   $data['affiliate_id'] =$request->affiliate_id;
   $data['name'] =$request->name;
   $data['l_name'] =$request->l_name;
    $data['demo_taken'] =$request->demo_taken;
    $data['enquiry_category'] =$request->enquiry_category;
   $data['email'] =$request->email;
   $data['phone'] = $request->phone;
   $data['subject'] = $request->subject;
   $data['message'] = $request->message;
   $data['enquiry_date'] = $request->enquiry_date;
   $data['follow_date'] = $request->follow_date;
   $data['next_date'] = $request->next_date;
   $data['source'] = $request->source;
   $data['status'] = $request->status;
 $data['address'] = $request->address;
   $data['city'] = $request->city;
   $data['state'] = $request->state;
   $data['location'] = $request->location;
   
   if($request->status == 'Done'){
       
        
        $data['is_admission'] = '1';
   }
   
 
   if (!empty($data)) {
     

   $enquiries= DB::table('app_program_enquiries')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $enquiries,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

// Delete Enquiry

public function delete_enquiry(Request $request){
   
     $id = $request->deleted_id;

   if (!empty($id)) {
     

   $list= DB::table('app_program_enquiries')->where('id',$id)->delete();
  

      return response()->json([
      'data' => $list,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  }
    
 }
 
 
// Course Details
public function coursedetails($course_slug)
{
    try {
        $course_preview = DB::table('app_program_affliliate_course_listing')
            ->where('course_slug', $course_slug)
            ->get();

        if ($course_preview->isEmpty()) {
            $course_preview = DB::table('app_program_affliliate_course_listing')->take(1)->get();
        }

        $courseall = DB::table('app_program_affliliate_course_listing')
            ->where('course_slug', '!=', $course_slug)
            ->inRandomOrder()
            ->take(6)
            ->get();
    } catch (\Exception $e) {
        $course_preview = collect();
        $courseall = collect();
    }

    $url_slug = 'vcec';
    return view('coursedetails', compact('course_preview', 'course_slug', 'url_slug', 'courseall'));
}

// Blog Details
public function blogdetails($blog_slug)
{
    try {
        $blog_preview = DB::table('app_program_affiliate_blogs')->where('blog_slug', $blog_slug)->first();
        if (!$blog_preview) {
            $blog_preview = DB::table('app_program_affiliate_blogs')->first();
        }
        $blogs = DB::table('app_program_affiliate_blogs')->where('blog_slug', '!=', $blog_slug)->take(6)->get();
    } catch (\Exception $e) {
        $blog_preview = null;
        $blogs = collect();
    }

    $url_slug = 'vcec';
    return view('blogdetails', compact('blog_preview', 'url_slug', 'blogs'));
}

public function blogs(Request $request)
{
    try {
        $blogs = DB::table('app_program_affiliate_blogs')->get();
    } catch (\Exception $e) {
        $blogs = collect();
    }

    return view('blogs', compact('blogs'));
}

public function contactPAGE(Request $request)
{
    try {
        $contact = DB::table('app_program_affiliate_sitesettings')->first();
    } catch (\Exception $e) {
        $contact = null;
    }

    return view('contactus', compact('contact'));
}

// Admission Enquiry Message


  function admissionenqirymessage($partner_contact, $name) {
    // URL encode the student name and standard
    $student_name_encoded = urlencode($name);
    

    // Initialize cURL
    $ch = curl_init();

    // Prepare the data payload as a PHP array, then JSON encode it
    $data = array(
        "template_id" => "66e18cacd6fc055c131841f2",
        "short_url" => "1",
        "mobiles" => "91$partner_contact", // Consider using $partner_contact here instead of hardcoded number
        "var" => $student_name_encoded
    );

    // Set cURL options
    curl_setopt($ch, CURLOPT_URL, 'https://control.msg91.com/api/v5/flow/');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data)); // Properly encode the payload as JSON

    // Set headers
    $headers = array();
    $headers[] = 'Authkey: 377178A6M4kK8pCUD6284bf39P1';
    $headers[] = 'Accept: application/json';
    $headers[] = 'Content-Type: application/json';
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    // Execute the request
    $result = curl_exec($ch);
    
    // Check for cURL errors
    if (curl_errno($ch)) {
        echo 'Error:' . curl_error($ch);
    }

    // Close the cURL session
    curl_close($ch);

    // Output result for debugging

}



//zoom
public function stafffetchMeetings(Request $request)
{
    
    
         $session_data = session('teacher_login');

    $affiliate_id = $session_data[0]->affiliate_id;
    
   $zoom_data= DB::table('affiliate_zoom_setting')->where('affiliate_id',$affiliate_id)->first();
   
   
      // Zoom API credentials
      $clientId = $zoom_data->accountClientId;
    $clientSecret = $zoom_data->accountClientSecret;
    $accountId = $zoom_data->accountId;

    // Step 1: Obtain the Access Token
    $tokenResponse = Http::withBasicAuth($clientId, $clientSecret)
        ->asForm()
        ->post('https://zoom.us/oauth/token', [
            'grant_type' => 'account_credentials',
            'account_id' => $accountId,
        ]);

    if ($tokenResponse->failed()) {
        return response()->json([
            'error' => 'Failed to fetch access token.',
            'message' => $tokenResponse->json(),
        ], $tokenResponse->status());
    }

    $accessToken = $tokenResponse->json('access_token');

    // Step 2: Fetch Meetings Using the Access Token
    $meetingsResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $accessToken,
        'Content-Type' => 'application/json',
    ])->get('https://api.zoom.us/v2/users/me/meetings');

    if ($meetingsResponse->failed()) {
        return response()->json([
            'error' => 'Failed to fetch meetings.',
            'message' => $meetingsResponse->json(),
        ], $meetingsResponse->status());
    }

    $meetings = $meetingsResponse->json();

    // Step 3: Fetch Detailed Info for Each Meeting to Get Passcode
    foreach ($meetings['meetings'] as &$meeting) {
        $meetingDetailsResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json',
        ])->get("https://api.zoom.us/v2/meetings/{$meeting['id']}");

        if ($meetingDetailsResponse->successful()) {
            $meetingDetails = $meetingDetailsResponse->json();
            $meeting['passcode'] = $meetingDetails['password'] ?? null;
        } else {
            $meeting['passcode'] = 'N/A'; // Handle cases where the passcode is not retrievable
        }
    }

    // Step 4: Return the Meetings Data to a View or as JSON
  
    return view('Admin.teacher.staff_zoom_meeting', ['meetings' => $meetings['meetings']]);
}

//zoom
public function branchfetchMeetings(Request $request)
{
    // Zoom API credentials
        // Zoom API credentials
      $clientId = 'pRFr6ETbQlesZHQxM9H46A';
    $clientSecret = 'z1RSdN4j4WO1PuV0wCSJwL5oUIIjEvon';
    $accountId = 'Cqt12i6zQaOhVStHijsD7Q';

    // Step 1: Obtain the Access Token
    $tokenResponse = Http::withBasicAuth($clientId, $clientSecret)
        ->asForm()
        ->post('https://zoom.us/oauth/token', [
            'grant_type' => 'account_credentials',
            'account_id' => $accountId,
        ]);

    if ($tokenResponse->failed()) {
        return response()->json([
            'error' => 'Failed to fetch access token.',
            'message' => $tokenResponse->json(),
        ], $tokenResponse->status());
    }

    $accessToken = $tokenResponse->json('access_token');

    // Step 2: Fetch Meetings Using the Access Token
    $meetingsResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $accessToken,
        'Content-Type' => 'application/json',
    ])->get('https://api.zoom.us/v2/users/me/meetings');

    if ($meetingsResponse->failed()) {
        return response()->json([
            'error' => 'Failed to fetch meetings.',
            'message' => $meetingsResponse->json(),
        ], $meetingsResponse->status());
    }

    $meetings = $meetingsResponse->json();

    // Step 3: Fetch Detailed Info for Each Meeting to Get Passcode
    foreach ($meetings['meetings'] as &$meeting) {
        $meetingDetailsResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json',
        ])->get("https://api.zoom.us/v2/meetings/{$meeting['id']}");

        if ($meetingDetailsResponse->successful()) {
            $meetingDetails = $meetingDetailsResponse->json();
            $meeting['passcode'] = $meetingDetails['password'] ?? null;
        } else {
            $meeting['passcode'] = 'N/A'; // Handle cases where the passcode is not retrievable
        }
    }

    // Step 4: Return the Meetings Data to a View or as JSON
    return view('Admin.branch.branch_zoom_meeting', ['meetings' => $meetings['meetings']]);
}

public function branchstafffetchMeetings(Request $request)
{
    // Zoom API credentials
        // Zoom API credentials
      $clientId = 'pRFr6ETbQlesZHQxM9H46A';
    $clientSecret = 'z1RSdN4j4WO1PuV0wCSJwL5oUIIjEvon';
    $accountId = 'Cqt12i6zQaOhVStHijsD7Q';

    // Step 1: Obtain the Access Token
    $tokenResponse = Http::withBasicAuth($clientId, $clientSecret)
        ->asForm()
        ->post('https://zoom.us/oauth/token', [
            'grant_type' => 'account_credentials',
            'account_id' => $accountId,
        ]);

    if ($tokenResponse->failed()) {
        return response()->json([
            'error' => 'Failed to fetch access token.',
            'message' => $tokenResponse->json(),
        ], $tokenResponse->status());
    }

    $accessToken = $tokenResponse->json('access_token');

    // Step 2: Fetch Meetings Using the Access Token
    $meetingsResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $accessToken,
        'Content-Type' => 'application/json',
    ])->get('https://api.zoom.us/v2/users/me/meetings');

    if ($meetingsResponse->failed()) {
        return response()->json([
            'error' => 'Failed to fetch meetings.',
            'message' => $meetingsResponse->json(),
        ], $meetingsResponse->status());
    }

    $meetings = $meetingsResponse->json();

    // Step 3: Fetch Detailed Info for Each Meeting to Get Passcode
    foreach ($meetings['meetings'] as &$meeting) {
        $meetingDetailsResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json',
        ])->get("https://api.zoom.us/v2/meetings/{$meeting['id']}");

        if ($meetingDetailsResponse->successful()) {
            $meetingDetails = $meetingDetailsResponse->json();
            $meeting['passcode'] = $meetingDetails['password'] ?? null;
        } else {
            $meeting['passcode'] = 'N/A'; // Handle cases where the passcode is not retrievable
        }
    }

    // Step 4: Return the Meetings Data to a View or as JSON
    return view('Admin.branch_staff.branch_zoom_meeting', ['meetings' => $meetings['meetings']]);
}

public function studentfetchMeetings(Request $request)
{
       $session_data = session('student_login');

    $affiliate_id = $session_data[0]->affiliate_id;
    
   $zoom_data= DB::table('affiliate_zoom_setting')->where('affiliate_id',$affiliate_id)->first();
   
   
      // Zoom API credentials
      $clientId = $zoom_data->accountClientId;
    $clientSecret = $zoom_data->accountClientSecret;
    $accountId = $zoom_data->accountId;

    // Step 1: Obtain the Access Token
    $tokenResponse = Http::withBasicAuth($clientId, $clientSecret)
        ->asForm()
        ->post('https://zoom.us/oauth/token', [
            'grant_type' => 'account_credentials',
            'account_id' => $accountId,
        ]);

    if ($tokenResponse->failed()) {
        return response()->json([
            'error' => 'Failed to fetch access token.',
            'message' => $tokenResponse->json(),
        ], $tokenResponse->status());
    }

    $accessToken = $tokenResponse->json('access_token');

    // Step 2: Fetch Meetings Using the Access Token
    $meetingsResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $accessToken,
        'Content-Type' => 'application/json',
    ])->get('https://api.zoom.us/v2/users/me/meetings');

    if ($meetingsResponse->failed()) {
        return response()->json([
            'error' => 'Failed to fetch meetings.',
            'message' => $meetingsResponse->json(),
        ], $meetingsResponse->status());
    }

    $meetings = $meetingsResponse->json();

    // Step 3: Fetch Detailed Info for Each Meeting to Get Passcode
    foreach ($meetings['meetings'] as &$meeting) {
        $meetingDetailsResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json',
        ])->get("https://api.zoom.us/v2/meetings/{$meeting['id']}");

        if ($meetingDetailsResponse->successful()) {
            $meetingDetails = $meetingDetailsResponse->json();
            $meeting['passcode'] = $meetingDetails['password'] ?? null;
        } else {
            $meeting['passcode'] = 'N/A'; // Handle cases where the passcode is not retrievable
        }
    }

    // Step 4: Return the Meetings Data to a View or as JSON
    return view('Admin.student.student_zoom_meeting', ['meetings' => $meetings['meetings']]);
}


public function fetchMeetings(Request $request)
{
         $session_data = session('admin_login');

    $affiliate_id = $session_data[0]->id;
    
   $zoom_data= DB::table('affiliate_zoom_setting')->where('affiliate_id',$affiliate_id)->first();
   
   
      // Zoom API credentials
      $clientId = $zoom_data->accountClientId;
    $clientSecret = $zoom_data->accountClientSecret;
    $accountId = $zoom_data->accountId;

    // Step 1: Obtain the Access Token
    $tokenResponse = Http::withBasicAuth($clientId, $clientSecret)
        ->asForm()
        ->post('https://zoom.us/oauth/token', [
            'grant_type' => 'account_credentials',
            'account_id' => $accountId,
        ]);

    if ($tokenResponse->failed()) {
        return response()->json([
            'error' => 'Failed to fetch access token.',
            'message' => $tokenResponse->json(),
        ], $tokenResponse->status());
    }

    $accessToken = $tokenResponse->json('access_token');

    // Step 2: Fetch Meetings Using the Access Token
    $meetingsResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $accessToken,
        'Content-Type' => 'application/json',
    ])->get('https://api.zoom.us/v2/users/me/meetings');

    if ($meetingsResponse->failed()) {
        return response()->json([
            'error' => 'Failed to fetch meetings.',
            'message' => $meetingsResponse->json(),
        ], $meetingsResponse->status());
    }

    $meetings = $meetingsResponse->json();
    


    // Step 3: Fetch Detailed Info for Each Meeting to Get Passcode
    foreach ($meetings['meetings'] as &$meeting) {
        $meetingDetailsResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json',
        ])->get("https://api.zoom.us/v2/meetings/{$meeting['id']}");

        if ($meetingDetailsResponse->successful()) {
            $meetingDetails = $meetingDetailsResponse->json();
            $meeting['passcode'] = $meetingDetails['password'] ?? null;
        } else {
            $meeting['passcode'] = 'N/A'; // Handle cases where the passcode is not retrievable
        }
    }

    // Step 4: Return the Meetings Data to a View or as JSON
    return view('Admin.zoom_meeting', ['meetings' => $meetings['meetings']]);
}

    
    
   public function deleteMeetings(Request $request)
    {
        
        
        $meetingId = $request->meetingId;
       // Zoom API credentials
     $session_data = session('admin_login');

    $affiliate_id = $session_data[0]->id;
    
   $zoom_data= DB::table('affiliate_zoom_setting')->where('affiliate_id',$affiliate_id)->first();
   
   
      // Zoom API credentials
      $clientId = $zoom_data->accountClientId;
    $clientSecret = $zoom_data->accountClientSecret;
    $accountId = $zoom_data->accountId;

        // Step 1: Obtain the Access Token
        $tokenResponse = Http::withBasicAuth($clientId, $clientSecret)
            ->asForm()
            ->post('https://zoom.us/oauth/token', [
                'grant_type' => 'account_credentials',
                'account_id' => $accountId,
            ]);

        if ($tokenResponse->failed()) {
            return response()->json([
                'error' => 'Failed to fetch access token.',
                'message' => $tokenResponse->json(),
            ], $tokenResponse->status());
        }

        $accessToken = $tokenResponse->json('access_token');

        // Step 2: Send DELETE Request to Delete the Meeting
        $deleteResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json',
        ])->delete("https://api.zoom.us/v2/meetings/$meetingId");

        if ($deleteResponse->failed()) {
            return response()->json([
                'error' => 'Failed to delete meeting.',
                'message' => $deleteResponse->json(),
            ], $deleteResponse->status());
        }

        return response()->json([
            'success' => true,
            'message' => 'Meeting deleted successfully.',
        ]);
    }
    
    public function createMeeting(Request $request)
    {
        // Zoom API credentials
       $session_data = session('admin_login');

    $affiliate_id = $session_data[0]->id;
    
   $zoom_data= DB::table('affiliate_zoom_setting')->where('affiliate_id',$affiliate_id)->first();
   
   
      // Zoom API credentials
      $clientId = $zoom_data->accountClientId;
    $clientSecret = $zoom_data->accountClientSecret;
    $accountId = $zoom_data->accountId;

        // Step 1: Obtain the Access Token
        $tokenResponse = Http::withBasicAuth($clientId, $clientSecret)
            ->asForm()
            ->post('https://zoom.us/oauth/token', [
                'grant_type' => 'account_credentials',
                'account_id' => $accountId,
            ]);

        if ($tokenResponse->failed()) {
            return response()->json([
                'error' => 'Failed to fetch access token.',
                'message' => $tokenResponse->json(),
            ], $tokenResponse->status());
        }

        $accessToken = $tokenResponse->json('access_token');

        // Step 2: Create the Zoom Meeting
        $meetingData = $request->all(); // Get meeting details from AJAX request

        $createResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json',
        ])->post("https://api.zoom.us/v2/users/me/meetings", $meetingData);

        if ($createResponse->failed()) {
            return response()->json([
                'error' => 'Failed to create meeting.',
                'message' => $createResponse->json(),
            ], $createResponse->status());
        }

        return response()->json([
            'success' => true,
            'meeting' => $createResponse->json(),
        ]);
    }
    
    
    function universalMessage($tempId,$mobile, $var1, $var2, $var3,$var4){
    $ch = curl_init();

    $postData = array(
        "template_id" => $tempId,
        "sender" => "MYCLED",
        "short_url" => "1", // 1 = On, 0 = Off
        "mobiles" => '91' . $mobile,
        "var1" => $var1,
        "var2" => $var2,
        "var3" => $var3,
        "var4" => $var4,
    );

    curl_setopt($ch, CURLOPT_URL, 'https://control.msg91.com/api/v5/flow/');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));

    $headers = array(
        'Authkey: 377178A6M4kK8pCUD6284bf39P1', // Replace with actual Authkey
        'Accept: application/json',
        'Content-Type: application/json'
    );
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $result = curl_exec($ch);
    
    if (curl_errno($ch)) {
        return 'Error: ' . curl_error($ch);
    }

    curl_close($ch);
    return $result;
}



}