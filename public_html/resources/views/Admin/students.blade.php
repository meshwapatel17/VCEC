@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.master') 
@section('main_material')
@php 
$students = collect();
$plan = null;
try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_students')) {
        $students = DB::table('app_program_students')->where('affiliate_id', $adminlogin->id)->get();
    }
} catch (\Exception $e) {}

try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_premuim')) {
        $plan = DB::table('app_program_premuim')->where('affiliate_id', $adminlogin->id)->first();
    }
} catch (\Exception $e) {}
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
                      <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Students List</b> <a href="javascript:void(0);"  class="btn btn-primary all_plan_modal" style="font-size:10px;">Add New+</a><img src="https://img.icons8.com/color/50/000000/lock--v1.png"/ style=" height:30px;width:30px;margin-top: 3px;"></h3>                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sr no.</th>
                                             <th>Action</th>
                                            <th> Admission no.</th>
                                            <th>Student Name</th>
                                            <th>Class</th>
                                            
                                
                                            <th>D.O.B.</th>
                                            <th>Phone</th>
                                     
                                            <th>Gender</th>
                                            <th>Father Name</th>
                                            <th>Category</th>
                                           
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($students as $key=>$data)
  <tr>
    <td>{{$key+1}}</td>
    
    <td class="d-flex" style="gap:5px;">
        <a href="javascript:void(0);" data-id="{{$data->id}}" data-admission_no="{{$data->admission_no}}" data-student_name="{{$data->student_name}}" data-standard="{{$data->standard}}"
        data-dob="{{$data->dob}}" data-father_name="{{$data->father_name}}" data-phone="{{$data->phone}}" data-gender="{{$data->gender}}" data-category="{{$data->category}}" class="btn btn-info edit">Edit</a>
        <a href="javascript:void(0);" data-id="{{$data->id}}" class="btn btn-danger delete">Delete</a>
        </td>
    <td>{{$data->admission_no}}</td>
    <td>{{$data->student_name}}</td>
    <td>{{$data->standard	}}</td>
    <td>{{$data->dob}}</td>
    <td>{{$data->phone}}</td>
    <td>{{$data->gender}}</td>
    <td>{{$data->father_name}}</td>
    <td>{{$data->category}}</td>

  </tr>
  @endforeach
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->
 <!--Add Modal-->
<div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h3>
Add Student Details</h3>
<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>

</div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="add_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group col-md-6">
<label>Admission No</label>
<input class="form-control" type="number" name="admission_no"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Student Name</label>
<input class="form-control" type="text" name="student_name"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Class</label>
<input class="form-control" type="text" name="standard"   required placeholder=" "/>

</div>
<div class="form-group col-md-6">
<label>Phone</label>
<input class="form-control" type="text" name="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
<span class="Error"></span>
</div>



<div class="form-group col-md-6">
<label>Father Name</label>
<input class="form-control"  type="text" name="father_name"   required placeholder=""/>
<span class="Error"></span>
</div>


<div class="form-group col-md-6">
<label>D.O.B.</label>
<input class="form-control"  type="date" name="dob"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Gender</label>
<select class="form-control" name="gender" aria-label="Default select example">
  <option value="Male">Male</option>
  <option value="Female">Female</option>
</select>
</div>
<div class="form-group col-md-6">
<label>Category</label>
<select class="form-control" name="category" aria-label="Default select example">
  <option value="Science">Science</option>
  <option value="Commerce">Commerce</option>
  <option value="Arts">Arts</option>
  <option value="Others">Others</option>
</select>
</div>


<div class="form-group contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact">Submit Now</button>
</div>
</div>
</form>
</div>
</div>
</div>

</div>
</div>
</div>
 <!--Add Modal -->


<!--Edit Modal-->
<div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h3>
Update Student Details</h3>
<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>

</div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group col-md-6">
<label>Admission No</label>
<input class="form-control" type="number" name="admission_no" id="admission_no"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Student Name</label>
<input class="form-control" type="text" name="student_name"  id="student_name" title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Class</label>
<input class="form-control" type="text" name="standard" id="standard"   required placeholder=" "/>

