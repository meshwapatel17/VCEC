@if(Session::get('admin_login')) 
@foreach(session()->get('admin_login') as $adminlogin) 
@extends('Admin.layouts.testmaster') @section('testcontent') 
@php 
$fee_details=DB::table('app_program_affiliate_fee') 
->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_fee.student_id') 
->select('app_program_affiliate_fee.*','app_program_enquiries.name','app_program_enquiries.roll_no','app_program_enquiries.admission_no') 
->where('app_program_affiliate_fee.affiliate_id',$adminlogin->id)
->orderBy('id', 'desc')->get();
$mark_details=DB::table('app_program_new_student_marks') 
->join('app_program_enquiries','app_program_enquiries.id','app_program_new_student_marks.student_id') 
->select('app_program_new_student_marks.*','app_program_enquiries.name','app_program_enquiries.roll_no','app_program_enquiries.admission_no','app_program_enquiries.section','app_program_enquiries.standard') 
->where('app_program_new_student_marks.affiliate_id',$adminlogin->id)
->where('app_program_enquiries.course_status', 0)
->where('app_program_enquiries.delete_status', 0)
->orderBy('id', 'desc')->get(); 


$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first(); 
$all_student = DB::table('app_program_enquiries')
->where('is_admission','=','1') 
->where('app_program_enquiries.course_status', 0)
->where('app_program_enquiries.delete_status', 0)
->where('admission_status','=','1')
->where('affiliate_id',$adminlogin->id)
->get(); 


 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
