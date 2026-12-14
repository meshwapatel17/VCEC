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

$department = DB::table('app_program_department')->where('affiliate_id',$adminlogin->id)->orderBy('id', 'desc')->get(); 
$designation = DB::table('app_program_designation')->where('affiliate_id',$adminlogin->id)->orderBy('id', 'desc')->get();

$staff_groups = [
    'Group 1 (3 to 5)' => ['3rd to 5th (All Standards)', '3rd', '4th', '5th'],
    'Group 2 (6 to 8)' => ['6th to 8th (All Standards)', '6th', '7th', '8th'],
    'Group 3 (9th)' => ['9th Standard', '9th & 10th'],
    'Group 4 (10th)' => ['10th Standard', '9th & 10th'],
    'Group 5 (11, 12 Science)' => ['11th & 12th Science (Both Standards)', '11th Science', '12th Science'],
    'Group 6 (11, 12 Board)' => ['11th & 12th Board (Both Standards)', '11th Board', '12th Board'],
    'Group 7 (11, 12 JEE)' => ['11th & 12th JEE (Both Standards)', '11th JEE', '12th JEE'],
    'Group 8 (11, 12 NEET)' => ['11th & 12th NEET (Both Standards)', '11th NEET', '12th NEET'],
    'Group 9 (11, 12 Commerce)' => ['11th & 12th Commerce (Both Standards)', '11th Commerce', '12th Commerce']
];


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
<input type="hidden" name="paln" id="plan" value="{{$plan->package ?? ''}}">
<input type="hidden" name="affiliate_id" id="affiliate_id" value="{{$adminlogin->id ?? ''}}">
 <div class="layout-page">
          <!-- Navbar -->

        

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container flex-grow-1 container-p-y">
<body>
    

        <section class="main" style="">
      
           <!-- Begin Page Content -->
               


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-body">
                             <div class="row d-flex mb-2">
                                 <div class="contact-cotant">

<div class="contact_form">
<form method="post" id="add_form">

@csrf
<input type="hidden" name="id" value="{{$employee->id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-4">
<label class="form-label">Employee Id</label>
<input class="form-control" type="text" name="employee_id_virtual" value="{{$employee->employee_id_virtual}}"  title="letters only"  placeholder=" "/>
<span class="Error"></span>
</div>


<div class="form-group mb-2 col-md-4">
<label class="form-label">Department </label>
<select class="form-control"  name="department" aria-label="Default select example">
<option selected disabled>Select</option>
 @foreach($department as $key => $data)
        <option value="{{$data->name}}"
            @if($employee->department == $data->name) 
                selected 
            @endif>
            {{$data->name}}
        </option>
    @endforeach


</select>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Designation </label>
<select class="form-control"  name="designation" aria-label="Default select example">
<option selected disabled>Select</option>

 @foreach($designation as $key => $data)
        <option value="{{$data->name}}"
            @if($employee->designation == $data->name) 
                selected 
            @endif>
            {{$data->name}}
        </option>
    @endforeach

</select>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Group (Group 1 to Group 9) <span class="text-danger">*</span></label>
<select class="form-control" name="staff_group" id="edit_staff_group" required>
<option value="" disabled {{ empty($employee->staff_group) ? 'selected' : '' }}>Select Group (Group 1 to Group 9)</option>
@foreach($staff_groups as $gName => $gStds)
<option value="{{$gName}}" {{ ($employee->staff_group ?? '') == $gName ? 'selected' : '' }}>{{$gName}}</option>
@endforeach
</select>
</div>

<div class="form-group mb-2 col-md-4">
<label class="form-label">Standard <span class="text-danger">*</span></label>
<select class="form-control" name="standard" id="edit_standard" required>
<option value="" disabled {{ empty($employee->standard) ? 'selected' : '' }}>Select Standard</option>
@if(!empty($employee->staff_group) && isset($staff_groups[$employee->staff_group]))
    @foreach($staff_groups[$employee->staff_group] as $std)
        <option value="{{$std}}" {{ ($employee->standard ?? '') == $std ? 'selected' : '' }}>{{$std}}</option>
    @endforeach
@endif
</select>
</div>
<div class="form-group mb-2 col-md-3">
<label class="form-label">First Name</label>
<input class="form-control" type="text" name="first_name" value="{{$employee->first_name}}"  title="letters only"  placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-3">
<label class="form-label">Last Name</label>
<input class="form-control" type="text" name="last_name"  value="{{$employee->last_name}}" title="letters only"  placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-3">
<label class="form-label">Father Name</label>
<input class="form-control" type="text" name="father_name"  value="{{$employee->father_name}}" title="letters only"  placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-3">
<label class="form-label">Mother Name</label>
<input class="form-control" type="text" name="mother_name" value="{{$employee->mother_name}}"  title="letters only"  placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-3">
<label class="form-label">Email (Login Username)</label>
<input class="form-control" type="email" name="email"  value="{{$employee->email}}" title="letters only"  placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-3">
<label class="form-label">Gender</label>
<select class="form-control"  name="gender" aria-label="Default select example">
<option selected disabled>Select</option>


        <option value="Male"
            @if($employee->gender == 'Male') 
                selected 
            @endif>
            Male
        </option>
        <option value="Female"
            @if($employee->gender == 'Female') 
                selected 
            @endif>
            Female
        </option>
  

