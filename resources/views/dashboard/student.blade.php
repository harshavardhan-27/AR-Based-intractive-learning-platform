@extends('layouts.app')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap');
    
    .tab-achievements-container {
        font-family: 'Poppins', sans-serif !important;
    }

    /* Premium Animations & Card Enhancements */
    .tab-content {
        animation: fadeIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .glass-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }
    .panel-card {
        border-radius: 20px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .panel-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }
    .sidebar-link.active {
        background: linear-gradient(135deg, rgba(79, 124, 255, 0.1) 0%, rgba(122, 95, 255, 0.05) 100%);
        border-color: rgba(122, 95, 255, 0.3);
        color: #7A5FFF;
    }
</style>

@php
    // Find active resume course link
    $resumeUrl = route('courses.index');
    $resumeTitle = 'AR Course Catalog';
    if ($recent_activity && $recent_activity->count() > 0) {
        $latest = $recent_activity->first();
        $resumeTitle = $latest->lesson_title;
        if (str_starts_with($latest->lesson_key, 'static-')) {
            $resumeUrl = route('subjects.show', ['subject' => strtolower($latest->subject)]);
        } else {
            // Dynamic course
            if (preg_match('/db-([0-9]+)/', $latest->course_key, $matches)) {
                $courseId = (int)$matches[1];
                $dbCourse = \App\Models\Course::find($courseId);
                if ($dbCourse) {
                    $resumeUrl = route('courses.show', ['course' => $dbCourse->slug]);
                }
            }
        }
    }
@endphp

