@if(Session::get('admin_login')) 
@foreach(session()->get('admin_login') as $adminlogin) 
@extends('Admin.layouts.testmaster') 
@section('testcontent')

@php
$category=DB::table('dc_affiliate_category_list')->where('status','=','active')->get();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
@endphp
<link href="https://digitalclassworld.com/business-listing/public/dist/vendors4/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
<style>
 
.store_card_offer{
    
    position:absolute;
    left:0;
    top:0;
    font-size:13px;
    background:#da0325;
    color:#ffffff;
    font-weight:bold;
    height:24px;
    line-height:24px;
    padding-left:10px;
    border-top-left-radius:6px;
}


.store_card_offer:before {
    content: "";
    width: 0;
    height: 0;
    border-width: 12px;
    border-style: solid;
    border-color: #da0325 transparent #da0325 #da0325;
    position: absolute;
    top: 0;
    right: -20px;
}

.store_card_offergreen{
    
    position:absolute;
    left:0;
    top:0;
    font-size:13px;
    background:#4caf50;
    color:#ffffff;
    font-weight:bold;
    height:24px;
    line-height:24px;
    padding-left:10px;
    border-top-left-radius:6px;
}
.store_card_offergreen:before {
    content: "";
    width: 0;
    height: 0;
    border-width: 12px;
    border-style: solid;
    border-color: #4caf50 transparent #4caf50 #4caf50;
    position: absolute;
    top: 0;
    right: -20px;
}



.bottom_border{
     border-bottom: 2px solid blue;
}
  .contentStep1 {
    display: block;
  }

  .contentStep2 {
    display: none;
  }

  .contentStep3 {
    display: none;
  }
  .contentStep4 {
    display: none;
  }


  .select2-container {
width: -webkit-fill-available !important;
}
.select2-container--default .select2-selection--single {
height:40px !important;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #444;
    line-height: 40px !important;
}

  input[type="text"]::placeholder { /* Firefox, Chrome, Opera */
      color: black;
   }
   input[type="email"]:-ms-input-placeholder { /* Internet Explorer 10-11 */
      color: black;
   }
   label{
   color: black;
   }
   
    @media only screen and (max-width: 600px) {
  .main_heading{
        display:none;
    }
}

.nav-pills .nav-link:not(.active,.disabled) {
    background: rgba(67, 89, 113, .1);
}

.select2-container--default .select2-selection--single{
    
    border:1px solid #d9dee3 !important;
}
.select2-container--default .select2-search--inline .select2-search__field{
    
    display:none !important;
}
.select2-container--default .select2-selection--multiple{
    
    border: 1px solid #d9dee3 !important;
      height: 40px !important;
        line-height: 40px !important;
}
</style>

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
                 <li>
                         <a href="javascript:void(0);" style="background-color: #696cff;
    color: #fff;font-size:16px;" class="btn  common_modal_btn">Upgrade Plan 🚀</a>
          </li>
              @else
                   <li>
                         <a href="javascript:void(0);" style="background-color: #696cff;
    color: #fff;font-size:16px;" class="btn  common_modal_btn">Upgrade Plan 🚀</a>
          </li>
          @endif
          <!-- / Style Switcher-->
          
          <li>&emsp;</li>
          <li>&emsp;</li>

                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <a class="nav-link dropdown-toggle hide-arrow"  style="color: #ffffff;
    border-radius: 50%;
    background: #696cff;padding:3px;" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar ">
                        
                      <span style="font-size:25px;display: block;text-align:center;">{{$firstLetter ?? 'A'}}</span>
                    </div>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                  
                    
                    <li>
                      <a class="dropdown-item" href="https://partner.digitalclassworld.com/digitalclass/manage/profile">
                        <i class="bx bx-user me-2"></i>
                        <span class="align-middle">My Profile</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="https://partner.digitalclassworld.com/digitalclass/sitesettings">
                        <i class="bx bx-cog me-2"></i>
                        <span class="align-middle">Settings</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="https://partner.digitalclassworld.com/digitalclass/purchase">
                        <span class="d-flex align-items-center align-middle">
                          <i class="flex-shrink-0 bx bx-credit-card me-2"></i>
                          <span class="flex-grow-1 align-middle">Billing</span>
                        </span>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider"></div>
                    </li>
                    <li>
                      <a class="dropdown-item btn_logout" href="javascript:void(0);" >
                        <i class="bx bx-power-off me-2"></i>
                        <span class="align-middle">Log Out</span>
                      </a>
                    </li>
                  </ul>
                </li>
                <!--/ User -->
              </ul>
            </div>
          </nav>

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
               <div class="container-xxl flex-grow-1 container-p-y">
            <!-- Content -->
<input type="hidden" name="affiliate_id" id="affiliate_id" value="{{$adminlogin->id}}" />
<input type="hidden" name="email" id="email" value="{{$adminlogin->email}}" />
<input type="hidden" name="logo" id="mainlogo" value="{{$adminlogin->logo}}" />
<input type="hidden" name="password" id="password" value="{{$adminlogin->password}}" />
<input type="hidden" name="business_address" id="business_address" value="{{$adminlogin->business_address}}" />
<input type="hidden" name="business_type" id="business_type" value="{{$adminlogin->business_type}}" />
<input type="hidden" name="business_name" id="business_name" value="{{$adminlogin->business_name}}" />
<input type="hidden" name="contact" id="contact" value="{{$adminlogin->contact}}" />
<input type="hidden" name="created_at" id="created_at" value="{{$adminlogin->created_at}}" />
 <div class="card p-2" style="background:#ffffff;"> 
