@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
 @php 
 $certificates=DB::table('app_program_affiliate_student_certificate')
 ->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_student_certificate.student_id') 
 ->select('app_program_affiliate_student_certificate.*','app_program_enquiries.name','app_program_enquiries.section','app_program_enquiries.standard') 
 ->where('app_program_affiliate_student_certificate.affiliate_id',$teacherlogin->affiliate_id)
 ->where('app_program_enquiries.course_status', 0)
 ->orderBy('id', 'desc')
 ->get(); 
 
 
 $plan = DB::table('app_program_premuim')->where('affiliate_id',$teacherlogin->affiliate_id)->first();
 $all_student = DB::table('app_program_enquiries')
 ->where('is_admission','=','1')
 ->where('app_program_enquiries.course_status', 0)
 ->where('admission_status','=','1')
 ->where('status','=','DONE')
 ->where('delete_status','=','0')
 ->where('affiliate_id',$teacherlogin->affiliate_id)
  ->orderBy('id', 'desc')
 ->get(); 
 
 $first_student = DB::table('app_program_enquiries')
 ->where('is_admission','=','1')
 ->where('app_program_enquiries.course_status', 0)
 
 ->where('admission_status','=','1')
 ->where('status','=','DONE')
 ->where('delete_status','=','0')
 ->where('affiliate_id',$teacherlogin->affiliate_id)
  ->orderBy('id', 'desc')
 ->first(); 
 
  $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));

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
    }
    .buttons-html5{
        
        background:unset;
        border:unset;
    }
    .dataTables_filter{
        margin-bottom:15px;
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
                        <a href="javascript:void(0);"  data-url="https://partner.digitalclassworld.com/public/certificate-sample1.png"  class="preview_design">
                                     <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible--v1"/>
                                </a>
                        
                    </td>

                   <td>
                       <a href="javascript:void(0);" data-url="https://partner.digitalclassworld.com/public/certificate-sample1.png"  class="preview_design">
                       <img src="https://partner.digitalclassworld.com/public/certificate-sample1.png"  style="height:100px;width:140px;"  />
                       </a>
                       </td>
                 
                  </tr> 
                <tr>
                    <td >2</td>
                    <td >Design 2</td>
  <td>
                        <a href="javascript:void(0);"  data-url="https://partner.digitalclassworld.com/public/certificate-sample2.png"  class="preview_design">
                                     <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible--v1"/>
                                </a>
                        
                    </td>
                   <td>
                        <a href="javascript:void(0);" data-url="https://partner.digitalclassworld.com/public/certificate-sample2.png"  class="preview_design">
                       <img src="https://partner.digitalclassworld.com/public/certificate-sample2.png"  style="height:100px;width:140px;"  />
                       </a>
                       </td>
                  
                  </tr> 
               <tr>
                    <td >3</td>
                    <td >Design 3</td>
  <td>
                        <a href="javascript:void(0);"  data-url="https://partner.digitalclassworld.com/public/certificate-sample3.png"  class="preview_design">
                                     <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible--v1"/>
                                </a>
                        
                    </td>
                   <td>
                        <a href="javascript:void(0);" data-url="https://partner.digitalclassworld.com/public/certificate-sample3.png"  class="preview_design">
                       <img src="https://partner.digitalclassworld.com/public/certificate-sample3.png"  style="height:100px;width:140px;"  />
                       </a>
                       </td>
                 
                  </tr> 
               <tr>
                    <td >4</td>
                    <td >Design 4</td>
  <td>
                        <a href="javascript:void(0);"  data-url="https://partner.digitalclassworld.com/public/certificate-sample4.png"  class="preview_design">
                                     <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible--v1"/>
                                </a>
                        
                    </td>
                   <td>
                        <a href="javascript:void(0);" data-url="https://partner.digitalclassworld.com/public/certificate-sample4.png"  class="preview_design">
                       <img src="https://partner.digitalclassworld.com/public/certificate-sample4.png"  style="height:100px;width:140px;"  />
                       </a>
                       </td>
                 
                  </tr> 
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
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'certificate_list']) }}">
                  <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1" />
                </a>
                <thead>
                  <tr>
                    <th style="white-space:nowrap;">Sr no.</th>
                      <th>Action</th>
                      <th>Download</th>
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
                      <a href="javascript:void(0);" data-id="{{$data->id}}" data-certificate_no="{{$data->certificate_no}}" data-name="{{$data->name}}" data-standard="{{$data->standard}}" data-father_name="{{$data->father_name}}" data-design="{{$data->design}}"  data-session="{{$data->session}}"  data-title_color="{{$data->title_color}}" data-certificate_title="{{$data->certificate_title}}" data-section="{{$data->section}}" data-course_name="{{$data->course_name}}" data-date="{{$data->date}}" data-grade="{{$data->grade}}" data-institute_sign="{{$data->institute_sign}}" class="edit">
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
                       @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-12">
                        <label class="form-label" for=""> Select Student</label>
                        <select class="form-control" aria-label="Default select example" name="student_id" id="student_dropdown" class="form-control" style="height: 45px;">
                             @foreach( $all_student as $data)
                             <option value="{{$data->id}}" data-standard="{{$data->standard ?? ''}}" data-subject="{{$data->subject ?? ''}}" data-father_name="{{$data->father_name ?? ''}}">{{$data->name}} - {{$data->standard ?? ''}}({{$data->section ?? ''}})</option>
                             @endforeach </select>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Father Name</label>
                        <input class="form-control" type="text" name="father_name" id="preview_father" value="{{$first_student->father_name ?? ''}}" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Certificate No.</label>
                        <input class="form-control" type="text" name="certificate_no"  required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Certificate Title</label>
                        <input class="form-control" type="text" name="certificate_title" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Title Color </label>
                        <input class="form-control" type="color" name="title_color" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Course Name/Subject</label>
                        <input class="form-control" type="text" name="course_name"  id="preview_subject" value="{{$first_student->subject ?? ''}}"  required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                           @if($teacherlogin->affiliate_id == '2977') 
                        <label class="form-label">Course</label>
                        @else
                        <label class="form-label">Class</label>
                        @endif
                        <input class="form-control" type="text" name="standard" id="preview_stndard" value="{{$first_student->standard ?? ''}}"  required placeholder="A+" />
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Grade</label>
                        <input class="form-control" type="text" name="grade" required placeholder="A+" />
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Issued Date</label>
                        <input class="form-control" type="date" name="date" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Session </label>
                     <select class="form-select" name="session" id="check_session" aria-label="Default select example" required>
  <option selected disabled>Open this select</option>
  <option value="2025-2026">2025-2026</option>
  <option value="2024-2025">2024-2025</option>
  <option value="2023-2024">2023-2024</option>
  <option value="32022-2023">2022-2023</option>
