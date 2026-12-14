<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DB;

class CourseLisitngController extends Controller
{
    
    

  
  public function tutor_signup(Request $request){
 
 $affiliate_id = $request->affiliate_id;  
 $name = $request->business_name;  
 $company_name = $request->business_name;  
 $country = "India";  
 $address = $request->business_address;  
 $email = $request->email;  
 $profile = $request->logo;  
 $contact = $request->contact;  
 $password = $request->password;
 $source = "Partner Dashboard"; 

 $tutor_want_to = "0";
 $tutor_no_of_students = "0";
 $profile_status = "Verified";
 $verified = "yes";
 
 
 date_default_timezone_set("Asia/Kolkata");
 $timestamp = date("Y-m-d H:i:s");
 
 $reg = DB::table('dc_elearn_tutor')
 ->where('email', '=', $email)
 ->where('affiliate_id', '=', $affiliate_id)
 ->first();

 
 if (is_null($reg)) {
  
        $register=DB::INSERT("INSERT INTO dc_elearn_tutor(tracking_source,name,email,contact,password,address,country,status,created_at,tutor_from,tutor_want_to,tutor_no_of_students,company_name,profile,profile_status,verified,affiliate_id) values('$source','$name','$email','$contact','$password','$address','$country','active','$timestamp','Website','$tutor_want_to','$tutor_no_of_students','$company_name','$profile','$profile_status','$verified','$affiliate_id')");


        $data =  DB::table('dc_elearn_tutor')
          ->where('email', '=', $email)
          ->first();
        $id=$data->id;
        return response()->json([
              'data' => $id,
              'success' => '1'
            ]);
         
  
        }else{
      
                 $data =  DB::table('dc_elearn_tutor')
          ->where('email', '=', $email)
          ->where('status','=','active')
          ->first();
        $id=$data->id;
         return response()->json([
              'data' => $id,
              'success' => '1'
            ]);
      
        }
}
   
