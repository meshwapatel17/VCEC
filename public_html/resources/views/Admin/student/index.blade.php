@if(Session::get('student_login'))
@foreach(session()->get('student_login') as $studentlogin)
@extends('Admin.student.master') 
@section('testcontent')
@php 

$affiliate_details = DB::table('app_program_affiliate_account')->where('id',$studentlogin->affiliate_id)->first();

$stid=$studentlogin->id;
$url_slug=$affiliate_details->url_slug;

$sitesetting= DB::table('app_program_affiliate_account')->where('url_slug',$url_slug)->first();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($studentlogin->name, 0, 1));

   $issued_books = DB::table('app_program_issued_books')
             ->join('app_program_enquiries','app_program_enquiries.id','app_program_issued_books.student_id')
             ->join('app_program_books','app_program_books.id','app_program_issued_books.book_id')
             ->select('app_program_issued_books.*','app_program_enquiries.name','app_program_enquiries.phone','app_program_enquiries.admission_no','app_program_enquiries.library_card_no','app_program_books.title','app_program_books.author','app_program_books.subject','app_program_books.isbn_no')
             ->where('app_program_issued_books.student_id', $studentlogin->id)
             ->get();
             
            
    
$student_details = DB::table('app_program_enquiries')->where('is_admission','=','1')->where('admission_status','=','1')->where('id',$studentlogin->id)->first();

$studentAffiliateId = $student_details->affiliate_id ?? $studentlogin->affiliate_id;

$student_idcard = DB::table('app_program_affiliate_student_idcard')
    ->where('affiliate_id', $studentAffiliateId)
    ->first();

$student_class = DB::table('app_program_student_class')
    ->where('affiliate_id', $studentAffiliateId)
    ->get();

$student_section = DB::table('app_program_student_section')
    ->where('affiliate_id', $studentAffiliateId)
    ->get();

$student_category = DB::table('app_program_affiliate_student_category')
    ->where('affiliate_id', $studentAffiliateId)
    ->get();
$payment_methods = DB::table('app_program_affilate_payment')->where('affiliate_id',$studentlogin->affiliate_id)->first();
$total_fee =0;
$fee_due =0;
$total_sbmited_fee =0;

$total_admission = DB::table('app_program_enquiries')
    ->where('is_admission', '=', '1')
    ->where('status', '=', 'DONE')
    ->where('delete_status', '=', '0')
    ->where('id', $student_details->id ?? $studentlogin->id)
    ->get();
    
    foreach ($total_admission as $total_fee_details) {
    
    $total_fee += is_numeric($total_fee_details->total_fee) ? $total_fee_details->total_fee : 0;
}

$submitted_fee_details = DB::table('app_program_affiliate_fee')
                        ->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_fee.student_id')
    ->where('app_program_affiliate_fee.affiliate_id', $student_details->affiliate_id)
    ->where('app_program_affiliate_fee.student_id', $student_details->id)
    ->where('app_program_enquiries.status','=','DONE')
    ->where('app_program_affiliate_fee.paid_status','=','Paid')
    ->where('app_program_enquiries.delete_status', '=', '0')
    ->get();
    
    foreach($submitted_fee_details as $data){
    
        $total_sbmited_fee += is_numeric($data->submited_fee) ? $data->submited_fee : 0;
    }
     
$fee_due = max(0, $total_fee - $total_sbmited_fee);   

$present_student =DB::table('app_program_present_student')
           ->join('app_program_enquiries','app_program_enquiries.id','app_program_present_student.student_id')
           ->select('app_program_present_student.*','app_program_enquiries.*')
->where('app_program_present_student.student_id',$student_details->id)
->where('app_program_present_student.attendance_value','=','Present')
->count();


$absent_student =DB::table('app_program_present_student')
           ->join('app_program_enquiries','app_program_enquiries.id','app_program_present_student.student_id')
           ->select('app_program_present_student.*','app_program_enquiries.*')
->where('app_program_present_student.student_id',$student_details->id)
->where('app_program_present_student.attendance_value','=','Absent')
->count();


$late_student =DB::table('app_program_present_student')
           ->join('app_program_enquiries','app_program_enquiries.id','app_program_present_student.student_id')
           ->select('app_program_present_student.*','app_program_enquiries.*')
->where('app_program_present_student.student_id',$student_details->id)
->where('app_program_present_student.attendance_value','=','Late')
->count();


$halfday_student =DB::table('app_program_present_student')
           ->join('app_program_enquiries','app_program_enquiries.id','app_program_present_student.student_id')
           ->select('app_program_present_student.*','app_program_enquiries.*')
->where('app_program_present_student.student_id',$student_details->id)
->where('app_program_present_student.attendance_value','=','Half Day')
->count();

$fee_details=DB::table('app_program_affiliate_fee')
->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_fee.student_id')
   ->select('app_program_affiliate_fee.*','app_program_enquiries.name','app_program_enquiries.roll_no','app_program_enquiries.admission_no')
   ->where('app_program_affiliate_fee.student_id',$student_details->id)
   ->where('app_program_affiliate_fee.paid_status','=','Paid')
   ->orderBy('id', 'desc')->get();
   
$attendance = DB::table('app_program_present_student')->where('student_id',$student_details->id)->orderBy('id', 'desc')->get();
$certificates=DB::table('app_program_affiliate_student_certificate')
->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_student_certificate.student_id')
   ->select('app_program_affiliate_student_certificate.*','app_program_enquiries.name','app_program_enquiries.section','app_program_enquiries.standard')
   ->where('app_program_affiliate_student_certificate.student_id',$student_details->id)->orderBy('id', 'desc')->get();
   

$customFields = DB::table('admission_form_field as af')
    ->leftJoin('admission_form_field_values as afv', function($join) use ($stid) {
        $join->on('af.id', '=', 'afv.field_id')
             ->where('afv.admission_id', '=', $stid);
    })
    ->where('af.field_status', '=', '1')
    ->where('af.affiliate_id', $student_details->affiliate_id)
    ->select('af.*', 'afv.value')
    ->get();
      
