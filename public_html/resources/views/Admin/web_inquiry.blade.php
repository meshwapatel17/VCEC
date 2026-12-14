@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 

$sources = DB::table('app_program_enquiry_source')
    ->where('affiliate_id', $adminlogin->id)
    ->orderBy('created_at', 'desc')
    ->get();
    $enquiry_reason = DB::table('app_program_enquiry_reason')
    ->where('affiliate_id', $adminlogin->id)
    ->orderBy('created_at', 'desc')
    ->get();
    
$enquiry = DB::table('app_program_enquiries')
    ->where('affiliate_id', $adminlogin->id)
    ->where('is_admission','=','0')
    ->orderBy('id', 'desc')
    ->get();
$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();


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
</style>

 <div class="layout-page">
          <!-- Navbar -->


          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container flex-grow-1 container-p-y">
<body>
    
   
     @if($plan === null)
     
    <a href="javascript:void(0);"  class="all_plan_modal">
        
        <section class="main" style="">
      
           <!-- Begin Page Content -->
                


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
           
                        <div class="card-header py-3">
                                          <h3 class="mt-2" ><b style="font-size:18px;"> Admission  Enquiries</b>
  <a href="javascript:void(0);"  class="btn btn-primary btn-sm all_plan_modal" >Add New+</a> <img src="https://img.icons8.com/color/50/000000/lock--v1.png"/ style=" height:30px;width:30px;margin-top: 3px;    ">

    
    </h3> 
                        </div>
                        <div class="card-body all_plan_modal">
                            <div class="table-responsive">
            <table class="table table-bordered" id="myTable" style="width:-webkit-fill-available;" cellspacing="0">
                                    <thead>
                                        <tr>
                                        <th>Sr no.</th>
                                        <th>Source</th>
                                        <th>Enquiry Date</th>
                                        <th>Follow Up Date</th>
                                        <th>Status</th>
                                        <th>Name</th>
                                        <th>Mobile</th>
                                        <th>Enquiry For</th>
                                        <th>Action</th>
                                    
                            
                                           
                                          
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($enquiry as $data)
    @php($seriesNumber = count($enquiry) - $loop->index)
    <tr>
        <td>{{$seriesNumber}}</td>
        <td title="{{$data->source}}">{{ Illuminate\Support\Str::limit($data->source, $limit = 15, $end = '.') }}</td>
        <td>{{$data->enquiry_date}}</td>
        <td>{{$data->follow_date}}</td>
        <td>
            @if($data->status == "Done")
                <button class="btn btn-success" style="width: -webkit-fill-available;">Done</button>
            @elseif($data->status == "Active")
                <button class="btn btn-warning" style="width: -webkit-fill-available;">Active</button>
            @elseif($data->status == "Inactive")
                <button class="btn btn-danger" style="width: -webkit-fill-available;">Inactive</button>
           
            @else
                <button class="btn btn-primary" style="width: -webkit-fill-available;white-space: pre !important;">No Action</button>
            @endif
        </td>
        <td>{{$data->name}}</td>
        <td>{{$data->phone}}</td>
        <td>{{$data->subject}}</td>
         <td class="d-flex" style="gap:5px;">
            <a href="javascript:void(0);" class="edit" data-id="{{$data->id}}" data-name="{{$data->name}}" data-email="{{$data->email}}"
               data-phone="{{$data->phone}}" data-enquiry_date="{{$data->enquiry_date}}" data-follow_date="{{$data->follow_date}}" data-next_date="{{$data->next_date}}"
               data-source="{{$data->source}}" data-status="{{$data->status}}" data-subject="{{$data->subject}}" data-message="{{$data->message}}"
            >
                <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/>
                </a>
            <a href="javascript:void(0);" data-id="{{$data->id}}" class=" delete"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>
        </td>
        
    </tr>
@endforeach

                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

     
                <!-- /.container-fluid -->
            <!--Add Modal   -->
 <div class="modal fade" id="modal_enquiry" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">
                 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add New Enquiry   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>   

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="admission_enquiry_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-6">
     <label class="form-label">Name</label>
<input class="form-control" type="text" name="name"  title="letters only" required placeholder="Name"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
     <label class="form-label">Email</label>
<input class="form-control" type="email" name="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"  placeholder="Email"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
     <label class="form-label">Phone</label>
<input class="form-control" type="text" name="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder="Phone"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Enquiry For</label>
 <select class="form-control" name="subject" aria-label="Default select example">
        @foreach($enquiry_reason as $data)
  <option value="{{$data->reason}}">{{$data->reason}}</option>
 @endforeach
</select>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Enquiry Date</label>
<input class="form-control" type="date" name="enquiry_date"  title="letters only"   required placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Follow Up Date</label>
<input class="form-control" type="date" name="follow_date"  title="letters only"   required placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4" style="display:none;">
    <label class="form-label">Next Follow Up Date</label>
