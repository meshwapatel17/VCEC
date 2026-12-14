@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php 
$sitesettings=DB::table('app_program_affiliate_sitesettings')->where('affiliate_id',$teacherlogin->affiliate_id)->first();
$plan = DB::table('app_program_premuim')->where('affiliate_id',$teacherlogin->affiliate_id)->first();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));
$student_class = DB::table('app_program_student_class')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
$student_section = DB::table('app_program_student_section')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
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

         <div class="container">
             <div class="exam-form mt-2 p-3" style="border-radius:7px;border:1px solid #ebebeb;">
                 <form id="add_exam_form" mehtod="POST" action="javascript:void(0);"> 
                 <input type="hidden" name="id"    value="{{$exam_details->id}}"/>
                 <input type="hidden" name="affiliate_id"    value="{{$teacherlogin->affiliate_id}}"/>
                 <div class="row">
                     <div class="col-xl-12 mb-2">
                         <label class="form-label">Exam Title</label>
                             <input type="text" class="form-control" name="exam_title"  value="{{$exam_details->exam_title}}" />
                         
                     </div>
                     <div class="col-xl-6 mb-2">
                         <label class="form-label">Start Date</label>
                             <input type="date" class="form-control" name="from_date" value="{{$exam_details->from_date}}"  />
                         
                     </div>
                     <div class="col-xl-6 mb-2">
                         <label class="form-label">Time</label>
                             <input type="time" class="form-control" name="timing"  value="{{$exam_details->timing}}" />
                         
                     </div>
                     <div class="col-xl-6 mb-2">
                         <label class="form-label">Result Publish Date</label>
                             <input type="datetime-local" class="form-control" name="result_publish_date"  value="{{$exam_details->result_publish_date}}" />
                         
                     </div>
                     <div class="col-xl-6 mb-2">
                         <label class="form-label">Time Duration</label>
                        <div class="input-group">
                            <input type="number" class="form-control" name="duration_hours" placeholder="Hours" min="0" value="{{$exam_details->duration_hours}}" required minlength="1"  maxlength="1" />
                            <span class="input-group-text">h</span>
                            <input type="number" class="form-control" name="duration_minutes" value="{{$exam_details->duration_minutes}}" placeholder="Minutes" min="0" max="59" />
                            <span class="input-group-text">m</span>
                        </div>                         
                     </div>
                                          <div class="col-xl-6 mb-2">
                         <label class="form-label">Attempt No.</label>
                             <input type="number" class="form-control" name="attempt_no" value="{{$exam_details->attempt_no}}"  />
                         
                     </div>
                                          <div class="col-xl-6 mb-2">
                         <label class="form-label">Passing Percentage</label>
                             <input type="number" class="form-control" name="passing_percentage"  value="{{$exam_details->passing_percentage}}"  />
                         
                     </div>
                                          <div class="col-xl-6 mb-2">
                                               @if($teacherlogin->affiliate_id == '2977') 
                         <label class="form-label">Course</label>
                         @else
                         <label class="form-label">Class</label>
                         @endif
                             <select class="form-select" aria-label="Default select example" name="standard">
<option selected disabled>Select</option>
  @foreach($student_class as $data)
  <option value="{{$data->class_name}}"  {{ $exam_details->standard == $data->class_name ? 'selected' : '' }}>{{$data->class_name}}</option>
 @endforeach

</select>
                         
                     </div>
                                          <div class="col-xl-6 mb-2">
                                               @if($teacherlogin->affiliate_id == '2977') 
                         <label class="form-label">Batch</label>
                         @else
                         <label class="form-label">Section</label>
                         @endif
                            <select class="form-select" aria-label="Default select example" name="section">
<option selected disabled>Select</option>
   @foreach($student_section as $data)
  <option value="{{$data->section}}"  {{$exam_details->section == $data->section ? 'selected' : '' }}>{{$data->section}}</option>
 @endforeach

</select>
                         
                     </div>
                                         
                 </div>
                 
                 <div class="row mt-2">
                     <h3>Set Questions</h3>
                     
                     <div id="">
                         <div class="">
                         
                     
                      <div class="col-xl-12 mb-2">
                         <label class="form-label" style="font-size:18px;">Import File <span><a href="https://partner.digitalclassworld.com/public/storage/csv/66d2bacc1b0ab.csv" title="Sample File CSV"><img width="25" height="25" src="https://img.icons8.com/ios-glyphs/25/export-csv.png" alt="export-csv"/></a></span></label>
                             <input type="file" class="form-control" name="file_import" accept=".csv"   />
                             
                            
                         
                     </div>
                     
                     </div>