@endphp 
@push('styles')
<style>
.student-dashboard-page{
    --sip-primary:var(--student-primary,#5f63f2);
    --sip-primary-dark:var(--student-primary-dark,#484dcf);
    --sip-primary-soft:var(--student-primary-soft,#eef0ff);
    --sip-heading:#172033;
    --sip-text:#526076;
    --sip-muted:#8a94a6;
    --sip-border:#e5eaf1;
    --sip-success:#16a66a;
    --sip-warning:#f59e0b;
    --sip-danger:#e24a63;
    width:100%;
    max-width:100%;
    min-width:0;
    display:grid;
    gap:18px;
}

.student-dashboard-page a{
    text-decoration:none !important;
}

.student-hero{
    position:relative;
    min-height:190px;
    padding:25px 28px;
    overflow:hidden;
    display:grid;
    grid-template-columns:minmax(0,1fr) 245px;
    align-items:center;
    gap:22px;
    border-radius:24px;
    color:#fff;
    background:
        radial-gradient(circle at 12% 12%,rgba(255,255,255,.18),transparent 28%),
        linear-gradient(135deg,var(--sip-primary),var(--sip-primary-dark));
    box-shadow:0 20px 48px color-mix(in srgb,var(--sip-primary) 24%,transparent);
}

.student-hero:after{
    content:"";
    position:absolute;
    right:-75px;
    bottom:-105px;
    width:280px;
    height:280px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
}

.student-hero-content,
.student-hero-visual{
    position:relative;
    z-index:1;
    min-width:0;
}

.student-hero-badge{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:7px 11px;
    border:1px solid rgba(255,255,255,.24);
    border-radius:999px;
    background:rgba(255,255,255,.12);
    font-size:11px;
    font-weight:800;
    letter-spacing:.07em;
    text-transform:uppercase;
}

.student-hero h1{
    margin:15px 0 0;
    color:#fff;
    font-size:clamp(28px,3vw,39px);
    line-height:1.08;
    letter-spacing:-.045em;
}

.student-hero p{
    max-width:650px;
    margin:10px 0 0;
    color:rgba(255,255,255,.84);
    font-size:14px;
    line-height:1.7;
}

.student-hero-meta{
    margin-top:17px;
    display:flex;
    flex-wrap:wrap;
    gap:16px;
    color:rgba(255,255,255,.84);
    font-size:12px;
    font-weight:700;
}

.student-hero-meta span{
    display:inline-flex;
    align-items:center;
    gap:7px;
}

.student-hero-meta i{
    font-size:17px;
}

.student-hero-visual{
    display:flex;
    justify-content:center;
}

.student-hero-visual img{
    width:min(220px,100%);
    max-height:148px;
    object-fit:contain;
    filter:drop-shadow(0 18px 30px rgba(18,22,90,.25));
}

.student-profile-shell{
    overflow:hidden;
    border:1px solid var(--sip-border);
    border-radius:22px;
    background:#fff;
    box-shadow:0 14px 38px rgba(16,24,40,.065);
}

.student-profile-shell > section:first-child{
    padding:20px;
    border-bottom:1px solid var(--sip-border);
}

.student-profile-shell > section:first-child .container{
    max-width:none;
    padding:0;
}

.student-profile-shell .card-img-top.rounded-circle{
    width:132px !important;
    height:132px !important;
    margin:0 auto !important;
    display:block;
    border:5px solid var(--sip-primary-soft);
    box-shadow:0 10px 24px rgba(16,24,40,.10);
    object-fit:cover;
}

.student-profile-shell .text-center.mt-4{
    margin-top:0 !important;
    text-align:left !important;
}

.student-profile-shell .text-center.mt-4 > .d-flex{
    display:grid !important;
    grid-template-columns:145px 12px minmax(0,1fr);
    gap:8px !important;
    padding:6px 0;
    align-items:start;
}

.student-profile-shell .label{
    color:var(--sip-muted);
    font-size:12px !important;
    font-weight:700 !important;
}

.student-profile-shell .label-12{
    color:var(--sip-muted);
    font-size:12px !important;
}

.student-profile-shell .value{
    min-width:0;
    overflow-wrap:anywhere;
    color:var(--sip-heading);
    font-size:13px !important;
    font-weight:700;
}

.admission_form_btn{
    border-color:var(--sip-primary) !important;
    color:#fff !important;
    background:linear-gradient(135deg,var(--sip-primary),var(--sip-primary-dark)) !important;
}

.nav-tabs-shadow{
    margin:0 !important;
    padding:20px;
}

.nav-tabs-shadow > .nav{
    padding:6px;
    display:flex;
    flex-wrap:wrap;
    gap:7px;
    border-radius:14px;
    background:#f2f4f8;
}

.nav-tabs-shadow > .nav .nav-link{
    min-height:40px;
    padding:9px 15px;
    border:0;
    border-radius:11px;
    color:#667085;
    font-size:12px;
    font-weight:800;
}

.nav-tabs-shadow > .nav .nav-link.active{
    color:#fff;
    background:linear-gradient(135deg,var(--sip-primary),var(--sip-primary-dark));
    box-shadow:0 8px 18px color-mix(in srgb,var(--sip-primary) 24%,transparent);
}

.nav-tabs-shadow > hr{
    display:none;
}

.nav-tabs-shadow > .tab-content{
    padding:22px 0 0;
}

.student-dashboard-page .form-label{
    margin-bottom:6px;
    color:#344054;
    font-size:11px;
    font-weight:800;
}

.student-dashboard-page .form-control[readonly],
.student-dashboard-page textarea[readonly]{
    color:#344054;
    background:#f8fafc;
}

.student-dashboard-page h3,
.student-dashboard-page h5{
    color:var(--sip-heading);
}

.student-dashboard-page .table-responsive{
    border:1px solid var(--sip-border);
    border-radius:15px;
    background:#fff;
}

.student-dashboard-page .table{
    margin-bottom:0;
}

.student-dashboard-page .table thead th{
    padding:13px 12px;
    color:#667085;
    background:#f8fafc;
    border-bottom:1px solid var(--sip-border);
    font-size:10px;
    font-weight:800;
    letter-spacing:.04em;
    text-transform:uppercase;
    white-space:nowrap;
}

.student-dashboard-page .table tbody td{
    padding:13px 12px;
    border-color:#edf0f4;
    color:#475467;
    font-size:12px;
    vertical-align:middle;
}

.student-dashboard-page .table tbody tr:hover{
    background:#fbfcff;
}

.student-dashboard-page .card{
    border:1px solid var(--sip-border);
    border-radius:18px;
    box-shadow:none;
}

#navs-top-profile .row.mb-2{
    margin:0 0 18px !important;
    border:0 !important;
}

#navs-top-profile .col-lg-3{
    flex:0 0 33.333%;
    max-width:33.333%;
}

#navs-top-profile .card-body{
    padding:17px;
}