</div>
<div class="form-group col-md-6">
<label>Phone</label>
<input class="form-control" type="text" name="phone" id="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
<span class="Error"></span>
</div>



<div class="form-group col-md-6">
<label>Father Name</label>
<input class="form-control"  type="text" name="father_name" id="father_name"   required placeholder=""/>
<span class="Error"></span>
</div>


<div class="form-group col-md-6">
<label>D.O.B.</label>
<input class="form-control"  type="date" name="dob" id="dob"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Gender</label>
<select class="form-control" name="gender" id="gender" aria-label="Default select example">
  <option value="Male">Male</option>
  <option value="Female">Female</option>
</select>
</div>
<div class="form-group col-md-6">
<label>Category</label>
<select class="form-control" name="category" id="category" aria-label="Default select example">
  <option value="Science">Science</option>
  <option value="Commerce">Commerce</option>
  <option value="Arts">Arts</option>
  <option value="Others">Others</option>
</select>
</div>


<div class="form-group contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact">Update Now</button>
</div>
</div>
</form>
</div>
</div>
</div>

</div>
</div>
</div>
<!--Edit Modal-->



 <!--Delete Modal-->
 <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cancelModalTitle">Delete Record</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST" id="delete_yes">
      <div class="modal-body">
          
              @csrf
              
                   <input type="hidden" name="deleted_id" id="deleted_id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
          <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary" id="remove">Done</button>
      </div>
          </form>
     
</div>
    </div>
  </div>

 <!--Delete Modal-->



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
                      <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Students List</b> <a href="javascript:void(0);"  class="btn btn-primary add" style="font-size:10px;">Add New+</a></h3>                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sr no.</th>
                                             <th>Action</th>
                                            <th> Admission no.</th>
                                            <th>Student Name</th>
                                            <th>Class</th>
                                            
                                
                                            <th>D.O.B.</th>
                                            <th>Phone</th>
                                     
                                            <th>Gender</th>
                                            <th>Father Name</th>
                                            <th>Category</th>
                                           
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($students as $key=>$data)
  <tr>
    <td>{{$key+1}}</td>
    
    <td class="d-flex" style="gap:5px;">
        <a href="javascript:void(0);" data-id="{{$data->id}}" data-admission_no="{{$data->admission_no}}" data-student_name="{{$data->student_name}}" data-standard="{{$data->standard}}"
        data-dob="{{$data->dob}}" data-father_name="{{$data->father_name}}" data-phone="{{$data->phone}}" data-gender="{{$data->gender}}" data-category="{{$data->category}}" class="btn btn-info edit">Edit</a>
        <a href="javascript:void(0);" data-id="{{$data->id}}" class="btn btn-danger delete">Delete</a>
        </td>
    <td>{{$data->admission_no}}</td>
    <td>{{$data->student_name}}</td>
    <td>{{$data->standard	}}</td>
    <td>{{$data->dob}}</td>
    <td>{{$data->phone}}</td>
    <td>{{$data->gender}}</td>
    <td>{{$data->father_name}}</td>
    <td>{{$data->category}}</td>

  </tr>
  @endforeach
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->
 <!--Add Modal-->
<div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h3>
Add Student Details</h3>
<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>

</div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="add_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group col-md-6">
<label>Admission No</label>
<input class="form-control" type="number" name="admission_no"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Student Name</label>
<input class="form-control" type="text" name="student_name"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Class</label>
<input class="form-control" type="text" name="standard"   required placeholder=" "/>

</div>
<div class="form-group col-md-6">
<label>Phone</label>
<input class="form-control" type="text" name="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
<span class="Error"></span>
</div>



<div class="form-group col-md-6">
<label>Father Name</label>
<input class="form-control"  type="text" name="father_name"   required placeholder=""/>
<span class="Error"></span>
</div>


<div class="form-group col-md-6">
<label>D.O.B.</label>
<input class="form-control"  type="date" name="dob"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Gender</label>
<select class="form-control" name="gender" aria-label="Default select example">
  <option value="Male">Male</option>
  <option value="Female">Female</option>