<p class="text-center " style="margin-top:1.5rem;">Or</p>

                     </div>
                     @foreach($questions as $key=>$question)
                       <div class="col-xl-12 mb-2">
                         <label class="form-label" style="  width: -webkit-fill-available;">Question  {{$key + 1}}
                         <span style="float:right;"><a href="javascript:void(0);" class="delete_question" data-id="{{$question->id}}"><img width="30" height="30" src="https://img.icons8.com/color/30/delete-forever.png" alt="delete-forever"/></a></span>
                         <span style="float:right;"><a href="javascript:void(0);" class="edit_question" data-correct_answer="{{$question->correct_answer}}" data-option4="{{$question->option4}}" data-option3="{{$question->option3}}" data-option2="{{$question->option2}}" data-option1="{{$question->option1}}"  data-question="{{$question->question}}" data-id="{{$question->id}}"><img  src="https://img.icons8.com/material-rounded/30/edit--v1.png" alt="edit--v1"/></a></span></label>
                             <input type="text" class="form-control" value="{{$question->question}}"  />
                             
                              <div class="input-group mt-2">
                                    <span class="input-group-text">Option 1</span>
                            <input type="text" class="form-control" value="{{$question->option1}}" readonly   />
                           <span class="input-group-text">Option 2</span>
                            <input type="text" class="form-control" value="{{$question->option2}}" readonly  />
               
                           
                        </div>
                              <div class="input-group mt-2">
                      
                           
                           <span class="input-group-text">Option 3</span>
                            <input type="text" class="form-control" value="{{$question->option3}}"  readonly />
                           
                           <span class="input-group-text">Option 4</span>
                            <input type="text" class="form-control" value="{{$question->option4}}" readonly  />
                           
                        </div>
                              <div class=" mt-3">
                      
                           
                           <label class="form-label">Correct Answer</label>
                            <select class="form-select" aria-label="Default select example" disabled>
                            <option value="Option1" {{ $question->correct_answer == 'Option1' ? 'selected' : '' }}>Option 1</option>
                            <option value="Option2" {{ $question->correct_answer == 'Option2' ? 'selected' : '' }}>Option 2</option>
                            <option value="Option3" {{ $question->correct_answer == 'Option3' ? 'selected' : '' }}>Option 3</option>
                            <option value="Option4" {{ $question->correct_answer == 'Option4' ? 'selected' : '' }}>Option 4</option>
                           
                            </select>                           
                         
                           
                        </div>
                         
                     </div>
                     @endforeach
                     <h4 class="mt-2">Add More..</h4>
                     <div id="question-container">
                         <div class="question-div">
                         
                     
                      <div class="col-xl-12 mb-2">
                         <label class="form-label">Question 1</label>
                             <input type="text" class="form-control" name="question[]"  />
                             
                              <div class="input-group mt-2">
                                    <span class="input-group-text">Option 1</span>
                            <input type="text" class="form-control" name="option1[]"   />
                           <span class="input-group-text">Option 2</span>
                            <input type="text" class="form-control" name="option2[]"  />
               
                           
                        </div>
                              <div class="input-group mt-2">
                      
                           
                           <span class="input-group-text">Option 3</span>
                            <input type="text" class="form-control" name="option3[]"  />
                           
                           <span class="input-group-text">Option 4</span>
                            <input type="text" class="form-control" name="option4[]"  />
                           
                        </div>
                              <div class=" mt-3">
                      
                           
                           <label class="form-label">Correct Answer</label>
                            <select class="form-select" aria-label="Default select example" name="correct_answer[]">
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
                    <button class="mt-2 mb-2 btn btn-sm btn-success add-questions" type="button" style="margin-right: 8px; border-radius: 50%;float: right;font-size: 25px;height: 35px;">+</button>

                 </div>
                 </div>
                 
                 <div class="row ms-1 mt-2">
                     
                     <button class="btn btn-primary" id="add_exam_button" style="width:auto;">Submit</button>
                 </div>
                 </form>
                 
             </div>
         </div>
         
      


      
    </div>
  </div>
    
    </div>
    
   <!-- Modal -->
</body>
</div>

<!--// Delete Modal-->

<div class="modal fade" id="DeleteModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Question</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <form id="delete_form">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Are sure to delete this Question </label>
    <input type="hidden" class="form-control" name="id" id="delete_id" aria-describedby="emailHelp">
  </div>
 

  <button type="submit" class="btn btn-primary" id="delete_btn">Submit</button>
</form>
        
      </div>
    
    </div>
  </div>
</div>
<!--// Delete Modal-->

<!--// Edit Modal Modal-->

<div class="modal fade" id="EditModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Question</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <form id="edit_form">
            <input type="hidden" name="id" id="edit_id"  />
    <div class="col-xl-12 mb-2">
                         <label class="form-label" style="  width: -webkit-fill-available;">Question
                             <input type="text" class="form-control" name="question" id="question"  />
                             
                              <div class="input-group mt-2">
                                    <span class="input-group-text">Option 1</span>
                            <input type="text" class="form-control" name="option1"  id="option1"  />
                           <span class="input-group-text">Option 2</span>
                            <input type="text" class="form-control"  name="option2"  id="option2"  />
               
                           
                        </div>
                              <div class="input-group mt-2">
                      
                           
                           <span class="input-group-text">Option 3</span>
                            <input type="text" class="form-control"   name="option3"  id="option3" />
                           
                           <span class="input-group-text">Option 4</span>
                            <input type="text" class="form-control" name="option4"  id="option4"  />
                           
                        </div>
                              <div class=" mt-3">
                      
                           
                           <label class="form-label">Correct Answer</label>
                            <select class="form-select" aria-label="Default select example" name="correct_answer" id="correct_answer">
                            <option value="Option1" >Option 1</option>
                            <option value="Option2">Option 2</option>
                            <option value="Option3">Option 3</option>
                            <option value="Option4">Option 4</option>
                           
                            </select>                           
                         
                           
                        </div>
                         
                     </div>
 

  <button type="submit" class="btn btn-primary" id="edit_btn">Submit</button>
