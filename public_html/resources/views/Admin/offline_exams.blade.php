@if(Session::get('admin_login'))
@foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
$plan = DB::table('app_program_premuim')->where('affiliate_id', $adminlogin->id)->first();

$all_student = DB::table('app_program_enquiries')
    ->where('is_admission', '=', '1')
    ->where('admission_status', '=', '1')
    ->where('delete_status', '=', '0')
    ->where('affiliate_id', $adminlogin->id)
    ->orderBy('name', 'asc')
    ->get(); 

// Fetch classes and sections for dropdowns
$student_class = DB::table('app_program_student_class')->where('affiliate_id', $adminlogin->id)->get();
$student_section = DB::table('app_program_student_section')->where('affiliate_id', $adminlogin->id)->get();

// All offline marks for building criteria dropdowns
$offline_marks_all = DB::table('affiliate_offline_student_marks')
    ->leftJoin('app_program_enquiries', 'app_program_enquiries.id', '=', 'affiliate_offline_student_marks.student_id')
    ->where('affiliate_offline_student_marks.affiliate_id', $adminlogin->id)
    ->select(
        'affiliate_offline_student_marks.*',
        'app_program_enquiries.name',
        'app_program_enquiries.roll_no',
        'app_program_enquiries.standard as enquiry_standard',
        'app_program_enquiries.section as enquiry_section'
    )
    ->orderBy('affiliate_offline_student_marks.id', 'desc')
    ->get();

// Distinct available lists
$existing_classes = collect();
if ($student_class->isNotEmpty()) {
    $existing_classes = $student_class->pluck('class_name');
}
$existing_classes = $existing_classes->merge($all_student->pluck('standard'))
    ->merge($offline_marks_all->pluck('standard'))
    ->merge($offline_marks_all->pluck('enquiry_standard'))
    ->filter()->unique()->values();

$existing_sections = collect();
if ($student_section->isNotEmpty()) {
    $existing_sections = $student_section->pluck('section');
}
$existing_sections = $existing_sections->merge($all_student->pluck('section'))
    ->merge($offline_marks_all->pluck('section'))
    ->merge($offline_marks_all->pluck('enquiry_section'))
    ->filter()->unique()->values();

$existing_boards = $offline_marks_all->pluck('board_name')->filter()->unique()->values();
if (!empty($adminlogin->business_name) && !$existing_boards->contains($adminlogin->business_name)) {
    $existing_boards->prepend($adminlogin->business_name);
}

$existing_exams = $offline_marks_all->pluck('examination_name')->filter()->unique()->values();
$existing_dates = $offline_marks_all->pluck('date_of_exam')->filter()->unique()->values();
$existing_subjects = $offline_marks_all->pluck('subject')->filter()->unique()->values();

$currentDateTime = \Carbon\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F');
$ongoingSeconds = $currentDateTime->format('s');
$firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
@endphp

