<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class EnquiryController extends Controller
{
    public function create(Request $request)
    {
        
        $affiliate_id='1487';
        
        $sources = DB::table('app_program_enquiry_source')
    ->orderBy('created_at', 'desc')
    ->get();
    $enquiry_reason = DB::table('app_program_enquiry_reason')
    ->orderBy('created_at', 'desc')
    ->get();
    

        return view('public_enquiry', compact(
            'enquiry_reason', 
            'sources', 
            'affiliate_id'
        ));
    }



public function store(Request $request){
  
  $enquiry_date=$request->enquiry_date;
  $affiliate_id=$request->affiliate_id;
  $staff_id=$request->staff_id;
  $student_name=$request->name;
  $source = $request->source;
  
  
  $enquiry_date_insert='';
  
  
  if($enquiry_date){
      $enquiry_date_insert =$request->enquiry_date;
  }else{
   $enquiry_date_insert = Carbon::now()->toDateString();
}

$name=$request->name;
   $data = array();


   $data['affiliate_id'] =$request->affiliate_id;
   $data['staff_id'] =$staff_id;
   $data['name'] =$request->name;
   $data['l_name'] =$request->l_name;
   $data['demo_taken'] =$request->demo_taken;
   $data['enquiry_category'] =$request->enquiry_category;
   $data['email'] =$request->email;
   $data['phone'] = $request->phone;
   $data['subject'] = $request->subject;
   $data['message'] = $request->message;
   $data['enquiry_date'] = $enquiry_date_insert;
   $data['follow_date'] = $request->follow_date;
   $data['next_date'] = $request->next_date;
   if($source){
   $data['source'] = $request->source;
   }else{
       
     $data['source'] = 'Admin';  
   }
   $data['status'] = $request->status;
   $data['address'] = $request->address;
   $data['city'] = $request->city;
   $data['state'] = $request->state;
   $data['location'] = $request->location;


 
   if (!empty($data)) {
     

   $enquiries= DB::table('app_program_enquiries')->insert($data);
  

       

// Send Inquiry Message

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


}