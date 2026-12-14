@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php

$expense_head = DB::table('app_program_expense_head')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
$expenses = DB::table('app_program_expenses')->where('affiliate_id',$teacherlogin->affiliate_id)->orderBy('id', 'desc')->get();

$plan = DB::table('app_program_premuim')->where('affiliate_id',$teacherlogin->affiliate_id)->first();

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
           
              

      @if($plan === null)
      <a href="javascript:void(0);"  class="all_plan_modal">
    <section class="main" style="">
      
           <!-- Begin Page Content -->
                <div class="container">
<div class="card shadow mb-4 all_plan_modal" >
    <div class="card-header py-3">
         <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;"> Add Expense</b><img src="https://img.icons8.com/color/50/000000/lock--v1.png"/ style=" height:30px;width:30px;margin-top: 3px;"></h3>   
        <div class="card-body">
            <div class="contact_form">
<form method="post" id="add_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<div class="row">
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Expense Head</label>
  <select class="form-control" name="expense_head" aria-label="Default select example">
       @foreach($expense_head as $data)
       <option value="{{$data->expense_head}}">{{$data->expense_head}}</option>
       @endforeach
      
 </select>
</div>



<div class="form-group col-md-6 mb-2">
  <label class="form-label">Name</label>
  <input class="form-control" type="text" name="name" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Invoice no.</label>
  <input class="form-control" type="text" name="invoice_no" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Date</label>
  <input class="form-control" type="date" name="date" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Amount</label>
  <input class="form-control" type="number" name="amount" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Attach Document</label>
  <input class="form-control" type="file" accept="image/*" name="document"  />
  <span class="Error"></span>
</div>
<div class="form-group col-md-12">
  <label class="form-label">Description</label>
  <input class="form-control" type="text" name="description" required />
  <span class="Error"></span>
</div>


<div class="form-group contact-btn pl-3 mt-2 mt-2">
<button type="submit" class="btn btn-primary" disabled id="btn_contact" style="color:black !important;">Submit Now</button>
</div>
</div>
</form>
</div>

        </div>
    </div>
</div>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Expense List</b></h3>      
              
              
              </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable_enq" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sr no.</th>
                                            <th>Expense head</th>
                                            <th>Name</th>
                                            <th>Invoice No.</th>
                                            <th>Amount</th>
                                            <th>Date</th> 
                                            <th>Action</th> 
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($expenses as $key=>$data)
  <tr>
    <td>{{$key+1}}</td>
    <td>{{$data->expense_head}}</td>
    <td>{{$data->name}}</td>
    <td>{{$data->invoice_no}}</td>
    <td>{{$data->amount}}</td>
    <td>{{$data->date}}</td>
 


    <td class="d-flex" style="gap:5px;">
        <a href="javascript:void(0);"  disabled data-id="{{$data->id}}" data-date="{{$data->date}}" data-document="{{$data->document}}" data-amount="{{$data->amount}}" data-invoice_no="{{$data->invoice_no}}" data-expense_head="{{$data->expense_head}}" data-name="{{$data->name}}" data-description="{{$data->description}}"  class="edit"><img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/></a>
        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" class="delete"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>
        </td>
  </tr>
  @endforeach
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->


<!--Edit Modal-->
<div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-md">
<div class="modal-content">
 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Expense Details </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>  

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<div class="row">
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Exam Type</label>
  <select class="form-control" name="expense_head" id="expense_head" aria-label="Default select example">
       @foreach($expense_head as $data)
       <option value="{{$data->expense_head}}">{{$data->expense_head}}</option>
       @endforeach
      
 </select>
</div>



<div class="form-group col-md-6 mb-2">
  <label class="form-label">Name</label>
  <input class="form-control" type="text" name="name" id="name" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Invoice no.</label>
  <input class="form-control" type="text" name="invoice_no" id="invoice_no" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">date</label>
  <input class="form-control" type="date" name="date" id="date" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Amount</label>
  <input class="form-control" type="number" name="amount" id="amount" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Attach Document</label>
  <img src=""  class="mb-2" id="document" width="70"/>
  <input class="form-control" type="file" accept="image/*" name="document"  />
  <span class="Error"></span>
