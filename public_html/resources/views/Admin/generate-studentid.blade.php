@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
 @php
 $admission = DB::table('app_program_enquiries') ->where('affiliate_id', $adminlogin->id)
 ->where('is_admission','=','1') ->where('admission_status','=','1')
 ->orderBy('id', 'desc') ->get();
 $plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));

 @endphp
<!DOCTYPE html>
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
           
  <body> @if($plan === null) <a href="javascript:void(0);" class="all_plan_modal">
      <section class="main" style="">
        <!-- Begin Page Content -->
      
          <!-- DataTales Example -->
          <div class="card shadow mb-4 all_plan_modal">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
                <b style="font-size:18px;">Admission List</b>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Generate Id</th>
                      <th> Admission no.</th>
                      <th> Roll no.</th>
                      <th>Name</th>
                      <th>Photo</th>
                      <th>Class</th>
                      <th>Section</th>
                      <th>D.O.B.</th>
                      <th>Phone</th>
                      <th>Email</th>
                      <th>Gender</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($admission as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td>
                        <form action="{{url('get-studentId')}}" method="post">
                          <input type="hidden" name="id" value="{{$data->id}}" />
                          <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                          <button type="submit" disabled class="btn btn-info btn-sm" data-id="{{$data->id}}" style="">Generate </button>
                        </form>
                      </td>
                      <td>{{$data->admission_no}}</td>
                      <td>{{$data->roll_no}}</td>
                      <td>{{$data->name }}</td>
                      <td>
                        <img src="{{$data->photo}}" width="80" />
                      </td>
                      <td>{{$data->standard}}</td>
                      <td>{{$data->section}}</td>
                      <td>{{$data->dob}}</td>
                      <td>{{$data->phone}}</td>
                      <td>{{$data->email}}</td>
                      <td>{{$data->gender}}</td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
     
        <!-- /.container-fluid -->
        <!--Delete Modal-->
        <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="cancelModalTitle">Delete Record</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
                  <span aria-hidden="true">&times;</span>
                </button>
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
              <b style="font-size:18px;">Admission List</b>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'admission_list']) }}">
                  <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1" />
                </a>
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Generate Id</th>
                    <th> Admission no.</th>
                    <th> Roll no.</th>
                    <th>Name</th>
                    <th>Photo</th>
                    <th>Class</th>
                    <th>Section</th>
                    <th>D.O.B.</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Gender</th>
                  </tr>
                </thead>
                <tbody> @foreach($admission as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td>
                      <form action="{{url('get-studentId')}}" method="post">
                        <input type="hidden" name="id" value="{{$data->id}}" />
                        <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                        <button type="submit" class="btn btn-info btn-sm" data-id="{{$data->id}}" style="">Generate </button>
                      </form>
                    </td>
                    <td>{{$data->admission_no}}</td>
                    <td>{{$data->roll_no}}</td>
                    <td>{{$data->name }}</td>
                    <td>
                      <img src="{{$data->photo}}" width="80" />
                    </td>
                    <td>{{$data->standard}}</td>
                    <td>{{$data->section}}</td>
                    <td>{{$data->dob}}</td>
                    <td>{{$data->phone}}</td>
                    <td>{{$data->email}}</td>
                    <td>{{$data->gender}}</td>
                  </tr> @endforeach </tbody>
              </table>
            </div>
          </div>
        </div>
    
      <!-- /.container-fluid -->
      <!--Delete Modal-->
      <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="cancelModalTitle">Delete Record</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
                <span aria-hidden="true">&times;</span>
              </button>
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
    </section>
    @elseif($plan->package === "Free Trial")
    <section class="main" style="">
      <!-- Begin Page Content -->
    
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;">Admission List</b>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Generate Id</th>
                    <th> Admission no.</th>
                    <th> Roll no.</th>
                    <th>Name</th>
                    <th>Photo</th>
                    <th>Class</th>
                    <th>Section</th>
                    <th>D.O.B.</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Gender</th>
                  </tr>
                </thead>
                <tbody> @foreach($admission as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td>
                      <form action="{{url('get-studentId')}}" method="post">
                        <input type="hidden" name="id" value="{{$data->id}}" />
                        <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                        <button type="submit" class="btn btn-info btn-sm" data-id="{{$data->id}}" style="">Generate </button>
                      </form>
                    </td>
                    <td>{{$data->admission_no}}</td>
                    <td>{{$data->roll_no}}</td>
                    <td>{{$data->name }}</td>
                    <td>
                      <img src="{{$data->photo}}" width="80" />
                    </td>
                    <td>{{$data->standard}}</td>
                    <td>{{$data->section}}</td>
                    <td>{{$data->dob}}</td>
                    <td>{{$data->phone}}</td>
                    <td>{{$data->email}}</td>
                    <td>{{$data->gender}}</td>
                  </tr> @endforeach </tbody>
              </table>
            </div>
          </div>
        </div>
  
      <!-- /.container-fluid -->
      <!--Delete Modal-->
      <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="cancelModalTitle">Delete Record</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
                <span aria-hidden="true">&times;</span>
              </button>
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
    </section>
    @elseif($plan->package === "Start-Up Plan") 
    <a href="javascript:void(0);" class="ifstartup">
      <section class="main" style="">
        <!-- Begin Page Content -->
      
          <!-- DataTales Example -->
          <div class="card shadow mb-4 ifstartup">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
                <b style="font-size:18px;">Admission List</b>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Generate Id</th>
                      <th> Admission no.</th>
                      <th> Roll no.</th>
                      <th>Name</th>
                      <th>Photo</th>
                      <th>Class</th>
                      <th>Section</th>
                      <th>D.O.B.</th>
                      <th>Phone</th>
                      <th>Email</th>
                      <th>Gender</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($admission as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td>
                        <form action="{{url('get-studentId')}}" method="post">
                          <input type="hidden" name="id" value="{{$data->id}}" />
                          <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                          <button type="submit" disabled class="btn btn-info btn-sm" data-id="{{$data->id}}" style="">Generate </button>
                        </form>
                      </td>
                      <td>{{$data->admission_no}}</td>
                      <td>{{$data->roll_no}}</td>
                      <td>{{$data->name }}</td>
                      <td>
                        <img src="{{$data->photo}}" width="80" />
                      </td>
                      <td>{{$data->standard}}</td>
                      <td>{{$data->section}}</td>
                      <td>{{$data->dob}}</td>
                      <td>{{$data->phone}}</td>
                      <td>{{$data->email}}</td>
                      <td>{{$data->gender}}</td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
      
        <!-- /.container-fluid -->
        <!--Delete Modal-->
        <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="cancelModalTitle">Delete Record</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
                  <span aria-hidden="true">&times;</span>
                </button>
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
                <b style="font-size:18px;">Admission List</b>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Generate Id</th>
                      <th> Admission no.</th>
                      <th> Roll no.</th>
                      <th>Name</th>
                      <th>Photo</th>
                      <th>Class</th>
                      <th>Section</th>
                      <th>D.O.B.</th>
                      <th>Phone</th>
                      <th>Email</th>
                      <th>Gender</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($admission as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td>
                        <form action="{{url('get-studentId')}}" method="post">
                          <input type="hidden" name="id" value="{{$data->id}}" />
                          <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                          <button type="submit" disabled class="btn btn-info btn-sm" data-id="{{$data->id}}" style="">Generate </button>
                        </form>
                      </td>
                      <td>{{$data->admission_no}}</td>
                      <td>{{$data->roll_no}}</td>
                      <td>{{$data->name }}</td>
                      <td>
                        <img src="{{$data->photo}}" width="80" />
                      </td>
                      <td>{{$data->standard}}</td>
                      <td>{{$data->section}}</td>
                      <td>{{$data->dob}}</td>
                      <td>{{$data->phone}}</td>
                      <td>{{$data->email}}</td>
                      <td>{{$data->gender}}</td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
   
        <!-- /.container-fluid -->
        <!--Delete Modal-->
        <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="cancelModalTitle">Delete Record</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
                  <span aria-hidden="true">&times;</span>
                </button>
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
      </section>
    </a>
    @endif 
    @endif
    <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script>
      $('.add').on('click', function(e) {
        $('#add_modal').modal('show');
      });
      $('#add_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('add_admission')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#add_modal').modal('hide');
            swal("Admission  Added  Successfully", "", "success", {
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
          url: "{{url('delete_admission')}}",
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
        var admission_no = $(this).attr("data-admission_no");
        var admission_date = $(this).attr("data-admission_date");
        var roll_no = $(this).attr("data-roll_no");
        var standard = $(this).attr("data-standard");
        var section = $(this).attr("data-section");
        var f_name = $(this).attr("data-f_name");
        var l_name = $(this).attr("data-l_name");
        var dob = $(this).attr("data-dob");
        var gender = $(this).attr("data-gender");
        var email = $(this).attr("data-email");
        var category = $(this).attr("data-category");
        var address = $(this).attr("data-address");
        var phone = $(this).attr("data-phone");
        var mother_name = $(this).attr("data-mother_name");
        var mother_phone = $(this).attr("data-mother_phone");
        var father_phone = $(this).attr("data-father_phone");
        var father_name = $(this).attr("data-father_name");
        var photo = $(this).attr("data-photo");
        $('#id').val(id);
        $('#admission_no').val(admission_no);
        $('#admission_date').val(admission_date);
        $('#section').val(section);
        $('#roll_no').val(roll_no);
        $('#f_name').val(f_name);
        $('#standard').val(standard);
        $('#l_name').val(l_name);
        $('#dob').val(dob);
        $('#gender').val(gender);
        $('#category').val(category);
        $('#address').val(address);
        $('#phone').val(phone);
        $('#email').val(email);
        $('#mother_name').val(mother_name);
        $('#mother_phone').val(mother_phone);
        $('#father_phone').val(father_phone);
        $('#father_name').val(father_name);
        $('#photo').attr('src', photo);
        $('#edit_modal').modal('show');
      });
      $('#edit_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('edit_admission')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#edit_modal').modal('hide');
            swal("Admission Details  Updated  Successfully", "", "success", {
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