 //institute listing
// public function seller_institute_list(Request $request){
  
  
 
//   $lister_id = $request->lister_id;
  
//   $school_name = $request->school_name;
  
//   $short_description = $request->short_description;
//   $sd = str_replace("'", "\'", $short_description);
  
//   $full_description = $request->full_description;
//   $fd = str_replace("'", "\'", $full_description);
  
//   $name = $request->name;
//   $email = $request->email;
//   $contact = $request->contact;
  
  
//   $alt_email = $request->alt_email;
//   $alt_contact = $request->alt_contact;
  

//   $street_address = $request->street_address;
//   $pincode = $request->pincode;
//   $area = $request->area;
//   $city = $request->city;
//   $state = $request->state;
//   $country = $request->country;
  
//   $address = $street_address.' , '.$area.' , '.$city.' , '.$state.' '.$pincode.' '.$country;
  
  
//   $website = $request->website;
//   $app_url = $request->app_url;
  
//   $twitter_url = $request->twitter_url;
//   $facebook_url = $request->facebook_url;
//   $instagram_url = $request->instagram_url;
//   $youtube_url = $request->youtube_url;
  
  
  
  
//   $since = $request->since;
//   $coaching_category = $request->coaching_category;
//   $coaching_tagget = $request->coaching_tag;
//   $coaching_tag = implode(',', $coaching_tagget);
 


//     $language_knownget = $request->language_known;
//     $language_known = implode(',', $language_knownget);
//     $payment_modeget = $request->payment_mode;
//     $payment_mode = implode(',', $payment_modeget);
//     $total_students = $request->total_students;
//     $course_material = $request->course_material;
//     $demo_class = $request->demo_class;
  
        
//         $file = $request->file('logo');
//         $unique_id = uniqid();
//         $filename = $unique_id.'.'.$file->getClientOriginalExtension();
//         $destinationPath1 = public_path('storage/businesslisting/');
        
//         $request->logo->move(public_path('storage/businesslisting/'),$filename);
        
//         $url = "/storage/businesslisting/$filename";

   

  
//   $db_slug = DB::table('dc_affiliate')
//      ->where('school_name', '=', $school_name)
    
//      ->get();
     
//         $count = $db_slug->count();
     
   
   
//         if ($count > 0) {
      
        
        
//         $slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($school_name.'-'.$count)));
        
//         $update_institute_flag = DB::UPDATE("UPDATE dc_affiliate_account set institute_added='Yes' where id='$lister_id'");
        
  
//         $school_list = DB::INSERT("INSERT INTO dc_affiliate (lister_id,school_name,email,contact,address,street_address,pincode,area,city,state,country,short_description,full_description,since,coaching_category,coaching_label,language_known,payment_mode,course_material,demo_class_offered,total_students,website_url,twitter_url,facebook_url,instagram_url,youtube_url,app_url,logo,affiliate_type,url_slug) values('$lister_id','$school_name','$alt_email','$alt_contact','$address','$street_address','$pincode','$area','$city','$state','$country','$sd','$fd','$since','$coaching_category','$coaching_tag','$language_known','$payment_mode','$course_material','$demo_class','$total_students','$website','$twitter_url','$facebook_url','$instagram_url','$youtube_url','$app_url','$url','Institute','$slug')");
  
//               return response()->json([
//               'data' => '1',
//               'success' => '1'
//             ]);        
        
//         $alternative_email = "";
//         $alternative_contact = "";
        
        
//         if($alt_email == $email){
            
            
//             $alternative_email = "";
            
//         }else{
            
//             $alternative_email = $alt_email;
            
            
            
            
//         }
        
        
//         if($alt_contact == $contact){
            
//           $alternative_contact = "";
            
//         }else{
            
//           $alternative_contact = $alt_contact;
            
            
            
//         }
        
        
        
//         $ch = curl_init();
    
//         curl_setopt($ch, CURLOPT_URL, 'https://api.sendinblue.com/v3/contacts/'.$email.'');
//         curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//         curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        
//         curl_setopt($ch, CURLOPT_POSTFIELDS, "{\"attributes\": {\"INSTITUTE_NAME\": \"$school_name\",\"WHATSAPP\": \"+91$alternative_contact\",\"ALTERNATIVE_EMAIL\": \"$alternative_email\",\"STATUS\": \"Under Review\",\"INSTITUTE_PREVIEW_LINK\": \"https://digitalclassworld.com/business-listing/coaching/$slug\"},\"listIds\": [16,17],\"emailBlacklisted\": false,\"smsBlacklisted\": false}");
        
//         $headers = array();
//         $headers[] = 'Accept: application/json';
//         $headers[] = 'Content-Type: application/json';
//         $headers[] = 'Api-Key: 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';
//         curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
//         $result = curl_exec($ch);
//         if (curl_errno($ch)) {
//             echo 'Error:' . curl_error($ch);
//         }
//         curl_close($ch);
       
//         $this->sendinstituteaddedunderReview($email,$name,$school_name,$slug);
        
     
  
//       }else{
        
       
//         $slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($school_name)));
        
        
//         $update_institute_flag = DB::UPDATE("UPDATE dc_affiliate_account set institute_added='Yes' where id='$lister_id'");
        
        
      
//         $school_list = DB::INSERT("INSERT INTO dc_affiliate (lister_id,school_name,email,contact,address,street_address,pincode,area,city,state,country,short_description,full_description,since,coaching_category,coaching_label,language_known,payment_mode,course_material,demo_class_offered,total_students,website_url,twitter_url,facebook_url,instagram_url,youtube_url,app_url,logo,affiliate_type,url_slug) values('$lister_id','$school_name','$alt_email','$alt_contact','$address','$street_address','$pincode','$area','$city','$state','$country','$sd','$fd','$since','$coaching_category','$coaching_tag','$language_known','$payment_mode','$course_material','$demo_class','$total_students','$website','$twitter_url','$facebook_url','$instagram_url','$youtube_url','$app_url','$url','Institute','$slug')");
  
//          return response()->json([
//               'data' => $school_list,
//               'success' => '1'
//             ]);
        
//         $alternative_email = "";
//         $alternative_contact = "";
        
        
//         if($alt_email == $email){
            
//             $alternative_email = "";
            
            
//         }else{
            
//             $alternative_email = $alt_email;
            
            
//         }
        
        
//         if($alt_contact == $contact){
//              $alternative_contact = "";
            
            
//         }else{
            
//             $alternative_contact = $alt_contact;
           
            
//         }
        
        
        
//         $ch = curl_init();
    
//         curl_setopt($ch, CURLOPT_URL, 'https://api.sendinblue.com/v3/contacts/'.$email.'');
//         curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//         curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        
//         curl_setopt($ch, CURLOPT_POSTFIELDS, "{\"attributes\": {\"INSTITUTE_NAME\": \"$school_name\",\"WHATSAPP\": \"+91$alternative_contact\",\"ALTERNATIVE_EMAIL\": \"$alternative_email\",\"STATUS\": \"Under Review\",\"INSTITUTE_PREVIEW_LINK\": \"https://digitalclassworld.com/business-listing/coaching/$slug\"},\"listIds\": [16,17],\"emailBlacklisted\": false,\"smsBlacklisted\": false}");
        
//         $headers = array();
//         $headers[] = 'Accept: application/json';
//         $headers[] = 'Content-Type: application/json';
//         $headers[] = 'Api-Key: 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';
//         curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
//         $result = curl_exec($ch);
//         if (curl_errno($ch)) {
//             echo 'Error:' . curl_error($ch);
//         }
//         curl_close($ch);
        
//         $this->sendinstituteaddedunderReview($email,$name,$school_name,$slug);
       
//         }
  
   
    
     
  
// }



   
      