</div>
<div class="form-group col-md-12">
  <label class="form-label">Description</label>
  <input class="form-control" type="text" id="description" name="description" required />
  <span class="Error"></span>
</div>


<div class="form-group contact-btn pl-3 mt-2">
<button type="submit" class="btn btn-primary" id="btn_contact" style="color:black !important;">Submit Now</button>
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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
        <form method="POST" id="delete_yes">
       <div class="modal-body">
         @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
           <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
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
                <div class="container">
<div class="card shadow mb-4" >
    <div class="card-header py-3">
         <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;"> Add Expense</b></h3>   
        <div class="card-body">
            <div class="contact_form">
<form method="post" id="add_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<div class="row">
<div class="form-group col-md-6 mb-2">
  <label class="form-label" >Expense Head</label>
  <select class="form-control" name="expense_head" aria-label="Default select example">
       @foreach($expense_head as $data)
       <option value="{{$data->expense_head}}">{{$data->expense_head}}</option>
       @endforeach
      
 </select>
</div>



<div class="form-group col-md-6 mb-2">
  <label class="form-label">Name</label>
  <input class="form-control" type="text" name="name" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Invoice no.</label>
  <input class="form-control" type="text" name="invoice_no" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">date</label>
  <input class="form-control" type="date" name="date" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Amount</label>
  <input class="form-control" type="number" name="amount" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Attach Document</label>
  <input class="form-control" type="file" accept="image/*" name="document"  />
  <span class="Error"></span>
</div>
<div class="form-group col-md-12">
  <label class="form-label">Description</label>
  <input class="form-control" type="text" name="description" required />
  <span class="Error"></span>
</div>


<div class="form-group contact-btn pl-3 mt-2">
<button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
</div>
</div>
</form>
</div>

        </div>
    </div>
</div>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        
                                                       <div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
                                     <h5>Select Criteria</h5>
                                     <div class="row">
                                                                           
                                             <div class="col-lg-4 mt-2">
                  <label   class="form-label">Expense Head</label>
<select class="form-control"  id="income_head_search" aria-label="Default select example">
                               <option selected disabled>Select</option>
                               @foreach($expense_head as $data) 
                               <option value="{{$data->expense_head}}">{{$data->expense_head}}</option>
                               @endforeach </select>
              </div>
                                     


                                         <div class="col-lg-4 mt-2">
<label class="form-label"> From Date</label>
<input type="date" class="form-control"  id="enquiryFromDate" />

                                         </div>
                                         <div class="col-lg-4 mt-2">
<label class="form-label"> To Date</label>
<input type="date" class="form-control" id="enquiryToDate"   />

                                         </div>
                                         
                                      
                                         

                                         <div class="col-lg-12">
                                            <div class="d-flex mt-2" style="  justify-content: end;">
                                                 <button class="btn  btn-danger me-3" id="resetButton" >Reset</button>
                                                 <button class="btn " id="searchButton" style="background:#000000;color:#ffffff;" >Search</button>
                                                 
                                             </div>
                                             
                                         </div>
                                     </div>
                                 </div>

                        <div class="card-header py-3">
              <h3 class="mt-2" ><b style="font-size:18px;">Expense List [<span id="t_expense"></span>]</b></h3>  
                                                  <div class="row">
                <div class="col-lg-6">
                                                                                   <input type="text"  class="form-control mb-2 search_data" placeholder="Search Data...."   /> 
  
                </div>
                <div class="col-lg-6">
                                         <a href="javascript:void(0);" style="  width: max-content;" class="me-2" id="exportButtonExcel"><img width="30" height="30" src="https://img.icons8.com/color/30/export-excel.png" alt="ms-excel"/></a>
                                            <a href="javascript:void(0);" class="mt-5" id="exportButtonPdf"><img width="30" height="30" src="https://img.icons8.com/color/30/export-pdf.png" alt="ms-excel"/></a>

                </div>
            </div> 

              </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable_enq" width="100%" cellspacing="0">
                                    <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'expense_list']) }}">
    <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1"/></a>
                                    <thead>
                                        <tr>
                                            <th>Sr no.</th>
                                            <th>Receipt</th>
                                            <th>Expense head</th>
                                            <th>Name</th>
                                            <th>Invoice No.</th>
                                            <th>Amount</th>
                                            <th>Document</th>
                                            <th>Date</th> 
                                            <th>Action</th> 
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($expenses as $key=>$data)
  <tr>
    <td>{{$key+1}}</td>
    <td>{{$data->expense_head}}</td>
    <td>{{$data->name}}</td>
    <td>{{$data->invoice_no}}</td>
    <td>{{$data->amount}}</td>
    <td>{{$data->date}}</td>
 


   <td class="d-flex" style="gap:5px;">
        <a href="javascript:void(0);"   data-id="{{$data->id}}" data-date="{{$data->date}}" data-document="{{$data->document}}" data-amount="{{$data->amount}}" data-invoice_no="{{$data->invoice_no}}" data-expense_head="{{$data->expense_head}}" data-name="{{$data->name}}" data-description="{{$data->description}}"  class="edit"><img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/></a>
        <a href="javascript:void(0);"  data-id="{{$data->id}}" class="delete"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>
        </td>
  </tr>
  @endforeach
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->


