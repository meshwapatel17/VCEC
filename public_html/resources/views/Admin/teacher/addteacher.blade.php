@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php
$adminlogin = DB::table('app_program_affiliate_account')->where('id',$teacherlogin->affiliate_id)->first();

$premuim = DB::table('app_program_affiliate_account')->where('url_slug',$adminlogin->url_slug)->first();
$teacher= DB::table('app_program_affiliate_teacher')->where('affiliate_id',$teacherlogin->affiliate_id)->orderBy('id', 'desc')->get();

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
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
<body>
    <!-- Begin Page Content -->


<!-- Page Heading -->
<div class=" mb-4">
     @if(($plan) == null)

     
     <a href="javascript:void(0);" class="btn_lock main">
     
 
             
             <div class="card"  style="padding:20px;">
                   <span class="d-flex" style="gap:10px;"><h3 class="mt-2" ><b style="">Add Educators</b></h3>
                            <img src="https://img.icons8.com/color/50/000000/lock--v1.png"/ style=" height:30px;width:30px;margin-top: 3px;    ">
                               </span>
                 <form  method="post" id="teacher_form" enctype="multipart/form-data">
                     @csrf
              <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
              <fieldset>
                                <div class="row">
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Educator Name</label>
                        <input class="form-control form-control-sm" name="name" readonly type="text" placeholder="text ..." required style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Subject</label>
                        <input class="form-control form-control-sm" name="subject"  readonly  type="text" placeholder="text..." required style="height:45px;line-height:35px;">
                      </div>
                    </div>
                   
                  </div>

                       
                <div class="row">
                  <div class="col-sm-12">
                  <div class="mb-3">
                      <label class="form-label" for="">Picture</label>
                      <input class="form-control form-control-sm"  name="picture" readonly  type="test" accept="image/*" placeholder="Choose File" required style="height:45px;line-height:35px;">
                    </div>
                  </div>
                
                </div>
               
                  <div class="row">
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Designation </label>
                        <input class="form-control form-control-sm" name="designation" readonly  type="text" placeholder="text . . ." required style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for=""> Overview</label>
                        <input class="form-control form-control-sm" name="overview"  readonly  type="text" placeholder="text . . ." required style="height:45px;line-height:35px;">
                      </div>
                    </div>
                 
                  </div>

                  <div class="row">
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for="">Twitter Link </label>
                        <input class="form-control form-control-sm" name="twitter" readonly type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for=""> Facebook Link </label>
                        <input class="form-control form-control-sm" name="facebook" readonly  type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for=""> Youtube Link </label>
                        <input class="form-control form-control-sm" name="youtube" readonly  type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for=""> Linkedin Link </label>
                        <input class="form-control form-control-sm" name="linkedin" readonly  type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                 
                  </div>


              
                  <button type="submit" class="btn btn-primary " disabled  id="btn_teacher">Publish</button>


                  
              </fieldset>
                     
                 </form>
                 
             </div>
        
    
     

 </a>

             
 
   
     
 
 @else
              @if($plan->package === "Premium" || $plan->package === "Start-Up Plan" || $plan->package === "Sell_Course_Startup" || $plan->package === "Free Trial" )
 
   <div class="card"  style="    width: -webkit-fill-available;
             padding: 15px;">
                  <h3 class="mt-2" ><b style="font-size:18px;">Add Educators</b></h3>
                 
                 <form  method="post" id="teacher_form" enctype="multipart/form-data" style="    padding: 10px;margin-top:10px;">
                     @csrf
              <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
              <fieldset>
                                <div class="row">
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Educator Name</label>
                        <input class="form-control form-control-sm" name="name" type="text" placeholder="text ..." required style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Subject</label>
                        <input class="form-control form-control-sm" name="subject"  type="text" placeholder="text..." required style="height:45px;line-height:35px;">
                      </div>
                    </div>
                   
                  </div>

                       
                <div class="row">
                  <div class="col-sm-12">
                  <div class="mb-3">
                      <label class="form-label" for="">Picture</label>
                      <input class="form-control form-control-sm"  name="picture"  type="file" accept="image/*" placeholder="text . . ."  style="height:45px;line-height:35px;">
                    </div>
                  </div>
                
                </div>
               
                  <div class="row">
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Designation </label>
                        <input class="form-control form-control-sm" name="designation"  type="text" placeholder="text . . ."  style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for=""> Overview</label>
                        <input class="form-control form-control-sm" name="overview"   type="text" placeholder="text . . ."  style="height:45px;line-height:35px;">
                      </div>
                    </div>
                 
                  </div>

                  <div class="row">
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for="">Twitter Link </label>
                        <input class="form-control form-control-sm" name="twitter" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for=""> Facebook Link </label>
                        <input class="form-control form-control-sm" name="facebook" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for=""> Youtube Link </label>
                        <input class="form-control form-control-sm" name="youtube" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for=""> Linkedin Link </label>
                        <input class="form-control form-control-sm" name="linkedin" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                 
                  </div>


              
                  <button type="submit" class="btn btn-primary" id="btn_teacher">Publish</button>


                  
              </fieldset>
                     
                 </form>
                 
             </div>
    
