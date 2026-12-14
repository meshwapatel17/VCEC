@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
$sitesettings=DB::table('app_program_affiliate_sitesettings')->where('affiliate_id',$adminlogin->id)->first();
$premuim = DB::table('app_program_affiliate_account')->where('url_slug',$adminlogin->url_slug)->first();
$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s');
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
$student_class = DB::table('app_program_student_class')->where('affiliate_id',$adminlogin->id)->get();
$student_section = DB::table('app_program_student_section')->where('affiliate_id',$adminlogin->id)->get();

$quiz_result = DB::table('app_program_quiz_response')
    ->join('app_program_enquiries', 'app_program_quiz_response.student_id', '=', 'app_program_enquiries.id')
    ->join('app_program_quiz_question', 'app_program_quiz_response.question_id', '=', 'app_program_quiz_question.id')
    ->join('app_program_online_exam', 'app_program_quiz_response.examination_id', '=', 'app_program_online_exam.id')
    ->select(
        'app_program_quiz_response.*',
        'app_program_enquiries.name as student_name', // Example for specific fields
        'app_program_quiz_question.question', // Specific question field
        'app_program_quiz_question.option1', // Specific question field
        'app_program_quiz_question.option2', // Specific question field
        'app_program_quiz_question.option3', // Specific question field
        'app_program_quiz_question.option4', // Specific question field
        'app_program_quiz_question.correct_answer', // Specific question field
        'app_program_online_exam.exam_title'   // Specific exam name field
    )
    ->groupBy('app_program_quiz_response.examination_id')
    ->where('app_program_quiz_response.affiliate_id', $adminlogin->id)
    ->get();

            
@endphp

 <style>
      
      
    </style>


 <div class="layout-page">
          <!-- Navbar -->

 

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
               <div class="container-xxl flex-grow-1 container-p-y">
<body>
    <div class="card">
     <div class="col-xl-12">
    <div class="nav-align-top nav-tabs-shadow mb-6">
      <ul class="nav nav-tabs nav-fill" role="tablist">
            <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-messages" aria-controls="navs-justified-messages" aria-selected="false"><span class="d-none d-sm-block"><i class="tf-icons bx bx-message-square bx-sm me-1_5 align-text-bottom"></i> Create New Exam</span><i class="bx bx-message-square bx-sm d-sm-none"></i></button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link " role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-home" aria-controls="navs-justified-home" aria-selected="true"><span class="d-none d-sm-block"><i class="tf-icons bx bx-home bx-sm me-1_5 align-text-bottom"></i> Total Exam <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger ms-1_5 pt-50" id="total_exam">0</span></span><i class="bx bx-home bx-sm d-sm-none"></i></button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link " role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-result" aria-controls="navs-justified-result" aria-selected="true"><span class="d-none d-sm-block"><i class="tf-icons bx bx-chart bx-sm me-1_5 align-text-bottom"></i>
 Results </span><i class="bx bx-home bx-sm d-sm-none"></i></button>
        </li>
     
      
      </ul>
      <div class="tab-content">
                 <div class="tab-pane fade show active" id="navs-justified-messages" role="tabpanel">
         <div class="container">
             <div class="exam-form mt-2 p-3" style="border-radius:7px;border:1px solid #ebebeb;">
                 <form id="add_exam_form" mehtod="POST" action="javascript:void(0);"> 
                 <input type="hidden" name="affiliate_id" id="affiliate_id"    value="{{$adminlogin->id}}"/>
                 <div class="row">
                     <div class="col-xl-6 mb-2">
                         @if($adminlogin->id == '2977') 
                         <label class="form-label">Course</label>
                         @else
                         <label class="form-label">Class</label>
                         @endif
                               <select class="form-select" aria-label="Default select example" name="standard">
<option selected disabled>Select</option>
  @foreach($student_class as $data)
  <option value="{{$data->class_name}}">{{$data->class_name}}</option>
 @endforeach

</select>
                         
                     </div>
                     <div class="col-xl-6 mb-2">
                         @if($adminlogin->id == '2977') 
                         <label class="form-label">Batch</label>
                         @else
                         <label class="form-label">Section</label>
                         @endif
  <select class="form-select" aria-label="Default select example" name="section">
<option selected disabled>Select</option>
   @foreach($student_section as $data)
  <option value="{{$data->section}}">{{$data->section}}</option>
 @endforeach

