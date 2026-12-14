@if(Session::get('student_login'))
@foreach(session()->get('student_login') as $student_login)
@extends('Admin.student.master') 
@section('testcontent')
@php 
$student_class = DB::table('app_program_student_class')->where('affiliate_id',$student_login->affiliate_id)->get();
$student_section = DB::table('app_program_student_section')->where('affiliate_id',$student_login->affiliate_id)->get();
$student_category= DB::table('app_program_affiliate_student_category')->where('affiliate_id',$student_login->affiliate_id)->get();


 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); 
    $ongoingSeconds = $currentDateTime->format('s'); 
    
  $firstLetter = strtoupper(substr($student_login->name, 0, 1));

$present_student =DB::table('app_program_present_student')
           ->join('app_program_enquiries','app_program_enquiries.id','app_program_present_student.student_id')
           ->select('app_program_present_student.*','app_program_enquiries.*')
->where('app_program_present_student.affiliate_id',$student_login->affiliate_id)

->where('app_program_enquiries.upgrade_status','=','0')
->where('app_program_present_student.attendance_value','=','Present')
->whereDate('app_program_present_student.attendance_date',$currentDateTime)->count();


$absent_student =DB::table('app_program_present_student')
           ->join('app_program_enquiries','app_program_enquiries.id','app_program_present_student.student_id')
           ->select('app_program_present_student.*','app_program_enquiries.*')
->where('app_program_present_student.affiliate_id',$student_login->affiliate_id)

->where('app_program_enquiries.upgrade_status','=','0')
->where('app_program_present_student.attendance_value','=','Absent')
->whereDate('app_program_present_student.attendance_date',$currentDateTime)->count();


$late_student =DB::table('app_program_present_student')
           ->join('app_program_enquiries','app_program_enquiries.id','app_program_present_student.student_id')
           ->select('app_program_present_student.*','app_program_enquiries.*')
->where('app_program_present_student.affiliate_id',$student_login->affiliate_id)

->where('app_program_enquiries.upgrade_status','=','0')
->where('app_program_present_student.attendance_value','=','Late')
->whereDate('app_program_present_student.attendance_date',$currentDateTime)->count();


$halfday_student =DB::table('app_program_present_student')
           ->join('app_program_enquiries','app_program_enquiries.id','app_program_present_student.student_id')
           ->select('app_program_present_student.*','app_program_enquiries.*')
->where('app_program_present_student.affiliate_id',$student_login->affiliate_id)
->where('app_program_enquiries.upgrade_status','=','0')
->where('app_program_present_student.attendance_value','=','Half Day')
->whereDate('app_program_present_student.attendance_date',$currentDateTime)->count();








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
<input type="hidden" id="affiliate_id" value="{{$student_login->affiliate_id}}"/>
 <div class="layout-page">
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
       
              @if(!empty($plan))
              
              @if($plan->package == 'Premium')
   
@else
    <li>
        <a href="javascript:void(0);" 
           style="background-color: #696cff; color: #fff; font-size:16px;" 
           class="btn common_modal_btn">
            Upgrade Plan ðŸš€
        </a>
    </li>
@endif

                
              @else
            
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
    <div class="container-xxl flex-grow-1 container-p-y">
      
      <div class="row ">
       
 

        <!-- DataTales Example -->
        <div class="card shadow mb-4 mt-2">
          <div class="card-header py-3">
            <h3 class="mt-2 d-flex">
              <b style="font-size:18px;margin-top:10px;" >Total Attendance</b>&ensp;<span style="margin-top: 14px;font-size: 15px;">(<span >{{count($response)}}</span>)</span>&ensp;
                            

            </h3>
           
          
          </div>

          <div class="card-body">
                      <input type="text" class="mb-2 form-control search_contact " placeholder="Search Contact" pattern="\d*" title="Please enter only contact" />

            <div class="table-responsive">
              <table class="table table-bordered" id="mystudentTable" width="100%" cellspacing="0">
                <thead>
                  <tr>

    
                                         <th style="white-space: pre !important;text-align: center;">Sr No. </th>
                                         <th style="white-space: pre !important;text-align: center;">Employee Code</th>
                                          <th style="white-space: pre !important;text-align: center;"> Time & Status </th>
                                        
                                       
                                      
                   


                  </tr>
                </thead>
                <tbody>
                 @foreach($response as $key=>$res)
                 <tr>
                     
                     <td>{{$key + 1}}</td>
                     <td>{{ $res['EmployeeCode'] }}</td>
                     <td>{{$res['LogDate']}} - <span class="btn-sm btn-primary btn">{{$res['PunchDirection']}}</span></td>
                     
                 </tr>
                 @endforeach
                </tbody>
              </table>
           

            </div>
  

          </div>
        </div>
      </div>
      <!-- Examples -->
    </div>
    <!-- / Content -->
    <!-- Footer -->
  
    <!-- / Footer -->
    <div class="content-backdrop fade"></div>
  </div>
          <!-- Content wrapper -->
        </div>
        
        <!-- Modal -->
  
              <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
    

<script>


var page = 1;
var currentPage = 1;
var pageSize = 15;
var totalRecords =0;
var tbody = $('#mystudentTable tbody');
var searchKeyword = '';

  
  const ListSelect = document.getElementById('dropdown');
  $(document).ready(function() {
      

     
        
          $("#GetData").click(function() {
            affiliate_id = $("#affiliate_id").val();
           standard= $("#standard").val();
            section= $("#section").val();
            category= $("#category").val();
            
         
           
         fetchData(currentPage,'', standard,section,category);
      
     
    });

    

         $('.search_contact').keyup(function() {
       var searchKeyword = $(this).val(); 
       if (searchKeyword.length >= 3) {
           currentPage = 1;
           fetchData(currentPage, searchKeyword); 
           
       }else{
       fetchData(currentPage);
       
       }
       
   });
   
    
 
  });



 











    
    
     function fetchData() {
         

        $.ajax({
    url: "http://122.173.113.186:82/api/v2/WebAPI/GetDeviceLogs?APIKey=432118032531&FromDate=2025-03-01&ToDate=2025-03-31",
    dataType: "jsonp",
    success: function(data) {
        console.log(data);
    },
    error: function(err) {
        console.error("JSONP Error:", err);
    }
});



       
     }

  function updatePagination(currentPage, totalRecords) {
        var totalPages = Math.ceil(totalRecords / pageSize);
        var pageNumbersContainer = $('#page-numbers');
        pageNumbersContainer.empty();

        // Add page numbers
        for (var i = 1; i <= totalPages; i++) {
            var pageNumberBtn = $('<button>', {
                text: i,
                class: 'page-number ' + (i === currentPage ? 'active' : ''),
                click: (function(page) {
                    return function() {
                        currentPage = page;
                        fetchData(page);
                    };
                })(i)
            });
            pageNumbersContainer.append(pageNumberBtn);
        }

        $('#page-info').text(`Page ${currentPage} of ${totalPages}`);
        $('#prev').prop('disabled', currentPage <= 1);
        $('#next').prop('disabled', currentPage >= totalPages);
    }

    $('#prev').on('click', function() {
        if (currentPage > 1) {
            currentPage--;
            fetchData(currentPage);
        }
    });

    $('#next').on('click', function() {
        currentPage++;
        fetchData(currentPage);
    });

    // Fetch initial data
    fetchData(currentPage);

  
</script> 

@endsection
 @endforeach
@else
 <script>
window.location = "{{ url('student/login')}}";
</script> @endif