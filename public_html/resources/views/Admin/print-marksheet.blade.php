@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.master') 
@section('main_material')
@php 
$affiliate_id=$adminlogin->id;
$admission = DB::table('app_program_enquiries')->where('is_admission','=','1')->where('admission_status','=','1')->where('affiliate_id',$adminlogin->id)->get();
    
$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();

@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
#customers {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  /* border: 0px solid #ddd; */
  padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #6c757d;
  color: white;
}

   @media only screen and (max-width: 768px) {
     
        
       
   }
   @media only screen and (min-width: 768px) {
     
          
      }
            .form-control-sm {
    height: 30px !important;
}
a {
    color: #5a5c69;
    text-decoration: none;
    background-color: transparent;
}
a:hover{ 
    color: #5a5c69;
    text-decoration: none;
    background-color: transparent;
}
</style>

</head>
<body>
    
     @if($plan === null)
      <a href="javascript:void(0);"  class="all_plan_modal">
    <section class="main" style="">
      
           <!-- Begin Page Content -->
                <div class="container-fluid">


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4 all_plan_modal">
                        <div class="card-header py-3">
                      <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Generate Marksheet List</b><img src="https://img.icons8.com/color/50/000000/lock--v1.png"/ style=" height:30px;width:30px;margin-top: 3px;"></h3> </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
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
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($admission as $key=>$data)
  <tr>
    <td>{{$key+1}}</td>
    
    <td class="d-flex">
<form method="POST" action="{{url('generate-admit-card')}}">
    @csrf
    <input type="hidden" name="admission_no" value="{{$data->admission_no}}" />
    <input type="hidden" name="standard" value="{{$data->standard}}" />
    <button  type="submit" class="btn btn-success " disabled>Generate</button>

</form>
        </td>
    <td>{{$data->admission_no}}</td>
    <td>{{$data->roll_no}}</td>
    <td>{{$data->name	}}</td>
    <td><img src="{{$data->photo}}" width="80"/></td>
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

                </div>
                <!-- /.container-fluid -->





    </section>
    </a>
    
    @else
       @if($plan->package === "Premium")
    <section class="main" style="">
      
           <!-- Begin Page Content -->
                <div class="container-fluid">


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                      <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Generate Marksheet List</b></h3> </div>
                        <div class="card-body">
                            <div class="table-responsive">
                               <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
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
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($admission as $key=>$data)
  <tr>
    <td>{{$key+1}}</td>
    
    <td class="d-flex">
<form method="POST" action="{{url('generate-admit-card')}}" target="_blank">
    @csrf
    <input type="hidden" name="student_id" value="{{$data->id}}" />
    <input type="hidden" name="admission_no" value="{{$data->admission_no}}" />
    <input type="hidden" name="standard" value="{{$data->standard}}" />
    <button  type="submit" class="btn btn-success ">Generate</button>

</form>
        </td>
    <td>{{$data->admission_no}}</td>
    <td>{{$data->roll_no}}</td>
    <td>{{$data->name	}}</td>
    <td><img src="{{$data->photo}}" width="80"/></td>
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

                </div>
                <!-- /.container-fluid -->





    </section>
    @elseif($plan->package === "Free Trial")
    <section class="main" style="">
      
           <!-- Begin Page Content -->
                <div class="container-fluid">


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                      <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Generate Marksheet List</b></h3> </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                 <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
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
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($admission as $key=>$data)
  <tr>
    <td>{{$key+1}}</td>
    
    <td class="d-flex">
<form method="POST" action="{{url('generate-admit-card')}}">
    @csrf
    <input type="hidden" name="student_id" value="{{$data->id}}" />
    <input type="hidden" name="admission_no" value="{{$data->admission_no}}" />
    <input type="hidden" name="standard" value="{{$data->standard}}" />
    <button  type="submit" class="btn btn-success " >Generate</button>

</form>
        </td>
    <td>{{$data->admission_no}}</td>
    <td>{{$data->roll_no}}</td>
    <td>{{$data->name	}}</td>
    <td><img src="{{$data->photo}}" width="80"/></td>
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

                </div>
                <!-- /.container-fluid -->





    </section>
         @elseif($plan->package === "Start-Up Plan")
             <a href="javascript:void(0);"  class="ifstartup">
  
    <section class="main" style="">
      
           <!-- Begin Page Content -->
                <div class="container-fluid">


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4 ifstartup">
                        <div class="card-header py-3">
                      <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Generate Marksheet List</b><img src="https://img.icons8.com/color/50/000000/lock--v1.png"/ style=" height:30px;width:30px;margin-top: 3px;"></h3> </div>
                        <div class="card-body">
                            <div class="table-responsive">
                             <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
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
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($admission as $key=>$data)
  <tr>
    <td>{{$key+1}}</td>
    
    <td class="d-flex">
<form method="POST" action="{{url('generate-admit-card')}}">
    @csrf
    <input type="hidden" name="admission_no" value="{{$data->admission_no}}" />
    <input type="hidden" name="standard" value="{{$data->standard}}" />
    <button  type="submit" class="btn btn-success " disabled>Generate</button>

</form>
        </td>
    <td>{{$data->admission_no}}</td>
    <td>{{$data->roll_no}}</td>
    <td>{{$data->name	}}</td>
    <td><img src="{{$data->photo}}" width="80"/></td>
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

                </div>
                <!-- /.container-fluid -->





    </section>
          
        
    </a>
    @else
<a href="javascript:void(0);"  class="all_plan_modal">
    <section class="main" style="">
      
           <!-- Begin Page Content -->
                <div class="container-fluid">


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4 all_plan_modal">
                        <div class="card-header py-3">
                      <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Generate Marksheet List</b><img src="https://img.icons8.com/color/50/000000/lock--v1.png"/ style=" height:30px;width:30px;margin-top: 3px;"></h3> </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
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
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($admission as $key=>$data)
  <tr>
    <td>{{$key+1}}</td>
    
    <td class="d-flex">
<form method="POST" action="{{url('generate-admit-card')}}">
    @csrf
    <input type="hidden" name="admission_no" value="{{$data->admission_no}}" />
    <input type="hidden" name="standard" value="{{$data->standard}}" />
    <button  type="submit" class="btn btn-success " disabled>Generate</button>

</form>
        </td>
    <td>{{$data->admission_no}}</td>
    <td>{{$data->roll_no}}</td>
    <td>{{$data->name	}}</td>
    <td><img src="{{$data->photo}}" width="80"/></td>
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

                </div>
                <!-- /.container-fluid -->





    </section>
    </a>
    
    @endif
    
    @endif
    
    
    
        
        
<script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
   <script>
       
       

$('.all_plan_modal').on('click', function(e) {

$('#all_plan_modal').modal('show');

});

$('.ifstartup').on('click', function(e) {
  
$('#ifstartup_modal').modal('show');

});

$('.close_full_modal_buttonn').on('click', function(e) {
$('#all_plan_modal').modal('hide');



});
   </script>
</body>
</html>

@endsection
 @endforeach
@else
 <script>
window.location = "{{ url('admin/login')}}";
</script> @endif