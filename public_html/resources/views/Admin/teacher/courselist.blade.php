@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php 

$courses=DB::table('app_program_affliliate_course_listing')->where('affiliate_id',$teacherlogin->affiliate_id)->orderBy('id', 'desc')->get();
$plan = DB::table('app_program_premuim')->where('affiliate_id',$teacherlogin->affiliate_id)->first();


 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));
  
@endphp

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
   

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
<section id="main" style="">
    <div class="container">
        <div class="card p-4" style=" 
           ">
            <h3 class="mt-2"><b style="font-size:18px;">Add New Course</b></h3>
            <br>
            
            <form method="POST" enctype="multipart/form-data" id="upload_course" action="javascript:void(0);" >
            @csrf
            <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
              
                
                
                <div class="row">
                    
                    
                    <div class="col-lg-4">
                    <div class="mb-3">
                    <label class="form-label" class="control-label mb-10">Course Image <b style="color: #ff6620;
                    font-weight: bold;
                    font-size: 17px;
                ">*</b></label>
                      
                        <input type="file"  name="thumbnail" accept="image/*" class="form-control" required  style="height:45px;line-height:35px;">
                        
                        &emsp;<span style="    margin-left: -12px;
                      ">Perfect size:400x600(Px)</span>

                    </div>
                    </div>
                </div>