<!--Edit Modal-->
<div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-md">
<div class="modal-content">

 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Income Details </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<div class="row">
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Exam Type</label>
  <select class="form-control" name="expense_head" id="expense_head" aria-label="Default select example">
       @foreach($expense_head as $data)
       <option value="{{$data->expense_head}}">{{$data->expense_head}}</option>
       @endforeach
      
 </select>
</div>



<div class="form-group col-md-6 mb-2">
  <label class="form-label">Name</label>
  <input class="form-control" type="text" name="name" id="name" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Invoice no.</label>
  <input class="form-control" type="text" name="invoice_no" id="invoice_no" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">date</label>
  <input class="form-control" type="date" name="date" id="date" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Amount</label>
  <input class="form-control" type="number" name="amount" id="amount" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Attach Document</label>
  <img src=""  class="mb-2" id="document" width="70"/>
  <input class="form-control" type="file" accept="image/*" name="document"  />
  <span class="Error"></span>
</div>
<div class="form-group col-md-12">
  <label class="form-label">Description</label>
  <input class="form-control" type="text" id="description" name="description" required />
  <span class="Error"></span>
</div>


<div class="form-group contact-btn pl-3 mt-2">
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
<!--Edit Modal-->


 <!--Delete Modal-->
 <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
     <div class="modal-content">
       <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
        <form method="POST" id="delete_yes">
       <div class="modal-body">
         @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
           <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
           <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
       </div>
       <div class="modal-footer">
         <button type="submit" class="btn btn-primary" id="remove" >Done</button>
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
                <div class="container">
<div class="card shadow mb-4" >
    <div class="card-header py-3">
         <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;"> Add Expense</b></h3>   
        <div class="card-body">
            <div class="contact_form">
<form method="post" id="add_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<div class="row">
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Expense Head</label>
  <select class="form-control" name="expense_head" aria-label="Default select example">
       @foreach($expense_head as $data)
       <option value="{{$data->expense_head}}">{{$data->expense_head}}</option>
       @endforeach
      
 </select>
</div>



<div class="form-group col-md-6 mb-2">
  <label class="form-label">Name</label>
  <input class="form-control" type="text" name="name" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Invoice no.</label>
  <input class="form-control" type="text" name="invoice_no" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">date</label>
  <input class="form-control" type="date" name="date" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Amount</label>
  <input class="form-control" type="number" name="amount" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Attach Document</label>
  <input class="form-control" type="file" accept="image/*" name="document"  />
  <span class="Error"></span>
</div>
<div class="form-group col-md-12">
  <label class="form-label">Description</label>
  <input class="form-control" type="text" name="description" required />
  <span class="Error"></span>
</div>


<div class="form-group contact-btn pl-3 mt-2">
<button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
</div>
</div>
</form>
</div>

        </div>
    </div>
