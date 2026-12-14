<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DB;
use Carbon\Carbon;

class TeacherController extends Controller
{
    
    public function all_teacher_api(Request $request){
        $affiliate_id = $request->affiliate_id;
        $search = $request->search;
        $staff_group = $request->staff_group ?? $request->group ?? $request->group_name;
        $standard = $request->standard ?? $request->class;

        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('app_program_admin_teacher')) {
                \Illuminate\Support\Facades\Schema::table('app_program_admin_teacher', function (\Illuminate\Database\Schema\Blueprint $table) {
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_admin_teacher', 'staff_group')) {
                        $table->string('staff_group')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_admin_teacher', 'standard')) {
                        $table->string('standard')->nullable();
                    }
                });
            }
        } catch (\Exception $e) {}

        $hasGroup = \Illuminate\Support\Facades\Schema::hasColumn('app_program_admin_teacher', 'staff_group');
        $hasStandard = \Illuminate\Support\Facades\Schema::hasColumn('app_program_admin_teacher', 'standard');

        $query = DB::table('app_program_admin_teacher')
            ->where('affiliate_id', '=', $affiliate_id);

        // Apply filters
        if (!empty($search) && ($search != 'undefined')) {
            $query->where(function($q) use ($search, $hasGroup, $hasStandard) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('role', 'like', '%' . $search . '%');
                if ($hasGroup) {
                    $q->orWhere('staff_group', 'like', '%' . $search . '%');
                }
                if ($hasStandard) {
                    $q->orWhere('standard', 'like', '%' . $search . '%');
                }
            });
        }

        if (!empty($staff_group) && $staff_group != 'Select' && $hasGroup) {
            $query->where('staff_group', $staff_group);
        }
        if (!empty($standard) && $standard != 'Select' && $hasStandard) {
            $query->where('standard', $standard);
        }
        
        $teachers = $query->orderBy('id', 'desc')->get();
        
         return response()->json([
        'data' => $teachers,
        'success' => 'success'
    ]);
    
    }
    
 public function add_admin_teacher(Request $request)
    {
        $email = $request->email;
        
        $existing_data = DB::table('app_program_admin_teacher')->where('email', $email)->first();
        
        if ($existing_data) {
            return response()->json([
                'data' => '1',
                'success' => '2'
            ]);
        } else {
            $data = array();
            
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('app_program_admin_teacher')) {
                    \Illuminate\Support\Facades\Schema::table('app_program_admin_teacher', function (\Illuminate\Database\Schema\Blueprint $table) {
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_admin_teacher', 'staff_group')) {
                            $table->string('staff_group')->nullable();
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_admin_teacher', 'standard')) {
                            $table->string('standard')->nullable();
                        }
                    });
                }
            } catch (\Exception $e) {}

            $data['name'] = $request->name;
            $data['email'] = $request->email;
            $data['phone'] = $request->phone;
            $data['role'] = $request->role;
            $data['staff_group'] = $request->staff_group ?? $request->group_name;
            $data['standard'] = $request->standard ?? $request->class;
            
            // New salary parameters mapping
            $data['employment_type'] = $request->employment_type;
            if ($request->employment_type === 'Full Time') {
                $data['full_time_salary'] = $request->full_time_salary ?? 0.00;
                $data['lecture_salary'] = 0.00;
            } else {
                $data['lecture_salary'] = $request->lecture_salary ?? 0.00;
                $data['full_time_salary'] = 0.00;
            }

            $data['password'] = $request->password;
            $data['affiliate_id'] = $request->affiliate_id;
            
            // Handle Profile Photo Upload
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                
                // Move file to public/storage/students directory
                $file->move(public_path('storage/students'), $filename);
                
                // Save filename in database
                $data['photo'] = $filename;
            } else {
                $data['photo'] = null;
            }
            // Map active sidebar module permissions
            $modulePermissions = [
                'front_office',
                'student_info',
                'fee_collection',
                'attendance',
                'examination',
                'marksheets',
                'income',
                'expenses',
                'hr_manager',
                'library',
                'website_manage',
                'communicate',
            ];

            foreach ($modulePermissions as $module) {
                $data[$module] = ($request->has($module) && ($request->input($module) == '1' || $request->input($module) === 'on')) ? '1' : '0';
            }
           
            $signup = DB::table('app_program_admin_teacher')->insert($data);
            
            return response()->json([
                'data' => '1',
                'success' => '1'
            ]); 
        }
    }
    
    
   public function edit_teacher(Request $request)
    {
        $id = $request->id;
        
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('app_program_admin_teacher')) {
                \Illuminate\Support\Facades\Schema::table('app_program_admin_teacher', function (\Illuminate\Database\Schema\Blueprint $table) {
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_admin_teacher', 'staff_group')) {
                        $table->string('staff_group')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('app_program_admin_teacher', 'standard')) {
                        $table->string('standard')->nullable();
                    }
                });
            }
        } catch (\Exception $e) {}

        $data = array();
        $data['name'] = $request->name;
        $data['email'] = $request->email;
        $data['phone'] = $request->phone;
        $data['role'] = $request->role;
        if ($request->has('staff_group')) {
            $data['staff_group'] = $request->staff_group;
        }
        if ($request->has('standard')) {
            $data['standard'] = $request->standard;
        }

        // New salary parameters mapping during update
        $data['employment_type'] = $request->employment_type;
        if ($request->employment_type === 'Full Time') {
            $data['full_time_salary'] = $request->full_time_salary ?? 0.00;
            $data['lecture_salary'] = 0.00;
        } else {
            $data['lecture_salary'] = $request->lecture_salary ?? 0.00;
            $data['full_time_salary'] = 0.00;
        }

        // Handle Profile Photo Upload / Update
        if ($request->hasFile('photo')) {
            $teacher = DB::table('app_program_admin_teacher')->where('id', $id)->first();
            if ($teacher && !empty($teacher->photo)) {
                $oldPath = public_path('storage/students/' . $teacher->photo);
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $file = $request->file('photo');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Move new file to public/storage/students directory
            $file->move(public_path('storage/students'), $filename);
            
            // Update photo column in database array
            $data['photo'] = $filename;
        }

        // Update module permissions if passed from form
        if ($request->has('has_module_permissions')) {
            $modulePermissions = [
                'front_office',
                'student_info',
                'fee_collection',
                'attendance',
                'examination',
                'marksheets',
                'income',
                'expenses',
                'hr_manager',
                'library',
                'website_manage',
                'communicate',
            ];

            foreach ($modulePermissions as $module) {
                $data[$module] = ($request->has($module) && ($request->input($module) == '1' || $request->input($module) === 'on')) ? '1' : '0';
            }
        }

        $update = DB::table('app_program_admin_teacher')->where('id', $id)->update($data);
       
        return response()->json([
            'data' => '1',
            'success' => 'success'
        ]);
    }
    
    
    

    
    
    public function change_teacher_password(Request $request){
        
        
        $id=$request->id;
        
         $data=array();
            
            $data['password'] =$request->password;
            
          
               $update = DB::table('app_program_admin_teacher')->where('id',$id)->update($data);
               
            return response()->json([
            'data' => '1',
            'success' => 'success'
            ]); 
            
            
    }
    
    public function delete_teacher(Request $request){
        
        
        $id=$request->id;
           $update = DB::table('app_program_admin_teacher')->where('id',$id)->delete();
               
            return response()->json([
            'data' => '1',
            'success' => 'success'
            ]); 
    }
    public function teacher_status(Request $request){
        
        
        $status=$request->status;
        $id=$request->id;
        
        $update=DB::table('app_program_admin_teacher')->where('id', $id)->update(['status'=>$status]);
         return response()->json([
            'data' => '1',
            'success' => '1'
            ]); 
    }
    
    public function teacher_login(Request $request) {
        $email = trim($request->email);  
        $password = trim($request->password);

        $login = DB::table('app_program_admin_teacher')
            ->where('email', '=', $email)
            ->where(function($query) use ($password) {
                $query->where('password', '=', $password)
                      ->orWhere('password', '=', md5($password));
            })
            ->where('status', '=', '1')
            ->first();

        if (is_null($login)) {
            return response()->json([
                'success' => '0',
                'message' => 'Invalid email or password.'
            ]);
        } else {
            $facheck = DB::table('app_program_admin_teacher')
                ->where('id', '=', $login->id)
                ->where('two_fa', '=', '1')
                ->first();
            
            if (empty($facheck)) {
                $data = DB::table('app_program_admin_teacher')
                    ->where('id', '=', $login->id)
                    ->get();

                session()->put('teacher_login', $data);
                session()->save();

                return response()->json([
                    'data' => $data,
                    'success' => '1',
                    'message' => 'Login successful.'
                ]);
            } else {
                // send otp fa 
                $partner_details = DB::table('app_program_affiliate_account')->where('id', $login->affiliate_id)->first();
               
                $number = $partner_details->contact ?? '';
                
                date_default_timezone_set("Asia/Kolkata");
                $timestamp = date("Y-m-d H:i:s");
                
                $otp = rand(100000, 999999);
                if (!empty($number)) {
                    DB::DELETE("Delete from app_program_otp where contact='$number'");
                    DB::INSERT("INSERT INTO app_program_otp(contact, otp ,created_at) VALUES ('$number','$otp','$timestamp')");
                    
                    $curl = curl_init();

                    curl_setopt_array($curl, [
                        CURLOPT_URL => "https://api.msg91.com/api/v5/otp?template_id=628746921b906b40242128e5&mobile=+91$number&authkey=377178A6M4kK8pCUD6284bf39P1&otp=$otp",
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => "",
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 30,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => "GET",
                        CURLOPT_POSTFIELDS => "",
                        CURLOPT_HTTPHEADER => [
                            "Content-Type: application/json"
                        ],
                    ]);

                    $response = curl_exec($curl);
                    curl_close($curl);
                }
                
                return response()->json([
                    'data' => $number,  
                    'success' => '2'
                ]);
            }
        }
    }
   
    public function two_fa_login(Request $request){
        $email = trim($request->email);
        $password = trim($request->password);
        
        $login = DB::table('app_program_admin_teacher')
            ->where('email', '=', $email)
            ->where(function($query) use ($password) {
                $query->where('password', '=', $password)
                      ->orWhere('password', '=', md5($password));
            })
            ->where('status', '=', '1')
            ->first();

        if (!$login) {
            return response()->json([
                'success' => '0',
                'message' => 'Staff account not found or inactive.'
            ]);
        }

        $data = DB::table('app_program_admin_teacher')
            ->where('id', '=', $login->id)
            ->get();

        session()->put('teacher_login', $data);
        session()->save();

        return response()->json([
            'data' => $data,
            'success' => '1',
            'message' => 'Login successful.'
        ]);
    }
    
  public function teacher_logout(Request $request){
  
   
    // Alternatively, if you only want to clear specific session data, you can use:
    $request->session()->forget('teacher_login');
    

    // Redirect to the admin login page
    return redirect('staff/login');
}


