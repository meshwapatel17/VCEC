@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
 @php $certificates=DB::table('app_program_affiliate_student_certificate')
 ->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_student_certificate.student_id') 
 ->select('app_program_affiliate_student_certificate.*','app_program_enquiries.name','app_program_enquiries.section','app_program_enquiries.standard')
 ->where('app_program_affiliate_student_certificate.affiliate_id',$adminlogin->id)->orderBy('id', 'desc')->get(); $plan = DB::table('app_program_premuim')
 ->where('affiliate_id',$adminlogin->id)->first();
 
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
            <body> @if($plan === null) 
            <a href="javascript:void(0);" class="all_plan_modal">
      <section class="main" style="">
        <!-- Begin Page Content -->
  
          <!-- DataTales Example -->
          <div class="card shadow mb-4 all_plan_modal">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
                <b style="font-size:18px;">Student Certificate List</b>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Student Name</th>
                      <th> Course Name</th>
                      <th>Grade</th>
                      <th>Date</th>
                      <th>Institute Sign</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($certificates as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td>{{$data->name}}</td>
                      <td>{{$data->course_name}}</td>
                      <td>{{$data->grade }}</td>
                      <td>{{$data->date}}</td>
                      <td>{{$data->institute_sign}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <form action="{{url('get-certificate')}}" method="post" target="_blank">
                          <input type="hidden" name="id" value="{{$data->id}}" />
                          <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                          <button type="submit" disabled class="btn btn-info btn-sm" data-id="{{$data->id}}" style="">Generate Certificate</button>
                        </form>
                      </td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
     
        <!-- /.container-fluid -->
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
              <b style="font-size:18px;">Student Certificate List</b>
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
                    <th>Sr no.</th>
                    <th>Student Name</th>
                    <th> Course Name</th>
                    <th>Grade</th>
                    <th>Date</th>
                    <th>Institute Sign</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody> @foreach($certificates as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$data->name}}</td>
                    <td>{{$data->course_name}}</td>
                    <td>{{$data->grade }}</td>
                    <td>{{$data->date}}</td>
                    <td>{{$data->institute_sign}}</td>
                    <td class="d-flex" style="gap:5px;">
                      <form action="{{url('get-certificate')}}" method="post" target="_blank">
                        <input type="hidden" name="id" value="{{$data->id}}" />
                        <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                        <button type="submit" class="btn btn-info btn-sm" data-id="{{$data->id}}" style="">Generate Certificate</button>
                      </form>
                    </td>
                  </tr> @endforeach </tbody>
              </table>
            </div>
          </div>
        </div>
     
      <!-- /.container-fluid -->
    </section>
    @elseif($plan->package === "Free Trial")
    <section class="main" style="">
      <!-- Begin Page Content -->
    
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;">Student Certificate List</b>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Student Name</th>
                    <th> Course Name</th>
                    <th>Grade</th>
                    <th>Date</th>
                    <th>Institute Sign</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody> @foreach($certificates as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$data->name}}</td>
                    <td>{{$data->course_name}}</td>
                    <td>{{$data->grade }}</td>
                    <td>{{$data->date}}</td>
                    <td>{{$data->institute_sign}}</td>
                    <td class="d-flex" style="gap:5px;">
                      <form action="{{url('get-certificate')}}" method="post" target="_blank">
                        <input type="hidden" name="id" value="{{$data->id}}" />
                        <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                        <button type="submit" class="btn btn-info btn-sm" data-id="{{$data->id}}" style="">Generate Certificate</button>
                      </form>
                    </td>
                  </tr> @endforeach </tbody>
              </table>
            </div>
          </div>
        </div>
   
      <!-- /.container-fluid -->
    </section> 
    @elseif($plan->package === "Start-Up Plan") 
    <a href="javascript:void(0);" class="ifstartup">
      <section class="main" style="">
        <!-- Begin Page Content -->
     
          <!-- DataTales Example -->
          <div class="card shadow mb-4 ifstartup">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
                <b style="font-size:18px;">Student Certificate List</b>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Student Name</th>
                      <th> Course Name</th>
                      <th>Grade</th>
                      <th>Date</th>
                      <th>Institute Sign</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($certificates as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td>{{$data->name}}</td>
                      <td>{{$data->course_name}}</td>
                      <td>{{$data->grade }}</td>
                      <td>{{$data->date}}</td>
                      <td>{{$data->institute_sign}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <form action="{{url('get-certificate')}}" method="post" target="_blank">
                          <input type="hidden" name="id" value="{{$data->id}}" />
                          <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                          <button type="submit" disabled class="btn btn-info btn-sm" data-id="{{$data->id}}" style="">Generate Certificate</button>
                        </form>
                      </td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
       
        <!-- /.container-fluid -->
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
                <b style="font-size:18px;">Student Certificate List</b>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Student Name</th>
                      <th> Course Name</th>
                      <th>Grade</th>
                      <th>Date</th>
                      <th>Institute Sign</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($certificates as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td>{{$data->name}}</td>
                      <td>{{$data->course_name}}</td>
                      <td>{{$data->grade }}</td>
                      <td>{{$data->date}}</td>
                      <td>{{$data->institute_sign}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <form action="{{url('get-certificate')}}" method="post" target="_blank">
                          <input type="hidden" name="id" value="{{$data->id}}" />
                          <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                          <button type="submit" disabled class="btn btn-info btn-sm" data-id="{{$data->id}}" style="">Generate Certificate</button>
                        </form>
                      </td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
      
        <!-- /.container-fluid -->
      </section>
    </a> 
    @endif 
    @endif 
    <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script>
      $('.add_data').on('click', function(e) {
        $('#add_modal').modal('show');
      });
      $('#add_form').submit(function(e) {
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
          url: "{{url('delete_complain')}}",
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
        var student_name = $(this).attr("data-student_name");
        var course_name = $(this).attr("data-course_name");
        var date = $(this).attr("data-date");
        var grade = $(this).attr("data-grade");
        var institute_sign = $(this).attr("data-institute_sign");
        var note = $(this).attr("data-note");
        $('#id').val(id);
        $('#student_name').val(student_name);
        $('#course_name').val(course_name);
        $('#date').val(date);
        $('#grade').val(grade);
        $('#institute_sign').val(institute_sign);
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