<div class="col-xl-12">
  <div class="nav-align-top mb-4">
    <ul class="nav nav-pills mb-3 nav-fill" role="tablist">
      <li class="nav-item me-2" role="presentation">
        <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-justified-home" aria-controls="navs-pills-justified-home" aria-selected="true">
          <i class="tf-icons bx bx-home me-1"></i> List New Business 
        </button>
      </li>
     
      <li class="nav-item" role="presentation">
        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-justified-messages" aria-controls="navs-pills-justified-messages" aria-selected="false" tabindex="-1">
          <i class="tf-icons bx bx-message-square me-1"></i> Listed Business <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-danger ms-1" id="listed_business_count">0</span></button>
      </li>
    </ul>
    <div class="tab-content">
      <div class="tab-pane fade show active" id="navs-pills-justified-home" role="tabpanel">
     <div class="button-content" id="new_business">
          <div class="row d-flex" style="    flex-wrap:wrap;">
            <div class="col-md-3">
              <div class="step-1" style="text-align:center;">
                   <p class=" btn_step1  add_class_border1" style="cursor: pointer;font-size:16px;font-weight: 800;"><img width="40" height="40" src="https://img.icons8.com/ios-filled/40/1-circle.png" alt="1-circle"/><br>
                 <span> Profile Setup</span>
                </p>
              
              </div>
            </div>
           
            <div class="col-md-3">
              <div class="step-2" style="text-align:center;">
                <p class=" btn_step2  add_class_border2" style="cursor: pointer;font-size:16px;font-weight: 800;">
                <img width="40" height="40" src="https://img.icons8.com/ios-filled/40/2-circle.png" alt="1-circle"><br>
                <span> Business Setup </span>
                </p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="step-3" style="text-align:center;">
                <p class=" btn_step3  add_class_border3" style="cursor: pointer;font-size:16px;font-weight: 800;">
                    <img width="40" height="40" src="https://img.icons8.com/ios-filled/40/3-circle.png" alt="1-circle"><br>
                    <span> Meta Linkup</span>
                    
                </p>
              </div>
            </div>
            
            <div class="col-md-3">
              <div class="step-4" style="text-align:center;">
                <p class=" btn_step4  add_class_border4" style="cursor: pointer;font-size:16px;font-weight: 800;">
                    <img width="40" height="40" src="https://img.icons8.com/ios-filled/40/4-circle.png" alt="1-circle"><br>
                    <span> Publish</span>
                    
                </p>
              </div>
            </div>
          </div>
          <form action="javascript:void(0);" method="POST" id="listing_form">
              <input type="hidden" name="lister_id" id="lister_id"   />
            <div class="master-content">
              <div class="contentStep1">
                <div class="col-lg-12">
                  <div class="content-form" style="border:1px solid #ebebeb;min-height:420px;padding:10px;">
                       <div class="mb-2">
                           <label class="form-label">Category Business</label>
                           <select class="form-select" name="type_of_school"  aria-label="Default select example">
  <option value="Institute"  selected>Institute</option>
  <option value="School">School</option>
  <option value="College">College</option>
  <option value="Ed-Tech Company">Ed-Tech Company</option>
  <option value="Education App">Education App</option>
  <option value="Youtube Channel">Youtube Channel</option>
