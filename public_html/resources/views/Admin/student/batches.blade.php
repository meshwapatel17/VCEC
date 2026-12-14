@if(Session::get('student_login'))
@foreach(session()->get('student_login') as $studentlogin)
@extends('Admin.student.master') 
@section('testcontent')
@php 

        $teachers = DB::table('app_program_admin_teacher')->where('affiliate_id',$studentlogin->affiliate_id)->get();
        $classrooms = DB::table('app_program_class_room')->where('affiliate_id',$studentlogin->affiliate_id)->get();
$modules = DB::table('app_program_student_class')->where('affiliate_id',$studentlogin->affiliate_id)->get();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($studentlogin->name, 0, 1));

@endphp

<style>
    
             table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            white-space: nowrap;
        }
        th {
            background-color: #f4f4f4;
        }


        .pagination {
            margin-top: 20px;
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 5px;
            padding: 0;
        }
        .pagination li {
            display: inline;
        }
        .pagination a {
            padding: 8px 12px;
            border: 1px solid #ddd;
            text-decoration: none;
            color: #333;
            background-color: #fff;
            border-radius: 5px;
        }
        .pagination .active a {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }
        
        .timetable {
    width: 100%;
    border-collapse: collapse;
}

.timetable th{
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}
.timetable td {
    border: 1px solid #ddd;
    padding: 0px;
    text-align: center;
}

/* Date-based styling */



.past-class {
    background-color: #ffdddd; /* ðŸ”´ Light Red (Past) */
}
.upcoming {
    background-color: #add8e6; /* ðŸ”µ Light Blue (Upcoming) */
}
.ongoing {
    background-color: yellow !important; /* ðŸŸ¡ Yellow (Ongoing) */
}
.passed {
    background-color: #d3d3d3; /* âšª Gray (Completed) */
}

.diagonal-cell {
    position: relative;
    width: 120px;
    height: 60px;
    text-align: center;
    font-weight: bold;
    font-size: 14px;
    color: black;
    background: #f8f9fa;
    border: 1px solid #ddd;
}

.diagonal-cell::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: white;
    clip-path: polygon(0 0, 100% 0, 0 100%);
    z-index: 0;
}

.upper {
    position: absolute;
    top: 5px;
    left: 10px;
    font-size: 14px;
    z-index: 1;
}

.lower {
    position: absolute;
    bottom: 5px;
    right: 10px;
    font-size: 14px;
    z-index: 1;
    color: #007bff;
}
</style>

      <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->
<input type="hidden" id="affiliate_id" value="{{$studentlogin->affiliate_id}}"/>
<input type="hidden" id="student_id" value="{{$studentlogin->id}}"/>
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


              </ul>
            </div>
          </nav>

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
<div class="container mt-2">
    <div class="card p-2">
        
    

                        
           <div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
                                     <h5>Select Criteria</h5>
                                     <div class="row">
                                         
                                         <div class="col-lg-4 mb-2">
<label class="form-label">From Date</label>
<input type="date" class="form-control"  id="enquiryFromDate" />

                                         </div>
                                         <div class="col-lg-4 mb-2">
<label class="form-label">To Date</label>
<input type="date" class="form-control" id="enquiryToDate"   />

                                         </div>
                                        <div class="col-lg-4 mb-2">
<label class="form-label">Subject</label>
  <select  class="form-control" id="filtersubject">
      <option selected disabled>Select</option>
                @foreach($modules as $module)
                <option value="{{ $module->id }}">{{ $module->class_name }}</option>
                @endforeach
            </select>

                                         </div>
                                         <div class="col-lg-4 mb-2">
<label class="form-label">Teacher</label>
  <select  class="form-control" id="filterteacher">
      <option selected disabled>Select</option>
               @foreach($teachers as $teacher)
                <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                @endforeach
            </select>

                                         </div>
                                         
                                         <div class="col-lg-4 mb-2">
<label class="form-label">Class Room</label>
  <select  class="form-control" id="filterclassroom">
      <option selected disabled>Select</option>
               @foreach($classrooms as $classroom)
                <option value="{{ $classroom->id }}">{{ $classroom->room_no }}</option>
                @endforeach
            </select>

                                         </div>
                                         
                                         <div class="col-lg-4 mb-2">
