<?php

use Illuminate\Support\Facades\Route;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\CourseLisitngController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CenterController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\FaceRecognitionController;
use App\Http\Controllers\SvaraController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\AttendanceController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Admin 

//privacy policy

// Route::middleware('throttle:60,1')->group(function () {

Route::get('/privacy-policy', function(){
    return view('privacy-policy.index');
});








//Account Delete Request
Route::get('/account-delete-request', function(){
    return view('account-delete-request.index');
})->name('account-delete-request');
// Route::get('/', function(){
//     return view('Admin.index');
// });



Route::get('/clear', function() {

   Artisan::call('cache:clear');
   Artisan::call('config:clear');
   Artisan::call('config:cache');
   Artisan::call('view:clear');

   return "Cleared!";

});


Route::get('admin/login', function(){
    return view('Admin.login');
})->name('admin.login');



Route::get('admin/signup', function(){
    return view('Admin.register');
})->name('register');


Route::get('digital/partner-program-clone', function(){
    return view('Admin.partner-program-clone');
});
Route::get('test-index', function(){
    return view('Admin.testindex');
});
Route::get('forget-password', function(){
    return view('Admin.forgetpassword');
});

Route::get('partner-register', function(){
    return view('Admin.partner-register');
});
// Route::get('view-story', function(){
//     return view('Admin.story');
// });
Route::get('view-story',[AdminController::class,'view_story']);
// Send Otp


Route::post('admin/business-listing/send_otp',[SessionController::class,'send_otp']);
Route::post('sendwhatsappmessage',[AdminController::class,'sendwhatsappmessage11']);

// Verify Otp

Route::post('admin/business-listing/verify_otp_signup',[SessionController::class,'verify_otp']);

// Admin Registration




Route::post('admin/registration_done',[SessionController::class,'registration_done'])->name('admin.register');


Route::post('adminsocialauth',[SessionController::class,'adminsocialauth']);


Route::post('business-listing/admin_register',[AdminController::class,'admin_register']);


Route::post('admin_login',[AdminController::class,'admin_login'])->name('admin_login');

Route::get('logout',[SessionController::class,'logout'])->name('logout');

Route::get('/admin', [AdminController::class,'admin_index']);
Route::get('/admin2025', [AdminController::class,'admin_index2025']);
Route::get('/android/admin', [AdminController::class,'android_index']);
Route::post('income/chart', [AdminController::class,'income_chart']);
    


// ALL  INSITUTE




// All Coaching

Route::get('/allcoaching', function () {
    return view('coaching');
});
Route::get('/newsletters', function () {
    return view('Admin.newsletters');
});

Route::get('/offiline-collection', function () {
    return view('Admin.offlinepayments');
});
Route::get('/online-collection', function () {
    return view('Admin.onlinepayments');
});
Route::get('/add-student-certificate', function () {
    return view('Admin.add-student-certificate');
});
Route::get('/bonafide/certificate', function () {
    return view('Admin.bonafide_certificate');
});
Route::get('/student-certificate', function () {
    return view('Admin.student-certificates');
});

Route::get('/generate-certificate', function () {
    return view('Admin.generate-certificate');
});
Route::get('/generate-studentid', function () {
    return view('Admin.generate-studentid');
});
Route::get('/add-student-idcard', function () {
    return view('Admin.studentidcard');
});
Route::get('/add-staff-idcard', function () {
    return view('Admin.staffidcard');
});
Route::get('/exam-group', function () {
    return view('Admin.exam-group');
});
Route::get('/exam-schedule', function () {
    return view('Admin.exam-schedule');
});

Route::get('/design-admit', function () {
    return view('Admin.design-admit');
});
Route::get('/print-admitcard', function () {
    return view('Admin.admit-print');
});
Route::get('/web-inquiry', function () {
    return view('Admin.web_inquiry');
});

Route::get('/design-marksheet', function () {
    return view('Admin.design-marksheet');
});
Route::get('/staff-directory', function () {
    return view('Admin.staff-directory');
});
Route::get('/print-marksheet', function () {
    return view('Admin.print-marksheet');
});
Route::get('/leave-request', function () {
    return view('Admin.leave-request');
});
Route::get('/leave-type', function () {
    return view('Admin.leave-type');
});
Route::get('/staff-department', function () {
    return view('Admin.departments');
});
Route::get('/staff-designation', function () {
    return view('Admin.designations');
});

Route::get('/payroll', function () {
    return view('Admin.payroll');
});
Route::get('/add-income', function () {
    return view('Admin.add-income');
});
Route::get('/income-head', function () {
    return view('Admin.income-head');
});

Route::get('/expense-head', function () {
    return view('Admin.expense-head');
});
Route::get('/add-expense', function () {
    return view('Admin.add-expense');
});
Route::get('/student-attendance', function () {
    return view('Admin.mark-attendance');
});
Route::get('/student-attendance/v2', function () {
    return view('Admin.mark-attendancev2');
});
Route::get('/student-attendance/v3', function () {
    return view('Admin.mark-attendancev3');
});
Route::get('/notice-board', function () {
    return view('Admin.notice-board');
});

Route::get('/send-mails', function () {
    return view('Admin.send-mail');
});
Route::get('/email-template', function () {
    return view('Admin.email-template');
});
Route::get('/sms-template', function () {
    return view('Admin.sms-template');
});
Route::get('/content-type', function () {
    return view('Admin.content-type');
});
Route::get('/upload-content', function () {
    return view('Admin.upload-content');
});
Route::get('/video-tutorial', function () {
    return view('Admin.video-tutorial');
});
Route::get('/sidebar-menu', function () {
    return view('Admin.sidebar');
});
Route::get('/meta-management', function () {
    return view('Admin.meta-management');
});
Route::get('/ad/banner', function () {
    return view('Admin.ad_banner');
});
Route::get('/home/banner', function () {
    return view('Admin.home_banner');
});

// Course Listing
Route::get('cosurse-listing/home', function () {
    return view('Admin.listcourse.home');
});
Route::get('cosurse-listing/success', function () {
    return view('Admin.listcourse.course-success');
});
Route::get('cosurse-listing/edit-course/{id}', function(){
    return view('Admin.listcourse.editcourse');
});
Route::get('cosurse-listing/dashboard', function(){
    return view('Admin.listcourse.dashboard');
});

Route::get('cosurse-seller/mou', function () {
    return view('Admin.listcourse.mouaccept');
});
Route::get('seller-profile', function () {
    return view('Admin.listcourse.seller-profile');
});
Route::get('employee/directory', function () {
    return view('Admin.manage-employee');
});
Route::get('employee/attendance', function () {
    return view('Admin.employee-attendance');
});

Route::get('cosurse-listing/edit-course/{id}',[CourseLisitngController::class,'edit_course']);
Route::post('listing_update_course',[CourseLisitngController::class,'listing_update_course']);
Route::post('listing_update_course_first',[CourseLisitngController::class,'listing_update_course_first']);
Route::post('listing_update_course_second',[CourseLisitngController::class,'listing_update_course_second']);
Route::post('show_course_section',[CourseLisitngController::class,'show_course_section']);
Route::post('include_course_section',[CourseLisitngController::class,'include_course_section']);
Route::post('include_course_section_delete',[CourseLisitngController::class,'include_course_section_delete']);
Route::post('add_snapshot',[CourseLisitngController::class,'add_snapshot']);
Route::post('show_snapshot',[CourseLisitngController::class,'show_snapshot']);
Route::post('edit_snapshot',[CourseLisitngController::class,'edit_snapshot']);
Route::post('delete_snapshot',[CourseLisitngController::class,'delete_snapshot']);

Route::post('add_hightlight',[CourseLisitngController::class,'add_hightlight']);
Route::post('edit_hightlight',[CourseLisitngController::class,'edit_hightlight']);
Route::post('show_highlights',[CourseLisitngController::class,'show_highlights']);
Route::post('delete_highlight',[CourseLisitngController::class,'delete_highlight']);
Route::post('add_points',[CourseLisitngController::class,'add_points']);
Route::post('view_points',[CourseLisitngController::class,'view_points']);
Route::post('delete_point',[CourseLisitngController::class,'delete_point']);

Route::post('agreetomou',[CourseLisitngController::class,'agreetomou']);

// Book Appointment
Route::post('partner_book_appointment',[CourseLisitngController::class,'partner_book_appointment']);


// Covering Topics
Route::post('covering_topics',[CourseLisitngController::class,'covering_topics']);
Route::post('show_covering_topic',[CourseLisitngController::class,'show_covering_topic']); 
Route::post('delete_covering_topics',[CourseLisitngController::class,'delete_covering_topics']); 


// Curriculam Section

Route::post('curriculam_sections',[CourseLisitngController::class,'curriculam_sections']);
Route::post('show_curriculam_section',[CourseLisitngController::class,'show_curriculam_section']);
Route::post('delete_curriculam_sections',[CourseLisitngController::class,'delete_curriculam_sections']);

Route::post('show_all_lecture',[CourseLisitngController::class,'show_all_lecture']);
Route::post('delete_lecture',[CourseLisitngController::class,'delete_lecture']);
Route::post('edit_lecture',[CourseLisitngController::class,'edit_lecture']);
Route::post('delete_video_topic',[CourseLisitngController::class,'delete_video_topic']);
Route::post('edit_video_chapter',[CourseLisitngController::class,'edit_video_chapter']);

// Faq Section
Route::post('faq_section',[CourseLisitngController::class,'faq_section']);
Route::post('show_faq_section',[CourseLisitngController::class,'show_faq_section']); 
Route::post('delete_faq_section',[CourseLisitngController::class,'delete_faq_section']); 

// Demo Chapter 
Route::post('demo_chapter',[CourseLisitngController::class,'demo_chapter']); 
Route::post('show_demo_chapter',[CourseLisitngController::class,'show_demo_chapter']); 
Route::post('delete_demo_chapter',[CourseLisitngController::class,'delete_demo_chapter']); 

// Course Listing

// Menubar Status 

Route::get('menubar_status',[AdminController::class,'menubar_status']);



// Mark Student  mark_student

Route::post('mark_student',[AdminController::class,'mark_student']);
Route::post('student_list_for_attendance_api',[AdminController::class,'student_list_for_attendance_api']);
Route::post('student_list_for_attendance_details',[AdminController::class,'student_list_for_attendance_details']);
Route::post('employee_list_for_attendance_details',[AdminController::class,'employee_list_for_attendance_details']);
Route::get('/attendance-details', function () {
    return view('Admin.attendance-details');
});
Route::get('employee/attendance-details', function () {
    return view('Admin.employee-attendance-details');
});
// Manage Home

