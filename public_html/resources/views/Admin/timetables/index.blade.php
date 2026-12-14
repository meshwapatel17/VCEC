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
        .timetable-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .time-slot { min-height: 60px; border-left: 4px solid #0d6efd; }
        .conflict { border-left-color: #dc3545 !important; }
    </style>

<input type="hidden"  id="affiliate_id" value="{{$adminlogin->id}}"  />
 <div class="layout-page">
          <!-- Navbar -->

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
                  <h2 class="mt-2 main_heading"  style="font-size: 22px;font-weight: 300;color: #000000;">{{$formattedDateTime}} </h2>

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


              </ul>
            </div>
          </nav>
          
    <div class="container-fluid py-4">
        <div class="row">
            <!-- Main Table -->
            <div class="col-lg-8">
                <div class="card shadow-lg border-0">
                    <div class="card-header timetable-card text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0" style="color:#ffffff;"><i class="bi bi-table"></i> My Timetable Slots</h4>
                            <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#timetableModal">
                                <i class="bi bi-plus-lg"></i> Add Slot
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="timetableTable">
                                <thead class="">
                                    <tr>
                                        <th width="120">Day</th>
                                        <th width="140">Time Slot</th>
                                        <th width="150">Teacher</th>
                                        <th width="100">Room</th>
                                        <th>Lecture Details</th>
                                        <th width="120">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="timetableBody">
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            <p class="mt-2 mb-0 text-muted">Loading timetable...</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="col-lg-4">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="card shadow h-100 text-center bg-primary text-white">
                            <div class="card-body">
                                <i class="bi bi-person-lines-fill fs-1 opacity-75"></i>
                                <h5 id="totalTeachers" class="mt-2">0</h5>
                                <small>Available Teachers</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card shadow h-100 text-center bg-success text-white">
                            <div class="card-body">
                                <i class="bi bi-building fs-1 opacity-75"></i>
                                <h5 id="totalRooms" class="mt-2">0</h5>
                                <small>Available Rooms</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card shadow">
                            <div class="card-body text-center">
                                <h5 id="totalSlots" class="text-primary mb-1">0</h5>
                                <small>Total Slots Created</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Timetable Modal -->
    @include('Admin.timetables.modal')

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
 <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- REQUIRED: Add jQuery BEFORE this script -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
class TimetableManager {
    constructor() {
        // Get affiliate_id from hidden input
        this.affiliateId = $('#affiliate_id').val();
        
        if (!this.affiliateId) {
            window.location.href = '/admin/login';
            return;
        }
        
        this.init();
    }

    init() {
        this.loadData();
        this.loadDropdowns();
        this.bindEvents();
        this.updateStats();
    }

    // Generic POST request for API calls (dropdowns, data)
    postRequest(url, data = {}) {
        const formData = new FormData();
        formData.append('affiliate_id', this.affiliateId);
        
        Object.keys(data).forEach(key => {
            formData.append(key, data[key]);
        });

        return fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
    }

    loadData() {
        this.postRequest('/timetables/data', { _method: 'POST' })
            .then(res => {
                if (!res.ok) throw new Error('Failed to load data');
                return res.json();
            })
            .then(data => {
                this.renderTable(data);
                this.updateStats(data.length || 0);
            })
            .catch(err => this.showError('Failed to load timetable data'));
    }

    loadDropdowns() {
        Promise.all([
            this.postRequest('/timetables/teachers', { _method: 'POST' }).then(r => r.json()),
            this.postRequest('/timetables/rooms', { _method: 'POST' }).then(r => r.json())
        ]).then(([teachers, rooms]) => {
            this.teachers = teachers || [];
            this.rooms = rooms || [];
            this.renderDropdowns();
            $('#totalTeachers').text(this.teachers.length);
            $('#totalRooms').text(this.rooms.length);
        }).catch(() => {
            this.showToast('danger', 'Failed to load dropdown data');
        });
    }

    renderDropdowns() {
        const $teacherSelect = $('#teacher_id');
        const $roomSelect = $('#room_id');
        
        $teacherSelect.html('<option value="">Select Teacher</option>');
        (this.teachers || []).forEach(t => {
            $teacherSelect.append(`<option value="${t.id}">${t.name}</option>`);
        });
        
        $roomSelect.html('<option value="">Select Room</option>');
        (this.rooms || []).forEach(r => {
            $roomSelect.append(`<option value="${r.id}">${r.room_number || r.room_no || 'N/A'} (${r.capacity || 'N/A'})</option>`);
        });
    }

    renderTable(data) {
        const tbody = document.getElementById('timetableBody');
        if (!data || !data.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-calendar-x fs-1 mb-3 opacity-50"></i>
                        <p class="mb-0">No timetable slots found</p>
                        <small>Create your first slot using the Add button above</small>
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = data.map(item => this.createRow(item)).join('');
    }

    createRow(timetable) {
        return `
            <tr data-id="${timetable.id}">
                <td><span class="badge bg-${this.getDayColor(timetable.day)}">${timetable.day}</span></td>
                <td><strong>${timetable.start_time} - ${timetable.end_time}</strong></td>
                <td>
                    <i class="bi bi-person-fill text-primary"></i> 
                    ${timetable.teacher_name || 'Unassigned'}
                </td>
                <td>
                    <i class="bi bi-door-closed-fill text-success"></i>
                    ${timetable.room_no || timetable.room_no || 'N/A'}
                </td>
                <td class="small">${this.truncate(timetable.lecture_details, 40)}</td>
                <td class="d-flex" style="gap:5px;">
                    <button class="btn btn-sm btn-outline-primary me-1 edit-btn" data-id="${timetable.id}" title="Edit">
                        <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/>
                    </button>
                    <button class="btn btn-sm btn-outline-danger delete-btn" data-id="${timetable.id}" title="Delete">
                         <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/> 
                    </button>
                </td>
            </tr>
        `;
    }

    getDayColor(day) {
        const colors = {
            'Monday': 'info', 'Tuesday': 'primary', 'Wednesday': 'warning',
            'Thursday': 'success', 'Friday': 'danger', 'Saturday': 'secondary'
        };
        return colors[day] || 'secondary';
    }

    bindEvents() {
        // Form submit
        $('#timetableForm').on('submit', (e) => {
            e.preventDefault();
            e.stopPropagation();
            this.save();
        });

        // Modal events - FIXED BACKDROP ISSUE
        $('#timetableModal').on('hidden.bs.modal', (e) => {
            this.resetForm();
            // Force cleanup
            setTimeout(() => {
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open').css({'padding-right': '', 'overflow': 'auto'});
            }, 100);
        });

        $('#timetableModal').on('show.bs.modal', () => {
            $('.modal-backdrop').not('.modal-stack').remove();
        });

        // Dynamic edit/delete buttons
        $(document).on('click', '.edit-btn', (e) => {
            const id = $(e.currentTarget).data('id');
            this.edit(id);
        });

        $(document).on('click', '.delete-btn', (e) => {
            const id = $(e.currentTarget).data('id');
            this.del(id);
        });
    }

    edit(id) {
        this.postRequest(`/timetables/${id}/edit`, { _method: 'GET' })
            .then(r => {
                if (!r.ok) throw new Error('Failed to load');
                return r.json();
            })
            .then(data => {
                $('#timetable_id').val(data.id);
                $('#day').val(data.day);
                $('#start_time').val(data.start_time);
                $('#end_time').val(data.end_time);
                $('#teacher_id').val(data.teacher_id);
                $('#room_id').val(data.room_id);
                $('#lecture_details').val(data.lecture_details);
                
                $('#modalTitle').text('Edit Timetable Slot');
                $('#submitBtn span#submitText').text('Update Slot');
                $('#submitBtn i.bi').removeClass('bi-plus-circle').addClass('bi-check-lg');
                
                const modal = new bootstrap.Modal(document.getElementById('timetableModal'));
                modal.show();
            })
            .catch(err => this.showToast('danger', 'Failed to load edit data'));
    }

    del(id) {
        if (!confirm('Delete this timetable slot?')) return;
        
        this.postRequest(`/timetables/delete/${id}`, { _method: 'POST' })
            .then(r => {
                if (!r.ok) throw new Error('Delete failed');
                return r.json();
            })
            .then(data => {
                if (data.success) {
                    this.showToast('success', data.message);
                    this.loadData();
                }
            })
            .catch(() => this.showToast('danger', 'Delete failed'));
    }

    // ✅ FIXED SAVE - Direct form data + backdrop fix
    save() {
        const $form = document.getElementById('timetableForm');
        const id = $('#timetable_id').val();
        const url = id ? `/timetables/${id}` : '/timetables';
        
        this.setLoading(true);
        
        const formData = new FormData($form);
        formData.append('_method', id ? 'PUT' : 'POST');
        
        fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(r => {
            if (!r.ok) {
                return r.json().then(err => { 
                    throw new Error(err.message || 'Operation failed') 
                });
            }
            return r.json();
        })
        .then(data => {
            this.setLoading(false);
            
            if (data.success) {
                this.showToast('success', data.message);
                
                // ✅ FIXED MODAL BACKDROP
                const modalElement = document.getElementById('timetableModal');
                const modal = bootstrap.Modal.getInstance(modalElement);
                
                if (modal) {
                    modal.hide();
                } else {
                    bootstrap.Modal.getOrCreateInstance(modalElement).hide();
                }
                
                // Force backdrop cleanup
                setTimeout(() => {
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open').css({
                        'padding-right': '',
                        'overflow': 'auto'
                    });
                }, 150);
                
                this.resetForm();
                this.loadData();
            }
        })
        .catch(err => {
            this.setLoading(false);
            this.showToast('danger', err.message || 'Operation failed');
        });
    }

    resetForm() {
        $('#timetableForm')[0].reset();
        $('#timetable_id').val('');
        $('#modalTitle').text('Add New Timetable Slot');
        $('#submitBtn').html('<i class="bi bi-plus-circle me-2"></i><span>Add Slot</span>');
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').hide();
    }

    setLoading(loading) {
        const $spinner = $('#spinner');
        const $submitBtn = $('#submitBtn');
        
        if (loading) {
            $spinner.removeClass('d-none');
            $submitBtn.prop('disabled', true);
        } else {
            $spinner.addClass('d-none');
            $submitBtn.prop('disabled', false);
        }
    }

    updateStats(total = 0) {
        $('#totalSlots').text(total);
    }

    showToast(type, message) {
        const icon = type === 'success' ? 'check-circle' : 'exclamation-triangle';
        const toast = $(`
            <div class="alert alert-${type} alert-dismissible fade show position-fixed shadow-lg" 
                 style="top: 90px; right: 20px; z-index: 99999; min-width: 320px; max-width: 400px;">
                <i class="bi bi-${icon}-fill me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
        
        $('body').append(toast);
        setTimeout(() => {
            toast.alert('close');
        }, 4000);
    }

    showError(message) {
        $('#timetableBody').html(`
            <tr>
                <td colspan="6" class="text-center py-5 text-danger">
                    <i class="bi bi-exclamation-triangle fs-1 mb-3"></i>
                    <h6 class="mb-1">${message}</h6>
                    <small class="text-muted">Please try refreshing the page</small>
                </td>
            </tr>
        `);
    }

    truncate(text, len) {
        return text ? (text.length > len ? text.slice(0, len) + '...' : text) : '';
    }
}

// Initialize when DOM is ready
$(document).ready(function() {
    window.timetableManager = new TimetableManager();
});
</script>




    
   
   </div> 

@endsection
@endforeach
@else
 <script>
window.location = "{{ url('admin/login')}}";
</script> @endif