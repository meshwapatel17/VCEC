@if(Session::get('admin_login'))
@foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 

$all_leaves = DB::table('app_program_student_leave_request')
              ->join('app_program_enquiries','app_program_enquiries.id','app_program_student_leave_request.student_id')
              ->select('app_program_student_leave_request.*','app_program_enquiries.name','app_program_enquiries.standard')
             ->where('app_program_student_leave_request.affiliate_id',$adminlogin->id)
             ->orderby('app_program_student_leave_request.id','DESC')
             ->get(); 
             
$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first(); 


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
              <b style="font-size:18px;">Student Leave Request List</b>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'leave_lists']) }}">
                  <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1" />
                </a>
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th style="white-space: pre;">Student Name</th>
                    @if($adminlogin->id == '2977') 
                    <th>Course</th>
                    @else
                    <th>Class</th>
                    @endif
                    <th style="white-space: pre;">Apply Date</th>
                    <th style="white-space: pre;">Leave From</th>
                    <th style="white-space: pre;">Leave To</th>
                    <th style="white-space: pre;">Leave Status</th>
                    <th>Reason</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody> @foreach($all_leaves as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td style="white-space: pre;">{{$data->name ?? ''}}</td>
                    <td>{{$data->standard ?? ''}}</td>
                    <td>{{$data->apply_date}}</td>
                    <td>{{$data->leave_from}}</td>
                    <td>{{$data->leave_to}}</td>
                    <td> @if($data->leave_status == "Pending") <button type="button" class="btn btn-warning">{{$data->leave_status}}</button> @elseif($data->leave_status == "Approved") <button type="button" class="btn btn-success">{{$data->leave_status}}</button> @else <button type="button" class="btn btn-danger">{{$data->leave_status}}</button> @endif </td>
                    <td>{{$data->reason}}</td>
                    <td class="d-flex" style="gap:5px;">
                      <a href="javascript:void(0);" disabled data-id="{{$data->id}}" data-student_id="{{$data->student_id}}"  data-apply_date="{{$data->apply_date}}" data-leave_from="{{$data->leave_from}}" data-leave_to="{{$data->leave_to}}" data-leave_status="{{$data->leave_status}}" data-reason="{{$data->reason}}" class="edit">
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
 
      <!--Edit Modal-->
      <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
                   <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Leave </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="edit_form">
                       @csrf
                       <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                    <input type="hidden" name="student_id" id="student_id">
                    <div class="row">
                            <div class="form-group mb-2 col-md-12">
                        <label class="form-label">Reason</label>
                        <input class="form-control" type="text" name="reason" id="reason" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Apply Date</label>
                        <input class="form-control" type="date" name="apply_date" id="apply_date" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                  
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Leave From</label>
                        <input class="form-control" type="date" name="leave_from" id="leave_from" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Leave To</label>
                        <input class="form-control" type="date" name="leave_to" id="leave_to" required placeholder="" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Status </label>
                        <select class="form-control" name="leave_status" id="leave_status" aria-label="Default select example">
                          <option value="Pending">Pending</option>
                          <option value="Approved">Approved</option>
                          <option value="Disapproved">Disapproved</option>
                        </select>
                      </div>
                 
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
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
            <form method="POST" id="delete_yes"> @csrf <div class="modal-body">
                <input type="hidden" name="deleted_id" id="deleted_id" value="" />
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
    </section>

    <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script>
      //       $(document).ready(function() {
      //     $("#selectedidoptiontwo").select2();
      // });
      $('.add_new').on('click', function(e) {
        $('#add_modal').modal('show');
      });
      $('#add_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('add_student_leave_request')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#add_form').modal('hide');
            swal("Leave Request  Added  Successfully", "", "success", {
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
          url: "{{url('delete_leave_request')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#deleteModal').modal('hide');
            swal("Request Deleted  Successfully", "", "success", {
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
        var apply_date = $(this).attr("data-apply_date");
        var leave_from = $(this).attr("data-leave_from");
        var leave_to = $(this).attr("data-leave_to");
        var leave_status = $(this).attr("data-leave_status");
        var reason = $(this).attr("data-reason");
        var student_id = $(this).attr("data-student_id");
        
        $('#id').val(id);
        $('#apply_date').val(apply_date);
        $('#leave_from').val(leave_from);
        $('#leave_to').val(leave_to);
        $('#leave_status').val(leave_status);
        $('#reason').val(reason);
        $('#student_id').val(student_id);
        $('#edit_modal').modal('show');
      });
      $('#edit_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('edit_student_leave_request')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#edit_modal').modal('hide');
            swal("Request  Updated  Successfully", "", "success", {
              button: "OK",
            }).then((value) => {
              location.reload();
            });
            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "", "error");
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
window.location = "{{ url('admin/login')}}";
</script> @endif