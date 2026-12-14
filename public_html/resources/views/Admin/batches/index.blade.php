@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php

$modules = DB::table('app_program_student_class')->where('affiliate_id',$adminlogin->id)->get();
 $teachers = DB::table('app_program_admin_teacher')->where('affiliate_id',$adminlogin->id)->get();
        $classrooms = DB::table('app_program_class_room')->where('affiliate_id',$adminlogin->id)->get();
        $sections = DB::table('app_program_student_section')->where('affiliate_id',$adminlogin->id)->get();
 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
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

 <div class="layout-page">
          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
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
<label class="form-label">Class</label>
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
<input type="text" class="form-control" id="filterclassroom" placeholder="Type Class Room..." />

                                         </div>
                                         
                                         <div class="col-lg-4 mb-2">
<label class="form-label">Section</label>
  <select class="form-control" id="filtersection">
      <option selected disabled>Select Section</option>
      @foreach($sections as $sec)
        <option value="{{ $sec->id }}">{{ $sec->section ?? $sec->section_name ?? $sec->category ?? $sec->name ?? 'Section '.$sec->id }}</option>
      @endforeach
  </select>

                                         </div>

                                         <div class="col-lg-4 mb-2">
<label class="form-label">Topic</label>
<input type="text" class="form-control" id="filtertopic" placeholder="Search Topic..." />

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
                                          
 <button type="button" class="btn btn-sm btn-primary add_btn" data-bs-toggle="modal" data-bs-target="#Addmodal" style="width: fit-content;"><i class="bx bx-plus-circle me-1"></i>Add Batch</button>

    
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
    <!--<ul id="pagination" class="pagination"></ul>   -->
       
                            </div>
                        </div>
                    


</div>
</div>



