@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php
$exam_schedule = DB::table('app_program_exam_schedule')->where('affiliate_id',$teacherlogin->affiliate_id)->orderBy('id', 'desc')->get();
$plan = DB::table('app_program_premuim')->where('affiliate_id',$teacherlogin->affiliate_id)->first();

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
           
             <body> @if($plan === null)
             <a href="javascript:void(0);" class="all_plan_modal">
      <section class="main" style="">
        <!-- Begin Page Content -->
       
          <!-- DataTales Example -->
          <div class="card shadow mb-4 all_plan_modal">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
                <b style="font-size:18px;">Exam Schedule List</b>
                <a href="javascript:void(0);"  class="btn btn-primary btn-sm all_plan_modal">Add New+</a>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                  <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'exam_schedule']) }}">
                    <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1" />
                  </a>
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Class</th>
                      <th>Subject</th>
                      <th>Date</th>
                      <th>Start Time</th>
                      <th>Duration</th>
                      <th>Room No</th>
                      <th>Max Marks</th>
                      <th>Min Marks</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($exam_schedule as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td>{{$data->standard}}</td>
                      <td>{{$data->subject}}</td>
                      <td>{{$data->date}}</td>
                      <td>{{$data->start_time}}</td>
                      <td>{{$data->duration}}</td>
                      <td>{{$data->room_no}}</td>
                      <td>{{$data->max_marks}}</td>
                      <td>{{$data->min_marks}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" data-subject="{{$data->subject}}" data-standard="{{$data->standard}}" data-room_no="{{$data->room_no}}" data-date="{{$data->date}}" data-start_time="{{$data->start_time}}" data-duration="{{$data->duration}}" data-min_marks="{{$data->min_marks}}" data-max_marks="{{$data->max_marks}}" class="edit">
                          <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                        </a>
                        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" class="delete">
                          <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                        </a>
                      </td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
   
        <!-- /.container-fluid -->
        <!--Add Modal-->
        <div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
            
       <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Exam Schedule</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form">
                    <form method="post" id="add_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                      <div class="row">
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Class</label>
                          <input class="form-control" type="text" name="standard" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Subject</label>
                          <input class="form-control" type="text" name="subject" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Date</label>
                          <input class="form-control" type="date" name="date" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Start Time</label>
                          <input class="form-control" type="time" name="start_time" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Duration</label>
                          <input class="form-control" type="number" name="duration" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Room No.</label>
                          <input class="form-control" type="number" name="room_no" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Max Marks</label>
                          <input class="form-control" type="number" name="max_marks" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Min Marks</label>
                          <input class="form-control" type="number" name="min_marks" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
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
          <div class="modal-dialog">
            <div class="modal-content">
           
              
               <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Exam Schedule</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form">
                    <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                      <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                      <div class="row">
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Class</label>
                          <input class="form-control" type="text" name="standard" id="standard" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Subject</label>
                          <input class="form-control" type="text" name="subject" id="subject" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Date</label>
                          <input class="form-control" type="date" name="date" id="date" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Start Time</label>
                          <input class="form-control" type="time" name="start_time" id="start_time" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Duration</label>
                          <input class="form-control" type="number" name="duration" id="duration" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Room No.</label>
                          <input class="form-control" type="number" name="room_no" id="room_no" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Max Marks</label>
                          <input class="form-control" type="number" name="max_marks" id="max_marks" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Min Marks</label>
                          <input class="form-control" type="number" name="min_marks" id="min_marks" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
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
                  <button type="submit" class="btn btn-primary" id="remove" >Done</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <!--Delete Modal-->
      </section>
    </a>
    @else
    @if($plan->package === "Premium") 
    <section class="main" style="">
      <!-- Begin Page Content -->
   
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;">Exam Schedule List</b>
              <a href="javascript:void(0);"  class="btn btn-primary btn-sm add_complain">Add New+</a>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'exam_schedule']) }}">
                  <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1" />
                </a>
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Class</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th>Start Time</th>
                    <th>Duration</th>
                    <th>Room No</th>
                    <th>Max Marks</th>
                    <th>Min Marks</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody> @foreach($exam_schedule as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$data->standard}}</td>
                    <td>{{$data->subject}}</td>
                    <td>{{$data->date}}</td>
                    <td>{{$data->start_time}}</td>
                    <td>{{$data->duration}}</td>
                    <td>{{$data->room_no}}</td>
                    <td>{{$data->max_marks}}</td>
                    <td>{{$data->min_marks}}</td>
                    <td class="d-flex" style="gap:5px;">
                      <a href="javascript:void(0);" disabled data-id="{{$data->id}}" data-subject="{{$data->subject}}" data-standard="{{$data->standard}}" data-room_no="{{$data->room_no}}" data-date="{{$data->date}}" data-start_time="{{$data->start_time}}" data-duration="{{$data->duration}}" data-min_marks="{{$data->min_marks}}" data-max_marks="{{$data->max_marks}}" class="edit">
                        <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                      </a>
                      <a href="javascript:void(0);" disabled data-id="{{$data->id}}" class="delete">
                        <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                      </a>
                    </td>
                  </tr> @endforeach </tbody>
              </table>
            </div>
          </div>
        </div>
   
      <!-- /.container-fluid -->
      <!--Add Modal-->
      <div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Exam Schedule</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="add_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Class</label>
                        <input class="form-control" type="text" name="standard" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Subject</label>
                        <input class="form-control" type="text" name="subject" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Date</label>
                        <input class="form-control" type="date" name="date" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Start Time</label>
                        <input class="form-control" type="time" name="start_time" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Duration</label>
                        <input class="form-control" type="number" name="duration" maxlength="1" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Room No.</label>
                        <input class="form-control" type="number" name="room_no" maxlength="1" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Max Marks</label>
                        <input class="form-control" type="number" name="max_marks" maxlength="1" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Min Marks</label>
                        <input class="form-control" type="number" name="min_marks" maxlength="1" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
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
        <div class="modal-dialog">
          <div class="modal-content">
                    
               <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Exam Schedule</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Class</label>
                        <input class="form-control" type="text" name="standard" id="standard" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Subject</label>
                        <input class="form-control" type="text" name="subject" id="subject" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Date</label>
                        <input class="form-control" type="date" name="date" id="date" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Start Time</label>
                        <input class="form-control" type="time" name="start_time" id="start_time" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Duration</label>
                        <input class="form-control" type="number" name="duration" id="duration" maxlength="1" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Room No.</label>
                        <input class="form-control" type="number" name="room_no" id="room_no" maxlength="1" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Max Marks</label>
                        <input class="form-control" type="number" name="max_marks" id="max_marks" maxlength="1" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Min Marks</label>
                        <input class="form-control" type="number" name="min_marks" id="min_marks" maxlength="1" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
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
                <button type="submit" class="btn btn-primary" id="remove" >Done</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!--Delete Modal-->
    </section>
    @elseif($plan->package === "Free Trial")
    <section class="main" style="">
      <!-- Begin Page Content -->
   
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;">Exam Schedule List</b>
              <a href="javascript:void(0);"  class="btn btn-primary btn-sm add_complain">Add New+</a>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Class</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th>Start Time</th>
                    <th>Duration</th>
                    <th>Room No</th>
                    <th>Max Marks</th>
                    <th>Min Marks</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody> @foreach($exam_schedule as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$data->standard}}</td>
                    <td>{{$data->subject}}</td>
                    <td>{{$data->date}}</td>
                    <td>{{$data->start_time}}</td>
                    <td>{{$data->duration}}</td>
                    <td>{{$data->room_no}}</td>
                    <td>{{$data->max_marks}}</td>
                    <td>{{$data->min_marks}}</td>
                    <td class="d-flex" style="gap:5px;">
                      <a href="javascript:void(0);" disabled data-id="{{$data->id}}" data-subject="{{$data->subject}}" data-standard="{{$data->standard}}" data-room_no="{{$data->room_no}}" data-date="{{$data->date}}" data-start_time="{{$data->start_time}}" data-duration="{{$data->duration}}" data-min_marks="{{$data->min_marks}}" data-max_marks="{{$data->max_marks}}" class="edit">
                        <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                      </a>
                      <a href="javascript:void(0);" disabled data-id="{{$data->id}}" class="delete">
                        <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                      </a>
                    </td>
                  </tr> @endforeach </tbody>
              </table>
            </div>
          </div>
        </div>
     
      <!-- /.container-fluid -->
      <!--Add Modal-->
      <div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Exam Schedule</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="add_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Class</label>
                        <input class="form-control" type="text" name="standard" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Subject</label>
                        <input class="form-control" type="text" name="subject" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Date</label>
                        <input class="form-control" type="date" name="date" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Start Time</label>
                        <input class="form-control" type="time" name="start_time" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Duration</label>
                        <input class="form-control" type="number" name="duration" maxlength="1" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Room No.</label>
                        <input class="form-control" type="number" name="room_no" maxlength="1" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Max Marks</label>
                        <input class="form-control" type="number" name="max_marks" maxlength="1" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Min Marks</label>
                        <input class="form-control" type="number" name="min_marks" maxlength="1" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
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
        <div class="modal-dialog">
          <div class="modal-content">
                    
               <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Exam Schedule</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Class</label>
                        <input class="form-control" type="text" name="standard" id="standard" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Subject</label>
                        <input class="form-control" type="text" name="subject" id="subject" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Date</label>
                        <input class="form-control" type="date" name="date" id="date" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Start Time</label>
                        <input class="form-control" type="time" name="start_time" id="start_time" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Duration</label>
                        <input class="form-control" type="number" name="duration" id="duration" maxlength="1" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Room No.</label>
                        <input class="form-control" type="number" name="room_no" id="room_no" maxlength="1" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Max Marks</label>
                        <input class="form-control" type="number" name="max_marks" id="max_marks" maxlength="1" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Min Marks</label>
                        <input class="form-control" type="number" name="min_marks" id="min_marks" maxlength="1" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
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
                <button type="submit" class="btn btn-primary" id="remove" >Done</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!--Delete Modal-->
    </section> 
    @elseif($plan->package === "Start-Up Plan") 
    <a href="javascript:void(0);" class="ifstartup">
      <section class="main" style="">
        <!-- Begin Page Content -->
    
          <!-- DataTales Example -->
          <div class="card shadow mb-4 ifstartup">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;">
                <b style="font-size:18px;color:black;">Exam Schedule List</b>
                <a href="javascript:void(0);"  class="btn btn-primary btn-sm ifstartup">Add New+</a>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Class</th>
                      <th>Subject</th>
                      <th>Date</th>
                      <th>Start Time</th>
                      <th>Duration</th>
                      <th>Room No</th>
                      <th>Max Marks</th>
                      <th>Min Marks</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($exam_schedule as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td>{{$data->standard}}</td>
                      <td>{{$data->subject}}</td>
                      <td>{{$data->date}}</td>
                      <td>{{$data->start_time}}</td>
                      <td>{{$data->duration}}</td>
                      <td>{{$data->room_no}}</td>
                      <td>{{$data->max_marks}}</td>
                      <td>{{$data->min_marks}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" data-subject="{{$data->subject}}" data-standard="{{$data->standard}}" data-room_no="{{$data->room_no}}" data-date="{{$data->date}}" data-start_time="{{$data->start_time}}" data-duration="{{$data->duration}}" data-min_marks="{{$data->min_marks}}" data-max_marks="{{$data->max_marks}}" class="edit">
                          <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                        </a>
                        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" class="delete">
                          <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                        </a>
                      </td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
       
        <!-- /.container-fluid -->
        <!--Add Modal-->
        <div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Exam Schedule</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form">
                    <form method="post" id="add_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                      <div class="row">
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Class</label>
                          <input class="form-control" type="text" name="standard" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Subject</label>
                          <input class="form-control" type="text" name="subject" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Date</label>
                          <input class="form-control" type="date" name="date" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Start Time</label>
                          <input class="form-control" type="time" name="start_time" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Duration</label>
                          <input class="form-control" type="number" name="duration" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Room No.</label>
                          <input class="form-control" type="number" name="room_no" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Max Marks</label>
                          <input class="form-control" type="number" name="max_marks" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Min Marks</label>
                          <input class="form-control" type="number" name="min_marks" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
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
          <div class="modal-dialog">
            <div class="modal-content">
                      
               <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Exam Schedule</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form">
                    <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                      <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                      <div class="row">
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Class</label>
                          <input class="form-control" type="text" name="standard" id="standard" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Subject</label>
                          <input class="form-control" type="text" name="subject" id="subject" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Date</label>
                          <input class="form-control" type="date" name="date" id="date" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Start Time</label>
                          <input class="form-control" type="time" name="start_time" id="start_time" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Duration</label>
                          <input class="form-control" type="number" name="duration" id="duration" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Room No.</label>
                          <input class="form-control" type="number" name="room_no" id="room_no" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Max Marks</label>
                          <input class="form-control" type="number" name="max_marks" id="max_marks" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Min Marks</label>
                          <input class="form-control" type="number" name="min_marks" id="min_marks" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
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
                  <button type="submit" class="btn btn-primary" id="remove" >Done</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <!--Delete Modal-->
      </section>
    </a>
    @else
    <a href="javascript:void(0);" class="all_plan_modal">
      <section class="main" style="">
        <!-- Begin Page Content -->
       
          <!-- DataTales Example -->
          <div class="card shadow mb-4 all_plan_modal">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
                <b style="font-size:18px;">Exam Schedule List</b>
                <a href="javascript:void(0);"  class="btn btn-primary btn-sm all_plan_modal">Add New+</a>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Class</th>
                      <th>Subject</th>
                      <th>Date</th>
                      <th>Start Time</th>
                      <th>Duration</th>
                      <th>Room No</th>
                      <th>Max Marks</th>
                      <th>Min Marks</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($exam_schedule as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td>{{$data->standard}}</td>
                      <td>{{$data->subject}}</td>
                      <td>{{$data->date}}</td>
                      <td>{{$data->start_time}}</td>
                      <td>{{$data->duration}}</td>
                      <td>{{$data->room_no}}</td>
                      <td>{{$data->max_marks}}</td>
                      <td>{{$data->min_marks}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" data-subject="{{$data->subject}}" data-standard="{{$data->standard}}" data-room_no="{{$data->room_no}}" data-date="{{$data->date}}" data-start_time="{{$data->start_time}}" data-duration="{{$data->duration}}" data-min_marks="{{$data->min_marks}}" data-max_marks="{{$data->max_marks}}" class="edit">
                          <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                        </a>
                        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" class="delete">
                          <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                        </a>
                      </td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
      
        <!-- /.container-fluid -->
        <!--Add Modal-->
        <div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Exam Schedule</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form">
                    <form method="post" id="add_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                      <div class="row">
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Class</label>
                          <input class="form-control" type="text" name="standard" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Subject</label>
                          <input class="form-control" type="text" name="subject" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Date</label>
                          <input class="form-control" type="date" name="date" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Start Time</label>
                          <input class="form-control" type="time" name="start_time" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Duration</label>
                          <input class="form-control" type="number" name="duration" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Room No.</label>
                          <input class="form-control" type="number" name="room_no" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Max Marks</label>
                          <input class="form-control" type="number" name="max_marks" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Min Marks</label>
                          <input class="form-control" type="number" name="min_marks" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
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
          <div class="modal-dialog">
            <div class="modal-content">
                     
               <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Exam Schedule</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form">
                    <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                      <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                      <div class="row">
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Class</label>
                          <input class="form-control" type="text" name="standard" id="standard" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Subject</label>
                          <input class="form-control" type="text" name="subject" id="subject" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Date</label>
                          <input class="form-control" type="date" name="date" id="date" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Start Time</label>
                          <input class="form-control" type="time" name="start_time" id="start_time" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Duration</label>
                          <input class="form-control" type="number" name="duration" id="duration" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Room No.</label>
                          <input class="form-control" type="number" name="room_no" id="room_no" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Max Marks</label>
                          <input class="form-control" type="number" name="max_marks" id="max_marks" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-6">
                          <label class="form-label">Min Marks</label>
                          <input class="form-control" type="number" name="min_marks" id="min_marks" maxlength="1" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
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
                  <button type="submit" class="btn btn-primary" id="remove" >Done</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <!--Delete Modal-->
      </section>
    </a>
    @endif
    @endif 
    <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script>
      $('.add_complain').on('click', function(e) {
        $('#add_modal').modal('show');
      });
      $('#add_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('add-exam-schedule')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#add_modal').modal('hide');
            swal("Exam Schedule  Added  Successfully", "", "success", {
              button: "OK",
            }).then((value) => {
              location.reload();
            });
            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "error");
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
          url: "{{url('delete-exam-schedule')}}",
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
        var standard = $(this).attr("data-standard");
        var subject = $(this).attr("data-subject");
        var date = $(this).attr("data-date");
        var start_time = $(this).attr("data-start_time");
        var duration = $(this).attr("data-duration");
        var room_no = $(this).attr("data-room_no");
        var min_marks = $(this).attr("data-min_marks");
        var max_marks = $(this).attr("data-max_marks");
        $('#id').val(id);
        $('#standard').val(standard);
        $('#subject').val(subject);
        $('#date').val(date);
        $('#start_time').val(start_time);
        $('#duration').val(duration);
        $('#room_no').val(room_no);
        $('#min_marks').val(min_marks);
        $('#max_marks').val(max_marks);
        $('#edit_modal').modal('show');
      });
      $('#edit_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('edit-exam-schedule')}}",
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