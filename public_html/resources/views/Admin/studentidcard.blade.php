@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
$postals = DB::table('app_program_affiliate_postal')->where('affiliate_id',$adminlogin->id)->get();
$idcard = DB::table('app_program_affiliate_student_idcard')->where('affiliate_id',$adminlogin->id)->first();
$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
 $admission = DB::table('app_program_enquiries') ->where('affiliate_id', $adminlogin->id)
 ->where('is_admission','=','1')
 ->where('admission_status','=','1')
 ->where('delete_status','=','0')
 ->where('upgrade_status','=','0')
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
        display:none;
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

  <input type="hidden"  id="institute_name" value="{{$adminlogin->business_name}}"   />

    <section class="main" style="">
      <!-- Begin Page Content -->
  
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;">
              <b style="font-size:18px;">Background Frame</b>
            </h3>
          </div>
          <div class="card-body">
            <div class="contact-cotant">
              <div class="contact_form">
               <div class="row">
                   <div class="col-xl-3 ">
                       <div class="card">
                       <img class="mt-3" src="/public/idcardframe.png" style="height:330px;"  />
                       <p class="text-center mt-3" style="font-size:18px;font-weight:700;">Frame 1</p>
                   </div>
                   </div>
                   <div class="col-xl-3 ">
                       <div class="card">
                       <img class="mt-3" src="/public/idcframe2.png"  style="height:330px;"  />
                     <p class="text-center mt-3" style="font-size:18px;font-weight:700;">Frame 2</p>
                   </div>
                   </div>
                   <div class="col-xl-3 ">
                       <div class="card">
                       <img class="mt-3" src="/public/idcframe3.png"  style="height:330px;"  />
                    <p class="text-center mt-3" style="font-size:18px;font-weight:700;">Frame 3</p>
                   </div>
                   </div>
                   <div class="col-xl-3 ">
                       <div class="card">
                       <img class="mt-3" src="/public/idcframe4.png" style="height:330px;"   />
                     <p class="text-center mt-3" style="font-size:18px;font-weight:700;">Frame 4</p>
                   </div>
                   </div>
                   <div class="col-xl-3 ">
                       <div class="card">
                       <img class="mt-3" src="/public/idcframe5.png" style="height:330px;"   />
                     <p class="text-center mt-3" style="font-size:18px;font-weight:700;">Frame 5</p>
                   </div>
                   </div>
                     @if($adminlogin->id == '1781')
                   <div class="col-xl-3 ">
                       <div class="card">
                       <img class="mt-3" src="/public/meogleid.png" style="height:330px;"   />
                     <p class="text-center mt-3" style="font-size:18px;font-weight:700;">Frame 6</p>
                   </div>
                   </div>
                   @endif
               </div>
              </div>
            </div>
            <br>
          </div>
        </div>
        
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
                  <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                  <div class="row">
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Background Image</label>
                   
      @if($idcard)                
<select class="form-select" aria-label="Default select example" name="bg_image" >
  <option value="Frame1" {{ $idcard->bg_image == 'Frame1' ? 'selected' : '' }}>Frame 1</option>
  <option value="Frame2" {{ $idcard->bg_image == 'Frame2' ? 'selected' : '' }}>Frame 2</option>
  <option value="Frame3" {{ $idcard->bg_image == 'Frame3' ? 'selected' : '' }}>Frame 3</option>
  <option value="Frame4" {{ $idcard->bg_image == 'Frame4' ? 'selected' : '' }}>Frame 4</option>
  <option value="Frame5" {{ $idcard->bg_image == 'Frame5' ? 'selected' : '' }}>Frame 5</option>
  @if($adminlogin->id == '1781')
  <option value="Frame6" {{ $idcard->bg_image == 'Frame6' ? 'selected' : '' }}>Frame 6</option>
  @endif