<input class="form-control" type="date" name="next_date"  title="letters only" required   placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Source</label>
    <select class="form-control" name="source" required  aria-label="Default select example">
        @foreach($sources as $data)
  <option value="{{$data->source}}">{{$data->source}}</option>
 @endforeach
</select>

</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Status</label>
<select class="form-control" name="status"  required aria-label="Default select example">
  <option value="Active">Active</option>
  <option value="Inactive">Inactive</option>
  <option value="Done">Done</option>
  <option value="Rejected">Rejected</option>
</select>
</div>
<div class="col-md-12 form-group mb-2">
<input id="form_message" name="message" class="form-control "  required rows="3" placeholder="Remark" />
</div>
<div class="form-group mb-2 contact-btn pl-3">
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
  <!--Add Modal   -->
  
  <!--Edit Modal-->
  
   <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">
        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Enquiry   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-6">
<input class="form-control" type="text" name="name" id="name"  title="letters only" required placeholder="Name"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<input class="form-control" type="email" name="email" id="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"  placeholder="Email"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<input class="form-control" type="text" name="phone" id="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder="Phone"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
  <label class="form-label">Enquiry For</label>
 <select class="form-control" name="subject" id="subject" aria-label="Default select example">
        @foreach($enquiry_reason as $data)
  <option value="{{$data->reason}}">{{$data->reason}}</option>
 @endforeach
</select>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Enquiry Date</label>
<input class="form-control" type="date" name="enquiry_date" id="enquiry_date" title="letters only"   required placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Follow Up Date</label>
<input class="form-control" type="date" name="follow_date" id="follow_date"  title="letters only"  required placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4" style="display:none;">
    <label class="form-label">Next Follow Up Date</label>
<input class="form-control" type="date" name="next_date" id="next_date"  title="letters only"    placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Source</label>
 <select class="form-control" name="source" id="source" aria-label="Default select example">
        @foreach($sources as $data)
  <option value="{{$data->source}}">{{$data->source}}</option>
 @endforeach
</select>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Status</label>
<select class="form-control" name="status" id="status" aria-label="Default select example">
  <option value="Active">Active</option>
  <option value="Inactive">Inactive</option>
  <option value="Done">Done</option>
  <option value="Rejected">Rejected</option>
</select>
</div>
<div class="col-md-12 form-group mb-2">
<input  name="message" id="message" class="form-control " required rows="3">
</div>
<div class="form-group mb-2 contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact" >Update Now</button>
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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
       <form method="POST" id="delete_yes">
              @csrf
      <div class="modal-body">
         
              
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
               


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
           
                        <div class="card-header py-3">
                                          <h3 class="mt-2" ><b style="font-size:18px;"> Admission  Enquiries</b>
  <a href="javascript:void(0);"   class="btn btn-primary btn-sm add_admission" >Add New+</a> 

    
    </h3> 
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                   <table class="table table-bordered" id="myTable" style="width:-webkit-fill-available;" cellspacing="0">
<a style="float: right;"  class="mobile_excel"  href="{{ url('digitalclass/export_to_excel', ['param1' => 'student_enquiry']) }}">
    <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1"/>
</a>
                                    <thead>
                                        <tr>
                                        <th>Sr no.</th>
                                        <th>Source</th>
                                        <th>Enquiry Date</th>
                                        <th>Follow Up Date</th>
                                        <th>Status</th>
                                        <th>Name</th>
                                        <th>Mobile</th>
                                        <th>Enquiry For</th>
                                        <th>Action</th>
                                    
                            
                                           
                                          
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($enquiry as $data)
    @php($seriesNumber = count($enquiry) - $loop->index)
    <tr>
        <td>{{$seriesNumber}}</td>
        <td title="{{$data->source}}">{{ Illuminate\Support\Str::limit($data->source, $limit = 15, $end = '.') }}</td>
        <td>{{$data->enquiry_date}}</td>
        <td>{{$data->follow_date}}</td>
        <td>
            @if($data->status == "Done")
                <button class="btn btn-success" style="width: -webkit-fill-available;">Done</button>
            @elseif($data->status == "Active")
                <button class="btn btn-warning" style="width: -webkit-fill-available;">Active</button>
            @elseif($data->status == "Inactive")
                <button class="btn btn-danger" style="width: -webkit-fill-available;">Inactive</button>
           
            @else
               <button class="btn btn-primary" style="width: -webkit-fill-available;white-space: pre !important;">No Action</button>
            @endif
        </td>
        <td>{{$data->name}}</td>
        <td>{{$data->phone}}</td>
        <td>{{$data->subject}}</td>
         <td class="d-flex" style="gap:5px;">
            <a href="javascript:void(0);" class="edit" data-id="{{$data->id}}" data-name="{{$data->name}}" data-email="{{$data->email}}"
               data-phone="{{$data->phone}}" data-enquiry_date="{{$data->enquiry_date}}" data-follow_date="{{$data->follow_date}}" data-next_date="{{$data->next_date}}"
               data-source="{{$data->source}}" data-status="{{$data->status}}" data-subject="{{$data->subject}}" data-message="{{$data->message}}"
            >
                <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/>
                </a>
            <a href="javascript:void(0);" data-id="{{$data->id}}" class=" delete"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>
        </td>
        
    </tr>
