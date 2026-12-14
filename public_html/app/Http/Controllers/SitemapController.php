<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;

class SitemapController extends Controller {
 
 
 
 
 public function course(Request $request){
     
     
     $page_no  =$request->page_no;
     $no_of_records_per_page = 200;
     
     
     if($page_no === "0"){
         
          return view('errors.404');
         
     }else{
         
         
           $offset = ($page_no-1) * $no_of_records_per_page;
     
     
     
     $course = DB::SELECT("select * from app_program_affliliate_course_listing where active='1' AND course_name REGEXP '[a-zA-Z]' LIMIT $offset, $no_of_records_per_page");
     
     
     if(count($course) >= 1){
         
          return response()->view('sitemap.course', [
            'course' => $course,
        ])->header('Content-Type', 'text/xml');
         
     }else{
         
         return view('errors.404');
     }
     
         
     }
     
     
   
    
     
 } 
 
 public function partners(Request $request){
     
     
     $page_no  =$request->page_no;
     $no_of_records_per_page = 200;
     
     
     if($page_no === "0"){
         
          return view('errors.404');
         
     }else{
         
         
           $offset = ($page_no-1) * $no_of_records_per_page;
     
     
     
     $partner = DB::SELECT("select * from app_program_affiliate_account where website_status='1' AND business_name REGEXP '[a-zA-Z]' LIMIT $offset, $no_of_records_per_page");
     
     
     
     if(count($partner) >= 1){
         
          return response()->view('sitemap.partner', [
            'partner' => $partner,
        ])->header('Content-Type', 'text/xml');
         
     }else{
         
         return view('errors.404');
     }
     
         
     }
     
     
   
    
     
 } 
 
 public function blogs(Request $request){
     
     
     $page_no  =$request->page_no;
     $no_of_records_per_page = 200;
     
     
     if($page_no === "0"){
         
          return view('errors.404');
         
     }else{
         
         
           $offset = ($page_no-1) * $no_of_records_per_page;
     
     
     
     $blog = DB::SELECT("select * from app_program_affiliate_blogs where active='1' AND heading REGEXP '[a-zA-Z]' LIMIT $offset, $no_of_records_per_page");
     
     
    
     if(count($blog) >= 1){
         
          return response()->view('sitemap.blogs', [
            'blog' => $blog,
        ])->header('Content-Type', 'text/xml');
         
     }else{
         
         return view('errors.404');
     }
     
         
     }
     
     
   
    
     
 } 
 
 public function index()
    {
      
      
       $count_course = DB::SELECT("select count(id) as total_course from app_program_affliliate_course_listing where active='1'");
       $count_partner = DB::SELECT("select count(id) as total_tutor from app_program_affiliate_account where website_status='1'");
       $count_category = DB::SELECT("select count(id) as total_category from dc_elearn_categories where status='active'");
       
      return response()->view('sitemap.index', [
            'course' => $count_course,'partner'=>$count_partner,'category'=>$count_category])->header('Content-Type','text/xml');
      
    }
    
 
 
     
    
}