</select>                         
                     </div>
                     <div class="col-xl-12 mb-2">
                         <label class="form-label">Exam Title</label>
                             <input type="text" class="form-control" name="exam_title"  />
                         
                     </div>
                     <div class="col-xl-6 mb-2">
                         <label class="form-label"> Start Date</label>
                             <input type="date" class="form-control" name="from_date"  />
                         
                     </div>
                     <div class="col-xl-6 mb-2">
                         <label class="form-label">Time</label>
                             <input type="time" class="form-control" name="timing"  />
                         
                     </div>
                       <div class="col-xl-6 mb-2">
                         <label class="form-label">Exam Duration</label>
                        <div class="input-group">
                            <input type="number" class="form-control" name="duration_hours" placeholder="Hours" min="0" required minlength="1"  maxlength="1" />
                            <span class="input-group-text">h</span>
                            <input type="number" class="form-control" name="duration_minutes" placeholder="Minutes" min="0" max="59" />
                            <span class="input-group-text">m</span>
                        </div>                         
                     </div>
                     <div class="col-xl-6 mb-2">
                         <label class="form-label">Result Publish Date</label>
                             <input type="datetime-local" class="form-control" name="result_publish_date"  />
                         
                     </div>
                   
                                          <div class="col-xl-6 mb-2">
                         <label class="form-label">Attempt No.</label>
                             <input type="number" class="form-control" name="attempt_no"  />
                         
                     </div>
                                          <div class="col-xl-6 mb-2">
                         <label class="form-label">Passing Percentage</label>
                             <input type="number" class="form-control" name="passing_percentage"  />
                         
                     </div>
                                          
                                         
                 </div>
                 
                 <div class="row mt-2">
                     <h3>Set Questions</h3>
                     
                     <div id="">
                         <div class="">
                         
                     
                      <div class="col-xl-12 mb-2">
                         <label class="form-label" style="font-size:18px;">Import File <span><a href="/public/storage/csv/66d2bacc1b0ab.csv" title="Sample File CSV"><img width="25" height="25" src="https://img.icons8.com/ios-glyphs/25/export-csv.png" alt="export-csv"/></a></span></label>
                             <input type="file" class="form-control" name="file_import" accept=".csv"   />
                             
                            
                         
                     </div>
                     
                     </div>
<p class="text-center " style="margin-top:1.5rem;">Or</p>

                     </div>
                     <div id="question-container">
                         <div class="question-div">
                         
                     
                      <div class="col-xl-12 mb-2">
                         <label class="form-label">Question 1</label>
                             <input type="text" class="form-control" name="question[]"    />
                             
                              <div class="input-group mt-2">
                                    <span class="input-group-text">Option 1</span>
                            <input type="text" class="form-control" name="option1[]"   />
                           <span class="input-group-text">Option 2</span>
                            <input type="text" class="form-control" name="option2[]"   />
               
                           
                        </div>
                              <div class="input-group mt-2">
                      
                           
                           <span class="input-group-text">Option 3</span>
                            <input type="text" class="form-control" name="option3[]"   />
                           
                           <span class="input-group-text">Option 4</span>
                            <input type="text" class="form-control" name="option4[]"   />
                           
                        </div>
                              <div class=" mt-3">
                      
                           
                           <label class="form-label">Correct Answer</label>
                            <select class="form-select" aria-label="Default select example" name="correct_answer[]" >
                            <option value="Option1">Option 1</option>
                            <option value="Option2">Option 2</option>
                            <option value="Option3">Option 3</option>
                            <option value="Option4">Option 4</option>
                           
                            </select>                           
                         
                           
                        </div>
                         
                     </div>
                     
                     </div>


                     </div>
                     <div class="col-xl-12 mb-2">
                    <button class="mt-2 mb-2 btn btn-sm btn-success add-questions" type="button" style="margin-right: 8px;float: right;font-size: 14px;">Add More Question +</button>

                 </div>
                 </div>
                 
                 <div class="row ms-1 mt-2">
                     
                     <button class="btn btn-primary" id="add_exam_button" style="width:auto;">Submit</button>
                 </div>
                 </form>
                 
             </div>
         </div>
         
        </div>
        <div class="tab-pane fade " id="navs-justified-home" role="tabpanel">
           
    
      <div class="card-header">

       <h3  ><b style="font-size:18px;"> Total Exam</b> </h3>
            <div class="row ">
                                 
                                    <div class="col-lg-8">
                                        <input type="text"  class="form-control mb-2" id="search" placeholder="Search Data...."    />  

                                    </div>
                                    
                                     <div class="col-lg-4">
                                       <a href="javascript:void(0);" style="  width: max-content;" class="me-3" id="exportButtonExcel"><img width="30" height="30" src="https://img.icons8.com/color/30/export-excel.png" alt="ms-excel"/></a>
                                            <a href="javascript:void(0);" class="mt-4" id="exportButtonPdf"><img width="30" height="30" src="https://img.icons8.com/color/30/export-pdf.png" alt="ms-excel"/></a>

                                </div>
                                
                                   
                                </div>


      </div>
      <div class="card-body">
        <div class="table-responsive">
          <div id="dataTable_wrapper" class="dataTables_wrapper dt-bootstrap4">
        
            <div class="row">
              <div class="col-sm-12">