<label class="form-label">Start Time</label>
<input type="time" class="form-control" id="filterStartTime"   />

</div>
                                         <div class="col-lg-4 mb-2">
<label class="form-label">End Time</label>
<input type="time" class="form-control" id="filterEndTime"   />

</div>
                                         
                                         <div class="col-lg-4 mb-2">
                                             
                                                <div class="d-flex mt-4" style="  justify-content: start;">
                                                 <button class="btn  btn-success me-2" id="searchButton" >Search</button>
                                                 <button class="btn  btn-danger me-3" id="resetButton" >Reset</button>

                                             </div>
                                         </div>
                                         
                                         <div class="col-lg12">
                                          
                                             
                                         </div>
                                     </div>
                                 </div>
                        <div class="card-header py-3">
                                          <h3 class="mt-2" ><b style="font-size:18px;"> Batch List  (<span id="total_inq">0</span>)</b>
                                          


    
    </h3> 
                        </div>
                        <div class="card-body">
                             <div class="row d-flex mb-2">
                                 
                                    <div class="col-lg-12">
                                       <input type="text"  class="form-control mb-2 search_data" placeholder="Search Data...."   />  
                                    </div>
             
                                   
                                </div>
                                <h5 class="mb-0">Time Table</h5>
 <div class="table-responsive">
                               
               <div id="timetable"></div>
    <ul id="pagination" class="pagination"></ul>   
       
                            </div>
                            </div>
                    


</div>
</div>

</div>
</div>

<!-- Modal -->


      <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

    
<script>
    
         $('.add_btn').on('click', function(e) {
            
                    $('#Addmodal').modal('show');
               
            });
            
            
            // Add Form
            