</select>
<span class="Error"></span>
</div>


<div class="form-group mb-2 col-md-3">
<label class="form-label">Date of Birth</label>
<input class="form-control"  type="date" name="dob" value="{{$employee->dob}}"   placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-3">
<label class="form-label">Date of Joining</label>
<input class="form-control"  type="date" name="doj" value="{{$employee->doj}}"    placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Phone</label>
<input class="form-control"  type="text" name="phone"  value="{{$employee->phone}}"   placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Emergency contact</label>
<input class="form-control"  type="text" name="emergency_contact"  value="{{$employee->emergency_contact}}"   placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-4">
<label class="form-label">Marital Status</label>
<select class="form-control"  name="marital_status" aria-label="Default select example">
<option selected disabled>Select</option>

  <option value="Single"
            @if($employee->marital_status == 'Single') 
                selected 
            @endif>
            Single
        </option>
  <option value="Married"
            @if($employee->marital_status == 'Married') 
                selected 
            @endif>
            Married
        </option>
  <option value="Widowed"
            @if($employee->marital_status == 'Widowed') 
                selected 
            @endif>
            Widowed
        </option>
  <option value="Separated"
            @if($employee->marital_status == 'Separated') 
                selected 
            @endif>
            Separated
        </option>
<option value="Not Specified">Not Specified</option>



</select>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-12">
        <label class="form-label">Photo</label>
        <img class="mt-2 mb-2" src="{{$employee->photo ?? ''}}"  width="100"   />
<input class="form-control" type="file" name="photo"    />
<span class="Error"></span>
</div>
<div class="col-md-6 form-group mb-2">
    <label class="form-label">Address</label>
<textarea  name="address" class="form-control " rows="1" placeholder="Address . . .">{{$employee->address ?? ''}}</textarea>
</div>
<div class="col-md-6 form-group mb-2">
    <label class="form-label">Permanent Address</label>
<textarea  name="permanent_address" class="form-control " rows="1" placeholder="Permanent Address . . .">{{$employee->permanent_address ?? ''}}</textarea>
</div>

<div class="col-md-3 form-group mb-2">
    <label class="form-label">Qualification</label>
<textarea  name="qualification" class="form-control " rows="1" placeholder="Qualification . . .">{{$employee->qualification ?? ''}}</textarea>
</div>
<div class="col-md-3 form-group mb-2">
    <label class="form-label">Work Experince</label>
<textarea  name="work_experience" class="form-control " rows="1" placeholder="Work Experince . . .">{{$employee->work_experience ?? ''}}</textarea>
</div>
<div class="col-md-6 form-group mb-2">
    <label class="form-label">Notes</label>
<textarea  name="notes" class="form-control " rows="1" placeholder="Notes . . .">{{$employee->notes ?? ''}}</textarea>
</div>
<div class="col-md-6 form-group mb-2">
 <button type="submit" class="btn btn-primary" id="btn_contact"  >Update Now</button>
 </div>
</form>
<div class="col-md-12 form-group mb-4 mt-4">
    <span class="btn  " id="detail_button" style="display: flex;background:transparent;color:black;   border-top-color: #8ac34a;
  box-shadow: 0 1px 3px rgba(0, 0, 0, .12), 0 1px 2px rgba(0, 0, 0, .24); border-radius: unset;
  justify-content: space-between;">
  <span  style="font-size: 18px;
">More Details </span> 
 </span>
</div>
<div class="col-md-12 form-group mb-2 more_details">
    
    <form id="other_form" mwthod="POST" action="javascript:void(0);"> 
   @csrf