</select>
                           </div>
                            <div class="mb-2">
                      <label class="form-label" style="font-weight:400;">Business Name <span style="color:red;">*</span>
                      </label>
                      <input type="text" id="school_name" name="school_name" maxlength="100" class="form-control" required>
                      </span>
                    </div>
                  
                   
                    <div class="mb-2">
                      <label class="form-label" style="font-weight:400;">Short Description Business <span style="color:green;font-size:12px;">(Minimum length 200 character)</span>
                      </label>
                      <input type="text" id="short_description" name="short_description" maxlength="200" required class="form-control mb-2">
                     
                      <span  style="color:#FF5722;font-weight:500;" id="length_show"></span>
                    </div>
                    <div class="mb-2">
                      <label class="form-label" style="font-weight:400;">Full Description Business <span style="color:green;font-size:12px;">(Max length 4000 character)</span>
                      </label>
                      <textarea id="full_description" name="full_description" class="form-control mb-2" rows="3" required maxlength="8000"></textarea>
                     <span  style="color:#FF5722;font-weight:500;" id="desc_length_show"></span>

                    </div>
                        <div class="row mt-1">
                      <div class="col-sm-6">
                        <div class="mb-2" style="    width: -webkit-fill-available;">
                          <label class="form-label" style="font-weight:400;">Email <span style="color:red;">*</span>
                          </label>
                          <input type="text" id="alt_email" name="alt_email" class="form-control" />
                        </div>
                      </div>
                     
                      <div class="col-sm-6">
                        <div class="mb-2" style="    width: -webkit-fill-available;">
                          <label class="form-label" style="font-weight:400;">Mobile <span style="color:red;">*</span>
                          </label>
                          <input id="alt_contact" name="alt_contact" class="form-control"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" maxlength="10" />
                        </div>
                      </div>
                    
                      <div class="col-sm-6">
                        <div class="mb-2">
                          <label class="form-label" for="country" style="font-weight:400;display: contents;">Country <span style="color:red;">*</span>
                          </label><br>
                          <select class="form-control select2" id="country" name="country" style="font-size: 15px;
                                                                                                    color: #795548;border: none;
                                                                                                    border-bottom: 1px solid #e3e8eb;" required >
                            <option selected value="Select Country">Select Country</option>
                            <option value="Afghanistan">Afghanistan</option>
                            <option value="Aland Islands">Aland Islands</option>
                            <option value="Albania">Albania</option>
                            <option value="Algeria">Algeria</option>
                            <option value="American Samoa">American Samoa</option>
                            <option value="Andorra">Andorra</option>
                            <option value="Angola">Angola</option>
                            <option value="Anguilla">Anguilla</option>
                            <option value="Antarctica">Antarctica</option>
                            <option value="Antigua And Barbuda">Antigua And Barbuda</option>
                            <option value="Argentina">Argentina</option>
                            <option value="Armenia">Armenia</option>
                            <option value="Aruba">Aruba</option>
                            <option value="Australia">Australia</option>
                            <option value="Austria">Austria</option>
                            <option value="Azerbaijan">Azerbaijan</option>
                            <option value="Bahamas The">Bahamas The</option>
                            <option value="Bahrain">Bahrain</option>
                            <option value="Bangladesh">Bangladesh</option>
                            <option value="Barbados">Barbados</option>
                            <option value="Belarus">Belarus</option>
                            <option value="Belgium">Belgium</option>
                            <option value="Belize">Belize</option>
                            <option value="Benin">Benin</option>
                            <option value="Bermuda">Bermuda</option>
                            <option value="Bhutan">Bhutan</option>
                            <option value="Bolivia">Bolivia</option>
                            <option value="Bonaire, Sint Eustatius and Saba">Bonaire, Sint Eustatius and Saba</option>
                            <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                            <option value="Botswana">Botswana</option>
                            <option value="Bouvet Island">Bouvet Island</option>
                            <option value="Brazil">Brazil</option>
                            <option value="British Indian Ocean Territory">British Indian Ocean Territory</option>
                            <option value="Brunei">Brunei</option>
                            <option value="Bulgaria">Bulgaria</option>
                            <option value="Burkina Faso">Burkina Faso</option>
                            <option value="Burundi">Burundi</option>
                            <option value="Cambodia">Cambodia</option>
                            <option value="Cameroon">Cameroon</option>
                            <option value="Canada">Canada</option>
                            <option value="Cape Verde">Cape Verde</option>
                            <option value="Cayman Islands">Cayman Islands</option>
                            <option value="Central African Republic">Central African Republic</option>
                            <option value="Chad">Chad</option>
                            <option value="Chile">Chile</option>
                            <option value="China">China</option>
                            <option value="Christmas Island">Christmas Island</option>
                            <option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
                            <option value="Colombia">Colombia</option>
                            <option value="Comoros">Comoros</option>
                            <option value="Congo">Congo</option>
                            <option value="Cook Islands">Cook Islands</option>
                            <option value="Costa Rica">Costa Rica</option>
                            <option value="Cote D&#039;Ivoire (Ivory Coast)">Cote D&#039;Ivoire (Ivory Coast)</option>
                            <option value="Croatia">Croatia</option>
                            <option value="Cuba">Cuba</option>
                            <option value="CuraÃ§ao">CuraÃ§ao</option>
                            <option value="Cyprus">Cyprus</option>
                            <option value="Czech Republic">Czech Republic</option>
                            <option value="Democratic Republic of the Congo">Democratic Republic of the Congo</option>
                            <option value="Denmark">Denmark</option>
                            <option value="Djibouti">Djibouti</option>
                            <option value="Dominica">Dominica</option>
                            <option value="Dominican Republic">Dominican Republic</option>
                            <option value="East Timor">East Timor</option>
                            <option value="Ecuador">Ecuador</option>
                            <option value="Egypt">Egypt</option>
                            <option value="El Salvador">El Salvador</option>
                            <option value="Equatorial Guinea">Equatorial Guinea</option>
                            <option value="Eritrea">Eritrea</option>
                            <option value="Estonia">Estonia</option>
                            <option value="Ethiopia">Ethiopia</option>
                            <option value="Falkland Islands">Falkland Islands</option>
                            <option value="Faroe Islands">Faroe Islands</option>
                            <option value="Fiji Islands">Fiji Islands</option>
                            <option value="Finland">Finland</option>
                            <option value="France">France</option>
                            <option value="French Guiana">French Guiana</option>
                            <option value="French Polynesia">French Polynesia</option>
                            <option value="French Southern Territories">French Southern Territories</option>
                            <option value="Gabon">Gabon</option>
                            <option value="Gambia The">Gambia The</option>
                            <option value="Georgia">Georgia</option>
                            <option value="Germany">Germany</option>
                            <option value="Ghana">Ghana</option>
                            <option value="Gibraltar">Gibraltar</option>
                            <option value="Greece">Greece</option>
                            <option value="Greenland">Greenland</option>
                            <option value="Grenada">Grenada</option>
                            <option value="Guadeloupe">Guadeloupe</option>
                            <option value="Guam">Guam</option>
                            <option value="Guatemala">Guatemala</option>
                            <option value="Guernsey and Alderney">Guernsey and Alderney</option>
                            <option value="Guinea">Guinea</option>
                            <option value="Guinea-Bissau">Guinea-Bissau</option>
                            <option value="Guyana">Guyana</option>
                            <option value="Haiti">Haiti</option>
                            <option value="Heard Island and McDonald Islands">Heard Island and McDonald Islands</option>
                            <option value="Honduras">Honduras</option>
                            <option value="Hong Kong S.A.R.">Hong Kong S.A.R.</option>
                            <option value="Hungary">Hungary</option>
                            <option value="Iceland">Iceland</option>
                            <option value="India">India</option>
                            <option value="Indonesia">Indonesia</option>
                            <option value="Iran">Iran</option>
                            <option value="Iraq">Iraq</option>
                            <option value="Ireland">Ireland</option>
                            <option value="Israel">Israel</option>
                            <option value="Italy">Italy</option>
                            <option value="Jamaica">Jamaica</option>
                            <option value="Japan">Japan</option>
                            <option value="Jersey">Jersey</option>
                            <option value="Jordan">Jordan</option>
                            <option value="Kazakhstan">Kazakhstan</option>
                            <option value="Kenya">Kenya</option>
                            <option value="Kiribati">Kiribati</option>
                            <option value="Kosovo">Kosovo</option>
                            <option value="Kuwait">Kuwait</option>
                            <option value="Kyrgyzstan">Kyrgyzstan</option>
                            <option value="Laos">Laos</option>
                            <option value="Latvia">Latvia</option>
                            <option value="Lebanon">Lebanon</option>
                            <option value="Lesotho">Lesotho</option>
                            <option value="Liberia">Liberia</option>
                            <option value="Libya">Libya</option>
                            <option value="Liechtenstein">Liechtenstein</option>
                            <option value="Lithuania">Lithuania</option>
                            <option value="Luxembourg">Luxembourg</option>
                            <option value="Macau S.A.R.">Macau S.A.R.</option>
                            <option value="Macedonia">Macedonia</option>
                            <option value="Madagascar">Madagascar</option>
                            <option value="Malawi">Malawi</option>
                            <option value="Malaysia">Malaysia</option>
                            <option value="Maldives">Maldives</option>
                            <option value="Mali">Mali</option>
                            <option value="Malta">Malta</option>
                            <option value="Man (Isle of)">Man (Isle of)</option>
                            <option value="Marshall Islands">Marshall Islands</option>
                            <option value="Martinique">Martinique</option>
                            <option value="Mauritania">Mauritania</option>
                            <option value="Mauritius">Mauritius</option>
                            <option value="Mayotte">Mayotte</option>
                            <option value="Mexico">Mexico</option>
                            <option value="Micronesia">Micronesia</option>
                            <option value="Moldova">Moldova</option>
                            <option value="Monaco">Monaco</option>
                            <option value="Mongolia">Mongolia</option>
                            <option value="Montenegro">Montenegro</option>
                            <option value="Montserrat">Montserrat</option>
                            <option value="Morocco">Morocco</option>
                            <option value="Mozambique">Mozambique</option>
                            <option value="Myanmar">Myanmar</option>
                            <option value="Namibia">Namibia</option>
                            <option value="Nauru">Nauru</option>
                            <option value="Nepal">Nepal</option>
                            <option value="Netherlands">Netherlands</option>
                            <option value="New Caledonia">New Caledonia</option>
                            <option value="New Zealand">New Zealand</option>
                            <option value="Nicaragua">Nicaragua</option>
                            <option value="Niger">Niger</option>
                            <option value="Nigeria">Nigeria</option>
                            <option value="Niue">Niue</option>
                            <option value="Norfolk Island">Norfolk Island</option>
                            <option value="North Korea">North Korea</option>
                            <option value="Northern Mariana Islands">Northern Mariana Islands</option>
                            <option value="Norway">Norway</option>
                            <option value="Oman">Oman</option>
                            <option value="Pakistan">Pakistan</option>
                            <option value="Palau">Palau</option>
                            <option value="Palestinian Territory Occupied">Palestinian Territory Occupied</option>
                            <option value="Panama">Panama</option>
                            <option value="Papua new Guinea">Papua new Guinea</option>
                            <option value="Paraguay">Paraguay</option>
                            <option value="Peru">Peru</option>
                            <option value="Philippines">Philippines</option>
                            <option value="Pitcairn Island">Pitcairn Island</option>
                            <option value="Poland">Poland</option>
                            <option value="Portugal">Portugal</option>
                            <option value="Puerto Rico">Puerto Rico</option>
                            <option value="Qatar">Qatar</option>
                            <option value="Reunion">Reunion</option>
                            <option value="Romania">Romania</option>
                            <option value="Russia">Russia</option>
                            <option value="Rwanda">Rwanda</option>
                            <option value="Saint Helena">Saint Helena</option>
                            <option value="Saint Kitts And Nevis">Saint Kitts And Nevis</option>
                            <option value="Saint Lucia">Saint Lucia</option>
                            <option value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
                            <option value="Saint Vincent And The Grenadines">Saint Vincent And The Grenadines</option>
                            <option value="Saint-Barthelemy">Saint-Barthelemy</option>
                            <option value="Saint-Martin (French part)">Saint-Martin (French part)</option>
                            <option value="Samoa">Samoa</option>
                            <option value="San Marino">San Marino</option>
                            <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                            <option value="Saudi Arabia">Saudi Arabia</option>
                            <option value="Senegal">Senegal</option>
                            <option value="Serbia">Serbia</option>
                            <option value="Seychelles">Seychelles</option>
                            <option value="Sierra Leone">Sierra Leone</option>
                            <option value="Singapore">Singapore</option>
                            <option value="Sint Maarten (Dutch part)">Sint Maarten (Dutch part)</option>
                            <option value="Slovakia">Slovakia</option>
                            <option value="Slovenia">Slovenia</option>
                            <option value="Solomon Islands">Solomon Islands</option>
                            <option value="Somalia">Somalia</option>
                            <option value="South Africa">South Africa</option>
                            <option value="South Georgia">South Georgia</option>
                            <option value="South Korea">South Korea</option>
                            <option value="South Sudan">South Sudan</option>
                            <option value="Spain">Spain</option>
                            <option value="Sri Lanka">Sri Lanka</option>
                            <option value="Sudan">Sudan</option>
                            <option value="Suriname">Suriname</option>
                            <option value="Svalbard And Jan Mayen Islands">Svalbard And Jan Mayen Islands</option>
                            <option value="Swaziland">Swaziland</option>
                            <option value="Sweden">Sweden</option>
                            <option value="Switzerland">Switzerland</option>
                            <option value="Syria">Syria</option>
                            <option value="Taiwan">Taiwan</option>
                            <option value="Tajikistan">Tajikistan</option>
                            <option value="Tanzania">Tanzania</option>
                            <option value="Thailand">Thailand</option>
                            <option value="Togo">Togo</option>
                            <option value="Tokelau">Tokelau</option>
                            <option value="Tonga">Tonga</option>
                            <option value="Trinidad And Tobago">Trinidad And Tobago</option>
                            <option value="Tunisia">Tunisia</option>
                            <option value="Turkey">Turkey</option>
                            <option value="Turkmenistan">Turkmenistan</option>
                            <option value="Turks And Caicos Islands">Turks And Caicos Islands</option>
                            <option value="Tuvalu">Tuvalu</option>
                            <option value="Uganda">Uganda</option>
                            <option value="Ukraine">Ukraine</option>
                            <option value="United Arab Emirates">United Arab Emirates</option>
                            <option value="United Kingdom">United Kingdom</option>
                            <option value="United States">United States</option>
                            <option value="United States Minor Outlying Islands">United States Minor Outlying Islands</option>
                            <option value="Uruguay">Uruguay</option>
                            <option value="Uzbekistan">Uzbekistan</option>
                            <option value="Vanuatu">Vanuatu</option>
                            <option value="Vatican City State (Holy See)">Vatican City State (Holy See)</option>
                            <option value="Venezuela">Venezuela</option>
                            <option value="Vietnam">Vietnam</option>
                            <option value="Virgin Islands (British)">Virgin Islands (British)</option>
                            <option value="Virgin Islands (US)">Virgin Islands (US)</option>
                            <option value="Wallis And Futuna Islands">Wallis And Futuna Islands</option>
                            <option value="Western Sahara">Western Sahara</option>
                            <option value="Yemen">Yemen</option>
                            <option value="Zambia">Zambia</option>
                            <option value="Zimbabwe">Zimbabwe</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-sm-6">
                        <div class="mb-2">
                          <label class="form-label" for="state" style="font-weight:400;display: contents;">State <span style="color:red;">*</span>
                          </label>
                          <select class="form-control select2" id="state" name="state" style="font-size: 15px;
                        color: #795548;border: none;
                        border-bottom: 1px solid #e3e8eb;" ></select>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            
                    <div class="mb-2" style="    width: -webkit-fill-available;">
                    
                    <label class="form-label" for="city" style="font-weight:400;display: contents;">City <span style="color:red;">*</span></label>
                    
                    
                    <select class="form-control select2"  id="city" name="city" >
                    
                    
                    
                    </select>
                    
                    
                    
                    </div>
                        </div>
                        
                          <div class="col-sm-4">
                            
                    <div class="mb-2" style="    width: -webkit-fill-available;">
                        
                    <label class="form-label" for="area" style="font-weight:400;display: contents;">Area <span style="color:red;">*</span></label>
                    
                    
                    <select class="form-control select2"  id="area" name="area" style="font-size: 15px;
                    color: #795548;border: none;
                    border-bottom: 1px solid #e3e8eb;" >
                    
                    
                    
                    
                    </select>
                        
                        </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="mb-2">
                                
                            <label class="form-label" for="pincode" style="font-weight:400;display: contents;">Pincode <span style="color:red;">*</span></label>
                            
                            
                            <input type="text" class="form-control" value="" id="pincode" name="pincode"  />
                            
                        </div>
                        </div>
                        
                        <div class="col-sm-12">
                            <div class="mb-2" style="    width: -webkit-fill-available;">
                      <label class="form-label" style="font-weight:400;">Street address <span style="color:red;">*</span>
                      </label>
                      <input type="text" id="street_address" name="street_address" class="form-control" style="    width: -webkit-fill-available;" />
                    </div>
                        </div>
                    </div>
                     
                    <div class="col-sm-12">
                        <div class="mb-2" style="display: flex;justify-content: end;">
                          <a href="javascript:void(0);" class="btn btn-info btn_step2" title="Next page"   style="min-width: 80px; border: 1px solid;margin-top: 27px;">Next</a>
                        </div>
                      </div>
                  </div>
                </div>
              </div>
             
              <div class="contentStep2">
                <div class="content-form" style="border:1px solid #ebebeb;min-height:420px;padding:10px;">
                  <div class="row" >
                      <div class="col-sm-12 mb-2">
                     <div class="mb-2">
                      <label class="form-label">Upload Your Logo <span style="font-size:12px;color:green;">(330X330)</span></label>
                      <input type="file" id="logo" name="logo" accept="image/*" class="hidden form-control" required />
                    </div>
                   </div>
                   
                   <div class="col-sm-4 mb-2">
                       <div class="mb-2">
                           <label class="form-label">Are You selling Live / Online Courses ?</label>
                           <select class="form-select" aria-label="Default select example">
                                 <option selected disabled>Select Option</option>
  <option value="Yes">Yes</option>
  <option value="No">No</option>