<!-- Table -->
<table class="table table-bordered " id="myTableExam" width="100%" cellspacing="0" role="grid">
    <thead>
        <tr role="row">
            <th style="white-space: pre !important;">Sr no.</th>
            <th style="white-space: pre !important;">Action</th>
            <th style="white-space: pre !important;">Assign</th>
            <th style="white-space: pre !important;">Title</th>
            <th style="white-space: pre !important;">Status</th>
            <th style="white-space: pre !important;">View Paper</th>
            @if($adminlogin->id == '2977') 
            <th style="white-space: pre !important;">Course</th>
            <th style="white-space: pre !important;">Batch</th>
            @else
            <th style="white-space: pre !important;">Class</th>
            <th style="white-space: pre !important;">Section</th>
            @endif
            <th style="white-space: pre !important;">From Date</th>
            <th style="white-space: pre !important;">Timing</th>
            <th style="white-space: pre !important;">Publish Date</th>
            <th style="white-space: pre !important;">Time Duration</th>
            <th style="white-space: pre !important;">Attempt No.</th>
            <th style="white-space: pre !important;">Passing Percentage</th>
        </tr>
    </thead>
    <tbody id="partnerTableBody">
        <!-- Data will be appended here -->
    </tbody>
</table>      
<div  id="pagination" class="pagination-container mt-2 mb-3" style="display:flex;justify-content:center;"></div>

              </div>
            </div>
          </div>
        </div>
      </div>



        </div>
    
        
        <div class="tab-pane fade " id="navs-justified-result" role="tabpanel">
            
             <div class="card-header py-3">

        </h6>
                    <input type="text" class="form-control" id="searchresult" placeholder="Search..." name="search">

      </div>
      <div class="card-body">
        <div class="table-responsive">
          <div id="dataTable_wrapper" class="dataTables_wrapper dt-bootstrap4">
        
            <div class="row">
              <div class="col-sm-12">
<!-- Table -->
<table class="table table-bordered " id="myTableresult" width="100%" cellspacing="0" role="grid">
    <thead>
        <tr role="row">
            <th style="white-space: pre !important;">Sr no.</th>
            <th style="white-space: pre !important;">Student Name</th>
            <th style="white-space: pre !important;">View Exam </th>
          
           
        </tr>
    </thead>
    <tbody id="resultTableBody">
        <!-- Data will be appended here -->
    </tbody>
</table>      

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
    
   <!-- Modal -->
<div class="modal fade" id="paperModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Question Paper</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
        <table class="table table-bordered " id="myTablePaper"  cellspacing="0" role="grid">
    <thead>
        <tr role="row">
            <th scope="col">#</th>
            <th scope="col">Question</th>
            <th scope="col" style="white-space: nowrap;">Option 1</th>
            <th scope="col" style="white-space: nowrap;">Option 2</th>
            <th scope="col" style="white-space: nowrap;">Option 3</th>
            <th scope="col" style="white-space: nowrap;">Option 4</th>
            <th scope="col" style="white-space: nowrap;">Correct Answer</th>
        </tr>
    </thead>
    <tbody >
        <tr>
            
        </tr>
    </tbody>
</table>   
        
      </div>
      </div>
    
    </div>
  </div>
</div> 
<div class="modal fade" id="studentModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Student List</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
            <input type="hidden" id="currentExamId"  val="" />
            <button class=" mb-2 btn btn-sm btn-success" onclick="getSelectedCheckboxes()" data-exam_id="" id="assign_button">Assign</button> 
        <table class="table table-bordered " id="myTableStudent"  cellspacing="0" role="grid">
    <thead>
        <tr role="row">
            <th scope="col">#</th>
            <th scope="col" class="text-center"><input type="checkbox" id="selectAll"   style="  height: 22px;width: 22px;" /></th>
                        <th scope="col">Student Name</th>
                        <th scope="col">Father Name</th>
             @if($adminlogin->id == '2977') 
            <th scope="col">Course</th>
            <th scope="col">Batch</th>
            @else
            <th scope="col">Class</th>
            <th scope="col">Section</th>
            @endif
            <th scope="col">Assign Status</th>
            <th scope="col">Attempt</th>
        </tr>
    </thead>
    <tbody >
        <tr>
            
        </tr>
    </tbody>
</table>   
        
      </div>
      </div>
    
    </div>
  </div>
</div> 
</body>
</div>

<!--// Delete Modal-->