</div>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Expense List</b></h3>                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable_enq" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sr no.</th>
                                            <th>Expense head</th>
                                            <th>Name</th>
                                            <th>Invoice No.</th>
                                            <th>Amount</th>
                                            <th>Date</th> 
                                            <th>Action</th> 
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($expenses as $key=>$data)
  <tr>
    <td>{{$key+1}}</td>
    <td>{{$data->expense_head}}</td>
    <td>{{$data->name}}</td>
    <td>{{$data->invoice_no}}</td>
    <td>{{$data->amount}}</td>
    <td>{{$data->date}}</td>
 


    <td class="d-flex" style="gap:5px;">
        <a href="javascript:void(0);"   data-id="{{$data->id}}" data-date="{{$data->date}}" data-document="{{$data->document}}" data-amount="{{$data->amount}}" data-invoice_no="{{$data->invoice_no}}" data-expense_head="{{$data->expense_head}}" data-name="{{$data->name}}" data-description="{{$data->description}}"  class="edit"><img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/></a>
        <a href="javascript:void(0);"  data-id="{{$data->id}}" class="delete"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>
        </td>
  </tr>
  @endforeach
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->


<!--Edit Modal-->
<div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-md">
<div class="modal-content">
 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Income Details </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>   

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<div class="row">
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Exam Type</label>
  <select class="form-control" name="expense_head" id="expense_head" aria-label="Default select example">
       @foreach($expense_head as $data)
       <option value="{{$data->expense_head}}">{{$data->expense_head}}</option>
       @endforeach
      
 </select>
</div>



<div class="form-group col-md-6 mb-2">
  <label class="form-label">Name</label>
  <input class="form-control" type="text" name="name" id="name" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Invoice no.</label>
  <input class="form-control" type="text" name="invoice_no" id="invoice_no" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">date</label>
  <input class="form-control" type="date" name="date" id="date" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Amount</label>
  <input class="form-control" type="number" name="amount" id="amount" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Attach Document</label>
  <img src=""  class="mb-2" id="document" width="70"/>
  <input class="form-control" type="file" accept="image/*" name="document"  />
  <span class="Error"></span>
</div>
<div class="form-group col-md-12">
  <label class="form-label">Description</label>
  <input class="form-control" type="text" id="description" name="description" required />
  <span class="Error"></span>
</div>


<div class="form-group contact-btn pl-3 mt-2">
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
<!--Edit Modal-->


 <!--Delete Modal-->
 <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
     <div class="modal-content">
        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
        <form method="POST" id="delete_yes">
       <div class="modal-body">
         @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
           <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
           <p class="form-label text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
       </div>
       <div class="modal-footer">
         <button type="submit" class="btn btn-primary" id="remove" >Done</button>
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
                <div class="container">
<div class="card shadow mb-4 ifstartup" >
    <div class="card-header py-3">
         <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;"> Add Expense</b><img src="https://img.icons8.com/color/50/000000/lock--v1.png"/ style=" height:30px;width:30px;margin-top: 3px;"></h3>   
        <div class="card-body">
            <div class="contact_form">
<form method="post" id="add_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<div class="row">
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Expense Head</label>
  <select class="form-control" name="expense_head" aria-label="Default select example">
       @foreach($expense_head as $data)
       <option value="{{$data->expense_head}}">{{$data->expense_head}}</option>
       @endforeach
      
 </select>
</div>



<div class="form-group col-md-6 mb-2">
  <label class="form-label">Name</label>
  <input class="form-control" type="text" name="name" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Invoice no.</label>
  <input class="form-control" type="text" name="invoice_no" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">date</label>
  <input class="form-control" type="date" name="date" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Amount</label>
  <input class="form-control" type="number" name="amount" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Attach Document</label>
  <input class="form-control" type="file" accept="image/*" name="document"  />
  <span class="Error"></span>
</div>
<div class="form-group col-md-12">
  <label class="form-label">Description</label>
  <input class="form-control" type="text" name="description" required />
  <span class="Error"></span>
</div>