#navs-top-profile .card-title{
    color:var(--sip-muted);
    font-size:11px;
    font-weight:800;
}

#navs-top-profile .card-text{
    margin:10px 0 0;
    display:flex;
    align-items:center;
    gap:10px;
}

#navs-top-profile .card-text img{
    width:42px !important;
    height:42px !important;
}

#navs-top-profile .card-text span{
    color:var(--sip-heading);
    font-size:20px !important;
    font-weight:800 !important;
}

#navs-top-attendance > .row.mb-2{
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:14px;
}

#navs-top-attendance > .row.mb-2 > [class*="col-"]{
    width:auto;
    max-width:none;
    padding:0;
}

#navs-top-attendance .card-body{
    padding:16px;
}

#navs-top-attendance .card-body a{
    color:inherit;
}

#navs-top-attendance .card-title{
    color:var(--sip-muted);
    font-size:11px !important;
    font-weight:800;
}

#navs-top-attendance .card-subtitle{
    margin-top:8px !important;
    color:var(--sip-heading) !important;
    font-size:23px;
    font-weight:800;
}

#navs-top-attendance .card img{
    max-width:46px;
    max-height:46px;
    object-fit:contain;
}

.pagination-container{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
}

.pagination-btn{
    min-height:36px;
    padding:7px 13px;
    border:0;
    border-radius:9px;
    color:#fff;
    background:linear-gradient(135deg,var(--sip-primary),var(--sip-primary-dark));
}

.pagination-btn:disabled{
    opacity:.45;
}

#PayfeeModal img{
    max-width:200px;
    width:100%;
    height:auto !important;
    border:1px solid var(--sip-border);
    border-radius:14px;
}

.form-container{
    color:#172033;
    background:#fff;
}

.student-dashboard-page > .card.mb-4{
    display:none;
}

@media(max-width:1100px){
    #navs-top-attendance > .row.mb-2{
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
}

@media(max-width:850px){
    #navs-top-profile .col-lg-3{
        flex:0 0 100%;
        max-width:100%;
    }

    .student-profile-shell > section:first-child .row{
        row-gap:18px;
    }

    .student-profile-shell > section:first-child [style*="text-align:end"]{
        text-align:left !important;
    }
}

@media(max-width:600px){
    .student-hero{
        grid-template-columns:1fr;
        padding:22px 18px;
    }

    .student-hero-visual{
        display:none;
    }

    .student-profile-shell > section:first-child{
        padding:16px;
    }

    .student-profile-shell .text-center.mt-4 > .d-flex{
        grid-template-columns:110px 10px minmax(0,1fr);
    }

    .nav-tabs-shadow{
        padding:14px;
    }

    .nav-tabs-shadow > .nav{
        flex-wrap:nowrap;
        overflow-x:auto;
    }

    .nav-tabs-shadow > .nav .nav-link{
        white-space:nowrap;
    }

    #navs-top-attendance > .row.mb-2{
        grid-template-columns:1fr;
    }

    .search_contact{
        width:100% !important;
    }
}
</style>
@endpush



<input type="hidden" id="student_id" value="{{$studentlogin->id}}"/>
        




          <div class="content-wrapper">
<div class="student-dashboard-page">
    <input type="hidden" id="student_id" value="{{ $studentlogin->id }}">

    <section class="student-hero">
        <div class="student-hero-content">
            <span class="student-hero-badge">
                <i class="bx bx-graduation"></i>
                Student Dashboard
            </span>

            <h1>Welcome back, {{ $studentlogin->name ?? 'Student' }}</h1>

            <p class="goodMorning_Quotes">
                Keep learning, stay consistent, and make today meaningful.
            </p>

            <div class="student-hero-meta">
                <span>
                    <i class="bx bx-calendar"></i>
                    {{ $currentDateTime->format('l, d F Y') }}
                </span>

                <span>
                    <i class="bx bx-time-five"></i>
                    {{ $currentDateTime->format('h:i A') }}
                </span>
            </div>
        </div>

        <div class="student-hero-visual">
            <img
                src="/public/assets/admin/img/illustrations/man-with-laptop-light.png"
                alt="Student dashboard illustration"
            >
        </div>
    </section>


	
 <div class="student-profile-shell">
     <section>
         <div class="container ">
             <div class="row">
                 
                 <div class="col-xl-2">
        
        <img src="{{$student_details->photo ??  'https://via.placeholder.com/150'}}" class="card-img-top rounded-circle mt-3 mx-auto" alt="Student Image" style="width: 150px; height: 150px;">
      

                     
                 </div>
                  <div class="col-xl-7">
                                         
        <div class=" text-center mt-4">
            <div class="d-flex" style="gap:10px;">
<span class="label" style="font-size:16px;font-weight:800;">Name</span>
<span class="label-12"  style="font-size:16px;">:</span>
<span class="value"  style="font-size:16px;">{{ ucfirst($student_details->name) }}</span>
</div>
            <div class="d-flex" style="gap:10px;">
<span class="label" style="font-size:16px;font-weight:800;">Admission No.</span>
<span class="label-12"  style="font-size:16px;">:</span>
<span class="value"  style="font-size:16px;">{{ ucfirst($student_details->admission_no ?? '-') }}</span>
</div>
            <div class="d-flex" style="gap:10px;">
<span class="label" style="font-size:16px;font-weight:800;">Roll No.</span>
<span class="label-12"  style="font-size:16px;">:</span>
<span class="value"  style="font-size:16px;">{{ ucfirst($student_details->roll_no  ?? '-') }}</span>
</div>
            <div class="d-flex" style="gap:10px;">
<span class="label" style="font-size:16px;font-weight:800;">Father Name</span>
<span class="label-12"  style="font-size:16px;">:</span>
<span class="value"  style="font-size:16px;">{{ ucfirst($student_details->father_name  ?? '-') }}</span>
</div>
            <div class="d-flex" style="gap:10px;">
                @if($studentlogin->affiliate_id == '2977')
<span class="label" style="font-size:16px;font-weight:800;">Course</span>
@else
<span class="label" style="font-size:16px;font-weight:800;">Class</span>
@endif
<span class="label-12"  style="font-size:16px;">:</span>
<span class="value"  style="font-size:16px;">{{ ucfirst($student_details->standard  ?? '-') }}</span>
</div>
            <div class="d-flex" style="gap:10px;">
                @if($studentlogin->affiliate_id == '2977')
