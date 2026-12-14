@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php 
$adminlogin = DB::table('app_program_affiliate_account')->where('id',$teacherlogin->affiliate_id)->first();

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
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
<body>
   



  
    
          <div class="card" style="padding:10px;">
              
          <form method="post" id="faq_form" enctype="multipart/form-data">
           @csrf
               <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
           <input type="hidden" name="id" value="{{$editfaq->id}}">
              <fieldset>
              <h3 class="counter" disabled>Update FAQ's</h3>
           
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="mb-3">
                        <label for="">Question</label>
                        <input class="form-control form-control-sm" name="question" type="text" value="{{$editfaq->question}}"  style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-12">
                      <div class="mb-3">
                        <label for="">Answer</label>
                        <input class="form-control form-control-sm"  name="answer" type="text" value="{{$editfaq->answer}}"  style="height:45px;line-height:35px;">
                      </div>
                    </div>
                   
                  </div>

             
               
                  

              
                  <button type="submit" class="btn btn-primary" id="btn_faq">Update</button>
                   </fieldset>
            </form>
                </div>
           
 

   
   
  
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.2.0.min.js"></script>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
  // Update FAQ Question Answer




$('#faq_form').submit(function(e){

$("#btn_faq").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('update/addfaqpoints')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{


swal("FAQ Updated Successfully", "", "success", {
button: "OK",
}).then((value) => {
window.location = "/staff/addfaq";
});
 

},
error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_faq").prop('disabled', false);


}
});

});


 // ADD FAQ Page Settings
  



 $('#faq_page').submit(function(e){

$("#btn_faq").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/manage/faqpage')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{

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



 $('#delete_faq').submit(function(e){

$("#course_btn").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/deletefaq')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{

  swal("Good job!", "FAQ Deleted Successfully", "success");

$("#course_btn").prop('disabled', false);
$(".spinner-border-sm").css("display","none");



},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Something went Wrong ! ", "error");
$("#course_btn").prop('disabled', false);
$(".spinner-border-sm").css("display","none");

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