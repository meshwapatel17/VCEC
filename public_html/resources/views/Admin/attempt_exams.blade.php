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
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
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
    color: #fff;font-size:16px;" class="btn  common_modal_btn">Upgrade Plan 🚀</a>
          </li>
              @else
                   <li>
                         <a href="javascript:void(0);" style="background-color: #696cff;
    color: #fff;font-size:16px;" class="btn  common_modal_btn">Upgrade Plan 🚀</a>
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
                      <a class="dropdown-item" href="/digitalclass/manage/profile">
                        <i class="bx bx-user me-2"></i>
                        <span class="align-middle">My Profile</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="/digitalclass/sitesettings">
                        <i class="bx bx-cog me-2"></i>
                        <span class="align-middle">Settings</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="/digitalclass/purchase">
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
                      <a class="dropdown-item " href="{{route('logout')}}" >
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
<body>
    <div class="card">
     

    

    
      <div class="card-header py-3">
          
         <div class="row">
             <div class="col-md-4">
                   <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Student Name </label>
    <input type="email" class="form-control" value="{{$student_details->name}}" readonly aria-describedby="emailHelp">
  </div>
          
             </div>
             <div class="col-md-4">
                          <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Class </label>
    <input type="email" class="form-control" value="{{$student_details->standard}}" readonly aria-describedby="emailHelp">
  </div>
             </div>
             <div class="col-md-4">
                          <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Section </label>
    <input type="email" class="form-control" value="{{$student_details->section}}" readonly aria-describedby="emailHelp">
  </div>
             </div>
             <div class="col-md-4">
                          <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Contact </label>
    <input type="email" class="form-control" value="{{$student_details->phone}}" readonly aria-describedby="emailHelp">
  </div>
             </div>
             <div class="col-md-4">
                          <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email  </label>
    <input type="email" class="form-control" value="{{$student_details->email}}" readonly  aria-describedby="emailHelp">
  </div>
             </div>
         </div>
         <hr>

<h3>Exam Details</h3>

        
                    <input type="text" class="form-control" id="search" placeholder="Search..." name="search">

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
            <th style="white-space: pre !important;">Exam Title</th>
            <th style="white-space: pre !important;">View Paper</th>
            <th style="white-space: pre !important;">Date</th>
            <th style="white-space: pre !important;">Timing</th>
            <th style="white-space: pre !important;">Publish Date</th>
            <th style="white-space: pre !important;">Time Duration</th>
            <th style="white-space: pre !important;">Attempt No.</th>
            <th style="white-space: pre !important;">Passing Percentage</th>
        </tr>
    </thead>
    <tbody id="">
        @foreach($exam as $key=>$data)
        <tr>
              <td>{{$key + 1}}</td>
                       
                        
                        <td style="white-space: pre !important;">{{$data->exam_title}}</td>
                        <td>
                            <button class="btn btn-sm btn-primary viewResultpaper" style="width: max-content;" type="button" data-passing_percentage="{{$data->passing_percentage}}"  data-examination_id="{{$data->examination_id}}" data-student_id="{{$data->student_id}}">
                                View Paper
                            </button>
                        </td>
                        <td style="white-space: pre !important;">{{$data->from_date}}</td>
                        <td style="white-space: pre !important;">{{$data->timing}}</td>
                        <td style="white-space: pre !important;">{{$data->result_publish_date}}</td>
                        <td style="white-space: pre !important;">{{$data->duration_hours}}:{{$data->duration_minutes}}</td>
                        <td style="white-space: pre !important;">{{$data->attempt_no}}</td>
                        <td style="white-space: pre !important;">{{$data->passing_percentage}}%</td>
        </tr>
        
        @endforeach
    </tbody>
</table>      
<div  id="pagination" class="pagination-container mt-2 mb-3" style="display:flex;justify-content:center;"></div>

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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Question Paper (<span class="total_question"></span>)</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <div class="row">
              <div class="col-md-2">
                   <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Total Question</label>
    <input type="text" class="form-control " id="total_question" style="font-size: 20px;" readonly aria-describedby="emailHelp">
  </div>
              </div>
              <div class="col-md-2">
                   <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Attempt Question</label>
    <input type="text" class="form-control" id="attempt_question" style="font-size: 20px;" readonly aria-describedby="emailHelp">
  </div>
              </div>
              <div class="col-md-2">
                   <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Correct Answer </label>
    <input type="text" class="form-control" id="correct_answer" style="font-size: 20px;" readonly aria-describedby="emailHelp">
  </div>
              </div>
              <div class="col-md-2">
                   <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">False Answer </label>
    <input type="text" class="form-control" id="false_answer" style="font-size: 20px;" readonly aria-describedby="emailHelp">
  </div>
              </div>
              <div class="col-md-2">
                   <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Percentage </label>
    <input type="text" class="form-control" id="got_percentge" style="font-size: 20px;" readonly aria-describedby="emailHelp">
  </div>
              </div>
              <div class="col-md-2">
                      <label for="exampleInputEmail1" class="form-label">Result </label>

                   <div class="mb-3" id="result_status_button">

  </div>
              </div>
 