<style>
  @media only screen and (max-width: 600px) { .main_heading { display: none; } }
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
              <h3 class="mt-2"><b style="font-size:18px;">Offline Exams Marks <img src="https://img.icons8.com/color/50/000000/lock--v1.png" style="height:30px;width:30px;margin-top: 3px;"></b></h3>
              <p class="text-muted">Please upgrade your plan to access this feature.</p>
            </div>
          </section>
        </a>
        @elseif($plan->package === "Premium" || $plan->package === "Free Trial")
        <section class="main">
          <div class="container">

            <!-- 1. UPLOAD CSV SHEET OPTION (Collapsible / Top section) -->
            <div class="card shadow mb-4">
              <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h3 class="m-0"><b style="font-size:18px;">Upload Sheet Marks</b></h3>
                <a href="javascript:void(0);" class="btn btn-sm btn-secondary download_format">Download Format</a>
              </div>
              <div class="card-body">
                <form method="post" id="upload_form" enctype="multipart/form-data">
                  @csrf
                  <input type="hidden" name="affiliate_id" id="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                  <div class="row align-items-end">
                    <div class="form-group col-md-9 mb-2">
                      <label class="form-label fw-bold">Upload CSV Sheet</label>
                      <input class="form-control" type="file" name="file_upload" required accept=".csv,.xlsx,.xls" />
                    </div>
                    <div class="form-group col-md-3 mb-2">
                      <button type="submit" class="btn btn-primary w-100" id="btn_upload">
                        <span class="spinner-border spinner-border-sm me-1" style="display:none;" role="status"></span>
                        Upload Sheet
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>

            <!-- 2. ADD MARKS FORM CARD (Exact sequence requested) -->
            <div class="card shadow mb-4" style="padding:20px;">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="m-0"><b style="font-size:18px; color:#333;">Add Marks</b></h3>
              </div>
              
              <form method="post" id="add_form">
                @csrf
                <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                <fieldset>
                  <div class="row">
                    <!-- 1. Class -->
                    <div class="col-md-6 col-sm-12">
                      <div class="mb-3">
                        <label class="form-label fw-bold" for="add_class">1. Class <span class="text-danger">*</span></label>
                        <select class="form-control form-select" name="standard" id="add_class" style="height: 45px;" required>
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
                        <label class="form-label fw-bold" for="date_of_exam">5. Exam Date <span class="text-danger">*</span></label>
                        <input class="form-control" name="date_of_exam" id="date_of_exam" type="date" value="{{ date('Y-m-d') }}" required style="height: 45px;">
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
                  <button type="submit" class="btn btn-primary px-4 py-2" id="btn_contact">Submit Marks</button>
                </fieldset>
              </form>
            </div>

            <!-- 3. TABLE CARD WITH DOWNLOAD OPTIONS & SELECT CRITERIA -->
            <div class="card shadow mb-4">
              <!-- Header with Title & Download Options -->
              <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between" style="background:#ffffff; border-bottom:1px solid #f0f0f0;">
                <div>
                  <h5 class="m-0 font-weight-bold text-dark" style="font-size: 18px;">Offline Exam Marks List</h5>
                  <small class="text-muted">Total Records: <span id="total_inq">{{ count($offline_marks_all) }}</span></small>
                </div>
                <div class="d-flex align-items-center gap-2 mt-2 mt-sm-0">
                  <!-- Excel Download Option -->
                  <a href="javascript:void(0);" class="btn btn-sm btn-success text-white" id="exportButtonExcel" title="Download Excel">
                    <img width="20" height="20" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="Excel" /> Download Excel
                  </a>
                  <!-- PDF Download Option -->
                  <a href="javascript:void(0);" class="btn btn-sm btn-danger text-white" id="exportButtonPdf" title="Download PDF">
                    <img width="20" height="20" src="https://img.icons8.com/color/30/export-pdf.png" alt="PDF" /> Download PDF
                  </a>
                </div>
              </div>

              <!-- SELECT CRITERIA FILTER (Upper side of the table, after download options) -->
              <div class="p-4 select-criteria-box">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h6 class="m-0 fw-bold text-primary" style="font-size: 16px;">
                    <img width="18" height="18" src="https://img.icons8.com/fluency-systems-regular/20/filter--v1.png" style="vertical-align: middle; margin-right: 4px;"/> Select Criteria
                  </h6>
                  <small class="text-muted">Filter offline exam records using the fields below</small>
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

                  <!-- Optional Date Range & Actions -->
                  <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="criteria-label">Date Range (Optional)</label>
                    <div class="input-group input-group-sm">
                      <input type="date" class="form-control" id="enquiryFromDate" title="From Date">
                      <span class="input-group-text">to</span>
                      <input type="date" class="form-control" id="enquiryToDate" title="To Date">
                    </div>
                  </div>

                  <!-- Search keyword input -->
                  <div class="col-lg-5 col-md-6 col-sm-12">
                    <label class="criteria-label">Search Keyword</label>
                    <input type="text" class="form-control form-control-sm search_data" placeholder="Search by Student Name, Roll No, Subject...">
                  </div>

                  <!-- Action Buttons -->
                  <div class="col-lg-3 col-md-12 d-flex align-items-end justify-content-end gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary px-3" id="resetButton">Reset Filters</button>
                    <button type="button" class="btn btn-sm btn-dark px-4" id="searchButton">Search</button>
                  </div>
                </div>
              </div>

              <!-- Marks Table -->
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered table-hover" id="myTable_enq" width="100%" cellspacing="0">
                    <thead class="table-light">
                      <tr>
                        <th style="width: 50px;">Sr no.</th>
                        <th>Roll No</th>
                        <th>Student Name</th>
                        <th>Class</th>
                        <th>Section</th>
                        <th>Board / School</th>
                        <th>Exam Name</th>
                        <th>Exam Date</th>
                        <th>Subject</th>
                        <th>Max Marks</th>
                        <th>Obtained Marks</th>
                        <th style="width: 80px;">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <!-- Dynamic rows loaded via view_expense_api -->
                    </tbody>
                  </table>
                  <ul id="pagination" class="pagination mt-3 justify-content-center">
                    <!-- Pagination links -->
                  </ul>
                </div>
              </div>
            </div>

          </div>
        </section>

        <!-- Edit Modal -->
        <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Offline Marks Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form method="post" id="edit_form">
                  @csrf
                  <input type="hidden" name="id" id="edit_id" value="">
                  <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                  
                  <div class="row">
                    <!-- 1. Class -->
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-bold">1. Class <span class="text-danger">*</span></label>
                      <input class="form-control" type="text" name="standard" id="edit_standard" list="class_suggestions_edit" required />
                      <datalist id="class_suggestions_edit">
                        @foreach($existing_classes as $cls)
                          <option value="{{$cls}}"></option>
                        @endforeach
                      </datalist>
                    </div>

                    <!-- 2. Section -->
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-bold">2. Section <span class="text-danger">*</span></label>
                      <input class="form-control" type="text" name="section" id="edit_section" list="section_suggestions_edit" required />
                      <datalist id="section_suggestions_edit">
                        @foreach($existing_sections as $sec)
                          <option value="{{$sec}}"></option>
                        @endforeach
                      </datalist>
                    </div>

                    <!-- Student Selection -->
                    <div class="col-md-12 mb-3">
                      <label class="form-label fw-bold">Student <span class="text-danger">*</span></label>
                      <select class="form-control form-select" name="student_id" id="edit_student_id" required>
                        @foreach($all_student as $data)
                          <option value="{{$data->id}}">{{$data->name}} - Roll: {{$data->roll_no ?? 'N/A'}} (Class: {{$data->standard}} | Section: {{$data->section}})</option>
                        @endforeach
                      </select>
                    </div>

                    <!-- 3. Board Name -->
                    <div class="col-md-4 mb-3">
                      <label class="form-label fw-bold">3. Board / School Name <span class="text-danger">*</span></label>
                      <input class="form-control" type="text" name="board_name" id="edit_board_name" list="board_suggestions" required />
                    </div>

                    <!-- 4. Exam Name -->
                    <div class="col-md-4 mb-3">
                      <label class="form-label fw-bold">4. Exam Name <span class="text-danger">*</span></label>
                      <input class="form-control" type="text" name="examination_name" id="edit_examination_name" list="exam_suggestions" required />
                    </div>

                    <!-- 5. Exam Date -->
                    <div class="col-md-4 mb-3">
                      <label class="form-label fw-bold">5. Exam Date <span class="text-danger">*</span></label>
                      <input class="form-control" type="date" name="date_of_exam" id="edit_date_of_exam" required />
                    </div>

                    <!-- 6. Subject -->
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-bold">6. Subject <span class="text-danger">*</span></label>
                      <input class="form-control" type="text" name="subject" id="edit_subject" list="subject_suggestions" required />
                    </div>

                    <!-- 7. Maximum Marks -->
                    <div class="col-md-3 mb-3">
                      <label class="form-label fw-bold">7. Maximum Marks <span class="text-danger">*</span></label>
                      <input class="form-control" type="number" name="maximum_marks" id="edit_maximum_marks" min="1" required />
                    </div>

                    <!-- 8. Obtained Marks -->
                    <div class="col-md-3 mb-3">
                      <label class="form-label fw-bold">8. Obtained Marks <span class="text-danger">*</span></label>
                      <input class="form-control" type="number" name="obtained_marks" id="edit_obtained_marks" min="0" required />
                    </div>
                  </div>

                  <div class="text-end mt-3">
                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4" id="editbtn_contact">Update Marks</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>

        <!-- Delete Modal -->
        <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Delete Offline Marks Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <form method="POST" id="delete_yes">
                @csrf
                <div class="modal-body">
                  <input type="hidden" name="id" id="deleted_id" value="" />
                  <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
                  <p class="text-center" style="color:black;font-weight:400;font-size:16px;">Are you sure you want to delete this record? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" class="btn btn-danger" id="remove">Delete Record</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        @elseif($plan->package === "Start-Up Plan")
        <a href="javascript:void(0);" class="ifstartup">
          <section>
            <div class="card ifstartup" style="padding:20px;">
              <h3 class="mt-2"><b style="font-size:18px;color:black;">Offline Exams Marks <img src="https://img.icons8.com/color/50/000000/lock--v1.png" style="height:30px;width:30px;margin-top: 3px;"></b></h3>
              <p class="text-muted">Please upgrade your plan to access this feature.</p>
            </div>
          </section>
        </a>
        @endif

        <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>

        <script>
          const { jsPDF } = window.jspdf || {};
          let currentPage = 1;

          // Dynamic subject row template
          function generateSubjectRow(data = {}) {
              let subName = data.subject_name || '';
              let maxM = data.max_mark !== undefined ? data.max_mark : 100;
              let obM = data.obmark !== undefined ? data.obmark : '';
              return `
                <div class="row g-2 align-items-center mb-2 subject-row">
                  <div class="col-md-5 col-sm-12">
                    <label class="form-label small text-muted mb-1">Subject</label>
                    <input type="text" name="subject_name[]" class="form-control" list="subject_suggestions" placeholder="Subject Name" value="${subName}" required>
                  </div>
                  <div class="col-md-3 col-sm-6">
                    <label class="form-label small text-muted mb-1">Max Marks</label>
                    <input type="number" name="max_mark[]" class="form-control max_marks_input" placeholder="Max" value="${maxM}" required min="1">
                  </div>
                  <div class="col-md-3 col-sm-6">
                    <label class="form-label small text-muted mb-1">Obtained Marks</label>
                    <input type="number" name="obmark[]" class="form-control obtained_marks_input" placeholder="Obt" value="${obM}" required min="0">
                  </div>
                  <div class="col-md-1 col-sm-12 text-center mt-3 mt-md-0">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-subject" title="Remove Subject" style="margin-top:22px;">&times;</button>
                  </div>
                </div>
              `;
          }

          // Filter student dropdown options based on selected Class & Section
          function filterStudentsByClassAndSection() {
              var selectedClass = ($('#add_class').val() || '').trim().toLowerCase();
              var selectedSection = ($('#add_section').val() || '').trim().toLowerCase();

              $('#selected_option option').each(function() {
                  var $opt = $(this);
                  if (!$opt.val()) {
                      $opt.show();
                      return;
                  }
                  var studentClass = ($opt.attr('data-class') || '').trim().toLowerCase();
                  var studentSection = ($opt.attr('data-section') || '').trim().toLowerCase();

                  var show = true;
                  if (selectedClass && studentClass !== selectedClass) show = false;
                  if (selectedSection && studentSection !== selectedSection) show = false;
                  $opt.toggle(show);
              });

              // Reset selected student if currently selected is hidden
              var $current = $('#selected_option option:selected');
              if ($current.val() && !$current.is(':visible')) {
                  $('#selected_option').val('');
              }
          }

          // Server-side AJAX Table Fetcher & Filter
          function view_expense_api(page = 1) {
              currentPage = page;
              var affiliate_id = $("#affiliate_id").val();
              var search_data = $('.search_data').val() || '';
              var fClass = $('#filter_class').val() || '';
              var fSection = $('#filter_section').val() || '';
              var fBoard = $('#filter_board_name').val() || '';
              var fExam = $('#filter_exam_name').val() || '';
              var fDate = $('#filter_exam_date').val() || '';
              var fSubject = $('#filter_subject').val() || '';
              var fromDate = $('#enquiryFromDate').val() || '';
              var toDate = $('#enquiryToDate').val() || '';

              $.ajax({
                  url: "{{ url('partner/view_offline_marks_api') }}",
                  type: 'POST',
                  data: {
                      _token: "{{ csrf_token() }}",
                      affiliate_id: affiliate_id,
                      search: search_data,
                      page: page,
                      standard: fClass,
                      section: fSection,
                      board_name: fBoard,
                      examination_name: fExam,
                      date_of_exam: fDate,
                      subject: fSubject,
                      from_date: fromDate,
                      to_date: toDate
                  },
                  success: function(response) {
                      var tbody = $('#myTable_enq tbody');
                      tbody.empty();
                      $('#total_inq').text(response.total || 0);

                      var total_enquiries = response.total || 0;
                      var per_page = response.per_page || 10;
                      var start_serial_number = total_enquiries - ((page - 1) * per_page);

                      if (!response.data || response.data.length === 0) {
                          tbody.append('<tr><td colspan="12" class="text-center py-4 text-muted">No marks records found for selected criteria.</td></tr>');
                          $('#pagination').empty();
                          return;
                      }

                      $.each(response.data, function(index, data) {
                          let rowClass = data.standard || data.enquiry_standard || 'N/A';
                          let rowSection = data.section || data.enquiry_section || 'N/A';
                          let rowBoard = data.board_name || 'N/A';
                          let rowExam = data.examination_name || 'N/A';
                          let rowDate = data.date_of_exam || 'N/A';

                          let row = `
                              <tr>
                                  <td>${start_serial_number - index}</td>
                                  <td style="white-space:nowrap;">${data.roll_no || 'N/A'}</td>
                                  <td style="white-space:nowrap;"><strong>${data.name}</strong></td>
                                  <td style="white-space:nowrap;"><span class="badge bg-light text-dark border">${rowClass}</span></td>
                                  <td style="white-space:nowrap;"><span class="badge bg-light text-dark border">${rowSection}</span></td>
                                  <td style="white-space:nowrap;">${rowBoard}</td>
                                  <td style="white-space:nowrap;">${rowExam}</td>
                                  <td style="white-space:nowrap;">${rowDate}</td>
                                  <td style="white-space:nowrap;"><span class="badge bg-primary text-white">${data.subject}</span></td>
                                  <td style="white-space:nowrap;">${data.maximum_marks}</td>
                                  <td style="white-space:nowrap;"><strong class="text-success">${data.obtained_marks}</strong></td>
                                  <td class="d-flex" style="gap:5px;">
                                      <a href="javascript:void(0);" 
                                         data-id="${data.id}" 
                                         data-student_id="${data.student_id}" 
                                         data-standard="${data.standard || data.enquiry_standard || ''}" 
                                         data-section="${data.section || data.enquiry_section || ''}" 
                                         data-board_name="${data.board_name || ''}" 
                                         data-examination_name="${data.examination_name || ''}" 
                                         data-name="${data.name}" 
                                         data-subject="${data.subject}" 
                                         data-date_of_exam="${data.date_of_exam}" 
                                         data-maximum_marks="${data.maximum_marks}" 
                                         data-obtained_marks="${data.obtained_marks}" 
                                         class="edit btn btn-sm btn-outline-primary" title="Edit">
                                          <img width="18" height="18" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit" />
                                      </a>
                                      <a href="javascript:void(0);" data-id="${data.id}" class="delete btn btn-sm btn-outline-danger" title="Delete">
                                          <img width="18" height="18" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="trash" />
                                      </a>
                                  </td>
                              </tr>
                          `;
                          tbody.append(row);
                      });

                      renderPagination(response);
                  },
                  error: function() {
                      var tbody = $('#myTable_enq tbody');
                      tbody.empty();
                      tbody.append('<tr><td colspan="12" class="text-center py-4 text-danger">Failed to load records. Please try again.</td></tr>');
                  }
              });
          }

          function renderPagination(response) {
              const pagination = $('#pagination');
              pagination.empty();
              const total = response.last_page;
              const current = response.current_page;
              if (total <= 1) return;

              if (total <= 7) {
                  for (let i = 1; i <= total; i++) {
                      pagination.append(`
                          <li class="page-item ${i === current ? 'active' : ''}">
                              <a class="page-link" href="javascript:void(0);" onclick="view_expense_api(${i})">${i}</a>
                          </li>
                      `);
                  }
              } else {
                  for (let i = 1; i <= 2; i++) {
                      pagination.append(`
                          <li class="page-item ${i === current ? 'active' : ''}">
                              <a class="page-link" href="javascript:void(0);" onclick="view_expense_api(${i})">${i}</a>
                          </li>
                      `);
                  }
                  if (current > 4) {
                      pagination.append(`<li class="page-item disabled"><span class="page-link">...</span></li>`);
                  }
                  for (let i = current - 1; i <= current + 1; i++) {
                      if (i > 2 && i < total - 1) {
                          pagination.append(`
                              <li class="page-item ${i === current ? 'active' : ''}">
                                  <a class="page-link" href="javascript:void(0);" onclick="view_expense_api(${i})">${i}</a>
                              </li>
                          `);
                      }
                  }
                  if (current < total - 3) {
                      pagination.append(`<li class="page-item disabled"><span class="page-link">...</span></li>`);
                  }
                  for (let i = total - 1; i <= total; i++) {
                      pagination.append(`
                          <li class="page-item ${i === current ? 'active' : ''}">
                              <a class="page-link" href="javascript:void(0);" onclick="view_expense_api(${i})">${i}</a>
                          </li>
                      `);
                  }
              }
          }

          $(document).ready(function() {
              // Initial subject row in Add Marks form
              $('.dynamic_subjects_add').append(generateSubjectRow());

              // Add more subject row button
              $('.add_more_subject_btn').click(function() {
                  $('.dynamic_subjects_add').append(generateSubjectRow());
              });

              // Remove subject row
              $(document).on('click', '.remove-subject', function() {
                  if ($('.dynamic_subjects_add .subject-row').length > 1) {
                      $(this).closest('.subject-row').remove();
                  } else {
                      swal("At least one subject is required", "", "info");
                  }
              });

              // Dynamic filtering of student dropdown when Class or Section changes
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

              // Criteria auto-filtering on dropdown changes
              $('#filter_class, #filter_section, #filter_board_name, #filter_exam_name, #filter_exam_date, #filter_subject, #enquiryFromDate, #enquiryToDate').on('change', function() {
                  view_expense_api(1);
              });

              // Search input with debounce
              var searchTimeout;
              $('.search_data').on('keyup', function() {
                  clearTimeout(searchTimeout);
                  searchTimeout = setTimeout(function() {
                      view_expense_api(1);
                  }, 300);
              });

              // Search Button
              $('#searchButton').on('click', function(e) {
                  e.preventDefault();
                  view_expense_api(1);
              });

              // Reset Button
              $('#resetButton').on('click', function(e) {
                  e.preventDefault();
                  $('#filter_class').val('');
                  $('#filter_section').val('');
                  $('#filter_board_name').val('');
                  $('#filter_exam_name').val('');
                  $('#filter_exam_date').val('');
                  $('#filter_subject').val('');
                  $('#enquiryFromDate').val('');
                  $('#enquiryToDate').val('');
                  $('.search_data').val('');
                  view_expense_api(1);
              });

              // Initial load of table
              view_expense_api(1);

              // Add Marks AJAX Form Submit
              $('#add_form').submit(function(e) {
                  e.preventDefault();
                  
                  // Validate that obtained marks <= max marks in every row
                  let hasError = false;
                  $('.dynamic_subjects_add .subject-row').each(function() {
                      let maxMarks = parseFloat($(this).find('.max_marks_input').val());
                      let obtainedMarks = parseFloat($(this).find('.obtained_marks_input').val());
                      if (!isNaN(maxMarks) && !isNaN(obtainedMarks) && obtainedMarks > maxMarks) {
                          hasError = true;
                      }
                  });

                  if (hasError) {
                      swal("Validation Error", "Obtained marks cannot be greater than maximum marks!", "error");
                      return;
                  }

                  $("#btn_contact").prop('disabled', true);
                  var formData = new FormData(this);

                  $.ajax({
                      type: "POST",
                      url: "{{url('add_offline_marks')}}",
                      data: formData,
                      processData: false,
                      contentType: false,
                      dataType: 'json',
                      success: function(data) {
                          swal("Marks Added Successfully", "", "success", { button: "OK" }).then(() => {
                              location.reload();
                          });
                          $("#btn_contact").prop('disabled', false);
                      },
                      error: function() {
                          swal("Something Went Wrong!", "Marks not submitted", "error");
                          $("#btn_contact").prop('disabled', false);
                      }
                  });
              });

              // CSV Upload Form Submit
              $('#upload_form').submit(function(e) {
                  e.preventDefault();
                  $("#btn_upload").prop('disabled', true);
                  $("#btn_upload .spinner-border").show();

                  var formData = new FormData(this);
                  $.ajax({
                      type: "POST",
                      url: "{{url('upload_marks_file')}}",
                      data: formData,
                      processData: false,
                      contentType: false,
                      dataType: 'json',
                      success: function(data) {
                          swal("Marks Uploaded Successfully", "", "success", { button: "OK" }).then(() => {
                              location.reload();
                          });
                          $("#btn_upload").prop('disabled', false);
                          $("#btn_upload .spinner-border").hide();
                      },
                      error: function() {
                          swal("Something Went Wrong!", "Could not upload marks file", "error");
                          $("#btn_upload").prop('disabled', false);
                          $("#btn_upload .spinner-border").hide();
                      }
                  });
              });

              // Edit Click Event
              $(document).on('click', '.edit', function() {
                  $('#edit_id').val($(this).attr("data-id"));
                  $('#edit_student_id').val($(this).attr("data-student_id"));
                  $('#edit_standard').val($(this).attr("data-standard"));
                  $('#edit_section').val($(this).attr("data-section"));
                  $('#edit_board_name').val($(this).attr("data-board_name"));
                  $('#edit_examination_name').val($(this).attr("data-examination_name"));
                  $('#edit_date_of_exam').val($(this).attr("data-date_of_exam"));
                  $('#edit_subject').val($(this).attr("data-subject"));
                  $('#edit_maximum_marks').val($(this).attr("data-maximum_marks"));
                  $('#edit_obtained_marks').val($(this).attr("data-obtained_marks"));
                  $('#edit_modal').modal('show');
              });

              // Edit Form Submit
              $('#edit_form').submit(function(e) {
                  e.preventDefault();
                  let maxMarks = parseFloat($('#edit_maximum_marks').val());
                  let obtainedMarks = parseFloat($('#edit_obtained_marks').val());
                  if (!isNaN(maxMarks) && !isNaN(obtainedMarks) && obtainedMarks > maxMarks) {
                      swal("Validation Error", "Obtained marks cannot be greater than maximum marks!", "error");
                      return;
                  }

                  $("#editbtn_contact").prop('disabled', true);
                  var formData = new FormData(this);

                  $.ajax({
                      type: "POST",
                      url: "{{url('edit_student_offline_marks')}}",
                      data: formData,
                      processData: false,
                      contentType: false,
                      dataType: 'json',
                      success: function() {
                          $('#edit_modal').modal('hide');
                          swal("Details Updated Successfully", "", "success");
                          view_expense_api(currentPage);
                          $("#editbtn_contact").prop('disabled', false);
                      },
                      error: function() {
                          swal("Something Went Wrong!", "", "error");
                          $("#editbtn_contact").prop('disabled', false);
                      }
                  });
              });

              // Delete Click Event
              $(document).on('click', '.delete', function() {
                  $('#deleted_id').val($(this).attr("data-id"));
                  $('#deleteModal').modal('show');
              });

              // Delete Form Submit
              $('#delete_yes').submit(function(e) {
                  e.preventDefault();
                  $("#remove").prop('disabled', true);
                  var formData = new FormData(this);

                  $.ajax({
                      type: "POST",
                      url: "{{url('delete_offline_marks')}}",
                      data: formData,
                      processData: false,
                      contentType: false,
                      dataType: 'json',
                      success: function() {
                          $('#deleteModal').modal('hide');
                          swal("Data Deleted Successfully", "", "success");
                          $("#remove").prop('disabled', false);
                          view_expense_api(currentPage);
                      },
                      error: function() {
                          swal("Something Went Wrong!", "Data not deleted", "error");
                          $("#remove").prop('disabled', false);
                      }
                  });
              });

              // Export to Excel (with active criteria)
              $('#exportButtonExcel').on('click', function() {
                  var affiliate_id = $('#affiliate_id').val();
                  $.ajax({
                      url: "{{url('partner/export_to_excel')}}",
                      type: 'GET',
                      data: {
                          affiliate_id: affiliate_id,
                          data_name: "offline_marks_list",
                          search: $('.search_data').val() || '',
                          standard: $('#filter_class').val() || '',
                          section: $('#filter_section').val() || '',
                          board_name: $('#filter_board_name').val() || '',
                          examination_name: $('#filter_exam_name').val() || '',
                          date_of_exam: $('#filter_exam_date').val() || '',
                          subject: $('#filter_subject').val() || '',
                          from_date: $('#enquiryFromDate').val() || '',
                          to_date: $('#enquiryToDate').val() || ''
                      },
                      success: function(response) {
                          if (response && response.data && response.data.length > 0) {
                              var workbook = XLSX.utils.book_new();
                              var cleanedData = response.data.map(function(row) {
                                  var cleanedRow = Object.assign({}, row);
                                  for (var key in cleanedRow) {
                                      if (cleanedRow.hasOwnProperty(key) && typeof cleanedRow[key] === 'string') {
                                          cleanedRow[key] = cleanedRow[key].replace(/<a\b[^>]*>(.*?)<\/a>/g, '');
                                      }
                                  }
                                  return cleanedRow;
                              });
                              var worksheet = XLSX.utils.json_to_sheet(cleanedData);
                              XLSX.utils.book_append_sheet(workbook, worksheet, 'Offline Marks');
                              var excelData = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
                              var blob = new Blob([excelData], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                              saveAs(blob, 'offline_exam_marks.xlsx');
                          } else {
                              swal("No Data Found", "No records found matching current criteria to export.", "info");
                          }
                      }
                  });
              });

              // Download Format for CSV Upload
              $('.download_format').on('click', function() {
                  var affiliate_id = $('#affiliate_id').val();
                  $.ajax({
                      url: "{{url('partner/export_to_excel')}}",
                      type: 'GET',
                      data: {
                          affiliate_id: affiliate_id,
                          data_name: "format_for_marks_upload"
                      },
                      success: function(response) {
                          if (response && response.data) {
                              var workbook = XLSX.utils.book_new();
                              var worksheet = XLSX.utils.json_to_sheet(response.data);
                              var csvData = XLSX.utils.sheet_to_csv(worksheet);
                              var blob = new Blob([csvData], { type: 'text/csv;charset=utf-8;' });
                              saveAs(blob, 'offline_marks_format.csv');
                          }
                      }
                  });
              });

              // Export to PDF (with active criteria)
              $('#exportButtonPdf').on('click', function() {
                  var affiliate_id = $('#affiliate_id').val();
                  $.ajax({
                      url: "{{url('partner/export_to_excel')}}",
                      type: 'GET',
                      data: {
                          affiliate_id: affiliate_id,
                          data_name: "offline_marks_list",
                          search: $('.search_data').val() || '',
                          standard: $('#filter_class').val() || '',
                          section: $('#filter_section').val() || '',
                          board_name: $('#filter_board_name').val() || '',
                          examination_name: $('#filter_exam_name').val() || '',
                          date_of_exam: $('#filter_exam_date').val() || '',
                          subject: $('#filter_subject').val() || '',
                          from_date: $('#enquiryFromDate').val() || '',
                          to_date: $('#enquiryToDate').val() || ''
                      },
                      success: function(response) {
                          if (response && response.data && response.data.length > 0) {
                              var cleanedData = response.data.map(function(row, index) {
                                  var cleanedRow = Object.assign({}, row);
                                  cleanedRow["Sr No."] = index + 1;
                                  for (var key in cleanedRow) {
                                      if (cleanedRow.hasOwnProperty(key) && typeof cleanedRow[key] === 'string') {
                                          cleanedRow[key] = cleanedRow[key].replace(/<a\b[^>]*>(.*?)<\/a>/g, '');
                                      }
                                  }
                                  return cleanedRow;
                              });

                              let headers = Object.keys(cleanedData[0]);
                              headers = ["Sr No.", ...headers.filter(h => h !== "Sr No.")];
                              const doc = new jsPDF('l', 'mm', 'a4');
                              const fontSize = 8;
                              doc.setFontSize(fontSize);
                              const pageWidth = doc.internal.pageSize.width - 20;
                              const columnWidth = pageWidth / headers.length;

                              doc.autoTable({
                                  head: [headers],
                                  body: cleanedData.map(row => headers.map(header => String(row[header] || ''))),
                                  theme: 'grid',
                                  styles: { fontSize: fontSize, cellPadding: 2, overflow: 'linebreak' },
                                  headStyles: { fillColor: [52, 73, 94], textColor: [255, 255, 255], fontStyle: 'bold' },
                                  columnStyles: headers.reduce((styles, header, index) => {
                                      styles[index] = { cellWidth: columnWidth };
                                      return styles;
                                  }, {}),
                                  margin: { top: 15 },
                                  startY: 15
                              });

                              doc.save('offline_exam_marks.pdf');
                          } else {
                              swal("No Data Found", "No records found matching current criteria to export.", "info");
                          }
                      }
                  });
              });

              // Plan modal triggers
              $('.all_plan_modal, .ifstartup').on('click', function() {
                  $('#getpremiummodal').modal('show');
              });
              $(".common_modal_btn").click(function() {
                  $("#commonmodal").modal('show');
              });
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
<script>
  window.location = "{{ url('admin/login')}}";
</script>
@endif