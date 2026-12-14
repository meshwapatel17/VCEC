@if(Session::get('student_login'))
@foreach(session()->get('student_login') as $student_login)

@extends('Admin.student.master')

@section('title', 'Marksheet')

@section('testcontent')

@php
$from_date = request('from_date');
$to_date = request('to_date');

$marks_query = DB::table('app_program_student_marks')    
    ->join('app_program_enquiries','app_program_enquiries.id','app_program_student_marks.student_id')    
    ->select(
        'app_program_student_marks.*',
        'app_program_enquiries.name',
        'app_program_enquiries.roll_no',
        'app_program_enquiries.admission_no',
        'app_program_enquiries.section',
        'app_program_enquiries.standard'
    )    
    ->where('app_program_student_marks.affiliate_id', $student_login->affiliate_id)
    ->where('app_program_student_marks.student_id', $student_login->id) 
    ->where('app_program_enquiries.course_status', 0)
    ->where('app_program_enquiries.delete_status', 0);

if (!empty($from_date)) {
    $marks_query->where(function($q) use ($from_date) {
        $q->whereDate('app_program_student_marks.exam_date', '>=', $from_date)
          ->orWhere(function($sub) use ($from_date) {
              $sub->whereNull('app_program_student_marks.exam_date')
                  ->whereDate('app_program_student_marks.created_at', '>=', $from_date);
          });
    });
}

if (!empty($to_date)) {
    $marks_query->where(function($q) use ($to_date) {
        $q->whereDate('app_program_student_marks.exam_date', '<=', $to_date)
          ->orWhere(function($sub) use ($to_date) {
              $sub->whereNull('app_program_student_marks.exam_date')
                  ->whereDate('app_program_student_marks.created_at', '<=', $to_date);
          });
    });
}

$mark_details = $marks_query->orderBy('app_program_student_marks.id', 'desc')->get();   

$currentDateTime = \Carbon\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F'); 
$ongoingSeconds = $currentDateTime->format('s');   
$firstLetter = strtoupper(substr($student_login->name, 0, 1));
@endphp

<style>
  @media only screen and (max-width: 600px) { .main_heading{ display:none; } }
  @media only screen and (max-width: 768px) { .dt-button { display: none !important; } }
  @media only screen and (min-width: 768px) { .mobile_excel { display: none !important; } }
  .container { padding: unset !important; }
  .dt-button { float: right; }
  .buttons-html5 { background: unset; border: unset; }
  .dataTables_filter { margin-bottom: 15px; }
  .marksheet-filter-card {
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e7e7e8;
  }
</style>