<div class="form-group contact-btn pl-3 mt-2">
<button type="submit" class="btn btn-primary" disabled id="btn_contact" >Submit Now</button>
</div>
</div>
</form>
</div>

        </div>
    </div>
</div>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Expense List</b></h3>                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable_enq" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sr no.</th>
                                            <th>Expense head</th>
                                            <th>Name</th>
                                            <th>Invoice No.</th>
                                            <th>Amount</th>
                                            <th>Date</th> 
                                            <th>Action</th> 
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($expenses as $key=>$data)
  <tr>
    <td>{{$key+1}}</td>
    <td>{{$data->expense_head}}</td>
    <td>{{$data->name}}</td>
    <td>{{$data->invoice_no}}</td>
    <td>{{$data->amount}}</td>
    <td>{{$data->date}}</td>
 


   <td class="d-flex" style="gap:5px;">
        <a href="javascript:void(0);"  disabled data-id="{{$data->id}}" data-date="{{$data->date}}" data-document="{{$data->document}}" data-amount="{{$data->amount}}" data-invoice_no="{{$data->invoice_no}}" data-expense_head="{{$data->expense_head}}" data-name="{{$data->name}}" data-description="{{$data->description}}"  class="edit"><img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/></a>
        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" class="delete"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>
        </td>
  </tr>
  @endforeach
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->


<!--Edit Modal-->
<div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-md">
<div class="modal-content">
 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Income Details </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>   

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<div class="row">
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Exam Type</label>
  <select class="form-control" name="expense_head" id="expense_head" aria-label="Default select example">
       @foreach($expense_head as $data)
       <option value="{{$data->expense_head}}">{{$data->expense_head}}</option>
       @endforeach
      
 </select>
</div>



<div class="form-group col-md-6 mb-2">
  <label class="form-label">Name</label>
  <input class="form-control" type="text" name="name" id="name" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Invoice no.</label>
  <input class="form-control" type="text" name="invoice_no" id="invoice_no" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">date</label>
  <input class="form-control" type="date" name="date" id="date" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Amount</label>
  <input class="form-control" type="number" name="amount" id="amount" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Attach Document</label>
  <img src=""  class="mb-2" id="document" width="70"/>
  <input class="form-control" type="file" accept="image/*" name="document"  />
  <span class="Error"></span>
</div>
<div class="form-group col-md-12">
  <label class="form-label">Description</label>
  <input class="form-control" type="text" id="description" name="description" required />
  <span class="Error"></span>
</div>


<div class="form-group contact-btn pl-3 mt-2">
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
<!--Edit Modal-->


 <!--Delete Modal-->
 <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
     <div class="modal-content">
       <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
        <form method="POST" id="delete_yes">
       <div class="modal-body">
         @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
           <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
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
                <div class="container">
<div class="card shadow mb-4 all_plan_modal" >
    <div class="card-header py-3">
         <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;"> Add Expense</b><img src="https://img.icons8.com/color/50/000000/lock--v1.png"/ style=" height:30px;width:30px;margin-top: 3px;"></h3>   
        <div class="card-body">
            <div class="contact_form">
<form method="post" id="add_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<div class="row">
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Expense Head</label>
  <select class="form-control" name="expense_head" aria-label="Default select example">
       @foreach($expense_head as $data)
       <option value="{{$data->expense_head}}">{{$data->expense_head}}</option>
       @endforeach
      
 </select>
</div>



<div class="form-group col-md-6 mb-2">
  <label class="form-label">Name</label>
  <input class="form-control" type="text" name="name" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Invoice no.</label>
  <input class="form-control" type="text" name="invoice_no" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">date</label>
  <input class="form-control" type="date" name="date" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Amount</label>
  <input class="form-control" type="number" name="amount" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Attach Document</label>
  <input class="form-control" type="file" accept="image/*" name="document"  />
  <span class="Error"></span>
</div>
<div class="form-group col-md-12">
  <label class="form-label">Description</label>
  <input class="form-control" type="text" name="description" required />
  <span class="Error"></span>
</div>