Route::get('digitalclass/managehome',[AdminController::class,'managehome'])->name('managehome');

Route::post('digitalclass/manage/header',[AdminController::class,'manageheaderhome']);

Route::post('digitalclass/manage/aboutus',[AdminController::class,'managehhomeabout']);

Route::post('digitalclass/manage/datacounter',[AdminController::class,'homedatacounter']);

Route::post('digitalclass/manage/homechooseus',[AdminController::class,'homechooseus']);

Route::post('digitalclass/manage/homemission',[AdminController::class,'homemission']);

Route::post('digitalclass/manage/homewatch',[AdminController::class,'homewatch']);


Route::post('digitalclass/manage/updateprofile',[AdminController::class,'updateprofile']);


Route::get('digitalclass/manage/profile',[AdminController::class,'profilepage']);

// List Course

Route::get('digitalclass/courselist',[AdminController::class,'courselist'])->name('courselist');

Route::post('digitalclass/listcourses',[AdminController::class,'listcourses']);

Route::get('course/status', [AdminController::class, 'coursestatus']);


// Edit Course

Route::get('/digitalclass/editcourse/{id}',[AdminController::class,'editcourse']);

// update Course
Route::post('digitalclass/updatecourse',[AdminController::class,'updatecourse']);

// Delete Course
Route::post('digitalclass/deletecourse',[AdminController::class,'deletecourse']);

// About us
Route::get('digitalclass/aboutusinfo',[AdminController::class,'aboutusinfo'])->name('aboutusinfo');

// Our Teacher
Route::get('digitalclass/addteacher',[AdminController::class,'addteacher'])->name('addteacher');

// Our Results
Route::match(['get', 'post'], 'digitalclass/ourresults',[AdminController::class,'ourresults'])->name('ourresults');
Route::post('digitalclass/manage/add_result',[AdminController::class,'add_result']);
Route::post('digitalclass/manage/edit_result',[AdminController::class,'edit_result']);
Route::post('digitalclass/manage/delete_result',[AdminController::class,'delete_result']);
Route::post('digitalclass/manage/get_result',[AdminController::class,'get_result_details']);


// Add Teacher

Route::post('digitalclass/manage/addteacher',[AdminController::class,'addteacherprofile']);
Route::post('digitalclass/manage/editteacher',[AdminController::class,'editteacher']);
// Delete Teacher

Route::post('digitalclass/deleteteacher',[AdminController::class,'deleteteacher']);
// Add FAQ
Route::get('digitalclass/addfaq',[AdminController::class,'addfaq'])->name('addfaq');

// Edit FAQ

Route::post('editfaq',[AdminController::class,'editfaq']);
// FAQ Page Manage

//Update FAQ  update/addfaqpoints

Route::post('update/addfaqpoints',[AdminController::class,'updatefaq']);


Route::post('digitalclass/manage/faqpage',[AdminController::class,'faqpage']);

// Add FAQ Question Answer

Route::post('digitalclass/manage/addfaqpoints',[AdminController::class,'addfaqpoints']);

// Delete FAQ

Route::post('digitalclass/deletefaq',[AdminController::class,'deletefaq']);

// Add Contact Details

Route::get('digitalclass/addcontactdetails',[AdminController::class,'addcontactdetails'])->name('addcontactdetails');

// Get Enquiry

Route::get('student/category2024',[AdminController::class,'viewenquiry2024']);
Route::get('digitalclass/viewenquiry',[AdminController::class,'viewenquiry'])->name('viewenquiry');
Route::post('partner/view_enquiry_api',[AdminController::class,'view_enquiry_api']);
Route::post('partner/view_visitors_api',[AdminController::class,'view_visitors_api']);
Route::post('partner/view_generalcalls_api',[AdminController::class,'view_generalcalls_api']);
Route::post('partner/view_complains_api',[AdminController::class,'view_complains_api']);
Route::post('partner/view_postal_api',[AdminController::class,'view_postal_api']);
Route::post('partner/view_source_api',[AdminController::class,'view_source_api']);
Route::post('partner/view_income_api',[AdminController::class,'view_income_api']);
Route::post('partner/view_expense_api',[AdminController::class,'view_expense_api']);
Route::post('partner/view_reason_api',[AdminController::class,'view_reason_api']);
Route::post('partner/view_admission_api',[AdminController::class,'view_admission_api']);
Route::post('partner/view_course_completed_api',[AdminController::class,'view_course_completed_api']);
Route::post('partner/view_upgraded_admission_api',[AdminController::class,'view_upgraded_admission_api']);
Route::post('partner/view_admission_trash_api',[AdminController::class,'view_admission_trash_api']);
Route::post('partner/total_submitted_fee',[AdminController::class,'total_submitted_fee']);
Route::post('partner/student_category_api',[AdminController::class,'student_category_api']);
Route::post('partner/student_section_api',[AdminController::class,'student_section_api']);
Route::post('partner/student_class_api',[AdminController::class,'student_class_api']);
Route::post('partner/student_session_api',[AdminController::class,'student_session_api']);


Route::get('digitalclass/visitors',[AdminController::class,'visitors'])->name('visitors');
Route::get('digitalclass/generalcalls',[AdminController::class,'generalcalls'])->name('generalcalls');
Route::get('digitalclass/complains',[AdminController::class,'complains'])->name('complains');
Route::get('digitalclass/postals',[AdminController::class,'postals'])->name('postals');

// Add Visitors
Route::post('add_visitors',[AdminController::class,'add_visitors']);
Route::post('edit_visitors',[AdminController::class,'edit_visitors']);
Route::post('delete_visitors',[AdminController::class,'delete_visitors']);

// Add Notice

Route::post('add_notice_board',[AdminController::class,'add_notice_board']);
Route::post('edit_notice_board',[AdminController::class,'edit_notice_board']);
Route::post('delete_notice_board',[AdminController::class,'delete_notice_board']);


// Add Calls
Route::post('add_calls',[AdminController::class,'add_calls']);
Route::post('edit_calls',[AdminController::class,'edit_calls']);
Route::post('delete_calls',[AdminController::class,'delete_calls']);

// Add Complains
Route::post('add_complain',[AdminController::class,'add_complain']);
Route::post('edit_complain',[AdminController::class,'edit_complain']);
Route::post('delete_complain',[AdminController::class,'delete_complain']);

// Add Admission

Route::post('add_admission',[AdminController::class,'add_admission']);
Route::post('edit_admission',[AdminController::class,'edit_admission']);
Route::post('delete_admission',[AdminController::class,'delete_admission']);
Route::post('restore_admission',[AdminController::class,'restore_admission']);

// Add Student Category
Route::post('add_category_student',[AdminController::class,'add_category_student']);
Route::post('edit_category_student',[AdminController::class,'edit_category_student']);
Route::post('delete_category_student',[AdminController::class,'delete_category_student']);

// Add Income

Route::post('add_incomes',[AdminController::class,'add_incomes']);
Route::post('edit_incomes',[AdminController::class,'edit_incomes']);
Route::post('delete_incomes',[AdminController::class,'delete_incomes']);
Route::get('income/invoice',[AdminController::class,'income_invoice']);
Route::post('add_home_banner',[AdminController::class,'add_home_banner']);


Route::post('add_adv_banner',[AdminController::class,'add_adv_banner']);
Route::post('edit_adv_banner',[AdminController::class,'edit_adv_banner']);
Route::post('delete_adv_banner',[AdminController::class,'delete_adv_banner']);
Route::post('adv_banner_status',[AdminController::class,'adv_banner_status']);
Route::post('partner/view_adv_banner_api',[AdminController::class,'view_adv_banner_api']);


// Add Expense

Route::post('add_expenses',[AdminController::class,'add_expenses']);
Route::post('edit_expenses',[AdminController::class,'edit_expenses']);
Route::post('delete_expenses',[AdminController::class,'delete_expenses']);
Route::get('expense/invoice',[AdminController::class,'expense_invoice']);

// Add Income Head

Route::post('add_income_head',[AdminController::class,'add_income_head']);
Route::post('edit_income_head',[AdminController::class,'edit_income_head']);
Route::post('delete_income_head',[AdminController::class,'delete_income_head']);

// Add Expense Head

Route::post('add_expense_head',[AdminController::class,'add_expense_head']);
Route::post('edit_expense_head',[AdminController::class,'edit_expense_head']);
Route::post('delete_expenses_head',[AdminController::class,'delete_expenses_head']);


// Student ID Design

Route::post('studentid_design',[AdminController::class,'studentid_design']);

// Staff Id Design

Route::post('staffid_design',[AdminController::class,'staffid_design']);
Route::post('edit_staffid_design',[AdminController::class,'edit_staffid_design']);
Route::post('delete_staffid_design',[AdminController::class,'delete_staffid_design']);

// Pay SLip

Route::post('generate_payslip',[AdminController::class,'generate_payslip']);


// Add Student

Route::post('add_student',[AdminController::class,'add_student']);
Route::post('edit_student',[AdminController::class,'edit_student']);
Route::post('delete_student',[AdminController::class,'delete_student']);

// Add Postal
Route::post('add_postal',[AdminController::class,'add_postal']);
Route::post('edit_postal',[AdminController::class,'edit_postal']);
Route::post('delete_postal',[AdminController::class,'delete_postal']);

// Add Leave Type
Route::post('add_leave_type',[AdminController::class,'add_leave_type']);
Route::post('edit_leave_type',[AdminController::class,'edit_leave_type']);
Route::post('delete_leave_type',[AdminController::class,'delete_leave_type']);


// Add Leave Request

Route::post('add_leave_request',[AdminController::class,'add_leave_request']);
Route::post('edit_leave_request',[AdminController::class,'edit_leave_request']);
Route::post('delete_leave_request',[AdminController::class,'delete_leave_request']);

// Add Department

Route::post('add_department',[AdminController::class,'add_department']);
Route::post('edit_department',[AdminController::class,'edit_department']);
Route::post('delete_department',[AdminController::class,'delete_department']);

// Add Content Type 

Route::post('add_content_type',[AdminController::class,'add_content_type']);
Route::post('edit_content_type',[AdminController::class,'edit_content_type']);
Route::post('delete_content_type',[AdminController::class,'delete_content_type']);

// Add Content 
Route::post('add_content_data',[AdminController::class,'add_content_data']);
Route::post('edit_content_data',[AdminController::class,'edit_content_data']);
Route::post('delete_content_data',[AdminController::class,'delete_content_data']);

// Add Video Tutorial 