</select>
                           
                           </div>
                       
                   </div>
                   <div class="col-sm-4 mb-2">
                       <div class="mb-2">
                           <label class="form-label">Are You selling educational softwares ?</label>
                           <select class="form-select" aria-label="Default select example">
  <option selected disabled>Select Option</option>
  <option value="Yes">Yes</option>
  <option value="No">No</option>

</select>
                           
                           </div>
                       
                   </div>
                   <div class="col-sm-4 mb-2">
                       <div class="mb-2">
                           <label class="form-label">Are You Providing educational services ?</label>
                           <select class="form-select" aria-label="Default select example">
   <option selected disabled>Select Option</option>
  <option value="Yes">Yes</option>
  <option value="No">No</option>

</select>
                           
                           </div>
                       
                   </div>
                    <div class="col-sm-6 mb-2">
                        <div class="mb-2" style="    width: -webkit-fill-available;">
                          <label class="form-label" for="coaching_category" >Select Category <span style="color:red;">*</span>
                          </label>
                          <select class="form-control" id="coaching_category" name="coaching_category" required >
                             <option selected disabled>Select Category</option>
                              @foreach($category as $data)
                            <option  value="{{$data->category_name}}" data-id="{{$data->id}} ">{{$data->category_name}}</option>
                              @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="col-sm-6 mb-2">
                          <div class="mb-2" style="    width: -webkit-fill-available;">

                    <label class="form-label" for="coaching_tag" >Select sub category <span style="color:red;">*</span></label>
                    <select class="form-control select2"  multiple id="coaching_tag" required name="coaching_tag[]" >

                    </select>


                </div>
                      </div>
                                      <div class="col-sm-12 mb-2">
                       <div class="mb-2">
                            <label class="form-label">Service Offered</label>
                           <select class="form-select" aria-label="Default select example">
  <option value="Yes">1</option>
  <option value="No">2</option>

