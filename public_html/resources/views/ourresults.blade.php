    @extends('layouts.master')

    @section('canonical', url()->current())

    @php
    $businessName = 'VCEC';
    $pageTitle = 'Our Results & Star Performers | VCEC';
    @endphp

    @push('styles')
    <style>
        /* Results Page Hero */
        .results-hero {
            position: relative;
            padding: 56px 0 44px;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #172554 100%);
            color: #ffffff;
            overflow: hidden;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .results-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 80% 20%, rgba(99, 102, 241, 0.25) 0%, transparent 60%),
                        radial-gradient(circle at 10% 80%, rgba(245, 158, 11, 0.15) 0%, transparent 50%);
            pointer-events: none;
        }

        .results-hero-inner {
            position: relative;
            z-index: 1;
            max-width: 860px;
            margin: 0 auto;
            text-align: center;
        }

        .results-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            border-radius: 99px;
            font-size: 12.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            background: rgba(245, 158, 11, 0.18);
            border: 1px solid rgba(245, 158, 11, 0.4);
            color: #fcd34d;
            margin-bottom: 16px;
        }

        .results-title {
            font-size: clamp(30px, 4.5vw, 44px);
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.03em;
            line-height: 1.2;
            margin-bottom: 14px;
        }

        .results-subtitle {
            font-size: clamp(15px, 2vw, 17px);
            color: #cbd5e1;
            line-height: 1.6;
            max-width: 660px;
            margin: 0 auto;
        }

        /* Filter & Controls Bar */
        .results-filter-bar {
            position: sticky;
            top: 72px;
            z-index: 30;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
            padding: 16px 0;
        }

        .filter-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .class-tabs {
            display: flex;
            align-items: center;
            gap: 8px;
            overflow-x: auto;
            padding-bottom: 4px;
            scrollbar-width: thin;
            -webkit-overflow-scrolling: touch;
        }

        .class-tabs::-webkit-scrollbar {
            height: 4px;
        }

        .class-tabs::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 99px;
        }

        .class-tab-btn {
            appearance: none;
            background: #f1f5f9;
            border: 1px solid transparent;
            color: #475569;
            padding: 8px 18px;
            border-radius: 99px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .class-tab-btn:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .class-tab-btn.active {
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        .session-filter-box {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .session-filter-label {
            font-size: 13px;
            font-weight: 700;
            color: #64748b;
            white-space: nowrap;
        }

        .session-select {
            appearance: none;
            background: #ffffff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") no-repeat right 12px center / 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 8px 36px 8px 14px;
            font-size: 13.5px;
            font-weight: 600;
            color: #1e293b;
            cursor: pointer;
            transition: border-color 0.15s ease;
        }

        .session-select:focus {
            outline: none;
            border-color: var(--primary);
        }

        /* Results Showcase Grid */
        .results-section {
            padding: 48px 0 80px;
            background: #f8fafc;
            min-height: 480px;
        }

        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: 26px;
        }

        /* Student Card */
        .student-card {
            position: relative;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 24px 20px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .student-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 32px rgba(15, 23, 42, 0.08);
            border-color: #cbd5e1;
        }

        .student-card-accent {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #4f46e5, #06b6d4, #10b981);
        }

        /* Student Avatar with Medal */
        .student-avatar-shell {
            position: relative;
            width: 106px;
            height: 106px;
            margin-bottom: 16px;
        }

        .student-avatar {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #ffffff;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.12);
            background: #f1f5f9;
        }

        .student-avatar-fallback {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 34px;
            font-weight: 800;
            color: #ffffff;
            background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
            border: 4px solid #ffffff;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.12);
        }

        .medal-icon-badge {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
            display: grid;
            place-items: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.18);
            border: 2px solid #ffffff;
            font-size: 15px;
        }

        /* Student Details */
        .student-name {
            font-size: 19px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 4px;
            letter-spacing: -0.01em;
        }

        .student-exam {
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 14px;
        }

        /* Marks Badge Box */
        .student-marks-box {
            width: 100%;
            padding: 10px 14px;
            border-radius: 12px;
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            border: 1px solid #a7f3d0;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .student-marks-value {
            font-size: 24px;
            font-weight: 900;
            color: #065f46;
            letter-spacing: -0.02em;
            line-height: 1;
        }

        .student-marks-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #047857;
            letter-spacing: 0.05em;
        }

        /* Rank Pill */
        .student-rank-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 99px;
            font-size: 11.5px;
            font-weight: 700;
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
            margin-bottom: 14px;
        }

        /* Tags at bottom */
        .student-meta-tags {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px dashed #e2e8f0;
            width: 100%;
        }

        .class-meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            background: #eef2ff;
            color: #4338ca;
            border: 1px solid #c7d2fe;
        }

        .session-meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            background: #f1f5f9;
            color: #475569;
        }

        /* Empty state */
        .empty-results-box {
            grid-column: 1 / -1;
            text-align: center;
            padding: 70px 20px;
            background: #ffffff;
            border: 2px dashed #cbd5e1;
            border-radius: 18px;
        }

        .empty-results-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #f1f5f9;
            color: #94a3b8;
            display: grid;
            place-items: center;
            font-size: 28px;
            margin: 0 auto 16px;
        }
    </style>
    @endpush

    @section('main-content')

    <!-- Hero Section -->
    <section class="results-hero">
        <div class="site-container results-hero-inner">
            <span class="results-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                Hall of Fame
            </span>
            <h1 class="results-title">Our Academic Achievers & Results</h1>
            <p class="results-subtitle">
                Celebrating the stellar performances, exceptional marks, and hard work of our students. We take immense pride in shaping leaders of tomorrow.
            </p>
        </div>
    </section>

    <!-- Filter Controls -->
    <div class="results-filter-bar">
        <div class="site-container filter-wrapper">
            <!-- Class Standard Tabs -->
            <div class="class-tabs" id="classTabs">
                <button type="button" class="class-tab-btn active" data-class="all">
                    All Classes ({{ $results->count() }})
                </button>
                @foreach($classes as $c)
                    @php
                        $countForClass = $results->where('class', $c)->count();
                    @endphp
                    <button type="button" class="class-tab-btn" data-class="{{ $c }}">
                        {{ $c }} ({{ $countForClass }})
                    </button>
                @endforeach
            </div>

            <!-- Session Filter -->
            <div class="session-filter-box">
                <span class="session-filter-label">Session:</span>
                <select class="session-select" id="sessionFilterSelect">
                    <option value="all">All Sessions</option>
                    @foreach($sessions as $s)
                        <option value="{{ $s }}">{{ $s }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Results Grid Section -->
    <section class="results-section">
        <div class="site-container">
            <div class="results-grid" id="resultsGrid">
                @forelse($results as $student)
                    @php
                        $photoSrc = !empty($student->photo) ? asset($student->photo) : null;
                        $classVal = $student->class ?? 'Class';
                        $sessionVal = $student->session ?? '';
                        $marksVal = $student->marks ?? '';
                        $rankVal = $student->rank ?? '';
                        $sectionVal = $student->section ?? '';
                    @endphp
                    <div class="student-card" 
                        data-class="{{ $classVal }}" 
                        data-session="{{ $sessionVal }}"
                        data-name="{{ strtolower($student->student_name) }}">
                        
                        <div class="student-card-accent"></div>

                        <!-- Avatar -->
                        <div class="student-avatar-shell">
                            @if($photoSrc)
                                <img class="student-avatar" src="{{ $photoSrc }}" alt="{{ $student->student_name }}" loading="lazy" onerror="this.onerror=null;this.src='https://placehold.co/120x120?text=Student';">
                            @else
                                <div class="student-avatar-fallback">
                                    {{ strtoupper(substr($student->student_name, 0, 1)) }}
                                </div>
                            @endif

                            <div class="medal-icon-badge" title="Academic Achiever">
                                ★
                            </div>
                        </div>

                        <!-- Name -->
                        <h3 class="student-name">{{ $student->student_name }}</h3>

                        @if(!empty($student->exam_name))
                            <div class="student-exam">{{ $student->exam_name }}</div>
                        @else
                            <div class="student-exam">Academic Excellence</div>
                        @endif

                        <!-- Marks Highlight -->
                        <div class="student-marks-box">
                            <span class="student-marks-value">{{ $marksVal }}</span>
                            <span class="student-marks-label">Score</span>
                        </div>

                        <!-- Rank if any -->
                        @if(!empty($rankVal))
                            <div class="student-rank-pill">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                                {{ $rankVal }}
                            </div>
                        @endif

                        <!-- Class & Session Tags -->
                        <div class="student-meta-tags">
                            <span class="class-meta-pill">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/>
                                </svg>
                                {{ $classVal }}@if(!empty($sectionVal)) - Sec {{ $sectionVal }}@endif
                            </span>

                            @if(!empty($sessionVal))
                                <span class="session-meta-pill">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/>
                                        <polyline points="12 6 12 12 16 14"/>
                                    </svg>
                                    {{ $sessionVal }}
                                </span>
                            @endif
                        </div>

                    </div>
                @empty
                    <div class="empty-results-box">
                        <div class="empty-results-icon">🎓</div>
                        <h3 style="font-size: 20px; font-weight: 700; color: #0f172a; margin-bottom: 6px;">No Results Published Yet</h3>
                        <p style="color: #64748b; font-size: 14.5px;">Student results will be showcased here once updated from the admin panel.</p>
                    </div>
                @endforelse

                <!-- Dynamic Empty State when filtered to 0 -->
                <div class="empty-results-box" id="noFilterMatchesBox" style="display: none;">
                    <div class="empty-results-icon">🔍</div>
                    <h3 style="font-size: 20px; font-weight: 700; color: #0f172a; margin-bottom: 6px;">No Students Found</h3>
                    <p style="color: #64748b; font-size: 14.5px;">There are no student results matching the selected Class and Session criteria.</p>
                </div>
            </div>
        </div>
    </section>

    @endsection

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var tabBtns = document.querySelectorAll('.class-tab-btn');
            var sessionSelect = document.getElementById('sessionFilterSelect');
            var cards = document.querySelectorAll('.student-card');
            var noMatchesBox = document.getElementById('noFilterMatchesBox');

            var currentClass = 'all';
            var currentSession = 'all';

            function applyFilter() {
                var visibleCount = 0;

                cards.forEach(function (card) {
                    var cardClass = card.getAttribute('data-class');
                    var cardSession = card.getAttribute('data-session');

                    var matchClass = (currentClass === 'all') || (cardClass === currentClass);
                    var matchSession = (currentSession === 'all') || (cardSession === currentSession);

                    if (matchClass && matchSession) {
                        card.style.display = 'flex';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                if (noMatchesBox) {
                    if (visibleCount === 0 && cards.length > 0) {
                        noMatchesBox.style.display = 'block';
                    } else {
                        noMatchesBox.style.display = 'none';
                    }
                }
            }

            // Tab click
            tabBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    tabBtns.forEach(function (b) { b.classList.remove('active'); });
                    this.classList.add('active');
                    currentClass = this.getAttribute('data-class');
                    applyFilter();
                });
            });

            // Session select change
            if (sessionSelect) {
                sessionSelect.addEventListener('change', function () {
                    currentSession = this.value;
                    applyFilter();
                });
            }
        });
    </script>
    @endpush
