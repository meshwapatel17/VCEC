@if(Session::get('admin_login')) 
@foreach(session()->get('admin_login') as $adminlogin) 
@extends('Admin.layouts.testmaster') 
@section('testcontent')

@php

    $plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();
            
                 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F');
    $ongoingSeconds = $currentDateTime->format('s'); 
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
  
  $tutor_details=DB::table('dc_elearn_tutor')->where('email',$adminlogin->email)->first();
 

@endphp
<link href="https://digitalclassworld.com/business-listing/public/dist/vendors4/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
<style>
  @media only screen and (max-width: 600px) {
  .main_heading{
        display:none;
    }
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
          
          <body>
              <div class="row">
                  <div class="col-xl-12 mb-2">
    
   <a href="https://partner.digitalclassworld.com/cosurse-listing/dashboard" style="float:right;" class="btn btn-outline-primary">Back to Dashboard</a> 
</div>


             <div class="col-xl-12 mb-2">
              <div class="card p-3">
                  <div classs="form-content">
                      <div class="row">
                          <form action="javascript:void(0);" method="POST" id="update_profile">
                              <input type="hidden" name="tutor_id" value="{{$tutor_details->id}}"
  <div class="col-sm">
    <div class="row">
      <div class="col-lg-1">
          <span class="avatar avatar-xl mb-2" style="height: 5.125rem;    position: relative;
    display: inline-block !important;
    width: 5.125rem;">
									
        <img src="{{$tutor_details->profile}}" style="display: block;
                                                    margin: auto;border-radius:50% !important;
                                                
                                                        input[type='file'].hidden
{
    margin: 0;
    padding: 0;
    position: absolute;
    top: 0;
    right: 0;
    height: 100%;
    width: 100%;
        border: 3px solid #eceff1;
    cursor: pointer;
    opacity: 0;
    -moz-opacity: 0;
    filter: Alpha(Opacity=0);
}
 
 
                                                    border-radius:50%;" id="output" alt="">
                                                    
                                                    	</span>
                                                    
        <input type="file" id="profile" name="profile" accept="image/*" class="hidden" onchange="loadFile(event)">
      </div>
    </div>
    <br>
    <br>
    <div class="row">
      <div class="col-md-12 mb-3 form-group" style="margin-bottom: 0rem;">
        <br>
        <label for="firstName" style="font-weight:500;" class="form-label">Company or Person Name <b style="    color: #ff6620;
    font-weight: bold;
    font-size: 17px;
}">*</b>
        </label>
        <input class="form-control" id="name" name="name" value="{{$tutor_details->name}}" type="text" readonly="" onkeypress="return (event.charCode > 64 &amp;&amp; event.charCode < 91) || (event.charCode > 96 &amp;&amp; event.charCode < 123) || (event.charCode==32)">
      </div>
    </div>
    <div class="row">
      <div class="col-md-6 mb-3 form-group">
        <label for="lastName" class="form-label">City <b style="    color: #ff6620;
    font-weight: bold;
    font-size: 17px;
}">*</b>
        </label>
        <input class="form-control" id="city" name="city" value="{{$tutor_details->city}}" type="text" onkeypress="return (event.charCode > 64 &amp;&amp; event.charCode < 91) || (event.charCode > 96 &amp;&amp; event.charCode < 123) || (event.charCode==32)">
      </div>
      <div class="col-md-6 mb-3 form-group">
        <label for="lastName" class="form-label">Country <b style="    color: #ff6620;
    font-weight: bold;
    font-size: 17px;
