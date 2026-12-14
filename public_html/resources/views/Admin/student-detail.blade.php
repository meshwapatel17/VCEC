@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
$id = $id ?? 0;
$fee_details = $fee_details ?? collect();
$students = collect();
$plan = null;
$student_idcard = null;
$student_class = collect();
$student_section = collect();
$student_category = collect();
$total_admission = collect();
$issued_books = collect();
$customFields = collect();
$total_fee = 0;
$fee_due = 0;
$total_sbmited_fee = 0;
$present_student = 0;
$absent_student = 0;
$late_student = 0;
$halfday_student = 0;

$currentDateTime = \Carbon\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F');
$ongoingSeconds = $currentDateTime->format('s');
$firstLetter = strtoupper(substr($adminlogin->business_name ?? 'V', 0, 1));

try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_enquiries')) {
        $students = DB::table('app_program_enquiries')->where('is_admission', '=', '1')->where('admission_status', '=', '1')->where('affiliate_id', $adminlogin->id ?? 1487)->get();
        if ($id) {
            $total_admission = DB::table('app_program_enquiries')
                ->where('is_admission', '=', '1')
                ->where('status', '=', 'DONE')
                ->where('delete_status', '=', '0')
                ->where('id', $id)
                ->where('affiliate_id', $adminlogin->id ?? 1487)
                ->get();
            foreach ($total_admission as $total_fee_details) {
                $total_fee += is_numeric($total_fee_details->total_fee) ? $total_fee_details->total_fee : 0;
            }
        }
    }
} catch (\Exception $e) {}

try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_premuim')) {
        $plan = DB::table('app_program_premuim')->where('affiliate_id', $adminlogin->id ?? 1487)->first();
    }
} catch (\Exception $e) {}

try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_student_idcard')) {
        $student_idcard = DB::table('app_program_affiliate_student_idcard')->where('affiliate_id', $adminlogin->id ?? 1487)->first();
    }
} catch (\Exception $e) {}

try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_class')) {
        $student_class = DB::table('app_program_student_class')->where('affiliate_id', $adminlogin->id ?? 1487)->get();
    }
} catch (\Exception $e) {}

try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_section')) {
        $student_section = DB::table('app_program_student_section')->where('affiliate_id', $adminlogin->id ?? 1487)->get();
    }
} catch (\Exception $e) {}

try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_student_category')) {
        $student_category = DB::table('app_program_affiliate_student_category')->where('affiliate_id', $adminlogin->id ?? 1487)->get();
    }
} catch (\Exception $e) {}

try {
    if ($id && \Illuminate\Support\Facades\Schema::hasTable('app_program_issued_books') && \Illuminate\Support\Facades\Schema::hasTable('app_program_books') && \Illuminate\Support\Facades\Schema::hasTable('app_program_enquiries')) {
        $issued_books = DB::table('app_program_issued_books')
            ->join('app_program_enquiries', 'app_program_enquiries.id', 'app_program_issued_books.student_id')
            ->join('app_program_books', 'app_program_books.id', 'app_program_issued_books.book_id')
            ->select('app_program_issued_books.*', 'app_program_enquiries.name', 'app_program_enquiries.phone', 'app_program_enquiries.admission_no', 'app_program_enquiries.library_card_no', 'app_program_books.title', 'app_program_books.author', 'app_program_books.subject', 'app_program_books.isbn_no')
            ->where('app_program_issued_books.student_id', $id)
            ->get();
    }
} catch (\Exception $e) {}

if (is_iterable($fee_details)) {
    foreach ($fee_details as $data) {
        $total_sbmited_fee += is_numeric($data->submited_fee ?? 0) ? $data->submited_fee : 0;
    }
}
$fee_due = $total_fee - $total_sbmited_fee;

try {
    if ($id && \Illuminate\Support\Facades\Schema::hasTable('app_program_present_student') && \Illuminate\Support\Facades\Schema::hasTable('app_program_enquiries')) {
        $present_student = DB::table('app_program_present_student')
            ->join('app_program_enquiries', 'app_program_enquiries.id', 'app_program_present_student.student_id')
            ->select('app_program_present_student.*', 'app_program_enquiries.*')
            ->where('app_program_present_student.student_id', $id)
            ->where('app_program_present_student.attendance_value', '=', 'Present')
            ->count();

        $absent_student = DB::table('app_program_present_student')
            ->join('app_program_enquiries', 'app_program_enquiries.id', 'app_program_present_student.student_id')
            ->select('app_program_present_student.*', 'app_program_enquiries.*')
            ->where('app_program_present_student.student_id', $id)
            ->where('app_program_present_student.attendance_value', '=', 'Absent')
            ->count();

        $late_student = DB::table('app_program_present_student')
            ->join('app_program_enquiries', 'app_program_enquiries.id', 'app_program_present_student.student_id')
            ->select('app_program_present_student.*', 'app_program_enquiries.*')
            ->where('app_program_present_student.student_id', $id)
            ->where('app_program_present_student.attendance_value', '=', 'Late')
            ->count();

        $halfday_student = DB::table('app_program_present_student')
            ->join('app_program_enquiries', 'app_program_enquiries.id', 'app_program_present_student.student_id')
            ->select('app_program_present_student.*', 'app_program_enquiries.*')
            ->where('app_program_present_student.student_id', $id)
            ->where('app_program_present_student.attendance_value', '=', 'Half Day')
            ->count();
    }
} catch (\Exception $e) {}

try {
    if (\Illuminate\Support\Facades\Schema::hasTable('admission_form_field')) {
        $query = DB::table('admission_form_field as af');
        if (\Illuminate\Support\Facades\Schema::hasTable('admission_form_field_values')) {
            $query->leftJoin('admission_form_field_values as afv', function($join) use ($id) {
                $join->on('af.id', '=', 'afv.field_id');
                if ($id) {
                    $join->where('afv.admission_id', '=', $id);
                }
            });
            $query->select('af.*', 'afv.value');
        } else {
            $query->select('af.*');
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('admission_form_field', 'field_status')) {
            $query->where('af.field_status', '=', '1');
        }
        $customFields = $query->where('af.affiliate_id', $adminlogin->id ?? 1487)->get();
    }
} catch (\Exception $e) {}
@endphp
 <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>

    <style>
     @media only screen and (max-width: 600px) {
  .main_heading{
        display:none;
    }
}
      @media only screen and (max-width: 768px) {
     
        .dt-button{
           display:none !important;
       }
     
       
   }
   @media only screen and (min-width: 768px) {
     
           .mobile_excel{
         display:none !important;
     }
     
     .mobile_receipet{
         display:none;
     }
   
      }
       .dt-button{
        
        float:right;
    }
    .buttons-html5{
        
        background:unset;
        border:unset;
    }
    .dataTables_filter{
        margin-bottom:15px;
    }
#customers {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  /* border: 0px solid #ddd; */
  padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #6c757d;
  color: white;
}

   @media only screen and (max-width: 768px) {
     
        
       
   }
   @media only screen and (min-width: 768px) {
     
          
      }
      
      .form-control-sm {
    height: 30px !important;
}

a {
    color: #5a5c69;
    text-decoration: none;
    background-color: transparent;
}
a:hover{ 
    color: #5a5c69;
    text-decoration: none;
    background-color: transparent;
}

body{
    font-size:11px;
}

.nav-link{
    font-size:15px;
}

 .form-container {
     max-width:650px;
             border: 1px solid #ddd;
             padding: 30px;
         
             background: #fff;
         }
         .form-header img {
             max-width: 100%;
         }
         .form-header, .form-footer {
             text-align: center;
         }
         .form-section {
             margin-bottom: 20px;
         }
         .signature {
             border-bottom: 1px solid #000;
             width: 150px;
         }
   
   td input{
       font-size:11px !important;
   }
   .table td{
       padding:10px !important;
   }
   
             @media only screen and (max-width: 768px) {
     
        .admission_form_btn{
           display:none !important;
       }
     
       
   }
        @media only screen and (min-width: 968px) {
     
        .admission_form_btn_mob{
           display:none !important;
       }
        }
        
        .tab-content{
            padding:0px !important;
        }
</style>    
      <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->
<input type="hidden" id="affiliate_id" value="{{$adminlogin->id}}"/>
<input type="hidden" id="student_id" value="{{$id}}"/>
        

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
<body>
 <div class="card shadow mb-0  p-2">
     <section>
         <div class="container ">
             <div class="row">
                 
                 <div class="col-xl-2">
        
        <img src="{{$student_detail->photo ??  'https://via.placeholder.com/150'}}" class="card-img-top rounded-circle mt-3 mx-auto" alt="Student Image" style="width: 150px; height: 150px;">
      

                     
                 </div>
                  <div class="col-xl-7">
                                         
        <div class=" text-center mt-4">
            <div class="d-flex" style="gap:10px;">