@else


     <a href="javascript:void(0);" class="btn_lock main">
     
 
             
             <div class="card"  style="padding:20px;">
                   <span class="d-flex" style="gap:10px;"><h3 class="mt-2" ><b style="">Add Educators</b></h3>
                            <img src="https://img.icons8.com/color/50/000000/lock--v1.png"/ style=" height:30px;width:30px;margin-top: 3px;    ">
                               </span>
                 <form  method="post" id="teacher_form" enctype="multipart/form-data">
                     @csrf
              <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
              <fieldset>
                                <div class="row">
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Educator Name</label>
                        <input class="form-control form-control-sm" name="name" readonly type="text" placeholder="text ..." required style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Subject</label>
                        <input class="form-control form-control-sm" name="subject"  readonly  type="text" placeholder="text..." required style="height:45px;line-height:35px;">
                      </div>
                    </div>
                   
                  </div>

                       
                <div class="row">
                  <div class="col-sm-12">
                  <div class="mb-3">
                      <label class="form-label" for="">Picture</label>
                      <input class="form-control form-control-sm"  name="picture" readonly  type="test" accept="image/*" placeholder="Choose File" required style="height:45px;line-height:35px;">
                    </div>
                  </div>
                
                </div>
               
                  <div class="row">
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Designation </label>
                        <input class="form-control form-control-sm" name="designation" readonly  type="text" placeholder="text . . ." required style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for=""> Overview</label>
                        <input class="form-control form-control-sm" name="overview"  readonly  type="text" placeholder="text . . ." required style="height:45px;line-height:35px;">
                      </div>
                    </div>
                 
                  </div>

                  <div class="row">
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for="">Twitter Link </label>
                        <input class="form-control form-control-sm" name="twitter" readonly type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for=""> Facebook Link </label>
                        <input class="form-control form-control-sm" name="facebook" readonly  type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for=""> Youtube Link </label>
                        <input class="form-control form-control-sm" name="youtube" readonly  type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for=""> Linkedin Link </label>
                        <input class="form-control form-control-sm" name="linkedin" readonly  type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                 
                  </div>


              
                  <button type="submit" class="btn btn-primary " disabled  id="btn_teacher">Publish</button>


                  
              </fieldset>
                     
                 </form>
                 
             </div>
        
    
     

 </a>
 @endif
 @endif
 

        
     <div class="card shadow mt-3 mb-4">
                        <div class="card-body">
                            <div class="table-responsive">
              <h3 class="mt-2" ><b style="font-size:18px;">Added Educators</b></h3>

 <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
        <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'teacher_list']) }}">
    <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1"/></a>
            <thead>
                
              <tr>
                <th style=" text-align: center;">#</th>

              <th style="text-align: center;">Teacher Name</th>
              <th style="text-align: center;">Subject</th>
              <th style="text-align: center;">Designation</th>
              <th style="text-align: center;">Action</th>
              </tr>
            </thead>
          <tbody> 
            @foreach($teacher as $key=>$data)
            <tr>
              <td>{{$key+1}}</td>
              <td style=" text-align: center;"> {{$data->name}}</td>
              
              <td style=" text-align: center;">{{$data->subject }}</td>
              <td style=" text-align: center;">{{$data->designation}}</td>
              <td style=" text-align: center;">
                <!--<form method="post" id="delete_teacher"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">-->
                <!--  <input type="hidden" name="id" value="{{$data->id}}">-->
                <!--  <a href="javascript:void(0)l" type="submit" class=""><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>-->
                <!--</form>-->
         <a href="javascript:void(0);" disabled data-id="{{$data->id}}" data-linkedin="{{$data->linkedin}}" data-youtube="{{$data->youtube}}" data-facebook="{{$data->facebook}}" data-twitter="{{$data->twitter}}" data-overview="{{$data->overview}}" data-picture="{{$data->picture}}" data-designation="{{$data->designation}}" data-subject="{{$data->subject}}" data-name="{{$data->name}}"  class="edit"><img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/></a>

        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" class="delete"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>

              </td>
            </tr> 
            @endforeach
            </tbody>
            
          </table>
          <br>
        </div>
        </div>
        </div>
      <!--Delete Modal-->
 <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
       <form method="POST" id="delete_yes">
      <div class="modal-body">
         
              @csrf
              
                   <input type="hidden" name="deleted_id" id="deleted_id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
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
 
 <!--Edit Modal-->