@endforeach

                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

          
                <!-- /.container-fluid -->
            <!--Add Modal   -->
 <div class="modal fade" id="modal_enquiry" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">
        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add New Enquiry   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="admission_enquiry_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-6">
     <label class="form-label">Name</label>
<input class="form-control" type="text" name="name"  title="letters only" required placeholder="Name"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
     <label class="form-label">Email</label>
<input class="form-control" type="email" name="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"  placeholder="Email"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
     <label class="form-label">Phone</label>
<input class="form-control" type="text" name="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder="Phone"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Enquiry For</label>
 <select class="form-control" name="subject" aria-label="Default select example">
        @foreach($enquiry_reason as $data)
  <option value="{{$data->reason}}">{{$data->reason}}</option>
 @endforeach
</select>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Enquiry Date</label>
<input class="form-control" type="date" name="enquiry_date"  title="letters only"   required placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Follow Up Date</label>
<input class="form-control" type="date" name="follow_date"  title="letters only"   required placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4" style="display:none;">
    <label class="form-label">Next Follow Up Date</label>
<input class="form-control" type="date" name="next_date"  title="letters only"    placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Source</label>
    <select class="form-control" name="source" aria-label="Default select example">
        @foreach($sources as $data)
  <option value="{{$data->source}}">{{$data->source}}</option>
 @endforeach
</select>


</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Status</label>
<select class="form-control" name="status" aria-label="Default select example">
  <option value="Active">Active</option>
  <option value="Inactive">Inactive</option>
  <option value="Done">Done</option>
  <option value="Rejected">Rejected</option>
</select>
</div>
<div class="col-md-12 form-group mb-2">
<textarea id="form_message" name="message" class="form-control " required rows="3" placeholder="Remark" /></textarea>
</div>
<div class="form-group mb-2 contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
</div>
</div>

</form>
</div>
</div>
</div>

</div>
</div>
</div>
  <!--Add Modal   -->
  
  <!--Edit Modal-->
  
   <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">
        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Enquiry   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>   

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-6">
<input class="form-control" type="text" name="name" id="name"  title="letters only" required placeholder="Name"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<input class="form-control" type="email" name="email" id="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"  placeholder="Email"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<input class="form-control" type="text" name="phone" id="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder="Phone"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
  <label class="form-label">Enquiry For</label>
 <select class="form-control" name="subject" id="subject" aria-label="Default select example">
        @foreach($enquiry_reason as $data)
  <option value="{{$data->reason}}">{{$data->reason}}</option>
 @endforeach
</select>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Enquiry Date</label>
<input class="form-control" type="date" name="enquiry_date" id="enquiry_date" title="letters only"   required placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Follow Up Date</label>
<input class="form-control" type="date" name="follow_date" id="follow_date"  title="letters only"  required placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4" style="display:none;">
    <label class="form-label">Next Follow Up Date</label>
<input class="form-control" type="date" name="next_date" id="next_date"  title="letters only"    placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Source</label>
 <select class="form-control" name="source" id="source"aria-label="Default select example">
        @foreach($sources as $data)
  <option value="{{$data->source}}">{{$data->source}}</option>
 @endforeach
</select>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Status</label>
<select class="form-control" name="status" id="status" aria-label="Default select example">
  <option value="Active">Active</option>
  <option value="Inactive">Inactive</option>
  <option value="Done">Done</option>
  <option value="Rejected">Rejected</option>
</select>
</div>
<div class="col-md-12 form-group mb-2">
<textarea  name="message" id="message" class="form-control " required rows="3"  /></textarea>
</div>
<div class="form-group mb-2 contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact" >Update Now</button>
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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
       <form method="POST" id="delete_yes">
              @csrf
      <div class="modal-body">
         
              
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
 
  <!--Move Modal Start -->
  <div class="modal fade" id="moveModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cancelModalTitle">Move To Admission</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
       <form method="POST" id="move_yes">
              @csrf
      <div class="modal-body">
         
              
                   <input type="hidden" name="id" id="move_id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
          <p class="text-center" style="color:black;font-weight:400;font-size:18px;">Are you sure to move this record to Admission List,this process can not be undo</p>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary" id="moved">Done</button>
      </div>
          </form>
     
