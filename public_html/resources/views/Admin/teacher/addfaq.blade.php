@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php 
$adminlogin = DB::table('app_program_affiliate_account')->where('id',$teacherlogin->affiliate_id)->first();

$premuim = DB::table('app_program_affiliate_account')->where('url_slug',$adminlogin->url_slug)->first();
$FAQ=DB::table('app_program_affiliate_faq')->where('affiliate_id',$teacherlogin->affiliate_id)->orderBy('id', 'desc')->get();
$plan = DB::table('app_program_premuim')->where('affiliate_id',$teacherlogin->affiliate_id)->first();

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
       <div class="card" style="    padding: 10px;">
         <form method="post" id="faq_form" enctype="multipart/form-data"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
           <fieldset>
             <span class="d-flex" style="gap:10px;">
               <h3 class="mt-2">
                 <b style=" font-size:18px;">Add FAQ's</b>
               </h3>
               <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;    ">
             </span>
             <div class="row">
               <div class="col-sm-6">
                 <div class="mb-3">
                   <label class="form-label" for="">Question</label>
                   <input class="form-control form-control-sm" name="question" disabled type="text" placeholder="text ..." style="height:45px;line-height:35px;">
                 </div>
               </div>
               <div class="col-sm-6">
                 <div class="mb-3">
                   <label class="form-label" for="">Answer</label>
                   <input class="form-control form-control-sm" name="answer" disabled type="text" placeholder="text..." style="height:45px;line-height:35px;">
                 </div>
               </div>
             </div>
             <button type="submit" class="btn btn-primary" disabled id="btn_faq">Publish</button>
             </fieldset>
   </form>
       </div>
  
 </a>
            
           
           
         
     @else
                  @if($plan->package === "Premium" || $plan->package === "Start-Up Plan" || $plan->package === "Sell_Course_Startup" || $plan->package === "Free Trial" )
   
   <div class="card" style="    padding: 10px;
                  width: -webkit-fill-available;">
             <form method="post" id="faq_form" enctype="multipart/form-data"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
               <fieldset>
                 <h3 class="counter" style="font-size:18px;">Add FAQ's</h3>
                 <div class="row">
                   <div class="col-sm-6">
                     <div class="mb-3">
                       <label class="form-label" for="">Question</label>
                       <input class="form-control form-control-sm" name="question" type="text" placeholder="text ..." style="height:45px;line-height:35px;">
                     </div>
                   </div>
                   <div class="col-sm-6">
                     <div class="mb-3">
                       <label class="form-label" for="">Answer</label>
                       <input class="form-control form-control-sm" name="answer" type="text" placeholder="text..." style="height:45px;line-height:35px;">
                     </div>
                   </div>
                 </div>
                 <button type="submit" class="btn btn-primary" id="btn_faq">Publish</button>
                 </fieldset>
         </form>
           </div>
           
           @else
           
           @endif
 @endif
 <br>

  <div class="card" style="    padding: 10px;">
   <div class="table-responsive">
     <h3 class="mt-2">
       <b style="font-size:18px;">Listed FAQ's</b>
     </h3>
     <table class="table table-bordered" id="myTable3">
       <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'faq_list']) }}">
         <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1" />
       </a>
       <thead>
         <tr>
           <th>#</th>
           <th>Question</th>
           <th>Answer</th>
           <th>Action</th>
         </tr>
       </thead>
       <tbody> @foreach($FAQ as $key=>$data) <tr>
           <td>{{$key+1}}</td>
           <td>{{$data->question}}</td>
           <td>{{$data->answer }}</td>
           <td class="d-flex" style="gap:10px;">
             <form method="post" action="{{url('staff/editfaq')}}"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
               <input type="hidden" name="id" value="{{$data->id}}">
               <button type="submit" style="border: unset;background:unset;">
                 <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
               </button>
             </form>
             <form method="post" id="delete_faq"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
               <input type="hidden" name="id" value="{{$data->id}}">
               <button type="submit" style="border: unset;background:unset;">
                 <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
               </button>
             </form>
           </td>
         </tr> @endforeach </tbody>
     </table>
   </div>
 </div>
 
 </div>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.2.0.min.js"></script>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
 <script>
   // ADD FAQ Question Answer
   $('#faq_form').submit(function(e) {
     $("#btn_faq").prop('disabled', true);
     $(".spinner-border-sm").css("display", "inline-block");
     e.preventDefault();
     var formData = new FormData(this);
     $.ajax({
       type: "POST",
       url: "{{url('digitalclass/manage/addfaqpoints')}}",
       data: formData,
       processData: false,
       contentType: false,
       dataType: 'json',
       encode: true,
       success: function(data) {
         swal("Good job!", "FAQ Added Successfully", "success", {
           button: "OK",
         }).then((value) => {
           location.reload();
         });
         $("#btn_faq").prop('disabled', false);
       },
       error: function(errResponse) {
         swal("Somthing Went Wrong!", "Data not Updated ", "error");
         $("#btn_faq").prop('disabled', false);
       }
     });
   });
   // ADD FAQ Page Settings
   $('#faq_page').submit(function(e) {
     $("#btn_faq").prop('disabled', true);
     $(".spinner-border-sm").css("display", "inline-block");
     e.preventDefault();
     var formData = new FormData(this);
     $.ajax({
       type: "POST",
       url: "{{url('digitalclass/manage/faqpage')}}",
       data: formData,
       processData: false,
       contentType: false,
       dataType: 'json',
       encode: true,
       success: function(data) {
         swal("Good job!", "Data Updated Successfully", "success");
         $("#btn_faq").prop('disabled', false);
       },
       error: function(errResponse) {
         swal("Somthing Went Wrong!", "Data not Updated ", "error");
         $("#btn_faq").prop('disabled', false);
       }
     });
   });
   // Delete FAQ 
   $('#delete_faq').submit(function(e) {
     $("#course_btn").prop('disabled', true);
     $(".spinner-border-sm").css("display", "inline-block");
     e.preventDefault();
     var formData = new FormData(this);
     $.ajax({
       type: "POST",
       url: "{{url('digitalclass/deletefaq')}}",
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