</div>
        <div class="table-responsive">
        <table class="table table-bordered " id="myTablePaper"  cellspacing="0" role="grid">
    <thead>
        <tr role="row">
            <th scope="col">#</th>
            <th scope="col">Question</th>
            <th scope="col" style="white-space: nowrap;">Options</th>
          
            <th scope="col" style="white-space: nowrap;">Correct Answer</th>
            <th scope="col" style="white-space: nowrap;">Selected Answer</th>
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

 $(document).ready(function() {
 
 
     $('.viewResultpaper').click(function() {
                var examination_id = $(this).data('examination_id');
                var student_id = $(this).data('student_id');
                var passing_percentage = $(this).data('passing_percentage');
               
               show_paper(examination_id,student_id,passing_percentage);
            });

});

function show_paper(examination_id,student_id,passing_percentage){
    

 var formData = new FormData();
    
      formData.append('student_id', student_id);
      formData.append('examination_id', examination_id);
    
$.ajax({
type: "POST",
url: "{{url('view/student/details_result')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(reponse)
{
    
    
    
       let tbodyp = $('#myTablePaper tbody');
           
            let result = reponse.data;
            
            let total_question = result.length;
            $('.total_question').text(total_question);
            $('#total_question').val(total_question);
            $('#attempt_question').val(total_question);
        

            tbodyp.empty();
          

 let correctAnswersCount = 0; // Initialize counter

result.forEach(function(data, index) {
    let selected_answer = '';

    // Check if the selected answer is correct
    if (data.correct_answer_text == data.selected_answer) {
        selected_answer = `<button class="btn btn-success">${data.selected_answer}</button>`;
        correctAnswersCount++; // Increment the counter for correct answers
    } else {
        selected_answer = `<button class="btn btn-sm btn-danger">${data.selected_answer}</button>`;
    }

    tbodyp.append(`
        <tr>
            <td>${index + 1}</td>
            <td style="white-space: nowrap;">${data.question}</td>
            <td class="text-center">
                <div class=" d-flex" style="gap:7px;">
            
                        <p class="text-center" style="white-space: nowrap; width: -webkit-fill-available; background:#eee;padding:5px;">${data.option1}</p>
                        <p class="text-center" style="white-space: nowrap; width: -webkit-fill-available; background:#eee;padding:5px;">${data.option2}</p>
                    
                        <p class="text-center" style="white-space: nowrap; width: -webkit-fill-available; background:#eee;padding:5px;">${data.option3}</p>
                        <p class="text-center" style="white-space: nowrap; width: -webkit-fill-available; background:#eee;padding:5px;">${data.option4}</p>
        
                </div>
            </td>
            <td class="text-center">
                <button class="btn btn-sm btn-success" style="white-space: nowrap;">${data.correct_answer_text}</button>
            </td>
            <td class="text-center" style="white-space: nowrap;">
                ${selected_answer}
            </td>
        </tr>
    `);
});

// After the loop, display the total count of correct answers
            $('#correct_answer').val(correctAnswersCount);
            let false_answer = total_question - correctAnswersCount;
            $('#false_answer').val(false_answer);
            
            let got_percentage = (correctAnswersCount/total_question)*100;
            got_percentage = got_percentage.toFixed(2);
           $('#got_percentge').val(got_percentage + '%');
           
           
           if(got_percentage   >= passing_percentage){
               
               var status_button ='<button class="btn btn-success" style="  width: -webkit-fill-available;font-size: 20px;">Passed</button>';

}else{
       var status_button ='<button class="btn btn-danger" style="  width: -webkit-fill-available;font-size: 20px;">Failed</button>';
   
}
            $('#result_status_button').html(status_button);
            $('#paperModal').modal('show');

},
error: function(errResponse) {



}
});
}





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