Route::post('add_video_tutorial',[AdminController::class,'add_video_tutorial']);
Route::post('edit_video_tutorial',[AdminController::class,'edit_video_tutorial']);
Route::post('delete_video_tutorial',[AdminController::class,'delete_video_tutorial']);

// Add Designation

Route::post('add_designation',[AdminController::class,'add_designation']);
Route::post('edit_designation',[AdminController::class,'edit_designation']);
Route::post('delete_designation',[AdminController::class,'delete_designation']);

// Add Email Template

Route::post('add_email_template',[AdminController::class,'add_email_template']);
Route::post('delete_email_template',[AdminController::class,'delete_email_template']);

// Add SMS Template
Route::post('add_sms_template',[AdminController::class,'add_sms_template']);
Route::post('delete_sms_template',[AdminController::class,'delete_sms_template']);


//Add Student Certificate Details

Route::post('add_bonafide_certificate',[AdminController::class,'add_bonafide_certificate']);
Route::post('edit_bonafide_certificates',[AdminController::class,'edit_bonafide_certificates']);
Route::post('delete_bonafide_certificates',[AdminController::class,'delete_bonafide_certificates']);


Route::post('add_student_certificate_details',[AdminController::class,'add_student_certificate_details']);
Route::post('edit_student_certificate_details',[AdminController::class,'edit_student_certificate_details']);
Route::post('delete_certificates',[AdminController::class,'delete_certificates']);

Route::get('get-bonafide/certificate',[AdminController::class,'get_bonafide_certificate']);
Route::get('get-certificate',[AdminController::class,'get_certificate']);
Route::get('get-studentId',[AdminController::class,'get_studentId']);
Route::post('get-staffcard',[AdminController::class,'get_staffcard']);


//  Add Exam Group
Route::post('add-exam-group',[AdminController::class,'add_exam_group']);
Route::post('edit-exam-group',[AdminController::class,'edit_exam_group']);
Route::post('delete-exam-group',[AdminController::class,'delete_exam_group']);
Route::post('delete_quiz_question',[AdminController::class,'delete_quiz_question']);
Route::post('edit_quiz_question',[AdminController::class,'edit_quiz_question']);


// Add Exam Schedule

Route::post('add-exam-schedule',[AdminController::class,'add_exam_schedule']);
Route::post('edit-exam-schedule',[AdminController::class,'edit_exam_schedule']);
Route::post('delete-exam-schedule',[AdminController::class,'delete_exam_schedule']);

// Admit Card Design

Route::post('add-admit-design',[AdminController::class,'add_admit_design']);
Route::post('generate-admit-card',[AdminController::class,'generate_admit_card']);

// Marksheet Design

Route::post('add-marksheet-design',[AdminController::class,'add_marksheet_design']);
// Purchase Record
Route::get('digitalclass/purchase',[AdminController::class,'purchase'])->name('purchase');
// Blog


Route::get('businesslisting/{url_slug}/blog',[HomeController::class,'blogs']);

// Blog Status

Route::get('blog/status', [AdminController::class, 'blogstatus']);



// Add Blog

Route::get('digitalclass/addblog',[AdminController::class,'addblog'])->name('addblog');

// Manage Blog Page
Route::get('digitalclass/manageblog',[AdminController::class,'manageblog'])->name('manageblog');

// Manage Blog Page

Route::post('digitalclass/manage/blogpage',[AdminController::class,'manageblogpage']);

// Edit Blog

Route::get('editblog/sites/{affiliate_id}/{id}',[AdminController::class,'editblog']);

// Update Blog

Route::post('digitalclass/manage/updateblog',[AdminController::class,'updateblog']);


// Delete Blog

Route::post('digitalclass/deleteblog',[AdminController::class,'deleteblog']);

// Manage About Page
Route::post('digitalclass/manage/aboutpage',[AdminController::class,'manageaboutpage']);

// Add Blogs

Route::post('digitalclass/manage/addblog',[AdminController::class,'addblogsdetails']);

// Receieved Fee
Route::get('digitalclass/fee',[AdminController::class,'fee'])->name('fee');
Route::post('schedulefee_collect',[AdminController::class,'schedulefee_collect']);
Route::post('editfee_collectmain',[AdminController::class,'editfee_collectmain']);
Route::post('check_due_student',[AdminController::class,'check_due_student']);

Route::post('fine_collect',[AdminController::class,'fine_collect']);

Route::post('all_schdelue_data',[AdminController::class,'all_schdelue_data']);
Route::post('all_schdelue_data_due',[AdminController::class,'all_schdelue_data_due']);

// Add Fee
Route::post('digitalclass/manage/addfeedeatils',[AdminController::class,'feedetails']);

Route::post('edit_feedetails',[AdminController::class,'edit_feedetails']);
Route::post('delete_feedetails',[AdminController::class,'delete_feedetails']);
Route::post('fee_schedule',[AdminController::class,'fee_schedule']);
Route::post('editfee_collect',[AdminController::class,'editfee_collect']);
Route::post('delete_receipet',[AdminController::class,'delete_receipet']);


// Fee Receipet

Route::get('invoice/receipt',[AdminController::class,'invoice']);
Route::post('download/fee_receipt',[AdminController::class,'download_fee_receipet']);
Route::post('download/admission_form',[AdminController::class,'download_admission_form']);
// Site Settings
Route::get('digitalclass/sitesettings',[AdminController::class,'sitesettings'])->name('sitesettings');

Route::post('digitalclass/manage/sitesettings',[AdminController::class,'managesitesettings']);
// Preview Pages

Route::get('digitalclass/manage/preview',[AdminController::class,'preview'])->name('homepreview');

Route::get('digitalclass/manage/aboutpreview',[AdminController::class,'aboutpreview'])->name('aboutpreview');

Route::get('digitalclass/manage/coursepreview',[AdminController::class,'coursepreview'])->name('coursepreview');

Route::get('digitalclass/manage/faqpreview',[AdminController::class,'faqpreview'])->name('faqpreview');

Route::get('digitalclass/manage/blogpreview',[AdminController::class,'blogpreview'])->name('blogpreview');

Route::get('digitalclass/manage/precontact',[AdminController::class,'precontact'])->name('precontact');

// Preview Pages

Route::get('digitalclass/manage/preview',[AdminController::class,'preview'])->name('homepreview');

Route::get('digitalclass/manage/aboutpreview',[AdminController::class,'aboutpreview'])->name('aboutpreview');

Route::get('digitalclass/manage/coursepreview',[AdminController::class,'coursepreview'])->name('coursepreview');

Route::get('digitalclass/manage/faqpreview',[AdminController::class,'faqpreview'])->name('faqpreview');

Route::get('digitalclass/manage/blogpreview',[AdminController::class,'blogpreview'])->name('blogpreview');

Route::get('digitalclass/manage/precontact',[AdminController::class,'precontact'])->name('precontact');

// Premuim

Route::post('digitalclass/business-listing/premuim',[AdminController::class,'premuim']);
Route::post('delete_plan',[AdminController::class,'delete_plan']);

// Theme Change

Route::post('digitalclass/colorchange',[AdminController::class,'changecolor']);

// Visitors Count
Route::post('visitors_count',[AdminController::class,'visitors_count']);


// Add Contact Details

Route::post('digitalclass/manage/addcontact',[AdminController::class,'contactdetails']);

// Send Enquiry

Route::post('digitalclass/manage/sendnqury',[HomeController::class,'sendenquiry']);
Route::post('digitalclass/manage/editenquiry',[HomeController::class,'editenquiry']);
Route::post('delete_enquiry',[HomeController::class,'delete_enquiry']);

 // Url Slug Routes
Route::get('/',[HomeController::class,'homepage'])->name('home');
Route::get('/about-us',[HomeController::class,'aboutus']);
Route::get('/gallery',[HomeController::class,'gallaryview']);
Route::get('/faq',[HomeController::class,'faq_question']);
Route::get('/verify-certificate',[HomeController::class,'certificate_page']);
Route::get('/blog',[HomeController::class,'blogs']);
Route::get('/course',[HomeController::class,'course_page']);
Route::get('/our-results',[HomeController::class,'our_results'])->name('our_results');
Route::get('/results',[HomeController::class,'our_results']);
Route::get('/{course_slug}/courseview',[HomeController::class,'coursedetails']);
Route::get('/contact',[HomeController::class,'contactPAGE']);
Route::get('/blog-view/{blog_slug}',[HomeController::class,'blogdetails']);

// Add fee Group  

 Route::post('digitalclass/manage/verify_certificate',[HomeController::class,'verify_certificate']);
 Route::post('add_fee_group',[AdminController::class,'add_fee_group']);
 Route::post('edit_fee_group',[AdminController::class,'edit_fee_group']);
 Route::post('delete_fee_group',[AdminController::class,'delete_fee_group']);

// Add fee Type

  Route::post('add_fee_type',[AdminController::class,'add_fee_type']);
  Route::post('edit_fee_type',[AdminController::class,'edit_fee_type']);
  Route::post('delete_fee_type',[AdminController::class,'delete_fee_type']);

// Add Fee Discount

  Route::post('add_fee_discount',[AdminController::class,'add_fee_discount']);
  Route::post('edit_fee_discount',[AdminController::class,'edit_fee_discount']);
  Route::post('delete_fee_discount',[AdminController::class,'delete_fee_discount']);

// Add Fee Master

  Route::post('add_fee_master',[AdminController::class,'add_fee_master']);
  Route::post('edit_fee_master',[AdminController::class,'edit_fee_master']);
  Route::post('delete_fee_master',[AdminController::class,'delete_fee_master']);


// Other
 Route::post('forget/send_otp',[AdminController::class,'forget_send_otp']);
 
 
 Route::post('forget/otp_verify',[AdminController::class,'forget_otp_verify']);
 
 Route::post('forget/done',[AdminController::class,'forget_password_done']);
 
 
 Route::post('newsletter',[AdminController::class,'newsletter']);
 
 
 Route::post('enterprise/enquiry',[AdminController::class,'enterprise_enquiry']);
 
 // Send Plane expire before message  
  Route::post('send_before_message',[AdminController::class,'send_before_message']);
  
  // Send after message
  Route::post('send_after_message',[AdminController::class,'send_after_message']);

 
//tutor signup

Route::get('tutor-signup', function(){
    return view('Admin.tutorsignup');
});
Route::get('amazon-featured-product', function(){
    return view('Admin.amazonall');
});
 
 // Marketing Solution
Route::get('marketing/admin', function(){
      return view('Admin.marketing');
});
 // Marketing Solution