    //  public function searchcoursesnew(Request $request){
         
        
    //     $search=$request->search;
      
    //     $result=DB::table('dc_elearn_course')
    //      ->join('dc_elearn_sub_categories','dc_elearn_sub_categories.id','dc_elearn_course.sub_category_id')
    //      ->select('dc_elearn_course.*','dc_elearn_sub_categories.name as sub_name')
    //     ->where('dc_elearn_course.course_name', 'like', '%' . $search . '%')
    //     ->where('dc_elearn_course.course_status','=','active')
    //     ->get();

    //          return response()->json([
    //       'data' => $result,
    //       'success' => 'success'
    //   ]); 
    //  }
    
 public function tutoraddcourse(Request $request){
    
    
   $coveringtopic= $request->covering_topic;
   $curriculum= $request->curriculum;
   $faqs_quest= $request->faqs_quest;
  
   $faqs_ans= $request->faqs_ans;
   $course_video_mode= $request->course_video_mode;
   $course_activation_instruction= $request->course_activation_instruction;
   
   
   
    $course_final_amount="";
    $course_price="";
    $tutor_id = $request->tutor_id;
    $name = $request->name;
    $contact = $request->contact;
    $email = $request->email;
  
  $course_thumbnail = $request->file('course_thumbnail');
  
  $course_name = $request->course_name;
  $course_desc = $request->course_desc;
  
  $category_id = $request->category_id;
  $sub_category_id = $request->sub_category_id;
  
  $course_language = $request->course_language;
  $course_certification = $request->course_certification;
  $course_price_type = $request->course_price_type;
  $course_discount = intval($request->course_discount);

  if(!empty($request->course_price)){
  $course_price = intval($request->course_price);
  $course_final_amount=$course_price - ($course_price * ($course_discount / 100));
  }else{
  $course_price= 0;
  $course_final_amount=0;
  $course_discount=0;
  }
  
if(!empty($course_activation_instruction)){
    
    $course_activation_instruction= $request->course_activation_instruction;
}else{
    
    $course_activation_instruction= null; 
}
  $course_hours = $request->course_hours;
  $course_month = $request->course_month;
  
  $course_chapter = $request->course_chapter;
  $course_video = $request->course_video;
  $course_demo_video_url = $request->course_demo_video_url;
  
  
  $course_listing_type = "Product";

  
  $c_name = str_replace("'", "\'", $course_name);
  $c_desc = str_replace("'", "\'", $course_desc);
  
   
  

       $file = $request->file('course_thumbnail');
        $unique_id = uniqid();
        $filename = $unique_id.'.'.$file->getClientOriginalExtension();
        $destinationPath1 = public_path('storage/courselisting/');
        
        $request->course_thumbnail->move(public_path('storage/courselisting/'),$filename);
        
        $url = "/storage/courselisting/$filename";

   $data=array();
   $data['tutor_id'] =$request->tutor_id;
   $data['course_thumbnail'] =$url;
   $data['course_name'] =$course_name;
   $data['course_desc'] =$course_desc;
   $data['category_id'] =$category_id;
   $data['sub_category_id'] =$sub_category_id;
   $data['course_language'] =$course_language;
   $data['course_language'] =$course_language;
   $data['course_certification'] =$course_certification;
   $data['course_price_type'] =$course_price_type;
   $data['course_price'] =$course_price;
   $data['course_discount'] =$course_discount;
   $data['course_final_amount'] =$course_final_amount;
   $data['course_hours'] =$course_hours;
   $data['course_month'] =$course_month;
   $data['course_chapter'] =$course_chapter;
   $data['course_video'] =$course_video;
   $data['course_video_mode'] =$course_video_mode;
   $data['course_listing_type'] =$course_listing_type;
   $data['course_demo_video_url'] =$course_demo_video_url;
   $data['course_status'] = "notactive";
   $data['course_activation_instruction'] = $course_activation_instruction;
   
   

        $insertedId = DB::table('dc_elearn_course')->insertGetId($data);

    
        
           foreach ($coveringtopic as $index => $coveringtopic_value) {
  
   
        $data_covering = [
            'course_id' => $insertedId,
            'title' => $coveringtopic_value,
        ];
        
        $insertcovering = DB::table('dc_elearn_covering_topics')->insert($data_covering);
 
}

           foreach ($curriculum as $index => $curriculum_value) {
  
   
        $data_curriculum = [
            'course_id' => $insertedId,
            'title' => $curriculum_value,
        ];
        
        $insertcurriculum = DB::table('dc_elearn_course_curriculam')->insert($data_curriculum);
 
}

           foreach ($faqs_quest as $index => $faqs_quest_value) {
  
   
        $data_faq = [
            'course_id' => $insertedId,
            'title' => $faqs_quest_value,
            'message' => $faqs_ans[$index]
        ];
        
        $insertfaq = DB::table('dc_elearn_couse_faq')->insert($data_faq);
 
}
  
  
  
  

  
//   $this->courseupdateSendinblue($course_name,$email);
//   $this->sendcourseupdateemailSendinblue($course_name,$name,$email);
  
  
  if($course_video_mode == 'Pre-Recorded'){
  
   return response()->json([
              'data' => $insertedId,
              'success' => '1'
            ]);
            
  }else{
      
       return response()->json([
              'data' => '1',
              'success' => '2'
            ]);
      
      
  }
  
}

public function all_listed_course(Request $request){
    


$all_courses = DB::table('dc_elearn_course')
                ->select('*', 'status as gstatus')
                ->where('tutor_id', $request->tutor_id)
                ->get();
    return response()->json([
              'data' => $all_courses,
              'success' => '1'
            ]);
}

public function edit_course($id){
    
    $course_detail=DB::table('dc_elearn_course')
    ->join('dc_elearn_sub_categories','dc_elearn_sub_categories.id','dc_elearn_course.sub_category_id')
    ->join('dc_elearn_categories','dc_elearn_categories.id','dc_elearn_course.category_id')
    ->select('dc_elearn_course.*','dc_elearn_sub_categories.name as subcategory_name','dc_elearn_categories.name as category_name')
    ->where('dc_elearn_course.id',$id)->first();

$curriculam=DB::table('dc_elearn_course_curriculam')->where('course_id',$id)->get();


    return view('Admin.listcourse.editcourse',compact('course_detail','curriculam'));
}
public function staff_edit_course($id){
    
    
    $course_detail=DB::table('dc_elearn_course')
    ->join('dc_elearn_sub_categories','dc_elearn_sub_categories.id','dc_elearn_course.sub_category_id')
    ->join('dc_elearn_categories','dc_elearn_categories.id','dc_elearn_course.category_id')
    ->select('dc_elearn_course.*','dc_elearn_sub_categories.name as subcategory_name','dc_elearn_categories.name as category_name')
    ->where('dc_elearn_course.id',$id)->first();

$curriculam=DB::table('dc_elearn_course_curriculam')->where('course_id',$id)->get();


    return view('Admin.teacher.listcourse.editcourse',compact('course_detail','curriculam'));
}

public function listing_update_course_first(Request $request){
    
    
    
    $course_price="";
    $course_discount="";
    $course_final_amount="";
    
  
      if(($request->course_price_type) == "Paid"){
           $course_price = intval($request->course_price);
           $course_discount = intval($request->course_discount);
           $course_final_amount=$course_price - ($course_price * ($course_discount / 100));
          
      }else if(($request->course_price_type) == "Free"){
          $course_price=0;
          $course_discount=0;
          $course_final_amount=0;
         
      }else{
          
          
      }
      
      $data=array();
      $data['course_name']=$request->course_name;
      $data['course_desc']=$request->course_desc;
      $data['short_desc']=$request->short_desc;
      $data['category_id']=$request->category_id;
      $data['skill_level']=$request->skill_level;
      $data['sub_category_id']=$request->sub_category_id;
      $data['course_language']=$request->course_language;
      $data['course_certification']=$request->course_certification;
      $data['course_month']=$request->course_month;
      $data['course_hours']=$request->course_hours;
      $data['course_chapter']=$request->course_chapter;
      $data['course_video_mode']=$request->course_video_mode;
      $data['course_activation_instruction']=$request->course_activation_instruction;
      $data['course_price_type']=$request->course_price_type;
      if(($request->course_price_type) == "Paid"){
          
          $data['course_price']=$course_price;
          $data['course_discount']=$course_discount;
          $data['course_final_amount']=$course_final_amount;
          
      }else if(($request->course_price_type) == "Free"){
          $data['course_price']=$course_price;
          $data['course_discount']=$course_discount;
          $data['course_final_amount']=$course_final_amount;
          
      }else{
          
          
      }
     
      
      if(!empty($data)){
          
          $update=DB::table('dc_elearn_course')->where('id',$request->course_id)->update($data);
          
          
          return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
          
          
      }else{
          
          
      }
      
      
      
}

public function listing_update_course_second(Request $request){
    
    
    
    $url="";
   
    
    if($request->file('course_thumbnail')){
      $file = $request->file('course_thumbnail');
        $unique_id = uniqid();
        $filename = $unique_id.'.'.$file->getClientOriginalExtension();
        $destinationPath1 = public_path('storage/courselisting/');
        
        $request->course_thumbnail->move(public_path('storage/courselisting/'),$filename);
        
        $url = "/storage/courselisting/$filename";

      }else{
          
      }
      
   
      
      $data=array();
$data['course_demo_video_url']=$request->course_demo_video_url;
   
      if($request->course_thumbnail){
          $data['course_thumbnail']=$url;
          
      }else{
          
          
      }
      
      
      if(!empty($data)){
          
          $update=DB::table('dc_elearn_course')->where('id',$request->course_id)->update($data);
          
          
          return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
          
          
      }else{
          
          
      }
      
      
      
}

public function show_course_section(Request $request){
    
   $course_id = $request->course_id; 
      $all_section=DB::table('dc_elearn_course_include')->where('course_id',$course_id)->get();
 
     return response()->json([
              'data' => $all_section,
              'success' => '1'
            ]);
}


public function include_course_section(Request $request){
    
 
    $dataid = $request->section_id;
 $course_id = $request->course_id;
 $title = $request->title;
 $ttl = str_replace("'", "\'", $title);

 $update_status = DB::UPDATE("UPDATE dc_elearn_course set ci='yes' where id='$course_id'");
 
 if($dataid !=null){
     
      $add_course = DB::UPDATE("UPDATE dc_elearn_course_include SET course_id='$course_id',title='$ttl' where id='$dataid'");
      

     return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
     
 }else{
     
      $add_course = DB::INSERT("INSERT INTO dc_elearn_course_include(course_id,title) values('$course_id','$ttl')");
  

      return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
 }
}

public function include_course_section_delete(Request $request){
    
    $id= $request->delete_section_id;
  $delete_include = DB::delete("Delete from dc_elearn_course_include where id='$id'");
  
  return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
}

public function covering_topics(Request $request){
    
    $course_id = $request->course_id;
 $title = $request->title;
 $ttl = str_replace("'", "\'", $title);
 $dataid = $request->covering_id;
 
 $update_status = DB::UPDATE("UPDATE dc_elearn_course set cct='yes' where id='$course_id'");
 
 if($dataid !=null){
     
     $add_course = DB::UPDATE("UPDATE dc_elearn_covering_topics set course_id='$course_id',title='$ttl' where id='$dataid'");
 
 return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
     
 }else{
     
     $add_course = DB::INSERT("INSERT INTO dc_elearn_covering_topics(course_id,title) values('$course_id','$ttl')");
 
 return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
 }
 
}

public function show_covering_topic(Request $request){
    
    $course_id = $request->course_id; 
      $all_section=DB::table('dc_elearn_covering_topics')->where('course_id',$course_id)->get();
 
     return response()->json([
              'data' => $all_section,
              'success' => '1'
            ]);
}


public function delete_covering_topics(Request $request){
    
    
    $id= $request->delete_covering_id;
  $delete_include = DB::delete("Delete from dc_elearn_covering_topics where id='$id'");
  
  return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
}

public function curriculam_sections(Request $request){
    
    $course_id = $request->course_id;
 $title = $request->title;
 $ttl = str_replace("'", "\'", $title);
 $dataid = $request->curriculam_id;
 
 $update_status = DB::UPDATE("UPDATE dc_elearn_course set cc='yes' where id='$course_id'");
 
 
 if($dataid !=null){
     
      $add_course = DB::UPDATE("UPDATE dc_elearn_course_curriculam SET course_id='$course_id',title='$ttl' where id='$dataid'");
 
  return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
     
 }else{
     
      $add_course = DB::INSERT("INSERT INTO dc_elearn_course_curriculam(course_id,title) values('$course_id','$ttl')");
 
  return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
 }
    
}


public function show_curriculam_section(Request $request){
    
    $course_id = $request->course_id; 
      $all_section=DB::table('dc_elearn_course_curriculam')->where('course_id',$course_id)->get();
 
     return response()->json([
              'data' => $all_section,
              'success' => '1'
            ]);
}


public function delete_curriculam_sections(Request $request){
    
  
    $id= $request->delete_curriculam_id;
  $delete_include = DB::delete("Delete from dc_elearn_course_curriculam where id='$id'");
  
  return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
}

public function faq_section(Request $request){
    
    $course_id = $request->course_id;
  $title = $request->title;
  $message = $request->message;
  $dataid = $request->faq_id;

  $tt = str_replace("'", "\'", $title);
  $ms = str_replace("'", "\'", $message);
  
  $update_status = DB::UPDATE("UPDATE dc_elearn_course set cfaq='yes' where id='$course_id'");
 
  if($dataid !=null){
      
      $add_course = DB::UPDATE("Update dc_elearn_couse_faq set title='$tt',message='$ms' where id='$dataid'");
  
 return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
      
      
  }else{
      
      $add_course = DB::INSERT("INSERT INTO dc_elearn_couse_faq(course_id,title,message) values('$course_id','$tt','$ms')");
  
 return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
            
  }
}

public function show_faq_section(Request $request){
    
    $course_id = $request->course_id; 
      $all_section=DB::table('dc_elearn_couse_faq')->where('course_id',$course_id)->get();
 
     return response()->json([
              'data' => $all_section,
              'success' => '1'
            ]);
}


public function delete_faq_section(Request $request){
    
    $id= $request->delete_faq_id;
  $delete_include = DB::delete("Delete from dc_elearn_couse_faq where id='$id'");
  
  return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
}

public function demo_chapter(Request $request){
    
     $course_id = $request -> course_id;
    $chapter_no = $request -> chapter_no;
    $chapter_name = $request -> chapter_name;
    $dataid = $request -> demo_id;
    
    
     $update_status = DB::UPDATE("UPDATE dc_elearn_course set clv='yes' where id='$course_id'");
   
   
    if($dataid !=null){
        
         $addvideochapter = DB::UPDATE("UPDATE dc_elearn_course_video_chapter set course_id='$course_id',chapter_no='$chapter_no',chapter_name='$chapter_name' where id='$dataid'");
      
       return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
        
    }else{
        
          $addvideochapter = DB::INSERT("insert into dc_elearn_course_video_chapter (course_id,chapter_no,chapter_name) values('$course_id','$chapter_no','$chapter_name')");
    
      return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
        
    }
    
}
public function show_demo_chapter(Request $request){
    
    $course_id = $request->course_id; 
      $all_section=DB::table('dc_elearn_course_video_chapter')->where('course_id',$course_id)->get();
 
     return response()->json([
              'data' => $all_section,
              'success' => '1'
            ]);
}

public function delete_demo_chapter(Request $request){
    
    $id= $request->delete_demo_id;
  $delete_include = DB::delete("Delete from dc_elearn_course_video_chapter where id='$id'");
  
  return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
}


public function agreetomou(Request $request){
    
    
    $seller_id=$request->seller_id;
    $course_id=$request->course_id;
    $seller_name=$request->seller_name;
    $acceptance_date=$request->acceptance_date;
    $commission=$request->commission;
    
     $update_status = DB::UPDATE("UPDATE dc_elearn_course set course_status='active' where id='$course_id'");
     
     $data= array();
     $data['seller_id']=$seller_id;
     $data['course_id']=$course_id;
     $data['seller_name']=$seller_name;
     $data['acceptance_date']=$acceptance_date;
     $data['commission']=$commission;
     
     if(!empty($data)){
         
         $insert= DB::table('mou_acceptance')->insert($data);
        echo '1';  
     }
     
    
}

public function add_snapshot(Request $request){
    
    
    $data=array();
    $data['course_id']=$request->course_id;
    $data['description']=$request->description;
    
    if(!empty($data)){
        
        $insert= DB::table('dc_course_snapshot')->insert($data);
        echo '1'; 
    }
}
public function edit_snapshot(Request $request){
    
    
    $data=array();
    $data['description']=$request->description;
    
    if(!empty($data)){
        
        $insert= DB::table('dc_course_snapshot')->where('id',$request->snapshot_id)->update($data);
        echo '1'; 
    }
}


public function show_snapshot(Request $request){
    
 
    $result=DB::table('dc_course_snapshot')->where('course_id',$request->course_id)->get();
    
   return response()->json([
              'data' => $result,
              'success' => '1'
            ]);
}


public function delete_snapshot(Request $request){
    
    $id= $request->delete_snapshot_id;
  $delete_snapshot = DB::delete("Delete from dc_course_snapshot where id='$id'");
  
  return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
}

public function add_hightlight(Request $request){
    
    
     $data=array();
    $data['course_id']=$request->course_id;
    $data['title']=$request->title;
    $data['heading']=$request->heading;
    
    if(!empty($data)){
        
        $insert= DB::table('dc_course_highlight')->insert($data);
        echo '1'; 
    }
}
public function edit_hightlight(Request $request){
    
    $id=$request->id;
     $data=array();
    $data['title']=$request->title;
    $data['heading']=$request->heading;
    
    if(!empty($data)){
        
        $insert= DB::table('dc_course_highlight')->where('id',$id)->update($data);
        echo '1'; 
    }
}


public function show_highlights(Request $request){
    
 
    $result=DB::table('dc_course_highlight')->where('course_id',$request->course_id)->get();
    
   return response()->json([
              'data' => $result,
              'success' => '1'
            ]);
}

public function delete_highlight(Request $request){
    
    $id= $request->id;
    

  $delete_snapshot = DB::delete("Delete from dc_points_highlight where highlight_id='$id'");
  $delete_snapshot = DB::delete("Delete from dc_course_highlight where id='$id'");
  
  return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
}


public function add_points(Request $request){
    
      $data=array();
    $data['highlight_id']=$request->highlight_id;
    $data['points']=$request->points;

    if(!empty($data)){
        
        $insert= DB::table('dc_points_highlight')->insert($data);
        echo '1'; 
    }
    
}
public function view_points(Request $request){
    

    
       $result=DB::table('dc_points_highlight')->where('highlight_id',$request->highlight_id)->get();
    
   return response()->json([
              'data' => $result,
              'success' => '1'
            ]);
}


public function delete_point(Request $request){
    
    $id= $request->id;
    

  $delete_point = DB::delete("Delete from dc_points_highlight where id='$id'");

  return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
}

public function upload_leacture($id){
    
    $course_id =$id;
    
     return view('Admin.listcourse.upload-lecture',compact('course_id'));
}

public function add_lecture(Request $request){
    
    $course_id = $request -> course_id;

    $chapter_name = $request -> chapter_name;
    $chapter_no='';
    
    $existing_data_count=DB::table('dc_elearn_course_video_chapter')->where('course_id',$course_id)->count();
    
 
    if($existing_data_count == 0){
        
        $chapter_no=1;
    }else{
        
        $chapter_no=$existing_data_count + 1;
    }
     
  
    $data=array();
    
    $data['course_id']=$course_id;
    $data['chapter_no']=$chapter_no;
    $data['chapter_name']=$chapter_name;
    
    
    if(!empty($data)){
        
        $insert=DB::table('dc_elearn_course_video_chapter')->insert($data);
        
        $chapters = DB::table('dc_elearn_course_video_chapter')
        ->where('course_id', $course_id)
        ->get();

    $result = [];

    foreach ($chapters as $chapter) {
        $videos = DB::table('dc_elearn_course_video')
            ->where('chapter_id', $chapter->id)
            ->get();

        $chapter->videos = $videos;
        $result[] = $chapter;
    }
        
        
        
        
        return response()->json([
              'data' => $result,
              'success' => '1'
            ]);
        
    }
}



public function upload_chapter(Request $request){
    
    
    
    
      $chapter_id = $request -> chapter_id;
      $course_id = $request -> course_id;

    $lesson_name = $request -> lesson_name;
    $duration = $request -> duration;
    $video_link = $request -> video_link;
    $course_description = $request -> course_description;
    $access_type = $request -> access_type;
    $lesson_no='';
    
    $existing_data_count=DB::table('dc_elearn_course_video')->where('chapter_id',$chapter_id)->count();
    
 
    if($existing_data_count == 0){
        
        $lesson_no=1;
    }else{
        
        $lesson_no=$existing_data_count + 1;
    }
     
  
    $data=array();
    
    $data['chapter_id']=$chapter_id;
    $data['lesson_no']=$lesson_no;
    $data['lesson_name']=$lesson_name;
    $data['duration']=$duration;
    $data['video_link']=$video_link;
    $data['course_description']=$course_description;
    $data['access_type']=$access_type;
    
    
    if(!empty($data)){
        
        $insert=DB::table('dc_elearn_course_video')->insert($data);
        
             $chapters = DB::table('dc_elearn_course_video_chapter')
        ->where('course_id', $course_id)
        ->get();

    $result = [];

    foreach ($chapters as $chapter) {
        $videos = DB::table('dc_elearn_course_video')
            ->where('chapter_id', $chapter->id)
            ->get();

        $chapter->videos = $videos;
        $result[] = $chapter;
    }
       

        return response()->json([
              'data' => $result,
              'success' => '1'
            ]);
        
    }
    
    
}


public function update_seller_profile(Request $request){
    
    
    
    
    $tutor_id=$request->tutor_id;
    
   

       if($request->file('profile')){
    
    $file = $request->file('profile');
        $unique_id = uniqid();
        $filename = $unique_id.'.'.$file->getClientOriginalExtension();
        $destinationPath1 = public_path('storage/logo/');
        
        $request->profile->move(public_path('storage/logo/'),$filename);
        
        $url = "/storage/logo/$filename";
        
    }else{
        
        
    }
    
    $data=array();
    $data['name']=$request->name;
    if($request->file('profile')){
        $data['profile']=$url; 
        
    }
    $data['city']=$request->city;
    $data['country']=$request->country;
    $data['about_self']=$request->about_self;
    $data['education']=$request->education;
    $data['experience']=$request->experience;
    $data['expert_category']=$request->expert_category;
    $data['expert_in']=$request->expert_in;
    $data['language_known']=$request->language_known;
    $data['company_name']=$request->company_name;
    $data['company_type']=$request->company_type;
    $data['website']=$request->website;
    $data['acname']=$request->acname;
    $data['acno']=$request->acno;
    $data['bankname']=$request->bankname;
    $data['ifsc']=$request->ifsc;
    
    
    
        if(!empty($data)){
        
        $update=DB::table('dc_elearn_tutor')->where('id',$tutor_id)->update($data);
        
        return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
        
    }
    
}

public function show_all_lecture(Request $request){
    
    
    $course_id=$request->course_id;
    
                $chapters = DB::table('dc_elearn_course_video_chapter')
        ->where('course_id', $course_id)
        ->get();


    $result = [];

    foreach ($chapters as $chapter) {
        $videos = DB::table('dc_elearn_course_video')
            ->where('chapter_id', $chapter->id)
            ->get();

        $chapter->videos = $videos;
        $result[] = $chapter;
    }
       
        return response()->json([
              'data' => $result,
              'success' => '1'
            ]);
}


public function delete_lecture(Request $request){
    
    
    
     $id = $request->delete_chapter_id; 
      $all_section=DB::table('dc_elearn_course_video_chapter')->where('id',$id)->delete();
 
     return response()->json([
              'data' => $all_section,
              'success' => '1'
            ]);
}
public function delete_video_topic(Request $request){
    
    
    
    
     $id = $request->video_id; 
      $all_section=DB::table('dc_elearn_course_video')->where('id',$id)->delete();
 
     return response()->json([
              'data' => $all_section,
              'success' => '1'
            ]);
}

public function edit_lecture(Request $request){
    
    
    
    
     $id = $request->edit_chapter_id; 
     $chapter_name=$request->chapter_name;
     
      $all_section=DB::table('dc_elearn_course_video_chapter')->where('id',$id)->update(['chapter_name'=>$chapter_name]);
 
     return response()->json([
              'data' => $all_section,
              'success' => '1'
            ]);
}


public function edit_video_chapter(Request $request){
    
    
    
    
    
    
      $id = $request ->edit_video_id;


  
    $data=array();
    
    $data['lesson_name']=$request->lesson_name;
    $data['duration']=$request->duration;
    $data['video_link']=$request->video_link;
    $data['course_description']=$request->course_description;

    
    if(!empty($data)){
        
        $insert=DB::table('dc_elearn_course_video')->where('id',$id)->update($data);
        
     

        return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
        
    }
    
    
}

public function seller_bank_form(Request $request){
    
    $id=$request->id;
    
    
    $data= array();
    $data['acname']=$request->acname;
    $data['acno']=$request->acno;
    $data['bankname']=$request->bankname;
    $data['ifsc']=$request->ifsc;
    
    if(!empty($data)){
        
        $update=DB::table('dc_elearn_tutor')->where('id',$id)->update($data);
        
           return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
    }
}


public function partner_book_appointment(Request $request){
    
    $data= array();
    $data['affiliate_id']=$request->affiliate_id;
    $data['language']=$request->language;
    $data['date']=$request->date;
    $data['time_slot']=$request->time_slot;
    
    if(!empty($data)){
        
        $update=DB::table('app_program_affiliate_booking')->insert($data);
        
           return response()->json([
              'data' => '1',
              'success' => '1'
            ]);
    }
}

}