</div>
    </div>
  </div>
  <!--Move Modal End-->
    </section>
     @elseif($plan->package === "Free Trial")
     
    <section class="main" style="">
      
           <!-- Begin Page Content -->
            


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
           
                        <div class="card-header py-3">
                                          <h3 class="mt-2" ><b style="font-size:18px;"> Admission  Enquiries</b>
  <a href="javascript:void(0);"   class="btn btn-primary btn-sm add_admission">Add New+</a> 

    
    </h3> 
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
             <table class="table table-bordered" id="myTable" style="width:-webkit-fill-available;" cellspacing="0">
                                    <thead>
                                        <tr>
                                        <th>Sr no.</th>
                                        <th>Source</th>
                                        <th>Enquiry Date</th>
                                        <th>Follow Up Date</th>
                                        <th>Status</th>
                                        <th>Moved to Admission</th>
                                        <th>Name</th>
                                        <th>Mobile</th>
                                        <th>Enquiry For</th>
                                        <th>Action</th>
                                    
                            
                                           
                                          
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($enquiry as $data)
    @php($seriesNumber = count($enquiry) - $loop->index)
    <tr>
        <td>{{$seriesNumber}}</td>
        <td title="{{$data->source}}">{{ Illuminate\Support\Str::limit($data->source, $limit = 15, $end = '.') }}</td>
        <td>{{$data->enquiry_date}}</td>
        <td>{{$data->follow_date}}</td>
        <td>
            @if($data->status == "Done")
                <button class="btn btn-success" style="width: -webkit-fill-available;">Done</button>
            @elseif($data->status == "Active")
                <button class="btn btn-warning" style="width: -webkit-fill-available;">Active</button>
            @elseif($data->status == "Inactive")
                <button class="btn btn-danger" style="width: -webkit-fill-available;">Inactive</button>
           
            @else
               <button class="btn btn-primary" style="width: -webkit-fill-available;white-space: pre !important;">No Action</button>
            @endif
        </td>
        <td class="text-center"><a href="javascript:void(0);" class="moved_to_admission" data-id="{{$data->id}}"><img width="20" height="20" src="https://img.icons8.com/pastel-glyph/20/move.png" alt="move"/></a></td>
        <td>{{$data->name}}</td>
        <td>{{$data->phone}}</td>
        <td>{{$data->subject}}</td>
         <td class="d-flex" style="gap:5px;">
            <a href="javascript:void(0);" class="edit" data-id="{{$data->id}}" data-name="{{$data->name}}" data-email="{{$data->email}}"
               data-phone="{{$data->phone}}" data-enquiry_date="{{$data->enquiry_date}}" data-follow_date="{{$data->follow_date}}" data-next_date="{{$data->next_date}}"
               data-source="{{$data->source}}" data-status="{{$data->status}}" data-subject="{{$data->subject}}" data-message="{{$data->message}}"
            >
                <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/>
                </a>
            <a href="javascript:void(0);" data-id="{{$data->id}}" class=" delete"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>
        </td>
        
    </tr>
@endforeach

                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                
                <!-- /.container-fluid -->
            <!--Add Modal   -->
 <div class="modal fade" id="modal_enquiry" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">
        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add New Enquiry   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>   

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="admission_enquiry_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-6">
     <label class="form-label">Name</label>
<input class="form-control" type="text" name="name"  title="letters only" required placeholder="Name"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
     <label class="form-label">Email</label>
<input class="form-control" type="email" name="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"  placeholder="Email"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
     <label class="form-label">Phone</label>
<input class="form-control" type="text" name="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder="Phone"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Enquiry For</label>
 <select class="form-control" name="subject" aria-label="Default select example">
        @foreach($enquiry_reason as $data)
  <option value="{{$data->reason}}">{{$data->reason}}</option>
 @endforeach
</select>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Enquiry Date</label>
<input class="form-control" type="date" name="enquiry_date"  title="letters only"   required placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Follow Up Date</label>
<input class="form-control" type="date" name="follow_date"  title="letters only"   required placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4" style="display:none;">
    <label class="form-label">Next Follow Up Date</label>
<input class="form-control" type="date" name="next_date"  title="letters only"    placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Source</label>
    <select class="form-control" name="source" aria-label="Default select example">
        @foreach($sources as $data)
  <option value="{{$data->source}}">{{$data->source}}</option>
 @endforeach
</select>

</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Status</label>
<select class="form-control" name="status" aria-label="Default select example">
  <option value="Active">Active</option>
  <option value="Inactive">Inactive</option>
  <option value="Done">Done</option>
  <option value="Rejected">Rejected</option>