Route::get('student/detaills', function(){
      return view('Admin.students');
});

 
  Route::get('student/admission',[AdminController::class,'admissionPage']);
  Route::get('staff/student/admission',[AdminController::class,'staffadmissionPage']);
  
  
Route::get('student/category', function(){
      return view('Admin.student_category');
});
Route::get('student/trash', function(){
      return view('Admin.student_trash');
});
Route::get('fee/group', function(){
      return view('Admin.fee-group');
});
Route::get('fee/type', function(){
      return view('Admin.fee-type');
});
Route::get('fee/discount', function(){
      return view('Admin.fee-discount');
});
Route::get('fee/master', function(){
      return view('Admin.fee-master');
});
Route::get('collect/fee', function(){
      return view('Admin.schedule_fee');
});
Route::get('due/fee', function(){
      return view('Admin.due_fee');
});
Route::get('setup/fee', function(){
      return view('Admin.setup_fee');
});
 
  //auto_receipet_update
Route::post('auto_receipet_update',[AdminController::class,'auto_receipet_update']);

  
 Route::get('/amazon-product/{asin}',[AdminController::class,'amazon_product']);
 Route::get('redirecting',[AdminController::class,'redirecting']);
 
 
 Route::get('seo-setting', function(){
    return view('Admin.seo');
});

 Route::get('digitalclass/color-setting', function(){
    return view('Admin.color');
});

 Route::post('digitalclass/manage/seo-update',[AdminController::class,'seoupdate']);
 Route::post('digitalclass/deletebanner',[AdminController::class,'bannerdelete'])->name('delete-banner');
 
 
 // Sources
 Route::get('digitalclass/sources', function(){
      return view('Admin.sources');
});
 // Sources
 Route::get('digitalclass/transfer', function(){
      return view('Admin.transferto');
});

 Route::post('add_sources',[AdminController::class,'add_sources']);
 Route::post('edit_sources',[AdminController::class,'edit_sources']);
 Route::post('delete_sources',[AdminController::class,'delete_sources']);
 
  Route::post('add_transfer',[AdminController::class,'add_transfer']);
  Route::post('edit_transfer',[AdminController::class,'edit_transfer']);
  Route::post('delete_transfer',[AdminController::class,'delete_transfer']);
  Route::post('partner/view_transfer_api',[AdminController::class,'view_transfer_api']);

 
 // Enquiry Reason
  Route::get('digitalclass/enquiry_reason', function(){
      return view('Admin.enquiry_reason');
}); 
 Route::post('add_enquiry_reason',[AdminController::class,'add_enquiry_reason']);
  Route::post('edit_enquiry_reason',[AdminController::class,'edit_enquiry_reason']);
  Route::post('delete_enquiry_reason',[AdminController::class,'delete_enquiry_reason']);
  
  // Moved To Admission
  Route::post('move_to_admission',[AdminController::class,'move_to_admission']);
  
  // Section & Class
   Route::get('student/section', function(){
      return view('Admin.section_class');
});
   Route::get('student/class', function(){
      return view('Admin.class_section');
});

  Route::post('add_class_student',[AdminController::class,'add_class_student']);
  Route::post('edit_class_student',[AdminController::class,'edit_class_student']);
  Route::post('delete_class_student',[AdminController::class,'delete_class_student']);
  
  Route::post('add_section_student',[AdminController::class,'add_section_student']);
  Route::post('edit_section_student',[AdminController::class,'edit_section_student']);
  Route::post('delete_section_student',[AdminController::class,'delete_section_student']);

// Add marks for marksheet
   Route::get('add/mark', function(){
      return view('Admin.add_marks');
});

   Route::get('new/add/mark', function(){
      return view('Admin.new_add_marks');
});
   Route::get('staff/new/add/mark', function(){
      return view('Admin.teacher.new_add_marks');
});

Route::post('upload_marksheet_format',[AdminController::class,'upload_marksheet_format']);
  
  Route::post('add_student_marks',[AdminController::class,'add_student_marks']);
  Route::post('edit_marks',[AdminController::class,'edit_marks']);
  Route::get('digitalclass/download-marksheet',[AdminController::class,'download_marksheet']);
   Route::get('digitalclass/new/download-marksheet',[AdminController::class,'new_download_marksheet']);
  Route::post('digitalclass/delete_marks',[AdminController::class,'delete_marks']);
  
  // Student Details
  Route::get('digitalclass/student-detail', function(){
    return view('Admin.student-detail');
});
Route::get('digitalclass/{id}/student-details', [AdminController::class, 'student_details']);


// Application
Route::get('application/signup', function(){
    return view('Admin.application-signup');
});
Route::get('application/login', function(){
    return view('Admin.application-login');
});

  Route::get('partner/export_to_excel',[AdminController::class,'export_to_excel']);
// routes/web.php


// Business Listing Routes
Route::get('business-listing/home', function(){
    return view('Admin.business_listing.home');
});



Route::post('business_listing_signup',[BusinessController::class,'business_listing_signup']);

Route::post('seller_institute_list',[BusinessController::class,'seller_institute_list']);
Route::post('all_listed_institutes',[BusinessController::class,'all_listed_institutes']);
Route::post('seller_institute_edit',[BusinessController::class,'seller_institute_edit']);
Route::get('business-listing/edit-business/{id}',[BusinessController::class,'edit_listed_institutes']);

Route::post('search-courses-new',[BusinessController::class,'searchcoursesnew']);

// Tutor Lisitng

Route::post('tutor_signup',[CourseLisitngController::class,'tutor_signup']); 
Route::post('tutoraddcourse',[CourseLisitngController::class,'tutoraddcourse']); 
Route::post('all_listed_course',[CourseLisitngController::class,'all_listed_course']); 
Route::post('add_lecture',[CourseLisitngController::class,'add_lecture']); 
Route::post('upload_chapter',[CourseLisitngController::class,'upload_chapter']); 
Route::post('update_seller_profile',[CourseLisitngController::class,'update_seller_profile']); 
Route::get('upload-lecture/{id}',[CourseLisitngController::class,'upload_leacture']); 
Route::post('seller_bank_form',[CourseLisitngController::class,'seller_bank_form']); 



// Meta Routes  


 Route::post('update_meta_home',[AdminController::class,'update_meta_home']);
 Route::post('home_status_switch',[AdminController::class,'home_status_switch']);
 
 Route::post('update_meta_course',[AdminController::class,'update_meta_course']);
  Route::post('course_status_switch',[AdminController::class,'course_status_switch']);
 
  Route::post('update_meta_about',[AdminController::class,'update_meta_about']); 
  Route::post('about_status_switch',[AdminController::class,'about_status_switch']); 
  
  
  Route::post('update_meta_blog',[AdminController::class,'update_meta_blog']); 
  Route::post('blog_status_switch',[AdminController::class,'blog_status_switch']); 
  
  Route::post('update_meta_faq',[AdminController::class,'update_meta_faq']); 
    Route::post('faq_status_switch',[AdminController::class,'faq_status_switch']);
    
   

    // Sitemap
    
   Route::get('sitemap/index',[SitemapController::class,'index']); 
   Route::get('/sitemap.xml/course/{page_no}',[SitemapController::class,'course']); 
   Route::get('/sitemap.xml/partners/{page_no}',[SitemapController::class,'partners']); 
   Route::get('/sitemap.xml/blogs/{page_no}',[SitemapController::class,'blogs']); 
  
  // Teacher Routes
  Route::get('teacher/management', function(){
    return view('Admin.teacher.manage-teacher');
});

Route::post('all_teacher_api',[TeacherController::class,'all_teacher_api']); 
Route::post('add_admin_teacher',[TeacherController::class,'add_admin_teacher']); 
Route::post('teacher/status',[TeacherController::class,'teacher_status']); 
Route::post('edit_teacher',[TeacherController::class,'edit_teacher']); 
Route::post('delete_teacher',[TeacherController::class,'delete_teacher']); 
Route::post('change_teacher_password',[TeacherController::class,'change_teacher_password']); 

Route::get('staff/login', function(){
    if (Session::get('teacher_login')) {
        return redirect('staff/dashboard');
    }

    $candidates = [
        'Admin.teacher.login',
        'Admin.Teacher.login',
        'admin.teacher.login',
        'admin.Teacher.login',
        'teacher.login',
        'Teacher.login',
    ];
    foreach ($candidates as $candidate) {
        if (view()->exists($candidate)) {
            return view($candidate);
        }
    }
    return view('Admin.teacher.login');
});
  
Route::get('staff/dashboard', function(){
    if (!Session::get('teacher_login')) {
        return redirect('staff/login');
    }

    $candidates = [
        'Admin.teacher.index',
        'Admin.Teacher.index',
        'admin.teacher.index',
        'admin.Teacher.index',
        'teacher.index',
        'Teacher.index',
    ];
    foreach ($candidates as $candidate) {
        if (view()->exists($candidate)) {
            return view($candidate);
        }
    }
    return view('Admin.teacher.index');
});
 Route::get('staff/transfer', function(){
      return view('Admin.teacher.transfer');
});

Route::post('teacher_login',[TeacherController::class,'teacher_login']); 
Route::get('teacher/logout',[TeacherController::class,'teacher_logout']); 
Route::get('teacher-access-module/{id}',[TeacherController::class,'teacher_access_module']); 
Route::post('teacher/module/status',[TeacherController::class,'teacher_module_status']); 

Route::get('staff/collect/fee', function(){
      return view('Admin.teacher.staff-collect-fee');
});

Route::get('staff/student-attendance', function(){
      return view('Admin.teacher.staff-student-attendance');
});
Route::get('staff/student-attendance/v2', function(){
      return view('Admin.teacher.staff-student-attendancev2');
});
Route::get('staff/attendance-details', function(){
      return view('Admin.teacher.staff-attendance-details');
});
Route::get('staff/add-student-certificate', function(){
      return view('Admin.teacher.staff-add-student-certificate');
});


Route::get('digitalclass/{id}/staff/student-details', [TeacherController::class, 'student_details']);

Route::get('staff/add-student-idcard', function () {
    return view('Admin.teacher.studentidcard');
});

Route::get('staff/student/category', function(){
      return view('Admin.teacher.student_category');
});
Route::get('staff/student/section', function(){
      return view('Admin.teacher.section_class');
});
Route::get('staff/student/class', function(){
      return view('Admin.teacher.class_section');
});
Route::get('staff/student/trash', function(){
      return view('Admin.teacher.student_trash');
});

Route::get('staff/viewenquiry', function(){
      return view('Admin.teacher.viewenquiry');
});
Route::get('staff/visitors', function(){
      return view('Admin.teacher.visitors');
});
Route::get('import/admission', function(){
      return view('Admin.import-admission');
});
Route::get('import/enquiry', function(){
      return view('Admin.import-enquiry');
});

