<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        // Default to current month and year if not specified
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));
        
        // Get logged in affiliate ID from session
        $adminLoginSession = session('admin_login')[0];
       
        $affiliate_id = $adminLoginSession->id ?? '';
        
        if (!$affiliate_id) {
            return redirect('admin/login');
        }

        // Fetch all staff members for this affiliate
        $staffMembers = DB::table('app_program_admin_teacher')
            ->where('affiliate_id', $affiliate_id)
            ->get();

        $payrollData = [];

        foreach ($staffMembers as $staff) {
            // Count attendance where status is 'Present' for the given month & year
            $presentDays = DB::table('app_program_present_employee')
                ->where('affiliate_id', $affiliate_id)
                ->where('employee_id', $staff->id)
                ->where('attendance_value', 'Present')
                ->whereYear('attendance_date', $year)
                ->whereMonth('attendance_date', $month)
                ->count();

            $calculatedSalary = 0;

            if ($staff->employment_type === 'Full Time') {
                // Assuming standard 30 days calculation or proportional, or flat if full month present
                // Simple formula: (Monthly Salary / 30) * Present Days (or customize as needed)
                $daysInMonth = Carbon::create($year, $month)->daysInMonth;
                $perDaySalary = $daysInMonth > 0 ? ($staff->full_time_salary / $daysInMonth) : 0;
                $calculatedSalary = round($perDaySalary * $presentDays, 2);
            } else {
                // Lecture Based: Per Lecture Salary * Total Present/Lecture Days logged
                $calculatedSalary = round($presentDays * $staff->lecture_salary, 2);
            }

            $payrollData[] = [
                'id' => $staff->id,
                'name' => $staff->name,
                'role' => $staff->role,
                'email' => $staff->email,
                'employment_type' => $staff->employment_type,
                'base_salary' => $staff->employment_type === 'Full Time' ? $staff->full_time_salary : $staff->lecture_salary,
                'present_days' => $presentDays,
                'total_payout' => $calculatedSalary
            ];
        }

        return view('Admin.payroll', compact('payrollData', 'month', 'year'));
    }
    
    
    public function generatePayslip(Request $request, $id)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        // Fetch Staff Member directly by ID
        $staff = DB::table('app_program_admin_teacher')
            ->where('id', $id)
            ->first();

        if (!$staff) {
            abort(404, 'Staff member not found.');
        }

        // Fetch School/Affiliate Details using the staff member's affiliate_id
        $school = DB::table('app_program_affiliate_account')
            ->where('id', $staff->affiliate_id)
            ->first();

        // Count present days for the selected month/year
        $presentDays = DB::table('app_program_present_employee')
            ->where('affiliate_id', $staff->affiliate_id)
            ->where('employee_id', $staff->id)
            ->where('attendance_value', 'Present')
            ->whereYear('attendance_date', $year)
            ->whereMonth('attendance_date', $month)
            ->count();

        $calculatedSalary = 0;
        $daysInMonth = Carbon::create($year, $month)->daysInMonth;

        if ($staff->employment_type === 'Full Time') {
            $perDaySalary = $daysInMonth > 0 ? ($staff->full_time_salary / $daysInMonth) : 0;
            $calculatedSalary = round($perDaySalary * $presentDays, 2);
        } else {
            $calculatedSalary = round($presentDays * $staff->lecture_salary, 2);
        }

        return view('Admin.staff_payslip', compact('staff', 'school', 'presentDays', 'calculatedSalary', 'month', 'year', 'daysInMonth'));
    }
}
