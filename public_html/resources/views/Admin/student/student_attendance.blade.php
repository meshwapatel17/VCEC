@if(Session::get('student_login'))
@foreach(session()->get('student_login') as $student_login)
@extends('Admin.student.master') 
@section('testcontent')
@php 

 $batches = DB::table('app_program_batches')
          ->join('app_program_student_progress','app_program_student_progress.module_id','app_program_batches.module_id')
          ->select('app_program_batches.*','app_program_student_progress.student_id')
          ->where('app_program_student_progress.student_id',$student_login->id)
          ->get();
     
      $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($student_login->name, 0, 1));     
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
     
     .mobile_receipet{
         display:none;
     }
   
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
#customers {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  /* border: 0px solid #ddd; */
  padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #6c757d;
  color: white;
}

   @media only screen and (max-width: 768px) {
     
        
       
   }
   @media only screen and (min-width: 768px) {
     
          
      }
      
      .form-control-sm {
    height: 30px !important;
}

a {
    color: #5a5c69;
    text-decoration: none;
    background-color: transparent;
}
a:hover{ 
    color: #5a5c69;
    text-decoration: none;
    background-color: transparent;
}

body{
    font-size:11px;
}

.nav-link{
    font-size:15px;
}

 .form-container {
     max-width:650px;
            border: 1px solid #ddd;
            padding: 30px;
         
            background: #fff;
        }
        .form-header img {
            max-width: 100%;
        }
        .form-header, .form-footer {
            text-align: center;
        }
        .form-section {
            margin-bottom: 20px;
        }
        .signature {
            border-bottom: 1px solid #000;
            width: 150px;
        }
   
   td input{
       font-size:11px !important;
   }
   .table td{
       padding:10px !important;
   }
   
            @media only screen and (max-width: 768px) {
    
     
       
   }
        @media only screen and (min-width: 968px) {
    
        }
        
        .tab-content{
            padding:0px !important;
        }
</style>

  <div class="layout-page">
          <!-- Navbar -->
<input type="hidden" id="affiliate_id" value="{{$student_login->affiliate_id}}"/>
<input type="hidden" id="student_id" value="{{$student_login->id}}"/>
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
                  <h2 class="mt-2 main_heading"  style="font-size: 22px;
    font-weight: 300;
    color: #000000;">{{$formattedDateTime}} </h2>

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
          
          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 mt-2">
           
   <body> 
   
    <section class="main" style="">
   

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
                               <div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
                                     <h5>Select Criteria</h5>
                                     <div class="row">
                                                                           
                                             <div class="col-lg-4 mt-2">
                  <label   class="form-label">Batches</label>
<select class="form-control"  id="income_head_search" aria-label="Default select example">
                               <option selected disabled>Select</option>
                               
                               @foreach($batches as $data)
                               <option value="{{$data->id}}">{{$data->batch_name}}</option>
                               @endforeach
                              
                               </select>
              </div>
                                    
                                                          <div class="col-lg-4 mt-2">
                  <label   class="form-label">Attendance</label>
<select class="form-control"  id="attendance_value" aria-label="Default select example">
                               <option selected disabled>Select</option>
                               
                               
                               <option value="Present">Present</option>
                               <option value="Absent">Absent</option>
                            
                              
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
              <b style="font-size:18px;">Attendance Details  <span  >(<span id="total_enq"></span>)</span></b>

            </h3>
            <div class="row">
                <div class="col-lg-12">
                                                                                   <input type="text"  class="form-control mb-2 search_data" placeholder="Search Data...."   /> 
  
                </div>
                
            </div>
                                             

          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable_enq" width="100%" cellspacing="0">
                <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'income_list']) }}">
                  <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1" />
                </a>
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Batch Name</th>
                    <th>Subject Name</th>
                    <th>Attendance</th>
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
        var attendance_value = $('#attendance_value').val();
        var searchKeyword = $('.search_data').val();
    

        view_income_api(currentPage, searchKeyword, income_head_search,attendance_value, fromDate, toDate);
    });
    
    

       $('#resetButton').on('click', function() {
        $('#enquirySource').val('Source');
        $('#admissionsession').val('Select');
        $('#enquiryFromDate').val('Select');
        $('#enquiryToDate').val('Select');
        $('#income_head_search').val('Select');
        $('#class_type').val('Status');
        $('.search_data').val('');

        view_income_api(currentPage);
    });

    view_income_api(); 

  
});
  function view_income_api(page = 1, search = '', income_head_search = '',attendance_value='', fromDate = '', toDate = '') {
        var affiliate_id = $("#affiliate_id").val();
        var student_id = $("#student_id").val();
        var search_data = search || $("#search_data").val();

        $.ajax({
            url: "{{ url('partner/view_stydent_attendance_view_api') }}",
            type: 'POST',
            data: {
                affiliate_id: affiliate_id,
                student_id: student_id,
                search: search_data,
                page: page,
                income_head_search: income_head_search,
                attendance_value: attendance_value,
                from_date: fromDate,
                to_date: toDate
            },
            success: function(response) {
                var tbody = $('#myTable_enq tbody');
                var pagination = $('#pagination');

                var result = response.data;
                let attendance_value =``;
                
                $('#total_enq').text(response.total);
              

                tbody.empty();
                pagination.empty();

                $.each(response.data, function(key, data) {
                    
                     if(data.status == 'Present'){
                        
                    attendance_value = `<a href="javascript:void(0);" class="btn btn-sm btn-success  " >Present</a>`;

                    }
                    else if(data.status == 'Absent'){
                        
                        attendance_value = `<a href="javascript:void(0);" class="btn btn-sm btn-danger  " >Absent</a>`;
                        
                    }
                    else if(data.status == 'Late'){
                        
                        attendance_value = `<a href="javascript:void(0);" class="btn btn-sm btn-warning  " >Late</a>`;
                        
                    }
                    else{
                        
                        attendance_value = `<a href="javascript:void(0);" class="btn btn-sm btn-dark "  >Not Mark</a>`;
                    }
                let row = `
                    <tr>
                        <td>${key + 1}</td>
                        <td style="white-space:nowrap;" >${data.batch_name}</td>
                        <td style="white-space:nowrap;" >${data.class_name}</td>
                        <td>${attendance_value}</td>

                        <td style="white-space:nowrap;" >${data.date}</td>
                      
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

                // Edit 

            }
        });
    }
    




   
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
window.location = "{{ url('student/login')}}";
</script> @endif