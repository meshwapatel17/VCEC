@if(Session::get('admin_login'))
@foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
 $certificates=DB::table('app_program_affiliate_student_certificate')
 ->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_student_certificate.student_id') 
 ->select('app_program_affiliate_student_certificate.*','app_program_enquiries.name','app_program_enquiries.phone','app_program_enquiries.section','app_program_enquiries.standard') 
 ->where('app_program_affiliate_student_certificate.affiliate_id',$adminlogin->id)
 ->where('app_program_enquiries.course_status', 0)
 ->where('app_program_enquiries.delete_status', 0)
 ->orderBy('id', 'desc')
 ->get(); 

 $plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();
 $all_student = DB::table('app_program_enquiries')
 ->where('is_admission','=','1')
 ->where('app_program_enquiries.course_status', 0)
 ->where('admission_status','=','1')
 ->where('status','=','DONE')
 ->where('delete_status','=','0')
 ->where('affiliate_id',$adminlogin->id)
  ->orderBy('id', 'desc')
 ->get(); 
 
 $first_student = DB::table('app_program_enquiries')
 ->where('is_admission','=','1')
 ->where('admission_status','=','1')
 ->where('app_program_enquiries.course_status', 0)
 ->where('status','=','DONE')
 ->where('delete_status','=','0')
 ->where('affiliate_id',$adminlogin->id)
  ->orderBy('id', 'desc')
 ->first(); 
 
  $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));

 @endphp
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
      }
    .container{
        padding:unset !important;
    }
    .dt-button{
        
        float:right;
        display:none;
    }
    .buttons-html5{
        
        background:unset;
        border:unset;
    }
    .dataTables_filter{
        margin-bottom:15px;
    }
        
    .select2-container{
            width: -webkit-fill-available !important;
        
    }
    .select2-container .select2-selection--single {

     height:40px;
    
}