<!-- ============================================================ -->
<!-- ADD BATCH MODAL - Enhanced with weekly schedule              -->
<!-- ============================================================ -->
<div class="modal fade" id="Addmodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="addBatchModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="border-radius:16px; overflow:hidden;">
      <div class="modal-header" style="background: linear-gradient(135deg,#696cff,#5f61e6); color:#fff; padding:18px 24px;">
        <h5 class="modal-title fw-bold" id="addBatchModalLabel"><i class="bx bx-plus-circle me-2"></i>Add New Batch</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <form method="POST" id="add_form" action="javascript:void(0);">
          @csrf
          <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">

          {{-- Batch Name --}}
          <div class="mb-3">
            <label class="form-label fw-semibold">Batch Name <span class="text-danger">*</span></label>
            <input type="text" name="batch_name" class="form-control" placeholder="e.g. Morning Batch A" required>
          </div>

          <div class="row g-3 mb-3">
            {{-- Class / Module --}}
            <div class="col-md-3">
              <label class="form-label fw-semibold">Class <span class="text-danger">*</span></label>
              <select class="form-control" name="module_id" required>
                <option value="" disabled selected>Select Class</option>
                @foreach($modules as $data)
                  <option value="{{$data->id}}">{{$data->class_name}}</option>
                @endforeach
              </select>
            </div>
            {{-- Section --}}
            <div class="col-md-3">
              <label class="form-label fw-semibold">Section</label>
              <select class="form-control" name="section_id" id="section_id">
                <option value="" selected disabled>Select Section</option>
                @foreach($sections as $sec)
                  <option value="{{ $sec->id }}">{{ $sec->section ?? $sec->section_name ?? $sec->category ?? $sec->name ?? 'Section '.$sec->id }}</option>
                @endforeach
              </select>
            </div>
            {{-- Teacher --}}
            <div class="col-md-3">
              <label class="form-label fw-semibold">Teacher <span class="text-danger">*</span></label>
              <select name="teacher_id" class="form-control" required>
                <option value="" disabled selected>Select Teacher</option>
                @foreach($teachers as $teacher)
                  <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                @endforeach
              </select>
            </div>
            {{-- Classroom --}}
            <div class="col-md-3">
              <label class="form-label fw-semibold">Classroom</label>
              <input type="text" name="classroom_name" class="form-control" placeholder="Write room / classroom manually...">
            </div>
          </div>

          {{-- Topic (Manual Entry) --}}
          <div class="mb-3">
            <label class="form-label fw-semibold">Topic</label>
            <input type="text" name="topic" class="form-control" placeholder="Write topic manually (e.g. Introduction to Harmonium, Raag Bhairav, etc.)">
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label fw-semibold">From Date <span class="text-danger">*</span></label>
              <input type="date" name="from_date" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">To Date <span class="text-danger">*</span></label>
              <input type="date" name="to_date" class="form-control" required>
            </div>
          </div>

          {{-- Weekly Schedule --}}
          <div class="mb-3">
            <label class="form-label fw-bold" style="font-size:15px;">
              <i class="bx bx-calendar-week me-1 text-primary"></i>Weekly Timetable
            </label>
            <p class="text-muted small mb-3">Toggle the days your batch runs and set start/end times for each.</p>

            <div id="week_schedule_container">
              @php
                $days = ['monday'=>'Monday','tuesday'=>'Tuesday','wednesday'=>'Wednesday','thursday'=>'Thursday','friday'=>'Friday','saturday'=>'Saturday','sunday'=>'Sunday'];
              @endphp
              @foreach($days as $key => $label)
              <div class="day-row d-flex align-items-center gap-3 mb-3 p-3"
                   style="background:#f8f9ff; border-radius:12px; border:1px solid #e0e2ff; transition:all .2s ease;">
                {{-- Toggle --}}
                <div class="form-check form-switch mb-0" style="min-width:120px;">
                  <input class="form-check-input day-toggle" type="checkbox"
                         id="toggle_{{$key}}" name="schedule[{{$key}}][enabled]"
                         value="1" style="width:2.4em; height:1.25em; cursor:pointer;">
                  <label class="form-check-label fw-semibold ms-1" for="toggle_{{$key}}">{{$label}}</label>
                </div>
                {{-- Times (always visible like screenshot) --}}
                <div class="day-times d-flex align-items-center gap-2 flex-grow-1" style="opacity:0.85; transition:opacity .2s ease;">
                  <div>
                    <small class="text-muted d-block" style="font-size:11px; font-weight:600;">Starts</small> 
                    <input type="time" name="schedule[{{$key}}][start]"
                           class="form-control form-control-sm" value="09:00" style="width:130px; border-radius:8px;">
                  </div>
                  <i class="bx bx-right-arrow-alt text-muted fs-4 align-self-end mb-1"></i>
                  <div>
                    <small class="text-muted d-block" style="font-size:11px; font-weight:600;">Ends</small>
                    <input type="time" name="schedule[{{$key}}][end]"
                           class="form-control form-control-sm" value="11:00" style="width:130px; border-radius:8px;">
                  </div>
                </div>
                <span class="day-off-badge ms-auto fw-bold" style="font-size:12px; color:#8592a3; min-width:32px; text-align:right;">OFF</span>
              </div>
              @endforeach
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary px-4" id="btn_add_batch">
              <i class="bx bx-save me-1"></i>Create Batch
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
{{-- /ADD BATCH MODAL --}}


