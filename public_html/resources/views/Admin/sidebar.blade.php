@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
 @php 
 $menubar = DB::table('app_program_sidebar')->where('affiliate_id',$adminlogin->id)->first(); 
 
 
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
        background-color: #ccc;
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
        background-color: #2196F3;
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
           
 <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;">Menubar List</b>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Menu Name</th>
                    <th>Hide / Show</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>1</td>
                    <td> Website Builder</td>
                    <td> @if($menubar == null) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Website_Builder" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else @if($menubar->Website_Builder == 1 ) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Website_Builder" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Website_Builder" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}">
                        <input type="hidden" name="column_name" value="Website_Builder" />
                        <span class="custom-switch-indicator"></span>
                      </label> @endif @endif </td>
                  </tr>
                  <tr>
                    <td>2</td>
                    <td> Front Office</td>
                    <td> @if($menubar == null) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Front_Office" class="custom-switch-input StatusSwitch" value="" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else @if($menubar->Front_Office == 1) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Front_Office" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Front_Office" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}">
                        <span class="custom-switch-indicator"></span>
                      </label> @endif @endif </td>
                  </tr>
                  <tr>
                    <td>3</td>
                    <td> Student Information</td>
                    <td> @if($menubar == null) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Student_Information" class="custom-switch-input StatusSwitch" value="" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else @if($menubar->Student_Information == 1) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Student_Information" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Student_Information" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}">
                        <span class="custom-switch-indicator"></span>
                      </label> @endif @endif </td>
                  </tr>
                  <tr>
                    <td>4</td>
                    <td> Fee Collection</td>
                    <td> @if($menubar == null) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Fee_Collections" class="custom-switch-input StatusSwitch" value="" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else @if($menubar->Fee_Collections == 1) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Fee_Collections" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Fee_Collections" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}">
                        <span class="custom-switch-indicator"></span>
                      </label> @endif @endif </td>
                  </tr>
                  <tr>
                    <td>5</td>
                    <td> Examination</td>
                    <td> @if($menubar == null) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="examination" class="custom-switch-input StatusSwitch" value="" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else @if($menubar->examination == 1) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="examination" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="examination" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}">
                        <span class="custom-switch-indicator"></span>
                      </label> @endif @endif </td>
                  </tr>
                  <tr>
                    <td>6</td>
                    <td> HR Manager</td>
                    <td> @if($menubar == null) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="HR_Manager" class="custom-switch-input StatusSwitch" value="" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else @if($menubar->HR_Manager == 1) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="HR_Manager" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="HR_Manager" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}">
                        <span class="custom-switch-indicator"></span>
                      </label> @endif @endif </td>
                  </tr>

                  <tr>
                    <td>8</td>
                    <td> Attendance</td>
                    <td> @if($menubar == null) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Attendance" class="custom-switch-input StatusSwitch" value="" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else @if($menubar->Attendance == 1) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Attendance" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Attendance" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}">
                        <span class="custom-switch-indicator"></span>
                      </label> @endif @endif </td>
                  </tr>
                  <tr>
                    <td>9</td>
                    <td> Incomes</td>
                    <td> @if($menubar == null) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Incomes" class="custom-switch-input StatusSwitch" value="" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else @if($menubar->Incomes == 1) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Incomes" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Incomes" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}">
                        <span class="custom-switch-indicator"></span>
                      </label> @endif @endif </td>
                  </tr>
                  <tr>
                    <td>10</td>
                    <td> Expenses</td>
                    <td> @if($menubar == null) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Expenses" class="custom-switch-input StatusSwitch" value="" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else @if($menubar->Expenses == 1) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Expenses" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Expenses" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}">
                        <span class="custom-switch-indicator"></span>
                      </label> @endif @endif </td>
                  </tr>
                  <tr>
                    <td>11</td>
                    <td> Communicate</td>
                    <td> @if($menubar == null) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Communicate" class="custom-switch-input StatusSwitch" value="" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else @if($menubar->Communicate == 1) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Communicate" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Communicate" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}">
                        <span class="custom-switch-indicator"></span>
                      </label> @endif @endif </td>
                  </tr>
                  <tr>
                    <td>12</td>
                    <td> Sell Courses</td>
                    <td> @if($menubar == null) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Sell_Courses" class="custom-switch-input StatusSwitch" value="" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else @if($menubar->Sell_Courses == 1) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Sell_Courses" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Sell_Courses" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}">
                        <span class="custom-switch-indicator"></span>
                      </label> @endif @endif </td>
                  </tr>
                  <tr>
                    <td>13</td>
                    <td> Download Center</td>
                    <td> @if($menubar == null) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Download_Center" class="custom-switch-input StatusSwitch" value="" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else @if($menubar->Download_Center == 1) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Download_Center" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Download_Center" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}">
                        <span class="custom-switch-indicator"></span>
                      </label> @endif @endif </td>
                  </tr>

                  <tr>
                    <td>15</td>
                    <td> Staff Management</td>
                    <td> @if($menubar == null) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="staffmanage" class="custom-switch-input StatusSwitch" value="" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else @if($menubar->staffmanage == 1) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="staffmanage" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="staffmanage" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}">
                        <span class="custom-switch-indicator"></span>
                      </label> @endif @endif </td>
                  </tr>
                  <tr>
                    <td>16</td>
                    <td> Shopping</td>
                    <td> @if($menubar == null) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Shopping" class="custom-switch-input StatusSwitch" value="" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else @if($menubar->Shopping == 1) <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Shopping" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}" checked>
                        <span class="custom-switch-indicator" style=""></span>
                      </label> @else <label class="custom-switch">
                        <input type="checkbox" name="custom-switch-checkbox" data-column_name="Shopping" class="custom-switch-input StatusSwitch" value="{{$menubar->id ?? ''}}">
                        <span class="custom-switch-indicator"></span>
                      </label> @endif @endif </td>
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
         <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script>
      // Show And Hide
      $('.StatusSwitch').change(function() {
        var isChecked = $(this).is(':checked');
        var column_name = $(this).attr("data-column_name");
        var switchLabel = this.value;
        if (isChecked == true) {
          checkedVal = 1
        } else {
          checkedVal = 0
        }
        $.ajaxSetup({
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
        });
        $.ajax({
          type: 'get',
          url: "{{url('menubar_status')}}",
          data: {
            checkedVal: checkedVal,
            toggleVal: switchLabel,
            column_name: column_name
          },
          success: function(data) {
            window.location.reload();
          }
        });
      });
      
       $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');

        
  });
    </script>
@endsection
 @endforeach
@else
 <script>
window.location = "{{ url('admin/login')}}";
</script>
@endif