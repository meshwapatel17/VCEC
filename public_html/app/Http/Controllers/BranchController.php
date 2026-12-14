<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class BranchController extends Controller
{
    /**
     * Ensure database tables & branch columns exist
     */
    protected function ensureBranchTables()
    {
        try {
            if (!Schema::hasTable('app_program_branches')) {
                Schema::create('app_program_branches', function (Blueprint $table) {
                    $table->bigIncrements('id');
                    $table->integer('affiliate_id')->default(1487);
                    $table->string('branch_name');
                    $table->string('branch_code')->nullable();
                    $table->string('contact_person')->nullable();
                    $table->string('phone', 50)->nullable();
                    $table->string('email')->nullable();
                    $table->string('password')->nullable();
                    $table->text('address')->nullable();
                    $table->string('city', 100)->nullable();
                    $table->string('state', 100)->nullable();
                    $table->text('permissions')->nullable();
                    $table->tinyInteger('status')->default(1);
                    $table->timestamps();
                });
            }

            $tablesWithBranch = [
                'app_program_enquiries',
                'app_program_affiliate_fee',
                'app_program_present_student',
                'app_program_income',
                'app_program_expense'
            ];
            foreach ($tablesWithBranch as $tName) {
                if (Schema::hasTable($tName) && !Schema::hasColumn($tName, 'branch_id')) {
                    try {
                        Schema::table($tName, function (Blueprint $table) {
                            $table->bigInteger('branch_id')->unsigned()->nullable()->default(0)->index();
                        });
                    } catch (\Exception $e) {}
                }
            }
        } catch (\Exception $e) {}
    }

    /**
     * Helper to get admin login object safely from session (handling Collection, array, or object)
     */
    protected function getAdminLogin()
    {
        $adminlogin = session('admin_login');
        if ($adminlogin instanceof \Illuminate\Support\Collection) {
            $first = $adminlogin->first();
            return is_object($first) ? $first : (object)($first ?? []);
        }
        if (is_array($adminlogin)) {
            $first = $adminlogin[0] ?? null;
            return is_object($first) ? $first : (object)($first ?? []);
        }
        if (is_iterable($adminlogin)) {
            foreach ($adminlogin as $item) {
                return is_object($item) ? $item : (object)($item ?? []);
            }
        }
        return is_object($adminlogin) ? $adminlogin : (object)[];
    }

    /**
     * Admin: List all branches
     */
    public function adminBranches(Request $request)
    {
        $this->ensureBranchTables();
        $adminlogin = $this->getAdminLogin();
        $affiliate_id = $adminlogin->id ?? 1487;
        $branches = DB::table('app_program_branches')
            ->where('affiliate_id', $affiliate_id)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($branches as $branch) {
            $branch->student_count = DB::table('app_program_enquiries')
                ->where('branch_id', $branch->id)
                ->where('is_admission', 1)
                ->where('delete_status', 0)
                ->count();

            $branch->enquiry_count = DB::table('app_program_enquiries')
                ->where('branch_id', $branch->id)
                ->where(function($q) {
                    $q->whereNull('is_admission')->orWhere('is_admission', 0);
                })
                ->count();

            $branch->total_fee = DB::table('app_program_affiliate_fee')
                ->where('branch_id', $branch->id)
                ->sum('submited_fee');

            $branch->permissions_array = !empty($branch->permissions) ? json_decode($branch->permissions, true) : [];
        }

        return view('Admin.branch_management', compact('branches', 'adminlogin'));
    }

    /**
     * Admin: Add new branch
     */
    public function adminStoreBranch(Request $request)
    {
        $this->ensureBranchTables();
        $adminlogin = $this->getAdminLogin();
        $affiliate_id = $adminlogin->id ?? 1487;

        $request->validate([
            'branch_name' => 'required',
            'email'       => 'required',
            'password'    => 'required',
        ]);

        $permissions = $request->input('permissions', []);

        DB::table('app_program_branches')->insert([
            'affiliate_id'   => $affiliate_id,
            'branch_name'    => $request->branch_name,
            'branch_code'    => $request->branch_code ?? 'VCEC-B' . rand(100, 999),
            'contact_person' => $request->contact_person,
            'phone'          => $request->phone,
            'email'          => strtolower(trim($request->email)),
            'password'       => $request->password,
            'address'        => $request->address,
            'city'           => $request->city,
            'state'          => $request->state,
            'permissions'    => json_encode($permissions),
            'status'         => $request->has('status') ? 1 : 0,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return redirect()->back()->with('success', 'Branch created successfully!');
    }

    /**
     * Admin: Update branch
     */
    public function adminUpdateBranch(Request $request)
    {
        $this->ensureBranchTables();

        $request->validate([
            'id'          => 'required',
            'branch_name' => 'required',
            'email'       => 'required',
            'password'    => 'required',
        ]);

        $permissions = $request->input('permissions', []);

        DB::table('app_program_branches')
            ->where('id', $request->id)
            ->update([
                'branch_name'    => $request->branch_name,
                'branch_code'    => $request->branch_code,
                'contact_person' => $request->contact_person,
                'phone'          => $request->phone,
                'email'          => strtolower(trim($request->email)),
                'password'       => $request->password,
                'address'        => $request->address,
                'city'           => $request->city,
                'state'          => $request->state,
                'permissions'    => json_encode($permissions),
                'status'         => $request->has('status') ? 1 : 0,
                'updated_at'     => now(),
            ]);

        return redirect()->back()->with('success', 'Branch updated successfully!');
    }

    /**
     * Admin: Delete branch
     */
    public function adminDeleteBranch(Request $request)
    {
        $this->ensureBranchTables();
        $id = $request->id;

        DB::table('app_program_branches')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Branch deleted successfully!');
    }

    /**
     * Admin: Toggle branch status
     */
    public function adminToggleBranchStatus(Request $request)
    {
        $this->ensureBranchTables();
        $branch = DB::table('app_program_branches')->where('id', $request->id)->first();
        if ($branch) {
            $newStatus = $branch->status == 1 ? 0 : 1;
            DB::table('app_program_branches')->where('id', $request->id)->update(['status' => $newStatus, 'updated_at' => now()]);
            return response()->json(['status' => 'success', 'new_status' => $newStatus]);
        }
        return response()->json(['status' => 'error'], 404);
    }

    /**
     * Admin: Branch Analytics & Insights
     */
    public function branchAnalytics($id)
    {
        $this->ensureBranchTables();
        $adminlogin = $this->getAdminLogin();
        $branch = DB::table('app_program_branches')->where('id', $id)->first();
        if (!$branch) {
            return redirect('admin/branches')->with('error', 'Branch not found.');
        }

        // Students admitted under this branch
        $students = DB::table('app_program_enquiries')
            ->where('branch_id', $id)
            ->where(function ($q) {
                $q->where('is_admission', 1)
                  ->orWhere('direct_admission', 1)
                  ->orWhere('admission_status', 1);
            })
            ->where(function ($q) {
                $q->where('delete_status', 0)->orWhereNull('delete_status');
            })
            ->orderBy('id', 'desc')
            ->get();

        // Enquiries recorded under this branch
        $enquiries = DB::table('app_program_enquiries')
            ->where('branch_id', $id)
            ->where(function ($q) {
                $q->whereNull('is_admission')->orWhere('is_admission', 0);
            })
            ->where(function ($q) {
                $q->where('delete_status', 0)->orWhereNull('delete_status');
            })
            ->orderBy('id', 'desc')
            ->get();

        // Fees collected under this branch
        $fees = DB::table('app_program_affiliate_fee')
            ->leftJoin('app_program_enquiries', 'app_program_enquiries.id', '=', 'app_program_affiliate_fee.student_id')
            ->where('app_program_affiliate_fee.branch_id', $id)
            ->select('app_program_affiliate_fee.*', 'app_program_enquiries.name as student_name', 'app_program_enquiries.roll_no', 'app_program_enquiries.phone', 'app_program_enquiries.standard')
            ->orderBy('app_program_affiliate_fee.id', 'desc')
            ->get();

        $total_fee_collected = $fees->where('paid_status', 'Paid')->sum('submited_fee');

        // Today's attendance in this branch
        $today = date('Y-m-d');
        $today_attendance_count = DB::table('app_program_present_student')
            ->where('branch_id', $id)
            ->where('attendance_date', $today)
            ->where('attendance_value', 'Present')
            ->count();

        return view('Admin.branch_analytics', compact('branch', 'students', 'enquiries', 'fees', 'total_fee_collected', 'today_attendance_count', 'adminlogin'));
    }

    /*
    |--------------------------------------------------------------------------
    | Branch Portal Authentication & Panel
    |--------------------------------------------------------------------------
    */

    /**
     * Branch Login View
     */
    public function branchLoginForm()
    {
        $this->ensureBranchTables();
        if (session()->has('branch_login')) {
            return redirect('/branch/dashboard');
        }
        return view('Branch.login');
    }

    /**
     * Branch Login Post
     */
    public function branchLoginPost(Request $request)
    {
        $this->ensureBranchTables();

        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $email    = strtolower(trim($request->email));
        $password = trim($request->password);

        $branch = DB::table('app_program_branches')
            ->where('email', $email)
            ->where('password', $password)
            ->first();

        if (!$branch) {
            return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
        }

        if ($branch->status != 1) {
            return redirect()->back()->withInput()->with('error', 'Your branch account is currently inactive. Please contact the administrator.');
        }

        // Store branch in session
        session(['branch_login' => $branch]);

        return redirect('/branch/dashboard')->with('success', 'Welcome to ' . $branch->branch_name . ' Portal');
    }

    /**
     * Branch Direct Login from Admin
     */
    public function branchDirectLogin($id)
    {
        $this->ensureBranchTables();
        $branch = DB::table('app_program_branches')->where('id', $id)->first();
        if ($branch) {
            session(['branch_login' => $branch]);
            return redirect('/branch/dashboard')->with('success', 'Logged in as ' . $branch->branch_name);
        }
        return redirect()->back()->with('error', 'Branch not found.');
    }

    /**
     * Branch Logout
     */
    public function branchLogout()
    {
        session()->forget('branch_login');
        return redirect('/branch/login')->with('success', 'Logged out successfully.');
    }

    /**
     * Helper: Check if active branch session has a specific module permission
     */
    protected function branchHasPermission($branch, $module)
    {
        $permissions = !empty($branch->permissions) ? json_decode($branch->permissions, true) : [];
        if (!is_array($permissions)) {
            $permissions = [];
        }
        return in_array($module, $permissions);
    }

    /**
     * Branch Dashboard
     */
    public function branchDashboard()
    {
        $this->ensureBranchTables();
        $branch = session('branch_login');
        if (!$branch) {
            return redirect('/branch/login');
        }

        // Refresh branch object from DB
        $branch = DB::table('app_program_branches')->where('id', $branch->id)->first();
        if (!$branch || $branch->status != 1) {
            session()->forget('branch_login');
            return redirect('/branch/login')->with('error', 'Branch account inactive.');
        }
        session(['branch_login' => $branch]);

        $permissions = !empty($branch->permissions) ? json_decode($branch->permissions, true) : [];

        // STRICT DATA ISOLATION: All counts where branch_id = $branch->id
        $totalStudents = DB::table('app_program_enquiries')
            ->where('branch_id', $branch->id)
            ->where('is_admission', 1)
            ->where('delete_status', 0)
            ->count();

        $totalEnquiries = DB::table('app_program_enquiries')
            ->where('branch_id', $branch->id)
            ->where(function($q) {
                $q->whereNull('is_admission')->orWhere('is_admission', 0);
            })
            ->count();

        $todayAttendance = DB::table('app_program_present_student')
            ->where('branch_id', $branch->id)
            ->where('attendance_date', date('Y-m-d'))
            ->where('attendance_value', 'Present')
            ->count();

        $totalFees = DB::table('app_program_affiliate_fee')
            ->where('branch_id', $branch->id)
            ->sum('submited_fee');

        $recentAdmissions = DB::table('app_program_enquiries')
            ->where('branch_id', $branch->id)
            ->where('is_admission', 1)
            ->where('delete_status', 0)
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        return view('Branch.dashboard', compact(
            'branch',
            'permissions',
            'totalStudents',
            'totalEnquiries',
            'todayAttendance',
            'totalFees',
            'recentAdmissions'
        ));
    }

    /**
     * Branch Admission / Student Management
     */
    public function branchAdmission(Request $request)
    {
        $this->ensureBranchTables();
        $branch = session('branch_login');
        if (!$branch) return redirect('/branch/login');

        if (!$this->branchHasPermission($branch, 'student_admission')) {
            return redirect('/branch/dashboard')->with('error', 'You do not have permission to access Student Admission.');
        }

        $affiliate_id = $branch->affiliate_id ?? 1487;

        // Fetch classes, sections, sessions
        $classes  = DB::table('app_program_student_class')->where('affiliate_id', $affiliate_id)->get();
        $sections = DB::table('app_program_student_section')->where('affiliate_id', $affiliate_id)->get();
        $sessions = DB::table('app_program_student_session')->where('affiliate_id', $affiliate_id)->get();
        $courses  = DB::table('app_program_affliliate_course_listing')->where('active', 1)->get();

        // STRICT ISOLATION: Students where branch_id = $branch->id
        $students = DB::table('app_program_enquiries')
            ->where('branch_id', $branch->id)
            ->where(function ($q) {
                $q->where('is_admission', 1)
                  ->orWhere('direct_admission', 1)
                  ->orWhere('admission_status', 1)
                  ->orWhereIn(DB::raw('UPPER(COALESCE(status, "DONE"))'), ['DONE', 'DONE ', 'ACTIVE', 'COMPLETED']);
            })
            ->where(function ($q) {
                $q->where('delete_status', 0)->orWhereNull('delete_status');
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('Branch.admission', compact('branch', 'classes', 'sections', 'sessions', 'courses', 'students'));
    }

    /**
     * Branch Store Student Admission
     */
    public function branchStoreAdmission(Request $request)
    {
        $this->ensureBranchTables();
        $branch = session('branch_login');
        if (!$branch) return redirect('/branch/login');

        if (!$this->branchHasPermission($branch, 'student_admission')) {
            return redirect('/branch/dashboard')->with('error', 'Unauthorized.');
        }

        $affiliate_id = $branch->affiliate_id ?? 1487;

        $admission_no = $request->admission_no ?: ('VCEC' . $branch->id . date('ymd') . rand(10, 99));

        DB::table('app_program_enquiries')->insert([
            'affiliate_id'      => $affiliate_id,
            'branch_id'         => $branch->id, // STRICT ISOLATION!
            'name'              => $request->name,
            'l_name'            => $request->l_name,
            'phone'             => $request->phone,
            'email'             => $request->email,
            'standard'          => $request->standard,
            'section'           => $request->section,
            'session_name'      => $request->session_name,
            'admission_no'      => $admission_no,
            'roll_no'           => $request->roll_no,
            'father_name'       => $request->father_name,
            'father_phone'      => $request->father_phone,
            'mother_name'       => $request->mother_name,
            'address'           => $request->address,
            'city'              => $request->city ?? $branch->city,
            'state'             => $request->state ?? $branch->state,
            'gender'            => $request->gender,
            'category'          => $request->category,
            'dob'               => $request->dob,
            'admission_date'    => $request->admission_date ?? date('Y-m-d'),
            'total_fee'         => $request->total_fee ?? 0,
            'discount'          => $request->discount ?? 0,
            'g_total_fee'       => $request->g_total_fee ?? ($request->total_fee ?? 0),
            'is_admission'      => 1,
            'admission_status'  => 1,
            'direct_admission'  => 1,
            'status'            => 'DONE',
            'delete_status'     => 0,
            'upgrade_status'    => 0,
            'course_status'     => 0,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        return redirect()->back()->with('success', 'Student admitted successfully to ' . $branch->branch_name . '!');
    }

    /**
     * Branch Fee Collection
     */
    public function branchFee(Request $request)
    {
        $this->ensureBranchTables();
        $branch = session('branch_login');
        if (!$branch) return redirect('/branch/login');

        if (!$this->branchHasPermission($branch, 'fee_collection')) {
            return redirect('/branch/dashboard')->with('error', 'You do not have permission to access Fee Collection.');
        }

        // STRICT ISOLATION: Only students of this branch
        $students = DB::table('app_program_enquiries')
            ->where('branch_id', $branch->id)
            ->where(function ($q) {
                $q->where('is_admission', 1)
                  ->orWhere('direct_admission', 1)
                  ->orWhere('admission_status', 1)
                  ->orWhereIn(DB::raw('UPPER(COALESCE(status, "DONE"))'), ['DONE', 'DONE ', 'ACTIVE', 'COMPLETED']);
            })
            ->where(function ($q) {
                $q->where('delete_status', 0)->orWhereNull('delete_status');
            })
            ->orderBy('name', 'asc')
            ->get();

        foreach ($students as $stu) {
            $paid = DB::table('app_program_affiliate_fee')
                ->where('student_id', $stu->id)
                ->where('paid_status', 'Paid')
                ->sum('submited_fee');
            $stu->paid_fee = $paid ?? 0;
            $stu->due_fee = max(0, ($stu->total_fee ?? 0) - $stu->paid_fee);
        }

        $feeRecords = DB::table('app_program_affiliate_fee')
            ->where('app_program_affiliate_fee.branch_id', $branch->id)
            ->leftJoin('app_program_enquiries', 'app_program_affiliate_fee.student_id', '=', 'app_program_enquiries.id')
            ->select('app_program_affiliate_fee.*', 'app_program_enquiries.name as student_name', 'app_program_enquiries.admission_no', 'app_program_enquiries.standard')
            ->orderBy('app_program_affiliate_fee.id', 'desc')
            ->get();

        $totalFeeBranch = $students->sum('total_fee');
        $collectedFeeBranch = $feeRecords->where('paid_status', 'Paid')->sum('submited_fee');
        $dueFeeBranch = max(0, $totalFeeBranch - $collectedFeeBranch);

        return view('Branch.schedule_fee', compact('branch', 'students', 'feeRecords', 'totalFeeBranch', 'collectedFeeBranch', 'dueFeeBranch'));
    }

    /**
     * Branch Submit Fee
     */
    public function branchStoreFee(Request $request)
    {
        $this->ensureBranchTables();
        $branch = session('branch_login');
        if (!$branch) return redirect('/branch/login');

        if (!$this->branchHasPermission($branch, 'fee_collection')) {
            return redirect('/branch/dashboard')->with('error', 'Unauthorized.');
        }

        $request->validate([
            'student_id'   => 'required',
            'submited_fee' => 'required|numeric',
        ]);

        $affiliate_id = $branch->affiliate_id ?? 1487;

        DB::table('app_program_affiliate_fee')->insert([
            'affiliate_id' => $affiliate_id,
            'branch_id'    => $branch->id, // STRICT ISOLATION!
            'student_id'   => $request->student_id,
            'submited_fee' => $request->submited_fee,
            'paid_status'  => 'Paid',
            'date'         => $request->date ?? date('Y-m-d'),
            'payment_mode' => $request->payment_mode ?? 'Cash',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return redirect()->back()->with('success', 'Fee collected successfully!');
    }

    /**
     * Branch Attendance
     */
    public function branchAttendance(Request $request)
    {
        $this->ensureBranchTables();
        $branch = session('branch_login');
        if (!$branch) return redirect('/branch/login');

        if (!$this->branchHasPermission($branch, 'attendance')) {
            return redirect('/branch/dashboard')->with('error', 'You do not have permission to access Attendance.');
        }

        $date = $request->date ?: date('Y-m-d');

        // STRICT ISOLATION: Only students of this branch
        $students = DB::table('app_program_enquiries')
            ->where('branch_id', $branch->id)
            ->where(function ($q) {
                $q->where('is_admission', 1)
                  ->orWhere('direct_admission', 1)
                  ->orWhere('admission_status', 1)
                  ->orWhereIn(DB::raw('UPPER(COALESCE(status, "DONE"))'), ['DONE', 'DONE ', 'ACTIVE', 'COMPLETED']);
            })
            ->where(function ($q) {
                $q->where('delete_status', 0)->orWhereNull('delete_status');
            })
            ->orderBy('name', 'asc')
            ->get();

        // Existing attendance for selected date
        $existing = DB::table('app_program_present_student')
            ->where('branch_id', $branch->id)
            ->where('attendance_date', $date)
            ->pluck('attendance_value', 'student_id')
            ->toArray();

        return view('Branch.mark-attendance', compact('branch', 'students', 'date', 'existing'));
    }

    /**
     * Branch Save Attendance
     */
    public function branchStoreAttendance(Request $request)
    {
        $this->ensureBranchTables();
        $branch = session('branch_login');
        if (!$branch) return redirect('/branch/login');

        if (!$this->branchHasPermission($branch, 'attendance')) {
            return redirect('/branch/dashboard')->with('error', 'Unauthorized.');
        }

        $date         = $request->attendance_date ?: date('Y-m-d');
        $attendance   = $request->input('attendance', []);
        $affiliate_id = $branch->affiliate_id ?? 1487;

        foreach ($attendance as $studentId => $status) {
            DB::table('app_program_present_student')->updateOrInsert(
                [
                    'branch_id'       => $branch->id,
                    'student_id'      => $studentId,
                    'attendance_date' => $date,
                ],
                [
                    'affiliate_id'     => $affiliate_id,
                    'attendance_value' => $status,
                    'updated_at'       => now(),
                ]
            );
        }

        return redirect()->back()->with('success', 'Attendance marked successfully for date: ' . $date);
    }

    /**
     * Branch Front Office / Admission Enquiry
     */
    public function branchEnquiries(Request $request)
    {
        $this->ensureBranchTables();
        $branch = session('branch_login');
        if (!$branch) return redirect('/branch/login');

        if (!$this->branchHasPermission($branch, 'front_office')) {
            return redirect('/branch/dashboard')->with('error', 'You do not have permission to access Front Office.');
        }

        // STRICT ISOLATION: Only enquiries where branch_id = $branch->id
        $enquiries = DB::table('app_program_enquiries')
            ->where('branch_id', $branch->id)
            ->where(function($q) {
                $q->whereNull('is_admission')->orWhere('is_admission', 0);
            })
            ->where('delete_status', 0)
            ->orderBy('id', 'desc')
            ->get();

        return view('Branch.enquiry', compact('branch', 'enquiries'));
    }

    /**
     * Branch Store Enquiry
     */
    public function branchStoreEnquiry(Request $request)
    {
        $this->ensureBranchTables();
        $branch = session('branch_login');
        if (!$branch) return redirect('/branch/login');

        $affiliate_id = $branch->affiliate_id ?? 1487;

        DB::table('app_program_enquiries')->insert([
            'affiliate_id'     => $affiliate_id,
            'branch_id'        => $branch->id, // STRICT ISOLATION!
            'name'             => $request->name,
            'phone'            => $request->phone,
            'email'            => $request->email,
            'standard'         => $request->standard,
            'source'           => $request->source,
            'enquiry_date'     => $request->enquiry_date ?? date('Y-m-d'),
            'message'          => $request->message,
            'is_admission'     => 0,
            'admission_status' => 0,
            'delete_status'    => 0,
            'status'           => 'Active',
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        return redirect()->back()->with('success', 'Enquiry added successfully!');
    }
}