Route::post('import_admission',[TeacherController::class,'import_inventory']); 
Route::post('import_enquiry',[TeacherController::class,'enquiry_import_inventory']); 

Route::get('staff/generalcalls', function(){
      return view('Admin.teacher.generalcalls');
});

Route::get('staff/complains', function(){
      return view('Admin.teacher.complains');
});
Route::get('staff/postals', function(){
      return view('Admin.teacher.postals');
});
Route::get('staff/sources', function(){
      return view('Admin.teacher.sources');
});
Route::get('staff/enquiry_reason', function(){
      return view('Admin.teacher.enquiry_reason');
});

Route::get('staff/business-listing/home', function(){
    return view('Admin.teacher.business_listing.home');
});

Route::get('staff/business-listing/edit-business/{id}',[BusinessController::class,'staff_edit_listed_institutes']);

Route::get('staff/cosurse-listing/dashboard', function(){
    return view('Admin.teacher.listcourse.dashboard');
});

Route::get('staff/seller-profile', function () {
    return view('Admin.teacher.listcourse.seller-profile');
});
// Course Listing
Route::get('staff/cosurse-listing/home', function () {
    return view('Admin.teacher.listcourse.home');
});

Route::get('staff/cosurse-listing/edit-course/{id}',[CourseLisitngController::class,'staff_edit_course']);


Route::get('staff/managehome', function(){
    if (Session::get('admin_login')) {
        return redirect()->route('managehome');
    }
    if (Session::get('teacher_login')) {
        return view('Admin.teacher.managehome');
    }
    return redirect('staff/login');
});
Route::get('staff/courselist', function(){
    return view('Admin.teacher.courselist');
});

Route::get('staff/editcourse/{id}',[AdminController::class,'staffeditcourse']);

Route::get('staff/aboutusinfo', function(){
    return view('Admin.teacher.aboutusinfo');
});
Route::get('staff/addteacher', function(){
    return view('Admin.teacher.addteacher');
});
Route::get('staff/ourresults', function(){
    return redirect()->route('ourresults');
});
Route::get('staff/addfaq', function(){
    return view('Admin.teacher.addfaq');
});
Route::post('staff/editfaq',[AdminController::class,'staffeditfaq']);

Route::get('staff/addblog', function(){
    return view('Admin.teacher.addblog');
});

Route::get('staff/editblog',[AdminController::class,'staffeditblog']);

Route::get('staff/web-inquiry', function () {
    return view('Admin.teacher.web_inquiry');
});

Route::get('staff/newsletters', function () {
    return view('Admin.teacher.newsletters');
});

 Route::get('staff/color-setting', function(){
    return view('Admin.teacher.color');
});

Route::get('staff/exam-group', function () {
    return view('Admin.teacher.exam-group');
});

Route::get('staff/exam-schedule', function () {
    return view('Admin.teacher.exam-schedule');
});

Route::get('staff/design-admit', function () {
    return view('Admin.teacher.design-admit');
});

Route::get('staff/print-admitcard', function () {
    return view('Admin.teacher.admit-print');
});

Route::get('staff/design-marksheet', function () {
    return view('Admin.teacher.design-marksheet');
});

   Route::get('staff/add/mark', function(){
      return view('Admin.teacher.add_marks');
});
Route::get('staff/add-staff-idcard', function () {
    return view('Admin.teacher.staffidcard');
});

Route::get('staff/leave-request', function () {
    return view('Admin.teacher.leave-request');
});

Route::get('staff/leave-type', function () {
    return view('Admin.teacher.leave-type');
});

Route::get('staff/staff-department', function () {
    return view('Admin.teacher.departments');
});

Route::get('staff/staff-designation', function () {
    return view('Admin.teacher.designations');
});

Route::get('staff/payroll', function () {
    return view('Admin.teacher.payroll');
});

Route::get('staff/add-income', function () {
    return view('Admin.teacher.add-income');
});
Route::get('staff/income-head', function () {
    return view('Admin.teacher.income-head');
});

Route::get('staff/add-expense', function () {
    return view('Admin.teacher.add-expense');
});

Route::get('staff/expense-head', function () {
    return view('Admin.teacher.expense-head');
});

Route::get('staff/notice-board', function () {
    return view('Admin.teacher.notice-board');
});

Route::get('staff/sms-template', function () {
    return view('Admin.teacher.send-mail');
});
Route::get('staff/email-template', function () {
    return view('Admin.teacher.email-template');
});

Route::post('mobile_login_otp',[AdminController::class,'mobile_login_otp']); 
Route::post('login_mobile_done',[AdminController::class,'login_mobile_done']); 
Route::post('two_fa_login',[TeacherController::class,'two_fa_login']); 
Route::post('login_student_status',[AdminController::class,'login_student_status']); 
Route::post('course_student_status',[AdminController::class,'course_student_status']); 

// Student Routes

Route::get('student/login', function(){
    return view('Admin.student.login');
});
  
Route::get('student/dashboard', function(){
    return view('Admin.student.index');
});
  
Route::get('student/course/completed', function(){
    return view('Admin.course_completed');
});

Route::get('staff/student/course/completed', function(){
    return view('Admin.teacher.course_completed');
});


Route::post('student_login',[StudentController::class,'student_login']); 
Route::get('student/logout',[StudentController::class,'student_logout']); 
Route::get('student/fee-details', function(){
    return view('Admin.student.fee');
});

Route::get('student/all-quizs', function(){
    return view('Admin.student.all-quiz');
});
Route::get('admission/session', function(){
    return view('Admin.admission-session');
});
Route::get('student/location', function(){
    return view('Admin.location');
});

Route::post('add_session',[AdminController::class,'add_session']); 
Route::post('edit_session_student',[AdminController::class,'edit_session_student']); 
Route::post('delete_session_student',[AdminController::class,'delete_session_student']); 

Route::post('add_location',[AdminController::class,'add_location']); 
Route::post('edit_location_student',[AdminController::class,'edit_location_student']); 
Route::post('delete_location_student',[AdminController::class,'delete_location_student']); 
Route::post('partner/student_location_api',[AdminController::class,'student_location_api']); 

// Online Exam 

Route::get('online/exam/setup', function () {
    return view('Admin.online-exam');
});
Route::get('staff/online/exam/setup', function () {
    return view('Admin.teacher.online-exam');
});
Route::get('student/attempt-quiz/{id}',[StudentController::class,'attempt_quiz']); 
Route::get('attempt_question/api',[StudentController::class,'attempt_question_api']); 
Route::post('submit_answer/api',[StudentController::class,'submit_answer_api']); 
Route::get('examination/details/{id}',[StudentController::class,'detailsofexambyadmin']); 
Route::get('staff/examination/details/{id}',[StudentController::class,'detailsofexambystaff']); 

Route::post('add_online_exam',[AdminController::class,'add_online_exam']); 
Route::post('edit_online_exam',[AdminController::class,'update_online_exam']); 
Route::get('edit/exam/{id}',[AdminController::class,'edit_online_exam']); 
Route::get('staff/edit/exam/{id}',[AdminController::class,'staff_edit_online_exam']); 
Route::post('delete_online_exam',[AdminController::class,'delete_online_exam']); 
Route::post('get/all/exam/admin',[AdminController::class,'getAllExamAdmin']); 
Route::post('get/all/exam',[AdminController::class,'getAllExam']); 
Route::post('get/all/result',[AdminController::class,'getAllResult']); 
Route::post('view/student/details_result',[AdminController::class,'student_details_result']); 
Route::post('partner/show_paper',[AdminController::class,'partner_show_paper']); 
Route::post('partner/exam/show_students',[AdminController::class,'exam_show_students']); 
Route::post('partner/assign-exam-to-student',[AdminController::class,'assignexamtostudent']); 

Route::post('import/fee/data',[AdminController::class,'import_fee_data']); 
Route::post('upgrade/admission',[AdminController::class,'upgrade_admission']); 
Route::post('partner/add_employee',[AdminController::class,'add_employee']); 
Route::post('partner/view_employee_api',[AdminController::class,'view_employee_api']); 
Route::get('edit/employee/{id}',[AdminController::class,'edit_employee']); 
Route::post('partner/update_employee',[AdminController::class,'update_employee']); 
Route::post('partner/update_employee_document',[AdminController::class,'update_employee_document']); 
Route::post('partner/delete_employee',[AdminController::class,'delete_employee']); 
Route::post('employee_list_for_attendance_api',[AdminController::class,'employee_list_for_attendance_api']); 
Route::post('mark_employee',[AdminController::class,'mark_employee']); 


// Save Excel pdf files 

Route::post('save_excel_file/admission_inquiry',[AdminController::class,'save_excel_admission_inquiry']); 


Route::get('upgraded/student', function () {
    return view('Admin.upgraded-student');
});

// Center Setup

Route::get('center/setup', function(){
      return view('Admin.center_setup.center-setup');
});  

Route::post('add_centers',[CenterController::class,'add_centers']); 

// Android

Route::get('android/admin/login', function(){
    return view('Admin.android.admin.login');
});

Route::get('android/admin/signup', function(){
    return view('Admin.android.admin.signup');
});

Route::get('android/admin/', function(){
    return view('Admin.android.admin.index');
});

Route::get('android/admin/forget-password', function(){
    return view('Admin.android.admin.forgetpassword');
});

Route::get('pdf/documents', function(){
    return view('Admin.pdf_documents');
});
Route::get('branch/pdf/documents', function(){
    return view('Admin.branch.pdf_documents');
});
Route::get('staff/pdf/documents', function(){
    return view('Admin.teacher.pdf_documents');
});

Route::get('student/pdf/documents', function(){
    return view('Admin.student.pdf_documents');
});

// PDF
Route::post('add_pdf_doc',[AdminController::class,'add_pdf_doc']);
Route::post('edit_pdf_doc',[AdminController::class,'edit_pdf_doc']);
Route::post('delete_pdf_doc',[AdminController::class,'delete_pdf_doc']);

Route::post('partner/view_pdf_api',[AdminController::class,'view_pdf_api']);
Route::post('partner/view_pdf_api_student',[AdminController::class,'view_pdf_api_student']);

Route::get('setup/gallery', function(){
    return view('Admin.gallary');
});

Route::post('add_picture',[AdminController::class,'add_picture']);
Route::post('delete_picture',[AdminController::class,'delete_picture']);

// Upload Document  

Route::get('student/upload/documents', function(){
    return view('Admin.student.upload_document');
});
Route::get('admin/upload/documents', function(){
    return view('Admin.upload_document');
});