">*</b>
        </label>
        <select id="country" class="form-control" name="country">
          <option selected="" value="{{$tutor_details->country}}">{{$tutor_details->country}}</option>
          <option value="Afganistan">Afghanistan</option>
          <option value="Albania">Albania</option>
          <option value="Algeria">Algeria</option>
          <option value="American Samoa">American Samoa</option>
          <option value="Andorra">Andorra</option>
          <option value="Angola">Angola</option>
          <option value="Anguilla">Anguilla</option>
          <option value="Antigua &amp; Barbuda">Antigua &amp; Barbuda</option>
          <option value="Argentina">Argentina</option>
          <option value="Armenia">Armenia</option>
          <option value="Aruba">Aruba</option>
          <option value="Australia">Australia</option>
          <option value="Austria">Austria</option>
          <option value="Azerbaijan">Azerbaijan</option>
          <option value="Bahamas">Bahamas</option>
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
          <option value="Bonaire">Bonaire</option>
          <option value="Bosnia &amp; Herzegovina">Bosnia &amp; Herzegovina</option>
          <option value="Botswana">Botswana</option>
          <option value="Brazil">Brazil</option>
          <option value="British Indian Ocean Ter">British Indian Ocean Ter</option>
          <option value="Brunei">Brunei</option>
          <option value="Bulgaria">Bulgaria</option>
          <option value="Burkina Faso">Burkina Faso</option>
          <option value="Burundi">Burundi</option>
          <option value="Cambodia">Cambodia</option>
          <option value="Cameroon">Cameroon</option>
          <option value="Canada">Canada</option>
          <option value="Canary Islands">Canary Islands</option>
          <option value="Cape Verde">Cape Verde</option>
          <option value="Cayman Islands">Cayman Islands</option>
          <option value="Central African Republic">Central African Republic</option>
          <option value="Chad">Chad</option>
          <option value="Channel Islands">Channel Islands</option>
          <option value="Chile">Chile</option>
          <option value="China">China</option>
          <option value="Christmas Island">Christmas Island</option>
          <option value="Cocos Island">Cocos Island</option>
          <option value="Colombia">Colombia</option>
          <option value="Comoros">Comoros</option>
          <option value="Congo">Congo</option>
          <option value="Cook Islands">Cook Islands</option>
          <option value="Costa Rica">Costa Rica</option>
          <option value="Cote DIvoire">Cote DIvoire</option>
          <option value="Croatia">Croatia</option>
          <option value="Cuba">Cuba</option>
          <option value="Curaco">Curacao</option>
          <option value="Cyprus">Cyprus</option>
          <option value="Czech Republic">Czech Republic</option>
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
          <option value="Fiji">Fiji</option>
          <option value="Finland">Finland</option>
          <option value="France">France</option>
          <option value="French Guiana">French Guiana</option>
          <option value="French Polynesia">French Polynesia</option>
          <option value="French Southern Ter">French Southern Ter</option>
          <option value="Gabon">Gabon</option>
          <option value="Gambia">Gambia</option>
          <option value="Georgia">Georgia</option>
          <option value="Germany">Germany</option>
          <option value="Ghana">Ghana</option>
          <option value="Gibraltar">Gibraltar</option>
          <option value="Great Britain">Great Britain</option>
          <option value="Greece">Greece</option>
          <option value="Greenland">Greenland</option>
          <option value="Grenada">Grenada</option>
          <option value="Guadeloupe">Guadeloupe</option>
          <option value="Guam">Guam</option>
          <option value="Guatemala">Guatemala</option>
          <option value="Guinea">Guinea</option>
          <option value="Guyana">Guyana</option>
          <option value="Haiti">Haiti</option>
          <option value="Hawaii">Hawaii</option>
          <option value="Honduras">Honduras</option>
          <option value="Hong Kong">Hong Kong</option>
          <option value="Hungary">Hungary</option>
          <option value="Iceland">Iceland</option>
          <option value="Indonesia">Indonesia</option>
          <option value="India">India</option>
          <option value="Iran">Iran</option>
          <option value="Iraq">Iraq</option>
          <option value="Ireland">Ireland</option>
          <option value="Isle of Man">Isle of Man</option>
          <option value="Israel">Israel</option>
          <option value="Italy">Italy</option>
          <option value="Jamaica">Jamaica</option>
          <option value="Japan">Japan</option>
          <option value="Jordan">Jordan</option>
          <option value="Kazakhstan">Kazakhstan</option>
          <option value="Kenya">Kenya</option>
          <option value="Kiribati">Kiribati</option>
          <option value="Korea North">Korea North</option>
          <option value="Korea Sout">Korea South</option>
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
          <option value="Macau">Macau</option>
          <option value="Macedonia">Macedonia</option>
          <option value="Madagascar">Madagascar</option>
          <option value="Malaysia">Malaysia</option>
          <option value="Malawi">Malawi</option>
          <option value="Maldives">Maldives</option>
          <option value="Mali">Mali</option>
          <option value="Malta">Malta</option>
          <option value="Marshall Islands">Marshall Islands</option>
          <option value="Martinique">Martinique</option>
          <option value="Mauritania">Mauritania</option>
          <option value="Mauritius">Mauritius</option>
          <option value="Mayotte">Mayotte</option>
          <option value="Mexico">Mexico</option>
          <option value="Midway Islands">Midway Islands</option>
          <option value="Moldova">Moldova</option>
          <option value="Monaco">Monaco</option>
          <option value="Mongolia">Mongolia</option>
          <option value="Montserrat">Montserrat</option>
          <option value="Morocco">Morocco</option>
          <option value="Mozambique">Mozambique</option>
          <option value="Myanmar">Myanmar</option>
          <option value="Nambia">Nambia</option>
          <option value="Nauru">Nauru</option>
          <option value="Nepal">Nepal</option>
          <option value="Netherland Antilles">Netherland Antilles</option>
          <option value="Netherlands">Netherlands (Holland, Europe)</option>
          <option value="Nevis">Nevis</option>
          <option value="New Caledonia">New Caledonia</option>
          <option value="New Zealand">New Zealand</option>
          <option value="Nicaragua">Nicaragua</option>
          <option value="Niger">Niger</option>
          <option value="Nigeria">Nigeria</option>
          <option value="Niue">Niue</option>
          <option value="Norfolk Island">Norfolk Island</option>
          <option value="Norway">Norway</option>
          <option value="Oman">Oman</option>
          <option value="Pakistan">Pakistan</option>
          <option value="Palau Island">Palau Island</option>
          <option value="Palestine">Palestine</option>
          <option value="Panama">Panama</option>
          <option value="Papua New Guinea">Papua New Guinea</option>
          <option value="Paraguay">Paraguay</option>
          <option value="Peru">Peru</option>
          <option value="Phillipines">Philippines</option>
          <option value="Pitcairn Island">Pitcairn Island</option>
          <option value="Poland">Poland</option>
          <option value="Portugal">Portugal</option>
          <option value="Puerto Rico">Puerto Rico</option>
          <option value="Qatar">Qatar</option>
          <option value="Republic of Montenegro">Republic of Montenegro</option>
          <option value="Republic of Serbia">Republic of Serbia</option>
          <option value="Reunion">Reunion</option>
          <option value="Romania">Romania</option>
          <option value="Russia">Russia</option>
          <option value="Rwanda">Rwanda</option>
          <option value="St Barthelemy">St Barthelemy</option>
          <option value="St Eustatius">St Eustatius</option>
          <option value="St Helena">St Helena</option>
          <option value="St Kitts-Nevis">St Kitts-Nevis</option>
          <option value="St Lucia">St Lucia</option>
          <option value="St Maarten">St Maarten</option>
          <option value="St Pierre &amp; Miquelon">St Pierre &amp; Miquelon</option>
          <option value="St Vincent &amp; Grenadines">St Vincent &amp; Grenadines</option>
          <option value="Saipan">Saipan</option>
          <option value="Samoa">Samoa</option>
          <option value="Samoa American">Samoa American</option>
          <option value="San Marino">San Marino</option>
          <option value="Sao Tome &amp; Principe">Sao Tome &amp; Principe</option>
          <option value="Saudi Arabia">Saudi Arabia</option>
          <option value="Senegal">Senegal</option>
          <option value="Seychelles">Seychelles</option>
          <option value="Sierra Leone">Sierra Leone</option>
          <option value="Singapore">Singapore</option>
          <option value="Slovakia">Slovakia</option>
          <option value="Slovenia">Slovenia</option>
          <option value="Solomon Islands">Solomon Islands</option>
          <option value="Somalia">Somalia</option>
          <option value="South Africa">South Africa</option>
          <option value="Spain">Spain</option>
          <option value="Sri Lanka">Sri Lanka</option>
          <option value="Sudan">Sudan</option>
          <option value="Suriname">Suriname</option>
          <option value="Swaziland">Swaziland</option>
          <option value="Sweden">Sweden</option>
          <option value="Switzerland">Switzerland</option>
          <option value="Syria">Syria</option>
          <option value="Tahiti">Tahiti</option>
          <option value="Taiwan">Taiwan</option>
          <option value="Tajikistan">Tajikistan</option>
          <option value="Tanzania">Tanzania</option>
          <option value="Thailand">Thailand</option>
          <option value="Togo">Togo</option>
          <option value="Tokelau">Tokelau</option>
          <option value="Tonga">Tonga</option>
          <option value="Trinidad &amp; Tobago">Trinidad &amp; Tobago</option>
          <option value="Tunisia">Tunisia</option>
          <option value="Turkey">Turkey</option>
          <option value="Turkmenistan">Turkmenistan</option>
          <option value="Turks &amp; Caicos Is">Turks &amp; Caicos Is</option>
          <option value="Tuvalu">Tuvalu</option>
          <option value="Uganda">Uganda</option>
          <option value="United Kingdom">United Kingdom</option>
          <option value="Ukraine">Ukraine</option>
          <option value="United Arab Erimates">United Arab Emirates</option>
          <option value="United States of America">United States of America</option>
          <option value="Uraguay">Uruguay</option>
          <option value="Uzbekistan">Uzbekistan</option>
          <option value="Vanuatu">Vanuatu</option>
          <option value="Vatican City State">Vatican City State</option>
          <option value="Venezuela">Venezuela</option>
          <option value="Vietnam">Vietnam</option>
          <option value="Virgin Islands (Brit)">Virgin Islands (Brit)</option>
          <option value="Virgin Islands (USA)">Virgin Islands (USA)</option>
          <option value="Wake Island">Wake Island</option>
          <option value="Wallis &amp; Futana Is">Wallis &amp; Futana Is</option>
          <option value="Yemen">Yemen</option>
          <option value="Zaire">Zaire</option>
          <option value="Zambia">Zambia</option>
          <option value="Zimbabwe">Zimbabwe</option>
        </select>
      </div>
    </div>
    <br>

    <div class="row">
      <div class="col-sm">
        <div class="row">
          <div class="col-md-12 mb-3 form-group">
            <label class="form-label"  for="lastName">Full Bio or Company information. <b style="    color: #ff6620;
    font-weight: bold;
    font-size: 17px;
}">*</b>
            </label>
            <textarea id="about_self" name="about_self" class="form-control" rows="4" cols="50" placeholder="Describe your bio (Mention full detail)">{{$tutor_details->about_self}}</textarea>
          </div>
        </div>
      
      </div>
    </div>
