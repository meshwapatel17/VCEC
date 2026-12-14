@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
$expense_head = DB::table('app_program_expense_head')->where('affiliate_id',$adminlogin->id)->get();
$expenses = DB::table('app_program_expenses')->where('affiliate_id',$adminlogin->id)->orderBy('id', 'desc')->get();

$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));

@endphp
<style>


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
    background-color: red;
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
  
  input:checked + .custom-switch-indicator {
    background-color: #1cc88a;
  }
  
  
  
  input:checked + .custom-switch-indicator:before {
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

            <div class="container-xxl flex-grow-1 container-p-y">
           
              

      <section class="main" style="">
      
           <!-- Begin Page Content -->
                <div class="">
<div class="card shadow mb-4" >
    <div class="card-header py-3">
         <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;"> Add Extra Admission Field</b></h3>   
        <div class="card-body">
            <div class="contact_form">
<form method="post" id="add_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">




<div class="form-group col-md-8 mb-2">
  <label class="form-label">Field Name</label>
  <input class="form-control" type="text" name="field_name" required />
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
              <h3 class="mt-2" ><b style="font-size:18px;">Field List</b></h3>  
                                                  <div class="row">
                <div class="col-lg-12">
                                                                                   <input type="text"  class="form-control mb-2 search_data" placeholder="Search Data...."   /> 
  
                </div>
               
            </div> 

              </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable_enq" width="100%" cellspacing="0">
           
                                    <thead>
                                        <tr>
                                            <th class="text-center">Sr no.</th>
                                            <th class="text-center">Field Name</th>
                                           
                                            <th class="text-center">Status</th> 
                                            <th class="text-center">Action</th> 
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                            
                                      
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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Details </h1>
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




<div class="form-group col-md-12 mb-2">
  <label class="form-label">Field Name</label>
  <input class="form-control" type="text" name="field_name" id="field_name" required />
  <span class="Error"></span>
</div>






<div class="form-group contact-btn pl-3 mt-2">
<button type="submit" class="btn btn-primary" id="editbtn_contact" >Submit Now</button>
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
         @csrf <input type="hidden" name="id" id="deleted_id" value="" />
           <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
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
            url: "{{ url('partner/view_admission_form_field_api') }}",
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
                console.log(result);

                tbody.empty();
                pagination.empty();

                $.each(response.data, function(key, data) {
                let row = `
                    <tr>
                        <td>${key + 1}</td>
                       
                        <td  class="text-center" style="white-space:nowrap;" >${data.field_name}</td>
                         <td class="text-center">
                            <label class="custom-switch">
                                <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input StatusSwitch" value="${data.id}" ${data.field_status == 1 ? 'checked' : ''}>
                                <span class="custom-switch-indicator"></span>
                            </label>
                        </td>
                        <td class="d-flex" style="gap:5px;justify-content: center;">
                            <a href="javascript:void(0);" data-id="${data.id}" data-field_name="${data.field_name}"  class="edit">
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
                    
                   $('.edit').on('click', function(e) {
                       
                       
                    $('#id').val($(this).attr("data-id"));
                    $('#field_name').val($(this).attr("data-field_name"));
                    
                    $('#edit_modal').modal('show');
                    
                
                    });
                    
                        $('.StatusSwitch').change(function() {
            var isChecked = $(this).is(':checked');
            var switchLabel = this.value;
            var checkedVal = isChecked ? 1 : 0;

            var formData = new FormData();
            formData.append('id', switchLabel);
            formData.append('status', checkedVal);

            $.ajax({
                type: "POST",
                url: "{{url('admission_form_field_status')}}",
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                encode: true,
                success: function() {
                    swal("Status Updated Successfully", " ", "success");
                    fetchData(currentPage);
                }
            });
        });
                    
                    
                 

            }
        });
    }
  

$('#add_form').submit(function(e){
    e.preventDefault();

    $("#btn_contact").prop('disabled', true);
    $(".spinner-border-sm").css("display", "inline-block");

    var formData = new FormData(this);

    $.ajax({
        type: "POST",
        url: "{{url('add_form_field')}}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        encode: true,
        success: function(response) {
            $("#btn_contact").prop('disabled', false);
            $(".spinner-border-sm").css("display", "none");

            if(response.success === 'success' && response.data === '1') {
                $('#add_modal').modal('hide');
                swal("Field Added Successfully", "", "success");
                view_expense_api(1);
            } else if(response.success === 'error' && response.data === '0') {
                swal("Field Already Added", "", "warning");
            } else {
                swal("Something Went Wrong!", "", "error");
            }
        },
        error: function(errResponse) {
            swal("Something Went Wrong!", "", "error");
            $("#btn_contact").prop('disabled', false);
            $(".spinner-border-sm").css("display", "none");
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
url: "{{url('delete_form_field')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#deleteModal').modal('hide');

swal("Data Deleted  Successfully", "", "success");
view_expense_api(1);





$("#remove").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Data not deleted ", "error");
$("#remove").prop('disabled', false);


}
});

});  


// Update Call Logs


$('#edit_form').submit(function(e){
    e.preventDefault();

    $("#editbtn_contact").prop('disabled', true);

    var formData = new FormData(this);

    $.ajax({
        type: "POST",
        url: "{{url('edit_form_field')}}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        encode: true,
        success: function(response) {
            $("#editbtn_contact").prop('disabled', false);
            if (response.success === 'success' && response.data === '1') {
                $('#edit_modal').modal('hide');
                swal("Details Updated Successfully", "", "success");
                view_expense_api(1);
            } else if (response.success === 'error' && response.data === '0') {
                swal(response.message || "Duplicate field exists", "", "warning");
            } else {
                swal("Something Went Wrong!", "", "error");
            }
        },
        error: function(errResponse) {
            swal("Something Went Wrong!", "", "error");
            $("#editbtn_contact").prop('disabled', false);
        }
    });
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
window.location = "{{ url('admin/login')}}";
</script> @endif