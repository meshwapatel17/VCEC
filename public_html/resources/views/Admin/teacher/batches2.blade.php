@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php 


 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));


$student_class = DB::table('app_program_student_class')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
$staff = DB::table('app_program_admin_teacher')->where('affiliate_id',$teacherlogin->affiliate_id)->get();

@endphp
<style>



         .custom-switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 30px;
  }
  
  .custom-switch input { 
    opacity: 0;
    width: 0;
    height: 0;
  }
  
  .custom-switch-indicator {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: red;
    -webkit-transition: .4s;
    transition: .4s;
  }
  
  .custom-switch-indicator:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 0px;
    bottom: 5px;
    background-color: white;
    -webkit-transition: .4s;
    transition: .4s;
  }
  
  input:checked + .custom-switch-indicator {
    background-color: #1cc88a;
  }
  
  
  
  input:checked + .custom-switch-indicator:before {
    -webkit-transform: translateX(26px);
    -ms-transform: translateX(26px);
    transform: translateX(26px);
  }
  
  /* Rounded sliders */
  .custom-switch-indicator {
    border-radius: 34px;
  }
  
  .custom-switch-indicator:before {
    border-radius: 50%;
  }
  
</style>


 <div class="layout-page">
          <!-- Navbar -->

        
          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
           
           <input type="hidden" id="staff_id"  value="{{$teacherlogin->id}}"  />
   <body> 
    <section class="main" style="">
      <!-- Begin Page Content -->
    

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
                               <div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
                                     <h5>Select Criteria</h5>
                                     <div class="row">
                                                                           
                                             <div class="col-lg-4 mt-2">
                  <label   class="form-label">Class</label>
<select class="form-control"  id="income_head_search" aria-label="Default select example">
                               <option selected disabled>Select</option>
                                  @foreach($student_class as $data)
  <option value="{{$data->class_name}}">{{$data->class_name}}</option>
 @endforeach
                               
                               </select>
              </div>
                                     


                                         <div class="col-lg-4 mt-2">
<label class="form-label"> From Date</label>
<input type="date" class="form-control"  id="enquiryFromDate" />

                                         </div>
                                         <div class="col-lg-4 mt-2">
<label class="form-label"> To Date</label>
<input type="date" class="form-control" id="enquiryToDate"   />

                                         </div>
                                         
                                      
                                         

                                         <div class="col-lg-12">
                                            <div class="d-flex mt-2" style="  justify-content: end;">
                                                 <button class="btn  btn-danger me-3" id="resetButton" >Reset</button>
                                                 <button class="btn " id="searchButton" style="background:#000000;color:#ffffff;" >Search</button>
                                                 
                                             </div>
                                             
                                         </div>
                                     </div>
                                 </div>

          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;">Batches </b>

            </h3>
            <div class="row">
                <div class="col-lg-6">
                                                                                   <input type="text"  class="form-control mb-2 search_data" placeholder="Search Data...."   /> 
  
                </div>
                <!--<div class="col-lg-6">-->
                <!--                         <a href="javascript:void(0);" style="  width: max-content;" class="me-2" id="exportButtonExcel"><img width="30" height="30" src="https://img.icons8.com/color/30/export-excel.png" alt="ms-excel"/></a>-->
                <!--                            <a href="javascript:void(0);" class="mt-5" id="exportButtonPdf"><img width="30" height="30" src="https://img.icons8.com/color/30/export-pdf.png" alt="ms-excel"/></a>-->

                <!--</div>-->
            </div>
                                             

          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable_enq" width="100%" cellspacing="0">
             
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>View Attendance</th>
                    
                    <th>Student</th>
                    <th>Batch Name</th>
                    <th>Class</th>
                   
                    <th>Status</th>
                    <th>Date</th>
                  </tr>
                </thead>
                <tbody>
                    
                     </tbody>
              </table>
                             <nav class="mt-2">
        <ul id="pagination" class="pagination" style="display: flex;
  justify-content: center;">
            <!-- Pagination links will be populated here -->
        </ul>
    </nav>
            </div>
          </div>
        </div>
      <!-- /.container-fluid -->
      <!--Edit Modal-->
      <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
          <div class="modal-content">
            <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Details </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>  
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                    <div class="row">
                     
                      <div class="form-group mb-2 col-md-12">
                        <label class="form-label">Class</label>
                        <input class="form-control" type="text"  id="standard" readonly required />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-12">
                        <label class="form-label">Batch Name</label>
                        <input class="form-control" type="text" name="batch_name" id="batch_name" required />
                        <span class="Error"></span>
                      </div>
                   
                    
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact">Submit Now</button>
                      </div>
                    </div>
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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
            <form method="POST" id="delete_yes">
              <div class="modal-body"> @csrf <input type="hidden" name="id" id="deleted_id" value="" />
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
      
      <!--Assign Modal-->
      <div class="modal fade" id="AssignModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
                          <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Assign to Staff </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
            <form method="POST" id="assign_form">
              <div class="modal-body">
                   @csrf 
                   <input type="hidden" name="id" id="assign_id" value="" />
                   
                                               <div class="col-lg-12 mt-2">
                  <label   class="form-label">Select Staff</label>