<!-- ============================================================ -->
<!-- UPDATE BATCH MODAL                                           -->
<!-- ============================================================ -->
<div class="modal fade" id="edit_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="editBatchModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="border-radius:16px; overflow:hidden;">
      <div class="modal-header" style="background: linear-gradient(135deg,#ffab00,#ff9100); color:#fff; padding:18px 24px;">
        <h5 class="modal-title fw-bold text-white" id="editBatchModalLabel"><i class="bx bx-edit-alt me-2"></i>Update Batch</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <form method="POST" id="edit_form" action="javascript:void(0);">
          @csrf
          <input type="hidden" name="id" id="edit_id">
          <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">

          {{-- Batch Name --}}
          <div class="mb-3">
            <label class="form-label fw-semibold">Batch Name <span class="text-danger">*</span></label>
            <input type="text" name="batch_name" id="edit_batch_name" class="form-control" placeholder="e.g. Morning Batch A" required style="border-radius:10px; height:44px;">
          </div>

          <div class="row g-3 mb-3">
            {{-- Class / Module --}}
            <div class="col-md-3">
              <label class="form-label fw-semibold">Class <span class="text-danger">*</span></label>
              <select class="form-control" name="module_id" id="edit_module_id" required style="border-radius:10px; height:44px;">
                <option value="" disabled selected>Select Class</option>
                @foreach($modules as $data)
                  <option value="{{$data->id}}">{{$data->class_name}}</option>
                @endforeach
              </select>
            </div>
            {{-- Section --}}
            <div class="col-md-3">
              <label class="form-label fw-semibold">Section</label>
              <select class="form-control" name="section_id" id="edit_section_id" style="border-radius:10px; height:44px;">
                <option value="" selected disabled>Select Section</option>
                @foreach($sections as $sec)
                  <option value="{{ $sec->id }}">{{ $sec->section ?? $sec->section_name ?? $sec->category ?? $sec->name ?? 'Section '.$sec->id }}</option>
                @endforeach
              </select>
            </div>
            {{-- Teacher --}}
            <div class="col-md-3">
              <label class="form-label fw-semibold">Teacher <span class="text-danger">*</span></label>
              <select name="teacher_id" id="edit_teacher_id" class="form-control" required style="border-radius:10px; height:44px;">
                <option value="" disabled selected>Select Teacher</option>
                @foreach($teachers as $teacher)
                  <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                @endforeach
              </select>
            </div>
            {{-- Classroom --}}
            <div class="col-md-3">
              <label class="form-label fw-semibold">Classroom</label>
              <input type="text" name="classroom_name" id="edit_classroom_name" class="form-control" placeholder="Write room / classroom manually..." style="border-radius:10px; height:44px;">
            </div>
          </div>

          {{-- Topic (Manual Entry) --}}
          <div class="mb-3">
            <label class="form-label fw-semibold">Topic</label>
            <input type="text" name="topic" id="edit_topic" class="form-control" placeholder="Write topic manually (e.g. Introduction to Harmonium, Raag Bhairav, etc.)" style="border-radius:10px; height:44px;">
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label fw-semibold">From Date <span class="text-danger">*</span></label>
              <input type="date" name="from_date" id="edit_from_date" class="form-control" required style="border-radius:10px; height:44px;">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">To Date <span class="text-danger">*</span></label>
              <input type="date" name="to_date" id="edit_to_date" class="form-control" required style="border-radius:10px; height:44px;">
            </div>
          </div>

          {{-- Weekly Schedule --}}
          <div class="mb-3">
            <label class="form-label fw-bold" style="font-size:15px;">
              <i class="bx bx-calendar-week me-1 text-warning"></i>Weekly Timetable
            </label>
            <p class="text-muted small mb-3">Toggle the days your batch runs and set start/end times for each.</p>

            <div id="edit_week_schedule_container">
              @foreach($days as $key => $label)
              <div class="day-row edit-day-row d-flex align-items-center gap-3 mb-3 p-3"
                   style="background:#f8f9ff; border-radius:12px; border:1px solid #e0e2ff; transition:all .2s ease;">
                <div class="form-check form-switch mb-0" style="min-width:120px;">
                  <input class="form-check-input edit-day-toggle" type="checkbox"
                         id="edit_toggle_{{$key}}" name="schedule[{{$key}}][enabled]"
                         value="1" style="width:2.4em; height:1.25em; cursor:pointer;">
                  <label class="form-check-label fw-semibold ms-1" for="edit_toggle_{{$key}}">{{$label}}</label>
                </div>
                <div class="day-times d-flex align-items-center gap-2 flex-grow-1" style="opacity:0.85; transition:opacity .2s ease;">
                  <div>
                    <small class="text-muted d-block" style="font-size:11px; font-weight:600;">Starts</small> 
                    <input type="time" name="schedule[{{$key}}][start]" id="edit_sched_start_{{$key}}"
                           class="form-control form-control-sm" value="09:00" style="width:130px; border-radius:8px;">
                  </div>
                  <i class="bx bx-right-arrow-alt text-muted fs-4 align-self-end mb-1"></i>
                  <div>
                    <small class="text-muted d-block" style="font-size:11px; font-weight:600;">Ends</small>
                    <input type="time" name="schedule[{{$key}}][end]" id="edit_sched_end_{{$key}}"
                           class="form-control form-control-sm" value="11:00" style="width:130px; border-radius:8px;">
                  </div>
                </div>
                <span class="edit-day-off-badge ms-auto fw-bold" style="font-size:12px; color:#8592a3; min-width:32px; text-align:right;">OFF</span>
              </div>
              @endforeach
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-warning px-4 text-white" id="btn_contact">
              <i class="bx bx-save me-1"></i>Update Batch
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!--Add Modal-->

  <!--Delete Modal-->
 <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
                      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
       <form method="POST" id="delete_yes">
              @csrf
      <div class="modal-body">
         
              
                   <input type="hidden" name="id" id="deleted_id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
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
</div>