$marksheet_format = DB::table('partner_marksheet_formats')->where('affiliate_id',$adminlogin->id)->first();
@endphp
<style>
 @media only screen and (max-width: 600px) {
  .main_heading{
        display:none;
    }
}
  @media only screen and (max-width: 768px) {
    .dt-button {
      display: none !important;
    }
  }

  @media only screen and (min-width: 768px) {
    .mobile_excel {
      display: none !important;
    }
  }

  .container {
    padding: unset !important;
  }

  .dt-button {
    float: right;
  }

  .buttons-html5 {
    background: unset;
    border: unset;
  }

  .dataTables_filter {
    margin-bottom: 15px;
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
          
        <section>
          <div class="card shadow mb-4" style=" 
           padding:20px;;">
            <h3 class="mt-2">
              <b style="font-size:18px;">Upload Format</b>
            </h3>
            <form method="post" id="add_marksheet_format"> 
            @csrf 
            <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
              <fieldset>
                <div class="row">
                    
                  <div class="col-sm-6">
                    <div class="mb-1">
                      <label class="form-label" for=""> Upload Format</label> <span>[1587X2245 Px]</span><br>
                      <input type="file" class="form-control"  name="marksheet_format"  />
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="mb-1">
                      <label class="form-label" for=""> Sample Format</label><br>
                      <a href="{{$marksheet_format->marksheet_format ?? '/storage/marksheet_format/6926f4f6e4e26.png'}}"  target="_blank" title="Click to Open" >
                      
                      <img src="{{$marksheet_format->marksheet_format ?? ''}}"  style="height:140px;width:80px;"    />
                          
                      </a>
                      
                      <p><span style="font-weight:bold;">Notes :</span> <span>For Better view download above format place your logo, background logo and address</span></p>
                      
                    </div>
                  </div>
                  
                  
                </div>
               
               
                <button type="submit" class="btn btn-primary" id="btn_marksheet" >Submit</button>
              </fieldset>
            </form>
          </div>
          <div class="card shadow mb-4" style=" 
           padding:20px;;">
            <h3 class="mt-2">
              <b style="font-size:18px;">Add Marks</b>
            </h3>
            <form method="post" id="add_mark_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
              <fieldset>
                <div class="row">
                  <div class="col-sm-12">
                    <div class="mb-3">
                      <label class="form-label" for=""> Select Student</label>
                      <select class="form-control" aria-label="Default select example" name="student_id" id="selected_option"  style="height: 45px;"> 
                      @foreach( $all_student as $data) 
                      <option value="{{$data->id}}">{{$data->name}} - {{$data->standard}}({{$data->section}})</option>
                      @endforeach
                      </select>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-sm-6">
                    <div class="mb-3">
                      <label class="form-label" for="">Board Name or School Name</label>
                      <input class="form-control " name="board_name" type="text" required>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="mb-3">
                      <label class="form-label" for="">Examination Name </label>
                      <input class="form-control" name="examination_name" type="text" required>
                    </div>
                  </div>
                    @if($adminlogin->id == '2550')
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for="">Student Reg. No.  </label>
                        <input class="form-control" name="student_reg" type="number" required   >
                      </div>
                    </div>
                    @endif
                </div>
                <div class="row">
                 <div id="subject-wrapper">
  <!-- Subject Row Template -->
  <div class="row subject-row">
    <div class="col-sm-4">
      <div class="mb-3">
        <label class="form-label">Subject</label>
        <input class="form-control" name="subject[]" type="text" required>
      </div>
    </div>
    <div class="col-sm-3">
      <div class="mb-3">
        <label class="form-label">Total Mark</label>
        <input class="form-control" name="totalmark[]" type="number" required>
      </div>
    </div>
    <div class="col-sm-3">
      <div class="mb-3">
        <label class="form-label">Obtained Mark</label>
        <input class="form-control" name="obtainmark[]" type="number" required>
      </div>
    </div>
    <div class="col-sm-2 d-flex align-items-center">
      <button type="button" class="btn btn-danger remove-subject mt-2">Remove</button>
    </div>
  </div>
</div>



                </div>
               
                <button type="submit" class="btn btn-primary" id="btn_fee" >Submit</button>
              </fieldset>
            </form>
            
            <hr>
             <div class="card-header py-3">
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                    <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'add_marks']) }}">
                      <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1" />
                    </a>
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Action</th>
                        <th>Roll No</th>
                        <th>Student Name</th>
                        <th>Generate Marksheet</th>
                      </tr>
                    </thead>
                    <tbody> @foreach($mark_details as $key=>$data) <tr>
                        <td>{{$key +1}}</td>
                        <td class="d-flex" style="gap:5px;">
                          <a href="javascript:void(0);" data-id="{{$data->id}}"  data-board_name="{{$data->board_name}}" data-examination_name="{{$data->examination_name}}" data-student_id="{{$data->student_id}}" data-name="{{$data->name}}"  data-standard="{{$data->standard}}" data-section="{{$data->section}}" class="edit">
                            <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                          </a>
                          <a href="javascript:void(0);" data-id="{{$data->id}}" class="delete">
                            <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                          </a>
                        </td>
                        <td>{{$data->roll_no}}</td>
                        <td>{{$data->name}}</td>
                        <td class="text-center">
                          <form action="{{url('digitalclass/new/download-marksheet')}}" method="GET">
                            <input type="hidden" name="marks_id" value="{{$data->id}}" />
                            <input type="hidden" name="student_id" value="{{$data->student_id}}" />
                            <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                            <button type="submit" class="btn btn-sm btn-info receipet" id="receipet" style="">Download Marksheet</button>
                          </form>
                        </td>
                      </tr> @endforeach </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
       
          <!--Edit Modal-->
          <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                              <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Marks  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
                <div class="modal-body">
                  <div class="contact-cotant">
                    <div class="contact_form">
                      <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                        <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
                        <input type="hidden" name="student_id" id="student_id">
                        <fieldset>
                          <div class="row">
                            <div class="col-sm-12">
                              <div class="mb-3">
                                <label class="form-label" for="">Select Student </label>
                                <p style="display: block;
    width: 100%;
    height: calc(1.5em + 0.75rem + 2px);
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.5;
    color: #6e707e;
    background-color: #eaecf4;
    background-clip: padding-box;
    border: 1px solid #d1d3e2;
    border-radius: 0.35rem;
    transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
