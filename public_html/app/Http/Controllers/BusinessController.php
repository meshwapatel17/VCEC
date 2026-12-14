<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DB;

class BusinessController extends Controller
{
    
    
    public function business_listing_signup(Request $request) {
        
        $password="";
        $business_address="";
        $contact="";
        $profile="";
        
        if($request->password){
           $password=$request->password; 
        }else{
            $password=md5(123);
            
        }
        
        if($request->business_address){
           $business_address=$request->business_address; 
        }else{
            $business_address="Not Available";
            
        }
        if($request->contact){
           $contact=$request->contact; 
        }else{
            $contact="Not Available";
            
        }
        
        if($request->logo){
           $profile=$request->logo; 
        }else{
            $profile="Not Available";
            
        }
        
    $data=array();
    
    $data['affiliate_id']=$request->affiliate_id;
    $data['email']=$request->email;
    $data['profile']=$profile;
    $data['password']=$password;
    $data['business_address']=$business_address;
    $data['business_type']="Coaching Institutes";
    $data['business_name']=$request->business_name;
    $data['name']=$request->business_name;
    $data['contact']=$request->contact;
    $data['created_at']=$request->created_at;
    $data['country_code']="91";
    $data['verified']="yes";
    $data['status']="active";
    
    $olddata=DB::table('dc_affiliate_account')->where('email',$request->email)->first();
    
   
    if(empty($olddata)){
        
    $id=DB::table('dc_affiliate_account')->insertGetId($data);
    
    return response()->json([
              'data' => $id,
              'success' => '1'
            ]);

        
    }else{
         $id=$olddata->id;
         
          return response()->json([
              'data' => $id,
              'success' => '1'
            ]);
        
    }
    

      
         
   }
   
 //institute listing
public function seller_institute_list(Request $request){
  
  

  $lister_id = $request->lister_id;
  
  $type_of_school = $request->type_of_school;
  $school_name = $request->school_name;
  
  $short_description = $request->short_description;
  $sd = str_replace("'", "\'", $short_description);
  
  $full_description = $request->full_description;
  $fd = str_replace("'", "\'", $full_description);
  
  $name = $request->name;
  $email = $request->email;
  $contact = $request->contact;
  
  
  $alt_email = $request->alt_email;
  $alt_contact = $request->alt_contact;
  

  $street_address = $request->street_address;
  $pincode = $request->pincode;
  $area = $request->area;
  $city = $request->city;
  $state = $request->state;
  $country = $request->country;
  
  $address = $street_address.' , '.$area.' , '.$city.' , '.$state.' '.$pincode.' '.$country;
  
  
  $website = $request->website;
  $app_url = $request->app_url;
  
  $twitter_url = $request->twitter_url;
  $facebook_url = $request->facebook_url;
  $instagram_url = $request->instagram_url;
  $youtube_url = $request->youtube_url;
  
  
  
  
  $since = $request->since;
  $coaching_category = $request->coaching_category;
  $coaching_tagget = $request->coaching_tag;
   $coaching_tag = implode(',', $coaching_tagget);
 


    $language_knownget = $request->language_known;
    $language_known = implode(',', $language_knownget);
    $payment_modeget = $request->payment_mode;
    $payment_mode = implode(',', $payment_modeget);
    $total_students = $request->total_students;
    $course_material = $request->course_material;
    $demo_class = $request->demo_class;
  
        
        $file = $request->file('logo');
        $unique_id = uniqid();
        $filename = $unique_id.'.'.$file->getClientOriginalExtension();
        $destinationPath1 = public_path('storage/businesslisting/');
        
        $request->logo->move(public_path('storage/businesslisting/'),$filename);
        
        $url = "/storage/businesslisting/$filename";

   

  
  $db_slug = DB::table('dc_affiliate')
     ->where('school_name', '=', $school_name)
    
     ->get();
     
        $count = $db_slug->count();
     
   
   
        if ($count > 0) {
      
        
        
        $slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($school_name.'-'.$count)));
        
        $update_institute_flag = DB::UPDATE("UPDATE dc_affiliate_account set institute_added='Yes' where id='$lister_id'");
        
  
        $school_list = DB::INSERT("INSERT INTO dc_affiliate (lister_id,school_name,email,contact,address,street_address,pincode,area,city,state,country,short_description,full_description,since,coaching_category,coaching_label,language_known,payment_mode,course_material,demo_class_offered,total_students,website_url,twitter_url,facebook_url,instagram_url,youtube_url,app_url,logo,affiliate_type,url_slug) values('$lister_id','$school_name','$alt_email','$alt_contact','$address','$street_address','$pincode','$area','$city','$state','$country','$sd','$fd','$since','$coaching_category','$coaching_tag','$language_known','$payment_mode','$course_material','$demo_class','$total_students','$website','$twitter_url','$facebook_url','$instagram_url','$youtube_url','$app_url','$url','Institute','$slug')");
  