<div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Details  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
 <form  method="post" id="edit_form" action="javascript:void(0);" enctype="multipart/form-data">
                     @csrf
              <input type="hidden" name="id"  id="edit_id" value="">
              <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
              <fieldset>
                                <div class="row">
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Educator Name</label>
                        <input class="form-control form-control-sm" name="name" id="name" type="text" placeholder="text ..." required style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Subject</label>
                        <input class="form-control form-control-sm" name="subject" id="subject" type="text" placeholder="text..." required style="height:45px;line-height:35px;">
                      </div>
                    </div>
                   
                  </div>

                       
                <div class="row">
                  <div class="col-sm-12">
                  <div class="mb-3">
                      <label class="form-label" class="mb-1" for="">Picture</label>
                      <img src="" id="picture" width="85"  />
                      <input class="form-control form-control-sm"  name="picture"  type="file" accept="image/*" placeholder="text . . ."  style="height:45px;line-height:35px;">
                    </div>
                  </div>
                
                </div>
               
                  <div class="row">
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Designation </label>
                        <input class="form-control form-control-sm" name="designation" id="designation" type="text" placeholder="text . . ." required style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for=""> Overview</label>
                        <input class="form-control form-control-sm" name="overview" id="overview"  type="text" placeholder="text . . ." required style="height:45px;line-height:35px;">
                      </div>
                    </div>
                 
                  </div>

                  <div class="row">
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for="">Twitter Link </label>
                        <input class="form-control form-control-sm" name="twitter" id="twitter" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for=""> Facebook Link </label>
                        <input class="form-control form-control-sm" name="facebook" id="facebook" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for=""> Youtube Link </label>
                        <input class="form-control form-control-sm" name="youtube" id="youtube" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for=""> Linkedin Link </label>
                        <input class="form-control form-control-sm" name="linkedin" id="linkedin" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                 
                  </div>


              
                  <button type="submit" class="btn btn-primary" id="btn_teacher">Publish</button>


                  
              </fieldset>
                     
                 </form>
</div>
</div>
</div>

</div>
</div>
</div>
<!--Edit Modal-->
    </section>  
    
  
   
   <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.2.0.min.js"></script>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
  // Manage Blog



$('#teacher_form').submit(function(e){

$("#btn_teacher").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/manage/addteacher')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{

    swal("Good job!", "Teacher Added Successfully", "success", {
            button: "OK",
            }).then((value) => {
            location.reload();
            });

$("#btn_teacher").prop('disabled', false);

},
error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_teacher").prop('disabled', false);


}
});

});

    $(".btn_lock").click(function() {

         $("#getstartupmodal").modal('show');
  });
  
  $(".delete").click(function() {
         
var id = $(this).attr("data-id");
$('#deleted_id').val(id);
$('#deleteModal').modal('show');

 

});
  
     // Delete Teacher 
      $('#delete_yes').submit(function(e) {
        $("#course_btn").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('digitalclass/deleteteacher')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
              $('#deleteModal').modal('hide');

            swal("Teacher Removed Successfully", "", "success", {
            button: "OK",
            }).then((value) => {
            location.reload();
            });
     
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "Something went Wrong ! ", "error");
            $("#course_btn").prop('disabled', false);
            $(".spinner-border-sm").css("display", "none");
          }
        });
      });
      
      // Edit 
      
                $(".edit").click(function(e) {
        
           var id = $(this).attr("data-id");
           var name = $(this).attr("data-name");
           var subject = $(this).attr("data-subject");
           var picture = $(this).attr("data-picture");
           var designation = $(this).attr("data-designation");
           var overview = $(this).attr("data-overview");
           var twitter = $(this).attr("data-twitter");
           var facebook = $(this).attr("data-facebook");
           var youtube = $(this).attr("data-youtube");
           var linkedin = $(this).attr("data-linkedin");
         


            $('#edit_id').val(id);
            $('#name').val(name);
            $('#subject').val(subject);
            $('#designation').val(designation);
            $('#overview').val(overview);
            $('#twitter').val(twitter);
            $('#facebook').val(facebook);
            $('#youtube').val(youtube);
            $('#linkedin').val(linkedin);
            $('#picture').attr('src',picture);
         

         
            
            $('#edit_modal').modal('show');

});



$('#edit_form').submit(function(e){

$("#btn_teacher").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/manage/editteacher')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
 $('#edit_modal').modal('hide');
  swal("Details Updated Successfully", "", "success", {
            button: "OK",
            }).then((value) => {
            location.reload();
            });

$("#btn_teacher").prop('disabled', false);

},
error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_teacher").prop('disabled', false);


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