<div class="form-group contact-btn pl-3 mt-2">
<button type="submit" class="btn btn-primary" disabled id="btn_contact">Submit Now</button>
</div>
</div>
</form>
</div>

        </div>
    </div>
</div>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Expense List</b></h3>                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable_enq" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sr no.</th>
                                            <th>Expense head</th>
                                            <th>Name</th>
                                            <th>Invoice No.</th>
                                            <th>Amount</th>
                                            <th>Date</th> 
                                            <th>Action</th> 
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($expenses as $key=>$data)
  <tr>
    <td>{{$key+1}}</td>
    <td>{{$data->expense_head}}</td>
    <td>{{$data->name}}</td>
    <td>{{$data->invoice_no}}</td>
    <td>{{$data->amount}}</td>
    <td>{{$data->date}}</td>
 


   <td class="d-flex" style="gap:5px;">
        <a href="javascript:void(0);"  disabled data-id="{{$data->id}}" data-date="{{$data->date}}" data-document="{{$data->document}}" data-amount="{{$data->amount}}" data-invoice_no="{{$data->invoice_no}}" data-expense_head="{{$data->expense_head}}" data-name="{{$data->name}}" data-description="{{$data->description}}"  class="edit"><img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/></a>
        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" class="delete"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>
        </td>
  </tr>
  @endforeach
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->


<!--Edit Modal-->
<div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-md">
<div class="modal-content">
 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Income Details </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>  

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<div class="row">
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Exam Type</label>
  <select class="form-control" name="expense_head" id="expense_head" aria-label="Default select example">
       @foreach($expense_head as $data)
       <option value="{{$data->expense_head}}">{{$data->expense_head}}</option>
       @endforeach
      
 </select>
</div>



<div class="form-group col-md-6 mb-2">
  <label class="form-label">Name</label>
  <input class="form-control" type="text" name="name" id="name" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Invoice no.</label>
  <input class="form-control" type="text" name="invoice_no" id="invoice_no" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">date</label>
  <input class="form-control" type="date" name="date" id="date" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Amount</label>
  <input class="form-control" type="number" name="amount" id="amount" required />
  <span class="Error"></span>
</div>
<div class="form-group col-md-6 mb-2">
  <label class="form-label">Attach Document</label>
  <img src=""  class="mb-2" id="document" width="70"/>
  <input class="form-control" type="file" accept="image/*" name="document"  />
  <span class="Error"></span>
</div>
<div class="form-group col-md-12">
  <label class="form-label">Description</label>
  <input class="form-control" type="text" id="description" name="description" required />
  <span class="Error"></span>
</div>


<div class="form-group contact-btn pl-3 mt-2">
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
<!--Edit Modal-->


 <!--Delete Modal-->
 <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
     <div class="modal-content">
        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
        <form method="POST" id="delete_yes">
       <div class="modal-body">
         @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
           <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
           <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
       </div>
       <div class="modal-footer">
         <button type="submit" class="btn btn-primary" id="remove" >Done</button>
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
    
 <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