<div class="grid gap-8 lg:grid-cols-[0.8fr_2fr] items-start w-full">
    <!-- Sidebar Partial -->
    @include('partials.sidebar')

    <!-- Dashboard Main Area -->
    <div class="w-full space-y-8 min-h-[75vh]">
        
        <!-- ==========================================
             TAB 1: OVERVIEW
             ========================================== -->
        <div id="tab-overview" class="tab-content space-y-8">
            <!-- Welcome Header -->
            <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between border-b border-blue-100/50 pb-6">
                <div class="max-w-2xl space-y-4">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-blue-200/40 bg-blue-100/30 px-3.5 py-1 text-xs font-bold tracking-wider text-blue-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-blue-600 animate-ping"></span>
                        Student Workspace
                    </span>
                    <h1 id="dashboardGreeting" class="text-3xl sm:text-4xl font-extrabold tracking-tight text-blue-950 mt-3">Loading...</h1>
                    <p class="mt-2 text-slate-400 text-sm sm:text-base">Dive back into immersive STEM models and track your interactive progress in real-time.</p>
                </div>
                
                <div class="flex items-center gap-3 bg-blue-50/50 border border-blue-100/60 rounded-2xl p-3 shrink-0">
                    <span class="text-3xl">🛡️</span>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-slate-500 font-bold">Current Rank</p>
                        <p class="text-sm font-black text-blue-600">{{ $current_rank }}</p>
                    </div>
                </div>
            </div>

            <!-- Quick Statistics Cards -->
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Overall Radial Progress Card -->
                <div class="panel-card p-5 flex items-center justify-between gap-4 bg-white/90 border border-blue-50 shadow-sm">
                    <div class="space-y-1">
                        <p class="text-xs uppercase tracking-widest text-slate-500 font-bold">Overall Complete</p>
                        <p class="text-2xl font-black text-blue-950 mt-1">{{ $completed_lessons_count }}<span class="text-xs text-slate-500 font-normal">/{{ $total_lessons_count }}</span></p>
                        <p class="text-[10px] text-slate-500 leading-tight">Lessons Mastered</p>
                    </div>
                    
                    <!-- Circular Radial Ring -->
                    <div class="relative h-20 w-20 shrink-0">
                        <svg class="w-full h-full transform -rotate-90">
                            <circle cx="40" cy="40" r="32" stroke="rgba(30,58,138,0.06)" stroke-width="5" fill="transparent" />
                            <circle cx="40" cy="40" r="32" stroke="url(#statsRingGrad)" stroke-width="5" fill="transparent" 
                                    stroke-dasharray="201" stroke-dashoffset="{{ 201 - (201 * $overall_progress_percent) / 100 }}" class="transition-all duration-1000 ease-out" />
                            <defs>
                                <linearGradient id="statsRingGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#1e40af" />
                                    <stop offset="100%" stop-color="#0ea5e9" />
                                </linearGradient>
                            </defs>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-xs font-black text-blue-950">{{ $completed_lessons_count > 0 ? $overall_progress_percent . '%' : 'Not Started' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Earned XP Points -->
                <div class="panel-card p-5 flex items-center gap-4 bg-white/90 border border-blue-50 shadow-sm">
                    <div class="h-12 w-12 rounded-xl bg-blue-600/10 border border-blue-500/20 flex items-center justify-center text-2xl shrink-0 shadow-[0_0_15px_rgba(30,58,138,0.05)]">
                        ⚡
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs uppercase tracking-widest text-slate-500 font-bold">Experience points</p>
                        <p class="text-lg sm:text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-blue-700 to-sky-500 mt-1">{{ $earned_xp > 0 ? number_format($earned_xp) . ' XP' : 'Earn your first XP' }}</p>
                        <p class="text-[10px] text-slate-500">Total study score points</p>
                    </div>
                </div>

                <!-- Quizzes Tracker -->
                <div class="panel-card p-5 flex items-center gap-4 bg-white/90 border border-blue-50 shadow-sm">
                    <div class="h-12 w-12 rounded-xl bg-emerald-600/10 border border-emerald-500/20 flex items-center justify-center text-2xl shrink-0 shadow-[0_0_15px_rgba(16,185,129,0.05)]">
                        🧠
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs uppercase tracking-widest text-slate-500 font-bold">Quiz Performance</p>
                        <p class="text-2xl font-black text-blue-950 mt-1">{{ $average_quiz_score }} <span class="text-xs text-slate-500 font-normal">/ 5</span></p>
                        <p class="text-[10px] text-slate-500">Attempted: {{ $total_quizzes_attempted }} quizzes</p>
                    </div>
                </div>

                <!-- Mastered Subjects -->
                <div class="panel-card p-5 flex items-center gap-4 bg-white/90 border border-blue-50 shadow-sm">
                    <div class="h-12 w-12 rounded-xl bg-amber-600/10 border border-amber-500/20 flex items-center justify-center text-2xl shrink-0 shadow-[0_0_15px_rgba(245,158,11,0.05)]">
                        🏆
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs uppercase tracking-widest text-slate-500 font-bold">Mastered areas</p>
                        <p class="text-2xl font-black text-blue-950 mt-1">{{ $mastered_subjects_count }}</p>
                        <p class="text-[10px] text-slate-500">100% completion areas</p>
                    </div>
                </div>
            </div>

            <!-- Overview Panels Grid -->
            <div class="grid gap-6 md:grid-cols-2">
                <!-- Progress summary panel -->
                <div class="panel-card p-6 bg-white/90 border border-blue-50 shadow-sm flex flex-col justify-between">
                    <div class="space-y-3">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-blue-200/50 bg-blue-50/50 px-3 py-1 text-xs font-bold text-blue-700 tracking-wider">Study Guide</span>
                        <h3 class="text-xl font-bold text-blue-950 mt-2">Your STEM Progress Summary</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            You have viewed or completed <strong class="text-blue-900">{{ $completed_lessons_count }}</strong> out of <strong class="text-blue-900">{{ $total_lessons_count }}</strong> total lessons in HPM AR Studio. High scores in quizzes yield bonus experience points (XP) that contribute to unlocking your achievements portfolio.
                        </p>
                    </div>
                    <div class="mt-6 border-t border-blue-100/50 pt-5 flex items-center justify-between">
                        <span class="text-xs text-slate-500">Mastery Rating</span>
                        <span class="text-xs font-bold text-blue-600 uppercase tracking-widest">{{ $overall_progress_percent >= 80 ? 'Expert' : ($overall_progress_percent >= 40 ? 'Explorer' : 'Novice') }}</span>
                    </div>
                </div>

                <!-- Achievements quick view -->
                <div class="panel-card p-6 bg-white/90 border border-blue-50 shadow-sm flex flex-col justify-between">
                    <div class="space-y-3">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-blue-200/50 bg-blue-50/50 px-3 py-1 text-xs font-bold text-blue-700 tracking-wider">Milestones</span>
                        <h3 class="text-xl font-bold text-blue-950 mt-2">Milestone Badges</h3>
                        <div class="grid grid-cols-6 gap-2 mt-4">
                            @foreach($achievements as $ach)
                                <div class="h-10 w-10 rounded-lg flex items-center justify-center text-lg {{ $ach['unlocked'] ? 'bg-blue-600/10 border border-blue-400/30 text-blue-950 shadow-[0_0_15px_rgba(30,58,138,0.1)]' : 'bg-slate-100 border border-slate-200/50 text-slate-400 grayscale opacity-40' }}" title="{{ $ach['title'] }}: {{ $ach['unlocked'] ? 'Unlocked' : 'Locked' }}">
                                    {{ $ach['icon'] }}
                                </div>
                            @endforeach
                        </div>
                        <p class="text-xs text-slate-500 mt-3">
                            You have unlocked <strong>{{ collect($achievements)->where('unlocked', true)->count() }}</strong> of 6 global platform badges. Try completing subjects to unlock the remaining ones.
                        </p>
                    </div>
                    
                    <div class="mt-6">
                        <button onclick="switchTab('tab-achievements')" class="text-xs font-semibold text-blue-600 hover:text-blue-900 flex items-center gap-1.5 cursor-pointer transition">
                            View achievements board
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Last Active Shortcut -->
            <div class="panel-card p-6 bg-gradient-to-r from-blue-50 to-sky-50/50 border border-blue-100/80 rounded-3xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 shadow-md shadow-blue-200/20">
                <div class="space-y-2">
                    <span class="inline-flex items-center gap-1 text-[10px] font-extrabold uppercase tracking-widest text-blue-700 bg-blue-100/50 border border-blue-200/30 px-2.5 py-0.5 rounded-full">
                        🔥 Quick Resume
                    </span>
                    @if($recent_activity->count() > 0)
                        @php $latest = $recent_activity->first(); @endphp
                        <h4 class="text-lg font-extrabold text-blue-950">Continue lesson: {{ $latest->lesson_title }}</h4>
                        <p class="text-xs text-slate-600">Last accessed: {{ $latest->updated_at->diffForHumans() }} in {{ $latest->subject }}</p>
                    @else
                        <h4 class="text-lg font-extrabold text-blue-950">Start your first STEM experience</h4>
                        <p class="text-xs text-slate-600">Open an AR lesson in Physics or Biology to begin tracking progress.</p>
                    @endif
                </div>
                
                <a href="{{ $resumeUrl }}" class="button-primary cursor-pointer">
                    {{ $recent_activity->count() > 0 ? 'Resume Learning' : 'Browse Courses' }}
                </a>
            </div>
        </div>

        <!-- ==========================================
             TAB 2: COURSES
             ========================================== -->
        <div id="tab-courses" class="tab-content hidden space-y-8">
            <!-- Database Courses Section -->
            @if(isset($db_course_cards) && count($db_course_cards) > 0)
                <div class="space-y-4">
                    <h3 class="text-xl font-bold text-blue-950 flex items-center gap-2">
                        <span>📚</span> Enrolled DB Courses
                    </h3>
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($db_course_cards as $course)
                            <div class="panel-card p-6 bg-white/95 flex flex-col justify-between group border border-blue-100 hover:border-blue-300 transition duration-300 shadow-sm hover:shadow-md">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs uppercase font-extrabold tracking-widest text-blue-700 bg-blue-100/50 border border-blue-200/30 px-2 py-0.5 rounded">{{ $course['subject'] }}</span>
                                        <span class="text-xs text-slate-500 font-bold">{{ $course['completed'] }}/{{ $course['total'] }} Lessons</span>
                                    </div>
                                    <h4 class="text-lg font-bold text-blue-950 group-hover:text-blue-700 transition duration-300">{{ $course['title'] }}</h4>
                                    <p class="text-xs text-slate-500">Last Active: <span class="text-slate-700">{{ $course['last_active'] }}</span></p>
                                </div>
                                
                                <div class="mt-6 space-y-4">
                                    <!-- Progress bar -->
                                    <div class="space-y-1.5">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="text-slate-500 font-bold">Syllabus Complete</span>
                                            <span class="text-blue-950 font-extrabold">{{ $course['percent'] }}%</span>
                                        </div>
                                        <div class="h-1.5 w-full bg-blue-100/50 rounded-full overflow-hidden">
                                            <div class="h-full bg-gradient-to-r from-blue-600 to-sky-400 transition-all duration-1000" style="width: {{ $course['percent'] }}%"></div>
                                        </div>
                                    </div>
                                    
                                    @if($course['resume_url'])
                                        <a href="{{ $course['resume_url'] }}" class="button-secondary w-full text-center py-2 text-xs font-bold transition inline-flex justify-center items-center gap-1.5">
                                            Resume Course
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Static Subjects Section -->
            <div class="space-y-4">
                <h3 class="text-xl font-bold text-blue-950 flex items-center gap-2">
                    <span>🧪</span> Static AR Subject Courses
                </h3>
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($subject_cards as $subj)
                        <div class="panel-card p-6 bg-white/95 flex flex-col justify-between group border border-blue-100 hover:border-blue-300 transition duration-300 shadow-sm hover:shadow-md">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-2xl">{{ $subj['icon'] }}</span>
                                    <span class="text-xs text-slate-500 font-bold">{{ $subj['completed'] }}/{{ $subj['total'] }} Lessons</span>
                                </div>
                                <h4 class="text-lg font-bold text-blue-950 group-hover:text-blue-700 transition duration-300">{{ $subj['title'] }}</h4>
                                <p class="text-xs text-slate-500">Last Active: <span class="text-slate-700">{{ $subj['last_active'] }}</span></p>
                            </div>
                            
                            <div class="mt-6 space-y-4">
                                <!-- Progress bar -->
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="text-slate-500 font-bold">Progress Rate</span>
                                        <span class="text-blue-950 font-extrabold">{{ $subj['percent'] }}%</span>
                                    </div>
                                    <div class="h-1.5 w-full bg-blue-100/50 rounded-full overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-blue-600 to-sky-400 transition-all duration-1000" style="width: {{ $subj['percent'] }}%"></div>
                                    </div>
                                </div>
                                
                                <a href="{{ $subj['resume_url'] }}" class="button-secondary w-full text-center py-2 text-xs font-bold transition inline-flex justify-center items-center gap-1.5">
                                    {{ $subj['completed'] > 0 ? 'Resume Lessons' : 'Start Subject' }}
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- ==========================================
             TAB 3: STUDENT IDENTITY
             ========================================== -->
        <div id="tab-identity" class="tab-content hidden space-y-8">
            <div class="glass-card p-6 sm:p-8 space-y-6 max-w-2xl mx-auto">
                <div class="flex items-center justify-between border-b border-blue-100/50 pb-4">
                    <h3 class="text-xl font-bold text-blue-950">Student Identity & Profile</h3>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-xs font-bold text-emerald-600">
                        Verified Student
                    </span>
                </div>

                <form id="profileForm" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <!-- Profile Avatar and Photo Upload -->
                    <div class="flex flex-col sm:flex-row items-center gap-6">
                        <div class="relative h-24 w-24 rounded-full overflow-hidden bg-white/5 border border-white/10 flex items-center justify-center shrink-0">
                            <img id="avatarPreview" class="h-full w-full object-cover hidden" src="" alt="Avatar" />
                            <span id="avatarFallback" class="text-4xl">👨‍🎓</span>
                            
                            <!-- Upload overlay -->
                            <label for="profile_photo_input" class="absolute inset-0 bg-black/50 opacity-0 hover:opacity-100 transition-opacity duration-300 flex items-center justify-center cursor-pointer text-white text-xs font-bold">
                                Upload
                            </label>
                            <input type="file" id="profile_photo_input" name="profile_photo" class="hidden" accept="image/jpeg,image/png,image/jpg,image/webp">
                        </div>
                        <div class="text-center sm:text-left space-y-1">
                            <h4 id="profileCardName" class="text-lg font-bold text-blue-950">Loading...</h4>
                            <p class="text-xs text-slate-500">Allowed formats: JPG, JPEG, PNG, WEBP (Max 2MB)</p>
                        </div>
                    </div>

                    <!-- Profile Info Fields -->
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide">Full Name</label>
                            <input type="text" name="name" id="profile_name" value="" required class="w-full bg-blue-50/50 border border-blue-100 rounded-xl py-2.5 px-4 text-sm text-blue-950 outline-none focus:border-blue-500/50">
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide">Email Address</label>
                            <input type="email" id="profile_email" value="" disabled class="w-full bg-slate-100 border border-slate-200 rounded-xl py-2.5 px-4 text-sm text-slate-500 outline-none cursor-not-allowed">
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide">School Name</label>
                            <input type="text" name="school_department" id="profile_school" value="" class="w-full bg-blue-50/50 border border-blue-100 rounded-xl py-2.5 px-4 text-sm text-blue-950 outline-none focus:border-blue-500/50">
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide">Class / Section</label>
                            <input type="text" name="section" id="profile_section" value="" class="w-full bg-blue-50/50 border border-blue-100 rounded-xl py-2.5 px-4 text-sm text-blue-950 outline-none focus:border-blue-500/50">
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide">Registration Number</label>
                            <input type="text" name="registration_number" id="profile_reg" value="" class="w-full bg-blue-50/50 border border-blue-100 rounded-xl py-2.5 px-4 text-sm text-blue-950 outline-none focus:border-blue-500/50">
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide">Mobile Number</label>
                            <input type="text" name="phone_number" id="profile_phone" value="" class="w-full bg-blue-50/50 border border-blue-100 rounded-xl py-2.5 px-4 text-sm text-blue-950 outline-none focus:border-blue-500/50">
                        </div>

                        <div class="space-y-1.5 sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide">Address</label>
                            <textarea name="address" id="profile_address" rows="3" class="w-full bg-blue-50/50 border border-blue-100 rounded-xl py-2.5 px-4 text-sm text-blue-950 outline-none focus:border-blue-500/50"></textarea>
                        </div>
                    </div>

                    <!-- Footer Buttons -->
                    <div class="flex justify-end gap-3 pt-4 border-t border-blue-100/50">
                        <button type="submit" class="button-primary cursor-pointer">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ==========================================
             TAB 4: PROGRESS DETAILS
             ========================================== -->
        <div id="tab-progress" class="tab-content hidden space-y-6">
            @if($earned_xp > 0)
                <div class="glass-card p-6 lg:p-8 flex flex-col md:flex-row items-center justify-between gap-8 relative overflow-hidden">
                    <div class="flex flex-col sm:flex-row items-center gap-8 w-full md:w-auto">
                        <!-- Circle Radial Chart -->
                        <div class="relative h-28 w-28 shrink-0 flex items-center justify-center">
                            <svg class="w-full h-full transform -rotate-90">
                                <circle cx="56" cy="56" r="46" stroke="rgba(255,255,255,0.03)" stroke-width="6" fill="transparent" />
                                <circle cx="56" cy="56" r="46" stroke="url(#progressGradient)" stroke-width="6" fill="transparent" 
                                        stroke-dasharray="290" stroke-dashoffset="{{ 290 - (290 * $overall_progress_percent) / 100 }}" class="transition-all duration-1000 ease-out" />
                                <defs>
                                    <linearGradient id="progressGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#10b981" />
                                        <stop offset="100%" stop-color="#06b6d4" />
                                    </linearGradient>
                                </defs>
                            </svg>
                            <div class="absolute flex flex-col items-center justify-center text-center">
                                <span class="text-xl font-black text-white">{{ $completed_lessons_count > 0 ? $overall_progress_percent . '%' : 'Not Started' }}</span>
                                <span class="text-[8px] text-slate-500 font-extrabold uppercase tracking-widest mt-0.5">Overall</span>
                            </div>
                        </div>

                        <!-- Statistics Columns -->
                        <div class="grid grid-cols-2 sm:flex sm:flex-row gap-x-8 gap-y-4 text-left">
                            <div class="space-y-1">
                                <p class="text-[10px] text-slate-500 font-extrabold uppercase tracking-wider">Completed Lessons</p>
                                <p class="text-lg font-black text-white">{{ $completed_lessons_count }} <span class="text-xs text-slate-500 font-semibold">/ {{ $total_lessons_count }}</span></p>
                            </div>
                            <div class="h-8 w-px bg-white/[0.06] hidden sm:block self-center"></div>
                            
                            <div class="space-y-1">
                                <p class="text-[10px] text-slate-500 font-extrabold uppercase tracking-wider">Study Streak</p>
                                <p class="text-lg font-black text-white">
                                    {{ $current_streak > 0 ? '🔥 ' . $current_streak . ' Days' : 'No learning streak yet' }}
                                </p>
                            </div>
                            <div class="h-8 w-px bg-white/[0.06] hidden sm:block self-center"></div>
                            
                            <div class="space-y-1">
                                <p class="text-[10px] text-slate-500 font-extrabold uppercase tracking-wider">Total XP</p>
                                <p class="text-lg font-black text-[#6366f1]">{{ number_format($earned_xp) }} XP</p>
                            </div>
                            <div class="h-8 w-px bg-white/[0.06] hidden sm:block self-center"></div>
                            
                            <div class="space-y-1">
                                <p class="text-[10px] text-slate-500 font-extrabold uppercase tracking-wider">Current Rank</p>
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[10px] text-purple-400 font-extrabold border border-purple-500/20 bg-purple-50/10 px-2 py-0.5 rounded-full">{{ $current_rank }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shield Crest -->
                    <div class="shrink-0 relative hidden md:block">
                        <svg viewBox="0 0 100 120" fill="none" class="w-20 h-24">
                            <defs>
                                <linearGradient id="shieldGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#8b5cf6" />
                                    <stop offset="100%" stop-color="#4c1d95" />
                                </linearGradient>
                                <linearGradient id="starGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#a855f7" />
                                    <stop offset="100%" stop-color="#ec4899" />
                                </linearGradient>
                            </defs>
                            <path d="M50 10 C80 10, 90 20, 90 55 C90 85, 50 110, 50 110 C50 110, 10 85, 10 55 C10 20, 20 10, 50 10 Z" fill="url(#shieldGrad)" stroke="#a855f7" stroke-width="2" />
                            <path d="M50 16 C74 16, 82 24, 82 55 C82 78, 50 98, 50 98 C50 98, 18 78, 18 55 C18 24, 26 16, 50 16 Z" fill="#090a10" opacity="0.9" stroke="#6366f1" stroke-width="0.75" />
                            <path d="M50 35 L54 46 L66 46 L57 53 L61 64 L50 56 L39 64 L43 53 L34 46 L46 46 Z" fill="url(#starGrad)" />
                        </svg>
                    </div>
                </div>
            @else
                <div class="glass-card p-8 text-center max-w-xl mx-auto space-y-6">
                    <span class="text-6xl block">🚀</span>
                    <h3 class="text-2xl font-black text-blue-950">Your Learning Progress</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Start your first lesson to begin tracking your progress, earning XP, unlocking achievements, and climbing the leaderboard.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('courses.index') }}" class="button-primary inline-block py-3 px-8 text-base font-bold shadow-[0_15px_30px_rgba(79,124,255,0.3)]">
                            Start Learning
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- ==========================================
             TAB 5: ACHIEVEMENTS
             ========================================== -->
        <div id="tab-achievements" class="tab-content hidden space-y-8 tab-achievements-container">
            <!-- Header and circular progress -->
            <div class="glass-card rounded-[1.6rem] p-6 lg:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden bg-gradient-to-br from-indigo-950/20 via-slate-900/40 to-purple-950/20 border border-indigo-500/10">
                <div class="space-y-3 max-w-xl">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-indigo-500/30 bg-indigo-500/10 px-3 py-1 text-xs font-bold text-indigo-400 tracking-wider">🏆 Rewards Portfolio</span>
                    <h2 class="text-3xl lg:text-4xl font-black text-white tracking-tight leading-none">Unlock Achievements & Milestones</h2>
                    <p class="text-sm text-slate-400 leading-relaxed font-medium">
                        Challenge yourself in HPM AR Studio. Progress through interactive STEM lessons, complete module quizzes, explore 3D holographic models, and collect badges.
                    </p>
                </div>
                
                <!-- Circular Progress summary -->
                <div class="flex items-center gap-4 bg-white/[0.02] border border-white/[0.06] rounded-2xl p-4 self-start md:self-auto shrink-0 shadow-lg backdrop-blur-md">
                    <!-- SVG Circular Progress Indicator -->
                    <div class="relative h-16 w-16 flex items-center justify-center">
                        <svg class="w-full h-full transform -rotate-90">
                            <circle cx="32" cy="32" r="26" stroke="rgba(255,255,255,0.03)" stroke-width="4.5" fill="transparent" />
                            <circle cx="32" cy="32" r="26" stroke="url(#achievGrad)" stroke-width="4.5" fill="transparent" 
                                    stroke-dasharray="163" stroke-dashoffset="{{ 163 - (163 * $achievements_completion_percent) / 100 }}" class="transition-all duration-1000 ease-out" />
                            <defs>
                                <linearGradient id="achievGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#4f46e5" />
                                    <stop offset="100%" stop-color="#a855f7" />
                                </linearGradient>
                            </defs>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-xs font-black text-white">{{ $achievements_completion_percent }}%</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-[9px] uppercase tracking-widest text-slate-500 font-extrabold">Achievements Unlocked</p>
                        <p class="text-lg font-black text-white mt-0.5">{{ $earned_badges_count }} / {{ count($achievements) }}</p>
                    </div>
                </div>
            </div>

            <!-- Achievements Statistics Cards -->
            <div class="grid gap-5 grid-cols-2 lg:grid-cols-4">
                <!-- Unlocked -->
                <div class="glass-card rounded-[1.2rem] p-5 flex items-center gap-4 bg-gradient-to-br from-emerald-500/10 to-transparent border border-emerald-500/15 hover:border-emerald-500/20 transition-all duration-300">
                    <div class="h-10 w-10 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 shrink-0">
                        <i data-lucide="check-circle" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="text-[9px] uppercase tracking-widest text-slate-500 font-bold">Unlocked</p>
                        <p class="text-xl font-black text-white mt-0.5">{{ $earned_badges_count }}</p>
                    </div>
                </div>
                <!-- Locked -->
                <div class="glass-card rounded-[1.2rem] p-5 flex items-center gap-4 bg-gradient-to-br from-slate-500/10 to-transparent border border-white/[0.06] hover:border-white/[0.1] transition-all duration-300">
                    <div class="h-10 w-10 rounded-xl bg-slate-500/10 flex items-center justify-center text-slate-400 shrink-0">
                        <i data-lucide="lock" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="text-[9px] uppercase tracking-widest text-slate-500 font-bold">Locked</p>
                        <p class="text-xl font-black text-white mt-0.5">{{ count($achievements) - $earned_badges_count }}</p>
                    </div>
                </div>
                <!-- Total XP -->
                <div class="glass-card rounded-[1.2rem] p-5 flex items-center gap-4 bg-gradient-to-br from-indigo-500/10 to-transparent border border-indigo-500/15 hover:border-indigo-500/20 transition-all duration-300">
                    <div class="h-10 w-10 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-400 shrink-0">
                        <i data-lucide="zap" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="text-[9px] uppercase tracking-widest text-slate-500 font-bold">Total XP</p>
                        <p class="text-xl font-black text-white mt-0.5">{{ number_format($earned_xp) }}</p>
                    </div>
                </div>
                <!-- Lessons Completed -->
                <div class="glass-card rounded-[1.2rem] p-5 flex items-center gap-4 bg-gradient-to-br from-purple-500/10 to-transparent border border-purple-500/15 hover:border-purple-500/20 transition-all duration-300">
                    <div class="h-10 w-10 rounded-xl bg-purple-500/10 flex items-center justify-center text-purple-400 shrink-0">
                        <i data-lucide="book-open" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="text-[9px] uppercase tracking-widest text-slate-500 font-bold">Completed</p>
                        <p class="text-xl font-black text-white mt-0.5">{{ $completed_lessons_count }}</p>
                    </div>
                </div>
            </div>

            <!-- Empty State for new users -->
            @if($earned_badges_count <= 1)
                <div class="glass-card rounded-[1.6rem] p-8 text-center max-w-xl mx-auto space-y-6 border border-indigo-500/10 shadow-[0_20px_50px_rgba(79,124,255,0.1)]">
                    <div class="h-16 w-16 mx-auto rounded-2xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400">
                        <i data-lucide="trophy" class="w-8 h-8 animate-pulse"></i>
                    </div>
                    <div class="space-y-2">
                        <h3 class="text-xl font-black text-white">Start Your Achievements Journey!</h3>
                        <p class="text-slate-400 text-xs leading-relaxed px-4">
                            Start your first lesson to begin tracking your progress, earning XP, unlocking achievements, and climbing the leaderboard.
                        </p>
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('courses.index') }}" class="button-primary inline-block py-2.5 px-6 text-sm font-bold shadow-[0_15px_30px_rgba(79,124,255,0.3)]">
                            Start Learning
                        </a>
                    </div>
                </div>
            @endif

            <!-- Grouped Achievements List -->
            @php
                $categories = [
                    'Account' => 'Account & Setup',
                    'Learning' => 'Learning Progress',
                    'Quiz Arena' => 'Quiz Arena Challenges',
                    'AR Experience' => 'AR Immersive Experiences',
                    'Experience Points' => 'XP & Score Milestones'
                ];
            @endphp

            @foreach($categories as $catKey => $catTitle)
                @php
                    $catAchievements = collect($achievements)->where('category', $catKey);
                @endphp
                @if($catAchievements->count() > 0)
                    <div class="space-y-4 pt-2">
                        <h4 class="text-xs font-black text-slate-400 tracking-widest border-l-2 border-indigo-500 pl-3 uppercase">{{ $catTitle }}</h4>
                        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach($catAchievements as $ach)
                                @php
                                    $status = 'locked';
                                    if ($ach['unlocked']) {
                                        $status = 'completed';
                                    } elseif ($ach['current_progress'] > 0) {
                                        $status = 'in_progress';
                                    }
                                @endphp
                                
                                <div class="relative rounded-[1.2rem] p-6 flex flex-col justify-between transition-all duration-300 hover:-translate-y-1 hover:shadow-xl group
                                    {{ $status === 'completed' ? 'border border-emerald-500/20 bg-gradient-to-b from-emerald-950/10 to-slate-950/60 shadow-[0_0_20px_rgba(16,185,129,0.05)]' : '' }}
                                    {{ $status === 'in_progress' ? 'border border-purple-500/20 bg-gradient-to-b from-purple-950/10 to-slate-950/60 shadow-[0_0_20px_rgba(168,85,247,0.05)]' : '' }}
                                    {{ $status === 'locked' ? 'border border-white/[0.04] bg-white/[0.01] opacity-60' : '' }}
                                ">
                                    <!-- Glow effect -->
                                    @if($status === 'completed')
                                        <div class="absolute inset-0 bg-emerald-500/5 blur-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none rounded-[1.2rem]"></div>
                                    @elseif($status === 'in_progress')
                                        <div class="absolute inset-0 bg-purple-500/5 blur-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none rounded-[1.2rem]"></div>
                                    @endif

                                    <div class="space-y-4 relative z-10">
                                        <!-- Icon and Status Badge -->
                                        <div class="flex items-center justify-between">
                                            <div class="h-12 w-12 rounded-xl flex items-center justify-center text-lg
                                                {{ $status === 'completed' ? 'bg-emerald-500/10 text-emerald-400' : '' }}
                                                {{ $status === 'in_progress' ? 'bg-purple-500/10 text-purple-400' : '' }}
                                                {{ $status === 'locked' ? 'bg-white/[0.04] text-slate-500' : '' }}
                                            ">
                                                <i data-lucide="{{ $ach['icon_name'] ?? 'award' }}" class="w-6 h-6"></i>
                                            </div>
                                            
                                            <!-- Status text badge -->
                                            <div>
                                                @if($status === 'completed')
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 px-2.5 py-0.5 text-[9px] font-extrabold uppercase tracking-wider text-emerald-400">
                                                        Completed
                                                    </span>
                                                @elseif($status === 'in_progress')
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-purple-500/10 border border-purple-500/20 px-2.5 py-0.5 text-[9px] font-extrabold uppercase tracking-wider text-purple-400 animate-pulse">
                                                        In Progress
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-500/10 border border-white/[0.08] px-2.5 py-0.5 text-[9px] font-extrabold uppercase tracking-wider text-slate-500">
                                                        Locked
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <div>
                                            <h5 class="text-sm font-bold text-white tracking-wide group-hover:text-indigo-300 transition-colors duration-200">{{ $ach['title'] }}</h5>
                                            <p class="text-xs text-slate-400 mt-2 leading-relaxed">{{ $ach['description'] }}</p>
                                        </div>
                                    </div>

                                    <!-- Progress Bar -->
                                    <div class="mt-6 space-y-1.5 relative z-10">
                                        <div class="flex items-center justify-between text-[10px] font-semibold">
                                            <span class="text-slate-500">Progress</span>
                                            <span class="text-slate-300">{{ $ach['current_progress'] }} / {{ $ach['max_progress'] }}</span>
                                        </div>
                                        <div class="h-1.5 w-full bg-white/[0.04] rounded-full overflow-hidden border border-white/[0.02]">
                                            @php
                                                $percent = round(($ach['current_progress'] / $ach['max_progress']) * 100);
                                            @endphp
                                            <div class="h-full rounded-full transition-all duration-1000 ease-out
                                                {{ $status === 'completed' ? 'bg-gradient-to-r from-emerald-500 to-teal-400' : '' }}
                                                {{ $status === 'in_progress' ? 'bg-gradient-to-r from-purple-500 to-indigo-500' : '' }}
                                                {{ $status === 'locked' ? 'bg-slate-700' : '' }}
                                            " style="width: {{ $percent }}%;"></div>
                                        </div>
                                        @if($status === 'locked' && isset($ach['hint']))
                                            <p class="text-[9px] text-slate-500 italic mt-1 font-medium">Goal: {{ $ach['hint'] }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach

            <!-- Learning Journey Timeline -->
            @php
                $timeline = [
                    [
                        'title' => 'First Login',
                        'desc' => 'Joined HPM AR Studio',
                        'unlocked' => true,
                        'icon' => 'key'
                    ],
                    [
                        'title' => 'First Lesson',
                        'desc' => 'Finished study module',
                        'unlocked' => $completed_lessons_count > 0,
                        'icon' => 'book-open'
                    ],
                    [
                        'title' => 'First Quiz',
                        'desc' => 'Completed arena quiz',
                        'unlocked' => $total_quizzes_attempted > 0,
                        'icon' => 'target'
                    ],
                    [
                        'title' => '100 XP',
                        'desc' => 'Earned 100 points',
                        'unlocked' => $earned_xp >= 100,
                        'icon' => 'zap'
                    ],
                    [
                        'title' => 'Complete Biology',
                        'desc' => '12 Biology AR lessons',
                        'unlocked' => $progress->where('subject', 'Biology')->where('completed', true)->count() >= 12,
                        'icon' => 'dna'
                    ],
                    [
                        'title' => '1000 XP',
                        'desc' => 'STEM Champion path',
                        'unlocked' => $earned_xp >= 1000,
                        'icon' => 'shield'
                    ]
                ];
            @endphp

            <div class="glass-card rounded-[1.6rem] p-6 lg:p-8 space-y-8 border border-white/[0.06] bg-gradient-to-br from-slate-950/40 to-indigo-950/10">
                <div class="border-b border-white/[0.06] pb-4">
                    <h4 class="text-sm font-black text-white">Learning Journey Timeline</h4>
                    <p class="text-xs text-slate-400">Your visual roadmap from starting your portal journey to achieving elite mastery.</p>
                </div>

                <!-- Timeline Wrapper -->
                <div class="relative pl-6 md:pl-0 md:flex md:justify-between items-start gap-4">
                    <!-- Connecting Line for Desktop -->
                    <div class="hidden md:block absolute top-[28px] left-[5%] right-[5%] h-1 bg-white/[0.04] z-0">
                        <div class="h-full bg-gradient-to-r from-indigo-500 via-purple-500 to-emerald-500 transition-all duration-1000"
                             style="width: {{ round((collect($timeline)->where('unlocked', true)->count() - 1) / (count($timeline) - 1) * 100) }}%;">
                        </div>
                    </div>

                    <!-- Connecting Line for Mobile -->
                    <div class="md:hidden absolute top-0 bottom-0 left-[22px] w-1 bg-white/[0.04] z-0">
                        <div class="w-full bg-gradient-to-b from-indigo-500 via-purple-500 to-emerald-500 transition-all duration-1000"
                             style="height: {{ round((collect($timeline)->where('unlocked', true)->count() - 1) / (count($timeline) - 1) * 100) }}%;">
                        </div>
                    </div>

                    @foreach($timeline as $index => $milestone)
                        <div class="relative z-10 flex md:flex-col items-center gap-4 md:gap-3 md:text-center md:flex-1 py-4 md:py-0">
                            <!-- Milestone Node -->
                            <div class="h-10 w-10 rounded-full border-2 flex items-center justify-center transition-all duration-500 shrink-0
                                {{ $milestone['unlocked'] ? 'bg-gradient-to-br from-indigo-500 to-purple-500 border-indigo-400 text-white shadow-[0_0_15px_rgba(99,102,241,0.5)]' : 'bg-slate-900 border-white/[0.08] text-slate-600' }}
                            ">
                                <i data-lucide="{{ $milestone['icon'] }}" class="w-4 h-4"></i>
                            </div>

                            <!-- Milestone Details -->
                            <div class="space-y-1 md:mt-2 text-left md:text-center">
                                <h5 class="text-xs font-bold transition-colors {{ $milestone['unlocked'] ? 'text-white' : 'text-slate-500' }}">{{ $milestone['title'] }}</h5>
                                <p class="text-[10px] text-slate-500 leading-tight">{{ $milestone['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- ==========================================
             TAB 6: RECENT ACTIVITY
             ========================================== -->
        <div id="tab-activity" class="tab-content hidden space-y-6">
            @if($recent_activity->count() > 0)
                <div class="relative pl-6 space-y-8 mt-2 max-w-2xl mx-auto">
                    @foreach($recent_activity as $act)
                        <!-- Timeline Line Indicator -->
                        <div class="timeline-item relative pl-8 pb-4">
                            <!-- Bullet Icon -->
                            <div class="absolute left-0 top-1 h-10 w-10 rounded-xl bg-white border border-blue-200 flex items-center justify-center z-10 shadow-sm text-lg">
                                @if($act->quiz_completed)
                                    📝
                                @elseif($act->completed)
                                    ✅
                                @else
                                    👀
                                @endif
                            </div>
                            
                            <div class="panel-card p-5 bg-white border border-blue-100/70 hover:border-blue-300 transition duration-300 shadow-sm">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div>
                                        <span class="text-[9px] uppercase tracking-widest font-extrabold text-blue-700 bg-blue-100/50 border border-blue-200/30 px-2 py-0.5 rounded">{{ $act->subject }}</span>
                                        <h4 class="text-base font-extrabold text-blue-950 mt-2">{{ $act->lesson_title }}</h4>
                                        
                                        <!-- Subdetails -->
                                        <p class="text-xs text-slate-600 mt-1">
                                            @if($act->quiz_completed)
                                                Successfully completed the module quiz scoring <strong class="text-blue-600">{{ $act->quiz_score }}/5</strong> points.
                                            @elseif($act->completed)
                                                Marked this lesson and learning points as fully completed.
                                            @else
                                                Opened and viewed this interactive study guide module.
                                            @endif
                                        </p>
                                    </div>
                                    
                                    <div class="shrink-0 text-left sm:text-right">
                                        <span class="text-[10px] text-slate-500 font-bold block">{{ $act->updated_at->diffForHumans() }}</span>
                                        <span class="text-[10px] text-slate-500 block">{{ $act->updated_at->format('M d, Y H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-16 max-w-sm mx-auto space-y-4">
                    <span class="text-5xl">🕵️</span>
                    <h4 class="text-lg font-bold text-blue-950">No activity logged yet</h4>
                    <p class="text-xs text-slate-600">Open a lesson, inspect three-dimensional models, or attempt questions in the Quiz Arena to populate your timeline history.</p>
                    <a href="{{ route('courses.index') }}" class="button-primary cursor-pointer w-full py-2.5">
                        Start Learning
                    </a>
                </div>
            @endif
        </div>

    </div>
</div>

<script>
    function switchTab(tabId) {
        // Hide all tab content
        const contents = document.querySelectorAll('.tab-content');
        contents.forEach(content => {
            content.classList.add('hidden');
        });
        
        // Show active content
        const activeContent = document.getElementById(tabId);
        if (activeContent) {
            activeContent.classList.remove('hidden');
        }
        
        // Toggle sidebar links
        const buttons = document.querySelectorAll('.tab-btn');
        buttons.forEach(btn => {
            btn.classList.remove('active');
        });
        
        const activeBtn = document.querySelector(`.tab-btn[data-tab="${tabId}"]`);
        if (activeBtn) {
            activeBtn.classList.add('active');
        }
        
        localStorage.setItem('student_dashboard_active_tab', tabId);

        if (tabId === 'tab-identity') {
            loadProfileData();
        }
        if (tabId === 'tab-achievements') {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        }
    }

    let profileLoaded = false;
    function loadProfileData() {
        if (profileLoaded) return;
        
        const cardName = document.getElementById('profileCardName');
        
        fetch("{{ route('api.auth.me') }}", {
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "Accept": "application/json"
            }
        })
        .then(res => {
            if (!res.ok) throw new Error('Unauthorized');
            return res.json();
        })
        .then(data => {
            document.getElementById('profile_name').value = data.name || '';
            document.getElementById('profile_email').value = data.email || '';
            document.getElementById('profile_school').value = data.school_department || '';
            document.getElementById('profile_section').value = data.section || '';
            document.getElementById('profile_reg').value = data.registration_number || '';
            document.getElementById('profile_phone').value = data.phone_number || '';
            document.getElementById('profile_address').value = data.address || '';
            
            if (cardName) {
                cardName.textContent = data.name || 'Student';
            }
            
            const avatarPreview = document.getElementById('avatarPreview');
            const avatarFallback = document.getElementById('avatarFallback');
            if (avatarPreview && avatarFallback) {
                if (data.profile_photo) {
                    avatarPreview.src = data.profile_photo;
                    avatarPreview.classList.remove('hidden');
                    avatarFallback.classList.add('hidden');
                } else {
                    avatarPreview.classList.add('hidden');
                    avatarFallback.classList.remove('hidden');
                }
            }
            
            profileLoaded = true;
        })
        .catch(err => {
            console.error('Error loading profile:', err);
            if (cardName) {
                cardName.textContent = 'Error loading profile';
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Dynamic time-based greeting using local browser time
        const hour = new Date().getHours();
        let greetingText = '';
        if (hour >= 5 && hour < 12) {
            greetingText = 'Good Morning ☀️';
        } else if (hour >= 12 && hour < 17) {
            greetingText = 'Good Afternoon 🌤️';
        } else if (hour >= 17 && hour < 21) {
            greetingText = 'Good Evening 🌇';
        } else {
            greetingText = 'Good Night 🌙';
        }
        const greetingEl = document.getElementById('dashboardGreeting');
        if (greetingEl) {
            greetingEl.textContent = greetingText;
        }

        // Dynamic loading of Lucide icons for gamified rewards page
        if (typeof lucide === 'undefined') {
            const script = document.createElement('script');
            script.src = "https://unpkg.com/lucide@latest";
            script.onload = () => {
                lucide.createIcons();
            };
            document.head.appendChild(script);
        } else {
            lucide.createIcons();
        }

        // Initial active tab
        const savedTab = localStorage.getItem('student_dashboard_active_tab') || 'tab-overview';
        switchTab(savedTab);

        // Photo Upload and AJAX Save functionality for tab-identity
        const photoInput = document.getElementById('profile_photo_input');
        const avatarPreview = document.getElementById('avatarPreview');
        const avatarFallback = document.getElementById('avatarFallback');
        
        if (photoInput) {
            photoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const allowed = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
                    if (!allowed.includes(file.type)) {
                        alert('Invalid image type. Allowed: JPG, JPEG, PNG, WEBP.');
                        photoInput.value = '';
                        return;
                    }
                    if (file.size > 2 * 1024 * 1024) {
                        alert('File is too large. Max size: 2MB.');
                        photoInput.value = '';
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(evt) {
                        avatarPreview.src = evt.target.result;
                        avatarPreview.classList.remove('hidden');
                        avatarFallback.classList.add('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        const profileForm = document.getElementById('profileForm');
        if (profileForm) {
            profileForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                
                fetch("{{ route('profile.update') }}", {
                    method: "POST",
                    body: formData,
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert('Profile updated successfully.');
                        window.location.reload();
                    } else {
                        alert(data.message || 'An error occurred.');
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('An error occurred while saving.');
                });
            });
        }
    });
</script>
@endsection