<span class="label" style="font-size:16px;font-weight:800;">Name</span>
<span class="label-12"  style="font-size:16px;">:</span>
<span class="value"  style="font-size:16px;">{{ ucfirst($student_detail->name) }}</span>
</div>
            <div class="d-flex" style="gap:10px;">
<span class="label" style="font-size:16px;font-weight:800;">Admission No.</span>
<span class="label-12"  style="font-size:16px;">:</span>
<span class="value"  style="font-size:16px;">{{ ucfirst($student_detail->admission_no ?? '-') }}</span>
</div>
            <div class="d-flex" style="gap:10px;">
<span class="label" style="font-size:16px;font-weight:800;">Roll No.</span>
<span class="label-12"  style="font-size:16px;">:</span>
<span class="value"  style="font-size:16px;">{{ ucfirst($student_detail->roll_no  ?? '-') }}</span>
</div>
            <div class="d-flex" style="gap:10px;">
<span class="label" style="font-size:16px;font-weight:800;">Father Name</span>
<span class="label-12"  style="font-size:16px;">:</span>
<span class="value"  style="font-size:16px;">{{ ucfirst($student_detail->father_name  ?? '-') }}</span>
</div>
            <div class="d-flex" style="gap:10px;">
                @if($adminlogin->id == '2977') 
<span class="label" style="font-size:16px;font-weight:800;">Course</span>
@else
<span class="label" style="font-size:16px;font-weight:800;">Class</span>
@endif
<span class="label-12"  style="font-size:16px;">:</span>
<span class="value"  style="font-size:16px;">{{ ucfirst($student_detail->standard  ?? '-') }}</span>
</div>
            <div class="d-flex" style="gap:10px;">
                @if($adminlogin->id == '2977') 
<span class="label" style="font-size:16px;font-weight:800;">Batch</span>
@else
<span class="label" style="font-size:16px;font-weight:800;">Section</span>
@endif
<span class="label-12"  style="font-size:16px;">:</span>
<span class="value"  style="font-size:16px;">{{ ucfirst($student_detail->section  ?? '-') }}</span>
</div>
     
        </div>
                      
                      </div>
                       <div class="col-xl-3" style="text-align:end;">
                           
                           <a href="{{ url('print/admission-form/'.$id) }}" target="_blank" class="btn btn-sm btn-info admission_form_btn">Print Form</a>
                           <a href="{{ url('print/admission-form/'.$id) }}" target="_blank" class="btn btn-sm btn-info admission_form_btn_mob">Print Form</a>
                       </div>
             </div>
   

</div>
     </section>
    <section class="main mt-2" style="">
      <div class="col-xl-12">
    <div class="nav-align-top nav-tabs-shadow mb-6">
      <ul class="  nav nav-pills mb" role="tablist">
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-home" aria-controls="navs-top-home" aria-selected="true">View Details</button>
        </li>
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-profile" aria-controls="navs-top-profile" aria-selected="false" tabindex="-1">Fees</button>
        </li>
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-messages" aria-controls="navs-top-messages" aria-selected="false" tabindex="-1">Id Card</button>
        </li>
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-certificate" aria-controls="navs-top-certificate" aria-selected="false" tabindex="-1">Certificate</button>
        </li>
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-attendance" aria-controls="navs-top-attendance" aria-selected="false" tabindex="-1">Attendance</button>
        </li>
        
          @if($adminlogin->id == '1574')
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-books" aria-controls="navs-top-books" aria-selected="false" tabindex="-1">Books Issued</button>
        </li>
        @endif
      </ul><hr>
      <div class="tab-content">
        <div class="tab-pane fade show active" id="navs-top-home" role="tabpanel">
        
           <div class=" mb-4 mt-2">
                       <div class="contact_form p-4">
                           
                           <div class="row">
<div class="form-group col-md-4 mb-2">
<label class="form-label" >Name</label>
<input class="form-control"  type="text" name="name" value="{{$student_detail->name}}" readonly required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group col-md-4 mb-2">
<label class="form-label" >Admission No.</label>
<input class="form-control" type="text" name="admission_no" value="{{$student_detail->admission_no}}" readonly  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-4 mb-2">
<label class="form-label" >Roll No.</label>
<input class="form-control" type="text" name="roll_no" value="{{$student_detail->roll_no}}" readonly  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-4 mb-2">
    @if($adminlogin->id == '2977') 
<label class="form-label" >Course</label>
@else
<label class="form-label" >Class</label>
@endif
<input class="form-control" type="text" name="roll_no" value="{{$student_detail->standard}}" readonly  title="Number only" required placeholder=" "/>


</div>
<div class="form-group col-md-4 mb-2">
    @if($adminlogin->id == '2977') 
<label class="form-label" >Batch</label>
@else
<label class="form-label" >Section</label>
@endif
<input class="form-control" type="text" name="roll_no" value="{{$student_detail->section}}" readonly  title="Number only" required placeholder=" "/>

<span class="Error"></span>
</div>


<div class="form-group col-md-4 mb-2">
<label class="form-label" >D.O.B.</label>
<input class="form-control" type="text" name="dob" value="{{$student_detail->dob}}" readonly  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-4 mb-2">
<label class="form-label" >Gender</label>
<input class="form-control" type="text" name="gender" value="{{$student_detail->gender}}" readonly  title="Number only" required placeholder=" "/>

</div>
<div class="form-group col-md-4 mb-2">
<label class="form-label" >Religion</label>
<input class="form-control" type="text" name="gender" value="{{$student_detail->religion}}" readonly  title="Number only" required placeholder=" "/>

</div>
<div class="form-group col-md-4 mb-2">
<label class="form-label" >Category</label>
<input class="form-control" type="text" name="gender" value="{{$student_detail->category}}" readonly  title="Number only" required placeholder=" "/>

</div>

<div class="form-group col-md-4 mb-2">
<label class="form-label" >Mobile</label>
<input class="form-control" type="text" name="phone" value="{{$student_detail->phone}}" readonly  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>

<div class="form-group col-md-4 mb-2">
<label class="form-label" >Email</label>
<input class="form-control" type="text" name="email" value="{{$student_detail->email}}" readonly  required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-4 mb-2">
<label class="form-label" >Admission Date</label>
<input class="form-control" type="text" name="admission_date" value="{{$student_detail->admission_date}}" readonly  required placeholder=" "/>

<span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
<label class="form-label" >Session Name</label>
<input class="form-control" type="text" name="admission_date" value="{{$student_detail->session_name ?? ''}}" readonly  required placeholder=" "/>

<span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
<label class="form-label" >Transfer Name</label>
<input class="form-control" type="text" name="admission_date" value="{{$student_detail->transfer_name ?? ''}}" readonly  required placeholder=" "/>

<span class="Error"></span>
</div>
<div class="form-group col-md-12 mb-2">
<label class="form-label" >Address</label>
<textarea class="form-control"  name="address"  readonly  required >{{$student_detail->address}}</textarea>
<span class="Error"></span>
</div>
<div class="form-group col-md-4 mb-2" style="border-right:1px solid #ebebeb;">
    <label class="form-label">Student Photo</label><br>
    @if($student_detail->photo)
        @php
            $extension = strtolower(pathinfo($student_detail->photo, PATHINFO_EXTENSION));
        @endphp

        @if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']))
            <img src="{{ $student_detail->photo }}" style="object-fit: contain; width: -webkit-fill-available; height:150px;" />
        @elseif($extension == 'pdf')
            <a href="{{ $student_detail->photo }}" target="_blank" class="btn btn-outline-primary mt-2">
                View PDF
            </a>
        @else
            <span>No preview available</span>
        @endif
    @else
        <span>No file uploaded</span>
    @endif
    <span class="Error"></span>
</div>