public function teacher_access_module($id){
    

    
    $details = DB::table('app_program_admin_teacher')->where('id',$id)->first();
    
    return view('Admin.teacher.teacher-access-module',compact('details'));
}

public function teacher_module_status(Request $request){
    $id = $request->id;

    if ($request->has('bulk_action')) {
        $status = ($request->status == '1' || $request->status === 1) ? '1' : '0';
        $modulePermissions = [
            'front_office',
            'student_info',
            'fee_collection',
            'attendance',
            'examination',
            'marksheets',
            'income',
            'expenses',
            'hr_manager',
            'library',
            'website_manage',
            'communicate',
        ];

        $updates = [];
        foreach ($modulePermissions as $module) {
            $updates[$module] = $status;
        }

        DB::table('app_program_admin_teacher')->where('id', $id)->update($updates);

        return response()->json([
            'data' => '1',
            'success' => '1',
            'message' => $status == '1' ? 'All module permissions granted' : 'All module permissions revoked'
        ]);
    }

    $status = $request->status;
    $column_name = $request->column_name;
    
    $update = DB::table('app_program_admin_teacher')->where('id', $id)->update([$column_name => $status]);
    
    return response()->json([
        'data' => '1',
        'success' => '1'
    ]);
}

public function student_details($id){
    
   
    $student_detail=DB::table('app_program_enquiries')->where('id',$id)->first();
     
$fee_details=DB::table('app_program_affiliate_fee')
->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_fee.student_id')
   ->select('app_program_affiliate_fee.*','app_program_enquiries.name','app_program_enquiries.roll_no','app_program_enquiries.admission_no')
   ->where('app_program_affiliate_fee.student_id',$id)
   ->where('app_program_affiliate_fee.paid_status','=','Paid')
   ->orderBy('id', 'desc')->get();
$attendance = DB::table('app_program_present_student')->where('student_id',$id)->orderBy('id', 'desc')->get();
$certificates=DB::table('app_program_affiliate_student_certificate')
->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_student_certificate.student_id')
   ->select('app_program_affiliate_student_certificate.*','app_program_enquiries.name','app_program_enquiries.section','app_program_enquiries.standard')
   ->where('app_program_affiliate_student_certificate.student_id',$id)->orderBy('id', 'desc')->get();


    return view('Admin.teacher.student-detail',compact('student_detail','fee_details','attendance','certificates','id'));
}