<div class="layout-page">
  <div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
      <body>       
        <section>
          <!-- Date Filter Card -->
          <div class="card marksheet-filter-card shadow-sm mb-4">
            <div class="card-body py-3">
              <form method="GET" action="{{ url('student/view/marksheet') }}" id="marksheetDateFilterForm">
                <div class="row g-3 align-items-end">
                  <div class="col-md-4 col-sm-6">
                    <label for="from_date" class="form-label fw-bold mb-1" style="font-size: 13px; color: #566a7f;">
                      <i class="bx bx-calendar me-1"></i> From Date
                    </label>
                    <input type="date" class="form-control" id="from_date" name="from_date" value="{{ request('from_date', $from_date ?? '') }}">
                  </div>
                  <div class="col-md-4 col-sm-6">
                    <label for="to_date" class="form-label fw-bold mb-1" style="font-size: 13px; color: #566a7f;">
                      <i class="bx bx-calendar me-1"></i> To Date
                    </label>
                    <input type="date" class="form-control" id="to_date" name="to_date" value="{{ request('to_date', $to_date ?? '') }}">
                  </div>
                  <div class="col-md-4 col-sm-12 d-flex gap-2">
                    <button type="submit" id="btnFilterDate" class="btn btn-primary flex-grow-1">
                      <i class="bx bx-search-alt me-1"></i> Search
                    </button>
                    <a href="{{ url('student/view/marksheet') }}" id="btnResetFilter" class="btn btn-outline-secondary">
                      <i class="bx bx-reset me-1"></i> Reset
                    </a>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <!-- Marksheets Table Card -->
          <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
              <h3 class="mt-2 mb-0">
                <b style="font-size:18px;">My Marksheets</b>
                <span class="badge bg-primary ms-2" id="marksheetCount">({{ count($mark_details) }})</span>
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" id="myTable2" width="100%" cellspacing="0">
                  <thead class="table-light">
                    <tr>
                      <th style="width: 50px;" class="text-center">#</th>
                      <th>Exam Name</th>
                      <th>Exam Date</th>
                      <th>Roll No</th>
                      <th>Student Name</th>
                      <th>Class</th>
                      <th>Section</th>
                      <th class="text-center">Download Marksheet</th>
                    </tr>
                  </thead>
                  <tbody id="marksheetTableBody">   
                    @forelse($mark_details as $key=>$data)
                    @php
                      $rawDate = !empty($data->exam_date) ? $data->exam_date : (!empty($data->created_at) ? $data->created_at : null);
                      $parsedDate = $rawDate ? \Carbon\Carbon::parse($rawDate)->format('Y-m-d') : '';
                      $displayDate = $rawDate ? \Carbon\Carbon::parse($rawDate)->format('d-m-Y') : '-';
                      $examName = !empty($data->examination_name) ? $data->examination_name : 'Examination';
                    @endphp   
                    <tr class="marksheet-row" data-date="{{ $parsedDate }}">
                      <td class="text-center row-serial">{{$key + 1}}</td>
                      <td><strong>{{ $examName }}</strong></td>
                      <td><span class="badge bg-label-info">{{ $displayDate }}</span></td>
                      <td>{{$data->roll_no ?? '-'}}</td>
                      <td>{{$data->name}}</td>
                      <td>{{$data->standard ?? '-'}}</td>
                      <td>{{$data->section ?? '-'}}</td>
                      <td class="text-center">
                        <form action="{{url('digitalclass/download-marksheet')}}" method="GET" target="_blank">
                          <input type="hidden" name="marks_id" value="{{$data->id}}" />
                          <input type="hidden" name="student_id" value="{{$data->student_id}}" />
                          <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                          <button type="submit" class="btn btn-sm btn-info receipet">
                            <i class="bx bx-download me-1"></i> Download
                          </button>
                        </form>
                      </td>
                    </tr> 
                    @empty
                    <tr id="noRecordsInitial">
                      <td colspan="8" class="text-center py-4 text-muted">
                        <i class="bx bx-info-circle fs-4 d-block mb-1"></i>
                        No marksheets found.
                      </td>
                    </tr>
                    @endforelse
                    <tr id="noRecordsFiltered" style="display: none;">
                      <td colspan="8" class="text-center py-4 text-muted">
                        <i class="bx bx-calendar-x fs-4 d-block mb-1"></i>
                        No marksheets found between the selected dates.
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </section>

        <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>

        <script>
          $(document).ready(function() {
              function applyDateFilter() {
                  var fromDate = $('#from_date').val();
                  var toDate = $('#to_date').val();

                  var visibleCount = 0;
                  var rows = $('.marksheet-row');

                  if (rows.length === 0) return;

                  rows.each(function() {
                      var rowDate = $(this).data('date');
                      var show = true;

                      if (fromDate && rowDate) {
                          if (rowDate < fromDate) show = false;
                      } else if (fromDate && !rowDate) {
                          show = false;
                      }

                      if (toDate && rowDate) {
                          if (rowDate > toDate) show = false;
                      } else if (toDate && !rowDate) {
                          show = false;
                      }

                      if (show) {
                          $(this).show();
                          visibleCount++;
                          $(this).find('.row-serial').text(visibleCount);
                      } else {
                          $(this).hide();
                      }
                  });

                  $('#marksheetCount').text('(' + visibleCount + ')');

                  if (visibleCount === 0) {
                      $('#noRecordsFiltered').show();
                  } else {
                      $('#noRecordsFiltered').hide();
                  }
              }

              // Live client-side filtering on input change
              $('#from_date, #to_date').on('change', function() {
                  applyDateFilter();
              });

              // Initial filter check if dates already present
              if ($('#from_date').val() || $('#to_date').val()) {
                  applyDateFilter();
              }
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
  window.location = "{{ url('student/login')}}";
</script> 
@endif