.select2-container--default .select2-selection--single .select2-selection__rendered{
     line-height:40px;
    
}
</style>

 <div class="layout-page">
          <!-- Navbar -->

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
           
  <body> 
    <input type="hidden"  id="institute_name" value="{{$adminlogin->business_name}}"   />

    <section class="main" style="">
      <!-- Begin Page Content -->
     
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;">Certificate Designs</b>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered"  width="auto;" style="width:auto !important;" cellspacing="0">
                <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'certificate_list']) }}">
                  <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1" />
                </a>
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Design</th>
                    <th>View</th>
                    <th>Certificate Photo</th>
                 
                  </tr>
                </thead>
                <tbody> 

                <tr>
                    <td >1</td>
                    <td >Design 1</td>
                    <td>
                        <a href="javascript:void(0);"  data-url="/public/certificate-sample1.png"  class="preview_design">
                                     <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible--v1"/>
                                </a>
                        
                    </td>

                   <td>
                       <a href="javascript:void(0);" data-url="/public/certificate-sample1.png"  class="preview_design">
                       <img src="/public/certificate-sample1.png"  style="height:100px;width:140px;"  />
                       </a>
                       </td>
                 
                  </tr> 
                <tr>
                    <td >2</td>
                    <td >Design 2</td>
  <td>
                        <a href="javascript:void(0);"  data-url="/public/certificate-sample2.png"  class="preview_design">
                                     <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible--v1"/>
                                </a>
                        
                    </td>
                   <td>
                        <a href="javascript:void(0);" data-url="/public/certificate-sample2.png"  class="preview_design">
                       <img src="/public/certificate-sample2.png"  style="height:100px;width:140px;"  />
                       </a>
                       </td>
                  
                  </tr> 
               <tr>
                    <td >3</td>
                    <td >Design 3</td>
  <td>
                        <a href="javascript:void(0);"  data-url="/public/certificate-sample3.png"  class="preview_design">
                                     <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible--v1"/>
                                </a>
                        
                    </td>
                   <td>
                        <a href="javascript:void(0);" data-url="/public/certificate-sample3.png"  class="preview_design">
                       <img src="/public/certificate-sample3.png"  style="height:100px;width:140px;"  />
                       </a>
                       </td>
                 
                  </tr> 
               <tr>
                    <td >4</td>
                    <td >Design 4</td>
  <td>
                        <a href="javascript:void(0);"  data-url="/public/certificate-sample4.png"  class="preview_design">
                                     <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible--v1"/>
                                </a>
                        
                    </td>
                   <td>
                        <a href="javascript:void(0);" data-url="/public/certificate-sample4.png"  class="preview_design">
                       <img src="/public/certificate-sample4.png"  style="height:100px;width:140px;"  />
                       </a>
                       </td>
                 
                  </tr> 
                  
               <tr>
                    <td >5</td>
                    <td >Design 5</td>
  <td>
                        <a href="javascript:void(0);"  data-url="/public/certificate-sample5.png"  class="preview_design">
                                     <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible--v1"/>
                                </a>
                        
                    </td>
                   <td>
                        <a href="javascript:void(0);" data-url="/public/certificate-sample5.png"  class="preview_design">
                       <img src="/public/certificate-sample5.png"  style="height:100px;width:140px;"  />
                       </a>
                       </td>
                 
                  </tr> 
               <tr>
                    <td >6</td>
                    <td >Design 6</td>
  <td>
                        <a href="javascript:void(0);"  data-url="/public/assets/images/certificate66.png"  class="preview_design">
                                     <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible--v1"/>
                                </a>
                        
                    </td>
                   <td>
                        <a href="javascript:void(0);" data-url="/public/assets/images/certificate66.png"  class="preview_design">
                       <img src="/public/assets/images/certificate66.png"  style="height:100px;width:140px;"  />
                       </a>
                       </td>
                 
                  </tr> 
                  @if($adminlogin->id == '2792')
                   <tr>
                    <td >7</td>
                    <td >Design 7</td>
  <td>
                        <a href="javascript:void(0);"  data-url="/public/technocad.jpeg"  class="preview_design">
                                     <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible--v1"/>
                                </a>
                        
                    </td>
                   <td>
                        <a href="javascript:void(0);" data-url="/public/technocad.jpeg"  class="preview_design">
                       <img src="/public/technocad.jpeg"  style="height:100px;width:140px;"  />
                       </a>
                       </td>
                 
                  </tr> 
                  
                  @endif
                  @if($adminlogin->id == '2790')
                   <tr>
                    <td >7</td>
                    <td >Design 7</td>
  <td>
                        <a href="javascript:void(0);"  data-url="/public/IIFSP_2790_Certificate.png"  class="preview_design">
                                     <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible--v1"/>
                                </a>
                        
                    </td>
                   <td>
                        <a href="javascript:void(0);" data-url="/public/IIFSP_2790_Certificate.png"  class="preview_design">
                       <img src="/public/IIFSP_2790_Certificate.png"  style="height:100px;width:140px;"  />
                       </a>
                       </td>
                 
                  </tr> 
                  
                  @endif
                  
                  </tbody>
              </table>
            </div>
          </div>
        </div>
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;">
              <b style="font-size:18px;">Student Certificate List</b>
              <a href="javascript:void(0);"  class="btn btn-primary btn-sm add_data">Add New+</a>
            </h3>
            
                       <div class="row ">
                                 
                                 
                                    
                                     <div class="col-lg-4">
                                       <a href="javascript:void(0);" style="  width: max-content;" class="me-3" id="exportButtonExcel"><img width="30" height="30" src="https://img.icons8.com/color/30/export-excel.png" alt="ms-excel"/></a>
                                            <a href="javascript:void(0);" class="mt-4" id="exportButtonPdf"><img width="30" height="30" src="https://img.icons8.com/color/30/export-pdf.png" alt="ms-excel"/></a>

                                </div>
                                
                                   
                                </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
              
                <thead>
                  <tr>
                    <th style="white-space:nowrap;">Sr no.</th>
                      <th>Action</th>
                      <th>Download</th>
                      <th style="white-space:nowrap;">Share On</th>
                    <th style="white-space:nowrap;">Certificate no.</th>
                    <th style="white-space:nowrap;">Student Name</th>
                    <th style="white-space:nowrap;"> Course Name</th>
                    <th style="white-space:nowrap;">Grade</th>
                    <th style="white-space:nowrap;">Issued Date</th>
                    <th style="white-space:nowrap;">Certificate Title</th>
                  
                  </tr>
                </thead>
                <tbody> @foreach($certificates as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                      <td class="d-flex" style="gap:5px;">
                      <a href="javascript:void(0);" data-student_reg="{{$data->student_reg}}" data-completed_month="{{$data->completed_month}}" data-course_duration_manual="{{$data->course_duration_manual}}"  data-pt_obtain_marks="{{$data->pt_obtain_marks}}" data-pt_max_marks="{{$data->pt_max_marks}}" data-th_obtain_marks="{{$data->th_obtain_marks}}" data-th_max_marks="{{$data->th_max_marks}}" data-signature="{{$data->signature}}" data-todate="{{$data->todate}}" data-fromdate="{{$data->fromdate}}" data-id="{{$data->id}}" data-exam_month="{{$data->exam_month}}" data-certificate_course_duration="{{$data->certificate_course_duration}}" data-marks="{{$data->marks}}" data-certificate_no="{{$data->certificate_no}}" data-name="{{$data->name}}" data-standard="{{$data->standard}}" data-father_name="{{$data->father_name}}" data-design="{{$data->design}}"  data-session="{{$data->session}}"  data-title_color="{{$data->title_color}}" data-certificate_title="{{$data->certificate_title}}" data-section="{{$data->section}}" data-course_name="{{$data->course_name}}" data-date="{{$data->date}}" data-grade="{{$data->grade}}" data-institute_sign="{{$data->institute_sign}}" class="edit">
                        <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                      </a>
                      <a href="javascript:void(0);" data-id="{{$data->id}}" class="delete">
                        <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                      </a>
                    </td>
                       <td style="white-space:nowrap;">
                      <form action="{{url('get-certificate')}}" method="get" target="_blank">
                        <input type="hidden" name="id" value="{{$data->id}}" />
                        <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                        <button type="submit" class="btn btn-info btn-sm" data-id="{{$data->id}}" style="">Download</button>
                      </form>
                    </td>
                <td class="text-center" title="Share On Whatsapp"><a href="javascript:void(0);" class="share_to_whatsapp" data-name="{{$data->name}}" data-phone="{{$data->phone}}" data-url="/get-certificate?id={{$data->id}}&affiliate_id={{$data->affiliate_id}}" ><img width="30" height="30" src="https://img.icons8.com/color/30/whatsapp--v1.png" alt="whatsapp--v1"/></a></td>

                    <td style="white-space:nowrap;">{{$data->certificate_no}}</td>
                    <td style="white-space:nowrap;">{{$data->name}}</td>
                    <td style="white-space:nowrap;">{{$data->course_name}}</td>
                    <td style="white-space:nowrap;">{{$data->grade }}</td>
                    <td style="white-space:nowrap;">{{$data->date}}</td>
                    <td style="white-space:nowrap;">{{$data->certificate_title ?? ''}}</td>
                  
                  </tr> @endforeach </tbody>
              </table>
            </div>
          </div>
        </div>
        
  
      <!-- /.container-fluid -->

    </section>
      <!--Add Modal-->
      <div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
              <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Details </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" action="javascript:void(0);"  id="add_form">
                       @csrf <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-12">
                        <label class="form-label" for=""> Select Student</label>
                        <select class="form-control" aria-label="Default select example" name="student_id" id="student_dropdown" class="form-control" style="height: 45px;">
                             @foreach( $all_student as $data)
                             <option value="{{$data->id}}" data-standard="{{$data->standard ?? ''}}" data-subject="{{$data->subject ?? ''}}" data-father_name="{{$data->father_name ?? ''}}">{{$data->name}} - {{$data->standard ?? ''}}({{$data->section ?? ''}})</option>
                             @endforeach </select>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Father Name</label>
                        <input class="form-control" type="text" name="father_name" id="preview_father" value="{{$first_student->father_name ?? ''}}" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Certificate No.</label>
                        <input class="form-control" type="text" name="certificate_no"  required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Certificate Title</label>
                        <input class="form-control" type="text" name="certificate_title" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Title Color </label>
                        <input class="form-control" type="color" name="title_color" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Course Name/Subject</label>
                        <input class="form-control" type="text" name="course_name"  id="preview_subject" value="{{$first_student->subject ?? ''}}"  required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                          @if($adminlogin->id == '2977') 
                        <label class="form-label">Course</label>
                        @else
                        <label class="form-label">Class</label>
                        @endif
                        <input class="form-control" type="text" name="standard" id="preview_standard" value="{{$first_student->standard ?? ''}}"  required  />
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Grade</label>
                        <input class="form-control" type="text" name="grade" required placeholder="A+" />
                      </div>
                       @if($adminlogin->id == '1708')
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">From Date</label>
                        <input class="form-control" type="date" name="fromdate" required placeholder="A+" />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">To Date</label>
                        <input class="form-control" type="date" name="todate" required placeholder="A+" />
                      </div>
                       
                       
                       
                       @endif
                       @if($adminlogin->id == '2792')
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">From Date</label>
                        <input class="form-control" type="date" name="fromdate" required placeholder="A+" />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">To Date</label>
                        <input class="form-control" type="date" name="todate" required placeholder="A+" />
                      </div>
                       
                       
                       
                       @endif
                       
                        <div class="form-group mb-2 col-md-12">
                        <label class="form-label">Signature</label>
                        <input class="form-control" type="file" name="signature"  placeholder="A+" />
                      </div>
                         @if($adminlogin->id == '2342')
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">From Date</label>
                        <input class="form-control" type="date" name="fromdate" required placeholder="A+" />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">To Date</label>
                        <input class="form-control" type="date" name="todate" required placeholder="A+" />
                      </div>
                       
                        
                       
                       @endif
                         @if($adminlogin->id == '1725')
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">From Date</label>
                        <input class="form-control" type="date" name="fromdate" required placeholder="A+" />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">To Date</label>
                        <input class="form-control" type="date" name="todate" required placeholder="A+" />
                      </div>
                       
                        
                       
                       @endif
                         @if($adminlogin->id == '2550')
                           <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Course Duration</label>
                        <input class="form-control" type="text" name="course_duration_manual" required  />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">From Date</label>
                        <input class="form-control" type="date" name="fromdate" required placeholder="A+" />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">To Date</label>
                        <input class="form-control" type="date" name="todate" required placeholder="A+" />
                      </div>
                       
                          <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Marks</label>
                        <input class="form-control" type="text" name="marks"  />
                      </div>  <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Marks</label>
                        <input class="form-control" type="text" name="marks"  />
                      </div>
                       
                       @endif
                       @if($adminlogin->id == '1918')
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Theory Max Marks</label>
                        <input class="form-control" type="text" name="th_max_marks" required  />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Theory Obtain Marks</label>
                        <input class="form-control" type="text" name="th_obtain_marks" required />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Practical Max Marks</label>
                        <input class="form-control" type="text" name="pt_max_marks" required  />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Practical Obtain Marks</label>
                        <input class="form-control" type="text" name="pt_obtain_marks" required />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Course Duration</label>
                        <input class="form-control" type="text" name="course_duration_manual" required  />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Completed (Month)</label>
                        <input class="form-control" type="text" name="completed_month" required  />
                      </div>
                      
                       
                       @endif
                       
                          @if($adminlogin->id == '2384')
                             <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Course Duration</label>
                        <input class="form-control" type="text" name="course_duration_manual" required  />
                      </div>
                          @endif
                          @if($adminlogin->id == '2497')
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Course Duration</label>
                        <input class="form-control" type="text" name="course_duration_manual"  required  />
                      </div>
                       @endif
                          @if($adminlogin->id == '2540')
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Course Duration</label>
                        <input class="form-control" type="text" name="course_duration_manual"  required  />
                      </div>
                       @endif
                       @if($adminlogin->id == '1698')
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Marks</label>
                        <input class="form-control" type="text" name="marks"  />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Course Duration (SEP-24 to JAN-25)</label>
                        <input class="form-control" type="text" name="certificate_course_duration"  />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label" for=""> Exam Month</label>
                        <select class="form-control" aria-label="Default select example" name="exam_month"  class="form-control" style="height: 45px;">
                          
                            <option value="JANUARY">JANUARY</option>
<option value="FEBRUARY">FEBRUARY</option>
<option value="MARCH">MARCH</option>
<option value="APRIL">APRIL</option>
<option value="MAY">MAY</option>
<option value="JUNE">JUNE</option>
<option value="JULY">JULY</option>
<option value="AUGUST">AUGUST</option>
<option value="SEPTEMBER">SEPTEMBER</option>
<option value="OCTOBER">OCTOBER</option>
<option value="NOVEMBER">NOVEMBER</option>
<option value="DECEMBER">DECEMBER</option>

                            
                             </select>
                      </div>
                       @endif
                         @if($adminlogin->id == '2550')
                         
                             <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Student Reg. No.</label>
                        <input class="form-control" type="text" name="student_reg"  placeholder="" />
                        <span class="Error"></span>
                      </div>
                         
                         
                         @endif
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Issued Date</label>
                        <input class="form-control" type="date" name="date" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Session </label>
                     <select class="form-select" name="session" id="check_session" aria-label="Default select example" required>
  <option selected disabled>Open this select</option>
  <option value="2025-2026">2025-2026</option>
  <option value="2024-2025">2024-2025</option>
  <option value="2023-2024">2023-2024</option>
  <option value="32022-2023">2022-2023</option>
</select>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                                                  <label class="form-label">Design </label>

                                             <select class="form-select" name="design" id="check_design" aria-label="Default select example" required>
  <option selected disabled>Open this select</option>
  <option value="Design1">Design 1</option>
  <option value="Design2">Design 2</option>
  <option value="Design3">Design 3</option>
  <option value="Design4">Design 4</option>
  <option value="Design5">Design 5</option>
@if($adminlogin->id == '1674')
  <option value="Design6">Design 6</option>
@elseif($adminlogin->id == '1698')
  <option value="Design6">Design 6</option>
@elseif($adminlogin->id == '1680')
  <option value="Design6">Design 6</option>
@elseif($adminlogin->id == '1574')
  <option value="Design6">Design 6</option>
@elseif($adminlogin->id == '1708')
  <option value="Design6">Design 6</option>
@elseif($adminlogin->id == '1781')
  <option value="Design6">Design 6</option>
@elseif($adminlogin->id == '1918')
  <option value="Design6">Design 6</option>
@else
  <option value="Design66">Design 6</option>
@endif

@if($adminlogin->id == '2792')

 <option value="Technocad">Design 7</option>
@endif
@if($adminlogin->id == '1725')

 <option value="MahiComputer">Design 7</option>
@endif
@if($adminlogin->id == '2550')

 <option value="KausalyaComputer">Design 7</option>
@endif
@if($adminlogin->id == '1725')

 <option value="MahiComputer">Design 7</option>
@endif
@if($adminlogin->id == '2497')

 <option value="Technical Guftgu">Technical Guftgu</option>
@endif
@if($adminlogin->id == '2540')

 <option value="Nursing2540">Design 7</option>
@endif
@if($adminlogin->id == '2384')

 <option value="MAHESHWARI2384">Design 7</option>
@endif

@if($adminlogin->id == '2790')

 <option value="Design_7_2790">Design 7</option>
@endif
</select>
                      </div>
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact">Submit Now</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!--Add Modal -->
      <!--Edit Modal-->
      <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
             <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Details </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-12">
                        <label class="form-label">Student Name</label>
                        <p style="display: block;
    width: 100%;
    height: calc(1.5em + 0.75rem + 2px);
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.5;
    color: #6e707e;
    background-color: #eaecf4;
    background-clip: padding-box;
    border: 1px solid #d1d3e2;
    border-radius: 0.35rem;
    transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
">
                          <span id="name"></span>- <span id="standard"></span>( <span id="section"></span>)
                        </p>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Father Name</label>
                        <input class="form-control" type="text" name="father_name" id="father_name" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Certificate No.</label>
                        <input class="form-control" type="text" name="certificate_no" id="certificate_no" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Certificate Title</label>
                        <input class="form-control" type="text" name="certificate_title" id="certificate_title" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Title Color</label>
                        <input class="form-control" type="color" name="title_color" id="title_color" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Course Name/Subject</label>
                        <input class="form-control" type="text" name="course_name" id="course_name" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Class</label>
                        <input class="form-control" type="text" name="standard" id="standard2" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Grade</label>
                        <input class="form-control" type="text" name="grade" id="grade" required placeholder="A+" />
                      </div>
                      
                          @if($adminlogin->id == '1708')
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">From Date</label>
                        <input class="form-control" type="date" name="fromdate" id="fromdate"  placeholder="A+" />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">To Date</label>
                        <input class="form-control" type="date" name="todate" id="todate" placeholder="A+" />
                      </div>
                       
                     
                       
                       @endif
                       
                          <div class="form-group mb-2 col-md-12">
                        <label class="form-label">Signature</label>
                        <input class="form-control" type="file" name="signature"  placeholder="A+" />
                        
                        <br>
                        <img src=""   style="width:100px;"   id="signature" />
                      </div>
                       
                           @if($adminlogin->id == '2342')
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">From Date</label>
                        <input class="form-control" type="date" name="fromdate" id="fromdate"  placeholder="A+" />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">To Date</label>
                        <input class="form-control" type="date" name="todate" id="todate" placeholder="A+" />
                      </div>
                       
                     
                       
                       @endif
                           @if($adminlogin->id == '1725')
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">From Date</label>
                        <input class="form-control" type="date" name="fromdate" id="fromdate"  placeholder="A+" />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">To Date</label>
                        <input class="form-control" type="date" name="todate" id="todate" placeholder="A+" />
                      </div>
                       
                     
                       
                       @endif
                           @if($adminlogin->id == '2792')
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">From Date</label>
                        <input class="form-control" type="date" name="fromdate" id="fromdate"  placeholder="A+" />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">To Date</label>
                        <input class="form-control" type="date" name="todate" id="todate" placeholder="A+" />
                      </div>
                       
                     
                       
                       @endif
                           @if($adminlogin->id == '2540')
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">From Date</label>
                        <input class="form-control" type="date" name="fromdate" id="fromdate"  placeholder="A+" />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">To Date</label>
                        <input class="form-control" type="date" name="todate" id="todate" placeholder="A+" />
                      </div>
                       
                     
                       
                       @endif
                           @if($adminlogin->id == '2550')
                            <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Course Duration</label>
                        <input class="form-control" type="text" name="course_duration_manual" id="course_duration_manual" required  />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">From Date</label>
                        <input class="form-control" type="date" name="fromdate" id="fromdate"  placeholder="A+" />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">To Date</label>
                        <input class="form-control" type="date" name="todate" id="todate" placeholder="A+" />
                      </div>
                       
                       <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Marks</label>
                        <input class="form-control" type="text" name="marks"  id="marks" />
                      </div>
                       
                       @endif
                       @if($adminlogin->id == '2497')
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Course Duration</label>
                        <input class="form-control" type="text" name="course_duration_manual" id="course_duration_manual" required  />
                      </div>
                       @endif
                       
                        @if($adminlogin->id == '2540')
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Course Duration</label>
                        <input class="form-control" type="text" name="course_duration_manual"  id="course_duration_manual" required  />
                      </div>
                       @endif
                       
                          @if($adminlogin->id == '1918')
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Theory Max Marks</label>
                        <input class="form-control" type="text" name="th_max_marks" id="th_max_marks" required  />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Theory Obtain Marks</label>
                        <input class="form-control" type="text" name="th_obtain_marks" id="th_obtain_marks" required />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Practical Max Marks</label>
                        <input class="form-control" type="text" name="pt_max_marks" id="pt_max_marks" required  />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Practical Obtain Marks</label>
                        <input class="form-control" type="text" name="pt_obtain_marks" id="pt_obtain_marks" required />
                      </div>
                       
                         <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Course Duration</label>
                        <input class="form-control" type="text" name="course_duration_manual" id="course_duration_manual" required  />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Completed (Month)</label>
                        <input class="form-control" type="text" name="completed_month" id="completed_month" required  />
                      </div>
                       @endif
                         @if($adminlogin->id == '2384')
                             <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Course Duration</label>
                        <input class="form-control" type="text" name="course_duration_manual" required  />
                      </div>
                          @endif
                        @if($adminlogin->id == '1698')
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Marks</label>
                        <input class="form-control" type="text" name="marks" id="marks"  />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Course Duration (SEP-24 to JAN-25)</label>
                        <input class="form-control" type="text" name="certificate_course_duration" id="certificate_course_duration"  />
                      </div>
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label" for=""> Exam Month</label>
                        <select class="form-control" aria-label="Default select example" name="exam_month" id="exam_month"  class="form-control" style="height: 45px;">
                          
                            <option value="JANUARY">JANUARY</option>
<option value="FEBRUARY">FEBRUARY</option>
<option value="MARCH">MARCH</option>
<option value="APRIL">APRIL</option>
<option value="MAY">MAY</option>
<option value="JUNE">JUNE</option>
<option value="JULY">JULY</option>
<option value="AUGUST">AUGUST</option>
<option value="SEPTEMBER">SEPTEMBER</option>
<option value="OCTOBER">OCTOBER</option>
<option value="NOVEMBER">NOVEMBER</option>
<option value="DECEMBER">DECEMBER</option>

                            
                             </select>
                      </div>
                       @endif
                       
                         @if($adminlogin->id == '2550')
                         
                             <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Student Reg. No.</label>
                        <input class="form-control" type="text" name="student_reg" id="student_reg" placeholder="" />
                        <span class="Error"></span>
                      </div>
                         
                         
                         @endif
                     
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Issued Date</label>
                        <input class="form-control" type="date" name="date" id="date" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      
                        <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Session </label>
                     <select class="form-select" name="session" id="session" aria-label="Default select example" required>
  <option selected disabled>Open this select</option>
  <option value="2025-2026">2025-2026</option>
  <option value="2024-2025">2024-2025</option>
  <option value="2023-2024">2023-2024</option>
  <option value="32022-2023">2022-2023</option>
</select>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                                                  <label class="form-label">Design </label>

<select class="form-select" name="design" id="design" aria-label="Default select example" required>
  <option selected disabled>Open this select</option>
  <option value="Design1">Design 1</option>
  <option value="Design2">Design 2</option>
  <option value="Design3">Design 3</option>
  <option value="Design4">Design 4</option>
  <option value="Design5">Design 5</option>
@if($adminlogin->id == '1674')
  <option value="Design6">Design 6</option>
@elseif($adminlogin->id == '1698')
  <option value="Design6">Design 6</option>
@elseif($adminlogin->id == '1680')
  <option value="Design6">Design 6</option>
@elseif($adminlogin->id == '1574')
  <option value="Design6">Design 6</option>
@elseif($adminlogin->id == '1708')
  <option value="Design6">Design 6</option>
@elseif($adminlogin->id == '1781')
  <option value="Design6">Design 6</option>
@elseif($adminlogin->id == '1918')
  <option value="Design6">Design 6</option>
@else
  <option value="Design66">Design 6</option>
@endif
  @if($adminlogin->id == '1725')

 <option value="MahiComputer">Design 7</option>
@endif
@if($adminlogin->id == '2550')

 <option value="KausalyaComputer">Design 7</option>
@endif
@if($adminlogin->id == '2497')

 <option value="Technical Guftgu">Technical Guftgu</option>
@endif

@if($adminlogin->id == '2540')

 <option value="Nursing2540">Design 7</option>
@endif

@if($adminlogin->id == '2792')

 <option value="Technocad">Design 7</option>
@endif
@if($adminlogin->id == '2384')

 <option value="MAHESHWARI2384">Design 7</option>
@endif

@if($adminlogin->id == '2790')

 <option value="Design_7_2790">Design 7</option>
@endif

</select>
                      </div>
                   
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact">Submit Now</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!--Edit Modal-->
      <!--Delete Modal-->
      <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
                      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <form method="POST" id="delete_yes">
              <div class="modal-body"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
                <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary" id="remove">Done</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!--Delete Modal-->
    
    <!--Design Modal-->
          <div class="modal fade" id="designModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
        <div class="modal-dialog  modal-lg" role="document">
          <div class="modal-content">
                      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
           <div class="design-content text-center ">
               
               <img class="mb-4" src=""  id="design-image" style="height:400px;"   />
           </div>
          </div>
        </div>
      </div>
    <!--Design Modal-->
     <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

    <script>
    
              const { jsPDF } = window.jspdf;


      $('.add_data').on('click', function(e) {
        $('#add_modal').modal('show');
      });
      $('#add_form').submit(function(e) {
          
         
           var check_session = $('#check_session').find('option:selected').val();
           var check_design = $('#check_design').find('option:selected').val();
          
          
          if(check_session == 'Open this select'){
          
          return;
          }
          if(check_design == 'Open this select'){
          
          return;
          }
          
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('add_student_certificate_details')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#add_modal').modal('hide');
            swal("Certificate  Details Added  Successfully", "", "success", {
              button: "OK",
            }).then((value) => {
              location.reload();
            });
            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "Call Log not Submited", "error");
            $("#btn_contact").prop('disabled', false);
          }
        });
      });
      $('.delete').on('click', function(e) {
        var id = $(this).attr("data-id");
        $('#deleted_id').val(id);
        $('#deleteModal').modal('show');
      });
      // Delete Yes 
      $('#delete_yes').submit(function(e) {
        $("#remove").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('delete_certificates')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#deleteModal').modal('hide');
            swal("Data Deleted  Successfully", "", "success", {
              button: "OK",
            }).then((value) => {
              location.reload();
            });
            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "Data not deleted ", "error");
            $("#btn_contact").prop('disabled', false);
          }
        });
      });
      // Update Call Logs
      $('.edit').on('click', function(e) {
        var id = $(this).attr("data-id");
        var name = $(this).attr("data-name");
        var standard = $(this).attr("data-standard");
        var section = $(this).attr("data-section");
        var course_name = $(this).attr("data-course_name");
        var date = $(this).attr("data-date");
        var grade = $(this).attr("data-grade");
        var institute_sign = $(this).attr("data-institute_sign");
        var certificate_no = $(this).attr("data-certificate_no");
        var note = $(this).attr("data-note");
        var father_name = $(this).attr("data-father_name");
        var certificate_title = $(this).attr("data-certificate_title");
        var title_color = $(this).attr("data-title_color");
        var session = $(this).attr("data-session");
        var design = $(this).attr("data-design");
        var certificate_course_duration = $(this).attr("data-certificate_course_duration");
        var exam_month = $(this).attr("data-exam_month");
        var marks = $(this).attr("data-marks");
        var signature = $(this).attr("data-signature");
        var fromdate = $(this).attr("data-fromdate");
        var todate = $(this).attr("data-todate");
        var th_max_marks = $(this).attr("data-th_max_marks");
        var th_obtain_marks = $(this).attr("data-th_obtain_marks");
        var pt_max_marks = $(this).attr("data-pt_max_marks");
        var pt_obtain_marks = $(this).attr("data-pt_obtain_marks");
        var course_duration_manual = $(this).attr("data-course_duration_manual");
        var completed_month = $(this).attr("data-completed_month");
        var student_reg = $(this).attr("data-student_reg");
        
        
        $('#id').val(id);
        $('#name').text(name);
        $('#standard').text(standard);
        $('#section').text(section);
        $('#course_name').val(course_name);
        $('#date').val(date);
        $('#grade').val(grade);
        $('#institute_sign').val(institute_sign);
        $('#certificate_no').val(certificate_no);
        $('#father_name').val(father_name);
        $('#certificate_title').val(certificate_title);
        $('#title_color').val(title_color);
        $('#standard2').val(standard);
        $('#session').val(session);
        $('#design').val(design);
        $('#certificate_course_duration').val(certificate_course_duration);
        $('#exam_month').val(exam_month);
        $('#marks').val(marks);
        $('#fromdate').val(fromdate);
        $('#todate').val(todate);
        $('#th_max_marks').val(th_max_marks);
        $('#th_obtain_marks').val(th_obtain_marks);
        $('#pt_max_marks').val(pt_max_marks);
        $('#pt_obtain_marks').val(pt_obtain_marks);
        $('#course_duration_manual').val(course_duration_manual);
        $('#completed_month').val(completed_month);
        $('#student_reg').val(student_reg);
        
        $('#signature').attr('src', signature);
        
        
        $('#edit_modal').modal('show');
      });
      $('#edit_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('edit_student_certificate_details')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#edit_modal').modal('hide');
            swal("Details  Updated  Successfully", "", "success", {
              button: "OK",
            }).then((value) => {
              location.reload();
            });
            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "Call Log not Submited", "error");
            $("#btn_contact").prop('disabled', false);
          }
        });
      });
     $('.all_plan_modal').on('click', function(e) {
        $('#getpremiummodal').modal('show');
      });
         $('.ifstartup').on('click', function(e) {
        $('#getpremiummodal').modal('show');
      });
       $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');

        
  });
  
  
       $(".preview_design").click(function() {
           
             var url = $(this).attr("data-url");
             
              $('#design-image').attr('src', url);
              $("#designModal").modal('show');

        
  });
  
  
  // Dropdown change value  father_name
  
  $(document).ready(function() {
    
    // 1. Select2 change event - FIRES when student selected
    $(document).on('select2:select', '#student_dropdown', function(e) {

        var student_id = $(this).val();
        var father_name = $(this).find('option:selected').data('father_name');
        var standard = $(this).find('option:selected').data('standard');

        // Fill preview fields
        $('#preview_father').val(father_name);
        $('#preview_standard').val(standard);
    });
    
    // 2. Open modal + Initialize Select2 PROPERLY
    $('.add_data').on('click', function(e) {
        e.preventDefault();
        $('#add_modal').modal('show');
    });
    
    // 3. Initialize Select2 AFTER modal fully opens
    $('#add_modal').on('shown.bs.modal', function() {
        // Destroy existing Select2 if any, then recreate
        if ($('#student_dropdown').hasClass('select2-hidden-accessible')) {
            $('#student_dropdown').select2('destroy');
        }
        
        $('#student_dropdown').select2({
            dropdownParent: $('#add_modal'),
            placeholder: 'Select Student',
            allowClear: true
        });
    });
    
    // 4. Clean up Select2 when modal closes
    $('#add_modal').on('hidden.bs.modal', function() {
        if ($('#student_dropdown').hasClass('select2-hidden-accessible')) {
            $('#student_dropdown').select2('destroy');
        }
        // Clear fields
        $('#preview_father, #preview_standard, #preview_admission_no').val('');
    });
});
    
                                $(document).on('click', '.share_to_whatsapp', function() {
                                
    // Get the dynamic data from data attributes and input fields
    var studentName = $(this).data('name').toUpperCase(); // Convert to uppercase
    var studentPhone = $(this).data('phone'); // Convert to uppercase
    var url = $(this).data('url'); // Convert to uppercase
    var instituteName = $('#institute_name').val().toUpperCase(); // Convert to uppercase


    // Construct the personalized message with bold formatting using '*'
    var message = "Hello, *" + studentName + "*\n\n" +
                  "Download  your Certificate here \n\n" +
                  "*" + url + "*\n\n" +
                  "Team\n*" + instituteName + "*\n\n";
                  
    // URL encode the message for proper formatting in the WhatsApp link
    var encodedMessage = encodeURIComponent(message);
        var isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);
 if (isMobile) {
        var whatsappUrl = "whatsapp://send?phone=91" + studentPhone + "&text=" + encodedMessage;
    } else {
        var whatsappUrl = "https://wa.me/91" + studentPhone + "?text=" + encodedMessage;
    }
    // Construct the WhatsApp sharing URL

    // Open WhatsApp with the constructed message
    window.open(whatsappUrl, '_blank');
});


