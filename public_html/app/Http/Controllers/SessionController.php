<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DB;

class SessionController extends Controller
{
    
    
    public function adminSession(Request $request) {
      
      if($request->session()->get('admin_login')){
        
        foreach($request->session()->get('admin_login') as $adminlogin){
            
           $admin_login = $adminlogin->id;
             
           
         }
          
          
          return view('Admin.index');
          
         
      }else{
          
          return view('admin/login');
          
      }
        
      
         
   }
    
  public function logout(Request $request)
{
  
   
    if($request->session()->get('ApplicationLogin')){
        
      
        // Alternatively, if you only want to clear specific session data, you can use:
    $request->session()->forget('ApplicationLogin');
    $request->session()->forget('admin_login');
    

    // Redirect to the admin login page
    return redirect('application/login');
        
    }else{
        
        
        // Alternatively, if you only want to clear specific session data, you can use:
    $request->session()->forget('admin_login');
    

    // Redirect to the admin login page
    return redirect('admin/login');
    }
   
    
}


   public function send_otp(Request $request){
   
    $number = $request->number;
    
    $check_login = DB::table('app_program_affiliate_account')
    ->where('contact', '=', $number)
    ->first();
    
    if(is_null($check_login)){
        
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
public function verify_otp(Request $request){
  
  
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
   
// Registration

public function registration_done(Request $request){
    

  $business_name = $request->business_name;
  $source = $request->source;
 

  $business_name = Str::upper($business_name);
  
 
  $email = $request->email;
  $contact = $request->contact;
  $password_show = $request->password;
  $password = md5($request->password);

  date_default_timezone_set("Asia/Kolkata");
  $timestamp = date("Y-m-d H:i:s");

 

  $reg = DB::table('app_program_affiliate_account')
  ->where('email', '=', $email)
  ->orwhere('contact', '=', $contact)
  ->first();
  

  
  if (is_null($reg)) {


      $db_slug = DB::table('app_program_affiliate_account')
      ->where('business_name', '=', $business_name)
      ->get();
      
      $count = $db_slug->count();
      

      if ($count > 0) {
          
          $url_slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($business_name.'-'.$count)));

      }else{

          $url_slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($business_name)));
          
      }

      // $signup  = DB::INSERT("INSERT INTO app_program_affiliate_account (business_name,email,contact,password,otp_verified,url_slug,created_at) values('$business_name','$email','$contact','$password','Verified','$url_slug','$timestamp')");
 

  $signupdata = array();
  $signupdata['business_name'] =$business_name;
  $signupdata['url_slug'] =$url_slug;
  $signupdata['email'] =$email;
  $signupdata['password_show'] =$password_show;
  $signupdata['password'] =$password;
  $signupdata['contact'] = $contact;
  $signupdata['source'] = $source;
  $signupdata['otp_verified'] ="Verified";
  $signupdata['status'] ="1";
  
 

  $signup= DB::table('app_program_affiliate_account')->insert($signupdata);
  
        $datacrm =array();
        $datacrm['list_id']= "27";
        $datacrm['disposition']= "NEW";
        $datacrm['name']= $business_name;
        $datacrm['business_name']= $email;
        $datacrm['lead_source']= $source;
        $datacrm['email']= $business_name;
        $datacrm['phone']= $contact;
        $datacrm['followup_date']= now()->toDateString();
        $datacrm['lead_score']= "50";
        $datacrm['admin_id']= "14";
        $datacrm['delete_status']= "0";
        $crm_insert = DB::connection('mysql2')->table('contacts')->insert($datacrm);
            
            //End CRM


      $datares =  DB::table('app_program_affiliate_account')
      ->where('email', '=', $email)
      ->get();
      $data =  DB::table('app_program_affiliate_account')
      ->where('email', '=', $email)
      ->first();

if($request->login_from === "Application"){
    
    
      session()->put('admin_login',$datares);
      session()->put('ApplicationLogin','true');
      
}else{
       session()->put('admin_login',$datares);  
}
        // $this->sendinbluesendAPPEMAIL($email,$business_name);
        
        $this->storewhatsappcontact($business_name,$email,$contact);
        //  $this->sendwhatsappmessagetobhargav($business_name,$contact,$email);
         $this->sendwhatsappmessagetotushar($business_name,$contact,$email);
        $this->sendwhatsappmessage($business_name,$contact);

    
    return response()->json([
    'data' => $data,
    'success' => '1'
]);

  }else{

      echo 0;

  }    

}


