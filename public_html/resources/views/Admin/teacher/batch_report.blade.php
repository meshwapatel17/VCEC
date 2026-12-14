@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php
$today = \Carbon\Carbon::now()->format('Y-m-d');

$modules = DB::table('app_program_student_class')->where('affiliate_id', $teacherlogin->affiliate_id)->get();

$total_class = DB::table('app_program_batch_attendance')
    ->where('batch_id', $batch->id)
    ->distinct()
    ->count('date');
    
$suspend = DB::table('affiliate_batch_class_suspend')->where('batch_id', $batch->id)->where('dates',$today)->first();
$currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));


@endphp
 <div class="layout-page">
          <!-- Navbar -->

      

<input type="hidden" id="affiliate_id" value="{{$teacherlogin->affiliate_id}}"   />
<input type="hidden" id="staff_id" value="{{$teacherlogin->id}}"   />
<input type="hidden" id="module_id" value="{{$batch->module_id}}"   />
<input type="hidden" id="batch_days" value="{{$batch->days}}"   />
<input type="hidden" id="batch_id" value="{{$batch->id}}"   />
<div class="container mt-2">
    <div class="card p-2">
        
    

                        
           <div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
                                     <h2 style="  text-decoration: underline;">{{$batch->batch_name}} </h2>
                                     <h4><span>Class Scheduled : {{$total_class ?? '0'}}</span></h4>
                                     <div class="row">
                                         
                                         <div class="col-lg-4 mb-2">
<label class="form-label">Software (Module) </label>
<input type="text" class="form-control"  value="{{$batch->module}}" readonly />

                                         </div>
                                         <div class="col-lg-4 mb-2">
<label class="form-label">Teacher  </label>
<input type="text" class="form-control"  value="{{$batch->teacher}}" readonly />

                                         </div>
                                         <div class="col-lg-4 mb-2">
<label class="form-label">Start Date</label>
<input type="date" class="form-control"  value="{{$batch->from_date}}"   />

                                         </div>
                                         <div class="col-lg-4 mb-2">
<label class="form-label">To Date</label>
<input type="date" class="form-control" value="{{$batch->to_date}}"  />

                                         </div>
                                       
                                     
                                         
                                         <div class="col-lg-4 mb-2">
<label class="form-label">Start Time</label>
<input type="time" class="form-control" value="{{$batch->start_time}}"  />

</div>
                                         <div class="col-lg-4 mb-2">
<label class="form-label">End Time</label>
<input type="time" class="form-control" value="{{$batch->end_time}}"    />

</div>
                                         
                                         
                                     </div>
                                 </div>
                  
                        <div class="card-body">
                            
                              <div class="table-responsive">
                               
                               <h5>Class Schedule Details</h5>
                   <table class="table table-bordered" id="myTable_enq" style="width:-webkit-fill-available;" cellspacing="0">

                                    <thead>
                                        <tr>
                                       <th>Sr No.</th>
                                       <th>Date</th>

               
                                          
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      @foreach($class_held as $key=>$data)
                                      <tr>
                                          <td>{{$key + 1}}</td>
                                           <td>{{$data->date}}</td>
                                      </tr>
                                    @endforeach

                                      
                                    </tbody>
                                </table>
                                
                                <nav class="mt-2">
        <ul id="pagination" class="pagination" style="display: flex;
  justify-content: center;">
            <!-- Pagination links will be populated here -->
        </ul>
    </nav>
                            </div>
                            
                            <div class="table-responsive">
                               
                               <h5>Student Attendance Details</h5>
                   <table class="table table-bordered" id="myTable_enq" style="width:-webkit-fill-available;" cellspacing="0">

                                    <thead>
                                        <tr>
                                       <th>Sr No.</th>
                                       <th>Student Name</th>
                                       <th>Date</th>
                                       <th>Attendance</th>
                     
               
                                          
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      @foreach($student_attendance as $key=>$data)
                                      <tr>
                                          <td>{{$key + 1}}</td>
                                          <td>{{$data->student_name}}</td>
                                           <td>{{$data->date}}</td>
                                            <td>{{$data->status}}</td>
                                      </tr>
                                    @endforeach

                                      
                                    </tbody>
                                </table>
                                
                                <nav class="mt-2">
        <ul id="pagination" class="pagination" style="display: flex;
  justify-content: center;">
            <!-- Pagination links will be populated here -->
        </ul>
    </nav>
                            </div>
                        </div>
                    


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

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    
 
        
</script>
@endsection
 @endforeach
@else
 <script>
window.location = "{{ url('staff/login')}}";
</script> @endif