<span class="label" style="font-size:16px;font-weight:800;">Batch</span>
@else
<span class="label" style="font-size:16px;font-weight:800;">Section</span>
@endif
<span class="label-12"  style="font-size:16px;">:</span>
<span class="value"  style="font-size:16px;">{{ ucfirst($student_details->section  ?? '-') }}</span>
</div>
     
        </div>
                      
                      </div>
                       <div class="col-xl-3" style="text-align:end;">
                           
                           <a href="javascript:void(0);" class="btn btn-sm btn-info admission_form_btn">Print Form</a>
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
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-books" aria-controls="navs-top-books" aria-selected="false" tabindex="-1">Books Issued</button>
        </li>
      </ul><hr>
      <div class="tab-content">
        <div class="tab-pane fade show active" id="navs-top-home" role="tabpanel">
        
       
                           
                           <div class="row">
<div class="form-group col-md-6 mb-2">
<label class="form-label" >Name</label>
<input class="form-control"  type="text" name="name" value="{{$student_details->name}}" readonly required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group col-md-3  mb-2">
<label class="form-label" >Admission No.</label>
<input class="form-control" type="text" name="admission_no" value="{{$student_details->admission_no}}" readonly  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-3  mb-2">
<label class="form-label" >Roll No.</label>
<input class="form-control" type="text" name="roll_no" value="{{$student_details->roll_no}}" readonly  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-4  mb-2">
    @if($studentlogin->affiliate_id == '2977')
<label class="form-label" >Course</label>
@else
<label class="form-label" >Class</label>
@endif
<input class="form-control" type="text" name="roll_no" value="{{$student_details->standard}}" readonly  title="Number only" required placeholder=" "/>


</div>
<div class="form-group col-md-4  mb-2">
    @if($studentlogin->affiliate_id == '2977')
<label class="form-label" >Batch</label>
@else
<label class="form-label" >Section</label>
@endif
<input class="form-control" type="text" name="roll_no" value="{{$student_details->section}}" readonly  title="Number only" required placeholder=" "/>

<span class="Error"></span>
</div>


<div class="form-group col-md-4  mb-2">
<label class="form-label" >D.O.B.</label>
<input class="form-control" type="text" name="dob" value="{{$student_details->dob}}" readonly  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-4  mb-2">
<label class="form-label" >Gender</label>
<input class="form-control" type="text" name="gender" value="{{$student_details->gender}}" readonly  title="Number only" required placeholder=" "/>

</div>
<div class="form-group col-md-4  mb-2">
<label class="form-label" >Religion</label>
<input class="form-control" type="text" name="gender" value="{{$student_details->religion}}" readonly  title="Number only" required placeholder=" "/>

</div>
<div class="form-group col-md-4  mb-2">
<label class="form-label" >Category</label>
<input class="form-control" type="text" name="gender" value="{{$student_details->category}}" readonly  title="Number only" required placeholder=" "/>

</div>

<div class="form-group col-md-6  mb-2">
<label class="form-label" >Mobile</label>
<input class="form-control" type="text" name="phone" value="{{$student_details->phone}}" readonly  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>

<div class="form-group col-md-6  mb-2">
<label class="form-label" >Email</label>
<input class="form-control" type="text" name="email" value="{{$student_details->email}}" readonly   required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6  mb-2">
<label class="form-label" >Admission Date</label>
<input class="form-control" type="text" name="admission_date" value="{{$student_details->admission_date}}" readonly   required placeholder=" "/>

<span class="Error"></span>
</div>
<div class="form-group col-md-6  mb-2">
<label class="form-label" >Student Photo</label>
<img src="{{$student_details->photo}}"  width="80"/>
<span class="Error"></span>
</div>
<div class="form-group col-md-12  mb-2">
<label class="form-label" >Address</label>
<textarea class="form-control"  name="address"  readonly   required >{{$student_details->address}}</textarea>
<span class="Error"></span>
</div>
<div class="form-group mb-2 mt-3 col-md-12">
    <h3 style="margin-bottom:2px !important;font-size:18px;">Parents Details</h3>
    </div>
    <div class="form-group mb-2 col-md-6">
<label class="form-label" >Father's Name</label>
<input class="form-control"  type="text" name="father_name" value="{{$student_details->father_name}}" readonly   required placeholder=""/>
<span class="Error"></span>
</div>
    
<div class="form-group mb-2 col-md-6">
<label class="form-label" >Father's Mobile</label>
<input class="form-control" type="text" name="father_phone" value="{{$student_details->father_phone}}" readonly   pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
<span class="Error"></span>
</div>
    <div class="form-group mb-2 col-md-6">
<label class="form-label" >Mother's Name</label>
<input class="form-control"  type="text" name="mother_name"  value="{{$student_details->mother_name}}" readonly   placeholder=""/>
<span class="Error"></span>
</div>
    
<div class="form-group mb-2 col-md-6">
<label class="form-label" >Mother's Mobile</label>
<input class="form-control" type="text" name="mother_phone" value="{{$student_details->mother_phone}}" readonly   pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"    placeholder=""/>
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

<div class="form-group mt-3 mb-2 col-md-12">
    <h3 style="margin-bottom:2px !important; font-size:18px">Fee Details</h3>
    </div>

    
<div class="form-group col-md-6  mb-2">
<label class="form-label" >Total Fee</label>
<input class="form-control" type="text" name="total_fee"  value="{{$student_details->total_fee}}" readonly    required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6  mb-2">
<label class="form-label" >Due Fee</label>
<input class="form-control" type="text" name="total_fee"  value="{{$fee_due}}" readonly    required placeholder=""/>
<span class="Error"></span>
</div>

                           
                           </div>
                           
        </div>
        <div class="tab-pane fade" id="navs-top-profile" role="tabpanel">
        
                           
                           <div class="row">
                               
                               