<div class="modal fade" id="DeleteModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Exam</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <form id="delete_form">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Are sure to delete this Exam </label>
    <input type="hidden" class="form-control" name="id" id="delete_id" aria-describedby="emailHelp">
  </div>
 

  <button type="submit" class="btn btn-primary" id="delete_btn">Submit</button>
</form>
        
      </div>
    
    </div>
  </div>
</div>
<!--// Delete Modal-->
      <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

<script>
    
      // Add Curriculum
  let searchValue ='';
          const { jsPDF } = window.jspdf;

   let subjectCounter = 1;

// Call calculateSum function whenever an rf_value[] input field changes
document.addEventListener('input', function(event) {
  if (event.target.matches('input[name="rf_value[]"]')) {
    calculateSum();
  }
  if (event.target.matches('input[name="rf_gst_value[]"]')) {
    calculateSum();
  }
});

// Event listener for dynamically added "Add" buttons
document.addEventListener('click', function(event) {
  if (event.target.classList.contains('add-questions')) {
    addQuestions(event); // Call addSubject function when "Add" button is clicked
  }
});

// Event listener for dynamically added "Remove" buttons
document.addEventListener('click', function(event) {
  if (event.target.classList.contains('remove-questions')) {
    removeQuestions(event); // Call removeSubject function when "Remove" button is clicked
  }
});

// Function to add a new subject
function addQuestions(event) {
  // Increment subjectCounter for each new question
  subjectCounter = nextNumeric(subjectCounter);

  // Create new subject div
  const newQuestion = document.createElement('div');
  newQuestion.classList.add('question-div');
  newQuestion.innerHTML = `
    <div class="question-div mt-2">
      <div class="col-xl-12 mb-2">
        <button class="btn btn-sm btn-danger mb-2 remove-questions" type="button" style="margin-right: 8px; border-radius: 50%; float: right; font-size: 30px; height: 35px;">-</button>

        <label class="form-label">Question ${subjectCounter}</label>
        <input type="text" class="form-control" name="question[]" required />

        <div class="input-group mt-2">
          <span class="input-group-text">Option 1</span>
          <input type="text" class="form-control" name="option1[]" required />
          <span class="input-group-text">Option 2</span>
          <input type="text" class="form-control" name="option2[]" required />
        </div>

        <div class="input-group mt-2">
          <span class="input-group-text">Option 3</span>
          <input type="text" class="form-control" name="option3[]" required />
          <span class="input-group-text">Option 4</span>
          <input type="text" class="form-control" name="option4[]" required />
        </div>

        <div class="mt-3">
          <label class="form-label">Correct Answer</label>
          <select class="form-select" aria-label="Default select example" name="correct_answer[]" required>
            <option value="Option1">Option 1</option>
            <option value="Option2">Option 2</option>
            <option value="Option3">Option 3</option>
            <option value="Option4">Option 4</option>
          </select>
        </div>
      </div>
    </div>
  `;

  // Append new question to the question container
  document.getElementById('question-container').appendChild(newQuestion);
}
// Function to remove a subject
function removeQuestions(event) {
  const subject = event.target.closest('.question-div');
  subject.remove();
}


// Function to increment the numeric counter
function nextNumeric(counter) {
  return counter + 1; // Simply increment the counter by 1
}