<!-- Assign Staff Modal -->
<div class="modal fade" id="AssignStaffModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius:14px; overflow:hidden;">
      <div class="modal-header bg-primary text-white" style="padding:16px 20px;">
        <h5 class="modal-title text-white fw-bold"><i class="bx bx-user-check me-2"></i>Assign Staff / Teacher to Batch</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="assign_staff_form" method="POST" action="javascript:void(0);">
        @csrf
        <input type="hidden" name="id" id="assign_staff_batch_id">
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold">Select Staff / Teacher <span class="text-danger">*</span></label>
            <select name="staff_id" id="assign_staff_id" class="form-control" required>
              <option value="" disabled selected>Select Teacher</option>
              @foreach($teachers as $teacher)
                <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" id="btn_save_staff">Assign Staff</button>
        </div>
      </form>
    </div>
  </div>
</div>

      <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

    
<script>

    // ── Day-toggle interactivity ──────────────────────────────────────────
    $(document).on('change', '.day-toggle', function() {
        var $row = $(this).closest('.day-row');
        var $times = $row.find('.day-times');
        var $badge = $row.find('.day-off-badge');
        if ($(this).is(':checked')) {
            $times.css('opacity', '1');
            $row.css({'background':'#f6f8ff', 'border-color':'#696cff'});
            $badge.text('ON').css('color', '#71dd37');
        } else {
            $times.css('opacity', '0.85');
            $row.css({'background':'#f8f9ff', 'border-color':'#e0e2ff'});
            $badge.text('OFF').css('color', '#8592a3');
        }
    });

    $(document).on('change', '.edit-day-toggle', function() {
        var $row = $(this).closest('.edit-day-row');
        var $times = $row.find('.day-times');
        var $badge = $row.find('.edit-day-off-badge');
        if ($(this).is(':checked')) {
            $times.css('opacity', '1');
            $row.css({'background':'#fff9f0', 'border-color':'#ffab00'});
            $badge.text('ON').css('color', '#71dd37');
        } else {
            $times.css('opacity', '0.75');
            $row.css({'background':'#f8f9ff', 'border-color':'#e0e2ff'});
            $badge.text('OFF').css('color', '#8592a3');
        }
    });

    // Reset day toggles when modal closes
    $('#Addmodal').on('hidden.bs.modal', function() {
        $('.day-toggle').prop('checked', false);
        $('.day-row').css({'background':'#f8f9ff', 'border-color':'#e0e2ff'});
        $('.day-times').css('opacity', '0.85');
        $('.day-off-badge').text('OFF').css('color', '#8592a3');
    });

    // ── Open Add modal handler ────────────────────────────────────────────
    $(document).off('click', '.add_btn').on('click', '.add_btn', function(e) {
        $('#add_form')[0].reset();
        $('.day-toggle').prop('checked', false);
        $('.day-row').css({'background':'#f8f9ff', 'border-color':'#e0e2ff'});
        $('.day-times').css('opacity', '0.85');
        $('.day-off-badge').text('OFF').css('color', '#8592a3');
    });

    // ── Add Batch Form Submit ─────────────────────────────────────────────
    $(document).on('submit', '#add_form', function(e) {
        e.preventDefault();
        var $btn = $("#btn_add_batch");
        $btn.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin me-1"></i>Saving...');
        var formData = new FormData(this);
        $.ajax({
            type: "POST",
            url: "{{ url('add_batches2') }}",
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                $btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i>Create Batch');
                if (response.data == '1' || response.success === 'success') {
                    if (typeof view_batches_api === 'function') {
                        view_batches_api();
                    }
                    swal("Success!", response.message || "Batch Created Successfully!", "success");
                    $('#Addmodal').modal('hide');
                    $('#add_form')[0].reset();
                    $('.day-toggle').prop('checked', false);
                    $('.day-row').css({'background':'#f8f9ff', 'border-color':'#e0e2ff'});
                    $('.day-times').css('opacity', '0.85');
                    $('.day-off-badge').text('OFF').css('color', '#8592a3');
                } else {
                    swal("Error", response.message || "Could not create batch.", "error");
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i>Create Batch');
                var msg = "Batch not created.";
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                swal("Something Went Wrong!", msg, "error");
            }
        });
    });

