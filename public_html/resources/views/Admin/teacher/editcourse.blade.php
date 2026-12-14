@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php
 $currentDateTime = \Carbon\Carbon::now();

    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));

@endphp

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
    
     @media only screen and (max-width: 600px) {
  .main_heading{
        display:none;
    }
}
    
      table {
        font-family: arial, sans-serif;
        border-collapse: collapse;
        /* width: 100%; */
      }

      td,
      th {
        border: 1px solid #dddddd;
        text-align: left;
        /* padding: 8px; */
      }

      tr:nth-child(even) {
        background-color: #dddddd;
      }
         @media only screen and (max-width: 600px) {
        
     #main{
         margin-top:6rem;
     }   
    }
        .select2-container--default .select2-selection--multiple{
    height: 45px !important;
    background-color: white !important;
    border: 1px solid #dee2e6 !important;
    border-radius: 10px !important;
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
     input{
    height: unset !important;
    line-height: unset !important;
}
select{
    height: unset !important;
    line-height: unset !important;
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
        <div class="card" style="padding:20px;
            ">
          <h5 class="mt-2">
            <b style="font-weight: bold;">Update Your Course</b>
          </h5>
          <br>
          <input type="hidden"  name="selected_payment_mode" id="selected_payment_qr" value="{{$editcourse->payment_qr ?? ''}}"/>
          <input type="hidden"  name="selected_payment_mode" id="selected_payment_upiid" value="{{$editcourse->upi_id ?? ''}}"/>
          <form method="POST" enctype="multipart/form-data" id="update_course" action="javascript:void(0);">
             @csrf
              <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
              <input type="hidden" name="id" value="{{$editcourse->id}}">
            <div class="row">
              <div class="col-lg-4">
                <div class="mb-3">
                  <label class="form-label mb-10">Course Thumbnail <b style="color: #ff6620;
                    font-weight: bold;
                    font-size: 17px;">*</b>
                  </label>
                  <input type="file" name="thumbnail" value="{{$editcourse->thumbnail}}"  accept="image/*" class="form-control" onchange="loadFile(event)" style="height:45px;line-height:35px;" />
                  <br>
                  <img src="{{$editcourse->thumbnail}}" height="100px" width="100px" alt="">
                </div>
              </div>
            </div>
            <br>
            <div class="row">
                <div class="col-lg-6">
            <div class="mb-3">
              <label class="form-label mb-10">Course or Subject Name <b style="    color: #ff6620;
                    font-weight: bold;
                    font-size: 17px;
                }">*</b>
              </label>
              <input type="text" placeholder="" value="{{$editcourse->course_name}}" class="form-control" name="course_name" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)"  style="height:45px;line-height:35px;">
            </div>
            </div>
            <div class="col-lg-6">
    
    <div class="mb-3">
     <label class="form-label mb-10">Course Type<b style="    color: #ff6620;
     font-weight: bold;
     font-size: 17px;
  ">*</b></label>
  <select class="form-control"  name="course_type"  style="height:45px;line-height:35px;">
  
  
  <option value="online" selected>{{$editcourse->course_type}}</option>
  <option value="online">Online</option>
    <option value="offline">Offline</option>
    <option value="both">Both</option>
  
  </select>
  </div>
 
</div>
</div>
            <div class="mb-3">
              <label class="form-label mb-10">Full Overview or Description <b style="    color: #ff6620;
                font-weight: bold;
                font-size: 17px;
            }">*</b>
              </label>
              <textarea name="description"  rows="4" cols="50" class="form-control"  >{{$editcourse->description}}</textarea>
            </div>
