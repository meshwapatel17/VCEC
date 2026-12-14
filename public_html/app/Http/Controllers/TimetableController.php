<?php

namespace App\Http\Controllers;

use App\Models\Timetable;
use App\Models\Teacher;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Session;
use DB;
class TimetableController extends Controller
{
    
 public function index(){
    
    $affiliate_id ='';
    $session_data=session()->get('admin_login');
        
        foreach($session_data as $sesdata ){
        $affiliate_id=$sesdata->id;
        }
        

    
    // Get timetables for this admin only (assuming admin has assigned timetables)
    $timetables = DB::table('timetables')
        ->where('affiliate_id', $affiliate_id) // Filter by admin
        ->orderBy('day')
        ->orderBy('start_time')
        ->get();
    
    $teachers = DB::table('app_program_admin_teacher')->where('affiliate_id', $affiliate_id)->get();
    $rooms = DB::table('app_program_class_room')->where('affiliate_id', $affiliate_id)->get();
    
    return view('Admin.timetables.index', compact('timetables', 'teachers', 'rooms', 'affiliate_id'));
}

 public function staffindex(){
    
    $affiliate_id ='';
    $teacher_id ='';
    $session_data=session()->get('teacher_login');
        
        foreach($session_data as $sesdata ){
        $teacher_id=$sesdata->id;
        $affiliate_id=$sesdata->affiliate_id;
        }
        

    
    // Get timetables for this admin only (assuming admin has assigned timetables)
    $timetables = DB::table('timetables')
        ->where('affiliate_id', $affiliate_id) 
        ->where('teacher_id', $teacher_id) 
        ->orderBy('day')
        ->orderBy('start_time')
        ->get();
    $teachers = DB::table('app_program_admin_teacher')->where('affiliate_id', $affiliate_id)->get();
    $rooms = DB::table('app_program_class_room')->where('affiliate_id', $affiliate_id)->get();
    
    return view('Admin.teacher.timetables.index', compact('timetables', 'teachers', 'rooms', 'affiliate_id'));
}


 public function getData(Request $request): JsonResponse
{
      $affiliate_id ='';
    $session_data=session()->get('admin_login');
        
        foreach($session_data as $sesdata ){
        $affiliate_id=$sesdata->id;
        }
        
   $teacher_id = $request->teacher_id;
   

    $query = DB::table('timetables')
        ->join('app_program_admin_teacher','app_program_admin_teacher.id','timetables.teacher_id')
        ->join('app_program_class_room','app_program_class_room.id','timetables.room_id')
        ->select('timetables.*','app_program_admin_teacher.name as teacher_name','app_program_class_room.room_no')
        ->where('timetables.affiliate_id', $affiliate_id) // Filter by admin
        ->orderBy('timetables.day')
        ->orderBy('timetables.start_time');
      
      if($teacher_id){
          
         $query->where('timetables.teacher_id',$teacher_id); 
      }
        
        $timetables = $query->get();

    return response()->json($timetables);
}


public function store(Request $request)
{
    

    $data = $request->only([
        'affiliate_id', 'day', 'start_time', 'end_time', 
        'teacher_id', 'room_id', 'lecture_details'
    ]);
    $data['created_at'] = now();
    $data['updated_at'] = now();

    $id = DB::table('timetables')->insertGetId($data);

    return response()->json([
        'success' => true,
        'message' => 'Timetable created successfully',
        'id' => $id
    ]);
}




public function update(Request $request, $id)
{
    $affiliate_id =$request->affiliate_id;
    
  

    // ✅ NO TIME FORMATTING NEEDED - Already correct!
    $updateData = $request->only([
        'day', 'start_time', 'end_time', 'teacher_id', 'room_id', 'lecture_details'
    ]);
    $updateData['updated_at'] = now();

    $updated = DB::table('timetables')
        ->where('affiliate_id', $affiliate_id)
        ->where('id', $id)
        ->update($updateData);

    if ($updated) {
        return response()->json([
            'success' => true,
            'message' => 'Timetable updated successfully'
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => 'Timetable not found'
    ], 404);
}





   public function destroy(Request $request, $id){
       
    // Raw DB delete with ownership check
    $deleted = DB::table('timetables')
        ->where('id', $id)
        ->delete();
    
    if ($deleted) {
        return response()->json([
            'success' => true,
            'message' => 'Timetable deleted successfully'
        ]);
    }
    
    return response()->json([
        'success' => false,
        'message' => 'Timetable not found or not authorized'
    ], 404);
}



    public function timetable_teachers()
    {
        
           $affiliate_id ='';
    $session_data=session()->get('admin_login');
        
        foreach($session_data as $sesdata ){
        $affiliate_id=$sesdata->id;
        }
        
          $teachers = DB::table('app_program_admin_teacher')->where('affiliate_id', $affiliate_id)->get();
    
        
        return response()->json($teachers);
      
      
    }

    public function timetable_rooms()
    {
           $affiliate_id ='';
    $session_data=session()->get('admin_login');
        
        foreach($session_data as $sesdata ){
        $affiliate_id=$sesdata->id;
        }
        
      $rooms = DB::table('app_program_class_room')->where('affiliate_id', $affiliate_id)->get();

         return response()->json($rooms);
    }
    

 public function edit(Request $request, $id)
{
   
    
    // ✅ RAW DB QUERY - Same as your getData style
    $timetable = DB::table('timetables')
        ->join('app_program_admin_teacher', 'app_program_admin_teacher.id', 'timetables.teacher_id')
        ->join('app_program_class_room', 'app_program_class_room.id', 'timetables.room_id')
        ->select(
            'timetables.id',
            'timetables.day',
            'timetables.start_time',
            'timetables.end_time',
            'timetables.teacher_id',
            'timetables.room_id',
            'timetables.lecture_details',
            'app_program_admin_teacher.id as teacher_id_raw',
            'app_program_admin_teacher.name as teacher_name',
            'app_program_class_room.id as room_id_raw',
            'app_program_class_room.room_no'
        )
        ->where('timetables.id', $id)
        ->first();
    
    if (!$timetable) {
        return response()->json(['success' => false, 'message' => 'Timetable not found'], 404);
    }
    
    // Format exactly like your JavaScript expects
    return response()->json([
        'id' => $timetable->id,
        'day' => $timetable->day,
        'start_time' => $timetable->start_time,
        'end_time' => $timetable->end_time,
        'teacher_id' => $timetable->teacher_id,
        'room_id' => $timetable->room_id,
        'lecture_details' => $timetable->lecture_details,
        'teacher' => [
            'id' => $timetable->teacher_id_raw,
            'name' => $timetable->teacher_name
        ],
        'room' => [
            'id' => $timetable->room_id_raw,
            'room_number' => $timetable->room_no,
            'room_no' => $timetable->room_no        ]
    ]);
}



}