$(document).ready(function() {
    var currentPage = 1;

    $('.search_data').keyup(function() {
        var searchKeyword = $(this).val();
        if (searchKeyword.length >= 2) {
            currentPage = 1;
            view_batches_api(currentPage, searchKeyword);
        } else {
            view_batches_api(currentPage);
        }
    });

    $('#searchButton').on('click', function() {
        var fromDate = $('#enquiryFromDate').val();
        var toDate = $('#enquiryToDate').val();
        var filtersubject = $('#filtersubject').val();
        var filterteacher = $('#filterteacher').val();
        var filterclassroom = $('#filterclassroom').val();
        var filterStartTime = $('#filterStartTime').val();
        var filterEndTime = $('#filterEndTime').val();
        var searchKeyword = $('.search_data').val();

        view_batches_api(currentPage, searchKeyword, fromDate, toDate, filtersubject, filterteacher, filterclassroom, filterStartTime, filterEndTime);
    });
    
    $('#resetButton').on('click', function() {
        $('#enquiryFromDate').val('');
        $('#enquiryToDate').val('');
        $('#filtersubject').val('');
        $('#filterteacher').val('');
        $('#filterclassroom').val('');
        $('#filtersection').val('');
        $('#filtertopic').val('');
        $('#filterStartTime').val('');
        $('#filterEndTime').val('');
        $('.search_data').val('');
        view_batches_api(1);
    });

    view_batches_api(); // Initial load
});