<!--            <div class="row">-->
<!--              <div class="col-lg-6">-->
<!--                <div class="mb-3">-->
<!--                  <label class="form-label mb-10">Select Category <b style="    color: #ff6620;-->
<!--                font-weight: bold;-->
<!--                font-size: 17px;-->
<!--            }">*</b>-->
<!--                  </label>-->
<!--                  <select class="form-control" name="category"  style="height:45px;line-height:35px;">-->
<!--                    <option selected value="{{$editcourse->category}}">{{$editcourse->category}}</option>-->
<!--                    <option value="Accounts &amp; Finance">Accounts &amp; Finance</option>-->
<!--                    <option value="50">Body Health &amp; Fitness</option>-->
<!--                    <option value="47">Business Administrations</option>-->
<!--                    <option value="16">Business Management</option>-->
<!--                    <option value="18">Business Marketing</option>-->
<!--                    <option value="27">CBSE</option>-->
<!--                    <option value="41">Coding for Kids</option>-->
<!--                    <option value="44">Competitive Exams</option>-->
<!--                    <option value="51">Computer Masters</option>-->
<!--                    <option value="33">Corporate Training</option>-->
<!--                    <option value="12">Dance &amp; Music</option>-->
<!--                    <option value="Designing">Designing</option>-->
<!--                    <option value="46">Entrance Exam</option>-->
<!--                    <option value="4">Foreign Languages</option>-->
<!--                    <option value="3">Grade K to 12 Academic</option>-->
<!--                    <option value="42">Higher Academics</option>-->
<!--                    <option value="30">ICSE</option>-->
<!--                    <option value="52">Image Consult | Soft Skills </option>-->
<!--                    <option value="2">IT &amp; Software Development</option>-->
<!--                    <option value="10">Kids</option>-->
<!--                    <option value="49">Marketing</option>-->
<!--                    <option value="40">Math for Kids</option>-->
<!--                    <option value="11">Medical</option>-->
<!--                    <option value="39">Office Tools</option>-->
<!--                    <option value="19">Personal Lifestyle</option>-->
<!--                    <option value="17">Personality Development</option>-->
<!--                    <option value="38">Reading &amp; Speaking</option>-->
<!--                    <option value="1">Spoken English</option>-->
<!--                    <option value="43">State Board</option>-->
<!--                    <option value="32">Teachers Training</option>-->
<!--                    <option value="24">Technical Education</option>-->
<!--                    <option value="45">Test Preparation</option>-->
<!--                    <option value="48">Training Program</option>-->
<!--                  </select>-->
<!--                </div>-->
<!--              </div>-->
<!--              <div class="col-lg-6">-->
<!--                <div class="mb-3">-->
<!--                  <label class="form-label mb-10">Select Sub Category <b style="    color: #ff6620;-->
<!--    font-weight: bold;-->
<!--    font-size: 17px;-->
<!--}">*</b>-->
<!--                  </label>-->
<!--                  <select class="form-control" name="subcategory"  style="height:45px;line-height:35px;">-->
<!--                    <option disbled>Select</option>-->
<!--                  </select>-->
<!--                </div>-->
<!--              </div>-->
<!--            </div>-->
            <div class="row">
              <div class="col-lg-6">
                <div class="mb-3">
                  <label class="form-label mb-10">Language <b style="    color: #ff6620;
        font-weight: bold;
        font-size: 17px;
    ">*</b>
                  </label>
    <select  class="form-control multi_lang_select" name="language[]"  multiple="multiple"    style="height:35px;line-height:35px;">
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
                  <label class="form-label mb-10">Want to provide Certificate of Completion ? <b style="    color: #ff6620;
    font-weight: bold;
    font-size: 17px;
}">*</b>
                  </label>
                  <select class="form-control" class="form-control" name="certificate"  style="height:45px;line-height:35px;">
                    <option selected value="{{$editcourse->certificate}}">{{$editcourse->certificate}}</option>
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-6">
                <div class="mb-3">
                  <label class="form-label mb-10">Selling Price <b style="    color: #ff6620;
        font-weight: bold;
        font-size: 17px;
    }">*</b>
                  </label>
                  <input placeholder="" class="form-control" style="height:45px;line-height:35px;" value="{{$editcourse->price}}" name="price" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text">
                </div>
              </div>
              <div class="col-lg-6">
                <div class="mb-3">
                  <label class="form-label mb-10">Discount (%) <small style="color:green;">(Optional)</small>  </label>
                  <input type="text" placeholder="" value="{{$editcourse->discount}}" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" name="discount" min="0" max="100" maxlength="5">
                  <input type="hidden" name="course_final_amount" id="course_final_amount"  style="height:45px;line-height:35px;">
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-6">
                <div class="form-group">
                  <label class="form-label mb-10">Duration (In Month) <b style="    color: #ff6620;
    font-weight: bold;
    font-size: 17px;
