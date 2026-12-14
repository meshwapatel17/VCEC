@if(Session::get('admin_login'))
@foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster')
@section('testcontent')

@php
    $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F');
    $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
@endphp

<div class="layout-page">
    {{-- NAVBAR (keep your existing navbar HTML) --}}

    <input type="hidden" id="affiliate_id" value="{{ $adminlogin->id }}"/>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
           <div class="card p-3">
               
         
            {{-- Date filter form (client-side Ajax only) --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <label>From Date</label>
                    <input type="date" id="from_date" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>To Date</label>
                    <input type="date" id="to_date" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Direction </label>
                    <select class="form-control" id="punchdirection">
                        <option selected disabled >Select </option>
                        <option value="in">Punch In </option>
                        <option value="out">Punch Out </option>
                    </select>
                </div>
                <div class="col-md-3 mt-2 " style="    text-align: start;">
                    <label>&nbsp;</label>
                    <button type="button" id="btnFilter" class="btn btn-primary ">
                        Get Attendance
                    </button>
                       <a href="javascript:void(0);" id="btnExport">
            <img width="30" height="30" src="https://img.icons8.com/color/30/export-excel.png" alt="ms-excel"/>
        </a>
                </div>
          
            </div>
            

       
                <div class="card-header py-3">
                    <h3 class="mt-2 d-flex">
                        <b style="font-size:18px;margin-top:10px;">Total Attendance</b>&ensp;
                        <span style="margin-top: 14px;font-size: 15px;">
                            (<span id="total_count">0</span>)
                        </span>
                    </h3>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="mystudentTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th style="text-align: center;">Sr No.</th>
                                    <th style="text-align: center;">Name</th>
                                    <th style="text-align: center;">Employee Code</th>
                                    <th style="text-align: center;">Time & Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Rows will be appended via Ajax --}}
                            </tbody>
                        </table>
                    </div>
                </div>
           

          </div>
        </div>
        <div class="content-backdrop fade"></div>
    </div>
</div>

{{-- Scripts --}}
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>

<script>
    $(document).ready(function () {

        loadAttendance(); // initial - full range

        $('#btnFilter').on('click', function () {
            loadAttendance();
        });

        function loadAttendance() {
            let affiliate_id = $('#affiliate_id').val();
            let from_date = $('#from_date').val();
            let to_date   = $('#to_date').val();
            let punchdirection   = $('#punchdirection').val();
            let mode      = 'all';  // all / exact / range

            if (from_date && !to_date) {
                // only from_date selected → exact date
                mode   = 'exact';
                to_date = from_date;
            } else if (from_date && to_date) {
                // both selected → range
                mode = 'range';
            } else {
                // none selected → full year (or whatever default)
                from_date = '2026-01-01';
                to_date   = '2026-12-31';
                mode      = 'all';
            }

            $.ajax({
                url: "{{ route('admin.biometric_attendance.data', ':id') }}"
                        .replace(':id', affiliate_id),
                type: 'GET',
                dataType: 'json',
                data: {
                    from_date: from_date,
                    to_date: to_date,
                    punchdirection: punchdirection,
                    mode: mode       // tell backend how to interpret dates
                },
                success: function (res) {
                    let tbody = $('#mystudentTable tbody');
                    tbody.empty();

                    if (!res.data || res.data.length === 0) {
                        $('#total_count').text(0);
                        return;
                    }

                    $.each(res.data, function (index, item) {
                        let row = `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${item.name ?? item.employee_code}</td>
                                <td>${item.employee_code}</td>
                               <td>
    ${item.log_date} -
    <span class="btn btn-sm ${item.punch_direction.toLowerCase() === 'in' ? 'btn-success' : 'btn-danger'}">
        ${item.punch_direction}
    </span>
</td>
                            </tr>
                        `;
                        tbody.append(row);
                    });

                    $('#total_count').text(res.data.length);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                    alert('Error fetching data');
                }
            });
        }
    });
    
    
$('#btnExport').on('click', function () {
    var affiliate_id = $('#affiliate_id').val();
    var from_date    = $('#from_date').val();
    var to_date      = $('#to_date').val();
    var mode         = 'all';

    // mode logic (same as table)
    if (from_date && !to_date) {
        mode   = 'exact';
        to_date = from_date;
    } else if (from_date && to_date) {
        mode = 'range';
    } else {
        from_date = '2025-01-01';
        to_date   = '2025-12-31';
        mode      = 'all';
    }

    $.ajax({
        url: "{{ url('admin/biometric_attendance_export_ajax') }}", // create this route
        type: 'GET',
        data: {
            affiliate_id: affiliate_id,
            from_date: from_date,
            to_date: to_date,
            mode: mode
        },
        success: function (response) {
            // expect JSON: {data: [...]}
            var result = (typeof response === 'string') ? JSON.parse(response) : response;

            if (!result.data || !result.data.length) {
                alert('No data to export');
                return;
            }

            var workbook = XLSX.utils.book_new();

            // optional: clean HTML if any
            var cleanedData = result.data.map(function (row) {
                var cleanedRow = Object.assign({}, row);

                for (var key in cleanedRow) {
                    if (cleanedRow.hasOwnProperty(key) && typeof cleanedRow[key] === 'string') {
                        cleanedRow[key] = cleanedRow[key].replace(/<a\b[^>]*>(.*?)<\/a>/gi, '');
                    }
                }

                return cleanedRow;
            });

            var worksheet = XLSX.utils.json_to_sheet(cleanedData);
            XLSX.utils.book_append_sheet(workbook, worksheet, 'Attendance');

            var excelData = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
            var blob = new Blob([excelData], {
                type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            });

            var isAndroid = /Android/i.test(navigator.userAgent);

            if (isAndroid) {
                var formData = new FormData();
                formData.append('file', blob, 'Biometric_Attendance.xlsx');
                formData.append('affiliate_id', affiliate_id);

                $.ajax({
                    url: "{{ url('save_excel_file/biometric_attendance') }}",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (res) {
                        if (res.data) {
                            var downloadLink = document.createElement('a');
                            downloadLink.href = res.data;
                            downloadLink.download = 'Biometric_Attendance.xlsx';
                            document.body.appendChild(downloadLink);
                            downloadLink.click();
                            document.body.removeChild(downloadLink);
                        } else {
                            alert('File uploaded but no download link found.');
                        }
                    },
                    error: function () {
                        alert('Failed to upload file.');
                    }
                });
            } else {
                saveAs(blob, 'Biometric_Attendance.xlsx');
            }
        },
        error: function () {
            alert('Failed to export data');
        }
    });
});

</script>



@endsection
@endforeach
@else
<script>
    window.location = "{{ url('admin/login') }}";
</script>
@endif
