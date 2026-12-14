@if(Session::get('admin_login')) 
@foreach(session()->get('admin_login') as $adminlogin) 
@extends('Admin.layouts.testmaster') 
@section('testcontent') 
@php 
$fee_details=DB::table('app_program_affiliate_fee') 
    ->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_fee.student_id') 
    ->select('app_program_affiliate_fee.*','app_program_enquiries.name','app_program_enquiries.roll_no','app_program_enquiries.admission_no') 
    ->where('app_program_affiliate_fee.affiliate_id',$adminlogin->id)
    ->where('app_program_enquiries.course_status', 0)
    ->orderBy('id', 'desc')->get();

$mark_details=DB::table('app_program_student_marks') 
    ->join('app_program_enquiries','app_program_enquiries.id','app_program_student_marks.student_id') 
    ->select('app_program_student_marks.*','app_program_enquiries.name','app_program_enquiries.roll_no','app_program_enquiries.admission_no','app_program_enquiries.section','app_program_enquiries.standard') 
    ->where('app_program_student_marks.affiliate_id',$adminlogin->id)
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
    ->orderBy('name', 'asc')
    ->get(); 

// Fetch classes and sections for dropdowns
$student_class = DB::table('app_program_student_class')->where('affiliate_id', $adminlogin->id)->get();
$student_section = DB::table('app_program_student_section')->where('affiliate_id', $adminlogin->id)->get();

// Build distinct available lists
$existing_classes = collect();
if ($student_class->isNotEmpty()) {
    $existing_classes = $student_class->pluck('class_name');
}
$existing_classes = $existing_classes->merge($all_student->pluck('standard'))->merge($mark_details->pluck('standard'))->filter()->unique()->values();

$existing_sections = collect();
if ($student_section->isNotEmpty()) {
    $existing_sections = $student_section->pluck('section');
}
$existing_sections = $existing_sections->merge($all_student->pluck('section'))->merge($mark_details->pluck('section'))->filter()->unique()->values();

$existing_boards = $mark_details->pluck('board_name')->filter()->unique()->values();
if (!empty($adminlogin->business_name) && !$existing_boards->contains($adminlogin->business_name)) {
    $existing_boards->prepend($adminlogin->business_name);
}

$existing_exams = $mark_details->pluck('examination_name')->filter()->unique()->values();
$existing_dates = $mark_details->pluck('exam_date')->filter()->unique()->values();

// Parse all unique subjects from dynamic subjects_data and fallback subject1..subject6
$existing_subjects = collect();
foreach ($mark_details as $md) {
    $subs = json_decode($md->subjects_data, true);
    if (is_array($subs)) {
        foreach ($subs as $s) {
            if (!empty($s['subject_name'])) {
                $existing_subjects->push($s['subject_name']);
            }
        }
    }
    for ($i = 1; $i <= 6; $i++) {
        $sf = 'subject' . $i;
        if (!empty($md->$sf)) {
            $existing_subjects->push($md->$sf);
        }
    }
}
$existing_subjects = $existing_subjects->filter()->unique()->values();

$currentDateTime = \Carbon\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F'); 
$ongoingSeconds = $currentDateTime->format('s'); 
$firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
@endphp