</select>
</div>
<div class="col-md-12 form-group mb-2">
<input id="form_message" name="message" class="form-control " required rows="3" placeholder="Remark" />
</div>
<div class="form-group mb-2 contact-btn pl-3">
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
  <!--Add Modal   -->
  
  <!--Edit Modal-->
  
   <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">
        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Enquiry   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>   

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-6">
<input class="form-control" type="text" name="name" id="name"  title="letters only" required placeholder="Name"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<input class="form-control" type="email" name="email" id="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"  placeholder="Email"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<input class="form-control" type="text" name="phone" id="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder="Phone"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
  <label class="form-label">Enquiry For</label>
 <select class="form-control" name="subject" id="subject" aria-label="Default select example">
        @foreach($enquiry_reason as $data)
  <option value="{{$data->reason}}">{{$data->reason}}</option>
 @endforeach
</select>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Enquiry Date</label>
<input class="form-control" type="date" name="enquiry_date" id="enquiry_date" title="letters only"   required placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Follow Up Date</label>
<input class="form-control" type="date" name="follow_date" id="follow_date"  title="letters only"  required placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4" style="display:none;">
    <label class="form-label">Next Follow Up Date</label>
<input class="form-control" type="date" name="next_date" id="next_date"  title="letters only"    placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Source</label>
 <select class="form-control" name="source" id="source" aria-label="Default select example">
        @foreach($sources as $data)
  <option value="{{$data->source}}">{{$data->source}}</option>
 @endforeach
</select>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Status</label>
<select class="form-control" name="status" id="status" aria-label="Default select example">
  <option value="Active">Active</option>
  <option value="Inactive">Inactive</option>
  <option value="Done">Done</option>
  <option value="Rejected">Rejected</option>
</select>
</div>
<div class="col-md-12 form-group mb-2">
<input  name="message" id="message" class="form-control " required rows="3"/>
</div>
<div class="form-group mb-2 contact-btn pl-3">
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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
       <form method="POST" id="delete_yes">
              @csrf
      <div class="modal-body">
         
              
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
     
     
        <section class="main" style="">
      
           <!-- Begin Page Content -->
            


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
           
                        <div class="card-header py-3">
                                          <h3 class="mt-2" ><b style="font-size:18px;"> Admission  Enquiries</b>
  <a href="javascript:void(0);"   class="btn btn-primary btn-sm add_admission" >Add New+</a>

    
    </h3> 
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                           <table class="table table-bordered" id="myTable" style="width:-webkit-fill-available;" cellspacing="0">
                                    <thead>
                                        <tr>
                                        <th>Sr no.</th>
                                        <th>Source</th>
                                        <th>Enquiry Date</th>
                                        <th>Status</th>
                                        <th>Name</th>
                                        <th>Mobile</th>
                                        <th>Enquiry For</th>
                                        <th>Action</th>
                                    
                            
                                           
                                          
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($enquiry as $data)
    @php($seriesNumber = count($enquiry) - $loop->index)
    <tr>
        <td>{{$seriesNumber}}</td>
        <td >Website</td>
        <td>{{$data->enquiry_date}}</td>
        <td>
            @if($data->status == "Done")
                <button class="btn btn-success" style="width: -webkit-fill-available;">Done</button>
            @elseif($data->status == "Active")
                <button class="btn btn-warning" style="width: -webkit-fill-available;">Active</button>
            @elseif($data->status == "Inactive")
                <button class="btn btn-danger" style="width: -webkit-fill-available;">Inactive</button>
           
            @else
               <button class="btn btn-primary" style="width: -webkit-fill-available;white-space: pre !important;">No Action</button>
            @endif
        </td>
        <td>{{$data->name}}</td>
        <td>{{$data->phone}}</td>
        <td>{{$data->subject}}</td>
         <td class="d-flex" style="gap:5px;">
            <a href="javascript:void(0);" class="edit" data-id="{{$data->id}}" data-name="{{$data->name}}" data-email="{{$data->email}}"
               data-phone="{{$data->phone}}" data-enquiry_date="{{$data->enquiry_date}}" data-follow_date="{{$data->follow_date}}" data-next_date="{{$data->next_date}}"
               data-source="{{$data->source}}" data-status="{{$data->status}}" data-subject="{{$data->subject}}" data-message="{{$data->message}}"
            >
                <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/>
                </a>
            <a href="javascript:void(0);" data-id="{{$data->id}}" class=" delete"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>
        </td>
        
    </tr>
@endforeach

                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

            
                <!-- /.container-fluid -->
            <!--Add Modal   -->
 <div class="modal fade" id="modal_enquiry" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">
        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add New Enquiry   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="admission_enquiry_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-6">
     <label class="form-label">Name</label>
<input class="form-control" type="text" name="name"  title="letters only" required placeholder="Name"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
     <label class="form-label">Email</label>