</select>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                                                  <label class="form-label">Design </label>

                                             <select class="form-select" name="design" id="check_design" aria-label="Default select example" required>
  <option selected disabled>Open this select</option>
  <option value="Design1">Design 1</option>
  <option value="Design2">Design 2</option>
  <option value="Design3">Design 3</option>
  <option value="Design4">Design 4</option>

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
                    <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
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
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Father Name</label>
                        <input class="form-control" type="text" name="father_name" id="father_name" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Certificate No.</label>
                        <input class="form-control" type="text" name="certificate_no" id="certificate_no" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Certificate Title</label>
                        <input class="form-control" type="text" name="certificate_title" id="certificate_title" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Title Color</label>
                        <input class="form-control" type="color" name="title_color" id="title_color" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Course Name/Subject</label>
                        <input class="form-control" type="text" name="course_name" id="course_name" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                           @if($teacherlogin->affiliate_id == '2977') 
                        <label class="form-label">Course</label>
                        @else
                        <label class="form-label">Class</label>
                        @endif
                        <input class="form-control" type="text" name="standard" id="standard2" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Grade</label>
                        <input class="form-control" type="text" name="grade" id="grade" required placeholder="A+" />
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Issued Date</label>
                        <input class="form-control" type="date" name="date" id="date" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      
                        <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Session </label>
                     <select class="form-select" name="session" id="session" aria-label="Default select example" required>
  <option selected disabled>Open this select</option>
  <option value="2025-2026">2025-2026</option>
  <option value="2024-2025">2024-2025</option>
  <option value="2023-2024">2023-2024</option>
  <option value="32022-2023">2022-2023</option>
</select>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                                                  <label class="form-label">Design </label>

                                             <select class="form-select" name="design" id="design" aria-label="Default select example" required>
  <option selected disabled>Open this select</option>
  <option value="Design1">Design 1</option>
  <option value="Design2">Design 2</option>
  <option value="Design3">Design 3</option>
  <option value="Design4">Design 4</option>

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
                <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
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
    <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script>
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
  
    $("#student_dropdown").change(function() {
        
           
   
      var student_id = $(this).val();
        var father_name = $(this).find('option:selected').data('father_name');
        var subject = $(this).find('option:selected').data('subject');
        var standard = $(this).find('option:selected').data('standard');
        
        $('#preview_father').val(father_name);
        $('#preview_subject').val(subject);
        $('#preview_standard').val(standard);
        
   
    
    
    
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
window.location = "{{ url('staff/login')}}";
</script> @endif