@if(Session::get('admin_login')) 
@foreach(session()->get('admin_login') as $adminlogin) 
@extends('Admin.layouts.testmaster') 
@section('testcontent')

@php
$lectures=DB::table('dc_elearn_course_video_chapter')->where('course_id',$course_id)->get();

    $plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();
            
                 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F');
    $ongoingSeconds = $currentDateTime->format('s'); 
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));

@endphp
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">

<style>
  @media only screen and (max-width: 600px) {
  .main_heading{
        display:none;
    }
}

  .accordion {
            width: 100%;
            border: unset !important;
            border-radius: 4px;
            margin: 20px 0;
        }
        .accordion-item {
            margin-bottom:15px;
            border-top: 1px solid #ccc;
        }
        .accordion-item:first-child {
            border-top: none;
        }
        .accordion-header {
            border-radius: 0.325rem;
            border: 1px solid #ebebeb;
            cursor: pointer;
            padding: 10px;
            background: #f5f7f9;
            transition: background 0.3s ease;
        }
        .accordion-header span {
           font-size: 15px;
    color: #24292d;
    font-weight:700 !important;
        }
        .accordion-header:hover {
            background: #e2e2e2;
        }
        .accordion-content {
            display: none;
            padding: 10px;
            background: #fff;
        }
        .accordion-content p {
            margin: 0;
        }
         .accordion-item.active .accordion-content {
            display: block;
        }
        .accordion-header .icon {
            font-size: 18px;
            transition: transform 0.3s ease;
        }
        .accordion-item.active .accordion-header .icon {
            transform: rotate(45deg);
        }

.btn-primary-soft-check.dropdown-toggle{
    
        background-color: #066ac933;
    color:#066ac9;
    border-color: rgba(6, 106, 201, 0);
}

</style>

 <div class="layout-page">
          <!-- Navbar -->

          <nav
            class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
            id="layout-navbar"
          >
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="bx bx-menu bx-sm"></i>
              </a>
            </div>

             <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
              <!-- Search -->
              <div class="navbar-nav align-items-center">
                <div class="nav-item d-flex align-items-center">
                  <h2 class="mt-2 main_heading"  style="font-size: 22px;font-weight: 300;color: #000000;">{{$formattedDateTime}} </h2>

                </div>
              </div>
              <!-- /Search -->

              <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- Place this tag where you want the button to render. -->
      
           <!-- Style Switcher -->
          <li class="nav-item dropdown-style-switcher dropdown me-2 me-xl-0">
            <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
              <i class='bx bx-sm'></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end dropdown-styles">
              <li>
                <a class="dropdown-item" href="javascript:void(0);" data-theme="light">
                  <span class="align-middle"><i class='bx bx-sun me-2'></i>Light</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="javascript:void(0);" data-theme="dark">
                  <span class="align-middle"><i class="bx bx-moon me-2"></i>Dark</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="javascript:void(0);" data-theme="system">
                  <span class="align-middle"><i class="bx bx-desktop me-2"></i>System</span>
                </a>
              </li>
            </ul>
          </li>
       
              @if(!empty($plan))
                 <li>
                         <a href="javascript:void(0);" style="background-color: #696cff;
    color: #fff;font-size:16px;" class="btn  common_modal_btn">Upgrade Plan ðŸš€</a>
          </li>
              @else
                   <li>
                         <a href="javascript:void(0);" style="background-color: #696cff;
    color: #fff;font-size:16px;" class="btn  common_modal_btn">Upgrade Plan ðŸš€</a>
          </li>
          @endif
          <!-- / Style Switcher-->
          
          <li>&emsp;</li>
          <li>&emsp;</li>

                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <a class="nav-link dropdown-toggle hide-arrow"  style="color: #ffffff;
    border-radius: 50%;
    background: #696cff;padding:3px;" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar ">
                        
                      <span style="font-size:25px;display: block;text-align:center;">{{$firstLetter ?? 'A'}}</span>
                    </div>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                  
                    
                    <li>
                      <a class="dropdown-item" href="https://partner.digitalclassworld.com/digitalclass/manage/profile">
                        <i class="bx bx-user me-2"></i>
                        <span class="align-middle">My Profile</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="https://partner.digitalclassworld.com/digitalclass/sitesettings">
                        <i class="bx bx-cog me-2"></i>
                        <span class="align-middle">Settings</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="https://partner.digitalclassworld.com/digitalclass/purchase">
                        <span class="d-flex align-items-center align-middle">
                          <i class="flex-shrink-0 bx bx-credit-card me-2"></i>
                          <span class="flex-grow-1 align-middle">Billing</span>
                        </span>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider"></div>
                    </li>
                    <li>
                      <a class="dropdown-item btn_logout" href="javascript:void(0);" >
                        <i class="bx bx-power-off me-2"></i>
                        <span class="align-middle">Log Out</span>
                      </a>
                    </li>
                  </ul>
                </li>
                <!--/ User -->
              </ul>
            </div>
          </nav>

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
               <div class="container-xxl flex-grow-1 container-p-y">

 <div class="card" > 

         
       
     
       
      <div class="row" style="margin-top: 10px;
    padding: 10px;
       border-radius: 10px;