<input class="form-control" type="email" name="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"  placeholder="Email"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
     <label class="form-label">Phone</label>
<input class="form-control" type="text" name="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder="Phone"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Enquiry For</label>

      <input class="form-control" type="text" name="subject"  title="letters only"   required placeholder="Enquiry"/>

<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Enquiry Date</label>
<input class="form-control" type="date" name="enquiry_date"  title="letters only"   required placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
 
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Source</label>
<input class="form-control" type="text" name="source"  title="letters only"   required placeholder="Source"/>


</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Status</label>
<select class="form-control" name="status" aria-label="Default select example">
  <option value="Active">Active</option>
  <option value="Inactive">Inactive</option>
  <option value="Done">Done</option>
  <option value="Rejected">Rejected</option>
</select>
</div>
<div class="col-md-12 form-group mb-2">
<input  id="form_message" name="message" class="form-control " required rows="3" placeholder="Remark" />
</div>
<div class="form-group mb-2 contact-btn pl-3">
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
  <!--Add Modal   -->
  
  <!--Edit Modal-->
  
   <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">
        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Enquiry   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>   

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-6">
<input class="form-control" type="text" name="name" id="name"  title="letters only" required placeholder="Name"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<input class="form-control" type="email" name="email" id="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"  placeholder="Email"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<input class="form-control" type="text" name="phone" id="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder="Phone"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
  <!--<label class="form-label">Enquiry For</label>-->
      <input class="form-control" type="text" name="subject"  id="subject" title="letters only"   required placeholder="Enquiry For"/>


</div>
<div class="form-group mb-2 col-md-6">
    <!--<label class="form-label">Enquiry Date</label>-->
<input class="form-control" type="date" name="enquiry_date" id="enquiry_date" title="letters only"   required placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-6">
    <!--<label class="form-label">Source</label>-->
<input class="form-control" type="text" name="source" id="source" title="letters only"   required placeholder="Source"/>


</div>
<div class="form-group mb-2 col-md-6">
    <!--<label class="form-label">Status</label>-->
<select class="form-control" name="status" id="status" aria-label="Default select example">
  <option value="Active">Active</option>
  <option value="Inactive">Inactive</option>
  <option value="Done">Done</option>
  <option value="Rejected">Rejected</option>
</select>
</div>
<div class="col-md-12 form-group mb-2">
<input  name="message" id="message" class="form-control " required rows="3" />
</div>
<div class="form-group mb-2 contact-btn pl-3">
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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
       <form method="POST" id="delete_yes">
              @csrf
      <div class="modal-body">
         
              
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
    
   @else
   <a href="javascript:void(0);"  class="all_plan_modal">
        
        <section class="main" style="">
      
           <!-- Begin Page Content -->
                


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
           
                        <div class="card-header py-3">
                                          <h3 class="mt-2" ><b style="font-size:18px;"> Admission  Enquiries</b>
  <a href="javascript:void(0);"  class="btn btn-primary btn-sm all_plan_modal" >Add New+</a> <img src="https://img.icons8.com/color/50/000000/lock--v1.png"/ style=" height:30px;width:30px;margin-top: 3px;    ">

    
    </h3> 
                        </div>
                        <div class="card-body all_plan_modal">
                            <div class="table-responsive">
                           <table class="table table-bordered" id="myTable" style="width:-webkit-fill-available;" cellspacing="0">
                                    <thead>
                                        <tr>
                                        <th>Sr no.</th>
                                        <th>Source</th>
                                        <th>Enquiry Date</th>
                                        <th>Follow Up Date</th>
                                        <th>Status</th>
                                        <th>Moved to Admission</th>
                                        <th>Name</th>
                                        <th>Mobile</th>
                                        <th>Enquiry For</th>
                                        <th>Action</th>
                                    
                            
                                           
                                          
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($enquiry as $data)
    @php($seriesNumber = count($enquiry) - $loop->index)
    <tr>
        <td>{{$seriesNumber}}</td>
        <td title="{{$data->source}}">{{ Illuminate\Support\Str::limit($data->source, $limit = 15, $end = '.') }}</td>
        <td>{{$data->enquiry_date}}</td>
        <td>{{$data->follow_date}}</td>
        <td>
            @if($data->status == "Done")
                <button class="btn btn-success" style="width: -webkit-fill-available;">Done</button>
            @elseif($data->status == "Active")
                <button class="btn btn-warning" style="width: -webkit-fill-available;">Active</button>
            @elseif($data->status == "Inactive")
                <button class="btn btn-danger" style="width: -webkit-fill-available;">Inactive</button>
           
            @else
               <button class="btn btn-primary" style="width: -webkit-fill-available;white-space: pre !important;">No Action</button>
            @endif
        </td>
        <td class="text-center"><a href="javascript:void(0);" class="moved_to_admission" data-id="{{$data->id}}" ><img width="20" height="20" src="https://img.icons8.com/pastel-glyph/20/move.png" alt="move"/></a></td>
        <td>{{$data->name}}</td>
        <td>{{$data->phone}}</td>
        <td>{{$data->subject}}</td>
         <td class="d-flex" style="gap:5px;">
            <a href="javascript:void(0);" class="edit" data-id="{{$data->id}}" data-name="{{$data->name}}" data-email="{{$data->email}}"
               data-phone="{{$data->phone}}" data-enquiry_date="{{$data->enquiry_date}}" data-follow_date="{{$data->follow_date}}" data-next_date="{{$data->next_date}}"
               data-source="{{$data->source}}" data-status="{{$data->status}}" data-subject="{{$data->subject}}" data-message="{{$data->message}}"
            >
                <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/>
                </a>
            <a href="javascript:void(0);" data-id="{{$data->id}}" class=" delete"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>
        </td>
        
    </tr>