<div class="form-group mt-2 col-md-4" style="border-right:1px solid #ebebeb;">
    <label class="form-label">Address Proof</label><br>
    @php
        $address_proof = $student_detail->address_proof ?? null;
        $address_ext = $address_proof ? strtolower(pathinfo($address_proof, PATHINFO_EXTENSION)) : null;
    @endphp
    @if($address_proof)
        @if(in_array($address_ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']))
            <a href="{{ $address_proof }}" download>
                <img src="{{ $address_proof }}" style="object-fit: contain; width: -webkit-fill-available; height: 150px;" />
            </a>
        @elseif($address_ext == 'pdf')
            <a href="{{ $address_proof }}" target="_blank" class="btn btn-outline-primary mt-2">
                View PDF
            </a>
        @else
            <span>No preview available</span>
        @endif
    @else
        <img src="https://placehold.co/150?text=Address+Proof" style="object-fit: contain; width: -webkit-fill-available; height: 150px;" />
    @endif
</div>

<div class="form-group mt-2 col-md-4">
    <label class="form-label">ID Proof</label><br>
    @php
        $id_proof = $student_detail->id_proof ?? null;
        $id_ext = $id_proof ? strtolower(pathinfo($id_proof, PATHINFO_EXTENSION)) : null;
    @endphp
    @if($id_proof)
        @if(in_array($id_ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']))
            <a href="{{ $id_proof }}" download>
                <img src="{{ $id_proof }}" style="object-fit: contain; width: -webkit-fill-available; height: 150px;" />
            </a>
        @elseif($id_ext == 'pdf')
            <a href="{{ $id_proof }}" target="_blank" class="btn btn-outline-primary mt-2">
                View PDF
            </a>
        @else
            <span>No preview available</span>
        @endif
    @else
        <img src="https://placehold.co/150?text=ID+Proof" style="object-fit: contain; width: -webkit-fill-available; height: 150px;" />
    @endif
</div>

<hr class="mt-2">
<div class="form-group mb-3 mt-3 col-md-12">
    <h3 style="margin-bottom:2px !important;font-size:18px;">Parents Details</h3>
    </div>
    <div class="form-group mb-3 col-md-6">
<label class="form-label" >Father's Name</label>
<input class="form-control"  type="text" name="father_name" value="{{$student_detail->father_name}}" readonly  required placeholder=""/>
<span class="Error"></span>
</div>
    
<div class="form-group mb-3 col-md-6">
<label class="form-label" >Father's Mobile</label>
<input class="form-control" type="text" name="father_phone" value="{{$student_detail->father_phone}}" readonly  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"  required placeholder=""/>
<span class="Error"></span>
</div>
    <div class="form-group mb-3 col-md-6">
<label class="form-label" >Mother's Name</label>
<input class="form-control"  type="text" name="mother_name"  value="{{$student_detail->mother_name}}" readonly  placeholder=""/>
<span class="Error"></span>
</div>
    
<div class="form-group mb-3 col-md-6">
<label class="form-label" >Mother's Mobile</label>
<input class="form-control" type="text" name="mother_phone" value="{{$student_detail->mother_phone}}" readonly  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   placeholder=""/>
<span class="Error"></span>
</div>

@if(!empty($customFields) && count($customFields) > 0)
  <div class="form-group mb-2 col-md-12">
       <h5>Custom Fields</h5>
  </div>

  @foreach($customFields as $field)
    <div class="form-group mb-2 col-md-4">
      <label class="form-label">{{ $field->field_name }}</label>
      <input type="text" readonly value="{{$field->value ?? ''}}" class="form-control" />
    </div>
  @endforeach
@endif
<div class="form-group mt-3 mb-3 col-md-12">
    <h3 style="margin-bottom:2px !important; font-size:18px">Fee Details</h3>
    </div>

    
<div class="form-group col-md-6">
<label class="form-label" >Total Fee</label>
<input class="form-control" type="text" name="total_fee"  value="{{$student_detail->total_fee}}" readonly   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label class="form-label" >Due Fee</label>
<input class="form-control" type="text" name="total_fee"  value="{{$fee_due ?? ''}}" readonly   required placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-12 mt-3">
    <h3 style="margin-bottom:2px !important;font-size:18px;">Login Credential</h3>
    </div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Login E-mail</label>
<input class="form-control"  type="text" name="login_email" value="{{$student_detail->login_email}}"   placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Login Password</label>
<input class="form-control"  type="text" name="login_password"  value="{{$student_detail->login_password}}"   placeholder=""/>
<span class="Error"></span>
</div>

                           
                           </div>
                           </div>
                           </div>
        </div>
        <div class="tab-pane fade" id="navs-top-profile" role="tabpanel">
        <div class="card mb-4 mt-2">
                       <div class="contact_form p-4">
                           
                           <div class="row">
                               
                               
<div class="form-group col-md-12">
      <h3 class="mt-2" style="margin-top: 10px;"><b style="font-size:18px;">Fees</b> </h3>   
   <div class="row mb-2" style="border-bottom:1px solid #ebebeb;">
    
         <div class="col-lg-3 p-2 mb-0">
             
             <div class="card" >

  <div class="card-body">
    <h5 class="card-title">Total Fees  </h5>
    <p class="card-text"> <img width="48" height="48" src="https://img.icons8.com/external-flaticons-flat-flat-icons/48/external-fees-university-flaticons-flat-flat-icons-2.png" alt="external-fees-university-flaticons-flat-flat-icons-2"/>  &ensp;<span style="  font-size: 20px;font-weight: 600;" id="grandTotalFee" >₹ {{$total_fee ?? '0'}}</span>  </p>
  </div>
</div>
         </div>
         <div class="col-lg-3 p-2 mb-0">
             
             <div class="card" >

  <div class="card-body">
    <h5 class="card-title">Paid Fees <br></h5>
    <p class="card-text"><img width="48" height="48" src="https://img.icons8.com/keek/48/checkmark.png" alt="checkmark"/> &ensp;<span style="  font-size: 20px;font-weight: 600;" id="grandReceivedFee"> ₹ {{$total_sbmited_fee ?? '0'}}</span></p>
  </div>
</div>
         </div>
         <div class="col-lg-3 p-2 mb-0">
             
             <div class="card" >

  <div class="card-body">
    <h5 class="card-title">Due Fees  </h5>
    <p class="card-text"><img width="48" height="48" src="https://img.icons8.com/keek/48/delete-sign.png" alt="delete-sign"/>  &ensp;<span style="  font-size: 20px;font-weight: 600;" id="grandFeeDue">₹ {{$fee_due ?? '0'}}</span></p>
  </div>
</div>
         </div>
         @if($fee_due == 0)
         
         
         @else
 @if(is_null($student_detail->fee_type) || $student_detail->fee_type == 'One-Time')
    <div class="col-lg-3 p-2 mb-0">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Collect Fee Now</h5>
                <a href="javascript:void(0);" class="btn btn-info schdelue_btn"
                   data-student_id="{{ $id }}"
                   data-fee_due="{{ $fee_due ?? '0' }}"
                   data-total_fee="{{ $total_fee ?? '0' }}">
                   Collect
                </a>
            </div>
        </div>
    </div>
@endif


        @endif
    </div>
        <div class="table-responsive">
          <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
            <thead>
              <tr>
                <th>#</th>
                
                <th style="white-space: pre !important;">Action</th>
                <th style="white-space: pre !important;">Received Date</th>

                <th style="white-space: pre !important;">Fees Amount</th>
                <th style="white-space: pre !important;">Transaction Id </th>
                <th style="white-space: pre !important;">Submited By </th>
                <th style="white-space: pre !important;">Admission No.</th>
                <th style="white-space: pre !important;">Share on </th>
                <th class="text-center">Receipt</th>
              </tr>
            </thead>
            <tbody> @foreach($fee_details as $key=>$data) <tr>
                
                @php($url_slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($data->created_at))))
                <td>{{$key +1}}</td>
                <td class="d-flex" style="gap:5px;">
                     <a href="javascript:void(0);"  class="edit_fee" data-receipet_no="{{$data->receipet_no}}" data-date="{{$data->date}}" data-id="{{$data->id}}"  data-submited_fee="{{$data->submited_fee}}" >
                                    <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/>
                                </a>
                    <a href="javascript:void(0);" data-id="{{$data->id}}"  data-submited_fee="{{$data->submited_fee}}"   data-student_id="{{$data->student_id}}" class="delete_receipet"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>
</td>
         
                <td style="white-space: pre !important;">{{$data->date}}</td>
                
                <td>{{$data->submited_fee}}</td>
                <td>{{$data->transaction_id}}</td>
                <td>{{$data->teacher_name ?? '-'}}</td>
                <td>{{$data->admission_no ?? '-'}}</td>
                <td class="text-center"><a class="shareButton" data-phone="{{$student_detail->phone}}" data-url="/invoice/receipt?id={{$data->id}}&trans_id={{$data->transaction_id}}&student_id={{$data->student_id}}&submited_fee={{$data->submited_fee}}" href="javascript:void(0);"><img width="30" height="30" src="https://img.icons8.com/color/30/whatsapp--v1.png" alt="whatsapp--v1"/></a></td>
                <td class="text-center" >
                  <form action="{{url('invoice/receipt')}}" method="GET">
                    <input type="hidden" name="id" value="{{$data->id}}" />
                    <input type="hidden" name="trans_id" value="{{$data->transaction_id}}" />
                    <input type="hidden" name="student_id" value="{{$data->student_id}}" />
                    <input type="hidden" name="submited_fee" value="{{$data->submited_fee}}" />
                    
                    <button type="submit"  target="_blank"  class="btn btn-sm btn-info receipet" id="receipet" style="white-space: pre !important;"  data-id="{{$data->transaction_id}}" style="">Download Receipt</button>
                  </form>
                </td>
              </tr> @endforeach </tbody>
          </table>
        </div>
    
   
  </div>


                               </div>
                               </div>
                               </div>
        </div>
        <div class="tab-pane fade" id="navs-top-messages" role="tabpanel">
          <div class="card mb-4 mt-2">
                       <div class="contact_form p-4">
                           
                           <div class="row">
                               
                               
 <div class="form-group col-md-12">
                          
                        
                      <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Id Card</b> </h3>                      
                      
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sr no.</th>
                                            <th>Generate Id</th>
                                         
                                          
                                            <th>Photo</th>
                                            @if($adminlogin->id == '2977') 
                                            <th>Course</th>
                                            @else
                                            <th>Class</th>
                                            @endif
                                            @if($adminlogin->id == '2977') 
                                            <th>Batch</th>
                                            @else
                                            <th>Section</th>
                                            @endif
                                            <th>D.O.B.</th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                            <th>Gender</th>
                                            

                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                                      
  <tr>
    <td>1</td>
    
@if($student_idcard)
    <td> 
   <form  action="{{ url('get-studentId') }}" method="get" target="_blank">
                        <input type="hidden" name="id" value="{{$student_detail->id}}" />
                        <input type="hidden" name="affiliate_id" value="{{$student_detail->affiliate_id}}" />
                        <button type="submit" class="btn btn-info btn-sm" data-id="{{$student_detail->id}}" style="">Download </button>
                      </form>
                  
                  </td>
                  @else
                      <td>  
                    
                    <button type="button" class="btn btn-sm btn-info no_id_generated"  style="">Generate </button>

                  </td>
                  @endif

    <td><img src="{{$student_detail->photo}}" width="80"/></td>
    <td>{{$student_detail->standard}}</td>
    <td>{{$student_detail->section}}</td>
    <td>{{$student_detail->dob}}</td>
    <td>{{$student_detail->phone}}</td>
    <td>{{$student_detail->email}}</td>
    <td>{{$student_detail->gender}}</td>

  </tr>
  
                                        
                                    </tbody>
                                </table>
                            </div>
                      
                
                    </div>

                               </div>
                               </div>
                               </div>
        </div>
        
        <div class="tab-pane fade" id="navs-top-certificate" role="tabpanel">
          <div class="card mb-4 mt-2">
                       <div class="contact_form p-4">
                           
                           <div class="row">
                                                   
                    
<div class="form-group col-md-12">

                    
  <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Certificate List</b> </h3>     
                       
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                                    <thead>
                                      <tr>
                    <th style="white-space:nowrap;">Sr no.</th>
                      <th>Download</th>
                    <th style="white-space:nowrap;">Certificate no.</th>
                    <th style="white-space:nowrap;">Student Name</th>
                    <th style="white-space:nowrap;"> Course Name</th>
                    <th style="white-space:nowrap;">Grade</th>
                    <th style="white-space:nowrap;">Issued Date</th>
                    <th style="white-space:nowrap;">Certificate Title</th>
                  
                  </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
    @foreach($certificates as $key=>$data)
                     <tr>
                    <td>{{$key+1}}</td>
                    
                       <td style="white-space:nowrap;">
                      <form action="{{url('get-certificate')}}" method="get" target="_blank">
                        <input type="hidden" name="id" value="{{$data->id}}" />
                        <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                        <button type="submit" class="btn btn-info btn-sm" data-id="{{$data->id}}" style="">Download</button>
                      </form>
                    </td>
                    <td style="white-space:nowrap;">{{$data->certificate_no}}</td>
                    <td style="white-space:nowrap;">{{$data->name}}</td>
                    <td style="white-space:nowrap;">{{$data->course_name}}</td>
                    <td style="white-space:nowrap;">{{$data->grade }}</td>
                    <td style="white-space:nowrap;">{{$data->date}}</td>
                    <td style="white-space:nowrap;">{{$data->certificate_title ?? ''}}</td>
                  
                  </tr>
                  @endforeach 
                                        
                                    </tbody>
                                </table>
                            </div>
                      
                    </div>
</div>


                               
                               </div>
                           
                              
        </div>
        </div>
        <div class="tab-pane fade" id="navs-top-attendance" role="tabpanel">
           <div class="card mb-4 ">
                       <div class="contact_form p-4">
                            <div class="row mb-2">
              
              
              <div class="col-lg-3">
                  <div class="card" >
  <div class="card-body">
      <a href="{{url('attendance-details')}}">
      <div class="row">
          <div class="col-8">
               <h5 class="card-title" style="font-size: 15px;">Total Present </h5>
        <h6 class="card-subtitle mb-2 mt-4 text-body-secondary" id="present_student">{{$present_student ?? '0'}}</h6>
  
          </div>
          <div class="col-4">
              <img style="height:42px;width:42px;" src="/public/present_icon.png" alt="students"/>
              
          </div>
      </div>
   </a>
  </div>
</div>
              </div>
              <div class="col-lg-3">
                  <div class="card" >
  <div class="card-body">
        <a href="{{url('attendance-details')}}">
      <div class="row">
          <div class="col-8">
               <h5 class="card-title" style="font-size: 15px;">Total Absent </h5>
    <h6 class="card-subtitle mb-2 mt-4 text-body-secondary" id="absent_student">{{$absent_student ?? '0'}}</h6>
  
          </div>
          <div class="col-4">
              <img style="height:50px;width:50px;"  src="/public/absent_icon.png" alt="students"/>
              
          </div>
      </div>
   </a>
  </div>
</div>
              </div>
              <div class="col-lg-3">
                  <div class="card" >
  <div class="card-body">
        <a href="{{url('attendance-details')}}">
      <div class="row">
          <div class="col-8">
               <h5 class="card-title" style="font-size: 15px;">Total Late </h5>
    <h6 class="card-subtitle mb-2 mt-4 text-body-secondary" id="late_student">{{$late_student ?? '0'}}</h6>
  
          </div>
          <div class="col-4">
              <img   style="height:55px;width:55px;"   src="/public/late_icon.png" alt="students"/>
              
          </div>
      </div>
      
      </a>
   
  </div>
</div>
              </div>
              <div class="col-lg-3">
                  <div class="card" >
  <div class="card-body">
        <a href="{{url('attendance-details')}}">
      <div class="row">
          <div class="col-8">
               <h5 class="card-title" style="font-size: 15px;">Total Half Day </h5>
    <h6 class="card-subtitle mb-2 mt-4 text-body-secondary" id="halfday_student">{{$halfday_student ?? '0'}}</h6>
  
          </div>
          <div class="col-4">
              <img   style="height:47px;width:47px;"   src="/public/halfday_icon.png" alt="students"/>
              
          </div>
      </div>
   </a>
  </div>
</div>
              </div>
          </div>
                           <div class="row">
                               
                               
<div class="form-group col-md-12">
    
                    <h3 class="mt-2 d-flex">
              <b style="font-size:18px;margin-top:10px;" >Total Attendance</b>&ensp;<span style="margin-top: 14px;font-size: 15px;">( <span id="total_result"></span> )</span>&ensp;<input type="text" class="form-control search_contact me-2" style="width:50%;" placeholder="Search Contact" pattern="\d*" title="Please enter only contact" />
            </h3>
          <div class="d-flex mb-3" id="parent_div" style="gap:10px;">
              
         

              <div class="col-md-2">
                  <label   class="form-label" >Attendance Date</label>
                  <input type="date"  class="form-control" id="attendance_date"   />
              </div>
                            <div class="col-md-2">
                  <label  class="form-label"   >Status</label>
                    <select class="form-select" aria-label="Default select example" id="attendance_value">
<option selected disabled>Select</option>
 
  <option value="Present">Present</option>
  <option value="Absent">Absent</option>
  <option value="Late">Late</option>
  <option value="Half Day">Half Day</option>
  <option value="Holiday">Holiday</option>


</select>
              </div>
              <div class="col-md-3">
                  <div class="d-flex" style="  margin-top: 25px;"> 
                  <button type="button" class="btn btn-primary "id="GetData" >Get Data</button>
                  <a href="javascript:void(0);" style=" " class="" id="exportButtonExcel"><img class="" width="35" height="35" src="https://img.icons8.com/color/35/export-excel.png" alt="ms-excel"/></a>
                </div>
                  </div>
                  
  
              
          </div>



            <div class="table-responsive">
              <table class="table table-bordered" id="mystudentTable" width="100%" cellspacing="0">
                <thead>
                  <tr>

                                          <th style=" white-space: pre !important; text-align: center;">Sr no. </th>
                                         <th style="white-space: pre !important;text-align: center;">Attendance</th>
                                         <th style="white-space: pre !important;text-align: center;">Roll No.</th>
                                         <th style="white-space: pre !important;text-align: center;">Admission No</th>
                                         <th style="white-space: pre !important;text-align: center;">Attendance Date</th>
                                        <th style="white-space: pre !important;text-align: center;">Name</th>
                                        @if($adminlogin->id == '2977') 
                                        <th style="white-space: pre !important;text-align: center;">Course </th>
                                        <th style="white-space: pre !important;text-align: center;">Batch </th>
                                        @else
                                        <th style="white-space: pre !important;text-align: center;">Class </th>
                                        <th style="white-space: pre !important;text-align: center;">Section </th>
                                        @endif
                                      
                    


                  </tr>
                </thead>
                <tbody>
                 
                </tbody>
              </table>
            

            </div>
  <div id="pagination" class="pagination-container mt-2" style="text-align: center;">
    <button id="prev" class="pagination-btn btn-sm btn-primary" disabled>Previous</button>
    <span id="page-info" class="pagination-info"></span>
    <button id="next" class="pagination-btn btn-sm btn-primary">Next</button>
</div>


      
</div>
                               </div>
                               </div>
                               </div>
        </div>
        
                <div class="tab-pane fade" id="navs-top-books" role="tabpanel">
            
                
                           <div class="row">
                               
                               
<div class="form-group col-md-12">
    
                    <h3 class="mt-2 d-flex">
              <b style="font-size:18px;margin-top:10px;" >Total Books</b>&ensp;<span style="margin-top: 14px;font-size: 15px;">({{count($issued_books)}})</span>
            </h3>



            <div class="table-responsive">
              <table class="table table-bordered"  width="100%" cellspacing="0">
                <thead>
                  <tr>

                                          <th style=" white-space: pre !important; text-align: center;">Sr no. </th>
                                         <th style="white-space: pre !important;text-align: center;">Issue Date</th>
                                         <th style="white-space: pre !important;text-align: center;">Return Date</th>
                                         <th style="white-space: pre !important;text-align: center;">Book Title</th>
                                         <th style="white-space: pre !important;text-align: center;">Author</th>
                                         <th style="white-space: pre !important;text-align: center;">ISBN No.</th>

                                      
                    


                  </tr>
                </thead>
                <tbody>
                    @foreach($issued_books as $key=>$data)
                 <tr>
                     <td>{{$key + 1}}</td>
                     <td>{{$data->issue_date}}</td>
                     <td>{{$data->return_date}}</td>
                     <td>{{$data->title}}</td>
                     <td>{{$data->author ?? ''}}</td>
                     <td>{{$data->isbn_no ?? ''}}</td>
                    
                 </tr>
                 @endforeach
                </tbody>
              </table>
            

            </div>
  <div id="pagination" class="pagination-container mt-2" style="text-align: center;">
    <button id="prev" class="pagination-btn btn-sm btn-primary" disabled>Previous</button>
    <span id="page-info" class="pagination-info"></span>
    <button id="next" class="pagination-btn btn-sm btn-primary">Next</button>
</div>


      
</div>
                               </div>
                              
        </div>

      </div>
    </div>
  </div>
            

                    <!-- DataTales Example -->
                    <div class="card mb-4">
                       <div class="contact_form p-4">


<div class="row">



    






</div>
</div>
                    </div>
              

                


 <!--Delete Modal-->
 <div class="modal fade" id="presentModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cancelModalTitle">Mark Present</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST" id="present_yes">
      <div class="modal-body">
         
              @csrf
              
          <input type="hidden" name="id" id="id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
          <input type="hidden" name="admission_no"id="admission_no" value="" />
          <input type="hidden" name="student_name"id="student_name" value="" />
          <input type="hidden" name="present_date"id="present_date" value="" />
          <div class="row">
              
        <div class="form-group col-md-12">
<select class="form-control" name="present" aria-label="Default select example">
  
  <option value="yes">Present</option>
  <option value="no">Absent</option>

</select>

</div>
</div>


      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary" id="remove">Done</button>
      </div>
          </form>
      
</div>
    </div>
  </div>

 <!--Delete Modal-->
 <!--Delete Modal-->
 <div class="modal fade" id="deleteReceipetModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Receipet   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
      <form method="POST" action="javascript:void(0);" id="delete_receipet_form">
      <div class="modal-body">
         
              @csrf
              
          <input type="hidden" name="id" id="receipet_id" value="" />
          <input type="hidden" name="student_id" id="delete_student_id"  value="" />
          <input type="hidden" name="submited_fee" id="delete_submited_fee" value="" />
          <div class="row">
              
        <div class="form-group col-md-12">
<p class="text-center"  style="font-size:18px;">Are you sure to delete this record ?</p>

</div>
</div>


      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-danger" id="removereceipet">Delete</button>
      </div>
          </form>
      
</div>
    </div>
  </div>

 <!--Delete Modal-->



    </section>
    
    </div>
    
     <!--Admission Form-->
 <!-- Modal -->
<div class="modal fade" id="AdmissionForm" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Admission Form</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
            <div class="container mt-3 form-container" id="print_div" style="border: 1px solid #000000;">
        <div class="form-header">
            <div class="row">
                <div class="col-xxl-4 col-lg-4 col-sm-4" style="display: flex;">
                    <img src="{{$adminlogin->logo ?? ''}}" style="width:120px;  object-fit: contain;" alt="Decent IT Institute">
                </div>
                <div class="col-xxl-8 col-lg-8 col-sm-8" style="text-align: right;">
                    <p style="margin-bottom: 0rem;font-size:16px;color: #000000;">Phone: {{$adminlogin->contact}}</p>
                    <p style="margin-bottom: 0rem;font-size:16px;color: #000000;">Email: {{$adminlogin->email}}</p>
                </div>
            </div>
        </div>
        <form>
            <div class="row">
                <div class="col-xxl-9 col-lg-9 col-sm-9">
                    <div class="form-section">
                        <table class="table">
                            <tr style="  border-color: #000000;">
                                
                                <td style=" color: #000000;  font-size: 12px;">Admission No:</td>
                                <td><input type="text" class="form-control" style="border: 1px solid #000000;color: #000000;height:30px;  min-width: 115px;" value="{{$student_detail->admission_no ?? ''}}" id="admissionNo"></td>
                                  <td style="color: #000000;   font-size: 12px;">Roll No:</td>
                                <td><input type="text" class="form-control" style="border: 1px solid #000000;color: #000000;height:30px;" value="{{$student_detail->roll_no ?? ''}}" id="rollNo"></td>
                            </tr>
                            <tr style="  border-color: #000000;">
                                <td style="  color: #000000; font-size: 12px;">Course Name:</td>
                                <td><input type="text" class="form-control" style="border: 1px solid #000000;color: #000000;height:30px;min-width:180px;" value="{{$student_detail->standard ?? ''}}" id="courseName"></td>
                            
                                <td style="  color: #000000; font-size: 12px;">Blood Group:</td>
                                <td><input type="text" class="form-control"  style="border: 1px solid #000000;color: #000000;height:30px;" value="{{$student_detail->blood_group ?? ''}}"  id="bloodGroup"></td>
                            </tr>
                          
                        </table> 
                    </div>  
                </div>
                <div class="col-xxl-3 col-lg-3 col-sm-3">
                    <div class="form-section ">
                        <img src="{{$student_detail->photo ?? 'https://placehold.co/150x150'}} " id="Studentphoto"  style="width:100px;object-fit: contain;" alt="Student Image">
                    </div>
                </div>
            </div>
            <div class="form-section">
                <h5 style=" color: #000000;" >Name of Student</h5>
                <div class="form-group">
                    <input type="text" class="form-control" style="border: 1px solid #000000;color: #000000;height:30px;" value="{{$student_detail->name ?? ''}}" id="studentName">
                </div>
                <table class="table">
                    <tr style="  border-color: #000000;">
                        <td style=" color: #000000;  font-size: 12px;">Date of Birth:</td>
                        <td><input type="date" class="form-control" value="{{$student_detail->dob ?? ''}}" style="border: 1px solid #000000;color: #000000;height:30px;"  id="formdob"></td>
                        <td style=" color: #000000;  font-size: 12px;">Gender:</td>
                        <td><input type="text" class="form-control" value="{{$student_detail->gender ?? ''}}"  style="border: 1px solid #000000;color: #000000;height:30px;"  id="formgender"></td>
                    </tr>
                    <tr style="  border-color: #000000;">
                        <td style=" color: #000000;  font-size: 12px;">Education Qualification:</td>
                        <td><input type="text" class="form-control" style="border: 1px solid #000000;color: #000000;height:30px;" value="{{$student_detail->edu_qualification ?? ''}}"  id="eduQualification"></td>
                        <td style=" color: #000000;  font-size: 12px;">Nationality:</td>
                        <td><input type="text" class="form-control" style="border: 1px solid #000000;color: #000000;height:30px;" value="Indian"   id="nationality"></td>
                    </tr>
                    <tr style="  border-color: #000000;">
                        
                        <td style=" color: #000000;  font-size: 12px;">Religion:</td>
                        <td><input type="text" class="form-control" style="border: 1px solid #000000;color: #000000;height:30px;"  value="{{$student_detail->religion ?? ''}}" id="formreligion"></td>
                         <td style=" color: #000000;  font-size: 12px;">Category:</td>
                        <td><input type="text" class="form-control" style="border: 1px solid #000000;color: #000000;height:30px;" value="{{$student_detail->category ?? ''}}"  id="formcategory"></td>
                    </tr>
                </table>
            </div>
            <div class="form-section">
                <h5 style=" color: #000000;">Parents Information</h5>
                <table class="table">
                    <tr style="  border-color: #000000;">
                        <td style=" color: #000000;  font-size: 12px;">Father's Name:</td>
                        <td><input type="text" class="form-control" style="border: 1px solid #000000;color: #000000;height:30px;" value="{{$student_detail->father_name ?? ''}}"  id="fatherName"></td>
                        <td style="color: #000000;   font-size: 12px;">Mother's Name:</td>
                        <td><input type="text" class="form-control" style="border: 1px solid #000000;color: #000000;height:30px;" value="{{$student_detail->mother_name ?? ''}}"  id="motherName"></td>
                    </tr>
                  
                </table>
            </div>
            <div class="form-section">
                <h5 style=" color: #000000;">Contact Information</h5>
                <table class="table">
                    <tr style="  border-color: #000000;">
                        <td style=" color: #000000;  font-size: 12px;">Student Contact:</td>
                        <td><input type="text" class="form-control" style="border: 1px solid #000000;color: #000000;height:30px;"  value="{{$student_detail->phone ?? ''}}" id="studentContact"></td>
                        <td style="color: #000000;   font-size: 12px;">Email:</td>
                        <td><input type="email" class="form-control" style="border: 1px solid #000000;color: #000000;height:30px;min-width:210px;"  value="{{$student_detail->email ?? ''}}" id="studentEmail"></td>
                    </tr>
                    <tr style="  border-color: #000000;">
                        <td style=" color: #000000;  font-size: 12px;">Guardian Contact:</td>
                        <td><input type="text" class="form-control" style="border: 1px solid #000000;color: #000000;height:30px;" value="{{$student_detail->father_phone ?? ''}}"  id="guardianContact"></td>
                        
                    </tr>
                    <tr style="  border-color: #000000;">
                        <td style="color: #000000;   font-size: 12px;">Present Address:</td>
                        <td colspan="4"><input type="text" class="form-control" style="border: 1px solid #000000;color: #000000;height:30px;" value="{{$student_detail->address ?? ''}}"  id="presentAddress"></td>
                        
                    </tr>
                </table>
            </div>
            <div class="form-footer">
                <table class="table">
                    <tr>
                        <td style="color: #000000;   font-size: 12px;">Student Signature:</td>
                        <td class="signature"></td>
                        <td style=" color: #000000;  font-size: 12px;">Authority Signature:</td>
                        <td class="signature"></td>
                    </tr>
                </table>
            </div>
        </form>
    </div>
    
    

      </div>
      <div class="modal-footer" style="display:flex; flex-direction:column; align-items:center; justify-content:center; gap:10px;">
        <button type="button" class="btn btn-success print_form" >Print / Open Public URL</button>
        <div class="input-group mt-2" style="max-width: 500px;">
            <input type="text" class="form-control" id="public_form_url" readonly value="{{ url('print/admission-form/'.$id) }}">
            <button class="btn btn-outline-secondary copy_url_btn" type="button">Copy URL</button>
        </div>
      </div>
    </div>
  </div>
</div>
 <!--Admission Form-->
 
 <!--// fee submit-->
 
           <div class="modal fade" id="SchedulefeeModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h1 class="modal-title fs-5" id="staticBackdropLabel">Collect Fee </h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="contact-cotant">
                    <div class="contact_form">
                      <form method="post" action="javascript:void(0);" id="schedulefee_form">
                        <input type="hidden" name="student_id" id="feestudent_id" value="">
                        <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
                        <fieldset>
                          <div class="row">
                            
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Due  Fee </label>
                                <input class="form-control" id="fee_due"  readonly type="text" >
                              </div>
                            </div>
                             <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Collecting Amount  </label>
                                <input class="form-control" id="collecting_amount"  name="submited_fee" type="text"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10" >
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Fine Amount </label>
                                <input class="form-control" name="fines"   type="text" >
                              </div>
                            </div>
                             <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Other Amount  </label>
                                <input class="form-control"   name="other_amount" type="text" >
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Date </label>
                                <input class="form-control" name="date" type="date" required placeholder="1 2 3 . . .">
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Reciept No. </label>
                                <input class="form-control" name="receipet_no" type="text" required placeholder="1 2 3 . . .">
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for=""> Payment Mode</label>
                                <select class="form-control" name="payment_mode" id="selecetion_payment_mode" required aria-label="Default select example">
                                  <option value="Online">Online</option>
                                  <option value="Offline">Offline</option>
                                </select>
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="row" id="payment_selected_option"></div>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-12">
                              <div class="mb-3" id="transaction_id_div">
                                <label class="form-label" for=""> Transaction Id</label>
                                <input class="form-control form-control-sm" name="transaction_id" type="text">
                              </div>
                              <div class="mb-3" id="cheque_no_div"></div>
                            </div>
                          </div>
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Next Due Date</label>
                                <input class="form-control" name="next_due_date" type="date"  >
                              </div>
                            </div>
                          <button type="submit" class="btn btn-primary" id="btn_fee_received">Submit</button>
                        </fieldset>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
           <div class="modal fade" id="EditfeeModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Fee </h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="contact-cotant">
                    <div class="contact_form">
                      <form method="post" action="javascript:void(0);" id="editfee_form">
                        <input type="hidden" name="id" id="edit_fee_id" value="">
                        <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
                        <fieldset>
                          <div class="row">
                            
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Due  Fee </label>
                                <input class="form-control" id="edit_fee_due" value="{{$fee_due ?? '0'}}"  readonly type="text" >
                              </div>
                            </div>
                             <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Collecting Amount  </label>
                                <input class="form-control" id="edit_collecting_amount"  name="submited_fee" type="text"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10" >
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Fine Amount </label>
                                <input class="form-control" name="fines" id="fines"   type="text" >
                              </div>
                            </div>
                             <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Other Amount  </label>
                                <input class="form-control"   name="other_amount" id="other_amount" type="text" >
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Date </label>
                                <input class="form-control" name="date" id="edit_date" type="date" required >
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Reciept No. </label>
                                <input class="form-control" name="receipet_no" id="edit_receipet_no" type="text" required >
                              </div>
                            </div>
                            
                          </div>
                          
                         
                          <button type="submit" class="btn btn-primary" id="edit_btn_fee_received">Submit</button>
                        </fieldset>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

 
 <!--fee submit -->
      <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
    
<script>
var page = 1;
var currentPage = 1;
var pageSize = 15;
var totalRecords =0;
var tbody = $('#mystudentTable tbody');
var searchKeyword = '';

    // Get the current date
var currentDate = new Date();

// Format the date as YYYY-MM-DD (assuming you want this format)
var formattedDate = currentDate.toISOString().split('T')[0];

// Find the input element with ID "present_date"
var presentDateInput = document.getElementById("present_date");

// Set the value of the input element to the formatted date
presentDateInput.value = formattedDate;

  $(document).ready(function() {
      
      // Get the select element by its id
              var selectElement = document.getElementById('selecetion_payment_mode');
              // Add a change event listener to the select element
              selectElement.addEventListener('change', function(){
                  // Get the selected option value
                  var selectedOption = selectElement.value;
                  if (selectedOption == "Online") {
                    $('#payment_selected_option').html('<div class = "col-lg-12" > <label class = "form-label" class = "control-label mb-10" > Select Option <small style = "color:green;" > </label> <select class = "form-control" name = "online_offline_payment_option" > <option value = "UPI" > UPI </option> <option value = "NET BANKING" > NET BANKING </option> <option value = "CREDIT CARD" > CREDIT CARD </option> <option value = "DEBIT CARD" > DEBIT CARD </option> </select> </div>');
                        $('#cheque_no_div').html(''); 
                        $('#transaction_id_div').html('<label class = "form-label" for = "" >Transaction Id</label><input class="form-control form-control-sm"  name="transaction_idsss" required  type="text">'); 
                        }
                        else if (selectedOption == "Offline") {
                          $('#transaction_id_div').html('<label class = "form-label" for = "" >Transaction Id</label><input class="form-control form-control-sm"  name="transaction_idsss"  type="text">'); 
                          $('#payment_selected_option').html('<div class = "col-lg-12" > <label class = "form-label"    class = "control-label mb-10" > Select Option <small style = "color:green;" > </label> <select class = "form-control"   name = "online_offline_payment_option"    id = "online_offline_payment_option" > <option value = "CASH" > CASH </option> <option value = "CHEQUE" > CHEQUE </option> </select> </div>');
                            // cheque function 
                            var cheqyesselectElement = document.getElementById('online_offline_payment_option');
                            console.log(cheqyesselectElement);
                            cheqyesselectElement.addEventListener('change', function() {
                                var chequeselectedOption = cheqyesselectElement.value;
                                if (chequeselectedOption == "CHEQUE") {
                                 $('#transaction_id_div').html('<label class = "form-label" for = "" >Transaction Id</label><input class="form-control form-control-sm"  name="transaction_idsss"  required type="text">'); 
                                  $('#cheque_no_div').html('<label class = "form-label"    class = "control-label mb-10" > Cheque No. </label> <input class = "form-control"   type = "text"   name = "cheque_no" />');
                                  }
                                  else {
                                    $('#cheque_no_div').html('');
                                    
                                     $('#transaction_id_div').html('<label class = "form-label" for = "" >Transaction Id</label><input class="form-control form-control-sm"  name="transaction_idsss" required type="text">'); 
                                  }
                                });
                            }
                            else {
                              $('#payment_selected_option').html('');
                            }
                          });
                        // already select
                        var selectElement = document.getElementById('selecetion_payment_mode');
                        var selectedOption = selectElement.value;
                        if (selectedOption == "Online") {
                          $('#payment_selected_option').html('<div class = "col-lg-12" ><label class = "form-label"    class = "control-label mb-10" >Select Option<small style = "color:green;"></label><select class = "form-control"    name = "online_offline_payment_option" > <option value = "UPI" > UPI </option> <option value = "NET BANKING" > NET BANKING </option> <option value = "CREDIT CARD" > CREDIT CARD </option> <option value = "DEBIT CARD" > DEBIT CARD </option> </select> </div>');
                          }
                          else if (selectedOption == "Offline") {
                            $('#payment_selected_option').html('<div class = "col-lg-12" > <label class = "form-label"  class = "control-label mb-10" > Select Option <small style = "color:green;" > </label> <select class = "form-control"  name = "online_offline_payment_option"  id = "online_offline_payment_option" > <option value = "CASH" > CASH < /option> <option value = "CHEQUE" > CHEQUE </option> </select> </div>');
                              // cheque function 
                              var cheqyesselectElement = document.getElementById('online_offline_payment_option');
                              
                              cheqyesselectElement.addEventListener('change', function() {
                                  var chequeselectedOption = cheqyesselectElement.value;
                                  if (chequeselectedOption == "CHEQUE") {
                                    $('#cheque_no_div').html('<label class = "form-label"  class = "control-label mb-10" > Cheque No. </label>');
                                    }
                                    else {
                                      $('#cheque_no_div').html('');
                                    }
                                  });
                              }
                              else {
                                $('#payment_selected_option').html('');
                              }
                              
                               // End already select
     
        
          $("#GetData").click(function() {
            affiliate_id = $("#affiliate_id").val();
           standard= $("#standard").val();
            section= $("#section").val();
            attendance_date= $("#attendance_date").val();
            attendance_value= $("#attendance_value").val();
            
         
           
         fetchData(currentPage,'', standard,section,attendance_date,attendance_value);
      
      $('#exportButtonExcel').css('display','block')
    });
    
      $("#ExportData").click(function() {
            
       exportToExcel();
          
      });
      
         $('.search_contact').keyup(function() {
       var searchKeyword = $(this).val(); 
       if (searchKeyword.length >= 3) {
           currentPage = 1;
           fetchData(currentPage, searchKeyword); 
           
       }else{
       fetchData(currentPage);
       
       }
       
   });
   
    
 
  });

        $('.mark').on('click', function(e) {
            
        var id = $(this).attr("data-id");
        var admission_no = $(this).attr("data-admission_no");
        var student_name = $(this).attr("data-student_name");
        
    $('#id').val(id);
    $('#admission_no').val(admission_no);
    $('#student_name').val(student_name);

$('#presentModal').modal('show');
});



// Mark Yes 

$('#present_yes').submit(function(e){

$("#remove").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);

$.ajax({
type: "POST",
url: "{{url('mark_student')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
    
    if (data.success === "1") {
   
$('#presentModal').modal('hide');

swal("Mark Present  Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});



$("#remove").prop('disabled', false);

}else{
    
     $('#present_yes')[0].reset();
     $("#remove").prop('disabled', false);
    $('#presentModal').modal('hide');
 swal("Attendance Already Marked", "", "error");   
}

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Data not deleted ", "error");


}
});

});  



 $('.close').on('click', function(e) {

$('#presentModal').modal('hide');
});



$('.all_plan_modal').on('click', function(e) {

$('#all_plan_modal').modal('show');

}); 

$('.ifstartup').on('click', function(e) {
  
$('#ifstartup_modal').modal('show');

});

$('.close_full_modal_buttonn').on('click', function(e) {
$('#all_plan_modal').modal('hide');


});

 
//  No id Design 
$('.no_id_generated').on('click', function(e) {
swal("First Design Id Card!", "", "error", {
  button: "OK",
}).then((value) => {
  location.href = "/add-student-idcard";
});



});

 $(".common_modal_btn").click(function() {
               $("#commonmodal").modal('show');

        
  });
  
  
  // Share on Whatsapp
 // Add event listeners to all elements with the class 'shareButton'
    document.querySelectorAll('.shareButton').forEach(button => {
        button.addEventListener('click', sharePdfOnWhatsApp);
    });

    function sharePdfOnWhatsApp(event) {
        // Prevent default link behavior
        event.preventDefault();

        // Get the clicked element
        const button = event.currentTarget;
        
        // Retrieve the data attributes
        const phoneNumber = button.getAttribute('data-phone');
        const pdfUrl = button.getAttribute('data-url');

        // Message to be sent
        const message = encodeURIComponent('Check out this PDF: ' + pdfUrl);

        // WhatsApp API URL
        const whatsappUrl = `https://wa.me/+91${phoneNumber}?text=${message}`;

        // Open the WhatsApp sharing URL
        window.open(whatsappUrl, '_blank');
    }


// Delete Receipet

// Delete Enquiry

$('.delete_receipet').on('click', function(e) {
var id = $(this).attr("data-id");
var student_id = $(this).attr("data-student_id");
var submited_fee = $(this).attr("data-submited_fee");

$('#receipet_id').val(id);
$('#delete_student_id').val(student_id);
$('#delete_submited_fee').val(submited_fee);
$('#deleteReceipetModal').modal('show');

 

});

$('#delete_receipet_form').submit(function(e){

$("#removereceipet").prop('disabled', true);

$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);

$.ajax({
type: "POST",
url: "{{url('delete_receipet')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
  $('#deleteReceipetModal').modal('hide');
  
  swal("Receipet Deleted   Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});


},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Data not deleted ", "error");


}
});

});  


     function fetchData(page,keyword = '',standard = '',section = '',attendance_date='',attendance_value='') {
         
         var affiliate_id= $('#affiliate_id').val();
         var student_id= $('#student_id').val();
    
        var formData = new FormData();
        formData.append('affiliate_id', affiliate_id);
        
    
        formData.append('page', page);
        formData.append('size', pageSize);
        formData.append('searchkeyword', keyword);
        formData.append('standard', standard);
        formData.append('section', section);
        formData.append('attendance_date', attendance_date);
        formData.append('attendance_value', attendance_value);
        formData.append('student_id', student_id);

        $.ajax({
            type: "POST",
            url: "{{url('student_list_for_attendance_details')}}",
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            encode: true,
            success: function(data) {
                
                var result = data.data;
                var totalRecords = data.total;
            
                $("#total_result").text(totalRecords);
             
                tbody.empty();
                result.forEach(function(data, index) {
     

                let roll_no = data.roll_no || '-';
                let admission_no = data.admission_no || '-';
                let standard = data.standard || '-';
                let section = data.section || '-';
                let attendance = '';
                
                  if(data.attendance_value == 'Present'){
                    
                    attendance = '<span class="badge bg-success">Present</span>'
                }
                else if(data.attendance_value == 'Absent'){
                    attendance = '<span class="badge bg-danger">Absent</span>'
                    
                }
                 else if(data.attendance_value == 'Late'){
                    attendance = '<span class="badge bg-warning">Late</span>'
                    
                }
                 else if(data.attendance_value == 'Leave'){
                    attendance = '<span class="badge bg-info">Leave</span>'
                    
                }
                 else if(data.attendance_value == 'Holiday'){
                    attendance = '<span class="badge bg-secondary">Holiday</span>'
                    
                }
                else{
                    
                    attendance = '<span class="badge bg-dark">Not Marked</span>'
                }
          
                     tbody.append(`
                    <tr>
                        <td class="text-center">${index +1}</td>
                <td class="text-center">
                         ${attendance}
                        </td>
                        <td class="text-center" style="white-space:nowrap;">${roll_no}</td>
                        <td class="text-center" style="white-space:nowrap;">${admission_no}</td>
                        <td class="text-center" style="white-space:nowrap;">${data.attendance_date}</td>
                        <td class="text-center" style="white-space:nowrap;">${data.name}</td>
                        <td class="text-center" style="white-space:nowrap;">${standard}</td>
                        <td class="text-center" style="white-space:nowrap;">${section}</td>
                    </tr>
                `);
                });
                
            

       


                updatePagination(page, totalRecords);
            },
            error: function(errResponse) {
                console.error(errResponse);
            }
        });
    }

  function updatePagination(currentPage, totalRecords) {
        var totalPages = Math.ceil(totalRecords / pageSize);
        var pageNumbersContainer = $('#page-numbers');
        pageNumbersContainer.empty();

        // Add page numbers
        for (var i = 1; i <= totalPages; i++) {
            var pageNumberBtn = $('<button>', {
                text: i,
                class: 'page-number ' + (i === currentPage ? 'active' : ''),
                click: (function(page) {
                    return function() {
                        currentPage = page;
                        fetchData(page);
                    };
                })(i)
            });
            pageNumbersContainer.append(pageNumberBtn);
        }

        $('#page-info').text(`Page ${currentPage} of ${totalPages}`);
        $('#prev').prop('disabled', currentPage <= 1);
        $('#next').prop('disabled', currentPage >= totalPages);
    }

    $('#prev').on('click', function() {
        if (currentPage > 1) {
            currentPage--;
            fetchData(currentPage);
        }
    });

    $('#next').on('click', function() {
        currentPage++;
        fetchData(currentPage);
    });

    // Fetch initial data
    fetchData(currentPage);