">
           <div class="col-xl-12">
    <div class="nav-align-top mb-4">
   
      <hr>
      <div class="tab-content">
        <div class="tab-pane fade show active" id="navs-justified-home" role="tabpanel">
            
             <div class="col-lg-12">
               <div class="button-content" id="new_business">
          <div class="row d-flex" style="    flex-wrap: nowrap;">
           
              <div class="col-md-3 step_4_div">
              <div class="step-4" style="text-align:center;">
                <p class=" btn_step4  add_class_border4" style="cursor: pointer;font-size:16px;font-weight: 800;"><img width="40" height="40" src="https://img.icons8.com/ios-filled/40/4-circle.png" alt="4-circle"/> <br>
                <span>Add Lectures</span>
                </p>
              </div>
            </div>
          
          </div>
       
            
            <div class="master-content">
                   <form action="javascript:void(0);" method="POST" id="upload_form">
                <input type="hidden" value="" name="tutor_id" id="tutor_id"/>
              <div class="contentStep4">
                <div class="col-lg-12">
                  <div class="content-form" style="border:1px solid #ebebeb;min-height:420px;padding:10px;">
                     
<div class="row">
    
  
  <div class="col-lg-12 mt-2">
      <h4>Upload Lectures <a href="javascript:void(0);" style="    float: right;" class="btn btn-sm  btn-outline-info add_lecture_btn"> Add Lectures +</a></h4>
  </div>

 <div class="col-lg-12 mt-2">

       <div class="accordion">
    @foreach($lectures as $key => $data)
        <div class="accordion-item" id="item-{{ $data->id }}">
            <div class="accordion-header">
                 <span>{{ $data->chapter_name }}</span>
                <span class="icon" style="float: right;">+</span>
            </div>
            <div class="accordion-content">
                @php($chapters=DB::table('dc_elearn_course_video')->where('chapter_id',$data->id)->get())
                @foreach($chapters as  $ch)
                <p class="mb-3 p-3" style="border-bottom:1px solid #ebebeb;">
                   <img  src="https://img.icons8.com/external-flaticons-flat-flat-icons/30/external-play-sign-web-flaticons-flat-flat-icons.png" />&ensp; {{$ch->lesson_name}} <span class="d-flex" style="float:right;gap: 15px">
                       <a class="dropdown-item edittopic_btn" data-id="{{$ch->id}}" data-lesson_name="{{$ch->lesson_name}}" data-duration="{{$ch->duration}}" data-video_link="{{$ch->video_link}}" data-course_description="{{$ch->course_description}}" data-access_type="{{$ch->access_type}}"   href="javascript:void(0);" ><i class="bx bx-edit-alt me-1"></i></a>
                       <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-1"></i></a>
                       </span>
                </p>
              @endforeach
              <button style="font-size: 12px;
    font-weight: 600;background:black;color:#ffffff;" data-id="{{$data->id}}" class="addtopic_btn">Add Topic +</button>
            </div>
        </div>
    @endforeach
</div>
         
  
     
     
     </div>
                   
                    <div class="row">
                       
                       
                    </div>
                     <div class="col-sm-12">
                        <div class="mb-2" style="display: flex!important;justify-content: space-between;gap:20px;">
                        </div>
                      </div>
                      
                  </div>
                </div>
              </div>
            </div>
       
        </div>
              
          </div>
         
        </div>
      
      </div>
    </div>
  </div>
          
          
          
        
          
      </div>
      
       
    </div>
 

<!-- /Container -->
<!-- Button trigger modal -->


<!-- Modal -->
<div class="modal fade" id="addlectureModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Lecture </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
<form action="javascript:void(0);" method="POST" id="lecture_form">
    <input type="hidden" name="course_id" id="course_id" value="{{$course_id}}" />
  
    <div class="mb-3">
        <label for="chapter_name" class="form-label">Lecture Name</label>
        <input type="text" class="form-control" id="chapter_name" name="chapter_name" required>
    </div>
    <button type="submit" class="btn btn-primary" id="lectureform_btn">Submit</button>