$('#exportButtonExcel').on('click', function() {
     var affiliate_id = $('#affiliate_id').val();

    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        data: {
            affiliate_id: affiliate_id,
            data_name: "certificate_list"
          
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
                formData.append('file', blob, 'certificates.xlsx');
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
                            downloadLink.download = 'certificates.xlsx';  // File name for download
                            document.body.appendChild(downloadLink);
                            downloadLink.click();
                            document.body.removeChild(downloadLink);  // Clean up
                        } else {
                            alert('File uploaded but no download link found.');
                        }
                    },
                    error: function() {
                        alert('Failed to upload file.');
                    }
                });
                
 }else{
     
     saveAs(blob, 'certificates.xlsx');

 }
            }
        }
    });
});


$('#exportButtonPdf').on('click', function() {
    var affiliate_id = $('#affiliate_id').val();
    
    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        data: {
            affiliate_id: affiliate_id,
            data_name: "certificate_list"
        },
        success: function(response) {
            var result = JSON.parse(response);
            if (result.data) {
                // Remove anchor tags and their contents from the data
                var cleanedData = result.data.map(function(row, index) {
                    var cleanedRow = Object.assign({}, row);
                    cleanedRow["Sr No."] = index + 1; // Add "Sr No." column with sequential numbers
                    for (var key in cleanedRow) {
                        if (cleanedRow.hasOwnProperty(key) && typeof cleanedRow[key] === 'string') {
                            cleanedRow[key] = cleanedRow[key].replace(/<a\b[^>]>(.?)<\/a>/g, '');
                        }
                    }
                    return cleanedRow;
                });

                // Get the table headers from the keys of the first object
                let headers = Object.keys(cleanedData[0]);

                // Move "Sr No." to the first column position
                headers = ["Sr No.", ...headers.filter(header => header !== "Sr No.")];

                // Create a new jsPDF instance in landscape mode
                const doc = new jsPDF('l', 'mm', 'a4');

                // Set font size to be smaller
                const fontSize = 8; // Smaller font size
                doc.setFontSize(fontSize);

                // Calculate column widths
                const pageWidth = doc.internal.pageSize.width - 20; // Page width with margin
                const columnCount = headers.length;
                const columnWidth = pageWidth / columnCount; // Divide the available page width by the number of columns

                // Generate the PDF table
                doc.autoTable({
                    head: [headers],
                    body: cleanedData.map(row => headers.map(header => String(row[header] || ''))),
                    theme: 'grid', // Optional: 'grid', 'striped', 'plain'
                    styles: {
                        fontSize: fontSize, // Apply the smaller font size
                        cellPadding: 1, // Adjust padding for smaller font
                        overflow: 'linebreak'
                    },
                    headStyles: {
                        fillColor: [22, 160, 133], // Custom header background color
                        textColor: [255, 255, 255], // Custom header text color
                        fontSize: fontSize + 1, // Slightly larger font size for headers
                        fontStyle: 'bold'
                    },
                    columnStyles: headers.reduce((styles, header, index) => {
                        styles[index] = { cellWidth: columnWidth };
                        return styles;
                    }, {}),
                    margin: { top: 10 }, // Adjust margin as needed
                    pageBreak: 'auto', // Automatically handle page breaks if needed
                    startY: 20 // Adjust the starting vertical position
                });
                
                // Detect Android Device
                var isAndroid = /Android/i.test(navigator.userAgent);
                
                if (isAndroid) {
                    // Convert PDF to Blob
                    var pdfBlob = doc.output('blob');
                    
                    // Prepare FormData to send the file
                    var formData = new FormData();
                    formData.append('file', pdfBlob, 'certificates.pdf');
                    formData.append('affiliate_id', affiliate_id); // additional data

                    // Send the PDF file to the server
                    $.ajax({
                        url: "{{url('save_excel_file/admission_inquiry')}}",
                        type: 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            // Assuming the response contains the file path
                            if (response.data) {
                                // Trigger file download from server
                                var downloadLink = document.createElement('a');
                                downloadLink.href = response.data;  // Path to the file on the server
                                downloadLink.download = 'certificates.pdf';  // File name for download
                                document.body.appendChild(downloadLink);
                                downloadLink.click();
                                document.body.removeChild(downloadLink);  // Clean up
                            } else {
                                console.log('File uploaded but no download link found.');
                            }
                        },
                        error: function() {
                            console.log('Failed to upload PDF file.');
                        }
                    });
                } else {
                    // Non-Android devices: Directly download the PDF
                    doc.save('certificates.pdf');
                }
            }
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
</script> @endif