<div class="row">
                 <div class="col-lg-6">
                <div class="mb-3">
                    
                    <label class="form-label" class="control-label mb-10">Course or Subject Name <b style="    color: #ff6620;
                    font-weight: bold;
                    font-size: 17px;
                }">*</b></label>
                <input type="text" placeholder=""  class="form-control" name="course_name" minlength="10"required onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)" style="height:45px;line-height:35px;">
            </div>
            </div>
            <div class="col-lg-6">
    
    <div class="mb-3">
     <label class="form-label" class="control-label mb-10">Course Type<b style="color: #ff6620;
     font-weight: bold;
     font-size: 17px;
  ">*</b></label>
  <select class="form-control"  name="course_type" required  style="height:45px;line-height:35px;">
  
  
  <option value="online" selected>Online</option>
    <option value="offline">Offline</option>
    <option value="both">Both</option>
  
  </select>
  </div>
 
  </div>
  </div>
            <div class="mb-3">
                <label class="form-label" class="control-label mb-10">Full Overview or Description <b style="    color: #ff6620;
                font-weight: bold;
                font-size: 17px;
            ">*</b></label>
            <textarea name="description"  rows="4" cols="50" class="form-control" minlength="100" style="height:45px;line-height:35px;"></textarea>
            
        </div>
 <!--       <div class="row">-->
            
 <!--        <div class="col-lg-6">-->
                
 <!--              <div class="mb-3">-->
 <!--               <label class="form-label" class="control-label mb-10">Select Category <b style="    color: #ff6620;-->
 <!--               font-weight: bold;-->
                
 <!--               font-size: 17px;-->
 <!--           }">*</b></label>-->
 <!--           <select class="form-control"  name="category" required   style="height:45px;line-height:35px;">-->
             
 <!--            <option selected disbled>Select</option>-->
                          
 <!--            <option value="Accounts &amp; Finance">Accounts &amp; Finance</option>-->
             
                          
 <!--            <option value="Body Health &amp; Fitness">Body Health &amp; Fitness</option>-->
             
                          
 <!--            <option value="Business Administrations">Business Administrations</option>-->
             
                          
 <!--            <option value="Business Management">Business Management</option>-->
             
                          
 <!--            <option value="Business Marketing">Business Marketing</option>-->
             
                          
 <!--            <option value="CBSE">CBSE</option>-->
             
                          
 <!--            <option value="Coding for Kids">Coding for Kids</option>-->
             
                          
 <!--            <option value="Competitive  Exams">Competitive  Exams</option>-->
             
                          
 <!--            <option value="Computer Masters">Computer Masters</option>-->
             
                          
 <!--            <option value="Corporate Training">Corporate Training</option>-->
             
                          
 <!--            <option value="Dance &amp; Music">Dance &amp; Music</option>-->
             
                          
 <!--            <option value="Designing">Designing</option>-->
             
                          
 <!--            <option value="Entrance Exam">Entrance Exam</option>-->
             
                          
 <!--            <option value="Foreign Languages">Foreign Languages</option>-->
             
                          
 <!--            <option value="Grade K to 12 Academic">Grade K to 12 Academic</option>-->
             
                          
 <!--            <option value="Higher Academics">Higher Academics</option>-->
             
                          
 <!--            <option value="ICSE">ICSE</option>-->
             
                          
 <!--            <option value="Image Consult | Soft Skills ">Image Consult | Soft Skills </option>-->
             
                          
 <!--            <option value="IT &amp; Software Development">IT &amp; Software Development</option>-->
             
                          
 <!--            <option value="Kids">Kids</option>-->
             
                          
 <!--            <option value="Marketing">Marketing</option>-->
             
                          
 <!--            <option value="Math for Kids">Math for Kids</option>-->
             
                          
 <!--            <option value="Medical">Medical</option>-->
             
                          
 <!--            <option value="Office Tools">Office Tools</option>-->
             
                          
 <!--            <option value="Personal Lifestyle">Personal Lifestyle</option>-->
             
                          
 <!--            <option value="Personality Development">Personality Development</option>-->
             
                          
 <!--            <option value="Reading &amp; Speaking">Reading &amp; Speaking</option>-->
             
                          
 <!--            <option value="Spoken English">Spoken English</option>-->
             
                          
 <!--            <option value="State Board">State Board</option>-->
             
                          
 <!--            <option value="Teachers Training">Teachers Training</option>-->
             
                          
 <!--            <option value="Technical Education">Technical Education</option>-->
             
                          
 <!--            <option value="Test Preparation">Test Preparation</option>-->
             
                          
 <!--            <option value="Training Program">Training Program</option>-->
             
                          
 <!--        </select>-->
 <!--    </div>-->
     
 <!--</div>-->
 
 
 <!--<div class="col-lg-6">-->
    
 <!--  <div class="mb-3">-->
 <!--   <label class="form-label" class="control-label mb-10">Select Sub Category<small style="color:green;">(Optional)</small> </label>-->
 <!--<select class="form-control"  name="subcategory"  required  style="height:45px;line-height:35px;">-->
 
 <!--<option disbled>Select</option>-->
 
 <!--</select>-->
 <!--</div>-->

 <!--</div>-->

 <!--</div>-->


  <div class="row">
    
    <div class="col-lg-6">
        
       <div class="mb-3" style="
    width: -webkit-fill-available !important;">
        <label class="form-label" class="control-label mb-10" >Language <b style="    color: #ff6620;
        font-weight: bold;
        font-size: 17px;
    ">*</b></label><br>
    
    <select  class="form-control multi_lang_select" name="language[]"  multiple="multiple"  required >
        
        <option value="Arabic">Arabic</option>
        <option value="Assamese">Assamese</option>
        
        <option value="Bengali">Bengali</option>
        <option value="Bodo">Bodo</option>
        
        
        <option value="Chinese">Chinese</option>
        <option value="Dutch">Dutch</option>
        <option value="English">English</option>
        <option value="French">French</option>
        <option value="German">German</option>
        <option value="Gujarati">Gujarati</option>
        <option value="Hindi">Hindi</option>
        <option value="Italian">Italian</option>
        <option value="Japanese">Japanese</option>
        <option value="Kannada">Kannada</option>
        <option value="Korean">Korean</option>
        <option value="Marathi">Marathi</option>
        <option value="Malyalam">Malyalam</option>
        <option value="Nepali">Nepali</option>
        <option value="Odia">Odia</option>
        <option value="Portuguese">Portuguese</option>
        <option value="Punjabi">Punjabi</option>
        <option value="Romanian">Romanian</option>
        <option value="Russian">Russian</option>
        <option value="Sindhi">Sindhi</option>
        <option value="Spanish">Spanish</option>
        <option value="Tamil">Tamil</option>
        <option value="Telugu">Telugu</option>
        <option value="Thai">Thai</option>
        <option value="Turkish">Turkish</option>
        <option value="Urdu">Urdu</option>
        <option value="Vietnamese">Vietnamese</option>
    </select>   
    
</div>

</div>


