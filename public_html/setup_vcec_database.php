        <?php
        ini_set('display_errors', 1);
        error_reporting(E_ALL);

        require __DIR__ . '/vendor/autoload.php';
        $app = require_once __DIR__ . '/bootstrap/app.php';
        $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

        use Illuminate\Support\Facades\Schema;
        use Illuminate\Support\Facades\DB;
        use Illuminate\Database\Schema\Blueprint;

        echo "<html><head><title>VCEC Database Setup</title><style>body{font-family:Arial,sans-serif;padding:30px;background:#f8f9fa;color:#333;line-height:1.6;} .card{background:#fff;padding:25px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.1);max-width:800px;margin:auto;} .success{color:#155724;background:#d4edda;padding:8px 12px;border-radius:4px;display:inline-block;margin:4px 0;} a{color:#007bff;text-decoration:none;font-weight:bold;}</style></head><body><div class='card'>";

        echo "<h1 style='color:#3b1d28;margin-top:0;'>VCEC Website & Database Setup</h1>";
        echo "<p>Configuring database tables and real content for <strong>VCEC (Vidhyarthi Career Education Center)</strong>...</p><hr>";

        $vcecLogo = "https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827";

        // 1. app_program_enquiries
        if (!Schema::hasTable('app_program_enquiries')) {
            Schema::create('app_program_enquiries', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('name')->nullable();
                $table->string('l_name')->nullable();
                $table->string('phone', 50)->nullable();
                $table->string('email')->nullable();
                $table->string('edu_qualification')->nullable();
                $table->date('dob')->nullable();
                $table->string('blood_group', 10)->nullable();
                $table->string('domicile')->nullable();
                $table->string('religion', 100)->nullable();
                $table->string('admission_no', 100)->nullable();
                $table->string('roll_no', 100)->nullable();
                $table->string('standard', 100)->nullable();
                $table->string('section', 100)->nullable();
                $table->string('session_name', 100)->nullable();
                $table->string('transfer_name')->nullable();
                $table->string('source')->nullable();
                $table->string('location')->nullable();
                $table->string('gender', 20)->nullable();
                $table->string('category', 100)->nullable();
                $table->date('admission_date')->nullable();
                $table->string('duration', 100)->nullable();
                $table->text('address')->nullable();
                $table->string('father_name')->nullable();
                $table->string('father_phone', 50)->nullable();
                $table->string('father_occuption')->nullable();
                $table->string('mother_name')->nullable();
                $table->string('mother_phone', 50)->nullable();
                $table->string('pen_no', 100)->nullable();
                $table->string('apar_id', 100)->nullable();
                $table->text('student_remarks')->nullable();
                $table->decimal('g_total_fee', 10, 2)->default(0);
                $table->decimal('discount', 10, 2)->default(0);
                $table->decimal('total_fee', 10, 2)->default(0);
                $table->string('login_email')->nullable();
                $table->integer('login_status')->default(0);
                $table->integer('course_status')->default(0);
                $table->string('login_password')->nullable();
                $table->decimal('transport_fee', 10, 2)->default(0);
                $table->string('photo')->nullable();
                $table->integer('affiliate_id')->default(1487);
                $table->integer('is_admission')->default(0);
                $table->integer('upgrade_status')->default(0);
                $table->string('status', 50)->default('DONE');
                $table->integer('delete_status')->default(0);
                $table->integer('direct_admission')->default(0);
                $table->date('next_due_date')->nullable();
                $table->string('demo_taken')->nullable();
                $table->string('enquiry_category')->nullable();
                $table->string('subject')->nullable();
                $table->text('message')->nullable();
                $table->date('enquiry_date')->nullable();
                $table->date('follow_date')->nullable();
                $table->date('next_date')->nullable();
                $table->string('city')->nullable();
                $table->string('state')->nullable();
                $table->integer('staff_id')->default(0)->nullable();
                $table->integer('admission_status')->default(0)->nullable();
                $table->string('library_card_no')->nullable();
                $table->timestamps();
            });
            echo "<div class='success'>✓ Created table app_program_enquiries</div><br>";
        } else {
            $enquiryCols = [
                'demo_taken'       => 'string',
                'enquiry_category' => 'string',
                'subject'          => 'string',
                'message'          => 'text',
                'enquiry_date'     => 'date',
                'follow_date'      => 'date',
                'next_date'        => 'date',
                'city'             => 'string',
                'state'            => 'string',
                'staff_id'         => 'integer',
                'admission_status' => 'integer',
                'library_card_no'  => 'string',
                'standard'         => 'string',
                'section'          => 'string',
                'session_name'     => 'string',
                'transfer_name'    => 'string',
                'source'           => 'string',
                'location'         => 'string',
                'status'           => 'string',
                'delete_status'    => 'integer',
                'direct_admission' => 'integer',
                'is_admission'     => 'integer',
                'upgrade_status'   => 'integer',
                'course_status'    => 'integer',
                'total_fee'        => 'decimal',
                'g_total_fee'      => 'decimal',
                'discount'         => 'decimal',
                'next_due_date'    => 'date',
                'pin_code'         => 'string',
                'school_name_address' => 'text',
                'previous_marks_percentage' => 'string',
                'science_marks'    => 'string',
                'maths_marks'      => 'string',
                'mother_occupation' => 'string',
                'student_adhar_no' => 'string',
                'father_adhar_no'  => 'string',
                'mother_adhar_no'  => 'string',
                'family_id'        => 'string',
                'srn_no'           => 'string',
                'id_proof'         => 'string',
                'address_proof'    => 'string',
                'fee_due'          => 'decimal',
                'subject_name'     => 'string',
                'form_submission_count' => 'integer',
                'transport_fee'    => 'decimal',
                'photo'            => 'string',
                'login_email'      => 'string',
                'login_password'   => 'string',
                'login_status'     => 'integer',
            ];
            Schema::table('app_program_enquiries', function (Blueprint $table) use ($enquiryCols) {
                foreach ($enquiryCols as $col => $type) {
                    if (!Schema::hasColumn('app_program_enquiries', $col)) {
                        if ($type === 'string') $table->string($col)->nullable();
                        elseif ($type === 'text') $table->text($col)->nullable();
                        elseif ($type === 'date') $table->date($col)->nullable();
                        elseif ($type === 'integer') $table->integer($col)->default(0)->nullable();
                        elseif ($type === 'decimal') $table->decimal($col, 10, 2)->default(0)->nullable();
                    }
                }
            });

            // Auto-repair any admissions that had NULLs in status/upgrade/delete
            try {
                DB::table('app_program_enquiries')
                    ->where(function($q) {
                        $q->where('is_admission', 1)->orWhere('direct_admission', 1)->orWhere('admission_status', 1);
                    })
                    ->update([
                        'is_admission' => 1,
                        'status' => 'DONE',
                        'delete_status' => DB::raw('COALESCE(delete_status, 0)'),
                        'upgrade_status' => DB::raw('COALESCE(upgrade_status, 0)'),
                        'course_status' => DB::raw('COALESCE(course_status, 0)')
                    ]);
            } catch (\Throwable $e) {}
            echo "✓ Table app_program_enquiries verified and missing columns migrated.<br>";
        }

        // 2. app_program_premuim
        if (!Schema::hasTable('app_program_premuim')) {
            Schema::create('app_program_premuim', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('affiliate_id')->default(1487);
                $table->string('plan_name')->nullable();
                $table->string('package')->default('Premium');
                $table->string('expiry')->nullable();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->string('status')->default('ACTIVE');
                $table->timestamps();
            });
            DB::table('app_program_premuim')->insert([
                'affiliate_id' => 1487,
                'plan_name' => 'Premium',
                'package' => 'Premium',
                'expiry' => date('Y-m-d', strtotime('+1 year')),
                'status' => 'ACTIVE',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            echo "<div class='success'>✓ Created & configured app_program_premuim</div><br>";
        } else {
            if (!Schema::hasColumn('app_program_premuim', 'expiry')) {
                Schema::table('app_program_premuim', function (Blueprint $table) {
                    $table->string('expiry')->nullable();
                });
            }
            if (!Schema::hasColumn('app_program_premuim', 'package')) {
                Schema::table('app_program_premuim', function (Blueprint $table) {
                    $table->string('package')->default('Premium');
                });
            }
            DB::table('app_program_premuim')->where('affiliate_id', 1487)->orWhereNull('expiry')->update([
                'package' => 'Premium',
                'expiry' => date('Y-m-d', strtotime('+1 year'))
            ]);
            echo "✓ Table app_program_premuim verified with expiry & package columns.<br>";
        }

        // 3. app_program_sidebar
        if (!Schema::hasTable('app_program_sidebar')) {
            Schema::create('app_program_sidebar', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('affiliate_id')->default(1487);
                $table->text('sidebar_data')->nullable();
                $table->timestamps();
            });
            echo "<div class='success'>✓ Created table app_program_sidebar</div><br>";
        }

        // 4. app_program_trails
        if (!Schema::hasTable('app_program_trails')) {
            Schema::create('app_program_trails', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('affiliate_id')->default(1487);
                $table->string('trail_status')->default('0');
                $table->timestamps();
            });
            echo "<div class='success'>✓ Created table app_program_trails</div><br>";
        }

        // 5. affiliate_zoom_setting
        if (!Schema::hasTable('affiliate_zoom_setting')) {
            Schema::create('affiliate_zoom_setting', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('affiliate_id')->default(1487);
                $table->string('api_key')->nullable();
                $table->string('api_secret')->nullable();
                $table->timestamps();
            });
            echo "<div class='success'>✓ Created table affiliate_zoom_setting</div><br>";
        }

        // 6. app_program_affiliate_fee
        if (!Schema::hasTable('app_program_affiliate_fee')) {
            Schema::create('app_program_affiliate_fee', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('affiliate_id')->default(1487);
                $table->bigInteger('student_id')->unsigned()->nullable();
                $table->decimal('submited_fee', 10, 2)->default(0);
                $table->string('paid_status', 50)->default('Paid');
                $table->timestamps();
            });
            echo "<div class='success'>✓ Created table app_program_affiliate_fee</div><br>";
        }

        // 7. app_program_admin_teacher
        if (!Schema::hasTable('app_program_admin_teacher')) {
            Schema::create('app_program_admin_teacher', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('affiliate_id')->default(1487);
                $table->string('name')->nullable();
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->timestamps();
            });
            echo "<div class='success'>✓ Created table app_program_admin_teacher</div><br>";
        }

        // 8. affiliate_visitors
        if (!Schema::hasTable('affiliate_visitors')) {
            Schema::create('affiliate_visitors', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('affiliate_id')->default(1487);
                $table->string('ip_address')->nullable();
                $table->timestamps();
            });
            echo "<div class='success'>✓ Created table affiliate_visitors</div><br>";
        }

        // 9. app_program_present_student
        if (!Schema::hasTable('app_program_present_student')) {
            Schema::create('app_program_present_student', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('affiliate_id')->default(1487);
                $table->bigInteger('student_id')->nullable();
                $table->string('attendance_value', 50)->nullable();
                $table->date('attendance_date')->nullable();
                $table->timestamps();
            });
            echo "<div class='success'>✓ Created table app_program_present_student</div><br>";
        }

        // 10. app_program_present_employee
        if (!Schema::hasTable('app_program_present_employee')) {
            Schema::create('app_program_present_employee', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('affiliate_id')->default(1487);
                $table->string('attendance_value', 50)->nullable();
                $table->date('attendance_date')->nullable();
                $table->timestamps();
            });
            echo "<div class='success'>✓ Created table app_program_present_employee</div><br>";
        }

        // 11. app_program_affiliate_sitesettings
        if (!Schema::hasTable('app_program_affiliate_sitesettings')) {
            Schema::create('app_program_affiliate_sitesettings', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('affiliate_id')->default(1487);
                $table->string('color')->default('#3b1d28');
                $table->string('font_color')->default('#000000');
                $table->timestamps();
            });
            DB::table('app_program_affiliate_sitesettings')->insert([
                'affiliate_id' => 1487,
                'color' => '#3b1d28',
                'font_color' => '#000000',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            echo "<div class='success'>✓ Created table app_program_affiliate_sitesettings</div><br>";
        }

        // 12. app_program_affliliate_course_listing
        if (!Schema::hasTable('app_program_affliliate_course_listing')) {
            Schema::create('app_program_affliliate_course_listing', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('affiliate_id')->default(1487);
                $table->string('course_name')->nullable();
                $table->string('course_slug')->nullable();
                $table->string('course_fee')->nullable();
                $table->string('duration')->nullable();
                $table->text('description')->nullable();
                $table->string('thumbnail')->nullable();
                $table->integer('active')->default(1);
                $table->timestamps();
            });
            echo "<div class='success'>✓ Created table app_program_affliliate_course_listing</div><br>";
        }

        // Insert/Sync real VCEC Computer Institute courses
        try {
            DB::table('app_program_affliliate_course_listing')->truncate();
            DB::table('app_program_affliliate_course_listing')->insert([
                [
                    'affiliate_id' => 1487,
                    'course_name' => 'ADCA (Advanced Diploma in Computer Applications)',
                    'course_slug' => 'adca-advanced-diploma-computer-applications',
                    'course_fee' => '12000',
                    'duration' => '12 Months',
                    'description' => 'Comprehensive 1-year diploma covering Computer Fundamentals, MS Office, Advanced Excel & MIS, Tally Prime with GST, DTP (Photoshop, CorelDraw), HTML & Internet.',
                    'thumbnail' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=600&q=80',
                    'active' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'affiliate_id' => 1487,
                    'course_name' => 'DCA (Diploma in Computer Applications)',
                    'course_slug' => 'dca-diploma-in-computer-applications',
                    'course_fee' => '7500',
                    'duration' => '6 Months',
                    'description' => '6-month job-oriented diploma in Windows OS, MS Word, Excel, PowerPoint, Database Basics, and Financial Accounting with Tally.',
                    'thumbnail' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=600&q=80',
                    'active' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'affiliate_id' => 1487,
                    'course_name' => 'Tally Prime with GST & E-Way Bill (Professional Accounting)',
                    'course_slug' => 'tally-prime-with-gst-accounting',
                    'course_fee' => '5500',
                    'duration' => '3 Months',
                    'description' => 'Practical accounting course with GST return filing, TDS, E-Way bills, payroll management, balance sheets, and real-company ledger auditing.',
                    'thumbnail' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=600&q=80',
                    'active' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'affiliate_id' => 1487,
                    'course_name' => 'Full Stack Web Development (PHP, MySQL & React)',
                    'course_slug' => 'full-stack-web-development',
                    'course_fee' => '18000',
                    'duration' => '6 Months',
                    'description' => 'Master modern frontend & backend technologies: HTML5, CSS3, JavaScript (ES6+), Bootstrap, PHP, MySQL, React.js, and live website hosting.',
                    'thumbnail' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=600&q=80',
                    'active' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'affiliate_id' => 1487,
                    'course_name' => 'Python Programming & Data Analytics',
                    'course_slug' => 'python-programming-data-analytics',
                    'course_fee' => '10500',
                    'duration' => '4 Months',
                    'description' => 'Learn Python programming from scratch to advanced data handling with Pandas, NumPy, Matplotlib, SQL queries, and real-world data visualization.',
                    'thumbnail' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=600&q=80',
                    'active' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'affiliate_id' => 1487,
                    'course_name' => 'Graphic Design Masterclass (Photoshop, Illustrator, CorelDraw)',
                    'course_slug' => 'graphic-design-photoshop-illustrator',
                    'course_fee' => '8500',
                    'duration' => '4 Months',
                    'description' => 'Creative design training for logos, social media banners, marketing brochures, vector graphics, print media, and professional client portfolios.',
                    'thumbnail' => 'https://images.unsplash.com/photo-1626785774573-4b799315345d?auto=format&fit=crop&w=600&q=80',
                    'active' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'affiliate_id' => 1487,
                    'course_name' => 'CCC (Course on Computer Concepts) & Basic Computer',
                    'course_slug' => 'ccc-course-on-computer-concepts',
                    'course_fee' => '3500',
                    'duration' => '3 Months',
                    'description' => 'Government-recognized basic computer certification covering typing speed (Hindi & English), operating systems, email, digital banking, and MS Office.',
                    'thumbnail' => 'https://images.unsplash.com/photo-1587614382346-4ec70e388b28?auto=format&fit=crop&w=600&q=80',
                    'active' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'affiliate_id' => 1487,
                    'course_name' => 'Computer Hardware & Networking / IT Support',
                    'course_slug' => 'computer-hardware-networking',
                    'course_fee' => '9000',
                    'duration' => '6 Months',
                    'description' => 'Hands-on training on computer assembly, OS installation, motherboard diagnostics, LAN cabling, router setup, and IT troubleshooting.',
                    'thumbnail' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&w=600&q=80',
                    'active' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            echo "<div class='success'>✓ Synchronized 8 Computer Institute Courses into database</div><br>";
        } catch (\Exception $e) {
            echo "<div>Notice on courses: " . htmlspecialchars($e->getMessage()) . "</div><br>";
        }

        // 13. Update/Insert VCEC Account & Logo
        if (Schema::hasTable('app_program_affiliate_account')) {
            if (!Schema::hasColumn('app_program_affiliate_account', 'status')) {
                try {
                    Schema::table('app_program_affiliate_account', function (Blueprint $table) {
                        $table->string('status', 20)->default('1');
                    });
                } catch (\Exception $e) {}
            }
            $existing = DB::table('app_program_affiliate_account')->first();
            if ($existing) {
                DB::table('app_program_affiliate_account')
                    ->where('id', $existing->id)
                    ->update([
                        'business_name' => 'VCEC',
                        'url_slug' => 'vcec',
                        'logo' => $vcecLogo,
                        'email' => 'contact@vcec.co.in',
                        'contact' => '9876543210',
                        'business_address' => 'VCEC Campus, Career Education Center',
                        'website_status' => '1',
                        'status' => '1'
                    ]);
                echo "<div class='success'>✓ Updated VCEC Institute Profile & Logo in database!</div><br>";
            } else {
                DB::table('app_program_affiliate_account')->insert([
                    'id' => 1487,
                    'business_name' => 'VCEC',
                    'url_slug' => 'vcec',
                    'logo' => $vcecLogo,
                    'email' => 'contact@vcec.co.in',
                    'contact' => '9876543210',
                    'business_address' => 'VCEC Campus, Career Education Center',
                    'website_status' => '1',
                    'status' => '1',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                echo "<div class='success'>✓ Inserted VCEC Institute Account with Logo into database!</div><br>";
            }
        }

        // 14. Homepage Banner & Header Content
        if (Schema::hasTable('app_program_affiliate_manage_home')) {
            $existing = DB::table('app_program_affiliate_manage_home')->first();
            $homeData = [
                'header_text' => 'Build Your Career & Technical Excellence with VCEC Computer Institute',
                'description' => 'Vidhyarthi Career Education Center (VCEC) is an ISO certified premier computer training institute offering practical, job-oriented diplomas in ADCA, DCA, Tally Prime with GST, Full Stack Web Development, Python Programming, Graphic Design, and CCC with 100% hands-on lab training.'
            ];
            if ($existing) {
                DB::table('app_program_affiliate_manage_home')->where('id', $existing->id)->update($homeData);
            } else {
                $homeData['affiliate_id'] = 1487;
                DB::table('app_program_affiliate_manage_home')->insert($homeData);
            }
            echo "<div class='success'>✓ Configured Homepage Hero Section for VCEC Computer Institute</div><br>";
        }

        // 15. Homepage About Us
        if (Schema::hasTable('app_program_home_aboutus')) {
            $existing = DB::table('app_program_home_aboutus')->first();
            $aboutData = [
                'heading' => 'Empowering Students with Industry-Standard Computer & IT Skills',
                'description' => 'VCEC (Vidhyarthi Career Education Center) is dedicated to delivering excellence in modern computer training. From foundational computer literacy to professional accounting (Tally Prime), graphic designing, and advanced programming, we prepare students for thriving careers in technology and corporate sectors with 100% hands-on practical lab experience.',
                'point1' => '1:1 Computer practical training in air-conditioned modern labs',
                'point2' => 'Government recognized certifications valid for private & government jobs',
                'point3' => 'Dedicated placement assistance, resume building, and live projects'
            ];
            if ($existing) {
                DB::table('app_program_home_aboutus')->where('id', $existing->id)->update($aboutData);
            } else {
                $aboutData['affiliate_id'] = 1487;
                DB::table('app_program_home_aboutus')->insert($aboutData);
            }
            echo "<div class='success'>✓ Configured Homepage About Us for VCEC Computer Institute</div><br>";
        }

        // 16. Homepage Counters
        if (Schema::hasTable('app_program_home_datacounter')) {
            $existing = DB::table('app_program_home_datacounter')->first();
            $counterData = [
                'heading1' => 'Students Certified', 'counter1' => '2500+', 'description1' => 'Trained in professional computer & IT programs',
                'heading2' => 'Computer Courses', 'counter2' => '15+', 'description2' => 'Industry-curated diploma and certificate courses',
                'heading3' => 'Job Placement Rate', 'counter3' => '95%', 'description3' => 'Placed in IT firms, corporate offices & accounting roles',
                'heading4' => 'Student Rating', 'counter4' => '4.9/5', 'description4' => 'Rated by our alumni and student community'
            ];
            if ($existing) {
                DB::table('app_program_home_datacounter')->where('id', $existing->id)->update($counterData);
            } else {
                $counterData['affiliate_id'] = 1487;
                DB::table('app_program_home_datacounter')->insert($counterData);
            }
            echo "<div class='success'>✓ Configured Real VCEC Counters & Stats</div><br>";
        }

        // 17. Homepage Why Choose Us
        if (Schema::hasTable('app_program_home_chooseus')) {
            $existing = DB::table('app_program_home_chooseus')->first();
            $chooseData = [
                'heading1' => '1:1 Computer Lab Practical', 'description1' => 'Individual modern computer setup for every student with high-speed internet and latest software tools.',
                'heading2' => 'Industry-Recognized Certification', 'description2' => 'ISO certified diplomas and certificates recognized for government examinations, private sector jobs, and MNCs.',
                'heading3' => 'Job Placement & Interview Support', 'description3' => 'Dedicated career guidance, resume building, mock interviews, and direct placement support for corporate roles.'
            ];
            if ($existing) {
                DB::table('app_program_home_chooseus')->where('id', $existing->id)->update($chooseData);
            } else {
                $chooseData['affiliate_id'] = 1487;
                DB::table('app_program_home_chooseus')->insert($chooseData);
            }
            echo "<div class='success'>✓ Configured Why Choose VCEC Computer Institute</div><br>";
        }

        // 18. Homepage Mission
        if (Schema::hasTable('app_program_home_mission')) {
            $existing = DB::table('app_program_home_mission')->first();
            $missionData = [
                'description' => 'Our mission at VCEC is to provide high-quality, practical computer education with personalized mentoring, modern lab facilities, and government-recognized certifications that empower every student to achieve professional career success.'
            ];
            if ($existing) {
                DB::table('app_program_home_mission')->where('id', $existing->id)->update($missionData);
            } else {
                $missionData['affiliate_id'] = 1487;
                DB::table('app_program_home_mission')->insert($missionData);
            }
            echo "<div class='success'>✓ Configured VCEC Computer Institute Mission</div><br>";
        }


        // ==========================================
        // ALL ADMIN PANEL MODULE TABLES
        // ==========================================

        $adminTables = [
            'app_program_enquiry_source' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('source')->nullable();
                $t->string('parcel_type')->nullable();
                $t->date('date')->nullable();
                $t->timestamps();
            },
            'app_program_enquiry_reason' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('reason')->nullable();
                $t->string('parcel_type')->nullable();
                $t->date('date')->nullable();
                $t->timestamps();
            },
            'app_program_student_location' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('location_name')->nullable();
                $t->timestamps();
            },
            'app_program_enquiry_transfer' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('transfer')->nullable();
                $t->timestamps();
            },
            'admission_form_field' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('field_name')->nullable();
                $t->string('field_type')->nullable();
                $t->integer('is_required')->default(0);
                $t->integer('status')->default(1);
                $t->timestamps();
            },
            'admission_form_field_values' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->bigInteger('enquiry_id')->nullable();
                $t->bigInteger('field_id')->nullable();
                $t->text('field_value')->nullable();
                $t->timestamps();
            },
            'affiliate_admission_logs' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->bigInteger('student_id')->nullable();
                $t->string('action')->nullable();
                $t->text('note')->nullable();
                $t->timestamps();
            },
            'app_program_student_class' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('class_name')->nullable();
                $t->text('description')->nullable();
                $t->string('status', 20)->default('1');
                $t->timestamps();
            },
            'app_program_student_section' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('class_id')->nullable();
                $t->string('category')->nullable();
                $t->string('section_name')->nullable();
                $t->string('status', 20)->default('1');
                $t->timestamps();
            },
            'app_program_student_session' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('session_name')->nullable();
                $t->integer('is_active')->default(1);
                $t->string('status', 20)->default('1');
                $t->timestamps();
            },
            'app_program_batches' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('branch_id')->nullable();
                $t->integer('module_id')->nullable();
                $t->integer('teacher_id')->nullable();
                $t->string('batch_name')->nullable();
                $t->string('start_time')->nullable();
                $t->string('end_time')->nullable();
                $t->string('status', 20)->default('1');
                $t->timestamps();
            },
            'batches' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('batch_name')->nullable();
                $t->integer('class_id')->nullable();
                $t->integer('section_id')->nullable();
                $t->string('start_time')->nullable();
                $t->string('end_time')->nullable();
                $t->string('status', 20)->default('1');
                $t->timestamps();
            },
            'student_batches' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('batch_id')->nullable();
                $t->integer('student_id')->nullable();
                $t->timestamps();
            },
            'batch_assigned_student' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('batch_id')->nullable();
                $t->integer('student_id')->nullable();
                $t->timestamps();
            },
            'affiliate_batch_assign_students' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('batch_id')->nullable();
                $t->integer('student_id')->nullable();
                $t->timestamps();
            },
            'affiliate_batch_class_suspend' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('batch_id')->nullable();
                $t->date('suspend_date')->nullable();
                $t->text('reason')->nullable();
                $t->timestamps();
            },
            'app_program_batch_attendance' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('batch_id')->nullable();
                $t->integer('student_id')->nullable();
                $t->date('attendance_date')->nullable();
                $t->string('attendance_status')->default('Present');
                $t->timestamps();
            },
            'app_program_students' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('admission_no')->nullable();
                $t->string('roll_no')->nullable();
                $t->string('name')->nullable();
                $t->string('l_name')->nullable();
                $t->string('email')->nullable();
                $t->string('phone')->nullable();
                $t->string('gender')->nullable();
                $t->date('dob')->nullable();
                $t->integer('class_id')->nullable();
                $t->integer('section_id')->nullable();
                $t->integer('session_id')->nullable();
                $t->text('address')->nullable();
                $t->string('photo')->nullable();
                $t->string('status')->default('Active');
                $t->integer('delete_status')->default(0);
                $t->timestamps();
            },
            'app_program_student_doc' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('student_id')->nullable();
                $t->string('title')->nullable();
                $t->string('doc_path')->nullable();
                $t->timestamps();
            },
            'app_program_affiliate_student_category' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('category')->nullable();
                $t->timestamps();
            },
            'app_program_student_subject' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('subject_name')->nullable();
                $t->string('subject_code')->nullable();
                $t->string('subject_type')->nullable();
                $t->timestamps();
            },
            'app_program_student_subject_module' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('subject_id')->nullable();
                $t->string('module_name')->nullable();
                $t->timestamps();
            },
            'app_program_exam_group' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('name')->nullable();
                $t->string('exam_type')->nullable();
                $t->text('description')->nullable();
                $t->timestamps();
            },
            'app_program_exam_schedule' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('exam_group_id')->nullable();
                $t->string('exam_name')->nullable();
                $t->date('exam_date')->nullable();
                $t->timestamps();
            },
            'app_program_student_marks' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('student_id')->nullable();
                $t->integer('exam_id')->nullable();
                $t->decimal('marks', 10, 2)->default(0);
                $t->decimal('total_marks', 10, 2)->default(100);
                $t->date('exam_date')->nullable();
                $t->timestamps();
            },
            'affiliate_offline_student_marks' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('student_id')->nullable();
                $t->integer('class_id')->nullable();
                $t->integer('exam_id')->nullable();
                $t->text('marks_data')->nullable();
                $t->timestamps();
            },
            'app_program_fee_group' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('name')->nullable();
                $t->text('description')->nullable();
                $t->timestamps();
            },
            'app_program_fee_type' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('fee_type')->nullable();
                $t->text('description')->nullable();
                $t->timestamps();
            },
            'app_program_fee_master' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('fee_group_id')->nullable();
                $t->integer('fee_type_id')->nullable();
                $t->decimal('amount', 10, 2)->default(0);
                $t->date('due_date')->nullable();
                $t->decimal('fine_amount', 10, 2)->default(0);
                $t->timestamps();
            },
            'app_program_fee_discount' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('name')->nullable();
                $t->string('code')->nullable();
                $t->decimal('amount', 10, 2)->default(0);
                $t->text('description')->nullable();
                $t->timestamps();
            },
            'app_program_expense_head' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('name')->nullable();
                $t->text('description')->nullable();
                $t->timestamps();
            },
            'app_program_expenses' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('expense_head_id')->nullable();
                $t->string('name')->nullable();
                $t->string('invoice_no')->nullable();
                $t->date('date')->nullable();
                $t->decimal('amount', 10, 2)->default(0);
                $t->text('description')->nullable();
                $t->string('document')->nullable();
                $t->timestamps();
            },
            'app_program_income_head' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('name')->nullable();
                $t->text('description')->nullable();
                $t->timestamps();
            },
            'app_program_incomes' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('income_head_id')->nullable();
                $t->string('name')->nullable();
                $t->string('invoice_no')->nullable();
                $t->date('date')->nullable();
                $t->decimal('amount', 10, 2)->default(0);
                $t->text('description')->nullable();
                $t->string('document')->nullable();
                $t->timestamps();
            },
            'app_program_affiliate_employee' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('staff_id')->nullable();
                $t->string('name')->nullable();
                $t->string('email')->nullable();
                $t->string('phone')->nullable();
                $t->string('department')->nullable();
                $t->string('designation')->nullable();
                $t->decimal('salary', 10, 2)->default(0);
                $t->date('date_of_joining')->nullable();
                $t->string('status')->default('Active');
                $t->timestamps();
            },
            'app_program_department' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('name')->nullable();
                $t->timestamps();
            },
            'app_program_designation' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('name')->nullable();
                $t->timestamps();
            },
            'app_program_payslip' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('staff_id')->nullable();
                $t->string('month')->nullable();
                $t->string('year')->nullable();
                $t->decimal('basic_salary', 10, 2)->default(0);
                $t->decimal('net_salary', 10, 2)->default(0);
                $t->string('status')->default('Paid');
                $t->date('payment_date')->nullable();
                $t->timestamps();
            },
            'app_program_leave_type' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('type')->nullable();
                $t->integer('days')->default(0);
                $t->timestamps();
            },
            'app_program_leave_request' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('staff_id')->nullable();
                $t->integer('leave_type_id')->nullable();
                $t->date('from_date')->nullable();
                $t->date('to_date')->nullable();
                $t->text('reason')->nullable();
                $t->string('status')->default('Pending');
                $t->timestamps();
            },
            'app_program_student_leave_request' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('student_id')->nullable();
                $t->date('from_date')->nullable();
                $t->date('to_date')->nullable();
                $t->text('reason')->nullable();
                $t->string('status')->default('Pending');
                $t->timestamps();
            },
            'app_program_affiliate_student_certificate' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('certificate_name')->nullable();
                $t->text('header_left')->nullable();
                $t->text('header_center')->nullable();
                $t->text('header_right')->nullable();
                $t->text('body_text')->nullable();
                $t->text('footer_left')->nullable();
                $t->text('footer_center')->nullable();
                $t->text('footer_right')->nullable();
                $t->string('background_image')->nullable();
                $t->timestamps();
            },
            'app_program_affiliate_bonafide_certificate' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('certificate_name')->nullable();
                $t->string('title')->nullable();
                $t->text('body')->nullable();
                $t->timestamps();
            },
            'app_program_affiliate_student_idcard' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('title')->nullable();
                $t->string('header_color')->nullable();
                $t->string('logo')->nullable();
                $t->string('sign')->nullable();
                $t->timestamps();
            },
            'app_program_staff_idcard' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('title')->nullable();
                $t->string('header_color')->nullable();
                $t->string('logo')->nullable();
                $t->string('sign')->nullable();
                $t->timestamps();
            },
            'app_program_marksheet_design' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('template_name')->nullable();
                $t->text('content')->nullable();
                $t->timestamps();
            },
            'partner_marksheet_formats' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('format_name')->nullable();
                $t->text('format_data')->nullable();
                $t->timestamps();
            },
            'app_program_admit_design' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('template_name')->nullable();
                $t->text('content')->nullable();
                $t->timestamps();
            },
            'affiliate_announcement' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('title')->nullable();
                $t->text('notice')->nullable();
                $t->date('date')->nullable();
                $t->integer('dashboard')->default(1);
                $t->timestamps();
            },
            'affiliate_holidays' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('holiday_name')->nullable();
                $t->date('start_date')->nullable();
                $t->date('end_date')->nullable();
                $t->integer('class_id')->nullable();
                $t->text('description')->nullable();
                $t->timestamps();
            },
            'app_program_sms_template' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('title')->nullable();
                $t->text('message')->nullable();
                $t->timestamps();
            },
            'app_program_email_template' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('title')->nullable();
                $t->string('subject')->nullable();
                $t->text('message')->nullable();
                $t->timestamps();
            },
            'app_program_affiliate_calls' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('name')->nullable();
                $t->string('phone')->nullable();
                $t->date('date')->nullable();
                $t->string('call_type')->nullable();
                $t->string('standard')->nullable();
                $t->string('section')->nullable();
                $t->text('description')->nullable();
                $t->date('next_follow_up_date')->nullable();
                $t->timestamps();
            },
            'app_program_affiliate_postal' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('name')->nullable();
                $t->string('phone')->nullable();
                $t->string('from_title')->nullable();
                $t->string('to_title')->nullable();
                $t->string('reference_no')->nullable();
                $t->text('address')->nullable();
                $t->text('note')->nullable();
                $t->date('date')->nullable();
                $t->string('parcel_type')->nullable();
                $t->timestamps();
            },
            'app_program_affiliate_complain' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('name')->nullable();
                $t->string('phone')->nullable();
                $t->string('complain_by')->nullable();
                $t->string('complain_type')->nullable();
                $t->string('source')->nullable();
                $t->date('date')->nullable();
                $t->text('description')->nullable();
                $t->text('action_taken')->nullable();
                $t->string('status')->default('Pending');
                $t->timestamps();
            },
            'app_program_affiliate_visitors' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('visitor_name')->nullable();
                $t->string('phone')->nullable();
                $t->string('purpose')->nullable();
                $t->date('date')->nullable();
                $t->string('in_time')->nullable();
                $t->string('out_time')->nullable();
                $t->text('note')->nullable();
                $t->timestamps();
            },
            'app_program_books' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('book_title')->nullable();
                $t->string('book_no')->nullable();
                $t->string('isbn_no')->nullable();
                $t->string('publisher')->nullable();
                $t->string('author')->nullable();
                $t->string('subject')->nullable();
                $t->string('rack_no')->nullable();
                $t->integer('qty')->default(0);
                $t->decimal('perunitcost', 10, 2)->default(0);
                $t->date('postdate')->nullable();
                $t->text('description')->nullable();
                $t->timestamps();
            },
            'app_program_books_stock' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->bigInteger('book_id')->nullable();
                $t->integer('qty')->default(0);
                $t->timestamps();
            },
            'app_program_issued_books' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->bigInteger('book_id')->nullable();
                $t->bigInteger('member_id')->nullable();
                $t->date('issue_date')->nullable();
                $t->date('return_date')->nullable();
                $t->integer('is_returned')->default(0);
                $t->timestamps();
            },
            'app_program_library_logs' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->bigInteger('book_id')->nullable();
                $t->bigInteger('member_id')->nullable();
                $t->text('log_text')->nullable();
                $t->timestamps();
            },
            'inventory_categories' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('item_category')->nullable();
                $t->text('description')->nullable();
                $t->timestamps();
            },
            'app_program_inventory' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('item_name')->nullable();
                $t->integer('item_category_id')->nullable();
                $t->text('description')->nullable();
                $t->integer('quantity')->default(0);
                $t->date('date')->nullable();
                $t->timestamps();
            },
            'inventory_issued_to' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->bigInteger('item_id')->nullable();
                $t->string('issued_to')->nullable();
                $t->integer('quantity')->default(0);
                $t->date('issue_date')->nullable();
                $t->date('return_date')->nullable();
                $t->timestamps();
            },
            'app_program_class_room' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('room_no')->nullable();
                $t->integer('capacity')->default(0);
                $t->text('description')->nullable();
                $t->timestamps();
            },
            'timetables' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('class_id')->nullable();
                $t->integer('section_id')->nullable();
                $t->integer('subject_id')->nullable();
                $t->integer('teacher_id')->nullable();
                $t->string('day')->nullable();
                $t->string('start_time')->nullable();
                $t->string('end_time')->nullable();
                $t->string('room_no')->nullable();
                $t->timestamps();
            },
            'app_program_online_exam' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('exam_title')->nullable();
                $t->date('date_from')->nullable();
                $t->date('date_to')->nullable();
                $t->integer('duration')->default(60);
                $t->decimal('passing_percentage', 5, 2)->default(40);
                $t->text('description')->nullable();
                $t->integer('is_active')->default(1);
                $t->timestamps();
            },
            'app_program_quiz_question' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->integer('exam_id')->nullable();
                $t->text('question')->nullable();
                $t->text('opt_a')->nullable();
                $t->text('opt_b')->nullable();
                $t->text('opt_c')->nullable();
                $t->text('opt_d')->nullable();
                $t->string('correct_opt')->nullable();
                $t->decimal('marks', 5, 2)->default(1);
                $t->timestamps();
            },
            'app_program_newsletter' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('email')->nullable();
                $t->timestamps();
            },
            'app_program_adv_banner' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('image')->nullable();
                $t->string('url')->nullable();
                $t->integer('status')->default(1);
                $t->timestamps();
            },
            'app_program_center' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('center_name')->nullable();
                $t->text('address')->nullable();
                $t->string('contact')->nullable();
                $t->string('email')->nullable();
                $t->timestamps();
            },
            'app_program_noticeboard' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->text('notice')->nullable();
                $t->date('expiry_date')->nullable();
                $t->timestamps();
            },
            'app_program_home_banner' => function(Blueprint $t) {
                $t->bigIncrements('id');
                $t->integer('affiliate_id')->default(1487);
                $t->string('banner1')->nullable();
                $t->string('url1')->nullable();
                $t->string('banner2')->nullable();
                $t->string('url2')->nullable();
                $t->string('banner3')->nullable();
                $t->string('url3')->nullable();
                $t->timestamps();
            },
        ];

        foreach ($adminTables as $tableName => $schemaCallback) {
            if (!Schema::hasTable($tableName)) {
                try {
                    Schema::create($tableName, $schemaCallback);
                    echo "<div class='success'>✓ Created admin module table: <code>{$tableName}</code></div><br>";
                } catch (\Exception $e) {
                    echo "<div style='color:orange;'>Notice on {$tableName}: " . htmlspecialchars($e->getMessage()) . "</div><br>";
                }
            }
        }

        // Ensure admission_form_field has required columns
        if (Schema::hasTable('admission_form_field')) {
            if (!Schema::hasColumn('admission_form_field', 'field_status')) {
                Schema::table('admission_form_field', function (Blueprint $table) {
                    $table->integer('field_status')->default(1);
                });
            }
            if (!Schema::hasColumn('admission_form_field', 'status')) {
                Schema::table('admission_form_field', function (Blueprint $table) {
                    $table->integer('status')->default(1);
                });
            }
        }

        // Seed default student setup data if empty
        try {
            if (Schema::hasTable('app_program_student_class') && DB::table('app_program_student_class')->count() == 0) {
                DB::table('app_program_student_class')->insert([
                    ['affiliate_id' => 1487, 'class_name' => 'ADCA (1 Year Diploma)', 'status' => '1', 'created_at' => now(), 'updated_at' => now()],
                    ['affiliate_id' => 1487, 'class_name' => 'DCA (6 Months Diploma)', 'status' => '1', 'created_at' => now(), 'updated_at' => now()],
                    ['affiliate_id' => 1487, 'class_name' => 'Tally Prime with GST', 'status' => '1', 'created_at' => now(), 'updated_at' => now()],
                    ['affiliate_id' => 1487, 'class_name' => 'Full Stack Web Development', 'status' => '1', 'created_at' => now(), 'updated_at' => now()],
                    ['affiliate_id' => 1487, 'class_name' => 'CCC / Basic Computer', 'status' => '1', 'created_at' => now(), 'updated_at' => now()],
                ]);
                echo "<div class='success'>✓ Seeded default VCEC Classes</div><br>";
            }

            if (Schema::hasTable('app_program_student_section') && DB::table('app_program_student_section')->count() == 0) {
                DB::table('app_program_student_section')->insert([
                    ['affiliate_id' => 1487, 'section_name' => 'Batch A (Morning 08:00 AM)', 'status' => '1', 'created_at' => now(), 'updated_at' => now()],
                    ['affiliate_id' => 1487, 'section_name' => 'Batch B (Morning 10:00 AM)', 'status' => '1', 'created_at' => now(), 'updated_at' => now()],
                    ['affiliate_id' => 1487, 'section_name' => 'Batch C (Afternoon 02:00 PM)', 'status' => '1', 'created_at' => now(), 'updated_at' => now()],
                    ['affiliate_id' => 1487, 'section_name' => 'Batch D (Evening 05:00 PM)', 'status' => '1', 'created_at' => now(), 'updated_at' => now()],
                ]);
                echo "<div class='success'>✓ Seeded default VCEC Sections</div><br>";
            }

            if (Schema::hasTable('app_program_student_session') && DB::table('app_program_student_session')->count() == 0) {
                DB::table('app_program_student_session')->insert([
                    ['affiliate_id' => 1487, 'session_name' => '2026-2027', 'is_active' => 1, 'status' => '1', 'created_at' => now(), 'updated_at' => now()],
                    ['affiliate_id' => 1487, 'session_name' => '2025-2026', 'is_active' => 0, 'status' => '1', 'created_at' => now(), 'updated_at' => now()],
                ]);
                echo "<div class='success'>✓ Seeded default VCEC Sessions</div><br>";
            }

            if (Schema::hasTable('app_program_student_location') && DB::table('app_program_student_location')->count() == 0) {
                DB::table('app_program_student_location')->insert([
                    ['affiliate_id' => 1487, 'location_name' => 'Main Lab - Hall 1', 'status' => '1', 'created_at' => now(), 'updated_at' => now()],
                    ['affiliate_id' => 1487, 'location_name' => 'Programming Lab - Hall 2', 'status' => '1', 'created_at' => now(), 'updated_at' => now()],
                ]);
                echo "<div class='success'>✓ Seeded default VCEC Locations</div><br>";
            }

            if (Schema::hasTable('app_program_affiliate_student_category') && DB::table('app_program_affiliate_student_category')->count() == 0) {
                DB::table('app_program_affiliate_student_category')->insert([
                    ['affiliate_id' => 1487, 'category' => 'General', 'created_at' => now(), 'updated_at' => now()],
                    ['affiliate_id' => 1487, 'category' => 'OBC', 'created_at' => now(), 'updated_at' => now()],
                    ['affiliate_id' => 1487, 'category' => 'SC/ST', 'created_at' => now(), 'updated_at' => now()],
                    ['affiliate_id' => 1487, 'category' => 'EWS', 'created_at' => now(), 'updated_at' => now()],
                ]);
                echo "<div class='success'>✓ Seeded default Student Categories</div><br>";
            }

            if (Schema::hasTable('app_program_enquiry_transfer') && DB::table('app_program_enquiry_transfer')->count() == 0) {
                DB::table('app_program_enquiry_transfer')->insert([
                    ['affiliate_id' => 1487, 'transfer_name' => 'Internal Transfer', 'created_at' => now(), 'updated_at' => now()],
                    ['affiliate_id' => 1487, 'transfer_name' => 'Branch Transfer', 'created_at' => now(), 'updated_at' => now()],
                ]);
                echo "<div class='success'>✓ Seeded default Transfer Types</div><br>";
            }
        } catch (\Throwable $e) {
            // ignore
        }

        // Update Affiliate Account Branding to VCEC
        if (Schema::hasTable('app_program_affiliate_account')) {
            $acc = DB::table('app_program_affiliate_account')->first();
            if ($acc) {
                $upData = [];
                if (Schema::hasColumn('app_program_affiliate_account', 'business_name')) $upData['business_name'] = 'VCEC';
                if (Schema::hasColumn('app_program_affiliate_account', 'name')) $upData['name'] = 'VCEC';
                if (Schema::hasColumn('app_program_affiliate_account', 'tagline')) $upData['tagline'] = 'ISO Certified Computer Training Institute';
                if (Schema::hasColumn('app_program_affiliate_account', 'logo')) $upData['logo'] = $vcecLogo;
                if (!empty($upData)) {
                    DB::table('app_program_affiliate_account')->where('id', $acc->id)->update($upData);
                    echo "<div class='success'>✓ Updated Affiliate Account Branding to VCEC</div><br>";
                }
            }
        }

        // Update Home Branding to VCEC
        if (Schema::hasTable('app_program_affiliate_manage_home')) {
            $mh = DB::table('app_program_affiliate_manage_home')->first();
            if ($mh) {
                $mhData = [];
                if (Schema::hasColumn('app_program_affiliate_manage_home', 'title')) $mhData['title'] = 'VCEC - Vidhyarthi Career Education Center';
                if (Schema::hasColumn('app_program_affiliate_manage_home', 'tagline')) $mhData['tagline'] = 'ISO Certified Computer Training Institute';
                if (Schema::hasColumn('app_program_affiliate_manage_home', 'logo')) $mhData['logo'] = $vcecLogo;
                if (Schema::hasColumn('app_program_affiliate_manage_home', 'banner')) $mhData['banner'] = $vcecLogo;
                if (!empty($mhData)) {
                    DB::table('app_program_affiliate_manage_home')->where('id', $mh->id)->update($mhData);
                    echo "<div class='success'>✓ Updated Home Branding to VCEC</div><br>";
                }
            }
        }

        // 19. Meta Settings
        if (!Schema::hasTable('app_program_meta_settings')) {
            Schema::create('app_program_meta_settings', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('affiliate_id')->default(1487);
                $table->string('title_home')->nullable();
                $table->text('description_home')->nullable();
                $table->integer('indexing_home')->default(1);
                $table->string('title_course')->nullable();
                $table->text('description_course')->nullable();
                $table->integer('indexing_course')->default(1);
                $table->string('title_about')->nullable();
                $table->text('description_about')->nullable();
                $table->integer('indexing_about')->default(1);
                $table->string('title_blog')->nullable();
                $table->text('description_blog')->nullable();
                $table->integer('indexing_blog')->default(1);
                $table->string('title_faq')->nullable();
                $table->text('description_faq')->nullable();
                $table->integer('indexing_faq')->default(1);
                $table->string('title_gallery')->nullable();
                $table->text('description_gallery')->nullable();
                $table->integer('indexing_gallery')->default(1);
                $table->string('title_contact')->nullable();
                $table->text('description_contact')->nullable();
                $table->integer('indexing_contact')->default(1);
                $table->string('title_certificate')->nullable();
                $table->text('description_certificate')->nullable();
                $table->integer('indexing_certificate')->default(1);
                $table->timestamps();
            });
            echo "<div class='success'>✓ Created table app_program_meta_settings</div><br>";
        }

        $metaData = [
            'title_home' => 'VCEC | Vidhyarthi Career Education Center - Computer Institute',
            'description_home' => 'VCEC is an ISO certified computer training institute offering ADCA, DCA, Tally Prime with GST, Web Development, Python, and CCC with 100% hands-on lab training.',
            'title_about' => 'About Us | VCEC Computer Institute',
            'description_about' => 'About VCEC (Vidhyarthi Career Education Center) - ISO certified premier computer training institute.',
            'title_course' => 'Computer Courses | VCEC',
            'description_course' => 'Explore professional computer courses at VCEC: ADCA, DCA, Tally Prime with GST, Full Stack Web Development, Python, Graphic Design, CCC.',
            'title_faq' => 'FAQ | VCEC Computer Institute',
            'description_faq' => 'Frequently asked questions about VCEC computer courses, diploma validity, and admissions.',
            'title_blog' => 'Computer Education & Career Blog | VCEC',
            'description_blog' => 'Read latest articles on ADCA diploma, Tally Prime accounting jobs, web development careers, and typing speed tips.',
            'title_contact' => 'Contact Us | VCEC Computer Institute',
            'description_contact' => 'Contact Vidhyarthi Career Education Center for admissions, computer courses, and lab visits.',
            'title_gallery' => 'Campus & Lab Gallery | VCEC Computer Institute',
            'description_gallery' => 'Explore modern computer labs, classrooms, student projects, and events at VCEC.',
            'title_certificate' => 'Verify Certificate | VCEC Computer Institute',
            'description_certificate' => 'Verify authentic ISO certified diplomas and certificates issued by VCEC.',
            'affiliate_id' => 1487
        ];
        $existingMeta = DB::table('app_program_meta_settings')->first();
        if ($existingMeta) {
            DB::table('app_program_meta_settings')->where('id', $existingMeta->id)->update($metaData);
        } else {
            DB::table('app_program_meta_settings')->insert($metaData);
        }
        echo "<div class='success'>✓ Configured VCEC Meta Settings & Titles</div><br>";

        // Ensure valid APP_KEY in .env
        $envFile = __DIR__ . '/.env';
        if (file_exists($envFile)) {
            $envContent = file_get_contents($envFile);
            if (!preg_match('/^APP_KEY=(.+)$/m', $envContent, $matches) || empty(trim($matches[1]))) {
                $newKey = 'base64:' . base64_encode(random_bytes(32));
                if (preg_match('/^APP_KEY=.*$/m', $envContent)) {
                    $envContent = preg_replace('/^APP_KEY=.*$/m', 'APP_KEY=' . $newKey, $envContent);
                } else {
                    $envContent = "APP_KEY=" . $newKey . "\n" . $envContent;
                }
                file_put_contents($envFile, $envContent);
                echo "<div class='success'>✓ Configured missing APP_KEY in .env</div><br>";
            }
        }

        // Clear compiled blade views
        $viewsCacheDir = __DIR__ . '/storage/framework/views';
        $clearedViews = 0;
        if (is_dir($viewsCacheDir)) {
            foreach (glob($viewsCacheDir . '/*.php') as $cachedFile) {
                if (is_file($cachedFile)) {
                    @unlink($cachedFile);
                    $clearedViews++;
                }
            }
        }
        echo "<div class='success'>✓ Cleared {$clearedViews} cached blade templates</div><br>";

        // Clear config & route caches
        foreach ([__DIR__ . '/bootstrap/cache/config.php', __DIR__ . '/bootstrap/cache/routes-v7.php', __DIR__ . '/bootstrap/cache/packages.php', __DIR__ . '/bootstrap/cache/services.php'] as $cFile) {
            if (file_exists($cFile)) {
                @unlink($cFile);
            }
        }

        echo "<hr><h2 style='color:#155724;'>✓ Setup Complete! All Dummy Content Removed & VCEC Configured!</h2>";
        echo "<p><a href='/' style='background:#3b1d28;color:#fff;padding:10px 18px;border-radius:4px;display:inline-block;margin-right:10px;'>View VCEC Website</a> <a href='/admin' style='background:#007bff;color:#fff;padding:10px 18px;border-radius:4px;display:inline-block;'>Open Admin Dashboard</a></p>";
        
        // 21. app_program_branches (Branch Management System)
        if (!Schema::hasTable('app_program_branches')) {
            Schema::create('app_program_branches', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('affiliate_id')->default(1487);
                $table->string('branch_name');
                $table->string('branch_code')->nullable();
                $table->string('contact_person')->nullable();
                $table->string('phone', 50)->nullable();
                $table->string('email')->nullable();
                $table->string('password')->nullable();
                $table->text('address')->nullable();
                $table->string('city', 100)->nullable();
                $table->string('state', 100)->nullable();
                $table->text('permissions')->nullable();
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });
            echo "<div class='success'>✓ Created table app_program_branches</div><br>";

            // Insert sample initial branch if empty
            DB::table('app_program_branches')->insert([
                'affiliate_id'   => 1487,
                'branch_name'    => 'VCEC Main Campus Branch',
                'branch_code'    => 'VCEC-01',
                'contact_person' => 'Branch Coordinator',
                'phone'          => '9876543210',
                'email'          => 'branch1@vcec.co.in',
                'password'       => 'branch123',
                'address'        => 'VCEC City Center Campus',
                'city'           => 'Main City',
                'state'          => 'State',
                'permissions'    => json_encode(['front_office', 'student_admission', 'fee_collection', 'attendance', 'certificates']),
                'status'         => 1,
                'created_at'     => now(),
                'updated_at'     => now()
            ]);
            echo "<div class='success'>✓ Seeded initial branch (email: branch1@vcec.co.in / pass: branch123)</div><br>";
        } else {
            // Ensure all columns exist
            $branchCols = [
                'branch_name'    => 'string',
                'branch_code'    => 'string',
                'contact_person' => 'string',
                'phone'          => 'string',
                'email'          => 'string',
                'password'       => 'string',
                'address'        => 'text',
                'city'           => 'string',
                'state'          => 'string',
                'permissions'    => 'text',
                'status'         => 'tinyInteger',
            ];
            foreach ($branchCols as $col => $type) {
                if (!Schema::hasColumn('app_program_branches', $col)) {
                    Schema::table('app_program_branches', function (Blueprint $table) use ($col, $type) {
                        $table->$type($col)->nullable();
                    });
                }
            }
        }

        // Add branch_id to operational tables for strict data isolation
        $tablesWithBranch = [
            'app_program_enquiries',
            'app_program_affiliate_fee',
            'app_program_present_student',
            'app_program_income',
            'app_program_expense'
        ];
        foreach ($tablesWithBranch as $tName) {
            if (Schema::hasTable($tName) && !Schema::hasColumn($tName, 'branch_id')) {
                try {
                    Schema::table($tName, function (Blueprint $table) {
                        $table->bigInteger('branch_id')->unsigned()->nullable()->default(0)->index();
                    });
                    echo "<div class='success'>✓ Added branch_id to {$tName}</div><br>";
                } catch (\Exception $e) {}
            }
        }

        echo "</div></body></html>";
