@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php 
$adminlogin = DB::table('app_program_affiliate_account')->where('id',$teacherlogin->affiliate_id)->first();

$sitesettings=DB::table('app_program_affiliate_sitesettings')->where('affiliate_id',$teacherlogin->affiliate_id)->first();
$premuim = DB::table('app_program_affiliate_account')->where('url_slug',$adminlogin->url_slug)->first();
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
               <div class="container-xxl flex-grow-1 container-p-y">

<body> 



<!-- Page Heading -->
<div class=" mb-4">
                   
                    

     
  <div class="card" style="width:-webkit-fill-available;padding:15px;">
              <h3 class="mt-2" ><b style="font-size:18px;">Color Settings</b></h3>
            <form method="POST"  id="site_settings" >
            @csrf
            <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
            
            <input type="hidden" name="id" value="{{$sitesettings->id ?? ''}}">
              
              <fieldset>
            
           
            

                  <div class="row">
                    
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label  class="form-label"  for="">Click to choose  color </label>
                        <input class="form-control form-control-sm" name="color"  value="{{$sitesettings->color ?? ''}}" required type="color" style="height:45px;line-height:35px;">
                      </div>
                    </div>
                  
                  
                 
                  </div>
               

        <button type="submit" class="btn btn-primary" id="site_btn">Submit</button>

              </fieldset>
            </form>
                
                </div>
               

              
        
      </div>
  
  
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.2.0.min.js"></script>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> 
    <script>
    
// Manage Site Settings

$('#site_settings').submit(function(e){

$("#site_btn").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);

   $.ajax({
        type: "POST",
        url: "{{url('digitalclass/colorchange')}}",
        data:formData,
        processData: false,
        contentType: false,
        dataType: 'json', 
        encode  : true,
        success: function(data)
        {
swal("Awesome! Theme Changed Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});


$("#site_btn").prop('disabled', false);


        },error: function(errResponse) {
        swal("Somthing Went Wrong!", "Something went Wrong ! ", "error");


        }
        });


});

   $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');
  });
    </script>
    
</body>
</div>

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
@endsection
@endforeach
@else
 <script>
window.location = "{{ url('staff/login')}}";
</script>
@endif