function storewhatsappcontact($name,$email,$contact){


 $ch = curl_init();

curl_setopt($ch, CURLOPT_URL, 'https://api.interakt.ai/v1/public/track/users/');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "{\n\"countryCode\": \"+91\",\n\"phoneNumber\": \"$contact\",\n\"callbackData\": \"signup\",\n\"traits\": {\n\"name\": \"$name\",\n\"email\": \"$email\"\n},\n\"tags\": [\"Website\", \"Partner_Program\"],\n\"type\": \"Template\",\n\"template\": {\n\"name\": \"tutor_notification\",\n\"languageCode\": \"en\",\n\"bodyValues\": [\n \"$name\"\n]\n}\n}");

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
curl_setopt($ch, CURLOPT_POSTFIELDS, "{\n\"countryCode\": \"+91\",\n\"phoneNumber\": \"$contact\",\n\"callbackData\": \"signup\",\n\"type\": \"Template\",\n\"template\": {\n\"name\": \"partner_signup_ma\",\n\"languageCode\": \"en\",\n\"bodyValues\": [\n\"$name\"\n]\n}\n}");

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



public function adminsocialauth(Request $request){
    

 
    $business_name = $request->name;  
    $email = $request->email;
    $source = $request->source;


    $auth = DB::table('app_program_affiliate_account')
    ->where('email', '=', $email)
    
    ->first();
    
    if (is_null($auth)) {
        
         $db_slug = DB::table('app_program_affiliate_account')
      ->where('business_name', '=', $business_name)
      ->get();
      
      $count = $db_slug->count();
      

      if ($count > 0) {
          
          $url_slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($business_name.'-'.$count)));

      }else{

          $url_slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($business_name)));
          
      }
      
        $signupdata = array();
        $signupdata['business_name'] =$business_name;
        $signupdata['email'] =$email;
        $signupdata['url_slug'] =$url_slug;
        $signupdata['status'] ="1";
        $signupdata['source'] =$source;
   
      
      
      $signup= DB::table('app_program_affiliate_account')->insert($signupdata);


      $data =  DB::table('app_program_affiliate_account')
      ->where('email', '=', $email)
      ->where('status', '=', '1')
      ->get();

      session()->put('admin_login',$data);
         $contact="Not Available";
    //   $this->sendwhatsappmessagetobhargav($business_name,$contact,$email);
       $this->sendwhatsappmessagetotushar($business_name,$contact,$email);
        // $this->sendinbluesendAPPEMAIL($email,$business_name);
      

        
        
            return response()->json([
    'data' => '1',
    'success' => '1'
]);

   }
   
   else{
     

   
    
      $data =  DB::table('app_program_affiliate_account')
     ->where('email', '=', $email)
           ->where('status', '=', '1')

     
     ->get();
   
     
       
   
      session()->put('admin_login',$data);
   
      return response()->json([
    'data' => "0",
    'success' => '1'
]);

   
     
    
   }
   }
   



// End Social Signup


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
   "templateId":186,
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

 function sendwhatsappmessagetobhargav($business_name,$contact,$email){
     
     $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, 'https://api.interakt.ai/v1/public/message/');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "{\n\"countryCode\": \"91\",\n\"phoneNumber\": \"9925602777\",\n\"callbackData\": \"activation\",\n\"type\": \"Template\",\n\"template\": {\n\"name\": \"admin_signup\",\n\"languageCode\": \"en\",\n\"bodyValues\": [\n\"$business_name\",\n\"$contact\",\n\"$email\"\n]\n}\n}");
        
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
 function sendwhatsappmessagetotushar($business_name,$contact,$email){
     
     $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, 'https://api.interakt.ai/v1/public/message/');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "{\n\"countryCode\": \"91\",\n\"phoneNumber\": \"9173860404\",\n\"callbackData\": \"activation\",\n\"type\": \"Template\",\n\"template\": {\n\"name\": \"admin_signup\",\n\"languageCode\": \"en\",\n\"bodyValues\": [\n\"$business_name\",\n\"$contact\",\n\"$email\"\n]\n}\n}");
        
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

}