$('#exportButtonExcel').on('click', function() {
      
      var affiliate_id = $('#affiliate_id').val();
      
      var standard = $('#standard').val();
     var section= $('#section').val();
     var category= $('#category').val();
  
    $.ajax({
        url: "{{url('export_to_excel_manual')}}",
        type: 'GET',
        data: {
            
            affiliate_id: affiliate_id,
             standard: standard,
             section:section,
             category:category
        },
        success: function(response) {
            var result = JSON.parse(response);

            if (result.data) {
                // Create a new Workbook and Worksheet
                var workbook = XLSX.utils.book_new();

                // Remove anchor tags and their contents from the data
                var cleanedData = result.data.map(function(row) {
                    var cleanedRow = Object.assign({}, row);

                    for (var key in cleanedRow) {
                        if (cleanedRow.hasOwnProperty(key) && typeof cleanedRow[key] === 'string') {
                            cleanedRow[key] = cleanedRow[key].replace(/<a\b[^>]>(.?)<\/a>/g, '');
                        }
                    }

                    return cleanedRow;
                });

                // Convert the data to a worksheet
                var worksheet = XLSX.utils.json_to_sheet(cleanedData);

                // Add the Worksheet to the Workbook
                XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');

                // Convert the Workbook to an Excel file
                var excelData = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });

                // Save the Excel file
                var blob = new Blob([excelData], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                saveAs(blob, 'Leads.xlsx');
            }
        }
    });
});


