@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
 @php
 
 $premuim = DB::table('app_program_affiliate_account')->where('url_slug',$adminlogin->url_slug)->first(); 
 $plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first(); 
 $zoom_setting = DB::table('affiliate_zoom_setting')->where('affiliate_id',$adminlogin->id)->first(); 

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

            <div class="container flex-grow-1 container-p-y">
           

          <div class="card" style="    width: -webkit-fill-available;
    padding: 15px;">
            <h3 class="mt-2">
              <b style="">Update Zoom Setting</b>
            </h3>
            <form method="post" id="profile_form">
                 @csrf 
                 <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
              <fieldset>
               
              
                <div class="row">
                  <div class="col-sm-4">
                    <div class="mb-3">
                      <label class="form-label" for="">Account Id</label>
                      <input class="form-control form-control-sm" name="accountId" value="{{$zoom_setting->accountId ?? ''}}"  type="text" required style="height:45px;line-height:35px;">
                    </div>
                  </div>
                  <div class="col-sm-4">
                    <div class="mb-3">
                      <label class="form-label" for="">Account Client Id</label>
                      <input class="form-control form-control-sm" name="accountClientId" value="{{$zoom_setting->accountClientId ?? ''}}" type="text" style="height:45px;line-height:35px;">
                    </div>
                  </div>
                  <div class="col-sm-4">
                    <div class="mb-3">
                      <label class="form-label" for="">Account Client Secret</label>
                      <input class="form-control form-control-sm" name="accountClientSecret" value="{{$zoom_setting->accountClientSecret ?? ''}}" type="text" style="height:45px;line-height:35px;">
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="mb-3">
                      <label class="form-label" for="">Zoom Client Id</label>
                      <input class="form-control form-control-sm" name="zoomId" value="{{$zoom_setting->zoomId ?? ''}}" type="text" style="height:45px;line-height:35px;">
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="mb-3">
                      <label class="form-label" for="">ZoomClient Secret</label>
                      <input class="form-control form-control-sm" name="zoomSecret" value="{{$zoom_setting->zoomSecret ?? ''}}" type="text" style="height:45px;line-height:35px;">
                    </div>
                  </div>
                </div>
               
                <button type="submit" class="btn btn-primary" id="btn_profile">Submit</button>
                 </fieldset>
        </form>
          </div>
      
       


            </div>
            <!-- / Content -->

            

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        

<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
  // Update Profile
  $('#profile_form').submit(function(e) {
    $("#btn_profile").prop('disabled', true);
    e.preventDefault();
    var formData = new FormData(this);
    $.ajax({
      type: "POST",
      url: "{{url('digitalclass/manage/updatezoom')}}",
      data: formData,
      processData: false,
      contentType: false,
      dataType: 'json',
      encode: true,
      success: function(data) {
        swal("Profile Updated Successfully", "", "success", {
          button: "OK",
        }).then((value) => {
          location.reload();
        });
        $("#btn_profile").prop('disabled', false);
        $(".spinner-border-sm").css("display", "none");
      },
      error: function(errResponse) {
        swal("Somthing Went Wrong!", "Data not Updated ", "error");
        $("#btn_profile").prop('disabled', false);
        $(".spinner-border-sm").css("display", "none");
      }
    });
  });
  $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');

  });
  
            $(".show_password").click(function(){
    var passwordInput = $("#password");
    var currentType = passwordInput.attr("type");
    
    if (currentType === "text") {
        passwordInput.attr("type", "password");
    } else { 
        passwordInput.attr("type", "text");
    }
});
</script>

@endsection
 @endforeach
@else
 <script>
window.location = "{{ url('admin/login')}}";
</script> @endif