@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
 @php 

 
 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));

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
        background-color: #dd4b39;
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

      input:checked+.custom-switch-indicator {
        background-color: #57bd20;
      }

      input:checked+.custom-switch-indicator:before {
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

      
          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container flex-grow-1 container-p-y">
           
 <div class="card shadow mb-4 border-0">
          <div class="card-header py-3 d-flex align-items-center justify-content-between flex-wrap gap-2 bg-light border-bottom">
            <div>
              <h5 class="m-0 font-weight-bold text-primary">
                <i class="bx bx-shield-quarter me-1"></i> Module Access Permissions
              </h5>
              <div class="text-muted small mt-1">
                Staff: <strong class="text-dark">{{ $details->name }}</strong> ({{ $details->role }}) &bull; {{ $details->email }}
              </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <button type="button" class="btn btn-sm btn-success" id="btn_grant_all">
                <i class="bx bx-check-double me-1"></i> Grant All
              </button>
              <button type="button" class="btn btn-sm btn-outline-danger" id="btn_revoke_all">
                <i class="bx bx-x-circle me-1"></i> Revoke All
              </button>
              <a href="{{ url('teacher/management') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i> Staff List
              </a>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-hover align-middle mb-0" width="100%" cellspacing="0">
                <thead class="table-light">
                  <tr>
                    <th style="width: 70px;" class="text-center">Sr no.</th>
                    <th>Module Name</th>
                    <th>Sidebar Key</th>
                    <th style="width: 150px;" class="text-center">Access Status</th>
                  </tr>
                </thead>
                <tbody>
                  <!-- 1. Front Office -->
                  <tr>
                    <td class="text-center fw-bold">1</td>
                    <td>
                      <div class="d-flex align-items-center">
                        <i class="bx bx-building fs-4 text-primary me-2"></i>
                        <div>
                          <strong>Front Office</strong>
                          <div class="text-muted small">Admission enquiries, visitor book, phone calls log & setup</div>
                        </div>
                      </div>
                    </td>
                    <td><code>front_office</code></td>
                    <td class="text-center">
                      <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="front_office" class="custom-switch-input StatusSwitch" value="{{$details->id}}" {{ ($details->front_office ?? 0) == '1' ? 'checked' : '' }}>
                        <span class="custom-switch-indicator"></span>
                      </label>
                    </td>
                  </tr>

                  <!-- 2. Student Info -->
                  <tr>
                    <td class="text-center fw-bold">2</td>
                    <td>
                      <div class="d-flex align-items-center">
                        <i class="bx bx-user-check fs-4 text-info me-2"></i>
                        <div>
                          <strong>Student Information</strong>
                          <div class="text-muted small">Student admission, course completed, id cards & setup info</div>
                        </div>
                      </div>
                    </td>
                    <td><code>student_info</code></td>
                    <td class="text-center">
                      <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="student_info" class="custom-switch-input StatusSwitch" value="{{$details->id}}" {{ ($details->student_info ?? 0) == '1' ? 'checked' : '' }}>
                        <span class="custom-switch-indicator"></span>
                      </label>
                    </td>
                  </tr>

                  <!-- 3. Fee Collection -->
                  <tr>
                    <td class="text-center fw-bold">3</td>
                    <td>
                      <div class="d-flex align-items-center">
                        <i class="bx bx-credit-card fs-4 text-success me-2"></i>
                        <div>
                          <strong>Fee Collection</strong>
                          <div class="text-muted small">Collect fees, manage installments, discount & receipts</div>
                        </div>
                      </div>
                    </td>
                    <td><code>fee_collection</code></td>
                    <td class="text-center">
                      <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="fee_collection" class="custom-switch-input StatusSwitch" value="{{$details->id}}" {{ ($details->fee_collection ?? 0) == '1' ? 'checked' : '' }}>
                        <span class="custom-switch-indicator"></span>
                      </label>
                    </td>
                  </tr>

                  <!-- 4. Attendance -->
                  <tr>
                    <td class="text-center fw-bold">4</td>
                    <td>
                      <div class="d-flex align-items-center">
                        <i class="bx bx-calendar-check fs-4 text-warning me-2"></i>
                        <div>
                          <strong>Attendance</strong>
                          <div class="text-muted small">Mark student attendance, view attendance reports & history</div>
                        </div>
                      </div>
                    </td>
                    <td><code>attendance</code></td>
                    <td class="text-center">
                      <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="attendance" class="custom-switch-input StatusSwitch" value="{{$details->id}}" {{ ($details->attendance ?? 0) == '1' ? 'checked' : '' }}>
                        <span class="custom-switch-indicator"></span>
                      </label>
                    </td>
                  </tr>

                  <!-- 5. Examination -->
                  <tr>
                    <td class="text-center fw-bold">5</td>
                    <td>
                      <div class="d-flex align-items-center">
                        <i class="bx bx-edit fs-4 text-danger me-2"></i>
                        <div>
                          <strong>Examination</strong>
                          <div class="text-muted small">Offline examination setup and marks entry</div>
                        </div>
                      </div>
                    </td>
                    <td><code>examination</code></td>
                    <td class="text-center">
                      <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="examination" class="custom-switch-input StatusSwitch" value="{{$details->id}}" {{ ($details->examination ?? 0) == '1' ? 'checked' : '' }}>
                        <span class="custom-switch-indicator"></span>
                      </label>
                    </td>
                  </tr>

                  <!-- 6. Marksheet -->
                  <tr>
                    <td class="text-center fw-bold">6</td>
                    <td>
                      <div class="d-flex align-items-center">
                        <i class="bx bx-bar-chart-alt-2 fs-4 text-primary me-2"></i>
                        <div>
                          <strong>Marksheet</strong>
                          <div class="text-muted small">Generate student marksheets and grade reports</div>
                        </div>
                      </div>
                    </td>
                    <td><code>marksheets</code></td>
                    <td class="text-center">
                      <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="marksheets" class="custom-switch-input StatusSwitch" value="{{$details->id}}" {{ ($details->marksheets ?? 0) == '1' ? 'checked' : '' }}>
                        <span class="custom-switch-indicator"></span>
                      </label>
                    </td>
                  </tr>

                  <!-- 7. Income -->
                  <tr>
                    <td class="text-center fw-bold">7</td>
                    <td>
                      <div class="d-flex align-items-center">
                        <i class="bx bx-money fs-4 text-success me-2"></i>
                        <div>
                          <strong>Incomes</strong>
                          <div class="text-muted small">Record institute revenue, income heads & financial entries</div>
                        </div>
                      </div>
                    </td>
                    <td><code>income</code></td>
                    <td class="text-center">
                      <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="income" class="custom-switch-input StatusSwitch" value="{{$details->id}}" {{ ($details->income ?? 0) == '1' ? 'checked' : '' }}>
                        <span class="custom-switch-indicator"></span>
                      </label>
                    </td>
                  </tr>

                  <!-- 8. Expenses -->
                  <tr>
                    <td class="text-center fw-bold">8</td>
                    <td>
                      <div class="d-flex align-items-center">
                        <i class="bx bx-wallet fs-4 text-danger me-2"></i>
                        <div>
                          <strong>Expenses</strong>
                          <div class="text-muted small">Record institute expenditure, vendor payments & expense heads</div>
                        </div>
                      </div>
                    </td>
                    <td><code>expenses</code></td>
                    <td class="text-center">
                      <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="expenses" class="custom-switch-input StatusSwitch" value="{{$details->id}}" {{ ($details->expenses ?? 0) == '1' ? 'checked' : '' }}>
                        <span class="custom-switch-indicator"></span>
                      </label>
                    </td>
                  </tr>

                  <!-- 9. HR Manager -->
                  <tr>
                    <td class="text-center fw-bold">9</td>
                    <td>
                      <div class="d-flex align-items-center">
                        <i class="bx bx-group fs-4 text-info me-2"></i>
                        <div>
                          <strong>HR Manager</strong>
                          <div class="text-muted small">Staff directory, leave requests, designations & payroll</div>
                        </div>
                      </div>
                    </td>
                    <td><code>hr_manager</code></td>
                    <td class="text-center">
                      <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="hr_manager" class="custom-switch-input StatusSwitch" value="{{$details->id}}" {{ ($details->hr_manager ?? 0) == '1' ? 'checked' : '' }}>
                        <span class="custom-switch-indicator"></span>
                      </label>
                    </td>
                  </tr>

                  <!-- 10. Library -->
                  <tr>
                    <td class="text-center fw-bold">10</td>
                    <td>
                      <div class="d-flex align-items-center">
                        <i class="bx bx-book fs-4 text-secondary me-2"></i>
                        <div>
                          <strong>Library</strong>
                          <div class="text-muted small">Book catalog, book issuing and returns tracking</div>
                        </div>
                      </div>
                    </td>
                    <td><code>library</code></td>
                    <td class="text-center">
                      <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="library" class="custom-switch-input StatusSwitch" value="{{$details->id}}" {{ ($details->library ?? 0) == '1' ? 'checked' : '' }}>
                        <span class="custom-switch-indicator"></span>
                      </label>
                    </td>
                  </tr>

                  <!-- 11. Website Manage -->
                  <tr>
                    <td class="text-center fw-bold">11</td>
                    <td>
                      <div class="d-flex align-items-center">
                        <i class="bx bx-globe fs-4 text-primary me-2"></i>
                        <div>
                          <strong>Website Manage</strong>
                          <div class="text-muted small">Manage institute homepage, courses, blogs & web inquiries</div>
                        </div>
                      </div>
                    </td>
                    <td><code>website_manage</code></td>
                    <td class="text-center">
                      <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="website_manage" class="custom-switch-input StatusSwitch" value="{{$details->id}}" {{ ($details->website_manage ?? 0) == '1' ? 'checked' : '' }}>
                        <span class="custom-switch-indicator"></span>
                      </label>
                    </td>
                  </tr>

                  <!-- 12. Communicate -->
                  <tr>
                    <td class="text-center fw-bold">12</td>
                    <td>
                      <div class="d-flex align-items-center">
                        <i class="bx bx-broadcast fs-4 text-warning me-2"></i>
                        <div>
                          <strong>Communicate</strong>
                          <div class="text-muted small">Notice board announcements, SMS & Email templates</div>
                        </div>
                      </div>
                    </td>
                    <td><code>communicate</code></td>
                    <td class="text-center">
                      <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="communicate" class="custom-switch-input StatusSwitch" value="{{$details->id}}" {{ ($details->communicate ?? 0) == '1' ? 'checked' : '' }}>
                        <span class="custom-switch-indicator"></span>
                      </label>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

            </div>
            <!-- / Content -->

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script>
      // Toggle single module status
      $('.StatusSwitch').change(function() {
        var isChecked = $(this).is(':checked');
        var column_name = $(this).attr("data-column_name");
        var switchLabel = this.value;
        var checkedVal = isChecked ? 1 : 0;

        $.ajaxSetup({
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
        });

        $.ajax({
          type: 'post',
          url: "{{url('teacher/module/status')}}",
          data: {
            status: checkedVal,
            id: switchLabel,
            column_name: column_name
          },
          success: function(data) {
            swal({
              title: isChecked ? "Permission Granted" : "Permission Revoked",
              text: "Module access has been updated successfully.",
              icon: "success",
              timer: 1200,
              buttons: false
            });
          },
          error: function() {
            swal("Error", "Could not update permission", "error");
          }
        });
      });

      // Grant all permissions
      $('#btn_grant_all').click(function() {
        swal({
          title: "Grant All Permissions?",
          text: "This will grant access to all 12 active sidebar modules for {{ $details->name }}.",
          icon: "warning",
          buttons: ["Cancel", "Yes, Grant All"],
          dangerMode: false,
        }).then((willGrant) => {
          if (willGrant) {
            applyBulkPermissions(1);
          }
        });
      });

      // Revoke all permissions
      $('#btn_revoke_all').click(function() {
        swal({
          title: "Revoke All Permissions?",
          text: "This will revoke access to all modules for {{ $details->name }}.",
          icon: "warning",
          buttons: ["Cancel", "Yes, Revoke All"],
          dangerMode: true,
        }).then((willRevoke) => {
          if (willRevoke) {
            applyBulkPermissions(0);
          }
        });
      });

      function applyBulkPermissions(statusVal) {
        $.ajaxSetup({
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
        });

        $.ajax({
          type: 'post',
          url: "{{url('teacher/module/status')}}",
          data: {
            bulk_action: 1,
            status: statusVal,
            id: "{{ $details->id }}"
          },
          success: function(data) {
            $('.StatusSwitch').prop('checked', statusVal == 1);
            swal({
              title: statusVal == 1 ? "All Granted!" : "All Revoked!",
              text: statusVal == 1 ? "All 12 modules are now accessible." : "All module permissions have been removed.",
              icon: "success",
              timer: 1500,
              buttons: false
            });
          },
          error: function() {
            swal("Error", "Could not apply bulk permissions", "error");
          }
        });
      }
    </script>
@endsection
 @endforeach
@else
 <script>
window.location = "{{ url('admin/login')}}";
</script>
@endif