<select class="form-control"  name="staff_id" aria-label="Default select example">
                               <option selected disabled>Select</option>
                                  @foreach($staff as $data)
  <option value="{{$data->id}}">{{$data->name}}</option>
 @endforeach
                               
                               </select>
              </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary" id="assignnow">Submit</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!--Assign Modal-->
    </section> 

 <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

    <script>
            const { jsPDF } = window.jspdf;

     let currentPage = 1;
    $(document).ready(function() {
   
    var currentFilter = '';

    $('.search_data').keyup(function() {
        var searchKeyword = $(this).val();
        if (searchKeyword.length >= 3) {
            currentPage = 1;
            view_income_api(currentPage, searchKeyword);
        } else {
            view_income_api(currentPage);
        }
    });

    $('#searchButton').on('click', function() {
        var income_head_search = $('#income_head_search').val();
        var fromDate = $('#enquiryFromDate').val();
        var toDate = $('#enquiryToDate').val();
        var call_type = $('#call_type').val();
        var searchKeyword = $('.search_data').val();
    

        view_income_api(currentPage, searchKeyword, income_head_search, fromDate, toDate);
    });
    
       $('#resetButton').on('click', function() {
        $('#enquirySource').val('Source');
        $('#admissionsession').val('Select');
        $('#enquiryFromDate').val('Select');
        $('#income_head_search').val('Select');
        $('#enquiryToDate').val('Select');
        $('#class_type').val('Status');
        $('.search_data').val('');

        view_income_api(currentPage);
    });

    view_income_api(); // Initial load

  
});
  function view_income_api(page = 1, search = '', income_head_search = '', fromDate = '', toDate = '') {
        var affiliate_id = $("#affiliate_id").val();
        var staff_id = $("#staff_id").val();
        var search_data = search || $("#search_data").val();

        $.ajax({
            url: "{{ url('partner/view_admin_batch_api2') }}",
            type: 'POST',
            data: {
                affiliate_id: affiliate_id,
                staff_id: staff_id,
                search: search_data,
                page: page,
                income_head_search: income_head_search,
                from_date: fromDate,
                to_date: toDate
            },
            success: function(response) {
                var tbody = $('#myTable_enq tbody');
                var pagination = $('#pagination');

                var result = response.data;
                
                $('#total_inq').text(response.total);
                console.log(result);

                tbody.empty();
                pagination.empty();

                $.each(response.data, function(key, data) {
                let row = `
                    <tr>
                        <td>${key + 1}</td>
                      
                        <td>
                        
                          <a href="{{ url('staff/${data.id}/view/batch2/attendance') }}"   >
                          <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible--v1"/>
                            </a>
                       
                            
                        </td>
                        <td>
                        
                          <a href="{{ url('sites/${data.id}/staff/assign/studentbatches2') }}"   class="btn btn-sm btn-success" >
                          Assign
                            </a>
                            
                        </td>
                       
                         <td style="white-space:nowrap;" >${data.batch_name} [${data.id}]</td>
                        <td style="white-space:nowrap;" >${data.standard}</td>

                       <td class="text-center">
                            <label class="custom-switch">
                                <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input StatusSwitch" value="${data.id}" ${data.active_status == 1 ? 'checked' : ''}>
                                <span class="custom-switch-indicator"></span>
                            </label>
                        </td>
                        <td style="white-space:nowrap;" >${data.created_at}</td>
                     
                    </tr>
                `;
                tbody.append(row);
            });

                // Pagination links
                if (response.last_page > 1) {
                    for (let i = 1; i <= response.last_page; i++) {
                        pagination.append(`
                            <li class="page-item ${i === response.current_page ? 'active' : ''}">
                                <a class="page-link" href="javascript:void(0);" onclick="view_income_api(${i})">${i}</a>
                            </li>
                        `);
                    }
                }
                
               // Delete
                $('.delete').on('click', function(e) {
        var id = $(this).attr("data-id");
        $('#deleted_id').val(id);
        $('#deleteModal').modal('show');
      });
                $('.assign_staff_btn').on('click', function(e) {
                    
        var id = $(this).attr("data-id");
        $('#assign_id').val(id);
        $('#AssignModal').modal('show');
      });
                
                // Edit 
               $('.edit').on('click', function(e) {
        var id = $(this).attr("data-id");
      
      
        $('#id').val(id);
        $('#standard').val($(this).attr("data-standard"));
        $('#batch_name').val($(this).attr("data-batch_name"));
       
        $('#edit_modal').modal('show');
      });
      
               //  Assign Staff
                $('.assign_btn').on('click', function(e) {
                    
                var batch_id = $(this).attr("data-batch_id");
                
                
                $('#batch_id').val(batch_id);
                

                $('#AssignStudentModal').modal('show');
                });
                
                // Status Update 
                
                                $('.StatusSwitch').change(function() {
            var isChecked = $(this).is(':checked');
            var switchLabel = this.value;
            var checkedVal = isChecked ? 1 : 0;

            var formData = new FormData();
            formData.append('id', switchLabel);
            formData.append('status', checkedVal);

            $.ajax({
                type: "POST",
                url: "{{url('batch_update_status2')}}",
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                encode: true,
                success: function() {
                    swal("Status Updated Successfully", " ", "success");
                    fetchData(currentPage);
                }
            });
        });



            }
        });
    }
  
 
      




        $('.all_plan_modal').on('click', function(e) {
        $('#getpremiummodal').modal('show');
      });
         $('.ifstartup').on('click', function(e) {
        $('#getpremiummodal').modal('show');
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