</select>
</div>
<div class="form-group col-md-6">
<label>Category</label>
<select class="form-control" name="category" aria-label="Default select example">
  <option value="Science">Science</option>
  <option value="Commerce">Commerce</option>
  <option value="Arts">Arts</option>
  <option value="Others">Others</option>
</select>
</div>


<div class="form-group contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact">Submit Now</button>
</div>
</div>
</form>
</div>
</div>
</div>

</div>
</div>
</div>
 <!--Add Modal -->


<!--Edit Modal-->
<div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h3>
Update Student Details</h3>
<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>

</div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group col-md-6">
<label>Admission No</label>
<input class="form-control" type="number" name="admission_no" id="admission_no"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Student Name</label>
<input class="form-control" type="text" name="student_name"  id="student_name" title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Class</label>
<input class="form-control" type="text" name="standard" id="standard"   required placeholder=" "/>

</div>
<div class="form-group col-md-6">
<label>Phone</label>
<input class="form-control" type="text" name="phone" id="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
<span class="Error"></span>
</div>



<div class="form-group col-md-6">
<label>Father Name</label>
<input class="form-control"  type="text" name="father_name" id="father_name"   required placeholder=""/>
<span class="Error"></span>
</div>


<div class="form-group col-md-6">
<label>D.O.B.</label>
<input class="form-control"  type="date" name="dob" id="dob"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Gender</label>
<select class="form-control" name="gender" id="gender" aria-label="Default select example">
  <option value="Male">Male</option>
  <option value="Female">Female</option>
</select>
</div>
<div class="form-group col-md-6">
<label>Category</label>
<select class="form-control" name="category" id="category" aria-label="Default select example">
  <option value="Science">Science</option>
  <option value="Commerce">Commerce</option>
  <option value="Arts">Arts</option>
  <option value="Others">Others</option>
</select>
</div>


<div class="form-group contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact">Update Now</button>
</div>
</div>
</form>
</div>
</div>
</div>

</div>
</div>
</div>
<!--Edit Modal-->



 <!--Delete Modal-->
 <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cancelModalTitle">Delete Record</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST" id="delete_yes">
      <div class="modal-body">
          
              @csrf
              
                   <input type="hidden" name="deleted_id" id="deleted_id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
          <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary" id="remove">Done</button>
      </div>
          </form>
     
</div>
    </div>
  </div>

 <!--Delete Modal-->



    </section>
     
     
       @elseif($plan->package === "Free Trial")
        <section class="main" style="">
      
           <!-- Begin Page Content -->
                <div class="container-fluid">


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                      <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Students List</b> <a href="javascript:void(0);"  class="btn btn-primary add" style="font-size:10px;">Add New+</a></h3>                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sr no.</th>
                                             <th>Action</th>
                                            <th> Admission no.</th>
                                            <th>Student Name</th>
                                            <th>Class</th>
                                            
                                
                                            <th>D.O.B.</th>
                                            <th>Phone</th>
                                     
                                            <th>Gender</th>
                                            <th>Father Name</th>
                                            <th>Category</th>
                                           
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($students as $key=>$data)
  <tr>
    <td>{{$key+1}}</td>
    
    <td class="d-flex" style="gap:5px;">
        <a href="javascript:void(0);" data-id="{{$data->id}}" data-admission_no="{{$data->admission_no}}" data-student_name="{{$data->student_name}}" data-standard="{{$data->standard}}"
        data-dob="{{$data->dob}}" data-father_name="{{$data->father_name}}" data-phone="{{$data->phone}}" data-gender="{{$data->gender}}" data-category="{{$data->category}}" class="btn btn-info edit">Edit</a>
        <a href="javascript:void(0);" data-id="{{$data->id}}" class="btn btn-danger delete">Delete</a>
        </td>
    <td>{{$data->admission_no}}</td>
    <td>{{$data->student_name}}</td>
    <td>{{$data->standard	}}</td>
    <td>{{$data->dob}}</td>
    <td>{{$data->phone}}</td>
    <td>{{$data->gender}}</td>
    <td>{{$data->father_name}}</td>
    <td>{{$data->category}}</td>

  </tr>
  @endforeach
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->
 <!--Add Modal-->