function view_batches_api(page = 1, search = '', fromDate = '', toDate = '', filtersubject = '', filterteacher = '', filterclassroom = '', filterStartTime = '', filterEndTime = '') {
    var affiliate_id = $("#affiliate_id").val();
    var search_data = search || $(".search_data").val();

    $.ajax({
        url: "{{ url('partner/view_admin_batch_api2') }}",
        type: 'POST',
        data: {
            affiliate_id: affiliate_id,
            search: search_data,
            page: page,
            income_head_search: filtersubject,
            from_date: fromDate,
            to_date: toDate,
            staff_id: filterteacher
        },
        success: function(response) {
            let result = response.data || [];
            let today = new Date().toISOString().split('T')[0];
            $('#total_inq').text(response.total !== undefined ? response.total : result.length);

            if (result.length === 0) {
                $('#timetable').html('<div class="text-center text-muted py-5"><i class="bx bx-calendar-x" style="font-size:48px;"></i><p class="mt-2">No batches found.</p></div>');
                return;
            }

            const dayNames = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
            const dayLabels = { monday:'Mon', tuesday:'Tue', wednesday:'Wed', thursday:'Thu', friday:'Fri', saturday:'Sat', sunday:'Sun' };
            const dayColors = { monday:'#696cff', tuesday:'#03c3ec', wednesday:'#ffab00', thursday:'#71dd37', friday:'#ff3e1d', saturday:'#8592a3', sunday:'#e91e63' };

            let tableHTML = `
            <div class="table-responsive mt-3">
            <table class="table table-bordered table-hover align-middle shadow-sm" style="background:#fff; border-radius:12px; overflow:hidden;">
              <thead>
                <tr style="background:#f0f2ff; color:#333; font-weight:700; font-size:13px; text-transform:uppercase; letter-spacing:0.5px;">
                  <th style="width:40px; text-align:center;">#</th>
                  <th style="min-width:160px;">Batch Name</th>
                  <th style="min-width:110px;">Class</th>
                  <th style="min-width:100px;">Section</th>
                  <th style="min-width:130px;">Topic</th>
                  <th style="min-width:110px;">Classroom</th>
                  <th style="min-width:140px;">Teacher / Staff</th>
                  <th style="min-width:130px;">From → To</th>
                  <th style="min-width:260px;">Weekly Schedule</th>
                  <th style="min-width:130px; text-align:center;">Assign Student</th>
                  <th style="min-width:130px; text-align:center;">Assign Staff</th>
                  <th style="min-width:100px; text-align:center;">Action</th>
                </tr>
              </thead>
              <tbody style="font-size:14px; color:#2c3e50;">`;

            result.forEach((batch, idx) => {
                let schedule = {};
                try { schedule = batch.schedule ? JSON.parse(batch.schedule) : (batch.week_schedule ? JSON.parse(batch.week_schedule) : {}); } catch(e){}

                let dayPills = '';
                let activeDaysCount = 0;
                dayNames.forEach(day => {
                    let info = schedule[day];
                    if (info && (info.enabled || info.enabled == '1')) {
                        activeDaysCount++;
                        let fmt = t => { if(!t) return ''; let [h,m] = t.split(':'); let ampm = +h>=12?'PM':'AM'; return ((+h%12)||12)+':'+m+' '+ampm; };
                        dayPills += `<span class="badge me-1 mb-1 shadow-sm" style="background:${dayColors[day]}; font-size:11px; font-weight:600; padding:5px 8px; border-radius:6px; color:#fff;">
                            ${dayLabels[day]} <span style="opacity:0.9; font-weight:400;">(${fmt(info.start)}–${fmt(info.end)})</span>
                        </span>`;
                    }
                });
                if (activeDaysCount === 0) {
                    dayPills = '<span class="text-muted small">No schedule set</span>';
                }

                let statusBadge = (batch.to_date && batch.to_date < today)
                    ? '<span class="badge bg-danger ms-1" style="font-size:11px;">Ended</span>'
                    : (batch.from_date && batch.from_date > today)
                        ? '<span class="badge bg-info ms-1" style="font-size:11px;">Upcoming</span>'
                        : '<span class="badge bg-success ms-1" style="font-size:11px;">Active</span>';

                let className = batch.class_name || batch.standard || '-';
                let sectionName = batch.section_name || batch.section || '-';
                let teacherName = batch.teacher_name || batch.teacher || 'Not Assigned';
                let topicName = batch.topic || '-';
                let classroomName = batch.classroom || '-';

                tableHTML += `
                <tr style="border-bottom:1px solid #eef0f7;">
                  <td class="fw-bold text-center text-muted">${idx+1}</td>
                  <td>
                    <span style="font-size:15px; font-weight:700; color:#1a1d42;">${batch.batch_name || '-'}</span><br>
                    ${statusBadge}
                  </td>
                  <td><span class="badge bg-primary text-white" style="font-size:12px; padding:6px 10px; font-weight:600;">${className}</span></td>
                  <td><span class="badge bg-secondary text-white" style="font-size:12px; padding:6px 10px; font-weight:600;">${sectionName}</span></td>
                  <td><span class="fw-semibold text-dark" style="font-size:13px; line-height:1.4;">${topicName}</span></td>
                  <td><span class="badge bg-dark text-white" style="font-size:12px; padding:6px 10px; font-weight:500;">${classroomName}</span></td>
                  <td><span class="badge bg-info text-white" style="font-size:12px; padding:6px 10px; font-weight:600;"><i class="bx bx-user me-1"></i>${teacherName}</span></td>
                  <td style="white-space:nowrap; font-size:12px; font-weight:500;">
                    <span class="text-primary">📅 ${batch.from_date || '-'}</span><br>
                    <span class="text-danger">→ ${batch.to_date || '-'}</span>
                  </td>
                  <td>${dayPills}</td>
                  <td class="text-center">
                    <a href="{{url('sites')}}/${batch.id}/admin/assign/studentbatches2" class="btn btn-sm btn-primary fw-semibold shadow-sm" style="font-size:12px; padding:5px 10px;">
                      <i class="bx bx-user-plus me-1"></i>Assign Student
                    </a>
                  </td>
                  <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-info assign_staff_btn fw-semibold shadow-sm" data-id="${batch.id}" data-staff_id="${batch.staff_id || ''}" style="font-size:12px; padding:5px 10px;">
                      <i class="bx bx-user-check me-1"></i>Assign Staff
                    </button>
                  </td>
                  <td class="text-center" style="white-space:nowrap;">
                    <button class="btn btn-sm btn-warning me-1 edit_btn text-white"
                      data-id="${batch.id}"
                      data-batch_name="${batch.batch_name || ''}"
                      data-standard="${batch.standard || ''}"
                      data-module_id="${batch.module_id || ''}"
                      data-section="${batch.section || ''}"
                      data-section_id="${batch.section_id || ''}"
                      data-topic="${batch.topic || ''}"
                      data-classroom="${batch.classroom || batch.classroom_name || ''}"
                      data-staff_id="${batch.staff_id || batch.teacher_id || ''}"
                      data-from_date="${batch.from_date || ''}"
                      data-to_date="${batch.to_date || ''}"
                      data-schedule='${JSON.stringify(schedule).replace(/'/g, "&apos;")}'>
                      <i class="bx bx-edit-alt"></i>
                    </button>
                    <button class="btn btn-sm btn-danger delete_btn" data-id="${batch.id}">
                      <i class="bx bx-trash"></i>
                    </button>
                  </td>
                </tr>`;
            });

            tableHTML += '</tbody></table></div>';
            $('#timetable').html(tableHTML);

            // Assign Staff button click
            $(document).off('click', '.assign_staff_btn').on('click', '.assign_staff_btn', function() {
                let batchId = $(this).data('id');
                let staffId = $(this).data('staff_id');
                $('#assign_staff_batch_id').val(batchId);
                if(staffId) $('#assign_staff_id').val(staffId);
                $('#AssignStaffModal').modal('show');
            });

            // Edit button click
            $(document).off('click','.edit_btn').on('click', '.edit_btn', function() {
                let d = $(this).data();
                $('#edit_id').val(d.id);
                $('#edit_batch_name').val(d.batch_name || '');

                if (d.module_id) {
                    $('#edit_module_id').val(d.module_id);
                } else if (d.standard) {
                    $("#edit_module_id option").filter(function() {
                        return $(this).text().trim() === (d.standard || '').trim();
                    }).prop('selected', true);
                }

                if (d.section_id) {
                    $('#edit_section_id').val(d.section_id);
                } else if (d.section) {
                    $("#edit_section_id option").filter(function() {
                        return $(this).text().trim() === (d.section || '').trim();
                    }).prop('selected', true);
                }

                if (d.staff_id) {
                    $('#edit_teacher_id').val(d.staff_id);
                }
                $('#edit_classroom_name').val(d.classroom || '');
                $('#edit_topic').val(d.topic || '');
                $('#edit_from_date').val(d.from_date || '');
                $('#edit_to_date').val(d.to_date || '');

                // Populate weekly schedule
                let sched = {};
                try {
                    sched = typeof d.schedule === 'string' ? JSON.parse(d.schedule) : (d.schedule || {});
                } catch(e) { sched = {}; }

                const daysList = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
                daysList.forEach(day => {
                    let dayInfo = sched[day] || {};
                    let isChecked = !!(dayInfo.enabled || dayInfo.enabled == '1');
                    let chk = $(`#edit_toggle_${day}`);
                    chk.prop('checked', isChecked);
                    let row = chk.closest('.edit-day-row');
                    let badge = row.find('.edit-day-off-badge');
                    if (isChecked) {
                        badge.text('ON').css('color', '#71dd37');
                        row.css({'background':'#fff9f0', 'border-color':'#ffab00'});
                    } else {
                        badge.text('OFF').css('color', '#8592a3');
                        row.css({'background':'#f8f9ff', 'border-color':'#e0e2ff'});
                    }
                    if (dayInfo.start) $(`#edit_sched_start_${day}`).val(dayInfo.start);
                    if (dayInfo.end) $(`#edit_sched_end_${day}`).val(dayInfo.end);
                });

                $('#edit_modal').modal('show');
            });

            // Delete button click
            $(document).off('click','.delete_btn').on('click', '.delete_btn', function() {
                $('#deleted_id').val($(this).data('id'));
                $('#deleteModal').modal('show');
            });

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
        },
        error: function() {
            $('#timetable').html('<div class="text-center text-danger py-4"><p>Failed to load batches.</p></div>');
        }
    });
}

