@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php 
$postals = DB::table('app_program_affiliate_postal')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
$idcard = DB::table('app_program_affiliate_student_idcard')->where('affiliate_id',$teacherlogin->affiliate_id)->first();
$plan = DB::table('app_program_premuim')->where('affiliate_id',$teacherlogin->affiliate_id)->first();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));
 $admission = DB::table('app_program_enquiries') ->where('affiliate_id', $teacherlogin->affiliate_id)
 ->where('is_admission','=','1')
 ->where('admission_status','=','1')
 ->where('delete_status','=','0')
 ->where('status','=','DONE')
 ->orderBy('id', 'desc')
 ->get();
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
            <h3 class="mt-2" style="margin-top: 10px;">
              <b style="font-size:18px;">Student Id Card</b>
            </h3>
          </div>
          <div class="card-body">
            <div class="contact-cotant">
              <div class="contact_form">
                <form method="post" id="add_form"> @csrf <input type="hidden" name="id" value="{{$idcard->id ?? ''}}">
                  <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                  <div class="row">
                    <div class="form-group mb-2 col-md-4">
                      <label class="form-label">Background Image</label>
                      <br>
                      <img src="{{$idcard->bg_image ?? 'https://placehold.co/80x80.png'}}" class="mb-3" width="80" />
                      <input class="form-control" type="file" accept="image/*" name="bg_image" />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                      <label class="form-label">Institute Logo</label>
                      <br>
                      <img src="{{$idcard->inst_logo ?? 'https://placehold.co/80x80.png'}}" class="mb-3" width="80" />
                      <input class="form-control" type="file" accept="image/*" name="inst_logo" />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                      <label class="form-label">Signature</label>
                      <br>
                      <img src="{{$idcard->signature ?? 'https://placehold.co/80x80.png'}}" class="mb-3" width="80" />
                      <input class="form-control" type="file" accept="image/*" name="signature" />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                      <label class="form-label">Institute Name</label>
                      <input class="form-control" type="text" name="institute_name" value="{{$idcard->institute_name ?? ''}}" required placeholder="" />
                      <span class="Error"></span>
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">ID Card Title</label>
                      <input class="form-control" type="text" name="card_title" value="{{$idcard->card_title ?? ''}}" required />
                      <span class="Error"></span>
                    </div>
                    <div class="col-md-4 form-group mb-2">
                      <label class="form-label">Header Color</label>
                      <input class="form-control" type="color" name="header_color" value="{{$idcard->header_color ?? ''}}"  required />
                      <br>
                      <span class="Error"></span>
                    </div>
                    <div class="col-md-12 form-group mb-2">
                      <label class="form-label">Institute Address / Phone / Email</label>
                      <input class="form-control" name="intst_address" class="form-control required" rows="3" value="{{$idcard->intst_address ?? ''}}" style="height:60px;" />
                    </div>
                    <div class="form-group mb-2 contact-btn pl-3">
                      <button type="submit" class="btn btn-primary" id="btn_contact" >Update</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
            <br>
          </div>
        </div>
        
          <!-- DataTales Example -->
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;">
              <b style="font-size:18px;">Student List</b>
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
                    <th>Download</th>
                     @if($teacherlogin->affiliate_id == '2977') 
                      <th>Course</th>
                    <th>Batch</th>
                    @else
                      <th>Class</th>
                    <th>Section</th>
                    @endif
                    <th> Admission no.</th>
                    <th> Roll no.</th>
                    <th>Name</th>
                    <th>Photo</th>
                  
                  </tr>
                </thead>
                <tbody> @foreach($admission as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td>
                      <form action="{{url('get-studentId')}}" method="get" target="_blank">
                        <input type="hidden" name="id" value="{{$data->id}}" />
                        <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                        <button type="submit" class="btn btn-info btn-sm" data-id="{{$data->id}}" style="">Download </button>
                      </form>
                    </td>
                      <td>{{$data->standard}}</td>
                    <td>{{$data->section}}</td>
                    <td>{{$data->admission_no}}</td>
                    <td>{{$data->roll_no}}</td>
                    <td>{{$data->name }}</td>
                    <td>
                      <img src="{{$data->photo}}" width="80" />
                    </td>
                  
                
                  </tr> @endforeach </tbody>
              </table>
            </div>
          </div>
        </div>
    
      <!-- /.container-fluid -->
    </section>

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
          url: "{{url('studentid_design')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#visitors_modal').modal('hide');
            swal("Data  Updated  Successfully", "", "success", {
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