$(document).ready(function() {
    var currentPage = 1;
    var currentFilter = '';

    $('.search_data').keyup(function() {
         searchKeyword = $(this).val();
        if (searchKeyword.length >= 3) {
            currentPage = 1;
            view_batches_api(currentPage, searchKeyword);
        } else {
            view_batches_api(currentPage);
        }
    });

    $('#searchButton').on('click', function() {
        
         fromDate = $('#enquiryFromDate').val();
         toDate = $('#enquiryToDate').val();
         filtersubject = $('#filtersubject').val();
         filterteacher = $('#filterteacher').val();
         filterclassroom = $('#filterclassroom').val();
         filterStartTime = $('#filterStartTime').val();
         filterEndTime = $('#filterEndTime').val();
         searchKeyword = $('.search_data').val();
    

        view_batches_api(currentPage, searchKeyword, fromDate, toDate,filtersubject,filterteacher,filterclassroom,filterStartTime,filterEndTime);
    });
    
      $('#resetButton').on('click', function() {
    
      
        fromDate ='';
        toDate ='';
        filtersubject ='';
        filterteacher ='';
        filterclassroom ='';
        filterStartTime ='';
        filterEndTime ='';
        searchKeyword='';
        
        $('#enquiryFromDate').val('');
        $('#enquiryToDate').val('');
        $('#filtersubject').val('Select');
        $('#filterteacher').val('Select');
        $('#filterclassroom').val('Select');
        $('#filterStartTime').val('');
        $('#filterEndTime').val('');

view_batches_api(1);
});

    view_batches_api(); // Initial load

  
});
function view_batches_api(page = 1, search = '', fromDate = '', toDate = '', filtersubject = '', filterteacher = '', filterclassroom = '', filterStartTime = '', filterEndTime = '') {
    var affiliate_id = $("#affiliate_id").val();
    var search_data = search || $("#search_data").val();
    var student_id = $("#student_id").val();

    $.ajax({
        url: "{{ url('partner/view_batches_student_api') }}",
        type: 'POST',
        data: {
            affiliate_id: affiliate_id,
            search: search_data,
            page: page,
            module_id: filtersubject,
            from_date: fromDate,
            to_date: toDate,
            student_id: student_id,
            start_time: filterStartTime,
            end_time: filterEndTime,
            classroom_id: filterclassroom
        },
        success: function(response) {
            let result = response.data;
            $('#total_inq').text(response.total);

            let dates = new Set();
            let timeSlots = [];

            let now = new Date();
            let currentDate = now.toISOString().split('T')[0];
            let currentTime = now.toTimeString().slice(0, 5);

            function getAllDates(start, end) {
                let datesArray = [];
                let startDate = new Date(start);
                let endDate = new Date(end);
                while (startDate <= endDate) {
                    let formattedDate = startDate.toISOString().split('T')[0];
                    datesArray.push(formattedDate);
                    startDate.setDate(startDate.getDate() + 1);
                }
                return datesArray;
            }

            // Extract unique dates and time slots
            result.forEach(data => {
                let batchDates = getAllDates(data.from_date, data.to_date);

          batchDates.forEach(date => {
    if (date >= currentDate) {
        let dateObj = new Date(date);
        let weekday = dateObj.toLocaleDateString('en-US', { weekday: 'short' });

        // Exclude Sundays
        if (weekday !== 'Sun') {
            dates.add(date);
        }
    }
});

                let timeRange = `${data.start_time} - ${data.end_time}`;
                if (!timeSlots.includes(timeRange)) {
                    timeSlots.push(timeRange);
                }
            });

            let dateList = Array.from(dates).sort();
            timeSlots.sort();

            // Generate table structure
            let tableHTML = `<table class="timetable">
                                <tr>
                                    <th>Date</th>`;
            timeSlots.forEach(time => {
                tableHTML += `<th>${time}</th>`;
            });
            tableHTML += `</tr>`;

            // Populate table
            dateList.forEach(date => {
                let dateObj = new Date(date);
                let formattedDate = dateObj.toLocaleDateString('en-US', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });
                let dayName = dateObj.toLocaleDateString('en-US', { weekday: 'long' });
                let dayShort = dateObj.toLocaleDateString('en-US', { weekday: 'short' });

                let rowClass = date < currentDate ? "past-date" : "normal-date";
                tableHTML += `<tr class="${rowClass}"><td class="diagonal-cell"><div class="upper">${formattedDate}</div><div class="lower">${dayName}</div></td>`;

                timeSlots.forEach(timeSlot => {
                    let cellData = "";
                    let cellClass = "passed";

                    result.some(batch => {
                        let batchStartTime = `${batch.start_time} - ${batch.end_time}`;
                        if (date >= batch.from_date && date <= batch.to_date && batchStartTime === timeSlot) {
                            
                            let allowedDays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                           

                            if (!allowedDays.includes(dayShort)) {
                                return false;
                            }

                            if (date < currentDate) {
                                cellClass = "past-class";
                            } else if (date === currentDate) {
                                if (batch.start_time <= currentTime && batch.end_time >= currentTime) {
                                    cellClass = "ongoing";
                                } else if (batch.start_time > currentTime) {
                                    cellClass = "upcoming";
                                } else {
                                    cellClass = "passed";
                                }
                            } else {
                                cellClass = "upcoming";
                            }

                            cellData = `<a href="/studentview/batch/progress/${batch.id}" class="d-block text-bold text-decoration-none" style="color: black;">
                                            <div class="${cellClass} p-2">
                                                <strong>${batch.batch_name} <span>[${batch.days}]</span></strong><br>
                                                
                                                ${batch.teacher}
                                            </div>
                                        </a>`;
                            return true;
                        }
                        return false;
                    });

                    tableHTML += `<td>${cellData}</td>`;
                });

                tableHTML += `</tr>`;
            });

            tableHTML += `</table>`;
            $("#timetable").html(tableHTML);

            // Pagination
            let pagination = $('#pagination');
            pagination.empty();

            if (response.last_page > 1) {
                for (let i = 1; i <= response.last_page; i++) {
                    pagination.append(`
                        <li class="page-item ${i === response.current_page ? 'active' : ''}">
                            <a class="page-link" href="javascript:void(0);" onclick="view_batches_api(${i})">${i}</a>
                        </li>
                    `);
                }
            }
        }
    });
}
        
        
        
  //Edit form
        


  
</script>
@endsection
 @endforeach
@else
 <script>
window.location = "{{ url('student/login')}}";
</script> @endif