Route::post('upload_document_student',[AdminController::class,'upload_document_student']);
Route::post('delete_upload_document_student',[AdminController::class,'delete_upload_document_student']);
Route::post('partner/view_upload_doc_api',[AdminController::class,'view_upload_doc_api']);
Route::post('partner/view_upload_doc_api_admin',[AdminController::class,'view_upload_doc_api_admin']);

// zoom

//zoom

Route::post('get-signature', function (Request $request) {
    $meetingNumber = $request->input('meetingNumber');
    $role = $request->input('role');

    // Your Zoom API Key and Secret
    $apiKey = $request->input('sdkKey');  // Replace with your actual Zoom SDK Key
    $apiSecret = $request->input('zoomSecret');  // Replace with your actual Zoom SDK Secret

    // Current timestamp in seconds
    $currentTime = time();
    $expiryTime = $currentTime + 3600; // 1 hour from now

    // JWT Header
    $header = json_encode([
        'alg' => 'HS256',
        'typ' => 'JWT'
    ]);

    // JWT Payload
    $payload = json_encode([
        'sdkKey' => $apiKey,
        'mn' => $meetingNumber,
        'role' => $role,
        'iat' => $currentTime,    // Issued at time
        'exp' => $expiryTime,     // Expiry time
        'appKey' => $apiKey,
        'tokenExp' => $expiryTime // Token expiration
    ]);

    // Base64URL Encode Header and Payload
    $base64Header = rtrim(strtr(base64_encode($header), '+/', '-_'), '=');
    $base64Payload = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');

    // Concatenate header and payload with a dot
    $headerPayload = $base64Header . '.' . $base64Payload;

    // Generate HMAC SHA256 Signature
    $signature = hash_hmac('sha256', $headerPayload, $apiSecret, true);

    // Base64URL Encode the Signature
    $base64Signature = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');

    // Concatenate all parts to form the JWT-like signature
    $jwt = $headerPayload . '.' . $base64Signature;

    return response()->json(['signature' => $jwt]);
});




Route::get('zoom/meeting', [HomeController::class, 'fetchMeetings']);
Route::get('student/zoom-meeting', [HomeController::class, 'studentfetchMeetings']);
Route::get('staff/zoom-meeting', [HomeController::class, 'stafffetchMeetings']);
Route::get('branch/zoom-meeting', [HomeController::class, 'branchfetchMeetings']);
Route::get('branch/staff/zoom-meeting', [HomeController::class, 'branchstafffetchMeetings']);
Route::post('/zoom/meetings', [HomeController::class, 'createMeeting']);
Route::post('delete_meeting', [HomeController::class, 'deleteMeetings']);

Route::post('add_remark_for_student', [AdminController::class, 'add_remark_for_student']);

// zoom/setting

Route::get('zoom/setting', function(){
    return view('Admin.zoom_setting');
});

Route::post('digitalclass/manage/updatezoom', [AdminController::class, 'updatezoom']);

Route::get('payment/settings', function(){
    return view('Admin.payment_settings');
});


Route::post('add_payment_methods',[AdminController::class,'add_payment_methods']);


Route::post('student_homework_api',[AdminController::class,'student_homework_api']);
Route::post('add_homework_student',[AdminController::class,'add_homework_student']);
Route::get('sites/{id}/home/work',[AdminController::class,'homework_detail']);
Route::get('staff/sites/{id}/home/work',[AdminController::class,'staffhomework_detail']);
Route::get('branch/sites/{id}/home/work',[AdminController::class,'branchhomework_detail']);
Route::post('add_reason_attendance',[AdminController::class,'add_reason_attendance']);

Route::get('/setup/book', function () {
    return view('Admin.setup_book');
});
Route::get('/sold/book', function () {
    return view('Admin.sold_book');
});

Route::post('add_books_stock', [AdminController::class, 'add_books_stock']);
Route::post('edit_books_stock', [AdminController::class, 'edit_books_stock']);
Route::post('delete_books_stock', [AdminController::class, 'delete_books_stock']);
Route::post('partner/view_books_stock_api', [AdminController::class, 'view_books_stock_api']);
Route::post('add_sold_books', [AdminController::class, 'add_sold_books']);
Route::post('partner/view_sold_books_api', [AdminController::class, 'view_sold_books_api']);
Route::get('book/receipt', [AdminController::class, 'book_receipet']);

// Library Routes (Single Module replacing Book List & Issue - Return)
Route::get('admin/library', [AdminController::class, 'library_logs'])->name('library_logs');
Route::get('library', [AdminController::class, 'library_logs']);
Route::get('book/list', [AdminController::class, 'library_logs']);
Route::get('issue/return', [AdminController::class, 'library_logs']);

Route::get('staff/library', [AdminController::class, 'staff_library_logs'])->name('staff_library_logs');
Route::get('staff/book/list', [AdminController::class, 'staff_library_logs']);
Route::get('staff/issue/return', [AdminController::class, 'staff_library_logs']);

Route::post('partner/view_library_logs_api', [AdminController::class, 'view_library_logs_api']);
Route::post('add_library_log', [AdminController::class, 'add_library_log']);
Route::post('edit_library_log', [AdminController::class, 'edit_library_log']);
Route::post('delete_library_log', [AdminController::class, 'delete_library_log']);
Route::get('export_library_logs_excel', [AdminController::class, 'export_library_logs_excel']);

  Route::get('offline/exam/setup', function(){
    return view('Admin.offline_exams');
    
});
  Route::get('staff/offline/exam/setup', function(){
    return view('Admin.teacher.offline_exams');
    
});
  Route::get('student/offline/exam', function(){
    return view('Admin.student.offline_exams');
    
});
 


Route::get('biometric/attendance/{id}',[AdminController::class,'biometric_attendance'])->name('admin.biometric_attendance');
Route::get('admin/biometric-attendance/{id}/data', [AdminController::class, 'biometricAttendanceData'])->name('admin.biometric_attendance.data');

Route::get('student/biometric/attendance',[AdminController::class,'student_biometric_attendance']);
Route::get('admin/biometric_attendance_export_ajax', [AdminController::class, 'biometricAttendanceExportAjax']
)->name('admin.biometric_attendance.export_ajax');


// 2) Android upload-save endpoint (used inside JS when isAndroid)
Route::post('save_excel_file/biometric_attendance', [AdminController::class, 'biometricAttendanceExport'])
    ->name('admin.biometric_attendance.export');


Route::post('biometric_btn',[AdminController::class,'biometric_btn']);
Route::post('add_book_list',[AdminController::class,'add_book_list']);
Route::post('edit_book_list',[AdminController::class,'edit_book_list']);
Route::post('delete_book_list',[AdminController::class,'delete_book_list']);
Route::post('booklist_status',[AdminController::class,'booklist_status']);
Route::post('partner/view_books_api',[AdminController::class,'view_books_api']);
Route::post('partner/view_issued_books_api',[AdminController::class,'view_issued_books_api']);
Route::post('issue_books',[AdminController::class,'issue_books']);
Route::post('return_book',[AdminController::class,'return_book']);


Route::post('getmenu_dynamic',[AdminController::class,'getmenu_dynamic']);
Route::post('add_offline_marks',[AdminController::class,'add_offline_marks']);
Route::post('edit_student_offline_marks',[AdminController::class,'edit_student_offline_marks']);
Route::post('delete_offline_marks',[AdminController::class,'delete_offline_marks']);
Route::post('partner/view_offline_marks_api',[AdminController::class,'view_offline_marks_api']);
Route::post('upload_marks_file',[AdminController::class,'upload_marks_file']);


// Batches


Route::get('student/subject', function(){
      return view('Admin.student_subject');
});

Route::get('subject/module', function(){
      return view('Admin.subject_module');
});

Route::get('admin/rooms', function () {
    return view('Admin.rooms');
});

Route::get('/student/batches', function(){
    return view('Admin.student.batches');  
});

Route::get('studentview/attendance', function(){
    return view('Admin.student.student_attendance');  
});

Route::post('add_student_subject',[AdminController::class,'add_student_subject']);
Route::post('partner/student_subject_api',[AdminController::class,'student_subject_api']);
Route::post('student_subject_status',[AdminController::class,'student_subject_status']);
Route::post('edit_student_subject',[AdminController::class,'edit_student_subject']);
Route::post('delete_student_subject',[AdminController::class,'delete_student_subject']);

Route::post('add_student_subject_module',[AdminController::class,'add_student_subject_module']);
Route::post('partner/student_subject_module_api',[AdminController::class,'student_subject_module_api']);
Route::post('student_subject_module_status',[AdminController::class,'student_subject_module_status']);
Route::post('edit_student_subject_module',[AdminController::class,'edit_student_subject_module']);
Route::post('delete_student_subject_module',[AdminController::class,'delete_student_subject_module']);




Route::post('add_rooms', [AdminController::class, 'add_rooms']);
Route::post('edit_rooms', [AdminController::class, 'edit_rooms']);
Route::post('delete_rooms', [AdminController::class, 'delete_rooms']);
Route::post('partner/view_room_api', [AdminController::class, 'view_room_api']);
Route::post('partner/view_batches_api', [AdminController::class, 'view_batches_api']);
Route::post('partner/view_batches_student_api', [AdminController::class, 'view_batches_student_api']);
Route::get('/admin/batches', [BatchController::class, 'index'])->name('batches.index');
Route::get('/staff/batches', [BatchController::class, 'staffindex']);
Route::get('/branch-staff/batches', [BatchController::class, 'branchstaffindex']);
Route::post('batches/store', [BatchController::class, 'store']); 
Route::post('batches/update', [BatchController::class, 'update']); 
Route::post('delete_batch', [BatchController::class, 'delete_batch']); 
Route::get('staff/batch/progress/{id}', [BatchController::class, 'batch_progress']); 
Route::get('staff/batch/report/{id}', [BatchController::class, 'staffbatch_report']); 
Route::get('batch/report/{id}', [BatchController::class, 'batch_report']); 
Route::get('branch-staff/batch/progress/{id}', [BatchController::class, 'branch_staff_batch_progress']); 
Route::get('batch/progress/{id}', [BatchController::class, 'adminbatch_progress']); 
Route::get('studentview/batch/progress/{id}', [BatchController::class, 'studentbatch_progress']); 
Route::post('partner/view_student_batches', [BatchController::class, 'view_student_batches']); 
Route::post('partner/by_student_view_student_batches', [BatchController::class, 'by_student_view_student_batches']); 
Route::post('mark_batch_student_attendance', [BatchController::class, 'markAttendance']); 
Route::post('get_student_progress/{student_id}/{module_id}', [BatchController::class, 'getStudentProgress']); 
Route::post('partner/view_stydent_attendance_view_api', [BatchController::class, 'view_stydent_attendance_view_api']); 

