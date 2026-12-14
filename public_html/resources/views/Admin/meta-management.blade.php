@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 


$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
  
  try {
    $meta_details = DB::table('app_program_meta_settings')->where('affiliate_id',$adminlogin->id)->first();
  } catch (\Exception $e) {
    $meta_details = null;
  }

@endphp
<style>

  .custom-switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 30px;
}

.custom-switch input { 
  opacity: 0;
  width: 0;
  height: 0;
}

.custom-switch-indicator {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.custom-switch-indicator:before {
  position: absolute;
  content: "";
  height: 20px;
  width: 20px;
  left: 0px;
  bottom: 5px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .custom-switch-indicator {
  background-color: #2196F3;
}



input:checked + .custom-switch-indicator:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}

/* Rounded sliders */
.custom-switch-indicator {
  border-radius: 34px;
}

.custom-switch-indicator:before {
  border-radius: 50%;
}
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
           
              

  
    
      <section class="main" style="">
      
           <!-- Begin Page Content -->
                <div class="container">
<div class="card shadow mb-4" >
    <div class="card-header py-3">
         <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;"> Meta Management</b></h3>  
        
    </div>
</div>

<div class="card shadow mb-4" >
    <div class="card-header py-3">
       
        <div class="card-body">
            <div class="contact_form">
<form method="post" action="javascript:void(0);" id="home_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">

<h6 style="font-weight:bold;">Home Page<span class="d-flex" style=" float:right;"><p style=" margin-right: 10px;  margin-top: 5px;">Indexing</p>
@if(!empty($meta_details))
@if($meta_details->indexing_home == 1)
<label  class="custom-switch">
                        <input type="checkbox" name="" class="custom-switch-input HomeStatusSwitch" value="{{$meta_details->id}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                    </label>
                    @else
        <label  class="custom-switch">
                        <input type="checkbox" name="" class="custom-switch-input HomeStatusSwitch" value="{{$meta_details->id}}" >
                        <span class="custom-switch-indicator" style=""></span>
                    </label>
                  
                    
                    @endif
                      @else
                    @endif
                    </span></h6>


<div class="form-group col-md-12 mb-2">
  <label class="form-label">Meta Title</label>
  <input class="form-control" type="text" name="title_home" value="{{$meta_details->title_home ?? ''}}" required />
</div>
<div class="form-group col-md-12 mb-2">
  <label class="form-label">Meta Description</label>
  <input class="form-control" type="text" name="description_home" value="{{$meta_details->description_home ?? ''}}" required />
</div>



<div class="form-group contact-btn pl-3 mt-2">
<button type="submit" class="btn btn-primary"  >Update Now</button>
</div>
</div>
</form>
</div>

        </div>
    </div>
</div>

<div class="card shadow mb-4" >
    <div class="card-header py-3">
        <div class="card-body">
            <div class="contact_form">
<form method="post" action="javascript:void(0);" id="course_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">

<h6 style="font-weight:bold;">Course Page<span class="d-flex" style=" float:right;"><p style=" margin-right: 10px;  margin-top: 5px;">Indexing</p>
@if(!empty($meta_details))
@if($meta_details->indexing_course == 1)
<label  class="custom-switch">
                        <input type="checkbox" name="" class="custom-switch-input CourseStatusSwitch" value="{{$meta_details->id}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                    </label>
                    @else
        <label  class="custom-switch">
                        <input type="checkbox" name="" class="custom-switch-input CourseStatusSwitch" value="{{$meta_details->id}}" >
                        <span class="custom-switch-indicator" style=""></span>
                    </label>
                  
                    
                    @endif
                      @else
                    @endif
                    </span></h6>


<div class="form-group col-md-12 mb-2">
  <label class="form-label">Meta Title</label>
  <input class="form-control" type="text" name="title_course" value="{{$meta_details->title_course ?? ''}}" required />
</div>
<div class="form-group col-md-12 mb-2">
  <label class="form-label">Meta Description</label>
  <input class="form-control" type="text" name="description_course" value="{{$meta_details->description_course ?? ''}}" required />
</div>



<div class="form-group contact-btn pl-3 mt-2">
<button type="submit" class="btn btn-primary"  >Update Now</button>
</div>
</div>
</form>
</div>

        </div>
    </div>
</div>

<div class="card shadow mb-4" >
    <div class="card-header py-3">
        <div class="card-body">
            <div class="contact_form">
<form method="post" action="javascript:void(0);" id="about_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">

<h6 style="font-weight:bold;">About Us Page<span class="d-flex" style=" float:right;"><p style=" margin-right: 10px;  margin-top: 5px;">Indexing</p>
@if(!empty($meta_details))
@if($meta_details->indexing_about == 1)
<label  class="custom-switch">
                        <input type="checkbox" name="" class="custom-switch-input AboutStatusSwitch" value="{{$meta_details->id}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                    </label>
                    @else
        <label  class="custom-switch">
                        <input type="checkbox" name="" class="custom-switch-input AboutStatusSwitch" value="{{$meta_details->id}}" >
                        <span class="custom-switch-indicator" style=""></span>
                    </label>
                  
                    
                    @endif
                      @else
                    @endif
                    </span></h6>


<div class="form-group col-md-12 mb-2">
  <label class="form-label">Meta Title</label>
  <input class="form-control" type="text" name="title_about" value="{{$meta_details->title_about ?? ''}}" required />
</div>
<div class="form-group col-md-12 mb-2">
  <label class="form-label">Meta Description</label>
  <input class="form-control" type="text" name="description_about" value="{{$meta_details->description_about ?? ''}}" required />
</div>



<div class="form-group contact-btn pl-3 mt-2">
<button type="submit" class="btn btn-primary"  >Update Now</button>
</div>
</div>
</form>
</div>

        </div>
    </div>
</div>

<div class="card shadow mb-4" >
    <div class="card-header py-3">
        <div class="card-body">
            <div class="contact_form">
<form method="post" action="javascript:void(0);" id="blog_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">

<h6 style="font-weight:bold;">Blog Page<span class="d-flex" style=" float:right;"><p style=" margin-right: 10px;  margin-top: 5px;">Indexing</p>
@if(!empty($meta_details))
@if($meta_details->indexing_blog == 1)
<label  class="custom-switch">
                        <input type="checkbox" name="" class="custom-switch-input BlogStatusSwitch" value="{{$meta_details->id}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                    </label>
                    @else
        <label  class="custom-switch">
                        <input type="checkbox" name="" class="custom-switch-input BlogStatusSwitch" value="{{$meta_details->id}}" >
                        <span class="custom-switch-indicator" style=""></span>
                    </label>
                  
                    
                    @endif
                      @else
                    @endif
                    </span></h6>


<div class="form-group col-md-12 mb-2">
  <label class="form-label">Meta Title</label>
  <input class="form-control" type="text" name="title_blog" value="{{$meta_details->title_blog ?? ''}}" required />
</div>
<div class="form-group col-md-12 mb-2">
  <label class="form-label">Meta Description</label>
  <input class="form-control" type="text" name="description_blog" value="{{$meta_details->description_blog ?? ''}}" required />
</div>



<div class="form-group contact-btn pl-3 mt-2">
<button type="submit" class="btn btn-primary"  >Update Now</button>
</div>
</div>
</form>
</div>

        </div>
    </div>
</div>

<div class="card shadow mb-4" >
    <div class="card-header py-3">
        <div class="card-body">
            <div class="contact_form">
<form method="post" action="javascript:void(0);" id="faq_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">

<h6 style="font-weight:bold;">FAQ Page<span class="d-flex" style=" float:right;"><p style=" margin-right: 10px;  margin-top: 5px;">Indexing</p>
@if(!empty($meta_details))
@if($meta_details->indexing_faq == 1)
<label  class="custom-switch">
                        <input type="checkbox" name="" class="custom-switch-input FaqStatusSwitch" value="{{$meta_details->id}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                    </label>
                    @else
        <label  class="custom-switch">
                        <input type="checkbox" name="" class="custom-switch-input FaqStatusSwitch" value="{{$meta_details->id}}" >
                        <span class="custom-switch-indicator" style=""></span>
                    </label>
                  
                    
                    @endif
                      @else
                    @endif
                    </span></h6>


<div class="form-group col-md-12 mb-2">
  <label class="form-label">Meta Title</label>
  <input class="form-control" type="text" name="title_faq" value="{{$meta_details->title_faq ?? ''}}" required />
</div>
<div class="form-group col-md-12 mb-2">
  <label class="form-label">Meta Description</label>
  <input class="form-control" type="text" name="description_faq" value="{{$meta_details->description_faq ?? ''}}" required />
</div>



<div class="form-group contact-btn pl-3 mt-2">
<button type="submit" class="btn btn-primary"  >Update Now</button>
</div>
</div>
</form>
</div>

        </div>
    </div>
</div>

                    

                </div>
                <!-- /.container-fluid -->






    </section>
   

    
<script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script>
   
// Home
$('#home_form').submit(function(e){



$("#btn_contact").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('update_meta_home')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#add_modal').modal('hide');

swal("Data Updated  Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!","", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  


  // Show And Hide
  
    $('.HomeStatusSwitch').change(function() {
     var isChecked = $(this).is(':checked');
  
     var switchLabel = this.value;
     if(isChecked == true) {
       checkedVal = 1
     } else {
       checkedVal = 0
     }
     $.ajaxSetup({
       headers: {
           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
       }
   });
     $.ajax({
          type:'POST',
          url:"{{url('home_status_switch')}}",
          data:{checkedVal:checkedVal, toggleVal:switchLabel},
          success:function(data){
           swal("Home Page Indexing Updated", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

          }
       });
   });

// End Home 
    
// Course Start

$('#course_form').submit(function(e){


$("#btn_contact").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('update_meta_course')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{

swal("Data Updated   Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!","", "error");
$("#btn_contact").prop('disabled', false);


}
});

}); 

  // Show And Hide
  
    $('.CourseStatusSwitch').change(function() {
     var isChecked = $(this).is(':checked');
  
     var switchLabel = this.value;
     if(isChecked == true) {
       checkedVal = 1
     } else {
       checkedVal = 0
     }
     $.ajaxSetup({
       headers: {
           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
       }
   });
     $.ajax({
          type:'POST',
          url:"{{url('course_status_switch')}}",
          data:{checkedVal:checkedVal, toggleVal:switchLabel},
          success:function(data){
           swal("Course Page Indexing Updated", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

          }
       });
   });
// End Course



// About Start

$('#about_form').submit(function(e){


$("#btn_contact").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('update_meta_about')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{

swal("Data Updated  Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!","", "error");
$("#btn_contact").prop('disabled', false);


}
});

}); 

  // Show And Hide
  
    $('.AboutStatusSwitch').change(function() {
     var isChecked = $(this).is(':checked');
  
     var switchLabel = this.value;
     if(isChecked == true) {
       checkedVal = 1
     } else {
       checkedVal = 0
     }
     $.ajaxSetup({
       headers: {
           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
       }
   });
     $.ajax({
          type:'POST',
          url:"{{url('about_status_switch')}}",
          data:{checkedVal:checkedVal, toggleVal:switchLabel},
          success:function(data){
           swal("About Page Indexing Updated", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

          }
       });
   });
// End About


// Blog Start

$('#blog_form').submit(function(e){


$("#btn_contact").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('update_meta_blog')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{

swal("Data Updated  Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!","", "error");
$("#btn_contact").prop('disabled', false);


}
});

}); 

  // Show And Hide
  
    $('.BlogStatusSwitch').change(function() {
     var isChecked = $(this).is(':checked');
  
     var switchLabel = this.value;
     if(isChecked == true) {
       checkedVal = 1
     } else {
       checkedVal = 0
     }
     $.ajaxSetup({
       headers: {
           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
       }
   });
     $.ajax({
          type:'POST',
          url:"{{url('blog_status_switch')}}",
          data:{checkedVal:checkedVal, toggleVal:switchLabel},
          success:function(data){
           swal("Blog Page Indexing Updated", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

          }
       });
   });
// End Blog


// FAQ Start

$('#faq_form').submit(function(e){


$("#btn_contact").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('update_meta_faq')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{

swal("Data Updated  Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!","", "error");
$("#btn_contact").prop('disabled', false);


}
});

}); 

  // Show And Hide
  
    $('.FaqStatusSwitch').change(function() {
     var isChecked = $(this).is(':checked');
  
     var switchLabel = this.value;
     if(isChecked == true) {
       checkedVal = 1
     } else {
       checkedVal = 0
     }
     $.ajaxSetup({
       headers: {
           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
       }
   });
     $.ajax({
          type:'POST',
          url:"{{url('faq_status_switch')}}",
          data:{checkedVal:checkedVal, toggleVal:switchLabel},
          success:function(data){
           swal("Faq Page Indexing Updated", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

          }
       });
   });
   
// End FAQ

</script>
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