<div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h3>
Add Student Details</h3>
<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>

</div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="add_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group col-md-6">
<label>Admission No</label>
<input class="form-control" type="number" name="admission_no"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Student Name</label>
<input class="form-control" type="text" name="student_name"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Class</label>
<input class="form-control" type="text" name="standard"   required placeholder=" "/>

</div>
<div class="form-group col-md-6">
<label>Phone</label>
<input class="form-control" type="text" name="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
<span class="Error"></span>
</div>



<div class="form-group col-md-6">
<label>Father Name</label>
<input class="form-control"  type="text" name="father_name"   required placeholder=""/>
<span class="Error"></span>
</div>


<div class="form-group col-md-6">
<label>D.O.B.</label>
<input class="form-control"  type="date" name="dob"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Gender</label>
<select class="form-control" name="gender" aria-label="Default select example">
  <option value="Male">Male</option>
  <option value="Female">Female</option>
</select>
</div>
<div class="form-group col-md-6">
<label>Category</label>
<select class="form-control" name="category" aria-label="Default select example">
  <option value="Science">Science</option>
  <option value="Commerce">Commerce</option>
  <option value="Arts">Arts</option>
  <option value="Others">Others</option>
</select>
</div>


<div class="form-group contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact">Submit Now</button>
</div>
</div>
</form>
</div>
</div>
</div>

</div>
</div>
</div>
 <!--Add Modal -->


<!--Edit Modal-->
<div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h3>
Update Student Details</h3>
<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>

</div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group col-md-6">
<label>Admission No</label>
<input class="form-control" type="number" name="admission_no" id="admission_no"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Student Name</label>
<input class="form-control" type="text" name="student_name"  id="student_name" title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Class</label>
<input class="form-control" type="text" name="standard" id="standard"   required placeholder=" "/>

</div>
<div class="form-group col-md-6">
<label>Phone</label>
<input class="form-control" type="text" name="phone" id="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
<span class="Error"></span>
</div>



<div class="form-group col-md-6">
<label>Father Name</label>
<input class="form-control"  type="text" name="father_name" id="father_name"   required placeholder=""/>
<span class="Error"></span>
</div>


<div class="form-group col-md-6">
<label>D.O.B.</label>
<input class="form-control"  type="date" name="dob" id="dob"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Gender</label>
<select class="form-control" name="gender" id="gender" aria-label="Default select example">
  <option value="Male">Male</option>
  <option value="Female">Female</option>
</select>
</div>
<div class="form-group col-md-6">
<label>Category</label>
<select class="form-control" name="category" id="category" aria-label="Default select example">
  <option value="Science">Science</option>
  <option value="Commerce">Commerce</option>
  <option value="Arts">Arts</option>
  <option value="Others">Others</option>
</select>
</div>


<div class="form-group contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact">Update Now</button>
</div>
</div>
</form>
</div>
</div>
</div>

</div>
</div>
</div>
<!--Edit Modal-->



 <!--Delete Modal-->
 <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cancelModalTitle">Delete Record</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST" id="delete_yes">
      <div class="modal-body">
          
              @csrf
              
                   <input type="hidden" name="deleted_id" id="deleted_id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
          <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary" id="remove">Done</button>
      </div>
          </form>
     