Route::post('get-all-student-for-batches', [AdminController::class, 'getAllstudentforbatches']);
Route::post('partner/assignbatchstudent', [AdminController::class, 'assignbatchstudent']);
Route::post('student_for_marksheet', [AdminController::class, 'student_for_marksheet']);
Route::post('update_mark_batch_student', [AdminController::class, 'update_mark_batch_student']);
Route::get('/staff/generate/marksheet/{id}', [AdminController::class, 'staffGenerateamrksheet']);
Route::get('student/generate/marksheet/{batch_id}/{student_id}', [AdminController::class, 'studentGenerateamrksheet']);


Route::get('student/view/marksheet', function(){
    return view('Admin.student.student_marksheet');
});


Route::get('sites/{student_id}/staff/prepare-marksheet', [AdminController::class, 'prepare_marks']);

// Internal Marks
Route::post('add_internal_marks', [AdminController::class, 'add_internal_marks']);
Route::post('edit_internal_marks', [AdminController::class, 'edit_internal_marks']);
Route::post('delete_internal_marks', [AdminController::class, 'delete_internal_marks']);

// Rating Marks
Route::post('add_rating_marks', [AdminController::class, 'add_rating_marks']);
Route::post('edit_rating_marks', [AdminController::class, 'edit_rating_marks']);
Route::post('delete_rating_marks', [AdminController::class, 'delete_rating_marks']);


Route::post('add_surprise_marks', [AdminController::class, 'add_surprise_marks']);
Route::post('edit_surprise_marks', [AdminController::class, 'edit_surprise_marks']);
Route::post('delete_suprise_marks', [AdminController::class, 'delete_suprise_marks']);

Route::post('add_student_new_marks', [AdminController::class, 'add_student_new_marks']);
Route::post('edit_new_marks', [AdminController::class, 'edit_new_marks']);
Route::post('delete_new_marks', [AdminController::class, 'delete_new_marks']);

Route::get('student/marksheet/{student_id}/{course_id}', [AdminController::class, 'generateMarksheet']);

Route::get('adminview/student-attendance/{student_id}/', [AdminController::class, 'studentAttendanceadmin']);
Route::get('staffview/student-attendance/{student_id}/', [AdminController::class, 'studentAttendancestaff']);


Route::get('student/fee/reminder', [AdminController::class, 'feereminder']);
Route::post('update_next_due_date',[AdminController::class,'update_next_due_date']);

Route::get('partner/fee_overdue_crone_job',[AdminController::class,'partner_fee_overdue_crone_job']);
Route::get('gettodaybirthdays/crone_job',[AdminController::class,'getTodayBirthdays']);


Route::get('inventory/list', function(){
    return view('Admin.inventory');
});

Route::post('partner/view_inventory_api',[AdminController::class,'view_inventory_api']);
Route::post('add_inventory_item',[AdminController::class,'add_inventory_item']);
Route::post('edit_inventory_item',[AdminController::class,'edit_inventory_item']);
Route::post('delete_inventory_item',[AdminController::class,'delete_inventory_item']);
Route::post('/add_inventory_category', [AdminController::class, 'add_inventory_category']);
Route::post('/add_inventory_issued_to', [AdminController::class, 'add_inventory_issued_to']);
Route::post('save_excel_file/inventory', [InventoryController::class, 'saveExcelFile']);


// Admission  Settings

Route::get('admission/settings', function(){
    return view('Admin.admission_settings');
});

// Add Custom Form Field
Route::get('admission/form/settings', function(){
    return view('Admin.admission_form_settings');
});


Route::post('/add_form_field', [AdminController::class, 'add_form_field']);
Route::post('/edit_form_field', [AdminController::class, 'edit_form_field']);
Route::post('/delete_form_field', [AdminController::class, 'delete_form_field']);
Route::post('/admission_form_field_status', [AdminController::class, 'admission_form_field_status']);
Route::post('partner/view_admission_form_field_api', [AdminController::class, 'view_admission_form_field_api']);
Route::get('get-admission-details/{id}', [AdminController::class, 'get_admission_details']);

// End Add Custom Form Field

Route::post('/update_admission_roll_format', [AdminController::class, 'update_admission_roll_format']);


// EMI Fee
Route::get('sites/{id}/fee-setup',[AdminController::class,'student_fee_setup']);
Route::get('staff/sites/{id}/fee-setup',[AdminController::class,'staff_student_fee_setup']);
Route::post('setup_student_fee',[AdminController::class,'setup_student_fee']);
Route::post('store-emi-fee',[AdminController::class,'store_emi_fee']);
Route::post('delete_all_emi',[AdminController::class,'delete_all_emi']);
Route::post('student_submit_emi',[AdminController::class,'student_submit_emi']);
Route::get('/get-student-emi-fee/{id}', [AdminController::class, 'getStudentemiFee']);

// EMI Fee

// Student Leave Request

Route::get('/student/leave-request', function () {
    return view('Admin.student.leave-request');
});
Route::get('/admin/student/leave-request', function () {
    return view('Admin.student_leave-request');
});

// Add Leave Request

Route::post('add_student_leave_request',[AdminController::class,'add_student_leave_request']);
Route::post('edit_student_leave_request',[AdminController::class,'edit_student_leave_request']);
Route::post('delete_student_leave_request',[AdminController::class,'delete_student_leave_request']);
// Student Leave Request


// Batches 2 

Route::get('admin/batches-2', function () {
    return redirect('admin/batches');
});

Route::get('admin/batch-2/attendance', function () {
    return view('Admin.batch2mark-attendance');
});



Route::post('add_batches2',[AdminController::class,'add_batches2']);
Route::post('edit_batches2',[AdminController::class,'edit_batches2']);
Route::post('delete_batches2',[AdminController::class,'delete_batches2']);

Route::post('partner/view_admin_batch_api2',[AdminController::class,'view_admin_batch_api2']);
Route::post('partner/view_student_batch_api2',[AdminController::class,'view_student_batch_api2']);

// Assign batch to student

Route::get('sites/{id}/admin/assign/studentbatches2',[AdminController::class,'assign_studentbatches2']);
Route::get('sites/{id}/staff/assign/studentbatches2',[AdminController::class,'staff_assign_studentbatches2']);
Route::post('partner/student_for_batch_assign2',[AdminController::class,'student_for_batch_assign2']);
Route::post('batch_assign_to_student2',[AdminController::class,'batch_assign_to_student2']);
Route::post('batch_assign_signle_to_student2',[AdminController::class,'batch_assign_signle_to_student2']);
Route::post('assign_staff_to_batch2',[AdminController::class,'assign_staff_to_batch2']);
Route::post('get_assigned_batches',[AdminController::class,'get_assigned_batches']);

Route::post('batch_update_status2',[AdminController::class,'batch_update_status2']); 


Route::get('student/batches-2', function(){
    return view('Admin.student.batches2');
});
Route::get('staff/batches-2', function(){
    return view('Admin.teacher.batches2');
});

Route::get('staff/batch-2/attendance', function () {
    return view('Admin..teacher.batch2mark-attendance');
});

Route::get('staff/{id}/mark/batch2/attendance',[AdminController::class,'page_for_batch2_attendance']);
Route::get('staff/{id}/view/batch2/attendance',[AdminController::class,'view_all_batch2_attendance']);
Route::get('student/{id}/view/batch2/attendance',[AdminController::class,'studentview_all_batch2_attendance']);



Route::post('partner/student_for_batch2_attendance',[AdminController::class,'student_for_batch2_attendance']);
Route::post('student_list_for_batch_attendance_details2',[AdminController::class,'student_list_for_batch_attendance_details2']);
Route::post('submit_batch_attendance2',[AdminController::class,'submit_batch_attendance2']);


Route::post('delete-student-batch2',[AdminController::class,'deletestudentbatch2']);
Route::post('/batch-student-status2', [AdminController::class, 'updateStudentBatchStatus2']);

Route::post('batch2_student_list_for_attendance_api', [AdminController::class, 'batch2_student_list_for_attendance_api']);
Route::post('mark_batch2_student', [AdminController::class, 'mark_batch2_student']);
Route::post('mark-individual-attendance2', [AdminController::class, 'markindividualattendance2']);


//  Create E Content 

Route::get('admin/e-content', function(){
    return view('Admin.folder');
});

// Add Folder 
Route::post('add_folder',[AdminController::class,'add_folder']);
Route::post('edit_folder',[AdminController::class,'edit_folder']);
Route::post('delete_folder',[AdminController::class,'delete_folder']);
Route::post('partner/view_folder_api',[AdminController::class,'view_folder_api']);
Route::get('/view/folder/{id}',[AdminController::class,'viewfolder']);


// Add Subfolder 
Route::post('add_subfolder',[AdminController::class,'add_subfolder']);
Route::post('edit_subfolder',[AdminController::class,'edit_subfolder']);
Route::post('delete_subfolder',[AdminController::class,'delete_subfolder']);
Route::post('partner/view_subfolder_api',[AdminController::class,'view_subfolder_api']);
Route::get('/view/subfolder/{id}',[AdminController::class,'viewsubfolder']);

//  Add E Content
Route::post('add_econtent',[AdminController::class,'add_econtent']);
Route::post('delete_econtent',[AdminController::class,'delete_econtent']);
Route::post('partner/view_econtent_api',[AdminController::class,'view_econtent_api']);


// Folder Assign to batch 

Route::post('folder_assign_to_batch',[AdminController::class,'folder_assign_to_batch']);
Route::post('get_folder_assigned_batches',[AdminController::class,'get_folder_assigned_batches']);
Route::post('delete-folderassigned-to-batch',[AdminController::class,'deletefolderassignedtobatch']);
Route::post('folder-batch-student-status',[AdminController::class,'folderbatchstudentstatus']);


// Subfolder Assign to batch 

Route::post('subfolder_assign_to_batch',[AdminController::class,'subfolder_assign_to_batch']);
Route::post('get_subfolder_assigned_batches',[AdminController::class,'get_subfolder_assigned_batches']);
Route::post('delete-subfolderassigned-to-batch',[AdminController::class,'deletesubfolderassignedtobatch']);
Route::post('subfolder-batch-student-status',[AdminController::class,'subfolderbatchstudentstatus']);



// Content Assign to Batch 