</form>
      </div>
    
    </div>
  </div>
</div>
<!-- Modal -->

<!-- Popup modal for add topic START -->
<div class="modal fade" id="addTopicModal" tabindex="-1" aria-labelledby="addTopicLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-dark">
        <h5 class="modal-title text-white" id="addTopicLabel">Add topic</h5>
        <button type="button" class="btn btn-sm btn-light mb-0 ms-auto" data-bs-dismiss="modal" aria-label="Close">X</button>
      </div>
      <div class="modal-body">
        <form class="row text-start g-3"  action="javascript:void(0);" id="upload_chapter" method="POST">
            
            <input type="hidden" name="chapter_id" id="chapter_id" value=""  />
					<!-- Topic name -->
					<div class="col-md-6">
						<label class="form-label">Topic name</label>
						<input class="form-control" type="text" name="lesson_name" id="lesson_name" placeholder="Enter topic name">
					</div>
					<!-- Video link -->
					<div class="col-md-6">
						<label class="form-label">Video Duration</label>
						<input class="form-control" type="text" name="duration" id="duration" >
					</div>
					<div class="col-md-12 mt-3">
						<label class="form-label">Video link</label>
						<input class="form-control" type="text" name="video_link" id="video_link" placeholder="Enter Video link">
					</div>
					<!-- Description -->
					<div class="col-12 mt-3">
						<label class="form-label">Course description</label>
						<textarea class="form-control" name="course_description" id="course_description"  rows="4" placeholder="" spellcheck="false"></textarea>
					</div>
					<!-- Buttons -->
					<div class="col-6 mt-3">
						<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
							<!-- Free button -->
							<input type="radio"  name="access_type" id="access_type" value="Free">
							<label class="btn btn-sm btn-light btn-primary-soft-check border-0 m-0" for="option1">Free</label>
							<!-- Premium button -->
							<input type="radio"  name="access_type" id="access_type" value="Premium">
							<label class="btn btn-sm btn-light btn-primary-soft-check border-0 m-0" for="option2">Premium</label>
						</div>
					</div>
				</form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger-soft my-0" data-bs-dismiss="modal">Close</button>
        <button type="button" id="upload_chapter_btn" class="btn btn-success my-0">Save topic</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="editTopicModal" tabindex="-1" aria-labelledby="addTopicLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-dark">
        <h5 class="modal-title text-white" id="addTopicLabel">Edit topic</h5>
        <button type="button" class="btn btn-sm btn-light mb-0 ms-auto" data-bs-dismiss="modal" aria-label="Close">X</button>
      </div>
      <div class="modal-body">
        <form class="row text-start g-3"  action="javascript:void(0);" id="edit_chapter" method="POST">
            
            <input type="hidden" name="topic_id" id="topic_id" value=""  />
					<!-- Topic name -->
					<div class="col-md-6">
						<label class="form-label">Topic name</label>
						<input class="form-control" type="text" name="lesson_name" id="edit_lesson_name" placeholder="Enter topic name">
					</div>
					<!-- Video link -->
					<div class="col-md-6">
						<label class="form-label">Video Duration</label>
						<input class="form-control" type="text" name="duration" id="edit_duration" >
					</div>
					<div class="col-md-12 mt-3">
						<label class="form-label">Video link</label>
						<input class="form-control" type="text" name="video_link" id="edit_video_link" placeholder="Enter Video link">
					</div>
					<!-- Description -->
					<div class="col-12 mt-3">
						<label class="form-label">Course description</label>
						<textarea class="form-control" name="course_description" id="edit_course_description"  rows="4" placeholder="" spellcheck="false"></textarea>
					</div>
					<!-- Buttons -->
					<div class="col-6 mt-3">
						<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
							<!-- Free button -->
							<input type="radio"  name="access_type" id="edit_access_type" value="Free">
							<label class="btn btn-sm btn-light btn-primary-soft-check border-0 m-0" for="option1">Free</label>
							<!-- Premium button -->
							<input type="radio"  name="access_type" id="edit_access_type" value="Premium">
							<label class="btn btn-sm btn-light btn-primary-soft-check border-0 m-0" for="option2">Premium</label>
						</div>
					</div>
				</form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger-soft my-0" data-bs-dismiss="modal">Close</button>
        <button type="button" id="upload_chapter_btn" class="btn btn-success my-0">Save topic</button>
      </div>
    </div>
  </div>