<script>
            const { jsPDF } = window.jspdf;

        let currentPage = 1;
    $(document).ready(function() {
   
    var currentFilter = '';

    $('.search_data').keyup(function() {
        var searchKeyword = $(this).val();
        if (searchKeyword.length >= 3) {
            currentPage = 1;
            view_expense_api(currentPage, searchKeyword);
        } else {
            view_expense_api(currentPage);
        }
    });

    $('#searchButton').on('click', function() {
        var income_head_search = $('#income_head_search').val();
        var fromDate = $('#enquiryFromDate').val();
        var toDate = $('#enquiryToDate').val();
        var call_type = $('#call_type').val();
        var searchKeyword = $('.search_data').val();
    

        view_expense_api(currentPage, searchKeyword, income_head_search, fromDate, toDate);
    });
    
       $('#resetButton').on('click', function() {
        $('#enquirySource').val('Source');
        $('#admissionsession').val('Select');
        $('#enquiryFromDate').val('Select');
        $('#enquiryToDate').val('Select');
        $('#class_type').val('Status');
        $('.search_data').val('');

        view_expense_api(currentPage);
    });

    view_expense_api(); // Initial load

  
});
  function view_expense_api(page = 1, search = '', income_head_search = '', fromDate = '', toDate = '') {
        var affiliate_id = $("#affiliate_id").val();
        var search_data = search || $("#search_data").val();

        $.ajax({
            url: "{{ url('partner/view_expense_api') }}",
            type: 'POST',
            data: {
                affiliate_id: affiliate_id,
                search: search_data,
                page: page,
                income_head_search: income_head_search,
                from_date: fromDate,
                to_date: toDate
            },
            success: function(response) {
                var tbody = $('#myTable_enq tbody');
                var pagination = $('#pagination');

                var result = response.data;
                
                $('#total_inq').text(response.total);
                $('#t_expense').text('₹' + Number(response.total_amount).toLocaleString('en-IN'));
                console.log(result);

                tbody.empty();
                pagination.empty();

                $.each(response.data, function(key, data) {
                let row = `
                    <tr>
                        <td>${key + 1}</td>
                          <td>
                         <form action="/expense/invoice" method="GET" target="_blank">
                            <input type="hidden" name="id" value="${data.id}" />
                            <input type="hidden" name="invoice_no" value="${data.invoice_no}" />
                            <input type="hidden" name="amount" value="${data.amount}" />
                            <input type="hidden" name="affiliate_id" value="${data.affiliate_id}" />
                            <button type="submit" class="btn btn-sm btn-info">Receipt</button>
                        </form>
                        </td>
                        <td style="white-space:nowrap;" >${data.expense_head}</td>
                        <td style="white-space:nowrap;" >${data.name}</td>
                        <td>${data.invoice_no}</td>
                        <td style="white-space:nowrap;" >${data.amount}</td>
                          <td>
                        
                        <img src ="${data.document}"   style="height:100px;width:100px;"   />
                    
                    </td>
                        <td style="white-space:nowrap;" >${data.date}</td>
                        <td class="d-flex" style="gap:5px;">
                            <a href="javascript:void(0);" data-id="${data.id}" data-date="${data.date}" data-document="${data.document}" data-amount="${data.amount}" data-invoice_no="${data.invoice_no}" data-expense_head="${data.expense_head}" data-name="${data.name}" data-description="${data.description}" class="edit">
                                <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                            </a>
                            <a href="javascript:void(0);" data-id="${data.id}" class="delete">
                                <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                            </a>
                        </td>
                    </tr>
                `;
                tbody.append(row);
            });

                // Pagination links
                if (response.last_page > 1) {
                    for (let i = 1; i <= response.last_page; i++) {
                        pagination.append(`
                            <li class="page-item ${i === response.current_page ? 'active' : ''}">
                                <a class="page-link" href="javascript:void(0);" onclick="view_expense_api(${i})">${i}</a>
                            </li>
                        `);
                    }
                }
                
              // Delete
                              $('.delete').on('click', function(e) {
                    var id = $(this).attr("data-id");
                    $('#deleted_id').val(id);
                    $('#deleteModal').modal('show');
                    
                    
                    
                    });
                    
                    
                    // Edit
                     $('.edit').on('click', function(e) {
        
           var id = $(this).attr("data-id");
           var expense_head = $(this).attr("data-expense_head");
           var name = $(this).attr("data-name");
           var amount = $(this).attr("data-amount");
           var date = $(this).attr("data-date");
           var documents = $(this).attr("data-document");
           var description = $(this).attr("data-description");
           var invoice_no = $(this).attr("data-invoice_no");
         
     


            $('#id').val(id);
            $('#expense_head').val(expense_head);
            $('#description').val(description);
            $('#amount').val(amount);
            $('#date').val(date);
            $('#invoice_no').val(invoice_no);
            $('#name').val(name);
           $('#document').attr('src', documents);

         
            
            $('#edit_modal').modal('show');

});


            }
        });
    }
  

$('#add_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('add_expenses')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#add_modal').modal('hide');

