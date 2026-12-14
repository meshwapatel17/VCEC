@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php $sitesettings=DB::table('app_program_affiliate_sitesettings')->where('affiliate_id',$adminlogin->id)->first(); 
$premuim = DB::table('app_program_affiliate_account')->where('url_slug',$adminlogin->url_slug)->first(); 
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

          <div class="card p-3" >
            <h3 class="mt-2">
              <b style="">Site Settings</b>
            </h3>
            <form method="POST" enctype="multipart/form-data" id="site_settings" action="javascript:void(0);">
              <fieldset> @csrf <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
                <input type="hidden" name="id" value="{{$sitesettings->id ?? ''}}">
                <div class="row">
                  <div class="col-sm-4">
                    <div class="mb-3">
                      <label for="">Twitter Link </label>
                      <input class="form-control form-control-sm" name="twitter_link" value="{{$sitesettings->twitter_link ?? ''}}"  type="text" placeholder="www.twitter.com" style="height:45px;line-height:35px;">
                    </div>
                  </div>
                  <div class="col-sm-4">
                    <div class="mb-3">
                      <label for=""> Facebook Link </label>
                      <input class="form-control form-control-sm" name="facebook_link" value="{{$sitesettings->facebook_link ?? ''}}"  type="text" placeholder="www.facebook.com" style="height:45px;line-height:35px;">
                    </div>
                  </div>
                  <div class="col-sm-4">
                    <div class="mb-3">
                      <label for=""> Youtube Link </label>
                      <input class="form-control form-control-sm" name="youtube_link" value="{{$sitesettings->youtube_link ?? ''}}"  type="text" placeholder="www.youtube.com" style="height:45px;line-height:35px;">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-sm-4">
                    <div class="mb-3">
                      <label for=""> Linkedin Link </label>
                      <input class="form-control form-control-sm" name="linkedin_link" value="{{$sitesettings->linkedin_link ?? ''}}"  type="text" placeholder="www.linkedin.com" style="height:45px;line-height:35px;">
                    </div>
                  </div>
                  <div class="col-sm-4">
                    <div class="mb-3">
                      <label for="">Instagram Link </label>
                      <input class="form-control form-control-sm" name="insta_link" value="{{$sitesettings->insta_link ?? ''}}"  type="text" placeholder="www.instagram.com" style="height:45px;line-height:35px;">
                    </div>
                  </div>
                  <div class="col-sm-4">
                    <div class="mb-3">
                      <label for=""> Telegram Link </label>
                      <input class="form-control form-control-sm" name="telegram_link" value="{{$sitesettings->telegram_link ?? ''}}"  type="text" placeholder="www.telegram.com" style="height:45px;line-height:35px;">
                    </div>
                  </div>
                </div>
                <button type="submit" class="btn btn-primary" id="site_btn">Submit</button>
              </fieldset>
            </form>
          </div>
     

            </div>
            <!-- / Content -->

            

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
   <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
  
                <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>


 <script>
      // Manage Site Settings
      $('#site_settings').submit(function(e) {
        $("#site_btn").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('digitalclass/manage/sitesettings')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            swal("Good job!", "Data Updated Successfully", "success");
            $("#site_btn").prop('disabled', false);
            $(".spinner-border-sm").css("display", "none");
            $('#mySuccess').modal('show');
            $("#a_proceed_next").attr("href", "https://evaluation.carsonclick.com/evaluation-rating/" + data);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "Data not Updated ", "error");
            $("#site_btn").prop('disabled', false);
            $(".spinner-border-sm").css("display", "none");
          }
        });
      });
       $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');

        
  });
    </script>
@endsection
 @endforeach
@else
 <script>
window.location = "{{ url('admin/login')}}";
</script> @endif