</select>
                           
                           </div>
                       
                   </div>
                      <div class="col-sm-6">
  <div id="coveringtopic-container"  style="background:#ffffff;padding:10px;border-radius:10px;">
    <div class="row coveringtopic">
   
    
      <div class="col-sm-12">
           <div class="mb-2">
        <label class="form-label">Upload Media File A</label>
       
        <input class="form-control " type="file"  name="media_file[]" placeholder="">
      </div>
      </div>
    
    </div>
  </div>
   <button class="mt-2 mb-2 btn btn-sm btn-success add-coveringtopic" type="button" style="margin-right: 8px; border-radius: 50%;float: right;font-size: 25px;height: 35px;">+</button>
</div>
                                                 <div class="col-sm-6 mb-2" >
  <div id="curriculum-container"  style="background:#ffffff;padding:10px;border-radius:10px;">
    <div class="row curriculum">
   
    
      <div class="col-sm-12">
           <div class="mb-2">
        <label class="form-label">Gallary Picture A</label>
       
        <input class="form-control " type="file"  name="pictures[]" placeholder="">
      </div>
      </div>
    
    </div>
  </div>
   <button class="mt-2 mb-2 btn btn-sm btn-success add-curriculum" type="button" style="margin-right: 8px; border-radius: 50%;float: right;font-size: 25px;height: 35px;">+</button>
</div>

                     <div class="col-sm-12">
                        <div class="mb-2" style="display: flex!important;justify-content: space-between;gap:20px;">
                          <a href="javascript:void(0);" class="btn btn-info btn_step1" title="Previous page"  style="min-width: 80px; border: 1px solid;margin-top: 27px;">Previous</a>
                          <a href="javascript:void(0);" class="btn btn-info btn_step3" title="Next page" style="min-width: 80px; border: 1px solid;margin-top: 27px;">Next</a>
                        </div>
                      </div>
                      
                  </div>
                </div>
              </div>
              <div class="contentStep3">
                <div class="col-lg-12">
                 <div class="content-form" style="border:1px solid #ebebeb;min-height:420px;padding:10px;">
                      <div class="row">
                          <div class="col-sm-6">
                            <div class="mb-2" style="    width: -webkit-fill-available;">
                           <label class="form-label" style="font-weight:400;">Wesbite <span style="color:#424242;">(Optional)</span></label>
                            <input type="text"  id="website" name="website" class="form-control"  />
                            </div>  
                          </div>
                          <div class="col-sm-6">
                            <div class="mb-2" style="    width: -webkit-fill-available;">
                            <label class="form-label" style="font-weight:400;">Application URL <span style="color:#424242;">(Optional)</span></label>
                            <input type="text"  id="app_url" name="app_url" class="form-control" style="    width: -webkit-fill-available;"/>
                            
                            </div>
                          </div>
                      </div>
                      
                         <div class="row">
                             <div class="col-sm-4">
                                 
<div class="mb-2" style="    width: -webkit-fill-available;">
    <label class="form-label" style="font-weight:400;">Twitter URL <span style="color:#424242;">(Optional)</span></label>
<input type="text"  id="twitter_url" name="twitter_url" class="form-control" style="    width: -webkit-fill-available;"/>