              return response()->json([
              'data' => '1',
              'success' => '1'
            ]);        
        
        $alternative_email = "";
        $alternative_contact = "";
        
        
        if($alt_email == $email){
            
            
            $alternative_email = "";
            
        }else{
            
            $alternative_email = $alt_email;
            
            
            
            
        }
        
        
        if($alt_contact == $contact){
            
           $alternative_contact = "";
            
        }else{
            
           $alternative_contact = $alt_contact;
            
            
            
        }
        
        
        
        $ch = curl_init();
    
        curl_setopt($ch, CURLOPT_URL, 'https://api.sendinblue.com/v3/contacts/'.$email.'');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        
        curl_setopt($ch, CURLOPT_POSTFIELDS, "{\"attributes\": {\"INSTITUTE_NAME\": \"$school_name\",\"WHATSAPP\": \"+91$alternative_contact\",\"ALTERNATIVE_EMAIL\": \"$alternative_email\",\"STATUS\": \"Under Review\",\"INSTITUTE_PREVIEW_LINK\": \"https://digitalclassworld.com/business-listing/coaching/$slug\"},\"listIds\": [16,17],\"emailBlacklisted\": false,\"smsBlacklisted\": false}");
        
        $headers = array();
        $headers[] = 'Accept: application/json';
        $headers[] = 'Content-Type: application/json';
        $headers[] = 'Api-Key: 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';
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }
        curl_close($ch);
       
        $this->sendinstituteaddedunderReview($email,$name,$school_name,$slug);
        
     
  
       }else{
        
       
        $slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($school_name)));
        
        
        $update_institute_flag = DB::UPDATE("UPDATE dc_affiliate_account set institute_added='Yes' where id='$lister_id'");
        
        
      
        $school_list = DB::INSERT("INSERT INTO dc_affiliate (lister_id,type_of_school,school_name,email,contact,address,street_address,pincode,area,city,state,country,short_description,full_description,since,coaching_category,coaching_label,language_known,payment_mode,course_material,demo_class_offered,total_students,website_url,twitter_url,facebook_url,instagram_url,youtube_url,app_url,logo,affiliate_type,url_slug) values('$lister_id','$type_of_school','$school_name','$alt_email','$alt_contact','$address','$street_address','$pincode','$area','$city','$state','$country','$sd','$fd','$since','$coaching_category','$coaching_tag','$language_known','$payment_mode','$course_material','$demo_class','$total_students','$website','$twitter_url','$facebook_url','$instagram_url','$youtube_url','$app_url','$url','Institute','$slug')");
  
         return response()->json([
              'data' => $school_list,
              'success' => '1'
            ]);
        
        $alternative_email = "";
        $alternative_contact = "";
        
        
        if($alt_email == $email){
            
            $alternative_email = "";
            
            
        }else{
            
            $alternative_email = $alt_email;
            
            
        }
        
        
        if($alt_contact == $contact){
             $alternative_contact = "";
            
            
        }else{
            
            $alternative_contact = $alt_contact;
           
            
        }
        
        
        
        $ch = curl_init();
    
        curl_setopt($ch, CURLOPT_URL, 'https://api.sendinblue.com/v3/contacts/'.$email.'');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        
        curl_setopt($ch, CURLOPT_POSTFIELDS, "{\"attributes\": {\"INSTITUTE_NAME\": \"$school_name\",\"WHATSAPP\": \"+91$alternative_contact\",\"ALTERNATIVE_EMAIL\": \"$alternative_email\",\"STATUS\": \"Under Review\",\"INSTITUTE_PREVIEW_LINK\": \"https://digitalclassworld.com/business-listing/coaching/$slug\"},\"listIds\": [16,17],\"emailBlacklisted\": false,\"smsBlacklisted\": false}");
        
        $headers = array();
        $headers[] = 'Accept: application/json';
        $headers[] = 'Content-Type: application/json';
        $headers[] = 'Api-Key: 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';
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }
        curl_close($ch);
        
        $this->sendinstituteaddedunderReview($email,$name,$school_name,$slug);
       
        }
  
   
    
     
  
}

function sendinstituteaddedunderReview($usr_email,$usr_name,$usr_institute_name,$slug){
    
$url = "https://api.sendinblue.com/v3/smtp/email";
$curl = curl_init($url);
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$headers = array(
   "accept: application/json",
   "api-key: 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",
   "content-type: application/json",
);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);



$data = <<<DATA
{  
   "to":[  
      {  
         "email":"$usr_email",
         "name":"$usr_name"
      }
   ],
   "templateId":35,
   "params":{  
      "INSTITUTE_NAME":"$usr_institute_name",
      "INSTITUTE_PREVIEW_LINK":"https://digitalclassworld.com/business-listing/coaching/$slug"
   },
   "headers":{  
      "charset":"iso-8859-1"
   }
}
DATA;

curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

//for debug only!
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curl,CURLOPT_RETURNTRANSFER,1);

$resp = curl_exec($curl);
curl_close($curl);
//var_dump($resp);
    
}


   public function all_listed_institutes(Request $request){
       
        $all_institutes =  DB::table('dc_affiliate')
    ->where('lister_id', '=', $request->lister_id)
    ->get();
    
     return response()->json([
              'data' => $all_institutes,
              'success' => '1'
            ]);
        
   } 
   
   public function edit_listed_institutes($id){
       
       $institutes=DB::table('dc_affiliate')->where('id',$id)->first();
       
       return view('Admin.business_listing.edit_listing',compact('institutes'));
   }
   public function staff_edit_listed_institutes($id){
       
       $institutes=DB::table('dc_affiliate')->where('id',$id)->first();
       
       return view('Admin.teacher.business_listing.edit_listing',compact('institutes'));
   }
   
 public function seller_institute_edit(Request $request){
  
  $lister_id = $request->lister_id;
  $school_id = $request->school_id;
  
  $school_name = $request->school_name;
  
  $short_description = $request->short_description;
  $full_description = $request->full_description;

  $sd = str_replace("'", "\'", $short_description);
  $fd = str_replace("'", "\'", $full_description);
  
  $email = $request->email;
  $contact = $request->contact;
  
  $street_address = $request->street_address;
  $pincode = $request->pincode;
  $area = $request->area;
  $city = $request->city;
  $state = $request->state;
  $country = $request->country;
  
  
  $address = $street_address.' , '.$area.' , '.$city.' , '.$state.' '.$pincode.' '.$country;
  
  
  $website = $request->website;
  $app_url = $request->app_url;
  
  $twitter_url = $request->twitter_url;
  $facebook_url = $request->facebook_url;
  $instagram_url = $request->instagram_url;
  $youtube_url = $request->youtube_url;
  
  
  
  
  $since = $request->since;
  
  $language_known = $request->language_known;
  $total_students = $request->total_students;
  $course_material = $request->course_material;
  $demo_class = $request->demo_class;
  $payment_mode = $request->payment_mode;
  
  
  
  $logo = $request->file('logo');
  
  if($request->hasFile('logo')){
    
    
   
        $file = $request->file('logo');
        $unique_id = uniqid();
        $filename = $unique_id.'.'.$file->getClientOriginalExtension();
        $destinationPath1 = public_path('storage/businesslisting/');
        
        $request->logo->move(public_path('storage/businesslisting/'),$filename);
        
        $url = "/storage/businesslisting/$filename";

    
    $institue_edit  = DB::UPDATE("UPDATE dc_affiliate set lister_id='$lister_id',school_name='$school_name',email='$email',contact='$contact',address='$address',street_address='$street_address',pincode='$pincode',area='$area',city='$city',state='$state',country='$country',short_description='$sd',full_description='$fd',since='$since',payment_mode='$payment_mode',language_known='$language_known',course_material='$course_material',demo_class_offered='$demo_class',total_students='$total_students',website_url='$website',twitter_url='$twitter_url',facebook_url='$facebook_url',instagram_url='$instagram_url',youtube_url='$youtube_url',app_url='$app_url',logo='$url',affiliate_type='Institute' where id='$school_id'");
 
    
    echo 1;
  }else{
    
    $institue_edit  = DB::UPDATE("UPDATE dc_affiliate set lister_id='$lister_id',school_name='$school_name',email='$email',contact='$contact',address='$address',street_address='$street_address',pincode='$pincode',area='$area',city='$city',state='$state',country='$country',short_description='$sd',full_description='$fd',since='$since',payment_mode='$payment_mode',language_known='$language_known',course_material='$course_material',demo_class_offered='$demo_class',total_students='$total_students',website_url='$website',twitter_url='$twitter_url',facebook_url='$facebook_url',instagram_url='$instagram_url',youtube_url='$youtube_url',app_url='$app_url',affiliate_type='Institute' where id='$school_id'");
 
    echo 1;
  }
  
  
  
  
  
  
}
   
   
      
     public function searchcoursesnew(Request $request){
         
        
        $search=$request->search;
      
        $result=DB::table('dc_elearn_course')
         ->join('dc_elearn_sub_categories','dc_elearn_sub_categories.id','dc_elearn_course.sub_category_id')
         ->select('dc_elearn_course.*','dc_elearn_sub_categories.name as sub_name')
        ->where('dc_elearn_course.course_name', 'like', '%' . $search . '%')
        ->where('dc_elearn_course.course_status','=','active')
        ->get();

             return response()->json([
          'data' => $result,
          'success' => 'success'
      ]); 
     }

}