<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Intervention\Image\ImageManagerStatic as Image;
use Session;
use Hash;
use Carbon\Carbon;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;


class AdminController extends Controller
{

//  public function __construct(){
        
//         $currentDate = Carbon::now();
        
//     $premium_data=DB::table('app_program_premuim')->get();
    
//     foreach($premium_data as $pv){
        
        
        
        
//     }

        
        
//     }
// Admin Login

public function admin_index(Request $request){
    
    
    

$currentDayAndMonth = Carbon::now()->format('m-d'); // Format as "MM-DD"
$currentYear = Carbon::now()->year; // Current year
$currentMonth = Carbon::now()->month; // Current month




    return view('Admin.index',compact('currentDayAndMonth','currentYear','currentMonth'));
}
public function admin_index2025(Request $request){
    
    
    

$currentDayAndMonth = Carbon::now()->format('m-d'); // Format as "MM-DD"
$currentYear = Carbon::now()->year; // Current year
$currentMonth = Carbon::now()->month; // Current month




    return view('Admin.index25',compact('currentDayAndMonth','currentYear','currentMonth'));
}

public function android_index(Request $request){
    
    
    
     $session_data=session()->get('admin_login');
        
        foreach($session_data as $sesdata ){
        $affiliate_id=$sesdata->id;
        }

$currentDayAndMonth = Carbon::now()->format('m-d'); // Format as "MM-DD"
$currentYear = Carbon::now()->year; // Current year
$currentMonth = Carbon::now()->month; // Current month

$student_birthday = DB::table('app_program_enquiries')
    ->where('affiliate_id', $affiliate_id)
    ->whereNotNull('dob')
    ->whereRaw('MONTH(dob) = ?', [$currentMonth]) // Filter for current month
    ->whereRaw('DAYOFMONTH(dob) >= DAYOFMONTH(NOW())') // Exclude past dates
    ->orderByRaw('DATE_FORMAT(dob, "%m-%d") ASC') // Sort by day and month within the current month
    ->get();

$employee_birthday = DB::table('app_program_affiliate_employee')
    ->where('affiliate_id', $affiliate_id)
    ->whereNotNull('dob')
    ->whereRaw('MONTH(dob) = ?', [$currentMonth])  // Filter for current month and year
     ->whereRaw('DAYOFMONTH(dob) >= DAYOFMONTH(NOW())') // Exclude past dates
    ->orderByRaw('DATE_FORMAT(dob, "%m-%d") ASC') // Sort by day and month within the current month
    ->get();
        


    return view('Admin.android.admin.index',compact('student_birthday','employee_birthday'));
}

public function income_chart(Request $req)
{
    $affiliate_id = '';

    $session_data = session()->get('admin_login');
    foreach ($session_data as $sesdata) {
        $affiliate_id = $sesdata->id;
    }

    // ✅ Common date range
    $startDate = Carbon::now()->subMonths(6);

    // =======================
    // ✅ INCOME (Month Year)
    // =======================
    $income_amounts = DB::table('app_program_incomes')
        ->select(
            DB::raw('CONCAT(MONTHNAME(date), " ", YEAR(date)) as month'),
            DB::raw('SUM(amount) as total')
        )
        ->where('affiliate_id', $affiliate_id)
        ->where('date', '>=', $startDate)
        ->groupBy(DB::raw('YEAR(date), MONTH(date)'))
        ->orderBy(DB::raw('YEAR(date), MONTH(date)'))
        ->pluck('total', 'month')
        ->toArray();

    // =======================
    // ✅ EXPENSES (Month Year)
    // =======================
    $expenses_amounts = DB::table('app_program_expenses')
        ->select(
            DB::raw('CONCAT(MONTHNAME(date), " ", YEAR(date)) as month'),
            DB::raw('SUM(amount) as total')
        )
        ->where('affiliate_id', $affiliate_id)
        ->where('date', '>=', $startDate)
        ->groupBy(DB::raw('YEAR(date), MONTH(date)'))
        ->orderBy(DB::raw('YEAR(date), MONTH(date)'))
        ->pluck('total', 'month')
        ->toArray();

    // =======================
    // ✅ FEES (Month Year)
    // =======================
    $fees_amounts = DB::table('app_program_affiliate_fee')
        ->leftJoin('app_program_enquiries', 'app_program_enquiries.id', '=', 'app_program_affiliate_fee.student_id')
        ->where('app_program_affiliate_fee.affiliate_id', $affiliate_id)
        ->where('app_program_enquiries.is_admission', 1)
        ->where('app_program_enquiries.upgrade_status', 0)
        ->where('app_program_enquiries.status', 'DONE')
        ->where('app_program_affiliate_fee.paid_status', 'Paid')
        ->where('app_program_enquiries.delete_status', 0)
        ->where('app_program_affiliate_fee.date', '>=', $startDate)
        ->select(
            DB::raw('CONCAT(MONTHNAME(app_program_affiliate_fee.date), " ", YEAR(app_program_affiliate_fee.date)) as month'),
            DB::raw('SUM(app_program_affiliate_fee.submited_fee) as total')
        )
        ->groupBy(DB::raw('YEAR(app_program_affiliate_fee.date), MONTH(app_program_affiliate_fee.date)'))
        ->orderBy(DB::raw('YEAR(app_program_affiliate_fee.date), MONTH(app_program_affiliate_fee.date)'))
        ->pluck('total', 'month')
        ->toArray();

    // =======================
    // ✅ MERGE FEES INTO INCOME
    // =======================
    foreach ($fees_amounts as $month => $fee) {
        if (isset($income_amounts[$month])) {
            $income_amounts[$month] += $fee;
        } else {
            $income_amounts[$month] = $fee;
        }
    }

    // =======================
    // ✅ MERGE ALL MONTHS
    // =======================
    $months = array_unique(array_merge(
        array_keys($income_amounts),
        array_keys($expenses_amounts)
    ));

    // =======================
    // ✅ PROFIT / LOSS
    // =======================
    $profit_loss = [];
    foreach ($months as $month) {
        $income = $income_amounts[$month] ?? 0;
        $expenses = $expenses_amounts[$month] ?? 0;

        $profit_loss[$month] = $income - $expenses;
    }

    // =======================
    // ✅ RESPONSE
    // =======================
    return response()->json([
        'income_data' => $income_amounts,   // ✅ includes fees
        'expense_data' => $expenses_amounts,
        'profit_loss_data' => $profit_loss,
        'fee_data' => $fees_amounts,        // ✅ separate
        'success' => '1'
    ]);
}

public function admin_login(Request $request){
    
 
   $email = $request->email;  
   $password = md5($request->password);


  
   $login = DB::table('app_program_affiliate_account')
   ->where('email', '=', $email)
   ->where('password', '=', $password)
   ->where('status','=','1')
->first();


   if (is_null($login)) {
     
     
    return response()->json(['success'=>'0']);
    
    
  }else{
    
    $data =  DB::table('app_program_affiliate_account')
    ->where('email', '=', $email)
    ->where('password', '=', $password)
    ->where('status','=','1')
    ->get();

    
    
      if($request->login_from === "Application"){
        
    session()->put('admin_login',$data);
    session()->put('ApplicationLogin','true');
        
    }else{
        
   session()->put('admin_login',$data); 
        
    }

    return response()->json([
      'data' => $data,
      'success' => '1'
    ]);


  }

} 

// Admin Register

public function admin_register(Request $request){
  
  
   $source = $request->source;   
   $name = $request->name;  
   $email = $request->email;  
   $country_code = $request->country_code; 
   $contact = $request->contact;  
   $password = md5($request->password);
   
   
   
   $business_name = $request->business_name;  
   $bn = str_replace("'", "\'", $business_name);
    
   
   $country = $request->country;
   $state = $request->state;
   $city = $request->city;
   $area = $request->area;
   $pincode = $request->pincode;
   
   
   
   $additional_business_info = $request->additional_business_info;
   
   $ai = str_replace("'", "\'", $additional_business_info);
    
   
   $business_type = $request->business_type;  
   
  
   date_default_timezone_set("Asia/Kolkata");
   $timestamp = date("Y-m-d H:i:s");
   
   $reg = DB::table('app_program_affiliate_account')
   ->where('email', '=', $email)
   ->orwhere('contact', '=', $contact)
   ->first();


   $slug = "";
   $count = $db_slug->count();
   if ($count > 0) {
        
      $slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($business_name.'-'.$count)));
}else{
    
    
      $slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($business_name)));
}


  if (is_null($reg)) {
    
              $register=DB::INSERT("INSERT INTO app_program_affiliate_account(tracking_source,name,email,country_code,contact,password,business_name,country,state,city,area,pincode,business_type,additional_business_info,url_slug,status,created_at) value('$source','$name','$email','$country_code','$contact','$password','$bn','$country','$state','$city','$area','$pincode','$business_type','$ai','$slug','1','$timestamp')");
    
              $ccontact = "";
              if($country_code !=null){
                  
                   $ccontact = "+$country_code$contact";
    
                  
              }else{
                  
                  $ccontact = "+91$contact";
    
              }
    
             
              
              $this->storeContact($email,$name,$ccontact,$country,$state,$city,$area,$pincode);
              
              $this->storewhatsappcontact($name,$email,$contact);
              $this->sendwhatsappmessage($name,$contact);
                // $this->sendinbluesendAPPEMAIL($email,$business_name);
          
      
           
             
             
          
             $this->sendSMS($name,$contact);
          
             
          
             if($source === "utm_source=fb_paid_NS"){
                 
                 $this->sendleadsignupEmail("nihal.digitalclass@gmail.com",$name,$ccontact,$city,$state,$business_type,$bn);
             
                 
             }else{
                 
                 
             }
          
          
             $this->zohocrmcreateContact($business_name,$email,$name,$ccontact,$source);
   
    
    
            $data =  DB::table('app_program_affiliate_account')
            ->where('email', '=', $email)
            ->where('status','=','1')
            ->get();
  
            session()->put('seller_login',$data);
  
    
            return response()->json([
              'data' => $data,
              'success' => '1'
            ]);
    
    
          }else{
           
           return response()->json(['success'=>'0']);
           
          }
  }
  
  
  
  
  


   
   
  function storewhatsappcontact($name,$email,$contact){
  
  
  $ch = curl_init();
  
  curl_setopt($ch, CURLOPT_URL, 'https://api.interakt.ai/v1/public/track/users/');
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($ch, CURLOPT_POST, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, "{\n\"countryCode\": \"+91\",\n\"phoneNumber\": \"$contact\",\n\"callbackData\": \"Business signup\",\n\"traits\": {\n\"name\": \"$name\",\n\"email\": \"$email\"\n},\n\"tags\": [\"Website\", \"Business-Listing\", \"Listing\"],\n\"type\": \"Template\",\n\"template\": {\n\"name\": \"business_listing_signup_01\",\n\"languageCode\": \"en\",\n\"bodyValues\": [\n \"$name\"\n]\n}\n}");
  
  $headers = array();
  $headers[] = 'Authorization: Basic SzJDdWF1aUdWN1NLcktTS3hTS1FHWG5SU2ZNdkdKY25FdlVjMjhpcG9DZzo=';
  $headers[] = 'Content-Type: application/json';
  curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
  
  $result = curl_exec($ch);
  if (curl_errno($ch)) {
      echo 'Error:' . curl_error($ch);
  }
  curl_close($ch);
  
  
  }
  
  function sendwhatsappmessage($name,$contact){
  
  $ch = curl_init();
  
  curl_setopt($ch, CURLOPT_URL, 'https://api.interakt.ai/v1/public/message/');
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($ch, CURLOPT_POST, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, "{\n\"countryCode\": \"+91\",\n\"phoneNumber\": \"$contact\",\n\"callbackData\": \"Business signup\",\n\"type\": \"Template\",\n\"template\": {\n\"name\": \"partner_signup_ma\",\n\"languageCode\": \"en\",\n\"bodyValues\": [\n\"$name\"\n]\n}\n}");
  
  $headers = array();
  $headers[] = 'Authorization: Basic SzJDdWF1aUdWN1NLcktTS3hTS1FHWG5SU2ZNdkdKY25FdlVjMjhpcG9DZzo=';
  $headers[] = 'Content-Type: application/json';
  curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
  
  $result = curl_exec($ch);
  if (curl_errno($ch)) {
      echo 'Error:' . curl_error($ch);
  }
  curl_close($ch);
      
  }
  
  
  
  function zohocrmcreatecontact($business_name,$email,$name,$contact,$source){
  
  $accessToekn = '1000.e0895db42fc2838fa42426104a85e689.5f280df4ddf8a784a0b367c85f7b4738';
  $sJSON = json_encode(array(
      'tags'=> 'Business-Listing',
      'Company' => $business_name,
      'Mobile'=>$contact,
      'Last_Name' => $name,
      'Email' => $email,
      'Phone' => $contact,
      'Lead_Source' => $source
    ));
    $sJSON = str_replace('{','[{',$sJSON);
    $sJSON = str_replace('}','}]',$sJSON);
    $sJSON = '{"data":' . $sJSON . '}';
    
    $sURL = 'https://www.zohoapis.in/crm/v2/Leads';
    $sResponse = @ file_get_contents($sURL,false,stream_context_create(array('http'=>array(
    'ignore_errors' => TRUE,
    'method' => 'POST',
    'header' => array(
      'Content-Type: application/json',
      "Authorization: Zoho-oauthtoken $accessToekn",
      'cache-control: no-cache'
    ),
    'content' => $sJSON
  ))));    
      
  }
  
  
  function storeContact($email,$name,$contact,$country,$state,$city,$area,$pincode){
  
  $ch = curl_init();
  
  curl_setopt($ch, CURLOPT_URL, 'https://api.sendinblue.com/v3/contacts');
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, "{\"attributes\": {\"FIRSTNAME\": \"$name\",\"SMS\": \"$contact\",\"MOBILE\": \"$contact\",\"COUNTRY\": \"$country\",\"STATE\": \"$state\",\"CITY\": \"$city\",\"AREA\": \"$area\",\"PIN_CODE\": \"$pincode\"},\"listIds\": [16],\"updateEnabled\": true,\"email\": \"$email\",\"emailBlacklisted\": false,\"smsBlacklisted\": false}");
  curl_setopt($ch, CURLOPT_POST, 1);
  
  $headers = array();
  $headers[] = 'Accept: application/json';
  $headers[] = 'Content-Type: application/json';
  $headers[] = 'Api-Key: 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';
  curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
  
  $result = curl_exec($ch);
  if (curl_errno($ch)) {
      echo 'Error:' . curl_error($ch);
  }
  curl_close ($ch);
  
  
  
  }
  
  function sendinbluesendAPPEMAIL($email,$business_name){
    
$url = "https://api.sendinblue.com/v3/smtp/email";
$curl = curl_init($url);
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

$headers = array(
   "accept: application/json",
   "api-key: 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",
   "content-type: application/json",
);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);



$data_pera = <<<DATA
{  
   "to":[  
      {  
         "email":"$email",
         "name":"$business_name"
      }
   ],
   "templateId":168,
   "params":{  
      "FIRSTNAME ":"$business_name"
   },
   "headers":{  
      "charset":"iso-8859-1"
   }
}
DATA;

curl_setopt($curl, CURLOPT_POSTFIELDS, $data_pera);

//for debug only!
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

$resp = curl_exec($curl);
curl_close($curl);
}
  

   // Manage Home Page
   public function managehome(Request $request)
   {
       if (!Session::get('admin_login')) {
           if (Session::get('teacher_login')) {
               return redirect('staff/managehome');
           }
           return redirect('admin/login');
       }
       return view('Admin.managehome');
   }

public function manageheaderhome(Request $request)
{
    $data = array();
    $data['affiliate_id'] = $request->affiliate_id;
    if ($request->filled('header_text')) {
        $data['header_text'] = $request->header_text;
    }
    if ($request->has('description')) {
        $data['description'] = $request->description;
    }

    $destinationPath = public_path('storage/homepage/headerimages/');
    if (!file_exists($destinationPath)) {
        @mkdir($destinationPath, 0777, true);
    }

    for ($i = 1; $i <= 10; $i++) {
        $field = 'image' . $i;
        if ($request->hasFile($field)) {
            $file = $request->file($field);
            $name = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $name);
            $data[$field] = "storage/homepage/headerimages/$name"; // Removed leading slash
        }
    }

    // Auto-heal database: add any missing columns on the fly
    try {
        $existingCols = \Illuminate\Support\Facades\Schema::getColumnListing('app_program_affiliate_manage_home');
        foreach ($data as $colName => $val) {
            if (!in_array($colName, $existingCols)) {
                try {
                    \Illuminate\Support\Facades\DB::statement("ALTER TABLE `app_program_affiliate_manage_home` ADD COLUMN `$colName` TEXT NULL");
                } catch (\Exception $colEx) {}
            }
        }
    } catch (\Exception $schemaEx) {}

    try {
        $old = DB::table('app_program_affiliate_manage_home')->where('affiliate_id', $request->affiliate_id)->first();

        if ($old) {
            $manage_home = DB::table('app_program_affiliate_manage_home')->where('affiliate_id', $request->affiliate_id)->update($data);
        } else {
            $manage_home = DB::table('app_program_affiliate_manage_home')->insert($data);
        }

        return response()->json([
            'data' => $manage_home,
            'success' => 'success'
        ]);
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::error('manageheaderhome error: ' . $e->getMessage());
        return response()->json([
            'success' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
}





/// Manage Home About

public function managehhomeabout(Request $request)
{
    $path=""; 
    $data = array();
if($request->hasFile('banner')){
   $file = $request->file('banner');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   $destinationPath= public_path('storage/homepage/homeabout/');
   $request->banner->move(public_path('storage/homepage/homeabout/'),$name);
   $path= "/storage/homepage/homeabout/$name";
}
else{
}
   $data['affiliate_id'] = $request->affiliate_id;
   $data['heading'] = $request->heading;
   $data['description'] = $request->description;
   $data['point1'] = $request->point1;
   $data['point2'] = $request->point2;
   $data['point3'] = $request->point3;
      if($path === ""){
   }else{
  $data['banner'] = $path;
   }
  $old=DB::table('app_program_home_aboutus')->where('affiliate_id',$request->affiliate_id)->get();
  if (!empty($data)) {
      if (count($old)=== 0) {
       $manage_home_about= DB::table('app_program_home_aboutus')->insert($data);
      }
     else{

         $manage_home_about= DB::table('app_program_home_aboutus')->where('affiliate_id',$request->affiliate_id)->update($data);
     }
      return response()->json([
      'data' => $manage_home_about,
      'success' => 'success'
  ]); 
  } else {
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

// Choose Us

public function homechooseus(Request $request)
{
     $path1=""; 
     $path2=""; 
     $path3=""; 
     $data = array();
    
       // Image 1
      if($request->hasFile('image1')){
   $file1 = $request->file('image1');
   $unique_id1 = uniqid();
   $name1 = $unique_id1.'.'.$file1->getClientOriginalExtension();
   $destinationPath1 = public_path('storage/homepage/chooseusimage/');
   $request->image1->move(public_path('storage/homepage/chooseusimage/'),$name1);
   $path1 = "/storage/homepage/chooseusimage/$name1";
      }else{
      }

   // Image 2
  if($request->hasFile('image2')){
   $file2 = $request->file('image2');
   $unique_id2 = uniqid();
   $name2 = $unique_id2.'.'.$file2->getClientOriginalExtension();
   $destinationPath2 = public_path('storage/homepage/chooseusimage/');
   $request->image2->move(public_path('storage/homepage/chooseusimage/'),$name2);
   $path2 = "/storage/homepage/chooseusimage/$name2";
   
  }else{
      
      
  }
   // Image 3

     if($request->hasFile('image3')){
   $file3 = $request->file('image3');
   $unique_id3 = uniqid();
   $name3 = $unique_id3.'.'.$file3->getClientOriginalExtension();

   $destinationPath3 = public_path('storage/homepage/chooseusimage/');
          
   $request->image3->move(public_path('storage/homepage/chooseusimage/'),$name3);
   
   $path3 = "/storage/homepage/chooseusimage/$name3";
}else{
    
    
}
 
  
    
   $data['affiliate_id'] = $request->affiliate_id;
   $data['heading1'] = $request->heading1;
   $data['heading2'] = $request->heading2;
   $data['heading3'] = $request->heading3;
   $data['description1'] = $request->description1;
   $data['description2'] = $request->description2;
   $data['description3'] = $request->description3;
    if($path1 === ""){
       
   }else{
   
    $data['image1'] = $path1;
       
   }
    if($path2 === ""){
       
   }else{
   
       $data['image2'] = $path2;

       
   }
    if($path3 === ""){
       
   }else{
   
   $data['image3'] = $path3;
       
   }
  
  

   $old=DB::table('app_program_home_chooseus')->where('affiliate_id',$request->affiliate_id)->get();
   
   if (!empty($data)) {

      if (count($old)=== 0) {

         $manage_choose= DB::table('app_program_home_chooseus')->insert($data);
      }
     else{

         $manage_choose= DB::table('app_program_home_chooseus')->where('affiliate_id',$request->affiliate_id)->update($data);
     }
   
 

      return response()->json([
      'data' => $manage_choose,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

// Manage Data Counter

public function homedatacounter(Request $request)
{
  
   $data = array();
    
   $data['affiliate_id'] = $request->affiliate_id;
   $data['heading1'] = $request->heading1;
   $data['heading2'] = $request->heading2;
   $data['heading3'] = $request->heading3;
   $data['heading4'] = $request->heading4;
   $data['description1'] = $request->description1;
   $data['description2'] = $request->description2;
   $data['description3'] = $request->description3;
   $data['description4'] = $request->description4;
   $data['counter1'] = $request->counter1;
   $data['counter2'] = $request->counter2;
   $data['counter3'] = $request->counter3;
   $data['counter4'] = $request->counter4;
  
   $old=DB::table('app_program_home_datacounter')->where('affiliate_id',$request->affiliate_id)->get();
 
   if (!empty($data)) {


      if (count($old)=== 0) {

         $manage_datacounter= DB::table('app_program_home_datacounter')->insert($data);
      }
     else{

         $manage_datacounter= DB::table('app_program_home_datacounter')->where('affiliate_id',$request->affiliate_id)->update($data);
     }
   

  


      return response()->json([
      'data' => $manage_datacounter,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

// Manage Home Mission


public function homemission(Request $request)
{
    $path="";
    
       $data = array();
      if($request->hasFile('banner')){
  
   $file = $request->file('banner');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();

   $destinationPath= public_path('storage/homepage/homemission/');
          
   $request->banner->move(public_path('storage/homepage/homemission/'),$name);
   
   $path= "/storage/homepage/homemission/$name";
      }else{
          
          
      }




    
   $data['affiliate_id'] = $request->affiliate_id;
   $data['heading'] = $request->heading;
   $data['description'] = $request->description;
      
   if($path === ""){
       
   }else{
   
    $data['banner'] = $path;
       
   }
   
  
   $data['heading1'] = $request->heading1;
   $data['heading2'] = $request->heading2;
   $data['heading3'] = $request->heading3;
   $data['description1'] = $request->description1;
   $data['description2'] = $request->description2;
   $data['description3'] = $request->description3;
  
   $old=DB::table('app_program_home_mission')->where('affiliate_id',$request->affiliate_id)->get();
 
   if (!empty($data)) {


      if (count($old)=== 0) {

         $manage_home_mission= DB::table('app_program_home_mission')->insert($data);
      }
     else{

         $manage_home_mission= DB::table('app_program_home_mission')->where('affiliate_id',$request->affiliate_id)->update($data);
     }
   


      return response()->json([
      'data' => $manage_home_mission,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

// Manage Home Watch 



public function homewatch(Request $request)
{
    $data = array();

    function extractYouTubeId($url) {
        preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i', $url, $match);
        return $match[1] ?? '';
    }

    // Video 1
    $url = ''; $embed_url = '';
    if (!empty($request->video_url)) {
        $url = $request->video_url;
        $id = extractYouTubeId($url);
        $embed_url = $id ? 'https://www.youtube.com/embed/' . $id : $url;
    }
    $data['affiliate_id'] = $request->affiliate_id;
    $data['heading'] = $request->heading;
    $data['thumbnail'] = $url;
    $data['video_url'] = $embed_url;

    // Video 2
    $url2 = ''; $embed_url2 = '';
    if (!empty($request->video_url2)) {
        $url2 = $request->video_url2;
        $id2 = extractYouTubeId($url2);
        $embed_url2 = $id2 ? 'https://www.youtube.com/embed/' . $id2 : $url2;
    }
    $data['thumbnail2'] = $url2;
    $data['video_url2'] = $embed_url2;

    // Video 3
    $url3 = ''; $embed_url3 = '';
    if (!empty($request->video_url3)) {
        $url3 = $request->video_url3;
        $id3 = extractYouTubeId($url3);
        $embed_url3 = $id3 ? 'https://www.youtube.com/embed/' . $id3 : $url3;
    }
    $data['thumbnail3'] = $url3;
    $data['video_url3'] = $embed_url3;

    // Auto-add missing columns on live server
    try {
        $existingCols = \Illuminate\Support\Facades\Schema::getColumnListing('app_program_home_watchus');
        foreach (['thumbnail2', 'video_url2', 'thumbnail3', 'video_url3'] as $col) {
            if (!in_array($col, $existingCols)) {
                \Illuminate\Support\Facades\DB::statement("ALTER TABLE `app_program_home_watchus` ADD COLUMN `$col` TEXT NULL");
            }
        }
    } catch (\Exception $e) {}

    $old = DB::table('app_program_home_watchus')->where('affiliate_id', $request->affiliate_id)->get();

    if (!empty($data)) {
        if (count($old) === 0) {
            $manage_home_watch = DB::table('app_program_home_watchus')->insert($data);
        } else {
            $manage_home_watch = DB::table('app_program_home_watchus')->where('affiliate_id', $request->affiliate_id)->update($data);
        }
        return response()->json(['data' => $manage_home_watch, 'success' => 'success']);
    } else {
        return response()->json(['success' => 'error']);
    }
}
   public function courselist(Request $request)
   {
    return view('Admin.courselist');
   }


   // Course Listing


   
public function listcourses(Request $request)
{
    
    $payment_qr="";
   $course_name=$request->course_name;
   $language=$request->language;
   if($language == null){
$language = $request->language;    
}else{
$language= implode(",",$request->language);
}
  
   $file = $request->file('thumbnail');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();

   $destinationPath= public_path('storage/courseimage/');
          
   $request->thumbnail->move(public_path('storage/courseimage/'),$name);
   
   $path= "/storage/courseimage/$name";
   
       $slug = "";

 
   
  
   $slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($course_name)));


    $old_slug=DB::table('app_program_affliliate_course_listing')->where('course_slug',$slug)->get();
       $count = $old_slug->count();
       
      

   if ($count > 0) {
        
      $slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($course_name.'-'.$count)));
       
}else{
    
    
      $slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($course_name)));
}
   
 
 
 // Payment QR
    if($request->hasFile('payment_qr')){
        
        
        $file = $request->file('payment_qr');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/courseimage/');
        
        $request->payment_qr->move(public_path('storage/courseimage/'),$name);
        
        $payment_qr= "/storage/courseimage/$name";
    
        
        }
        else{
        
        
        
        }
        
        // End 
   $data = array();

    
   $data['affiliate_id'] = $request->affiliate_id;
   $data['thumbnail'] =$path;
   $data['course_name'] = $request->course_name;
   $data['description'] = $request->description;
   $data['category'] = $request->category;
   $data['subcategory'] = $request->subcategory;
   $data['language'] = $language;
   $data['certificate'] = $request->certificate;
   $data['certificate'] = $request->certificate;
   $data['price'] = $request->price;
   $data['online_price'] = $request->online_price;
   $data['offline_price'] = $request->offline_price;
   $data['discount'] = $request->discount;
   $data['duration'] = $request->duration;
   $data['hour'] = $request->hour;
   $data['chapters'] = $request->chapters;
   $data['lectures'] = $request->lectures;
   $data['course_slug'] = $slug;
   $data['course_type'] = $request->course_type;
   $data['onhomepage'] = $request->onhomepage;
   $data['course_learning_type'] = $request->course_learning_type;
   
   if($payment_qr == ""){
        
       $data['upi_id'] = $request->upi_id; 
   }else{
   $data['payment_qr'] = $payment_qr;
   $data['upi_id'] = null;
   }
  

  

   
 
   if (!empty($data)) {
     

   $course_list= DB::table('app_program_affliliate_course_listing')->insert($data);
  
   //   $id=  DB::getPdo()->lastInsertId();

      return response()->json([
      'data' => $course_list,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

public function editcourse($id)
{
   $editcourse=DB::table('app_program_affliliate_course_listing')->where('id',$id)->first();
   

   return view('Admin.editcourse',compact('editcourse'));

}
public function staffeditcourse($id)
{
   $editcourse=DB::table('app_program_affliliate_course_listing')->where('id',$id)->first();
   

   return view('Admin.teacher.editcourse',compact('editcourse'));

}
// Update Course


public function updatecourse(Request $request)
{
    
     $payment_qr="";
     
      // Payment QR
    if($request->hasFile('payment_qr')){
        
        
        $file = $request->file('payment_qr');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/courseimage/');
        
        $request->payment_qr->move(public_path('storage/courseimage/'),$name);
        
        $payment_qr= "/storage/courseimage/$name";
    
        
        }
        else{
        
        
        
        }
     
    $language = $request->language;    

       if($language == null){
           
$language = $request->language;    
}else{
$language= implode(",",$request->language);
}
    
        $path ="";
        $data = array();
        
        if($request->hasFile('thumbnail')){
        
        
        $file = $request->file('thumbnail');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/courseimage/');
        
        $request->thumbnail->move(public_path('storage/courseimage/'),$name);
        
        $path= "/storage/courseimage/$name";
        $data['thumbnail'] = $path;
        
        }
        else{
        
        
        
        }
  
   

    
   $data['affiliate_id'] = $request->affiliate_id;

   $data['course_name'] = $request->course_name;
   $data['description'] = $request->description;
   $data['category'] = $request->category;
   $data['subcategory'] = $request->subcategory;
   if($language == null){
   }else{
   $data['language'] = $language;
   }
   $data['certificate'] = $request->certificate;
   $data['certificate'] = $request->certificate;
   $data['price'] = $request->price;
   $data['online_price'] = $request->online_price;
   $data['offline_price'] = $request->offline_price;
   $data['discount'] = $request->discount;
   $data['duration'] = $request->duration;
   $data['hour'] = $request->hour;
   $data['chapters'] = $request->chapters;
   $data['lectures'] = $request->lectures;
   $data['course_type'] = $request->course_type;
   $data['onhomepage'] = $request->onhomepage;
   
  if($payment_qr == ""){
         
   }
  else{
      $data['payment_qr'] = $payment_qr;
   }
   
    if($request->upi_id == ""){
  
   
   }else{
       $data['upi_id'] = $request->upi_id;
   }
   
 
   if (!empty($data)) {
     

   $course_list= DB::table('app_program_affliliate_course_listing')->where('id',$request->id)->update($data);
  
   //   $id=  DB::getPdo()->lastInsertId();

      return response()->json([
      'data' => $course_list,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

// Delete Course
public function deletecourse(Request $request)
{
  
  

   $data = array();

    
   $data['affiliate_id'] = $request->affiliate_id;
   $data['id'] = $request->id;

  

   
 
   if (!empty($data)) {
     

   $course_list= DB::table('app_program_affliliate_course_listing')->where('id',$request->id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

      return response()->json([
      'data' => $course_list,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}
// Manage Site Settings


public function managesitesettings(Request $request)
{
    
   
   $data = array();
   $data['affiliate_id'] = $request->affiliate_id;
  
   
  
   $data['twitter_link'] = $request->twitter_link;
   $data['facebook_link'] = $request->facebook_link;
   $data['youtube_link'] = $request->youtube_link;
   $data['linkedin_link'] = $request->linkedin_link;
   $data['insta_link'] = $request->insta_link;
   $data['telegram_link'] = $request->telegram_link;

   $old=DB::table('app_program_affiliate_sitesettings')->where('affiliate_id',$request->affiliate_id)->get();
   
   if (count($old)=== 0) {

         $sitesettings= DB::table('app_program_affiliate_sitesettings')->insert($data);
      }
     else{

         $sitesettings= DB::table('app_program_affiliate_sitesettings')->where('affiliate_id',$request->affiliate_id)->update($data);
     }


     return response()->json([
      'data' => '1',
      'success' => 'success'
  ]);  
   
   
}


   public function aboutusinfo(Request $request)
   {
    return view('Admin.aboutusinfo');
   }
   public function addteacher(Request $request)
   {
    return view('Admin.addteacher');
   }

   // Helper to ensure results table exists
   private function ensureResultsTable()
   {
       try {
           if (!\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_results')) {
               \Illuminate\Support\Facades\Schema::create('app_program_affiliate_results', function (\Illuminate\Database\Schema\Blueprint $table) {
                   $table->id();
                   $table->string('affiliate_id')->nullable();
                   $table->string('student_name');
                   $table->string('photo')->nullable();
                   $table->string('class')->nullable();
                   $table->string('section')->nullable();
                   $table->string('session')->nullable();
                   $table->string('marks')->nullable();
                   $table->string('rank')->nullable();
                   $table->string('exam_name')->nullable();
                   $table->string('status')->default('Active')->nullable();
                   $table->timestamps();
               });
           }
       } catch (\Exception $e) {
           // Ignore if already created
       }
   }

   // Our Results Page in Admin Panel
   public function ourresults(Request $request)
   {
       if (!Session::get('admin_login')) {
           if (Session::get('teacher_login')) {
               return redirect('staff/ourresults');
           }
           return redirect('admin/login');
       }

       $this->ensureResultsTable();

       // Handle direct POST submission if submitted directly to this route
       if ($request->isMethod('post')) {
           if ($request->has('deleted_id')) {
               return $this->delete_result($request);
           } elseif ($request->filled('id')) {
               return $this->edit_result($request);
           } else {
               return $this->add_result($request);
           }
       }

       return view('Admin.ourresults');
   }

   // Add New Result
   public function add_result(Request $request)
   {
       $this->ensureResultsTable();

       $path = "";
       if ($request->hasFile('photo')) {
           $file = $request->file('photo');
           $unique_id = uniqid();
           $name = $unique_id . '.' . $file->getClientOriginalExtension();
           $destinationPath = public_path('storage/results/');
           if (!file_exists($destinationPath)) {
               mkdir($destinationPath, 0777, true);
           }
           $file->move($destinationPath, $name);
           $path = "/storage/results/$name";
       }

       $data = [
           'affiliate_id' => $request->affiliate_id,
           'student_name' => $request->student_name,
           'photo'        => $path,
           'class'        => $request->class,
           'section'      => $request->section,
           'session'      => $request->session,
           'marks'        => $request->marks,
           'rank'         => $request->rank,
           'exam_name'    => $request->exam_name,
           'status'       => $request->status ?? 'Active',
           'created_at'   => Carbon::now(),
           'updated_at'   => Carbon::now(),
       ];

       DB::table('app_program_affiliate_results')->insert($data);

       if ($request->ajax() || $request->wantsJson()) {
           return response()->json([
               'success' => 'success',
               'message' => 'Result published successfully'
           ]);
       }

       return redirect()->route('ourresults')->with('success', 'Student result published successfully');
   }

   // Edit Result
   public function edit_result(Request $request)
   {
       $this->ensureResultsTable();

       $data = [
           'student_name' => $request->student_name,
           'class'        => $request->class,
           'section'      => $request->section,
           'session'      => $request->session,
           'marks'        => $request->marks,
           'rank'         => $request->rank,
           'exam_name'    => $request->exam_name,
           'status'       => $request->status ?? 'Active',
           'updated_at'   => Carbon::now(),
       ];

       if ($request->hasFile('photo')) {
           $file = $request->file('photo');
           $unique_id = uniqid();
           $name = $unique_id . '.' . $file->getClientOriginalExtension();
           $destinationPath = public_path('storage/results/');
           if (!file_exists($destinationPath)) {
               mkdir($destinationPath, 0777, true);
           }
           $file->move($destinationPath, $name);
           $data['photo'] = "/storage/results/$name";
       }

       DB::table('app_program_affiliate_results')
           ->where('id', $request->id)
           ->where('affiliate_id', $request->affiliate_id)
           ->update($data);

       if ($request->ajax() || $request->wantsJson()) {
           return response()->json([
               'success' => 'success',
               'message' => 'Result updated successfully'
           ]);
       }

       return redirect()->route('ourresults')->with('success', 'Student result updated successfully');
   }

   // Delete Result
   public function delete_result(Request $request)
   {
       $this->ensureResultsTable();

       $record = DB::table('app_program_affiliate_results')
           ->where('id', $request->deleted_id)
           ->where('affiliate_id', $request->affiliate_id)
           ->first();

       if ($record && !empty($record->photo)) {
           $oldFile = public_path(ltrim($record->photo, '/'));
           if (file_exists($oldFile)) {
               @unlink($oldFile);
           }
       }

       DB::table('app_program_affiliate_results')
           ->where('id', $request->deleted_id)
           ->where('affiliate_id', $request->affiliate_id)
           ->delete();

       if ($request->ajax() || $request->wantsJson()) {
           return response()->json([
               'success' => 'success',
               'message' => 'Result deleted successfully'
           ]);
       }

       return redirect()->route('ourresults')->with('success', 'Student result deleted successfully');
   }

   // Get Single Result Details (for Edit modal)
   public function get_result_details(Request $request)
   {
       $this->ensureResultsTable();

       $record = DB::table('app_program_affiliate_results')
           ->where('id', $request->id)
           ->first();

       return response()->json([
           'success' => 'success',
           'data'    => $record
       ]);
   }

      // Add Teacher
public function addteacherprofile(Request $request)
{
  
   $file = $request->file('picture');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/teacher/');
          
   $request->picture->move(public_path('storage/teacher/'),$name);
   
   $path= "/storage/teacher/$name";


   $data = array();

    
   $data['affiliate_id'] = $request->affiliate_id;
   $data['name'] = $request->name;
   $data['subject'] = $request->subject;
   $data['picture'] = $path;
   $data['designation'] =$request->designation;
   $data['overview'] = $request->overview;
   $data['twitter'] = $request->twitter;
   $data['facebook'] = $request->facebook;
   $data['youtube'] = $request->youtube;
   $data['linkedin'] = $request->linkedin;

   
 
   if (!empty($data)) {
     

   $sitesettings= DB::table('app_program_affiliate_teacher')->insert($data);
  


      return response()->json([
      'data' => $sitesettings,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}
      // Add Teacher
public function editteacher(Request $request)
{
  $path="";
   if($request->hasFile('picture')){
   $file = $request->file('picture');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/teacher/');
          
   $request->picture->move(public_path('storage/teacher/'),$name);
   
   $path= "/storage/teacher/$name";
}else{
    
}

   $data = array();

    
   $data['affiliate_id'] = $request->affiliate_id;
   $data['name'] = $request->name;
   $data['subject'] = $request->subject;
      if($request->hasFile('picture')){
    $data['picture'] = $path;
    }else{
    }
   
   $data['designation'] =$request->designation;
   $data['overview'] = $request->overview;
   $data['twitter'] = $request->twitter;
   $data['facebook'] = $request->facebook;
   $data['youtube'] = $request->youtube;
   $data['linkedin'] = $request->linkedin;

   
 
   if (!empty($data)) {
     

   $sitesettings= DB::table('app_program_affiliate_teacher')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $sitesettings,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

// Delete Teacher

// Delete BLog
public function deleteteacher(Request $request)
{
  
  
  
   $data = array();

    
   $data['affiliate_id'] = $request->affiliate_id;
   $data['id'] = $request->deleted_id;

  

   
 
   if (!empty($data)) {
     

   $course_list= DB::table('app_program_affiliate_teacher')->where('id',$request->deleted_id)->delete();
  
  
      return response()->json([
      'data' => $course_list,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}
   public function addfaq(Request $request)
   {
    return view('Admin.addfaq');
   }
         // Add FAQ
public function addfaqpoints(Request $request)
{
  
   $data = array();

   $data['affiliate_id'] = $request->affiliate_id;
   $data['question'] = $request->question;
   $data['answer'] = $request->answer;
   
   if (!empty($data)) {
     

   $faq= DB::table('app_program_affiliate_faq')->insert($data);
  


      return response()->json([
      'data' => $faq,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

// Edit FAQ

public function editfaq(Request $request)
{
    
    
    $affiliate_id=$request->affiliate_id;
    $id=$request->id;
    

$editfaq=DB::table('app_program_affiliate_faq')->where('affiliate_id',$affiliate_id)->where('id',$id)->first();
  
   
   return view('Admin.editfaq',compact('editfaq'));
}
public function staffeditfaq(Request $request)
{
    
    
    $affiliate_id=$request->affiliate_id;
    $id=$request->id;
    

$editfaq=DB::table('app_program_affiliate_faq')->where('affiliate_id',$affiliate_id)->where('id',$id)->first();
  
   
   return view('Admin.teacher.editfaq',compact('editfaq'));
}

// Update FAQ

public function updatefaq(Request $request)
{
    
     $affiliate_id=$request->affiliate_id;
    $id=$request->id;
    

     $data=array();
     
   $data['question'] = $request->question;
   $data['answer'] = $request-> answer;
 

   if (!empty($data)) {
     

   $affiliate_blogs= DB::table('app_program_affiliate_faq')->where('affiliate_id',$affiliate_id)->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_blogs,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}
// Manage FAQ Page
public function faqpage(Request $request)
{
  
   $file = $request->file('banner');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/faq/');
          
   $request->banner->move(public_path('storage/faq/'),$name);
   
   $path= "/storage/faq/$name";


   $data = array();

    
   $data['affiliate_id'] = $request->affiliate_id;
   $data['heading'] = $request->heading;
   $data['description'] = $request->description;
   $data['banner'] = $path;
 
   if (!empty($data)) {
     

   $faq_page= DB::table('app_program_faq_page')->insert($data);
  


      return response()->json([
      'data' => $faq_page,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

// Delete FAQ


public function deletefaq(Request $request)
{
  
  

   $data = array();

    
   $data['affiliate_id'] = $request->affiliate_id;
   $data['id'] = $request->id;


   
 
   if (!empty($data)) {
     

   $affiliate_faq= DB::table('app_program_affiliate_faq')->where('id',$request->id)->delete();
  


      return response()->json([
      'data' => $affiliate_faq,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}
   public function addcontactdetails(Request $request)
   {
    return view('Admin.addcontactdetails');
   }

     // Add Contact Details
   
public function contactdetails(Request $request)
{
  
   $file = $request->file('banner');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();


   $destinationPath= public_path('storage/contactus/');
          
   $request->banner->move(public_path('storage/contactus/'),$name);
   
   $path= "/storage/contactus/$name";


   $data = array();

    
   $data['affiliate_id'] = $request->affiliate_id;
   $data['banner'] = $path;
   $data['email'] =$request->email;
   $data['phone'] = $request->phone;
   $data['location'] = $request->location;
   $data['map'] = $request->map;

   
 
   if (!empty($data)) {
     

   $affiliate_contact= DB::table('app_program_affiliate_account')->update($data);
  


      return response()->json([
      'data' => $affiliate_contact,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}
   public function viewenquiry(Request $request)
   {
    return view('Admin.viewenquiry');
   }
   public function viewenquiry2024(Request $request)
   {
    return view('Admin.viewenquiry2024');
   }
   
   public function total_submitted_fee(Request $request){
    $student_id = $request->student_id;
    
    $total_submitted_fee = DB::table('app_program_affiliate_fee')
        ->where('student_id', $student_id)
        ->where('paid_status', 'Paid')
        ->sum('submited_fee');
        
   
    return response()->json([
        'data' => $total_submitted_fee,
        'success' => 'success'
    ]);
}

public function view_admission_api(Request $request)
{
    self::ensureStudentSetupTables();
    $affiliate_id = $request->input('affiliate_id') ?? ($request->session()->get('admin_login')[0]->id ?? 1487);
    $search        = $request->input('search');
    $source        = $request->input('source');
    $from_date     = $request->input('from_date');
    $to_date       = $request->input('to_date');
    $standard      = $request->input('class_type');
    $category      = $request->input('category');
    $gender        = $request->input('gender');
    $session_name  = $request->input('session_name');
    $transferto    = $request->input('transferto');
    $section       = $request->input('section');
    $location      = $request->input('location');

    $page = (int) $request->input('page', 1);
    $size = min((int) $request->input('size', 10), 50);

    // Main Query: Robust against NULLs, variations of status
    $query = DB::table('app_program_enquiries')
        ->select('app_program_enquiries.*')
        ->where(function ($q) use ($affiliate_id) {
            if ($affiliate_id) {
                $q->where('affiliate_id', $affiliate_id)->orWhereNull('affiliate_id');
            }
        })
        ->where(function ($q) {
            $q->where('is_admission', 1)
              ->orWhere('direct_admission', 1)
              ->orWhere('admission_status', 1);
        })
        ->where(function ($q) {
            $q->where('delete_status', 0)->orWhereNull('delete_status');
        })
        ->where(function ($q) {
            $q->where('upgrade_status', 0)->orWhereNull('upgrade_status');
        })
        ->where(function ($q) {
            $q->where('course_status', 0)->orWhereNull('course_status');
        })
        ->where(function ($q) {
            $q->whereIn(DB::raw('UPPER(COALESCE(status, "DONE"))'), ['DONE', 'DONE ', 'ACTIVE', 'COMPLETED'])
              ->orWhereNull('status')
              ->orWhere('status', '');
        });

    if (!empty($search) && $search !== 'undefined') {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
              ->orWhere('father_name', 'like', '%' . $search . '%')
              ->orWhere('phone', 'like', '%' . $search . '%')
              ->orWhere('admission_no', 'like', '%' . $search . '%')
              ->orWhere('roll_no', 'like', '%' . $search . '%')
              ->orWhere('subject', 'like', '%' . $search . '%');
        });
    }

    if (!empty($standard)) {
        $query->where('standard', $standard);
    }
    if (!empty($section)) {
        $query->where('section', $section);
    }
    if (!empty($location)) {
        $query->where('location', $location);
    }
    if (!empty($source)) {
        $query->where('source', $source);
    }
    if (!empty($session_name)) {
        $query->where('session_name', $session_name);
    }
    if (!empty($transferto)) {
        $query->where('transfer_name', $transferto);
    }
    if (!empty($category)) {
        $query->where('category', $category);
    }
    if (!empty($gender)) {
        $query->where('gender', $gender);
    }

    if (!empty($from_date) && !empty($to_date)) {
        $query->whereBetween('admission_date', [$from_date, $to_date]);
    } elseif (!empty($from_date)) {
        $query->where('admission_date', '>=', $from_date);
    } elseif (!empty($to_date)) {
        $query->where('admission_date', '<=', $to_date);
    }

    $query->orderBy('id', 'desc');

    $enquiries = $query->paginate($size);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}
public function view_course_completed_api(Request $request) {
    $affiliate_id = $request->input('affiliate_id');
    $search = $request->input('search');
    $source = $request->input('source');
    $from_date = $request->input('from_date');
    $to_date = $request->input('to_date');
    $standard = $request->input('class_type');
    $category = $request->input('category');
    $gender = $request->input('gender');
    $session_name = $request->input('session_name');
    $transferto = $request->input('transferto');
    $section = $request->input('section');
    $location = $request->input('location');
    $page = $request->input('page', 1);
    $size = min((int) $request->input('size', 10), 20); // Limit max size to 20
    $skip = ($page - 1) * $size;

    // Subquery for summing fee data
    $feeSubquery = DB::table('app_program_affiliate_fee')
        ->select(
            'student_id',
            DB::raw('SUM(submited_fee) as CollectedFee'),
            DB::raw('SUM(other_amount) as OtherAmount'),
            DB::raw('SUM(fines) as fine')
        )
        ->groupBy('student_id');

    // Main query
    $query = DB::table('app_program_enquiries')
        ->leftJoinSub($feeSubquery, 'fee_data', function ($join) {
            $join->on('fee_data.student_id', '=', 'app_program_enquiries.id');
        })
        ->select(
            'app_program_enquiries.id',
            'app_program_enquiries.name',
            'app_program_enquiries.l_name',
            'app_program_enquiries.phone',
            'app_program_enquiries.email',
            'app_program_enquiries.edu_qualification',
            'app_program_enquiries.dob',
            'app_program_enquiries.blood_group',
            'app_program_enquiries.domicile',
            'app_program_enquiries.religion',
            'app_program_enquiries.admission_no',
            'app_program_enquiries.roll_no',
            'app_program_enquiries.standard', 
            'app_program_enquiries.section',
            'app_program_enquiries.session_name',
            'app_program_enquiries.transfer_name',
            'app_program_enquiries.source',
            'app_program_enquiries.location',
            'app_program_enquiries.gender',
            'app_program_enquiries.category',
            'app_program_enquiries.admission_date',
            'app_program_enquiries.duration',
            'app_program_enquiries.address',
            'app_program_enquiries.father_name',
            'app_program_enquiries.father_phone',
            'app_program_enquiries.father_occuption',
            'app_program_enquiries.mother_name',
            'app_program_enquiries.mother_phone',
            'app_program_enquiries.pen_no',
            'app_program_enquiries.apar_id',
            'app_program_enquiries.student_remarks',
            'app_program_enquiries.g_total_fee',
            'app_program_enquiries.discount',
            'app_program_enquiries.total_fee',
            'app_program_enquiries.login_email',
            'app_program_enquiries.login_status',
            'app_program_enquiries.course_status',
            'app_program_enquiries.login_password',
            'app_program_enquiries.transport_fee',
            'app_program_enquiries.photo',
            'app_program_enquiries.id_proof',
            'app_program_enquiries.city',
            'app_program_enquiries.state',
            'app_program_enquiries.address_proof',
            'app_program_enquiries.created_at'
        )
        ->where('app_program_enquiries.is_admission', 1)
        ->where('app_program_enquiries.upgrade_status', 0)
        ->where('app_program_enquiries.status', 'DONE')
        ->where('app_program_enquiries.course_status', 1)
        ->where('app_program_enquiries.delete_status', 0)
        ->where('app_program_enquiries.affiliate_id', $affiliate_id);

    // Filters
    if (!empty($search) && $search !== 'undefined') {
        $query->where(function ($q) use ($search) {
            $q->where('app_program_enquiries.name', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.father_name', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.phone', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.admission_no', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.roll_no', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.subject', 'like', '%' . $search . '%');
        });
    }

    if (!empty($standard)) {
        $query->where('app_program_enquiries.standard', $standard);
    }

    if (!empty($section)) {
        $query->where('app_program_enquiries.section', $section);
    }
    if (!empty($location)) {
        $query->where('app_program_enquiries.location', $location);
    }

    if (!empty($source)) {
        $query->where('app_program_enquiries.source', $source);
    }

    if (!empty($session_name)) {
        $query->where('app_program_enquiries.session_name', $session_name);
    }

    if (!empty($transferto)) {
        $query->where('app_program_enquiries.transfer_name', $transferto);
    }

    if (!empty($category)) {
        $query->where('app_program_enquiries.category', $category);
    }

    if (!empty($gender)) {
        $query->where('app_program_enquiries.gender', $gender);
    }

    if (!empty($from_date) && !empty($to_date)) {
        $query->whereBetween('app_program_enquiries.admission_date', [$from_date, $to_date]);
    } elseif (!empty($from_date)) {
        $query->where('app_program_enquiries.admission_date', '>=', $from_date);
    } elseif (!empty($to_date)) {
        $query->where('app_program_enquiries.admission_date', '<=', $to_date);
    }

    // Ordering and pagination
    if ((int)$affiliate_id === 1540) {
        $query->orderByRaw("CASE WHEN app_program_enquiries.roll_no IS NULL OR app_program_enquiries.roll_no = '' THEN 1 ELSE 0 END")
              ->orderBy('app_program_enquiries.roll_no', 'asc');
    } elseif ((int)$affiliate_id === 2690) {
        $query->orderBy('app_program_enquiries.name', 'asc');
    } elseif ((int)$affiliate_id === 1835) {
        // ✅ Numeric descending order of roll_no
        $query->orderByRaw('CAST(app_program_enquiries.roll_no AS UNSIGNED) DESC');
    } else {
        $query->orderBy('app_program_enquiries.id', 'desc');
    }

    $enquiries = $query->paginate($size, ['*'], 'page', $page);

    // Response
    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}

public function view_upgraded_admission_api(Request $request) {
    $affiliate_id = $request->input('affiliate_id');
    $search = $request->input('search');
    $source = $request->input('source');
    $from_date = $request->input('from_date');
    $to_date = $request->input('to_date');
    $standard = $request->input('class_type');
    $session_name = $request->input('session_name');
    $section = $request->input('section');
    $page = $request->input('page', 1);
    $size = $request->input('size'); // Use a default page size of 15 if not provided

    $skip = ($page - 1) * $size;

    // Start building the query

        
$query = DB::table('app_program_enquiries')
    ->leftJoin('app_program_affiliate_fee', 'app_program_affiliate_fee.student_id', '=', 'app_program_enquiries.id')
    ->select(
        'app_program_enquiries.*',
        DB::raw('SUM(app_program_affiliate_fee.submited_fee) as CollectedFee'),
        DB::raw('SUM(app_program_affiliate_fee.other_amount) as OtherAmount'),
        DB::raw('SUM(app_program_affiliate_fee.fines) as fine'),
        DB::raw('app_program_enquiries.total_fee - SUM(app_program_affiliate_fee.submited_fee) as dueFee'),
        DB::raw('COUNT(app_program_enquiries.id) as TotalCount') // Count of records
    )
    ->where('app_program_enquiries.is_admission', '=', '1')
    ->where('app_program_enquiries.upgrade_status', '=', '1')
    ->where('app_program_enquiries.status', '=', 'DONE')
    ->where('app_program_enquiries.delete_status', '=', '0')
    ->where('app_program_enquiries.affiliate_id', $affiliate_id)
    ->groupBy('app_program_enquiries.id', 'app_program_enquiries.total_fee');



    // Apply filters
    if (!empty($search) && ($search != 'undefined')) {
        $query->where(function($q) use ($search) {
            $q->where('app_program_enquiries.name', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.phone', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.admission_no', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.roll_no', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.subject', 'like', '%' . $search . '%');
        });
    }

    if (!empty($standard)) {
        $query->where('app_program_enquiries.standard', '=', $standard);
    }

    if (!empty($section)) {
        $query->where('app_program_enquiries.section', '=', $section);
    }

    if (!empty($source)) {
        $query->where('app_program_enquiries.source', '=', $source);
    }
    if (!empty($session_name)) {
        $query->where('app_program_enquiries.session_name', '=', $session_name);
    }

    if (!empty($from_date) && !empty($to_date)) {
        $query->whereBetween('app_program_enquiries.admission_date', [$from_date, $to_date]);
    } elseif (!empty($from_date)) {
        $query->where('app_program_enquiries.admission_date', '>=', $from_date);
    } elseif (!empty($to_date)) {
        $query->where('app_program_enquiries.admission_date', '<=', $to_date);
    }

    // Clone the query for counting total records
    $totalQuery = clone $query;


    // Fetch paginated results
    $enquiries = $query->orderBy('id', 'desc')->skip($skip)->take($size)->get(); 

    // Get the total number of records from the cloned query
$total = DB::table('app_program_enquiries')->where('app_program_enquiries.is_admission', '=', '1')
    ->where('app_program_enquiries.status', '=', 'DONE')
    ->where('app_program_enquiries.delete_status', '=', '0')
    ->where('app_program_enquiries.affiliate_id', $affiliate_id)
    ->where('app_program_enquiries.upgrade_status', '=', '1')
    ->count();

    return response()->json([
        'data' => $enquiries,
        'current_page' => $page,
        'last_page' => ceil($total / $size), // Use $size instead of hardcoded 10
        'per_page' => $size, // Use $size instead of hardcoded 10
        'total' => $total,
        'success' => 'success'
    ]);
}




public function view_admission_trash_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $source = $request->source;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $standard = $request->class_type;
    $section = $request->section;

    $query = DB::table('app_program_enquiries')
        ->where('is_admission','=','1')
        ->where('status','=','DONE')
        ->where('delete_status','=','1')
        ->where('affiliate_id',$affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
              ->orWhere('phone', 'like', '%' . $search . '%')
              ->orWhere('subject', 'like', '%' . $search . '%');
        });
    }

    if ($standard) {
        $query->where('standard', $standard);
    }
    if ($section) {
        $query->where('section', $section);
    }
    if ($source) {
        $query->where('source', $source);
    } 

    if ($from_date && $to_date) {
        $query->whereBetween('admission_date', [$from_date, $to_date]);
    } elseif ($from_date) {
        $query->whereDate('admission_date', '>=', $from_date);
    } elseif ($to_date) {
        $query->whereDate('admission_date', '<=', $to_date);
    }

       $grand_total = $query->sum('total_fee');
    

    $enquiries = $query->orderBy('roll_no', 'desc')->paginate(15);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'grand_total' => $grand_total,
        'success' => 'success'
    ]);
}
 
public function view_enquiry_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $source = $request->source;
    $subject = $request->subject;
    $location = $request->location;
    $today = now()->toDateString(); // 2025-12-03

    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $status = $request->status;
  

    $query = DB::table('app_program_enquiries')
           ->leftjoin('app_program_admin_teacher','app_program_admin_teacher.id','app_program_enquiries.staff_id')
           ->select('app_program_enquiries.*','app_program_admin_teacher.name as staff_name')
        ->where('app_program_enquiries.affiliate_id', $affiliate_id)
        ->where('app_program_enquiries.delete_status','=', '0')
        ->where('app_program_enquiries.direct_admission','=', '0');

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('app_program_enquiries.name', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.phone', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.subject', 'like', '%' . $search . '%');
        });
    }

    if ($source) {
        $query->where('app_program_enquiries.source', $source);
    }
  
    
    if ($location) {
        $query->where('app_program_enquiries.location', $location);
    }
  

    if ($from_date && $to_date) {
        $query->whereBetween('app_program_enquiries.enquiry_date', [$from_date, $to_date]);
    } elseif ($from_date) {
        $query->where('app_program_enquiries.enquiry_date', '=', $from_date);
    } elseif ($to_date) {
        $query->where('app_program_enquiries.enquiry_date', '=', $to_date);
    }

    if ($status != 'null' && $status != null) {
        $query->where('app_program_enquiries.status', $status);
    }
    if ($subject != 'Select' && $subject != null) {
        $query->where('app_program_enquiries.subject', $subject);
    }


    $countQuery = clone $query;


  $statusCounts = [
        'Active'   => (clone $countQuery)->where('app_program_enquiries.status', 'Active')->count(),
        'Inactive' => (clone $countQuery)->where('app_program_enquiries.status', 'Inactive')->count(),
        'Done'     => (clone $countQuery)->where('app_program_enquiries.status', 'Done')->count(),
        'Rejected' => (clone $countQuery)->where('app_program_enquiries.status', 'Rejected')->count(),
    ];

    if($affiliate_id == '2065'){
      $enquiries = $query->orderBy('app_program_enquiries.enquiry_date', 'desc')->paginate(20);  
    }else if($affiliate_id == '2066'){
        
          $enquiries = $query->orderBy('app_program_enquiries.enquiry_date', 'desc')->paginate(20);    
    }else{
     $enquiries = $query->orderBy('app_program_enquiries.enquiry_date', 'desc')->paginate(15);   
    }
    
$followup_data = $query
    ->where('app_program_enquiries.follow_date', '=', $today)
    ->orderBy('app_program_enquiries.enquiry_date', 'desc')
    ->get();
    
    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'statusCounts' => $statusCounts,
        'followup_data' => $followup_data,
        'success' => 'success'
    ]);
}

public function view_visitors_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;

    $query = DB::table('app_program_affiliate_visitors')
        ->where('affiliate_id', $affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('visitor_name', 'like', '%' . $search . '%')
              ->orWhere('phone', 'like', '%' . $search . '%')
              ->orWhere('id_card', 'like', '%' . $search . '%');
        });
    }

    

    if ($from_date && $to_date) {
        $query->whereBetween('date', [$from_date, $to_date]);
    } elseif ($from_date) {
    
        $query->where('date', '=', $from_date);
    } elseif ($to_date) {
        $query->where('date', '=', $to_date);
    }

  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}


public function student_category_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;

    $query = DB::table('app_program_affiliate_student_category')
        ->where('affiliate_id', $affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('category', 'like', '%' . $search . '%');
        });
    }

    


  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}

public function student_section_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;

    $query = DB::table('app_program_student_section')
        ->where('affiliate_id', $affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('category', 'like', '%' . $search . '%');
        });
    }

    


  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}

public function student_class_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;

    $query = DB::table('app_program_student_class')
        ->where('affiliate_id', $affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('class_name', 'like', '%' . $search . '%');
        });
    }

    


  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}

public function student_session_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;

    $query = DB::table('app_program_student_session')
        ->where('affiliate_id', $affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('session_name', 'like', '%' . $search . '%');
        });
    }

    


  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}

public function student_location_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;

    $query = DB::table('app_program_student_location')
        ->where('affiliate_id', $affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('location_name', 'like', '%' . $search . '%');
        });
    }

    


  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}

public function view_generalcalls_api(Request $request) {
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_calls')) {
            \Illuminate\Support\Facades\Schema::table('app_program_affiliate_calls', function (\Illuminate\Database\Schema\Blueprint $table) {
                if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'standard')) {
                    $table->string('standard')->nullable();
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'section')) {
                    $table->string('section')->nullable();
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'student_name')) {
                    $table->string('student_name')->nullable();
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'call_from')) {
                    $table->string('call_from')->nullable();
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'talk_with')) {
                    $table->string('talk_with')->nullable();
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'remarks')) {
                    $table->text('remarks')->nullable();
                }
            });
        }
    } catch (\Exception $e) {}
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $call_type = $request->call_type;
    $standard = $request->standard;
    $section = $request->section;

    $query = DB::table('app_program_affiliate_calls')
        ->where('affiliate_id', $affiliate_id);

    if ($standard && $standard !== 'all' && $standard !== 'Select' && $standard !== 'All Standards') {
        $query->where('standard', $standard);
    }

    if ($section && $section !== 'all' && $section !== 'Select' && $section !== 'All Sections') {
        $query->where('section', $section);
    }

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
              ->orWhere('phone', 'like', '%' . $search . '%')
              ->orWhere('student_name', 'like', '%' . $search . '%')
              ->orWhere('call_from', 'like', '%' . $search . '%')
              ->orWhere('talk_with', 'like', '%' . $search . '%')
              ->orWhere('remarks', 'like', '%' . $search . '%')
              ->orWhere('standard', 'like', '%' . $search . '%')
              ->orWhere('section', 'like', '%' . $search . '%');
        });
    }

    

    if ($call_type) {
        $query->where('call_type', $call_type);
    } 
    

    if ($from_date && $to_date) {
        $query->whereBetween('date', [$from_date, $to_date]);
    } elseif ($from_date) {
    
        $query->where('date', '=', $from_date);
    } elseif ($to_date) {
        $query->where('date', '=', $to_date);
    }

  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}

public function view_complains_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $call_type = $request->call_type;
    $status = $request->status;

    $query = DB::table('app_program_affiliate_complain')
        ->where('affiliate_id', $affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
              ->orWhere('phone', 'like', '%' . $search . '%');
        });
    }

    

    if ($call_type) {
        $query->where('complain_type', $call_type);
    } 
    

    
      if ($status != 'null' && $status != null) {
        $query->where('status', $status);
    }

    if ($from_date && $to_date) {
        $query->whereBetween('date', [$from_date, $to_date]);
    } elseif ($from_date) {
    
        $query->where('date', '=', $from_date);
    } elseif ($to_date) {
        $query->where('date', '=', $to_date);
    }

  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}

public function view_postal_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $call_type = $request->call_type;

    $query = DB::table('app_program_affiliate_postal')
        ->where('affiliate_id', $affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
              ->orWhere('phone', 'like', '%' . $search . '%');
        });
    }

    

    if ($call_type) {
        $query->where('parcel_type', $call_type);
    } 
    

    if ($from_date && $to_date) {
        $query->whereBetween('date', [$from_date, $to_date]);
    } elseif ($from_date) {
    
        $query->where('date', '=', $from_date);
    } elseif ($to_date) {
        $query->where('date', '=', $to_date);
    }

  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}


public function view_source_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $call_type = $request->call_type;

    $query = DB::table('app_program_enquiry_source')
        ->where('affiliate_id', $affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('source', 'like', '%' . $search . '%');
        });
    }

    

    if ($call_type) {
        $query->where('parcel_type', $call_type);
    } 
    

    if ($from_date && $to_date) {
        $query->whereBetween('date', [$from_date, $to_date]);
    } elseif ($from_date) {
    
        $query->where('date', '=', $from_date);
    } elseif ($to_date) {
        $query->where('date', '=', $to_date);
    }

  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}

public function view_income_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search     = $request->search;
    $from_date    = $request->from_date;
    $to_date      = $request->to_date;
    $income_head  = $request->income_head_search;
    $include_fee  = $request->include_fee; 

    // 1. Build the base Income Query
    $incomes = DB::table('app_program_incomes')
        ->select(
            'id', 
            'affiliate_id', 
            DB::raw("NULL as student_id"), 
            'income_head', 
            'name', 
            'invoice_no', 
            'amount', 
            'date', 
            'document', 
            'description', 
            DB::raw("'Income' as record_type")
        )
        ->where('affiliate_id', $affiliate_id);

    if ($search) {
        $incomes->where(function($q) use ($search) {
            $q->where('name', 'like', "%$search%")
              ->orWhere('income_head', 'like', "%$search%")
              ->orWhere('amount', 'like', "%$search%")
              ->orWhere('invoice_no', 'like', "%$search%");
        });
    }

    if (!empty($from_date) && !empty($to_date)) {
        $incomes->whereBetween('date', [$from_date, $to_date]);
    } elseif (!empty($from_date)) {
        $incomes->whereDate('date', '>=', $from_date);
    } elseif (!empty($to_date)) {
        $incomes->whereDate('date', '<=', $to_date);
    }

    if ($income_head) {
        $incomes->where('income_head', $income_head);
    }

    $total_standard_income = (clone $incomes)->sum('amount');
    $total_fee_income = 0;

    // 2. Build the Fee Query and UNION it (only if toggle is checked)
    if ($include_fee === 'true') {
        $fees = DB::table('app_program_affiliate_fee')
            ->leftJoin('app_program_enquiries', 'app_program_affiliate_fee.student_id', '=', 'app_program_enquiries.id')
            ->select(
                'app_program_affiliate_fee.id', 
                'app_program_affiliate_fee.affiliate_id', 
                'app_program_affiliate_fee.student_id', 
                DB::raw("'Student Fee' as income_head"), 
                DB::raw("TRIM(CONCAT(IFNULL(app_program_enquiries.name, ''), ' ', IFNULL(app_program_enquiries.l_name, ''))) as name"), 
                'app_program_affiliate_fee.receipet_no as invoice_no', 
                'app_program_affiliate_fee.submited_fee as amount', 
                'app_program_affiliate_fee.date', 
                DB::raw("NULL as document"), 
                DB::raw("'Fee Payment' as description"), 
                DB::raw("'Fee' as record_type")
            )
            ->where('app_program_affiliate_fee.paid_status', '=', 'Paid')
            ->where('app_program_affiliate_fee.affiliate_id', $affiliate_id);

        if ($search) {
            $fees->where(function($q) use ($search) {
                $q->where('app_program_enquiries.name', 'like', "%$search%")
                  ->orWhere('app_program_enquiries.l_name', 'like', "%$search%")
                  ->orWhere('app_program_affiliate_fee.submited_fee', 'like', "%$search%") 
                  ->orWhere('app_program_affiliate_fee.receipet_no', 'like', "%$search%");
            });
        }
        
        if (!empty($from_date) && !empty($to_date)) {
            $fees->whereBetween('app_program_affiliate_fee.date', [$from_date, $to_date]);
        } elseif (!empty($from_date)) {
            $fees->whereDate('app_program_affiliate_fee.date', '>=', $from_date);
        } elseif (!empty($to_date)) {
            $fees->whereDate('app_program_affiliate_fee.date', '<=', $to_date);
        }

        if ($income_head && $income_head !== 'Student Fee') {
            $fees->whereRaw('1 = 0'); 
        }

        $total_fee_income = (clone $fees)->sum('app_program_affiliate_fee.submited_fee');

        $incomes->unionAll($fees);
    }

    // 3. Wrap in a subquery to correctly paginate
    $querySql = $incomes->toSql();
    $finalQuery = DB::table(DB::raw("($querySql) as combined_table"))
        ->mergeBindings($incomes);

    $overall_total = $total_standard_income + $total_fee_income;
    $enquiries = $finalQuery->orderBy('date', 'desc')->paginate(10); 

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total_records' => $enquiries->total(),
        'total_standard_income' => $total_standard_income,
        'total_fee_income'      => $total_fee_income,
        'overall_total'         => $overall_total,
        'success' => 'success'
    ]);
}


public function view_adv_banner_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
  

    $query = DB::table('app_program_adv_banner')
        ->where('affiliate_id', $affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('url', 'like', '%' . $search . '%');
            
        });
    }

    


    $enquiries = $query->orderBy('id', 'desc')->paginate(5);
    

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}

  public function adv_banner_status(Request $request){
      
          $id=$request->id;
    $data=array();
    $data['status']=$request->status;
    if(!empty($id)){
        
      $update=DB::table('app_program_adv_banner')->where('id',$id)->update($data);  
      
       return response()->json([
            'data' => $update,
            'success' => 'success'
        ]); 
    }
    
  }
public function view_expense_api(Request $request) {

    $affiliate_id = $request->affiliate_id;
    $search       = $request->search;
    $from_date    = $request->from_date;
    $to_date      = $request->to_date;
    $expense_head = $request->income_head_search;

    $query = DB::table('app_program_expenses')
        ->where('affiliate_id', $affiliate_id);

    // 🔍 Search
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%$search%")
              ->orWhere('expense_head', 'like', "%$search%")
              ->orWhere('amount', 'like', "%$search%")
              ->orWhere('invoice_no', 'like', "%$search%");
        });
    }

    // 📅 Date filter (clean)
    if (!empty($from_date) && !empty($to_date)) {
        $query->whereBetween('date', [$from_date, $to_date]);
    } elseif (!empty($from_date)) {
        $query->whereDate('date', '>=', $from_date);
    } elseif (!empty($to_date)) {
        $query->whereDate('date', '<=', $to_date);
    }

    // 📂 Expense head
    if ($expense_head) {
        $query->where('expense_head', $expense_head);
    }

    // ✅ Clone query for SUM
    $totalAmount = (clone $query)->sum('amount');

    // 📄 Pagination
    $enquiries = $query->orderBy('id', 'desc')->paginate(500);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total_records' => $enquiries->total(),
        'total_amount' => $totalAmount, // ✅ added
        'success' => 'success'
    ]);
}

public function view_transfer_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $call_type = $request->call_type;

    $query = DB::table('app_program_enquiry_transfer')
        ->where('affiliate_id', $affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('transfer', 'like', '%' . $search . '%');
        });
    }

    

   
    

    if ($from_date && $to_date) {
        $query->whereBetween('date', [$from_date, $to_date]);
    } elseif ($from_date) {
    
        $query->where('date', '=', $from_date);
    } elseif ($to_date) {
        $query->where('date', '=', $to_date);
    }

  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}

public function view_reason_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $call_type = $request->call_type;

    $query = DB::table('app_program_enquiry_reason')
        ->where('affiliate_id', $affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('reason', 'like', '%' . $search . '%');
        });
    }

    

  
    

    if ($from_date && $to_date) {
        $query->whereBetween('date', [$from_date, $to_date]);
    } elseif ($from_date) {
    
        $query->where('date', '=', $from_date);
    } elseif ($to_date) {
        $query->where('date', '=', $to_date);
    }

  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}



   
   public function visitors(Request $request)
   {
    return view('Admin.visitors');
   }
   
   public function generalcalls(Request $request)
   {
    return view('Admin.generalcalls');
   }
   
   public function postals(Request $request)
   {
    return view('Admin.postals');
   }
   
   
   public function complains(Request $request)
   {
    return view('Admin.complain');
   }
   
   public function addblog(Request $request)
   {
      
    return view('Admin.addblog');
   }
// Add Blogs


      public function addblogsdetails(Request $request)
      {
          $heading = $request->heading;
         $file = $request->file('banner');
         $unique_id = uniqid();
         $name = $unique_id.'.'.$file->getClientOriginalExtension();
         
      
         $destinationPath= public_path('storage/blogs/');
                
         $request->banner->move(public_path('storage/blogs/'),$name);
         
         $path= "/storage/blogs/$name";
      
      
         $slug = "";
         $slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($heading)));
      
         $data = array();
      
          
         $data['affiliate_id'] = $request->affiliate_id;
         $data['banner'] = $path;
         $data['blogger_name'] = $request->blogger_name;
         $data['heading'] = $heading;
         $data['blog_slug'] = $slug;
         $data['desceription'] =$request->desceription;
         $data['paragraph'] = $request->paragraph;
     
      
         
       
         if (!empty($data)) {
           
      
         $affiliate_blogs= DB::table('app_program_affiliate_blogs')->insert($data);
        
      
      
            return response()->json([
            'data' => $affiliate_blogs,
            'success' => 'success'
        ]); 
          
        } else {
          
           return response()->json([
            'success'=>'error'
         ]);
           
        } 
      }

   public function manageblog(Request $request)
   {
    return view('Admin.manageblog');
   }

   // Manage Blog Page
   
public function manageblogpage(Request $request)
{
  
   $file = $request->file('banner');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();


   $destinationPath= public_path('storage/blogpage/');
          
   $request->banner->move(public_path('storage/blogpage/'),$name);
   
   $path= "/storage/blogpage/$name";


   $data = array();

    
   $data['affiliate_id'] = $request->affiliate_id;
   $data['banner'] = $path;
   $data['heading'] =$request->heading;
   $data['description'] = $request->description;

   
 
   if (!empty($data)) {
     

   $sitesettings= DB::table('app_program_blog_page')->insert($data);
  


      return response()->json([
      'data' => $sitesettings,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

// Delete Blog


// Delete BLog
public function deleteblog(Request $request)
{
  
  

   $data = array();

    
   $data['affiliate_id'] = $request->affiliate_id;
   $data['id'] = $request->id;

  

   
 
   if (!empty($data)) {
     

   $course_list= DB::table('app_program_affiliate_blogs')->where('id',$request->id)->delete();
  
  
      return response()->json([
      'data' => $course_list,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

   public function fee(Request $request)
   {
    return view('Admin.fee');
   }

   // Add Fee Details

    
    public function feedetails(Request $request)
    {
    $submited_fee=$request->fee_due;
    $data = array();
    
    
    $data['affiliate_id'] = $request->affiliate_id;
    $data['student_id'] = $request->student_id;
      if (!empty($request->cheque_no)) {
    $data['transaction_id'] = $request->cheque_no;  
    $data['cheque_no'] = $request->cheque_no;
      }else{
    $data['transaction_id'] = $request->transaction_id;  
      }
    $data['date'] = $request->date;
    $data['receipet_no'] = $request->receipet_no;
    $data['online_offline_payment_option'] = $request->online_offline_payment_option;
    $data['payment_mode'] = $request->payment_mode;
    $data['fee_amount'] = $request->total_fee;
    $data['submited_fee'] = $request->fee_due;

    if (!empty($data)) {
    
    $student_detail=DB::table('app_program_enquiries')->where('id',$request->student_id)->first();
    
    
    
    $fee_due=$student_detail->fee_due;
    $fee_due=$fee_due - $submited_fee;
    
  
      $enquiry=array();
     $enquiry['fee_due'] = $fee_due;
    $affiliate_fee= DB::table('app_program_enquiries')->where('id',$request->student_id)->update($enquiry);
    
    
    $affiliate_fee= DB::table('app_program_affiliate_fee')->insert($data);
    
    
    
    return response()->json([
    'data' => $affiliate_fee,
    'success' => 'success'
    ]); 
    
    } else {
    
    return response()->json([
    'success'=>'error'
    ]);
    
    } 
    }
    
    
    public function edit_feedetails(Request $request)
    {
    
    
    
    $data = array();
    
    
    $data['affiliate_id'] = $request->affiliate_id;
    $data['transaction_id'] = $request->transaction_id;
    $data['receipet_no'] = $request->receipet_no;
    $data['date'] = $request->date;
    $data['payment_mode'] = $request->payment_mode;
    $data['fee_amount'] = $request->fee_amount;

    
    if (!empty($data)) {
    
    
    $affiliate_fee= DB::table('app_program_affiliate_fee')->where('id',$request->id)->update($data);
    
    
    
    return response()->json([
    'data' => $affiliate_fee,
    'success' => 'success'
    ]); 
    
    } else {
    
    return response()->json([
    'success'=>'error'
    ]);
    
    } 
    }
    
      public function delete_feedetails(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_affiliate_fee')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
    
    public function sitesettings(Request $request)
    {
       $country=DB::table('app_program_countries')->get();

       return view('Admin.sitesettings',compact('country'));
    }

    // Manage About Page
    public function manageaboutpage(Request $request)
    {
        $path = "";
        $data = array();
        
        $destinationPath = public_path('storage/homepage/aboutpage/');
        if (!file_exists($destinationPath)) {
            @mkdir($destinationPath, 0777, true);
        }
        
        if($request->hasFile('banner')){
            $file = $request->file('banner');
            $unique_id = uniqid();
            $name = $unique_id.'.'.$file->getClientOriginalExtension();
            $request->banner->move($destinationPath, $name);
            $path = "/storage/homepage/aboutpage/$name";
        }

        if($request->hasFile('sec2_image')){
            $file2 = $request->file('sec2_image');
            $unique_id2 = uniqid();
            $name2 = 'sec2_'.$unique_id2.'.'.$file2->getClientOriginalExtension();
            $file2->move($destinationPath, $name2);
            $data['sec2_image'] = "/storage/homepage/aboutpage/$name2";
        }

        $data['affiliate_id'] = $request->affiliate_id;
        if($path !== ""){
            $data['banner'] = $path;
        }
        if($request->has('heading')) $data['heading'] = $request->heading;
        if($request->has('short_desc')) $data['short_desc'] = $request->short_desc;
        if($request->has('high_desc')) $data['high_desc'] = $request->high_desc;
        if($request->has('long_desc')) $data['long_desc'] = $request->long_desc;
        if($request->has('student')) $data['student'] = $request->student;
        if($request->has('branch')) $data['branch'] = $request->branch;

        // Section 2 ("Who We Are") fields
        if($request->has('sec2_tag')) $data['sec2_tag'] = $request->sec2_tag;
        if($request->has('sec2_heading')) $data['sec2_heading'] = $request->sec2_heading;
        if($request->has('sec2_desc')) $data['sec2_desc'] = $request->sec2_desc;
        if($request->has('sec2_quote')) $data['sec2_quote'] = $request->sec2_quote;
        if($request->has('point1')) $data['point1'] = $request->point1;
        if($request->has('point2')) $data['point2'] = $request->point2;
        if($request->has('point3')) $data['point3'] = $request->point3;
        if($request->has('point4')) $data['point4'] = $request->point4;

        // Auto-heal database: add any missing columns on the fly
        try {
            $existingCols = \Illuminate\Support\Facades\Schema::getColumnListing('app_program_page_aboutus');
            foreach ($data as $colName => $val) {
                if (!in_array($colName, $existingCols)) {
                    try {
                        \Illuminate\Support\Facades\DB::statement("ALTER TABLE `app_program_page_aboutus` ADD COLUMN `$colName` TEXT NULL");
                    } catch (\Exception $colEx) {}
                }
            }
        } catch (\Exception $schemaEx) {}

        $old = DB::table('app_program_page_aboutus')->where('affiliate_id', $request->affiliate_id)->first();

        if (!empty($data)) {
            if (!$old) {
                $page_aboutus = DB::table('app_program_page_aboutus')->insert($data);
            } else {
                $page_aboutus = DB::table('app_program_page_aboutus')->where('affiliate_id', $request->affiliate_id)->update($data);
            }

            return response()->json([
                'data' => $page_aboutus,
                'success' => 'success'
            ]); 
        } else {
            return response()->json([
                'success'=>'error'
            ]);
        } 
    }


public function homepage(Request $request)
{
    /*
    |--------------------------------------------------------------------------
    | Get First Affiliate Account
    |--------------------------------------------------------------------------
    */

    $account = DB::table('app_program_affiliate_account')
        ->orderBy('id', 'asc')
        ->first();

    if (!$account) {
        abort(404, 'Affiliate account not found.');
    }

    $affiliateId = $account->id;

    /*
    |--------------------------------------------------------------------------
    | Website Status
    |--------------------------------------------------------------------------
    */

    if ((string) $account->website_status === '0') {
        return view('underreviewsite');
    }

    /*
    |--------------------------------------------------------------------------
    | Homepage Data
    |--------------------------------------------------------------------------
    */

    $header_home = DB::table('app_program_affiliate_manage_home')
        ->where('affiliate_id', $affiliateId)
        ->first();

    $home_aboutus = DB::table('app_program_home_aboutus')
        ->where('affiliate_id', $affiliateId)
        ->first();

    $data_counter = DB::table('app_program_home_datacounter')
        ->where('affiliate_id', $affiliateId)
        ->first();

    $home_chooseus = DB::table('app_program_home_chooseus')
        ->where('affiliate_id', $affiliateId)
        ->first();

    $course = DB::table('app_program_affliliate_course_listing')
        ->where('affiliate_id', $affiliateId)
        ->where('active', 1)
        ->orderBy('id', 'desc')
        ->get();

    $home_watchus = DB::table('app_program_home_watchus')
        ->where('affiliate_id', $affiliateId)
        ->first();

    $blogs = DB::table('app_program_affiliate_blogs')
        ->where('affiliate_id', $affiliateId)
        ->orderBy('id', 'desc')
        ->get();

    $mission = DB::table('app_program_home_mission')
        ->where('affiliate_id', $affiliateId)
        ->first();

    $sitesettings = DB::table('app_program_affiliate_sitesettings')
        ->where('affiliate_id', $affiliateId)
        ->first();

    /*
    |--------------------------------------------------------------------------
    | Return Homepage
    |--------------------------------------------------------------------------
    */

    return view('welcome', compact(
        'account',
        'affiliateId',
        'header_home',
        'home_aboutus',
        'data_counter',
        'home_chooseus',
        'course',
        'home_watchus',
        'blogs',
        'mission',
        'sitesettings'
    ));
}
public function profilepage(Request $request)
{
   return view('Admin.updateprofile');
}
public function updateprofile(Request $request)
{
        $path ="";
        $business_name=$request->business_name;
        $data = array();
        
        if($request->hasFile('logo')){
        
        
        $file = $request->file('logo');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/logo/');
        
        $request->logo->move(public_path('storage/logo/'),$name);
        
        $path= "/storage/logo/$name";
        $data['logo'] = $path;
        
        }
        else{
        
        
        
        }
    
 
   
   $password = md5($request->password);
   $data['business_address'] = $request->business_address;
   $data['business_type'] = $request->business_type;
   $data['email'] = $request->email;
   $data['contact'] = $request->contact;
    if(($request->password) === ""){

    }else{
        
         $data['password_show'] = $request->password;
         $data['password'] = $password;  
    }
   
   


   if (!empty($data)) {
     


      $update_profile= DB::table('app_program_affiliate_account')->where('id',$request->affiliate_id)->update($data);
             $request->session()->flush();
             
           $relogindata= DB::table('app_program_affiliate_account')->where('id',$request->affiliate_id)->first();

        $datalogin =  DB::table('app_program_affiliate_account')
    ->where('email', '=', $relogindata->email)
    ->where('password', '=', $relogindata->password)
    ->where('status','=','1')
    ->get();

    session()->put('admin_login',$datalogin);
     
      return response()->json([
      'data' => $update_profile,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 

}


// Preview Function 

public function preview(Request $request)
{
   return view('Admin.preview');
}
public function aboutpreview(Request $request)
{
   return view('Admin.preabout');
}
public function coursepreview(Request $request)
{
   return view('Admin.precourse');
}
public function faqpreview(Request $request)
{
   return view('Admin.prefaq');
}
public function blogpreview(Request $request)
{
   return view('Admin.preblog');
}
public function precontact(Request $request)
{
   return view('Admin.precontact');
}


public function premuim(Request $request){
    
    
  $validity = $request->validity;
  $affiliate_id = $request->affiliate_id;
 
 $today_date = Carbon::now();
 $expiry = Carbon::now()->addDays($validity);
     
    $data= array();
     
    $data['affiliate_id'] = $request->affiliate_id;
    $data['package'] = $request->package;
    $data['payment_method'] = $request->payment_method;
    $data['transaction_id'] = $request->razorpay_payment_id;
    $data['validity'] = $request->validity;
    $data['expiry'] = $expiry;
    $data['amount'] = $request->tran_amount;
 
    date_default_timezone_set("Asia/Kolkata");
    $timestamp = date("Y-m-d");
 
     
    $old=DB::table('app_program_premuim')->where('affiliate_id',$request->affiliate_id)->first();
    $ins_detail = DB::SELECT("SELECT * FROM app_program_affiliate_account where id='$request->affiliate_id'");

   if (!empty($data)) {
     
      
      if (empty($old)) {

         $premuim= DB::table('app_program_premuim')->insert($data);
          

          $update=DB::UPDATE("UPDATE app_program_affiliate_account SET premuim='yes' where id='$affiliate_id'");
      }
     else{

         $premuim= DB::table('app_program_premuim')->where('affiliate_id',$request->affiliate_id)->update($data);
          $update=DB::UPDATE("UPDATE app_program_affiliate_account SET premuim='yes' where id='$affiliate_id'");
     
        
     }
     
     
     if($request->package === "Free Trial"){
         
        $datatrail=array();
        $datatrail['affiliate_id'] = $request->affiliate_id;
        $benefeciries=DB::table('app_program_trails')->insert($datatrail);

        foreach($ins_detail as $i_d){
        $this->plan_selection_whatsapp_message($i_d->business_name,$today_date,$expiry,$i_d->contact);   
        //   $this->sendinbluesendfreetrialactivate($i_d->email,$i_d->business_name);
        } 
         
     }else{
         
         $premium="Premium";
        foreach($ins_detail as $i_d){
        // $this->premium_selection_whatsapp_message($i_d->business_name,$premium,$timestamp,$expiry,$i_d->contact);     
        } 
         
     }
         
        return response()->json([
        'data' => $premuim,
        'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

public function delete_plan(Request $request){
    
   
    $affiliate_id = $request->affiliate_id;
    $update=DB::UPDATE("UPDATE app_program_affiliate_account SET premuim='no' where id='$affiliate_id'");
    $premuim= DB::table('app_program_premuim')->where('affiliate_id',$affiliate_id)->delete();


}


function plan_selection_whatsapp_message($ins_name,$today_date,$expire_date,$contact){

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://api.interakt.ai/v1/public/message/');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Basic SzJDdWF1aUdWN1NLcktTS3hTS1FHWG5SU2ZNdkdKY25FdlVjMjhpcG9DZzo=',
    'Content-Type: application/json',
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, "{\n    \"countryCode\": \"+91\",\n    \"phoneNumber\": \"$contact\",\n    \"type\": \"Template\",\n    \"callbackData\": \"some_callback_data\",\n    \"template\": {\n      \"name\": \"partner_trail_activate\",\n      \"languageCode\": \"en\",\n      \"headerValues\": [\n        \"https://i.postimg.cc/6501b8Gb/Whats-App-Image-2023-06-29-at-12-22-36-PM.jpg\"\n      ],\n      \"bodyValues\": [\n\"$ins_name\",\n\"$today_date\",\n\"$expire_date\"\n      ]\n    }\n  }");

$response = curl_exec($ch);

curl_close($ch);


}

function premium_selection_whatsapp_message($ins_name,$premium,$start_date,$expire_date,$contact){

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://api.interakt.ai/v1/public/message/');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Basic SzJDdWF1aUdWN1NLcktTS3hTS1FHWG5SU2ZNdkdKY25FdlVjMjhpcG9DZzo=',
    'Content-Type: application/json',
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, "{
    \"countryCode\": \"+91\",
    \"phoneNumber\": \"$contact\",
    \"type\": \"Template\",
    \"callbackData\": \"some_callback_data\",
    \"template\": {
        \"name\": \"partner_paid_confirm\",
        \"languageCode\": \"en\",
        \"headerValues\": [
            \"https://i.postimg.cc/6501b8Gb/Whats-App-Image-2023-06-29-at-12-22-36-PM.jpg\"
        ],
        \"bodyValues\": [
            \"$ins_name\",
            \"$premium\",
            \"$start_date\",
            \"$expire_date\"
        ]
    }
}");

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo 'Error: ' . curl_error($ch);
}

curl_close($ch);


}

function sendinbluesendfreetrialactivate($email,$business_name){
    
$url = "https://api.sendinblue.com/v3/smtp/email";
$curl = curl_init($url);
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

$headers = array(
   "accept: application/json",
   "api-key: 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",
   "content-type: application/json",
);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);



$data_pera = <<<DATA
{  
   "to":[  
      {  
         "email":"$email",
         "name":"$business_name"
      }
   ],
   "templateId":169,
   "params":{  
      "FIRSTNAME ":"$business_name"
   },
   "headers":{  
      "charset":"iso-8859-1"
   }
}
DATA;

curl_setopt($curl, CURLOPT_POSTFIELDS, $data_pera);

//for debug only!
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

$resp = curl_exec($curl);
curl_close($curl);
}
public function changecolor(Request $request)
{
   
   $data=array();
   $data['affiliate_id']=$request->affiliate_id;
   $data['color']=$request->color;
   $data['font_color']=$request->font_color;

   $old=DB::table('app_program_affiliate_sitesettings')->where('affiliate_id',$request->affiliate_id)->first();
   
   if (!empty($data)) {
       
       if(empty($old)){
          
             DB::table('app_program_affiliate_sitesettings')->insert($data);
 
       }else{

          DB::table('app_program_affiliate_sitesettings')->where('affiliate_id',$request->affiliate_id)->update($data);
       }

   return response()->json([
      'data' => 1,
      'success' => 'success'
  ]); 
    
} else {
  
   return response()->json([
    'success'=>'error'
 ]);
   
    } 
}

public function blogstatus(Request $request){
    
    $data = array();
        $data['active'] = $request->get('checkedVal');
        $data['toggleVal'] = $request->get('toggleVal');

        DB::table('app_program_affiliate_blogs')->where('id', $data['toggleVal'])->update(['active'=>$data['active']]);
         return response()->json([
      'data' => 1,
      'success' => 'success'
  ]); 
}
public function coursestatus(Request $request){
    
    $data = array();
        $data['active'] = $request->get('checkedVal');
        $data['toggleVal'] = $request->get('toggleVal');

        DB::table('app_program_affliliate_course_listing')->where('id', $data['toggleVal'])->update(['active'=>$data['active']]);
         return response()->json([
      'data' => 1,
      'success' => 'success'
  ]); 
}

// Edit Blog
public function editblog($affiliate_id, $id)
{
    
 
    

$editblog=DB::table('app_program_affiliate_blogs')->where('affiliate_id',$affiliate_id)->where('id',$id)->first();
  
   
   return view('Admin.editblog',compact('editblog'));
}

public function staffeditblog(Request $request)
{
    
    $affiliate_id=$request->affiliate_id;
    $id=$request->id;
    

$editblog=DB::table('app_program_affiliate_blogs')->where('affiliate_id',$affiliate_id)->where('id',$id)->first();
  
   
   return view('Admin.teacher.editblog',compact('editblog'));
}

// Update Blog

 public function updateblog(Request $request)
 {
  
  $path="";
  $slug = "";
   $heading = $request->heading; 
     $data = array();
  
   if($request->hasFile('banner')){
   
   $file = $request->file('banner');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/blogs/');
          
   $request->banner->move(public_path('storage/blogs/'),$name);
   
   $path= "/storage/blogs/$name";
   }
   else{
       
       
   }
   
 
       
 $slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($heading)));




 

  

    
   $data['affiliate_id'] = $request->affiliate_id;
   
    if($request->hasFile('banner')){
        $data['banner'] = $path;
          }else{
          }
   $data['blog_slug'] = $slug;
   $data['blogger_name'] = $request->blogger_name;
   $data['heading'] = $request->heading;
   $data['desceription'] =$request->desceription;
   $data['paragraph'] = $request->paragraph;


   
 
   if (!empty($data)) {
     

   $affiliate_blogs= DB::table('app_program_affiliate_blogs')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_blogs,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

public function edit_teacher(Request $request){
    
    dd($request->all());
}
// Forget Send Otp
 public function forget_send_otp(Request $request){
     
     
     
       $number = $request->number;
  
    $check_login = DB::table('app_program_affiliate_account')
    ->where('contact', '=', $number)
    ->first();
    

      if(!(is_null($check_login))){
          
       
        date_default_timezone_set("Asia/Kolkata");
        $timestamp = date("Y-m-d H:i:s");
        
        $otp = rand(100000, 999999);
        $delete = DB::DELETE("Delete from app_program_otp where contact='$number'");
        $add = DB::INSERT("INSERT INTO app_program_otp(contact, otp ,created_at) VALUES ('$number','$otp','$timestamp')");
        
        $curl = curl_init();

        curl_setopt_array($curl, [
          CURLOPT_URL => "https://api.msg91.com/api/v5/otp?template_id=628746921b906b40242128e5&mobile=+91$number&authkey=377178A6M4kK8pCUD6284bf39P1&otp=$otp",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "GET",
          CURLOPT_POSTFIELDS => "",
          CURLOPT_HTTPHEADER => [
            "Content-Type: application/json"
        ],
    ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        
        curl_close($curl);
        
        if ($err) {
         // echo "cURL Error #:" . $err;
        } else {
        //  echo $response;
        }
        
        
        
        echo 1;
        
    }else{
        
        
        echo 0;
    }
    
    
  
 }
 
//verify OTP
public function forget_otp_verify(Request $request){
  
  $number = $request->number;
  $otp = $request->otp;
  
  
  
  
  $data = DB::SELECT("SELECT * FROM app_program_otp where contact='$number'");
  
  foreach($data as $dt){
      
      $contact =  $dt->contact;
      
      
      $get = DB::table('app_program_otp')
      ->where('contact', '=', $contact)
      ->where('otp', '=', $otp)
      ->first();
      
      if(is_null($get)){
       
       echo 0;
       
       
   }else{
      
      $data = DB::SELECT("SELECT * FROM app_program_otp where contact='$number'");
      
      foreach($data as $dt){
          
          $contact =  $dt->contact;
          $delete = DB::DELETE("Delete from app_program_otp where contact='$contact'");
          
      }
      

      
      echo 1;
      
      
  }
  
}

}

public function forget_password_done(Request $request){
    
   
    $contact=$request->number;
    $passwordshow=$request->password;
 $password = md5($request->password);
    
    
   
      $register=DB::UPDATE("UPDATE app_program_affiliate_account SET password='$password',password_show='$passwordshow' where contact='$contact'");
      
       return response()->json([
    'data' => $contact,
    'success' => '1'
]);
    
}

public function newsletter(Request $request){
    

        $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['email'] = $request->email;


      if (!empty($data)) {
     

   $affiliate_news= DB::table('app_program_newsletter')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

 public function invoice(Request $request){
      
       
      
      
   $id=$request->id;
   $trans_id=$request->trans_id;
   $submited_fee=$request->submited_fee;
   $student_id=$request->student_id;

   
   
   $student_details=DB::table('app_program_enquiries')->where('id',$student_id)->first();
  $standard= $student_details->standard;
  $s_total_fee= $student_details->total_fee;
  $s_transport_fee= $student_details->transport_fee;
  $affiliate_id= $student_details->affiliate_id;
     $adminlogin=DB::table('app_program_affiliate_account')->where('id',$affiliate_id)->first();

   
$invoice = DB::table('app_program_affiliate_fee')
    ->join('app_program_affiliate_account', 'app_program_affiliate_account.id', 'app_program_affiliate_fee.affiliate_id')
    ->select('app_program_affiliate_fee.*', 'app_program_affiliate_account.business_name', 'app_program_affiliate_account.logo')
    ->where('app_program_affiliate_fee.affiliate_id', $affiliate_id)
    ->where('app_program_affiliate_fee.id', $id)
    ->first();
$allinvoice = DB::table('app_program_affiliate_fee')
    ->join('app_program_affiliate_account', 'app_program_affiliate_account.id', 'app_program_affiliate_fee.affiliate_id')
    ->select('app_program_affiliate_fee.*', 'app_program_affiliate_account.business_name', 'app_program_affiliate_account.logo')
    ->where('app_program_affiliate_fee.affiliate_id', $affiliate_id)
    ->where('app_program_affiliate_fee.student_id', $student_details->id)
    ->get();
 
  
    $grand_total = ($invoice->submited_fee) + ($invoice->fines) + ($invoice->other_amount) + ($invoice->transport_amount);

$total_submited_fee = $allinvoice->sum('submited_fee');
$total_transport_fee = $allinvoice->sum('transport_amount');


$final_due = $s_total_fee - $total_submited_fee;
$due_transport_fee = $s_transport_fee - $total_transport_fee;

   $student_details=DB::table('app_program_enquiries')->where('id',$invoice->student_id)->first();
   
    
 
    return view('Admin.receipet',['due_transport_fee'=>$due_transport_fee,'final_due'=>$final_due,'adminlogin'=>$adminlogin,'invoice'=>$invoice,'student_details'=>$student_details,'standard'=>$standard,'grand_total'=>$grand_total]);
  } 
  
  
 public function download_fee_receipet(Request $request){
      
       
$id = $request->id;
$path = '';

if ($request->hasFile('pdf')) {
    // Get the file
    $file = $request->file('pdf');
    
    // Generate a unique name for the file
    $unique_id = uniqid();
    $name = $unique_id . '.' . $file->getClientOriginalExtension();
    
    // Define the destination path and create a folder for this ID
    $destinationPath = public_path("storage/fee/receipet/$id");
    if (!File::exists($destinationPath)) {
        File::makeDirectory($destinationPath, 0755, true);  // Create folder for the id if it doesn't exist
    }

    // Move the file to the destination
    $file->move($destinationPath, $name);

    // Construct the file URL
    $path = "/storage/fee/receipet/$id/$name";
}


// Prepare data for the database update
$data = array();
$data['download_url'] = $path;

// Update the database record
$invoice = DB::table('app_program_affiliate_fee')
    ->where('id', $id)  // Correct the column name
    ->update($data);

    
    return response()->json([
      'data' => $path,
      'success' => 'success'
  ]); 
  
     
     
 } 
 
 public function download_admission_form(Request $request){
      
       
      
$id = $request->id;
$path = '';

if ($request->hasFile('pdf')) {
    // Get the file
    $file = $request->file('pdf');
    
    // Generate a unique name for the file
    $unique_id = uniqid();
    $name = $unique_id . '.' . $file->getClientOriginalExtension();
    
    // Define the destination path and create a folder for this ID
    $destinationPath = public_path("storage/student/admission_form/$id");
    if (!File::exists($destinationPath)) {
        File::makeDirectory($destinationPath, 0755, true);  // Create folder for the id if it doesn't exist
    }

    // Move the file to the destination
    $file->move($destinationPath, $name);

    // Construct the file URL
    $path = "/storage/student/admission_form/$id/$name";
}


// Prepare data for the database update
$data = array();
$data['form_url'] = $path;

// Update the database record
$invoice = DB::table('app_program_enquiries')
    ->where('id', $id)  // Correct the column name
    ->update($data);

    
    return response()->json([
      'data' => $path,
      'success' => 'success'
  ]); 
  
     
     
 } 
 
 public function invoice_cheq(Request $request){
     
  
   $affiliate_id=$request->affiliate_id;
   $cheque_no=$request->cheque_no;
   
$invoice = DB::table('app_program_affiliate_fee')
    ->join('app_program_affiliate_account', 'app_program_affiliate_account.id', '=', 'app_program_affiliate_fee.affiliate_id')
    ->select('app_program_affiliate_fee.*', 'app_program_affiliate_account.business_name', 'app_program_affiliate_account.logo')
    ->where('affiliate_id', $affiliate_id)
    ->where('cheque_no', $cheque_no)
    ->first();


   
   $student_details=DB::table('app_program_enquiries')->where('id',$invoice->student_id)->first();
   
    
 
    return view('Admin.receipet',['invoice'=>$invoice,'student_details'=>$student_details]);
  } 
  
  public function enterprise_enquiry(Request $request){
      
     $data = array();
        
           $data['fname']=$request->name;
     $data['email']=$request->email;
     $data['phone']=$request->phone;
     $data['type']=$request->type;
     $data['message']=$request->message;


      if (!empty($data)){
     

   $affiliate_news= DB::table('partner_b2b_enquiry')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
  // Add Student Certificate Details
  
     public function add_bonafide_certificate(Request $request){
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['heading'] = $request->heading;
        $data['date'] = $request->date;
        $data['student_name'] = $request->student_name;
        $data['appear_for'] = $request->appear_for;
        $data['period'] = $request->period;
        $data['line_1'] = $request->line_1;
        $data['line_2'] = $request->line_2;
        $data['dob'] = $request->dob;
        $data['designation'] = $request->designation;
        $data['name'] = $request->name;
     


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_affiliate_bonafide_certificate')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
     public function edit_bonafide_certificates(Request $request){
      
       $id = $request->id;
     $data = array();
        
        $data['heading'] = $request->heading;
        $data['date'] = $request->date;
        $data['student_name'] = $request->student_name;
        $data['appear_for'] = $request->appear_for;
        $data['period'] = $request->period;
        $data['line_1'] = $request->line_1;
        $data['line_2'] = $request->line_2;
        $data['dob'] = $request->dob;
        $data['designation'] = $request->designation;
        $data['name'] = $request->name;
     


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_affiliate_bonafide_certificate')->where('id',$id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
     public function delete_bonafide_certificates(Request $request){
      
       $id = $request->id;
    
      if (!empty($id)){
     

   $affiliate_news= DB::table('app_program_affiliate_bonafide_certificate')->where('id',$id)->delete();
  
      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
  
     public function add_student_certificate_details(Request $request){
      
        $marks = $request->marks;
        $certificate_course_duration = $request->certificate_course_duration;
        $exam_month = $request->exam_month;
        $fromdate = $request->fromdate;
        $todate = $request->todate;
        
        $path ='';
        
         if($request->hasFile('signature')){
   
   $file = $request->file('signature');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/postals/');
          
   $request->signature->move(public_path('storage/postals/'),$name);
   
   $path= "/storage/postals/$name";
   }
   else{
       
       
   }
      
        $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['student_id'] = $request->student_id;
        $data['course_name'] = $request->course_name;
        $data['grade'] = $request->grade;
        $data['date'] = $request->date;
        $data['certificate_no'] = $request->certificate_no;
        $data['father_name'] = $request->father_name;
        $data['certificate_title'] = $request->certificate_title;
        $data['title_color'] = $request->title_color;
        $data['standard'] = $request->standard;
        $data['session'] = $request->session;
        $data['th_max_marks'] = $request->th_max_marks;
        $data['th_obtain_marks'] = $request->th_obtain_marks;
        $data['pt_max_marks'] = $request->pt_max_marks;
        $data['pt_obtain_marks'] = $request->pt_obtain_marks;
        $data['course_duration_manual'] = $request->course_duration_manual;
        $data['completed_month'] = $request->completed_month;
        
        $data['student_reg'] = $request->student_reg;
        $data['design'] = $request->design;
        if($exam_month){
         $data['exam_month'] = $request->exam_month;   
        }
        if($certificate_course_duration){
         $data['certificate_course_duration'] = $request->certificate_course_duration;   
        }
        if($marks){
         $data['marks'] = $request->marks;   
        }
        if($fromdate){
         $data['fromdate'] = $fromdate;   
        }
        if($todate){
         $data['todate'] = $todate;   
        }
        if($path){
         $data['signature'] = $path;   
        }


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_affiliate_student_certificate')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
     public function edit_student_certificate_details(Request $request){
      
       $marks = $request->marks;
        $certificate_course_duration = $request->certificate_course_duration;
        $exam_month = $request->exam_month;
              $fromdate = $request->fromdate;
        $todate = $request->todate;
        
        $path ='';
        
         if($request->hasFile('signature')){
   
   $file = $request->file('signature');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/postals/');
          
   $request->signature->move(public_path('storage/postals/'),$name);
   
   $path= "/storage/postals/$name";
   }
   else{
       
       
   }
        
     $data = array();
        
          $data['affiliate_id'] = $request->affiliate_id;
        $data['course_name'] = $request->course_name;
        $data['grade'] = $request->grade;
        $data['date'] = $request->date;
        $data['certificate_no'] = $request->certificate_no;
        $data['father_name'] = $request->father_name;
        $data['certificate_title'] = $request->certificate_title;
        $data['title_color'] = $request->title_color;
        $data['standard'] = $request->standard;
        $data['session'] = $request->session;
          $data['th_max_marks'] = $request->th_max_marks;
        $data['th_obtain_marks'] = $request->th_obtain_marks;
        $data['pt_max_marks'] = $request->pt_max_marks;
        $data['pt_obtain_marks'] = $request->pt_obtain_marks;
        $data['course_duration_manual'] = $request->course_duration_manual;
        $data['completed_month'] = $request->completed_month;
         $data['student_reg'] = $request->student_reg;
        $data['design'] = $request->design;
if($exam_month){
         $data['exam_month'] = $request->exam_month;   
        }
        if($certificate_course_duration){
         $data['certificate_course_duration'] = $request->certificate_course_duration;   
        }
        if($marks){
         $data['marks'] = $request->marks;   
        }
        
          if($fromdate){
         $data['fromdate'] = $fromdate;   
        }
        if($todate){
         $data['todate'] = $todate;   
        }
        if($path){
         $data['signature'] = $path;   
        }

   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_affiliate_student_certificate')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
  public function delete_certificates(Request $request){
      
          $id = $request->deleted_id;

   if (!empty($id)) {
     
   $list= DB::table('app_program_affiliate_student_certificate')->where('id',$id)->delete();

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
   public function get_certificate(Request $request){
       
     
  
      
   $id=$request->id;

   $affiliate_id=$request->affiliate_id;
     
      $institute_detail=DB::table('app_program_affiliate_account')->where('id',$affiliate_id)->first();
      
      
   $certificate=DB::table('app_program_affiliate_student_certificate')
->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_student_certificate.student_id')
   ->select('app_program_affiliate_student_certificate.*','app_program_enquiries.name','app_program_enquiries.mother_name','app_program_enquiries.section','app_program_enquiries.standard','app_program_enquiries.dob','app_program_enquiries.address','app_program_enquiries.photo','app_program_enquiries.roll_no')
   ->where('app_program_affiliate_student_certificate.id',$id)->first();
   

if($certificate->design == 'Design2'){
    
     return view('Admin.student-certificates2',['certificate'=>$certificate,]);
}
else if($certificate->design == 'Design3'){
    
     return view('Admin.student-certificates3',['certificate'=>$certificate,]);
}
else if($certificate->design == 'Design4'){
    
     return view('Admin.student-certificates4',['certificate'=>$certificate,]);
}
else if($certificate->design == 'Design5'){
    
     return view('Admin.student-certificates5',['certificate'=>$certificate,]);
}
else if($certificate->design == 'Design66'){
    
     return view('Admin.student-certificates66',['certificate'=>$certificate,'institute_detail'=>$institute_detail]);
}
else if($certificate->design == 'Nursing2540'){
    
     return view('Admin.student-nursingcertificate',['certificate'=>$certificate,'institute_detail'=>$institute_detail]);
}
else if($certificate->design == 'Design6'){
    
    if($affiliate_id == '1698'){
         return view('Admin.student-certificates7',['certificate'=>$certificate,]);
    }
    else if($affiliate_id == '1680'){
        return view('Admin.student-certificates8',['certificate'=>$certificate,]);
        
    }
      else if($affiliate_id == '1574'){
        return view('Admin.student-certificates9',['certificate'=>$certificate,]);
        
    }
      else if($affiliate_id == '1708'){
        return view('Admin.student-certificates10',['certificate'=>$certificate,]);
        
    }
      else if($affiliate_id == '1781'){
        return view('Admin.student-certificates11',['certificate'=>$certificate,]);
        
    }
      else if($affiliate_id == '1918'){
          
         
        return view('Admin.student-certificates-lbsit',['certificate'=>$certificate,]);
        
    }
     
    else{
        
     
     return view('Admin.student-certificates6',['certificate'=>$certificate,]);
    }
}
else if($certificate->design == 'MahiComputer'){
    
     return view('Admin.student-mahicomputercertificates',['certificate'=>$certificate,]); 
    
}
else if($certificate->design == 'Technical Guftgu'){
    
     return view('Admin.student-certificateguftgu',['certificate'=>$certificate,]); 
    
}
else if($certificate->design == 'MAHESHWARI2384'){
    
     return view('Admin.student-certificatemaheshwari',['certificate'=>$certificate,]); 
    
}
else if($certificate->design == 'KausalyaComputer'){
    
     return view('Admin.kaushlya_certificate',['certificate'=>$certificate,]); 
    
}

else if($certificate->design == 'Design_7_2790'){
    
     return view('Admin.student_certificate_2790',['certificate'=>$certificate,'institute_detail'=>$institute_detail]);
}

else if($certificate->design == 'Technocad'){
    
     return view('Admin.technocad_certificate',['certificate'=>$certificate,'institute_detail'=>$institute_detail]);
}

else{
    
    if($affiliate_id == '2342'){
          
         
        return view('Admin.student-certificatesngii',['certificate'=>$certificate,]);
        
    }else{
   return view('Admin.student-certificates',['certificate'=>$certificate,]);  
    }
}
   
 
   
  } 
  
  
   public function get_bonafide_certificate(Request $request){
       
       
      
      
   $id=$request->id;
   $affiliate_id=$request->affiliate_id;
   
    $adminlogin = DB::table('app_program_affiliate_account')->where('id',$affiliate_id)->first();
   
   $certificate=DB::table('app_program_affiliate_bonafide_certificate')->where('id',$id)->first();
   


   return view('Admin.certificates_bone',['certificate'=>$certificate,'adminlogin'=>$adminlogin]);  

   
 
   
  } 
  
   public function get_studentId(Request $request){
       
      
     
   $id=$request->id;
   $affiliate_id=$request->affiliate_id;
   
   $studentID=DB::table('app_program_enquiries')
    ->join('app_program_affiliate_student_idcard','app_program_affiliate_student_idcard.affiliate_id','app_program_enquiries.affiliate_id')
   ->select('app_program_affiliate_student_idcard.*','app_program_enquiries.*')
  
   
   ->where('app_program_enquiries.id',$id)->where('app_program_enquiries.affiliate_id',$affiliate_id)->first();
    
   $adminlogin = DB::table('app_program_affiliate_account')->where('id',$affiliate_id)->first();
    
    

 if($studentID->bg_image == 'Frame1'){
     
      return view('Admin.student-ID',['studentID'=>$studentID,]);
     
 }
 else if($studentID->bg_image == 'Frame2'){
     
           return view('Admin.student-ID2',['studentID'=>$studentID,]);

 }
 else if($studentID->bg_image == 'Frame3'){
     
           return view('Admin.student-ID3',['studentID'=>$studentID,'affiliate_id'=>$affiliate_id]);

 }
 else if($studentID->bg_image == 'Frame4'){
     
           return view('Admin.student-ID4',['studentID'=>$studentID,]);

 }
 else if($studentID->bg_image == 'Frame5'){
     
     if($affiliate_id =='2342')
     {
         
          return view('Admin.narayanstudent-ID5',['studentID'=>$studentID,'adminlogin'=>$adminlogin]);
     }else{
     
           return view('Admin.student-ID5',['studentID'=>$studentID,]);
           
     }

 }
 else if($studentID->bg_image == 'Frame6'){
     
     if($affiliate_id == '1781'){
           return view('Admin.student-ID7',['studentID'=>$studentID,'adminlogin'=>$adminlogin]);
           
     }else{
           return view('Admin.student-ID6',['studentID'=>$studentID,'adminlogin'=>$adminlogin]);
           
     }

 }
 else{
     
      return view('Admin.student-ID',['studentID'=>$studentID,'adminlogin'=>$adminlogin]);

 }
   
  } 
  
  // Get Staff Id Card
   public function get_staffcard(Request $request){
       
      
   $id=$request->id;
   $affiliate_id=$request->affiliate_id;
   
   $staffID=DB::table('app_program_staff_idcard')
    
   ->where('id',$id)->where('affiliate_id',$affiliate_id)->first();
   
   
    if($staffID->bg_image == 'Frame1'){
     
      return view('Admin.staff-ID',['staffID'=>$staffID,]);
     
 }
 else if($staffID->bg_image == 'Frame2'){
     
     return view('Admin.staff-ID2',['staffID'=>$staffID,]);
 }
 else if($staffID->bg_image == 'Frame3'){
     
     return view('Admin.staff-ID3',['staffID'=>$staffID,]);
 }
 else if($staffID->bg_image == 'Frame4'){
     
     return view('Admin.staff-ID4',['staffID'=>$staffID,]);
 }
 else{
     
           return view('Admin.staff-ID',['staffID'=>$staffID,]);

 }

   
  } 
  
  // Add Notice
  
   public function add_notice_board(Request $request){
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['topic'] = $request->topic;
        $data['expiry_date'] = $request->expiry_date;
        $data['notice'] = $request->notice;
       

   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_noticeboard')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
   public function edit_notice_board(Request $request){
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['topic'] = $request->topic;
         $data['expiry_date'] = $request->expiry_date;
        $data['notice'] = $request->notice;
       

   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_noticeboard')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
    public function delete_notice_board(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_noticeboard')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
  
  // Add Postal
    public function add_postal(Request $request){
        
           $path='';
        if($request->hasFile('documents')){
   
   $file = $request->file('documents');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/postals/');
          
   $request->documents->move(public_path('storage/postals/'),$name);
   
   $path= "/storage/postals/$name";
   }
   else{
       
       
   }
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['name'] = $request->name;
        $data['parcel_type'] = $request->parcel_type;
        $data['reference_no'] = $request->reference_no;
        $data['date'] = $request->date;
        $data['address'] = $request->address;
        $data['note'] = $request->note;
          if($request->hasFile('documents')){
               $data['documents'] = $path;
               
        }else{
            
        }
          


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_affiliate_postal')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
    public function edit_postal(Request $request){
      
             $path='';
        if($request->hasFile('documents')){
   
   $file = $request->file('documents');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/postals/');
          
   $request->documents->move(public_path('storage/postals/'),$name);
   
   $path= "/storage/postals/$name";
   }
   else{
       
       
   }
    
    
        $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['name'] = $request->name;
        $data['parcel_type'] = $request->parcel_type;
        $data['reference_no'] = $request->reference_no;
        $data['date'] = $request->date;
        $data['address'] = $request->address;
        $data['note'] = $request->note;
          if($request->hasFile('documents')){
               $data['documents'] = $path;
               
        }else{
            
        }

   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_affiliate_postal')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
    public function delete_postal(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_affiliate_postal')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
  
  // Add Leave Type
  
    public function add_leave_type(Request $request){
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['name'] = $request->name;
     


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_leave_type')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
    public function edit_leave_type(Request $request){
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['name'] = $request->name;
     


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_leave_type')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
    public function delete_leave_type(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_leave_type')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
  
  // Add Leave Request
  
      public function add_leave_request(Request $request){
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['staff_name'] = $request->staff_name;
        $data['apply_date'] = $request->apply_date;
        $data['leave_type'] = $request->leave_type;
        $data['leave_from'] = $request->leave_from;
        $data['leave_to'] = $request->leave_to;
        $data['leave_status'] = $request->leave_status;
        $data['reason'] = $request->reason;
     


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_leave_request')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
      public function edit_leave_request(Request $request){
      
        $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['staff_name'] = $request->staff_name;
        $data['apply_date'] = $request->apply_date;
        $data['leave_type'] = $request->leave_type;
        $data['leave_from'] = $request->leave_from;
        $data['leave_to'] = $request->leave_to;
        $data['leave_status'] = $request->leave_status;
        $data['reason'] = $request->reason;
     


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_leave_request')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
      public function delete_leave_request(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_student_leave_request')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
 
 // Add Content Type
 
  public function add_content_type(Request $request){
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['name'] = $request->name;
        $data['description'] = $request->description;
     


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_content_type')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
  public function edit_content_type(Request $request){
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['name'] = $request->name;
        $data['description'] = $request->description;
     


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_content_type')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
   public function delete_content_type(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_content_type')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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

// Add Content Data

 public function add_content_data(Request $request){
     
     
   if($request->hasFile('Uploaded_file')){
   
   $file = $request->file('Uploaded_file');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/Uploaded_files/');
          
   $request->Uploaded_file->move(public_path('storage/Uploaded_files/'),$name);
   
   $path= "/storage/Uploaded_files/$name";
   }
   else{
       
       
   }
   
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['content_type'] = $request->content_type;
          if($request->hasFile('Uploaded_file')){
        $data['Uploaded_file'] = $path;
          }else{
          }
          if(!empty($request->youtube_link)){
        $data['youtube_link'] = $request->youtube_link;
          }else{
              
          }
     


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_content_data')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
 public function edit_content_data(Request $request){
     
     
   if($request->hasFile('Uploaded_file')){
   
   $file = $request->file('Uploaded_file');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/Uploaded_files/');
          
   $request->Uploaded_file->move(public_path('storage/Uploaded_files/'),$name);
   
   $path= "/storage/Uploaded_files/$name";
   }
   else{
       
       
   }
   
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['content_type'] = $request->content_type;
          if($request->hasFile('Uploaded_file')){
        $data['Uploaded_file'] = $path;
          }else{
          }
          if(!empty($request->youtube_link)){
        $data['youtube_link'] = $request->youtube_link;
          }else{
              
          }
     


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_content_data')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }


  public function delete_content_data(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_content_data')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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


// Add Video Tutorial


 public function add_video_tutorial(Request $request){
     
     
  
   
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['standard'] = $request->standard;
        $data['section'] = $request->section;
        $data['title'] = $request->title;
        $data['video_link'] = $request->video_link;
       
     


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_video_tutorial')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
 public function edit_video_tutorial(Request $request){
     
     
  
   
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['standard'] = $request->standard;
        $data['section'] = $request->section;
        $data['title'] = $request->title;
        $data['video_link'] = $request->video_link;
       
     


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_video_tutorial')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
    public function delete_video_tutorial(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_video_tutorial')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
  
  // Add Departments
  
      public function add_department(Request $request){
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['name'] = $request->name;
     


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_department')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
      public function edit_department(Request $request){
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['name'] = $request->name;
     


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_department')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
      public function delete_department(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_department')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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

  // Add Designation
  
     public function add_designation(Request $request){
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['name'] = $request->name;
     


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_designation')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
     public function edit_designation(Request $request){
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['name'] = $request->name;
     


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_designation')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
     public function delete_designation(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_designation')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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

  
  
  // Add Exam group
  
      public function add_exam_group(Request $request){
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['name'] = $request->name;
        $data['exam_type'] = $request->exam_type;
       


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_exam_group')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
      public function edit_exam_group(Request $request){
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['name'] = $request->name;
        $data['exam_type'] = $request->exam_type;
       


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_exam_group')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }

 public function delete_exam_group(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_exam_group')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
 
 public function delete_quiz_question(Request $request){
     

     
     $id = $request->id;
   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_quiz_question')->where('id',$id)->delete();
  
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
 
 public function edit_quiz_question(Request $request){
     

     
     $id = $request->id;
     
     $data=array();
     
     $data['question'] = $request->question;
     $data['option1'] = $request->option1;
     $data['option2'] = $request->option2;
     $data['option3'] = $request->option3;
     $data['option4'] = $request->option4;
     $data['correct_answer'] = $request->correct_answer;
   

 
   if (!empty($id)) {
     

   $list= DB::table('app_program_quiz_question')->where('id',$id)->update($data);
  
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

// Add Exam Schedule
  public function add_exam_schedule(Request $request){
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['standard'] = $request->standard;
        $data['subject'] = $request->subject;
        $data['date'] = $request->date;
        $data['start_time'] = $request->start_time;
        $data['duration'] = $request->duration;
        $data['room_no'] = $request->room_no;
        $data['max_marks'] = $request->max_marks;
        $data['min_marks'] = $request->min_marks;
       


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_exam_schedule')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
  public function edit_exam_schedule(Request $request){
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['standard'] = $request->standard;
        $data['subject'] = $request->subject;
        $data['date'] = $request->date;
        $data['start_time'] = $request->start_time;
        $data['duration'] = $request->duration;
        $data['room_no'] = $request->room_no;
        $data['max_marks'] = $request->max_marks;
        $data['min_marks'] = $request->min_marks;
       


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_exam_schedule')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
 public function delete_exam_schedule(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_exam_schedule')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
 
 //Add adnit card design
 
   public function add_admit_design(Request $request){
      

        $path1=""; 
        $path2=""; 
        $path3=""; 
        
        $data = array();
        
        if($request->hasFile('left_logo')){
        
        $file = $request->file('left_logo');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/admitcardimg/');
        
        $request->left_logo->move(public_path('storage/admitcardimg/'),$name);
        
        $path1= "/storage/admitcardimg/$name";
        }
        else{
        
        }
          
          
        if($request->hasFile('right_logo')){
        
        $file = $request->file('right_logo');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/admitcardimg/');
        
        $request->right_logo->move(public_path('storage/admitcardimg/'),$name);
        
        $path2= "/storage/admitcardimg/$name";
        }
        else{
        
        }
          
        if($request->hasFile('sign')){
        
        $file = $request->file('sign');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/admitcardimg/');
        
        $request->sign->move(public_path('storage/admitcardimg/'),$name);
        
        $path3= "/storage/admitcardimg/$name";
        }
        else{
        
        }


        
         $data['affiliate_id'] = $request->affiliate_id;
         $data['title'] = $request->title;
         $data['exam_name'] = $request->exam_name;
         $data['school_name'] = $request->school_name;
         $data['exam_center'] = $request->exam_center;
         $data['footer_text'] = $request->footer_text;

          if($request->hasFile('left_logo')){
        $data['left_logo'] = $path1;
          }else{
          }
   
          if($request->hasFile('right_logo')){
        $data['right_logo'] = $path2;
          }else{
          }
   
          if($request->hasFile('sign')){
        $data['sign'] = $path3;
          }else{
          }
   

   $old= DB::table('app_program_admit_design')->where('id',$request->id)->where('affiliate_id',$request->affiliate_id)->first();


      if (!empty($data)){
          
      if (empty($old)){
     

             $affiliate_news= DB::table('app_program_admit_design')->insert($data);
      }else{
          
            $affiliate_news= DB::table('app_program_admit_design')->where('id',$request->id)->where('affiliate_id',$request->affiliate_id)->update($data);
 
      }
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
  // Add Marksheet Design
  
    public function add_marksheet_design(Request $request){
      

        $path1=""; 
        $path2=""; 
        $path3=""; 
        $path4=""; 
        $path5=""; 
        
        $data = array();
        
        if($request->hasFile('left_logo')){
        
        $file = $request->file('left_logo');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/marksheetimg/');
        
        $request->left_logo->move(public_path('storage/marksheetimg/'),$name);
        
        $path1= "/storage/marksheetimg/$name";
        }
        else{
        
        }
          
          
        if($request->hasFile('right_logo')){
        
        $file = $request->file('right_logo');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/marksheetimg/');
        
        $request->right_logo->move(public_path('storage/marksheetimg/'),$name);
        
        $path2= "/storage/marksheetimg/$name";
        }
        else{
        
        }
          
        if($request->hasFile('sign')){
        
        $file = $request->file('sign');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/marksheetimg/');
        
        $request->sign->move(public_path('storage/marksheetimg/'),$name);
        
        $path3= "/storage/marksheetimg/$name";
        }
        else{
        
        }
        if($request->hasFile('left_sign')){
        
        $file = $request->file('left_sign');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/marksheetimg/');
        
        $request->left_sign->move(public_path('storage/marksheetimg/'),$name);
        
        $path3= "/storage/marksheetimg/$name";
        }
        else{
        
        }
        if($request->hasFile('right_sign')){
        
        $file = $request->file('right_sign');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/marksheetimg/');
        
        $request->right_sign->move(public_path('storage/marksheetimg/'),$name);
        
        $path3= "/storage/marksheetimg/$name";
        }
        else{
        
        }


        
         $data['affiliate_id'] = $request->affiliate_id;
         $data['title'] = $request->title;
         $data['exam_name'] = $request->exam_name;
         $data['school_name'] = $request->school_name;
         $data['exam_center'] = $request->exam_center;
         $data['footer_text'] = $request->footer_text;

          if($request->hasFile('left_logo')){
        $data['left_logo'] = $path1;
          }else{
          }
   
          if($request->hasFile('right_logo')){
        $data['right_logo'] = $path2;
          }else{
          }
   
          if($request->hasFile('sign')){
        $data['sign'] = $path3;
          }else{
          }
          
          if($request->hasFile('left_sign')){
        $data['left_sign'] = $path3;
          }else{
          }
          
          if($request->hasFile('right_sign')){
        $data['right_sign'] = $path3;
          }else{
          }
   

   $old= DB::table('app_program_marksheet_design')->where('id',$request->id)->where('affiliate_id',$request->affiliate_id)->first();


      if (!empty($data)){
          
      if (empty($old)){
     

             $affiliate_news= DB::table('app_program_marksheet_design')->insert($data);
      }else{
          
            $affiliate_news= DB::table('app_program_marksheet_design')->where('id',$request->id)->where('affiliate_id',$request->affiliate_id)->update($data);
 
      }
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
  
  //Add Visitor
  public function add_visitors(Request $request){
      
      $path='';
        if($request->hasFile('documents')){
   
   $file = $request->file('documents');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/visitors/');
          
   $request->documents->move(public_path('storage/visitors/'),$name);
   
   $path= "/storage/visitors/$name";
   }
   else{
       
       
   }
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['purpose'] = $request->purpose;
        $data['visitor_name'] = $request->visitor_name;
        $data['meeting_with'] = $request->meeting_with;
        $data['total_person'] = $request->total_person;
        $data['phone'] = $request->phone;
        $data['id_card'] = $request->id_card;
        $data['date'] = $request->date;
        $data['in_time'] = $request->in_time;
        $data['out_time'] = $request->out_time;
        if($request->hasFile('documents')){
               $data['documents'] = $path;
               
        }else{
            
        }
            


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_affiliate_visitors')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
  public function edit_visitors(Request $request){
      
      
         $path='';
        if($request->hasFile('documents')){
   
   $file = $request->file('documents');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/visitors/');
          
   $request->documents->move(public_path('storage/visitors/'),$name);
   
   $path= "/storage/visitors/$name";
   }
   else{
       
       
   }
   
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['purpose'] = $request->purpose;
        $data['visitor_name'] = $request->visitor_name;
        $data['meeting_with'] = $request->meeting_with;
        $data['total_person'] = $request->total_person;
        $data['phone'] = $request->phone;
        $data['id_card'] = $request->id_card;
        $data['date'] = $request->date;
        $data['in_time'] = $request->in_time;
        $data['out_time'] = $request->out_time;
  if($request->hasFile('documents')){
               $data['documents'] = $path;
               
        }else{
            
        }
          

      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_affiliate_visitors')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
  // Add Student Category
  
  public function add_category_student(Request $request){
    $this->ensureStudentSetupTables();
    try {
        $data = array();
        $data['affiliate_id'] = $request->affiliate_id ?? 1487;
        $data['category'] = $request->category;
        $data['category_name'] = $request->category;
        $data['created_at'] = Carbon::now();
        $data['updated_at'] = Carbon::now();

        if (!empty($data['category'])){
            $affiliate_news = DB::table('app_program_affiliate_student_category')->insert($data);
            return response()->json([
                'data' => $affiliate_news,
                'success' => 'success'
            ]); 
        } else {
            return response()->json(['success' => 'error', 'message' => 'Category is required']);
        } 
    } catch (\Exception $e) {
        return response()->json(['success' => 'error', 'message' => $e->getMessage()], 200);
    }
  }
  
  
    public function edit_category_student(Request $request){
      self::ensureStudentSetupTables();
      try {
        $id = $request->id;
        $category = $request->category ?? $request->name;
        if (!empty($id) && !empty($category)) {
          $updateData = [
            'category' => $category,
            'updated_at' => now(),
          ];
          if (!empty($request->affiliate_id)) {
            $updateData['affiliate_id'] = $request->affiliate_id;
          }
          $affiliate_news = DB::table('app_program_affiliate_student_category')->where('id', $id)->update($updateData);
          return response()->json([
            'data' => $affiliate_news,
            'success' => 'success'
          ]);
        } else {
          return response()->json(['success' => 'error', 'message' => 'Missing ID or category']);
        }
      } catch (\Exception $e) {
        return response()->json(['success' => 'error', 'message' => $e->getMessage()], 200);
      }
    }

    public function delete_category_student(Request $request){
      self::ensureStudentSetupTables();
      try {
        $id = $request->deleted_id ?? $request->id;
        if (!empty($id)) {
          $list = DB::table('app_program_affiliate_student_category')->where('id', $id)->delete();
          return response()->json([
            'data' => $list,
            'success' => 'success'
          ]);
        } else {
          return response()->json(['success' => 'error', 'message' => 'Missing category ID']);
        }
      } catch (\Exception $e) {
        return response()->json(['success' => 'error', 'message' => $e->getMessage()], 200);
      }
    }

  public function add_home_banner(Request $request){
  
     $affiliate_id = $request->affiliate_id;
     $exist= DB::table('app_program_home_banner')->where('affiliate_id',$affiliate_id)->first();

    $path1="";
    $path2="";
    $path3="";
  
    $data = array();
  
   if($request->hasFile('banner1')){
   
   $file1 = $request->file('banner1');
   $unique_id1 = uniqid();
   $name1 = $unique_id1.'.'.$file1->getClientOriginalExtension();
   

   $destinationPath1= public_path('storage/bannerimages/');
          
   $request->banner1->move(public_path('storage/bannerimages/'),$name1);
   
   $path1= "/storage/bannerimages/$name1";
   }
   else{
       
       
   }
   if($request->hasFile('banner2')){
   
   $file2 = $request->file('banner2');
   $unique_id2 = uniqid();
   $name2 = $unique_id2.'.'.$file2->getClientOriginalExtension();
   

   $destinationPath2= public_path('storage/bannerimages/');
          
   $request->banner2->move(public_path('storage/bannerimages/'),$name2);
   
   $path2= "/storage/bannerimages/$name2";
   }
   else{
       
       
   }
   
      if($request->hasFile('banner3')){
   
   $file3 = $request->file('banner3');
   $unique_id3 = uniqid();
   $name3 = $unique_id3.'.'.$file3->getClientOriginalExtension();
   

   $destinationPath3= public_path('storage/bannerimages/');
          
   $request->banner3->move(public_path('storage/bannerimages/'),$name3);
   
   $path3= "/storage/bannerimages/$name3";
   }
   else{
       
       
   }
    
    $data['affiliate_id'] = $request->affiliate_id;
    $data['url1'] =$request->url1;
    $data['url2'] =$request->url2;
    $data['url3'] =$request->url3;

    if($request->hasFile('banner1')){
    $data['banner1'] = $path1;
    }else{
    }
     if($request->hasFile('banner2')){
    $data['banner2'] = $path2;
    }else{
    }
     if($request->hasFile('banner3')){
    $data['banner3'] = $path3;
    }else{
    }
   


 
   if (!empty($exist)) {
     

   $affiliate_blogs= DB::table('app_program_home_banner')->where('affiliate_id',$affiliate_id)->update($data);
  


      return response()->json([
      'data' => $affiliate_blogs,
      'success' => 'success'
  ]); 
    
  } else {
    
     $affiliate_blogs= DB::table('app_program_home_banner')->insert($data);
  


      return response()->json([
      'data' => $affiliate_blogs,
      'success' => 'success'
  ]);
     
  } 
}


  public function add_adv_banner(Request $request){
  
    $path="";
  
    $data = array();
  
   if($request->hasFile('banner')){
   
   $file = $request->file('banner');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/bannerimages/');
          
   $request->banner->move(public_path('storage/bannerimages/'),$name);
   
   $path= "/storage/bannerimages/$name";
   }
   else{
       
       
   }
   
    
   $data['affiliate_id'] = $request->affiliate_id;
   $data['url'] =$request->url;
    if($request->hasFile('banner')){
    $data['banner'] = $path;
    }else{
    }
   

   
 
   if (!empty($data)) {
     

   $affiliate_blogs= DB::table('app_program_adv_banner')->insert($data);
  


      return response()->json([
      'data' => $affiliate_blogs,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

  public function edit_adv_banner(Request $request){
  
    $path="";
  
    $data = array();
  
   if($request->hasFile('banner')){
   
   $file = $request->file('banner');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/bannerimages/');
          
   $request->banner->move(public_path('storage/bannerimages/'),$name);
   
   $path= "/storage/bannerimages/$name";
   }
   else{
       
       
   }
   
    
   $data['url'] =$request->url;
    if($request->hasFile('banner')){
    $data['banner'] = $path;
    }else{
    }
   

   
 
   if (!empty($data)) {
     

   $affiliate_blogs= DB::table('app_program_adv_banner')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_blogs,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

  public function delete_adv_banner(Request $request){
  
 
   $id = $request->id;
   
 
   if (!empty($id)) {
     

   $affiliate_blogs= DB::table('app_program_adv_banner')->where('id',$request->id)->delete();
  


      return response()->json([
      'data' => $affiliate_blogs,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

  public function add_incomes(Request $request){
  
    $path="";
  
    $data = array();
  
   if($request->hasFile('document')){
   
   $file = $request->file('document');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/incomeimages/');
          
   $request->document->move(public_path('storage/incomeimages/'),$name);
   
   $path= "/storage/incomeimages/$name";
   }
   else{
       
       
   }
   
    
   $data['affiliate_id'] = $request->affiliate_id;
   $data['income_head'] = $request->income_head;
   $data['invoice_no'] = $request->invoice_no;
   $data['name'] = $request->name;
   $data['date'] = $request->date;
   $data['amount'] = $request->amount;
   $data['description'] =$request->description;
    if($request->hasFile('document')){
    $data['document'] = $path;
    }else{
    }
   

   
 
   if (!empty($data)) {
     

   $affiliate_blogs= DB::table('app_program_incomes')->insert($data);
  


      return response()->json([
      'data' => $affiliate_blogs,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

  public function edit_incomes(Request $request){
  
    $path="";
  
    $data = array();
  
   if($request->hasFile('document')){
   
   $file = $request->file('document');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/incomeimages/');
          
   $request->document->move(public_path('storage/incomeimages/'),$name);
   
   $path= "/storage/incomeimages/$name";
   }
   else{
       
       
   }
   
    
   $data['affiliate_id'] = $request->affiliate_id;
   $data['income_head'] = $request->income_head;
   $data['invoice_no'] = $request->invoice_no;
   $data['name'] = $request->name;
   $data['date'] = $request->date;
   $data['amount'] = $request->amount;
   $data['description'] =$request->description;
    if($request->hasFile('document')){
    $data['document'] = $path;
    }else{
    }
   

   
 
   if (!empty($data)) {
     

   $affiliate_blogs= DB::table('app_program_incomes')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_blogs,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}
 
 
  public function delete_incomes(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_incomes')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
 
 public function income_invoice(Request $request){
      
       
      
      
   $id=$request->id;
   $invoice_no=$request->invoice_no;
   $amount=$request->amount;
   $affiliate_id=$request->affiliate_id;
   $total_sbmited_fee =0;
   
   
     $adminlogin=DB::table('app_program_affiliate_account')->where('id',$affiliate_id)->first();


    
$invoice = DB::table('app_program_incomes')
    
    ->where('app_program_incomes.id', $id)
    ->first();


 
    return view('Admin.income_receipet',['invoice'=>$invoice,'adminlogin'=>$adminlogin]);
 
  }
  
 public function expense_invoice(Request $request){
      
       
      
      
   $id=$request->id;
   $invoice_no=$request->invoice_no;
   $amount=$request->amount;
   $affiliate_id=$request->affiliate_id;
   $total_sbmited_fee =0;
   
   
     $adminlogin=DB::table('app_program_affiliate_account')->where('id',$affiliate_id)->first();


    
$invoice = DB::table('app_program_expenses')
    
    ->where('id', $id)
    ->first();


 
    return view('Admin.expense_receipet',['invoice'=>$invoice,'adminlogin'=>$adminlogin]);
 
  }
  
 // Add Expenses
 
   public function add_expenses(Request $request){
  
    $path="";
  
    $data = array();
  
   if($request->hasFile('document')){
   
   $file = $request->file('document');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/expensesimages/');
          
   $request->document->move(public_path('storage/expensesimages/'),$name);
   
   $path= "/storage/expensesimages/$name";
   }
   else{
       
       
   }
   
    
   $data['affiliate_id'] = $request->affiliate_id;
   $data['expense_head'] = $request->expense_head;
   $data['invoice_no'] = $request->invoice_no;
   $data['name'] = $request->name;
   $data['date'] = $request->date;
   $data['amount'] = $request->amount;
   $data['description'] =$request->description;
    if($request->hasFile('document')){
    $data['document'] = $path;
    }else{
    }
   

   
 
   if (!empty($data)) {
     

   $affiliate_blogs= DB::table('app_program_expenses')->insert($data);
  


      return response()->json([
      'data' => $affiliate_blogs,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

   public function edit_expenses(Request $request){
  
    $path="";
  
    $data = array();
  
   if($request->hasFile('document')){
   
   $file = $request->file('document');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/expensesimages/');
          
   $request->document->move(public_path('storage/expensesimages/'),$name);
   
   $path= "/storage/expensesimages/$name";
   }
   else{
       
       
   }
   
    
   $data['affiliate_id'] = $request->affiliate_id;
   $data['expense_head'] = $request->expense_head;
   $data['invoice_no'] = $request->invoice_no;
   $data['name'] = $request->name;
   $data['date'] = $request->date;
   $data['amount'] = $request->amount;
   $data['description'] =$request->description;
    if($request->hasFile('document')){
    $data['document'] = $path;
    }else{
    }
   

   
 
   if (!empty($data)) {
     

   $affiliate_blogs= DB::table('app_program_expenses')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_blogs,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}
 
   public function delete_expenses(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_expenses')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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

 
 
 
 // Add Expense Head
 
   public function add_expense_head(Request $request){
      
  
     
     
        
        $data = array();
     


        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['expense_head'] = $request->expense_head;
        $data['description'] = $request->description;
      
   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_expense_head')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
   public function edit_expense_head(Request $request){
      
  
     
     
        
        $data = array();
     


        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['expense_head'] = $request->expense_head;
        $data['description'] = $request->description;
      
   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_expense_head')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
 
 
  public function delete_expenses_head(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_expense_head')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
 
 
 
 // Add Income Head
 
  public function add_income_head(Request $request){
      
  
     
     
        
        $data = array();
     


        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['income_head'] = $request->income_head;
        $data['description'] = $request->description;
      
   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_income_head')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
  public function edit_income_head(Request $request){
      
  
     
     
        
        $data = array();
     


        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['income_head'] = $request->income_head;
        $data['description'] = $request->description;
      
   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_income_head')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
 
   public function delete_income_head(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_income_head')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
 
 // Student ID Design
 
  public function studentid_design(Request $request){
      

        
        $path2=""; 
        $path3=""; 
        
        $data = array();
        
        
          
          
        if($request->hasFile('inst_logo')){
        
        $file = $request->file('inst_logo');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/studentsbgimage/');
        
        $request->inst_logo->move(public_path('storage/studentsbgimage/'),$name);
        
        $path2= "/storage/studentsbgimage/$name";
        }
        else{
        
        }
          
        if($request->hasFile('signature')){
        
        $file = $request->file('signature');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/studentsbgimage/');
        
        $request->signature->move(public_path('storage/studentsbgimage/'),$name);
        
        $path3= "/storage/studentsbgimage/$name";
        }
        else{
        
        }


        
        $data['affiliate_id'] = $request->affiliate_id;
         $data['institute_name'] = $request->institute_name;
         $data['intst_address'] = $request->intst_address;
         $data['card_title'] = $request->card_title;
         $data['header_color'] = $request->header_color;
        $data['bg_image'] = $request->bg_image;
   
          if($request->hasFile('inst_logo')){
        $data['inst_logo'] = $path2;
          }else{
          }
   
          if($request->hasFile('signature')){
        $data['signature'] = $path3;
          }else{
          }
   

   $old= DB::table('app_program_affiliate_student_idcard')->where('id',$request->id)->where('affiliate_id',$request->affiliate_id)->first();


      if (!empty($data)){
          
      if (empty($old)){
     

             $affiliate_news= DB::table('app_program_affiliate_student_idcard')->insert($data);
      }else{
          
            $affiliate_news= DB::table('app_program_affiliate_student_idcard')->where('id',$request->id)->where('affiliate_id',$request->affiliate_id)->update($data);
 
      }
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
 
 
 // Staff ID Design
 
   public function staffid_design(Request $request){
      

        $path2=""; 
        $path3=""; 
        $path4=""; 
        
        $data = array();
        
   
          
          
        if($request->hasFile('inst_logo')){
        
        $file = $request->file('inst_logo');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/staffbgimage/');
        
        $request->inst_logo->move(public_path('storage/staffbgimage/'),$name);
        
        $path2= "/storage/staffbgimage/$name";
        }
        else{
        
        }
          
        if($request->hasFile('signature')){
        
        $file = $request->file('signature');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/staffbgimage/');
        
        $request->signature->move(public_path('storage/staffbgimage/'),$name);
        
        $path3= "/storage/staffbgimage/$name";
        }
        else{
        
        }
        
        if($request->hasFile('staff_photo')){
        
        $file = $request->file('staff_photo');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/staffbgimage/');
        
        $request->staff_photo->move(public_path('storage/staffbgimage/'),$name);
        
        $path4= "/storage/staffbgimage/$name";
        }
        else{
        
        }


        
        $data['affiliate_id'] = $request->affiliate_id;
         $data['institute_name'] = $request->institute_name;
         $data['intst_address'] = $request->intst_address;
         $data['card_title'] = $request->card_title;
         $data['header_color'] = $request->header_color;
         $data['bg_image'] = $request->bg_image;
   
          if($request->hasFile('inst_logo')){
        $data['inst_logo'] = $path2;
          }else{
          }
   
          if($request->hasFile('signature')){
        $data['signature'] = $path3;
          }else{
          }
          if($request->hasFile('staff_photo')){
        $data['staff_photo'] = $path4;
          }else{
          }
   
       $data['staff_name'] = $request->staff_name;
       $data['staff_id'] = $request->staff_id;
       $data['designation'] = $request->designation;
       $data['department'] = $request->department;
       $data['father_name'] = $request->father_name;
       $data['mother_name'] = $request->mother_name;
       $data['date_joining'] = $request->date_joining;
       $data['phone'] = $request->phone;
       $data['dob'] = $request->dob;
       $data['current_address'] = $request->current_address;
   



      if (!empty($data)){
          
   
             $affiliate_news= DB::table('app_program_staff_idcard')->insert($data);
    
      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
   public function edit_staffid_design(Request $request){
      

     
        $path2=""; 
        $path3=""; 
        $path4=""; 
        
        $data = array();
        

          
          
        if($request->hasFile('inst_logo')){
        
        $file = $request->file('inst_logo');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/staffbgimage/');
        
        $request->inst_logo->move(public_path('storage/staffbgimage/'),$name);
        
        $path2= "/storage/staffbgimage/$name";
        }
        else{
        
        }
          
        if($request->hasFile('signature')){
        
        $file = $request->file('signature');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/staffbgimage/');
        
        $request->signature->move(public_path('storage/staffbgimage/'),$name);
        
        $path3= "/storage/staffbgimage/$name";
        }
        else{
        
        }
        
        if($request->hasFile('staff_photo')){
        
        $file = $request->file('staff_photo');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/staffbgimage/');
        
        $request->staff_photo->move(public_path('storage/staffbgimage/'),$name);
        
        $path4= "/storage/staffbgimage/$name";
        }
        else{
        
        }


        
        $data['affiliate_id'] = $request->affiliate_id;
         $data['institute_name'] = $request->institute_name;
         $data['intst_address'] = $request->intst_address;
         $data['card_title'] = $request->card_title;
         $data['header_color'] = $request->header_color;
        $data['bg_image'] = $request->bg_image;
   
          if($request->hasFile('inst_logo')){
        $data['inst_logo'] = $path2;
          }else{
          }
   
          if($request->hasFile('signature')){
        $data['signature'] = $path3;
          }else{
          }
          if($request->hasFile('staff_photo')){
        $data['staff_photo'] = $path4;
          }else{
          }
   
       $data['staff_name'] = $request->staff_name;
       $data['staff_id'] = $request->staff_id;
       $data['designation'] = $request->designation;
       $data['department'] = $request->department;
       $data['father_name'] = $request->father_name;
       $data['mother_name'] = $request->mother_name;
       $data['date_joining'] = $request->date_joining;
       $data['phone'] = $request->phone;
       $data['dob'] = $request->dob;
       $data['current_address'] = $request->current_address;
   



      if (!empty($data)){
          
   
             $affiliate_news= DB::table('app_program_staff_idcard')->where('id',$request->id)->update($data);
    
      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
     public function delete_staffid_design(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_staff_idcard')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
 
 // Add Admission
 
public function add_admission(Request $request)
{
    self::ensureStudentSetupTables();
    try {
        $affiliate_id = $request->affiliate_id ?? ($request->session()->get('admin_login')[0]->id ?? 1487);

        $partner_details = DB::table('app_program_affiliate_account')
            ->where('id', $affiliate_id)
            ->first();

        if (!$partner_details) {
            $partner_details = DB::table('app_program_affiliate_account')->first();
        }

        $student_name = $request->name;
        $student_phone = $request->phone;

        $student_standard = is_array($request->standard)
            ? implode(',', $request->standard)
            : $request->standard;

        $path = "";
        $path1 = "";
        $path2 = "";

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $unique_id = uniqid();
            $name = $unique_id . '.' . $file->getClientOriginalExtension();
            $request->photo->move(public_path('storage/students/'), $name);
            $path = "/storage/students/$name";
        }

        if ($request->hasFile('id_proof')) {
            $file = $request->file('id_proof');
            $unique_id = uniqid();
            $name = $unique_id . '.' . $file->getClientOriginalExtension();
            $request->id_proof->move(public_path('storage/students/'), $name);
            $path1 = "/storage/students/$name";
        }

        if ($request->hasFile('address_proof')) {
            $file = $request->file('address_proof');
            $unique_id = uniqid();
            $name = $unique_id . '.' . $file->getClientOriginalExtension();
            $request->address_proof->move(public_path('storage/students/'), $name);
            $path2 = "/storage/students/$name";
        }

        $data = array();
        $data['affiliate_id'] = $affiliate_id;
        $data['admission_no'] = $request->admission_no;
        $data['roll_no'] = $request->roll_no;
        $data['standard'] = $student_standard;
        $data['section'] = $request->section;
        $data['name'] = $request->name;
        $data['l_name'] = $request->l_name;
        $data['gender'] = $request->gender;
        $data['dob'] = $request->dob;
        $data['category'] = $request->category;
        $data['religion'] = $request->religion;
        $data['phone'] = $request->phone;
        $data['email'] = $request->email;
        $data['admission_date'] = $request->admission_date ?? date('Y-m-d');
        $data['address'] = $request->address;

        $data['pin_code'] = $request->pin_code;
        $data['school_name_address'] = $request->school_name_address;
        $data['previous_marks_percentage'] = $request->previous_marks_percentage;
        $data['science_marks'] = $request->science_marks;
        $data['maths_marks'] = $request->maths_marks;
        $data['mother_occupation'] = $request->mother_occupation;

        $data['father_name'] = $request->father_name;
        $data['father_phone'] = $request->father_phone;
        $data['mother_name'] = $request->mother_name;
        $data['mother_phone'] = $request->mother_phone;
        $data['is_admission'] = 1;
        $data['admission_status'] = 1;
        $data['subject_name'] = $request->subject_name;
        $data['g_total_fee'] = $request->g_total_fee ?? 0;
        $data['discount'] = $request->discount ?? 0;
        $data['total_fee'] = $request->total_fee ?? 0;
        $data['transport_fee'] = $request->transport_fee ?? 0;
        $data['fee_due'] = $request->total_fee ?? 0;
        $data['edu_qualification'] = $request->edu_qualification;
        $data['blood_group'] = $request->blood_group;
        $data['duration'] = $request->duration;
        $data['father_occuption'] = $request->father_occuption;
        $data['location'] = $request->location;
        $data['status'] = "DONE";
        $data['upgrade_status'] = 0;
        $data['course_status'] = 0;
        $data['delete_status'] = 0;
        $data['photo'] = $path;
        $data['id_proof'] = $path1;
        $data['address_proof'] = $path2;
        $data['source'] = $request->source;
        $data['login_email'] = $request->login_email ?? $request->phone;
        $data['login_password'] = $request->login_password ?? $request->phone;
        $data['session_name'] = $request->session_name;
        $data['transfer_name'] = $request->transfer_name;
        $data['student_adhar_no'] = $request->student_adhar_no;
        $data['father_adhar_no'] = $request->father_adhar_no;
        $data['mother_adhar_no'] = $request->mother_adhar_no;
        $data['family_id'] = $request->family_id;
        $data['srn_no'] = $request->srn_no;
        $data['city'] = $request->city;
        $data['state'] = $request->state;
        $data['direct_admission'] = 1;
        $data['login_status'] = 1;
        $data['created_at'] = now();
        $data['updated_at'] = now();

        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_enquiries')) {
            $validCols = \Illuminate\Support\Facades\Schema::getColumnListing('app_program_enquiries');
            if (!empty($validCols)) {
                $data = array_intersect_key($data, array_flip($validCols));
            }
        }

        $admissionId = DB::table('app_program_enquiries')->insertGetId($data);

        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('admission_form_field_values')) {
                $customFieldsInput = $request->input('custom_fields', []);
                foreach ($customFieldsInput as $fieldId => $value) {
                    if (!is_null($value) && $value !== '') {
                        DB::table('admission_form_field_values')->insert([
                            'admission_id' => $admissionId,
                            'field_id' => $fieldId,
                            'value' => $value,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                    }
                }
            }
        } catch (\Throwable $ex) {}

        return response()->json([
            'success' => true,
            'message' => 'Admission Added Successfully',
            'admission_id' => $admissionId
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile()
        ], 200);
    }
}
  
  
public function edit_admission(Request $request)
{
    try {
        $id = $request->id;
        $affiliate_id = $request->affiliate_id;

        $student_details = DB::table('app_program_enquiries')->where('id', $id)->first();
        $partner_details = DB::table('app_program_affiliate_account')->where('id', $affiliate_id)->first();

        if (!$student_details) {
            return response()->json([
                'success' => 'error',
                'message' => 'Student not found'
            ]);
        }

        $due_fee = $student_details->fee_due;

        // Safe array handling for standard/course
        $student_standard = is_array($request->standard)
            ? implode(',', $request->standard)
            : $request->standard;

        $data = array();

        // Photo Upload
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $unique_id = uniqid();
            $name = $unique_id . '.' . $file->getClientOriginalExtension();
            $request->photo->move(public_path('storage/students/'), $name);
            $data['photo'] = "/storage/students/$name";
        }

        // ID Proof Upload
        if ($request->hasFile('id_proof')) {
            $file = $request->file('id_proof');
            $unique_id = uniqid();
            $name = $unique_id . '.' . $file->getClientOriginalExtension();
            $request->id_proof->move(public_path('storage/students/'), $name);
            $data['id_proof'] = "/storage/students/$name";
        }

        // Address Proof Upload
        if ($request->hasFile('address_proof')) {
            $file = $request->file('address_proof');
            $unique_id = uniqid();
            $name = $unique_id . '.' . $file->getClientOriginalExtension();
            $request->address_proof->move(public_path('storage/students/'), $name);
            $data['address_proof'] = "/storage/students/$name";
        }

        $data['affiliate_id'] = $affiliate_id;
        $data['admission_no'] = $request->admission_no;
        $data['roll_no'] = $request->roll_no;
        $data['standard'] = $student_standard;
        $data['section'] = $request->section;
        $data['name'] = $request->name;
        $data['l_name'] = $request->l_name;
        $data['gender'] = $request->gender;
        $data['dob'] = $request->dob;
        $data['category'] = $request->category;
        $data['religion'] = $request->religion;
        $data['phone'] = $request->phone;
        $data['email'] = $request->email;
        $data['city'] = $request->city;
        $data['state'] = $request->state;
        $data['admission_date'] = $request->admission_date;
        $data['address'] = $request->address;

        // --- NEW PDF FORM FIELDS ADDED ---
        $data['pin_code'] = $request->pin_code;
        $data['school_name_address'] = $request->school_name_address;
        $data['previous_marks_percentage'] = $request->previous_marks_percentage;
        $data['science_marks'] = $request->science_marks;
        $data['maths_marks'] = $request->maths_marks;
        $data['mother_occupation'] = $request->mother_occupation;
        // ---------------------------------

        $data['father_name'] = $request->father_name;
        $data['father_phone'] = $request->father_phone;
        $data['mother_name'] = $request->mother_name;
        $data['mother_phone'] = $request->mother_phone;
        $data['subject_name'] = $request->subject_name;
        $data['location'] = $request->location;
        $data['g_total_fee'] = $request->g_total_fee;
        $data['total_fee'] = $request->total_fee;
        $data['transport_fee'] = $request->transport_fee;
        $data['discount'] = $request->discount;
        
        if ($due_fee) {
            $data['fee_due'] = $due_fee;   
        } else {
            $data['fee_due'] = $request->total_fee;
        }

        $data['edu_qualification'] = $request->edu_qualification; 
        $data['blood_group'] = $request->blood_group;
        $data['duration'] = $request->duration;
        $data['father_occuption'] = $request->father_occuption;
        $data['source'] = $request->source;
        $data['session_name'] = $request->session_name;
        $data['transfer_name'] = $request->transfer_name;
        $data['login_email'] = $request->login_email;
        $data['login_password'] = $request->login_password;
        $data['student_adhar_no'] = $request->student_adhar_no;
        $data['father_adhar_no'] = $request->father_adhar_no;
        $data['mother_adhar_no'] = $request->mother_adhar_no;
        $data['family_id'] = $request->family_id;
        $data['srn_no'] = $request->srn_no;

        if (isset($request->standard) && is_array($request->standard) && count($request->standard) > 0) {
            $data['form_submission_count'] = 1;
        }

        if (!empty($data)) {
            $affiliate_news = DB::table('app_program_enquiries')
                ->where('affiliate_id', $affiliate_id)
                ->where('id', $id)
                ->update($data);
  
            $update_logs = array();
            $update_logs['affiliate_id'] = $affiliate_id;
            $update_logs['admission_id'] = $id;
            DB::table('affiliate_admission_logs')->insert($update_logs);
  
            // Update Custom fields
            $existingCustomFields = DB::table('admission_form_field_values')
                ->where('admission_id', $id)
                ->pluck('id', 'field_id')
                ->toArray();

            $customFieldsInput = $request->input('custom_fields', []);

            foreach ($customFieldsInput as $fieldId => $value) {
                if (is_null($value) || $value === '') {
                    if (isset($existingCustomFields[$fieldId])) {
                        DB::table('admission_form_field_values')
                            ->where('id', $existingCustomFields[$fieldId])
                            ->delete();
                    }
                    continue;
                }
                
                if (isset($existingCustomFields[$fieldId])) {
                    DB::table('admission_form_field_values')
                        ->where('id', $existingCustomFields[$fieldId])
                        ->update([
                            'value' => $value,
                            'updated_at' => now(),
                        ]);
                } else {
                    DB::table('admission_form_field_values')->insert([
                        'admission_id' => $id,
                        'field_id' => $fieldId,
                        'value' => $value,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // Delete custom fields removed in the form (not submitted)
            $submittedFieldIds = array_filter(array_keys($customFieldsInput), function($fieldId) use ($customFieldsInput) {
                return !(is_null($customFieldsInput[$fieldId]) || $customFieldsInput[$fieldId] === '');
            });
            $fieldsToDelete = array_diff(array_keys($existingCustomFields), $submittedFieldIds);
            
            if (!empty($fieldsToDelete)) {
                DB::table('admission_form_field_values')
                  ->where('admission_id', $id)
                  ->whereIn('field_id', $fieldsToDelete)
                  ->delete();
            }

            return response()->json([
                'data' => $affiliate_news,
                'success' => 'success'
            ]); 
            
        } else {
            return response()->json([
                'success' => 'error'
            ]);
        } 
    } catch (\Exception $e) {
        return response()->json([
            'success' => 'error',
            'message' => $e->getMessage()
        ]);
    }
} 
 
   public function delete_admission(Request $request){
     


     $id = $request->deleted_id;

   $data = array();
  $data['delete_status'] = "1";
   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_enquiries')->where('id',$id)->update($data);
  
   //   $id=  DB::getPdo()->lastInsertId();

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
 
 
 public function biometric_btn(Request $request){
     
     $name = $request->name;
     $id = $request->id;
     
     
     $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "http://122.164.126.65:82/api/v2/WebAPI/UploadUser?APIKey=395310112412&EmployeeName=$name&EmployeeCode=$id&CardNumber=10400785&SerialNumbers=C26364C24333182C&VerifyMode=");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable SSL verification
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); // Disable SSL verification
    $response = curl_exec($ch);
    
    if (curl_errno($ch)) {
        echo "Error: " . curl_error($ch);
    } else {
        echo "Response: " . $response;
    }

    curl_close($ch);
    
      return response()->json([
      'data' => '1',
      'success' => 'success'
  ]);
    
    
 }
   public function restore_admission(Request $request){
     


     $id = $request->student_id;

   $data = array();
  $data['delete_status'] = "0";
   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_enquiries')->where('id',$id)->update($data);
  
   //   $id=  DB::getPdo()->lastInsertId();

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
 
 
   // Add Students
  public function add_student(Request $request){
      
    
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['admission_no'] = $request->admission_no;
        $data['student_name'] = $request->student_name;
        $data['standard'] = $request->standard;
        $data['phone'] = $request->phone;
        $data['father_name'] = $request->father_name;
        $data['dob'] = $request->dob;
        $data['gender'] = $request->gender;
        $data['category'] = $request->category;

   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_students')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
  public function edit_student(Request $request){
      
    
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['admission_no'] = $request->admission_no;
        $data['student_name'] = $request->student_name;
        $data['standard'] = $request->standard;
        $data['phone'] = $request->phone;
        $data['father_name'] = $request->father_name;
        $data['dob'] = $request->dob;
        $data['gender'] = $request->gender;
        $data['category'] = $request->category;

   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_students')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
   public function delete_student(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_students')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
 
 
  // Add Complain
  public function add_complain(Request $request){
      
               $path='';
        if($request->hasFile('documents')){
   
   $file = $request->file('documents');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/complains/');
          
   $request->documents->move(public_path('storage/complains/'),$name);
   
   $path= "/storage/complains/$name";
   }
   else{
       
       
   }
   
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['complain_type'] = $request->complain_type;
        $data['complain_by'] = $request->complain_by;
        $data['phone'] = $request->phone;
        $data['date'] = $request->date;
        $data['description'] = $request->description;
        $data['action_taken'] = $request->action_taken;
        $data['assigned'] = $request->assigned;
        $data['status'] = $request->status;
  if($request->hasFile('documents')){
               $data['documents'] = $path;
               
        }else{
            
        }
         
   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_affiliate_complain')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
  
  public function edit_complain(Request $request){
      
                 $path='';
        if($request->hasFile('documents')){
   
   $file = $request->file('documents');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();
   

   $destinationPath= public_path('storage/complains/');
          
   $request->documents->move(public_path('storage/complains/'),$name);
   
   $path= "/storage/complains/$name";
   }
   else{
       
       
   }
   
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['complain_type'] = $request->complain_type;
        $data['complain_by'] = $request->complain_by;
        $data['phone'] = $request->phone;
        $data['date'] = $request->date;
        $data['description'] = $request->description;
        $data['action_taken'] = $request->action_taken;
        $data['assigned'] = $request->assigned;
 $data['status'] = $request->status;
 if($request->hasFile('documents')){
               $data['documents'] = $path;
               
        }else{
            
        }
   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_affiliate_complain')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
   public function delete_complain(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_affiliate_complain')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
  
  // Ensure table columns exist for Absent Calling
  private function ensureAffiliateCallsColumns()
  {
      try {
          if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_calls')) {
              \Illuminate\Support\Facades\Schema::table('app_program_affiliate_calls', function (\Illuminate\Database\Schema\Blueprint $table) {
                  if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'standard')) {
                      $table->string('standard')->nullable();
                  }
                  if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'section')) {
                      $table->string('section')->nullable();
                  }
                  if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'student_name')) {
                      $table->string('student_name')->nullable();
                  }
                  if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'call_from')) {
                      $table->string('call_from')->nullable();
                  }
                  if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'talk_with')) {
                      $table->string('talk_with')->nullable();
                  }
                  if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'remarks')) {
                      $table->text('remarks')->nullable();
                  }
                  if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'duration')) {
                      $table->string('duration')->nullable();
                  }
              });
          }
      } catch (\Throwable $e) {}
  }
   
  // Add Calls
  public function add_calls(Request $request){
      $this->ensureAffiliateCallsColumns();

      try {
          $affiliate_id = $request->affiliate_id;
          if (empty($affiliate_id) && session()->has('admin_login')) {
              $sessionLogins = session()->get('admin_login');
              if (is_array($sessionLogins) && count($sessionLogins) > 0) {
                  $firstLogin = reset($sessionLogins);
                  $affiliate_id = $firstLogin->id ?? ($firstLogin['id'] ?? null);
              }
          }
          if (empty($affiliate_id) && session()->has('teacher_login')) {
              $teacherLogins = session()->get('teacher_login');
              if (is_array($teacherLogins) && count($teacherLogins) > 0) {
                  $firstTeacher = reset($teacherLogins);
                  $affiliate_id = $firstTeacher->affiliate_id ?? ($firstTeacher['affiliate_id'] ?? null);
              }
          }

          $studentName = $request->student_name ?: ($request->name ?: '');
          $remarks = $request->remarks ?: ($request->description ?: ($request->note ?: ''));
          $date = $request->date ?: date('Y-m-d');
          $call_from = $request->call_from ?: '';
          $talk_with = $request->talk_with ?: 'Father';
          $phone = $request->phone ?: '';
          $duration = $request->duration ?: '0';
          $standard = $request->standard ?: '';
          $section = $request->section ?: '';

          $data = array();
          $data['affiliate_id'] = $affiliate_id;
          $data['name'] = $studentName;
          $data['phone'] = $phone;
          $data['date'] = $date;
          $data['call_type'] = $request->call_type ?: 'Absent Calling';
          // Safe defaults for legacy columns that cannot be null in MySQL
          $data['description'] = $request->description ?: ($remarks ?: 'Absent Calling');
          $data['note'] = $request->note ?: ($remarks ?: 'Absent Calling');
          $data['next_date'] = $request->next_date ?: $date;
          $data['duration'] = $duration;

          if (\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'student_name')) {
              $data['student_name'] = $studentName;
          }
          if (\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'standard')) {
              $data['standard'] = $standard;
          }
          if (\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'section')) {
              $data['section'] = $section;
          }
          if (\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'call_from')) {
              $data['call_from'] = $call_from;
          }
          if (\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'talk_with')) {
              $data['talk_with'] = $talk_with;
          }
          if (\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'remarks')) {
              $data['remarks'] = $remarks;
          }

          $affiliate_news = DB::table('app_program_affiliate_calls')->insertGetId($data);

          return response()->json([
              'data' => $affiliate_news,
              'message' => 'Absent Calling Saved Successfully!',
              'success' => 'success'
          ]);
      } catch (\Throwable $e) {
          return response()->json([
              'success' => 'error',
              'message' => $e->getMessage()
          ], 500);
      }
  }
  
  public function edit_calls(Request $request){
      $this->ensureAffiliateCallsColumns();

      try {
          $studentName = $request->student_name ?: ($request->name ?: '');
          $remarks = $request->remarks ?: ($request->description ?: ($request->note ?: ''));
          $date = $request->date ?: date('Y-m-d');
          $call_from = $request->call_from ?: '';
          $talk_with = $request->talk_with ?: 'Father';
          $phone = $request->phone ?: '';
          $duration = $request->duration ?: '0';
          $standard = $request->standard ?: '';
          $section = $request->section ?: '';

          $data = array();
          if ($request->has('affiliate_id') && !empty($request->affiliate_id)) {
              $data['affiliate_id'] = $request->affiliate_id;
          }
          $data['name'] = $studentName;
          $data['phone'] = $phone;
          $data['date'] = $date;
          $data['call_type'] = $request->call_type ?: 'Absent Calling';
          $data['description'] = $request->description ?: ($remarks ?: 'Absent Calling');
          $data['note'] = $request->note ?: ($remarks ?: 'Absent Calling');
          $data['next_date'] = $request->next_date ?: $date;
          $data['duration'] = $duration;

          if (\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'student_name')) {
              $data['student_name'] = $studentName;
          }
          if (\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'standard')) {
              $data['standard'] = $standard;
          }
          if (\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'section')) {
              $data['section'] = $section;
          }
          if (\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'call_from')) {
              $data['call_from'] = $call_from;
          }
          if (\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'talk_with')) {
              $data['talk_with'] = $talk_with;
          }
          if (\Illuminate\Support\Facades\Schema::hasColumn('app_program_affiliate_calls', 'remarks')) {
              $data['remarks'] = $remarks;
          }

          $id = $request->id ?: $request->edit_id;
          if (!$id) {
              return response()->json([
                  'success' => 'error',
                  'message' => 'Record ID is required for editing.'
              ], 400);
          }

          $affiliate_news = DB::table('app_program_affiliate_calls')->where('id', $id)->update($data);

          return response()->json([
              'data' => $id,
              'message' => 'Absent Calling Updated Successfully!',
              'success' => 'success'
          ]);
      } catch (\Throwable $e) {
          return response()->json([
              'success' => 'error',
              'message' => $e->getMessage()
          ], 500);
      }
  }
 
  public function delete_calls(Request $request){
     


     $id = $request->deleted_id ?: $request->id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_affiliate_calls')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
 
 public function delete_visitors(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_affiliate_visitors')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
 
   public function purchase(Request $request)
   {
       
    return view('Admin.mypurchase');
   }
   public function amazon_product($asin){

$asin_no=$asin;
    return view('Admin.amazon',compact('asin_no'));
}

public function redirecting(Request $request){
         
         $url=$request->url;
         
           return view('Admin.redirecting',compact('url'));
     }

public function seoupdate(Request $request){
    
    $business_name=$request->business_name;
 $data = array();
 
          $db_slug = DB::table('app_program_affiliate_account')
           ->where('business_name', '=', $business_name)
         ->get();
      
        $count = $db_slug->count();
      

      if ($count > 0) {
          
          $url_slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($business_name.'-'.$count)));

      }else{

          $url_slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($business_name)));
          
      }
      
      
      
       
     
    $data['business_name'] = $request->business_name;
    $data['url_slug'] = $url_slug;
    
    

    
     if (!empty($data)) {

      $update_profile= DB::table('app_program_affiliate_account')->where('id',$request->affiliate_id)->update($data);

   $request->session()->flush();
   $relogindata= DB::table('app_program_affiliate_account')->where('id',$request->affiliate_id)->first();

        $datalogin =  DB::table('app_program_affiliate_account')
    ->where('email', '=', $relogindata->email)
    ->where('password', '=', $relogindata->password)
    ->where('status','=','active')
    ->get();

    session()->put('admin_login',$datalogin);
     
     
     
      return response()->json([
      'data' => $update_profile,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
    
}

public function bannerdelete(Request $request){
    
      $affiliate_id=$request->affiliate_id;
    
    if (!empty($affiliate_id)) {
    if(($request->image1)){
        
 $data = DB::table('app_program_affiliate_manage_home')->where('affiliate_id', $affiliate_id)->update(['image1' => '']);
        
    }
    elseif(($request->image2)){
        
         $data = DB::table('app_program_affiliate_manage_home')->where('affiliate_id', $affiliate_id)->update(['image2' => '']);

        
    }
    else{
         $data = DB::table('app_program_affiliate_manage_home')->where('affiliate_id', $affiliate_id)->update(['image3' => '']);

        
    }
    
   return redirect()->route('managehome')->with('successMsg','Banner Deleted Successfully');;
    }else{
        
        
      return redirect()->route('managehome');
    }
    
}
  
  
  public function visitors_count(Request $request){
    
  $affiliate_id=$request->affiliate_id;
  $session=$request->session_name;

 $data=array();
 $data['affiliate_id']=$affiliate_id;
 $data['session']=$session;

 $old=DB::table('affiliate_visitors')->where('affiliate_id',$affiliate_id)->where('session',$session)->first();
 if(($old) == null){
       $datainsert=DB::table('affiliate_visitors')->insert($data);
       echo 1;
 }else{
     
 echo 0;
 }


}

// Add fee Group

  public function add_fee_group(Request $request){
      
    
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['name'] = $request->name;
        $data['description'] = $request->description;
      

   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_fee_group')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
  public function edit_fee_group(Request $request){
      
    
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['name'] = $request->name;
        $data['description'] = $request->description;
      

   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_fee_group')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
  
   public function delete_fee_group(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_fee_group')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
 
 // Add fee Type
 
   public function add_fee_type(Request $request){
      
    
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['name'] = $request->name;
        $data['fee_code'] = $request->fee_code;
        $data['description'] = $request->description;
      

   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_fee_type')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
   public function edit_fee_type(Request $request){
      
    
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['name'] = $request->name;
        $data['fee_code'] = $request->fee_code;
        $data['description'] = $request->description;
      

   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_fee_type')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
    public function delete_fee_type(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_fee_type')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
 
 // Add Fee Discount
 
    public function add_fee_discount(Request $request){
      
    
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['name'] = $request->name;
        $data['discount_code'] = $request->discount_code;
        $data['discount_type'] = $request->discount_type;
        $data['discount_value'] = $request->discount_value;
        $data['description'] = $request->description;
      

   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_fee_discount')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
    public function edit_fee_discount(Request $request){
      
    
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['name'] = $request->name;
        $data['discount_code'] = $request->discount_code;
        $data['discount_type'] = $request->discount_type;
        $data['discount_value'] = $request->discount_value;
        $data['description'] = $request->description;
      

   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_fee_discount')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
    public function delete_fee_discount(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_fee_discount')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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


// Add Fee Master
     public function add_fee_master(Request $request){
      
    
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['fee_group'] = $request->fee_group;
        $data['fee_type'] = $request->fee_type;
        $data['due_date'] = $request->due_date;
        $data['fine_amount'] = $request->fine_amount;
      

   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_fee_master')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
     public function edit_fee_master(Request $request){
      
    
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['fee_group'] = $request->fee_group;
        $data['fee_type'] = $request->fee_type;
        $data['due_date'] = $request->due_date;
        $data['fine_amount'] = $request->fine_amount;
      

   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_fee_master')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
     public function delete_fee_master(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_fee_master')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
 public function generate_admit_card(Request $request){
     
     $id=$request->student_id;
     $admission_no=$request->admission_no;
     $standard=$request->standard;
     
     $admit_design=DB::table('app_program_admit_design')->first();
     $student_details=DB::table('app_program_enquiries')->where('id',$id)->where('admission_no',$admission_no)->first();
     $exam_details=DB::table('app_program_exam_schedule')->where('standard',$standard)->get();
     
     return view('Admin.generate-admit-card',compact('student_details','exam_details','admit_design'));
  
     

 }
 public function generate_payslip(Request $request){
     
   $staff_id=$request->id;
   $branch_id=$request->branch_id;
   $month=$request->month;
   
     $data=array();
    $data['affiliate_id'] = $request->affiliate_id;
    $data['staff_id'] = $staff_id;
    $data['month'] = $request->month;
    $data['year'] = $request->year;
    $data['gross_salary'] = $request->gross_salary;
    $data['deduction'] = $request->deduction;
    $data['net_salary'] = $request->net_salary;
    $data['payment_mode'] = $request->payment_mode;
    if($branch_id){
        
        $data['branch_id'] = $branch_id;
    }

  $old=DB::table('app_program_payslip')->where('staff_id',$staff_id)->where('month',$month)->first();
  
   if (empty($old)) {
       
            $affiliate_news= DB::table('app_program_payslip')->insert($data);
            
            return response()->json([
            'data' => $affiliate_news,
            'success' => 'success'
            ]); 
       
   }else{
       
       return response()->json([
      'success'=>'error'
   ]); 
       
   }
     

 }
 
 
 // Mark Student
 
public function mark_student(Request $request)
{
    $data = $request->input('data');

    if (!is_array($data)) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid data'
        ], 400);
    }

    $inserted = 0;
    $updated  = 0;
    $skipped  = 0;

    foreach ($data as $student) {

        if (!isset($student['student_id'], $student['main_date'])) {
            continue;
        }

        $studentId = $student['student_id'];
        $date      = \Carbon\Carbon::parse($student['main_date'])->format('Y-m-d');
        $value     = isset($student['attendance_value']) ? $student['attendance_value'] : '';
        $reason    = isset($student['remark']) ? $student['remark'] : null;

        // Existing attendance?
        $existing = DB::table('app_program_present_student')
            ->where('student_id', $studentId)
            ->where('attendance_date', $date)
            ->first();

        // CASE 1: No record → INSERT
        if (!$existing) {

            DB::table('app_program_present_student')->insert([
                'student_id'       => $studentId,
                'affiliate_id'     => $student['affiliate_id'] ?? 0,
                'staff_id'         => $student['staff_id'] ?? null,
                'attendance_date'  => $date,
                'attendance_value' => $value,
                'reason'           => $reason,
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            $inserted++;
            continue;
        }

        // CASE 2: Same value → SKIP
        if ($existing->attendance_value === $value) {
            $skipped++;
            continue;
        }

        // CASE 3: Value changed → UPDATE
        DB::table('app_program_present_student')
            ->where('id', $existing->id)
            ->update([
                'attendance_value' => $value,
                'reason'           => $reason,
                'staff_id'         => $student['staff_id'] ?? $existing->staff_id,
                'updated_at'       => now(),
            ]);

        $updated++;
    }

    return response()->json([
        'success'   => true,
        'inserted'  => $inserted,
        'updated'   => $updated,
        'skipped'   => $skipped,
        'message'   => 'Attendance processed successfully'
    ]);
}






 // Add Email Template
 
  public function add_email_template(Request $request){
      

        $path1=""; 
        
        
        $data = array();
        
        // if($request->hasFile('attachement')){
        
        // $file = $request->file('attachement');
        // $unique_id = uniqid();
        // $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        // $destinationPath= public_path('storage/emailtempimg/');
        
        // $request->attachement->move(public_path('storage/emailtempimg/'),$name);
        
        // $path1= "/storage/emailtempimg/$name";
        // }
        // else{
        
        // }
          
          
      
          
    


        
         $data['affiliate_id'] = $request->affiliate_id;
         $data['portal'] = $request->portal;
         $data['title'] = $request->title;
      
      

      if (!empty($data)){
     
          
            $affiliate_news= DB::table('app_program_email_template')->insert($data);
 
      
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
  public function delete_email_template(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_email_template')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
  
  // Add SMS Template
  
  public function add_sms_template(Request $request){
    
        
        
        $data = array();
        
     
        
         $data['affiliate_id'] = $request->affiliate_id;
         $data['title'] = $request->title;
         $data['portal'] = $request->portal;
       

        
    



      if (!empty($data)){
     
          
            $affiliate_news= DB::table('app_program_sms_template')->insert($data);
 
      
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
   public function delete_sms_template(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_sms_template')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
    
 public function menubar_status(Request $request){
     
        $affiliate_id="";
        $session_data=session()->get('admin_login');
        
        foreach($session_data as $sesdata ){
        $affiliate_id=$sesdata->id;
        }
        
        $column_name =$request->column_name;
        $toggleVal= $request->toggleVal;
        
        
        
         $data = array();
         $data['active'] = $request->get('checkedVal');
        
        if(!empty($toggleVal)){

   
        DB::table('app_program_sidebar')->where('affiliate_id',$affiliate_id)->where('id', $toggleVal)->update([$column_name=>$data['active']]);
        }else{
            
              $data = array();
            $data[$column_name] = $request->get('checkedVal');
            $data['affiliate_id'] = $affiliate_id;
        
            
        DB::table('app_program_sidebar')->insert($data);

 
        }
         return response()->json([
      'data' => 1,
      'success' => 'success'
  ]); 
}

public function send_before_message(Request $request){
    
    $affiliate_id=$request->affiliate_id;
    
   
    
    $user_detail=DB::table('app_program_affiliate_account')->where('id',$affiliate_id)->first();
    $plan_detail=DB::table('app_program_premuim')->where('affiliate_id',$affiliate_id)->first();
     $user_name=$user_detail->business_name;
     $contact=$user_detail->contact;
     $expiry_date=$plan_detail->expiry;
    $this->sendbeforewhatsappmessage($user_name,$expiry_date,$contact);
    
    
}

public function send_after_message(Request $request){
    
    $affiliate_id=$request->affiliate_id;
    
   
    
    $user_detail=DB::table('app_program_affiliate_account')->where('id',$affiliate_id)->first();
     $user_name=$user_detail->business_name;
     $contact=$user_detail->contact;
     $email=$user_detail->email;
    $this->sendafterwhatsappmessage($user_name,$contact);
      $this->sendinbluesendaftertrial($email,$user_name);
    
    
}


function sendbeforewhatsappmessage($user_name,$expiry_date,$contact){
  
  $ch = curl_init();
  
  curl_setopt($ch, CURLOPT_URL, 'https://api.interakt.ai/v1/public/message/');
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($ch, CURLOPT_POST, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, "{\n\"countryCode\": \"+91\",\n\"phoneNumber\": \"$contact\",\n\"callbackData\": \"Business signup\",\n\"type\": \"Template\",\n\"template\": {\n\"name\": \"before_trial_expiry_zc\",\n\"languageCode\": \"en\",\n\"bodyValues\": [\n\"$user_name\",\n\"$expiry_date\"\n]\n}\n}");
  
  $headers = array();
  $headers[] = 'Authorization: Basic SzJDdWF1aUdWN1NLcktTS3hTS1FHWG5SU2ZNdkdKY25FdlVjMjhpcG9DZzo=';
  $headers[] = 'Content-Type: application/json';
  curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
  
  $result = curl_exec($ch);
  if (curl_errno($ch)) {
      echo 'Error:' . curl_error($ch);
  }
  curl_close($ch);
  
  
      
  }
function sendafterwhatsappmessage($user_name,$contact){
  
  $ch = curl_init();
  
  curl_setopt($ch, CURLOPT_URL, 'https://api.interakt.ai/v1/public/message/');
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($ch, CURLOPT_POST, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, "{\n\"countryCode\": \"+91\",\n\"phoneNumber\": \"$contact\",\n\"callbackData\": \"Business signup\",\n\"type\": \"Template\",\n\"template\": {\n\"name\": \"partner_trial_end\",\n\"languageCode\": \"en\",\n\"bodyValues\": [\n\"$user_name\"\n]\n}\n}");
  
  $headers = array();
  $headers[] = 'Authorization: Basic SzJDdWF1aUdWN1NLcktTS3hTS1FHWG5SU2ZNdkdKY25FdlVjMjhpcG9DZzo=';
  $headers[] = 'Content-Type: application/json';
  curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
  
  $result = curl_exec($ch);
  if (curl_errno($ch)) {
      echo 'Error:' . curl_error($ch);
  }
  curl_close($ch);
  
 
      
  }
  function sendinbluesendaftertrial($email,$user_name){
    
$url = "https://api.sendinblue.com/v3/smtp/email";
$curl = curl_init($url);
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

$headers = array(
   "accept: application/json",
   "api-key: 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",
   "content-type: application/json",
);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);



$data_pera = <<<DATA
{  
   "to":[  
      {  
         "email":"$email",
         "name":"$user_name"
      }
   ],
   "templateId":170,
   "params":{  
      "FIRSTNAME ":"$user_name"
   },
   "headers":{  
      "charset":"iso-8859-1"
   }
}
DATA;

curl_setopt($curl, CURLOPT_POSTFIELDS, $data_pera);

//for debug only!
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

$resp = curl_exec($curl);
curl_close($curl);


}

public function add_sources(Request $request){
    
       $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['source'] = $request->source;
    
      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_enquiry_source')->insert($data);
  
      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
}
public function add_transfer(Request $request){
    
       $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['transfer'] = $request->transfer;
    
      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_enquiry_transfer')->insert($data);
  
      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
}

public function edit_transfer(Request $request){
    
       $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['transfer'] = $request->transfer;
    
      

   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_enquiry_transfer')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
}

public function edit_sources(Request $request){
    
       $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['source'] = $request->source;
    
      

   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_enquiry_source')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
}

public function delete_sources(Request $request){
    
     $id = $request->deleted_id;

  
   if (!empty($id)) {
     

   $list= DB::table('app_program_enquiry_source')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
public function delete_transfer(Request $request){
    
     $id = $request->deleted_id;

  
   if (!empty($id)) {
     

   $list= DB::table('app_program_enquiry_transfer')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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

public function add_enquiry_reason(Request $request){
    
   
    
       $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['reason'] = $request->reason;
    
      

   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_enquiry_reason')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
}

public function edit_enquiry_reason(Request $request){
    
   
     $id = $request->deleted_id;
       $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['reason'] = $request->reason;
    
      

   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_enquiry_reason')->where('id',$request->id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
}

public function delete_enquiry_reason(Request $request){
    
     $id = $request->deleted_id;

  
   if (!empty($id)) {
     

   $list= DB::table('app_program_enquiry_reason')->where('id',$id)->delete();
  
   //   $id=  DB::getPdo()->lastInsertId();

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
 
 public function move_to_admission(Request $request){
     
            $id=$request->id;
            $affiliate_id=$request->affiliate_id;
            
            $partner_details=DB::table('app_program_affiliate_account')->where('id',$affiliate_id)->first();
            $partner_contact = $partner_details->contact;
            
            $student_detail = DB::table('app_program_enquiries')->where('id',$request->id)->first(); 
             $student_name = $student_detail->name;
             $student_standard = $student_detail->standard;
             
            $data = array();
            $data['affiliate_id'] = $request->affiliate_id;
            $data['is_admission'] = "1";
            $data['status'] = "Done";
        
           if (!empty($id)) {
     

           $affiliate_news= DB::table('app_program_enquiries')->where('id',$request->id)->update($data);
           
           




// Send Inquiry Message

      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  }

        
        
 }
 
 // Add Class
 
 public function add_session(Request $request){
    $this->ensureStudentSetupTables();
    try {
        $data = array();
        $data['affiliate_id'] = $request->affiliate_id ?? 1487;
        $data['session_name'] = $request->session_name;
        $data['created_at'] = Carbon::now();
        $data['updated_at'] = Carbon::now();
        
        if (!empty($data['session_name'])) {
            $affiliate_news = DB::table('app_program_student_session')->insert($data);
            return response()->json([
                'data' => $affiliate_news,
                'success' => 'success'
            ]); 
        } else {
            return response()->json(['success' => 'error', 'message' => 'Session name is required']);
        }
    } catch (\Exception $e) {
        return response()->json(['success' => 'error', 'message' => $e->getMessage()], 200);
    }
 }
 
 public function edit_session_student(Request $request){
    $this->ensureStudentSetupTables();
    try {
        $id = $request->id;
        $data = array();
        $data['affiliate_id'] = $request->affiliate_id ?? 1487;
        $data['session_name'] = $request->session_name;
        $data['updated_at'] = Carbon::now();
        
        if (!empty($id) && !empty($data['session_name'])) {
            $affiliate_news = DB::table('app_program_student_session')->where('id', $id)->update($data);
            return response()->json([
                'data' => $affiliate_news,
                'success' => 'success'
            ]); 
        } else {
            return response()->json(['success' => 'error']);
        }
    } catch (\Exception $e) {
        return response()->json(['success' => 'error', 'message' => $e->getMessage()], 200);
    }
 }
 
 public function delete_session_student(Request $request){
    $this->ensureStudentSetupTables();
    try {
        $id = $request->deleted_id ?? $request->id;
        if (!empty($id)) {
            $list = DB::table('app_program_student_session')->where('id', $id)->delete();
            return response()->json([
                'data' => $list,
                'success' => 'success'
            ]); 
        } else {
            return response()->json(['success' => 'error']);
        }
    } catch (\Exception $e) {
        return response()->json(['success' => 'error', 'message' => $e->getMessage()], 200);
    }
 }

 public function add_location(Request $request){
    $this->ensureStudentSetupTables();
    try {
        $data = array();
        $data['affiliate_id'] = $request->affiliate_id ?? 1487;
        $data['location_name'] = $request->location_name;
        $data['created_at'] = Carbon::now();
        $data['updated_at'] = Carbon::now();
        
        if (!empty($data['location_name'])) {
            $affiliate_news = DB::table('app_program_student_location')->insert($data);
            return response()->json([
                'data' => $affiliate_news,
                'success' => 'success'
            ]); 
        } else {
            return response()->json(['success' => 'error', 'message' => 'Location name is required']);
        }
    } catch (\Exception $e) {
        return response()->json(['success' => 'error', 'message' => $e->getMessage()], 200);
    }
 }
 
 public function edit_location_student(Request $request){
    $this->ensureStudentSetupTables();
    try {
        $id = $request->id;
        $data = array();
        $data['affiliate_id'] = $request->affiliate_id ?? 1487;
        $data['location_name'] = $request->location_name;
        $data['updated_at'] = Carbon::now();
        
        if (!empty($id) && !empty($data['location_name'])) {
            $affiliate_news = DB::table('app_program_student_location')->where('id', $id)->update($data);
            return response()->json([
                'data' => $affiliate_news,
                'success' => 'success'
            ]); 
        } else {
            return response()->json(['success' => 'error']);
        }
    } catch (\Exception $e) {
        return response()->json(['success' => 'error', 'message' => $e->getMessage()], 200);
    }
 }
 
 public function delete_location_student(Request $request){
    $this->ensureStudentSetupTables();
    try {
        $id = $request->deleted_id ?? $request->id;
        if (!empty($id)) {
            $list = DB::table('app_program_student_location')->where('id', $id)->delete();
            return response()->json([
                'data' => $list,
                'success' => 'success'
            ]); 
        } else {
            return response()->json(['success' => 'error']);
        }
    } catch (\Exception $e) {
        return response()->json(['success' => 'error', 'message' => $e->getMessage()], 200);
    }
 }
 
 public function add_class_student(Request $request){
    $this->ensureStudentSetupTables();
    try {
        $data = array();
        $data['affiliate_id'] = $request->affiliate_id ?? 1487;
        $data['class_name'] = $request->class_name;
        $data['created_at'] = Carbon::now();
        $data['updated_at'] = Carbon::now();
        
        if (!empty($data['class_name'])) {
            $affiliate_news = DB::table('app_program_student_class')->insert($data);
            return response()->json([
                'data' => $affiliate_news,
                'success' => 'success'
            ]); 
        } else {
            return response()->json(['success' => 'error', 'message' => 'Class name is required']);
        }
    } catch (\Exception $e) {
        return response()->json(['success' => 'error', 'message' => $e->getMessage()], 200);
    }
 }
 
 public function edit_class_student(Request $request){
    $this->ensureStudentSetupTables();
    try {
        $id = $request->id;
        $data = array();
        $data['affiliate_id'] = $request->affiliate_id ?? 1487;
        $data['class_name'] = $request->class_name;
        $data['updated_at'] = Carbon::now();
        
        if (!empty($id) && !empty($data['class_name'])) {
            $affiliate_news = DB::table('app_program_student_class')->where('id', $id)->update($data);
            return response()->json([
                'data' => $affiliate_news,
                'success' => 'success'
            ]); 
        } else {
            return response()->json(['success' => 'error']);
        }
    } catch (\Exception $e) {
        return response()->json(['success' => 'error', 'message' => $e->getMessage()], 200);
    }
 }
 
 public function delete_class_student(Request $request){
    $this->ensureStudentSetupTables();
    try {
        $id = $request->deleted_id ?? $request->id;
        if (!empty($id)) {
            $list = DB::table('app_program_student_class')->where('id', $id)->delete();
            return response()->json([
                'data' => $list,
                'success' => 'success'
            ]); 
        } else {
            return response()->json(['success' => 'error']);
        }
    } catch (\Exception $e) {
        return response()->json(['success' => 'error', 'message' => $e->getMessage()], 200);
    }
 }

 public function add_section_student(Request $request){
    $this->ensureStudentSetupTables();
    try {
        $data = array();
        $data['affiliate_id'] = $request->affiliate_id ?? 1487;
        $data['section'] = $request->section;
        $data['section_name'] = $request->section;
        $data['created_at'] = Carbon::now();
        $data['updated_at'] = Carbon::now();
        
        if (!empty($data['section'])) {
            $affiliate_news = DB::table('app_program_student_section')->insert($data);
            return response()->json([
                'data' => $affiliate_news,
                'success' => 'success'
            ]); 
        } else {
            return response()->json(['success' => 'error', 'message' => 'Section is required']);
        }
    } catch (\Exception $e) {
        return response()->json(['success' => 'error', 'message' => $e->getMessage()], 200);
    }
 }
 
 public function edit_section_student(Request $request){
    $this->ensureStudentSetupTables();
    try {
        $id = $request->id;
        $data = array();
        $data['affiliate_id'] = $request->affiliate_id ?? 1487;
        $data['section'] = $request->section;
        $data['section_name'] = $request->section;
        $data['updated_at'] = Carbon::now();
        
        if (!empty($id) && !empty($data['section'])) {
            $affiliate_news = DB::table('app_program_student_section')->where('id', $id)->update($data);
            return response()->json([
                'data' => $affiliate_news,
                'success' => 'success'
            ]); 
        } else {
            return response()->json(['success' => 'error']);
        }
    } catch (\Exception $e) {
        return response()->json(['success' => 'error', 'message' => $e->getMessage()], 200);
    }
 }

 public function delete_section_student(Request $request){
    $this->ensureStudentSetupTables();
    try {
        $id = $request->deleted_id ?? $request->id;
        if (!empty($id)) {
            $list = DB::table('app_program_student_section')->where('id', $id)->delete();
            return response()->json([
                'data' => $list,
                'success' => 'success'
            ]); 
        } else {
            return response()->json(['success' => 'error']);
        }
    } catch (\Exception $e) {
        return response()->json(['success' => 'error', 'message' => $e->getMessage()], 200);
    }
 }
public function add_student_new_marks(Request $request)
{
  

    // Basic info
    $data = [
        'affiliate_id' => $request->affiliate_id,
        'student_id' => $request->student_id,
        'board_name' => $request->board_name,
        'examination_name' => $request->examination_name,
        'student_reg' => $request->student_reg,
        'created_at' => now(),
        'updated_at' => now(),
    ];

    // Insert main record and get the ID
    $marksheet_id = DB::table('app_program_new_student_marks')->insertGetId($data);

    // Prepare and insert subject-wise marks
    $subjectData = [];
    foreach ($request->subject as $index => $subjectName) {
        $subjectData[] = [
            'marksheet_id' => $marksheet_id,
            'subject' => $subjectName,
            'totalmark' => $request->totalmark[$index],
            'obtainmark' => $request->obtainmark[$index],
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    DB::table('marksheet_subject_marks')->insert($subjectData);

      return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
}

public function delete_new_marks(Request $request){
    
   $id = $request->id;
   
     DB::table('app_program_new_student_marks')->where('id',$id)->delete(); 
     
       return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
}

public function edit_new_marks(Request $request){
    
   $id = $request->id;
   
   
   $data = array();
   
    $data['student_id'] = $request->student_id;
    $data['board_name'] = $request->board_name;
    $data['examination_name'] = $request->examination_name;
   
   
     DB::table('app_program_new_student_marks')->where('id',$id)->update($data); 
     
       return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
}

public function add_student_marks(Request $request) {
    $insertData = [
        'affiliate_id' => $request->affiliate_id,
        'student_id' => $request->student_id,
        'board_name' => $request->board_name,
        'examination_name' => $request->examination_name,
        'created_at' => now(),
    ];

    if ($request->filled('exam_date')) {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_marks') && !\Illuminate\Support\Facades\Schema::hasColumn('app_program_student_marks', 'exam_date')) {
                \Illuminate\Support\Facades\Schema::table('app_program_student_marks', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->date('exam_date')->nullable();
                });
            }
        } catch (\Exception $e) {}

        try {
            if (\Illuminate\Support\Facades\Schema::hasColumn('app_program_student_marks', 'exam_date')) {
                $insertData['exam_date'] = $request->exam_date;
            }
        } catch (\Exception $e) {}
    }

    $subjects = [];
    if($request->has('subject_name')) {
        foreach($request->subject_name as $key => $sub) {
            if(!empty($sub)) {
                $subjectData = [
                    'subject_name' => $sub,
                    'max_mark' => $request->max_mark[$key] ?? null,
                    'obtained_theory' => $request->obmark[$key] ?? null,
                    'obtained_practical' => $request->practical[$key] ?? null,
                    'exam_date' => $request->exam_date ?? null,
                ];
                $subjects[] = $subjectData;

                // Fallback: Save first 6 to old columns so PDF doesn't break
                $index = $key + 1;
                if ($index <= 6) {
                    $insertData['subject'.$index] = $subjectData['subject_name'];
                    if (isset($subjectData['max_mark'])) $insertData['maxmark'.$index] = $subjectData['max_mark'];
                    $insertData['obmark'.$index] = $subjectData['obtained_theory'];
                    $insertData['practical'.$index] = $subjectData['obtained_practical'];
                }
            }
        }
    }

    $insertData['subjects_data'] = json_encode($subjects);
    DB::table('app_program_student_marks')->insert($insertData);

    return response()->json(['success' => 'success']);
}

public function edit_marks(Request $request) {
    $updateData = [
        'board_name' => $request->board_name,
        'examination_name' => $request->examination_name,
        'updated_at' => now()
    ];

    if ($request->filled('exam_date')) {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_marks') && !\Illuminate\Support\Facades\Schema::hasColumn('app_program_student_marks', 'exam_date')) {
                \Illuminate\Support\Facades\Schema::table('app_program_student_marks', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->date('exam_date')->nullable();
                });
            }
        } catch (\Exception $e) {}

        try {
            if (\Illuminate\Support\Facades\Schema::hasColumn('app_program_student_marks', 'exam_date')) {
                $updateData['exam_date'] = $request->exam_date;
            }
        } catch (\Exception $e) {}
    }

    // Clear old 6 columns first to prevent ghost data
    for($i=1; $i<=6; $i++) {
        $updateData['subject'.$i] = null;
        $updateData['maxmark'.$i] = null;
        $updateData['obmark'.$i] = null;
        $updateData['practical'.$i] = null;
    }

    $subjects = [];
    if($request->has('subject_name')) {
        foreach($request->subject_name as $key => $sub) {
            if(!empty($sub)) {
                $subjectData = [
                    'subject_name' => $sub,
                    'max_mark' => $request->max_mark[$key] ?? null,
                    'obtained_theory' => $request->obmark[$key] ?? null,
                    'obtained_practical' => $request->practical[$key] ?? null,
                    'exam_date' => $request->exam_date ?? null,
                ];
                $subjects[] = $subjectData;

                // Fallback: Update first 6 in old columns
                $index = $key + 1;
                if ($index <= 6) {
                    $updateData['subject'.$index] = $subjectData['subject_name'];
                    if (isset($subjectData['max_mark'])) $updateData['maxmark'.$index] = $subjectData['max_mark'];
                    $updateData['obmark'.$index] = $subjectData['obtained_theory'];
                    $updateData['practical'.$index] = $subjectData['obtained_practical'];
                }
            }
        }
    }

    $updateData['subjects_data'] = json_encode($subjects);
    DB::table('app_program_student_marks')->where('id', $request->id)->update($updateData);

    return response()->json(['success' => 'success']);
}


public function new_download_marksheet(Request $request){
  

    $marks_id=$request->marks_id;
    $student_id=$request->student_id;
    $affiliate_id=$request->affiliate_id;
    
    $marksheet_formats=DB::table('partner_marksheet_formats')->where('affiliate_id',$affiliate_id)->first();
  
    $marksheet_url = $marksheet_formats->marksheet_format ?? '';
    $mark_detail=DB::table('app_program_new_student_marks')->where('id',$marks_id)->first();
    $subjects=DB::table('marksheet_subject_marks')->where('marksheet_id',$marks_id)->get();
    $student_detail=DB::table('app_program_enquiries')->where('id',$student_id)->first();
    $school_detail=DB::table('app_program_affiliate_account')->where('id',$affiliate_id)->first();
    
    $total_obtained = 0;
foreach($subjects as $subject) {
    $total_obtained += $subject->obtainmark;
}

if($affiliate_id == '2342'){


    return view('Admin.narayan_new_print_marksheet',['total_obtained'=>$total_obtained,'subjects'=>$subjects,'mark_detail'=>$mark_detail,'student_detail'=>$student_detail,'school_detail'=>$school_detail]);
   
}else if($affiliate_id == '2550'){
    
return view('Admin.kaushlya_new_print_marksheet',['total_obtained'=>$total_obtained,'subjects'=>$subjects,'mark_detail'=>$mark_detail,'student_detail'=>$student_detail,'school_detail'=>$school_detail]);
    
    
}
else{
    
    return view('Admin.new_print_marksheet',['marksheet_url'=>$marksheet_url,'total_obtained'=>$total_obtained,'subjects'=>$subjects,'mark_detail'=>$mark_detail,'student_detail'=>$student_detail,'school_detail'=>$school_detail]);

}
    
    
}

public function download_marksheet(Request $request){
    $marks_id = $request->marks_id;
    $student_id = $request->student_id;
    $affiliate_id = $request->affiliate_id;
    
    $mark_detail = DB::table('app_program_student_marks')->where('id', $marks_id)->first();
    $student_detail = DB::table('app_program_enquiries')->where('id', $student_id)->first();
    $school_detail = DB::table('app_program_affiliate_account')->where('id', $affiliate_id)->first();
    
    // Process subjects dynamically
    $subjects = [];
    $total_max = 0;
    $total_obtained = 0;

    if ($mark_detail) {
        // Check if dynamic JSON data exists
        if (!empty($mark_detail->subjects_data)) {
            $subjects = json_decode($mark_detail->subjects_data, true);
        } else {
            // Fallback: Support old records that used subject1 to subject6
            for ($i = 1; $i <= 6; $i++) {
                $subField = 'subject' . $i;
                $maxField = 'maxmark' . $i;
                $obField = 'obmark' . $i; // We are ignoring practical marks as requested

                if (!empty($mark_detail->$subField)) {
                    $subjects[] = [
                        'subject_name' => $mark_detail->$subField,
                        'max_mark' => $mark_detail->$maxField ?? 100, // Default to 100 if null
                        'obtained_theory' => $mark_detail->$obField ?? 0,
                    ];
                }
            }
        }

        // Calculate Totals
        if (is_array($subjects)) {
            foreach ($subjects as $sub) {
                $total_max += (float)($sub['max_mark'] ?? 0);
                $total_obtained += (float)($sub['obtained_theory'] ?? 0);
            }
        }
    }

    // Calculate Percentage & Result Status
    $percentage = $total_max > 0 ? ($total_obtained / $total_max) * 100 : 0;
    $result_status = $percentage >= 33 ? 'PASS' : 'FAIL'; // Adjust passing criteria as needed

    return view('Admin.print_marksheet', compact(
        'mark_detail', 
        'student_detail', 
        'school_detail', 
        'subjects', 
        'total_max', 
        'total_obtained', 
        'percentage', 
        'result_status'
    ));
}

 
  public function delete_marks(Request $request){
    
     $id = $request->deleted_id;

  
   if (!empty($id)) {
     

   $list= DB::table('app_program_student_marks')->where('id',$id)->delete();
  
   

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

public function student_details($id){
    
    $student_detail=DB::table('app_program_enquiries')->where('id',$id)->first();
    
$fee_details=DB::table('app_program_affiliate_fee')
->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_fee.student_id')
->leftjoin('app_program_admin_teacher','app_program_admin_teacher.id','app_program_affiliate_fee.staff_id')
   ->select('app_program_affiliate_fee.*','app_program_enquiries.name','app_program_enquiries.roll_no','app_program_enquiries.admission_no','app_program_admin_teacher.name as teacher_name')
   
   ->where('app_program_affiliate_fee.student_id',$id)
   ->where('app_program_affiliate_fee.paid_status','=','Paid')
   ->orderBy('app_program_affiliate_fee.id', 'desc')->get();
$attendance = DB::table('app_program_present_student')->where('student_id',$id)->orderBy('id', 'desc')->get();
$certificates=DB::table('app_program_affiliate_student_certificate')
->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_student_certificate.student_id')
   ->select('app_program_affiliate_student_certificate.*','app_program_enquiries.name','app_program_enquiries.section','app_program_enquiries.standard')
   ->where('app_program_affiliate_student_certificate.student_id',$id)->orderBy('id', 'desc')->get();


    return view('Admin.student-detail',compact('student_detail','fee_details','attendance','certificates','id'));
}




public function export_to_excel(Request $request){
     
     
    $affiliate_id = $request->affiliate_id;
    $param1 = $request->data_name;
    $search = $request->input('search');
    $source = $request->input('source');
    $from_date = $request->input('from_date');
    $to_date = $request->input('to_date');
    $standard = $request->input('class_type');
    $session_name = $request->input('session_name');
    $section = $request->input('section');
    
    $transfer_name = $request->transfer_name;
    $status = $request->status;
    $call_type = $request->call_type;
  
    

    
$currentDateTime = \Carbon\Carbon::now();
    
    $data='';
    

    if("student_enquiry" == $param1){

      $query = DB::table('app_program_enquiries')
            ->select('name as Name','source as Source','phone as Phone','email as Email','enquiry_date as Enquiry Date','follow_date as FollowUp Date','subject as Enquiry For','message as Remark')
         ->where('delete_status','=', '0')
        ->where('direct_admission','=', '0')
        ->where('affiliate_id', $affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
              ->orWhere('phone', 'like', '%' . $search . '%')
              ->orWhere('subject', 'like', '%' . $search . '%');
        });
    }

    if ($source) {
        $query->where('source', $source);
    }

    if ($from_date && $to_date) {
        $query->whereBetween('enquiry_date', [$from_date, $to_date]);
    } elseif ($from_date) {
        $query->where('enquiry_date', '=', $from_date);
    } elseif ($to_date) {
        $query->where('enquiry_date', '=', $to_date);
    }

    if ($status != 'null' && $status != null) {
        $query->where('status', $status);
    }



    $data = $query->orderBy('id', 'desc')->get();
    
    }
    
    else if("visitor_book" == $param1){
        
    $query = DB::table('app_program_affiliate_visitors')
          ->select('visitor_name as Visitor Name','phone as Phone','meeting_with as Metting With','total_person as Total Person', 'date as Date','in_time as In Time','out_time as Out Time')
          ->where('affiliate_id', $affiliate_id);
   
     if ($from_date && $to_date) {
        $query->whereBetween('date', [$from_date, $to_date]);
    } elseif ($from_date) {
        $query->where('date', '=', $from_date);
    } elseif ($to_date) {
        $query->where('date', '=', $to_date);
    }
        
        $data = $query->orderBy('id', 'desc')->get();
    
    }
    
    else if("pdf_list" == $param1){
        
    $query = DB::table('app_program_pdf_doc')
          ->where('affiliate_id', $affiliate_id);
   
     if ($standard) {
        $query->where('standard', $standard);
    }
    
     if ($section) {
        $query->where('section', $section);
    }
  
        
        $data = $query->orderBy('id', 'desc')->get();
    
    }
      else if("student_work_status" == $param1){
        
     
        $homework_status = $request->attendance_value;
        $homework_date = $request->attendance_date;
      
    $query = DB::table('app_program_enquiries')
    ->join('app_program_student_homework', 'app_program_student_homework.student_id', '=', 'app_program_enquiries.id')
    ->select('app_program_enquiries.name','app_program_enquiries.email','app_program_enquiries.phone','app_program_enquiries.roll_no','app_program_enquiries.standard','app_program_enquiries.section' ,'app_program_student_homework.homework_status','app_program_student_homework.homework_date')
    
    ->where('app_program_enquiries.affiliate_id', '=', $affiliate_id);
    
    
       
   
        if (!empty($homework_status)) {
        $query->where('app_program_student_homework.homework_status', '=', $homework_status);
    }

    if (!empty($attendance_date)) {
        $query->where('app_program_student_homework.homework_date', '=', $homework_date);
    }
   
      
        $data =  $query->orderBy('app_program_student_homework.id', 'DESC')->get();
        

        
        
    }
        else if("emp_attendance" == $param1){
        
        $branch_id = $request->branch_id;
        

        
   $query = DB::table('app_program_affiliate_employee')
    ->leftJoin('app_program_present_employee', function($join) use ($currentDateTime) {
        $join->on('app_program_present_employee.employee_id', '=', 'app_program_affiliate_employee.id')
             ->whereDate('app_program_present_employee.attendance_date', '=', $currentDateTime);
    })
    ->select(
        'app_program_affiliate_employee.first_name',
        'app_program_affiliate_employee.last_name',
        'app_program_affiliate_employee.phone',
        'app_program_affiliate_employee.department',
        'app_program_affiliate_employee.designation',
        'app_program_present_employee.attendance_value',
        'app_program_present_employee.attendance_date'
    )
    ->where('app_program_affiliate_employee.delete_status', '=', '0')
    ->where('app_program_affiliate_employee.affiliate_id', '=', $affiliate_id);
    
        
        if (!empty($standard)) {
        $query->where('app_program_affiliate_employee.department', '=', $standard);
    }

    if (!empty($section)) {
        $query->where('app_program_affiliate_employee.designation', '=', $section);
    }
      
        $data =  $query->orderBy('app_program_affiliate_employee.id', 'DESC')->get();
        
        
    }
    else if("stock_book_list" == $param1){
        
    $data =  DB::table('app_program_books_stock')
           ->select('app_program_books_stock.book_name','app_program_books_stock.price','app_program_books_stock.total_stock','app_program_books_stock.stock_left')
        ->where('affiliate_id', $affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("general_calls" == $param1){
        
    $query = DB::table('app_program_affiliate_calls')
    ->select(
        'date as Date',
        DB::raw("COALESCE(standard, '') as Standard"),
        DB::raw("COALESCE(section, '') as Section"),
        DB::raw("COALESCE(student_name, name) as `Student Name`"),
        'phone as `Phone Number`',
        DB::raw("COALESCE(call_from, '') as `Call From`"),
        DB::raw("COALESCE(talk_with, '') as `Talk With`"),
        DB::raw("COALESCE(duration, '') as Duration"),
        DB::raw("COALESCE(remarks, description, note, '') as Remarks")
    )
    ->where('affiliate_id', $affiliate_id);
    
      if ($from_date && $to_date) {
        $query->whereBetween('date', [$from_date, $to_date]);
    } elseif ($from_date) {
        $query->where('date', '=', $from_date);
    } elseif ($to_date) {
        $query->where('date', '=', $to_date);
    }
    
     if ($call_type != 'null' && $call_type != null) {
        $query->where('call_type', $call_type);
    }
    
    $data = $query->orderBy('id', 'desc')->get();
        
    }
    else if("complains" == $param1){
        
    $query = DB::table('app_program_affiliate_complain')
    ->select('complain_by as Complain By','complain_type as Complain Type','phone as Phone','date as Date','description as Description','action_taken as Action Taken','assigned as Assigned To','status as Status')
    ->where('affiliate_id', $affiliate_id);
   
           if ($from_date && $to_date) {
        $query->whereBetween('date', [$from_date, $to_date]);
    } elseif ($from_date) {
        $query->where('date', '=', $from_date);
    } elseif ($to_date) {
        $query->where('date', '=', $to_date);
    }
    
     if ($call_type != 'null' && $call_type != null) {
        $query->where('call_type', $call_type);
    }
    
      if ($status != 'null' && $status != null) {
        $query->where('status', $status);
    }

    $data = $query->orderBy('id', 'desc')->get();
     
    }
    else if("postals" == $param1){
        
    $query = DB::table('app_program_affiliate_postal')
          ->select('name as Name','parcel_type as Parcel Type','reference_no as Reference No','address as Address','date as Date','note as Notes')
          ->where('affiliate_id', $affiliate_id);
          
                    if ($from_date && $to_date) {
        $query->whereBetween('date', [$from_date, $to_date]);
    } elseif ($from_date) {
        $query->where('date', '=', $from_date);
    } elseif ($to_date) {
        $query->where('date', '=', $to_date);
    }
    
     if ($call_type != 'null' && $call_type != null) {
        $query->where('parcel_type', $call_type);
    }
    
   

    $data = $query->orderBy('id', 'desc')->get();
        
    }
    else if("source" == $param1){
        
    $data = DB::table('app_program_enquiry_source')->where('affiliate_id', $affiliate_id)->orderBy('id', 'desc')->get();
   
        
    }
    else if("online_exams" == $param1){
        
    $data = DB::table('app_program_online_exam')->where('affiliate_id', $affiliate_id)->orderBy('id', 'desc')->get();
   
        
    }
      else if("transfer_to" == $param1){
        
    $data = DB::table('app_program_enquiry_transfer')->where('affiliate_id', $affiliate_id)->orderBy('id', 'desc')->get();
   
        
    }
   else if("student_fee_data_individual" == $param1){
       
   
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $location = $request->locationsearch;
    $to_date = $request->to_date;
    $status = $request->class_type;

    $standard = $request->standard !== 'null' ? $request->standard : null;
    $source = $request->source !== 'null' ? $request->source : null;
    $session_name = $request->session_name !== 'null' ? $request->session_name : null;
    $transfer_name = $request->transfer_name !== 'null' ? $request->transfer_name : null;
    $section = $request->section !== 'null' ? $request->section : null;
    $category = $request->category !== 'null' ? $request->category : null;

    /*
    ===============================
    PRE-AGGREGATE FEE TABLE
    ===============================
    */

    $feeQuery = DB::table('app_program_affiliate_fee')
        ->select(
            'student_id',
            DB::raw('MAX(date) as payment_date'),
            DB::raw("SUM(CASE WHEN paid_status='Paid' THEN submited_fee ELSE 0 END) as CollectedFee"),
            DB::raw("SUM(CASE WHEN paid_status='Paid' THEN other_amount ELSE 0 END) as OtherAmount"),
            DB::raw("SUM(CASE WHEN paid_status='Paid' THEN fines ELSE 0 END) as fine"),
            DB::raw("SUM(transport_amount) as transport_paid")
        )
        ->groupBy('student_id');

    if ($from_date && $to_date) {
        $feeQuery->whereBetween('date', [$from_date, $to_date]);
    } elseif ($from_date) {
        $feeQuery->whereDate('date', '>=', $from_date);
    } elseif ($to_date) {
        $feeQuery->whereDate('date', '<=', $to_date);
    }

    /*
    ===============================
    MAIN QUERY
    ===============================
    */

    $query = DB::table('app_program_enquiries as e')
        ->leftJoinSub($feeQuery, 'f', function ($join) {
            $join->on('e.id', '=', 'f.student_id');
        })

        ->select(
            'e.id','e.name','e.l_name','e.email','e.phone',
            'e.standard','e.total_fee','e.transport_fee','e.section',
            'e.session_name','e.transfer_name','e.location',
            'e.category','e.roll_no','e.source',
            'e.next_due_date','e.emi_status',

            DB::raw('IFNULL(f.payment_date,NULL) as payment_date'),
            DB::raw('IFNULL(f.CollectedFee,0) as CollectedFee'),
            DB::raw('IFNULL(f.OtherAmount,0) as OtherAmount'),
            DB::raw('IFNULL(f.fine,0) as fine'),
            DB::raw('(COALESCE(e.total_fee,0)-COALESCE(f.CollectedFee,0)) as dueFee'),
            DB::raw('(COALESCE(e.transport_fee,0)-COALESCE(f.transport_paid,0)) as duetransportfee')
        )

        ->where(function ($q) {
            $q->where('e.is_admission', 1)
              ->orWhere('e.direct_admission', 1)
              ->orWhere('e.admission_status', 1)
              ->orWhereIn(DB::raw('UPPER(COALESCE(e.status, "DONE"))'), ['DONE', 'DONE ', 'ACTIVE', 'COMPLETED']);
        })
        ->where(function ($q) {
            $q->where('e.delete_status', 0)->orWhereNull('e.delete_status');
        })
        ->where(function ($q) {
            $q->where('e.upgrade_status', 0)->orWhereNull('e.upgrade_status');
        })
        ->where(function ($q) {
            $q->where('e.course_status', 0)->orWhereNull('e.course_status');
        })
        ->where(function ($q) use ($affiliate_id) {
            if ($affiliate_id) {
                $q->where('e.affiliate_id', $affiliate_id)
                  ->orWhereNull('e.affiliate_id')
                  ->orWhere('e.affiliate_id', 0)
                  ->orWhere('e.affiliate_id', 1487);
            }
        });

    /*
    ===============================
    SEARCH
    ===============================
    */

    if ($search) {
        $query->where(function($q) use ($search){
            $q->where('e.name','like',"%$search%")
              ->orWhere('e.phone',$search);
        });
    }

    /*
    ===============================
    FILTERS
    ===============================
    */

    if ($standard) $query->where('e.standard',$standard);
    if ($location) $query->where('e.location',$location);
    if ($source) $query->where('e.source',$source);
    if ($section) $query->where('e.section',$section);
    if ($category) $query->where('e.category',$category);
    if ($session_name) $query->where('e.session_name',$session_name);
    if ($transfer_name) $query->where('e.transfer_name',$transfer_name);

    /*
    ===============================
    FEE STATUS
    ===============================
    */

    if ($status === '0') {
        $query->whereRaw('COALESCE(f.CollectedFee,0) >= COALESCE(e.total_fee,0)');
    } elseif ($status === '1') {
        $query->whereRaw('COALESCE(f.CollectedFee,0) < COALESCE(e.total_fee,0)');
    }

  
    $data = $query->orderBy('e.id', 'DESC')->get();
}
else if('trash_student' == $param1){
        
          $query = DB::table('app_program_enquiries')
                      ->select('name as Name','email as Email','phone as Phone','roll_no as Roll No.','standard as Class','section as Section','admission_date as Admission Date')

        ->where('is_admission','=','1')
        ->where('status','=','DONE')
        ->where('delete_status','=','1')
        ->where('affiliate_id',$affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
              ->orWhere('phone', 'like', '%' . $search . '%')
              ->orWhere('subject', 'like', '%' . $search . '%');
        });
    }

    if ($standard) {
        $query->where('standard', $standard);
    }
    if ($section) {
        $query->where('section', $section);
    }
    if ($source) {
        $query->where('source', $source);
    } 

    if ($from_date && $to_date) {
        $query->whereBetween('admission_date', [$from_date, $to_date]);
    } elseif ($from_date) {
        $query->whereDate('admission_date', '>=', $from_date);
    } elseif ($to_date) {
        $query->whereDate('admission_date', '<=', $to_date);
    }
    
     $data = $query ->get();

    }
    else if("enquiry_reason" == $param1){
        
    $data = DB::table('app_program_enquiry_reason')->where('affiliate_id', $affiliate_id)->orderBy('id', 'desc')->get();
   
        
    }
    else if("admission_list" == $param1){
        
        
       
        
    $totalq = DB::table('app_program_enquiries')
            ->select('name as Name','email as Email','phone as Phone','dob as DOB','source as Admission Source','roll_no as Roll No.','standard as Class','category as Category','section as Section','admission_date as Admission Date','total_fee','transport_fee','father_name','mother_name','address as Address')
           ->where('app_program_enquiries.is_admission', '=', '1')
    ->where('app_program_enquiries.upgrade_status', '=', '0')
    ->where('app_program_enquiries.status', '=', 'DONE')
    ->where('app_program_enquiries.delete_status', '=', '0')
    ->where('app_program_enquiries.course_status', '=', '0')

          ->where('affiliate_id',$affiliate_id)
          ->orderBy('id', 'desc');
          
          
                if (!empty($from_date) && !empty($to_date)) {
                    
        $totalq->whereBetween('app_program_enquiries.admission_date', [$from_date, $to_date]);
    } elseif (!empty($from_date)) {
        $totalq->where('app_program_enquiries.admission_date', '>=', $from_date);
    } elseif (!empty($to_date)) {
        $totalq->where('app_program_enquiries.admission_date', '<=', $to_date);
    }
    
       if (!empty($standard)) {
        $totalq->where('app_program_enquiries.standard', '=', $standard);
    }

    if (!empty($section)) {
        $totalq->where('app_program_enquiries.section', '=', $section);
    }

    if (!empty($source)) {
        
        $totalq->where('app_program_enquiries.source', '=', $source);
    }
    if (!empty($session_name)) {
        $totalq->where('app_program_enquiries.session_name', '=', $session_name);
    }
    
          
         $data =  $totalq->get();
         


        
    }
    
    else if("course_completed_list" == $param1){
        
        
       
        
    $totalq = DB::table('app_program_enquiries')
            ->select('name as Name','email as Email','phone as Phone','dob as DOB','source as Admission Source','roll_no as Roll No.','standard as Class','category as Category','section as Section','admission_date as Admission Date','total_fee','transport_fee','father_name','mother_name','address as Address')
           ->where('app_program_enquiries.is_admission', '=', '1')
    ->where('app_program_enquiries.upgrade_status', '=', '0')
    ->where('app_program_enquiries.status', '=', 'DONE')
    ->where('app_program_enquiries.delete_status', '=', '0')
    ->where('app_program_enquiries.course_status', '=', '1')

          ->where('affiliate_id',$affiliate_id)
          ->orderBy('id', 'desc');
          
          
                if (!empty($from_date) && !empty($to_date)) {
                    
        $totalq->whereBetween('app_program_enquiries.admission_date', [$from_date, $to_date]);
    } elseif (!empty($from_date)) {
        $totalq->where('app_program_enquiries.admission_date', '>=', $from_date);
    } elseif (!empty($to_date)) {
        $totalq->where('app_program_enquiries.admission_date', '<=', $to_date);
    }
    
       if (!empty($standard)) {
        $totalq->where('app_program_enquiries.standard', '=', $standard);
    }

    if (!empty($section)) {
        $totalq->where('app_program_enquiries.section', '=', $section);
    }

    if (!empty($source)) {
        
        $totalq->where('app_program_enquiries.source', '=', $source);
    }
    if (!empty($session_name)) {
        $totalq->where('app_program_enquiries.session_name', '=', $session_name);
    }
    
          
         $data =  $totalq->get();


        
    }
    
    else if("upgraded_list" == $param1){
        
        
       
        
    $totalq = DB::table('app_program_enquiries')
            ->select('name as Name','email as Email','phone as Phone','roll_no as Roll No.','standard as Class','section as Section','admission_date as Admission Date')
           ->where('app_program_enquiries.is_admission', '=', '1')
    ->where('app_program_enquiries.upgrade_status', '=', '1')
    ->where('app_program_enquiries.status', '=', 'DONE')
    ->where('app_program_enquiries.delete_status', '=', '0')

          ->where('affiliate_id',$affiliate_id)
          ->orderBy('id', 'desc');
          
          
                if (!empty($from_date) && !empty($to_date)) {
                    
        $totalq->whereBetween('app_program_enquiries.admission_date', [$from_date, $to_date]);
    } elseif (!empty($from_date)) {
        $totalq->where('app_program_enquiries.admission_date', '>=', $from_date);
    } elseif (!empty($to_date)) {
        $totalq->where('app_program_enquiries.admission_date', '<=', $to_date);
    }
    
       if (!empty($standard)) {
        $totalq->where('app_program_enquiries.standard', '=', $standard);
    }

    if (!empty($section)) {
        $totalq->where('app_program_enquiries.section', '=', $section);
    }

    if (!empty($source)) {
        
        $totalq->where('app_program_enquiries.source', '=', $source);
    }
    if (!empty($session_name)) {
        $totalq->where('app_program_enquiries.session_name', '=', $session_name);
    }
    
          
         $data =  $totalq->get();


        
    }
    else if("attendance" == $param1){
        
        
        
    $query = DB::table('app_program_enquiries')
    ->leftJoin('app_program_present_student', function($join) use ($currentDateTime) {
        $join->on('app_program_present_student.student_id', '=', 'app_program_enquiries.id')
             ->whereDate('app_program_present_student.attendance_date', '=', $currentDateTime);
    })
    ->select('app_program_enquiries.name','app_program_enquiries.email','app_program_enquiries.phone','app_program_enquiries.roll_no', 'app_program_present_student.attendance_value')
    ->where('app_program_enquiries.is_admission', '=', '1')
    ->where('app_program_enquiries.delete_status', '=', '0')
    ->where('app_program_enquiries.upgrade_status', '=', '0')
    ->where('app_program_enquiries.status', '=', 'DONE')
    ->where('app_program_enquiries.affiliate_id', '=', $affiliate_id);
   
        if (!empty($standard)) {
        $query->where('app_program_enquiries.standard', '=', $standard);
    }

    if (!empty($section)) {
        $query->where('app_program_enquiries.section', '=', $section);
    }
      
        $data =  $query->orderBy('app_program_enquiries.id', 'DESC')->get();
        
        
    }
    else if("student_category" == $param1){
        
    $data = DB::table('app_program_affiliate_student_category')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();
   
        
    }
    else if("student_class" == $param1){
        
    $data = DB::table('app_program_student_class')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();
   
        
    }
    else if("student_session" == $param1){
        
    $data = DB::table('app_program_student_session')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();
   
        
    }
    else if("student_location" == $param1){
        
    $data = DB::table('app_program_student_location')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();
   
        
    }
    else if("student_section" == $param1){
        
    $data = DB::table('app_program_student_section')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();
   
        
    }
    else if("fee_list" == $param1){
        
    $data = DB::table('app_program_affiliate_fee')
->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_fee.student_id')
   ->select('app_program_affiliate_fee.*','app_program_enquiries.name','app_program_enquiries.roll_no','app_program_enquiries.admission_no')
   ->where('app_program_enquiries.upgrade_status', '=', '0')
   ->where('app_program_affiliate_fee.affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();
   
        
    }
    else if("offline_fee" == $param1){
        
    $data = DB::table('app_program_affiliate_fee')
->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_fee.student_id')
   ->select('app_program_affiliate_fee.*','app_program_enquiries.name','app_program_enquiries.roll_no','app_program_enquiries.admission_no')
   ->where('app_program_affiliate_fee.payment_mode','=','Offline')
   ->where('app_program_affiliate_fee.affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();
   
        
    }
    else if("online_fee" == $param1){
        
    $data = DB::table('app_program_affiliate_fee')
->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_fee.student_id')
   ->select('app_program_affiliate_fee.*','app_program_enquiries.name','app_program_enquiries.roll_no','app_program_enquiries.admission_no')
   ->where('app_program_affiliate_fee.payment_mode','=','Online')
   ->where('app_program_affiliate_fee.affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();
   
        
    }
    else if("fee_master" == $param1){
        
    $data = DB::table('app_program_fee_master')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();
   
        
    }
    else if("fee_group" == $param1){
        
    $data = DB::table('app_program_fee_group')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();
   
        
    }
    else if("fee_type" == $param1){
        
    $data = DB::table('app_program_fee_type')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();
   
        
    }
    else if("fee_discount" == $param1){
        
    $data = DB::table('app_program_fee_discount')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();
   
        
    }
    else if("exam_group" == $param1){
        
    $data = DB::table('app_program_exam_group')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();
   
        
    }
    else if("exam_schedule" == $param1){
        
    $data = DB::table('app_program_exam_schedule')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();
   
        
    }
    else if("generate_admit_list" == $param1){
        
    $data = DB::table('app_program_enquiries')->where('is_admission','=','1')->where('admission_status','=','1')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

   
        
    }
    else if("add_marks" == $param1){
        
    $data = DB::table('app_program_student_marks')
->join('app_program_enquiries','app_program_enquiries.id','app_program_student_marks.student_id')
   ->select('app_program_student_marks.*','app_program_enquiries.name','app_program_enquiries.roll_no','app_program_enquiries.admission_no','app_program_enquiries.section','app_program_enquiries.standard')
   ->where('app_program_student_marks.affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

   
        
    }
    else if("staff_idcard_list" == $param1){
        
    $data = DB::table('app_program_staff_idcard')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("leave_lists" == $param1){
        
    $data = DB::table('app_program_leave_request')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("leave_type" == $param1){
        
    $data = DB::table('app_program_leave_type')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("department_list" == $param1){
        
    $data = DB::table('app_program_department')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("designation_list" == $param1){
        
    $data = DB::table('app_program_designation')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("staff_list" == $param1){
        
    $data = DB::table('app_program_staff_idcard')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    
    else if("format_for_marks_upload" == $param1){
        
    $data = DB::table('app_program_enquiries')->where('affiliate_id',$affiliate_id)
           ->select('id as student_id','name as student_name','standard')
            ->where('is_admission', 1)
    ->where('upgrade_status', 0)
    ->where('status', 'DONE')   
    ->where('delete_status', 0)
    ->where('course_status', 0)
        ->orderBy('id', 'desc')->get();
        
            
        $data = $data->map(function ($item) {
    return [
        'student_id' => $item->student_id,
        'student_name' => $item->student_name,
        'standard' => $item->standard,
        'subject' => '', // another custom column
        'date_of_exam' => '', // another one, just example
        'maximum_marks' => '', // another one, just example
        'obtained_marks' => '', // another one, just example
    ];
});

    }
    else if("payslip_list" == $param1){
        
    $data = DB::table('app_program_payslip')
                 ->join('app_program_staff_idcard','app_program_staff_idcard.staff_id','app_program_payslip.staff_id')
                ->select('app_program_payslip.*','app_program_staff_idcard.staff_name','app_program_staff_idcard.designation','app_program_staff_idcard.department')
                ->where('app_program_payslip.affiliate_id',$affiliate_id)->orderBy('app_program_payslip.id', 'desc')->get();

    }
    else if("certificate_list" == $param1){
        
    $data = DB::table('app_program_affiliate_student_certificate')
->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_student_certificate.student_id')
   ->select('app_program_affiliate_student_certificate.*','app_program_enquiries.name','app_program_enquiries.section','app_program_enquiries.standard')
   ->where('app_program_affiliate_student_certificate.affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("present_students" == $param1){
        
    $data = DB::table('app_program_present_student')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("income_list" == $param1){
        
    $data = DB::table('app_program_incomes')
           ->select('name as Name','income_head as IncomeHead','invoice_no as InvoiceNo','date as Date','amount as Amount','description as Description')
           ->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("income_head" == $param1){
        
    $data = DB::table('app_program_income_head')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("expense_list" == $param1){
        
    $data = DB::table('app_program_expenses')
                 ->select('name as Name','expense_head as ExpenseHead','invoice_no as InvoiceNo','date as Date','amount as Amount')

    ->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("offline_marks_list" == $param1){
        
        $affiliate_id = $request->affiliate_id;
        $search = $request->search;
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $standard = $request->standard ?? $request->class;
        $section = $request->section;
        $board_name = $request->board_name;
        $examination_name = $request->examination_name;
        $date_of_exam = $request->date_of_exam ?? $request->exam_date;
        $subject = $request->subject;

        $hasSection = \Illuminate\Support\Facades\Schema::hasColumn('affiliate_offline_student_marks', 'section');
        $hasBoard = \Illuminate\Support\Facades\Schema::hasColumn('affiliate_offline_student_marks', 'board_name');
        $hasExam = \Illuminate\Support\Facades\Schema::hasColumn('affiliate_offline_student_marks', 'examination_name');

        $query = DB::table('affiliate_offline_student_marks')
                    ->join('app_program_enquiries','app_program_enquiries.id','affiliate_offline_student_marks.student_id')
                    ->select(
                        'app_program_enquiries.name as Student Name',
                        'app_program_enquiries.roll_no as Roll No',
                        DB::raw("COALESCE(affiliate_offline_student_marks.standard, app_program_enquiries.standard) as Class"),
                        DB::raw($hasSection ? "COALESCE(affiliate_offline_student_marks.section, app_program_enquiries.section) as Section" : "app_program_enquiries.section as Section"),
                        DB::raw($hasBoard ? "affiliate_offline_student_marks.board_name as `Board or School Name`" : "'' as `Board or School Name`"),
                        DB::raw($hasExam ? "affiliate_offline_student_marks.examination_name as `Exam Name`" : "'' as `Exam Name`"),
                        'affiliate_offline_student_marks.date_of_exam as `Exam Date`',
                        'affiliate_offline_student_marks.subject as Subject',
                        'affiliate_offline_student_marks.maximum_marks as `Maximum Marks`',
                        'affiliate_offline_student_marks.obtained_marks as `Obtained Marks`'
                    )
            ->where('affiliate_offline_student_marks.affiliate_id', $affiliate_id);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('app_program_enquiries.name', 'like', '%' . $search . '%')
                ->orWhere('app_program_enquiries.roll_no', 'like', '%' . $search . '%')
                ->orWhere('affiliate_offline_student_marks.standard', 'like', '%' . $search . '%')
                ->orWhere('affiliate_offline_student_marks.subject', 'like', '%' . $search . '%');
            });
        }

        if (!empty($standard)) {
            $query->where(function($q) use ($standard) {
                $q->where('affiliate_offline_student_marks.standard', $standard)
                  ->orWhere('app_program_enquiries.standard', $standard);
            });
        }

        if (!empty($section)) {
            $query->where(function($q) use ($section, $hasSection) {
                $q->where('app_program_enquiries.section', $section);
                if ($hasSection) {
                    $q->orWhere('affiliate_offline_student_marks.section', $section);
                }
            });
        }

        if (!empty($board_name) && $hasBoard) {
            $query->where('affiliate_offline_student_marks.board_name', $board_name);
        }

        if (!empty($examination_name) && $hasExam) {
            $query->where('affiliate_offline_student_marks.examination_name', $examination_name);
        }

        if (!empty($date_of_exam)) {
            $query->whereDate('affiliate_offline_student_marks.date_of_exam', $date_of_exam);
        }

        if (!empty($subject)) {
            $query->where('affiliate_offline_student_marks.subject', $subject);
        }

        if ($from_date && $to_date) {
            $query->whereBetween('affiliate_offline_student_marks.date_of_exam', [$from_date, $to_date]);
        } elseif (!empty($from_date)) {
            $query->whereDate('affiliate_offline_student_marks.date_of_exam', '>=', $from_date);
        } elseif (!empty($to_date)) {
            $query->whereDate('affiliate_offline_student_marks.date_of_exam', '<=', $to_date);
        }

        $data = $query->orderBy('affiliate_offline_student_marks.id', 'desc')->get();
    }
    else if("expense_head" == $param1){
        
    $data = DB::table('app_program_expense_head')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("notice_board" == $param1){
        
    $data = DB::table('app_program_noticeboard')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("sms_template" == $param1){
        
    $data = DB::table('app_program_sms_template')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("email_template" == $param1){
        
    $data = DB::table('app_program_email_template')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("content_type" == $param1){
        
    $data = DB::table('app_program_content_type')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("content_data" == $param1){
        
    $data = DB::table('app_program_content_data')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("video_tutorials" == $param1){
        
    $data = DB::table('app_program_video_tutorial')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("courses_list" == $param1){
        
    $data = DB::table('app_program_affliliate_course_listing')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("teacher_list" == $param1){
        
    $data = DB::table('app_program_affiliate_teacher')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("faq_list" == $param1){
        
    $data = DB::table('app_program_affiliate_faq')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
    else if("blog_list" == $param1){
        
    $data = DB::table('app_program_affiliate_blogs')->where('affiliate_id',$affiliate_id)->orderBy('id', 'desc')->get();

    }
   
else if("employee_attendance_all_list" == $param1){
        
      
        $currentDateTime = \Carbon\Carbon::now();
    $affiliate_id = $request->affiliate_id;
    $student_id = $request->student_id;
    $section = $request->section;
    $standard = $request->standard;
    $attendance_date = $request->attendance_date;
    $attendance_todate = $request->attendance_todate;
    $attendance_value = $request->attendance_value;
    $searchkeyword = $request->searchkeyword;
    $page = $request->page;
    $size = $request->size;
    $skip = ($page - 1) * $size;
    
  

    $query = DB::table('app_program_present_employee')
           ->join('app_program_affiliate_employee','app_program_affiliate_employee.id','app_program_present_employee.employee_id')
           ->select('app_program_present_employee.*','app_program_affiliate_employee.*')
        ->where('app_program_present_employee.affiliate_id', $affiliate_id)
        ->orderBy('app_program_present_employee.attendance_date', 'DESC');
       

    if (!empty($searchkeyword)) {
        $query->where(function ($query) use ($searchkeyword) {
            $query->where('app_program_affiliate_employee.name', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_affiliate_employee.phone', 'LIKE', '%' . $searchkeyword . '%')
                ->orWhere('app_program_affiliate_employee.email', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_affiliate_employee.department', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_affiliate_employee.designation', 'LIKE', $searchkeyword . '%');
        });
    }



    if (!empty($section) && $section != 'null') {
        
        $query->where('app_program_affiliate_employee.designation', $section);
    }

    if (!empty($standard) && $standard != 'null') {
        $query->where('app_program_affiliate_employee.department', $standard);
    }
   
    
    if (!empty($attendance_value) && $attendance_value != 'null') {
        $query->where('app_program_present_employee.attendance_value', $attendance_value);
    }
   
   
    if ($attendance_date && $attendance_todate) {
        $query->whereBetween('app_program_present_employee.attendance_date', [$attendance_date, $attendance_todate]);
    } elseif ($attendance_date) {
        $query->where('app_program_present_employee.attendance_date', '=', $attendance_date);
    } elseif ($attendance_todate) {
        $query->where('app_program_present_employee.attendance_date', '=', $attendance_todate);
    }
    
     $data = $query->orderBy('app_program_present_employee.id', 'desc')->get();
    }
    else{
        
        
    }
    
 return response()->json([
    'data' => $data
]);
 
}



public function view_story(Request $request) {
    $url_slug = "";

    if (Session::has('admin_login')) {
        // Get data from the session
        $adminData = Session::get('admin_login');
        
        foreach ($adminData as $data) {
            $url_slug = $data->url_slug; 
        }
    } else {
        // Handle the case when there is no admin login data
    }

    // Check if $url_slug is not empty before redirecting
    if (!empty($url_slug)) {
        // Redirect to the specified URL with the dynamic $url_slug
        return redirect("/$url_slug");
    } else {
 
    }
}



public function fee_schedule(Request $request){
    
   
     $student_id=$request->student_id;
     $affiliate_id=$request->affiliate_id;
     $transaction_amount=$request->transaction_amount;
     $transaction_date=$request->transaction_date;
     
    foreach ($transaction_amount as $index => $transaction_amount_value) {
    // Check if a similar record already exists
    $existingRecord = DB::table('app_program_affiliate_fee')
        ->where('student_id', $student_id)
        ->where('affiliate_id', $affiliate_id)
        ->where('submited_fee', $transaction_amount_value)
        ->where('date', $transaction_date[$index])
        ->first();

    // If no existing record found, insert the data
    if (!$existingRecord) {
        $datarf = [
            'student_id' => $student_id,
            'affiliate_id' => $affiliate_id,
            'fee-scheduled' => "1",
            'submited_fee' => $transaction_amount_value,
            'date' => $transaction_date[$index]
        ];
        
        $insertrf = DB::table('app_program_affiliate_fee')->insert($datarf);
    }
}

$set_update=DB::table('app_program_enquiries')->where('id', $student_id)->update(['fee_set' => "1"]);

  return response()->json([
              'data' => "1",
              'success' => '1'
            ]);

}

public function schedulefee_collect(Request $request){
    
    
    
    $affiliate_id=$request->affiliate_id;
    $staff_id=$request->staff_id;
    $student_copy=$request->student_copy;
    $partner_details=DB::table('app_program_affiliate_account')->where('id',$affiliate_id)->first();
    $student_details=DB::table('app_program_enquiries')->where('id',$request->student_id)->first();
    $student_standard = $student_details->standard;
    $student_name = $student_details->name;
    $student_phone = $student_details->phone;
    $partner_contact = $partner_details->contact;
    
    $auto_receipet = $partner_details->auto_receipet;
    
   if ($auto_receipet == '1') {
    $series_data = DB::table('app_program_affiliate_fee')
    ->whereNotNull('manual_receipet')
    ->where('affiliate_id',$affiliate_id)
    ->orderBy('id', 'desc')
    ->first();

    
    if ($series_data && isset($series_data->manual_receipet)) {
        
        $current_serial = intval($series_data->manual_receipet) + 1;
        
    }else{
      
      $current_serial =1;  
    }
    
    
    
   $series_no = $partner_details->series_no;
     // Check if $series_no is not numeric
    if (!is_numeric($series_no)) {
        $final_series = $series_no . $current_serial; // Concatenate if not numeric
    } else {
        $final_series = $current_serial; // Use only the current_serial
    }
      

}else{
    
    
}

    
   

    $student_id=$request->student_id;
    $submited_fee=$request->submited_fee;
    $transaction_id=$request->transaction_id;
    $next_due_date=$request->next_due_date;
    $fines=$request->fines;
    $other_amount=$request->other_amount;

    $data=array();
    $data['transport_amount']=$request->transport_amount;
    $data['submited_fee']=$request->submited_fee;
    $data['receipet_no']=$request->receipet_no ?? '00000';
    $data['student_id']=$student_id;
    $data['payment_mode']=$request->payment_mode;
    $data['online_offline_payment_option']=$request->online_offline_payment_option;
    $data['affiliate_id']=$request->affiliate_id;
    $data['remark']=$request->remark;
    $data['date']=$request->date;
    if($staff_id){
      $data['staff_id']=$staff_id;  
    }
    if($fines){
      $data['fines']=$fines;  
    }
    if($auto_receipet == '1'){
      $data['manual_receipet']=$final_series;  
    }
    if($student_copy){
      $data['student_copy']=$student_copy;  
    }
    if($other_amount){
      $data['other_amount']=$other_amount;  
    }
    $data['transaction_id']=$transaction_id ?? '00000';
    $data['cheque_no']=$request->cheque_no;
     $data['paid_status']="Paid";

     if(!empty($data)){
         
         $update_data=DB::table('app_program_affiliate_fee')->insert($data);
         
         $admission_data=DB::table('app_program_enquiries')->where('id',$student_id)->first();
        
         $fee_due=$admission_data->fee_due;
         $current_fine=$admission_data->fines;
         $current_other_amount=$admission_data->other_amount;

                    
                    if($next_due_date){
                      $update_date = DB::table('app_program_enquiries')
                    ->where('id', $student_id)
                    ->update(['next_due_date' => $next_due_date]);
                      
                        
                    }
                    
                    if($fines){
                        
                        $updated_fine_amount = $current_fine + $fines;
                         $update_fine = DB::table('app_program_enquiries')
                    ->where('id', $student_id)
                    ->update(['fines' => $updated_fine_amount]); 
                    }
                    if($other_amount){
                        
                        $updated_other_amount = $current_other_amount + $other_amount;
                         $update_other_amount = DB::table('app_program_enquiries')
                    ->where('id', $student_id)
                    ->update(['other_amount' => $updated_other_amount]); 
                    }
         
         
           $mobile = $partner_contact;
           $var1 = ucwords(strtolower($student_name));
           $var2 = $request->submited_fee;
           $var3 = $student_standard;
           $var4 = $request->date;
           $var5 = $partner_details->business_name;
            $tempId ='684aac45d6fc05198e31ab62';
           if($affiliate_id == '1574'){
               
            //   To Admin 
            $this->universalMessage($tempId,$mobile, $var1, $var2, $var3,$var4,$var5);
            
            
           }else if($affiliate_id == '1819'){
               
               $this->universalMessagetostudent($tempId,$student_phone, $var1, $var2, $var3,$var4,$var5);  
           } else if($affiliate_id == '1470'){
               
               $this->universalMessage($tempId,$mobile, $var1, $var2, $var3,$var4,$var5);
           }
         
               return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
     }
}

public function editfee_collectmain(Request $request){
    
    

    $id=$request->id;
    $fines=$request->fines;
    $other_amount=$request->other_amount;
    
   

    
    $data=array();
    $data['submited_fee']=$request->submited_fee;
    $data['receipet_no']=$request->receipet_no;
    $data['date']=$request->date;
    if($fines){
      $data['fines']=$fines;  
    }
    if($other_amount){
      $data['other_amount']=$other_amount;  
    }
    

     if(!empty($data)){
         
         $update_data=DB::table('app_program_affiliate_fee')->where('id',$id)->update($data);
         

      
                  
          
         

         
               return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
     }
}

public function check_due_student(Request $request){
    
    

    $affiliate_id=$request->affiliate_id;
    $student_id=$request->student_id;
    $total_fee=$request->total_fee ?? 0;
    $total_submited_fee =0;
    
    $fee_data=DB::table('app_program_affiliate_fee')->where('student_id',$student_id)->get();
    
    foreach($fee_data as $data){
    
    $total_submited_fee += is_numeric($data->submited_fee) ? $data->submited_fee : 0;
    }
    
 

$total_due_fee = $total_fee - $total_submited_fee;


               return response()->json([
      'total_due_fee' => $total_due_fee,
      'success' => 'success'
  ]); 
 
 
 
}


public function fine_collect(Request $request){
    
    
    
    $id=$request->student_id;
    $student_details = DB::table('app_program_enquiries')->where('id', $id)->first();
    $current_fine = $student_details->fines;
    
    $fines=$request->fines;
    $updated_fines = $current_fine + $fines;
    
    $fine_update=DB::table('app_program_enquiries')->where('id', $id)->update(['fines' => $updated_fines]);

  return response()->json([
              'data' => "1",
              'success' => '1'
            ]);
}
public function all_schdelue_data(Request $request)
{
    $adminlogin = session('admin_login');
    $sess_affiliate_id = null;
    if (is_iterable($adminlogin)) {
        foreach ($adminlogin as $s) {
            $sess_affiliate_id = $s->id ?? 1487;
            break;
        }
    } elseif (is_object($adminlogin)) {
        $sess_affiliate_id = $adminlogin->id ?? 1487;
    }
    $raw_aff = $request->input('affiliate_id');
    if (empty($raw_aff) || $raw_aff === 'null' || $raw_aff === 'undefined') {
        $affiliate_id = $sess_affiliate_id ?? 1487;
    } else {
        $affiliate_id = $raw_aff;
    }
    $search = $request->search;
    $from_date = $request->from_date;
    $location = $request->locationsearch;
    $to_date = $request->to_date;
    $status = $request->class_type;
    $standard = $request->standard !== 'null' ? $request->standard : null;
    $source = $request->source !== 'null' ? $request->source : null;
    $session_name = $request->session_name !== 'null' ? $request->session_name : null;
    $transfer_name = $request->transfer_name !== 'null' ? $request->transfer_name : null;
    $section = $request->section !== 'null' ? $request->section : null;
    $category = $request->category !== 'null' ? $request->category : null;

    /*
    ==========================================
    🔥 PRE-AGGREGATE FEE TABLE  (MAJOR SPEED FIX)
    ==========================================
    */

    $feeQuery = DB::table('app_program_affiliate_fee')
        ->select(
            'student_id',
            DB::raw('MAX(date) as payment_date'),
            DB::raw("SUM(CASE WHEN paid_status='Paid' THEN submited_fee ELSE 0 END) as CollectedFee"),
            DB::raw("SUM(CASE WHEN paid_status='Paid' THEN other_amount ELSE 0 END) as OtherAmount"),
            DB::raw("SUM(CASE WHEN paid_status='Paid' THEN fines ELSE 0 END) as fine"),
            DB::raw("SUM(transport_amount) as transport_paid")
        )
        ->groupBy('student_id');

    // Date filtering INSIDE fee query (important)
    if ($from_date && $to_date) {
        $feeQuery->whereBetween('date', [$from_date, $to_date]);
    } elseif ($from_date) {
        $feeQuery->whereDate('date', '>=', $from_date);
    } elseif ($to_date) {
        $feeQuery->whereDate('date', '<=', $to_date);
    }

    /*
    ==========================================
    MAIN QUERY
    ==========================================
    */

    $query = DB::table('app_program_enquiries as e')

        ->leftJoinSub($feeQuery, 'f', function ($join) {
            $join->on('e.id', '=', 'f.student_id');
        })

        ->select(
            'e.id','e.name','e.l_name','e.email','e.phone',
            'e.standard','e.total_fee','e.transport_fee','e.section',
            'e.session_name','e.transfer_name','e.location',
            'e.category','e.roll_no','e.source',
            'e.next_due_date','e.emi_status',

            DB::raw('IFNULL(f.payment_date,NULL) as payment_date'),
            DB::raw('IFNULL(f.CollectedFee,0) as CollectedFee'),
            DB::raw('IFNULL(f.OtherAmount,0) as OtherAmount'),
            DB::raw('IFNULL(f.fine,0) as fine'),
            DB::raw('(e.total_fee - IFNULL(f.CollectedFee,0)) as dueFee'),
            DB::raw('(e.transport_fee - IFNULL(f.transport_paid,0)) as duetransportfee')
        )

        ->where(function ($q) {
            $q->where('e.is_admission', 1)
              ->orWhere('e.direct_admission', 1)
              ->orWhere('e.admission_status', 1)
              ->orWhereIn(DB::raw('UPPER(COALESCE(e.status, "DONE"))'), ['DONE', 'DONE ', 'ACTIVE', 'COMPLETED']);
        })
        ->where(function ($q) {
            $q->where('e.delete_status', 0)->orWhereNull('e.delete_status');
        })
        ->where(function ($q) {
            $q->where('e.upgrade_status', 0)->orWhereNull('e.upgrade_status');
        })
        ->where(function ($q) {
            $q->where('e.course_status', 0)->orWhereNull('e.course_status');
        })
        ->where(function ($q) use ($affiliate_id) {
            if ($affiliate_id) {
                $q->where('e.affiliate_id', $affiliate_id)
                  ->orWhereNull('e.affiliate_id')
                  ->orWhere('e.affiliate_id', 0)
                  ->orWhere('e.affiliate_id', 1487);
            }
        });

    /*
    ==========================================
    SEARCH
    ==========================================
    */

    if ($search) {
        $query->where(function($q) use ($search){
            $q->where('e.name','like',"%$search%")
              ->orWhere('e.phone',$search);
        });
    }

    /*
    ==========================================
    FILTERS
    ==========================================
    */

    if ($standard) $query->where('e.standard',$standard);
    if ($location) $query->where('e.location',$location);
    if ($source) $query->where('e.source',$source);
    if ($section) $query->where('e.section',$section);
    if ($category) $query->where('e.category',$category);
    if ($session_name) $query->where('e.session_name',$session_name);
    if ($transfer_name) $query->where('e.transfer_name',$transfer_name);

    /*
    ==========================================
    FEE STATUS
    ==========================================
    */

if ($status === '0') {

    // PAID (including overpaid)
    $query->whereRaw('COALESCE(f.CollectedFee,0) >= COALESCE(e.total_fee,0)');

} elseif ($status === '1') {

    // DUE (including students with NO payment entry)
    $query->whereRaw('COALESCE(f.CollectedFee,0) < COALESCE(e.total_fee,0)');

}
    /*
    ==========================================
    TOTALS  (FAST SQL VERSION)
    ==========================================
    */

    $totals = (clone $query)->selectRaw('
        SUM(e.total_fee) as grand_total,
        SUM(IFNULL(f.CollectedFee,0)) as collected_total,
        SUM(e.total_fee - IFNULL(f.CollectedFee,0)) as due_total,
        SUM(e.transport_fee) as grand_total_transport_fee,
        SUM(e.transport_fee - IFNULL(f.transport_paid,0)) as due_transport_total
    ')->first();

    $grand_total = $totals->grand_total ?? 0;
    $collected_total = $totals->collected_total ?? 0;
    $due_total = $totals->due_total ?? 0;
    $grand_total_transport_fee = $totals->grand_total_transport_fee ?? 0;
    $due_transport_total = $totals->due_transport_total ?? 0;
    $collected_transport_total = $grand_total_transport_fee - $due_transport_total;

    /*
    ==========================================
    SORT
    ==========================================
    */

    if ($affiliate_id == '1540') {
        $query->orderByRaw("CASE WHEN e.roll_no IS NULL OR e.roll_no='' THEN 1 ELSE 0 END")
              ->orderBy('e.roll_no','asc');

    } elseif ($affiliate_id == '1574') {
        $query->orderByRaw("CASE WHEN e.roll_no IS NULL OR e.roll_no='' THEN 1 ELSE 0 END")
              ->orderByRaw("CAST(e.roll_no AS UNSIGNED) DESC");

    } elseif ($affiliate_id == '2690') {

        $query->orderBy('e.name','asc');

    } else {

        $query->orderByDesc('e.id');
    }

    /*
    ==========================================
    PAGINATION
    ==========================================
    */

    $enquiries = $query->paginate(10);

    return response()->json([
        'data'=>$enquiries->items(),
        'current_page'=>$enquiries->currentPage(),
        'last_page'=>$enquiries->lastPage(),
        'per_page'=>$enquiries->perPage(),
        'total'=>$enquiries->total(),
        'grand_total'=>$grand_total,
        'collected_total'=>$collected_total,
        'due_total'=>$due_total,
        'grand_total_transport_fee'=>$grand_total_transport_fee,
        'due_transport_total'=>$due_transport_total,
        'collected_transport_total'=>$collected_transport_total,
        'success'=>'success'
    ]);
}




public function all_schdelue_data_due(Request $request)
{
    $affiliate_id  = $request->affiliate_id;
    $search        = $request->search;
    $from_date     = $request->from_date;
    $to_date       = $request->to_date;
    $standard      = $request->standard;
    $source        = $request->source;
    $session_name  = $request->session_name;
    $transfer_name = $request->transfer_name;
    $section       = $request->section;

    // ✅ SUBQUERY (AGGREGATION FAST)
    $feeSub = DB::table('app_program_affiliate_fee')
        ->select(
            'student_id',
            DB::raw("SUM(CASE WHEN paid_status = 'Paid' THEN submited_fee ELSE 0 END) as CollectedFee"),
            DB::raw("SUM(CASE WHEN paid_status = 'Paid' THEN other_amount ELSE 0 END) as OtherAmount"),
            DB::raw("SUM(CASE WHEN paid_status = 'Paid' THEN fines ELSE 0 END) as fine"),
            DB::raw("SUM(transport_amount) as transport_paid"),
            DB::raw("MAX(date) as payment_date")
        )
        ->groupBy('student_id');

    // ✅ MAIN QUERY
    $query = DB::table('app_program_enquiries as e')
        ->leftJoinSub($feeSub, 'f', function ($join) {
            $join->on('f.student_id', '=', 'e.id');
        })
        ->select(
            'e.id',
            'e.name',
            'e.email',
            'e.phone',
            'e.standard',
            'e.total_fee',
            'e.section',
            'e.session_name',
            'e.transfer_name',
            'e.roll_no',
            'e.source',
            'e.next_due_date',
            'f.payment_date',
            DB::raw('COALESCE(f.CollectedFee,0) as CollectedFee'),
            DB::raw('COALESCE(f.OtherAmount,0) as OtherAmount'),
            DB::raw('COALESCE(f.fine,0) as fine'),
            DB::raw('(e.total_fee - COALESCE(f.CollectedFee,0)) as dueFee'),
            DB::raw('(e.transport_fee - COALESCE(f.transport_paid,0)) as duetransportfee')
        )
        ->where('e.is_admission', 1)
        ->where('e.upgrade_status', 0)
        ->where('e.status', 'DONE')
        ->where('e.course_status', 0)
        ->where('e.delete_status', 0)
        ->where('e.affiliate_id', $affiliate_id);

    // ✅ SEARCH
    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('e.name', 'like', "%$search%")
              ->orWhere('e.phone', 'like', "%$search%");
        });
    }

    // ✅ FILTERS
    if ($standard && $standard != 'null') {
        $query->where('e.standard', $standard);
    }

    if ($source) {
        $query->where('e.source', $source);
    }

    if ($section && $section != 'null') {
        $query->where('e.section', $section);
    }

    if ($session_name) {
        $query->where('e.session_name', $session_name);
    }

    if ($transfer_name) {
        $query->where('e.transfer_name', $transfer_name);
    }

    // ✅ DATE FILTER
    if ($from_date && $to_date) {
        $query->whereBetween('f.payment_date', [$from_date, $to_date]);
    } elseif ($from_date) {
        $query->whereDate('f.payment_date', '>=', $from_date);
    } elseif ($to_date) {
        $query->whereDate('f.payment_date', '<=', $to_date);
    }

    // ✅ ONLY DUE STUDENTS (FIXED: NO HAVING ❌)
    $query->whereRaw('(e.total_fee - COALESCE(f.CollectedFee,0)) > 0');

    // ✅ GRAND TOTAL (CLONE SAFE)
    $grand_total = (clone $query)->sum(DB::raw('e.total_fee'));

    // ✅ PAGINATION
    if ($affiliate_id == '1540') {
        $enquiries = $query
            ->orderByRaw("CASE WHEN e.roll_no IS NULL OR e.roll_no = '' THEN 1 ELSE 0 END")
            ->orderBy('e.roll_no', 'asc')
            ->paginate(10);
    } else {
        $enquiries = $query->orderBy('e.id', 'DESC')->paginate(10);
    }

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'grand_total' => $grand_total,
        'success' => 'success'
    ]);
}


public function editfee_collect(Request $request){
    
    
    
    $id=$request->id;
    $date=$request->date;
    
    $update_data=DB::table('app_program_affiliate_fee')->where('id',$id)->update(['date' => $date]);
    
    
          return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
}


public function update_meta_home(Request $request){
    
    
    
    $affiliate_id=$request->affiliate_id;
    $title_home=$request->title_home;
    $description_home=$request->description_home;
    
    
    
    $existing = DB::table('app_program_meta_settings')->where('affiliate_id',$affiliate_id)->first();
    
    
    $data=array();
    $data['affiliate_id']=$request->affiliate_id;
    $data['title_home']=$request->title_home;
    $data['description_home']=$request->description_home;
    
    if(!empty($existing)){
        
        $update= DB::table('app_program_meta_settings')->where('affiliate_id',$affiliate_id)->update($data);
        
                return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
        
    }else{
        
        $insert= DB::table('app_program_meta_settings')->insert($data); 
        
                return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
    }
    
}


public function home_status_switch(Request $request){
    
    $indexing_home=$request->checkedVal;
    $id=$request->toggleVal;
     $update_data=DB::table('app_program_meta_settings')->where('id',$id)->update(['indexing_home' => $indexing_home]); 
    
                   return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
}






public function update_meta_course(Request $request){
    
    
    
    $affiliate_id=$request->affiliate_id;
    $title_course=$request->title_course;
    $description_course=$request->description_course;
    
    
    
    $existing = DB::table('app_program_meta_settings')->where('affiliate_id',$affiliate_id)->first();
    
    
    $data=array();
    $data['affiliate_id']=$request->affiliate_id;
    $data['title_course']=$request->title_course;
    $data['description_course']=$request->description_course;
    
    if(!empty($existing)){
        
        $update= DB::table('app_program_meta_settings')->where('affiliate_id',$affiliate_id)->update($data);
        
                return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
        
    }else{
        
        $insert= DB::table('app_program_meta_settings')->insert($data); 
        
                return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
    }
    
}


public function course_status_switch(Request $request){
    
    $indexing_course=$request->checkedVal;
    $id=$request->toggleVal;
     $update_data=DB::table('app_program_meta_settings')->where('id',$id)->update(['indexing_course' => $indexing_course]); 
    
                   return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
}




public function update_meta_about(Request $request){
    
    
    
    $affiliate_id=$request->affiliate_id;
    $title_about=$request->title_about;
    $description_about=$request->description_about;
    
    
    
    $existing = DB::table('app_program_meta_settings')->where('affiliate_id',$affiliate_id)->first();
    
    
    $data=array();
    $data['affiliate_id']=$request->affiliate_id;
    $data['title_about']=$request->title_about;
    $data['description_about']=$request->description_about;
    
    if(!empty($existing)){
        
        $update= DB::table('app_program_meta_settings')->where('affiliate_id',$affiliate_id)->update($data);
        
                return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
        
    }else{
        
        $insert= DB::table('app_program_meta_settings')->insert($data); 
        
                return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
    }
    
}


public function about_status_switch(Request $request){
    
    $indexing_about=$request->checkedVal;
    $id=$request->toggleVal;
     $update_data=DB::table('app_program_meta_settings')->where('id',$id)->update(['indexing_about' => $indexing_about]); 
    
                   return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
}




public function update_meta_blog(Request $request){
    
    
    
    $affiliate_id=$request->affiliate_id;
    $title_blog=$request->title_blog;
    $description_blog=$request->description_blog;
    
    
    
    $existing = DB::table('app_program_meta_settings')->where('affiliate_id',$affiliate_id)->first();
    
    
    $data=array();
    $data['affiliate_id']=$request->affiliate_id;
    $data['title_blog']=$request->title_blog;
    $data['description_blog']=$request->description_blog;
    
    if(!empty($existing)){
        
        $update= DB::table('app_program_meta_settings')->where('affiliate_id',$affiliate_id)->update($data);
        
                return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
        
    }else{
        
        $insert= DB::table('app_program_meta_settings')->insert($data); 
        
                return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
    }
    
}


public function blog_status_switch(Request $request){
    
    $indexing_blog=$request->checkedVal;
    $id=$request->toggleVal;
     $update_data=DB::table('app_program_meta_settings')->where('id',$id)->update(['indexing_blog' => $indexing_blog]); 
    
                   return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
}




public function update_meta_faq(Request $request){
    
    
    
    $affiliate_id=$request->affiliate_id;
    $title_faq=$request->title_faq;
    $description_faq=$request->description_faq;
    
    
    
    $existing = DB::table('app_program_meta_settings')->where('affiliate_id',$affiliate_id)->first();
    
    
    $data=array();
    $data['affiliate_id']=$request->affiliate_id;
    $data['title_faq']=$request->title_faq;
    $data['description_faq']=$request->description_faq;
    
    if(!empty($existing)){
        
        $update= DB::table('app_program_meta_settings')->where('affiliate_id',$affiliate_id)->update($data);
        
                return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
        
    }else{
        
        $insert= DB::table('app_program_meta_settings')->insert($data); 
        
                return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
    }
    
}

public function faq_status_switch(Request $request){
    
    $indexing_faq=$request->checkedVal;
    $id=$request->toggleVal;
     $update_data=DB::table('app_program_meta_settings')->where('id',$id)->update(['indexing_faq' => $indexing_faq]); 
    
                   return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
}


public function delete_receipet(Request $request){
    
  
    
    $id=$request->id;
    
    $delete_receipet=DB::table('app_program_affiliate_fee')->where('id',$id)->delete();
    

                     return response()->json([
      'data' => '1',
      'success' => 'success'
  ]);
    
}


public function student_list_for_attendance_api(Request $request)
{
    $currentDate = \Carbon\Carbon::today()->toDateString();

    $adminlogin = session('admin_login');
    $sess_affiliate_id = null;
    if (is_iterable($adminlogin)) {
        foreach ($adminlogin as $s) {
            $sess_affiliate_id = $s->id ?? 1487;
            break;
        }
    } elseif (is_object($adminlogin)) {
        $sess_affiliate_id = $adminlogin->id ?? 1487;
    }
    $raw_aff = $request->input('affiliate_id');
    if (empty($raw_aff) || $raw_aff === 'null' || $raw_aff === 'undefined') {
        $affiliate_id = $sess_affiliate_id ?? 1487;
    } else {
        $affiliate_id = $raw_aff;
    }
    $section = $request->section;
    $standard = $request->standard;
    $location = $request->source;
    $search = $request->searchkeyword;

    $query = DB::table('app_program_enquiries as e')
        ->select([
            'e.id',
            'e.affiliate_id',
            'e.name',
            'e.l_name',
            DB::raw("CONCAT(e.name, ' ', e.l_name) as full_name"),
            'e.father_name',
            'e.phone',
            'e.email',
            'e.standard',
            'e.section',
            'e.admission_no',
            'e.location',
            'e.roll_no',
            'a.attendance_value',
            'a.reason',
            DB::raw("COALESCE(t.name, '') as teacher_name")
        ])

        /* ✅ JOIN ONLY TODAY ATTENDANCE */
        ->leftJoin('app_program_present_student as a', function($join) use ($currentDate) {
            $join->on('a.student_id', '=', 'e.id')
                 ->whereDate('a.attendance_date', $currentDate);
        })

        ->leftJoin('app_program_admin_teacher as t', 't.id', '=', 'a.staff_id')

        /* ✅ ROBUST ADMISSION FILTERS */
        ->where(function ($q) {
            $q->where('e.is_admission', 1)
              ->orWhere('e.direct_admission', 1)
              ->orWhere('e.admission_status', 1)
              ->orWhereIn(DB::raw('UPPER(COALESCE(e.status, "DONE"))'), ['DONE', 'DONE ', 'ACTIVE', 'COMPLETED']);
        })
        ->where(function ($q) {
            $q->where('e.delete_status', 0)->orWhereNull('e.delete_status');
        })
        ->where(function ($q) {
            $q->where('e.course_status', 0)->orWhereNull('e.course_status');
        })
        ->where(function ($q) {
            $q->where('e.upgrade_status', 0)->orWhereNull('e.upgrade_status');
        })
        ->where(function ($q) use ($affiliate_id) {
            if ($affiliate_id) {
                $q->where('e.affiliate_id', $affiliate_id)
                  ->orWhereNull('e.affiliate_id')
                  ->orWhere('e.affiliate_id', 0)
                  ->orWhere('e.affiliate_id', 1487);
            }
        })

        ->when($section && $section !== 'null', fn($q) => $q->where('e.section', $section))
        ->when($standard && $standard !== 'null', fn($q) => $q->where('e.standard', $standard))
        ->when($location && $location !== 'null', fn($q) => $q->where('e.location', $location))

        /* 🔥 SEPARATE NAME SEARCH (FIXED) */
        ->when($search, function($q) use ($search) {

            // Split words (for full name search)
            $words = explode(' ', $search);

            $q->where(function($sub) use ($search, $words) {

                // direct match
                $sub->where('e.name', 'LIKE', "%{$search}%")
                    ->orWhere('e.l_name', 'LIKE', "%{$search}%");

                // if user types "john doe"
                if(count($words) >= 2){
                    $sub->orWhere(function($q2) use ($words) {
                        $q2->where('e.name', 'LIKE', "%{$words[0]}%")
                           ->where('e.l_name', 'LIKE', "%{$words[1]}%");
                    });
                }

                // other fields
                $sub->orWhere('e.phone', 'LIKE', "%{$search}%")
                    ->orWhere('e.email', 'LIKE', "%{$search}%")
                    ->orWhere('e.admission_no', 'LIKE', "%{$search}%")
                    ->orWhere('e.roll_no', 'LIKE', "%{$search}%");
            });
        })

        /* ✅ ORDER */
        ->when($affiliate_id == '2171', function($q) {
            return $q->orderByRaw("CAST(SUBSTRING_INDEX(admission_no, '_', -1) AS UNSIGNED) DESC");
        }, function($q) {
            return $q->orderBy('e.name', 'ASC');
        });

    /* ⚡ LIMIT (VERY IMPORTANT FOR SPEED) */
    $students = $query->limit(100)->get();

    /* ✅ SUMMARY */
    $attendanceSummary = DB::table('app_program_present_student')
        ->where('affiliate_id', $affiliate_id)
        ->whereDate('attendance_date', $currentDate)
        ->selectRaw("
            SUM(attendance_value = 'Present') as present,
            SUM(attendance_value = 'Absent') as absent,
            SUM(attendance_value = 'Late') as late,
            SUM(attendance_value = 'Half Day') as halfday
        ")
        ->first();

    return response()->json([
        'data' => $students,
        'total' => count($students),
        'present_student' => $attendanceSummary->present ?? 0,
        'absent_student' => $attendanceSummary->absent ?? 0,
        'late_student' => $attendanceSummary->late ?? 0,
        'halfday_student' => $attendanceSummary->halfday ?? 0,
        'success' => 'success'
    ]);
}





public function student_list_for_attendance_details(Request $request){


   $currentDateTime = \Carbon\Carbon::now();
    $affiliate_id = $request->affiliate_id;
    $student_id = $request->student_id;
    $section = $request->section;
    $standard = $request->standard;
    $to_attendance_date = $request->to_attendance_date;
    $from_attendance_date = $request->from_attendance_date;
    $attendance_value = $request->attendance_value;
    $searchkeyword = $request->searchkeyword;
    $page = $request->page;
    $size = $request->size;
    $skip = ($page - 1) * $size;
    
  

    $query = DB::table('app_program_present_student')
           ->join('app_program_enquiries','app_program_enquiries.id','app_program_present_student.student_id')
           ->leftjoin('app_program_admin_teacher','app_program_admin_teacher.id','app_program_present_student.staff_id')
           ->select(
               'app_program_present_student.*',
               'app_program_enquiries.name',
               'app_program_enquiries.l_name',
               'app_program_enquiries.roll_no',
               'app_program_enquiries.admission_no',
               'app_program_enquiries.father_name',
               'app_program_enquiries.standard',
               'app_program_enquiries.section',
               'app_program_admin_teacher.name as teacher_name'
               )
        ->where('app_program_present_student.affiliate_id', $affiliate_id)
        ->where('app_program_enquiries.delete_status', '=','0')
        ->where('app_program_enquiries.course_status', 0)
        ->orderBy('app_program_enquiries.name', 'ASC');
       

    if (!empty($searchkeyword)) {
        $query->where(function ($query) use ($searchkeyword) {
            $query->where('app_program_enquiries.name', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_enquiries.phone', 'LIKE', '%' . $searchkeyword . '%')
                ->orWhere('app_program_enquiries.email', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_enquiries.standard', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_enquiries.admission_no', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_enquiries.roll_no', 'LIKE', $searchkeyword . '%');
        });
    }



    if (!empty($section) && $section != 'null') {
        
        $query->where('app_program_enquiries.section', $section);
    }

    if (!empty($standard) && $standard != 'null') {
        $query->where('app_program_enquiries.standard', $standard);
    }
   
    
    
      if ($from_attendance_date && $to_attendance_date) {
        $query->whereBetween('app_program_present_student.attendance_date', [$from_attendance_date, $to_attendance_date]);
    } elseif ($from_attendance_date) {
    
        $query->where('app_program_present_student.attendance_date', '=', $from_attendance_date);
    } elseif ($to_attendance_date) {
        $query->where('app_program_present_student.attendance_date', '=', $to_attendance_date);
    }
    if (!empty($attendance_value) && $attendance_value != 'null') {
        $query->where('app_program_present_student.attendance_value', $attendance_value);
    }
    if (!empty($student_id) && $student_id != 'null') {
        $query->where('app_program_present_student.student_id', $student_id);
    }


    $totalRecords = $query->count();
    $enquiries = $query->paginate(20); 
    

  return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);

   
}

public function employee_list_for_attendance_details(Request $request){


   $currentDateTime = \Carbon\Carbon::now();
    $affiliate_id = $request->affiliate_id;
    $student_id = $request->student_id;
    $section = $request->section;
    $standard = $request->standard;
    $attendance_date = $request->attendance_date;
    $attendance_todate = $request->attendance_todate;
    $attendance_value = $request->attendance_value;
    $searchkeyword = $request->searchkeyword;
    $page = $request->page;
    $size = $request->size;
    $skip = ($page - 1) * $size;
    
  

    $query = DB::table('app_program_present_employee')
           ->join('app_program_affiliate_employee','app_program_affiliate_employee.id','app_program_present_employee.employee_id')
           ->select('app_program_present_employee.*','app_program_affiliate_employee.*')
        ->where('app_program_present_employee.affiliate_id', $affiliate_id)
        ->orderBy('app_program_present_employee.attendance_date', 'DESC');
       

    if (!empty($searchkeyword)) {
        $query->where(function ($query) use ($searchkeyword) {
            $query->where('app_program_affiliate_employee.name', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_affiliate_employee.phone', 'LIKE', '%' . $searchkeyword . '%')
                ->orWhere('app_program_affiliate_employee.email', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_affiliate_employee.department', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_affiliate_employee.designation', 'LIKE', $searchkeyword . '%');
        });
    }



    if (!empty($section) && $section != 'null') {
        
        $query->where('app_program_affiliate_employee.designation', $section);
    }

    if (!empty($standard) && $standard != 'null') {
        $query->where('app_program_affiliate_employee.department', $standard);
    }
   
    
    if (!empty($attendance_value) && $attendance_value != 'null') {
        $query->where('app_program_present_employee.attendance_value', $attendance_value);
    }
   
   
    if ($attendance_date && $attendance_todate) {
        $query->whereBetween('app_program_present_employee.attendance_date', [$attendance_date, $attendance_todate]);
    } elseif ($attendance_date) {
        $query->where('app_program_present_employee.attendance_date', '=', $attendance_date);
    } elseif ($attendance_todate) {
        $query->where('app_program_present_employee.attendance_date', '=', $attendance_todate);
    }


    $totalRecords = $query->count();
    $contacts = $query->skip($skip)->take($size)->get(); 
    


    return response()->json([
        'data' => $contacts,
        'total' => $totalRecords,
        'success' => 'success'
    ]);
}



public function mobile_login_otp(Request $request){
    
    
    $number = $request->number;
 
    $check_account = DB::table('app_program_affiliate_account')->where('contact',$number)->first();
    

    
      if(!(is_null($check_account))){
          
       
       $otp_access = DB::table('app_program_affiliate_account')->where('mobile_login','=','1')->where('contact',$number)->first();
    
         if($otp_access){
       
        date_default_timezone_set("Asia/Kolkata");
        $timestamp = date("Y-m-d H:i:s");
        
        $otp = rand(100000, 999999);
        $delete = DB::DELETE("Delete from app_program_otp where contact='$number'");
        $add = DB::INSERT("INSERT INTO app_program_otp(contact, otp ,created_at) VALUES ('$number','$otp','$timestamp')");
        
        $curl = curl_init();

        curl_setopt_array($curl, [
          CURLOPT_URL => "https://api.msg91.com/api/v5/otp?template_id=628746921b906b40242128e5&mobile=+91$number&authkey=377178A6M4kK8pCUD6284bf39P1&otp=$otp",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "GET",
          CURLOPT_POSTFIELDS => "",
          CURLOPT_HTTPHEADER => [
            "Content-Type: application/json"
        ],
    ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        
        curl_close($curl);
        
        if ($err) {
         // echo "cURL Error #:" . $err;
        } else {
        //  echo $response;
        }
        
        
        
        echo 1;
        
      }
        
        else{
            
            echo 2;
        }
        
    }
    else{
        
        
        echo 0;
    }
    
}



public function login_mobile_done(Request $request){
    
    $contact= $request->contact;
    
    
    
     $data =  DB::table('app_program_affiliate_account')
    ->where('contact', '=', $contact)
    ->where('status','=','1')
    ->get();

    session()->put('admin_login',$data);

    return response()->json([
      'data' => $data,
      'success' => '1'
    ]);
}



// NEW Admission  Message

function movetoadmissionmessage($partner_contact){
  
    $message = 12346;
      
        $curl = curl_init();

        curl_setopt_array($curl, [
          CURLOPT_URL => "https://api.msg91.com/api/v5/otp?template_id=628746921b906b40242128e5&mobile=+91$partner_contact&authkey=377178A6M4kK8pCUD6284bf39P1&otp=$message",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "GET",
          CURLOPT_POSTFIELDS => "",
          CURLOPT_HTTPHEADER => [
            "Content-Type: application/json"
        ],
    ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        
        curl_close($curl);
  
      
  }
  
function addadmissionmessage($partner_contact, $student_name, $student_standard) {
    // URL encode the student name and standard
    $student_name_encoded = urlencode($student_name);
    
    $student_standard_encoded = urlencode($student_standard);

    // Initialize cURL
    $ch = curl_init();

    // Prepare the data payload as a PHP array, then JSON encode it
    $data = array(
        "template_id" => "66d6fa8ed6fc051f6a232f12",
        "short_url" => "1",
        "mobiles" => "91$partner_contact", // Consider using $partner_contact here instead of hardcoded number
        "var1" => $student_name_encoded,
        "var2" => $student_standard_encoded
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

function receivedfeemessage($partner_contact,$student_name,$submited_fee,$student_standard) {
    // URL encode the student name and standard
    $student_name_encoded = urlencode($student_name);
$submited_fee_encoded = urlencode('Rs. ' . $submited_fee);
    
    $student_standard_encoded = urlencode($student_standard);

    // Initialize cURL
    $ch = curl_init();

    // Prepare the data payload as a PHP array, then JSON encode it
    $data = array(
        "template_id" => "66d6faccd6fc0515cf0e7f42",
        "short_url" => "1",
        "mobiles" => "91$partner_contact", // Consider using $partner_contact here instead of hardcoded number
        "var1" => $submited_fee_encoded,
        "var2" => $student_name_encoded,
        "var3" => $student_standard_encoded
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
  
  // Received Fee Message
  

  
  public function login_student_status(Request $request){
      
          $id=$request->id;
    $data=array();
    $data['login_status']=$request->status;
    if(!empty($id)){
        
      $update=DB::table('app_program_enquiries')->where('id',$id)->update($data);  
      
       return response()->json([
            'data' => $update,
            'success' => 'success'
        ]); 
    }
    
  }
  
  public function course_student_status(Request $request){
      
          $id=$request->id;
    $data=array();
    $data['course_status']=$request->status;
    if(!empty($id)){
        
      $update=DB::table('app_program_enquiries')->where('id',$id)->update($data);  
      
       return response()->json([
            'data' => $update,
            'success' => 'success'
        ]); 
    }
    
  }
  
  
  public function add_online_exam(Request $request){
      

$questions = $request->question;
$option1 = $request->option1;
$option2 = $request->option2;
$option3 = $request->option3;
$option4 = $request->option4;
$correct_answer = $request->correct_answer;


      $data=array();
      
      $data['affiliate_id'] =$request->affiliate_id;
      $data['exam_title'] =$request->exam_title;
      $data['from_date'] =$request->from_date;
      $data['timing'] =$request->timing;
      $data['result_publish_date'] =$request->result_publish_date;
      $data['duration_hours'] =$request->duration_hours;
      $data['duration_minutes'] =$request->duration_minutes;
      $data['attempt_no'] =$request->attempt_no;
      $data['passing_percentage'] =$request->passing_percentage;
      $data['standard'] =$request->standard;
      $data['section'] =$request->section;
      
      if($data){
$exam_id = DB::table('app_program_online_exam')->insertGetId($data);



if ($request->hasfile('file_import')) {
    $files = $request->file('file_import');
    
    // Generate a unique ID for the file
    $unique_id = uniqid();
    $name = $unique_id.'.'.$files->getClientOriginalExtension();
    
    // Move the uploaded file to the storage directory
    $files->move(public_path('/storage/csv/'), $name);
    
    // Construct the full path to the uploaded file
    $path = public_path("/storage/csv/$name");
    
    // Open the CSV file for reading
    $csvFile = fopen($path, 'r');
 
    // Get the first line to read the headers
    $headers = fgetcsv($csvFile);

    // Map the column names to indices
    $column_map = array_flip($headers);

    while (($line = fgetcsv($csvFile)) !== FALSE) {
        // Skip empty rows
        if (count(array_filter($line)) == 0) {
            continue;
        }
     
        $question = $line[0];
        $option1 = $line[1];
        $option2 = $line[2];
        $option3 = $line[3];
        $option4 = $line[4];
        $correct_answer = $line[5];
        
        if (!empty($name)) {
            $import = DB::table('app_program_quiz_question')->insert([
                'affiliate_id' => $request->affiliate_id,
                'examination_id' => $exam_id,
                'question' => $question,
                'option1' => $option1,
                'option2' => $option2,
                'option3' => $option3,
                'option4' => $option4,
                'correct_answer' => $correct_answer,
            ]);

            if ($import) {
                // Successfully inserted
            } else {
                // Failed to insert
            }
        } else {
            echo 0; // Invalid data, missing required fields
        }
    }
    
    fclose($csvFile); // Close the CSV file
    
    return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
}
 else {
       
       
       
       
// Assuming these are already arrays
$question_array = $questions; 
$option1_array = $option1;     
$option2_array = $option2;     
$option3_array = $option3;     
$option4_array = $option4;     
$correct_answer_array = $correct_answer; 

$questionDataArray = [];

foreach($question_array as $key => $question) {
    $questionDataArray[] = [
        'affiliate_id' => $request->affiliate_id,
        'examination_id' => $exam_id,
        'question' => $question,
        'option1' => $option1_array[$key] ?? null,
        'option2' => $option2_array[$key] ?? null,
        'option3' => $option3_array[$key] ?? null,
        'option4' => $option4_array[$key] ?? null,
        'correct_answer' => $correct_answer_array[$key] ?? null,
    ];
}




// Insert all questions at once
$result = DB::table('app_program_quiz_question')->insert($questionDataArray);
    }



if ($result) {
    
      return response()->json([
            'data' => '1',
            'success' => 'success'
        ]);
        
} else {
    
    
}



      }
  }
  
  public function update_online_exam(Request $request){
      

$exam_id = $request->id;
$questions = $request->question;
$option1 = $request->option1;
$option2 = $request->option2;
$option3 = $request->option3;
$option4 = $request->option4;
$correct_answer = $request->correct_answer;
$result='';

      $data=array();
      
      $data['affiliate_id'] =$request->affiliate_id;
      $data['exam_title'] =$request->exam_title;
      $data['from_date'] =$request->from_date;
      $data['timing'] =$request->timing;
      $data['result_publish_date'] =$request->result_publish_date;
      $data['duration_hours'] =$request->duration_hours;
      $data['duration_minutes'] =$request->duration_minutes;
      $data['attempt_no'] =$request->attempt_no;
      $data['passing_percentage'] =$request->passing_percentage;
      $data['standard'] =$request->standard;
      $data['section'] =$request->section;
      
      if($data){
$update_data = DB::table('app_program_online_exam')->where('id',$exam_id)->update($data);



if ($request->hasfile('file_import')) {
    $files = $request->file('file_import');
    
    // Generate a unique ID for the file
    $unique_id = uniqid();
    $name = $unique_id.'.'.$files->getClientOriginalExtension();
    
    // Move the uploaded file to the storage directory
    $files->move(public_path('/storage/csv/'), $name);
    
    // Construct the full path to the uploaded file
    $path = public_path("/storage/csv/$name");
    
    // Open the CSV file for reading
    $csvFile = fopen($path, 'r');
 
    // Get the first line to read the headers
    $headers = fgetcsv($csvFile);

    // Map the column names to indices
    $column_map = array_flip($headers);

    while (($line = fgetcsv($csvFile)) !== FALSE) {
        // Skip empty rows
        if (count(array_filter($line)) == 0) {
            continue;
        }
     
        $question = $line[0];
        $option1 = $line[1];
        $option2 = $line[2];
        $option3 = $line[3];
        $option4 = $line[4];
        $correct_answer = $line[5];
        
        if (!empty($name)) {
            $import = DB::table('app_program_quiz_question')->insert([
                'affiliate_id' => $request->affiliate_id,
                'examination_id' => $exam_id,
                'question' => $question,
                'option1' => $option1,
                'option2' => $option2,
                'option3' => $option3,
                'option4' => $option4,
                'correct_answer' => $correct_answer,
            ]);

            if ($import) {
                // Successfully inserted
            } else {
                // Failed to insert
            }
        } else {
            echo 0; // Invalid data, missing required fields
        }
    }
    
    fclose($csvFile); // Close the CSV file
    
    return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
}
 else {
       
       
     if($questions[0] != null){
      
// Assuming these are already arrays
$question_array = $questions; 
$option1_array = $option1;     
$option2_array = $option2;     
$option3_array = $option3;     
$option4_array = $option4;     
$correct_answer_array = $correct_answer; 

$questionDataArray = [];

foreach($question_array as $key => $question) {
    $questionDataArray[] = [
        'affiliate_id' => $request->affiliate_id,
        'examination_id' => $exam_id,
        'question' => $question,
        'option1' => $option1_array[$key] ?? null,
        'option2' => $option2_array[$key] ?? null,
        'option3' => $option3_array[$key] ?? null,
        'option4' => $option4_array[$key] ?? null,
        'correct_answer' => $correct_answer_array[$key] ?? null,
    ];
}




// Insert all questions at once
$result = DB::table('app_program_quiz_question')->insert($questionDataArray);

}else{
    
    
}
    }




    
      return response()->json([
            'data' => '1',
            'success' => 'success'
        ]);
        




      }
  }
  
 
 public function edit_online_exam($id){
     
     
     $exam_details = DB::table('app_program_online_exam')->where('id',$id)->first();
     
     $questions=DB::table('app_program_quiz_question')->where('examination_id',$id)->get();
     

     
     return view('Admin.edit-online-exam',compact('exam_details','questions'));

 } 
 public function staff_edit_online_exam($id){
     
     
     $exam_details = DB::table('app_program_online_exam')->where('id',$id)->first();
     
     $questions=DB::table('app_program_quiz_question')->where('examination_id',$id)->get();
     

     
     return view('Admin.teacher.edit-online-exam',compact('exam_details','questions'));

 } 
  
 public function getAllExamAdmin(Request $request){
    $affiliate_id = $request->affiliate_id;
    $search = $request->input('search', '');
    $perPage = 10; // Number of records per page
    $currentPage = $request->input('page', 1);

    // Base query
    $query = DB::table('app_program_online_exam')
        ->where('affiliate_id', $affiliate_id);

    // Apply search filter
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('exam_title', 'LIKE', "%{$search}%")
              ->orWhere('passing_percentage', 'LIKE', "%{$search}%");
        });
    }

    // Paginate the results
    $exams = $query->orderby('id','DESC')->paginate($perPage, ['*'], 'page', $currentPage);

  
    // Return the paginated data along with pagination links
    return response()->json([
        'data' => $exams->items(),
        'total' => $exams->total(),
        'current_page' => $exams->currentPage(),
        'last_page' => $exams->lastPage(),
        'per_page' => $exams->perPage(),
        'next_page_url' => $exams->nextPageUrl(),
        'prev_page_url' => $exams->previousPageUrl(),
    ]);
}


public function getAllExam(Request $request){
    $student_id = $request->student_id;
    $affiliate_id = $request->affiliate_id;
    $search = $request->input('search', '');
    $perPage = 25;
    $currentPage = $request->input('page', 1);

    // Base query
    $query = DB::table('app_program_assigned_exam')
        ->join('app_program_online_exam', 'app_program_online_exam.id', '=', 'app_program_assigned_exam.exam_id')
        ->leftJoin('app_program_quiz_attempt_count', function($join) use ($student_id) {
            $join->on('app_program_quiz_attempt_count.examination_id', '=', 'app_program_online_exam.id')
                 ->where('app_program_quiz_attempt_count.student_id', '=', $student_id);
        })
        ->select(
            'app_program_online_exam.id as exam_id',
            'app_program_online_exam.exam_title',
            'app_program_online_exam.from_date',
            'app_program_online_exam.timing',
            'app_program_online_exam.duration_hours',
            'app_program_online_exam.duration_minutes',
            'app_program_online_exam.passing_percentage',
            'app_program_online_exam.result_publish_date',
            'app_program_online_exam.attempt_no',
            DB::raw('COUNT(app_program_quiz_attempt_count.id) as total_attempt_count')
        )
        ->where('app_program_assigned_exam.student_id', $student_id)
        ->where('app_program_assigned_exam.affiliate_id', $affiliate_id)
        ->groupBy('app_program_online_exam.id');

    // Search filter
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('app_program_online_exam.exam_title', 'LIKE', "%{$search}%")
              ->orWhere('app_program_online_exam.passing_percentage', 'LIKE', "%{$search}%");
        });
    }

    // Paginate
    $exams = $query->orderBy('app_program_online_exam.id', 'DESC')
                   ->paginate($perPage, ['*'], 'page', $currentPage);

    return response()->json([
        'data' => $exams->items(),
        'total' => $exams->total(),
        'current_page' => $exams->currentPage(),
        'last_page' => $exams->lastPage(),
        'per_page' => $exams->perPage(),
        'next_page_url' => $exams->nextPageUrl(),
        'prev_page_url' => $exams->previousPageUrl(),
    ]);
}


 public function getAllResult(Request $request){
     
     
    $affiliate_id = $request->affiliate_id;
    $search = $request->input('search', '');
    $perPage = 5; // Number of records per page
    $currentPage = $request->input('page', 1);

    // Base query
  $query =  DB::table('app_program_quiz_response')
    ->join('app_program_enquiries', 'app_program_quiz_response.student_id', '=', 'app_program_enquiries.id')
    ->join('app_program_quiz_question', 'app_program_quiz_response.question_id', '=', 'app_program_quiz_question.id')
    ->join('app_program_online_exam', 'app_program_quiz_response.examination_id', '=', 'app_program_online_exam.id')
    ->select(
        'app_program_quiz_response.*',
        'app_program_enquiries.name as student_name', // Example for specific fields
        'app_program_quiz_question.question', // Specific question field
        'app_program_quiz_question.option1', // Specific question field
        'app_program_quiz_question.option2', // Specific question field
        'app_program_quiz_question.option3', // Specific question field
        'app_program_quiz_question.option4', // Specific question field
        DB::raw("
            CASE 
                WHEN app_program_quiz_question.correct_answer = 'option1' THEN app_program_quiz_question.option1
                WHEN app_program_quiz_question.correct_answer = 'option2' THEN app_program_quiz_question.option2
                WHEN app_program_quiz_question.correct_answer = 'option3' THEN app_program_quiz_question.option3
                WHEN app_program_quiz_question.correct_answer = 'option4' THEN app_program_quiz_question.option4
                ELSE null
            END as correct_answer_text
        "), // Mapping correct answer to actual answer text
        'app_program_online_exam.exam_title'   // Specific exam name field
    )
    ->groupby('app_program_quiz_response.student_id')
    ->where('app_program_quiz_response.affiliate_id', $affiliate_id);
    
    

    // Apply search filter
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('app_program_online_exam.exam_title', 'LIKE', "%{$search}%")
              ->orWhere('app_program_enquiries.name', 'LIKE', "%{$search}%");
        });
    }

    // Paginate the results
    $exams = $query->paginate(200);

  
    // Return the paginated data along with pagination links
    return response()->json([
        'data' => $exams->items(),
        'total' => $exams->total(),
        'current_page' => $exams->currentPage(),
        'last_page' => $exams->lastPage(),
        'per_page' => $exams->perPage(),
        'next_page_url' => $exams->nextPageUrl(),
        'prev_page_url' => $exams->previousPageUrl(),
    ]);
}

 public function student_details_result(Request $request){
     
     
    $examination_id = $request->examination_id;
    $student_id = $request->student_id;


    // Base query
  $result =  DB::table('app_program_quiz_response')
    ->join('app_program_enquiries', 'app_program_quiz_response.student_id', '=', 'app_program_enquiries.id')
    ->join('app_program_quiz_question', 'app_program_quiz_response.question_id', '=', 'app_program_quiz_question.id')
    ->join('app_program_online_exam', 'app_program_quiz_response.examination_id', '=', 'app_program_online_exam.id')
    ->select(
        'app_program_quiz_response.*',
        'app_program_enquiries.name as student_name', // Example for specific fields
        'app_program_quiz_question.question', // Specific question field
        'app_program_quiz_question.option1', // Specific question field
        'app_program_quiz_question.option2', // Specific question field
        'app_program_quiz_question.option3', // Specific question field
        'app_program_quiz_question.option4', // Specific question field
        DB::raw("
            CASE 
                WHEN app_program_quiz_question.correct_answer = 'option1' THEN app_program_quiz_question.option1
                WHEN app_program_quiz_question.correct_answer = 'option2' THEN app_program_quiz_question.option2
                WHEN app_program_quiz_question.correct_answer = 'option3' THEN app_program_quiz_question.option3
                WHEN app_program_quiz_question.correct_answer = 'option4' THEN app_program_quiz_question.option4
                ELSE null
            END as correct_answer_text
        "), // Mapping correct answer to actual answer text
        'app_program_online_exam.exam_title'   // Specific exam name field
    )
    ->where('app_program_quiz_response.examination_id', $examination_id)
    ->where('app_program_quiz_response.student_id', $student_id)
    ->get();
    


  

  
    // Return the paginated data along with pagination links
    return response()->json([
        'data' => $result,
        'success' => 1,
        
    ]);
}


public function partner_show_paper(Request $request){
    
    
    $question_paper = DB::table('app_program_quiz_question')
            ->where('examination_id', $request->examination_id)
            ->get();
            
             return response()->json([
              'data' => $question_paper,
        
    ]);
}

public function exam_show_students(Request $request){
    
 $exam_id = $request->exam_id;
 $section = $request->section;
 

if (!empty($section) && $section != 'null') {
 
$question_paper = DB::table('app_program_enquiries')
    ->leftJoin('app_program_assigned_exam', function($join) use ($exam_id) {
        $join->on('app_program_assigned_exam.student_id', '=', 'app_program_enquiries.id')
             ->where('app_program_assigned_exam.exam_id', '=', $exam_id);
    })
    ->leftJoin('app_program_quiz_attempt_count', function($join) {
        $join->on('app_program_quiz_attempt_count.student_id', '=', 'app_program_enquiries.id')
             ->on('app_program_quiz_attempt_count.examination_id', '=', 'app_program_assigned_exam.exam_id');
    })
    ->select(
        'app_program_assigned_exam.*',
        'app_program_enquiries.name',
        'app_program_enquiries.father_name',
        'app_program_enquiries.standard',
        'app_program_enquiries.section',
        'app_program_enquiries.id as studentId',
        'app_program_quiz_attempt_count.id as attempt_id' // If this is not null, it means the exam was attempted
    )
    ->where('app_program_enquiries.affiliate_id', $request->affiliate_id) 
    ->where('app_program_enquiries.standard', $request->standard)
    ->where('app_program_enquiries.section', $request->section)
    ->where('app_program_enquiries.is_admission', '=', '1')
    ->where('app_program_enquiries.upgrade_status', '=', '0')
    ->where('app_program_enquiries.status', '=', 'DONE')
    ->where('app_program_enquiries.course_status', '=', '0')
    ->where('app_program_enquiries.delete_status', '=', '0')
    ->groupBy('app_program_enquiries.id')
    ->get();
    
 }else{
     
$question_paper = DB::table('app_program_enquiries')
    ->leftJoin('app_program_assigned_exam', function($join) use ($exam_id) {
        $join->on('app_program_assigned_exam.student_id', '=', 'app_program_enquiries.id')
             ->where('app_program_assigned_exam.exam_id', '=', $exam_id);
    })
    ->leftJoin('app_program_quiz_attempt_count', function($join) {
        $join->on('app_program_quiz_attempt_count.student_id', '=', 'app_program_enquiries.id')
             ->on('app_program_quiz_attempt_count.examination_id', '=', 'app_program_assigned_exam.exam_id');
    })
    ->select(
        'app_program_assigned_exam.*',
        'app_program_enquiries.name',
        'app_program_enquiries.standard',
        'app_program_enquiries.section',
        'app_program_enquiries.id as studentId',
        'app_program_quiz_attempt_count.id as attempt_id' // If this is not null, it means the exam was attempted
    )
    ->where('app_program_enquiries.affiliate_id', $request->affiliate_id) 
    ->where('app_program_enquiries.standard', $request->standard)
    ->where('app_program_enquiries.is_admission', '=', '1')
    ->where('app_program_enquiries.upgrade_status', '=', '0')
    ->where('app_program_enquiries.status', '=', 'DONE')
    ->where('app_program_enquiries.course_status', '=', '0')
    ->where('app_program_enquiries.delete_status', '=', '0')
    ->groupBy('app_program_enquiries.id')
    ->get();


}
    

             return response()->json([
              'data' => $question_paper,
        
    ]);
}

public function assignexamtostudent(Request $request){
    
    $affiliate_id = $request->affiliate_id;
    $exam_id = $request->exam_id;
    $student_ids= $request->student_ids;
    

       $student_array = explode(',', $student_ids);
    
    $result = [];
    
      foreach($student_array as $student_id) {
        $data = [
            'exam_id' => $exam_id,
            'affiliate_id' => $affiliate_id,
            'student_id' => $student_id,
        ];
        
        $existing_record = DB::table('app_program_assigned_exam')
            ->where('student_id', $student_id)
            ->where('exam_id', $exam_id)
            ->first();
        
        if($existing_record) {
            // Update the record if it exists
            $update_result = DB::table('app_program_assigned_exam')
                ->where('student_id', $existing_record->student_id)
                ->where('exam_id', $existing_record->exam_id)
                ->update($data);
                
            $result[] = [
                'student_id' => $student_id,
                'updated' => $update_result,
            ];
        } else {
            // Insert a new record if it does not exist
            $insert_result = DB::table('app_program_assigned_exam')->insert($data);
            $result[] = [
                'student_id' => $student_id,
                'inserted' => $insert_result,
            ];
        }
    }
   return response()->json([
        'data' => $result,
        'success' => 'success'
    ]);
    
}

public function import_fee_data(Request $request) {



    $affiliate_id = $request->affiliate_id;

    if ($request->hasfile('file_import')) {
        $files = $request->file('file_import');
        
        // Generate a unique ID for the file
        $unique_id = uniqid();
        $name = $unique_id.'.'.$files->getClientOriginalExtension();
        
        // Move the uploaded file to the storage directory
        $files->move(public_path('/storage/csv/'), $name);
        
        // Construct the full path to the uploaded file
        $path = public_path("/storage/csv/$name");
        
        // Open the CSV file for reading
        $csvFile = fopen($path, 'r');
     
        // Get the first line to read the headers
        $headers = fgetcsv($csvFile);

        // Map the column names to indices
        $column_map = array_flip($headers);

  
        
        while (($line = fgetcsv($csvFile)) !== FALSE) {
         
            $student_id = $line[0];
        
            $submited_fee = $line[7];
            
            
            $date = $line[8];
            $transaction_id = $line[9];
            $receipet_no = $line[9];
           
            

           
         
         
            if (!empty($submited_fee)) {
                $import = DB::table('app_program_affiliate_fee')->insert([
                'affiliate_id' => $affiliate_id,
                'student_id'=> $student_id,
                'submited_fee' => $submited_fee,
                'date' => $date,
                'transaction_id' => $transaction_id,
                'receipet_no' => $receipet_no,
                'delete_status' => '0'
          
                ]);

                if ($import) {
                    // Successfully inserted
                } else {
                    // Failed to insert
                }
            } else {
                echo 0; // Invalid data, missing required fields
            }
        }
        
        fclose($csvFile); // Close the CSV file
        
        return response()->json([
            'data' => '1',
            'success' => 'success'
        ]); 
        
    } else {
        echo 0; // No file uploaded
    }
}


public function delete_online_exam(Request $request){
    
    $examination_id =$request->id;
    
  
    
    $all_question = DB::table('app_program_quiz_question')->where('examination_id',$examination_id)->delete();
    
    $all_exam = DB::table('app_program_online_exam')->where('id',$examination_id)->delete();
    
    return response()->json([
        'data' => '1',
        'success' =>'success',
        
    ]);
    
    
}

public function upgrade_admission(Request $request){
    
    
    
    $id= $request->id;
    
    
    
    $affiliate_id= $request->affiliate_id;
    $admission_no= $request->admission_no;
    $roll_no= $request->roll_no;
    $session_name= $request->session_name;
    $standard= $request->standard;
    $section= $request->section;
    $duration= $request->duration;
    $total_fee= $request->total_fee;
    
    $student_detail= DB::table('app_program_enquiries')->where('id',$id)->first();

    
    
    
        $data =  array();
        $data['affiliate_id'] = $affiliate_id;
        $data['admission_no'] = $admission_no;
        $data['roll_no'] = $roll_no;
        $data['standard'] = $standard;
        $data['section'] = $section;
        $data['name'] = $student_detail->name;
        $data['gender'] = $student_detail->gender;
        $data['dob'] = $student_detail->dob;
        $data['category'] = $student_detail->category;
        $data['religion'] = $student_detail->religion;
        $data['phone'] = $student_detail->phone;
        $data['email'] = $student_detail->email;
        $data['admission_date'] = $student_detail->admission_date;
      
        $data['address'] = $student_detail->address;
        $data['father_name'] = $student_detail->father_name;
        $data['father_phone'] = $student_detail->father_phone;
        $data['mother_name'] = $student_detail->mother_name;
        $data['mother_phone'] = $student_detail->mother_phone;
        $data['is_admission'] = "1";
        $data['admission_status'] = "1";
        $data['subject_name'] = $student_detail->subject_name;
        $data['total_fee'] = $total_fee;
        $data['fee_due'] = $total_fee;
        $data['edu_qualification'] = $student_detail->edu_qualification;
        $data['blood_group'] = $student_detail->blood_group;
        $data['duration'] = $duration;
        $data['father_occuption'] = $student_detail->father_occuption;
        $data['status'] = "Done";
        $data['domicile'] = $student_detail->domicile;
        $data['photo'] = $student_detail->photo;
        $data['id_proof'] = $student_detail->id_proof;
        $data['address_proof'] = $student_detail->address_proof;
        $data['source'] = $student_detail->source;
        $data['login_email'] = $student_detail->login_email;
        $data['login_password'] = $student_detail->login_password;
        $data['session_name'] = $session_name;
        $data['transfer_name'] = $student_detail->transfer_name;

        
        
            $new_student= DB::table('app_program_enquiries')->insert($data);
            
            // Upgrade Status change
            
$upgrade = DB::table('app_program_enquiries')
    ->where('id', $id)
    ->update(['upgrade_status' => '1']);

             return response()->json([
        'data' => '1',
        'success' =>'success',
        
    ]);
}


public function save_excel_admission_inquiry(Request $request){
    

    $affiliate_id = $request->affiliate_id;
    
    $path ='';
    
    
   
   if ($request->hasFile('file')) {
    // Get the file
    $file = $request->file('file');
    
    // Generate a unique name for the file
    $unique_id = uniqid();
    $name = $unique_id . '.' . $file->getClientOriginalExtension();
    
    // Define the destination path and create a folder for this ID
    $destinationPath = public_path("storage/admission/file/$affiliate_id");
    if (!File::exists($destinationPath)) {
        File::makeDirectory($destinationPath, 0755, true);  // Create folder for the id if it doesn't exist
    }

    $file->move($destinationPath, $name);

    // Construct the file URL
    $path = "/storage/admission/file/$affiliate_id/$name";
}


$data = array();
$data['affiliate_id'] = $affiliate_id;
$data['admission_inquiry'] = $path;

$condition = ['affiliate_id' => $affiliate_id];

// Update the database record
$invoice = DB::table('app_program_excel_data')->updateOrInsert($condition, $data);

    
    return response()->json([
      'data' => $path,
      'success' => 'success'
  ]);  
    
    
}

public function add_employee(Request $request){
    
    
    
    
       $path1=""; 
       $path2=""; 
       $path3=""; 
       $path4=""; 
       $path5=""; 

    $data = array();
    
      if($request->hasFile('photo')){
    
   
   $file1 = $request->file('photo');
   $unique_id1 = uniqid();
   $name1 = $unique_id1.'.'.$file1->getClientOriginalExtension();

   $destinationPath1 = public_path('storage/employee/');
          
   $request->photo->move(public_path('storage/employee/'),$name1);
   
   $path1 = "/storage/employee/$name1";
      }
      else{
         
         $path1=null; 
          
      }
      
      if($request->hasFile('resume')){
    
   
   $file1 = $request->file('resume');
   $unique_id1 = uniqid();
   $name1 = $unique_id1.'.'.$file1->getClientOriginalExtension();

   $destinationPath1 = public_path('storage/employee/');
          
   $request->resume->move(public_path('storage/employee/'),$name1);
   
   $path2 = "/storage/employee/$name1";
      }
      else{
         
         $path2=null; 
          
      }
      
            if($request->hasFile('resignation_letter')){
    
   
   $file1 = $request->file('resignation_letter');
   $unique_id1 = uniqid();
   $name1 = $unique_id1.'.'.$file1->getClientOriginalExtension();

   $destinationPath1 = public_path('storage/employee/');
          
   $request->resignation_letter->move(public_path('storage/employee/'),$name1);
   
   $path3 = "/storage/employee/$name1";
      }
      else{
         
         $path3=null; 
          
      }
      
            if($request->hasFile('joining_letter')){
    
   
   $file1 = $request->file('joining_letter');
   $unique_id1 = uniqid();
   $name1 = $unique_id1.'.'.$file1->getClientOriginalExtension();

   $destinationPath1 = public_path('storage/employee/');
          
   $request->joining_letter->move(public_path('storage/employee/'),$name1);
   
   $path4 = "/storage/employee/$name1";
      }
      else{
         
         $path4=null; 
          
      }
            if($request->hasFile('other_document')){
    
   
   $file1 = $request->file('other_document');
   $unique_id1 = uniqid();
   $name1 = $unique_id1.'.'.$file1->getClientOriginalExtension();

   $destinationPath1 = public_path('storage/employee/');
          
   $request->other_document->move(public_path('storage/employee/'),$name1);
   
   $path5 = "/storage/employee/$name1";
      }
      else{
         
         $path5=null; 
          
      }
    
    $data['affiliate_id'] = $request->affiliate_id;
    $data['employee_id_virtual'] = $request->employee_id_virtual;
    $data['department'] = $request->department;
    $data['designation'] = $request->designation;
    $data['first_name'] = $request->first_name;
    $data['last_name'] = $request->last_name;
    $data['father_name'] = $request->father_name;
    $data['mother_name'] = $request->mother_name;
    $data['email'] = $request->email;
    $data['gender'] = $request->gender;
    $data['dob'] = $request->dob;
    $data['doj'] = $request->doj;
    $data['phone'] = $request->phone;
    $data['emergency_contact'] = $request->emergency_contact;
    $data['marital_status'] = $request->marital_status;
    if($path1){
    $data['photo'] = $path1;
    }
    $data['address'] = $request->address;
    $data['permanent_address'] = $request->permanent_address;
    $data['qualification'] = $request->qualification;
    $data['work_experience'] = $request->work_experience;
    $data['notes'] = $request->notes;
    $data['epf_no'] = $request->epf_no;
    $data['epf_no'] = $request->epf_no;
    $data['basic_salary'] = $request->basic_salary;
    $data['contract_type'] = $request->contract_type;
    $data['work_shift'] = $request->work_shift;
    $data['work_location'] = $request->work_location;
    $data['account_title'] = $request->account_title;
    $data['ac_no'] = $request->ac_no;
    $data['bank_name'] = $request->bank_name;
    $data['ifsc_code'] = $request->ifsc_code;
    $data['branch_name'] = $request->branch_name;
    $data['fb_url'] = $request->fb_url;
    $data['twt_url'] = $request->twt_url;
    $data['linked_url'] = $request->linked_url;
    $data['insta_url'] = $request->insta_url;
    $data['resume'] = $path2;
    $data['resignation_letter'] = $path3;
    $data['joining_letter'] = $path4;
    $data['other_document'] = $path5;
    
    if($data){
        
        // Update the database record
$result = DB::table('app_program_affiliate_employee')->insert($data);

    
    return response()->json([
      'data' => $result,
      'success' => 'success'
  ]);
        
    }else{
        
        
    }
    
    
    
    
}

public function update_employee_document(Request $request){
    
    
    $id=$request->id;
    
      
       $path2=""; 
       $path3=""; 
       $path4=""; 
       $path5=""; 

    $data = array();
    
   
      
      if($request->hasFile('resume')){
    
   
   $file1 = $request->file('resume');
   $unique_id1 = uniqid();
   $name1 = $unique_id1.'.'.$file1->getClientOriginalExtension();

   $destinationPath1 = public_path('storage/employee/');
          
   $request->resume->move(public_path('storage/employee/'),$name1);
   
   $path2 = "/storage/employee/$name1";
      }
      else{
         
         
          
      }
      
            if($request->hasFile('resignation_letter')){
    
   
   $file1 = $request->file('resignation_letter');
   $unique_id1 = uniqid();
   $name1 = $unique_id1.'.'.$file1->getClientOriginalExtension();

   $destinationPath1 = public_path('storage/employee/');
          
   $request->resignation_letter->move(public_path('storage/employee/'),$name1);
   
   $path3 = "/storage/employee/$name1";
      }
      else{
         
        
          
      }
      
            if($request->hasFile('joining_letter')){
    
   
   $file1 = $request->file('joining_letter');
   $unique_id1 = uniqid();
   $name1 = $unique_id1.'.'.$file1->getClientOriginalExtension();

   $destinationPath1 = public_path('storage/employee/');
          
   $request->joining_letter->move(public_path('storage/employee/'),$name1);
   
   $path4 = "/storage/employee/$name1";
      }
      else{
         
        
          
      }
            if($request->hasFile('other_document')){
    
   
   $file1 = $request->file('other_document');
   $unique_id1 = uniqid();
   $name1 = $unique_id1.'.'.$file1->getClientOriginalExtension();

   $destinationPath1 = public_path('storage/employee/');
          
   $request->other_document->move(public_path('storage/employee/'),$name1);
   
   $path5 = "/storage/employee/$name1";
      }
      else{
         
         
          
      }
    
 
    $data['epf_no'] = $request->epf_no;
    $data['basic_salary'] = $request->basic_salary;
    $data['contract_type'] = $request->contract_type;
    $data['work_shift'] = $request->work_shift;
    $data['work_location'] = $request->work_location;
    $data['account_title'] = $request->account_title;
    $data['ac_no'] = $request->ac_no;
    $data['bank_name'] = $request->bank_name;
    $data['ifsc_code'] = $request->ifsc_code;
    $data['branch_name'] = $request->branch_name;
    $data['fb_url'] = $request->fb_url;
    $data['twt_url'] = $request->twt_url;
    $data['linked_url'] = $request->linked_url;
    $data['insta_url'] = $request->insta_url;
     if($path2){
    $data['resume'] = $path2;
     }
      if($path3){
    $data['resignation_letter'] = $path3;
      }
       if($path4){
    $data['joining_letter'] = $path4;
       }
        if($path5){
    $data['other_document'] = $path5;
        }
    
    if($data){
        
        // Update the database record
$result = DB::table('app_program_affiliate_employee')->where('id',$id)->update($data);

    
    return response()->json([
      'data' => $result,
      'success' => 'success'
  ]);
        
    }else{
        
        
    }
    
    
    
    
}

public function update_employee(Request $request){
    
    
    $id= $request->id;
    
       $path1=""; 
      

    $data = array();
    
      if($request->hasFile('photo')){
    
   
   $file1 = $request->file('photo');
   $unique_id1 = uniqid();
   $name1 = $unique_id1.'.'.$file1->getClientOriginalExtension();

   $destinationPath1 = public_path('storage/employee/');
          
   $request->photo->move(public_path('storage/employee/'),$name1);
   
   $path1 = "/storage/employee/$name1";
      }
      else{
         
         
          
      }
      
    
      
    
    
    $data['employee_id_virtual'] = $request->employee_id_virtual;
    $data['department'] = $request->department;
    $data['designation'] = $request->designation;
    $data['first_name'] = $request->first_name;
    $data['last_name'] = $request->last_name;
    $data['father_name'] = $request->father_name;
    $data['mother_name'] = $request->mother_name;
    $data['email'] = $request->email;
    $data['gender'] = $request->gender;
    $data['dob'] = $request->dob;
    $data['doj'] = $request->doj;
    $data['phone'] = $request->phone;
    $data['emergency_contact'] = $request->emergency_contact;
    $data['marital_status'] = $request->marital_status;
    if($path1){
    $data['photo'] = $path1;
    }
    $data['address'] = $request->address;
    $data['permanent_address'] = $request->permanent_address;
    $data['qualification'] = $request->qualification;
    $data['work_experience'] = $request->work_experience;
    $data['notes'] = $request->notes;
    
    
   
    
    if($data){
        
        // Update the database record
$result = DB::table('app_program_affiliate_employee')->where('id',$id)->update($data);

    
    return response()->json([
      'data' => $result,
      'success' => 'success'
  ]);
        
    }else{
        
        
    }
    
    
    
    
}


public function view_employee_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $department = $request->department;
    $designation = $request->designation;

    $query = DB::table('app_program_affiliate_employee')
        ->where('affiliate_id', $affiliate_id)
         ->where('delete_status','=','0');

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('first_name', 'like', '%' . $search . '%')
              ->orWhere('email', 'like', '%' . $search . '%')
              ->orWhere('phone', 'like', '%' . $search . '%');
        });
    }

    

    if ($department) {
        $query->where('department', $department);
    } 
    if ($designation) {
        $query->where('designation', $designation);
    } 
    

    if ($from_date && $to_date) {
        $query->whereBetween('doj', [$from_date, $to_date]);
    } elseif ($from_date) {
    
        $query->where('doj', '=', $from_date);
    } elseif ($to_date) {
        $query->where('doj', '=', $to_date);
    }

  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}


public function edit_employee($id){
    

    
    $employee=DB::table('app_program_affiliate_employee')->where('id',$id)->first();
    
    return view('Admin.edit-employee',compact('employee'));
}

public function delete_employee(Request $request){
    
    $id = $request->deleted_id;
    
$employee = DB::table('app_program_affiliate_employee')
    ->where('id', $id)
    ->update(['delete_status' => '1']);

       return response()->json([
      'data' => '0',
      'success' => 'success'
  ]);
}

public function employee_list_for_attendance_api(Request $request){


   $currentDateTime = \Carbon\Carbon::now();
    $affiliate_id = $request->affiliate_id;
    $section = $request->section;
    $standard = $request->standard;
    $category = $request->category;
    $attendance_date = $request->attendance_date;
    $searchkeyword = $request->searchkeyword;
    $page = $request->page;
    $size = $request->size;
    $skip = ($page - 1) * $size;

$query = DB::table('app_program_affiliate_employee')
    ->leftJoin('app_program_present_employee', function($join) use ($currentDateTime) {
        $join->on('app_program_present_employee.employee_id', '=', 'app_program_affiliate_employee.id')
             ->whereDate('app_program_present_employee.attendance_date', '=', $currentDateTime);
    })
    ->select('app_program_affiliate_employee.*', 'app_program_present_employee.attendance_value')
    ->where('app_program_affiliate_employee.affiliate_id', '=', $affiliate_id)
    ->where('app_program_affiliate_employee.delete_status', '=', '0')
    ->orderBy('app_program_affiliate_employee.id', 'DESC');

       

    if (!empty($searchkeyword)) {
        $query->where(function ($query) use ($searchkeyword) {
            $query->where('app_program_affiliate_employee.name', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_affiliate_employee.phone', 'LIKE', '%' . $searchkeyword . '%')
                ->orWhere('app_program_affiliate_employee.email', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_affiliate_employee.department', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_affiliate_employee.designation', 'LIKE', $searchkeyword . '%');
        });
    }



    if (!empty($section) && $section != 'null') {
        
        $query->where('app_program_affiliate_employee.designation', $section);
    }

    if (!empty($standard) && $standard != 'null') {
        $query->where('app_program_affiliate_employee.department', $standard);
    }
    if (!empty($attendance_date) && $attendance_date != 'null') {
        $query->where('app_program_present_employee.attendance_date', $attendance_date);
    }
    
  

    $totalRecords = $query->count();
    $contacts = $query->skip($skip)->take($size)->get(); 
    
$present_student =DB::table('app_program_present_employee')
           ->join('app_program_affiliate_employee','app_program_affiliate_employee.id','app_program_present_employee.employee_id')
           ->select('app_program_present_employee.*','app_program_affiliate_employee.*')
->where('app_program_present_employee.affiliate_id',$affiliate_id)
->where('app_program_present_employee.attendance_value','=','Present')
->whereDate('app_program_present_employee.attendance_date',$currentDateTime)->count();


$absent_student =DB::table('app_program_present_employee')
           ->join('app_program_affiliate_employee','app_program_affiliate_employee.id','app_program_present_employee.employee_id')
           ->select('app_program_present_employee.*','app_program_affiliate_employee.*')
->where('app_program_present_employee.affiliate_id',$affiliate_id)
->where('app_program_present_employee.attendance_value','=','Absent')
->whereDate('app_program_present_employee.attendance_date',$currentDateTime)->count();


$late_student =DB::table('app_program_present_employee')
           ->join('app_program_affiliate_employee','app_program_affiliate_employee.id','app_program_present_employee.employee_id')
           ->select('app_program_present_employee.*','app_program_affiliate_employee.*')
->where('app_program_present_employee.affiliate_id',$affiliate_id)
->where('app_program_present_employee.attendance_value','=','Late')
->whereDate('app_program_present_employee.attendance_date',$currentDateTime)->count();


$halfday_student =DB::table('app_program_present_employee')
           ->join('app_program_affiliate_employee','app_program_affiliate_employee.id','app_program_present_employee.employee_id')
           ->select('app_program_present_employee.*','app_program_affiliate_employee.*')
->where('app_program_present_employee.affiliate_id',$affiliate_id)
->where('app_program_present_employee.attendance_value','=','Half Day')
->whereDate('app_program_present_employee.attendance_date',$currentDateTime)->count();




    return response()->json([
        'data' => $contacts,
        'total' => $totalRecords,
        'present_student' => $present_student,
        'absent_student' => $absent_student,
        'late_student' => $late_student,
        'halfday_student' => $halfday_student,
        'success' => 'success'
    ]);
}

public function mark_employee(Request $request) {
    $employee_ids = $request->employee_ids;
    $attendance_date = $request->attendance_date;
    $attendance_value = $request->attendance_value;

    $employee_array = explode(',', $employee_ids);
    
    $result = [];
    
    foreach($employee_array as $employee_id) {
        $data = [
            'attendance_value' => $attendance_value,
            'attendance_date' => $attendance_date,
            'affiliate_id' => $request->affiliate_id,
            'employee_id' => $employee_id,
        ];
        
        $existing_record = DB::table('app_program_present_employee')
            ->where('employee_id', $employee_id)
            ->where('attendance_date', $attendance_date)
            ->first();
        
        if($existing_record) {
            // Update the record if it exists
            $update_result = DB::table('app_program_present_employee')
                ->where('employee_id', $existing_record->employee_id)
                ->where('attendance_date', $existing_record->attendance_date)
                ->update(['attendance_value' => $attendance_value]);
                
            $result[] = [
                'employee_id' => $employee_id,
                'updated' => $update_result,
            ];
        } else {
            // Insert a new record if it does not exist
            $insert_result = DB::table('app_program_present_employee')->insert($data);
            $result[] = [
                'employee_id' => $employee_id,
                'inserted' => $insert_result,
            ];
        }
    }

    return response()->json([
        'data' => $result,
        'success' => 'success' 
    ]);
}



public function add_pdf_doc(Request $request){
    
    
    
    
        $path=""; 
        
        $data = array();
        if($request->hasFile('pdf_doc')){
        
        $file = $request->file('pdf_doc');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/students/pdf/');
        
        $request->pdf_doc->move(public_path('storage/students/pdf/'),$name);
        
        $path= "/storage/students/pdf/$name";
        }
        else{
        
        }
        
        
        $data['affiliate_id']  =$request->affiliate_id;
       
        $data['pdf_doc']  =$path;
        $data['standard']  =$request->standard;
        $data['section']  =$request->section;
        $data['subject']  =$request->subject;
        $data['description']  =$request->description;
        $data['doc_date']  =$request->doc_date;
        
          if($data){
         
         $update= DB::table('app_program_pdf_doc')->insert($data);
         

        return response()->json([
        'data' => '1',
        'success' => 'success'
        ]); 
         
     }
}

public function edit_pdf_doc(Request $request){
    
    
        
        $id = $request->id;
    
        $path=""; 
        
   
        if($request->hasFile('pdf_doc')){
        
        $file = $request->file('pdf_doc');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/students/pdf/');
        
        $request->pdf_doc->move(public_path('storage/students/pdf/'),$name);
        
        $path= "/storage/students/pdf/$name";
        }
        else{
        
        }
        
        $data = array();
        $data['affiliate_id']  =$request->affiliate_id;
    
        if($path === ""){
        }else{
        $data['pdf_doc']  =$path;
        }
        $data['description']  =$request->description;
        $data['standard']  =$request->standard;
        $data['subject']  =$request->subject;
        $data['section']  =$request->section;
        $data['doc_date']  =$request->doc_date;
        
          if($data){
         
         $update= DB::table('app_program_pdf_doc')->where('id',$id)->update($data);
         

        return response()->json([
        'data' => '1',
        'success' => 'success'
        ]); 
         
     }
}

public function delete_pdf_doc(Request $request){
    
    
        
        $id = $request->deleted_id;
    
       
        
    
          if($id){
         
         $update= DB::table('app_program_pdf_doc')->where('id',$id)->delete();
         

        return response()->json([
        'data' => '1',
        'success' => 'success'
        ]); 
         
     }
}


public function view_pdf_api(Request $request) {
    
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $standard = $request->class_type;
    $section = $request->section;
    $income_head = $request->income_head_search;

    $query = DB::table('app_program_pdf_doc')
        ->where('affiliate_id', $affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('description', 'like', '%' . $search . '%');
         
        });
    }

    if($standard){
        
        $query->where('standard',$standard);
    }
    
    if($section){
        
        $query->where('section',$section);
    }

    


  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);
    

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}

public function view_pdf_api_student(Request $request) {
    
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $standard = $request->class_type;
    $section = $request->section;
    $income_head = $request->income_head_search;

    $query = DB::table('app_program_pdf_doc')
        ->where('affiliate_id', $affiliate_id)
        ->where('standard', $standard)
        ->where('section', $section);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('description', 'like', '%' . $search . '%');
         
        });
    }

    

    


  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);
    

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}


public function auto_receipet_update(Request $request){
    
    
    $affiliate_id = $request->affiliate_id;
    
    $data = array();
    $data['series_no'] = $request->series_no;
    $data['auto_receipet'] = $request->auto_receipet;
    
    if($data){
        
         $update= DB::table('app_program_affiliate_account')->where('id',$affiliate_id)->update($data);
         

        return response()->json([
        'data' => '1',
        'success' => 'success'
        ]);
        
    }
}

public function add_picture(Request $request){
    $affiliate_id = $request->affiliate_id;
    $destinationPath = public_path('storage/homepage/gallary/');
    if (!file_exists($destinationPath)) {
        mkdir($destinationPath, 0777, true);
    }

    $uploadedCount = 0;

    // Handle multiple files if sent under 'pictures' or 'picture' array
    $files = [];
    if ($request->hasFile('pictures')) {
        $files = $request->file('pictures');
    } elseif ($request->hasFile('picture')) {
        $p = $request->file('picture');
        $files = is_array($p) ? $p : [$p];
    }

    foreach ($files as $file) {
        if ($file && $file->isValid()) {
            $unique_id = uniqid();
            $name = $unique_id . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $name);
            $path = "/storage/homepage/gallary/$name";

            DB::table('app_program_gallary')->insert([
                'affiliate_id' => $affiliate_id,
                'picture' => $path
            ]);
            $uploadedCount++;
        }
    }

    if ($uploadedCount > 0) {
        return response()->json([
            'data' => $uploadedCount,
            'success' => 'success',
            'message' => $uploadedCount . ' image(s) uploaded successfully.'
        ]);
    }

    return response()->json([
        'data' => 0,
        'success' => 'error',
        'message' => 'No valid image files found.'
    ], 400);
}


public function delete_picture(Request $request){
    $id = $request->deleted_id;
    if($id){
        $img = DB::table('app_program_gallary')->where('id',$id)->first();
        if ($img && !empty($img->picture)) {
            $filePath = public_path(ltrim($img->picture, '/'));
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }
        $update = DB::table('app_program_gallary')->where('id',$id)->delete();
        return response()->json([
            'data' => '1',
            'success' => 'success'
        ]); 
    }
}



public function upload_document_student(Request $request){
    
    
    
        $path=""; 
        
        $data = array();
        if($request->hasFile('pdf_doc')){
        
        $file = $request->file('pdf_doc');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$file->getClientOriginalExtension();
        
        $destinationPath= public_path('storage/students/pdf/');
        
        $request->pdf_doc->move(public_path('storage/students/pdf/'),$name);
        
        $path= "/storage/students/pdf/$name";
        }
        else{
        
        }
        
        
        $data['affiliate_id']  =$request->affiliate_id;
        $data['student_id']  =$request->student_id;
       
        $data['pdf_doc']  =$path;
        $data['file_size']  =$request->file_size;
        $data['description']  =$request->description;
        
          if($data){
         
         $update= DB::table('app_program_student_doc')->insert($data);
         

        return response()->json([
        'data' => '1',
        'success' => 'success'
        ]); 
         
     }
}


public function view_upload_doc_api(Request $request) {
    
    
    
    $affiliate_id = $request->affiliate_id;
    $student_id = $request->student_id;
    $search = $request->search;
 
    $income_head = $request->income_head_search;

    $query = DB::table('app_program_student_doc')
        ->where('affiliate_id', $affiliate_id)
        ->where('student_id', $student_id);
        

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('description', 'like', '%' . $search . '%');
         
        });
    }

    


  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);
    

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}


public function view_upload_doc_api_admin(Request $request) {
    
    
    
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
 
    $income_head = $request->income_head_search;

    $query = DB::table('app_program_student_doc')
            ->join('app_program_enquiries','app_program_enquiries.id','app_program_student_doc.student_id')
            ->select('app_program_student_doc.*','app_program_enquiries.name','app_program_enquiries.phone','app_program_enquiries.standard','app_program_enquiries.section')
        ->where('app_program_student_doc.affiliate_id', $affiliate_id);
        

    if ($search) {
        $query->where(function($q) use ($search) {
              $q->where('app_program_enquiries.name', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.phone', 'like', '%' . $search . '%')
                            ->orWhere('app_program_enquiries.section', 'like', '%' . $search . '%')

              ->orWhere('app_program_enquiries.standard', 'like', '%' . $search . '%');
         
        });
    }

    


  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);
    

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}



public function delete_upload_document_student(Request $request){
    
    
        
        $id = $request->deleted_id;
    
       
        
    
          if($id){
         
         $update= DB::table('app_program_student_doc')->where('id',$id)->delete();
         

        return response()->json([
        'data' => '1',
        'success' => 'success'
        ]); 
         
     }
}


public function add_remark_for_student(Request $request){
    

    $id = $request->id;
    
    $data = array();
    $data['affiliate_id'] = $request->affiliate_id;
    $data['student_remarks'] = $request->student_remarks;
    
    if($data){
        
          $update= DB::table('app_program_enquiries')->where('id',$id)->update($data);
         

        return response()->json([
        'data' => '1',
        'success' => 'success'
        ]); 
         
        
    }
    
}



public function updatezoom(Request $request)
{
  
  $affiliate_id = $request->affiliate_id;
  $existing_data = DB::table('affiliate_zoom_setting')->where('affiliate_id',$affiliate_id)->first();
  
        $data = array();
        
   $data['affiliate_id'] = $request->affiliate_id;
   $data['accountId'] = $request->accountId;
   $data['accountClientId'] = $request->accountClientId;
   $data['accountClientSecret'] = $request->accountClientSecret;
   $data['zoomId'] = $request->zoomId;
   $data['zoomSecret'] = $request->zoomSecret;
   
   


   if (!empty($existing_data)) {
     


      $update_data= DB::table('affiliate_zoom_setting')->where('affiliate_id',$request->affiliate_id)->update($data);
     
      return response()->json([
      'data' => $update_data,
      'success' => 'success'
  ]); 
    
  } else {
    
    
      $update_data= DB::table('affiliate_zoom_setting')->insert($data);
     
      return response()->json([
      'data' => $update_data,
      'success' => 'success'
  ]); 
     
  } 

}


public function add_payment_methods(Request $request){
    


    $existing = DB::table('app_program_affilate_payment')->where('affiliate_id',$request->affiliate_id)->first(); 
        $path=""; 
 
  
      if($request->hasFile('upi_qr')){
  
   $file = $request->file('upi_qr');
   $unique_id = uniqid();
   $name = $unique_id.'.'.$file->getClientOriginalExtension();

   $destinationPath= public_path('storage/homepage/payments/');
          
   $request->upi_qr->move(public_path('storage/homepage/payments/'),$name);
   
   $path= env('APP_URL') . "/storage/homepage/payments/$name";
}

  $data = array();
  $data['affiliate_id'] = $request->affiliate_id;
  $data['upi_id1'] = $request->upi_id1;
  $data['upi_id2'] = $request->upi_id2;
  if($request->hasFile('upi_qr')){
  $data['upi_qr'] = $path;
  
  }
  
  
  if($existing){
      
      
        $insert = DB::table('app_program_affilate_payment')->where('affiliate_id',$request->affiliate_id)->update($data);
         return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
  }else{
      
      
        $insert = DB::table('app_program_affilate_payment')->where('affiliate_id',$request->affiliate_id)->insert($data);
         return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);  
  }

}


public function homework_detail($id){
    
    
    
    
    $student_detail = DB::table('app_program_enquiries')->where('id',$id)->first();
    
    return view('Admin.home_work',compact('student_detail'));
}
public function staffhomework_detail($id){
    
    
    
    
    $student_detail = DB::table('app_program_enquiries')->where('id',$id)->first();
    
    return view('Admin.teacher.home_work',compact('student_detail'));
}
public function branchhomework_detail($id){
    
    
    
    
    $student_detail = DB::table('app_program_enquiries')->where('id',$id)->first();
    
    return view('Admin.branch.home_work',compact('student_detail'));
}



public function student_homework_api(Request $request){



    $affiliate_id = $request->affiliate_id;
    $student_id = $request->student_id;
  
    $homework_date = $request->attendance_date;
    $homework_status = $request->attendance_value;
    $searchkeyword = $request->searchkeyword;
    $page = $request->page;
    $size = $request->size;
    $skip = ($page - 1) * $size;
    
  
  

    $query = DB::table('app_program_student_homework')
        ->where('affiliate_id', $affiliate_id)
        ->where('student_id', $student_id)
        ->orderBy('id', 'DESC');
        
   



   
    if (!empty($homework_date) && $homework_date != 'null') {
        $query->where('homework_date', $homework_date);
    }
    if (!empty($homework_status) && $homework_status != 'null') {
        $query->where('homework_status', $homework_status);
    }

    $totalRecords = $query->count();
    $contacts = $query->skip($skip)->take($size)->get(); 
    


    return response()->json([
        'data' => $contacts,
        'total' => $totalRecords,
        'success' => 'success'
    ]);
}



public function add_homework_student(Request $request){
    
   
    $currentDateTime = \Carbon\Carbon::now()->format('Y-m-d');
    
    $existing_data = DB::table('app_program_student_homework')->where('student_id',$request->student_id)->where('homework_date',$currentDateTime)->first();
    

    
    $data= array();
    
    $data['affiliate_id'] = $request->affiliate_id;
    $data['student_id'] = $request->student_id;
    $data['homework_status'] = $request->homework_status;
    $data['homework_date'] = $currentDateTime;
    $data['notes'] = $request->notes;
    
    
    if(empty($existing_data)){
        
        $insert = DB::table('app_program_student_homework')->insert($data);
         return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
    }
}



public function add_reason_attendance(Request $request){
    
   
    $currentDateTime = \Carbon\Carbon::now()->format('Y-m-d');
    $student_id = $request->student_id;
    $reason = $request->reason;
    
    
    
    $data= DB::table('app_program_present_student')->where('student_id',$student_id)->where('attendance_date',$currentDateTime)->first();

    if($data){
        
        $update_reason = DB::table('app_program_present_student')
        ->where('student_id',$student_id)
        ->where('attendance_date',$currentDateTime) 
        ->update(['reason'=>$reason]);
        
        return response()->json([
        'data' => '1',
        'success' => 'success'
        ]);
        
    }
}


public function add_book_list(Request $request){
    
    
    $data= array();
    
    $data['affiliate_id'] = $request->affiliate_id;
    $data['title'] = $request->title;
    $data['description'] = $request->description;
    $data['book_no'] = $request->book_no;
    $data['isbn_no'] = $request->isbn_no;
    $data['publisher'] = $request->publisher;
    $data['author'] = $request->author;
    $data['subject'] = $request->subject;
    $data['rack_no'] = $request->rack_no;
    $data['qty'] = $request->qty;
    $data['available_qty'] = $request->qty;
    $data['price'] = $request->price;
    $data['post_date'] = $request->post_date;
    
      if($data){
        
        
         $insert_result = DB::table('app_program_books')->insert($data);
         

             return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
    }
    
}

public function edit_book_list(Request $request){
    
    $id = $request ->id;
    
    
    $data= array();
    
    $data['title'] = $request->title;
    $data['description'] = $request->description;
    $data['book_no'] = $request->book_no;
    $data['isbn_no'] = $request->isbn_no;
    $data['publisher'] = $request->publisher;
    $data['author'] = $request->author;
    $data['subject'] = $request->subject;
    $data['rack_no'] = $request->rack_no;
    $data['qty'] = $request->qty;
    $data['price'] = $request->price;
    $data['post_date'] = $request->post_date;
    
      if($data){
        
        
         $insert_result = DB::table('app_program_books')->where('id',$id)->update($data);
         

             return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
    }
    
}


  public function delete_book_list(Request $request){
     


     $id = $request->deleted_id;

  

   
 
   if (!empty($id)) {
     

   $list= DB::table('app_program_books')->where('id',$id)->delete();
  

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
 
 
 public function booklist_status(Request $request){
    
   
    $indexing_course=$request->status;
    $id=$request->id;
     $update_data=DB::table('app_program_books')->where('id',$id)->update(['avl_status' => $indexing_course]); 
    
                   return response()->json([
      'data' => '1',
      'success' => 'success'
  ]); 
}


public function view_books_api(Request $request) {
    

    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $call_type = $request->call_type;
    

    $query = DB::table('app_program_books')
        ->where('affiliate_id', $affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('title', 'like', '%' . $search . '%')
              ->orWhere('isbn_no', 'like', '%' . $search . '%');
        });
    }

    

    if ($call_type){

        $query->where('avl_status','=', $call_type);
    } 
    

    if ($from_date && $to_date) {
        $query->whereBetween('post_date', [$from_date, $to_date]);
    } elseif ($from_date) {
    
        $query->where('post_date', '=', $from_date);
    } elseif ($to_date) {
        $query->where('post_date', '=', $to_date);
    }

  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}


public function issue_books(Request $request){
    
    
    $student_id = $request->student_id;
    $book_id = $request->book_id;
    $issue_date = $request->issue_date;
    
    $book_details = Db::table('app_program_books')->where('id',$book_id)->first();
    
    $avl_qty = $book_details->available_qty;
     
     $avilable_qty = ($avl_qty -1);
     
     
     $data = array();
     
     $data['student_id'] = $student_id; 
     $data['book_id'] = $book_id; 
     $data['issue_date'] = $issue_date; 
     
     if($data){
         
         $insert= DB::table('app_program_issued_books')->insert($data);
         
         $update_qty = DB::table('app_program_books')->where('id',$book_id)->update(['available_qty'=>$avilable_qty]);
         
        return response()->json([
        'data' => '1',
        'success' => 'success'
        ]); 
         
     }
     

}

public function return_book(Request $request){
    
    
    $id = $request->id;
    $book_id = $request->book_id;
    $return_date = $request->return_date;
    
    $book_details = Db::table('app_program_books')->where('id',$book_id)->first();
    
    $avl_qty = $book_details->available_qty;
    $avilable_qty = ($avl_qty +1);
     
    
     
     if($return_date){
         
         $update= DB::table('app_program_issued_books')->where('id',$id)->update(['return_date'=>$return_date]);
         
         $update_qty = DB::table('app_program_books')->where('id',$book_id)->update(['available_qty'=>$avilable_qty]);
         
        return response()->json([
        'data' => '1',
        'success' => 'success'
        ]); 
         
     }
     

}


public function view_issued_books_api(Request $request) {
    
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $call_type = $request->call_type;

    $query = DB::table('app_program_issued_books')
             ->join('app_program_enquiries','app_program_enquiries.id','app_program_issued_books.student_id')
             ->join('app_program_books','app_program_books.id','app_program_issued_books.book_id')
             ->select('app_program_issued_books.*','app_program_enquiries.name','app_program_enquiries.phone','app_program_enquiries.admission_no','app_program_enquiries.library_card_no','app_program_books.title','app_program_books.author','app_program_books.subject','app_program_books.isbn_no')
             ->where('app_program_books.affiliate_id', $affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('app_program_enquiries.name', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.phone', 'like', '%' . $search . '%');
        });
    }

    

    if ($call_type) {
        $query->where('app_program_issued_books.return_status', $call_type);
    } 
    

    if ($from_date && $to_date) {
        $query->whereBetween('app_program_issued_books.issue_date', [$from_date, $to_date]);
    } elseif ($from_date) {
    
        $query->where('app_program_issued_books.issue_date', '=', $from_date);
    } elseif ($to_date) {
        $query->where('app_program_issued_books.issue_date', '=', $to_date);
    }

  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}


public function add_books_stock(Request $request){
    
    
    $branch_id = $request->branch_id;
    
    $data = array();
    
    $data['affiliate_id'] = $request->affiliate_id;
    $data['book_name'] = $request->book_name;
    $data['price'] = $request->price;
    $data['total_stock'] = $request->total_stock;
    $data['stock_left'] = $request->total_stock;
    if($branch_id){
        
        $data['branch_id'] = $branch_id;
    }
    
    
    if($data){
        
        $insert = DB::table('app_program_books_stock')->insert($data);
        
           return response()->json([
        'data' => '1',
        'success' => 'success'
        ]); 
         
        
    }
}
public function add_sold_books(Request $request){
    
    
  
    $book_detail = DB::table('app_program_books_stock')->where('id',$request->book_id)->first();
    
    $current_stock =  $book_detail->stock_left;
    
    $updated_stock = $current_stock- 1;
   
    
    $data = array();
    
    $data['affiliate_id'] = $request->affiliate_id;
    $data['book_id'] = $request->book_id;
    $data['student_name'] = $request->student_name;
    $data['student_contact'] = $request->student_contact;
    $data['sold_date'] = $request->sold_date;
    $data['payment_mode'] = $request->payment_mode;
    $data['payment_method'] = $request->online_offline_payment_option;
    $data['transaction_id'] = $request->transaction_id;
    
    
    if($data){
        
        $insert = DB::table('app_program_sold_books')->insert($data);
        
        $update_stock = DB::table('app_program_books_stock')->where('id',$request->book_id)->update(['stock_left'=>$updated_stock]);
        
           return response()->json([
        'data' => '1',
        'success' => 'success'
        ]); 
         
        
    }
}
public function edit_books_stock(Request $request){
    
    $id = $request->id;
    
    $data = array();
    
    $data['affiliate_id'] = $request->affiliate_id;
    $data['book_name'] = $request->book_name;
    $data['price'] = $request->price;
    $data['total_stock'] = $request->total_stock;
    $data['stock_left'] = $request->stock_left;
    
    
    if($id){
        
        $insert = DB::table('app_program_books_stock')->where('id',$id)->update($data);
        
           return response()->json([
        'data' => '1',
        'success' => 'success'
        ]); 
         
        
    }
}

public function delete_books_stock(Request $request){
    
    $id = $request->id;

    
    
    if($id){
        
        $insert = DB::table('app_program_books_stock')->where('id',$id)->delete();
        
           return response()->json([
        'data' => '1',
        'success' => 'success'
        ]); 
         
        
    }
}


public function view_books_stock_api(Request $request) {
    
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
        $branch_id = $request->branch_id;



    if($branch_id){
   
    $query = DB::table('app_program_books_stock')
        ->where('affiliate_id', $affiliate_id)
        ->where('branch_id', $branch_id);
        
    }else{
    $query = DB::table('app_program_books_stock')
        ->where('affiliate_id', $affiliate_id)
        ->whereNull('branch_id');
        
    }
 
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('book_name', 'like', '%' . $search . '%')
            ->orWhere('price', 'like', '%' . $search . '%');
        });
    }

    

    

    if($from_date && $to_date) {
        $query->whereBetween('created_at', [$from_date, $to_date]);
    }
    
    if (!empty($from_date) && !empty($to_date)) {
        $query->whereBetween('created_at', [$from_date, $to_date]);
    } elseif (!empty($from_date)) {
        $query->whereDate('created_at', '>=', $from_date);
    } elseif (!empty($to_date)) {
        $query->whereDate('dacreated_atte', '<=', $to_date);
    }
    

  

    $enquiries = $query->orderBy('id', 'desc')->paginate(5);
    

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}

public function view_sold_books_api(Request $request) {
    
    $affiliate_id = $request->affiliate_id;
    $branch_id = $request->branch_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;

   
   if($branch_id){
    $query = DB::table('app_program_sold_books')
           ->join('app_program_books_stock','app_program_books_stock.id','app_program_sold_books.book_id')
           ->select('app_program_books_stock.book_name','app_program_books_stock.price','app_program_sold_books.*')
        ->where('app_program_sold_books.affiliate_id', $affiliate_id)
        ->where('app_program_books_stock.branch_id', $branch_id);
   }else{
    $query = DB::table('app_program_sold_books')
           ->join('app_program_books_stock','app_program_books_stock.id','app_program_sold_books.book_id')
           ->select('app_program_books_stock.book_name','app_program_books_stock.price','app_program_sold_books.*')
        ->where('app_program_sold_books.affiliate_id', $affiliate_id)
        ->whereNull('app_program_books_stock.branch_id');
        
   }
 
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('app_program_books_stock.book_name', 'like', '%' . $search . '%')
            ->orWhere('app_program_books_stock.price', 'like', '%' . $search . '%')
            ->orWhere('app_program_sold_books.student_name', 'like', '%' . $search . '%')
            ->orWhere('app_program_sold_books.student_contact', 'like', '%' . $search . '%');
        });
    }

    

    


  

    $enquiries = $query->orderBy('app_program_sold_books.id', 'desc')->paginate(5);
    

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}


public function book_receipet(Request $request){
    
  
    
    $id = $request->id;
    
         $adminlogin=DB::table('app_program_affiliate_account')->first();

    
     $invoice = DB::table('app_program_sold_books')
           ->join('app_program_books_stock','app_program_books_stock.id','app_program_sold_books.book_id')
           ->select('app_program_books_stock.book_name','app_program_books_stock.price','app_program_sold_books.*')
        ->where('app_program_sold_books.id', $id)->first();
        
    
    
    return view('Admin.book_receipet',compact('invoice','adminlogin'));
}

public function getmenu_dynamic(Request $request) {
    $affiliateId = "21"; // Get logged-in user's affiliate ID

    $menus = DB::select("
    SELECT 
        m.id as menu_id, m.title as menu_title, m.icon as icons,m.url as menu_url,
        s.id as sub_menu_id, s.title as sub_menu_title,s.url as sub_menu_url, s.icon as icon
    FROM app_program_menu m
    JOIN app_program_menu_role r ON m.title = r.column_name
    LEFT JOIN app_program_submenu s ON m.id = s.menu_id
    WHERE r.affiliate_id = ? 
    AND r.status = 1 
    AND m.status = 1
    ORDER BY m.id ASC
", [$affiliateId]);


    $formattedMenus = [];

    foreach ($menus as $menu) {
        if (!isset($formattedMenus[$menu->menu_id])) {
            $formattedMenus[$menu->menu_id] = [
                'id' => $menu->menu_id,
                'title' => $menu->menu_title,
                'icon' => $menu->icons,
                
                'url' => $menu->menu_url,
                'submenu' => []
            ];
        }

        // Add submenu only if it exists
        if (!is_null($menu->sub_menu_id)) {
            $formattedMenus[$menu->menu_id]['submenu'][] = [
                'id' => $menu->sub_menu_id,
                'title' => $menu->sub_menu_title,
                'sub_menu_url' => $menu->sub_menu_url,
                'icon' => $menu->icon
            ];
        }
    }

    return response()->json([
        'success' => 1,
        'data' => array_values($formattedMenus)
    ]);
}




public function biometric_attendance($id){
    
    // Your device serial number to filter by (can also get from $request)
    $affiliate_id = $id;
   $serial ='';
    if($affiliate_id == '1574'){
        
        $serial = 'AMDB24122800255';
    }else{
        
        $serial ='AMDB24122800701';
    }

    // Call the biometric API
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "http://122.164.126.65:82/api/v2/WebAPI/GetDeviceLogs?APIKey=211816042501&FromDate=2025-01-01&ToDate=2026-12-31");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        echo "Error: " . curl_error($ch);
        exit;
    }
    curl_close($ch);

    $decodedResponse = json_decode($response, true);

    if (!is_array($decodedResponse)) {
        // Return empty data if response invalid
        return view('Admin.biometric_attendance', ['response' => []]);
    }

    // Filter records to only those with given SerialNumber
    $decodedResponse = array_values(array_filter($decodedResponse, function ($rec) use ($serial) {
        return isset($rec['SerialNumber']) && $rec['SerialNumber'] === $serial;
    }));

    // Sort by LogDate descending
    usort($decodedResponse, function ($a, $b) {
        return strtotime($b['LogDate']) - strtotime($a['LogDate']);
    });

    // Collect unique employee codes from filtered data
    $employeeCodes = array_unique(array_column($decodedResponse, 'EmployeeCode'));

    // Fetch employee details from database (adjust table & field names as needed)
    $employees = DB::table('app_program_enquiries')
        ->whereIn('emp_code', $employeeCodes)
        ->get()
        ->keyBy('emp_code');

    // Merge API log data with employee data
    $finalData = [];
    foreach ($decodedResponse as $entry) {
        $code = $entry['EmployeeCode'];
        $emp = $employees[$code] ?? null;

        $finalData[] = [
            'employee_code' => $code,
            'name' => $emp->name ?? 'Unknown',
            'department' => $emp->department ?? '',
            'log_date' => $entry['LogDate'],
            'serial_number' => $entry['SerialNumber'],
            'punch_direction' => $entry['PunchDirection'],
            'temperature' => $entry['Temperature'],
            'temperature_state' => $entry['TemperatureState'],
        ];
    }

    // Send final data to view for display
    return view('Admin.biometric_attendance', [
        'response' => $finalData,
        'serial' => $serial // pass to view if needed
    ]);
}



public function biometricAttendanceData(Request $request, $id)
{
    // 1) Resolve affiliate + device serial
    $affiliate_id = $id;

    $serial = $affiliate_id == '1574'
        ? 'AMDB24122800255'
        : 'AMDB24122800701';

    // ✅ Get punch direction safely (in / out / empty)
    $punchdirection = strtolower(trim($request->input('punchdirection', '')));

    // 2) Date range
    $from = $request->input('from_date', '2026-01-01');
    $to   = $request->input('to_date', '2026-12-31');

    // 3) API URL
    $baseUrl = "http://122.164.126.65:82/api/v2/WebAPI/GetDeviceLogs";

    $params = [
        'APIKey'   => '211816042501',
        'FromDate' => $from,
        'ToDate'   => $to,
    ];

    $url = $baseUrl . '?' . http_build_query($params);

    // 4) cURL Call
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
    ]);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);

        return response()->json([
            'data'  => [],
            'error' => 'Biometric API error: ' . $error,
        ], 500);
    }

    curl_close($ch);

    // 5) Decode JSON
    $decodedResponse = json_decode($response, true);

    if (!is_array($decodedResponse)) {
        return response()->json([
            'data'  => [],
            'error' => 'Invalid biometric API response',
        ], 500);
    }

    // ✅ 6) Filter Serial + Punch Direction
    $decodedResponse = array_values(array_filter($decodedResponse, function ($rec) use ($serial, $punchdirection) {

        // Must have SerialNumber
        if (!isset($rec['SerialNumber'])) {
            return false;
        }

        // Match device serial
        if (trim($rec['SerialNumber']) !== $serial) {
            return false;
        }

        // Apply punch filter only if provided
        if (!empty($punchdirection)) {

            if (!isset($rec['PunchDirection'])) {
                return false;
            }

            $punch = strtolower(trim($rec['PunchDirection']));

            if ($punch !== $punchdirection) {
                return false;
            }
        }

        return true;
    }));

    // 7) Sort by latest
    usort($decodedResponse, function ($a, $b) {
        return strtotime($b['LogDate']) - strtotime($a['LogDate']);
    });

    // 8) Employee data
    $employeeCodes = array_unique(array_column($decodedResponse, 'EmployeeCode'));

    $employees = DB::table('app_program_enquiries')
        ->whereIn('emp_code', $employeeCodes)
        ->get()
        ->keyBy('emp_code');

    // 9) Final data
    $finalData = [];
    foreach ($decodedResponse as $entry) {
        $code = $entry['EmployeeCode'] ?? null;
        $emp  = $code ? ($employees[$code] ?? null) : null;

        $finalData[] = [
            'employee_code'     => $code,
            'name'              => $emp->name ?? 'Unknown',
            'department'        => $emp->department ?? '',
            'log_date'          => $entry['LogDate'] ?? '',
            'serial_number'     => $entry['SerialNumber'] ?? '',
            'punch_direction'   => $entry['PunchDirection'] ?? '',
            'temperature'       => $entry['Temperature'] ?? '',
            'temperature_state' => $entry['TemperatureState'] ?? '',
        ];
    }

    // 10) Response
    return response()->json([
        'data'      => $finalData,
        'from_date' => $from,
        'to_date'   => $to,
    ]);
}


// same core as biometricAttendanceData, just returning array
public function biometricAttendanceExportAjax(Request $request)
{
    $affiliate_id = $request->query('affiliate_id'); // ?affiliate_id=2792

    if (!$affiliate_id) {
        return response()->json([
            'data'  => [],
            'error' => 'affiliate_id is required',
        ], 400);
    }

    $serial = $affiliate_id == '1574'
        ? 'AMDB24122800255'
        : 'AMDB24122800701';

    $from = $request->input('from_date', '2025-01-01');
    $to   = $request->input('to_date', '2025-12-31');

    $baseUrl = "http://122.164.126.65:82/api/v2/WebAPI/GetDeviceLogs";
    $params = [
        'APIKey'   => '211816042501',
        'FromDate' => $from,
        'ToDate'   => $to,
    ];
    $url = $baseUrl . '?' . http_build_query($params);

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
    ]);
    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);

        return response()->json([
            'data'  => [],
            'error' => 'Biometric API error: ' . $error,
        ], 500);
    }
    curl_close($ch);

    $decodedResponse = json_decode($response, true);
    if (!is_array($decodedResponse)) {
        return response()->json([
            'data'  => [],
            'error' => 'Invalid biometric API response',
        ], 500);
    }

    $decodedResponse = array_values(array_filter($decodedResponse, function ($rec) use ($serial) {
        return isset($rec['SerialNumber']) && $rec['SerialNumber'] === $serial;
    }));

    usort($decodedResponse, function ($a, $b) {
        return strtotime($b['LogDate']) - strtotime($a['LogDate']);
    });

    $employeeCodes = array_unique(array_column($decodedResponse, 'EmployeeCode'));

    $employees = DB::table('app_program_enquiries')
        ->whereIn('emp_code', $employeeCodes)
        ->get()
        ->keyBy('emp_code');

    $finalData = [];
    foreach ($decodedResponse as $entry) {
        $code = $entry['EmployeeCode'] ?? null;
        $emp  = $code ? ($employees[$code] ?? null) : null;

        $finalData[] = [
            'employee_code'     => $code,
            'name'              => $emp->name ?? 'Unknown',
            'department'        => $emp->department ?? '',
            'log_date'          => $entry['LogDate'] ?? '',
            'serial_number'     => $entry['SerialNumber'] ?? '',
            'punch_direction'   => $entry['PunchDirection'] ?? '',
            'temperature'       => $entry['Temperature'] ?? '',
            'temperature_state' => $entry['TemperatureState'] ?? '',
        ];
    }

    return response()->json([
        'data'      => $finalData,
    ]);
}

public function add_offline_marks(Request $request){
    // Ensure extra columns exist safely
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('affiliate_offline_student_marks')) {
            \Illuminate\Support\Facades\Schema::table('affiliate_offline_student_marks', function (\Illuminate\Database\Schema\Blueprint $table) {
                if (!\Illuminate\Support\Facades\Schema::hasColumn('affiliate_offline_student_marks', 'section')) {
                    $table->string('section')->nullable();
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('affiliate_offline_student_marks', 'board_name')) {
                    $table->string('board_name')->nullable();
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('affiliate_offline_student_marks', 'examination_name')) {
                    $table->string('examination_name')->nullable();
                }
            });
        }
    } catch (\Exception $e) {}

    $standard = $request->standard ?? $request->class;
    $date_of_exam = $request->date_of_exam ?? $request->exam_date ?? now()->toDateString();
    $hasSection = \Illuminate\Support\Facades\Schema::hasColumn('affiliate_offline_student_marks', 'section');
    $hasBoard = \Illuminate\Support\Facades\Schema::hasColumn('affiliate_offline_student_marks', 'board_name');
    $hasExam = \Illuminate\Support\Facades\Schema::hasColumn('affiliate_offline_student_marks', 'examination_name');

    // Case 1: Dynamic subjects submitted as array
    if ($request->has('subject_name') && is_array($request->subject_name)) {
        foreach ($request->subject_name as $key => $sub) {
            if (!empty($sub)) {
                $row = [
                    'affiliate_id' => $request->affiliate_id,
                    'student_id' => $request->student_id,
                    'standard' => $standard,
                    'subject' => $sub,
                    'date_of_exam' => $date_of_exam,
                    'maximum_marks' => $request->max_mark[$key] ?? 100,
                    'obtained_marks' => $request->obmark[$key] ?? 0,
                ];
                if ($hasSection && $request->filled('section')) $row['section'] = $request->section;
                if ($hasBoard && $request->filled('board_name')) $row['board_name'] = $request->board_name;
                if ($hasExam && $request->filled('examination_name')) $row['examination_name'] = $request->examination_name;

                DB::table('affiliate_offline_student_marks')->insert($row);
            }
        }
        return response()->json(['data' => '1', 'success' => 'success']);
    }

    // Case 2: Single subject submission
    $data = [
        'affiliate_id' => $request->affiliate_id,
        'student_id' => $request->student_id,
        'standard' => $standard,
        'subject' => $request->subject,
        'date_of_exam' => $date_of_exam,
        'maximum_marks' => $request->maximum_marks,
        'obtained_marks' => $request->obtained_marks,
    ];
    if ($hasSection && $request->filled('section')) $data['section'] = $request->section;
    if ($hasBoard && $request->filled('board_name')) $data['board_name'] = $request->board_name;
    if ($hasExam && $request->filled('examination_name')) $data['examination_name'] = $request->examination_name;

    DB::table('affiliate_offline_student_marks')->insert($data);

    return response()->json(['data' => '1', 'success' => 'success']);
}

public function edit_student_offline_marks(Request $request){
    $id = $request->id;
    $hasSection = \Illuminate\Support\Facades\Schema::hasColumn('affiliate_offline_student_marks', 'section');
    $hasBoard = \Illuminate\Support\Facades\Schema::hasColumn('affiliate_offline_student_marks', 'board_name');
    $hasExam = \Illuminate\Support\Facades\Schema::hasColumn('affiliate_offline_student_marks', 'examination_name');

    $data = [
        'standard' => $request->standard ?? $request->class,
        'subject' => $request->subject,
        'date_of_exam' => $request->date_of_exam ?? $request->exam_date,
        'maximum_marks' => $request->maximum_marks,
        'obtained_marks' => $request->obtained_marks,
    ];
    if ($request->filled('student_id')) {
        $data['student_id'] = $request->student_id;
    }
    if ($hasSection && $request->has('section')) $data['section'] = $request->section;
    if ($hasBoard && $request->has('board_name')) $data['board_name'] = $request->board_name;
    if ($hasExam && $request->has('examination_name')) $data['examination_name'] = $request->examination_name;

    DB::table('affiliate_offline_student_marks')->where('id', $id)->update($data);

    return response()->json(['data' => '1', 'success' => 'success']);
}

public function delete_offline_marks(Request $request){
    $id = $request->id;

    if($id){
        DB::table('affiliate_offline_student_marks')->where('id', $id)->delete();
        return response()->json(['data' => '1', 'success' => 'success']);
    }
}

public function view_offline_marks_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $student_id = $request->student_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $standard = $request->standard ?? $request->class;
    $section = $request->section;
    $board_name = $request->board_name;
    $examination_name = $request->examination_name;
    $date_of_exam = $request->date_of_exam ?? $request->exam_date;
    $subject = $request->subject;

    $hasSection = \Illuminate\Support\Facades\Schema::hasColumn('affiliate_offline_student_marks', 'section');
    $hasBoard = \Illuminate\Support\Facades\Schema::hasColumn('affiliate_offline_student_marks', 'board_name');
    $hasExam = \Illuminate\Support\Facades\Schema::hasColumn('affiliate_offline_student_marks', 'examination_name');

    $query = DB::table('affiliate_offline_student_marks')
                ->join('app_program_enquiries','app_program_enquiries.id','affiliate_offline_student_marks.student_id')
                ->select(
                    'affiliate_offline_student_marks.*',
                    'app_program_enquiries.name',
                    'app_program_enquiries.roll_no',
                    'app_program_enquiries.section as enquiry_section',
                    'app_program_enquiries.standard as enquiry_standard'
                )
        ->where('affiliate_offline_student_marks.affiliate_id', $affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('app_program_enquiries.name', 'like', '%' . $search . '%')
            ->orWhere('app_program_enquiries.roll_no', 'like', '%' . $search . '%')
            ->orWhere('affiliate_offline_student_marks.standard', 'like', '%' . $search . '%')
            ->orWhere('affiliate_offline_student_marks.subject', 'like', '%' . $search . '%');
        });
    }

    if ($student_id) {
        $query->where('affiliate_offline_student_marks.student_id', $student_id);
    }

    if (!empty($standard)) {
        $query->where(function($q) use ($standard) {
            $q->where('affiliate_offline_student_marks.standard', $standard)
              ->orWhere('app_program_enquiries.standard', $standard);
        });
    }

    if (!empty($section)) {
        $query->where(function($q) use ($section, $hasSection) {
            $q->where('app_program_enquiries.section', $section);
            if ($hasSection) {
                $q->orWhere('affiliate_offline_student_marks.section', $section);
            }
        });
    }

    if (!empty($board_name) && $hasBoard) {
        $query->where('affiliate_offline_student_marks.board_name', $board_name);
    }

    if (!empty($examination_name) && $hasExam) {
        $query->where('affiliate_offline_student_marks.examination_name', $examination_name);
    }

    if (!empty($date_of_exam)) {
        $query->whereDate('affiliate_offline_student_marks.date_of_exam', $date_of_exam);
    }

    if (!empty($subject)) {
        $query->where('affiliate_offline_student_marks.subject', $subject);
    }

    if ($from_date && $to_date) {
        $query->whereBetween('affiliate_offline_student_marks.date_of_exam', [$from_date, $to_date]);
    } elseif (!empty($from_date)) {
        $query->whereDate('affiliate_offline_student_marks.date_of_exam', '>=', $from_date);
    } elseif (!empty($to_date)) {
        $query->whereDate('affiliate_offline_student_marks.date_of_exam', '<=', $to_date);
    }

    $enquiries = $query->orderBy('affiliate_offline_student_marks.id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}


public function upload_marks_file(Request $request) {
    $affiliate_id = $request->affiliate_id;

    if ($request->hasfile('file_upload')) {
        $files = $request->file('file_upload');
        $unique_id = uniqid();
        $name = $unique_id.'.'.$files->getClientOriginalExtension();
        $files->move(public_path('/storage/csv/'), $name);
        $path = public_path("/storage/csv/$name");

        $csvFile = fopen($path, 'r');
        $headers = fgetcsv($csvFile);
        $column_map = array_flip($headers);

        while (($line = fgetcsv($csvFile)) !== FALSE) {
            $student_id = $line[0];
            $standard = $line[2];
            $subject = $line[3];
            $date_of_exam = $line[4];
            $maximum_marks = $line[5];
            $obtained_marks = $line[6];

            if (!empty($obtained_marks)) {
                DB::table('affiliate_offline_student_marks')->insert([
                    'affiliate_id' => $affiliate_id,
                    'student_id' => $student_id,
                    'standard' => $standard,
                    'subject' => $subject,
                    'date_of_exam' => $date_of_exam,
                    'maximum_marks' => $maximum_marks,
                    'obtained_marks' => $obtained_marks
                ]);
            }
        }

        fclose($csvFile);

        return response()->json([
            'data' => '1',
            'success' => true,
            'message' => 'Marks uploaded successfully.'
        ]);

    } else {
        return response()->json([
            'success' => false,
            'message' => 'No file uploaded.'
        ], 400);
    }
}


// BATCHES


public function get_student_progress(Request $request) {
    
    
    
    $affiliate_id = $request->affiliate_id;
    $branch_id = $request->branch_id;
    $search = $request->search;
    $status = $request->status;
    
    if($branch_id){

 $query = DB::table('app_program_student_progress')
    ->join('app_program_student_subject_module', function ($join) {
        $join->on('app_program_student_subject_module.subject_id', '=', 'app_program_student_progress.subject_id')
             ->on('app_program_student_subject_module.id', '=', 'app_program_student_progress.module_id'); // Ensure proper matching
    })
    ->select('app_program_student_progress.*', 'app_program_student_subject_module.module_name')
    ->where('app_program_student_progress.affiliate_id', $affiliate_id)
    ->where('app_program_student_progress.branch_id', $branch_id)
    ->distinct(); 

    }else{
        
         $query = DB::table('app_program_student_progress')
    ->join('app_program_student_subject_module', function ($join) {
        $join->on('app_program_student_subject_module.subject_id', '=', 'app_program_student_progress.subject_id')
             ->on('app_program_student_subject_module.id', '=', 'app_program_student_progress.module_id'); // Ensure proper matching
    })
    ->select('app_program_student_progress.*', 'app_program_student_subject_module.module_name')
   ->where('app_program_student_progress.affiliate_id', $affiliate_id)
        ->whereNull('app_program_student_progress.branch_id')
    ->distinct(); 
      
    
        
    }
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('app_program_student_subject_module.module_name', 'like', '%' . $search . '%');
        });
    }

   

  
    if ($status != 'null' && $status != null) {
        $query->where('app_program_student_subject_module.progress_status', $status);
    }



    $enquiries = $query->orderBy('id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}



public function update_student_progress(Request $request){
    
    
    $id = $request->id;
    
    $data=array();
    
    $data['progress_status'] = $request->progress_status;
    $data['progress_percentage'] = $request->progress_percentage;
    
    if($id){
        
        
        $query = DB::table('app_program_student_progress')->where('id',$id)->update($data);
        
          return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
        
    }

    
    
}


public function view_batches_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $branch_id = $request->branch_id;
    $module_id = $request->module_id;
    $teacher_id = $request->teacher_id;
    $classroom_id = $request->classroom_id;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $start_time = $request->start_time;
    $end_time = $request->end_time;
    $search = $request->search;


    if($branch_id){
   
   
    $query =  DB::table('app_program_batches')
            ->leftJoin('app_program_student_class', 'app_program_batches.module_id', '=', 'app_program_student_class.id')
            ->leftJoin('app_program_admin_teacher', 'app_program_batches.teacher_id', '=', 'app_program_admin_teacher.id')
            ->leftJoin('app_program_class_room', 'app_program_batches.classroom_id', '=', 'app_program_class_room.id')
            ->select('app_program_batches.*', 'app_program_student_class.class_name as module', 'app_program_admin_teacher.name as teacher', 'app_program_class_room.room_no as classroom')
             ->where('app_program_batches.branch_id',$branch_id);
        
    }else{
    $query =  DB::table('app_program_batches')
            ->leftJoin('app_program_student_class', 'app_program_batches.module_id', '=', 'app_program_student_class.id')
            ->leftJoin('app_program_admin_teacher', 'app_program_batches.teacher_id', '=', 'app_program_admin_teacher.id')
            ->leftJoin('app_program_class_room', 'app_program_batches.classroom_id', '=', 'app_program_class_room.id')
            ->select('app_program_batches.*', 'app_program_student_class.class_name as module', 'app_program_admin_teacher.name as teacher', 'app_program_class_room.room_no as classroom')
             ->whereNull('app_program_batches.branch_id');
    }  

    if ($affiliate_id) {
        $query->where('app_program_batches.affiliate_id', $affiliate_id);
    }  


    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('app_program_batches.batch_name', 'like', '%' . $search . '%');
        });
    }
    
     if ($module_id) {
        $query->where('app_program_batches.module_id', $module_id);
    }
     if ($teacher_id) {
         
        $query->where('app_program_batches.teacher_id', $teacher_id);
    }
     if ($classroom_id) {
        $query->where('app_program_batches.classroom_id', $classroom_id);
    }
     if ($from_date) {
        $query->where('app_program_batches.from_date', $from_date);
    }
     if ($to_date) {
        $query->where('app_program_batches.to_date', $to_date);
    }
     if ($start_time) {
        $query->where('app_program_batches.start_time', $start_time);
    }
     if ($end_time) {
        $query->where('app_program_batches.end_time', $end_time);
    }



    $enquiries = $query->orderBy('app_program_batches.id', 'desc')->paginate(10);
  

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}

public function view_batches_student_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $branch_id = $request->branch_id;
    $module_id = $request->module_id;
    $student_id = $request->student_id;
    $classroom_id = $request->classroom_id;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $start_time = $request->start_time;
    $end_time = $request->end_time;
    $search = $request->search;

   
    $query =  DB::table('affiliate_batch_assign_students')
            ->join('app_program_batches', 'app_program_batches.id', '=', 'affiliate_batch_assign_students.batch_id')
            ->join('app_program_admin_teacher', 'app_program_batches.teacher_id', '=', 'app_program_admin_teacher.id')
            ->join('app_program_class_room', 'app_program_batches.classroom_id', '=', 'app_program_class_room.id')
            ->join('app_program_student_progress', 'app_program_student_progress.student_id', '=', 'affiliate_batch_assign_students.student_id')
            ->select('app_program_batches.*', 'app_program_admin_teacher.name as teacher', 'app_program_class_room.room_no as classroom')
             ->where('affiliate_batch_assign_students.student_id',$student_id);
        

// affiliate_batch_assign_students
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('app_program_batches.batch_name', 'like', '%' . $search . '%');
        });
    }
    
     if ($module_id) {
        $query->where('app_program_batches.module_id', $module_id);
    }
   
     if ($classroom_id) {
        $query->where('app_program_batches.classroom_id', $classroom_id);
    }
     if ($from_date) {
        $query->where('app_program_batches.from_date', $from_date);
    }
     if ($to_date) {
        $query->where('app_program_batches.to_date', $to_date);
    }
     if ($start_time) {
        $query->where('app_program_batches.start_time', $start_time);
    }
     if ($end_time) {
        $query->where('app_program_batches.end_time', $end_time);
    }



    $enquiries = $query->orderBy('app_program_batches.id', 'desc')->paginate(10);
  

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}


public function view_room_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $branch_id = $request->branch_id;
    $search = $request->search;

    if($branch_id){
    $query = DB::table('app_program_class_room')
        ->where('affiliate_id', $affiliate_id)
        ->where('branch_id',$branch_id);
        
    }else{
         $query = DB::table('app_program_class_room')
        ->where('affiliate_id', $affiliate_id)
        ->whereNull('branch_id');
        
    }

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('room_no', 'like', '%' . $search . '%');
        });
    }

    



    $enquiries = $query->orderBy('id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}




 public function add_rooms(Request $request){
      
      $branch_id = $request->branch_id;
 
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['room_no'] = $request->room_no;
       
       
        if($branch_id){
               $data['branch_id'] = $branch_id;
               
        }
            


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_class_room')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
 public function edit_rooms(Request $request){
      
      $id = $request->id;
 
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['room_no'] = $request->room_no;
       
    

      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_class_room')->where('id',$id)->update($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
  
 public function delete_rooms(Request $request){
      
      $id = $request->id;
 

    

      if (!empty($id)){
     

   $affiliate_news= DB::table('app_program_class_room')->where('id',$id)->delete();
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
  
   
 // Add Subject
 
 public function add_student_subject(Request $request){
     
            $branch_id = $request->branch_id;
            
            $data = array();
            $data['affiliate_id'] = $request->affiliate_id;
            $data['subject_name'] = $request->subject_name;
            if($branch_id){
                
               $data['branch_id'] = $request->branch_id; 
            }
            
                 if (!empty($data)) {
     

           $affiliate_news= DB::table('app_program_student_subject')->insert($data);
  

      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  }
  
 }
 
   public function edit_student_subject(Request $request){
     
     $id=$request->id;
     
       $data = array();
            $data['affiliate_id'] = $request->affiliate_id;
            $data['subject_name'] = $request->subject_name;
            
                 if (!empty($data)) {
     

           $affiliate_news= DB::table('app_program_student_subject')->where('id',$id)->update($data);
  

      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  }
  
 }

 
 public function student_subject_api(Request $request) {
    
    $affiliate_id = $request->affiliate_id;
    $branch_id = $request->branch_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;


    if($branch_id){
    $query = DB::table('app_program_student_subject')
        ->where('branch_id', $branch_id)
        ->where('affiliate_id', $affiliate_id);
    }else{
    $query = DB::table('app_program_student_subject')
        ->whereNull('branch_id')
        ->where('affiliate_id', $affiliate_id);
    }

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('subject_name', 'like', '%' . $search . '%');
        });
    }

    


  

    $enquiries = $query->orderBy('id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}

  public function student_subject_status(Request $request){
      
          $id=$request->id;
    $data=array();
    $data['subject_status']=$request->status;
    if(!empty($id)){
        
      $update=DB::table('app_program_student_subject')->where('id',$id)->update($data);  
      
       return response()->json([
            'data' => $update,
            'success' => 'success'
        ]); 
    }
    
  }
  
  
   
  public function delete_student_subject(Request $request){
    
     $id = $request->deleted_id;

  
   if (!empty($id)) {
     
     $delete_sub_module = DB::table('app_program_student_subject_module')->where('subject_id',$id)->delete();

    $list= DB::table('app_program_student_subject')->where('id',$id)->delete();
  
   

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

  
  // End Add Subject
  
  
//   Subject Module

 public function add_student_subject_module(Request $request){
     
     
            $branch_id = $request->branch_id;
            $data = array();
            $data['affiliate_id'] = $request->affiliate_id;
            $data['subject_id'] = $request->subject_id;
            $data['module_name'] = $request->module_name;
            
            if($branch_id){
                
               $data['branch_id'] = $request->branch_id; 
            }
            
                 if (!empty($data)) {
     

           $affiliate_news= DB::table('app_program_student_subject_module')->insert($data);
  

      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  }
  
 }
 
 
  public function student_subject_module_api(Request $request) {
    
    $affiliate_id = $request->affiliate_id;
    $branch_id = $request->branch_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;


   if ($branch_id) {
    $query = DB::table('app_program_student_subject_module')
        ->join('app_program_student_subject', 'app_program_student_subject_module.subject_id', '=', 'app_program_student_subject.id') 
        ->select('app_program_student_subject_module.*', 'app_program_student_subject.subject_name')
        ->where('app_program_student_subject_module.branch_id', $branch_id)
        ->where('app_program_student_subject_module.affiliate_id', $affiliate_id);
} else {
    $query = DB::table('app_program_student_subject_module')
        ->join('app_program_student_subject', 'app_program_student_subject_module.subject_id', '=', 'app_program_student_subject.id') 
        ->select('app_program_student_subject_module.*', 'app_program_student_subject.subject_name')
        ->whereNull('app_program_student_subject_module.branch_id')
        ->where('app_program_student_subject_module.affiliate_id', $affiliate_id);
}

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('app_program_student_subject_module.module_name', 'like', '%' . $search . '%')
             ->orWhere('app_program_student_subject.subject_name', 'like', '%' . $search . '%');
        });
    }

    


  

    $enquiries = $query->orderBy('app_program_student_subject_module.id', 'desc')->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}

  public function edit_student_subject_module(Request $request){
     
            $id=$request->id;
     
            $data = array();
            $data['affiliate_id'] = $request->affiliate_id;
            $data['subject_id'] = $request->subject_id;
            $data['module_name'] = $request->module_name;
            
                 if (!empty($data)) {
     

           $affiliate_news= DB::table('app_program_student_subject_module')->where('id',$id)->update($data);
  

      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  }
  
 }
 
  public function add_admission_getModule(Request $request){
      
          $id=$request->subject_id;
  
    if(!empty($id)){
        
      $data=DB::table('app_program_student_subject_module')->where('subject_id',$id)->get();  
      
       return response()->json([
            'data' => $data,
            'success' => 'success'
        ]); 
    }
    
  }
  public function student_subject_module_status(Request $request){
      
          $id=$request->id;
    $data=array();
    $data['module_status']=$request->status;
    if(!empty($id)){
        
      $update=DB::table('app_program_student_subject_module')->where('id',$id)->update($data);  
      
       return response()->json([
            'data' => $update,
            'success' => 'success'
        ]); 
    }
    
  }
  
  
    public function delete_student_subject_module(Request $request){
    
     $id = $request->deleted_id;

  
   if (!empty($id)) {
     

   $list= DB::table('app_program_student_subject_module')->where('id',$id)->delete();
  
   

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


public function getAllstudentforbatches(Request $request) {
    $affiliate_id = $request->input('affiliate_id');
    $branch_id = $request->input('branch_id');
    $module_id = $request->input('module_id');
    

    
        
    $module_details = DB::table('app_program_student_class')->where('id',$module_id)->where('affiliate_id',$affiliate_id)->first();
     $standard = $module_details->class_name;

   

$query = DB::table('app_program_enquiries')
   
    ->where('app_program_enquiries.is_admission', '=', '1')
        ->where('app_program_enquiries.upgrade_status', '=', '0')

    ->where('app_program_enquiries.status', '=', 'DONE')
    ->where('app_program_enquiries.delete_status', '=', '0')
    ->where('app_program_enquiries.affiliate_id', $affiliate_id)
     ->where('app_program_enquiries.standard', $standard);




   

  

    // Fetch paginated results
   $enquiries = $query->orderBy('id', 'desc')->get();

    return response()->json([
        'data' => $enquiries,
        'success' => 'success'
    ]);
}




public function assignbatchstudent(Request $request){
    
    $affiliate_id = $request->affiliate_id;
    $batch_id = $request->batch_id;
    $student_ids= $request->student_ids;
    
       $student_array = explode(',', $student_ids);
    
    $result = [];
    
      foreach($student_array as $student_id) {
        $data = [
            'batch_id' => $batch_id,
            'affiliate_id' => $affiliate_id,
            'student_id' => $student_id,
        ];
        
        $existing_record = DB::table('affiliate_batch_assign_students')
            ->where('student_id', $student_id)
            ->where('batch_id', $batch_id)
            ->first();
        
        if($existing_record) {
            // Update the record if it exists
            $update_result = DB::table('affiliate_batch_assign_students')
                ->where('student_id', $existing_record->student_id)
                ->where('batch_id', $existing_record->batch_id)
                ->update($data);
                
            $result[] = [
                'student_id' => $student_id,
                'updated' => $update_result,
            ];
        } else {
            // Insert a new record if it does not exist
            $insert_result = DB::table('affiliate_batch_assign_students')->insert($data);
            $result[] = [
                'student_id' => $student_id,
                'inserted' => $insert_result,
            ];
        }
    }
   return response()->json([
        'data' => $result,
        'success' => 'success'
    ]);
    
}


public function student_for_marksheet(Request $request){
    


    $batch_id = $request->batch_id;
    $affiliate_id = $request->affiliate_id;
    
     $query = DB::table('affiliate_batch_assign_students')
    ->join('app_program_enquiries', 'app_program_enquiries.id', '=', 'affiliate_batch_assign_students.student_id')
    ->select(
        'affiliate_batch_assign_students.id',
        'app_program_enquiries.name',
        'app_program_enquiries.standard',
        'affiliate_batch_assign_students.internal_score',
        'affiliate_batch_assign_students.ratings',
        'affiliate_batch_assign_students.attendance'
    )
    ->where('app_program_enquiries.delete_status', '=', '0')
    ->where('affiliate_batch_assign_students.batch_id',$batch_id)
    ->orderBy('affiliate_batch_assign_students.id', 'desc')->get();
    
    return response()->json([
        'data' => $query,
        'success' => 'success'
    ]);
}

public function update_mark_batch_student(Request $request){
    $students = $request->input('students');

    foreach ($students as $student) {
        DB::table('affiliate_batch_assign_students')
            ->where('id', $student['id'])
            ->update([
                'internal_score' => $student['internal_score'],
                'ratings' => $student['ratings'],
                'attendance' => $student['attendance'],
                'updated_at' => now(), // Optional, if timestamps are managed
            ]);
    }

return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
    
    
    
}

public function staffGenerateamrksheet($batch_id = null){
    
    if (!$batch_id) {
        return redirect()->back()->with('error', 'Batch ID is required.');
    }
    $marks = DB::table('affiliate_batch_assign_students')
        ->join('app_program_enquiries', 'app_program_enquiries.id', '=', 'affiliate_batch_assign_students.student_id')
        ->select(
            'affiliate_batch_assign_students.id',
            'app_program_enquiries.name',
            'app_program_enquiries.standard',
            'affiliate_batch_assign_students.practical_score',
            'affiliate_batch_assign_students.grade'
        )
        ->where('app_program_enquiries.delete_status', '=', '0')
        ->where('affiliate_batch_assign_students.batch_id', $batch_id)
        ->orderByDesc('affiliate_batch_assign_students.id')
        ->get();

    $lastAssignedStudent = DB::table('affiliate_batch_assign_students')
        ->where('batch_id', $batch_id)
        ->orderByDesc('id')
        ->first();

    $date = $lastAssignedStudent->created_at ?? 'Not Available';

    $batch = DB::table('app_program_batches')
        ->join('app_program_admin_teacher', 'app_program_admin_teacher.id', '=', 'app_program_batches.teacher_id')
        ->select('app_program_batches.*', 'app_program_admin_teacher.name as teacher_name')
        ->where('app_program_batches.id', $batch_id)
        ->first();

    return view('Admin.teacher.batch_marksheet', compact('marks', 'batch', 'date'));
}

public function branchGenerateamrksheet($batch_id = null){
    
    if (!$batch_id) {
        return redirect()->back()->with('error', 'Batch ID is required.');
    }
    $marks = DB::table('affiliate_batch_assign_students')
        ->join('app_program_enquiries', 'app_program_enquiries.id', '=', 'affiliate_batch_assign_students.student_id')
        ->select(
            'affiliate_batch_assign_students.id',
            'app_program_enquiries.name',
            'app_program_enquiries.standard',
            'affiliate_batch_assign_students.practical_score',
            'affiliate_batch_assign_students.grade'
        )
        ->where('app_program_enquiries.delete_status', '=', '0')
        ->where('affiliate_batch_assign_students.batch_id', $batch_id)
        ->orderByDesc('affiliate_batch_assign_students.id')
        ->get();

    $lastAssignedStudent = DB::table('affiliate_batch_assign_students')
        ->where('batch_id', $batch_id)
        ->orderByDesc('id')
        ->first();

    $date = $lastAssignedStudent->created_at ?? 'Not Available';

    $batch = DB::table('app_program_batches')
        ->join('app_program_admin_teacher', 'app_program_admin_teacher.id', '=', 'app_program_batches.teacher_id')
        ->select('app_program_batches.*', 'app_program_admin_teacher.name as teacher_name')
        ->where('app_program_batches.id', $batch_id)
        ->first();

    return view('Admin.branch.batch_marksheet', compact('marks', 'batch', 'date'));
}

public function studentGenerateamrksheet($batch_id,$student_id){
    
  
    $marks = DB::table('affiliate_batch_assign_students')
        ->join('app_program_enquiries', 'app_program_enquiries.id', '=', 'affiliate_batch_assign_students.student_id')
        ->select(
            'affiliate_batch_assign_students.id',
            'app_program_enquiries.name',
            'app_program_enquiries.standard',
            'affiliate_batch_assign_students.practical_score',
            'affiliate_batch_assign_students.grade'
        )
        ->where('app_program_enquiries.delete_status', '=', '0')
        ->where('affiliate_batch_assign_students.batch_id', $batch_id)
        ->where('affiliate_batch_assign_students.student_id', $student_id)
        ->orderByDesc('affiliate_batch_assign_students.id')
        ->get();

    $lastAssignedStudent = DB::table('affiliate_batch_assign_students')
        ->where('batch_id', $batch_id)
        ->orderByDesc('id')
        ->first();

    $date = $lastAssignedStudent->created_at ?? 'Not Available';

    $batch = DB::table('app_program_batches')
        ->join('app_program_admin_teacher', 'app_program_admin_teacher.id', '=', 'app_program_batches.teacher_id')
        ->select('app_program_batches.*', 'app_program_admin_teacher.name as teacher_name')
        ->where('app_program_batches.id', $batch_id)
        ->first();

    return view('Admin.teacher.batch_marksheet', compact('marks', 'batch', 'date'));
}

public function prepare_marks($student_id){
    

$student_detail = DB::table('app_program_enquiries')->where('id',$student_id)->first();

$course_detail = DB::table('app_program_student_subject')->where('id',$student_detail->subject_id)->first();

$subject_detail = DB::table('app_program_student_subject_module')->where('subject_id',$course_detail->id)->get();



return view('Admin.teacher.prepare_marksheet',compact('student_detail','course_detail','subject_detail'));
    
}


public function add_internal_marks(Request $request){
    
    
    
    $data = array();
    $data['affiliate_id'] = $request->affiliate_id;
    $data['student_id'] = $request->student_id;
    $data['course_id'] = $request->course_id;
    $data['subject_id'] = $request->subject_id;
    $data['max_marks'] = $request->max_marks;
    $data['obtain_marks'] = $request->obtain_marks;
    
    if($data){
        
        $insert = DB::table('student_internal_marks')->insert($data);
        
       
       return response()->json([
        'data' => '1',
        'success' => 'success'
    ]); 
    }
    
    
    
}

public function edit_internal_marks(Request $request){
    
    $id = $request->id;
    
    $data = array();
    $data['max_marks'] = $request->max_marks;
    $data['obtain_marks'] = $request->obtain_marks;
    
    if($data){
        
        $update = DB::table('student_internal_marks')->where('id',$id)->update($data);
        
       
       return response()->json([
        'data' => '1',
        'success' => 'success'
    ]); 
    }
    
    
    
}
public function delete_internal_marks(Request $request){
    
    $id = $request->id;
    
    
    if($id){
        
        $update = DB::table('student_internal_marks')->where('id',$id)->delete();
        
       
       return response()->json([
        'data' => '1',
        'success' => 'success'
    ]); 
    }
    
    
    
}




public function add_rating_marks(Request $request){
    
    
    
    $data = array();
    $data['affiliate_id'] = $request->affiliate_id;
    $data['student_id'] = $request->student_id;
    $data['course_id'] = $request->course_id;
    $data['subject_id'] = $request->subject_id;
    $data['ratings'] = $request->ratings;

    if($data){
        
        $insert = DB::table('student_subject_rating')->insert($data);
        
       
       return response()->json([
        'data' => '1',
        'success' => 'success'
    ]); 
    }
    
    
    
}

public function edit_rating_marks(Request $request){
    
    $id = $request->id;
    
    $data = array();
    $data['ratings'] = $request->ratings;

    if($data){
        
        $update = DB::table('student_subject_rating')->where('id',$id)->update($data);
        
       
       return response()->json([
        'data' => '1',
        'success' => 'success'
    ]); 
    }
    
    
    
}


public function delete_rating_marks(Request $request){
    
    $id = $request->id;
    
    
    if($id){
        
        $update = DB::table('student_subject_rating')->where('id',$id)->delete();
        
       
       return response()->json([
        'data' => '1',
        'success' => 'success'
    ]); 
    }
    
    
    
}


public function add_surprise_marks(Request $request){
    
    
    
    $data = array();
    $data['affiliate_id'] = $request->affiliate_id;
    $data['student_id'] = $request->student_id;
    $data['course_id'] = $request->course_id;
    $data['subject_id'] = $request->subject_id;
    $data['attendance'] = $request->attendance;

    if($data){
        
        $insert = DB::table('student_surprise_test_attendance')->insert($data);
        
       
       return response()->json([
        'data' => '1',
        'success' => 'success'
    ]); 
    }
    
    
    
}

public function edit_surprise_marks(Request $request){
    
    $id = $request->id;
    
    $data = array();
    $data['attendance'] = $request->attendance;

    if($data){
        
        $update = DB::table('student_surprise_test_attendance')->where('id',$id)->update($data);
        
       
       return response()->json([
        'data' => '1',
        'success' => 'success'
    ]); 
    }
    
    
    
}


public function delete_suprise_marks(Request $request){
    
    $id = $request->id;
    
    
    if($id){
        
        $update = DB::table('student_surprise_test_attendance')->where('id',$id)->delete();
        
       
       return response()->json([
        'data' => '1',
        'success' => 'success'
    ]); 
    }
    
    
    
}

public function generateMarksheet($student_id,$course_id){
    
    
$batches = DB::table('affiliate_batch_assign_students as abas')
    ->join('app_program_batches as apb', 'apb.id', '=', 'abas.batch_id')
    ->join('app_program_student_subject_module as apss', 'apss.id', '=', 'apb.module_id')  // Ensure course_id is passed correctly
    ->where('abas.student_id', $student_id)
    ->select('apb.id as batch_id', 'apb.batch_name', 'apss.module_name','abas.internal_score','abas.ratings','abas.attendance')  // Selecting batch details and module name
    ->get();


$attendanceDetails = [];

foreach ($batches as $batch) {
    // Get total classes for the batch (unique by date)
 $attendanceData = DB::table('app_program_batch_attendance')
    ->where('batch_id', $batch->batch_id)
    ->select('date')
    ->groupBy('date')
    ->get();


    $total_class = count($attendanceData);
   
    // Get total attended classes (unique by date for the student)
    $total_attend_class = DB::table('app_program_batch_attendance')
        ->where('batch_id', $batch->batch_id)
        ->where('student_id', $student_id)
        ->where('status', '=','Present')
        ->distinct('date')
        ->count();

    // Combine data for each batch
    $attendanceDetails[] = [
        'batch_id' => $batch->batch_id,
        'batch_name' => $batch->batch_name,
        'subject_name' => $batch->module_name,
        'total_classes' => $total_class,
        'total_attended_classes' => $total_attend_class,
        'internal_score' => $batch->internal_score,
        'ratings' => $batch->ratings,
        'attendance' => $batch->attendance
    ];
}

$internalDetails = DB::table('student_internal_marks')
                  ->join('app_program_student_subject_module','app_program_student_subject_module.id','student_internal_marks.subject_id')
                  ->select('app_program_student_subject_module.module_name as subject','student_internal_marks.*')
                  ->where('student_internal_marks.course_id',$course_id)->where('student_internal_marks.student_id',$student_id)->get();
                  
                  
                  
$ratingDetails = DB::table('student_subject_rating')
                  ->join('app_program_student_subject_module','app_program_student_subject_module.id','student_subject_rating.subject_id')
                  ->select('app_program_student_subject_module.module_name as subject','student_subject_rating.*')
                  ->where('student_subject_rating.course_id',$course_id)->where('student_subject_rating.student_id',$student_id)->get();


$testDetails = DB::table('student_surprise_test_attendance')
                  ->join('app_program_student_subject_module','app_program_student_subject_module.id','student_surprise_test_attendance.subject_id')
                  ->select('app_program_student_subject_module.module_name as subject','student_surprise_test_attendance.*')
                  ->where('student_surprise_test_attendance.course_id',$course_id)->where('student_surprise_test_attendance.student_id',$student_id)->get();




$studentDetails =DB::table('app_program_enquiries')->where('id',$student_id)->first();


return view('Admin.teacher.student_marksheets',compact('studentDetails','attendanceDetails','internalDetails','ratingDetails','testDetails'));


    
}


public function studentAttendanceadmin($student_id){
    
    
    
    return view('Admin.student_attendance',compact('student_id'));
}
public function studentAttendancestaff($student_id){
    
    
    
    return view('Admin.teacher.student_attendance',compact('student_id'));
}




public function partner_fee_overdue_crone_job(){
    // Get today's date

    
  $affiliate_id =''; 
$session_data=session()->get('admin_login');
        
        foreach($session_data as $sesdata ){
        $affiliate_id=$sesdata->id;
        }
        
                     $partner_details=DB::table('app_program_affiliate_account')->where('id',$affiliate_id)->first();

//$seven_days_ago = Carbon::now()->subDays(2)->toDateString();
$today = Carbon::now()->toDateString();
  $tomorrow = Carbon::now()->addDays(1)->toDateString();  
$day_after_tomorrow = Carbon::now()->addDays(2)->toDateString();

    $due_data = DB::table('app_program_enquiries')
        ->leftJoin('app_program_affiliate_fee', 'app_program_affiliate_fee.student_id', '=', 'app_program_enquiries.id')
        ->select(
            'app_program_enquiries.id',
            'app_program_enquiries.affiliate_id',
            'app_program_enquiries.name',
            'app_program_enquiries.phone',
            'app_program_enquiries.standard',
            'app_program_enquiries.next_due_date',
            DB::raw('(app_program_enquiries.total_fee - IFNULL(SUM(app_program_affiliate_fee.submited_fee), 0)) as dueFee')
        )
        ->where('app_program_enquiries.is_admission', '=', '1')
        ->where('app_program_enquiries.upgrade_status', '=', '0')
        ->where('app_program_enquiries.status', '=', 'DONE')
        ->where('app_program_enquiries.delete_status', '=', '0')
        ->whereNotNull('app_program_enquiries.next_due_date')
      ->where('app_program_enquiries.next_due_date', [$today])
        ->groupBy('app_program_enquiries.id', 'app_program_enquiries.total_fee', 'app_program_enquiries.next_due_date')
        ->having('dueFee', '>', 0) // Ensure due fee is greater than 0
        ->get();


    // Debugging: Check if data is fetched
    if ($due_data->isEmpty()) {
        \Log::info("No students found with due dates between $today and $seven_days_ahead");
    }
    

    // Loop through due students and send message
    foreach ($due_data as $student) {
        if (!empty($student->phone)) {
            $student_name = $student->name;
            $student_standard = $student->standard;
            $due_date_new = $student->next_due_date;
            $student_phone = $student->phone; // Add country code
            $days_remaining = Carbon::now()->diffInDays(Carbon::parse($student->next_due_date));

           

          $mobile = $student_phone;
          $var1 = ucwords(strtolower($student_name));
          $var2 = $student_standard;
          $var3 = $due_date_new;
          $var4 = $partner_details->business_name;
           
            $tempId ='68285217d6fc055031447722';
if ($affiliate_id == '1574') {
    // Logic specific to 1574
    $this->universalMessage($tempId, $mobile, $var1, $var2, $var3, $var4, '');
} elseif ($affiliate_id == '1819') {
    // Logic specific to 1819
    $this->universalMessage($tempId, $mobile, $var1, $var2, $var3, $var4, '');

}
else if($affiliate_id == '1470'){
               
               $this->universalMessage($tempId,$mobile, $var1, $var2, $var3,$var4,$var5);
           }
else if($affiliate_id == '2834'){
               
               
               
                 DB::table('app_program_enquiries') // replace with correct table name
            ->where('id', $student->id) // replace if needed
            ->update(['login_status' => '0']);
           }

        
        }
    }

    return response()->json([
        'success' => '1',
        'message' => 'Cron job executed successfully'
    ]);
}


// Get Today Birthday

public function getTodayBirthdays()
{
    $today = Carbon::today();
    $affiliate_ids = [1574, 1819,1470]; // Add more IDs as needed

    foreach ($affiliate_ids as $affiliate_id) {
        $partner_details = DB::table('app_program_affiliate_account')
            ->where('id', $affiliate_id)
            ->first();

        if (!$partner_details) {
            continue; // Skip if partner not found
        }

        $birthdays = DB::table('app_program_enquiries')
            ->where('affiliate_id', $affiliate_id)
            ->whereRaw("DATE_FORMAT(STR_TO_DATE(dob, '%Y-%m-%d'), '%m-%d') = ?", [$today->format('m-d')])
            ->get();

        // Loop through students with birthdays today
        foreach ($birthdays as $student) {
            if (!empty($student->phone)) {
                $student_name = $student->name;
                $student_phone = $student->phone;

                $mobile = $student_phone;
                $var1 = ucwords(strtolower($student_name));
                $var2 = $partner_details->business_name;
                $var3 = '';
                $var4 = '';
                $var5 = '';
                $tempId = '684aae5cd6fc0501d85b8373';

                $this->universalMessage($tempId, $mobile, $var1, $var2, $var3, $var4, $var5);
            }
        }
    }
}

// Get Today Birthday


function universalMessage($tempId,$mobile, $var1, $var2, $var3,$var4,$var5){
    $mobile = '91'.$mobile;
    $ch = curl_init();

    $postData = array(
        "template_id" => $tempId,
        "sender" => "MYCLED",
        "short_url" => "1", // 1 = On, 0 = Off
        "mobiles" => $mobile,
        "var1" => $var1,
        "var2" => $var2,
        "var3" => $var3,
        "var4" => $var4,
        "var5" => $var5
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

function universalMessagetostudent($tempId,$student_phone, $var1, $var2, $var3,$var4,$var5){
    $mobile = '91'.$mobile;
    $ch = curl_init();

    $postData = array(
        "template_id" => $tempId,
        "sender" => "MYCLED",
        "short_url" => "1", // 1 = On, 0 = Off
        "mobiles" => $mobile,
        "var1" => $var1,
        "var2" => $var2,
        "var3" => $var3,
        "var4" => $var4,
        "var5" => $var5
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


public function update_next_due_date(Request $request){
    $next_due_date = $request->next_due_date;
    $id = $request->student_id;

    if ($id) {
        DB::table('app_program_enquiries')
            ->where('id', $id)
            ->update(['next_due_date' => $next_due_date]);

        return response()->json([
            'data' => '1',
            'success' => 'success'
        ]);
    }

    return response()->json([
        'data' => '0',
        'error' => 'Invalid ID'
    ]);
}



public function add_inventory_item(Request $request)
    {
        $data = [
            'affiliate_id' => $request->affiliate_id,
            'item_id' => $request->item_id,
            'item_name' => $request->item_name,
            'category' => $request->category,
            'description' => $request->description,
            'quantity_available' => $request->quantity_available,
            'quantity_allotted' => $request->quantity_allotted,
            'quantity_remaining' => $request->quantity_available - $request->quantity_allotted,
            'issue_date' => $request->issue_date,
            'issued_to' => $request->issued_to,
            'issued_by' => $request->issued_by,
            'remarks' => $request->remarks,
            'avl_status' => $request->quantity_available - $request->quantity_allotted > 0 ? 1 : 0
        ];

        if ($data) {
            try {
                $insert_result = DB::table('app_program_inventory')->insert($data);
                return response()->json([
                    'data' => '1',
                    'success' => 'success'
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => 'error',
                    'message' => 'Failed to add item: ' . $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'success' => 'error',
            'message' => 'Invalid data'
        ], 400);
    }

    public function edit_inventory_item(Request $request)
    {
        $id = $request->id;

        $data = [
            'item_id' => $request->item_id,
            'item_name' => $request->item_name,
            'category' => $request->category,
            'description' => $request->description,
            'quantity_available' => $request->quantity_available,
            'quantity_allotted' => $request->quantity_allotted,
            'quantity_remaining' => $request->quantity_available - $request->quantity_allotted,
            'issue_date' => $request->issue_date,
            'issued_to' => $request->issued_to,
            'issued_by' => $request->issued_by,
            'remarks' => $request->remarks,
            'avl_status' => $request->quantity_available - $request->quantity_allotted > 0 ? 1 : 0
        ];

        if ($data && $id) {
            try {
                $update_result = DB::table('app_program_inventory')->where('id', $id)->update($data);
                return response()->json([
                    'data' => '1',
                    'success' => 'success'
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => 'error',
                    'message' => 'Failed to update item: ' . $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'success' => 'error',
            'message' => 'Invalid data or ID'
        ], 400);
    }

    public function delete_inventory_item(Request $request)
    {
        $id = $request->deleted_id;

        if (!empty($id)) {
            try {
                $delete_result = DB::table('app_program_inventory')->where('id', $id)->delete();
                return response()->json([
                    'data' => $delete_result,
                    'success' => 'success'
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => 'error',
                    'message' => 'Failed to delete item: ' . $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'success' => 'error',
            'message' => 'Invalid ID'
        ], 400);
    }

    public function view_inventory_api(Request $request)
    {
        $affiliate_id = $request->affiliate_id;
        $search = $request->search;
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $call_type = $request->call_type;
        $category = $request->category;
        $issued_to = $request->issued_to;

        $query = DB::table('app_program_inventory')
            ->where('affiliate_id', $affiliate_id);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('item_id', 'like', '%' . $search . '%')
                  ->orWhere('item_name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        if ($call_type !== null && $call_type !== 'Status') {
            if ($call_type === '1') {
                $query->where('avl_status', 1);
            } elseif ($call_type === '0') {
                $query->where('avl_status', 0);
            }
        }

        if ($category && $category !== 'Select Category') {
            $query->where('category', $category);
        }

        if ($issued_to && $issued_to !== 'Select Recipient') {
            $query->where('issued_to', $issued_to);
        }

        if ($from_date && $to_date) {
            $query->whereBetween('issue_date', [$from_date, $to_date]);
        } elseif ($from_date) {
            $query->where('issue_date', '=', $from_date);
        } elseif ($to_date) {
            $query->where('issue_date', '=', $to_date);
        }

        $enquiries = $query->orderBy('id', 'desc')->paginate(10);

        return response()->json([
            'data' => $enquiries->items(),
            'current_page' => $enquiries->currentPage(),
            'last_page' => $enquiries->lastPage(),
            'per_page' => $enquiries->perPage(),
            'total' => $enquiries->total(),
            'success' => 'success'
        ]);
    }


    public function add_inventory_category(Request $request)
{
    

    try {
        DB::table('inventory_categories')->insert([
            'affiliate_id' => $request->affiliate_id,
            'category_name' => $request->category_name,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        return response()->json([
            'data' => '1',
            'success' => 'success'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => 'error',
            'message' => 'Failed to add category: ' . $e->getMessage()
        ], 500);
    }
}

public function add_inventory_issued_to(Request $request)
{
    

    try {
        DB::table('inventory_issued_to')->insert([
            'affiliate_id' => $request->affiliate_id,
            'recipient_name' => $request->recipient_name,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        return response()->json([
            'data' => '1',
            'success' => 'success'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => 'error',
            'message' => 'Failed to add recipient: ' . $e->getMessage()
        ], 500);
    }
}


public function saveExcelFile(Request $request)
{
    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $affiliate_id = $request->input('affiliate_id');
        $fileName = 'inventory_list_' . $affiliate_id . '_' . time() . '.xlsx';
        $path = storage_path('app/public/' . $fileName);
        $file->move(storage_path('app/public'), $fileName);

        return response()->json(['data' => url('storage/' . $fileName)]);
    }

    return response()->json(['data' => null], 400);
}


public function update_admission_roll_format(Request $request){
    
    
    $id = $request->affiliate_id;
    
    $data= array();
    
    $data['admission_roll_format'] = $request->admission_roll_format;
    $data['adm_roll_format_update'] = '1';
    
    if($data){
        
          DB::table('app_program_affiliate_account')->where('id', $id)->update($data);
          
        return response()->json([
            'data' => '1',
            'success' => 'success'
        ]);
        
    }
    
    
}


// EMI Setup

public function student_fee_setup($id){
    
    
    $student_detail = DB::table('app_program_enquiries')->where('id',$id)->first();
    
    $emi_details='';
    
    if($student_detail->emi_status == '1'){
        
        
         $emi_details = DB::table('app_program_affiliate_fee')->where('student_id',$id)->get();
    }
    
    
    return view('Admin.student_fee_setup',compact('student_detail','emi_details'));
}
public function staff_student_fee_setup($id){
    
    
    $student_detail = DB::table('app_program_enquiries')->where('id',$id)->first();
    
    $emi_details='';
    
    if($student_detail->emi_status == '1'){
        
        
         $emi_details = DB::table('app_program_affiliate_fee')->where('student_id',$id)->get();
    }
    
    
    return view('Admin.teacher.student_fee_setup',compact('student_detail','emi_details'));
}

public function setup_student_fee(Request $request){
    
    
    $status = $request->fee_type;
    
    $id = $request->id;
    
    $data = array();
    
    $data['fee_type'] = $request->fee_type;
    $data['total_fee'] = $request->total_fee;
    if($status == 'EMI'){
        
      $data['emi_status'] = '1';  
    }else{
        
        $data['emi_status'] = '0';
    }
    
    if($id){
        
        $update = DB::table('app_program_enquiries')->where('id',$id)->update($data);
        
         return response()->json([
        'data' => '1',
       
        'success' => 'success'
    ]);
    }
}

public function store_emi_fee(Request $request){
    $studentId = $request->student_id;
    $affiliate_id = $request->affiliate_id;
    $dueDates = $request->input('due_date'); // changed from emi_due_date
    $amounts = $request->input('amount'); // changed from emi_amount
    $paid_status = $request->input('paid_status'); // changed from emi_amount
    $emiIds = $request->input('emi_id'); // remains same
    
    $total = array_sum($amounts);

    foreach ($dueDates as $index => $dueDate) {
        $data = [
            'student_id' => $studentId,
            'affiliate_id' => $affiliate_id,
            'due_date' => $dueDate,
            'paid_status' => $paid_status[$index] ?? 'unpaid',
            'submited_fee' => $amounts[$index],
        ];

        if (!empty($emiIds[$index])) {
            DB::table('app_program_affiliate_fee')->where('id', $emiIds[$index])->update($data);
            
            
    DB::table('app_program_enquiries')->where('id', $studentId)->update(['total_fee' => $total]);
            
        } else {
            DB::table('app_program_affiliate_fee')->insert($data);
        }
    }

    DB::table('app_program_enquiries')->where('id', $studentId)->update(['emi_status' => '1']);

    return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
}




public function delete_all_emi(Request $request){
    

    
    $student_id = $request->student_id;
    
    if($student_id){
        
        
          DB::table('app_program_affiliate_fee')->where('student_id', $student_id)->delete();
         DB::table('app_program_enquiries')->where('id', $student_id)->update(['emi_status' => '0']);
         
           return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
    }
}


public function student_submit_emi(Request $request){
    

    $id = $request->id;
    $staff_id = $request->staff_id;
    
    $data = array();
    
    $data['date'] = $request->date;
    $data['receipet_no'] = $request->receipet_no ?? '00000';
    $data['payment_mode'] = $request->payment_mode;
    $data['online_offline_payment_option'] = $request->online_offline_payment_option;
    $data['transaction_id'] = $request->transaction_id ?? '00000';
    if($staff_id){
        $data['staff_id'] = $request->staff_id;
    }
    $data['paid_status'] = 'Paid';
    
    
    if($id){
        
        
         DB::table('app_program_affiliate_fee')->where('id', $id)->update($data);
         
         return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
        
    }
}


public function getStudentemiFee($id){
    $fees = DB::table('app_program_affiliate_fee') // change to your table name
        ->where('student_id', $id)
        ->get();

    return response()->json($fees);
}


// Add Student Leave 

    public function add_student_leave_request(Request $request){
      
     $data = array();
        
        $data['affiliate_id'] = $request->affiliate_id;
        $data['student_id'] = $request->student_id;
        $data['apply_date'] = $request->apply_date;
        $data['leave_from'] = $request->leave_from;
        $data['leave_to'] = $request->leave_to;
        $data['leave_status'] = 'Pending';
        $data['reason'] = $request->reason;
     


   


      if (!empty($data)){
     

   $affiliate_news= DB::table('app_program_student_leave_request')->insert($data);
  


      return response()->json([
      'data' => $affiliate_news,
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
  
      
  }
  
  
public function edit_student_leave_request(Request $request)
{
    $data = [];

    $data['apply_date']   = $request->apply_date;
    $data['leave_from']   = $request->leave_from;
    $data['leave_to']     = $request->leave_to;
    $data['leave_status'] = $request->leave_status;
    $data['reason']       = $request->reason;

    if (!empty($data)) {

        // Update leave request
        DB::table('app_program_student_leave_request')
            ->where('id', $request->id)
            ->update($data);

        /* ✅ IF APPROVED → INSERT ATTENDANCE */
        if ($request->leave_status == 'Approved') {

            // Get student + affiliate
            $leave = DB::table('app_program_student_leave_request')
                ->where('id', $request->id)
                ->first();

            $start = \Carbon\Carbon::parse($leave->leave_from);
            $end   = \Carbon\Carbon::parse($leave->leave_to);

            while ($start <= $end) {

                // Prevent duplicate entry
                $exists = DB::table('app_program_present_student')
                    ->where('student_id', $leave->student_id)
                    ->where('attendance_date', $start->format('Y-m-d'))
                    ->exists();

                if (!$exists) {
                    DB::table('app_program_present_student')->insert([
                        'affiliate_id'     => $leave->affiliate_id,
                        'student_id'       => $leave->student_id,
                        'attendance_value' => 'Leave',
                        'attendance_date'  => $start->format('Y-m-d'),
                        'reason'           => $leave->reason,
                        'created_at'       => now(),
                        'updated_at'       => now(),
                    ]);
                }

                $start->addDay();
            }
        }

        return response()->json([
            'success' => 'success'
        ]);

    } else {
        return response()->json([
            'success' => 'error'
        ]);
    }
}

// Add Student Leave 



// batches 2

public function add_batches2(Request $request){
    try {
        $className = $request->standard;
        if (!$className && $request->module_id) {
            $mod = DB::table('app_program_student_class')->where('id', $request->module_id)->first();
            $className = $mod ? $mod->class_name : $request->module_id;
        }

        $sectionName = $request->section;
        if (!$sectionName && $request->section_id) {
            $sec = DB::table('app_program_student_section')->where('id', $request->section_id)->first();
            $sectionName = $sec ? ($sec->section ?? $sec->section_name ?? $sec->category ?? $sec->name ?? $request->section_id) : $request->section_id;
        }

        $staff_id = $request->teacher_id ?? $request->staff_id;
        $classroom = $request->classroom_name ?? $request->classroom;

        // Process weekly timetable schedule
        $rawSchedule = $request->schedule ?? [];
        $weekSchedule = [];
        $daysOrder = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
        $enabledDays = [];

        foreach ($daysOrder as $day) {
            $enabled = !empty($rawSchedule[$day]['enabled']);
            $start = $rawSchedule[$day]['start'] ?? '09:00';
            $end   = $rawSchedule[$day]['end']   ?? '11:00';
            $weekSchedule[$day] = [
                'enabled' => $enabled,
                'start'   => $start,
                'end'     => $end,
            ];
            if ($enabled) {
                $enabledDays[] = $day;
            }
        }
        $scheduleJson = json_encode($weekSchedule);

        $data = [
            'affiliate_id'  => $request->affiliate_id,
            'batch_name'    => $request->batch_name,
            'standard'      => $className,
            'staff_id'      => $staff_id,
            'active_status' => 1,
            'created_at'    => now(),
            'updated_at'    => now(),
        ];
        if (Schema::hasColumn('student_batches', 'section')) $data['section'] = $sectionName;
        if (Schema::hasColumn('student_batches', 'section_id')) $data['section_id'] = $request->section_id;
        if (Schema::hasColumn('student_batches', 'module_id')) $data['module_id'] = $request->module_id;
        if (Schema::hasColumn('student_batches', 'topic')) $data['topic'] = $request->topic;
        if (Schema::hasColumn('student_batches', 'classroom')) $data['classroom'] = $classroom;
        if (Schema::hasColumn('student_batches', 'classroom_name')) $data['classroom_name'] = $classroom;
        if (Schema::hasColumn('student_batches', 'from_date')) $data['from_date'] = $request->from_date;
        if (Schema::hasColumn('student_batches', 'to_date')) $data['to_date'] = $request->to_date;
        if (Schema::hasColumn('student_batches', 'schedule')) $data['schedule'] = $scheduleJson;
        if (Schema::hasColumn('student_batches', 'week_schedule')) $data['week_schedule'] = $scheduleJson;

        $batchId = DB::table('student_batches')->insertGetId($data);

        // Also sync to app_program_batches for timetable and master compatibility
        try {
            $classroomId = $request->classroom_id;
            if (!$classroomId && !empty($classroom)) {
                $existingRoom = DB::table('app_program_class_room')
                    ->where('affiliate_id', $request->affiliate_id)
                    ->where('room_no', $classroom)
                    ->first();
                if ($existingRoom) {
                    $classroomId = $existingRoom->id;
                } else {
                    $classroomId = DB::table('app_program_class_room')->insertGetId([
                        'affiliate_id' => $request->affiliate_id,
                        'room_no'      => $classroom,
                        'capacity'     => 30,
                        'created_at'   => now(),
                        'updated_at'   => now(),
                    ]);
                }
            }

            $firstEnabled = collect($weekSchedule)->firstWhere('enabled', true);
            $firstStart = $firstEnabled['start'] ?? '09:00';
            $firstEnd   = $firstEnabled['end']   ?? '11:00';

            $appBatchData = [
                'affiliate_id'  => $request->affiliate_id,
                'batch_name'    => $request->batch_name,
                'module_id'     => $request->module_id,
                'teacher_id'    => $staff_id,
                'classroom_id'  => $classroomId,
                'from_date'     => $request->from_date,
                'to_date'       => $request->to_date,
                'start_time'    => $firstStart,
                'end_time'      => $firstEnd,
                'days'          => implode(',', $enabledDays),
                'week_schedule' => $scheduleJson,
                'created_at'    => now(),
                'updated_at'    => now(),
            ];
            if (Schema::hasColumn('app_program_batches', 'topic')) {
                $appBatchData['topic'] = $request->topic;
            }
            if (Schema::hasColumn('app_program_batches', 'section_id')) {
                $appBatchData['section_id'] = $request->section_id;
            }
            DB::table('app_program_batches')->insert($appBatchData);
        } catch (\Exception $e) {
            // Optional sync error suppression
        }

        return response()->json([
            'data'    => '1',
            'success' => 'success',
            'message' => 'Batch created successfully!'
        ]);
    } catch (\Exception $ex) {
        return response()->json([
            'data'    => '0',
            'success' => 'error',
            'message' => $ex->getMessage()
        ], 500);
    }
}

public function edit_batches2(Request $request){
    $id = $request->id;
    if(!$id){
        return response()->json(['data' => '0', 'success' => 'error', 'message' => 'Batch ID required']);
    }

    try {
        $className = $request->standard;
        if (!$className && $request->module_id) {
            $mod = DB::table('app_program_student_class')->where('id', $request->module_id)->first();
            $className = $mod ? $mod->class_name : $request->module_id;
        }

        $sectionName = $request->section;
        if (!$sectionName && $request->section_id) {
            $sec = DB::table('app_program_student_section')->where('id', $request->section_id)->first();
            $sectionName = $sec ? ($sec->section ?? $sec->section_name ?? $sec->category ?? $sec->name ?? $request->section_id) : $request->section_id;
        }

        $staff_id = $request->teacher_id ?? $request->staff_id;
        $classroom = $request->classroom_name ?? $request->classroom;

        $rawSchedule = $request->schedule ?? [];
        $weekSchedule = [];
        $daysOrder = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
        $enabledDays = [];

        foreach ($daysOrder as $day) {
            $enabled = !empty($rawSchedule[$day]['enabled']);
            $start = $rawSchedule[$day]['start'] ?? '09:00';
            $end   = $rawSchedule[$day]['end']   ?? '11:00';
            $weekSchedule[$day] = [
                'enabled' => $enabled,
                'start'   => $start,
                'end'     => $end,
            ];
            if ($enabled) {
                $enabledDays[] = $day;
            }
        }
        $scheduleJson = json_encode($weekSchedule);

        $data = [
            'batch_name' => $request->batch_name,
            'updated_at' => now(),
        ];
        if ($className) $data['standard'] = $className;
        if ($staff_id) $data['staff_id'] = $staff_id;
        if (Schema::hasColumn('student_batches', 'section')) $data['section'] = $sectionName;
        if (Schema::hasColumn('student_batches', 'section_id') && $request->section_id) $data['section_id'] = $request->section_id;
        if (Schema::hasColumn('student_batches', 'module_id') && $request->module_id) $data['module_id'] = $request->module_id;
        if (Schema::hasColumn('student_batches', 'topic')) $data['topic'] = $request->topic;
        if (Schema::hasColumn('student_batches', 'classroom')) $data['classroom'] = $classroom;
        if (Schema::hasColumn('student_batches', 'from_date') && $request->from_date) $data['from_date'] = $request->from_date;
        if (Schema::hasColumn('student_batches', 'to_date') && $request->to_date) $data['to_date'] = $request->to_date;
        if (Schema::hasColumn('student_batches', 'schedule')) $data['schedule'] = $scheduleJson;
        if (Schema::hasColumn('student_batches', 'week_schedule')) $data['week_schedule'] = $scheduleJson;

        DB::table('student_batches')->where('id', $id)->update($data);

        return response()->json([
            'data'    => '1',
            'success' => 'success',
            'message' => 'Batch updated successfully!'
        ]);
    } catch (\Exception $ex) {
        return response()->json([
            'data'    => '0',
            'success' => 'error',
            'message' => $ex->getMessage()
        ], 500);
    }
}


public function delete_batches2(Request $request){
    
    $id = $request->id;

    
    if($id){
        
        
         DB::table('student_batches')->where('id',$id)->delete();
         
         return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
        
    }
    
}



public function view_admin_batch_api2(Request $request) {
    
    $affiliate_id = $request->affiliate_id;
    $branch_id = $request->branch_id;
    $staff_id = $request->staff_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $income_head = $request->income_head_search;
    
    
    $query = DB::table('student_batches')
     ->leftjoin('app_program_admin_teacher','app_program_admin_teacher.id','student_batches.staff_id')
                ->select('student_batches.*','app_program_admin_teacher.name as teacher_name')
        ->where('student_batches.affiliate_id', $affiliate_id);
 

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('student_batches.batch_name', 'like', '%' . $search . '%');
        });
    }

    

    

 if (!empty($from_date) && !empty($to_date)) {
    $query->whereBetween('student_batches.created_at', [$from_date . ' 00:00:00', $to_date . ' 23:59:59']);
} elseif (!empty($from_date)) {
    $query->whereDate('student_batches.created_at', '=', $from_date);
} elseif (!empty($to_date)) {
    $query->whereDate('student_batches.created_at', '=', $to_date);
}

    
  if($income_head) {
        $query->where('student_batches.standard', $income_head);
    }
  if($staff_id) {
        $query->where('student_batches.staff_id', $staff_id);
    }
  

    $enquiries = $query->orderBy('student_batches.id', 'desc')->paginate(10);
    

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}

public function view_student_batch_api2(Request $request) {
    
    $affiliate_id = $request->affiliate_id;
    $branch_id = $request->branch_id;
    $student_id = $request->student_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $income_head = $request->income_head_search;
    
    
    $query = DB::table('batch_assigned_student')
                ->join('student_batches','student_batches.id','batch_assigned_student.batch_id')
                ->select('student_batches.*','batch_assigned_student.student_id')
                ->where('batch_assigned_student.student_id', $student_id)
                ->where('student_batches.active_status','=','1')
                ->where('batch_assigned_student.student_status','=','1')
                ->where('student_batches.affiliate_id', $affiliate_id);
 

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('student_batches.batch_name', 'like', '%' . $search . '%');
        });
    }

    

    

 if (!empty($from_date) && !empty($to_date)) {
    $query->whereBetween('student_batches.created_at', [$from_date . ' 00:00:00', $to_date . ' 23:59:59']);
} elseif (!empty($from_date)) {
    $query->whereDate('student_batches.created_at', '=', $from_date);
} elseif (!empty($to_date)) {
    $query->whereDate('student_batches.created_at', '=', $to_date);
}

    
  if($income_head) {
        $query->where('student_batches.standard', $income_head);
    }
  

  

    $enquiries = $query->orderBy('student_batches.id', 'desc')->paginate(5);
    

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}


public function assign_studentbatches2($id){
    

    $batch_detail = DB::table('student_batches')->where('id',$id)->first();
    
    return view('Admin.assign_batch_to_student2',compact('batch_detail'));
}

public function staff_assign_studentbatches2($id){
    

    $batch_detail = DB::table('student_batches')->where('id',$id)->first();
    
    return view('Admin.teacher.assign_batch2_to_student',compact('batch_detail'));
}



public function student_for_batch_assign2(Request $request) {
    
    $affiliate_id = $request->input('affiliate_id');
    $batch_id = $request->input('batch_id');
  
    $standard = $request->input('income_head_search');
    $search = $request->input('search');
 

$query = DB::table('app_program_enquiries')
    ->leftJoin('batch_assigned_student', function($join) use ($batch_id) {
        $join->on('batch_assigned_student.student_id', '=', 'app_program_enquiries.id')
             ->where('batch_assigned_student.batch_id', '=', $batch_id);
    })
    ->select(
        'app_program_enquiries.*',
        DB::raw('CASE WHEN batch_assigned_student.student_id IS NOT NULL THEN "Assigned" ELSE "Not Assigned" END as assignment_status')
    )
    ->where('app_program_enquiries.is_admission', '=', '1')
    ->where('app_program_enquiries.upgrade_status', '=', '0')
    ->where('app_program_enquiries.status', '=', 'DONE')
    ->where('app_program_enquiries.delete_status', '=', '0')
    ->where('app_program_enquiries.affiliate_id', $affiliate_id)
    ->groupBy('app_program_enquiries.id');


    



    // Apply filters
    if (!empty($search) && ($search != 'undefined')) {
        $query->where(function($q) use ($search) {
            $q->where('app_program_enquiries.name', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.phone', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.admission_no', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.roll_no', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.standard', 'like', '%' . $search . '%');
        });
    }

    if (!empty($standard)) {
        $query->where('app_program_enquiries.standard', '=', $standard);
    }

  



    // Fetch paginated results
    $enquiries = $query->orderBy('id', 'desc')->paginate(10); 



    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}


public function student_for_batch2_attendance(Request $request) {
    
    $affiliate_id = $request->input('affiliate_id');
    $batch_id = $request->input('batch_id');
  
    $standard = $request->input('income_head_search');
    $search = $request->input('search');
 

$query = DB::table('app_program_enquiries')
    ->join('batch_assigned_student', function($join) use ($batch_id) {
        $join->on('batch_assigned_student.student_id', '=', 'app_program_enquiries.id')
             ->where('batch_assigned_student.batch_id', '=', $batch_id);
    })
    ->select(
        'app_program_enquiries.*',
        DB::raw('CASE WHEN batch_assigned_student.student_id IS NOT NULL THEN "Assigned" ELSE "Not Assigned" END as assignment_status')
    )
    ->where('app_program_enquiries.is_admission', '=', '1')
    ->where('app_program_enquiries.upgrade_status', '=', '0')
    ->where('app_program_enquiries.status', '=', 'DONE')
    ->where('app_program_enquiries.delete_status', '=', '0')
    ->where('app_program_enquiries.affiliate_id', $affiliate_id)
    ->groupBy('app_program_enquiries.id');


    



    // Apply filters
    if (!empty($search) && ($search != 'undefined')) {
        $query->where(function($q) use ($search) {
            $q->where('app_program_enquiries.name', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.phone', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.admission_no', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.roll_no', 'like', '%' . $search . '%')
              ->orWhere('app_program_enquiries.standard', 'like', '%' . $search . '%');
        });
    }

    if (!empty($standard)) {
        $query->where('app_program_enquiries.standard', '=', $standard);
    }

  



    // Fetch paginated results
    $enquiries = $query->orderBy('id', 'desc')->get(); 



    return response()->json([
        'data' => $enquiries,
      
    ]);
}





public function batch_assign_signle_to_student2(Request $request) {
    
    $student_ids = $request->student_ids;
    $affiliate_id = $request->affiliate_id;
    $batch_id = $request->batch_id;

    $student_array = explode(',', $student_ids);
    
    $result = [];
    
    foreach($student_array as $student_id) {
        $data = [
            'affiliate_id' => $request->affiliate_id,
            'batch_id' => $request->batch_id,
            'student_id' => $student_id,
        ];
        
        $existing_record = DB::table('batch_assigned_student')
            ->where('student_id', $student_id)
            ->where('batch_id', $request->batch_id)
            ->first();
        
        if($existing_record) {
            
        } else {
            // Insert a new record if it does not exist
            $insert_result = DB::table('batch_assigned_student')->insert($data);
            $result[] = [
                'student_id' => $student_id,
                'inserted' => $insert_result,
            ];
        }
    }

    return response()->json([
        'data' => $result,
        'success' => 'success'
    ]);
} 

public function batch_assign_to_student2(Request $request) {
    
    $student_ids = $request->input('student_ids'); // This is a comma-separated string
    $affiliate_id = $request->input('affiliate_id');
    $batch_id = $request->input('batch_id'); // This will be an array of batch IDs

    // Convert student_ids string to array
    $student_array = explode(',', $student_ids);

    $result = [];

    foreach ($student_array as $student_id) {
        
            $data = [
                'affiliate_id' => $affiliate_id,
                'batch_id' => $batch_id,
                'student_id' => $student_id,
            ];
            
            $existing_record = DB::table('batch_assigned_student')
                ->where('student_id', $student_id)
                ->where('batch_id', $batch_id)
                ->first();
            
            if (!$existing_record) {
                // Insert new record if it does not exist
                $insert_result = DB::table('batch_assigned_student')->insert($data);
                $result[] = [
                    'student_id' => $student_id,
                    'batch_id' => $batch_id,
                    'inserted' => $insert_result,
                ];
            }
        
    }

    return response()->json([
        'data' => $result,
        'success' => 'success'
    ]);
}



public function assign_staff_to_batch2(Request $request) {
    
    $staff_id = $request->staff_id;
    $id = $request->id;

   
    
    
        
   $updates = DB::table('student_batches')
    ->where('id', $id)
    ->update(['staff_id' => $staff_id]);

        
        


    return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
} 



  public function batch_update_status2(Request $request){
      
          $id=$request->id;
    $data=array();
    $data['active_status']=$request->status;
    if(!empty($id)){
        
      $update=DB::table('student_batches')->where('id',$id)->update($data);  
      
       return response()->json([
            'data' => $update,
            'success' => 'success'
        ]); 
    }
    
  }



public function page_for_batch2_attendance($id){
    

    $batch_detail = DB::table('student_batches')->where('id',$id)->first();
    
    return view('Admin.teacher.batch2_attendance',compact('batch_detail'));
}

public function view_all_batch2_attendance($id){
    

    $batch_detail = DB::table('student_batches')->where('id',$id)->first();
    
    return view('Admin.teacher.batch2_all_attendance',compact('batch_detail'));
}

public function studentview_all_batch2_attendance($id){
    

    $batch_detail = DB::table('student_batches')->where('id',$id)->first();
    
    return view('Admin.student.batch2_all_attendance',compact('batch_detail'));
}


public function submit_batch_attendance2(Request $request) {
    $student_ids = $request->student_ids;
    $attendance_date = $request->attendance_date;
    $attendance_value = $request->attendance_value;
    $batch_id = $request->batch_id;

    $student_array = explode(',', $student_ids);
    
    $result = [];
    
    foreach($student_array as $student_id) {
        $data = [
            'attendance_value' => $attendance_value,
            'attendance_date' => $attendance_date,
            'affiliate_id' => $request->affiliate_id,
            'batch_id' => $batch_id,
            'student_id' => $student_id,
        ];
        
        $existing_record = DB::table('student_batch_attendance')
            ->where('student_id', $student_id)
            ->where('batch_id', $batch_id)
            ->where('attendance_date', $attendance_date)
            ->first();
        
        if($existing_record) {
            // Update the record if it exists
            $update_result = DB::table('student_batch_attendance')
                ->where('student_id', $existing_record->student_id)
                ->where('batch_id', $existing_record->batch_id)
                ->where('attendance_date', $existing_record->attendance_date)
                ->update(['attendance_value' => $attendance_value]);
                
            $result[] = [
                'student_id' => $student_id,
                'updated' => $update_result,
            ];
        } else {
            // Insert a new record if it does not exist
            $insert_result = DB::table('student_batch_attendance')->insert($data);
            $result[] = [
                'student_id' => $student_id,
                'inserted' => $insert_result,
            ];
        }
    }

    return response()->json([
        'data' => $result,
        'success' => 'success'
    ]);
}



public function student_list_for_batch_attendance_details2(Request $request){


   $currentDateTime = \Carbon\Carbon::now();
    $affiliate_id = $request->affiliate_id;
    $branch_id = $request->branch_id;
    $student_id = $request->student_id;
    $section = $request->section;
    $standard = $request->standard;
    $attendance_date = $request->attendance_date;
    $attendance_value = $request->attendance_value;
    $searchkeyword = $request->searchkeyword;
    $page = $request->page;
    $size = $request->size;
    $skip = ($page - 1) * $size;
    
  

    $query = DB::table('student_batch_attendance')
           ->join('app_program_enquiries','app_program_enquiries.id','student_batch_attendance.student_id')
           ->select('student_batch_attendance.*','app_program_enquiries.*')
        ->where('student_batch_attendance.affiliate_id', $affiliate_id)
        ->where('app_program_enquiries.delete_status', '=','0')
        ->orderBy('student_batch_attendance.attendance_date', 'DESC');
        


    if (!empty($searchkeyword)) {
        $query->where(function ($query) use ($searchkeyword) {
            $query->where('app_program_enquiries.name', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_enquiries.phone', 'LIKE', '%' . $searchkeyword . '%')
                ->orWhere('app_program_enquiries.email', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_enquiries.standard', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_enquiries.admission_no', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_enquiries.roll_no', 'LIKE', $searchkeyword . '%');
        });
    }



    if (!empty($section) && $section != 'null') {
        
        $query->where('app_program_enquiries.section', $section);
    }

    if (!empty($standard) && $standard != 'null') {
        $query->where('app_program_enquiries.standard', $standard);
    }
    if (!empty($attendance_date) && $attendance_date != 'null') {
        $query->where('student_batch_attendance.attendance_date', $attendance_date);
    }
    if (!empty($attendance_value) && $attendance_value != 'null') {
        $query->where('student_batch_attendance.attendance_value', $attendance_value);
    }
    if (!empty($student_id) && $student_id != 'null') {
        $query->where('student_batch_attendance.student_id', $student_id);
    }


    $totalRecords = $query->count();
    $contacts = $query->skip($skip)->take($size)->get(); 
    


    return response()->json([
        'data' => $contacts,
        'total' => $totalRecords,
        'success' => 'success'
    ]);
}


public function batch2_student_list_for_attendance_api(Request $request){


   $currentDateTime = \Carbon\Carbon::now();
    $affiliate_id = $request->affiliate_id;
    $batch_id = $request->batch_id;
    $staff_id = $request->staff_id;
    $standard = $request->standard;
    $category = $request->category;
    $searchkeyword = $request->searchkeyword;
    $page = $request->page;
    $size = $request->size;
    $skip = ($page - 1) * $size;
    
    
  

$today = date('Y-m-d');

$query = DB::table('batch_assigned_student')
    ->join('app_program_enquiries', 'batch_assigned_student.student_id', '=', 'app_program_enquiries.id')
    ->join('student_batches', 'student_batches.id', '=', 'batch_assigned_student.batch_id')
    ->leftJoin('student_batch_attendance', function($join) use ($today) {
        $join->on('student_batch_attendance.student_id', '=', 'batch_assigned_student.student_id')
             ->on('student_batch_attendance.batch_id', '=', 'batch_assigned_student.batch_id')
             ->whereDate('student_batch_attendance.attendance_date', '=', $today);
    })
    ->select(
        'batch_assigned_student.*',
        'app_program_enquiries.name',
        'app_program_enquiries.standard',
        'student_batches.batch_name',
        
        'app_program_enquiries.admission_no',
        'student_batch_attendance.attendance_value',
        'student_batch_attendance.remark',
        'student_batch_attendance.id as marked_id'
    )
    ->where('app_program_enquiries.is_admission', '=', '1')
    ->where('app_program_enquiries.delete_status', '=', '0')
    ->where('app_program_enquiries.upgrade_status', '=', '0')
    ->where('batch_assigned_student.student_status', '=', '1')
    ->where('app_program_enquiries.status', '=', 'DONE')
    ->where('app_program_enquiries.affiliate_id', '=', $affiliate_id)
    ->orderBy('batch_assigned_student.id', 'DESC');





    

       

    if (!empty($searchkeyword)) {
        $query->where(function ($query) use ($searchkeyword) {
            $query->where('app_program_enquiries.name', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_enquiries.phone', 'LIKE', '%' . $searchkeyword . '%')
                ->orWhere('app_program_enquiries.email', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_enquiries.standard', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_enquiries.admission_no', 'LIKE', $searchkeyword . '%')
                ->orWhere('app_program_enquiries.roll_no', 'LIKE', $searchkeyword . '%');
        });
    }



   

    if (!empty($standard) && $standard != 'null') {
        $query->where('app_program_enquiries.standard', $standard);
    }

   if (!empty($batch_id) && $batch_id != 'null') {
      
    $query->where('batch_assigned_student.batch_id', $batch_id);
 
}
   if (!empty($staff_id) && $staff_id != 'null') {
    $query->where('student_batches.staff_id', $staff_id);
}
    
  

    $enquiries = $query->orderby('id','DESC')->paginate(500); 
    












   return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);


   
}


public function mark_batch2_student(Request $request) {
    
    // The entire list comes as a JSON array in $request->data
    $student_attendance = $request->input('data'); // This is an array of {student_id, batch_id, main_date, attendance_value}

    if (!$student_attendance || !is_array($student_attendance)) {
        return response()->json(['success' => false, 'message' => 'Invalid data'], 400);
    }

    $result = [];

    foreach ($student_attendance as $student) {
        $student_id = $student['student_id'] ?? null;
        $batch_id = $student['batch_id'] ?? null;
        $affiliate_id = $student['affiliate_id'] ?? null;
        $attendance_date = $student['main_date'] ?? null;
        $remark = $student['remark'] ?? null;
        $attendance_value = $student['attendance_value'] ?? 'Present';

        if (!$student_id || !$batch_id || !$attendance_date) continue;

        $data = [
            'attendance_value' => $attendance_value,
            'attendance_date'  => $attendance_date,
            'student_id'       => $student_id,
            'affiliate_id'     => $affiliate_id,
            'batch_id'         => $batch_id,
        ];

        $existing_record = DB::table('student_batch_attendance')
            ->where('student_id', $student_id)
            ->where('affiliate_id', $affiliate_id)
            ->where('batch_id', $batch_id)
            ->where('attendance_date', $attendance_date)
            ->first();
            

        if ($existing_record) {
            $update_result = DB::table('student_batch_attendance')
                ->where('student_id', $student_id)
                ->where('affiliate_id', $affiliate_id)
                ->where('batch_id', $batch_id)
                ->where('attendance_date', $attendance_date)
                ->update(['attendance_value' => $attendance_value,'remark'=>$remark]);
            $result[] = [
                'student_id' => $student_id,
                'affiliate_id' => $affiliate_id,
                'batch_id' => $batch_id,
                'attendance_date' => $attendance_date,
                'remark' => $remark,
                'updated' => (bool) $update_result,
            ];
        } else {
            $insert_result = DB::table('student_batch_attendance')->insert($data);
            $result[] = [
                'student_id' => $student_id,
                'affiliate_id' => $affiliate_id,
                'batch_id' => $batch_id,
                'attendance_date' => $attendance_date,
                'remark' => $remark,
                'inserted' => (bool) $insert_result,
            ];
        }
    }

    return response()->json([
        'data' => $result,
        'success' => true
    ]);
}



// E Content


public function add_folder(Request $request){
    $data = array();
    $data['affiliate_id'] = $request->affiliate_id;
    $data['folder_name'] = $request->folder_name;

    // Check for duplicate entry
    $exists = DB::table('app_program_folder')
        ->where('affiliate_id', $data['affiliate_id'])
        ->where('folder_name', $data['folder_name'])
        ->exists();

    if ($exists) {
        return response()->json([
            'success' => 'error',
            'message' => 'Folder already exists.'
        ]);
    }

    if (!empty($data)) {
        $inserted = DB::table('app_program_folder')->insert($data);  
        return response()->json([
            'data' => $inserted,
            'success' => 'success'
        ]);
    }
}

public function edit_folder(Request $request){
    
    $affiliate_id = $request->affiliate_id;
    $id = $request->id;
    $folder_name = $request->folder_name;

    // Check if folder with new name already exists for this affiliate excluding current folder
    $exists = DB::table('app_program_folder')
        ->where('affiliate_id', $affiliate_id)
        ->where('folder_name', $folder_name)
        ->where('id', '!=', $id)
        ->exists();

    if ($exists) {
        return response()->json([
            'success' => 'error',
            'message' => 'Folder name already exists.'
        ]);
    }

    // Update folder name
    $updated = DB::table('app_program_folder')
        ->where('id', $id)
        ->where('affiliate_id', $affiliate_id)
        ->update(['folder_name' => $folder_name]);

    if ($updated) {
        return response()->json([
            'success' => 'success',
            'message' => 'Folder updated successfully.'
        ]);
    } else {
        return response()->json([
            'success' => 'error',
            'message' => 'No changes made or folder not found.'
        ]);
    }
}

public function delete_folder(Request $request){
    
    $id = $request->id;


    if ($id) {
        
            // Update folder name
    $updated = DB::table('app_program_folder')
        ->where('id', $id)
        ->delete();
        
        return response()->json([
            'success' => 'success',
            'message' => 'Folder updated successfully.'
        ]);
    } else {
        return response()->json([
            'success' => 'error',
            'message' => 'No changes made or folder not found.'
        ]);
    }
}


public function view_folder_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $branch_id = $request->branch_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $expense_head = $request->income_head_search;
    
  
    $query = DB::table('app_program_folder')
        ->where('affiliate_id', $affiliate_id);
        
 

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
            ->orWhere('expense_head', 'like', '%' . $search . '%')
            ->orWhere('amount', 'like', '%' . $search . '%')
            ->orWhere('invoice_no', 'like', '%' . $search . '%');
        });
    }

    
    

    if($from_date && $to_date) {
        $query->whereBetween('date', [$from_date, $to_date]);
    }
    
    if (!empty($from_date) && !empty($to_date)) {
        $query->whereBetween('date', [$from_date, $to_date]);
    } elseif (!empty($from_date)) {
        $query->whereDate('date', '=', $from_date);
    } elseif (!empty($to_date)) {
        $query->whereDate('date', '=', $to_date);
    }
    
  if($expense_head) {
        $query->where('expense_head', $expense_head);
    }
  

    $enquiries = $query->orderBy('id', 'desc')->paginate(5);
    
      
    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}


public function viewfolder($id){
    
    
    $folder_detail = DB::table('app_program_folder')->where('id',$id)->first();
    
    return view('Admin.subfolder',compact('folder_detail'));
}



public function add_subfolder(Request $request){
    $data = array();
    $data['affiliate_id'] = $request->affiliate_id;
    $data['folder_id'] = $request->folder_id;   // Parent folder ID for subfolder
    $data['subfolder_name'] = $request->subfolder_name;  // Changed here

    // Check for duplicate subfolder entry under same parent folder
    $exists = DB::table('app_program_subfolder')
        ->where('affiliate_id', $data['affiliate_id'])
        ->where('folder_id', $data['folder_id'])
        ->where('subfolder_name', $data['subfolder_name'])  // Changed here
        ->exists();

    if ($exists) {
        return response()->json([
            'success' => 'error',
            'message' => 'Subfolder with this name already exists in the selected folder.'
        ]);
    }

    if (!empty($data)) {
        $inserted = DB::table('app_program_subfolder')->insert($data);  
        return response()->json([
            'data' => $inserted,
            'success' => 'success'
        ]);
    }
}

public function edit_subfolder(Request $request){
    
    $affiliate_id = $request->affiliate_id;
    $id = $request->id;
    $folder_id = $request->folder_id;
    $subfolder_name = $request->subfolder_name;

    // Check for duplicate subfolder name under the same parent folder excluding current subfolder
    $exists = DB::table('app_program_subfolder')
        ->where('affiliate_id', $affiliate_id)
        ->where('folder_id', $folder_id)
        ->where('subfolder_name', $subfolder_name)
        ->where('id', '!=', $id)
        ->exists();

    if ($exists) {
        return response()->json([
            'success' => 'error',
            'message' => 'Subfolder name already exists in the selected folder.'
        ]);
    }

    // Update subfolder name
    $updated = DB::table('app_program_subfolder')
        ->where('id', $id)
        ->where('affiliate_id', $affiliate_id)
        ->update([
            'folder_id' => $folder_id,
            'subfolder_name' => $subfolder_name
        ]);

    if ($updated) {
        return response()->json([
            'success' => 'success',
            'message' => 'Subfolder updated successfully.'
        ]);
    } else {
        return response()->json([
            'success' => 'error',
            'message' => 'No changes made or subfolder not found.'
        ]);
    }
}


public function delete_subfolder(Request $request){
    
    $id = $request->id;


    if ($id) {
        
    $updated = DB::table('app_program_subfolder')
        ->where('id', $id)
        ->delete();
        
        return response()->json([
            'success' => 'success',
            'message' => 'Subolder updated successfully.'
        ]);
    } else {
        return response()->json([
            'success' => 'error',
            'message' => 'No changes made or folder not found.'
        ]);
    }
}


public function view_subfolder_api(Request $request) {
    
    $affiliate_id = $request->affiliate_id;
    $folder_id = $request->folder_id;
  
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $expense_head = $request->income_head_search;
    
  
    $query = DB::table('app_program_subfolder')
        ->where('folder_id', $folder_id)
        ->where('affiliate_id', $affiliate_id);
        
 

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
            ->orWhere('expense_head', 'like', '%' . $search . '%')
            ->orWhere('amount', 'like', '%' . $search . '%')
            ->orWhere('invoice_no', 'like', '%' . $search . '%');
        });
    }

    
    

    if($from_date && $to_date) {
        $query->whereBetween('date', [$from_date, $to_date]);
    }
    
    if (!empty($from_date) && !empty($to_date)) {
        $query->whereBetween('date', [$from_date, $to_date]);
    } elseif (!empty($from_date)) {
        $query->whereDate('date', '=', $from_date);
    } elseif (!empty($to_date)) {
        $query->whereDate('date', '=', $to_date);
    }
    
  if($expense_head) {
        $query->where('expense_head', $expense_head);
    }
  

    $enquiries = $query->orderBy('id', 'desc')->paginate(5);
    
      
    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}



public function viewsubfolder($id){
    
    
    $subfolder_detail = DB::table('app_program_subfolder')->where('id',$id)->first();
    
    return view('Admin.content_data',compact('subfolder_detail'));
}



public function add_econtent(Request $request){
    $request->validate([
        'affiliate_id'  => 'required|integer',
        'subfolder_id'     => 'required|integer',
        'content_type'  => 'required|in:url,document,image',
        'content_value' => $request->content_type === 'url' ? 'required|url' : 'required|file',
    ]);

    $contentValue = null;

    if ($request->content_type === 'url') {

        $contentValue = $request->input('content_value');

    } else {

        if ($request->hasFile('content_value') && $request->file('content_value')->isValid()) {

            $file       = $request->file('content_value');
            $unique_id  = uniqid();
            $extension  = $file->getClientOriginalExtension();

            if ($request->content_type === 'document') {
                $destinationPath = public_path('storage/econtent/documents/');
                $folderForUrl    = 'econtent/documents';
            } else {
                $destinationPath = public_path('storage/econtent/images/');
                $folderForUrl    = 'econtent/images';
            }

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            $fileName = $unique_id.'.'.$extension;
            $file->move($destinationPath, $fileName);  // moves to public/storage/... [web:6][web:16]

            $contentValue = env('APP_URL')."/storage/$folderForUrl/$fileName";

        } else {
            return back()
                ->withErrors(['content_value' => 'Invalid file upload'])
                ->withInput();
        }
    }
    

    DB::table('app_program_econtent')->insert([  // query builder insert [web:1][web:2]
        'affiliate_id'  => $request->affiliate_id,
        'subfolder_id'     => $request->subfolder_id,
        'content_type'  => $request->content_type,
        'content_status'  => '1',
        'content_value' => $contentValue,
        'created_at'    => now(),
        'updated_at'    => now(),
    ]);

return response()->json(['success' => 'success']);

    
}


public function view_econtent_api(Request $request) {
    
    $affiliate_id = $request->affiliate_id;
    $subfolder_id = $request->subfolder_id;
  
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $expense_head = $request->income_head_search;
    
  
    $query = DB::table('app_program_econtent')
        ->where('subfolder_id', $subfolder_id)
        ->where('affiliate_id', $affiliate_id);
        
 

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
            ->orWhere('expense_head', 'like', '%' . $search . '%')
            ->orWhere('amount', 'like', '%' . $search . '%')
            ->orWhere('invoice_no', 'like', '%' . $search . '%');
        });
    }

    
    

    if($from_date && $to_date) {
        $query->whereBetween('date', [$from_date, $to_date]);
    }
    
    if (!empty($from_date) && !empty($to_date)) {
        $query->whereBetween('date', [$from_date, $to_date]);
    } elseif (!empty($from_date)) {
        $query->whereDate('date', '=', $from_date);
    } elseif (!empty($to_date)) {
        $query->whereDate('date', '=', $to_date);
    }
    
  if($expense_head) {
        $query->where('expense_head', $expense_head);
    }
  

    $enquiries = $query->orderBy('id', 'desc')->paginate(5);
    
      
    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}


public function delete_econtent(Request $request){
    
    $id = $request->id;


    if ($id) {
        
    $updated = DB::table('app_program_econtent')
        ->where('id', $id)
        ->delete();
        
        return response()->json([
            'success' => 'success',
            'message' => 'Subolder updated successfully.'
        ]);
    } else {
        return response()->json([
            'success' => 'error',
            'message' => 'No changes made or folder not found.'
        ]);
    }
}


// Assign Folder 
public function folder_assign_to_batch(Request $request) {
    $affiliate_id = $request->input('affiliate_id');
    $folder_id = $request->input('folder_id');
    $batch_ids = $request->input('batch_id'); // Expecting array of batch IDs

    // Validate inputs if needed here

    $result = [];

    foreach ($batch_ids as $batch_id) {
        $existing_record = DB::table('folder_assigned_to_batch')
            ->where('batch_id', $batch_id)
            ->where('folder_id', $folder_id)
            ->first();

        if (!$existing_record) {
            $data = [
                'affiliate_id' => $affiliate_id,
                'batch_id' => $batch_id,
                'folder_id' => $folder_id,
                // If you want to assign student_id per batch, fetch it before or pass it in request
                // 'student_id' => some_value,
            ];

            $insert_result = DB::table('folder_assigned_to_batch')->insert($data);

            $result[] = [
                'folder_id' => $folder_id,
                'batch_id' => $batch_id,
                'inserted' => $insert_result,
            ];
        } else {
            $result[] = [
                'folder_id' => $folder_id,
                'batch_id' => $batch_id,
                'inserted' => false, // record already exists
            ];
        }
    }

    return response()->json([
        'data' => $result,
        'success' => 'success'
    ]);
}


public function get_folder_assigned_batches(Request $request){
    
    
    $all_batch = DB::table('folder_assigned_to_batch')
               ->join('student_batches','student_batches.id','folder_assigned_to_batch.batch_id')
               ->join('app_program_folder','app_program_folder.id','folder_assigned_to_batch.folder_id')
               ->select('folder_assigned_to_batch.*','student_batches.batch_name','app_program_folder.folder_name')
               ->where('folder_assigned_to_batch.folder_id',$request->folder_id)
               ->get();
               
            return response()->json([
        'data' => $all_batch,
        'success' => 'success'
    ]);
}



public function deletefolderassignedtobatch(Request $request){
    
    
    $id= $request->id;
    
     if($id){
        
        $delete =   DB::table('folder_assigned_to_batch')->where('id',$id)->delete();
        
        return response()->json([
        'data' =>'1',
        'success' => 'success'
        ]);
        
    }
    
    
}


  public function folderbatchstudentstatus(Request $request){
      
          $id=$request->id;
    $data=array();
    $data['folder_assign_status']=$request->status;
    if(!empty($id)){
        
      $update=DB::table('folder_assigned_to_batch')->where('id',$id)->update($data);  
      
       return response()->json([
            'data' => $update,
            'success' => 'success'
        ]); 
    }
    
  }
  

// Assign Subfolder

public function subfolder_assign_to_batch(Request $request) {
    $affiliate_id = $request->input('affiliate_id');
    $subfolder_id = $request->input('subfolder_id');
    $batch_ids = $request->input('batch_id'); // Expecting array of batch IDs

    // Validate inputs if needed here

    $result = [];

    foreach ($batch_ids as $batch_id) {
        $existing_record = DB::table('subfolder_assigned_to_batch')
            ->where('batch_id', $batch_id)
            ->where('subfolder_id', $subfolder_id)
            ->first();

        if (!$existing_record) {
            $data = [
                'affiliate_id' => $affiliate_id,
                'batch_id' => $batch_id,
                'subfolder_id' => $subfolder_id,
                // If you want to assign student_id per batch, fetch it before or pass it in request
                // 'student_id' => some_value,
            ];

            $insert_result = DB::table('subfolder_assigned_to_batch')->insert($data);

            $result[] = [
                'subfolder_id' => $subfolder_id,
                'batch_id' => $batch_id,
                'inserted' => $insert_result,
            ];
        } else {
            $result[] = [
                'subfolder_id' => $subfolder_id,
                'batch_id' => $batch_id,
                'inserted' => false, // record already exists
            ];
        }
    }

    return response()->json([
        'data' => $result,
        'success' => 'success'
    ]);
}


public function get_subfolder_assigned_batches(Request $request){
    
    
    $all_batch = DB::table('subfolder_assigned_to_batch')
               ->join('student_batches','student_batches.id','subfolder_assigned_to_batch.batch_id')
               ->join('app_program_subfolder','app_program_subfolder.id','subfolder_assigned_to_batch.subfolder_id')
               ->select('subfolder_assigned_to_batch.*','student_batches.batch_name','app_program_subfolder.subfolder_name')
               ->where('subfolder_assigned_to_batch.subfolder_id',$request->subfolder_id)
               ->get();
               
            return response()->json([
        'data' => $all_batch,
        'success' => 'success'
    ]);
}


public function deletesubfolderassignedtobatch(Request $request){
    
    
    $id= $request->id;
    
     if($id){
        
        $delete =   DB::table('subfolder_assigned_to_batch')->where('id',$id)->delete();
        
        return response()->json([
        'data' =>'1',
        'success' => 'success'
        ]);
        
    }
    
    
}


public function subfolderbatchstudentstatus(Request $request){
      
          $id=$request->id;
    $data=array(); 
    $data['subfolder_assign_status']=$request->status;
    if(!empty($id)){
        
      $update=DB::table('subfolder_assigned_to_batch')->where('id',$id)->update($data);  
      
       return response()->json([
            'data' => $update,
            'success' => 'success'
        ]); 
    }
    
  }


// Assign Content


public function content_assign_to_batch(Request $request) {
    $affiliate_id = $request->input('affiliate_id');
    $content_id = $request->input('content_id');
    $batch_ids = $request->input('batch_id'); // Expecting array of batch IDs

    // Validate inputs if needed here

    $result = [];

    foreach ($batch_ids as $batch_id) {
        $existing_record = DB::table('content_assigned_to_batch')
            ->where('batch_id', $batch_id)
            ->where('content_id', $content_id)
            ->first();

        if (!$existing_record) {
            $data = [
                'affiliate_id' => $affiliate_id,
                'batch_id' => $batch_id,
                'content_id' => $content_id,
                // If you want to assign student_id per batch, fetch it before or pass it in request
                // 'student_id' => some_value,
            ];

            $insert_result = DB::table('content_assigned_to_batch')->insert($data);

            $result[] = [
                'content_id' => $content_id,
                'batch_id' => $batch_id,
                'inserted' => $insert_result,
            ];
        } else {
            $result[] = [
                'content_id' => $content_id,
                'batch_id' => $batch_id,
                'inserted' => false, // record already exists
            ];
        }
    }

    return response()->json([
        'data' => $result,
        'success' => 'success'
    ]);
}


public function get_content_assigned_batches(Request $request){
    
    
    $all_batch = DB::table('content_assigned_to_batch')
               ->join('student_batches','student_batches.id','content_assigned_to_batch.batch_id')
               ->join('app_program_econtent','app_program_econtent.id','content_assigned_to_batch.content_id')
               ->select('content_assigned_to_batch.*','student_batches.batch_name','app_program_econtent.content_type')
               ->where('content_assigned_to_batch.content_id',$request->content_id)
               ->get();
               
            return response()->json([
        'data' => $all_batch,
        'success' => 'success'
    ]);
}



public function deletecontentassignedtobatch(Request $request){
    
    
    $id= $request->id;
    
     if($id){
        
        $delete =   DB::table('content_assigned_to_batch')->where('id',$id)->delete();
        
        return response()->json([
        'data' =>'1',
        'success' => 'success'
        ]);
        
    }
    
    
}


public function contentbatchstudentstatus(Request $request){
      
          $id=$request->id;
    $data=array(); 
    $data['content_assign_status']=$request->status;
    if(!empty($id)){
        
      $update=DB::table('content_assigned_to_batch')->where('id',$id)->update($data);  
      
       return response()->json([
            'data' => $update,
            'success' => 'success'
        ]); 
    }
    
  }
  
  
  
  
  // Holiday Calendar
  
  public function add_holidays(Request $request){
     // Safe auto-migration if columns don't exist yet
     try {
         if (\Illuminate\Support\Facades\Schema::hasTable('affiliate_holidays')) {
             \Illuminate\Support\Facades\Schema::table('affiliate_holidays', function (\Illuminate\Database\Schema\Blueprint $table) {
                 if (!\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'event_type')) {
                     $table->string('event_type')->default('Holiday')->nullable();
                 }
                 if (!\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'class_id')) {
                     $table->string('class_id')->nullable();
                 }
                 if (!\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'section_id')) {
                     $table->string('section_id')->nullable();
                 }
                 if (!\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'teacher_id')) {
                     $table->string('teacher_id')->nullable();
                 }
                 if (!\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'group_name')) {
                     $table->string('group_name')->nullable();
                 }
                 if (!\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'description')) {
                     $table->text('description')->nullable();
                 }
                 if (!\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'end_date')) {
                     $table->date('end_date')->nullable();
                 }
             });
         }
     } catch (\Exception $e) {}

     $event_type = $request->event_type;
     if ($event_type === 'Other' && !empty($request->other_type)) {
         $event_type = trim($request->other_type);
     }
     if (empty($event_type)) {
         $event_type = 'Holiday';
     }

     $title = $request->holidayname ?? $request->title ?? $request->name ?? 'Untitled Entry';

     $data = [
         'affiliate_id' => $request->affiliate_id,
         'holidayname'  => $title,
         'holidayDate'  => $request->holidayDate,
     ];

     if (\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'event_type')) {
         $data['event_type'] = $event_type;
     }
     if (\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'class_id')) {
         $data['class_id'] = $request->class_id ?: null;
     }
     if (\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'section_id')) {
         $data['section_id'] = $request->section_id ?: null;
     }
     if (\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'teacher_id')) {
         $data['teacher_id'] = $request->teacher_id ?: null;
     }
     if (\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'group_name')) {
         $data['group_name'] = $request->group_name ?: null;
     }
     if (\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'description')) {
         $data['description'] = $request->description ?: null;
     }
     if (\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'end_date')) {
         $data['end_date'] = $request->end_date ?: null;
     }

     $newId = DB::table('affiliate_holidays')->insertGetId($data);

     $className = null;
     if (!empty($data['class_id'])) {
         $cls = DB::table('app_program_student_class')->where('id', $data['class_id'])->first();
         $className = $cls->class_name ?? null;
     }

     $sectionName = null;
     if (!empty($data['section_id'])) {
         $sec = DB::table('app_program_student_section')->where('id', $data['section_id'])->first();
         $sectionName = $sec ? ($sec->section ?? $sec->section_name ?? $sec->category ?? $sec->name ?? null) : null;
     }

     $teacherName = null;
     if (!empty($data['teacher_id'])) {
         $tch = DB::table('app_program_admin_teacher')->where('id', $data['teacher_id'])->first();
         $teacherName = $tch->name ?? null;
     }

     return response()->json([
         'id'           => $newId,
         'data'         => $newId,
         'event_type'   => $event_type,
         'holidayname'  => $title,
         'holidayDate'  => $request->holidayDate,
         'end_date'     => $data['end_date'] ?? null,
         'class_id'     => $data['class_id'] ?? null,
         'class_name'   => $className,
         'section_id'   => $data['section_id'] ?? null,
         'section_name' => $sectionName,
         'teacher_id'   => $data['teacher_id'] ?? null,
         'teacher_name' => $teacherName,
         'group_name'   => $data['group_name'] ?? null,
         'description'  => $data['description'] ?? null,
         'success'      => 'success'
     ]);
 } 
  
  
public function getholidays(Request $request){
    // Safe auto-migration if columns don't exist yet
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('affiliate_holidays')) {
            \Illuminate\Support\Facades\Schema::table('affiliate_holidays', function (\Illuminate\Database\Schema\Blueprint $table) {
                if (!\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'event_type')) {
                    $table->string('event_type')->default('Holiday')->nullable();
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'class_id')) {
                    $table->string('class_id')->nullable();
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'section_id')) {
                    $table->string('section_id')->nullable();
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'teacher_id')) {
                    $table->string('teacher_id')->nullable();
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'group_name')) {
                    $table->string('group_name')->nullable();
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'description')) {
                    $table->text('description')->nullable();
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'end_date')) {
                    $table->date('end_date')->nullable();
                }
            });
        }
    } catch (\Exception $e) {}

    $affiliate_id = $request->affiliate_id;

    $query = DB::table('affiliate_holidays')
        ->where('affiliate_holidays.affiliate_id', $affiliate_id)
        ->whereNull('affiliate_holidays.branch_id');

    if ($request->filled('class_id') && $request->class_id !== 'all') {
        $query->where(function($q) use ($request) {
            $q->whereNull('affiliate_holidays.class_id')
              ->orWhere('affiliate_holidays.class_id', '')
              ->orWhere('affiliate_holidays.class_id', $request->class_id);
        });
    }

    if ($request->filled('section_id') && $request->section_id !== 'all') {
        $query->where(function($q) use ($request) {
            $q->whereNull('affiliate_holidays.section_id')
              ->orWhere('affiliate_holidays.section_id', '')
              ->orWhere('affiliate_holidays.section_id', $request->section_id);
        });
    }

    if ($request->filled('teacher_id') && $request->teacher_id !== 'all') {
        $query->where(function($q) use ($request) {
            $q->whereNull('affiliate_holidays.teacher_id')
              ->orWhere('affiliate_holidays.teacher_id', '')
              ->orWhere('affiliate_holidays.teacher_id', $request->teacher_id);
        });
    }

    if ($request->filled('group_name') && $request->group_name !== 'all') {
        $query->where(function($q) use ($request) {
            $q->whereNull('affiliate_holidays.group_name')
              ->orWhere('affiliate_holidays.group_name', '')
              ->orWhere('affiliate_holidays.group_name', $request->group_name);
        });
    }

    if ($request->filled('event_type') && $request->event_type !== 'all' && $request->event_type !== 'All') {
        $query->where('affiliate_holidays.event_type', $request->event_type);
    }

    $hasEventType = \Illuminate\Support\Facades\Schema::hasColumn('affiliate_holidays', 'event_type');

    if ($hasEventType) {
        $secCol = \Illuminate\Support\Facades\Schema::hasColumn('app_program_student_section', 'section')
            ? 'section'
            : (\Illuminate\Support\Facades\Schema::hasColumn('app_program_student_section', 'section_name') ? 'section_name' : null);

        $sectionSelect = $secCol ? "app_program_student_section.{$secCol} as section_name" : DB::raw('NULL as section_name');

        $query->leftJoin('app_program_student_class', 'affiliate_holidays.class_id', '=', 'app_program_student_class.id')
              ->leftJoin('app_program_student_section', 'affiliate_holidays.section_id', '=', 'app_program_student_section.id')
              ->leftJoin('app_program_admin_teacher', 'affiliate_holidays.teacher_id', '=', 'app_program_admin_teacher.id')
              ->select(
                  'affiliate_holidays.id',
                  'affiliate_holidays.holidayname',
                  'affiliate_holidays.holidayDate',
                  'affiliate_holidays.end_date',
                  'affiliate_holidays.event_type',
                  'affiliate_holidays.class_id',
                  'affiliate_holidays.section_id',
                  'affiliate_holidays.teacher_id',
                  'affiliate_holidays.group_name',
                  'affiliate_holidays.description',
                  'app_program_student_class.class_name',
                  $sectionSelect,
                  'app_program_admin_teacher.name as teacher_name'
              );
    } else {
        $query->select('id', 'holidayname', 'holidayDate');
    }

    $holidays = $query->orderBy('affiliate_holidays.holidayDate', 'asc')->get();

    return response()->json([
        'data' => $holidays,
        'success' => 'success'
    ]);
}

public function getCalendarMeta(Request $request){
    $affiliate_id = $request->affiliate_id;
    if (!$affiliate_id) {
        if (session()->has('admin_login') && !empty(session('admin_login')[0])) {
            $affiliate_id = session('admin_login')[0]->id;
        } elseif (session()->has('teacher_login') && !empty(session('teacher_login')[0])) {
            $affiliate_id = session('teacher_login')[0]->affiliate_id;
        } elseif (session()->has('student_login') && !empty(session('student_login')[0])) {
            $affiliate_id = session('student_login')[0]->affiliate_id;
        }
    }

    $classes = DB::table('app_program_student_class')
        ->where('affiliate_id', $affiliate_id)
        ->select('id', 'class_name')
        ->orderBy('class_name')
        ->get();

    $secCol = \Illuminate\Support\Facades\Schema::hasColumn('app_program_student_section', 'section')
        ? 'section'
        : (\Illuminate\Support\Facades\Schema::hasColumn('app_program_student_section', 'section_name') ? 'section_name' : 'id');

    $sections = DB::table('app_program_student_section')
        ->where('affiliate_id', $affiliate_id)
        ->select('id', DB::raw("{$secCol} as section_name"), DB::raw("{$secCol} as section"))
        ->orderBy($secCol, 'asc')
        ->get();

    $teachers = DB::table('app_program_admin_teacher')
        ->where('affiliate_id', $affiliate_id)
        ->select('id', 'name', 'staff_group', 'standard')
        ->orderBy('name')
        ->get();

    $groups = [
        'Group 1 (3 to 5)',
        'Group 2 (6 to 8)',
        'Group 3 (9th)',
        'Group 4 (10th)',
        'Group 5 (11, 12 Science)',
        'Group 6 (11, 12 Board)',
        'Group 7 (11, 12 JEE)',
        'Group 8 (11, 12 NEET)',
        'Group 9 (11, 12 Commerce)'
    ];

    $event_types = [
        'Event',
        'Exam',
        'Parents Meeting',
        'Teacher Meeting',
        'Functions',
        'Holiday',
        'Other'
    ];

    return response()->json([
        'classes'     => $classes,
        'sections'    => $sections,
        'teachers'    => $teachers,
        'groups'      => $groups,
        'event_types' => $event_types,
        'success'     => true
    ]);
}
  
public function deleteholidays(Request $request)
{
    $id = $request->id;
    $affiliate_id = $request->affiliate_id;

    $deleted = DB::table('affiliate_holidays')
        ->where('id', $id)
        ->where('affiliate_id', $affiliate_id)
        ->delete();

    return response()->json([
        'data' => $deleted,
        'success' => 'success'
    ]);
}

// Add Custom Form Field


public function get_admission_details($id){

    // check if already exists for this affiliate_id + field_name
    $customFieldValues = DB::table('admission_form_field_values')
    ->where('admission_id', $id)
    ->pluck('value', 'field_id');
    

    return response()->json([
        'custom_fields' => $customFieldValues,
    ]);
}


public function add_form_field(Request $request){
    $data = [];
    $data['affiliate_id'] = $request->affiliate_id;
    $data['field_name']   = $request->field_name;

    // check if already exists for this affiliate_id + field_name
    $exists = DB::table('admission_form_field')
        ->where('affiliate_id', $data['affiliate_id'])
        ->where('field_name', $data['field_name'])
        ->exists();

    if ($exists) {
        return response()->json([
            'data'    => '0',
            'success' => 'error',
            'message' => 'Field already exists for this affiliate.'
        ]);
    }

    DB::table('admission_form_field')->insert($data);

    return response()->json([
        'data'    => '1',
        'success' => 'success'
    ]);
}

public function edit_form_field(Request $request){
    $id = $request->id;
    $affiliate_id = $request->affiliate_id;
    $field_name = $request->field_name;

    // Check if another record with the same affiliate_id and field_name exists, excluding current record
    $exists = DB::table('admission_form_field')
        ->where('affiliate_id', $affiliate_id)
        ->where('field_name', $field_name)
        ->where('id', '!=', $id)
        ->exists();

    if ($exists) {
        return response()->json([
            'data'    => '0',
            'success' => 'error',
            'message' => 'Field already exists for this affiliate.'
        ]);
    }

    // Update the record
    $updated = DB::table('admission_form_field')
        ->where('id', $id)
        ->update([
            'affiliate_id' => $affiliate_id,
            'field_name' => $field_name
        ]);

    if ($updated) {
        return response()->json([
            'data'    => '1',
            'success' => 'success'
        ]);
    } else {
        return response()->json([
            'data'    => '0',
            'success' => 'error',
            'message' => 'Update failed.'
        ]);
    }
}

public function delete_form_field(Request $request){
    $id = $request->id;
  

   
    $updated = DB::table('admission_form_field')
        ->where('id', $id)
        ->delete();

   
        return response()->json([
            'data'    => '1',
            'success' => 'success'
        ]);
    
}



public function view_admission_form_field_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
  

    $query = DB::table('admission_form_field')
        ->where('affiliate_id', $affiliate_id);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('field_name', 'like', '%' . $search . '%');
        });
    }

    
    $enquiries = $query->orderBy('id', 'desc')->paginate(100);
    

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}




  public function admission_form_field_status(Request $request){
      
          $id=$request->id;
    $data=array();
    $data['field_status']=$request->status;
    if(!empty($id)){
        
      $update=DB::table('admission_form_field')->where('id',$id)->update($data);  
      
       return response()->json([
            'data' => $update,
            'success' => 'success'
        ]); 
    }
    
  }
  
  

// End Add Custom Form Field


// Upload Marksheet Format 
public function upload_marksheet_format(Request $request)
{
    $affiliate_id = $request->affiliate_id;
    $path = '';

    if ($request->hasFile('marksheet_format')) {
        $file = $request->file('marksheet_format');
        $unique_id = uniqid();
        $name = $unique_id . '.' . $file->getClientOriginalExtension();

        $destinationPath = public_path('storage/marksheet_format/');
        $fullFilePath = $destinationPath . $name;

        // Check if a previous record exists for this affiliate
        $existingRecord = DB::table('partner_marksheet_formats')
            ->where('affiliate_id', $affiliate_id)
            ->first();

        if ($existingRecord) {
            // Extract file path from the stored URL (assuming url format)
            $previousPath = str_replace('', public_path(), $existingRecord->marksheet_format);

            // Delete existing file if it exists
            if (file_exists($previousPath)) {
                @unlink($previousPath);
            }

            // Move new file
            $file->move($destinationPath, $name);

            $path = "/storage/marksheet_format/$name";

            // Update existing record
            $updated = DB::table('partner_marksheet_formats')
                ->where('affiliate_id', $affiliate_id)
                ->update([
                    'marksheet_format' => $path,
                    'updated_at' => now(),
                ]);

            if ($updated) {
                return response()->json(['success' => true, 'message' => 'File updated and record saved successfully.']);
            } else {
                return response()->json(['success' => false, 'message' => 'File uploaded but failed to update record.']);
            }
        } else {
            // No existing record: move new file and insert new record
            $file->move($destinationPath, $name);

            $path = "/storage/marksheet_format/$name";

            $inserted = DB::table('partner_marksheet_formats')->insert([
                'affiliate_id' => $affiliate_id,
                'marksheet_format' => $path,
            ]);

            if ($inserted) {
                return response()->json(['success' => true, 'message' => 'File uploaded and record saved successfully.']);
            } else {
                return response()->json(['success' => false, 'message' => 'File uploaded but failed to save record.']);
            }
        }
    } else {
        return response()->json(['success' => false, 'message' => 'No file uploaded.']);
    }
}





// Address API 


public function api_state(Request $request){
    
    $name = $request->name;
    $state  = DB::SELECT("SELECT * from dc_api_state where country_name='$name' order by name");
    return response()->json($state);
    
}


public function api_city(Request $request){
    
    $name = $request->name;
    $city  = DB::SELECT("SELECT DISTINCT  state_name,name from dc_api_city where state_name='$name' order by name");
    return response()->json($city);
    
}


public function api_area(Request $request){
    
    $name = $request->name;
    $state_name = $request->state_name;
    $area  = DB::SELECT("SELECT * from dc_api_area where city_name='$name' and state_name='$state_name' order by area_name");
    return response()->json($area);
    
}

public function api_pincode(Request $request){
    
    $name = $request->name;
    $city_name = $request->city_name;
    $pincode  = DB::SELECT("SELECT * from dc_api_area where area_name='$name' and city_name='$city_name'");
    return response()->json($pincode);
    
}


public function add_announcement(Request $request){
    
    
    $data = array();
    
    $data['affiliate_id'] = $request->affiliate_id;
    $data['announcement_date'] = $request->announcement_date;
    $data['announcement_text'] = $request->announcement_text;
    $data['dashboard'] = $request->dashboard;
    
    
    
       if($data){
        
        
         DB::table('affiliate_announcement')->insert($data);
         
         return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
        
    }
    
    
}
public function edit_announcement(Request $request){
    
    
    $id = $request->id;
    $data = array();
    
    $data['announcement_date'] = $request->announcement_date;
    $data['announcement_text'] = $request->announcement_text;
     $data['dashboard'] = $request->dashboard;
    
    
    
       if($data){
        
        
         DB::table('affiliate_announcement')->where('id',$id)->update($data);
         
         return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
        
    }
    
    
}


public function delete_announcement(Request $request){
    
    
    $id = $request->id;
 
    
       if($id){
        
        
         DB::table('affiliate_announcement')->where('id',$id)->delete();
         
         return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
        
    }
    
    
}



public function seprate_student_attendance_all_list(Request $request){


    $affiliate_id = $request->affiliate_id;
    $student_id = $request->student_id;
    $section = $request->section;
    $standard = $request->standard;
    $to_attendance_date = $request->to_attendance_date;
    $from_attendance_date = $request->from_attendance_date;
    $attendance_value = $request->attendance_value;
    $searchkeyword = $request->searchkeyword;

    $query = DB::table('app_program_present_student as a')
        ->join('app_program_enquiries as s','s.id','=','a.student_id')

        ->select(
            's.roll_no',
            's.admission_no',
            's.name',
            's.father_name',
            's.standard',
            's.section',
            's.phone as contact',
            's.email',
            'a.attendance_date',
            'a.attendance_value'
        )

        ->where('a.affiliate_id',$affiliate_id)
        ->where('s.delete_status','0')
        ->where('s.course_status',0)

        ->orderBy('s.name','ASC');


    // 🔎 SEARCH
    if(!empty($searchkeyword)){
        $query->where(function($q) use ($searchkeyword){
            $q->where('s.name','LIKE',$searchkeyword.'%')
              ->orWhere('s.email','LIKE',$searchkeyword.'%')
              ->orWhere('s.standard','LIKE',$searchkeyword.'%')
              ->orWhere('s.admission_no','LIKE',$searchkeyword.'%')
              ->orWhere('s.roll_no','LIKE',$searchkeyword.'%');
        });
    }

    // 🎯 FILTERS
    if(!empty($section) && $section!='null'){
        $query->where('s.section',$section);
    }

    if(!empty($standard) && $standard!='null'){
        $query->where('s.standard',$standard);
    }

    // 📅 DATE FILTER
    if($from_attendance_date && $to_attendance_date){
        $query->whereBetween('a.attendance_date',[$from_attendance_date,$to_attendance_date]);
    }
    elseif($from_attendance_date){
        $query->where('a.attendance_date',$from_attendance_date);
    }
    elseif($to_attendance_date){
        $query->where('a.attendance_date',$to_attendance_date);
    }

    // ✅ PRESENT / ABSENT FILTER
    if(!empty($attendance_value) && $attendance_value!='null'){
        $query->where('a.attendance_value',$attendance_value);
    }

    // 👦 STUDENT FILTER
    if(!empty($student_id) && $student_id!='null'){
        $query->where('a.student_id',$student_id);
    }

    $data = $query->get();
    

    return response()->json(['data'=>$data]);
}


// Admission Page 

public function admissionPage()
{
    if (!session()->has('admin_login') || empty(session('admin_login')[0])) {
        return redirect('admin/login');
    }
    $admin = session('admin_login')[0];

    $student_class = collect();
    $student_section = collect();
    $student_transfer = collect();
    $plan = null;
    $student_category = collect();
    $admission_session = collect();
    $admission_location = collect();
    $sources = collect();
    $customFields = collect();

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_class')) {
            $student_class = DB::table('app_program_student_class')->where('affiliate_id', $admin->id)->get();
        }
    } catch (\Exception $e) {}

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_section')) {
            $student_section = DB::table('app_program_student_section')->where('affiliate_id', $admin->id)->get();
        }
    } catch (\Exception $e) {}

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_enquiry_transfer')) {
            $student_transfer = DB::table('app_program_enquiry_transfer')->where('affiliate_id', $admin->id)->get();
        }
    } catch (\Exception $e) {}

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_premuim')) {
            $plan = DB::table('app_program_premuim')->where('affiliate_id', $admin->id)->first();
        }
    } catch (\Exception $e) {}

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_student_category')) {
            $student_category = DB::table('app_program_affiliate_student_category')->where('affiliate_id', $admin->id)->get();
        }
    } catch (\Exception $e) {}

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_session')) {
            $admission_session = DB::table('app_program_student_session')->where('affiliate_id', $admin->id)->get();
        }
    } catch (\Exception $e) {}

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_location')) {
            $admission_location = DB::table('app_program_student_location')->where('affiliate_id', $admin->id)->get();
        }
    } catch (\Exception $e) {}

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_enquiry_source')) {
            $sources = DB::table('app_program_enquiry_source')->where('affiliate_id', $admin->id)->orderBy('source')->get();
        }
    } catch (\Exception $e) {}

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('admission_form_field')) {
            if (\Illuminate\Support\Facades\Schema::hasColumn('admission_form_field', 'field_status')) {
                $customFields = DB::table('admission_form_field')->where('field_status', 1)->where('affiliate_id', $admin->id)->get();
            } else {
                $customFields = DB::table('admission_form_field')->where('affiliate_id', $admin->id)->get();
            }
        }
    } catch (\Exception $e) {}

    return view('Admin.admission', [
        'student_class'      => $student_class,
        'student_section'    => $student_section,
        'student_transfer'   => $student_transfer,
        'plan'               => $plan,
        'student_category'   => $student_category,
        'admission_session'  => $admission_session,
        'admission_location' => $admission_location,
        'sources'            => $sources,
        'customFields'       => $customFields,
        'adminlogin'         => $admin
    ]);
}

public function staffadmissionPage()
{
    $teacherlogin = session('teacher_login')[0] ?? null;
    $affiliateId = $teacherlogin->affiliate_id ?? 1487;

    $student_class = collect();
    $student_section = collect();
    $student_transfer = collect();
    $plan = null;
    $student_category = collect();
    $admission_session = collect();
    $admission_location = collect();
    $sources = collect();
    $customFields = collect();

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_class')) {
            $student_class = DB::table('app_program_student_class')->where('affiliate_id', $affiliateId)->get();
        }
    } catch (\Exception $e) {}

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_section')) {
            $student_section = DB::table('app_program_student_section')->where('affiliate_id', $affiliateId)->get();
        }
    } catch (\Exception $e) {}

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_enquiry_transfer')) {
            $student_transfer = DB::table('app_program_enquiry_transfer')->where('affiliate_id', $affiliateId)->get();
        }
    } catch (\Exception $e) {}

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_premuim')) {
            $plan = DB::table('app_program_premuim')->where('affiliate_id', $affiliateId)->first();
        }
    } catch (\Exception $e) {}

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_student_category')) {
            $student_category = DB::table('app_program_affiliate_student_category')->where('affiliate_id', $affiliateId)->get();
        }
    } catch (\Exception $e) {}

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_session')) {
            $admission_session = DB::table('app_program_student_session')->where('affiliate_id', $affiliateId)->get();
        }
    } catch (\Exception $e) {}

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_location')) {
            $admission_location = DB::table('app_program_student_location')->where('affiliate_id', $affiliateId)->get();
        }
    } catch (\Exception $e) {}

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_enquiry_source')) {
            $sources = DB::table('app_program_enquiry_source')->where('affiliate_id', $affiliateId)->orderBy('source')->get();
        }
    } catch (\Exception $e) {}

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('admission_form_field')) {
            if (\Illuminate\Support\Facades\Schema::hasColumn('admission_form_field', 'field_status')) {
                $customFields = DB::table('admission_form_field')->where('field_status', 1)->where('affiliate_id', $affiliateId)->get();
            } else {
                $customFields = DB::table('admission_form_field')->where('affiliate_id', $affiliateId)->get();
            }
        }
    } catch (\Exception $e) {}

    return view('Admin.teacher.staff-admission', [
        'student_class'      => $student_class,
        'student_section'    => $student_section,
        'student_transfer'   => $student_transfer,
        'plan'               => $plan,
        'student_category'   => $student_category,
        'admission_session'  => $admission_session,
        'admission_location' => $admission_location,
        'sources'            => $sources,
        'customFields'       => $customFields,
        'teacherlogin'       => $teacherlogin
    ]);
}



public function delete_student_attendance(Request $request){
    
    

    $id = $request->id;
    
    if($id){
        
        $delete = DB::table('app_program_present_student')->where('id',$id)->delete();
        
          return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
        
    }
}



public function publicAdmissionForm($id)
{
    // 1. Fetch Student Details
    $student_detail = DB::table('app_program_enquiries')
        ->where('id', $id)
        ->first();

    // If student doesn't exist, throw a 404 error
    if (!$student_detail) {
        abort(404, 'Admission record not found.');
    }

    // 2. Fetch Institute (Affiliate) Details
    $adminlogin = DB::table('app_program_affiliate_account')
        ->where('id', $student_detail->affiliate_id)
        ->first();


    // 4. Return to a new public blade view
    return view('Admin.public_admission_form', compact('student_detail', 'adminlogin',));
}


public function publicStudentForm()
{
 $admin = DB::table('app_program_affiliate_account')->first();

return view('Admin.public_student_fill_form', [
 'student_class' => DB::table('app_program_student_class')->where('affiliate_id',$admin->id)->get(),
'student_section' => DB::table('app_program_student_section')->where('affiliate_id',$admin->id)->get(),
'student_transfer' => DB::table('app_program_enquiry_transfer')->where('affiliate_id',$admin->id)->get(),
'plan' => DB::table('app_program_premuim')->where('affiliate_id',$admin->id)->first(),
 'student_category'=> DB::table('app_program_affiliate_student_category')->where('affiliate_id',$admin->id)->get(),
'admission_session'=> DB::table('app_program_student_session')->where('affiliate_id',$admin->id)->get(),
'admission_location'=> DB::table('app_program_student_location')->where('affiliate_id',$admin->id)->get(),
'sources' => DB::table('app_program_enquiry_source')->where('affiliate_id',$admin->id)->orderBy('source')->get(),
 'adminlogin' => $admin
]);


}



    public function ensureStudentSetupTables()
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('app_program_student_class')) {
                \Illuminate\Support\Facades\Schema::create('app_program_student_class', function (\Illuminate\Database\Schema\Blueprint $t) {
                    $t->bigIncrements('id');
                    $t->integer('affiliate_id')->default(1487);
                    $t->string('class_name')->nullable();
                    $t->text('description')->nullable();
                    $t->string('status', 20)->default('1');
                    $t->timestamps();
                });
            }
            if (!\Illuminate\Support\Facades\Schema::hasTable('app_program_student_section')) {
                \Illuminate\Support\Facades\Schema::create('app_program_student_section', function (\Illuminate\Database\Schema\Blueprint $t) {
                    $t->bigIncrements('id');
                    $t->integer('affiliate_id')->default(1487);
                    $t->integer('class_id')->nullable();
                    $t->string('category')->nullable();
                    $t->string('section_name')->nullable();
                    $t->string('section')->nullable();
                    $t->string('status', 20)->default('1');
                    $t->timestamps();
                });
            }
            if (!\Illuminate\Support\Facades\Schema::hasTable('app_program_student_session')) {
                \Illuminate\Support\Facades\Schema::create('app_program_student_session', function (\Illuminate\Database\Schema\Blueprint $t) {
                    $t->bigIncrements('id');
                    $t->integer('affiliate_id')->default(1487);
                    $t->string('session_name')->nullable();
                    $t->integer('is_active')->default(1);
                    $t->string('status', 20)->default('1');
                    $t->timestamps();
                });
            }
            if (!\Illuminate\Support\Facades\Schema::hasTable('app_program_student_location')) {
                \Illuminate\Support\Facades\Schema::create('app_program_student_location', function (\Illuminate\Database\Schema\Blueprint $t) {
                    $t->bigIncrements('id');
                    $t->integer('affiliate_id')->default(1487);
                    $t->string('location_name')->nullable();
                    $t->timestamps();
                });
            }
            if (!\Illuminate\Support\Facades\Schema::hasTable('app_program_enquiry_transfer')) {
                \Illuminate\Support\Facades\Schema::create('app_program_enquiry_transfer', function (\Illuminate\Database\Schema\Blueprint $t) {
                    $t->bigIncrements('id');
                    $t->integer('affiliate_id')->default(1487);
                    $t->string('transfer')->nullable();
                    $t->timestamps();
                });
            }
            if (!\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_student_category')) {
                \Illuminate\Support\Facades\Schema::create('app_program_affiliate_student_category', function (\Illuminate\Database\Schema\Blueprint $t) {
                    $t->bigIncrements('id');
                    $t->integer('affiliate_id')->default(1487);
                    $t->string('category_name')->nullable();
                    $t->string('category')->nullable();
                    $t->string('status', 20)->default('1');
                    $t->timestamps();
                });
            }
            if (!\Illuminate\Support\Facades\Schema::hasTable('app_program_present_student')) {
                \Illuminate\Support\Facades\Schema::create('app_program_present_student', function (\Illuminate\Database\Schema\Blueprint $t) {
                    $t->bigIncrements('id');
                    $t->integer('affiliate_id')->default(1487);
                    $t->bigInteger('student_id')->nullable();
                    $t->string('attendance_value', 50)->default('Present');
                    $t->date('attendance_date')->nullable();
                    $t->timestamps();
                });
            }
            if (!\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_fee')) {
                \Illuminate\Support\Facades\Schema::create('app_program_affiliate_fee', function (\Illuminate\Database\Schema\Blueprint $t) {
                    $t->bigIncrements('id');
                    $t->integer('affiliate_id')->default(1487);
                    $t->bigInteger('student_id')->nullable();
                    $t->decimal('submited_fee', 10, 2)->default(0);
                    $t->string('paid_status', 50)->default('Paid');
                    $t->date('date')->nullable();
                    $t->string('payment_mode', 50)->nullable();
                    $t->timestamps();
                });
            }
            if (!\Illuminate\Support\Facades\Schema::hasTable('student_batches')) {
                \Illuminate\Support\Facades\Schema::create('student_batches', function (\Illuminate\Database\Schema\Blueprint $t) {
                    $t->bigIncrements('id');
                    $t->integer('affiliate_id')->default(1487);
                    $t->string('batch_name')->nullable();
                    $t->time('start_time')->nullable();
                    $t->time('end_time')->nullable();
                    $t->string('status', 20)->default('1');
                    $t->timestamps();
                });
            }

            // Ensure app_program_enquiries has all required admission columns
            if (\Illuminate\Support\Facades\Schema::hasTable('app_program_enquiries')) {
                $enqCols = [
                    'pin_code' => 'string',
                    'school_name_address' => 'text',
                    'previous_marks_percentage' => 'string',
                    'science_marks' => 'string',
                    'maths_marks' => 'string',
                    'mother_occupation' => 'string',
                    'student_adhar_no' => 'string',
                    'father_adhar_no' => 'string',
                    'mother_adhar_no' => 'string',
                    'family_id' => 'string',
                    'srn_no' => 'string',
                    'id_proof' => 'string',
                    'address_proof' => 'string',
                    'fee_due' => 'decimal',
                    'subject_name' => 'string',
                    'form_submission_count' => 'integer',
                    'transport_fee' => 'decimal',
                    'photo' => 'string',
                    'is_admission' => 'integer',
                    'admission_status' => 'integer',
                    'upgrade_status' => 'integer',
                    'course_status' => 'integer',
                    'delete_status' => 'integer',
                    'direct_admission' => 'integer',
                    'status' => 'string',
                    'login_email' => 'string',
                    'login_password' => 'string',
                    'login_status' => 'integer',
                    'total_fee' => 'decimal',
                    'g_total_fee' => 'decimal',
                    'discount' => 'decimal'
                ];
                \Illuminate\Support\Facades\Schema::table('app_program_enquiries', function (\Illuminate\Database\Schema\Blueprint $t) use ($enqCols) {
                    foreach ($enqCols as $col => $type) {
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_enquiries', $col)) {
                            if ($type === 'string') $t->string($col)->nullable();
                            elseif ($type === 'text') $t->text($col)->nullable();
                            elseif ($type === 'integer') $t->integer($col)->default(0)->nullable();
                            elseif ($type === 'decimal') $t->decimal($col, 10, 2)->default(0)->nullable();
                        }
                    }
                });

                // Auto-repair any admissions that had NULLs in status/upgrade/delete
                try {
                    DB::table('app_program_enquiries')
                        ->where(function($q) {
                            $q->where('is_admission', 1)->orWhere('direct_admission', 1)->orWhere('admission_status', 1);
                        })
                        ->update([
                            'is_admission' => 1,
                            'status' => 'DONE',
                            'delete_status' => DB::raw('COALESCE(delete_status, 0)'),
                            'upgrade_status' => DB::raw('COALESCE(upgrade_status, 0)'),
                            'course_status' => DB::raw('COALESCE(course_status, 0)')
                        ]);
                } catch (\Throwable $e) {}
            }

            if (!\Illuminate\Support\Facades\Schema::hasTable('admission_form_field_values')) {
                \Illuminate\Support\Facades\Schema::create('admission_form_field_values', function (\Illuminate\Database\Schema\Blueprint $t) {
                    $t->bigIncrements('id');
                    $t->bigInteger('admission_id')->nullable();
                    $t->bigInteger('field_id')->nullable();
                    $t->text('value')->nullable();
                    $t->timestamps();
                });
            }

            if (!\Illuminate\Support\Facades\Schema::hasTable('affiliate_admission_logs')) {
                \Illuminate\Support\Facades\Schema::create('affiliate_admission_logs', function (\Illuminate\Database\Schema\Blueprint $t) {
                    $t->bigIncrements('id');
                    $t->integer('affiliate_id')->default(1487);
                    $t->bigInteger('student_id')->nullable();
                    $t->bigInteger('admission_id')->nullable();
                    $t->string('action')->nullable();
                    $t->text('note')->nullable();
                    $t->timestamps();
                });
            }
        } catch (\Exception $e) {}
    }

    public function student_transfer_api(Request $request) {
        $this->ensureStudentSetupTables();
        try {
            $affiliate_id = $request->affiliate_id ?? 1487;
            $query = DB::table('app_program_enquiry_transfer')->where('affiliate_id', $affiliate_id);
            if (!empty($request->search)) {
                $query->where('transfer', 'like', '%' . $request->search . '%');
            }
            $data = $query->orderBy('id', 'desc')->get();
            return response()->json(['data' => $data, 'total' => count($data), 'success' => 'success']);
        } catch (\Exception $e) {
            return response()->json(['data' => [], 'total' => 0, 'success' => 'success']);
        }
    }

    public function add_transfer_student(Request $request) {
        $this->ensureStudentSetupTables();
        try {
            $data = array();
            $data['affiliate_id'] = $request->affiliate_id ?? 1487;
            $data['transfer'] = $request->transfer;
            $data['created_at'] = Carbon::now();
            $data['updated_at'] = Carbon::now();

            if (!empty($data['transfer'])) {
                $inserted = DB::table('app_program_enquiry_transfer')->insert($data);
                return response()->json(['data' => $inserted, 'success' => 'success']); 
            } else {
                return response()->json(['success' => 'error', 'message' => 'Transfer name is required']);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => 'error', 'message' => $e->getMessage()], 200);
        }
    }

    public function edit_transfer_student(Request $request) {
        $this->ensureStudentSetupTables();
        try {
            $data = array();
            $data['affiliate_id'] = $request->affiliate_id ?? 1487;
            $data['transfer'] = $request->transfer;
            $data['updated_at'] = Carbon::now();

            if (!empty($data['transfer']) && !empty($request->id)) {
                $updated = DB::table('app_program_enquiry_transfer')->where('id', $request->id)->update($data);
                return response()->json(['data' => $updated, 'success' => 'success']); 
            } else {
                return response()->json(['success' => 'error']);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => 'error', 'message' => $e->getMessage()], 200);
        }
    }

    public function delete_transfer_student(Request $request) {
        $this->ensureStudentSetupTables();
        try {
            $deleted_id = $request->deleted_id ?? $request->id;
            if ($deleted_id) {
                DB::table('app_program_enquiry_transfer')->where('id', $deleted_id)->delete();
            }
            return response()->json(['success' => 'success']);
        } catch (\Exception $e) {
            return response()->json(['success' => 'error', 'message' => $e->getMessage()], 200);
        }
    }

    /* ==========================================================
     *  LIBRARY MODULE (Class, Section, Batch, Student Name, Date, InTime, OutTime, Remarks)
     * ========================================================== */

    private function ensureLibraryLogsTable()
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('app_program_library_logs')) {
                \Illuminate\Support\Facades\Schema::create('app_program_library_logs', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('affiliate_id')->nullable();
                    $table->string('class')->nullable();
                    $table->string('section')->nullable();
                    $table->string('batch')->nullable();
                    $table->string('student_name')->nullable();
                    $table->date('date')->nullable();
                    $table->string('intime')->nullable();
                    $table->string('outtime')->nullable();
                    $table->text('remarks')->nullable();
                    $table->timestamps();
                });
            } else {
                \Illuminate\Support\Facades\Schema::table('app_program_library_logs', function (\Illuminate\Database\Schema\Blueprint $table) {
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_library_logs', 'class')) {
                        $table->string('class')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_library_logs', 'section')) {
                        $table->string('section')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_library_logs', 'batch')) {
                        $table->string('batch')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_library_logs', 'student_name')) {
                        $table->string('student_name')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_library_logs', 'date')) {
                        $table->date('date')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_library_logs', 'intime')) {
                        $table->string('intime')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_library_logs', 'outtime')) {
                        $table->string('outtime')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_library_logs', 'remarks')) {
                        $table->text('remarks')->nullable();
                    }
                });
            }
        } catch (\Exception $e) {}
    }

    public function library_logs(Request $request)
    {
        $this->ensureLibraryLogsTable();
        return view('Admin.library');
    }

    public function staff_library_logs(Request $request)
    {
        $this->ensureLibraryLogsTable();
        return view('Admin.teacher.library');
    }

    public function view_library_logs_api(Request $request)
    {
        $this->ensureLibraryLogsTable();
        $affiliate_id = $request->affiliate_id;
        $class = $request->class;
        $section = $request->section;
        $batch = $request->batch;
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $search = $request->search;

        $query = DB::table('app_program_library_logs');

        if (!empty($affiliate_id)) {
            $query->where('affiliate_id', $affiliate_id);
        }

        if (!empty($class) && $class !== 'all' && $class !== 'Select Class') {
            $query->where('class', $class);
        }

        if (!empty($section) && $section !== 'all' && $section !== 'Select Section') {
            $query->where('section', $section);
        }

        if (!empty($batch) && $batch !== 'all' && $batch !== 'Select Batch') {
            $query->where('batch', $batch);
        }

        if (!empty($from_date) && !empty($to_date)) {
            $query->whereBetween('date', [$from_date, $to_date]);
        } elseif (!empty($from_date)) {
            $query->where('date', '>=', $from_date);
        } elseif (!empty($to_date)) {
            $query->where('date', '<=', $to_date);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'like', '%' . $search . '%')
                  ->orWhere('class', 'like', '%' . $search . '%')
                  ->orWhere('section', 'like', '%' . $search . '%')
                  ->orWhere('batch', 'like', '%' . $search . '%')
                  ->orWhere('remarks', 'like', '%' . $search . '%')
                  ->orWhere('intime', 'like', '%' . $search . '%')
                  ->orWhere('outtime', 'like', '%' . $search . '%');
            });
        }

        $enquiries = $query->orderBy('id', 'desc')->paginate(10);

        return response()->json([
            'data' => $enquiries->items(),
            'current_page' => $enquiries->currentPage(),
            'last_page' => $enquiries->lastPage(),
            'per_page' => $enquiries->perPage(),
            'total' => $enquiries->total(),
            'success' => 'success'
        ]);
    }

    public function add_library_log(Request $request)
    {
        try {
            $this->ensureLibraryLogsTable();
            $data = [
                'affiliate_id' => $request->affiliate_id,
                'class' => $request->class,
                'section' => $request->section,
                'batch' => $request->batch,
                'student_name' => $request->student_name,
                'date' => $request->date ?: date('Y-m-d'),
                'intime' => $request->intime,
                'outtime' => $request->outtime,
                'remarks' => $request->remarks,
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now(),
            ];

            $id = DB::table('app_program_library_logs')->insertGetId($data);
            return response()->json([
                'data' => $id,
                'message' => 'Library entry added successfully!',
                'success' => 'success'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to save: ' . $e->getMessage(),
                'success' => 'error'
            ], 500);
        }
    }

    public function edit_library_log(Request $request)
    {
        try {
            $this->ensureLibraryLogsTable();
            $id = $request->id;
            if (empty($id)) {
                return response()->json(['message' => 'Invalid ID', 'success' => 'error']);
            }

            $data = [
                'class' => $request->class,
                'section' => $request->section,
                'batch' => $request->batch,
                'student_name' => $request->student_name,
                'date' => $request->date,
                'intime' => $request->intime,
                'outtime' => $request->outtime,
                'remarks' => $request->remarks,
                'updated_at' => \Carbon\Carbon::now(),
            ];

            DB::table('app_program_library_logs')->where('id', $id)->update($data);

            return response()->json([
                'message' => 'Library entry updated successfully!',
                'success' => 'success'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Update failed: ' . $e->getMessage(),
                'success' => 'error'
            ], 500);
        }
    }

    public function delete_library_log(Request $request)
    {
        $this->ensureLibraryLogsTable();
        $id = $request->id ?: $request->deleted_id;
        if (!empty($id)) {
            DB::table('app_program_library_logs')->where('id', $id)->delete();
            return response()->json(['message' => 'Entry deleted successfully', 'success' => 'success']);
        }
        return response()->json(['message' => 'Invalid ID', 'success' => 'error']);
    }

    public function export_library_logs_excel(Request $request)
    {
        $this->ensureLibraryLogsTable();
        $affiliate_id = $request->affiliate_id;
        $class = $request->class;
        $section = $request->section;
        $batch = $request->batch;
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $search = $request->search;

        $query = DB::table('app_program_library_logs');
        if (!empty($affiliate_id)) {
            $query->where('affiliate_id', $affiliate_id);
        }
        if (!empty($class) && $class !== 'all') {
            $query->where('class', $class);
        }
        if (!empty($section) && $section !== 'all') {
            $query->where('section', $section);
        }
        if (!empty($batch) && $batch !== 'all') {
            $query->where('batch', $batch);
        }
        if (!empty($from_date) && !empty($to_date)) {
            $query->whereBetween('date', [$from_date, $to_date]);
        }
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'like', '%' . $search . '%')
                  ->orWhere('class', 'like', '%' . $search . '%')
                  ->orWhere('section', 'like', '%' . $search . '%')
                  ->orWhere('batch', 'like', '%' . $search . '%')
                  ->orWhere('remarks', 'like', '%' . $search . '%');
            });
        }

        $records = $query->orderBy('id', 'desc')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="library_logs_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($records) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Sr No.', 'Class', 'Section', 'Batch', 'Student Name', 'Date', 'In Time', 'Out Time', 'Remarks']);
            $sr = 1;
            foreach ($records as $row) {
                fputcsv($file, [
                    $sr++,
                    $row->class ?? '',
                    $row->section ?? '',
                    $row->batch ?? '',
                    $row->student_name ?? '',
                    $row->date ?? '',
                    $row->intime ?? '',
                    $row->outtime ?? '',
                    $row->remarks ?? '',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

}











