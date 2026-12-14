<?php 

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BatchController extends Controller {
    // Fetch all batches
    public function index() {
        $batches = DB::table('app_program_batches')
            ->leftJoin('app_program_student_class', 'app_program_batches.module_id', '=', 'app_program_student_class.id')
            ->leftJoin('app_program_admin_teacher', 'app_program_batches.teacher_id', '=', 'app_program_admin_teacher.id')
            ->leftJoin('app_program_class_room', 'app_program_batches.classroom_id', '=', 'app_program_class_room.id')
            ->select('app_program_batches.*', 'app_program_student_class.class_name as module', 'app_program_admin_teacher.name as teacher', 'app_program_class_room.room_no as classroom')
            ->whereNull('app_program_batches.branch_id')
            ->get();
            
       

        return view('Admin.batches.index', compact('batches'));
    }
    
    public function branchindex() {
        $batches = DB::table('app_program_batches')
            ->join('app_program_student_subject_module', 'app_program_batches.module_id', '=', 'app_program_student_subject_module.id')
            ->join('app_program_admin_teacher', 'app_program_batches.teacher_id', '=', 'app_program_admin_teacher.id')
            ->join('app_program_class_room', 'app_program_batches.classroom_id', '=', 'app_program_class_room.id')
            ->select('app_program_batches.*', 'app_program_student_subject_module.module_name as module', 'app_program_admin_teacher.name as teacher', 'app_program_class_room.room_no as classroom')
            ->get();
            
          

        return view('Admin.branch.batches.index', compact('batches'));
    }
    
    public function staffindex() {
        $batches = DB::table('app_program_batches')
            ->join('app_program_student_class', 'app_program_batches.module_id', '=', 'app_program_student_class.id')
            ->join('app_program_admin_teacher', 'app_program_batches.teacher_id', '=', 'app_program_admin_teacher.id')
            ->join('app_program_class_room', 'app_program_batches.classroom_id', '=', 'app_program_class_room.id')
            ->select('app_program_batches.*', 'app_program_student_class.class_name as module', 'app_program_admin_teacher.name as teacher', 'app_program_class_room.room_no as classroom')
            ->get();
            
       

        return view('Admin.teacher.batche_index', compact('batches'));
    }
    
    public function branchstaffindex() {
        $batches = DB::table('app_program_batches')
            ->join('app_program_student_subject_module', 'app_program_batches.module_id', '=', 'app_program_student_subject_module.id')
            ->join('app_program_admin_teacher', 'app_program_batches.teacher_id', '=', 'app_program_admin_teacher.id')
            ->join('app_program_class_room', 'app_program_batches.classroom_id', '=', 'app_program_class_room.id')
            ->select('app_program_batches.*', 'app_program_student_subject_module.module_name as module', 'app_program_admin_teacher.name as teacher', 'app_program_class_room.room_no as classroom')
            ->get();
            
             $subjects = DB::table('app_program_student_subject')->where('subject_status','=','1')->get();
        $teachers = DB::table('app_program_admin_teacher')->get();
        $classrooms = DB::table('app_program_class_room')->get();

        return view('Admin.branch_staff.batche_index', compact('batches','subjects', 'teachers', 'classrooms'));
    }

public function store(Request $request) {
    $request->validate([
        'batch_name'   => 'required|string|max:255',
        'module_id'    => 'required',
        'teacher_id'   => 'required',
        'classroom_id' => 'required',
        'from_date'    => 'required|date',
        'to_date'      => 'required|date|after_or_equal:from_date',
        'schedule'     => 'required|array|min:1',
    ]);

    // Build the week_schedule JSON from the submitted schedule array
    $rawSchedule = $request->schedule ?? [];
    $weekSchedule = [];
    $daysOrder = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
    $atLeastOneDay = false;

    foreach ($daysOrder as $day) {
        if (!empty($rawSchedule[$day]['enabled'])) {
            $start = $rawSchedule[$day]['start'] ?? '09:00';
            $end   = $rawSchedule[$day]['end']   ?? '11:00';
            $weekSchedule[$day] = [
                'enabled' => true,
                'start'   => $start,
                'end'     => $end,
            ];
            $atLeastOneDay = true;
        } else {
            $weekSchedule[$day] = ['enabled' => false, 'start' => '', 'end' => ''];
        }
    }

    if (!$atLeastOneDay) {
        return response()->json([
            'message' => 'Please select at least one day for the batch schedule.',
            'success' => 'error'
        ]);
    }

    // Use the first enabled day's times for backward-compat start_time/end_time columns
    $firstEnabled = collect($weekSchedule)->firstWhere('enabled', true);
    $start_time = $firstEnabled['start'] ?? '09:00';
    $end_time   = $firstEnabled['end']   ?? '11:00';
    $days = implode(',', array_keys(array_filter($weekSchedule, fn($d) => $d['enabled'])));

    // Insert batch
    DB::table('app_program_batches')->insert([
        'affiliate_id'  => $request->affiliate_id,
        'batch_name'    => $request->batch_name,
        'module_id'     => $request->module_id,
        'teacher_id'    => $request->teacher_id,
        'classroom_id'  => $request->classroom_id,
        'from_date'     => $request->from_date,
        'to_date'       => $request->to_date,
        'start_time'    => $start_time,
        'end_time'      => $end_time,
        'days'          => $days,
        'week_schedule' => json_encode($weekSchedule),
        'created_at'    => now(),
        'updated_at'    => now(),
    ]);

    return response()->json([
        'message' => 'Batch created successfully.',
        'success' => '1'
    ]);
}






public function update(Request $request)
{
    $id = $request->id;

    $request->validate([
        'batch_name'   => 'required',
        'module_id'    => 'required',
        'teacher_id'   => 'required',
        'classroom_id' => 'required',
        'from_date'    => 'required|date',
        'to_date'      => 'required|date|after_or_equal:from_date',
        'start_time'   => 'required',
        'end_time'     => 'required|after:start_time',
    ]);

    // Get the branch ID of the teacher
    $branchId = DB::table('app_program_admin_teacher')
        ->where('id', $request->teacher_id)
        ->value('branch_id');

    // Format time values
    $request->merge([
        'start_time' => date('H:i:s', strtotime($request->start_time)),
        'end_time'   => date('H:i:s', strtotime($request->end_time)),
    ]);

    // Conflict check: Teacher
    $teacherConflict = DB::table('app_program_batches')
        ->where('teacher_id', $request->teacher_id)
        ->where('id', '!=', $id)
        ->where(function ($q) use ($branchId) {
            $q->where('branch_id', $branchId)
              ->orWhereNull('branch_id');
        })
        ->where(function ($query) use ($request) {
            $query->whereBetween('from_date', [$request->from_date, $request->to_date])
                  ->orWhereBetween('to_date', [$request->from_date, $request->to_date])
                  ->orWhere(function ($q) use ($request) {
                      $q->where('from_date', '<', $request->from_date)
                        ->where('to_date', '>', $request->to_date);
                  });
        })
        ->where(function ($query) use ($request) {
            $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                  ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                  ->orWhere(function ($q) use ($request) {
                      $q->where('start_time', '<', $request->start_time)
                        ->where('end_time', '>', $request->end_time);
                  });
        })
        ->exists();

    if ($teacherConflict) {
        return response()->json([
            'message' => "Teacher is already booked during this date and time range.",
            'success' => 'error'
        ]);
    }

    // Conflict check: Classroom
    $classroomConflict = DB::table('app_program_batches')
        ->where('classroom_id', $request->classroom_id)
        ->where('id', '!=', $id)
        ->where(function ($q) use ($branchId) {
            $q->where('branch_id', $branchId)
              ->orWhereNull('branch_id');
        })
        ->where(function ($query) use ($request) {
            $query->whereBetween('from_date', [$request->from_date, $request->to_date])
                  ->orWhereBetween('to_date', [$request->from_date, $request->to_date])
                  ->orWhere(function ($q) use ($request) {
                      $q->where('from_date', '<', $request->from_date)
                        ->where('to_date', '>', $request->to_date);
                  });
        })
        ->where(function ($query) use ($request) {
            $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                  ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                  ->orWhere(function ($q) use ($request) {
                      $q->where('start_time', '<', $request->start_time)
                        ->where('end_time', '>', $request->end_time);
                  });
        })
        ->exists();

    if ($classroomConflict) {
        return response()->json([
            'message' => "Classroom is already booked during this date and time range.",
            'success' => 'error'
        ]);
    }

    // ✅ Update the batch
    DB::table('app_program_batches')
        ->where('id', $id)
        ->update([
            'batch_name'   => $request->batch_name,
            'module_id'    => $request->module_id,
            'teacher_id'   => $request->teacher_id,
            'classroom_id' => $request->classroom_id,
            'from_date'    => $request->from_date,
            'to_date'      => $request->to_date,
            'start_time'   => $request->start_time,
            'end_time'     => $request->end_time,
            'updated_at'   => now(),
        ]);

    return response()->json([
        'message' => 'Batch updated successfully.',
        'success' => '1'
    ]);
}



public function delete_batch(Request $request){
    

    $id = $request->id;
    
    if($id){
        
        
        $delete =DB::table('app_program_batches')
        ->where('id', $id)->delete();
        
        
          return response()->json([
        'message' => '1',
        'success' => '1'
    ]);
        
    }
    
}


public function batch_progress($id){
    
       $batch =  DB::table('app_program_batches')
            ->join('app_program_student_class', 'app_program_batches.module_id', '=', 'app_program_student_class.id')
            ->join('app_program_admin_teacher', 'app_program_batches.teacher_id', '=', 'app_program_admin_teacher.id')
            ->join('app_program_class_room', 'app_program_batches.classroom_id', '=', 'app_program_class_room.id')
            ->select('app_program_batches.*', 'app_program_student_class.class_name as module', 'app_program_admin_teacher.name as teacher', 'app_program_class_room.room_no as classroom')
           ->where('app_program_batches.id',$id)
            ->first();
            

return view('Admin.teacher.batch_detail',compact('batch'));        

}

public function staffbatch_report($id){
    
       $batch =  DB::table('app_program_batches')
            ->join('app_program_student_class', 'app_program_batches.module_id', '=', 'app_program_student_class.id')
            ->join('app_program_admin_teacher', 'app_program_batches.teacher_id', '=', 'app_program_admin_teacher.id')
            ->join('app_program_class_room', 'app_program_batches.classroom_id', '=', 'app_program_class_room.id')
            ->select('app_program_batches.*', 'app_program_student_class.class_name as module', 'app_program_admin_teacher.name as teacher', 'app_program_class_room.room_no as classroom')
           ->where('app_program_batches.id',$id)
            ->first();
            
            $student_attendance = DB::table('app_program_batch_attendance')
              ->join('app_program_enquiries','app_program_enquiries.id','app_program_batch_attendance.student_id')
              ->select('app_program_batch_attendance.*','app_program_enquiries.name as student_name')
             ->where('app_program_batch_attendance.batch_id',$id)->get();
             
              $class_held = DB::table('app_program_batch_attendance')
              ->groupBy('date')
            ->select('date', DB::raw('MIN(id) as id'))
             ->where('batch_id',$id)->get();
            

return view('Admin.teacher.batch_report',compact('batch','student_attendance','class_held'));        

}
public function batch_report($id){
    
      $batch =  DB::table('app_program_batches')
            ->join('app_program_student_class', 'app_program_batches.module_id', '=', 'app_program_student_class.id')
            ->join('app_program_admin_teacher', 'app_program_batches.teacher_id', '=', 'app_program_admin_teacher.id')
            ->join('app_program_class_room', 'app_program_batches.classroom_id', '=', 'app_program_class_room.id')
            ->select('app_program_batches.*', 'app_program_student_class.class_name as module', 'app_program_admin_teacher.name as teacher', 'app_program_class_room.room_no as classroom')
           ->where('app_program_batches.id',$id)
            ->first();
            
            $student_attendance = DB::table('app_program_batch_attendance')
              ->join('app_program_enquiries','app_program_enquiries.id','app_program_batch_attendance.student_id')
              ->select('app_program_batch_attendance.*','app_program_enquiries.name as student_name')
             ->where('app_program_batch_attendance.batch_id',$id)->get();
             
              $class_held = DB::table('app_program_batch_attendance')
              ->groupBy('date')
            ->select('date', DB::raw('MIN(id) as id'))
             ->where('batch_id',$id)->get();
            

return view('Admin.batch_report',compact('batch','student_attendance','class_held'));        

}

public function branch_staff_batch_progress($id){
    
       $batch =  DB::table('app_program_batches')
            ->join('app_program_student_subject_module', 'app_program_batches.module_id', '=', 'app_program_student_subject_module.id')
            ->join('app_program_admin_teacher', 'app_program_batches.teacher_id', '=', 'app_program_admin_teacher.id')
            ->join('app_program_class_room', 'app_program_batches.classroom_id', '=', 'app_program_class_room.id')
            ->select('app_program_batches.*', 'app_program_student_subject_module.module_name as module', 'app_program_admin_teacher.name as teacher', 'app_program_class_room.room_no as classroom')
           ->where('app_program_batches.id',$id)
            ->first();
            

return view('Admin.branch_staff.batch_detail',compact('batch'));        

}

public function branch_batch_progress($id){
    
       $batch =  DB::table('app_program_batches')
            ->join('app_program_student_subject_module', 'app_program_batches.module_id', '=', 'app_program_student_subject_module.id')
            ->join('app_program_admin_teacher', 'app_program_batches.teacher_id', '=', 'app_program_admin_teacher.id')
            ->join('app_program_class_room', 'app_program_batches.classroom_id', '=', 'app_program_class_room.id')
            ->select('app_program_batches.*', 'app_program_student_subject_module.module_name as module', 'app_program_admin_teacher.name as teacher', 'app_program_class_room.room_no as classroom')
           ->where('app_program_batches.id',$id)
            ->first();

return view('Admin.branch.batches.batch_detail',compact('batch'));        

}

public function adminbatch_progress($id){
    
       $batch =  DB::table('app_program_batches')
            ->join('app_program_student_class', 'app_program_batches.module_id', '=', 'app_program_student_class.id')
            ->join('app_program_admin_teacher', 'app_program_batches.teacher_id', '=', 'app_program_admin_teacher.id')
            ->join('app_program_class_room', 'app_program_batches.classroom_id', '=', 'app_program_class_room.id')
            ->select('app_program_batches.*', 'app_program_student_class.class_name as module', 'app_program_admin_teacher.name as teacher', 'app_program_class_room.room_no as classroom')
           ->where('app_program_batches.id',$id)
            ->first();
            

return view('Admin.batches.batch_detail',compact('batch'));        

}

public function studentbatch_progress($id){
    
       $batch =  DB::table('app_program_batches')
            ->join('app_program_student_class', 'app_program_batches.module_id', '=', 'app_program_student_class.id')
            ->join('app_program_admin_teacher', 'app_program_batches.teacher_id', '=', 'app_program_admin_teacher.id')
            ->join('app_program_class_room', 'app_program_batches.classroom_id', '=', 'app_program_class_room.id')
            ->select('app_program_batches.*', 'app_program_student_class.class_name as module', 'app_program_admin_teacher.name as teacher', 'app_program_class_room.room_no as classroom')
           ->where('app_program_batches.id',$id)
            ->first();
            

return view('Admin.student.batch_detail',compact('batch'));        

}


public function view_student_batches(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $module_id = $request->module_id;
    $batch_id = $request->batch_id;
    $today = now()->toDateString(); // Get today's date (YYYY-MM-DD)
    
    
     $module_details = DB::table('app_program_student_class')->where('id',$module_id)->where('affiliate_id',$affiliate_id)->first();
     $standard = $module_details->class_name;

    $query = DB::table('affiliate_batch_assign_students')
    ->join('app_program_enquiries', 'app_program_enquiries.id', '=', 'affiliate_batch_assign_students.student_id')

    ->leftJoin('app_program_student_progress', function ($join) use ($module_id) {
        $join->on('app_program_student_progress.student_id', '=', 'affiliate_batch_assign_students.student_id')
             ->where('app_program_student_progress.module_id', '=', $module_id);
    })

    ->leftJoin('app_program_batch_attendance', function ($join) use ($today) {
        $join->on('app_program_batch_attendance.student_id', '=', 'affiliate_batch_assign_students.student_id')
            ->whereDate('app_program_batch_attendance.date', '=', $today);
    })

    ->select(
        'affiliate_batch_assign_students.*',
        'app_program_enquiries.name',
        'app_program_enquiries.standard',
        'app_program_enquiries.standard',
        'app_program_enquiries.roll_no',
        'app_program_student_progress.module_id',
        DB::raw("CASE 
            WHEN app_program_batch_attendance.id IS NULL THEN 'Not Marked'
            WHEN app_program_batch_attendance.status = 'Present' THEN 'Present'
            WHEN app_program_batch_attendance.status = 'Absent' THEN 'Absent'
            WHEN app_program_batch_attendance.status = 'Late' THEN 'Late'
            ELSE 'Not Marked' 
        END as attendance_status")
    )
    ->where('affiliate_batch_assign_students.batch_id', '=', $batch_id)
    ->where('app_program_enquiries.delete_status', '=', '0')
    ->orderBy('affiliate_batch_assign_students.id', 'desc');


    $enquiries = $query->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}

public function by_student_view_student_batches(Request $request) {
    $module_id = $request->module_id;
    $affiliate_id = $request->affiliate_id;
    $batch_id = $request->batch_id;
    $student_id = $request->student_id;
    $today = now()->toDateString(); // Get today's date (YYYY-MM-DD)
    
       $module_details = DB::table('app_program_student_class')->where('id',$module_id)->where('affiliate_id',$affiliate_id)->first();
     $standard = $module_details->class_name;

    $query = DB::table('app_program_student_progress')
    ->join('app_program_enquiries', 'app_program_enquiries.id', '=', 'app_program_student_progress.student_id')

    // Only fetch students assigned to the batch
    ->join('affiliate_batch_assign_students', function($join) use ($batch_id) {
        $join->on('affiliate_batch_assign_students.student_id', '=', 'app_program_student_progress.student_id')
             ->where('affiliate_batch_assign_students.batch_id', '=', $batch_id);
    })

    ->leftJoin('app_program_batch_attendance', function ($join) use ($today) {
        $join->on('app_program_batch_attendance.student_id', '=', 'app_program_student_progress.student_id')
            ->whereDate('app_program_batch_attendance.date', '=', $today);
    })
    ->select(
        'app_program_student_progress.*',
        'app_program_enquiries.name',
        'app_program_enquiries.standard',
        DB::raw("CASE 
            WHEN app_program_batch_attendance.id IS NULL THEN 'Not Marked'
            WHEN app_program_batch_attendance.status = 'Present' THEN 'Present'
            WHEN app_program_batch_attendance.status = 'Absent' THEN 'Absent'
            WHEN app_program_batch_attendance.status = 'Late' THEN 'Late'
            ELSE 'Not Marked' 
        END as attendance_status")
    )
    ->where('app_program_enquiries.delete_status', '=', '0')
    ->where('app_program_student_progress.module_id', $module_id)
    ->where('app_program_student_progress.student_id', $student_id)
    ->orderBy('app_program_student_progress.id', 'desc');

    $enquiries = $query->paginate(10);

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}




public function markAttendance(Request $request)
{
    // Validate input
    if ($request->date == 'undefined' || !$request->date) {
        return response()->json(['success' => '0', 'message' => 'Invalid date provided.']);
    }

    $studentIds = explode(',', $request->student_ids); // Convert string to array
    $batchId = $request->batch_id;
    $date = $request->date;
    $status = $request->status;

    // You already have module_id in request, no need to query
    $moduleId = $request->module_id;

    foreach ($studentIds as $studentId) {
        // Insert or update attendance for each student
        DB::table('app_program_batch_attendance')->updateOrInsert(
            [
                'batch_id' => $batchId,
                'student_id' => $studentId,
                'date' => $date
            ],
            [
                'status' => $status,
                'module_id' => $moduleId
            ]
        );

        // Update student progress
        $this->updateProgressFromAttendance($studentId, $moduleId, $batchId);
    }

    return response()->json(['success' => '1', 'message' => 'Attendance updated successfully.']);
}



public function updateProgressFromAttendance($student_id, $module_id, $batch_id) {
    // Get the total number of unique sessions (dates) for this module in the batch
    $totalSessions = DB::table('app_program_batch_attendance')
        ->where('batch_id', $batch_id)
        ->where('module_id', $module_id)
        ->distinct()
        ->count('date'); // Ensure unique session count

    // Get the number of sessions attended by the student
    $attendedSessions = DB::table('app_program_batch_attendance')
        ->where('batch_id', $batch_id)
        ->where('module_id', $module_id)
        ->where('student_id', $student_id)
        ->where('status', 'Present')
        ->distinct()
        ->count('date'); // Ensure unique session count

    // Calculate progress percentage
    $attendancePercentage = ($totalSessions > 0) ? ($attendedSessions / $totalSessions) * 100 : 0;

    // Update or insert progress record
    DB::table('app_program_student_progress')
        ->updateOrInsert(
            ['student_id' => $student_id, 'module_id' => $module_id],
            ['progress_percentage' => $attendancePercentage, 'updated_at' => now()]
        );
}



public function getStudentProgress($student_id, $module_id) {
    
    
   
    // Get batch_id for the module (Assuming batch_id is needed)
    $batch = DB::table('app_program_batch_attendance')
        ->where('module_id', $module_id)
        ->first(); // Get batch for this module
        

    if (!$batch) {
        return response()->json(['error' => 'Batch not found'], 404);
    }

    // Count total unique session dates in the batch for this module
    $totalSessions = DB::table('app_program_batch_attendance')
        ->where('batch_id', $batch->batch_id)
        ->where('module_id', $module_id)
        ->distinct()
        ->count('date'); // Count unique class dates
        

    // Count student's attended sessions
    $attendedSessions = DB::table('app_program_batch_attendance')
    ->where('student_id', $student_id)
    ->where('module_id', $module_id)
    ->where('batch_id', $batch->batch_id)
    ->whereIn('status', ['Present', 'Late']) 
    ->distinct()
    ->count('date');  
        
        

    // Calculate attendance progress percentage
    $progressPercentage = ($totalSessions > 0) ? ($attendedSessions / $totalSessions) * 100 : 0;
    
 

    // Get module name and send response
    $progress = DB::table('app_program_student_class')
        ->where('id', $module_id)
        ->select('class_name')
        ->first();
        
          

    return response()->json([
        'module_name' => $progress ? $progress->class_name : 'Unknown Module',
        'progress_percentage' => round($progressPercentage, 2) . '%',
        'total_sessions' => $totalSessions,
        'attended_sessions' => $attendedSessions
    ]);
}



public function view_stydent_attendance_view_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $student_id = $request->student_id;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $batch_id = $request->income_head_search;
    $attendance_value = $request->attendance_value;
    

    $query = DB::table('app_program_batch_attendance')
    ->join('app_program_batches', 'app_program_batches.id', '=', 'app_program_batch_attendance.batch_id')
    ->join('app_program_student_class', 'app_program_student_class.id', '=', 'app_program_batch_attendance.module_id')
    ->select('app_program_batch_attendance.*', 'app_program_batches.batch_name','app_program_student_class.class_name') // select needed fields
    ->where('app_program_batch_attendance.student_id', $student_id);

        

    

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('app_program_batches.batch_name', 'like', '%' . $search . '%')
            ->orWhere('app_program_student_subject_module.module_name', 'like', '%' . $search . '%')
            ->orWhere('app_program_batch_attendance.status', 'like', '%' . $search . '%');
        });
    }

    

    

    if($from_date && $to_date) {
        $query->whereBetween('app_program_batch_attendance.date', [$from_date, $to_date]);
    }
    
    if (!empty($from_date) && !empty($to_date)) {
        $query->whereBetween('app_program_batch_attendance.date', [$from_date, $to_date]);
    } elseif (!empty($from_date)) {
    
        $query->whereDate('app_program_batch_attendance.date', '=', $from_date);
    } elseif (!empty($to_date)) {
        $query->whereDate('app_program_batch_attendance.date', '=', $to_date);
    }
    
  if($batch_id) {
        $query->where('app_program_batch_attendance.batch_id', $batch_id);
    }
  if($attendance_value) {
        $query->where('app_program_batch_attendance.status', $attendance_value);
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

public function studentassignmentPage($id,$batch_id){
    

    $student_detail = DB::table('app_program_enquiries')->where('id',$id)->first();
    

    return view('Admin.teacher.student_homework',compact('student_detail','batch_id'));
}

public function branch_studentassignmentPage($id,$batch_id){
    

    $student_detail = DB::table('app_program_enquiries')->where('id',$id)->first();
    

    return view('Admin.branch_staff.student_homework',compact('student_detail','batch_id'));
}


public function adminassignmentview($id){
    

    $student_detail = DB::table('app_program_enquiries')->where('id',$id)->first();
    

    return view('Admin.student_homework',compact('student_detail'));
}
public function adminstaff_assignmentview($id){
    

    $student_detail = DB::table('app_program_enquiries')->where('id',$id)->first();
    

    return view('Admin.teacher.student_homework',compact('student_detail'));
}

public function branchassignmentview($id){
    

    $student_detail = DB::table('app_program_enquiries')->where('id',$id)->first();
    

    return view('Admin.branch.student_homework',compact('student_detail'));
}
public function branchstaff_assignmentview($id){
    

    $student_detail = DB::table('app_program_enquiries')->where('id',$id)->first();
    

    return view('Admin.branch_staff.student_homework',compact('student_detail'));
}

public function add_student_assignment(Request $request){
    

    $data=array();
    
    $data['affiliate_id'] = $request->affiliate_id;
    $data['student_id'] = $request->student_id;
    $data['batch_id'] = $request->batch_id;
    $data['assignement_description'] = $request->assignement_description;
    $data['assignement_date'] = $request->assignement_date;
    $data['current_status'] = 'Unsolved';
    
    
    if($data){
        
        $insert = DB::table('affiliate_student_homework')->insert($data);
        
         return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
        
    }
}

public function edit_student_assignment(Request $request){
    


$path='';
        if($request->hasFile('documents')){
    
   // Image 1
   $file1 = $request->file('documents');
   $unique_id1 = uniqid();
   $name1 = $unique_id1.'.'.$file1->getClientOriginalExtension();

   $destinationPath1 = public_path('storage/homepage/headerimages/');
          
   $request->documents->move(public_path('storage/homepage/headerimages/'),$name1);
   
   $path = env('APP_URL') . "/storage/homepage/headerimages/$name1";
      }
      else{
          
          
      }
      
   $id = $request->id;
    $data=array();
    
    $data['assignement_description'] = $request->assignement_description;
    $data['assignement_date'] = $request->assignement_date;
    $data['current_status'] = $request->current_status;
    $data['student_submission'] = $request->student_submission;
    if($request->hasFile('documents')){
    $data['documents'] = $path;
    }
    
    
    if($id){
        
        
        $insert = DB::table('affiliate_student_homework')->where('id',$id)->update($data);
        
         return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
        
    }
}



public function view_student_homework_api(Request $request) {
    
    $affiliate_id = $request->affiliate_id;
    $student_id = $request->student_id;
    $batch_id = $request->call_type;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $call_type = $request->call_type;
    $status = $request->status;

  
    $query = DB::table('affiliate_student_homework')
            ->join('app_program_batches','app_program_batches.id','affiliate_student_homework.batch_id')
            ->select('affiliate_student_homework.*','app_program_batches.batch_name')
        ->where('affiliate_student_homework.affiliate_id', $affiliate_id);
        
  

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('assignement_description', 'like', '%' . $search . '%')
              ->orWhere('current_status', 'like', '%' . $search . '%');
        });
    }

    

    if ($batch_id) {
    
        $query->where('affiliate_student_homework.batch_id', $batch_id);
    } 
    
    
        
    if ($student_id) {
    
        $query->where('affiliate_student_homework.student_id', $student_id);
    } 
    

    
      if ($status != 'null' && $status != null) {
        $query->where('affiliate_student_homework.current_status', $status);
    }

    if ($from_date && $to_date) {
        $query->whereBetween('affiliate_student_homework.assignement_date', [$from_date, $to_date]);
    } elseif ($from_date) {
    
        $query->where('affiliate_student_homework.assignement_date', '=', $from_date);
    } elseif ($to_date) {
        $query->where('affiliate_student_homework.assignement_date', '=', $to_date);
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

public function suspend_classes(Request $request){
    


     $branch_id = $request->branch_id;
    $data=array();
    $data['batch_id'] = $request->batch_id;
    $data['dates'] = $request->dates;
    if($branch_id){
      $data['branch_id'] = $request->branch_id;  
    }
    
    $data['info'] = 'Suspend';
    
    if($data){
        
          $insert = DB::table('affiliate_batch_class_suspend')->insert($data);
        
         return response()->json([
        'data' => '1',
        'success' => 'success'
    ]);
    }
}

public function view_admin_suspendedclass_api(Request $request) {
    $affiliate_id = $request->affiliate_id;
    $search = $request->search;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $batch_id = $request->income_head_search;
    $branch_id = $request->branch_id;
    
   if($branch_id){
       
   
    $query = DB::table('affiliate_batch_class_suspend')
                         ->join('app_program_batches','app_program_batches.id','affiliate_batch_class_suspend.batch_id')
                         ->join('app_program_admin_teacher','app_program_admin_teacher.id','app_program_batches.teacher_id')
                         ->select('affiliate_batch_class_suspend.*','app_program_batches.batch_name','app_program_admin_teacher.name as teacher_name')
                         ->where('app_program_batches.branch_id',$branch_id);
        
   }else{
       
   
    $query = DB::table('affiliate_batch_class_suspend')
                         ->join('app_program_batches','app_program_batches.id','affiliate_batch_class_suspend.batch_id')
                         ->join('app_program_admin_teacher','app_program_admin_teacher.id','app_program_batches.teacher_id')
                         ->select('affiliate_batch_class_suspend.*','app_program_batches.batch_name','app_program_admin_teacher.name as teacher_name')
                         ->whereNull('app_program_batches.branch_id');
      
   }  
    

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('app_program_batches.batch_name', 'like', '%' . $search . '%')
            ->orWhere('dates', 'like', '%' . $search . '%');
        });
    }

    

    

    if($batch_id) {
        $query->where('affiliate_batch_class_suspend.batch_id', $batch_id);
    }
    if($from_date && $to_date) {
        $query->whereBetween('affiliate_batch_class_suspend.dates', [$from_date, $to_date]);
    }
    
    if (!empty($from_date) && !empty($to_date)) {
        $query->whereBetween('affiliate_batch_class_suspend.dates', [$from_date, $to_date]);
    } elseif (!empty($from_date)) {
    
        $query->whereDate('affiliate_batch_class_suspend.dates', '=', $from_date);
    } elseif (!empty($to_date)) {
        $query->whereDate('affiliate_batch_class_suspend.dates', '=', $to_date);
    }
    
 
  

    $enquiries = $query->orderBy('affiliate_batch_class_suspend.id', 'desc')->paginate(10);
    

    return response()->json([
        'data' => $enquiries->items(),
        'current_page' => $enquiries->currentPage(),
        'last_page' => $enquiries->lastPage(),
        'per_page' => $enquiries->perPage(),
        'total' => $enquiries->total(),
        'success' => 'success'
    ]);
}