<input type="hidden" name="id" value="{{$employee->id ?? ''}}">
           <div class="payroll mt-3">
                <h3 style="font-size: 18px;">Payroll</h3>
                <div class="row">
                    <div class="form-group mb-2 col-md-4">
                        <label class="form-label">EPF No.</label>
                        <input class="form-control" type="text" name="epf_no" value="{{$employee->epf_no ?? ''}}"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Basic Salary</label>
                        <input class="form-control" type="text" name="basic_salary" value="{{$employee->basic_salary ?? ''}}"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Contract Type</label>
                        <select class="form-control" name="contract_type" aria-label="Default select example">
  <option value="Permanent"
            @if($employee->contract_type == 'Permanent') 
                selected 
            @endif>
            Permanent
        </option>                            
  <option value="Probation"
            @if($employee->contract_type == 'Probation') 
                selected 
            @endif>
            Probation
        </option>                   
                        </select>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Work Shift</label>
                        <input class="form-control" type="text" name="work_shift" value="{{$employee->work_shift ?? ''}}"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Work Location</label>
                        <input class="form-control" type="text" name="work_location" value="{{$employee->work_location ?? ''}}"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                </div>
            </div>

            <div class="payroll mt-3">
                <h3 style="font-size: 18px;">Bank Account Details</h3>
                <div class="row">
                    <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Account Title</label>
                        <input class="form-control" type="text" name="account_title" value="{{$employee->account_title ?? ''}}"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Bank Account Number</label>
                        <input class="form-control" type="text" name="ac_no" value="{{$employee->ac_no ?? ''}}"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Bank Name</label>
                        <input class="form-control" type="text" name="bank_name" value="{{$employee->bank_name ?? ''}}"  placeholder=""/>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label class="form-label">IFSC Code</label>
                        <input class="form-control" type="text" name="ifsc_code" value="{{$employee->ifsc_code ?? ''}}"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Branch Name</label>
                        <input class="form-control" type="text" name="branch_name" value="{{$employee->branch_name ?? ''}}"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                </div>
            </div>

            <div class="payroll mt-3">
                <h3 style="font-size: 18px;">Social Links</h3>
                <div class="row">
                    <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Facebook URL</label>
                        <input class="form-control" type="text" name="fb_url" value="{{$employee->fb_url ?? ''}}"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Twitter URL</label>
                        <input class="form-control" type="text" name="twt_url" value="{{$employee->twt_url ?? ''}}"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                        <label class="form-label">LinkedIn URL</label>
                        <input class="form-control" type="text" name="linked_url" value="{{$employee->linked_url ?? ''}}"  placeholder=""/>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Instagram URL</label>
                        <input class="form-control" type="text" name="insta_url" value="{{$employee->insta_url ?? ''}}"  placeholder=""/>
                    </div>
                </div>
            </div>

            <div class="payroll mt-3">
                <h3 style="font-size: 18px;">Upload Documents</h3>
                <div class="row">
                    <div class="form-group mb-2 col-md-6">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Documents</th>
                                    <th>Image</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Resume</td>
                                    <td><input type="file" class="form-control" name="resume"/></td>
                                    <td><img src="{{$employee->resume ?? ''}}"  width="100"   /></td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>Resignation Letter</td>
                                    <td><input type="file" class="form-control" name="resignation_letter"/></td>
                                     <td><img src="{{$employee->resignation_letter ?? ''}}"  width="100"   /></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Documents</th>
                                    <th>Image</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>2</td>
                                    <td>Joining Letter</td>
                                    <td><input type="file" class="form-control" name="joining_letter"/></td>
                                     <td><img src="{{$employee->joining_letter ?? ''}}"  width="100"   /></td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>Other Document</td>
                                    <td><input type="file" class="form-control" name="other_document"/></td>
                                     <td><img src="{{$employee->other_document ?? ''}}"  width="100"   /></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
           <button type="submit" class="btn btn-primary" id="btn_other"  >Update Now</button>
 
             </form>

</div>


<div class="form-group mb-2 contact-btn pl-3">
</div>
</div>

</div>
</div>


                                </div>
                                

                        </div>
                    </div>

          
                <!-- /.container-fluid -->

 <!--Delete Modal-->
    </section>
    
    

      <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
    
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

    
    <script>

     let plan = $('#plan').val();
   

     $('#add_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('partner/update_employee')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#add_modal').modal('hide');

swal("Data Updated Successfully", "", "success").then(function() {
    location.reload();
});

 $('#add_form')[0].reset();
$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Log not Submited", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  

     $('#other_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('partner/update_employee_document')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#add_modal').modal('hide');

swal("Data Updated Successfully", "", "success").then(function() {
    location.reload();
});

 $('#add_form')[0].reset();
$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Log not Submited", "error");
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




 const staffGroupData = {
           'Group 1 (3 to 5)': ['3rd to 5th (All Standards)', '3rd', '4th', '5th'],
           'Group 2 (6 to 8)': ['6th to 8th (All Standards)', '6th', '7th', '8th'],
           'Group 3 (9, 10)': ['9th & 10th (Both Standards)', '9th', '10th'],
           'Group 4 (11, 12 Science)': ['11th & 12th Science (Both Standards)', '11th Science', '12th Science'],
           'Group 5 (11, 12 Board)': ['11th & 12th Board (Both Standards)', '11th Board', '12th Board'],
           'Group 6 (11, 12 JEE)': ['11th & 12th JEE (Both Standards)', '11th JEE', '12th JEE'],
           'Group 7 (11, 12 NEET)': ['11th & 12th NEET (Both Standards)', '11th NEET', '12th NEET'],
           'Group 8 (11, 12 Commerce)': ['11th & 12th Commerce (Both Standards)', '11th Commerce', '12th Commerce']
       };

       $(document).on('change', '#edit_staff_group', function() {
           var grp = $(this).val();
           var $std = $('#edit_standard');
           var currentStd = "{{ $employee->standard ?? '' }}";
           $std.empty();
           $std.append('<option value=\"\" selected disabled>Select Standard</option>');
           if (staffGroupData[grp]) {
               staffGroupData[grp].forEach(function(item) {
                   var isSelected = (item === currentStd) ? 'selected' : '';
                   $std.append('<option value=\"' + item + '\" ' + isSelected + '>' + item + '</option>');
               });
           }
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
window.location = "{{ url('admin/login')}}";
</script>
@endif