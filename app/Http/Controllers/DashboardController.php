<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\UserProgress;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Fetch all progress logs for the authenticated student
        $progress = UserProgress::where('user_id', $user->id)->get();

        // 1. Static Subjects Catalog
        $staticSubjects = [
            'physics' => ['title' => 'Physics', 'lessons_count' => 12, 'hero_color' => '#06b6d4', 'icon' => '🖲️'],
            'chemistry' => ['title' => 'Chemistry', 'lessons_count' => 12, 'hero_color' => '#10b981', 'icon' => '🧪'],
            'biology' => ['title' => 'Biology', 'lessons_count' => 12, 'hero_color' => '#8b5cf6', 'icon' => '🧠'],
            'astronomy' => ['title' => 'Astronomy', 'lessons_count' => 12, 'hero_color' => '#ec4899', 'icon' => '🌌'],
            'mathematics' => ['title' => 'Mathematics', 'lessons_count' => 12, 'hero_color' => '#f59e0b', 'icon' => '📐']
        ];

        // 3. Overall Statistics Calculations
        $totalLessonsCount = 60;
        $completedLessonsCount = $progress->where('completed', true)->count();
        $overallProgressPercent = $totalLessonsCount > 0 ? round(($completedLessonsCount / $totalLessonsCount) * 100) : 0;

        // Experience Points (XP) System
        // - 100 XP per viewed lesson
        // - 400 XP bonus for completing a lesson
        // - 100 XP per quiz point
        $totalViews = $progress->where('viewed_at', '!=', null)->count();
        $totalCompletions = $progress->where('completed', true)->count();
        $totalQuizPoints = $progress->sum('quiz_score');
        $earnedXp = ($totalViews * 100) + ($totalCompletions * 400) + ($totalQuizPoints * 100);

        // Quiz Metrics
        $totalQuizzesAttempted = $progress->where('quiz_completed', true)->count();
        $averageQuizScore = $totalQuizzesAttempted > 0 ? round($progress->where('quiz_completed', true)->avg('quiz_score'), 1) : 0;

        // 4. Format Subject Progression Data (Static Subjects)
        $subjectCards = [];
        $masteredSubjectsCount = 0;
        foreach ($staticSubjects as $slug => $data) {
            $completed = $progress->where('subject', ucfirst($slug))->where('completed', true)->count();
            $total = $data['lessons_count'];
            $percent = round(($completed / $total) * 100);
            if ($completed >= $total) {
                $masteredSubjectsCount++;
            }
            
            // Get last active lesson in this subject
            $lastActive = $progress->where('subject', ucfirst($slug))->sortByDesc('updated_at')->first();
            
            // Always navigate to the View Courses page for that subject
            $resumeUrl = route('subjects.show', ['subject' => $slug]);

            $subjectCards[] = [
                'slug' => $slug,
                'title' => $data['title'],
                'completed' => $completed,
                'total' => $total,
                'percent' => $percent,
                'hero_color' => $data['hero_color'],
                'icon' => $data['icon'],
                'last_active' => $lastActive ? $lastActive->lesson_title : 'Not started yet',
                'resume_url' => $resumeUrl,
            ];
        }

        // Calculate Level
        $currentLevel = floor($earnedXp / 200) + 1;
        $xpForNextLevel = $currentLevel * 200;
        
        // Calculate Learning Streak
        $currentStreak = 0;
        $longestStreak = 0;
        $dates = $progress->map(function ($p) {
            return $p->updated_at ? $p->updated_at->toDateString() : null;
        })->filter()->unique()->sort()->values();

        if ($dates->isNotEmpty()) {
            $today = now()->toDateString();
            $yesterday = now()->subDay()->toDateString();
            
            $hasActivityRecently = $dates->contains($today) || $dates->contains($yesterday);
            
            if ($hasActivityRecently) {
                $sortedDatesDesc = $dates->sortDesc()->values();
                $lastDate = \Carbon\Carbon::parse($sortedDatesDesc[0]);
                
                if ($lastDate->toDateString() === $today || $lastDate->toDateString() === $yesterday) {
                    $currentStreak = 1;
                    for ($i = 1; $i < $sortedDatesDesc->count(); $i++) {
                        $prevDate = \Carbon\Carbon::parse($sortedDatesDesc[$i]);
                        $diff = $lastDate->diffInDays($prevDate);
                        if ($diff === 1) {
                            $currentStreak++;
                            $lastDate = $prevDate;
                        } elseif ($diff > 1) {
                            break;
                        }
                    }
                }
            }

            // Longest streak
            $tempStreak = 1;
            $longestStreak = 1;
            for ($i = 1; $i < $dates->count(); $i++) {
                $prevDate = \Carbon\Carbon::parse($dates[$i - 1]);
                $currDate = \Carbon\Carbon::parse($dates[$i]);
                if ($currDate->diffInDays($prevDate) === 1) {
                    $tempStreak++;
                } else {
                    $tempStreak = 1;
                }
                if ($tempStreak > $longestStreak) {
                    $longestStreak = $tempStreak;
                }
            }
        }

        // Dynamic CGPA
        $cgpa = $totalQuizzesAttempted > 0 ? number_format(7.0 + ($averageQuizScore / 5) * 3.0, 2) : '8.50';

        // Continue Learning List (dynamic with fallback)
        $continueLearning = [];
        $activeProgress = $progress->sortByDesc('updated_at')->take(3);
        
        foreach ($activeProgress as $act) {
            $pct = 35;
            if ($act->completed) {
                $pct = 100;
            } elseif ($act->quiz_completed) {
                $pct = 80;
            } elseif ($act->viewed_at) {
                $pct = 45;
            }
            
            $subjectSlug = strtolower($act->subject);
            $lessonIndex = $this->getLessonIndex($subjectSlug, $act->lesson_title);

            $continueLearning[] = [
                'title' => $act->lesson_title,
                'subject' => $act->subject,
                'percent' => $pct,
                'url' => route('subjects.lessons.show', ['subject' => $subjectSlug, 'index' => $lessonIndex]),
                'status' => $pct === 100 ? 'Completed' : 'Continue'
            ];
        }

        if (count($continueLearning) < 3) {
            $defaults = [
                ['title' => 'Human Heart Anatomy', 'subject' => 'Biology', 'slug' => 'biology', 'index' => 1],
                ['title' => 'Solar System Exploration', 'subject' => 'Astronomy', 'slug' => 'astronomy', 'index' => 1],
                ['title' => 'Periodic Table Interactive AR', 'subject' => 'Chemistry', 'slug' => 'chemistry', 'index' => 2],
            ];
            
            foreach ($defaults as $d) {
                if (count($continueLearning) >= 3) break;
                
                $alreadyAdded = false;
                foreach ($continueLearning as $item) {
                    if ($item['title'] === $d['title']) {
                        $alreadyAdded = true;
                        break;
                    }
                }
                if ($alreadyAdded) continue;
                
                $continueLearning[] = [
                    'title' => $d['title'],
                    'subject' => $d['subject'],
                    'percent' => 0,
                    'url' => route('subjects.lessons.show', ['subject' => $d['slug'], 'index' => $d['index']]),
                    'status' => 'Not Started'
                ];
            }
        }

        // Achievements Schema Mapping
        $achievementsList = [
            [
                'id' => 'first_login',
                'category' => 'Account',
                'title' => 'First Login',
                'description' => 'Successfully logged in to HPM AR Studio.',
                'icon' => '🔑',
                'icon_name' => 'key',
                'unlocked' => true,
                'current_progress' => 1,
                'max_progress' => 1,
                'hint' => 'Log in to the platform'
            ],
            [
                'id' => 'first_lesson',
                'category' => 'Learning',
                'title' => 'Completed First Lesson',
                'description' => 'Finish any interactive STEM lesson study module.',
                'icon' => '📖',
                'icon_name' => 'book-open',
                'unlocked' => $completedLessonsCount > 0,
                'current_progress' => min($completedLessonsCount, 1),
                'max_progress' => 1,
                'hint' => 'Complete 1 lesson'
            ],
            [
                'id' => 'complete_30',
                'category' => 'Learning',
                'title' => 'Complete 30 Lessons',
                'description' => 'Reach intermediate status by completing 30 lessons.',
                'icon' => '📚',
                'icon_name' => 'award',
                'unlocked' => $completedLessonsCount >= 30,
                'current_progress' => min($completedLessonsCount, 30),
                'max_progress' => 30,
                'hint' => 'Complete 30 lessons total'
            ],
            [
                'id' => 'quiz_beginner',
                'category' => 'Quiz Arena',
                'title' => 'Quiz Beginner',
                'description' => 'Take your first step in the Quiz Arena.',
                'icon' => '🎯',
                'icon_name' => 'target',
                'unlocked' => $totalQuizzesAttempted > 0,
                'current_progress' => min($totalQuizzesAttempted, 1),
                'max_progress' => 1,
                'hint' => 'Complete 1 quiz'
            ],
            [
                'id' => 'perfect_quiz',
                'category' => 'Quiz Arena',
                'title' => 'Perfect Quiz',
                'description' => 'Score 5/5 on any subject quiz.',
                'icon' => '🔥',
                'icon_name' => 'zap',
                'unlocked' => $progress->where('quiz_completed', true)->where('quiz_score', 5)->count() > 0,
                'current_progress' => min($progress->where('quiz_completed', true)->where('quiz_score', 5)->count(), 1),
                'max_progress' => 1,
                'hint' => 'Score 100% on any quiz'
            ],
            [
                'id' => 'explorer',
                'category' => 'AR Experience',
                'title' => 'Explorer',
                'description' => 'View any AR STEM study guide model.',
                'icon' => '🎓',
                'icon_name' => 'compass',
                'unlocked' => $progress->count() > 0,
                'current_progress' => min($progress->count(), 1),
                'max_progress' => 1,
                'hint' => 'Open a lesson details'
            ],
            [
                'id' => 'ar_learner',
                'category' => 'AR Experience',
                'title' => 'AR Learner',
                'description' => 'Load a 3D hologram in the augmented reality viewer.',
                'icon' => '🕶️',
                'icon_name' => 'eye',
                'unlocked' => $progress->where('viewed_at', '!=', null)->count() > 0,
                'current_progress' => min($progress->where('viewed_at', '!=', null)->count(), 1),
                'max_progress' => 1,
                'hint' => 'Launch AR Viewer for any lesson'
            ],
            [
                'id' => 'complete_biology',
                'category' => 'AR Experience',
                'title' => 'Complete Biology',
                'description' => 'Fully complete all 12 Biology AR lessons.',
                'icon' => '🧬',
                'icon_name' => 'dna',
                'unlocked' => $progress->where('subject', 'Biology')->where('completed', true)->count() >= 12,
                'current_progress' => min($progress->where('subject', 'Biology')->where('completed', true)->count(), 12),
                'max_progress' => 12,
                'hint' => 'Finish all Biology lessons'
            ],
            [
                'id' => 'complete_physics',
                'category' => 'AR Experience',
                'title' => 'Complete Physics',
                'description' => 'Fully complete all 12 Physics AR lessons.',
                'icon' => '⚡',
                'icon_name' => 'activity',
                'unlocked' => $progress->where('subject', 'Physics')->where('completed', true)->count() >= 12,
                'current_progress' => min($progress->where('subject', 'Physics')->where('completed', true)->count(), 12),
                'max_progress' => 12,
                'hint' => 'Finish all Physics lessons'
            ],
            [
                'id' => 'xp_1000',
                'category' => 'Experience Points',
                'title' => '1000 XP',
                'description' => 'Collect 1,000 experience points across the portal.',
                'icon' => '💎',
                'icon_name' => 'shield',
                'unlocked' => $earnedXp >= 1000,
                'current_progress' => min($earnedXp, 1000),
                'max_progress' => 1000,
                'hint' => 'Earn 1000 total XP'
            ]
        ];

        $earnedBadgesCount = collect($achievementsList)->where('unlocked', true)->count();
        $achievementsCount = count($achievementsList);
        $achievementsCompletionPercent = $achievementsCount > 0 ? round(($earnedBadgesCount / $achievementsCount) * 100) : 0;
        
        // Rank based on XP
        if ($earnedXp === 0) {
            $currentRank = 'Not Ranked Yet';
        } elseif ($earnedXp >= 2500) {
            $currentRank = 'STEM Champion';
        } elseif ($earnedXp >= 1200) {
            $currentRank = 'STEM Pioneer';
        } elseif ($earnedXp >= 500) {
            $currentRank = 'STEM Explorer';
        } else {
            $currentRank = 'STEM Pioneer';
        }

        // Chronological Activity Log (Unified Feed)
        $activityLog = [];
        foreach ($progress as $p) {
            if ($p->completed_at) {
                $activityLog[] = [
                    'type' => 'lessons',
                    'title' => 'Completed ' . $p->lesson_title . ' Lesson',
                    'timestamp' => $p->completed_at,
                    'time_group' => $this->getTimeGroup($p->completed_at),
                    'icon' => '✅'
                ];
            } elseif ($p->viewed_at) {
                $activityLog[] = [
                    'type' => 'lessons',
                    'title' => 'Started ' . $p->lesson_title . ' Lesson',
                    'timestamp' => $p->viewed_at,
                    'time_group' => $this->getTimeGroup($p->viewed_at),
                    'icon' => '🚀'
                ];
            }
            
            if ($p->quiz_completed && $p->quiz_completed_at) {
                $activityLog[] = [
                    'type' => 'quizzes',
                    'title' => 'Scored ' . $p->quiz_score . '/5 in ' . $p->lesson_title . ' Quiz',
                    'timestamp' => $p->quiz_completed_at,
                    'time_group' => $this->getTimeGroup($p->quiz_completed_at),
                    'icon' => '🧠'
                ];
            }
        }

        foreach ($achievementsList as $ach) {
            if ($ach['unlocked']) {
                $activityLog[] = [
                    'type' => 'badges',
                    'title' => 'Earned ' . $ach['title'] . ' Badge',
                    'timestamp' => $user->created_at,
                    'time_group' => 'Last Week',
                    'icon' => $ach['icon']
                ];
            }
        }

        if ($user->updated_at && $user->updated_at != $user->created_at) {
            $activityLog[] = [
                'type' => 'profile',
                'title' => 'Profile Updated',
                'timestamp' => $user->updated_at,
                'time_group' => $this->getTimeGroup($user->updated_at),
                'icon' => '👤'
            ];
        }

        // Sort desc
        usort($activityLog, function ($a, $b) {
            return $b['timestamp'] <=> $a['timestamp'];
        });

        // Limit
        $activityFeed = array_slice($activityLog, 0, 15);

        // Greeting
        $hour = now()->hour;
        if ($hour >= 5 && $hour < 12) {
            $greeting = 'Good Morning ☀️';
        } elseif ($hour >= 12 && $hour < 17) {
            $greeting = 'Good Afternoon 🌤️';
        } elseif ($hour >= 17 && $hour < 21) {
            $greeting = 'Good Evening 🌇';
        } else {
            $greeting = 'Good Night 🌙';
        }

        return view('dashboard.student', [
            'user' => $user,
            'overall_progress_percent' => $overallProgressPercent,
            'completed_lessons_count' => $completedLessonsCount,
            'total_lessons_count' => $totalLessonsCount,
            'remaining_lessons_count' => $totalLessonsCount - $completedLessonsCount,
            'earned_xp' => $earnedXp,
            'current_level' => $currentLevel,
            'xp_for_next_level' => $xpForNextLevel,
            'current_streak' => $currentStreak,
            'longest_streak' => $longestStreak,
            'cgpa' => $cgpa,
            'continue_learning' => $continueLearning,
            'total_quizzes_attempted' => $totalQuizzesAttempted,
            'average_quiz_score' => $averageQuizScore,
            'mastered_subjects_count' => $masteredSubjectsCount,
            'subject_cards' => $subjectCards,
            'recent_activity' => $progress->sortByDesc('updated_at')->take(6), // fallback for old templates
            'activity_feed' => $activityFeed,
            'achievements' => $achievementsList,
            'earned_badges_count' => $earnedBadgesCount,
            'achievements_completion_percent' => $achievementsCompletionPercent,
            'current_rank' => $currentRank,
            'greeting' => $greeting,
            'progress' => $progress
        ]);
    }

    public function profile()
    {
        $user = Auth::user();

        return view('profile', [
            'user' => $user,
        ]);
    }

    public function getMe()
    {
        $user = Auth::user();
        return response()->json([
            'name' => $user->name,
            'email' => $user->email,
            'school_department' => $user->school_department,
            'section' => $user->section,
            'registration_number' => $user->registration_number,
            'phone_number' => $user->phone_number,
            'address' => $user->address,
            'profile_photo' => $user->profile_photo ? asset($user->profile_photo) : null,
        ]);
    }

    public function updateProfile(\Illuminate\Http\Request $request)
    {
        $user = Auth::user();
        
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:255',
            'registration_number' => 'nullable|string|max:255',
            'roll_number' => 'nullable|string|max:255',
            'university_name' => 'nullable|string|max:255',
            'school_department' => 'nullable|string|max:255',
            'program' => 'nullable|string|max:255',
            'semester' => 'nullable|string|max:255',
            'section' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:255',
            'emergency_contact' => 'nullable|string|max:255',
            'parent_guardian_name' => 'nullable|string|max:255',
            'parent_phone_number' => 'nullable|string|max:255',
            'about_me' => 'nullable|string',
            'profile_photo' => 'nullable|image|max:2048',
            'blood_group' => 'nullable|string|max:255',
            'fathers_name' => 'nullable|string|max:255',
            'mothers_name' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $uploadPath = public_path('uploads/profiles');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            $file->move($uploadPath, $filename);
            $data['profile_photo'] = 'uploads/profiles/' . $filename;
            
            if ($user->profile_photo && file_exists(public_path($user->profile_photo))) {
                @unlink(public_path($user->profile_photo));
            }
        }

        $user->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully.',
            'user' => $user
        ]);
    }

    private function getTimeGroup($timestamp)
    {
        $date = \Carbon\Carbon::parse($timestamp);
        if ($date->isToday()) {
            return 'Today';
        } elseif ($date->isYesterday()) {
            return 'Yesterday';
        } else {
            return $date->diffForHumans();
        }
    }

    private function getLessonIndex($subjectSlug, $title)
    {
        $titles = [
            'physics' => [
                'Laws of Motion', 'Gravitational Force', 'Electromagnetic Fields', 'Electric Circuit Simulation',
                'Reflection and Refraction', 'Human Eye Visualization', 'Wave Motion', 'Sound Propagation',
                'Nuclear Energy', 'Thermodynamics', 'Projectile Motion', 'Quantum Physics Basics'
            ],
            'chemistry' => [
                'Atomic Structure Visualization', 'Periodic Table Interactive AR', 'Chemical Bonding Simulation',
                'Molecule Structure Explorer', 'Acids and Bases Reactions', 'States of Matter Demonstration',
                'Electrolysis Process', 'Chemical Reaction Laboratory', 'Carbon and Its Compounds',
                'Crystal Structure Visualization', 'Water Purification Process', 'DNA & Biochemical Molecules'
            ],
            'biology' => [
                'Human Heart Anatomy', 'Human Digestive System', 'Human Respiratory System', 'Human Brain Structure',
                'Human Skeletal System', 'Human Nervous System', 'Photosynthesis Process', 'Plant Cell Structure',
                'Animal Cell Structure', 'Parts of a Flower', 'Seed Germination Process', 'DNA Double Helix Structure'
            ],
            'astronomy' => [
                'Solar System Exploration', 'Structure of the Sun', 'Moon Phases Simulation', 'Earth’s Rotation and Revolution',
                'Constellations and Star Patterns', 'Black Hole Visualization', 'Galaxy Structure Exploration',
                'Space Shuttle and Rocket Systems'
            ],
            'mathematics' => [
                'Pythagorean Theorem', 'Trigonometric Functions', 'Coordinate Geometry', 'Linear Equations',
                'Quadratic Equations', 'Probability Theory', 'Statistical Distributions', 'Vector Algebra',
                'Matrix Transformations', 'Calculus Derivatives', 'Calculus Integrals', '3D Geometric Transformations'
            ]
        ];

        if (isset($titles[$subjectSlug])) {
            foreach ($titles[$subjectSlug] as $idx => $t) {
                if (stripos($title, $t) !== false || stripos($t, $title) !== false) {
                    return $idx + 1;
                }
            }
        }
        return 1;
    }
}