@endforeach

                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                <!-- /.container-fluid -->
            <!--Add Modal   -->
 <div class="modal fade" id="modal_enquiry" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">
        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add New Enquiry   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>   

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="admission_enquiry_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-6">
     <label class="form-label">Name</label>
<input class="form-control" type="text" name="name"  title="letters only" required placeholder="Name"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
     <label class="form-label">Email</label>
<input class="form-control" type="email" name="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"  placeholder="Email"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
     <label class="form-label">Phone</label>
<input class="form-control" type="text" name="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder="Phone"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Enquiry For</label>
 <select class="form-control" name="subject" aria-label="Default select example">
        @foreach($enquiry_reason as $data)
  <option value="{{$data->reason}}">{{$data->reason}}</option>
 @endforeach
</select>

</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Enquiry Date</label>
<input class="form-control" type="date" name="enquiry_date"  title="letters only"   required placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Follow Up Date</label>
<input class="form-control" type="date" name="follow_date"  title="letters only"   required placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4" style="display:none;">
    <label class="form-label">Next Follow Up Date</label>
<input class="form-control" type="date" name="next_date"  title="letters only"    placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Source</label>
    <select class="form-control" name="source" aria-label="Default select example">
        @foreach($sources as $data)
  <option value="{{$data->source}}">{{$data->source}}</option>
 @endforeach
</select>


</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Status</label>
<select class="form-control" name="status" aria-label="Default select example">
  <option value="Active">Active</option>
  <option value="Inactive">Inactive</option>
  <option value="Done">Done</option>
  <option value="Rejected">Rejected</option>
</select>
</div>
<div class="col-md-12 form-group mb-2">
<input id="form_message" name="message" class="form-control " rows="3" required placeholder="Remark" />
</div>
<div class="form-group mb-2 contact-btn pl-3">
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
  <!--Add Modal   -->
  
  <!--Edit Modal-->
  
   <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">
        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Enquiry   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>  

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-6">
<input class="form-control" type="text" name="name" id="name"  title="letters only" required placeholder="Name"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<input class="form-control" type="email" name="email" id="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"  placeholder="Email"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<input class="form-control" type="text" name="phone" id="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder="Phone"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
  <label class="form-label">Enquiry For</label>
 <select class="form-control" name="subject" id="subject" aria-label="Default select example">
        @foreach($enquiry_reason as $data)
  <option value="{{$data->reason}}">{{$data->reason}}</option>
 @endforeach
</select>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Enquiry Date</label>
<input class="form-control" type="date" name="enquiry_date" id="enquiry_date" title="letters only"   required placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Follow Up Date</label>
<input class="form-control" type="date" name="follow_date" id="follow_date"  title="letters only"  required placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4" style="display:none;">
    <label class="form-label">Next Follow Up Date</label>
<input class="form-control" type="date" name="next_date" id="next_date"  title="letters only"    placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Source</label>
 <select class="form-control" name="source" id="source"aria-label="Default select example">
        @foreach($sources as $data)
  <option value="{{$data->source}}">{{$data->source}}</option>
 @endforeach
</select>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Status</label>
<select class="form-control" name="status" id="status" aria-label="Default select example">
  <option value="Active">Active</option>
  <option value="Inactive">Inactive</option>
  <option value="Done">Done</option>
  <option value="Rejected">Rejected</option>
</select>
</div>
<div class="col-md-12 form-group mb-2">
<input  name="message" id="message" class="form-control " required  rows="3" />
</div>
<div class="form-group mb-2 contact-btn pl-3">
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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
       <form method="POST" id="delete_yes">
              @csrf
      <div class="modal-body">
         
              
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
          

<script src="https://unpkg.com/jspdf@latest/dist/jspdf.umd.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>

    <script>
        $('.add_admission').on('click', function(e) {

$('#modal_enquiry').modal('show');
});

     $('#admission_enquiry_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/manage/sendnqury')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#modal_enquiry').modal('hide');