<div class="col-lg-6">
    
   <div class="mb-3">
    <label class="form-label" class="control-label mb-10" >Want to provide Certificate of Completion ? <b style="    color: #ff6620;
    font-weight: bold;
    font-size: 17px;
}">*</b></label>
<select class="form-control" class="form-control"  name="certificate" required style="height:45px;line-height:35px;" >
    
    <option selected disbled>Select</option>
    <option value="Yes">Yes</option>
    <option value="No">No</option>
</select>    

</div>

</div>

</div>


<div class="row">
    
    <div class="col-lg-6">
        
       <div class="mb-3">
        <label class="form-label" class="control-label mb-10" > Selling Price <b style="    color: #ff6620;
        font-weight: bold;
        font-size: 17px;">*</b></label>
    <input  placeholder=""  class="form-control"  name="price"   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
    type = "text"style="height:45px;line-height:35px;"
    >
</div>

</div>


<div class="col-lg-6">
    
   <div class="mb-3">
    <label class="form-label" class="control-label mb-10">Discount (%) <small style="color:green;">(Optional)</small></label>
<input type="text" placeholder=""  class="form-control"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required name="discount"   min="0" max="100" maxlength="5" style="height:45px;line-height:35px;">

<input type="hidden" name="course_final_amount" id="course_final_amount">
</div>

</div>

</div>


<div class="row">
    
    
  
  <div class="col-lg-6">
    
   <div class="form-group">
    <label class="form-label" class="control-label mb-10">Duration (In Month) <b style="    color: #ff6620;
    font-weight: bold;
    font-size: 17px;
}">*</b></label>
<input type="text" placeholder=""  class="form-control"  name="duration"  required  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
type = "text"
maxlength = "2" style="height:45px;line-height:35px;">
</div>

</div>



<div class="col-lg-6">
    
   <div class="form-group">
    <label class="form-label" class="control-label mb-10">Hours <small style="color:green;">(Optional)</small></label>
    <input type="text" placeholder=""  class="form-control"  name="hour"   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
    type = "text"
    maxlength = "3" style="height:45px;line-height:35px;">
</div>

</div>



</div>


<div class="row">
    
    <div class="col-lg-6">
        
       <div class="form-group">
        <label class="form-label" class="control-label mb-10">Total Chapters or Sessions <b style="    color: #ff6620;
        font-weight: bold;
        font-size: 17px;
    }">*</b></label>
    <input type="text" placeholder=""  class="form-control"  name="chapters" required  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
    type = "text"
    maxlength = "3" style="height:45px;line-height:35px;">
</div>

</div>


<div class="col-lg-6">
    
   <div class="form-group">
    <label class="form-label" class="control-label mb-10">Total Video Lectures <small style="    color: green;
  
">(optional)</small></label>
<input type="text" placeholder=""  class="form-control"  name="lectures"   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
type = "text"
maxlength = "3" style="height:45px;line-height:35px;">
</div>

</div>

</div><br>
<div class="row">

  <div class="col-lg-6">     <label class="form-label" class="control-label mb-10"> Online Price <small style="color:green;">(Optional)</small> </label>
    <input  placeholder=""  class="form-control"  name="online_price"   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
    type = "text" style="height:45px;line-height:35px;"
    ></div>
  <div class="col-lg-6">     <label class="form-label" class="control-label mb-10"> Offline Price <small style="color:green;">(Optional)</small> </label>
    <input  placeholder=""  class="form-control"  name="offline_price"   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
    type = "text" style="height:45px;line-height:35px;"
    ></div>
</div>
<br>
<div class="row">

  <div class="col-lg-6">     <label class="form-label" class="control-label mb-10"> Course Mode <small style="color:green;">(Optional)</small> </label>
       <select  class="form-control" name="course_learning_type"      style="height:45px;line-height:45px;">
           <option value="Online Classes">Online Classes</option>
           <option value="Recorded Classes">Recorded Classes</option>
           <option value="Recorded Classes">Offline Classes</option>
           <option value="Recorded Classes">PDF Course</option>
</select>
    </div>
  <div class="col-lg-6">     <label class="form-label" class="control-label mb-10"> Payment Mode <small style="color:green;">(Optional)</small> </label>
      <select  class="form-control" name="payment_mode" id="payment_mode"     style="height:45px;line-height:45px;">
           <option value="Select">Select</option>
           <option value="QR">Payment QR</option>
           <option value="UPI">UPI Id</option>
           </select>
    </div>