// Add Exam
 $('#add_exam_form').submit(function(e) {
        $("#add_exam_button").prop('disabled', true);
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('add_online_exam')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            swal("Exam Added Successfully", "", "success", {
              button: "OK",
            }).then((value) => {
              location.reload();
            });
            $("#add_exam_button").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "error");
            $("#add_exam_button").prop('disabled', false);
          }
        });
      });
      
      
      // All Exam
      
         $(document).ready(function() {
    let currentPage = 1;
    var affiliate_id= $('#affiliate_id').val();
    

   function fetchAllExam(search = '', page = 1) {
    $.ajax({
        url: "/get/all/exam/admin",
        method: "POST",
        data: { search: search, page: page, affiliate_id: affiliate_id },
        success: function(response) {
            let tableBody = $('#partnerTableBody');
            let total = response.total;
            console.log(total);
            $('#total_exam').text(total);
            tableBody.empty();

            $.each(response.data, function(index, data) {
                    let correctIndex = (response.current_page - 1) * response.per_page + index + 1;
                    
                       let examDate = new Date(`${data.from_date} ${data.timing}`);
let durationHours = data.duration_hours;
let durationMinutes = data.duration_minutes;

let examEndTime = new Date(examDate);
examEndTime.setHours(examEndTime.getHours() + parseInt(durationHours));
examEndTime.setMinutes(examEndTime.getMinutes() + parseInt(durationMinutes));

let currentTime = new Date();
let uniqueId = data.id;
let attempt_quiz_button;
let attempt_left = data.attempt_no - data.total_attempt_count;


if (currentTime >= examEndTime) {
    // Exam has ended
    attempt_quiz_button = `<a href="javascript:void(0);" class="btn btn-sm btn-danger">Exam Ended!</a>`;
} else if (currentTime < examDate) {
    // Exam hasn't started yet
    let timeRemaining = Math.floor((examDate - currentTime) / 1000);
    attempt_quiz_button = `<a href="javascript:void(0);" class="btn btn-sm btn-primary" style="font-size:18px;">Upcoming : <span id="countdown-${uniqueId}"></span></a>`;

    // Countdown timer
    let countdownInterval = setInterval(function () {
        if (timeRemaining <= 0) {
            // Clear interval and update button when countdown reaches zero
            clearInterval(countdownInterval);
            
            // Update the button to show "Attempt Exam" without page refresh
            document.getElementById(`countdown-${uniqueId}`).parentElement.outerHTML = `<a href="/student/attempt-quiz/${data.exam_id}" style="font-size:18px;" class="btn btn-sm btn-success">Ongoing</a>`;
        } else {
            // Update the countdown timer
            timeRemaining--;
            let hours = Math.floor(timeRemaining / 3600);
            let minutes = Math.floor((timeRemaining % 3600) / 60);
            let seconds = timeRemaining % 60;
            document.getElementById(`countdown-${uniqueId}`).textContent = `${hours}h ${minutes}m ${seconds}s`;
        }
    }, 1000);
} else {
    // Exam is currently active
    attempt_quiz_button = `<a href="/student/attempt-quiz/${data.exam_id}" style="font-size:18px;" class="btn btn-sm btn-success">Ongoing</a>`;
}


                tableBody.append(`
                    <tr>
                        <td>${correctIndex}</td>
                        <td class="d-flex" style="gap:5px;">
                            <a href="{{url('edit/exam/${data.id}')}}" class="edit" target="_blank">
                                <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/>
                            </a>
                            <a href="javascript:void(0);" data-id="${data.id}" class="delete_exam">
                                <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/>
                            </a>
                        </td>
                        <td>
                            <a href="javascript:void(0);" data-standard="${data.standard}" data-exam_id="${data.id}" data-section="${data.section}" class="student_list mb-2 btn btn-sm btn-info">Assign</a>
                        </td>
                        <td style="white-space: pre !important;">${data.exam_title}</td>
                        <td style="white-space: pre !important;">${attempt_quiz_button}</td>
                        <td>
                            <button class="btn btn-sm btn-primary view-paper" data-id="${data.id}" style="width: max-content;" type="button" data-bs-toggle="collapse" data-bs-target="#collapse${index}" aria-expanded="false" aria-controls="collapse${index}">
                                View Paper
                            </button>
                        </td>
                        <td style="white-space: pre !important;">${data.standard}</td>
                        <td style="white-space: pre !important;">${data.section}</td>
                        <td style="white-space: pre !important;">${data.from_date}</td>
                        <td style="white-space: pre !important;">${data.timing}</td>
                        <td style="white-space: pre !important;">${data.result_publish_date}</td>
                        <td style="white-space: pre !important;">${data.duration_hours}:${data.duration_minutes}</td>
                        <td style="white-space: pre !important;">${data.attempt_no}</td>
                        <td style="white-space: pre !important;">${data.passing_percentage}%</td>
                    </tr>
                `);
            });

            // Handle pagination
            let paginationHtml = `<ul class="pagination">`;

            if (response.prev_page_url) {
                paginationHtml += `
                    <li class="page-item">
                        <a class="page-link" href="javascript:void(0);" data-page="${response.current_page - 1}">
                            Previous
                        </a>
                    </li>`;
            } else {
                paginationHtml += `
                    <li class="page-item disabled">
                        <a class="page-link">Previous</a>
                    </li>`;
            }

            for (let page = 1; page <= response.last_page; page++) {
                paginationHtml += `
                    <li class="page-item ${page == response.current_page ? 'active' : ''}">
                        <a class="page-link" href="javascript:void(0);" data-page="${page}">${page}</a>
                    </li>`;
            }

            if (response.next_page_url) {
                paginationHtml += `
                    <li class="page-item">
                        <a class="page-link" href="javascript:void(0);" data-page="${response.current_page + 1}">
                            Next
                        </a>
                    </li>`;
            } else {
                paginationHtml += `
                    <li class="page-item disabled">
                        <a class="page-link">Next</a>
                    </li>`;
            }

            paginationHtml += `</ul>`;
            $('#pagination').html(paginationHtml);

            // Bind click events to pagination links
            $('#pagination a').click(function(e) {
                e.preventDefault();
                let selectedPage = $(this).data('page');
                fetchAllExam($('#search').val(), selectedPage);
            });

            // Other functionalities like view-paper, delete_exam
            $('.view-paper').click(function() {
                var examination_id = $(this).data('id');
                show_paper(examination_id);
            });
            // Other functionalities like view-paper, delete_exam
            $('.student_list').click(function() {
                var standard = $(this).data('standard');
                var section = $(this).data('section');
                var exam_id = $(this).data('exam_id');
                

                $('#currentExamId').val(exam_id);
            
                view_student(standard,section,exam_id);
            });

            $('.delete_exam').click(function() {
                var examination_id = $(this).data('id');
                $('#delete_id').val(examination_id);
                $('#DeleteModal').modal('show');
            });
        }
    });
}


    
function fetchresult(search = '', page = 1) {
    $.ajax({
        url: "/get/all/result",
        type: "POST", // Using "type" for better compatibility
        data: { search: search, page: page, affiliate_id: affiliate_id },
        success: function(response) {
            let tableBody = $('#resultTableBody');
            let total = response.total;
            $('#total_exammmm').text(total);
            tableBody.empty(); // Clear existing data

            $.each(response.data, function(index, data) {
                let selected_answer = '';

                if (data.correct_answer_text == data.selected_answer) {
                    selected_answer = `<button class="btn btn-sm btn-success">${data.selected_answer}</button>`;
                } else {
                    selected_answer = `<button class="btn btn-sm btn-danger">${data.selected_answer}</button>`;
                }

                tableBody.append(`
                    <tr>
                        <td>${index + 1}</td>
                      
                        <td style="white-space: pre !important;">${data.student_name}</td>
                        <td style="white-space: pre !important;"><a target="_blank" href="{{url('examination/details/${data.student_id}')}}"  class="btn btn-sm btn-primary"  >View Exams</a></td>
                   
                    </tr>
                `);
            });

            // Handle pagination
            // $('#pagination').html(response.links);
            // $('.pagination a').click(function(e) {
            //     e.preventDefault();
            //     let currentPage = $(this).attr('href').split('page=')[1];
            //     fetchresult($('#search').val(), currentPage); // Call the correct function
            // });
        }
    });
}



    // Initial load
    fetchAllExam();
    fetchresult();


    
    // Delete Data 

 $('#delete_form').submit(function(e) {
        $("#delete_btn").prop('disabled', true);
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('delete_online_exam')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            swal("Exam Deleted Successfully", "", "success");
            $("#delete_btn").prop('disabled', false);
            $('#DeleteModal').modal('hide');
             fetchAllExam();
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "error");
            $("#delete_btn").prop('disabled', false);
          }
        });
      });
      
        // Search input keyup event
    $('#search').keyup(function(e) {
        e.preventDefault();
        searchValue = $(this).val();
        if (searchValue.length > 3) {
            fetchAllExam(searchValue, currentPage);
        } else {
            // Optionally, clear the table if search term is too short
            $('#partnerTableBody').empty();
            $('#pagination').empty();
            fetchAllExam();
        }
    });
});