</select>
@else
<select class="form-select" aria-label="Default select example" name="bg_image" >
  <option value="Frame1">Frame 1</option>
  <option value="Frame2">Frame 2</option>
  <option value="Frame3">Frame 3</option>
  <option value="Frame4">Frame 4</option>
  <option value="Frame5">Frame 5</option>
   @if($adminlogin->id == '1781')
  <option value="Frame6">Frame 6</option>
  @endif
</select>
@endif

                    </div>
                     <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Institute Name</label>
                      <input class="form-control" type="text" name="institute_name" value="{{$idcard->institute_name ?? ''}}" required placeholder="" />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-12">
                      <label class="form-label">Institute Logo</label>
                      <br>
                      <img src="{{$idcard->inst_logo ?? 'https://placehold.co/80x80.png'}}" class="mb-3" width="80" />
                      <input class="form-control" type="file" accept="image/*" name="inst_logo" />
                     
                    </div>
                 
                   
                    <div class="col-md-6 form-group mb-2">
                      <label class="form-label">ID Card Title</label>
                      <input class="form-control" type="text" name="card_title" value="{{$idcard->card_title ?? ''}}" required />
                      <span class="Error"></span>
                    </div>
                    <div class="col-md-6 form-group mb-2">
                      <label class="form-label">Header Color</label>
                      <input class="form-control" type="color" name="header_color" value="{{$idcard->header_color ?? ''}}" style="height: 40px;"  required />
                      
                      <span class="Error"></span>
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
              <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
              
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Download</th>
                    <th style="white-space:nowrap;">Share On</th>
                    @if($adminlogin->id == '2977') 
                      <th>Course</th>
                      @else
                      <th>Class</th>
                      @endif
                      @if($adminlogin->id =="2977")
                    <th>Batch</th>
                    @else
                     <th>Section</th>
                    @endif
                    <th style="white-space:nowrap;"> Admission no.</th>
                    <th style="white-space:nowrap;"> Roll no.</th>
                    <th>Name</th>
                    <th>Photo</th>
                  
                  </tr>
                </thead>
                <tbody> @foreach($admission as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td>
                      <form  action="{{ url('get-studentId') }}" method="get" target="_blank">
                        <input type="hidden" name="id" value="{{$data->id}}" />
                        <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                        <button type="submit" class="btn btn-info btn-sm" data-id="{{$data->id}}" style="">Download </button>
                      </form>
                    </td>
                <td class="text-center" title="Share On Whatsapp"><a href="javascript:void(0);" class="share_to_whatsapp" data-name="{{$data->name}}" data-phone="{{$data->phone}}" data-url="/get-studentId?id={{$data->id}}&affiliate_id={{$data->affiliate_id}}" ><img width="30" height="30" src="https://img.icons8.com/color/30/whatsapp--v1.png" alt="whatsapp--v1"/></a></td>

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
  
                            $(document).on('click', '.share_to_whatsapp', function() {
                                
    // Get the dynamic data from data attributes and input fields
    var studentName = $(this).data('name').toUpperCase(); // Convert to uppercase
    var studentPhone = $(this).data('phone'); // Convert to uppercase
    var url = $(this).data('url'); // Convert to uppercase
    var instituteName = $('#institute_name').val().toUpperCase(); // Convert to uppercase


    // Construct the personalized message with bold formatting using '*'
    var message = "Hello, *" + studentName + "*\n\n" +
                  "Download  your Id card here \n\n" +
                  "*" + url + "*\n\n" +
                  "Team\n*" + instituteName + "*\n\n";
                  
    // URL encode the message for proper formatting in the WhatsApp link
    var encodedMessage = encodeURIComponent(message);
        var isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);
 if (isMobile) {
        var whatsappUrl = "whatsapp://send?phone=" + studentPhone + "&text=" + encodedMessage;
    } else {
        var whatsappUrl = "https://wa.me/" + studentPhone + "?text=" + encodedMessage;
    }
    // Construct the WhatsApp sharing URL

    // Open WhatsApp with the constructed message
    window.open(whatsappUrl, '_blank');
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