</div>
    </div>
  </div>

 <!--Delete Modal-->



    </section>
       
    @elseif($plan->package === "Start-Up Plan")
     <a href="javascript:void(0);"  class="ifstartup">
         
          <section class="main" style="">
      
           <!-- Begin Page Content -->
                <div class="container-fluid">


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4 ifstartup">
                        <div class="card-header py-3">
                      <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Students List</b> <a href="javascript:void(0);"  class="btn btn-primary ifstartup" style="font-size:10px;">Add New+</a><img src="https://img.icons8.com/color/50/000000/lock--v1.png"/ style=" height:30px;width:30px;margin-top: 3px;"></h3>                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sr no.</th>
                                             <th>Action</th>
                                            <th> Admission no.</th>
                                            <th>Student Name</th>
                                            <th>Class</th>
                                            
                                
                                            <th>D.O.B.</th>
                                            <th>Phone</th>
                                     
                                            <th>Gender</th>
                                            <th>Father Name</th>
                                            <th>Category</th>
                                           
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($students as $key=>$data)
  <tr>
    <td>{{$key+1}}</td>
    
    <td class="d-flex" style="gap:5px;">
        <a href="javascript:void(0);" data-id="{{$data->id}}" data-admission_no="{{$data->admission_no}}" data-student_name="{{$data->student_name}}" data-standard="{{$data->standard}}"
        data-dob="{{$data->dob}}" data-father_name="{{$data->father_name}}" data-phone="{{$data->phone}}" data-gender="{{$data->gender}}" data-category="{{$data->category}}" class="btn btn-info edit">Edit</a>
        <a href="javascript:void(0);" data-id="{{$data->id}}" class="btn btn-danger delete">Delete</a>
        </td>
    <td>{{$data->admission_no}}</td>
    <td>{{$data->student_name}}</td>
    <td>{{$data->standard	}}</td>
    <td>{{$data->dob}}</td>
    <td>{{$data->phone}}</td>
    <td>{{$data->gender}}</td>
    <td>{{$data->father_name}}</td>
    <td>{{$data->category}}</td>

  </tr>
  @endforeach
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->
 <!--Add Modal-->
<div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h3>
Add Student Details</h3>
<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>

</div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="add_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group col-md-6">
<label>Admission No</label>
<input class="form-control" type="number" name="admission_no"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Student Name</label>
<input class="form-control" type="text" name="student_name"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Class</label>
<input class="form-control" type="text" name="standard"   required placeholder=" "/>

</div>
<div class="form-group col-md-6">
<label>Phone</label>
<input class="form-control" type="text" name="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
<span class="Error"></span>
</div>



<div class="form-group col-md-6">
<label>Father Name</label>
<input class="form-control"  type="text" name="father_name"   required placeholder=""/>
<span class="Error"></span>
</div>


<div class="form-group col-md-6">
<label>D.O.B.</label>
<input class="form-control"  type="date" name="dob"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Gender</label>
<select class="form-control" name="gender" aria-label="Default select example">
  <option value="Male">Male</option>
  <option value="Female">Female</option>
</select>
</div>
<div class="form-group col-md-6">
<label>Category</label>
<select class="form-control" name="category" aria-label="Default select example">
  <option value="Science">Science</option>
  <option value="Commerce">Commerce</option>
  <option value="Arts">Arts</option>
  <option value="Others">Others</option>
</select>
</div>


<div class="form-group contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact">Submit Now</button>
</div>
</div>
</form>
</div>
</div>
</div>

</div>
</div>
</div>
 <!--Add Modal -->


<!--Edit Modal-->
<div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h3>
Update Student Details</h3>
<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>

</div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group col-md-6">
<label>Admission No</label>
<input class="form-control" type="number" name="admission_no" id="admission_no"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Student Name</label>
<input class="form-control" type="text" name="student_name"  id="student_name" title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Class</label>
<input class="form-control" type="text" name="standard" id="standard"   required placeholder=" "/>

</div>
<div class="form-group col-md-6">
<label>Phone</label>
<input class="form-control" type="text" name="phone" id="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
<span class="Error"></span>
</div>



<div class="form-group col-md-6">
<label>Father Name</label>
<input class="form-control"  type="text" name="father_name" id="father_name"   required placeholder=""/>
<span class="Error"></span>
</div>


<div class="form-group col-md-6">
<label>D.O.B.</label>
<input class="form-control"  type="date" name="dob" id="dob"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Gender</label>
<select class="form-control" name="gender" id="gender" aria-label="Default select example">
  <option value="Male">Male</option>
  <option value="Female">Female</option>