// Admission Form

// $('.admission_form_btn').on('click', function(e) {
// $('#AdmissionForm').modal('show');
// });

// Print Form / Open Public URL
$('.print_form').click(function(){
    var publicUrl = $('#public_form_url').val();
    window.open(publicUrl, '_blank');
});

// Copy URL Button
$('.copy_url_btn').click(function(){
    var copyText = document.getElementById("public_form_url");
    copyText.select();
    copyText.setSelectionRange(0, 99999); /* For mobile devices */
    navigator.clipboard.writeText(copyText.value).then(function() {
        swal("Copied!", "Public URL copied to clipboard", "success");
    });
});


// Mobile Admission Form (Redirect to Public URL)
// $('.admission_form_btn_mob').click(function(){
//     var publicUrl = "{{ url('public/admission-form/'.$id) }}";
//     window.open(publicUrl, '_blank');
// });

 // Fee collection event handler
             $('.schdelue_btn').off('click').on('click', function() {
                 var student_id = $(this).data('student_id');
                 var fee_due = $(this).data('fee_due') || $(this).data('total_fee');
                 var total_fee = $(this).data('total_fee');

                 $('#feestudent_id').val(student_id);
                 $('#fee_due').val(fee_due);
                 $('#total_fee').val(total_fee);
                 $('#SchedulefeeModal').modal('show');
             });
             
 // Edit Fee 
             $('.edit_fee').off('click').on('click', function() {
                 var id = $(this).data('id');
                 var fee_due = $(this).data('submited_fee');
                 var date = $(this).data('date');
                 var receipet_no = $(this).data('receipet_no');

                 $('#edit_fee_id').val(id);
                 $('#edit_collecting_amount').val(fee_due);
                 $('#edit_date').val(date);
                 $('#edit_receipet_no').val(receipet_no);
                 $('#EditfeeModal').modal('show');
             });
             
             
                   //  schedulefee_form