">
                                  <span id="name"></span>- <span id="standard"></span>( <span id="section"></span>)
                                </p>
                              </div>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Board Name or School Name</label>
                                <input class="form-control " name="board_name" id="board_name" type="text" required>
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Examination Name </label>
                                <input class="form-control" name="examination_name" id="examination_name" type="text" required>
                              </div>
                            </div>
                          </div>
                         
                      
                          <button type="submit" class="btn btn-primary" id="btn_fee" >Submit</button>
                        </fieldset>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!--Edit Modal-->
          <!--Delete Modal-->
          <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
              <div class="modal-content">
                                        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
                <form method="POST" id="delete_yes">
                  <div class="modal-body"> @csrf <input type="hidden" name="id" id="deleted_id" value="" />
                    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
                    <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
                  </div>
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="remove" >Done</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <!--Delete Modal-->
        </section> 
        
       
          <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
                  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
          
          <script>
          
          
         
  document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('subject-wrapper');
    const maxSubjects = 20;

    // Create and add "Add More" button
    const addBtn = document.createElement('button');
    addBtn.type = 'button';
    addBtn.className = 'btn btn-success  mb-3 w-auto';
    addBtn.textContent = 'Add More';
    addBtn.style.marginLeft = '12px';
    wrapper.parentNode.insertBefore(addBtn, wrapper.nextSibling);

    addBtn.addEventListener('click', () => {
      const currentCount = wrapper.querySelectorAll('.subject-row').length;
      if (currentCount >= maxSubjects) {
        alert('Maximum 20 subjects allowed.');
        return;
      }

      const newRow = wrapper.querySelector('.subject-row').cloneNode(true);
      newRow.querySelectorAll('input').forEach(input => input.value = '');
      wrapper.appendChild(newRow);
    });

    wrapper.addEventListener('click', function (e) {
      if (e.target.classList.contains('remove-subject')) {
        const rows = wrapper.querySelectorAll('.subject-row');
        if (rows.length > 1) {
          e.target.closest('.subject-row').remove();
        } else {
          alert('At least one subject is required.');
        }
      }
    });
  });


          // ADD Fee
          $(document).ready(function() {
            $("#selected_option").select2();
          });
          $('#add_mark_form').submit(function(e) {
            $("#btn_fee").prop('disabled', true);
            $(".spinner-border-sm").css("display", "inline-block");
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
              type: "POST",
              url: "{{url('add_student_new_marks')}}",
              data: formData,
              processData: false,
              contentType: false,
              dataType: 'json',
              encode: true,
              success: function(data) {
                swal("Marks  Added  Successfully", "", "success", {
                  button: "OK",
                }).then((value) => {
                  location.reload();
                });
                $("#btn_fee").prop('disabled', false);
              },
              error: function(errResponse) {
                swal("Somthing Went Wrong!", "Fee not Submited", "error");
                $("#btn_fee").prop('disabled', false);
              }
            });
          });
          // Update Call Logs
          $('.edit').on('click', function(e) {
            var id = $(this).attr("data-id");
            var student_id = $(this).attr("data-student_id");
            var name = $(this).attr("data-name");
            var roll_no = $(this).attr("data-roll_no");
            var standard = $(this).attr("data-standard");
            var board_name = $(this).attr("data-board_name");
            var examination_name = $(this).attr("data-examination_name");
            var section = $(this).attr("data-section");
            var subject1 = $(this).attr("data-subject1");
            var subject2 = $(this).attr("data-subject2");
            var subject3 = $(this).attr("data-subject3");
            var subject4 = $(this).attr("data-subject4");
            var subject5 = $(this).attr("data-subject5");
            var subject6 = $(this).attr("data-subject6");
            var obmark1 = $(this).attr("data-obmark1");
            var obmark2 = $(this).attr("data-obmark2");
            var obmark3 = $(this).attr("data-obmark3");
            var obmark4 = $(this).attr("data-obmark4");
            var obmark5 = $(this).attr("data-obmark5");
            var obmark6 = $(this).attr("data-obmark6");
            var practical1 = $(this).attr("data-practical1");
            var practical2 = $(this).attr("data-practical2");
            var practical3 = $(this).attr("data-practical3");
            var practical4 = $(this).attr("data-practical4");
            var practical5 = $(this).attr("data-practical5");
            var practical6 = $(this).attr("data-practical6");
            $('#id').val(id);
            $('#student_id').val(student_id);
            $('#name').text(name);
            $('#standard').text(standard);
            $('#section').text(section);
            $('#board_name').val(board_name);
            $('#examination_name').val(examination_name);
            $('#subject1').val(subject1);
            $('#subject2').val(subject2);
            $('#subject3').val(subject3);
            $('#subject4').val(subject4);
            $('#subject5').val(subject5);
            $('#subject6').val(subject6);
            $('#obmark1').val(obmark1);
            $('#obmark2').val(obmark2);
            $('#obmark3').val(obmark3);
            $('#obmark4').val(obmark4);
            $('#obmark5').val(obmark5);
            $('#obmark6').val(obmark6);
            $('#practical1').val(practical1);
            $('#practical2').val(practical2);
            $('#practical3').val(practical3);
            $('#practical4').val(practical4);
            $('#practical5').val(practical5);
            $('#practical6').val(practical6);
            $('#edit_modal').modal('show');
          });
          $('#edit_form').submit(function(e) {
            $("#btn_contact").prop('disabled', true);
            $(".spinner-border-sm").css("display", "inline-block");
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
              type: "POST",
              url: "{{url('edit_new_marks')}}",
              data: formData,
              processData: false,
              contentType: false,
              dataType: 'json',
              encode: true,
              success: function(data) {
                $('#edit_modal').modal('hide');
                swal("Mark   Updated  Successfully", "", "success", {
                  button: "OK",
                }).then((value) => {
                  location.reload();
                });
                $("#btn_contact").prop('disabled', false);
              },
              error: function(errResponse) {
                swal("Somthing Went Wrong!", "", "error");
                $("#btn_contact").prop('disabled', false);
              }
            });
          });
          $('.delete').on('click', function(e) {
            var id = $(this).attr("data-id");
            $('#deleted_id').val(id);
            $('#deleteModal').modal('show');
          });
          // Delete Yes 
          $('#delete_yes').submit(function(e) {
            $("#remove").prop('disabled', true);
            $(".spinner-border-sm").css("display", "inline-block");
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
              type: "POST",
              url: "{{url('delete_new_marks')}}",
              data: formData,
              processData: false,
              contentType: false,
              dataType: 'json',
              encode: true,
              success: function(data) {
                $('#deleteModal').modal('hide');
                swal("Data Deleted  Successfully", "", "success", {
                  button: "OK",
                }).then((value) => {
                  location.reload();
                });
                $("#remove").prop('disabled', false);
              },
              error: function(errResponse) {
                swal("Somthing Went Wrong!", "Data not deleted ", "error");
                $("#remove").prop('disabled', false);
              }
            });
          });
          
          // Add Marksheet format
          $('#add_marksheet_format').submit(function(e) {
            $("#btn_marksheet").prop('disabled', true);
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
              type: "POST",
              url: "{{url('upload_marksheet_format')}}",
              data: formData,
              processData: false,
              contentType: false,
              dataType: 'json',
              encode: true,
              success: function(data) {
                $('#deleteModal').modal('hide');
                swal("Format Uploaded Successfully", "", "success", {
                  button: "OK",
                }).then((value) => {
                  location.reload();
                });
                $("#btn_marksheet").prop('disabled', false);
              },
              error: function(errResponse) {
                swal("Somthing Went Wrong!", "Data not deleted ", "error");
                $("#btn_marksheet").prop('disabled', false);
              }
            });
          });
          
          
   

        </script></body>
    </div>
    <!-- / Content --><div class="content-backdrop fade"></div>
  </div>
  <!-- Content wrapper -->
</div> @endsection @endforeach @else <script>
  window.location = "{{ url('admin/login')}}";
</script> @endif