<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DB;

class CenterController extends Controller
{
    
   
    public function add_centers(Request $request){
        
        
        $email=$request->email;
        
        $existing_data= DB::table('app_program_center')->where('email',$email)->first();
        
        
        if($existing_data){
            
                   return response()->json([
        'data' => '1',
        'success' => '2'
    ]);
    
        }else{
            $data=array();
            
            $data['center_name'] =$request->center_name;
            $data['user_name'] =$request->user_name;
            $data['email'] =$request->email;
            $data['phone'] =$request->phone;
            $data['whatsapp_no'] =$request->whatsapp_no;
            $data['affiliate_id'] =$request->affiliate_id;
            $data['associate'] =$request->associate;
            $data['perma_address'] =$request->perma_address;
           
           
           $signup = DB::table('app_program_center')->insert($data);
            return response()->json([
            'data' => '1',
            'success' => '1'
            ]); 
            
        }
        
        
    }
    




}