<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Carbon\Carbon;

class FaceRecognitionController extends Controller
{
    /**
     * Show the public face recognition page.
     */
    public function index(): View
    {
        return view('face_recognition');
    }

    /**
     * Return list of enquiries with accessible photo URLs.
     */
public function getEnquiriesWithPhotos(): JsonResponse
    {
        // 1. Fetch Students
        $students = DB::table('app_program_enquiries')
            ->whereNotNull('photo')
            ->where('photo', '!=', '')
            ->select('id', 'name', 'photo')
            ->get()
            ->map(function ($student) {
                $filename = basename($student->photo);
                return [
                    'id' => $student->id,
                    'type' => 'student',
                    'role' => 'Student',
                    'name' => $student->name ?? 'Student #' . $student->id,
                    'photo_url' => 'https://ascentinstitute.co.in/public/storage/students/' . $filename,
                ];
            });

        // 2. Fetch Teachers / Staff from app_program_admin_teacher
        $teachers = DB::table('app_program_admin_teacher')
            ->whereNotNull('photo')
            ->where('photo', '!=', '')
            ->where('status', '!=', '0') // only active staff
            ->select('id', 'name', 'photo', 'role')
            ->get()
            ->map(function ($teacher) {
                $filename = basename($teacher->photo);
                return [
                    'id' => $teacher->id,
                    'type' => 'teacher',
                    'role' => $teacher->role ?? 'Teacher',
                    'name' => $teacher->name ?? 'Teacher #' . $teacher->id,
                    'photo_url' => 'https://ascentinstitute.co.in/public/storage/students/' . $filename,
                ];
            });

        // Merge both student and teacher lists together
        $allProfiles = $students->concat($teachers);

        return response()->json($allProfiles->values());
    }
    
    
   public function markAttendance(Request $request): JsonResponse
    {
        $request->validate([
            'id'   => 'required|integer',
            'type' => 'required|in:student,teacher',
        ]);

        $personId = $request->id;
        $personType = $request->type;
        $today = Carbon::today()->toDateString();
        $now = Carbon::now();
        $formattedTime = $now->format('h:i A');

        // -------------------------------------------------------------
        // A. HANDLE TEACHER ATTENDANCE (app_program_present_employee)
        // -------------------------------------------------------------
        if ($personType === 'teacher') {
            $teacher = DB::table('app_program_admin_teacher')->where('id', $personId)->first();
            if (!$teacher) {
                return response()->json(['status' => 'error', 'message' => 'Teacher record not found.'], 404);
            }

            // Find today's attendance record for this teacher
            $record = DB::table('app_program_present_employee')
                ->where('employee_id', $personId)
                ->where('attendance_date', $today)
                ->where('delete_status', 0)
                ->first();

            // 1. If already completed both Punch In and Punch Out today
            if ($record && !empty($record->punch_in) && !empty($record->punch_out)) {
                return response()->json([
                    'status' => 'cooldown',
                    'name' => $teacher->name,
                    'message' => "{$teacher->name} has already completed Punch In & Punch Out for today."
                ]);
            }

            // 2. Cooldown check: prevent instant Punch Out within 60 seconds of Punch In
            if ($record && !empty($record->punch_in)) {
                if (Carbon::parse($record->updated_at)->diffInSeconds($now) < 60) {
                    return response()->json([
                        'status' => 'cooldown',
                        'name' => $teacher->name,
                        'message' => 'Punch In recorded just now. Please wait before Punching Out.'
                    ]);
                }

                // 3. Mark Punch Out (Update existing row)
                DB::table('app_program_present_employee')
                    ->where('id', $record->id)
                    ->update([
                        'punch_out'  => $formattedTime,
                        'updated_at' => $now,
                    ]);

                return response()->json([
                    'status' => 'success',
                    'type'   => 'Punch Out',
                    'role'   => $teacher->role ?? 'Teacher / Staff',
                    'name'   => $teacher->name,
                    'time'   => $formattedTime,
                    'message' => "Goodbye {$teacher->name}! Punch OUT recorded at {$formattedTime}."
                ]);
            }

            // 4. Mark Punch In (Insert new daily row)
            DB::table('app_program_present_employee')->insert([
                'affiliate_id'     => $teacher->affiliate_id ?? 1,
                'employee_id'      => $personId,
                'attendance_value' => 'Present',
                'attendance_date'  => $today,
                'punch_in'         => $formattedTime,
                'punch_out'        => null,
                'delete_status'    => 0,
                'created_at'       => $now,
                'updated_at'       => $now,
            ]);

            return response()->json([
                'status' => 'success',
                'type'   => 'Punch In',
                'role'   => $teacher->role ?? 'Teacher / Staff',
                'name'   => $teacher->name,
                'time'   => $formattedTime,
                'message' => "Welcome {$teacher->name}! Punch IN recorded at {$formattedTime}."
            ]);
        }

        // -------------------------------------------------------------
        // B. HANDLE STUDENT ATTENDANCE (app_program_present_student)
        // -------------------------------------------------------------
        $student = DB::table('app_program_enquiries')->where('id', $personId)->first();
        if (!$student) {
            return response()->json(['status' => 'error', 'message' => 'Student record not found.'], 404);
        }

        // Find today's attendance record for this student
        $record = DB::table('app_program_present_student')
            ->where('student_id', $personId)
            ->where('attendance_date', $today)
            ->where('delete_status', 0)
            ->first();

        // 1. If already completed both Punch In and Punch Out today
        if ($record && !empty($record->punch_in) && !empty($record->punch_out)) {
            return response()->json([
                'status' => 'cooldown',
                'name' => $student->name,
                'message' => "{$student->name} has already completed Punch In & Punch Out for today."
            ]);
        }

        // 2. Cooldown check: prevent instant Punch Out within 60 seconds of Punch In
        if ($record && !empty($record->punch_in)) {
            if (Carbon::parse($record->updated_at)->diffInSeconds($now) < 60) {
                return response()->json([
                    'status' => 'cooldown',
                    'name' => $student->name,
                    'message' => 'Punch In recorded just now. Please wait before Punching Out.'
                ]);
            }

            // 3. Mark Punch Out (Update existing row)
            DB::table('app_program_present_student')
                ->where('id', $record->id)
                ->update([
                    'punch_out'  => $formattedTime,
                    'reason'     => 'Punch Out recorded at ' . $formattedTime,
                    'updated_at' => $now,
                ]);

            return response()->json([
                'status' => 'success',
                'type'   => 'Punch Out',
                'role'   => 'Student',
                'name'   => $student->name,
                'time'   => $formattedTime,
                'message' => "Goodbye {$student->name}! Punch OUT recorded at {$formattedTime}."
            ]);
        }

        // 4. Mark Punch In (Insert new daily row)
        DB::table('app_program_present_student')->insert([
            'affiliate_id'     => $student->affiliate_id ?? 1,
            'student_id'       => $personId,
            'staff_id'         => null,
            'attendance_value' => 'Present',
            'attendance_date'  => $today,
            'punch_in'         => $formattedTime,
            'punch_out'        => null,
            'reason'           => 'Punch In recorded at ' . $formattedTime,
            'delete_status'    => 0,
            'created_at'       => $now,
            'updated_at'       => $now,
        ]);

        return response()->json([
            'status' => 'success',
            'type'   => 'Punch In',
            'role'   => 'Student',
            'name'   => $student->name,
            'time'   => $formattedTime,
            'message' => "Welcome {$student->name}! Punch IN recorded at {$formattedTime}."
        ]);
    }
    
    
    
    
}