<div class="form-group col-md-12">
      <h3 class="mt-2" style="margin-top: 10px;"><b style="font-size:18px;">Fees</b> <a href="javascript:void(0);" class="btn btn-sm btn-primary pay_fee">Pay Fee</a> </h3>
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
         
         
        
    </div>
        <div class="table-responsive">
          <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
            <thead>
              <tr>
                <th>#</th>
               
                <th style="white-space: pre !important;">Received Date</th>

                <th style="white-space: pre !important;">Fees Amount</th>
                <th style="white-space: pre !important;">Transaction Id </th>
                <th style="white-space: pre !important;">Admission No.</th>
                <th style="white-space: pre !important;">Share on </th>
                <th class="text-center">Receipt</th>
              </tr>
            </thead>
            <tbody> 
            @foreach($fee_details as $key=>$data) <tr>
                
                @php($url_slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($data->created_at))))
                <td>{{$key +1}}</td>

         
                <td style="white-space: pre !important;">{{$data->date}}</td>
               
                <td>{{$data->submited_fee}}</td>
                <td>{{$data->transaction_id}}</td>
                <td>{{$data->admission_no ?? '-'}}</td>
                <td class="text-center"><a class="shareButton" data-phone="{{$student_details->phone}}" data-url="/invoice/receipt?trans_id={{$data->transaction_id}}&affiliate_id={{$data->affiliate_id}}&student_id={{$data->student_id}}&submited_fee={{$data->submited_fee}}&cfc={{$data->created_at}}" href="javascript:void(0);"><img width="30" height="30" src="https://img.icons8.com/color/30/whatsapp--v1.png" alt="whatsapp--v1"/></a></td>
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
        <div class="tab-pane fade" id="navs-top-messages" role="tabpanel">
          
                           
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
                                            @if($studentlogin->affiliate_id == '2977')
                                            <th>Course</th>
                                            <th>Batch</th>
                                            @else
                                            <th>Class</th>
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
    <td>  <form action="{{url('get-studentId')}}" method="get">
                    <input type="hidden" name="id" value="{{$student_details->id}}" />
                    <input type="hidden" name="affiliate_id" value="{{$student_details->affiliate_id}}" />
                    <button type="submit" class="btn btn-sm btn-info" data-id="{{$student_details->id}}" style="">Generate </button>
                  </form></td>
                  @else
                      <td>  
                    
                    <button type="button" class="btn btn-sm btn-info no_id_generated"  style="">Generate </button>

                  </td>
                  @endif

    <td><img src="{{$student_details->photo}}" width="80"/></td>
    <td>{{$student_details->standard}}</td>
    <td>{{$student_details->section}}</td>
    <td>{{$student_details->dob}}</td>
    <td>{{$student_details->phone}}</td>
    <td>{{$student_details->email}}</td>
    <td>{{$student_details->gender}}</td>

  </tr>
  
                                      
                                    </tbody>
                                </table>
                            </div>
                      
               
                    </div>

                               </div>
                               
        </div>
        
        <div class="tab-pane fade" id="navs-top-certificate" role="tabpanel">
         
                           
                           <div class="row">
                                                   
                    
<div class="form-group col-md-12">

                    
  <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Certificate List</b> </h3>     
                       
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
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
        <div class="tab-pane fade" id="navs-top-attendance" role="tabpanel">
           
                            <div class="row mb-2">
              
              
              <div class="col-lg-3">
                  <div class="card" >
  <div class="card-body">
      <a href="javascript:void(0);">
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
        <a href="javascript:void(0);">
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
        <a href="javascript:void(0);">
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
        <a href="javascript:void(0);">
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
              
              @if($studentlogin->affiliate_id == '1574')
              <div class="col-lg-3 mt-2">
                  <div class="card" >
  <div class="card-body">
        <a href="{{url('student/biometric/attendance')}}">
      <div class="row">
          <div class="col-8">
               <h5 class="card-title" style="font-size: 15px;">Biometric Attendance </h5>

          </div>
          <div class="col-4">
              <img width="47" height="47" src="https://img.icons8.com/external-icongeek26-outline-icongeek26/47/external-biometric-office-icongeek26-outline-icongeek26.png" alt="external-biometric-office-icongeek26-outline-icongeek26"/>

          </div>
      </div>
   </a>
  </div>
</div>
              </div>

          </div>
                           <div class="row">
                                     
                <div class="col-md-4">
                  <label   style="font-weight: 600;color: black;">From Date</label>
                  <input type="date"  class="form-control" id="from_attendance_date"   />
              </div>
              
              <div class="col-md-4 mb-2">
                  <label   style="font-weight: 600;color: black;">To Date</label>
                  <input type="date"  class="form-control" id="attendance_date"   />
              </div>
            
                            <div class="col-md-4">
                  <label   style="font-weight: 600;color: black;">Status</label>
                    <select class="form-select" aria-label="Default select example" id="attendance_value">
<option selected disabled>Select</option>
 
  <option value="Present">Present</option>
  <option value="Absent">Absent</option>
  <option value="Late">Late</option>
  <option value="Half Day">Half Day</option>
  <option value="Holiday">Holiday</option>
                                 

</select>
              </div>
              <div class="col-md-4">
                  <div class="d-flex" style="  margin-top: 21px;"> 
                  <button type="button" class="btn btn-primary me-3 "id="GetData" >Search</button>
                  <button type="button" class="btn btn-danger "id="Resetfilter" >Reset</button>
                  <a href="javascript:void(0);" id="exportButtonExcel"><img class="" width="35" height="35" src="https://img.icons8.com/color/35/export-excel.png" alt="ms-excel"/></a>
                </div>
                  </div>
                               
<div class="form-group col-md-12">
    
                    <h3 class="mt-2 d-flex">
              <b style="font-size:18px;margin-top:10px;" >Total Attendance</b>&ensp;<span style="margin-top: 14px;font-size: 15px;">( <span id="total_result"></span> )</span>&ensp;<input type="text" class="form-control search_contact me-2" style="width:50%;" placeholder="Search Contact" pattern="\d*" title="Please enter only contact" />
            </h3>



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
                                        @if($studentlogin->affiliate_id == '2977')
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
                     <td>{{$data->author}}</td>
                     <td>{{$data->isbn_no}}</td>
                    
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
        <button
          type="button"
          class="btn-close"
          data-bs-dismiss="modal"
          aria-label="Close"
          id="btn_cancel1"
        ></button>
      </div>
      <form method="POST" id="present_yes">
      <div class="modal-body">
         
              @csrf
              
          <input type="hidden" name="id" id="id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$student_details->id}}" />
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


<div class="modal fade" id="PayfeeModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
       <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Payment Methods  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
    
      <div class="modal-body">
         
  
          <div class="row">
              
        <div class="form-group col-md-12 mb-2">
<label>UPI Id </label>

<input type="text"  class="form-control" value="{{$payment_methods->upi_id1 ?? ''}}"  readonly   />

