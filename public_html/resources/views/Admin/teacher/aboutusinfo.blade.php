@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php 
$adminlogin = DB::table('app_program_affiliate_account')->where('id',$teacherlogin->affiliate_id)->first();
$about=DB::table('app_program_page_aboutus')->where('affiliate_id',$teacherlogin->affiliate_id)->first();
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
        @media only screen and (min-width: 768px) {
         
      
     }
            body{
    font-size:11px !important;
}
  tbody{
    color:#000 !important;
}
  form{
    color:#000 !important;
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
    
   
  <!-- Begin Page Content -->
  

<!-- Page Heading -->
<div class=" mb-4">
        
          <div class="card" style="padding:15px;">
              <h3 class="mt-2" ><b style="font-size:18px;">About Us Details</b></h3>
          <form method="POST" enctype="multipart/form-data" id="about_page" action="javascript:void(0);" >
            @csrf
            <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
            <input type="hidden" name="id" value="{{$about->id ?? ''}}">
         
          
              <fieldset>

                <div class="row">
                  <div class="col-sm-12">
                    <div class="mb-3">
                      <label class="form-label" for="">Banner</label>
                       @if(($plan) == null)
                                                     <div class="btn_lock">
      <span >   <input class="form-control form-control-sm btn_lock" name="banner"  type="text"   readonly  placeholder="Choose Image" style="height:45px;line-height:35px;"><img src="https://img.icons8.com/color/20/000000/lock--v1.png"/ style="float: right;margin-top: -27px;margin-right: 12px;"></span>

</div>

 @else
                                @if($plan->package === "Premium" || $plan->package === "Start-Up Plan" || $plan->package === "Sell_Course_Startup" || $plan->package === "Free Trial" )
                              <input class="form-control" name="banner" type="file" accept="image/*" placeholder="text . . ." style="height:45px;line-height:35px;">
                           <img class="mt-2"  src="{{$about->banner ?? ''}}"          width="100"  />
             

@else
                                                     <div class="btn_lock">
      <span >   <input class="form-control form-control-sm btn_lock" name="banner"  type="text"   readonly  placeholder="Choose Image" style="height:45px;line-height:35px;"><img src="https://img.icons8.com/color/20/000000/lock--v1.png"/ style="float: right;margin-top: -27px;margin-right: 12px;"></span>

</div>

                      @endif
                      @endif
                    </div>
                  </div>
                
                 
                </div>
                
                
                
                <div class="row">
                  <div class="col-sm-6">
                  <div class="mb-3">
                      <label class="form-label" for="">Heading</label>
                      <input class="form-control form-control-sm" value="{{$about->heading ?? ''}}" name="heading" required type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                    </div>
                  </div>
                  <div class="col-sm-6">
                  <div class="mb-3">
                      <label class="form-label" for="">Short Description</label>
                      <input class="form-control form-control-sm" value="{{$about->short_desc ?? ''}}" name="short_desc" required type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                    </div>
                  </div>
                </div>
               
               
                  <div class="row">
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Highlighted Text</label>
                        <input class="form-control form-control-sm" value="{{$about->high_desc ?? ''}}" name="high_desc" required type="text" placeholder="text ..." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Long Description</label>
                        <input class="form-control form-control-sm" value="{{$about->long_desc ?? ''}}"  name="long_desc" required type="text" placeholder="text..."style="height:45px;line-height:35px;">
                      </div>
                    </div>
                   
                  </div>
                  <div class="row">
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Total Student </label>
                        <input class="form-control form-control-sm" value="{{$about->student ?? ''}}" name="student" type="text" placeholder="1 2 3 . . ."style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Total Branch </label>
                        <input class="form-control form-control-sm" value="{{$about->branch ?? ''}}" name="branch" type="text" placeholder="1 2 3 . . ."style="height:45px;line-height:35px;">
                      </div>
                    </div>
                  </div>

                  <hr style="margin: 30px 0 20px; border-top: 2px dashed #d9e2ef;">

                  <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #2986cc; border-radius: 8px; padding: 18px 20px; margin-bottom: 25px;">
                    <h4 style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 6px;">Secondary Section ("Who We Are" Section)</h4>
                    <p style="font-size: 13px; color: #64748b; margin-bottom: 0;">Manage the section shown with institute photo, title, highlight box and 4 checkmark features.</p>
                  </div>

                  <div class="row">
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for="">Section Tag / Subtitle</label>
                        <input class="form-control form-control-sm" value="{{$about->sec2_tag ?? 'WHO WE ARE'}}" name="sec2_tag" type="text" placeholder="WHO WE ARE" style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-8">
                      <div class="mb-3">
                        <label class="form-label" for="">Section Title / Heading</label>
                        <input class="form-control form-control-sm" value="{{$about->sec2_heading ?? ''}}" name="sec2_heading" type="text" placeholder="e.g. Ascent institute is the heart of knowledge. The center of excellence." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-sm-12">
                      <div class="mb-3">
                        <label class="form-label" for="">Section Description</label>
                        <textarea class="form-control" name="sec2_desc" rows="3" placeholder="We believe in working from roots and making its fruits, which means turning every ordinary child extraordinary..." style="font-size: 13px;">{{$about->sec2_desc ?? ''}}</textarea>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Quote / Highlight Box Text</label>
                        <input class="form-control form-control-sm" value="{{$about->sec2_quote ?? ''}}" name="sec2_quote" type="text" placeholder="e.g. Learn today. Lead tomorrow." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Upload Section Photo (Left Side Image)</label>
                        <input class="form-control" name="sec2_image" type="file" accept="image/*" style="height:45px;line-height:35px;">
                        @if(!empty($about->sec2_image))
                          <div class="mt-2 d-flex align-items-center gap-2">
                            <img src="{{ asset($about->sec2_image) }}" style="height: 60px; max-width: 120px; border-radius: 6px; border: 1px solid #ddd; object-fit: cover;" alt="Section Image">
                            <span class="text-muted" style="font-size: 11px;">Current Image</span>
                          </div>
                        @endif
                      </div>
                    </div>
                  </div>

                  <div class="mt-2 mb-3">
                    <b style="font-size: 14px; color: #1e293b;">Checkmark Feature Points (4 Cards)</b>
                  </div>

                  <div class="row">
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Feature Point 1</label>
                        <input class="form-control form-control-sm" value="{{$about->point1 ?? ''}}" name="point1" type="text" placeholder="e.g. Flexible learning options" style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Feature Point 2</label>
                        <input class="form-control form-control-sm" value="{{$about->point2 ?? ''}}" name="point2" type="text" placeholder="e.g. Practical classroom training" style="height:45px;line-height:35px;">
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Feature Point 3</label>
                        <input class="form-control form-control-sm" value="{{$about->point3 ?? ''}}" name="point3" type="text" placeholder="e.g. Career-focused programs" style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Feature Point 4</label>
                        <input class="form-control form-control-sm" value="{{$about->point4 ?? ''}}" name="point4" type="text" placeholder="e.g. Continuous student guidance" style="height:45px;line-height:35px;">
                      </div>
                    </div>
                  </div>

                  <button type="submit" class="btn btn-primary mt-2" id="btn_about" style="padding: 10px 24px; font-weight: 600;">Publish Changes</button>
                </div>
              </div>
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


$('#about_page').submit(function(e){

$("#btn_about").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/manage/aboutpage')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{

  swal("Good job!", "Data Updated Successfully", "success", {
button: "OK",
}).then((value) => {
location.reload();
});


$("#btn_about").prop('disabled', false);
$(".spinner-border-sm").css("display","none");



},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_about").prop('disabled', false);
$(".spinner-border-sm").css("display","none");

}
});

});

   $(".btn_lock").click(function() {

         $("#getstartupmodal").modal('show');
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