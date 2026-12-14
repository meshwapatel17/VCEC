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





class AppController extends Controller
{
    

    public function api_load_menus(Request $request) {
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

public function api_basic_statics(Request $request){
    
     $currentDateTime = \Carbon\Carbon::now();

    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    $today_sbmited_fee =0;
    $total_fee =0;
    $fee_due =0;
    
    $total_sbmited_fee =0;
    $affiliate_id='21';
    
    
    $enquiries = DB::table('app_program_enquiries') ->where('delete_status','=', '0')
    ->where('direct_admission','=', '0')->where('affiliate_id',$affiliate_id)->count();
    $total_admission = DB::table('app_program_enquiries')->where('is_admission', '=', '1')
    ->where('upgrade_status', '=', '0')
    
    ->where('status', '=', 'DONE')
    ->where('delete_status', '=', '0')
    ->where('affiliate_id', $affiliate_id)
    ->get();
    
    foreach ($total_admission as $fee_details) {
    // Ensure the value is numeric
    $total_fee += is_numeric($fee_details->total_fee) ? $fee_details->total_fee : 0;
    
 
}

$total_admission = count($total_admission);

    $total_staff = DB::table('app_program_admin_teacher')
    ->where('affiliate_id', $affiliate_id)
    ->count();
    
    $total_visitor = DB::table('affiliate_visitors')->where('affiliate_id',$affiliate_id)->count();


$today_fee_details = DB::table('app_program_affiliate_fee')
                        ->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_fee.student_id')
    ->where('app_program_affiliate_fee.affiliate_id', $affiliate_id)
    ->whereDate('app_program_affiliate_fee.date',$currentDateTime)
    ->where('app_program_enquiries.status','=','DONE')
    ->where('app_program_enquiries.delete_status', '=', '0')
     ->where('app_program_enquiries.upgrade_status', '=', '0')
    ->get();
    
    
    $present_student =DB::table('app_program_present_student')->where('affiliate_id',$affiliate_id)->where('attendance_value','=','Present')->whereDate('attendance_date',$currentDateTime)->count();

    
    
      foreach($today_fee_details as $data){
    
        $today_sbmited_fee += is_numeric($data->submited_fee) ? $data->submited_fee : 0;
    }
    
    
    $submitted_fee_details = DB::table('app_program_affiliate_fee')
                        ->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_fee.student_id')
    ->where('app_program_affiliate_fee.affiliate_id', $affiliate_id)
    ->where('app_program_enquiries.status','=','DONE')
    ->where('app_program_enquiries.delete_status', '=', '0')
     ->where('app_program_enquiries.upgrade_status', '=', '0')
    ->get();
    
      foreach($submitted_fee_details as $data){
    
        $total_sbmited_fee += is_numeric($data->submited_fee) ? $data->submited_fee : 0;
    }
    
            $fee_due = $total_fee - $total_sbmited_fee;

    
    $data=array();
    
    $data['total_inquiry'] = $enquiries;
    $data['total_student'] = $total_admission;
    $data['total_staff'] = $total_staff;
    $data['total_visitor'] = $total_visitor;
    $data['today_submited_fee'] = $today_sbmited_fee;
    $data['present_student'] = $present_student;
    $data['total_fee'] = $total_fee;
    $data['total_submited_fee'] = $total_sbmited_fee;
    $data['total_due_fee'] = $fee_due;
    
        
        
     return response()->json([
        'success' => 1,
        'data' => $data
    ]);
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
            $data[$field] = "/storage/homepage/headerimages/$name";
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
      'data' => '1',
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}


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
      'data' => '1',
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}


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
      'data' => '1',
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}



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
      'data' => '1',
      'success' => 'success'
  ]); 
    
  } else {
    
     return response()->json([
      'success'=>'error'
   ]);
     
  } 
}

public function homewatch(Request $request)
{
    $data = array();

    function extractYouTubeIdApp($url) {
        preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i', $url, $match);
        return $match[1] ?? '';
    }

    // Video 1
    $url = ''; $embed_url = '';
    if (!empty($request->video_url)) {
        $url = $request->video_url;
        $id = extractYouTubeIdApp($url);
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
        $id2 = extractYouTubeIdApp($url2);
        $embed_url2 = $id2 ? 'https://www.youtube.com/embed/' . $id2 : $url2;
    }
    $data['thumbnail2'] = $url2;
    $data['video_url2'] = $embed_url2;

    // Video 3
    $url3 = ''; $embed_url3 = '';
    if (!empty($request->video_url3)) {
        $url3 = $request->video_url3;
        $id3 = extractYouTubeIdApp($url3);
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
        return response()->json(['data' => '1', 'success' => 'success']);
    } else {
        return response()->json(['success' => 'error']);
    }
}



    
}