<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index()
    {
        $adminLoginSession = session('admin_login');
        $affiliate_id = null;
        if (!empty($adminLoginSession)) {
            if (is_iterable($adminLoginSession)) {
                foreach ($adminLoginSession as $admin) {
                    $affiliate_id = $admin->id ?? null;
                    break;
                }
            } elseif (is_object($adminLoginSession)) {
                $affiliate_id = $adminLoginSession->id ?? null;
            }
        }

        if (!$affiliate_id) {
            return redirect('admin/login');
        }

        return view('Admin.mark_attendance', compact('affiliate_id'));
    }

  public function getStaffForAttendance(Request $request)
    {
        $affiliate_id = $request->affiliate_id;
        $date = $request->date ?? date('Y-m-d');

        // Fetch all active staff from app_program_admin_teacher
        $staff = DB::table('app_program_admin_teacher')
            ->where('affiliate_id', $affiliate_id)
            ->where('status', '1')
            ->get();

        // Fetch existing attendance records for this date
        $existingAttendance = DB::table('app_program_present_employee')
            ->where('affiliate_id', $affiliate_id)
            ->where('attendance_date', $date)
            ->get()
            ->keyBy('employee_id');

        $data = [];
        foreach ($staff as $emp) {
            $att = $existingAttendance[$emp->id] ?? null;
            $data[] = [
                'id' => $emp->id,
                'name' => $emp->name,
                'role' => $emp->role,
                'attendance_value' => $att ? $att->attendance_value : '', // Empty if not marked yet
                'punch_in' => $att ? $att->punch_in : '',
                'punch_out' => $att ? $att->punch_out : '',
            ];
        }

        return response()->json(['success' => true, 'data' => $data]);
    }
    
    
public function storeAttendance(Request $request)
    {
        $affiliate_id = $request->affiliate_id;
        $date = $request->attendance_date;
        $attendanceData = $request->attendance ?? [];

        if (empty($affiliate_id) || empty($date)) {
            return response()->json(['success' => false, 'message' => 'Invalid affiliate or date provided.'], 400);
        }

        foreach ($attendanceData as $employee_id => $details) {
            $status = $details['status'] ?? 'Present';
            $punchIn = !empty($details['punch_in']) ? $details['punch_in'] : null;
            $punchOut = !empty($details['punch_out']) ? $details['punch_out'] : null;

            // Automatically prevents duplicates by updating if the record exists for this date, or inserting if it doesn't
            DB::table('app_program_present_employee')->updateOrInsert(
                [
                    'affiliate_id' => $affiliate_id,
                    'employee_id' => $employee_id,
                    'attendance_date' => $date
                ],
                [
                    'attendance_value' => $status,
                    'punch_in' => $punchIn,
                    'punch_out' => $punchOut,
                    'delete_status' => 0,
                    'updated_at' => now(),
                    'created_at' => DB::raw('COALESCE(created_at, NOW())') // Preserves original creation timestamp if it existed
                ]
            );
        }

        return response()->json(['success' => true, 'message' => 'Attendance saved successfully without duplicates!']);
    }
    
    
    public function staffAttendanceHistory(Request $request, $id)
    {
        $adminLoginSession = session('admin_login');
        $affiliate_id = null;
        if (!empty($adminLoginSession)) {
            if (is_iterable($adminLoginSession)) {
                foreach ($adminLoginSession as $admin) {
                    $affiliate_id = $admin->id ?? null;
                    break;
                }
            } elseif (is_object($adminLoginSession)) {
                $affiliate_id = $adminLoginSession->id ?? null;
            }
        }

        if (!$affiliate_id) {
            return redirect('admin/login');
        }

        $staff = DB::table('app_program_admin_teacher')
            ->where('id', $id)
            ->where('affiliate_id', $affiliate_id)
            ->first();

        if (!$staff) {
            abort(404, 'Staff member not found.');
        }

        // Fetch all attendance logs for this staff member ordered by date
        $attendanceLogs = DB::table('app_program_present_employee')
            ->where('affiliate_id', $affiliate_id)
            ->where('employee_id', $id)
            ->orderBy('attendance_date', 'desc')
            ->get();

        return view('Admin.staff_attendance_history', compact('staff', 'attendanceLogs'));
    }
    
}