</div>
       
        <div class="form-group col-md-12" style="  display: flex
;
  justify-content: center;">

<img src="{{$payment_methods->upi_qr ?? ''}}"  style="width:200px;height:240px;"  />
</div>
</div>


      </div>
    
          
     
</div>
    </div>
  </div>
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
            <div class="container mt-3 form-container" id="print_div">
        <div class="form-header">
            <div class="row">
                <div class="col-xxl-4 col-lg-4 col-sm-4" style="display: flex;">
                    <img src="{{$affiliate_details->logo ?? ''}}" style="width:170px;  object-fit: contain;" alt="">
                </div>
                <div class="col-xxl-8 col-lg-8 col-sm-8" style="text-align: right;">
                    <p style="margin-bottom: 0rem;">Phone: {{$student_details->phone}}</p>
                    <p style="margin-bottom: 0rem;">Email: {{$student_details->email}}</p>
                </div>
            </div>
        </div>
        <form>
            <div class="row">
                <div class="col-xxl-9 col-lg-9 col-sm-9">
                    <div class="form-section">
                        <table class="table">
                            <tr>
                                
                                <td style="  font-size: 12px;">Admission No:</td>
                                <td><input type="text" class="form-control" style="height:30px;  min-width: 115px;" value="{{$student_details->admission_no ?? ''}}" id="admissionNo"></td>
                                  <td style="  font-size: 12px;">Roll No:</td>
                                <td><input type="text" class="form-control" style="height:30px;" value="{{$student_details->roll_no ?? ''}}" id="rollNo"></td>
                            </tr>
                            <tr>
                                <td style="  font-size: 12px;">Course Name:</td>
                                <td><input type="text" class="form-control" style="height:30px;min-width:180px;" value="{{$student_details->subject ?? ''}}" id="courseName"></td>
                            
                                <td style="  font-size: 12px;">Blood Group:</td>
                                <td><input type="text" class="form-control"  style="height:30px;" value="{{$student_details->blood_group ?? ''}}"  id="bloodGroup"></td>
                            </tr>
                          
                        </table> 
                    </div>  
                </div>
                <div class="col-xxl-3 col-lg-3 col-sm-3">
                    <div class="form-section ">
                        <img src="{{$student_details->photo ?? 'https://placehold.co/150x150'}} " id="Studentphoto"  style="width:120px;height:100px;object-fit: contain;" alt="Decent IT Institute">
                    </div>
                </div>
            </div>
            <div class="form-section">
                <h5>Name of Student</h5>
                <div class="form-group">
                    <input type="text" class="form-control" style="height:30px;" value="{{$student_details->name ?? ''}}" id="studentName">
                </div>
                <table class="table">
                    <tr>
                        <td style="  font-size: 12px;">Date of Birth:</td>
                        <td><input type="date" class="form-control" value="{{$student_details->dob ?? ''}}" style="height:30px;"  id="formdob"></td>
                        <td style="  font-size: 12px;">Gender:</td>
                        <td><input type="text" class="form-control" value="{{$student_details->gender ?? ''}}"  style="height:30px;"  id="formgender"></td>
                    </tr>
                    <tr>
                        <td style="  font-size: 12px;">Education Qualification:</td>
                        <td><input type="text" class="form-control" style="height:30px;" value="{{$student_details->edu_qualification ?? ''}}"  id="eduQualification"></td>
                        <td style="  font-size: 12px;">Nationality:</td>
                        <td><input type="text" class="form-control" style="height:30px;" value="Indian"   id="nationality"></td>
                    </tr>
                    <tr>
                       
                        <td style="  font-size: 12px;">Religion:</td>
                        <td><input type="text" class="form-control" style="height:30px;"  value="{{$student_details->religion ?? ''}}" id="formreligion"></td>
                         <td style="  font-size: 12px;">Category:</td>
                        <td><input type="text" class="form-control" style="height:30px;" value="{{$student_details->category ?? ''}}"  id="formcategory"></td>
                    </tr>
                </table>
            </div>
            <div class="form-section">
                <h5>Parents Information</h5>
                <table class="table">
                    <tr>
                        <td style="  font-size: 12px;">Father's Name:</td>
                        <td><input type="text" class="form-control" style="height:30px;" value="{{$student_details->father_name ?? ''}}"  id="fatherName"></td>
                        <td style="  font-size: 12px;">Mother's Name:</td>
                        <td><input type="text" class="form-control" style="height:30px;" value="{{$student_details->mother_name ?? ''}}"  id="motherName"></td>
                    </tr>
                    <tr>
                        <td style="  font-size: 12px;">Occupation (Father):</td>
                        <td><input type="text" class="form-control" style="height:30px;"  value="{{$student_details->father_occupation ?? ''}}" id="fatherOccupation"></td>
                        <td style="  font-size: 12px;">Occupation (Mother):</td>
                        <td><input type="text" class="form-control" style="height:30px;"   id="motherOccupation"></td>
                    </tr>
                </table>
            </div>
            <div class="form-section">
                <h5>Contact Information</h5>
                <table class="table">
                    <tr>
                        <td style="  font-size: 12px;">Student Contact:</td>
                        <td><input type="text" class="form-control" style="height:30px;"  value="{{$student_details->phone ?? ''}}" id="studentContact"></td>
                        <td style="  font-size: 12px;">Email:</td>
                        <td><input type="email" class="form-control" style="height:30px;min-width:210px;"  value="{{$student_details->email ?? ''}}" id="studentEmail"></td>
                    </tr>
                    <tr>
                        <td style="  font-size: 12px;">Guardian Contact:</td>
                        <td><input type="text" class="form-control" style="height:30px;" value="{{$student_details->father_phone ?? ''}}"  id="guardianContact"></td>
                        <td style="  font-size: 12px;">Email:</td>
                        <td><input type="email" class="form-control" style="height:30px;"  id="guardianEmail"></td>
                    </tr>
                    <tr>
                        <td style="  font-size: 12px;">Present Address:</td>
                        <td colspan="4"><input type="text" class="form-control" style="height:30px;" value="{{$student_details->address ?? ''}}"  id="presentAddress"></td>
                       
                    </tr>
                </table>
            </div>
            <div class="form-footer">
                <table class="table">
                    <tr>
                        <td style="  font-size: 12px;">Student Signature:</td>
                        <td class="signature"></td>
                        <td style="  font-size: 12px;">Authority Signature:</td>
                        <td class="signature"></td>
                    </tr>
                </table>
            </div>
        </form>
    </div>
    
    

      </div>
      <div class="modal-footer" style="display:flex;justify-content:center;">
        <button type="button"  class="btn btn-success print_form" >Print</button>
       
      </div>
    </div>
  </div>
  
  