function show_paper(examination_id){
    
 var formData = new FormData();
    
      formData.append('examination_id', examination_id);
    
$.ajax({
type: "POST",
url: "{{url('partner/show_paper')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(reponse)
{
    
    
    
       let tbodyp = $('#myTablePaper tbody');
           
            let result = reponse.data;

            tbodyp.empty();
          

            result.forEach(function(data, index) {
               
                tbodyp.append(`
                    <tr>
                        <td>${index + 1}</td>
                        
                        <td style="white-space: pre !important;">${data.question}</td>
                        <td style="white-space: pre !important;">${data.option1}</td>
                        <td style="white-space: pre !important;">${data.option2}</td>
                        <td style="white-space: pre !important;">${data.option3}</td>
                        <td style="white-space: pre !important;">${data.option4}</td>
                        <td><button class="btn btn-success">${data.correct_answer}</button></td>
                    </tr>
                `);
            });
            
            $('#paperModal').modal('show');

},
error: function(errResponse) {



}
});
}

function view_student(standard,section,exam_id){
    
    var affiliate_id=$('#affiliate_id').val();
    var newExamId = exam_id;
    
 var formData = new FormData();
    
      formData.append('affiliate_id', affiliate_id);
      formData.append('standard', standard);
      formData.append('section', section);
      formData.append('exam_id', exam_id);
      
   $('#assign_button').attr('data-exam_id', newExamId);
    
$.ajax({
type: "POST",
url: "{{url('partner/exam/show_students')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(reponse)
{
    
    
    
       let tbodyp = $('#myTableStudent tbody');
           
            let result = reponse.data;
       

            tbodyp.empty();
          

            result.forEach(function(data, index) {
                     let assign_button ='';
                     let attempt_button ='';
            
            if(data.student_id){
                
                assign_button = '<button class="btn-btn btn-sm btn-success">Assigned</>';
            }else{
                
               assign_button = '<button class="btn-btn btn-sm btn-danger">Not Assigned</>'; 
            }
            if(data.attempt_id){
                
                attempt_button = '<button class="btn-btn btn-sm btn-success">YES</>';
            }else{
                
               attempt_button = '<button class="btn-btn btn-sm btn-danger">NO</>'; 
            }
               
                tbodyp.append(`
                    <tr>
                        <td>${index + 1}</td>
                        
                        <td class="text-center" style="white-space: pre !important;"><input type="checkbox" value="${data.studentId}"  class="common_selector" style="  height: 22px;width: 22px;"  /></td>
                        <td style="white-space: pre !important;">${data.name}</td>
                        <td style="white-space: pre !important;">${data.father_name}</td>
                        <td style="white-space: pre !important;">${data.standard}</td>
                        <td style="white-space: pre !important;">${data.section}</td>
                        <td class="text-center"  style="white-space: pre !important;">${assign_button}</td>
                        <td class="text-center"  style="white-space: pre !important;">${attempt_button}</td>
                     
                    </tr>
                `);
            });
            
            
            
            $('#studentModal').modal('show');
            
                    // Select All functionality
            var selectAllCheckbox = document.getElementById('selectAll');
            var checkboxes = document.querySelectorAll('.common_selector');

            selectAllCheckbox.addEventListener('change', function () {
                checkboxes.forEach(function (checkbox) {
                    checkbox.checked = selectAllCheckbox.checked;
                });
            });

            checkboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {
                    var allChecked = Array.from(checkboxes).every(function (checkbox) {
                        return checkbox.checked;
                    });
                    selectAllCheckbox.checked = allChecked;
                });
            });

},
error: function(errResponse) {



}
});
}


  function getSelectedCheckboxes() {
      
        var checkboxes = document.querySelectorAll('.common_selector');
    let currentExamId = $('#currentExamId').val(); // Get current exam_id



        var student_ids = [];

        checkboxes.forEach(function (checkbox) {
            if (checkbox.checked) {

                student_ids.push(checkbox.value);
            }
        });
        

  if (student_ids.length > 0) {

    var formData = new FormData();
    
     var affiliate_id = $('#affiliate_id').val();
    
      formData.append('affiliate_id', affiliate_id);
      formData.append('exam_id', currentExamId);
      formData.append('student_ids', student_ids);
        // AJAX Start
        $.ajax({
type: "POST",
url: "{{url('partner/assign-exam-to-student')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
    
    $('#studentModal').modal('hide');
    
    $('#assignContactModal').modal('hide');

swal("Exam Assigned Successfully", "", "success");
fetchData(currentPage);

},error: function(errResponse) {
$("#btn_submit").prop('disabled', false);
$(".spinner-border-sm").css("display","none");

}
});

}else{
    
    
    swal("Please select atleast one student!", "", "error");
    return;
}
        
       
    }


