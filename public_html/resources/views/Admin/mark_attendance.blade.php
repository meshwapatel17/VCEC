@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')

<style>
  /* Dynamic status dropdown color classes */
  .status-select.bg-present { background-color: #d1e7dd !important; color: #0f5132 !important; border-color: #badbcc !important; font-weight: 600; }
  .status-select.bg-absent { background-color: #f8d7da !important; color: #842029 !important; border-color: #f5c2c7 !important; font-weight: 600; }
  .status-select.bg-halfday { background-color: #fff3cd !important; color: #664d03 !important; border-color: #ffecb5 !important; font-weight: 600; }
  .status-select.bg-leave { background-color: #cff4fc !important; color: #055160 !important; border-color: #b6effb !important; font-weight: 600; }
  .status-select.bg-default { background-color: #fff !important; color: #212529 !important; }
</style>

<div class="layout-page">
  <div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
      
      <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
          <h4 class="m-0 fw-bold text-dark">Mark Staff Attendance</h4>
          
          <!-- Date Picker Filter -->
          <div class="d-flex align-items-center gap-2">
            <label class="fw-semibold small mb-0">Select Date:</label>
            <input type="date" id="attendance_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
          </div>
        </div>

        <div class="card-body">
          <form id="attendance_form">
            @csrf
            <input type="hidden" id="affiliate_id" value="{{ $adminlogin->id }}">
            
            <!-- BULK ACTION BAR -->
            <div class="row align-items-center mb-3 p-3 bg-light rounded-2 border">
              <div class="col-md-5 mb-2 mb-md-0">
                <span class="fw-semibold text-dark small"><i class="bx bx-check-double me-1"></i> Bulk Action: Select rows or apply to all</span>
              </div>
              <div class="col-md-4 mb-2 mb-md-0">
                <select id="bulk_status_select" class="form-select form-select-sm">
                  <option value="Present">Mark Status as Present</option>
                  <option value="Absent">Mark Status as Absent</option>
                  <option value="Half Day">Mark Status as Half Day</option>
                  <option value="On Leave">Mark Status as On Leave</option>
                </select>
              </div>
              <div class="col-md-3 text-md-end">
                <button type="button" id="apply_bulk_btn" class="btn btn-sm btn-dark w-100">Apply to Selected</button>
              </div>
            </div>

            <div class="table-responsive">
              <table class="table table-bordered table-striped align-middle" width="100%" cellspacing="0">
                <thead>
                  <tr class="table-secondary">
                    <th width="5%" class="text-center">
                      <input type="checkbox" id="select_all_checkbox" class="form-check-input" title="Select All">
                    </th>
                    <th width="5%">#</th>
                    <th width="30%">Staff Name & Role</th>
                    <th width="25%">Attendance Status</th>
                    <th width="17%">Punch In</th>
                    <th width="18%">Punch Out</th>
                  </tr>
                </thead>
                <tbody id="staff_attendance_list">
                  <!-- Dynamically loaded via JavaScript -->
                  <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Loading staff list...</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="text-end mt-3">
              <button type="submit" class="btn btn-primary px-4" id="save_attendance_btn">Save Attendance</button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<script>
$(document).ready(function() {
    loadStaffAttendance();

    // Reload staff list when date changes
    $('#attendance_date').change(function() {
        loadStaffAttendance();
    });

    // Master Select-All Checkbox Toggle
    $(document).on('change', '#select_all_checkbox', function() {
        $('.row-checkbox').prop('checked', $(this).is(':checked'));
    });

    // Helper function to get current time in 24-hour format (HH:MM) required for HTML time inputs
    function getCurrentTimeString() {
        let now = new Date();
        let hours = String(now.getHours()).padStart(2, '0');
        let minutes = String(now.getMinutes()).padStart(2, '0');
        return hours + ':' + minutes;
    }

    // Helper function to update dropdown colors dynamically and auto-fill time
    function updateDropdownColor(selectElement, isUserAction = false) {
        let val = $(selectElement).val();
        let row = $(selectElement).closest('tr');
        let punchInInput = row.find('.punch-in-input');
        let punchOutInput = row.find('.punch-out-input');

        $(selectElement).removeClass('bg-present bg-absent bg-halfday bg-leave bg-default');
        
        if (val === 'Present' || val === 'Half Day') {
            if (val === 'Present') $(selectElement).addClass('bg-present');
            else $(selectElement).addClass('bg-halfday');

            // Auto-fill current time on change if empty
            if (isUserAction && !punchInInput.val()) {
                punchInInput.val(getCurrentTimeString());
            }
            if (isUserAction && !punchOutInput.val()) {
                punchOutInput.val('17:00'); // Default standard closing time (05:00 PM)
            }
        } else if (val === 'Absent' || val === 'On Leave') {
            if (val === 'Absent') $(selectElement).addClass('bg-absent');
            else $(selectElement).addClass('bg-leave');

            if (isUserAction) {
                punchInInput.val('');
                punchOutInput.val('');
            }
        } else {
            $(selectElement).addClass('bg-default');
        }
    }

    // Bind change event to dynamically update color and auto-timestamp on user selection
    $(document).on('change', '.status-select', function() {
        updateDropdownColor(this, true);
    });

    // Bulk Action Apply Button Logic
    $('#apply_bulk_btn').click(function() {
        let selectedStatus = $('#bulk_status_select').val();
        let checkedRows = $('.row-checkbox:checked');

        let targetRows = checkedRows.length > 0 ? checkedRows.map(function() { return $(this).closest('tr'); }).get() : $('#staff_attendance_list tr');

        targetRows.forEach(function(row) {
            let select = $(row).find('.status-select');
            select.val(selectedStatus);
            updateDropdownColor(select, true);
        });
    });

    function loadStaffAttendance() {
        var affiliate_id = $('#affiliate_id').val();
        var date = $('#attendance_date').val();

        $.ajax({
            type: "POST",
            url: "{{ url('/admin/attendance/get-staff') }}",
            data: {
                _token: "{{ csrf_token() }}",
                affiliate_id: affiliate_id,
                date: date
            },
            success: function(response) {
                var tbody = $('#staff_attendance_list');
                tbody.html('');
                $('#select_all_checkbox').prop('checked', false);

                if(response.data.length === 0) {
                    tbody.append('<tr><td colspan="6" class="text-center py-4 text-muted">No active staff found.</td></tr>');
                    return;
                }

                response.data.forEach(function(item, index) {
                    let currentStatus = item.attendance_value || ''; 
                    
                    let rowHtml = `
                        <tr>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input row-checkbox" value="${item.id}">
                            </td>
                            <td>${index + 1}</td>
                            <td>
                                <span class="fw-bold d-block text-dark">${item.name}</span>
                                <span class="badge bg-primary text-white mt-1" style="font-size:11px;">${item.role}</span>
                            </td>
                            <td>
                                <select name="attendance[${item.id}][status]" class="form-select form-select-sm status-select" required>
                                    <option value="" disabled ${currentStatus === '' ? 'selected' : ''}>-- Select Status --</option>
                                    <option value="Present" ${currentStatus === 'Present' ? 'selected' : ''}>Present</option>
                                    <option value="Absent" ${currentStatus === 'Absent' ? 'selected' : ''}>Absent</option>
                                    <option value="Half Day" ${currentStatus === 'Half Day' ? 'selected' : ''}>Half Day</option>
                                    <option value="On Leave" ${currentStatus === 'On Leave' ? 'selected' : ''}>On Leave</option>
                                </select>
                            </td>
                            <td>
                                <input type="time" name="attendance[${item.id}][punch_in]" class="form-control form-control-sm punch-in-input" value="${item.punch_in || ''}">
                            </td>
                            <td>
                                <input type="time" name="attendance[${item.id}][punch_out]" class="form-control form-control-sm punch-out-input" value="${item.punch_out || ''}">
                            </td>
                        </tr>
                    `;
                    tbody.append(rowHtml);
                    
                    let addedSelect = tbody.find('tr:last').find('.status-select');
                    updateDropdownColor(addedSelect, false);
                });
            }
        });
    }

    // Submit Attendance Form
    $('#attendance_form').submit(function(e) {
        e.preventDefault();
        $('#save_attendance_btn').prop('disabled', true).text('Saving...');

        var formData = {
            _token: "{{ csrf_token() }}",
            affiliate_id: $('#affiliate_id').val(),
            attendance_date: $('#attendance_date').val(),
            attendance: {}
        };

        $('#staff_attendance_list tr').each(function() {
            let select = $(this).find('select');
            let inputs = $(this).find('input[type="time"]');
            if(select.length) {
                let nameAttr = select.attr('name'); 
                let match = nameAttr.match(/\[(.*?)\]/);
                if(match) {
                    let empId = match[1];
                    formData.attendance[empId] = {
                        status: select.val(),
                        punch_in: inputs.eq(0).val(),
                        punch_out: inputs.eq(1).val()
                    };
                }
            }
        });

        $.ajax({
            type: "POST",
            url: "{{ route('admin.attendance.store') }}",
            data: formData,
            success: function(response) {
                if(response.success) {
                    swal("Success!", response.message, "success");
                }
                $('#save_attendance_btn').prop('disabled', false).text('Save Attendance');
            },
            error: function() {
                swal("Error!", "Something went wrong while saving attendance.", "error");
                $('#save_attendance_btn').prop('disabled', false).text('Save Attendance');
            }
        });
    });
});
</script>

@endsection
@endforeach
@else
 <script>window.location = "{{ url('admin/login')}}";</script> 
@endif