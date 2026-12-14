@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php
$affiliateId = $teacherlogin->affiliate_id;
$admission = DB::table('app_program_enquiries')
        ->where('is_admission','=','1')
        ->where('status','=','DONE')
        ->where('delete_status','=','0')
->where('affiliate_id',$teacherlogin->affiliate_id)
->orderBy('id', 'desc')->get();


$plan = DB::table('app_program_premuim')
->where('affiliate_id',$teacherlogin->affiliate_id)->first();


 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));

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
    .container{
        padding:unset !important;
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
</style>

 <div class="layout-page">
          <!-- Navbar -->

        
          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
           
 <body>
      @if($plan === null) 
      <a href="javascript:void(0);" class="all_plan_modal">
      <section class="main" style="">
        <!-- Begin Page Content -->
       
          <!-- DataTales Example -->
          <div class="card shadow mb-4 all_plan_modal">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
                <b style="font-size:18px;">Generate Admit Card List</b>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Generate Card</th>
                      <th> Admission no.</th>
                      <th> Roll no.</th>
                      <th>Name</th>
                      <th>Photo</th>
                      <th>Class</th>
                      <th>Section</th>
                      <th>D.O.B.</th>
                      <th>Phone</th>
                      <th>Email</th>
                      <th>Gender</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($admission as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td class="d-flex">
                        <form method="POST" action="{{url('generate-admit-card')}}"> @csrf <input type="hidden" name="admission_no" value="{{$data->admission_no}}" />
                          <input type="hidden" name="student_id" value="{{$data->id}}" />
                          <input type="hidden" name="standard" value="{{$data->standard}}" />
                          <button type="submit" class="btn btn-success " >Generate</button>
                        </form>
                      </td>
                      <td>{{$data->admission_no}}</td>
                      <td>{{$data->roll_no}}</td>
                      <td>{{$data->name }}</td>
                      <td>
                        <img src="{{$data->photo}}" width="80" height="90"/>
                      </td>
                      <td>{{$data->standard}}</td>
                      <td>{{$data->section}}</td>
                      <td>{{$data->dob}}</td>
                      <td>{{$data->phone}}</td>
                      <td>{{$data->email}}</td>
                      <td>{{$data->gender}}</td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
     
        <!-- /.container-fluid -->
      </section>
    </a>
    @else 
    @if($plan->package === "Premium") 
    <section class="main" style="">
      <!-- Begin Page Content -->
     
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;">Generate Admit Card List</b>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'generate_admit_list']) }}">
                  <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1" /></a>
                  <thead>
                    <tr>
                      <th style="white-space: pre !important;">Sr no.</th>
                      <th style="white-space: pre !important;">Generate Card</th>
                      <th style="white-space: pre !important;"> Admission no.</th>
                      <th style="white-space: pre !important;"> Roll no.</th>
                      <th>Name</th>
                      <th>Photo</th>
                      <th>Class</th>
                      <th>Section</th>
                      <th>D.O.B.</th>
                      <th>Phone</th>
                      <th>Email</th>
                      <th>Gender</th>
                    </tr>
                  </thead>
                  <tbody>
                       @foreach($admission as $key=>$data)
                       <tr>
                      <td>{{$key+1}}</td>
                      <td class="d-flex">
                        <form method="POST" action="{{url('generate-admit-card')}}"> @csrf <input type="hidden" name="admission_no" value="{{$data->admission_no}}" />
                          <input type="hidden" name="student_id" value="{{$data->id}}" />
                          <input type="hidden" name="standard" value="{{$data->standard}}" />
                          <button type="submit" class="btn btn-sm btn-success "  >Generate</button>
                        </form>
                      </td>
                      <td style="white-space: pre !important;">{{$data->admission_no}}</td>
                      <td style="white-space: pre !important;">{{$data->roll_no}}</td>
                      <td style="white-space: pre !important;">{{$data->name }}</td>
                      <td>
                        <img src="{{$data->photo}}" style="object-fit:contain;" width="100" height="80"/>
                      </td>
                      <td>{{$data->standard}}</td>
                      <td>{{$data->section}}</td>
                      <td>{{$data->dob}}</td>
                      <td>{{$data->phone}}</td>
                      <td>{{$data->email}}</td>
                      <td>{{$data->gender}}</td>
                    </tr>
                    @endforeach 
                    </tbody>
              </table>
            </div>
          </div>
        </div>
      
      <!-- /.container-fluid -->
    </section>
    @elseif($plan->package === "Free Trial")
    <section class="main" style="">
      <!-- Begin Page Content -->
   
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;">Generate Admit Card List</b>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Generate Card</th>
                    <th> Admission no.</th>
                    <th> Roll no.</th>
                    <th>Name</th>
                    <th>Photo</th>
                    <th>Class</th>
                    <th>Section</th>
                    <th>D.O.B.</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Gender</th>
                  </tr>
                </thead>
                <tbody> @foreach($admission as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td class="d-flex">
                      <form method="POST" action="{{url('generate-admit-card')}}"> @csrf <input type="hidden" name="admission_no" value="{{$data->admission_no}}" />
                        <input type="hidden" name="student_id" value="{{$data->id}}" />
                        <input type="hidden" name="standard" value="{{$data->standard}}" />
                        <button type="submit" class="btn btn-success ">Generate</button>
                      </form>
                    </td>
                    <td>{{$data->admission_no}}</td>
                    <td>{{$data->roll_no}}</td>
                    <td>{{$data->name }}</td>
                    <td>
                      <img src="{{$data->photo}}" width="80" />
                    </td>
                    <td>{{$data->standard}}</td>
                    <td>{{$data->section}}</td>
                    <td>{{$data->dob}}</td>
                    <td>{{$data->phone}}</td>
                    <td>{{$data->email}}</td>
                    <td>{{$data->gender}}</td>
                  </tr> @endforeach </tbody>
              </table>
            </div>
          </div>
        </div>
  
      <!-- /.container-fluid -->
    </section> 
    @elseif($plan->package === "Start-Up Plan")
    <a href="javascript:void(0);" class="ifstartup">
      <section class="main" style="">
        <!-- Begin Page Content -->
      
          <!-- DataTales Example -->
          <div class="card shadow mb-4 ifstartup">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
                <b style="font-size:18px;color:black;">Generate Admit Card List</b>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Generate Card</th>
                      <th> Admission no.</th>
                      <th> Roll no.</th>
                      <th>Name</th>
                      <th>Photo</th>
                      <th>Class</th>
                      <th>Section</th>
                      <th>D.O.B.</th>
                      <th>Phone</th>
                      <th>Email</th>
                      <th>Gender</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($admission as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td class="d-flex">
                        <form method="POST" action="{{url('generate-admit-card')}}"> @csrf <input type="hidden" name="admission_no" value="{{$data->admission_no}}" />
                          <input type="hidden" name="student_id" value="{{$data->id}}" />
                          <input type="hidden" name="standard" value="{{$data->standard}}" />
                          <button type="submit" class="btn btn-success ">Generate</button>
                        </form>
                      </td>
                      <td>{{$data->admission_no}}</td>
                      <td>{{$data->roll_no}}</td>
                      <td>{{$data->name }}</td>
                      <td>
                        <img src="{{$data->photo}}" width="80" />
                      </td>
                      <td>{{$data->standard}}</td>
                      <td>{{$data->section}}</td>
                      <td>{{$data->dob}}</td>
                      <td>{{$data->phone}}</td>
                      <td>{{$data->email}}</td>
                      <td>{{$data->gender}}</td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
   
        <!-- /.container-fluid -->
      </section>
    </a>
    
    @else
    <a href="javascript:void(0);" class="all_plan_modal">
      <section class="main" style="">
        <!-- Begin Page Content -->
    
          <!-- DataTales Example -->
          <div class="card shadow mb-4 all_plan_modal">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
                <b style="font-size:18px;">Generate Admit Card List</b>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Generate Card</th>
                      <th> Admission no.</th>
                      <th> Roll no.</th>
                      <th>Name</th>
                      <th>Photo</th>
                      <th>Class</th>
                      <th>Section</th>
                      <th>D.O.B.</th>
                      <th>Phone</th>
                      <th>Email</th>
                      <th>Gender</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($admission as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td class="d-flex">
                        <form method="POST" action="{{url('generate-admit-card')}}"> @csrf <input type="hidden" name="admission_no" value="{{$data->admission_no}}" />
                          <input type="hidden" name="student_id" value="{{$data->id}}" />
                          <input type="hidden" name="standard" value="{{$data->standard}}" />
                          <button type="submit" class="btn btn-success ">Generate</button>
                        </form>
                      </td>
                      <td>{{$data->admission_no}}</td>
                      <td>{{$data->roll_no}}</td>
                      <td>{{$data->name }}</td>
                      <td>
                        <img src="{{$data->photo}}" width="80" />
                      </td>
                      <td>{{$data->standard}}</td>
                      <td>{{$data->section}}</td>
                      <td>{{$data->dob}}</td>
                      <td>{{$data->phone}}</td>
                      <td>{{$data->email}}</td>
                      <td>{{$data->gender}}</td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>

        <!-- /.container-fluid -->
      </section>
    </a> 
    
    @endif 
    @endif
    <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
 
 <script>
     
        $('.all_plan_modal').on('click', function(e) {
        $('#getpremiummodal').modal('show');
      });
         $('.ifstartup').on('click', function(e) {
        $('#getpremiummodal').modal('show');
      });
      
      
       $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');

        
  });
 </script>
  </body>
            </div>
            <!-- / Content -->

            

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>

@endsection
 @endforeach
@else
 <script>
window.location = "{{ url('staff/login')}}";
</script> @endif