</div>
                                 
                             </div>
                             
                             <div class="col-sm-4">
                                 
                    <div class="mb-2" style="    width: -webkit-fill-available;">
                    <label class="form-label" style="font-weight:400;">Facebook URL <span style="color:#424242;">(Optional)</span></label>
                    
                    <input type="text"  id="facebook_url" name="facebook_url" class="form-control" />
                    </div>
                                 
                             </div>
                             
                             <div class="col-sm-4">
                                 
                                <div class="mb-2" style="    width: -webkit-fill-available;">
                                <label class="form-label" style="font-weight:400;">Youtube URL <span style="color:#424242;">(Optional)</span></label>
                                
                                <input type="text"  id="youtube_url" name="youtube_url" class="form-control" />
                                </div>
                             </div>
                             <div class="col-sm-4">
                                 
                                <div class="mb-2" style="    width: -webkit-fill-available;">
                                <label class="form-label" style="font-weight:400;">Linkedin URL <span style="color:#424242;">(Optional)</span></label>
                                
                                <input type="text"  id="linkedin_url" name="linkedin_url" class="form-control" />
                                </div>
                             </div>
                             <div class="col-sm-4">
                                 
                                <div class="mb-2" style="    width: -webkit-fill-available;">
                                <label class="form-label" style="font-weight:400;">Instagram URL <span style="color:#424242;">(Optional)</span></label>
                                
                                <input type="text"  id="instagram_url" name="instagram_url" class="form-control" />
                                </div>
                             </div>
                           
                             <div class="col-sm-12"><br><br>
                        <div class="mb-2" style="display: flex!important;justify-content: space-between;gap:20px;">
                          <a href="javascript:void(0);" class="btn btn-info btn_step2" title="Previous page" style="min-width: 80px; border: 1px solid;margin-top: 27px;">Previous</a>
                          <a href="javascript:void(0);" class="btn btn-info btn_step4" title="Next page" style="min-width: 80px; border: 1px solid;margin-top: 27px;">NEXT</a>
                        </div>
                      </div>
                         </div>
                  </div>
                </div>
              </div>
              <div class="contentStep4">
                <div class="col-lg-12">
                  <div class="content-form" style="border:1px solid #ebebeb;min-height:420px;padding:10px;">
                     
                         <div class="row">


                             <div class="col-sm-6">
                                 <div class="mb-2" style="    width: -webkit-fill-available;">
                    <label class="form-label" style="font-weight:400;">Working Hour <span style="color:#424242;">(Optional)</span></label>
                    
                    <input type="text"  id="gst_no" name="gst_no" class="form-control" />
                    </div>  
                                 
                             </div>
                             <div class="col-sm-6">
                                 <div class="mb-2" style="    width: -webkit-fill-available;">
                    <label class="form-label" style="font-weight:400;">Enter GST No. <span style="color:#424242;">(Optional)</span></label>
                    
                    <input type="text"  id="gst_no" name="gst_no" class="form-control" />
                    </div>  
                                 
                             </div>
                             <div class="col-sm-6">
                                 <div class="mb-2" style="    width: -webkit-fill-available;">
                    <label class="form-label" style="font-weight:400;">Upload Id Proof <span style="color:#424242;">(Optional)</span></label>
                    
                    <input type="file"  id="id_proof" name="id_proof" class="form-control" />
                    </div>  
                                 
                             </div>
                             <div class="col-sm-6">
                                 <div class="mb-2" style="    width: -webkit-fill-available;">
                    <label class="form-label" style="font-weight:400;">Upload Business Proof <span style="color:#424242;">(Optional)</span></label>
                    
                    <input type="file"  id="business_proof" name="business_proof" class="form-control" />
                    </div>  
                                 
                             </div>
             
                             <div class="col-sm-12 p-2">
                                 <div class="mb-3 form-check" style="    display: flex;
    justify-content: center;">
    <input type="checkbox" class="form-check-input me-2" id="exampleCheck1" style="    width: 25px;
    height: 25px;">
    <label class="form-check-label" for="exampleCheck1" style="font-size:20px;">I have read the terms and conditions and I hereby accept and agree to the terms and conditions</label>
  </div>
                             </div>
                             <div class="col-sm-4"></div>
                             <div class="col-sm-4">
                                 <div class="mt-3"style="    display: flex;
    justify-content: center;" >
                                     <button class="btn btn-primary" style="float:center;font-size:18px;" id="listing_btn" type="submit">Publish</button>
                                 </div>
                             </div>
                             <div class="col-sm-4"></div>
                             <div class="col-sm-12"><br><br>
                        <div class="mb-2" style="">
                          <a href="javascript:void(0);" class="btn btn-info btn_step3" title="Previous page" style="position: absolute;bottom:100px;min-width: 80px; border: 1px solid;margin-top: 27px;">Previous</a>
                        </div>
                      </div>
                         </div>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
     
      <div class="tab-pane fade" id="navs-pills-justified-messages" role="tabpanel">
       <div class="card p-4" >
      
     
        
       
     
      
      <div class="row" style="margin-top: 10px;
    padding: 10px;
    border: 2px solid #ebebeb;    border-radius: 10px;
">
          
          <div class="col-lg-12">
              
              
              <div class="row">
                  
                   <div class="row" id="content_data" style="width:-webkit-fill-available;">
                       
                      
                   </div>
              </div>
          </div>
          
      </div>
      
        
    </div>
      </div>
    </div>
  </div>
</div>
</div>

 

<!-- /Container -->
<!-- Modal -->


<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
 <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>

  // Add Curriculum
  
     let curriculumCounter = 'a'; // Initialize counter as 'a'

// Call calculateSum function whenever an rf_value[] input field changes
document.addEventListener('input', function(event) {
  if (event.target.matches('input[name="rf_value[]"]')) {
    calculateSum();
  }
  if (event.target.matches('input[name="rf_gst_value[]"]')) {
    calculateSum();
  }
});

// Event listener for dynamically added "Add" buttons
document.addEventListener('click', function(event) {
  if (event.target.classList.contains('add-curriculum')) {
    addCurriculum(event); // Call addSubject function when "Add" button is clicked
  }
});

// Event listener for dynamically added "Remove" buttons
document.addEventListener('click', function(event) {
  if (event.target.classList.contains('remove-curriculum')) {
    removeCurriculum(event); // Call removeSubject function when "Remove" button is clicked
  }
});

// Function to add a new subject
function addCurriculum(event) {
  // Increment subjectCounter
  curriculumCounter = nextAlphabetic(curriculumCounter);

  // Create new subject div
  const newCurriculum = document.createElement('div');
  newCurriculum.classList.add('curriculum');
  newCurriculum.innerHTML = `
    <div class="row curriculum">
     
    
      <div class="col-sm-12">
        <button class="btn btn-sm btn-danger remove-curriculum" type="button" style="    border-radius: 50%;float: right;font-size: 30px;height: 35px;">-</button>
        <div class="mb-2" style="margin-top:20px !important;">
          <label class="form-label">Gallary Picture ${curriculumCounter}</label>
          <input class="form-control" type="file" name="pictures[]" placeholder="">
        </div>
      </div>
    
    </div>
  `;
  
  // Append newSubject to subject-container
  document.getElementById('curriculum-container').appendChild(newCurriculum);
}

// Function to remove a subject
function removeCurriculum(event) {
  const curriculum = event.target.closest('.curriculum');
  curriculum.remove();
}

// Function to get the next alphabetic character
function nextAlphabetic(char) {
  if (char === 'z') return 'a'; // Reset to 'a' when 'z' is reached
  return String.fromCharCode(char.charCodeAt(0) + 1); // Increment to next alphabetic character
}
  
  // End Curriculum
  
      //   Add Covering Topic
    
        let coveringtopicCounter = 'a'; // Initialize counter as 'a'


// Event listener for dynamically added "Add" buttons
document.addEventListener('click', function(event) {
  if (event.target.classList.contains('add-coveringtopic')) {
    addCoveringtopic(event); 
  }
});

// Event listener for dynamically added "Remove" buttons
document.addEventListener('click', function(event) {
  if (event.target.classList.contains('remove-coveringtopic')) {
    removeCoveringtopic(event); // Call removeSubject function when "Remove" button is clicked
  }
});