</select>
</div>
<div class="form-group col-md-6">
<label>Category</label>
<select class="form-control" name="category" id="category" aria-label="Default select example">
  <option value="Science">Science</option>
  <option value="Commerce">Commerce</option>
  <option value="Arts">Arts</option>
  <option value="Others">Others</option>
</select>
</div>


<div class="form-group contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact">Update Now</button>
</div>
</div>
</form>
</div>
</div>
</div>

</div>
</div>
</div>
<!--Edit Modal-->



 <!--Delete Modal-->
 <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cancelModalTitle">Delete Record</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST" id="delete_yes">
      <div class="modal-body">
          
              @csrf
              
                   <input type="hidden" name="deleted_id" id="deleted_id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
          <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary" id="remove">Done</button>
      </div>
          </form>
     
</div>
    </div>
  </div>

 <!--Delete Modal-->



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
                      <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Students List</b> <a href="javascript:void(0);"  class="btn btn-primary all_plan_modal" style="font-size:10px;">Add New+</a><img src="https://img.icons8.com/color/50/000000/lock--v1.png"/ style=" height:30px;width:30px;margin-top: 3px;"></h3>                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sr no.</th>
                                             <th>Action</th>
                                            <th> Admission no.</th>
                                            <th>Student Name</th>
                                            <th>Class</th>
                                            
                                
                                            <th>D.O.B.</th>
                                            <th>Phone</th>
                                     
                                            <th>Gender</th>
                                            <th>Father Name</th>
                                            <th>Category</th>
                                           
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($students as $key=>$data)
  <tr>
    <td>{{$key+1}}</td>
    
    <td class="d-flex" style="gap:5px;">
        <a href="javascript:void(0);" data-id="{{$data->id}}" data-admission_no="{{$data->admission_no}}" data-student_name="{{$data->student_name}}" data-standard="{{$data->standard}}"
        data-dob="{{$data->dob}}" data-father_name="{{$data->father_name}}" data-phone="{{$data->phone}}" data-gender="{{$data->gender}}" data-category="{{$data->category}}" class="btn btn-info edit">Edit</a>
        <a href="javascript:void(0);" data-id="{{$data->id}}" class="btn btn-danger delete">Delete</a>
        </td>
    <td>{{$data->admission_no}}</td>
    <td>{{$data->student_name}}</td>
    <td>{{$data->standard	}}</td>
    <td>{{$data->dob}}</td>
    <td>{{$data->phone}}</td>
    <td>{{$data->gender}}</td>
    <td>{{$data->father_name}}</td>
    <td>{{$data->category}}</td>

  </tr>
  @endforeach
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->
 <!--Add Modal-->
<div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h3>
Add Student Details</h3>
<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>

</div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="add_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group col-md-6">
<label>Admission No</label>
<input class="form-control" type="number" name="admission_no"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Student Name</label>
<input class="form-control" type="text" name="student_name"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Class</label>
<input class="form-control" type="text" name="standard"   required placeholder=" "/>

</div>
<div class="form-group col-md-6">
<label>Phone</label>
<input class="form-control" type="text" name="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
<span class="Error"></span>
</div>



<div class="form-group col-md-6">
<label>Father Name</label>
<input class="form-control"  type="text" name="father_name"   required placeholder=""/>
<span class="Error"></span>
</div>


<div class="form-group col-md-6">
<label>D.O.B.</label>
<input class="form-control"  type="date" name="dob"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Gender</label>
<select class="form-control" name="gender" aria-label="Default select example">
  <option value="Male">Male</option>
  <option value="Female">Female</option>
</select>
</div>
<div class="form-group col-md-6">
<label>Category</label>
<select class="form-control" name="category" aria-label="Default select example">
  <option value="Science">Science</option>
  <option value="Commerce">Commerce</option>
  <option value="Arts">Arts</option>
  <option value="Others">Others</option>
</select>
</div>