<!--    <h6 style="font-weight: bold;font-size: 22px;">Business Information</h6>-->
<!--    <br>-->
<!--    <div class="form-group mb-3">-->
<!--      <label for="email">Business Name <b style="    color: #ff6620;-->
<!--    font-weight: bold;-->
<!--    font-size: 17px;-->
<!--}">*</b>-->
<!--      </label>-->
<!--      <input class="form-control" id="company_name" name="company_name" value="{{$tutor_details->company_name}}" type="text">-->
<!--    </div>-->
<!--    <div class="form-group mb-3">-->
<!--      <label for="address">Select Business Type <b style="    color: #ff6620;-->
<!--    font-weight: bold;-->
<!--    font-size: 17px;-->
<!--">*</b>-->
<!--      </label>-->
<!--      <select class="form-control" id="company_type" name="company_type">-->
<!--        <option selected="" value="{{$tutor_details->company_type}}">{{$tutor_details->company_type}}</option>-->
<!--        <option>Individual</option>-->
<!--        <option>Partnership</option>-->
<!--        <option>Proprietor</option>-->
<!--        <option>PVT.LTD</option>-->
<!--        <option>LTD</option>-->
<!--        <option>LLP</option>-->
<!--        <option>School</option>-->
<!--        <option>Institute</option>-->
<!--        <option>College</option>-->
<!--        <option>university</option>-->
<!--        <option>Youtuber</option>-->
<!--        <option>Education Provider (Ed-Tech)</option>-->
<!--        <option>Other</option>-->
<!--      </select>-->
<!--    </div>-->
<!--    <div class="form-group  mb-3">-->
<!--      <label for="address">Website or App Link (optional)</label>-->
<!--      <input class="form-control" id="website" name="website" value="{{$tutor_details->website}}" type="text">-->
<!--    </div>-->
<!--    <h6 style="font-weight: bold;font-size: 22px;">Bank Information (Optional)</h6>-->
<!--    <br>-->
<!--    <div class="form-group mb-3">-->
<!--      <label for="email">Account Holder Name</label>-->
<!--      <input class="form-control" id="acname" name="acname" value="{{$tutor_details->acname}}" type="text" onkeypress="return (event.charCode > 64 &amp;&amp; event.charCode < 91) || (event.charCode > 96 &amp;&amp; event.charCode < 123) || (event.charCode==32)">-->
<!--    </div>-->
<!--    <div class="form-group mb-3">-->
<!--      <label for="address">Account No</label>-->
<!--      <input id="acno" name="acno" class="form-control sigmup-me" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" value="{{$tutor_details->acno}}" maxlength="16">-->
<!--    </div>-->
<!--    <div class="form-group mb-3">-->
<!--      <label for="address">Bank Name</label>-->
<!--      <input class="form-control" id="bankname" name="bankname" value="{{$tutor_details->bankname}}" type="text" onkeypress="return (event.charCode > 64 &amp;&amp; event.charCode < 91) || (event.charCode > 96 &amp;&amp; event.charCode < 123) || (event.charCode==32)">-->
<!--    </div>-->
<!--    <div class="form-group mb-3">-->
<!--      <label for="address">IFSC Code</label>-->
<!--      <input class="form-control" id="ifsc" name="ifsc" value="{{$tutor_details->ifsc}}" type="text" maxlength="11">-->
<!--    </div>-->
    <button class="btn btn-primary" type="submit" >Submit</button>
  </div>
  
  </form>
</div>
                  </div>
              </div>
              </div>
              
                </div>
          </body>
          
          
          </div>




<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>



    var loadFile = function(event) {
    var reader = new FileReader();
    reader.onload = function(){
      var output = document.getElementById('output');
      output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
	console.log(reader);
  };


  
   $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');

        
  });
  
   $(".all_plan_modal").click(function() {
              $("#getsellcoursemodal").modal('show');

        
  });
  
  

      
$('#update_profile').submit(function(e) {
    

    
    
 e.preventDefault();
 
$("#listing_btn").prop('disabled', true);
  var formData = new FormData(this);
  
  $.ajax({
    type: "POST",
    url: "{{url('update_seller_profile')}}",
    data: formData,
    processData: false,
    contentType: false,
    dataType: 'json', 
    encode  : true,
    success: function(response) {
        
          swal("Profile  Updated  Successfully", "", "success", {
                  button: "OK",
                }).then((value) => {
                  location.reload();
                });

   
    
},
error: function(errResponse) {
    $("#listing_btn").prop('disabled', false);

    console.log(errResponse);
}
});
  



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