swal("Expenses  Added  Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  


    


// Delete Yes 

$('#delete_yes').submit(function(e){

$("#remove").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);

$.ajax({
type: "POST",
url: "{{url('delete_expenses')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#deleteModal').modal('hide');

swal("Data Deleted  Successfully", "", "success");
view_expense_api(currentpage);





$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Data not deleted ", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  


// Update Call Logs


$('#edit_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('edit_expenses')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#edit_modal').modal('hide');

swal("Details  Updated  Successfully", "", "success");
view_expense_api(currentpage);
$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  


   $('#exportButtonExcel').on('click', function() {
      
    var affiliate_id = $('#affiliate_id').val();
    var newValue = $('#edit_list_id').val();

    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        dataType: 'json', // ✅ important
        data: {
            affiliate_id: affiliate_id,
            data_name: "expense_list",
        },
        success: function(result) {

            console.log(result); // debug

            if (result.data && result.data.length > 0) {

                var workbook = XLSX.utils.book_new();

                var cleanedData = result.data.map(function(row) {

                    var cleanedRow = Object.assign({}, row);

                    for (var key in cleanedRow) {
                        if (typeof cleanedRow[key] === 'string') {
                            cleanedRow[key] = cleanedRow[key]
                                .replace(/<a\b[^>]*>(.*?)<\/a>/g, '$1');
                        }
                    }

                    return cleanedRow;
                });

                var worksheet = XLSX.utils.json_to_sheet(cleanedData);

                XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');

                var excelData = XLSX.write(workbook, {
                    bookType: 'xlsx',
                    type: 'array'
                });

                var blob = new Blob([excelData], {
                    type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                });

                saveAs(blob, 'expense.xlsx');

            } else {
                alert('No data found');
            }
        },
        error: function(err) {
            console.log(err);
            alert('Something went wrong');
        }
    });
});


          
$('#exportButtonPdf').on('click', function() {

    var affiliate_id = $('#affiliate_id').val();

    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        dataType: 'json', // ✅ important
        data: {
            affiliate_id: affiliate_id,
            data_name: "expense_list",
        },
        success: function(result) {

            console.log(result); // debug

            if (result.data && result.data.length > 0) {

                var cleanedData = result.data.map(function(row, index) {

                    var cleanedRow = Object.assign({}, row);
                    cleanedRow["Sr No."] = index + 1;

                    for (var key in cleanedRow) {
                        if (typeof cleanedRow[key] === 'string') {
                            cleanedRow[key] = cleanedRow[key]
                                .replace(/<a\b[^>]*>(.*?)<\/a>/g, '$1');
                        }
                    }

                    return cleanedRow;
                });

                let headers = Object.keys(cleanedData[0]);
                headers = ["Sr No.", ...headers.filter(h => h !== "Sr No.")];

                const doc = new jsPDF('l', 'mm', 'a4');

                const fontSize = 8;
                doc.setFontSize(fontSize);

                const pageWidth = doc.internal.pageSize.width - 20;
                const columnWidth = pageWidth / headers.length;

                doc.autoTable({
                    head: [headers],
                    body: cleanedData.map(row =>
                        headers.map(header => String(row[header] || ''))
                    ),
                    theme: 'grid',
                    styles: {
                        fontSize: fontSize,
                        cellPadding: 1,
                        overflow: 'linebreak'
                    },
                    headStyles: {
                        fillColor: [22, 160, 133],
                        textColor: [255, 255, 255],
                        fontSize: fontSize + 1,
                        fontStyle: 'bold'
                    },
                    columnStyles: headers.reduce((styles, header, index) => {
                        styles[index] = { cellWidth: columnWidth };
                        return styles;
                    }, {}),
                    margin: { top: 10 },
                    startY: 20
                });

                doc.save('expense.pdf');

            } else {
                alert('No data found');
            }
        },
        error: function(err) {
            console.log(err);
            alert('Something went wrong');
        }
    });
});



      $('.close').on('click', function(e) {

$('#add_modal').modal('hide');
});
      $('.close').on('click', function(e) {

$('#edit_modal').modal('hide');
});
      $('.close').on('click', function(e) {

$('#deleteModal').modal('hide');
});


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