</div>
 <!--Admission Form-->
   </div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>

    <script>




// Array of good morning quotes
const goodMorningQuotes = [
  "Rise up, start fresh, see the bright opportunity in each day.",
  "Every morning brings new potential, but you won't see it if you dwell on the past.",
  "The morning was full of sunlight and hope.",
  "Wake up with determination. Go to bed with satisfaction.",
  "The morning is not only the beginning of the day, but a miracle of life.",
  "Opportunities are like sunrises. If you wait too long, you miss them.",
  "This is a wonderful day, I have never seen this one before.",
  "Morning is an important time of day, because how you spend your morning can often tell you what kind of day you are going to have.",
  "The sun has not caught me in bed in fifty years.",
  "Every morning is a blank canvas... it is whatever you make out of it.",
  "Life is beautiful, what's the point of waiting for the sun to shine, to be happy?",
  "Morning is wonderful. Its only drawback is that it comes at such an inconvenient time of day.",
  "Today's goals: Coffee and kindness. Maybe two coffees, and then kindness.",
  "Be willing to be a beginner every single morning.",
  "Morning is when I am awake and there is a dawn in me.",
  "I get up every morning and it's going to be a great day. You never know when it's going to be over so I refuse to have a bad day.",
  "An early-morning walk is a blessing for the whole day.",
  "The sunrise, of course, doesnâ€™t care if we watch it or not. It will keep on being beautiful, even if no one bothers to look at it.",
  "Each morning we are born again. What we do today is what matters most.",
  "Morning without you is a dwindled dawn.",
  "I used to love night best but the older I get the more treasures and hope and joy I find in mornings.",
  "I wake up every morning at nine and grab for the morning paper. Then I look at the obituary page. If my name is not on it, I get up.",
  "Some people dream of success, while other people get up every morning and make it happen.",
  "Morning is an important time of day because it sets the tone for the hours ahead.",
  "I opened two gifts this morning. They were my eyes.",
  "Every morning was a cheerful invitation to make my life of equal simplicity, and I may say innocence, with Nature herself.",
  "Every morning I wake up and thank God.",
  "When you arise in the morning, think of what a precious privilege it is to be alive, to breathe, to think, to enjoy, to love.",
  "Smile in the mirror. Do that every morning and you'll start to see a big difference in your life.",
  "The morning was full of sunlight and hope.",
  "Every day may not be good, but thereâ€™s something good in every day."
];

// Function to get today's date in YYYY-MM-DD format
function getTodayDate() {
  const today = new Date();
  const year = today.getFullYear();
  let month = today.getMonth() + 1;
  let day = today.getDate();

  // Adding leading zero if month/day is a single digit
  if (month < 10) {
    month = '0' + month;
  }
  if (day < 10) {
    day = '0' + day;
  }

  return `${year}-${month}-${day}`;
}

// Function to get a random quote based on today's date
function getTodaysQuote() {
  const today = new Date();
  const quoteIndex = today.getDate() % goodMorningQuotes.length;
  return goodMorningQuotes[quoteIndex];
}

// Get today's date
const todayDate = getTodayDate();

// Get today's quote
const todaysQuote = getTodaysQuote();

$('.goodMorning_Quotes').text(todaysQuote);

// Print today's date and quote
console.log(`Today's date: ${todayDate}`);
console.log(`Today's quote: "${todaysQuote}"`);

// Set the date we're counting down to



</script>
<script>
var page = 1;
var currentPage = 1;
var pageSize = 15;
var totalRecords =0;
var tbody = $('#mystudentTable tbody');
var searchKeyword = '';
var attendance_date='';
var from_attendance_date ='';
var attendance_value='';
var standard ='';
var section='';

    // Get the current date
var currentDate = new Date();

// Format the date as YYYY-MM-DD (assuming you want this format)
var formattedDate = currentDate.toISOString().split('T')[0];

// Find the input element with ID "present_date"
var presentDateInput = document.getElementById("present_date");