$('#exportButtonExcel').on('click', function() {
    
    var affiliate_id = $('#affiliate_id').val();

    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        dataType: 'json', 
        data: {
            affiliate_id: affiliate_id,
            data_name: "online_exams",
            search: searchValue,
          
        },
        success: function(result) {

            if (result.data) {
                // Create a new Workbook and Worksheet
                var workbook = XLSX.utils.book_new();

                // Remove anchor tags and their contents from the data
                var cleanedData = result.data.map(function(row) {
                    var cleanedRow = Object.assign({}, row);

                    for (var key in cleanedRow) {
                        if (cleanedRow.hasOwnProperty(key) && typeof cleanedRow[key] === 'string') {
                            cleanedRow[key] = cleanedRow[key].replace(/<a\b[^>]>(.?)<\/a>/g, '');
                        }
                    }

                    return cleanedRow;
                });

                // Convert the data to a worksheet
                var worksheet = XLSX.utils.json_to_sheet(cleanedData);

                // Add the Worksheet to the Workbook
                XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');

                // Convert the Workbook to an Excel file
                var excelData = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });

                // Save the Excel file as a Blob
                var blob = new Blob([excelData], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
    var isAndroid = /Android/i.test(navigator.userAgent);
 if (isAndroid) {
     
                // Prepare FormData to send the file
                var formData = new FormData();
                formData.append('file', blob, 'exams.xlsx');
                formData.append('affiliate_id', affiliate_id); // additional data

                // Send the file to the server
                $.ajax({
                    url: "{{url('save_excel_file/admission_inquiry')}}",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        // Assuming the response contains the file path
                        if (response.data) {

                            // Trigger file download
                            var downloadLink = document.createElement('a');
                            downloadLink.href = response.data;  // Path to the file
                            downloadLink.download = 'exams.xlsx';  // File name for download
                            document.body.appendChild(downloadLink);
                            downloadLink.click();
                            document.body.removeChild(downloadLink);  // Clean up
                        } else {
                            alert('File uploaded but no download link found.');
                        }
                    },
                    error: function() {
                        alert('Failed to upload file.');
                    }
                });
                
 }else{
     
     saveAs(blob, 'exams.xlsx');

 }
            }
        }
    });
});


