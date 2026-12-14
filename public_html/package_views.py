import os
import zipfile

files_to_pack = [
    # Core Controllers & Routes
    'routes/web.php',
    'app/Http/Controllers/HomeController.php',
    'app/Http/Controllers/AdminController.php',
    'app/Http/Controllers/BranchController.php',

    # Public Website Layout & Pages (VCEC Computer Education Center)
    'resources/views/layouts/master.blade.php',
    'resources/views/welcome.blade.php',
    'resources/views/aboutus.blade.php',
    'resources/views/contactus.blade.php',
    'resources/views/course.blade.php',
    'resources/views/coursedetails.blade.php',
    'resources/views/blogs.blade.php',
    'resources/views/blogdetails.blade.php',
    'resources/views/faq.blade.php',
    'resources/views/gallary.blade.php',
    'resources/views/ourresults.blade.php',
    'resources/views/verify_certificate.blade.php',
    'resources/views/public_enquiry.blade.php',
    'resources/views/privacy-policy/index.blade.php',

    # Admin Panel Views & Layouts (6 modules removed, Branch Management added)
    'resources/views/Admin/login.blade.php',
    'resources/views/Admin/student/login.blade.php',
    'resources/views/Admin/teacher/login.blade.php',
    'resources/views/Admin/layouts/testmaster.blade.php',
    'resources/views/Admin/layouts/master.blade.php',
    'resources/views/Admin/layouts/headmaster.blade.php',
    'resources/views/Admin/layouts/digitalclass.blade.php',
    'resources/views/Admin/teacher/master.blade.php',
    'resources/views/Admin/student/master.blade.php',
    'resources/views/Admin/index.blade.php',
    'resources/views/Admin/admission.blade.php',
    'resources/views/Admin/teacher/staff-admission.blade.php',
    'resources/views/Admin/schedule_fee.blade.php',
    'resources/views/Admin/setup_fee.blade.php',
    'resources/views/Admin/due_fee.blade.php',
    'resources/views/Admin/mark-attendance.blade.php',
    'resources/views/Admin/mark-attendancev2.blade.php',
    'resources/views/Admin/batch2mark-attendance.blade.php',
    'resources/views/Admin/students.blade.php',
    'resources/views/Admin/student_category.blade.php',
    'resources/views/Admin/student_trash.blade.php',
    'resources/views/Admin/student-detail.blade.php',
    'resources/views/Admin/public_enquiry.blade.php',
    'resources/views/Admin/public_admission_form.blade.php',
    'resources/views/Admin/faq.blade.php',
    'resources/views/Admin/aboutus.blade.php',
    'resources/views/Admin/blogs.blade.php',
    'resources/views/Admin/contactus.blade.php',
    'resources/views/Admin/course.blade.php',
    'resources/views/Admin/verify_certificate.blade.php',
    'resources/views/Admin/welcome.blade.php',
    'resources/views/Admin/meta-management.blade.php',
    'resources/views/Admin/viewenquiry.blade.php',
    'resources/views/Admin/class_section.blade.php',
    'resources/views/Admin/section_class.blade.php',
    'resources/views/Admin/admission-session.blade.php',
    'resources/views/Admin/location.blade.php',
    'resources/views/Admin/student_transfer.blade.php',
    'resources/views/Admin/branch_management.blade.php',
    'resources/views/Admin/sidebar.blade.php',

    # Dedicated Branch Portal Views (Strict Data Isolation & Permission Filtering)
    'resources/views/Branch/login.blade.php',
    'resources/views/Branch/layouts/master.blade.php',
    'resources/views/Branch/dashboard.blade.php',
    'resources/views/Branch/admission.blade.php',
    'resources/views/Branch/schedule_fee.blade.php',
    'resources/views/Branch/mark-attendance.blade.php',
    'resources/views/Branch/enquiry.blade.php',

    # Setup, Installer & Migration Scripts
    'setup_vcec_database.php',
    'extract_views.php',
    'fix_admin_error.php',
    'fix_app_key.php',
    'update_all_to_vinayak.php',
]

zip_filename = 'vcec_full_website_views.zip'

packed_count = 0
with zipfile.ZipFile(zip_filename, 'w', zipfile.ZIP_DEFLATED) as zipf:
    for rel_path in files_to_pack:
        if os.path.exists(rel_path):
            zipf.write(rel_path, arcname=rel_path)
            print(f"Added: {rel_path}")
            packed_count += 1
        else:
            print(f"Warning: NOT FOUND: {rel_path}")

print(f"\nCreated {zip_filename} successfully! Packed {packed_count} files. Size: {os.path.getsize(zip_filename)} bytes")