</div>
<!-- Popup modal for add topic END -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


<script>

  document.addEventListener('DOMContentLoaded', function () {
        const headers = document.querySelectorAll('.accordion-header');

        headers.forEach(header => {
            header.addEventListener('click', function () {
                this.classList.toggle('active');
                const icon = this.querySelector('.icon');
                icon.textContent = icon.textContent === '+' ? '×' : '+';
            });
        });
    });
$(document).ready(function() {
    
    // Add Lecture
   $('#lectureform_btn').click(function() {

    
    
    $("#lectureform_btn").prop('disabled', true); 
    var course_id=$('#course_id').val();
    var chapter_name=$('#chapter_name').val();
    
    var formData = new FormData();
    formData.append('chapter_name', chapter_name);
    formData.append('course_id', course_id);
        
        

        $.ajax({
            type: "POST",
            url: "{{ url('add_lecture') }}", // Ensure the URL is correctly set
            data: formData,
            processData: false, // Prevent jQuery from processing the data
            contentType: false, // Prevent jQuery from setting the content type
            dataType: 'json',
            success: function(response) {
                   $("#addlectureModal").modal('hide');
                swal("Lecture Added Successfully", "", "success", {
                    button: "OK",
                }).then((value) => {
                    location.reload(); // Reload the page after successful submission
                });

                $("#lectureform_btn").prop('disabled', false); // Re-enable the button
            },
            error: function(errResponse) {
                $("#lectureform_btn").prop('disabled', false); // Re-enable the button

                console.log(errResponse); // Log any errors
            }
        });
    });
    
    // End Lecture
    
    // Add Video
    
       $('#upload_chapter_btn').click(function() {

    
    
    $("#upload_chapter_btn").prop('disabled', true); 
    var chapter_id=$('#chapter_id').val();
    var lesson_name=$('#lesson_name').val();
    var video_link=$('#video_link').val();
    var course_description=$('#course_description').val();
    var duration=$('#duration').val();
    var access_type=$('#access_type').val();
    
    var formData = new FormData();
    formData.append('chapter_id', chapter_id);
    formData.append('lesson_name', lesson_name);
    formData.append('video_link', video_link);
    formData.append('course_description', course_description);
    formData.append('duration', duration);
    formData.append('access_type', access_type);
        
        

        $.ajax({
            type: "POST",
            url: "{{ url('upload_chapter') }}", // Ensure the URL is correctly set
            data: formData,
            processData: false, // Prevent jQuery from processing the data
            contentType: false, // Prevent jQuery from setting the content type
            dataType: 'json',
            success: function(response) {
                   $("#addlectureModal").modal('hide');
                swal("Lecture Added Successfully", "", "success", {
                    button: "OK",
                }).then((value) => {
                    location.reload(); // Reload the page after successful submission
                });

                $("#upload_chapter_btn").prop('disabled', false); // Re-enable the button
            },
            error: function(errResponse) {
                $("#upload_chapter_btn").prop('disabled', false); // Re-enable the button

                console.log(errResponse); // Log any errors
            }
        });
    });
    
    
    // End Video
    
   $(".add_lecture_btn").click(function() {
    
              $("#addlectureModal").modal('show');

        
  }); 
   $(".addtopic_btn").click(function() {
       
       var chapter_id =$(this).data('id');
       
       $('#chapter_id').val(chapter_id);
      
    
              $("#addTopicModal").modal('show');

        
  }); 
  
   $(".edittopic_btn").click(function() {
       
       var id =$(this).data('id');
       var lesson_name =$(this).data('lesson_name');
       var duration =$(this).data('duration');
       var video_link =$(this).data('video_link');
       var course_description =$(this).data('course_description');
       var access_type =$(this).data('access_type');
       
       $('#topic_id').val(id);
       $('#edit_lesson_name').val(lesson_name);
       $('#edit_duration').val(duration);
       $('#edit_video_link').val(video_link);
       $('#edit_course_description').val(course_description);
       $('#edit_edit_access_type').val(edit_access_type);
      
    
              $("#editTopicModal").modal('show');

        
  }); 
});

 
  
   $(".all_plan_modal").click(function() {
              $("#getsellcoursemodal").modal('show');

        
  });
  


</script>

</div>

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
@endsection 
@endforeach 
@else 
<script>
  window.location = "{{ url('admin/login')}}";
</script> 
@endif