</form>
        
      </div>
    
    </div>
  </div>
</div>
<!--// Delete Modal-->
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   
<script>
    
      // Add Curriculum
  
     let subjectCounter = '1'; // Initialize counter as 'a'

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
  // Increment subjectCounter
  subjectCounter = nextAlphabetic(subjectCounter);

  // Create new subject div
  const newQuestion = document.createElement('div');
  newQuestion.classList.add('question-div');
  newQuestion.innerHTML = `
    <div class="question-div mt-2">
                     
                      <div class="col-xl-12 mb-2">
                              <button class="btn btn-sm btn-danger mb-2 remove-questions" type="button" style="   margin-right: 8px;   border-radius: 50%;float: right;font-size: 30px;height: 35px;">-</button>

                         <label class="form-label">Question ${subjectCounter}</label>
                             <input type="text" class="form-control" name="question[]"  />
                             
                              <div class="input-group mt-2">
                                    <span class="input-group-text">Option 1</span>
                            <input type="text" class="form-control" name="option1[]"   />
                           <span class="input-group-text">Option 2</span>
                            <input type="text" class="form-control" name="option2[]"  />
               
                           
                        </div>
                              <div class="input-group mt-2">
                      
                           
                           <span class="input-group-text">Option 3</span>
                            <input type="text" class="form-control" name="option3[]"  />
                           
                           <span class="input-group-text">Option 4</span>
                            <input type="text" class="form-control" name="option4[]"  />
                           
                        </div>
                              <div class=" mt-3">
                      
                           
                           <label class="form-label">Correct Answer</label>
                            <select class="form-select" aria-label="Default select example" name="correct_answer[]">
                            <option value="Option1">Option 1</option>
                            <option value="Option2">Option 2</option>
                            <option value="Option3">Option 3</option>
                            <option value="Option4">Option 4</option>
                           
                            </select>                           
                         
                           
                        </div>
                         
                     </div>
                     
                     </div>

  `;
  
  // Append newSubject to subject-container
  document.getElementById('question-container').appendChild(newQuestion);
}

// Function to remove a subject
function removeQuestions(event) {
  const subject = event.target.closest('.question-div');
  subject.remove();
}

// Function to get the next alphabetic character
function nextAlphabetic(char) {
  if (char === 'z') return 'a'; // Reset to 'a' when 'z' is reached
  return String.fromCharCode(char.charCodeAt(0) + 1); // Increment to next alphabetic character
}

// Add Exam
 $('#add_exam_form').submit(function(e) {
        $("#add_exam_button").prop('disabled', true);
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('edit_online_exam')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            swal("Exam Updated Successfully", "", "success", {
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


    
    // Delete 
    
       $('.delete_question').on('click', function() {
        var id = $(this).data('id');
        
        $('#delete_id').val(id);
        
        
        $('#DeleteModal').modal('show');
       
    

    });
    
    // Edit Question 
    
       $('.edit_question').on('click', function() {
        var id = $(this).data('id');
        var question = $(this).data('question');
        var option1 = $(this).data('option1');
        var option2 = $(this).data('option2');
        var option3 = $(this).data('option3');
        var option4 = $(this).data('option4');
        var correct_answer = $(this).data('correct_answer');
        
        $('#edit_id').val(id);
        $('#question').val(question);
        $('#option1').val(option1);
        $('#option2').val(option2);
        $('#option3').val(option3);
        $('#option4').val(option4);
        $('#correct_answer').val(correct_answer);
        
        
        $('#EditModal').modal('show');
       
    

    });

 $('#delete_form').submit(function(e) {
        $("#delete_btn").prop('disabled', true);
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('delete_quiz_question')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            swal("Question Deleted Successfully", "", "success").then(() => {
            location.reload();
            });
            $("#delete_btn").prop('disabled', false);
            $('#DeleteModal').modal('hide');
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "error");
            $("#delete_btn").prop('disabled', false);
          }
        });
      });
      
 $('#edit_form').submit(function(e) {
        $("#edit_btn").prop('disabled', true);
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('edit_quiz_question')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
           swal("Question Updated Successfully", "", "success").then(() => {
    location.reload();
});

            $("#edit_btn").prop('disabled', false);
            $('#EditModal').modal('hide');
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "error");
            $("#edit_btn").prop('disabled', false);
          }
        });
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
window.location = "{{ url('staff/login')}}";
</script>
@endif