// Function to add a new subject
function addCoveringtopic(event) {
  // Increment subjectCounter
  coveringtopicCounter = nextAlphabetic(coveringtopicCounter);

  // Create new subject div
  const newCoveringtopic = document.createElement('div');
  newCoveringtopic.classList.add('coveringtopic');
  newCoveringtopic.innerHTML = `
    <div class="row coveringtopic">
     
    
      <div class="col-sm-12 mt-2">
        <button class="btn btn-sm btn-danger remove-coveringtopic" type="button" style="    border-radius: 50%;float: right;font-size: 30px;height: 35px;">-</button>
        <div class="mb-2" style="margin-top:20px !important;">
          <label class="form-label">Upload Media File  ${coveringtopicCounter}</label>
          <input class="form-control" type="text" name="media_file[]" placeholder="">
        </div>
      </div>
    
    </div>
  `;
  
  // Append newSubject to subject-container
  document.getElementById('coveringtopic-container').appendChild(newCoveringtopic);
}

// Function to remove a subject
function removeCoveringtopic(event) {
  const coveringtopic = event.target.closest('.coveringtopic');
  coveringtopic.remove();
}

// Function to get the next alphabetic character
function nextAlphabetic(char) {
  if (char === 'z') return 'a'; // Reset to 'a' when 'z' is reached
  return String.fromCharCode(char.charCodeAt(0) + 1); // Increment to next alphabetic character
}
  
    
    //   End Covering Topic
    
    
  $(document).ready(function() {
      
      // API Start 
   
   $('#coaching_category').select2({
placeholder: {
text: 'Select Category'
}
});

   $('#country').select2({
placeholder: {
text: 'Select Country'
}
});
   $('#state').select2({
placeholder: {
text: 'Select State'
}
});
   $('#city').select2({
placeholder: {
text: 'Select City'
}
});
   $('#area').select2({
placeholder: {
text: 'Select Area'
}
});

    
  
 
  
  
 
   $('#coaching_tag').select2();  
   $('#payment_mode').select2();  
   $('#language_known').select2();  
   
   
$('#country').on('change',  function(e) {
       
        var name = $(this).val();
     
        $("#state").append(" < option value = 'Please wait' > Please wait < /option>");
        $.ajax({
          url: "{{url('https://digitalclassworld.com/business-listing/api_state')}}",
          type: 'post',
          data: {
            name: name
          },
          dataType: 'json',
          success: function(response) {
              
            var len = response.length;
            $("#state").empty();
            var options = " < option value = 'Select State' selected > Select State < /option>";
            var name = "";
            for (var i = 0; i < len; i++) {
            
              var id = response[i]['id'];
              name = response[i]['name'];
              

              
              options += ("<option value='" + response[i]['name'] + "'>" + response[i]['name'] + "</option>");
            }
            $("#state").append(options);
          }
        });
      });
     
$('#state').on('change', function(e) {
    var name = $('#state').find(":selected").text();
    
    $("#city").append("<option value='Please wait'>Please wait</option>");
    
    $.ajax({
        url: 'https://digitalclassworld.com/business-listing/api_city',
        type: 'post',
        data: {
            name: name
        },
        dataType: 'json',
        success: function(response) {
            var len = response.length;
            $("#city").empty();
            var options = "<option value='Select City' selected>Select City</option>";
            
            for (var i = 0; i < len; i++) {
                var id = response[i]['id'];
                var cityName = response[i]['name'];
                options += "<option value='" + cityName + "'>" + cityName + "</option>";
            }
            
            $("#city").append(options);
        }
    });
});

      
$('#city').on('change', function(e) {
    var name = $('#city').find(":selected").text();
    var state_name = $('#state').find(":selected").text();

    $("#area").append("<option value='Please wait'>Please wait</option>");

    $.ajax({
        url: 'https://digitalclassworld.com/business-listing/api_area',
        type: 'post',
        data: {
            name: name,
            state_name: state_name
        },
        dataType: 'json',
        success: function(response) {
            var len = response.length;
            $("#area").empty();
            var options = "<option value='Select Area' selected>Select Area</option>";
            
            for (var i = 0; i < len; i++) {
                var id = response[i]['id'];
                var areaName = response[i]['area_name'];
                options += "<option value='" + areaName + "'>" + areaName + "</option>";
            }

            $("#area").append(options);
        }
    });
});

      
$('#area').on('select2:select', function(e) {
        /*var name = $(this).val();
        var city_name = $( "#city" ).val();*/
        var name = $('#area').find(":selected").text();
        var city_name = $('#city').find(":selected").text();
        $.ajax({
          url: 'https://digitalclassworld.com/business-listing/api_pincode',
          type: 'post',
          data: {
            name: name,
            city_name: city_name
          },
          dataType: 'json',
          success: function(response) {
            var len = response.length;
            //$("#seller_area").empty();
            for (var i = 0; i < len; i++) {
              var id = response[i]
                ['id'];
              var pincode = response[i]
                ['pincode'];
              $("#pincode").val(pincode);
            }
          }
        });
      });
      
$('#coaching_category').on('change', function(e) {
       var selectedOption = $(this).find(':selected');
  var category_id = selectedOption.data('id');

      
      $.ajax({
        url: 'https://digitalclassworld.com/business-listing/seller_coaching_category_label',
        type: 'post',
        data: {
          category_id: category_id
        },
        dataType: 'json',
        success: function(response) {
        
          var len = response.length;
           
          $("#coaching_tag").empty();
          for (var i = 0; i < len; i++) {
                
            var id = response[i]['id'];
            var title = response[i]['title'];
           $("#coaching_tag").append("<option value='" + title + "'>" + title + "</option>");

          }
        }
      });
    });
      
      
      // API End
      
      
       $('.add_class_border1').addClass('bottom_border');
    var affiliate_id = $("#affiliate_id").val();
    var email = $("#email").val();
    var logo = $("#mainlogo").val();
    var password = $("#password").val();
    var business_address = $("#business_address").val();
    var business_type = $("#business_type").val();
    var business_name = $("#business_name").val();
    var contact = $("#contact").val();
    var created_at = $("#created_at").val();
    
          var short_desc = document.querySelector('#short_description');
         
        $('#short_description').keyup(function() {
        var short_desc_value  =$(this).val();
        var desc_value_len =short_desc_value.length;
        $("#length_show").text("Current length is " + desc_value_len);
        });
        
          var full_desc = document.querySelector('#full_description');
         
        $('#full_description').keyup(function() {
        var full_desc_value  =$(this).val();
        var full_desc_value_len =full_desc_value.length;
       
        $("#desc_length_show").text("Current length is " + full_desc_value_len);
        });
        
        
        
          $("#lister_name").text(business_name);
    
    business_signup(affiliate_id, email, logo, password, business_address, business_type, business_name, contact, created_at);
    
    
    $(".list_business_btn").on("click", function() {
      $('#addBusinessModal').modal('show');
    });
    // Show Hide Steps
    $(".btn_step1").on("click", function() {
      $('.contentStep1').css('display', 'block');
      $('.contentStep2').css('display', 'none');
      $('.contentStep3').css('display', 'none');
      $('.contentStep4').css('display', 'none');
   
      $('.add_class_border1').addClass('bottom_border');
      $('.add_class_border2').removeClass('bottom_border');
      $('.add_class_border3').removeClass('bottom_border');
      $('.add_class_border4').removeClass('bottom_border');
    
     
    });
    $(".btn_step2").on("click", function() {
        
    
             $('.contentStep1').css('display', 'none');
      $('.contentStep2').css('display', 'block');
      $('.contentStep3').css('display', 'none');
      $('.contentStep4').css('display', 'none');
     
      $('.add_class_border1').removeClass('bottom_border');
      $('.add_class_border2').addClass('bottom_border');
      $('.add_class_border3').removeClass('bottom_border');
      $('.add_class_border4').removeClass('bottom_border');
     
        var logo = $("#logo").val();
        var school_name = $("#school_name").val();
        var short_description = $("#short_description").val();
        var full_description = $("#full_description").val();
        var short_len =short_description.length;
        var max_desc =full_description.length;
       

        
      
   
    });
    
    
    $(".btn_step3").on("click", function() {
        
        var coaching_category=$('#coaching_category').val();
        var coaching_tag=$('#coaching_tag').val();
        var demo_class=$('#demo_class').val();
        var payment_mode=$('#payment_mode').val();
        var language_known=$('#language_known').val();
        var course_material=$('#course_material').val();
        

      $('.contentStep1').css('display', 'none');
      $('.contentStep2').css('display', 'none');
      $('.contentStep3').css('display', 'block');
      $('.contentStep4').css('display', 'none');
      
       $('.add_class_border1').removeClass('bottom_border');
      $('.add_class_border3').addClass('bottom_border');
      $('.add_class_border2').removeClass('bottom_border');
      $('.add_class_border4').removeClass('bottom_border');
  
      
       
     
    });
    
    
    $(".btn_step4").on("click", function() {
        
        var coaching_category=$('#coaching_category').val();
        var coaching_tag=$('#coaching_tag').val();
        var demo_class=$('#demo_class').val();
        var payment_mode=$('#payment_mode').val();
        var language_known=$('#language_known').val();
        var course_material=$('#course_material').val();
        

      $('.contentStep1').css('display', 'none');
      $('.contentStep2').css('display', 'none');
      $('.contentStep3').css('display', 'none');
      $('.contentStep4').css('display', 'block');
      
       $('.add_class_border1').removeClass('bottom_border');
      $('.add_class_border4').addClass('bottom_border');
      $('.add_class_border2').removeClass('bottom_border');
      $('.add_class_border3').removeClass('bottom_border');
  
      
       
     
    });
 
    
    
    
    
  
  
  
  });
    // Submit Form
    
     $('#listing_form').submit(function(e) {
    
    e.preventDefault(); 
    var formData = new FormData(this);
    $.ajax({
    type: "POST",
    url: "{{ url('seller_institute_list')}}",
    data: formData,
    processData: false,
    contentType: false,
    dataType: 'json', 
    encode  : true,
    success: function(data) {
 $('#addBusinessModal').hide('show');
swal("Listed  Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});
    },
    error: function(errResponse) {
    spinner.hide();
    console.log(errResponse);
    }
    });



    });
  
    // API coutry state and city

        
   
     
   
      var options1 = {
        'maxCharacterSize': 4000,
        'originalStyle': 'originalTextareaInfo',
        'warningStyle': 'warningTextareaInfo',
        'warningNumber': 500,
        'displayFormat': '#input/#max'
      };
    //   $('#full_description').textareaCount(options1);
 
    var loadFile = function(event) {
      var reader = new FileReader();
      reader.onload = function() {
        var output = document.getElementById('output');
        output.src = reader.result;
      };
      reader.readAsDataURL(event.target.files[0]);
      console.log(reader);
    };
   
    // End API coutry state and city

  function business_signup(affiliate_id, email, logo, password, business_address, business_type, business_name, contact, created_at) {
    var formData = new FormData();
    formData.append('affiliate_id', affiliate_id);
    formData.append('email', email);
    formData.append('logo', logo);
    formData.append('password', password);
    formData.append('business_address', business_address);
    formData.append('business_type', business_type);
    formData.append('business_name', business_name);
    formData.append('contact', contact);
    formData.append('created_at', created_at);
    $.ajax({
      type: "POST",
      url: "{{url('business_listing_signup')}}",
      data: formData,
      processData: false,
      contentType: false,
      dataType: 'json',
      encode: true,
      success: function(data) {
        id = data.data;
        console.log(id);
        $('#lister_id').val(id);
        showlistedBusiness(id);
      },
      error: function(errResponse) {}
    });
  }
  
  function showlistedBusiness(id){
      
          $.ajax({
          url: "{{url('all_listed_institutes')}}",
          type: 'post',
          data: {
            lister_id: id
          },
          dataType: 'json',
         success: function(response) {
             
                var content = $('#content_data');
                
                content.html('');
                 result =response. data;
                 var count = result.length;
                
                $('#listed_business_count').text(count);
                 console.log(result);
                
                 result.forEach(function(data, index) {
                     
                var short_description= data.short_description;
                if (short_description !== null && short_description !== undefined) {
                var short_desc= short_description.substring(0, 100);
                }else{
                
                }
                var originalString = data.school_name;
                function createSlug(inputString) {
                return inputString.toLowerCase().replace(/\s+/g, '-');
                }
                
                
                
                var slug = createSlug(originalString);
                
                var institutes_status='';
         if (data.status == 'active') {
   var  institutes_status = '<div class="store_card_offergreen"><span>ACTIVE</span></div>';
} else {
    
    var institutes_status = '<div class="store_card_offer"><span>DEACTIVE</span></div>';
}

          content.append(`
          <div class="col-sm-4 col-md-4 mb-3">
          <div class="card" style="background:#ebebeb57;" >
          ${institutes_status}
  <img src="${data.logo}" class="card-img-top" style="    border-bottom: 1px solid #ebebeb;padding:5px;height: 150px;object-fit: contain;" alt="...">
  <div class="card-body">
    <h5 class="card-title" style="color:#000000;font-weight:700;" >${data.school_name}</h5>
    <p class="card-text"  > ${short_desc} </p>
    <p class="card-text" style="font-weight:700;"  > ${institutes_status} </p>
    <div class="d-flex" style="justify-content: space-between">
    <a href="edit-business/${data.id}" class="btn btn-info" style="  border-radius:5px;  font-weight: 700; font-size: 15px;">Edit Info </a>
    <a href="https://digitalclassworld.com/business-listing/coaching/${data.url_slug}" target="_blank" class="btn btn-primary" style="border-radius:5px !important; font-weight: 700; font-size: 15px;">Click to View </a>
  </div>
  </div>
</div>
</div>
     
      `);
        });
        
      
          
          },
      error: function(errResponse) {
          
          
      }
        });
  }
  
   $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');

        
  });
</script>

</div>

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