<style>
  @media only screen and (max-width: 600px) { .main_heading{ display:none; } }
  @media only screen and (max-width: 768px) { .dt-button { display: none !important; } }
  @media only screen and (min-width: 768px) { .mobile_excel { display: none !important; } }
  .container { padding: unset !important; }
  .dt-button { float: right; }
  .buttons-html5 { background: unset; border: unset; }
  .dataTables_filter { margin-bottom: 15px; }
  .subject-row { background: #f8f9fa; padding: 12px; border-radius: 6px; border: 1px solid #e3e6f0; }
  .select-criteria-box { background: #fcfcfd; border-bottom: 1px solid #e5e7eb; border-radius: 8px 8px 0 0; }
  .criteria-label { font-weight: 600; font-size: 13px; color: #4b5563; margin-bottom: 4px; }
  .badge-subject { font-size: 11px; margin: 2px; display: inline-block; }
</style>

<div class="layout-page">
  <div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
      <body> 
        
        @if($plan === null) 
        <a href="javascript:void(0);" class="all_plan_modal">
          <section>
            <div class="card all_plan_modal" style="padding:20px;">
              <h3 class="mt-2"><b style="font-size:18px;">Add Marks <img src="https://img.icons8.com/color/50/000000/lock--v1.png" style="height:30px;width:30px;margin-top: 3px;"></b></h3>
              <p class="text-muted">Please upgrade your plan to access this feature.</p>
            </div>
          </section>
        </a> 
        
        @elseif($plan->package === "Premium" || $plan->package === "Free Trial")
        <section>
          <!-- 1. ADD MARKS FORM CARD -->
          <div class="card shadow mb-4" style="padding:20px;">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h3 class="m-0"><b style="font-size:18px; color:#333;">Add Marks</b></h3>
            </div>
            
            <form method="post" id="add_mark_form"> 
                @csrf 
                <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
              <fieldset>
                <div class="row">
                  <!-- 1. Class -->
                  <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                      <label class="form-label fw-bold" for="add_class">1. Class <span class="text-danger">*</span></label>
                      <select class="form-control form-select" name="class" id="add_class" style="height: 45px;" required>
                          <option value="">-- Select Class --</option> 
                          @foreach($existing_classes as $cls) 
                          <option value="{{$cls}}">{{$cls}}</option> 
                          @endforeach 
                      </select>
                    </div>
                  </div>

                  <!-- 2. Section -->
                  <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                      <label class="form-label fw-bold" for="add_section">2. Section <span class="text-danger">*</span></label>
                      <select class="form-control form-select" name="section" id="add_section" style="height: 45px;" required>
                          <option value="">-- Select Section --</option> 
                          @foreach($existing_sections as $sec) 
                          <option value="{{$sec}}">{{$sec}}</option> 
                          @endforeach 
                      </select>
                    </div>
                  </div>

                  <!-- Student Selection (Filtered by Class & Section) -->
                  <div class="col-sm-12">
                    <div class="mb-3">
                      <label class="form-label fw-bold" for="selected_option">Select Student <span class="text-danger">*</span></label>
                      <select class="form-control form-select" name="student_id" id="selected_option" style="height: 45px;" required> 
                          <option value="">-- Choose Student (Filter by Class & Section above) --</option>
                          @foreach($all_student as $data) 
                          <option value="{{$data->id}}" data-class="{{$data->standard}}" data-section="{{$data->section}}">
                            {{$data->name}} - Roll: {{$data->roll_no ?? 'N/A'}} (Class: {{$data->standard}} | Section: {{$data->section}})
                          </option> 
                          @endforeach 
                      </select>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <!-- 3. Board Name or School Name -->
                  <div class="col-md-4 col-sm-12">
                    <div class="mb-3">
                      <label class="form-label fw-bold" for="board_name">3. Board Name or School Name <span class="text-danger">*</span></label>
                      <input class="form-control" name="board_name" id="board_name" list="board_suggestions" type="text" value="{{ $adminlogin->business_name ?? '' }}" placeholder="Enter Board or School Name" required style="height: 45px;">
                      <datalist id="board_suggestions">
                        @foreach($existing_boards as $board)
                          <option value="{{$board}}"></option>
                        @endforeach
                      </datalist>
                    </div>
                  </div>

                  <!-- 4. Exam Name -->
                  <div class="col-md-4 col-sm-12">
                    <div class="mb-3">
                      <label class="form-label fw-bold" for="examination_name">4. Exam Name <span class="text-danger">*</span></label>
                      <input class="form-control" name="examination_name" id="examination_name" list="exam_suggestions" type="text" placeholder="e.g. Mid Term / Final Exam" required style="height: 45px;">
                      <datalist id="exam_suggestions">
                        @foreach($existing_exams as $exam)
                          <option value="{{$exam}}"></option>
                        @endforeach
                      </datalist>
                    </div>
                  </div>

                  <!-- 5. Exam Date -->
                  <div class="col-md-4 col-sm-12">
                    <div class="mb-3">
                      <label class="form-label fw-bold" for="exam_date">5. Exam Date <span class="text-danger">*</span></label>
                      <input class="form-control" name="exam_date" id="exam_date" type="date" value="{{ date('Y-m-d') }}" required style="height: 45px;">
                    </div>
                  </div>
                </div>

                <!-- Subject suggestions datalist -->
                <datalist id="subject_suggestions">
                  @foreach($existing_subjects as $sub)
                    <option value="{{$sub}}"></option>
                  @endforeach
                </datalist>
                
                <!-- 6, 7, 8. DYNAMIC SUBJECTS CONTAINER -->
                <div class="mb-2">
                  <label class="form-label fw-bold">6. Subject, 7. Max Marks & 8. Obtained Marks <span class="text-danger">*</span></label>
                </div>
                <div class="dynamic_subjects_add"></div>
                <button type="button" class="btn btn-sm btn-dark mb-4 add_more_subject_btn">+ Add Subject</button>
                <br>
                <button type="submit" class="btn btn-primary px-4 py-2" id="btn_fee">Submit Marks</button>
              </fieldset>
            </form>
          </div>

          <!-- 2. TABLE CARD WITH DOWNLOAD OPTIONS & SELECT CRITERIA -->
          <div class="card shadow mb-4">
            <!-- Header with Title & Download Options -->
            <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between" style="background:#ffffff; border-bottom:1px solid #f0f0f0;">
              <div>
                <h5 class="m-0 font-weight-bold text-dark" style="font-size: 18px;">Marks List</h5>
                <small class="text-muted">Total Records: {{ count($mark_details) }}</small>
              </div>
              <div class="d-flex align-items-center gap-2 mt-2 mt-sm-0">
                <!-- Excel Download Option -->
                <a class="btn btn-sm btn-success text-white" href="{{ url('digitalclass/export_to_excel', ['param1' => 'add_marks']) }}" title="Download Excel">
                  <img width="20" height="20" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="Excel" /> Download Excel
                </a>
              </div>
            </div>

            <!-- SELECT CRITERIA FILTER (Upper side of the table, after download options) -->
            <div class="p-4 select-criteria-box">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="m-0 fw-bold text-primary" style="font-size: 16px;">
                  <img width="18" height="18" src="https://img.icons8.com/fluency-systems-regular/20/filter--v1.png" style="vertical-align: middle; margin-right: 4px;"/> Select Criteria
                </h6>
                <small class="text-muted">Filter marksheet records using the fields below</small>
              </div>

              <!-- EXACT SEQUENCE: 1. Class, 2. Section, 3. Board Name, 4. Exam Name, 5. Exam Date, 6. Subject -->
              <div class="row g-3">
                <!-- 1. Class -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                  <label class="criteria-label">1. Class</label>
                  <select class="form-control form-select form-select-sm" id="filter_class">
                    <option value="">All Classes</option>
                    @foreach($existing_classes as $cls)
                      <option value="{{$cls}}">{{$cls}}</option>
                    @endforeach
                  </select>
                </div>

                <!-- 2. Section -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                  <label class="criteria-label">2. Section</label>
                  <select class="form-control form-select form-select-sm" id="filter_section">
                    <option value="">All Sections</option>
                    @foreach($existing_sections as $sec)
                      <option value="{{$sec}}">{{$sec}}</option>
                    @endforeach
                  </select>
                </div>

                <!-- 3. Board Name or School Name -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                  <label class="criteria-label">3. Board / School</label>
                  <select class="form-control form-select form-select-sm" id="filter_board_name">
                    <option value="">All Board / School</option>
                    @foreach($existing_boards as $board)
                      <option value="{{$board}}">{{$board}}</option>
                    @endforeach
                  </select>
                </div>

                <!-- 4. Exam Name -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                  <label class="criteria-label">4. Exam Name</label>
                  <select class="form-control form-select form-select-sm" id="filter_exam_name">
                    <option value="">All Exam Names</option>
                    @foreach($existing_exams as $exam)
                      <option value="{{$exam}}">{{$exam}}</option>
                    @endforeach
                  </select>
                </div>

                <!-- 5. Exam Date -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                  <label class="criteria-label">5. Exam Date</label>
                  <input type="date" class="form-control form-control-sm" id="filter_exam_date">
                </div>

                <!-- 6. Subject -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                  <label class="criteria-label">6. Subject</label>
                  <select class="form-control form-select form-select-sm" id="filter_subject">
                    <option value="">All Subjects</option>
                    @foreach($existing_subjects as $sub)
                      <option value="{{$sub}}">{{$sub}}</option>
                    @endforeach
                  </select>
                </div>

                <!-- Filter Actions -->
                <div class="col-12 text-end mt-2">
                  <button class="btn btn-sm btn-secondary me-2" id="resetButton" type="button">
                    <img width="14" height="14" src="https://img.icons8.com/fluency-systems-regular/16/undo.png" style="vertical-align: middle; filter: invert(1);"/> Reset
                  </button>
                  <button class="btn btn-sm btn-dark" id="searchButton" type="button" style="background:#000000; color:#ffffff;">
                    <img width="14" height="14" src="https://img.icons8.com/fluency-systems-regular/16/search.png" style="vertical-align: middle; filter: invert(1);"/> Search
                  </button>
                </div>
              </div>
            </div>

            <!-- Table Body -->
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" id="myTable2" width="100%" cellspacing="0">
                  <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'add_marks']) }}">
                    <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="Excel" />
                  </a>
                  <thead class="table-light">
                    <tr>
                      <th style="width: 40px;">#</th>
                      <th style="width: 75px;">Action</th>
                      <th>Roll No</th>
                      <th>Student Name</th>
                      <th>Class</th>
                      <th>Section</th>
                      <th>Board / School</th>
                      <th>Exam Name</th>
                      <th>Exam Date</th>
                      <th>Subjects & Marks</th>
                      <th>Total</th>
                      <th>Download Marksheet</th>
                    </tr>
                  </thead>
                  <tbody> 
                      @foreach($mark_details as $key=>$data) 
                      
                      <!-- Backwards compatibility for old data without JSON format -->
                      @php
                          $existing_subjects_list = json_decode($data->subjects_data, true);
                          if (!$existing_subjects_list && !empty($data->subject1)) {
                              $existing_subjects_list = [];
                              for($i=1; $i<=6; $i++) {
                                  $sub = 'subject'.$i; $max = 'maxmark'.$i; $ob = 'obmark'.$i; $pr = 'practical'.$i;
                                  if (!empty($data->$sub)) {
                                      $existing_subjects_list[] = [
                                          'subject_name' => $data->$sub,
                                          'max_mark' => $data->$max ?? null,
                                          'obtained_theory' => $data->$ob ?? null,
                                          'obtained_practical' => $data->$pr ?? null
                                      ];
                                  }
                              }
                          }
                          $subjects_json = json_encode($existing_subjects_list);

                          // Calculate totals and extract subject names for filtering
                          $total_max = 0;
                          $total_ob = 0;
                          $subject_names_arr = [];
                          if (is_array($existing_subjects_list)) {
                              foreach ($existing_subjects_list as $s) {
                                  if (!empty($s['subject_name'])) {
                                      $subject_names_arr[] = $s['subject_name'];
                                      $total_max += (float)($s['max_mark'] ?? 0);
                                      $total_ob += (float)($s['obtained_theory'] ?? 0);
                                  }
                              }
                          }

                          // Exam Date fallback
                          $row_exam_date = !empty($data->exam_date) 
                              ? date('Y-m-d', strtotime($data->exam_date)) 
                              : (!empty($data->created_at) ? date('Y-m-d', strtotime($data->created_at)) : '');
                          $row_exam_date_display = !empty($row_exam_date) ? date('d-m-Y', strtotime($row_exam_date)) : '-';
                      @endphp
                      
                      <tr data-class="{{ strtolower($data->standard ?? '') }}"
                          data-section="{{ strtolower($data->section ?? '') }}"
                          data-board="{{ strtolower($data->board_name ?? '') }}"
                          data-exam="{{ strtolower($data->examination_name ?? '') }}"
                          data-date="{{ $row_exam_date }}"
                          data-subjects="{{ strtolower(implode(' ', $subject_names_arr)) }}">
                        <td>{{$key + 1}}</td>
                        <td>
                          <div class="d-flex align-items-center" style="gap:6px;">
                            <a href="javascript:void(0);" 
                               data-id="{{$data->id}}" 
                               data-board_name="{{$data->board_name}}" 
                               data-examination_name="{{$data->examination_name}}" 
                               data-exam_date="{{$row_exam_date}}"
                               data-student_id="{{$data->student_id}}" 
                               data-name="{{$data->name}}" 
                               data-standard="{{$data->standard}}" 
                               data-section="{{$data->section}}" 
                               data-subjects='{{$subjects_json}}'
                               class="edit"
                               title="Edit Marks">
                              <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit" />
                            </a>
                            <a href="javascript:void(0);" data-id="{{$data->id}}" class="delete" title="Delete Record">
                              <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="delete" />
                            </a>
                          </div>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{$data->roll_no ?? 'N/A'}}</span></td>
                        <td><strong>{{$data->name}}</strong></td>
                        <td>{{$data->standard ?? '-'}}</td>
                        <td>{{$data->section ?? '-'}}</td>
                        <td>{{$data->board_name ?? '-'}}</td>
                        <td>{{$data->examination_name ?? '-'}}</td>
                        <td style="white-space:nowrap;">{{$row_exam_date_display}}</td>
                        <td>
                          @if(is_array($existing_subjects_list) && count($existing_subjects_list) > 0)
                            @foreach($existing_subjects_list as $subItem)
                              @if(!empty($subItem['subject_name']))
                                <span class="badge bg-info text-dark badge-subject">
                                  {{$subItem['subject_name']}}: <strong>{{$subItem['obtained_theory'] ?? 0}}</strong>/{{$subItem['max_mark'] ?? 100}}
                                </span>
                              @endif
                            @endforeach
                          @else
                            <span class="text-muted small">-</span>
                          @endif
                        </td>
                        <td style="white-space:nowrap;">
                          @if($total_max > 0)
                            <strong>{{$total_ob}}</strong> / {{$total_max}}
                            <div class="small text-muted">({{ round(($total_ob / $total_max) * 100, 1) }}%)</div>
                          @else
                            -
                          @endif
                        </td>
                        <td class="text-center">
                          <form action="{{url('digitalclass/download-marksheet')}}" method="GET" target="_blank">
                            <input type="hidden" name="marks_id" value="{{$data->id}}" />
                            <input type="hidden" name="student_id" value="{{$data->student_id}}" />
                            <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                            <button type="submit" class="btn btn-sm btn-info text-white receipet">Download Marksheet</button>
                          </form>
                        </td>
                      </tr> 
                      @endforeach 
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Edit Modal -->
          <div class="modal fade" id="edit_modal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h1 class="modal-title fs-5">Edit Marks</h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div> 
                <div class="modal-body">
                  <form method="post" id="edit_form"> 
                      @csrf 
                      <input type="hidden" name="id" id="edit_id" value="">
                      <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
                      <input type="hidden" name="student_id" id="edit_student_id">
                    <fieldset>
                      <div class="row">
                        <div class="col-sm-12">
                          <div class="mb-3">
                            <label class="form-label fw-bold" for="">Student Info</label>
                            <p class="form-control" style="background-color: #eaecf4; cursor: not-allowed; height: 45px; display: flex; align-items: center;">
                              <span id="edit_name" class="fw-bold"></span> &nbsp;|&nbsp; Class: <span id="edit_standard" class="ms-1"></span> &nbsp;|&nbsp; Section: <span id="edit_section" class="ms-1"></span>
                            </p>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-4 col-sm-12">
                          <div class="mb-3">
                            <label class="form-label fw-bold">Board / School Name</label>
                            <input class="form-control" name="board_name" id="edit_board_name" list="board_suggestions" type="text" required style="height: 45px;">
                          </div>
                        </div>
                        <div class="col-md-4 col-sm-12">
                          <div class="mb-3">
                            <label class="form-label fw-bold">Examination Name</label>
                            <input class="form-control" name="examination_name" id="edit_examination_name" list="exam_suggestions" type="text" required style="height: 45px;">
                          </div>
                        </div>
                        <div class="col-md-4 col-sm-12">
                          <div class="mb-3">
                            <label class="form-label fw-bold">Exam Date</label>
                            <input class="form-control" name="exam_date" id="edit_exam_date" type="date" required style="height: 45px;">
                          </div>
                        </div>
                      </div>
                      
                      <!-- DYNAMIC EDIT SUBJECTS -->
                      <div class="mb-2">
                        <label class="form-label fw-bold">Subjects, Max Marks & Obtained Marks</label>
                      </div>
                      <div id="edit_dynamic_subjects_container"></div>
                      <button type="button" class="btn btn-sm btn-dark mb-4" id="edit_add_more_subject">+ Add Subject</button>
                      
                      <div class="d-grid mt-3">
                          <button type="submit" class="btn btn-primary" id="btn_contact">Submit Edits</button>
                      </div>
                    </fieldset>
                  </form>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Delete Modal -->
          <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header">
                  <h1 class="modal-title fs-5">Delete Record</h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div> 
                <form method="POST" id="delete_yes">
                  <div class="modal-body"> 
                      @csrf 
                      <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                      <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
                      <p class="text-center text-dark">Are you sure you want to delete this marks record?</p>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" id="remove">Delete</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </section>
        
        @elseif($plan->package === "Start-Up Plan")
        <a href="javascript:void(0);" class="ifstartup">
          <section>
            <div class="card ifstartup" style="padding:20px;">
              <h3 class="mt-2"><b style="font-size:18px;color:black;">Add Marks <img src="https://img.icons8.com/color/50/000000/lock--v1.png" style="height:30px;width:30px;margin-top: 3px;"></b></h3>
              <p class="text-muted">Please upgrade your plan to access this feature.</p>
            </div>
          </section>
        </a>
        @endif

        <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>
          
        <script>
          // Function to generate dynamic subject row HTML
          function generateSubjectRow(data = {}) {
              let sub = data.subject_name || '';
              let max = data.max_mark || '';
              let ob = data.obtained_theory || ''; 

              return `
                  <div class="row subject-row align-items-end mb-2">
                      <div class="col-sm-4 mb-2">
                          <label class="form-label" style="font-size:12px; font-weight:600;">Subject</label>
                          <input class="form-control form-control-sm" name="subject_name[]" list="subject_suggestions" type="text" value="${sub}" placeholder="Enter subject name" required>
                      </div>
                      <div class="col-sm-3 mb-2">
                          <label class="form-label" style="font-size:12px; font-weight:600;">Max Marks</label>
                          <input class="form-control form-control-sm" name="max_mark[]" type="number" step="any" value="${max}" placeholder="e.g. 100" required>
                      </div>
                      <div class="col-sm-3 mb-2">
                          <label class="form-label" style="font-size:12px; font-weight:600;">Obtained Marks</label>
                          <input class="form-control form-control-sm" name="obmark[]" type="number" step="any" value="${ob}" placeholder="e.g. 85" required>
                      </div>
                      <div class="col-sm-2 mb-2">
                          <button type="button" class="btn btn-sm btn-danger remove-subject" title="Remove Subject">
                              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-circle" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/>
                              </svg>
                          </button>
                      </div>
                  </div>
              `;
          }

          // Filter student dropdown options based on selected Class & Section
          function filterStudentsByClassAndSection() {
              var selectedClass = ($('#add_class').val() || '').trim().toLowerCase();
              var selectedSection = ($('#add_section').val() || '').trim().toLowerCase();
              var $studentSelect = $('#selected_option');

              $studentSelect.find('option').each(function() {
                  var optVal = $(this).val();
                  if (!optVal) {
                      $(this).show();
                      return;
                  }
                  var optClass = ($(this).attr('data-class') || '').trim().toLowerCase();
                  var optSection = ($(this).attr('data-section') || '').trim().toLowerCase();

                  var matchClass = !selectedClass || optClass === selectedClass;
                  var matchSection = !selectedSection || optSection === selectedSection;

                  if (matchClass && matchSection) {
                      $(this).show();
                  } else {
                      $(this).hide();
                  }
              });

              // Reset selected student if hidden
              var currentOption = $studentSelect.find('option:selected');
              if (currentOption.val() && currentOption.css('display') === 'none') {
                  $studentSelect.val('');
              }
          }

          // Apply Table Filtering
          function applyTableFilters() {
              if ($.fn.DataTable && $.fn.DataTable.isDataTable('#myTable2')) {
                  $('#myTable2').DataTable().draw();
              } else {
                  applyPlainTableFilter();
              }
          }

          function applyPlainTableFilter() {
              var fClass = ($('#filter_class').val() || '').trim().toLowerCase();
              var fSection = ($('#filter_section').val() || '').trim().toLowerCase();
              var fBoard = ($('#filter_board_name').val() || '').trim().toLowerCase();
              var fExam = ($('#filter_exam_name').val() || '').trim().toLowerCase();
              var fDate = ($('#filter_exam_date').val() || '').trim();
              var fSub = ($('#filter_subject').val() || '').trim().toLowerCase();

              $('#myTable2 tbody tr').each(function() {
                  var rClass = ($(this).attr('data-class') || '').trim().toLowerCase();
                  var rSection = ($(this).attr('data-section') || '').trim().toLowerCase();
                  var rBoard = ($(this).attr('data-board') || '').trim().toLowerCase();
                  var rExam = ($(this).attr('data-exam') || '').trim().toLowerCase();
                  var rDate = ($(this).attr('data-date') || '').trim();
                  var rSubs = ($(this).attr('data-subjects') || '').trim().toLowerCase();

                  var show = true;
                  if (fClass && rClass !== fClass) show = false;
                  if (fSection && rSection !== fSection) show = false;
                  if (fBoard && rBoard !== fBoard) show = false;
                  if (fExam && rExam !== fExam) show = false;
                  if (fDate && rDate !== fDate) show = false;
                  if (fSub && rSubs.indexOf(fSub) === -1) show = false;

                  $(this).toggle(show);
              });
          }

          $(document).ready(function() {
            // Register DataTables custom filter
            if ($.fn.dataTable && $.fn.dataTable.ext) {
                $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    if (settings.nTable.id !== 'myTable2') {
                        return true;
                    }
                    var fClass = ($('#filter_class').val() || '').trim().toLowerCase();
                    var fSection = ($('#filter_section').val() || '').trim().toLowerCase();
                    var fBoard = ($('#filter_board_name').val() || '').trim().toLowerCase();
                    var fExam = ($('#filter_exam_name').val() || '').trim().toLowerCase();
                    var fDate = ($('#filter_exam_date').val() || '').trim();
                    var fSub = ($('#filter_subject').val() || '').trim().toLowerCase();

                    var row = $(settings.aoData[dataIndex].nTr);
                    var rClass = (row.attr('data-class') || '').trim().toLowerCase();
                    var rSection = (row.attr('data-section') || '').trim().toLowerCase();
                    var rBoard = (row.attr('data-board') || '').trim().toLowerCase();
                    var rExam = (row.attr('data-exam') || '').trim().toLowerCase();
                    var rDate = (row.attr('data-date') || '').trim();
                    var rSubs = (row.attr('data-subjects') || '').trim().toLowerCase();

                    if (fClass && rClass !== fClass) return false;
                    if (fSection && rSection !== fSection) return false;
                    if (fBoard && rBoard !== fBoard) return false;
                    if (fExam && rExam !== fExam) return false;
                    if (fDate && rDate !== fDate) return false;
                    if (fSub && rSubs.indexOf(fSub) === -1) return false;

                    return true;
                });
            }

            // Initial subject row in Add Marks form
            $('.dynamic_subjects_add').append(generateSubjectRow());

            // Add subject button in "Add" form
            $('.add_more_subject_btn').click(function() {
                $('.dynamic_subjects_add').append(generateSubjectRow());
            });

            // Add subject button in "Edit" form
            $('#edit_add_more_subject').click(function() {
                $('#edit_dynamic_subjects_container').append(generateSubjectRow());
            });

            // Remove Subject Button
            $(document).on('click', '.remove-subject', function() {
                $(this).closest('.subject-row').remove();
            });

            // Filter student dropdown when Class or Section changes in Add Marks form
            $('#add_class, #add_section').on('change', function() {
                filterStudentsByClassAndSection();
            });

            // Auto-fill Class and Section if Student is picked first
            $('#selected_option').on('change', function() {
                var $selected = $(this).find('option:selected');
                var sClass = $selected.attr('data-class');
                var sSection = $selected.attr('data-section');
                if (sClass && !$('#add_class').val()) {
                    $('#add_class').val(sClass);
                }
                if (sSection && !$('#add_section').val()) {
                    $('#add_section').val(sSection);
                }
            });

            // Select Criteria Filter Events
            $('#searchButton').on('click', function(e) {
                e.preventDefault();
                applyTableFilters();
            });

            $('#resetButton').on('click', function(e) {
                e.preventDefault();
                $('#filter_class').val('');
                $('#filter_section').val('');
                $('#filter_board_name').val('');
                $('#filter_exam_name').val('');
                $('#filter_exam_date').val('');
                $('#filter_subject').val('');
                applyTableFilters();
            });

            // Instant auto-filter on criteria changes
            $('#filter_class, #filter_section, #filter_board_name, #filter_exam_name, #filter_exam_date, #filter_subject').on('change', function() {
                applyTableFilters();
            });
          });

          // Add Marks AJAX Form Submit
          $('#add_mark_form').submit(function(e) {
            $("#btn_fee").prop('disabled', true);
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
              type: "POST",
              url: "{{url('add_student_marks')}}",
              data: formData,
              processData: false,
              contentType: false,
              dataType: 'json',
              success: function(data) {
                swal("Marks Added Successfully", "", "success", { button: "OK" }).then(() => { location.reload(); });
              },
              error: function(errResponse) {
                swal("Something Went Wrong!", "Marks not Submitted", "error");
                $("#btn_fee").prop('disabled', false);
              }
            });
          });

          // Edit Marks Modal Population
          $(document).on('click', '.edit', function(e) {
            e.preventDefault();
            
            $('#edit_id').val($(this).attr("data-id"));
            $('#edit_student_id').val($(this).attr("data-student_id"));
            $('#edit_name').text($(this).attr("data-name"));
            $('#edit_standard').text($(this).attr("data-standard"));
            $('#edit_section').text($(this).attr("data-section"));
            $('#edit_board_name').val($(this).attr("data-board_name"));
            $('#edit_examination_name').val($(this).attr("data-examination_name"));
            $('#edit_exam_date').val($(this).attr("data-exam_date") || '');

            // Parse and build dynamic subjects for the edit modal
            $('#edit_dynamic_subjects_container').empty();
            let subjectsAttr = $(this).attr("data-subjects");
            let subjects = [];
            
            if (subjectsAttr) {
                try {
                    subjects = typeof subjectsAttr === 'string' ? JSON.parse(subjectsAttr) : subjectsAttr;
                } catch(e) {
                    console.error("Error parsing subjects JSON:", e);
                    subjects = [];
                }
            }

            if(subjects && subjects.length > 0) {
                subjects.forEach(function(sub) {
                    $('#edit_dynamic_subjects_container').append(generateSubjectRow(sub));
                });
            } else {
                $('#edit_dynamic_subjects_container').append(generateSubjectRow());
            }

            $('#edit_modal').modal('show');
          });

          // Edit Form Submit
          $('#edit_form').submit(function(e) {
            $("#btn_contact").prop('disabled', true);
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
              type: "POST",
              url: "{{url('edit_marks')}}",
              data: formData,
              processData: false,
              contentType: false,
              dataType: 'json',
              success: function(data) {
                $('#edit_modal').modal('hide');
                swal("Mark Updated Successfully", "", "success", { button: "OK" }).then(() => { location.reload(); });
              },
              error: function(errResponse) {
                swal("Something Went Wrong!", "", "error");
                $("#btn_contact").prop('disabled', false);
              }
            });
          });

          // Delete Record Modal
          $(document).on('click', '.delete', function(e) {
            $('#deleted_id').val($(this).attr("data-id"));
            $('#deleteModal').modal('show');
          });

          $('#delete_yes').submit(function(e) {
            $("#remove").prop('disabled', true);
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
              type: "POST",
              url: "{{url('digitalclass/delete_marks')}}",
              data: formData,
              processData: false,
              contentType: false,
              dataType: 'json',
              success: function(data) {
                $('#deleteModal').modal('hide');
                swal("Data Deleted Successfully", "", "success", { button: "OK" }).then(() => { location.reload(); });
              },
              error: function(errResponse) {
                swal("Something Went Wrong!", "Data not deleted", "error");
                $("#remove").prop('disabled', false);
              }
            });
          });
          
          $(document).on('click', '.all_plan_modal, .ifstartup', function(e) {
            $('#getpremiummodal').modal('show');
          });
          $(document).on('click', '.common_modal_btn', function() {
            $("#commonmodal").modal('show');
          });
        </script>
      </body>
    </div>
    <div class="content-backdrop fade"></div>
  </div>
</div> 
@endsection 
@endforeach 
@else 
<script>window.location = "{{ url('admin/login')}}";</script> 
@endif