public function import_inventory(Request $request)
{
    $affiliate_id = $request->affiliate_id; // Will still pass or can be static if needed

    if ($request->hasFile('file_import')) {
        $file = $request->file('file_import');

        // Generate unique file name
        $name = uniqid() . '.' . $file->getClientOriginalExtension();

        // Save uploaded file
        $file->move(public_path('storage/csv'), $name);
        $path = public_path("storage/csv/$name");

        if (!file_exists($path)) {
            return response()->json(['data' => '0', 'error' => 'File not found after upload']);
        }

        // Open CSV
        $csvFile = fopen($path, 'r');
        $headers = fgetcsv($csvFile); // skip header row

        DB::beginTransaction();
        try {
            while (($line = fgetcsv($csvFile)) !== false) {
                
                // Index 0: Timestamp (Ignored)

                // Index 1: Student Full Name -> Split into First Name & Last Name
                $full_name      = trim($line[1] ?? '');
                $name_parts     = explode(' ', $full_name, 2);
                $name           = $name_parts[0] ?? null; 
                $l_name         = $name_parts[1] ?? null; 

                // Index 2: Student Gender
                $gender         = trim($line[2] ?? null);
                
                // Index 3: Student Date of Birth
                $dob_date = null;
                if (!empty($line[3])) {
                    foreach (['m/d/Y', 'd-m-Y', 'd/m/Y', 'Y-m-d', 'm-d-Y'] as $format) {
                        try {
                            $dob_date = \Carbon\Carbon::createFromFormat($format, trim($line[3]))->format('Y-m-d');
                            break;
                        } catch (\Exception $e) {}
                    }
                }

                // Index 4: Email Id
                $email          = trim($line[4] ?? null);
                
                // Index 5: Standard
                $standard       = trim($line[5] ?? null);
                
                // Index 6: Batch -> Mapped to Section
                $section        = trim($line[6] ?? null); 
                
                // Index 7: Address
                $address        = trim($line[7] ?? null);
                
                // Index 8: Percentage (Skipped)
                // Index 9: Passport Photo Link (Skipped)
                
                // Index 10: School Student Code -> Admission No
                $admission_no   = trim($line[10] ?? null); 
                
                // Index 11: Father's Name
                $father_name    = trim($line[11] ?? null);
                
                // Index 12: Father's Phone Number
                $father_phone   = trim($line[12] ?? null);
                
                // Index 13: Mother's Name
                $mother_name    = trim($line[13] ?? null);
                
                // Index 14: Mother's Phone Number
                $mother_phone   = trim($line[14] ?? null);

                // Unused defaults
                $roll_no = $total_fee = $login_email = $login_password = $admission_date = null;
                $phone   = $father_phone; 

                if (!empty($name)) {
                    DB::table('app_program_enquiries')->insert([
                        'affiliate_id'   => $affiliate_id,
                        'admission_no'   => $admission_no,
                        'roll_no'        => $roll_no,
                        'section'        => $section,
                        'standard'       => $standard,
                        'name'           => $name,
                        'l_name'         => $l_name ?? '',
                        'address'        => $address,
                        'email'          => $email,
                        'phone'          => $phone ?? $father_phone,
                        'father_phone'   => $father_phone,
                        'mother_phone'   => $mother_phone,
                        'login_email'    => $login_email,
                        'login_password' => $login_password,
                        'gender'         => $gender,
                        'father_name'    => $father_name,
                        'mother_name'    => $mother_name,
                        'admission_date' => $admission_date,
                        'total_fee'      => $total_fee,
                        'dob'            => $dob_date,
                        'is_admission'   => '1',
                        'status'         => 'DONE',
                        'delete_status'  => '0',
                    ]);
                }
            }
            fclose($csvFile);
            DB::commit();

            return response()->json(['data' => '1', 'success' => 'success']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['data' => '0', 'error' => $e->getMessage()]);
        }
    }

    return response()->json(['data' => '0', 'error' => 'No file uploaded']);
}