swal("Enquiry Submited  Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Enquiry not Submited", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  

   $('.close').on('click', function(e) {

$('#modal_enquiry').modal('hide');
});
   $('.close').on('click', function(e) {

$('#edit_modal').modal('hide');
});
    
   $('.close').on('click', function(e) {

$('#deleteModal').modal('hide');
});
    
    
    
    // Edit Enquiry
    
 $('.edit').on('click', function(e) {
     
         var id = $(this).attr("data-id");
         var name = $(this).attr("data-name");
         var email = $(this).attr("data-email");
         var phone = $(this).attr("data-phone");
         var enquiry_date = $(this).attr("data-enquiry_date");
         var follow_date = $(this).attr("data-follow_date");
         var next_date = $(this).attr("data-next_date");
         var source = $(this).attr("data-source");
         var status = $(this).attr("data-status");
         var subject = $(this).attr("data-subject");
         var message = $(this).attr("data-message");
         
         
        $('#id').val(id);
        $('#name').val(name);
        $('#email').val(email);
        $('#phone').val(phone);
        $('#enquiry_date').val(enquiry_date);
        $('#follow_date').val(follow_date);
        $('#next_date').val(next_date);
        $('#source').val(source);
        $('#status').val(status);
        $('#subject').val(subject);
        $('#message').val(message);

$('#edit_modal').modal('show');
});

 $('#edit_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/manage/editenquiry')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#edit_modal').modal('hide');
swal("Enquiry Updated  Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});


$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Enquiry not Submited", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  


// Delete Enquiry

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
url: "{{url('delete_enquiry')}}",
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

$('.all_plan_modal').on('click', function(e) {
$('#getpremiummodal').modal('show');

});

$('.ifstartup').on('click', function(e) {
  
$('#getpremiummodal').modal('show');

});

$('.close_full_modal_buttonn').on('click', function(e) {
$('#getpremiummodal').modal('hide');



});


// Moved to Admission

$('.moved_to_admission').on('click', function(e) {
    var id = $(this).attr("data-id");
$('#move_id').val(id);
  
$('#moveModal').modal('show');

});

 $('#move_yes').submit(function(e){

$("#remove").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);

$.ajax({
type: "POST",
url: "{{url('move_to_admission')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#deleteModal').modal('hide');

swal("Moved to Admission List  Successfully", "", "success", {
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


// Export to Excel
$( document ).ready(function() {
       var premuim = $("#premuim").val();
  
   var affiliate_id = $("#affiliate_id").val();
   var expiry_date = $("#expiry_date").val();

  if(premuim){
      if(premuim == "Start-Up Plan"){
       
        // $("#getpremiummodal").modal('show');
    }else{
        
        
    }
  }
   else{
    
    
      $("#commonmodal").modal('show');
   }
     

  exportExcel();
});

function exportExcel(){
    
var affiliate_id = $('#affiliate_id').val();

// Trigger Ajax request to fetch all records for export
$.ajax({
    url: "{{ url('export_to_excel') }}",
    type: 'POST',
    data: {
        data_name: "student_enquiry",
        affiliate_id: affiliate_id
    },
    success: function (response) {
        var result = response;

        if (result.data) {
            // Create a new Workbook and Worksheet
            var workbook = XLSX.utils.book_new();

            // Remove anchor tags and their contents from the data
            var cleanedData = result.data.map(function (row) {
                var cleanedRow = Object.assign({}, row);

                for (var key in cleanedRow) {
                    if (cleanedRow.hasOwnProperty(key) && typeof cleanedRow[key] === 'string') {
                        cleanedRow[key] = cleanedRow[key].replace(/<a\b[^>]*>(.*?)<\/a>/g, '');
                    }
                }

                return cleanedRow;
            });

            // Convert the data to a worksheet
            var worksheet = XLSX.utils.json_to_sheet(cleanedData);

            // Add the Worksheet to the Workbook
            XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');

            // Convert the Workbook to an Excel file
            var excelData = XLSX.write(workbook, { bookType: 'xlsx', mimeType: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });

            // Create a Blob with the Excel file content
            var excelBlob = new Blob([excelData], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });

            // Create a download link
            var downloadLink = document.createElement('a');
            downloadLink.href = window.URL.createObjectURL(excelBlob);
            downloadLink.download = 'export.xlsx';

            // Append the link to the document
            document.body.appendChild(downloadLink);

            // Trigger a click on the link to start the download
            downloadLink.click();

            // Remove the link from the document after a short delay
            setTimeout(function () {
                document.body.removeChild(downloadLink);
            }, 100);
        }
    }
});


}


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
window.location = "{{ url('admin/login')}}";
</script> @endif