">*</b>
                  </label>
                  <input type="text" placeholder="" value="{{$editcourse->duration}}" style="height:45px;line-height:35px;" class="form-control" name="duration" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" maxlength="2">
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <label class="form-label mb-10">Hours<small style="color:green;">(Optional)</small> </label>
                  <input type="text" placeholder="" value="{{$editcourse->hour}}" style="height:45px;line-height:35px;" class="form-control" name="hour" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" maxlength="3">
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-6">
                <div class="form-group">
                  <label class="form-label mb-10">Total Chapters or Sessions <small style="    color: green;
       
    ">(Optional)</small>
                  </label>
                  <input type="text" placeholder="" value="{{$editcourse->chapters}}" style="height:45px;line-height:35px;" class="form-control" name="chapters" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" maxlength="3">
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <label class="form-label mb-10">Total Video Lectures 
                  </label>
                  <input type="text" placeholder="" value="{{$editcourse->lectures}}" style="height:45px;line-height:35px;"  class="form-control" name="lectures" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" maxlength="3">
                </div>
              </div>
            </div>
            <br>
            <div class="row">

 <div class="col-lg-6">     <label class="form-label mb-10"> Online Price <small style="color:green;">(Optional)</small> </label>
    <input  placeholder=""  class="form-control"  name="online_price" value="{{$editcourse->online_price}}"   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
    type = "text" style="height:45px;line-height:35px;"
    ></div>
  <div class="col-lg-6">     <label class="form-label mb-10"> Offline Price<small style="color:green;">(Optional)</small> </label>
    <input  placeholder=""  class="form-control"  name="offline_price" value="{{$editcourse->offline_price}}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
    type = "text" style="height:45px;line-height:35px;"
    ></div>
  </div><br>
  <div class="row">

  <div class="col-lg-6">     <label class="form-label mb-10"> Course Mode <small style="color:green;">(Optional)</small> </label>
       <select  class="form-control" name="course_learning_type"      style="height:45px;line-height:45px;">
           <option value="{{$editcourse->course_learning_type}}">{{$editcourse->course_learning_type}}</option>
           <option value="Online Classes">Online Classes</option>
           <option value="Recorded Classes">Recorded Classes</option>
           <option value="Recorded Classes">Offline Classes</option>
           <option value="Recorded Classes">PDF Course</option>
</select>
    </div>
  <div class="col-lg-6">     <label class="form-label mb-10"> Payment Mode <small style="color:green;">(Optional)</small> </label>
      <select  class="form-control" name="payment_mode" id="payment_mode"     style="height:45px;line-height:45px;">
           <option value="QR">Payment QR</option>
           <option value="UPI">UPI Id</option>
           </select>
    </div>
</div><br>
<div class="row" id="payment_option">
    

    
</div>
 
  <div class="row">
      <div class="col-lg-6">
          <div class="mb-3">
              <label class="form-label mb-10">Show On Homepage</label>
              <input type="checkbox" name="onhomepage" value="yes">
            </div>
      </div>
   
         
    
       
  </div>
        <button type="submit" class="btn btn-primary mt-2" id="course_btn">Update</button>
          </form>     
           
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

      // Update Course 
      $('#update_course').submit(function(e) {
        $("#course_btn").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('digitalclass/updatecourse')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
               swal("Good job!", "Course Updated Successfully", "success", {
button: "OK",
}).then((value) => {
window.location = "/staff/courselist";
});
              
              
      
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "Data not Updated ", "error");
            $("#course_btn").prop('disabled', false);
         
          }
        });
      });
 
 
 
    // Get the select element by its id
        var selectElement = document.getElementById('payment_mode');

        // Add a change event listener to the select element
        selectElement.addEventListener('change', function () {
            // Get the selected option value
            var selectedOption = selectElement.value;
                        var selectedPaymentQrValue = $('#selected_payment_qr').val()
                        var selected_payment_upiid = $('#selected_payment_upiid').val()

            if(selectedOption == "QR"){
                $('#payment_option').html('<div class="col-lg-12"><label class="form-label mb-10"> Payment Qr <small style="color:green;"></small></label><input placeholder="" class="form-control" name="payment_qr" type="file" accept="image/*" style="height:45px;line-height:35px;"><br><img src="' + selectedPaymentQrValue + '" width="100"/><br></div>');
            }else if(selectedOption == "UPI"){
                $('#payment_option').html('<div class="col-lg-12"><label class="form-label mb-10"> UPI Id <small style="color:green;"></label><input  placeholder=""  class="form-control"  name="upi_id" value="'+selected_payment_upiid+'" type = "text" style="height:45px;line-height:35px;"></div>');

            }else{
               $('#payment_option').html(''); 
            }
            
          

            // Perform any action you want based on the selected option
            console.log('Selected option:', selectedOption);
        });
        
        
        $( document ).ready(function() {
       // Get the selected option value
            var selectedPaymentQrValue = $('#selected_payment_qr').val()
            var selected_payment_upiid = $('#selected_payment_upiid').val()
           
            if(selectedPaymentQrValue){
                $('#payment_option').html('<div class="col-lg-12"><label class="form-label mb-10"> Payment Qr <small style="color:green;"></small></label><input placeholder="" class="form-control" name="payment_qr" type="file" accept="image/*" style="height:45px;line-height:35px;"><br><img src="' + selectedPaymentQrValue + '" width="100"/><br></div>');
            }
            else if(selected_payment_upiid){
                $('#payment_option').html('<div class="col-lg-12"><label class="form-label mb-10"> UPI Id <small style="color:green;"></label><input  placeholder=""  class="form-control"  name="upi_id" value="'+selected_payment_upiid+'" type = "text" style="height:45px;line-height:35px;"></div>');

            }else{
               $('#payment_option').html(''); 
            }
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
   @else <script>
  window.location = "{{ url('staff/login')}}";
</script> @endif