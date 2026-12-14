@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php
$blog= DB::table('app_program_affiliate_blogs')->where('affiliate_id',$teacherlogin->affiliate_id)->orderBy('id', 'desc')->get();

$plan = DB::table('app_program_premuim')->where('affiliate_id',$teacherlogin->affiliate_id)->first();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));

@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <style>

 @media only screen and (max-width: 600px) {
  .main_heading{
        display:none;
    }
}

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
     <!-- Begin Page Content -->
    

<!-- Page Heading -->
<div class=" mb-4">
       @if(($plan) == null)

<a href="javascript:void(0);" class="btn_lock main">
      
          <div class="card" style="width:-webkit-fill-available;padding:15px;">
             <span class="d-flex" style="gap:10px;"><h3 class="mt-2" ><b style="font-size:18px;">Add Blog</b></h3>
                             <img src="https://img.icons8.com/color/50/000000/lock--v1.png" style=" height:30px;width:30px;margin-top: 3px;    ">
                               </span>
              <fieldset>

              <form method="post" id="blog_form" style="pointer-events: none;">

         @csrf
           <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
           
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="mb-3">
                        <label class="form-label" for="">Banner</label>
                        <input class="form-control form-control-sm" name="banner" type="file" accept="image/*" placeholder="text ..." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    
                  
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for=""> Blogger Name</label>
                        <input class="form-control form-control-sm"  name="blogger_name"  type="text" placeholder="text . . ." required  style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for="">Heading </label>
                        <input class="form-control form-control-sm"  name="heading"  type="text" placeholder="text . . ." required  style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for=""> Description</label>
                        <input class="form-control form-control-sm"  name="desceription"  type="text" placeholder="text . . ." required  style="height:45px;line-height:35px;">
                      </div>
                    </div>
                 
                
                    <div class="col-sm-12">
                      <div class="mb-3">
                        <label class="form-label" for="">Paragraph</label>
                        <textarea  class="form-control form-control-sm" name="paragraph" id="summernote" required style="height:45px;line-height:35px;"></textarea>
                      </div>
                    </div>
              
                 
                  </div>
                
              
              
                  <button type="submit" class="btn btn-primary" id="btn_blog">Publish</button>
                  </form>
              </fieldset>
                </div>
    
    </a>
          
          

   @else 
        @if($plan->package === "Premium" || $plan->package === "Start-Up Plan" || $plan->package === "Sell_Course_Startup" || $plan->package === "Free Trial" )

    <div class="card" style="padding:10px;">
          
              <fieldset>
          <h3 class="mt-2" ><b style="font-size:18px;">Add Blog</b></h3>
              <form method="post" id="blog_form">

         @csrf
           <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
           
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="mb-3">
                        <label class="form-label" for="">Banner</label>
                        <input class="form-control form-control-sm" name="banner" type="file" accept="image/*" placeholder="text ..." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    
             
                  <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for=""> Blogger Name</label>
                        <input class="form-control form-control-sm"  name="blogger_name"  type="text" placeholder="text . . ." required  style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for="">Heading </label>
                        <input class="form-control form-control-sm"  name="heading"  type="text" placeholder="text . . ." required  style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for=""> Description</label>
                        <input class="form-control form-control-sm"  name="desceription"  type="text" placeholder="text . . ." required  style="height:45px;line-height:35px;">
                      </div>
                    </div>
                
                    <div class="col-sm-12">
                      <div class="mb-3">
                        <label class="form-label" for="">Paragraph</label>
                        <textarea  class="form-control" name="paragraph" id="summernote" required   style="height:200px ;"></textarea>
                      </div>
                    </div>
              
                 
                  </div>
                
              
              
                  <button type="submit" class="btn btn-primary" id="btn_blog">Publish</button>
                  </form>
              </fieldset>
                </div>
    @else
    <a href="javascript:void(0);" class="btn_lock main">
      
          <div class="card" style="width:-webkit-fill-available;padding:15px;">
             <span class="d-flex" style="gap:10px;"><h3 class="mt-2" ><b style="font-size:18px;">Add Blog</b></h3>
                             <img src="https://img.icons8.com/color/50/000000/lock--v1.png" style=" height:30px;width:30px;margin-top: 3px;    ">
                               </span>
              <fieldset>

              <form method="post" id="blog_form" style="pointer-events: none;">

         @csrf
           <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
           
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="mb-3">
                        <label class="form-label" for="">Banner</label>
                        <input class="form-control form-control-sm" name="banner" type="file" accept="image/*" placeholder="text ..." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    
                  
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for=""> Blogger Name</label>
                        <input class="form-control form-control-sm"  name="blogger_name"  type="text" placeholder="text . . ." required  style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for="">Heading </label>
                        <input class="form-control form-control-sm"  name="heading"  type="text" placeholder="text . . ." required  style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for=""> Description</label>
                        <input class="form-control form-control-sm"  name="desceription"  type="text" placeholder="text . . ." required  style="height:45px;line-height:35px;">
                      </div>
                    </div>
                 
                
                    <div class="col-sm-12">
                      <div class="mb-3">
                        <label class="form-label" for="">Paragraph</label>
                        <textarea  class="form-control form-control-sm" name="paragraph" id="summernote" required style="height:45px;line-height:35px;"></textarea>
                      </div>
                    </div>
              
                 
                  </div>
                
              
              
                  <button type="submit" class="btn btn-primary" id="btn_blog">Publish</button>
                  </form>
              </fieldset>
                </div>
    
    </a>
    
    @endif
    @endif
  
  
     <section id="main" style="margin-top:3rem;padding-bottom:2rem;">
      <div class="container">
        <div class="card shadow mb-4">
                        <div class="card-body">
                            <div class="table-responsive">
              <h3 class="mt-2" ><b style="font-size:18px;">Published Blogs</b></h3>

         <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
             <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'blog_list']) }}">
    <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1"/></a>
    <thead>
            <tr>
              <th style=" text-align: center;">#</th>
              <th style="height: 40px;    text-align: center;">Title</th>
             
              <th style="text-align: center;">Blogger Name</th>
              <th style="text-align: center;">Show</th>
              <th style="text-align: center;">Date</th>
              <th style="text-align: center;">Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($blog as $key=>$data)
            <tr>
              <td>{{$key+1}}</td>
              <td> {{ \Illuminate\Support\Str::limit($data->heading, 40, $end='...') }}</td>
              
              <td>{{$data->blogger_name }}</td>
             <td>
                            
                           @if($data->active == 1)
                                        <label  class="custom-switch">
                                            <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input StatusSwitch" value="{{$data->id}}" checked>
                                            <span class="custom-switch-indicator" style=""></span>
                                        </label>
                                        @else
                                        <label  class="custom-switch">
                                            <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input StatusSwitch" value="{{$data->id}}">
                                            <span class="custom-switch-indicator"></span>
                                        </label>
                                        @endif
                                   
             </td>
              <td>{{$data->created_at}}</td>
              <td class="d-flex" style="gap:15px;">
                 
                     
                 <form method="get" action="{{url('staff/editblog')}}">
                   <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
                  <input type="hidden" name="id" value="{{$data->id}}">
                  <button type="submit" style="border: unset;background:unset;"  ><img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/></button>
                 </form>
                <form method="post" id="delete_blog">
                     @csrf
                     <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
                  <input type="hidden" name="id" value="{{$data->id}}">
                  <button type="submit" style="border: unset;background:unset;" ><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></button>
                </form>
              </td>
            </tr>
            @endforeach
            </tbody>
          </table>
          <br>
        </div>
        </div>
        </div>
      </div>
    </section>

    </div>
  
  
 <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.2.0.min.js"></script>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
   $(document).ready(function() {
  $('#summernote').summernote();
});

  // ADD FAQ Question Answer




  $('#blog_form').submit(function(e){

$("#btn_blog").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/manage/addblog')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
        swal("Good job!", "Blog Added Successfully ", "success", {
button: "OK",
}).then((value) => {
location.reload();
})


$("#btn_blog").prop('disabled', false);

},
error: function(errResponse) {
  swal("Somthing Went Wrong!", "Blog not Added", "error");
$("#btn_blog").prop('disabled', false);


}
});

});

   $(".btn_lock").click(function() {

         $("#getstartupmodal").modal('show');
  });



    // Delete Blog 
      $('#delete_blog').submit(function(e) {
        $("#course_btn").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('digitalclass/deleteblog')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
         
            swal("Good job!", "FAQ Deleted Successfully", "success", {
button: "OK",
}).then((value) => {
location.reload();
});
            $("#course_btn").prop('disabled', false);
            $(".spinner-border-sm").css("display", "none");
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "Something went Wrong ! ", "error");
            $("#course_btn").prop('disabled', false);
            $(".spinner-border-sm").css("display", "none");
          }
        });
      });
      
      // Show And Hide
      
    $('.StatusSwitch').change(function() {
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
          type:'get',
          url:"{{url('blog/status')}}",
          data:{checkedVal:checkedVal, toggleVal:switchLabel},
          success:function(data){
           //   alert(data.success);
          }
       });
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