<div class="form-group contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact">Submit Now</button>
</div>
</div>
</form>
</div>
</div>
</div>

</div>
</div>
</div>
 <!--Add Modal -->


<!--Edit Modal-->
<div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h3>
Update Student Details</h3>
<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>

</div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group col-md-6">
<label>Admission No</label>
<input class="form-control" type="number" name="admission_no" id="admission_no"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Student Name</label>
<input class="form-control" type="text" name="student_name"  id="student_name" title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Class</label>
<input class="form-control" type="text" name="standard" id="standard"   required placeholder=" "/>

</div>
<div class="form-group col-md-6">
<label>Phone</label>
<input class="form-control" type="text" name="phone" id="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
<span class="Error"></span>
</div>



<div class="form-group col-md-6">
<label>Father Name</label>
<input class="form-control"  type="text" name="father_name" id="father_name"   required placeholder=""/>
<span class="Error"></span>
</div>


<div class="form-group col-md-6">
<label>D.O.B.</label>
<input class="form-control"  type="date" name="dob" id="dob"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Gender</label>
<select class="form-control" name="gender" id="gender" aria-label="Default select example">
  <option value="Male">Male</option>
  <option value="Female">Female</option>
</select>
</div>
<div class="form-group col-md-6">
<label>Category</label>
<select class="form-control" name="category" id="category" aria-label="Default select example">
  <option value="Science">Science</option>
  <option value="Commerce">Commerce</option>
  <option value="Arts">Arts</option>
  <option value="Others">Others</option>
</select>
</div>


<div class="form-group contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact">Update Now</button>
</div>
</div>
</form>
</div>
</div>
</div>

</div>
</div>
</div>
<!--Edit Modal-->



 <!--Delete Modal-->
 <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cancelModalTitle">Delete Record</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST" id="delete_yes">
      <div class="modal-body">
          
              @csrf
              
                   <input type="hidden" name="deleted_id" id="deleted_id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
          <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary" id="remove">Done</button>
      </div>
          </form>
     
</div>
    </div>
  </div>

 <!--Delete Modal-->



    </section>
   </a> 
    
    @endif
    
    @endif
    
    
        <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
    <script>
        $('.add').on('click', function(e) {

$('#add_modal').modal('show');
});

     $('#add_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('add_student')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#add_modal').modal('hide');

swal("Student  Added  Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Call Log not Submited", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  


    
$('.delete').on('click', function(e) {
var id = $(this).attr("data-id");
$('#deleted_id').val(id);
$('#deleteModal').modal('show');

 

});


// Delete Yes 

    $('#delete_yes').submit(function(e){

$("#remove").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);

$.ajax({
type: "POST",
url: "{{url('delete_student')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#deleteModal').modal('hide');

swal("Data Deleted  Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});




$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Data not deleted ", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  


// Update Call Logs

$('.edit').on('click', function(e) {

   var id = $(this).attr("data-id");
   var admission_no = $(this).attr("data-admission_no");
   var student_name = $(this).attr("data-student_name");
   var standard = $(this).attr("data-standard");
   var father_name = $(this).attr("data-father_name");
   var dob = $(this).attr("data-dob");
   var gender = $(this).attr("data-gender");
   var category = $(this).attr("data-category");
   var phone = $(this).attr("data-phone");
  

    $('#id').val(id);
    $('#admission_no').val(admission_no);
    $('#student_name').val(student_name);
    $('#standard').val(standard);
    $('#father_name').val(father_name);
    $('#dob').val(dob);
    $('#gender').val(gender);
    $('#category').val(category);
    $('#phone').val(phone);

 
    
    $('#edit_modal').modal('show');

});

$('#edit_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('edit_student')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#edit_modal').modal('hide');

swal("Student Details  Updated  Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Call Log not Submited", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  



 $('.close').on('click', function(e) {

$('#complain_modal').modal('hide');
});
 $('.close').on('click', function(e) {

$('#edit_modal').modal('hide');
});
 $('.close').on('click', function(e) {

$('#deleteModal').modal('hide');
});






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