Route::post('content_assign_to_batch',[AdminController::class,'content_assign_to_batch']);
Route::post('get_content_assigned_batches',[AdminController::class,'get_content_assigned_batches']);
Route::post('delete-contentassigned-to-batch',[AdminController::class,'deletecontentassignedtobatch']);
Route::post('content-batch-student-status',[AdminController::class,'contentbatchstudentstatus']);


// Calendar & Events

Route::get('holiday/calendar', function(){
    if (Session::get('student_login') && !Session::get('login')) {
        return redirect('student/holiday-calendar');
    }
    if (Session::get('teacher_login') && !Session::get('login')) {
        return redirect('staff/holiday/calendar');
    }
    return view('Admin.holiday_calendar');  
});
Route::get('calendar', function(){
    if (Session::get('student_login') && !Session::get('login')) {
        return redirect('student/holiday-calendar');
    }
    if (Session::get('teacher_login') && !Session::get('login')) {
        return redirect('staff/holiday/calendar');
    }
    return redirect('holiday/calendar');
});
Route::get('admin/calendar', function(){
    if (Session::get('student_login') && !Session::get('login')) {
        return redirect('student/holiday-calendar');
    }
    if (Session::get('teacher_login') && !Session::get('login')) {
        return redirect('staff/holiday/calendar');
    }
    return redirect('holiday/calendar');
});

Route::get('staff/holiday/calendar', function(){
    if (Session::get('student_login') && !Session::get('teacher_login')) {
        return redirect('student/holiday-calendar');
    }
    if (!Session::get('teacher_login')) {
        return redirect('staff/login');
    }
    return view('Admin.teacher.holiday_calendar');  
});
Route::get('staff/calendar', function(){
    if (Session::get('student_login') && !Session::get('teacher_login')) {
        return redirect('student/holiday-calendar');
    }
    if (!Session::get('teacher_login')) {
        return redirect('staff/login');
    }
    return redirect('staff/holiday/calendar');
});

Route::get('student/holiday-calendar', function(){
    if (!Session::get('student_login')) {
        return redirect('student/login');
    }
    return view('Admin.student.holiday_calendar');  
});
Route::get('student/holiday/calendar', function(){
    if (!Session::get('student_login')) {
        return redirect('student/login');
    }
    return view('Admin.student.holiday_calendar');  
});
Route::get('student/holiday/calander', function(){
    if (!Session::get('student_login')) {
        return redirect('student/login');
    }
    return view('Admin.student.holiday_calendar');  
});
Route::get('student/calendar', function(){
    if (!Session::get('student_login')) {
        return redirect('student/login');
    }
    return view('Admin.student.holiday_calendar');  
});
Route::get('student/calander', function(){
    if (!Session::get('student_login')) {
        return redirect('student/login');
    }
    return view('Admin.student.holiday_calendar');  
});

Route::post('add_holidays', [AdminController::class, 'add_holidays']);
Route::post('delete_holiday', [AdminController::class, 'deleteholidays']);
Route::post('get-holidays', [AdminController::class, 'getholidays']);
Route::get('get-calendar-meta', [AdminController::class, 'getCalendarMeta']);


// Time Table

Route::get('/staff/timetables', [TimetableController::class, 'staffindex']);
Route::get('/admin/timetables', [TimetableController::class, 'index'])->name('timetables.index');
Route::post('/timetables/data', [TimetableController::class, 'getData']);
Route::post('/timetables', [TimetableController::class, 'store'])->name('timetables.store');
Route::post('/timetables/teachers', [TimetableController::class, 'timetable_teachers']);
Route::post('/timetables/rooms', [TimetableController::class, 'timetable_rooms']);
Route::get('/timetables/{timetable}/edit', [TimetableController::class, 'edit']);
Route::put('/timetables/{id}', [TimetableController::class, 'update']);  
Route::post('/timetables/delete/{id}', [TimetableController::class, 'destroy']);


// Announcement

Route::get('admin/announcement', function(){
    return view('Admin.announcement');  

}); 
Route::get('staff/announcement', function(){
    return view('Admin.teacher.announcement');  
}); 
Route::get('student/announcement', function(){
    return view('Admin.student.announcement');  
}); 
Route::post('add_announcement', [AdminController::class, 'add_announcement']);
Route::post('edit_announcement', [AdminController::class, 'edit_announcement']);
Route::post('delete_announcement', [AdminController::class, 'delete_announcement']);

Route::get('svara/musical/enq/form', function(){
    return view('Admin.svara_form');  
}); 


// API Address

Route::post('api_state', [AdminController::class, 'api_state']);
Route::post('api_city', [AdminController::class, 'api_city']);
Route::post('api_area', [AdminController::class, 'api_area']);
Route::post('api_pincode', [AdminController::class, 'api_pincode']);


Route::post('svara/enquiry/store', [SvaraController::class, 'store'])->name('svara.enquiry.store');


Route::get('partner/seprate_student_attendance_all_list', [AdminController::class, 'seprate_student_attendance_all_list']);
Route::post('delete_student_attendance', [AdminController::class, 'delete_student_attendance']);



Route::get('/print/admission-form/{id}', [AdminController::class, 'publicAdmissionForm']);


// external form 

// Public link for the student to fill the form
Route::get('/form/ascent/student-admission', [AdminController::class, 'publicStudentForm']);

// Public link to submit the form
Route::post('/public/submit-admission', [AdminController::class, 'add_admission']);


// Face Recognisation

Route::get('mark/attendance/face-recognition', [FaceRecognitionController::class, 'index'])->name('face.recognition');
Route::get('/api/enquiry-photos', [FaceRecognitionController::class, 'getEnquiriesWithPhotos'])->name('face.enquiry.photos');
Route::post('/api/mark-attendance', [FaceRecognitionController::class, 'markAttendance'])->name('face.mark.attendance');


Route::get('/ascent/enquiry', [EnquiryController::class, 'create'])->name('public.enquiry.create');
Route::post('/ascent/store/enquiry', [EnquiryController::class, 'store'])->name('public.enquiry.store');



Route::get('/admin/payroll', [PayrollController::class, 'index'])->name('admin.payroll');
Route::post('/admin/payroll/calculate', [PayrollController::class, 'calculatePayroll'])->name('admin.payroll.calculate');
Route::get('/admin/payroll/payslip/{id}', [PayrollController::class, 'generatePayslip'])->name('admin.payroll.payslip');



Route::get('/admin/attendance', [AttendanceController::class, 'index'])->name('admin.attendance');
Route::post('/admin/attendance/get-staff', [AttendanceController::class, 'getStaffForAttendance']);
Route::post('/admin/attendance/store', [AttendanceController::class, 'storeAttendance'])->name('admin.attendance.store');
Route::get('/admin/staff/attendance-history/{id}', [AttendanceController::class, 'staffAttendanceHistory'])->name('admin.staff.attendance.history');







// });


// Student Transfer routes
Route::get('student/transfer', function(){
      return view('Admin.student_transfer');
});
Route::post('partner/student_transfer_api',[AdminController::class,'student_transfer_api']);
Route::post('add_transfer_student',[AdminController::class,'add_transfer_student']);
Route::post('edit_transfer_student',[AdminController::class,'edit_transfer_student']);
Route::post('delete_transfer_student',[AdminController::class,'delete_transfer_student']);





Route::get('view_transfers', function() {
    try {
        $data = DB::table("app_program_enquiry_transfer")->get();
        return response()->json($data);
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
});

Route::get('view_transfers_old', function() {
    try {
        $data = DB::table("app_program_affiliate_student_transfer")->get();
        return response()->json($data);
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
});

Route::get('sync_temp_transfers', function() {
    try {
        $old_transfers = DB::table('app_program_affiliate_student_transfer')->get();
        foreach ($old_transfers as $ot) {
            DB::table('app_program_enquiry_transfer')->insert([
                'affiliate_id' => $ot->affiliate_id,
                'transfer' => $ot->transfer,
                'created_at' => $ot->created_at,
                'updated_at' => $ot->updated_at
            ]);
        }
        return "Synced";
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
});

Route::get('view_transfers_new', function() {
    try {
        $data = DB::table("app_program_enquiry_transfer")->get();
        return response()->json($data);
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
});

Route::get('/fix-storage', function () {
    if (file_exists(public_path('storage'))) {
        @unlink(public_path('storage')); 
    }
    \Illuminate\Support\Facades\Artisan::call('storage:link');
    return 'Storage link has been fixed! You can now check the website.';
});
Route::get('/debug-db', function() { return \Illuminate\Support\Facades\DB::table('app_program_home_watchus')->first(); });

// Public Our Results Page
Route::get('our-results', [HomeController::class, 'our_results'])->name('our-results');


// -------------------------------------------------------------
// VCEC Branch Management System & Branch Portal Routes
// -------------------------------------------------------------
use App\Http\Controllers\BranchController;

// Admin Branch Management
Route::get('admin/branches', [BranchController::class, 'adminBranches'])->name('admin.branches');
Route::post('admin/branch/store', [BranchController::class, 'adminStoreBranch']);
Route::post('admin/branch/update', [BranchController::class, 'adminUpdateBranch']);
Route::post('admin/branch/delete', [BranchController::class, 'adminDeleteBranch']);
Route::post('admin/branch/toggle-status', [BranchController::class, 'adminToggleBranchStatus']);
Route::get('admin/branch/analytics/{id}', [BranchController::class, 'branchAnalytics']);
Route::get('admin/branch/direct-login/{id}', [BranchController::class, 'branchDirectLogin']);

// Branch Portal Authentication
Route::get('branch/login', [BranchController::class, 'branchLoginForm'])->name('branch.login');
Route::post('branch/login', [BranchController::class, 'branchLoginPost']);
Route::get('branch/logout', [BranchController::class, 'branchLogout'])->name('branch.logout');

// Branch Operations (Strictly Isolated by branch_id)
Route::get('branch', [BranchController::class, 'branchDashboard']);
Route::get('branch/dashboard', [BranchController::class, 'branchDashboard'])->name('branch.dashboard');
Route::get('branch/admission', [BranchController::class, 'branchAdmission']);
Route::post('branch/admission/store', [BranchController::class, 'branchStoreAdmission']);
Route::get('branch/fee', [BranchController::class, 'branchFee']);
Route::post('branch/fee/store', [BranchController::class, 'branchStoreFee']);
Route::get('branch/attendance', [BranchController::class, 'branchAttendance']);
Route::post('branch/attendance/store', [BranchController::class, 'branchStoreAttendance']);
Route::get('branch/enquiry', [BranchController::class, 'branchEnquiries']);
Route::post('branch/enquiry/store', [BranchController::class, 'branchStoreEnquiry']);