</div><br>
<div class="row" id="payment_option">
    
</div>
<div class="mb-3 mt-2">
                    
                    <label class="form-label" class="control-label mb-10">Show On Homepage</label>
               <input type="checkbox"  name="onhomepage" value="yes">         
               </div>

<button type="submit" class="btn btn-primary mt-2" id="course_btn">Publish</button>


</form>
</div>
</div>
</section>



</div>

 <div class="card shadow mb-4">
                        <div class="card-body">
                            <div class="table-responsive">
 <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Courses List</b> </h3>  
   <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
       <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'courses_list']) }}">
    <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1"/></a>
       <thead>
    <tr>

    <th>#</th>
    <th >Course Name</th>
    <th >Course Price</th>
    <th>Show/Hide</th>
    <th>Course Type</th>
    
    <th style="">Action</th>
  </tr>
  </thead>
   <tbody>
  @foreach($courses as $key=> $data)
  <tr>
   
    <td>{{$key+1}}</td>
    <td>{{$data->course_name}}</td>
    <td>₹ {{$data->price}}</td>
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
               <td>{{$data->course_type}}</td>
    <td style=" justify-content: center; padding-top:10px;  display: flex;
    gap: 10px">
        <a href="editcourse/{{$data->id}}"  class="btn btn-primary" style="height: 40px;" >Edit</a>
  
        <form method="post" id="delete_course" >
            @csrf
        <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
       <input type="hidden" name="id" value="{{$data->id}}">
        <button type="submit" class="btn btn-danger">Delete</button>
        </form>
      
    </td>
    
  </tr>

  @endforeach
   </tbody>
  
</table>

</div>
</div>
</div>



<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.2.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.8/js/select2.min.js" defer></script>

<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>

$(document).ready(function() {
    $('.multi_lang_select').select2();
});



    // Course Listing

$('#upload_course').submit(function(e){
$("#course_btn").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/listcourses')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{

  swal("Course Listed Successfully!", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

$("#course_btn").prop('disabled', false);
$(".spinner-border-sm").css("display","none");


$('#mySuccess').modal('show');
$("#a_proceed_next").attr("href", "https://evaluation.carsonclick.com/evaluation-rating/"+data);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#course_btn").prop('disabled', false);
$(".spinner-border-sm").css("display","none");

}
});

});

 // Delete Course 



 $('#delete_course').submit(function(e){

$("#course_btn").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/deletecourse')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
    
     swal("Good job!", "Course Deleted Successfully", "success", {
button: "OK",
}).then((value) => {
location.reload();
});



$("#course_btn").prop('disabled', false);
$(".spinner-border-sm").css("display","none");


$('#mySuccess').modal('show');
$("#a_proceed_next").attr("href", "https://evaluation.carsonclick.com/evaluation-rating/"+data);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Something went Wrong ! ", "error");
$("#course_btn").prop('disabled', false);
$(".spinner-border-sm").css("display","none");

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
          url:"{{url('course/status')}}",
          data:{checkedVal:checkedVal, toggleVal:switchLabel},
          success:function(data){
           //   alert(data.success);
          }
       });
   });
   
   // In your Javascript (external .js resource or <script> tag)
   // Get the select element by its id
        var selectElement = document.getElementById('payment_mode');

        // Add a change event listener to the select element
        selectElement.addEventListener('change', function () {
            // Get the selected option value
            var selectedOption = selectElement.value;
            if(selectedOption == "QR"){
                 $('#payment_option').html('<div class="col-lg-12"><label class="form-label" class="control-label mb-10"> Upload QR <small style="color:green;"></label><input  placeholder=""  class="form-control"  name="payment_qr" type = "file" style="height:45px;line-height:35px;"></div>');
            }else if(selectedOption == "UPI"){
                $('#payment_option').html('<div class="col-lg-12"><label class="form-label" class="control-label mb-10"> UPI Id <small style="color:green;"></label><input  placeholder=""  class="form-control"  name="upi_id" type = "text" style="height:45px;line-height:35px;"></div>');

            }else{
               $('#payment_option').html(''); 
            }
            
          

            // Perform any action you want based on the selected option
            console.log('Selected option:', selectedOption);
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