$('#schedulefee_form').submit(function(e) {
    
   var fee_due = parseFloat($('#fee_due').val());
    var collecting_amount = parseFloat($('#collecting_amount').val());

   

    if (collecting_amount > fee_due) {
        swal("Collecting Amount should not be more than the due fee!", "", "error");
        return;
    }
     
     
     
            $("#btn_fee_received").prop('disabled', true);
            $(".spinner-border-sm").css("display", "inline-block");
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
              type: "POST",
              url: "{{url('schedulefee_collect')}}",
              data: formData,
              processData: false,
              contentType: false,
              dataType: 'json',
              encode: true,
              success: function(data) {
                $('#SchedulefeeModal').modal('hide');

                swal("Fee Collected  Successfully", "", "success", {
                button: "OK",
                }).then((value) => {
                location.reload();
                });

              },
              error: function(errResponse) {
                swal("Somthing Went Wrong!", "", "error");
                 $("#btn_fee_received").prop('disabled', false);
              }
            });
          });
          
          // Edit fee
$('#editfee_form').submit(function(e) {
    
   var fee_due = parseFloat($('#edit_fee_due').val());
    var collecting_amount = parseFloat($('#edit_collecting_amount').val());

   

    if (collecting_amount > fee_due) {
        swal("Collecting Amount should not be more than the due fee!", "", "error");
        return;
    }
     
     
     
            $("#edit_btn_fee_received").prop('disabled', true);
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
              type: "POST",
              url: "{{url('editfee_collectmain')}}",
              data: formData,
              processData: false,
              contentType: false,
              dataType: 'json',
              encode: true,
              success: function(data) {
                $('#SchedulefeeModal').modal('hide');

                swal("Fee Updated  Successfully", "", "success", {
                button: "OK",
                }).then((value) => {
                location.reload();
                });

              },
              error: function(errResponse) {
                swal("Somthing Went Wrong!", "", "error");
                 $("#edit_btn_fee_received").prop('disabled', false);
              }
            });
          });
    

    </script>
</body>


            </div>
            <!-- / Content -->

            

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
@endsection
@endforeach
@else
<script>
  window.location = "{{ url('admin/login')}}";
</script> 
@endif