public function getStudentProgressBySubject(Request $request)
{
    
    $student_id = $request->student_id;
    $subject_id = $request->subject_id;
    // Get all modules and batch_ids for the given student & subject
    $batches = DB::table('app_program_batch_attendance')
        ->where('student_id', $student_id)
        ->select('batch_id', 'module_id')
        ->distinct()
        ->get();

    if ($batches->isEmpty()) {
        return response()->json(['error' => 'No batches/modules found for this student and subject'], 404);
    }

    $progressList = [];

    foreach ($batches as $batch) {
        // Total sessions for this module in the batch
        $totalSessions = DB::table('app_program_batch_attendance')
            ->where('batch_id', $batch->batch_id)
            ->where('module_id', $batch->module_id)
            ->distinct()
            ->count('date');

        // Attended sessions by the student
        $attendedSessions = DB::table('app_program_batch_attendance')
            ->where('student_id', $student_id)
            ->where('module_id', $batch->module_id)
            ->where('batch_id', $batch->batch_id)
            ->where('status', 'Present')
            ->distinct()
            ->count('date');

        // Progress calculation
        $progressPercentage = ($totalSessions > 0) ? ($attendedSessions / $totalSessions) * 100 : 0;

        // Get module name
        $module = DB::table('app_program_student_subject_module')
            ->where('id', $batch->module_id)
            ->select('module_name')
            ->first();

        $progressList[] = [
            'module_name' => $module ? $module->module_name : 'Unknown Module',
            'batch_id' => $batch->batch_id,
            'progress_percentage' => round($progressPercentage, 2),
            'total_sessions' => $totalSessions,
            'attended_sessions' => $attendedSessions
        ];
    }


    return response()->json($progressList);
}


}