$('#exportButtonPdf').on('click', function() {
    var affiliate_id = $('#affiliate_id').val();
    
    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        dataType: 'json', 
        data: {
            affiliate_id: affiliate_id,
            data_name: "online_exams",
                      search: searchValue,
        },
        success: function(result) {
            if (result.data) {
                // Remove anchor tags and their contents from the data
                var cleanedData = result.data.map(function(row, index) {
                    var cleanedRow = Object.assign({}, row);
                    cleanedRow["Sr No."] = index + 1; // Add "Sr No." column with sequential numbers
                    for (var key in cleanedRow) {
                        if (cleanedRow.hasOwnProperty(key) && typeof cleanedRow[key] === 'string') {
                            cleanedRow[key] = cleanedRow[key].replace(/<a\b[^>]>(.?)<\/a>/g, '');
                        }
                    }
                    return cleanedRow;
                });

                // Get the table headers from the keys of the first object
                let headers = Object.keys(cleanedData[0]);

                // Move "Sr No." to the first column position
                headers = ["Sr No.", ...headers.filter(header => header !== "Sr No.")];

                // Create a new jsPDF instance in landscape mode
                const doc = new jsPDF('l', 'mm', 'a4');

                // Set font size to be smaller
                const fontSize = 8; // Smaller font size
                doc.setFontSize(fontSize);

                // Calculate column widths
                const pageWidth = doc.internal.pageSize.width - 20; // Page width with margin
                const columnCount = headers.length;
                const columnWidth = pageWidth / columnCount; // Divide the available page width by the number of columns

                // Generate the PDF table
                doc.autoTable({
                    head: [headers],
                    body: cleanedData.map(row => headers.map(header => String(row[header] || ''))),
                    theme: 'grid', // Optional: 'grid', 'striped', 'plain'
                    styles: {
                        fontSize: fontSize, // Apply the smaller font size
                        cellPadding: 1, // Adjust padding for smaller font
                        overflow: 'linebreak'
                    },
                    headStyles: {
                        fillColor: [22, 160, 133], // Custom header background color
                        textColor: [255, 255, 255], // Custom header text color
                        fontSize: fontSize + 1, // Slightly larger font size for headers
                        fontStyle: 'bold'
                    },
                    columnStyles: headers.reduce((styles, header, index) => {
                        styles[index] = { cellWidth: columnWidth };
                        return styles;
                    }, {}),
                    margin: { top: 10 }, // Adjust margin as needed
                    pageBreak: 'auto', // Automatically handle page breaks if needed
                    startY: 20 // Adjust the starting vertical position
                });
                
                // Detect Android Device
                var isAndroid = /Android/i.test(navigator.userAgent);
                
                if (isAndroid) {
                    // Convert PDF to Blob
                    var pdfBlob = doc.output('blob');
                    
                    // Prepare FormData to send the file
                    var formData = new FormData();
                    formData.append('file', pdfBlob, 'exams.pdf');
                    formData.append('affiliate_id', affiliate_id); // additional data

                    // Send the PDF file to the server
                    $.ajax({
                        url: "{{url('save_excel_file/admission_inquiry')}}",
                        type: 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            // Assuming the response contains the file path
                            if (response.data) {
                                // Trigger file download from server
                                var downloadLink = document.createElement('a');
                                downloadLink.href = response.data;  // Path to the file on the server
                                downloadLink.download = 'exams.pdf';  // File name for download
                                document.body.appendChild(downloadLink);
                                downloadLink.click();
                                document.body.removeChild(downloadLink);  // Clean up
                            } else {
                                console.log('File uploaded but no download link found.');
                            }
                        },
                        error: function() {
                            console.log('Failed to upload PDF file.');
                        }
                    });
                } else {
                    // Non-Android devices: Directly download the PDF
                    doc.save('exams.pdf');
                }
            }
        }
    });
});

</script>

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