public function enquiry_import_inventory(Request $request)
{
    $affiliate_id = $request->affiliate_id;

    if ($request->hasFile('file_import')) {
        $file = $request->file('file_import');

        // ✅ Fix variable name
        $fileName = uniqid() . '.' . $file->getClientOriginalExtension();

        $file->move(public_path('storage/csv'), $fileName);
        $path = public_path("storage/csv/$fileName");

        if (!file_exists($path)) {
            return response()->json(['data' => '0', 'error' => 'File not found']);
        }

        $csvFile = fopen($path, 'r');
        if (!$csvFile) {
            return response()->json(['data' => '0', 'error' => 'Unable to open file']);
        }

        fgetcsv($csvFile); // skip header

        DB::beginTransaction();

        try {
            while (($line = fgetcsv($csvFile)) !== false) {

                $name     = $line[1] ?? null;
                $email    = $line[2] ?? null;
                $phone    = $line[3] ?? null;
                $standard = $line[4] ?? null;

                // ✅ FIXED CALL
                $enquiry_date = $this->parseDate($line[5] ?? null);
                $follow_date  = $this->parseDate($line[6] ?? null);

                $source  = $line[7] ?? null;
                $address = $line[8] ?? null;
                $message = $line[9] ?? null;

                if (!empty($name)) {
                    DB::table('app_program_enquiries')->insert([
                        'affiliate_id' => $affiliate_id,
                        'standard'     => $standard,
                        'name'         => $name,
                        'address'      => $address,
                        'email'        => $email,
                        'phone'        => $phone,
                        'enquiry_date' => $enquiry_date,
                        'follow_date'  => $follow_date,
                        'source'       => $source,
                        'message'      => $message,
                    ]);
                }
            }

            fclose($csvFile);
            DB::commit();

            return response()->json(['data' => '1', 'success' => 'Import successful']);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'data' => '0',
                'error' => $e->getMessage(),
                'line'  => $e->getLine()
            ]);
        }
    }

    return response()->json(['data' => '0', 'error' => 'No file uploaded']);
}


private function parseDate($value)
{
    if (empty($value)) return null;

    $value = trim($value);

    // Remove hidden characters
    $value = preg_replace('/[^\d\-\/]/', '', $value);

    foreach (['d/m/Y', 'd-m-Y', 'd/m/y', 'd-m-y'] as $format) {
        try {
            $date = Carbon::createFromFormat($format, $value);

            // Fix 2-digit year
            if ($date->year < 100) {
                $date->year += 2000;
            }

            return $date->format('Y-m-d'); // DB format

        } catch (\Exception $e) {}
    }

    return null;
}



}