// Assign Staff Form Submit
$(document).on('submit', '#assign_staff_form', function(e) {
    e.preventDefault();
    $("#btn_save_staff").prop('disabled', true);
    var formData = new FormData(this);
    $.ajax({
        type: "POST",
        url: "{{ url('assign_staff_to_batch2') }}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            $("#btn_save_staff").prop('disabled', false);
            if (response.data == '1' || response.success === 'success') {
                if (typeof view_batches_api === 'function') view_batches_api();
                swal("Success!", "Staff assigned to batch successfully!", "success");
                $('#AssignStaffModal').modal('hide');
            } else {
                swal("Error", "Could not assign staff.", "error");
            }
        },
        error: function() {
            swal("Something Went Wrong!", "Staff assignment failed.", "error");
            $("#btn_save_staff").prop('disabled', false);
        }
    });
});

// Edit form submit
$(document).on('submit', '#edit_form', function(e) {
    e.preventDefault(); 
    $("#btn_contact").prop('disabled', true);
    var formData = new FormData(this);
    $.ajax({
        type: "POST",
        url: "{{ url('edit_batches2') }}", 
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json', 
        success: function(response) {
            $("#btn_contact").prop('disabled', false);
            if (response.data == '1' || response.success === 'success') {
                if (typeof view_batches_api === 'function') view_batches_api();
                swal("Success!", "Batch updated successfully!", "success");
                $('#edit_modal').modal('hide');
                $('#edit_form')[0].reset();
            } else {
                swal("Error", "Could not update batch.", "error");
            }
        },
        error: function() {
            swal("Something Went Wrong!", "Batch update failed.", "error");
            $("#btn_contact").prop('disabled', false);
        }
    });
});

// Delete Yes submit
$(document).on('submit', '#delete_yes', function(e) {
    e.preventDefault(); 
    $("#remove").prop('disabled', true);
    var formData = new FormData(this);
    $.ajax({
        type: "POST",
        url: "{{ url('delete_batches2') }}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json', 
        success: function(response) {
            $("#remove").prop('disabled', false);
            $('#deleteModal').modal('hide');
            swal("Success!", "Batch Deleted Successfully", "success");
            view_batches_api();
        },
        error: function() {
            swal("Something Went Wrong!", "Data not deleted", "error");
            $("#remove").prop('disabled', false);
        }
    });
}); 

        
</script>
@endsection
 @endforeach
@else
 <script>
window.location = "{{ url('admin/login')}}";
</script> @endif