// Set the value of the input element to the formatted date
if (presentDateInput) { presentDateInput.value = formattedDate; }

  $(document).ready(function() {
      
$('.pay_fee').on('click', function(e) {

$('#PayfeeModal').modal('show');
});
     
        
        $("#GetData").click(function() {
        standard = $("#standard").val();
        section = $("#section").val();
        attendance_date = $("#attendance_date").val();
        from_attendance_date = $("#from_attendance_date").val();
        attendance_value = $("#attendance_value").val();
        fetchData(1, searchKeyword, standard, section, attendance_date, from_attendance_date, attendance_value);
        
    });
    
      $("#Resetfilter").click(function() {
    $("#standard").val('Select');
    $("#section").val('Select');
    $("#attendance_date").val('');
    $("#from_attendance_date").val('');
    $("#attendance_value").val('');
    
    searchKeyword = '';
    standard = '';
    section = '';
    attendance_date = '';
    from_attendance_date = '';
    attendance_value = '';
    
    fetchData(currentPage);
    });


    $('.search_contact').keyup(function() {
        searchKeyword = $(this).val();
        if (searchKeyword.length >= 3 || searchKeyword.length === 0) {
            fetchData(1, searchKeyword, standard, section, attendance_date, from_attendance_date, attendance_value);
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
    swal("No Id Generated Went Wrong!", " ", "error");
    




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


 function fetchData(page, keyword = '', standard = '', section = '', attendance_date = '', from_attendance_date = '', attendance_value = '') {
    var affiliate_id = $('#affiliate_id').val();
    var student_id = $('#student_id').val();

    var formData = new FormData();
    formData.append('affiliate_id', affiliate_id);
    formData.append('page', page);
    formData.append('size', pageSize);
    formData.append('searchkeyword', keyword);
    formData.append('standard', standard);
    formData.append('student_id', student_id);
    formData.append('section', section);
    formData.append('to_attendance_date', attendance_date);
    formData.append('from_attendance_date', from_attendance_date);
    formData.append('attendance_value', attendance_value);

    $.ajax({
        type: "POST",
        url: "{{url('student_list_for_attendance_details')}}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            tbody.empty();

            var result = response.data;
            console.log(result);
            var totalRecords = response.total;
            var per_page = response.per_page;
            var start_serial_number = (page - 1) * pageSize;

            var affiliate_id = $('#affiliate_id').val();
            
            
            
           

            $("#total_result").text(totalRecords);

            result.forEach(function(data, index) {
                let roll_no = data.roll_no || '-';
                let admission_no = data.admission_no || '-';
                let std = data.standard || '-';
                let sec = data.section || '-';
                let attendance = '';
                let show_teacher_name =''; 
                let show_lname =''; 
                 if(affiliate_id == '2834'){
                
                show_teacher_name =`<td class="text-center" style="white-space:nowrap;">${data.teacher_name || '-'}</td>`;
                show_lname =`<td class="text-center" style="white-space:nowrap;">${data.l_name || '-'}</td>`;
            }
                
                if (data.attendance_value === 'Present') attendance = '<span class="badge bg-success">Present</span>';
                else if (data.attendance_value === 'Absent') attendance = '<span class="badge bg-danger">Absent</span>';
                else if (data.attendance_value === 'Late') attendance = '<span class="badge bg-warning">Late</span>';
                else if (data.attendance_value === 'Half Day') attendance = '<span class="badge bg-info">Half Day</span>';
                else if (data.attendance_value === 'Holiday') attendance = '<span class="badge bg-secondary">Holiday</span>';
                else attendance = '<span class="badge bg-dark">Not Marked</span>';

                tbody.append(`
                    <tr>
                        <td>${start_serial_number + index + 1}</td>


                        <td class="text-center">${attendance}</td>
                        <td class="text-center" style="white-space:nowrap;">${roll_no}</td>
                        <td class="text-center" style="white-space:nowrap;">${admission_no}</td>
                        <td class="text-center" style="white-space:nowrap;">${data.attendance_date}</td>
                        <td class="text-center" style="white-space:nowrap;">${data.name}</td>
                          ${show_lname}
                         ${show_teacher_name}
                        <td class="text-center" style="white-space:nowrap;">${std}</td>
                        <td class="text-center" style="white-space:nowrap;">${sec}</td>
                    </tr>
                `);
            });

            currentPage = page;
            updatePagination(page, totalRecords, keyword, standard, section, attendance_date, from_attendance_date, attendance_value);
        },
        error: function(err) {
            console.error(err);
        }
    });
}

function updatePagination(currentPage, totalRecords, keyword, standard, section, attendance_date, from_attendance_date, attendance_value) {
    var totalPages = Math.ceil(totalRecords / pageSize);
    var container = $('#pagination');
    container.empty();

    if (totalPages <= 1) {
        $('#page-info').text(`Page 1 of 1`);
        $('#prev').prop('disabled', true);
        $('#next').prop('disabled', true);
        return;
    }

    function createPageItem(i) {
        var li = $('<li>').addClass('page-item').toggleClass('active', i === currentPage);
        var a = $('<a>').addClass('page-link').attr('href', '#').text(i).click(function(e) {
            e.preventDefault();
            fetchData(i, keyword, standard, section, attendance_date, from_attendance_date, attendance_value);
        });
        li.append(a);
        return li;
    }

    if (totalPages <= 8) {
        for (let i = 1; i <= totalPages; i++) {
            container.append(createPageItem(i));
        }
    } else {
        for (let i = 1; i <= 4; i++) {
            container.append(createPageItem(i));
        }
        var ellipsis = $('<li>').addClass('page-item disabled').append($('<span>').addClass('page-link').text('...'));
        container.append(ellipsis);
        for (let i = totalPages - 1; i <= totalPages; i++) {
            container.append(createPageItem(i));
        }
    }

    $('#page-info').text(`Page ${currentPage} of ${totalPages}`);
    $('#prev').prop('disabled', currentPage <= 1);
    $('#next').prop('disabled', currentPage >= totalPages);

    // Update prev/next handlers if using buttons outside ul, otherwise integrate in pagination below
}



    // Fetch initial data
    fetchData(currentPage);


// Admission Form

$('.admission_form_btn').on('click', function(e) {
$('#AdmissionForm').modal('show');
});

// Print Form

 $('.print_form').click(function(){
     
const invoice = document.getElementById("print_div");
          
          var opt = {
            margin: 1,
            filename: 'admission-form.pdf',
            image: {
              type: 'jpeg',
              quality: 0.98
            },
            html2canvas: {
              scale: 2
            },
            jsPDF: {
              unit: 'mm',
              format: [270, 297],
              orientation: 'portrait'
            }
          };
          html2pdf().from(invoice).set(opt).save();
});



$('#exportButtonExcel').on('click', function() {
    var affiliate_id = $('#affiliate_id').val();
   
    var student_id = $('#student_id').val();

 
    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        data: {
            affiliate_id: affiliate_id,
            data_name: "student_attendance_all_list",
            student_id: student_id,
            standard: standard,
            section: section, 
            to_attendance_date: attendance_date, 
            from_attendance_date: from_attendance_date, 
            attendance_value: attendance_value, 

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

                // Save the Excel file as a Blob
                var blob = new Blob([excelData], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
    var isAndroid = /Android/i.test(navigator.userAgent);
 if (isAndroid) {
     
                // Prepare FormData to send the file
                var formData = new FormData();
                formData.append('file', blob, 'student_attendance.xlsx');
                formData.append('affiliate_id', affiliate_id); // additional data

                // Send the file to the server
                $.ajax({
                    url: "{{url('save_excel_file/admission_inquiry')}}",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        // Assuming the response contains the file path
                        if (response.data) {

                            // Trigger file download
                            var downloadLink = document.createElement('a');
                            downloadLink.href = response.data;  // Path to the file
                            downloadLink.download = 'student_attendance.xlsx';  // File name for download
                            document.body.appendChild(downloadLink);
                            downloadLink.click();
                            document.body.removeChild(downloadLink);  // Clean up
                        } else {
                            console.log('File uploaded but no download link found.');
                        }
                    },
                    error: function() {
                        console.log('Failed to upload file.');
                    }
                });
                
 }else{
     
     saveAs(blob, 'student_attendance.xlsx');

 }
            }
        }
    });
});



    </script>



            </div>
            

            <div class="content-backdrop fade"></div>
          </div>

        </div>
@endpush

@endforeach
@else
<script>
  window.location = "{{ url('student/login')}}";
</script> 
@endif