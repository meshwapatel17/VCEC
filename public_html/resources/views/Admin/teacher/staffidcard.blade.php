@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php 
$staffidcard = DB::table('app_program_staff_idcard')->where('affiliate_id',$teacherlogin->affiliate_id)->orderBy('id', 'desc')->get();
$department = DB::table('app_program_department')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
$designation = DB::table('app_program_designation')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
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
           
  <body>
       @if($plan === null)
       <a href="javascript:void(0);" class="all_plan_modal">
      <section class="main" style="">
        <!-- Begin Page Content -->
     
          <!-- DataTales Example -->
          <div class="card shadow mb-4 all_plan_modal">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;">
                <b style="font-size:18px;">Create New Staff ID</b>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="add_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Background Image</label>
                        <br>
                        <input class="form-control" type="file" accept="image/*" name="bg_image" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Institute Logo</label>
                        <br>
                        <input class="form-control" type="file" accept="image/*" name="inst_logo" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Signature</label>
                        <br>
                        <input class="form-control" type="file" accept="image/*" name="signature" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Institute Name</label>
                        <input class="form-control" type="text" name="institute_name" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">ID Card Title</label>
                        <input class="form-control" type="text" name="card_title" required />
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Header Color</label>
                        <input class="form-control " type="color" name="header_color" value=""  required />
                        <br>
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-12 form-group mb-2">
                        <label class="form-label">Institute Address / Phone / Email</label>
                        <input class="form-control" name="intst_address" class="form-control required" style="height:60px;" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Staff Name</label>
                        <input class="form-control" name="staff_name" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Staff ID</label>
                        <input class="form-control" type="text" name="staff_id" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Designation</label>
                        <select class="form-control" name="designation" aria-label="Default select example"> @foreach($designation as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Department</label>
                        <select class="form-control" name="department" aria-label="Default select example"> @foreach($department as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Father Name</label>
                        <input class="form-control" type="text" name="father_name" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Mother Name</label>
                        <input class="form-control" type="text" name="mother_name" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Date of Joining</label>
                        <input class="form-control" type="date" name="date_joining" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Phone</label>
                        <input class="form-control" type="number" name="phone" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">D.O.B.</label>
                        <input class="form-control" type="date" name="dob" class="form-control required" />
                      </div>
                      <div class="col-md-6 form-group mb-2">
                        <label class="form-label">Staff Photo</label>
                        <input class="form-control" type="file" accept="image/*" name="staff_photo" class="form-control required" />
                      </div>
                      <div class="col-md-6 form-group mb-2">
                        <label class="form-label">Current Address</label>
                        <input class="form-control" type="text" name="current_address" class="form-control required" />
                      </div>
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact" disabled >Submit</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
              <br>
            </div>
          </div>
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;">
                <b style="font-size:18px;">Staff Id Card List</b>
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Staff Name</th>
                      <th>Designation</th>
                      <th>Generate Card</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($staffidcard as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td>{{$data->staff_name}}</td>
                      <td>{{$data->designation}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <form action="{{url('get-staffcard')}}" method="post">
                          <input type="hidden" name="id" value="{{$data->id}}" />
                          <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                          <button type="submit" class="btn btn-info" data-id="{{$data->id}}" style="">Generate Card</button>
                        </form>
                      </td>
                      <td class="d-flex" style="gap:5px;">
                        <a href="javascript:void(0);" data-id="{{$data->id}}" data-header_color="{{$data->header_color}}" data-staff_name="{{$data->staff_name}}" data-staff_id="{{$data->staff_id}}" data-current_address="{{$data->current_address}}" data-dob="{{$data->dob}}" data-bg_image="{{$data->bg_image}}" data-inst_logo="{{$data->inst_logo}}" data-staff_photo="{{$data->staff_photo}}" data-signature="{{$data->signature}}" data-father_name="{{$data->father_name}}" data-intst_address="{{$data->intst_address}}" data-card_title="{{$data->card_title}}" data-institute_name="{{$data->institute_name}}" data-dob="{{$data->dob}}" data-phone="{{$data->phone}}" data-date_joining="{{$data->date_joining}}" data-mother_name="{{$data->mother_name}}" data-date_joining="{{$data->date_joining}}" data-designation="{{$data->designation}}" data-department="{{$data->department}}" class="edit">
                          <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                        </a>
                        <a href="javascript:void(0);" data-id="{{$data->id}}" class="delete">
                          <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                        </a>
                      </td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
      
        <!-- /.container-fluid -->
        <!--Edit Modal-->
        <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              
     <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Details</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form">
                    <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                      <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                      <div class="row">
                        <div class="form-group mb-2 col-md-4">
                          <label class="form-label">Background Image</label>
                          <br>
                          <img class="mb-2" src="" id="bg_image" width="80" />
                          <input class="form-control" type="file" accept="image/*" name="bg_image" />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-4">
                          <label class="form-label">Institute Logo</label>
                          <br>
                          <img class="mb-2" src="" id="inst_logo" width="80" />
                          <input class="form-control" type="file" accept="image/*" name="inst_logo" />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-4">
                          <label class="form-label">Signature</label>
                          <br>
                          <img class="mb-2" src="" id="signature" width="80" />
                          <input class="form-control" type="file" accept="image/*" name="signature" />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-4">
                          <label class="form-label">Institute Name</label>
                          <input class="form-control" type="text" name="institute_name" id="institute_name" required placeholder="" />
                          <span class="Error"></span>
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">ID Card Title</label>
                          <input class="form-control" type="text" name="card_title" id="card_title" required />
                          <span class="Error"></span>
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Header Color</label>
                          <input class="form-control" type="color" name="header_color" id="old-color" required />
                          <br>
                          <span class="Error"></span>
                        </div>
                        <div class="col-md-12 form-group mb-2">
                          <label class="form-label">Institute Address / Phone / Email</label>
                          <input class="form-control" name="intst_address" id="intst_address" class="form-control required" style="height:60px;" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Staff Name</label>
                          <input class="form-control" name="staff_name" id="staff_name" class="form-control required" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Staff ID</label>
                          <input class="form-control" type="text" name="staff_id" id="staff_id" class="form-control required" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Designation</label>
                          <select class="form-control" name="designation" id="designation" aria-label="Default select example"> @foreach($designation as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Department</label>
                          <select class="form-control" name="department" id="department" aria-label="Default select example"> @foreach($department as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Father Name</label>
                          <input class="form-control" type="text" name="father_name" id="father_name" class="form-control required" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Mother Name</label>
                          <input class="form-control" type="text" name="mother_name" id="mother_name" class="form-control required" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Date of Joining</label>
                          <input class="form-control" type="date" name="date_joining" id="date_joining" class="form-control required" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Phone</label>
                          <input class="form-control" type="number" name="phone" id="phone" class="form-control required" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">D.O.B.</label>
                          <input class="form-control" type="date" name="dob" id="dob" class="form-control required" />
                        </div>
                        <div class="col-md-6 form-group mb-2">
                          <label class="form-label">Staff Photo</label>
                          <br>
                          <img class="mb-2" src="" id="staff_photo" width="80" />
                          <input class="form-control" type="file" accept="image/*" name="staff_photo" class="form-control" />
                        </div>
                        <div class="col-md-6 form-group mb-2">
                          <label class="form-label">Current Address</label>
                          <br>
                          <input class="form-control mt-4" type="text" name="current_address" id="current_address" class="form-control required" />
                        </div>
                        <div class="form-group mb-2 contact-btn pl-3">
                          <button type="submit" class="btn btn-primary" id="btn_contact" >Update</button>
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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
              <form method="POST" id="delete_yes"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                <div class="modal-body">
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
            <h3 class="mt-2" style="margin-top: 10px;">
              <b style="font-size:18px;">Create New Staff ID</b>
            </h3>
          </div>
          <div class="card-body">
            <div class="contact-cotant">
              <div class="contact_form">
                <form method="post" id="add_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                  <div class="row">
                    <div class="form-group mb-2 col-md-4">
                      <label class="form-label">Background Image</label>
                      <br>
                      <input class="form-control" type="file" accept="image/*" name="bg_image" />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                      <label class="form-label">Institute Logo</label>
                      <br>
                      <input class="form-control" type="file" accept="image/*" name="inst_logo" />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                      <label class="form-label">Signature</label>
                      <br>
                      <input class="form-control" type="file" accept="image/*" name="signature" />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                      <label class="form-label">Institute Name</label>
                      <input class="form-control" type="text" name="institute_name" required placeholder="" />
                      <span class="Error"></span>
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">ID Card Title</label>
                      <input class="form-control" type="text" name="card_title" required />
                      <span class="Error"></span>
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Header Color</label>
                      <input class="form-control " type="color" name="header_color" value=""  required />
                      <br>
                      <span class="Error"></span>
                    </div>
                    <div class="col-md-12 form-group mb-2">
                      <label class="form-label">Institute Address / Phone / Email</label>
                      <input class="form-control" name="intst_address" class="form-control required" style="height:60px;" />
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Staff Name</label>
                      <input class="form-control" name="staff_name" class="form-control required" />
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Staff ID</label>
                      <input class="form-control" type="text" name="staff_id" class="form-control required" />
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Designation</label>
                      <select class="form-control" name="designation" aria-label="Default select example"> @foreach($designation as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Department</label>
                      <select class="form-control" name="department" aria-label="Default select example"> @foreach($department as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Father Name</label>
                      <input class="form-control" type="text" name="father_name" class="form-control required" />
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Mother Name</label>
                      <input class="form-control" type="text" name="mother_name" class="form-control required" />
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Date of Joining</label>
                      <input class="form-control" type="date" name="date_joining" class="form-control required" />
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Phone</label>
                      <input class="form-control" type="number" name="phone" class="form-control required" />
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">D.O.B.</label>
                      <input class="form-control" type="date" name="dob" class="form-control required" />
                    </div>
                    <div class="col-md-6 form-group mb-2">
                      <label class="form-label">Staff Photo</label>
                      <input class="form-control" type="file" accept="image/*" name="staff_photo" class="form-control required" />
                    </div>
                    <div class="col-md-6 form-group mb-2">
                      <label class="form-label">Current Address</label>
                      <input class="form-control" type="text" name="current_address" class="form-control required" />
                    </div>
                    <div class="form-group mb-2 contact-btn pl-3">
                      <button type="submit" class="btn btn-primary" id="btn_contact" >Submit</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
            <br>
          </div>
        </div>
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;">
              <b style="font-size:18px;">Staff Id Card List</b>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'staff_idcard_list']) }}">
                  <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1" />
                </a>
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Staff Name</th>
                    <th> Staff Designation</th>
                    <th>Generate Card</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody> @foreach($staffidcard as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$data->staff_name}}</td>
                    <td>{{$data->designation}}</td>
                    <td>
                      <form action="{{url('get-staffcard')}}" method="post">
                        <input type="hidden" name="id" value="{{$data->id}}" />
                        <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                        <button type="submit" class="btn btn-info" data-id="{{$data->id}}" style="">Generate Card</button>
                      </form>
                    </td>
                    <td class="d-flex" style="gap:5px;">
                      <a href="javascript:void(0);" data-id="{{$data->id}}" data-header_color="{{$data->header_color}}" data-staff_name="{{$data->staff_name}}" data-staff_id="{{$data->staff_id}}" data-current_address="{{$data->current_address}}" data-dob="{{$data->dob}}" data-bg_image="{{$data->bg_image}}" data-inst_logo="{{$data->inst_logo}}" data-staff_photo="{{$data->staff_photo}}" data-signature="{{$data->signature}}" data-father_name="{{$data->father_name}}" data-intst_address="{{$data->intst_address}}" data-card_title="{{$data->card_title}}" data-institute_name="{{$data->institute_name}}" data-dob="{{$data->dob}}" data-phone="{{$data->phone}}" data-date_joining="{{$data->date_joining}}" data-mother_name="{{$data->mother_name}}" data-date_joining="{{$data->date_joining}}" data-designation="{{$data->designation}}" data-department="{{$data->department}}" class="edit">
                        <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                      </a>
                      <a href="javascript:void(0);" data-id="{{$data->id}}" class="delete">
                        <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                      </a>
                    </td>
                  </tr> @endforeach </tbody>
              </table>
            </div>
          </div>
        </div>
    
      <!-- /.container-fluid -->
      <!--Edit Modal-->
      <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Details</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Background Image</label>
                        <br>
                        <img class="mb-2" src="" id="bg_image" width="80" />
                        <input class="form-control" type="file" accept="image/*" name="bg_image" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Institute Logo</label>
                        <br>
                        <img class="mb-2" src="" id="inst_logo" width="80" />
                        <input class="form-control" type="file" accept="image/*" name="inst_logo" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Signature</label>
                        <br>
                        <img class="mb-2" src="" id="signature" width="80" />
                        <input class="form-control" type="file" accept="image/*" name="signature" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Institute Name</label>
                        <input class="form-control" type="text" name="institute_name" id="institute_name" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">ID Card Title</label>
                        <input class="form-control" type="text" name="card_title" id="card_title" required />
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Header Color</label>
                        <input class="form-control" type="color" name="header_color" id="old-color" required />
                        <br>
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-12 form-group mb-2">
                        <label class="form-label">Institute Address / Phone / Email</label>
                        <input class="form-control" name="intst_address" id="intst_address" class="form-control required" style="height:60px;" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Staff Name</label>
                        <input class="form-control" name="staff_name" id="staff_name" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Staff ID</label>
                        <input class="form-control" type="text" name="staff_id" id="staff_id" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Designation</label>
                        <select class="form-control" name="designation" id="designation" aria-label="Default select example"> @foreach($designation as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Department</label>
                        <select class="form-control" name="department" id="department" aria-label="Default select example"> @foreach($department as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Father Name</label>
                        <input class="form-control" type="text" name="father_name" id="father_name" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Mother Name</label>
                        <input class="form-control" type="text" name="mother_name" id="mother_name" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Date of Joining</label>
                        <input class="form-control" type="date" name="date_joining" id="date_joining" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Phone</label>
                        <input class="form-control" type="number" name="phone" id="phone" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">D.O.B.</label>
                        <input class="form-control" type="date" name="dob" id="dob" class="form-control required" />
                      </div>
                      <div class="col-md-6 form-group mb-2">
                        <label class="form-label">Staff Photo</label>
                        <br>
                        <img class="mb-2" src="" id="staff_photo" width="80" />
                        <input class="form-control" type="file" accept="image/*" name="staff_photo" class="form-control" />
                      </div>
                      <div class="col-md-6 form-group mb-2">
                        <label class="form-label">Current Address</label>
                        <br>
                        <input class="form-control mt-4" type="text" name="current_address" id="current_address" class="form-control required" />
                      </div>
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact" >Update</button>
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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
            <form method="POST" id="delete_yes"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
              <div class="modal-body">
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
            <h3 class="mt-2" style="margin-top: 10px;">
              <b style="font-size:18px;">Staff Id Card</b>
            </h3>
          </div>
          <div class="card-body">
            <div class="contact-cotant">
              <div class="contact_form">
                <form method="post" id="add_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                  <div class="row">
                    <div class="form-group mb-2 col-md-4">
                      <label class="form-label">Background Image</label>
                      <br>
                      <input class="form-control" type="file" accept="image/*" name="bg_image" />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                      <label class="form-label">Institute Logo</label>
                      <br>
                      <input class="form-control" type="file" accept="image/*" name="inst_logo" />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                      <label class="form-label">Signature</label>
                      <br>
                      <input class="form-control" type="file" accept="image/*" name="signature" />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                      <label class="form-label">Institute Name</label>
                      <input class="form-control" type="text" name="institute_name" required placeholder="" />
                      <span class="Error"></span>
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">ID Card Title</label>
                      <input class="form-control" type="text" name="card_title" required />
                      <span class="Error"></span>
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Header Color</label>
                      <input class="form-control " type="color" name="header_color" value=""  required />
                      <br>
                      <span class="Error"></span>
                    </div>
                    <div class="col-md-12 form-group mb-2">
                      <label class="form-label">Institute Address / Phone / Email</label>
                      <input class="form-control" name="intst_address" class="form-control required" style="height:60px;" />
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Staff Name</label>
                      <input class="form-control" name="staff_name" class="form-control required" />
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Staff ID</label>
                      <input class="form-control" type="text" name="staff_id" class="form-control required" />
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Designation</label>
                      <select class="form-control" name="designation" aria-label="Default select example"> @foreach($designation as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Department</label>
                      <select class="form-control" name="department" aria-label="Default select example"> @foreach($department as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Father Name</label>
                      <input class="form-control" type="text" name="father_name" class="form-control required" />
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Mother Name</label>
                      <input class="form-control" type="text" name="mother_name" class="form-control required" />
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Date of Joining</label>
                      <input class="form-control" type="date" name="date_joining" class="form-control required" />
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Phone</label>
                      <input class="form-control" type="number" name="phone" class="form-control required" />
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">D.O.B.</label>
                      <input class="form-control" type="date" name="dob" class="form-control required" />
                    </div>
                    <div class="col-md-6 form-group mb-2">
                      <label class="form-label">Staff Photo</label>
                      <input class="form-control" type="file" accept="image/*" name="staff_photo" class="form-control required" />
                    </div>
                    <div class="col-md-6 form-group mb-2">
                      <label class="form-label">Current Address</label>
                      <input class="form-control" type="text" name="current_address" class="form-control required" />
                    </div>
                    <div class="form-group mb-2 contact-btn pl-3">
                      <button type="submit" class="btn btn-primary" id="btn_contact"  >Submit</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
            <br>
          </div>
        </div>
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;">
              <b style="font-size:18px;">Staff Id Card List</b>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Staff Name</th>
                    <th>Designation</th>
                    <th>Generate Card</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody> @foreach($staffidcard as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$data->staff_name}}</td>
                    <td>{{$data->designation}}</td>
                    <td>
                      <form action="{{url('get-staffcard')}}" method="post">
                        <input type="hidden" name="id" value="{{$data->id}}" />
                        <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                        <button type="submit" class="btn btn-info" data-id="{{$data->id}}" style="">Generate Card</button>
                      </form>
                    </td>
                    <td class="d-flex" style="gap:5px;">
                      <a href="javascript:void(0);" data-id="{{$data->id}}" data-header_color="{{$data->header_color}}" data-staff_name="{{$data->staff_name}}" data-staff_id="{{$data->staff_id}}" data-current_address="{{$data->current_address}}" data-dob="{{$data->dob}}" data-bg_image="{{$data->bg_image}}" data-inst_logo="{{$data->inst_logo}}" data-staff_photo="{{$data->staff_photo}}" data-signature="{{$data->signature}}" data-father_name="{{$data->father_name}}" data-intst_address="{{$data->intst_address}}" data-card_title="{{$data->card_title}}" data-institute_name="{{$data->institute_name}}" data-dob="{{$data->dob}}" data-phone="{{$data->phone}}" data-date_joining="{{$data->date_joining}}" data-mother_name="{{$data->mother_name}}" data-date_joining="{{$data->date_joining}}" data-designation="{{$data->designation}}" data-department="{{$data->department}}" class="edit">
                        <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                      </a>
                      <a href="javascript:void(0);" data-id="{{$data->id}}" class="delete">
                        <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                      </a>
                    </td>
                  </tr> @endforeach </tbody>
              </table>
            </div>
          </div>
        </div>
   
      <!-- /.container-fluid -->
      <!--Edit Modal-->
      <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
             <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Details</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Background Image</label>
                        <br>
                        <img class="mb-2" src="" id="bg_image" width="80" />
                        <input class="form-control" type="file" accept="image/*" name="bg_image" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Institute Logo</label>
                        <br>
                        <img class="mb-2" src="" id="inst_logo" width="80" />
                        <input class="form-control" type="file" accept="image/*" name="inst_logo" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Signature</label>
                        <br>
                        <img class="mb-2" src="" id="signature" width="80" />
                        <input class="form-control" type="file" accept="image/*" name="signature" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Institute Name</label>
                        <input class="form-control" type="text" name="institute_name" id="institute_name" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">ID Card Title</label>
                        <input class="form-control" type="text" name="card_title" id="card_title" required />
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Header Color</label>
                        <input class="form-control" type="color" name="header_color" id="old-color" required />
                        <br>
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-12 form-group mb-2">
                        <label class="form-label">Institute Address / Phone / Email</label>
                        <input class="form-control" name="intst_address" id="intst_address" class="form-control required" style="height:60px;" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Staff Name</label>
                        <input class="form-control" name="staff_name" id="staff_name" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Staff ID</label>
                        <input class="form-control" type="text" name="staff_id" id="staff_id" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Designation</label>
                        <select class="form-control" name="designation" id="designation" aria-label="Default select example"> @foreach($designation as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Department</label>
                        <select class="form-control" name="department" id="department" aria-label="Default select example"> @foreach($department as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Father Name</label>
                        <input class="form-control" type="text" name="father_name" id="father_name" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Mother Name</label>
                        <input class="form-control" type="text" name="mother_name" id="mother_name" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Date of Joining</label>
                        <input class="form-control" type="date" name="date_joining" id="date_joining" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Phone</label>
                        <input class="form-control" type="number" name="phone" id="phone" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">D.O.B.</label>
                        <input class="form-control" type="date" name="dob" id="dob" class="form-control required" />
                      </div>
                      <div class="col-md-6 form-group mb-2">
                        <label class="form-label">Staff Photo</label>
                        <br>
                        <img class="mb-2" src="" id="staff_photo" width="80" />
                        <input class="form-control" type="file" accept="image/*" name="staff_photo" class="form-control" />
                      </div>
                      <div class="col-md-6 form-group mb-2">
                        <label class="form-label">Current Address</label>
                        <br>
                        <input class="form-control mt-4" type="text" name="current_address" id="current_address" class="form-control required" />
                      </div>
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact" >Update</button>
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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
            <form method="POST" id="delete_yes"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
              <div class="modal-body">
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
                <b style="font-size:18px;color:black;"> Create New Staff ID</b>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="add_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Background Image</label>
                        <br>
                        <input class="form-control" type="text" readonly placeholder="Background Image" accept="image/*" name="bg_image" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Institute Logo</label>
                        <br>
                        <input class="form-control" type="text" placeholder="Institute Logo" readonly accept="image/*" name="inst_logo" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Signature</label>
                        <br>
                        <input class="form-control" type="text" placeholder="Signature" readonly accept="image/*" name="signature" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Institute Name</label>
                        <input class="form-control" type="text" name="institute_name" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">ID Card Title</label>
                        <input class="form-control" type="text" name="card_title" required />
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Header Color</label>
                        <input class="form-control " type="color" name="header_color" value=""  required />
                        <br>
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-12 form-group mb-2">
                        <label class="form-label">Institute Address / Phone / Email</label>
                        <input class="form-control" name="intst_address" class="form-control required" style="height:60px;" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Staff Name</label>
                        <input class="form-control" name="staff_name" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Staff ID</label>
                        <input class="form-control" type="text" name="staff_id" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Designation</label>
                        <select class="form-control" name="designation" aria-label="Default select example"> @foreach($designation as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Department</label>
                        <select class="form-control" name="department" aria-label="Default select example"> @foreach($department as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Father Name</label>
                        <input class="form-control" type="text" name="father_name" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Mother Name</label>
                        <input class="form-control" type="text" name="mother_name" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Date of Joining</label>
                        <input class="form-control" type="date" name="date_joining" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Phone</label>
                        <input class="form-control" type="number" name="phone" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">D.O.B.</label>
                        <input class="form-control" type="date" name="dob" class="form-control required" />
                      </div>
                      <div class="col-md-6 form-group mb-2">
                        <label class="form-label">Staff Photo</label>
                        <input class="form-control" type="text" placeholder="Staff Photo" readonly  accept="image/*" name="staff_photo" class="form-control required" />
                      </div>
                      <div class="col-md-6 form-group mb-2">
                        <label class="form-label">Current Address</label>
                        <input class="form-control" type="text" name="current_address" class="form-control required" />
                      </div>
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact" disabled >Submit</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
              <br>
            </div>
          </div>
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;">
                <b style="font-size:18px;">Staff Id Card List</b>
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Staff Name</th>
                      <th>Designation</th>
                      <th>Generate Card</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($staffidcard as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td>{{$data->staff_name}}</td>
                      <td>{{$data->designation}}</td>
                      <td>
                        <form action="{{url('get-staffcard')}}" method="post">
                          <input type="hidden" name="id" value="{{$data->id}}" />
                          <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                          <button type="submit" class="btn btn-info" data-id="{{$data->id}}" style="">Generate Card</button>
                        </form>
                      </td>
                      <td class="d-flex" style="gap:5px;">
                        <a href="javascript:void(0);" data-id="{{$data->id}}" data-header_color="{{$data->header_color}}" data-staff_name="{{$data->staff_name}}" data-staff_id="{{$data->staff_id}}" data-current_address="{{$data->current_address}}" data-dob="{{$data->dob}}" data-bg_image="{{$data->bg_image}}" data-inst_logo="{{$data->inst_logo}}" data-staff_photo="{{$data->staff_photo}}" data-signature="{{$data->signature}}" data-father_name="{{$data->father_name}}" data-intst_address="{{$data->intst_address}}" data-card_title="{{$data->card_title}}" data-institute_name="{{$data->institute_name}}" data-dob="{{$data->dob}}" data-phone="{{$data->phone}}" data-date_joining="{{$data->date_joining}}" data-mother_name="{{$data->mother_name}}" data-date_joining="{{$data->date_joining}}" data-designation="{{$data->designation}}" data-department="{{$data->department}}" class="edit">
                          <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                        </a>
                        <a href="javascript:void(0);" data-id="{{$data->id}}" class="delete">
                          <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                        </a>
                      </td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
      
        <!-- /.container-fluid -->
        <!--Edit Modal-->
        <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
             <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Details</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form">
                    <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                      <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                      <div class="row">
                        <div class="form-group mb-2 col-md-4">
                          <label class="form-label">Background Image</label>
                          <br>
                          <img class="mb-2" src="" id="bg_image" width="80" />
                          <input class="form-control" type="file" accept="image/*" name="bg_image" />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-4">
                          <label class="form-label">Institute Logo</label>
                          <br>
                          <img class="mb-2" src="" id="inst_logo" width="80" />
                          <input class="form-control" type="file" accept="image/*" name="inst_logo" />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-4">
                          <label class="form-label">Signature</label>
                          <br>
                          <img class="mb-2" src="" id="signature" width="80" />
                          <input class="form-control" type="file" accept="image/*" name="signature" />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-4">
                          <label class="form-label">Institute Name</label>
                          <input class="form-control" type="text" name="institute_name" id="institute_name" required placeholder="" />
                          <span class="Error"></span>
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">ID Card Title</label>
                          <input class="form-control" type="text" name="card_title" id="card_title" required />
                          <span class="Error"></span>
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Header Color</label>
                          <input class="form-control" type="color" name="header_color" id="old-color" required />
                          <br>
                          <span class="Error"></span>
                        </div>
                        <div class="col-md-12 form-group mb-2">
                          <label class="form-label">Institute Address / Phone / Email</label>
                          <input class="form-control" name="intst_address" id="intst_address" class="form-control required" style="height:60px;" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Staff Name</label>
                          <input class="form-control" name="staff_name" id="staff_name" class="form-control required" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Staff ID</label>
                          <input class="form-control" type="text" name="staff_id" id="staff_id" class="form-control required" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Designation</label>
                          <select class="form-control" name="designation" id="designation" aria-label="Default select example"> @foreach($designation as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Department</label>
                          <select class="form-control" name="department" id="department" aria-label="Default select example"> @foreach($department as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Father Name</label>
                          <input class="form-control" type="text" name="father_name" id="father_name" class="form-control required" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Mother Name</label>
                          <input class="form-control" type="text" name="mother_name" id="mother_name" class="form-control required" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Date of Joining</label>
                          <input class="form-control" type="date" name="date_joining" id="date_joining" class="form-control required" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Phone</label>
                          <input class="form-control" type="number" name="phone" id="phone" class="form-control required" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">D.O.B.</label>
                          <input class="form-control" type="date" name="dob" id="dob" class="form-control required" />
                        </div>
                        <div class="col-md-6 form-group mb-2">
                          <label class="form-label">Staff Photo</label>
                          <br>
                          <img class="mb-2" src="" id="staff_photo" width="80" />
                          <input class="form-control" type="file" accept="image/*" name="staff_photo" class="form-control" />
                        </div>
                        <div class="col-md-6 form-group mb-2">
                          <label class="form-label">Current Address</label>
                          <br>
                          <input class="form-control mt-4" type="text" name="current_address" id="current_address" class="form-control required" />
                        </div>
                        <div class="form-group mb-2 contact-btn pl-3">
                          <button type="submit" class="btn btn-primary" id="btn_contact" >Update</button>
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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
              <form method="POST" id="delete_yes"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                <div class="modal-body">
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
              <h3 class="mt-2" style="margin-top: 10px;">
                <b style="font-size:18px;">Create New Staff ID</b>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="add_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Background Image</label>
                        <br>
                        <input class="form-control" type="file" accept="image/*" name="bg_image" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Institute Logo</label>
                        <br>
                        <input class="form-control" type="file" accept="image/*" name="inst_logo" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Signature</label>
                        <br>
                        <input class="form-control" type="file" accept="image/*" name="signature" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Institute Name</label>
                        <input class="form-control" type="text" name="institute_name" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">ID Card Title</label>
                        <input class="form-control" type="text" name="card_title" required />
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Header Color</label>
                        <input class="form-control " type="color" name="header_color" value=""  required />
                        <br>
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-12 form-group mb-2">
                        <label class="form-label">Institute Address / Phone / Email</label>
                        <input class="form-control" name="intst_address" class="form-control required" style="height:60px;" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Staff Name</label>
                        <input class="form-control" name="staff_name" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Staff ID</label>
                        <input class="form-control" type="text" name="staff_id" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Designation</label>
                        <select class="form-control" name="designation" aria-label="Default select example"> @foreach($designation as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Department</label>
                        <select class="form-control" name="department" aria-label="Default select example"> @foreach($department as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Father Name</label>
                        <input class="form-control" type="text" name="father_name" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Mother Name</label>
                        <input class="form-control" type="text" name="mother_name" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Date of Joining</label>
                        <input class="form-control" type="date" name="date_joining" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">Phone</label>
                        <input class="form-control" type="number" name="phone" class="form-control required" />
                      </div>
                      <div class="col-md-4 form-group mb-2">
                        <label class="form-label">D.O.B.</label>
                        <input class="form-control" type="date" name="dob" class="form-control required" />
                      </div>
                      <div class="col-md-6 form-group mb-2">
                        <label class="form-label">Staff Photo</label>
                        <input class="form-control" type="file" accept="image/*" name="staff_photo" class="form-control required" />
                      </div>
                      <div class="col-md-6 form-group mb-2">
                        <label class="form-label">Current Address</label>
                        <input class="form-control" type="text" name="current_address" class="form-control required" />
                      </div>
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact" disabled >Submit</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
              <br>
            </div>
          </div>
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;">
                <b style="font-size:18px;">Staff Id Card List</b>
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Generate Card</th>
                      <th>Staff Name</th>
                      <th> Staff Id</th>
                      <th>Staff Address</th>
                      <th>D.O.B.</th>
                      <th>Joining Date</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($staffidcard as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <form action="{{url('get-staffcard')}}" method="post">
                          <input type="hidden" name="id" value="{{$data->id}}" />
                          <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                          <button type="submit" class="btn btn-info" data-id="{{$data->id}}" style="">Generate Card</button>
                        </form>
                      </td>
                      <td>{{$data->staff_name}}</td>
                      <td>{{$data->staff_id}}</td>
                      <td>{{$data->current_address}}</td>
                      <td>{{$data->dob}}</td>
                      <td>{{$data->date_joining}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <a href="javascript:void(0);" data-id="{{$data->id}}" data-header_color="{{$data->header_color}}" data-staff_name="{{$data->staff_name}}" data-staff_id="{{$data->staff_id}}" data-current_address="{{$data->current_address}}" data-dob="{{$data->dob}}" data-bg_image="{{$data->bg_image}}" data-inst_logo="{{$data->inst_logo}}" data-staff_photo="{{$data->staff_photo}}" data-signature="{{$data->signature}}" data-father_name="{{$data->father_name}}" data-intst_address="{{$data->intst_address}}" data-card_title="{{$data->card_title}}" data-institute_name="{{$data->institute_name}}" data-dob="{{$data->dob}}" data-phone="{{$data->phone}}" data-date_joining="{{$data->date_joining}}" data-mother_name="{{$data->mother_name}}" data-date_joining="{{$data->date_joining}}" data-designation="{{$data->designation}}" data-department="{{$data->department}}" class="edit">
                          <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                        </a>
                        <a href="javascript:void(0);" data-id="{{$data->id}}" class="delete">
                          <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                        </a>
                      </td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
        
        <!-- /.container-fluid -->
        <!--Edit Modal-->
        <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Details</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form">
                    <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                      <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                      <div class="row">
                        <div class="form-group mb-2 col-md-4">
                          <label class="form-label">Background Image</label>
                          <br>
                          <img class="mb-2" src="" id="bg_image" width="80" />
                          <input class="form-control" type="file" accept="image/*" name="bg_image" />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-4">
                          <label class="form-label">Institute Logo</label>
                          <br>
                          <img class="mb-2" src="" id="inst_logo" width="80" />
                          <input class="form-control" type="file" accept="image/*" name="inst_logo" />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-4">
                          <label class="form-label">Signature</label>
                          <br>
                          <img class="mb-2" src="" id="signature" width="80" />
                          <input class="form-control" type="file" accept="image/*" name="signature" />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-4">
                          <label class="form-label">Institute Name</label>
                          <input class="form-control" type="text" name="institute_name" id="institute_name" required placeholder="" />
                          <span class="Error"></span>
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">ID Card Title</label>
                          <input class="form-control" type="text" name="card_title" id="card_title" required />
                          <span class="Error"></span>
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Header Color</label>
                          <input class="form-control" type="color" name="header_color" id="old-color" required />
                          <br>
                          <span class="Error"></span>
                        </div>
                        <div class="col-md-12 form-group mb-2">
                          <label class="form-label">Institute Address / Phone / Email</label>
                          <input class="form-control" name="intst_address" id="intst_address" class="form-control required" style="height:60px;" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Staff Name</label>
                          <input class="form-control" name="staff_name" id="staff_name" class="form-control required" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Staff ID</label>
                          <input class="form-control" type="text" name="staff_id" id="staff_id" class="form-control required" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Designation</label>
                          <select class="form-control" name="designation" id="designation" aria-label="Default select example"> @foreach($designation as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Department</label>
                          <select class="form-control" name="department" id="department" aria-label="Default select example"> @foreach($department as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Father Name</label>
                          <input class="form-control" type="text" name="father_name" id="father_name" class="form-control required" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Mother Name</label>
                          <input class="form-control" type="text" name="mother_name" id="mother_name" class="form-control required" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Date of Joining</label>
                          <input class="form-control" type="date" name="date_joining" id="date_joining" class="form-control required" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">Phone</label>
                          <input class="form-control" type="number" name="phone" id="phone" class="form-control required" />
                        </div>
                        <div class="col-md-4 form-group mb-2">
                          <label class="form-label">D.O.B.</label>
                          <input class="form-control" type="date" name="dob" id="dob" class="form-control required" />
                        </div>
                        <div class="col-md-6 form-group mb-2">
                          <label class="form-label">Staff Photo</label>
                          <br>
                          <img class="mb-2" src="" id="staff_photo" width="80" />
                          <input class="form-control" type="file" accept="image/*" name="staff_photo" class="form-control" />
                        </div>
                        <div class="col-md-6 form-group mb-2">
                          <label class="form-label">Current Address</label>
                          <br>
                          <input class="form-control mt-4" type="text" name="current_address" id="current_address" class="form-control required" />
                        </div>
                        <div class="form-group mb-2 contact-btn pl-3">
                          <button type="submit" class="btn btn-primary" id="btn_contact" >Update</button>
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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
              <form method="POST" id="delete_yes"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                <div class="modal-body">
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
      $('#add_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('staffid_design')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#visitors_modal').modal('hide');
            swal("Data  Added  Successfully", "", "success", {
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
          url: "{{url('delete_staffid_design')}}",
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
      // Update Staff Id Card
      $('.edit').on('click', function(e) {
        var id = $(this).attr("data-id");
        var staff_name = $(this).attr("data-staff_name");
        var staff_id = $(this).attr("data-staff_id");
        var current_address = $(this).attr("data-current_address");
        var dob = $(this).attr("data-dob");
        var designation = $(this).attr("data-designation");
        var department = $(this).attr("data-department");
        var father_name = $(this).attr("data-father_name");
        var mother_name = $(this).attr("data-mother_name");
        var phone = $(this).attr("data-phone");
        var date_joining = $(this).attr("data-date_joining");
        var institute_name = $(this).attr("data-institute_name");
        var card_title = $(this).attr("data-card_title");
        var intst_address = $(this).attr("data-intst_address");
        var header_color = $(this).attr("data-header_color");
        var bg_image = $(this).attr("data-bg_image");
        var inst_logo = $(this).attr("data-inst_logo");
        var signature = $(this).attr("data-signature");
        var staff_photo = $(this).attr("data-staff_photo");
        $('#id').val(id);
        $('#staff_name').val(staff_name);
        $('#staff_id').val(staff_id);
        $('#current_address').val(current_address);
        $('#dob').val(dob);
        $('#designation').val(designation);
        $('#department').val(department);
        $('#father_name').val(father_name);
        $('#mother_name').val(mother_name);
        $('#phone').val(phone);
        $('#date_joining').val(date_joining);
        $('#institute_name').val(institute_name);
        $('#card_title').val(card_title);
        $('#intst_address').val(intst_address);
        $('#old-color').val(header_color);
        $('#bg_image').attr('src', bg_image);
        $('#inst_logo').attr('src', inst_logo);
        $('#signature').attr('src', signature);
        $('#staff_photo').attr('src', staff_photo);
        $('#edit_modal').modal('show');
      });
      $('#edit_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('edit_staffid_design')}}",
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