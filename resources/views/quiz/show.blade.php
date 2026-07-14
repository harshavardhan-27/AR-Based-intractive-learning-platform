@extends('layouts.app')

@section('content')
<div class="relative overflow-hidden min-h-[80vh] flex items-center justify-center py-6">
    <!-- Ambient Neon Glowing Spheres -->
    <div class="absolute -left-16 -top-16 h-96 w-96 rounded-full bg-cyan-500/10 blur-3xl pointer-events-none"></div>
    <div class="absolute -right-16 -bottom-16 h-96 w-96 rounded-full bg-violet-500/10 blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-3xl relative z-10">
        <!-- Quiz Main Container -->
        <div id="quizArena" class="form-card animate-fade-up p-8 sm:p-12 relative">
            <!-- Header Grid -->
            <div class="flex items-center justify-between border-b border-white/5 pb-6 mb-8 gap-4">
                <div>
                    <span class="glass-badge mb-2">
                        Quiz Arena
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white mt-1">{{ $lessonTitle }}</h1>
                    <p class="text-slate-400 text-xs sm:text-sm mt-1">Test your understanding with 5 interactive challenge questions.</p>
                </div>
                
                <!-- Circular Timer -->
                <div class="relative flex items-center justify-center h-20 w-20 shrink-0">
                    <svg class="w-full h-full transform -rotate-90">
                        <circle cx="40" cy="40" r="34" stroke="rgba(255,255,255,0.05)" stroke-width="6" fill="transparent" />
                        <circle id="timerProgress" cx="40" cy="40" r="34" stroke="#06b6d4" stroke-width="6" fill="transparent" 
                                stroke-dasharray="213.6" stroke-dashoffset="0" class="transition-all duration-1000 ease-linear" />
                    </svg>
                    <span id="timerText" class="absolute text-lg font-extrabold text-white">15</span>
                </div>
            </div>

            <!-- Progress Meter -->
            <div class="mb-6 flex items-center justify-between text-xs sm:text-sm font-semibold tracking-wide text-slate-400">
                <span id="questionCounter">Question 1 of 5</span>
                <div class="flex-grow mx-4 h-1.5 rounded-full bg-white/5 overflow-hidden">
                    <div id="progressBar" class="h-full bg-gradient-to-r from-cyan-400 to-violet-500 w-[20%] transition-all duration-500"></div>
                </div>
                <span id="scoreTracker">Score: 0</span>
            </div>

            <!-- Question & Options Section -->
            <div id="questionContainer" class="space-y-8 min-h-[300px]">
                <h3 id="questionText" class="text-lg sm:text-xl font-bold leading-relaxed text-white">Loading question...</h3>
                
                <div id="optionsContainer" class="grid gap-4">
                    <!-- Option Buttons Rendered via JS -->
                </div>
            </div>
            
            <!-- Prev/Next Navigation Controls (Left Down & Right Down) -->
            <div class="flex justify-between items-center mt-10 pt-6 border-t border-white/5">
                <button id="btnPrevQuest" class="button-secondary py-2.5 px-6 text-xs inline-flex items-center gap-2 cursor-pointer transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Previous
                </button>
                <button id="btnNextQuest" class="button-primary py-2.5 px-6 text-xs inline-flex items-center gap-2 cursor-pointer border-none font-bold transition shadow-[0_10px_20px_-10px_rgba(6,182,212,0.5)]">
                    Next
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>

        <!-- Results Arena (Hidden initially) -->
        <div id="resultsArena" class="form-card animate-fade-up p-8 sm:p-12 text-center hidden relative">
            <div class="mb-4">
                <span class="glass-badge">Challenge Completed</span>
            </div>
            
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white mt-4">Quiz Results</h2>
            
            <!-- Animated Score Ring -->
            <div class="flex justify-center my-8">
                <div class="relative flex items-center justify-center h-48 w-48 rounded-full border border-white/10 bg-slate-950/60 shadow-[0_0_50px_rgba(6,182,212,0.15)] animate-float">
                    <div class="text-center">
                        <span id="finalScore" class="text-6xl font-black text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-violet-400">0/5</span>
                        <p class="text-xs uppercase tracking-widest text-slate-400 mt-2">Correct Answers</p>
                    </div>
                </div>
            </div>

            <!-- Performance Appraisal Card -->
            <div class="max-w-md mx-auto rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-xl mb-10">
                <h3 id="appraisalTitle" class="text-xl font-bold text-white">Excellent Performance!</h3>
                <p id="appraisalDesc" class="mt-2 text-sm text-slate-300">You demonstrated strong understanding of these scientific concepts in the AR learning platform.</p>
                
                <!-- Final Percentage Bar -->
                <div class="mt-4 h-2 rounded-full bg-white/5 overflow-hidden">
                    <div id="finalProgressBar" class="h-full bg-gradient-to-r from-cyan-400 to-violet-500 w-0 transition-all duration-1000 delay-500"></div>
                </div>
            </div>

            <!-- Navigation Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <button id="btnRetry" class="button-secondary py-3.5 px-8 w-full sm:w-auto cursor-pointer inline-flex items-center justify-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 4.89M9 11l3 3L22 4"/></svg>
                    Retry Quiz
                </button>
                
                @if(isset($isStatic) && $isStatic)
                    @if($index < 12)
                        <a id="btnNext" href="{{ route('subjects.lessons.show', ['subject' => $subject, 'index' => $index + 1]) }}" 
                           class="button-primary py-3.5 px-8 w-full sm:w-auto cursor-pointer shadow-[0_15px_30px_-15px_rgba(6,182,212,0.5)] text-white border-none font-bold inline-flex items-center justify-center gap-2">
                            Next Lesson
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    @else
                        <a id="btnNext" href="{{ route('subjects.show', $subject) }}" 
                           class="button-primary py-3.5 px-8 w-full sm:w-auto cursor-pointer shadow-[0_15px_30px_-15px_rgba(6,182,212,0.5)] text-white border-none font-bold inline-flex items-center justify-center gap-2">
                            Back to Subject
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        </a>
                    @endif
                @else
                    <a id="btnNext" href="{{ route('courses.index') }}" 
                       class="button-primary py-3.5 px-8 w-full sm:w-auto cursor-pointer shadow-[0_15px_30px_-15px_rgba(6,182,212,0.5)] text-white border-none font-bold inline-flex items-center justify-center gap-2">
                        Browse Courses
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const questions = {!! json_encode($questions) !!};
    const csrfToken = "{{ csrf_token() }}";
    
    // Unify key bindings for static and dynamic quizzes
    let lessonKey, courseKey, lessonTitle, subject;
    
    @if($isStatic)
        lessonKey = 'static-{{ $subject }}-{{ $index }}';
        courseKey = 'static-{{ $subject }}';
        lessonTitle = {!! json_encode($lessonTitle) !!};
        subject = '{{ ucfirst($subject) }}';
    @else
        lessonKey = 'db-{{ $lesson->id }}';
        courseKey = 'db-{{ $course->id }}';
        lessonTitle = {!! json_encode($lesson->title) !!};
        subject = '{{ $course->subject }}';
    @endif

    async function saveQuizProgress(score) {
        try {
            await fetch('{{ route('lessons.quiz.progress') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    lesson_key: lessonKey,
                    course_key: courseKey,
                    lesson_title: lessonTitle,
                    subject: subject,
                    score: score
                })
            });
        } catch (e) {}
    }
    
    let currentIdx = 0;
    let timer = null;
    let timeLeft = 15;
    
    // Store user's selected option index for each of the 5 questions (null = unanswered, -1 = timed out)
    const userAnswers = Array(5).fill(null);

    const quizArena = document.getElementById('quizArena');
    const resultsArena = document.getElementById('resultsArena');
    const questionText = document.getElementById('questionText');
    const optionsContainer = document.getElementById('optionsContainer');
    const questionCounter = document.getElementById('questionCounter');
    const progressBar = document.getElementById('progressBar');
    const scoreTracker = document.getElementById('scoreTracker');
    const timerProgress = document.getElementById('timerProgress');
    const timerText = document.getElementById('timerText');
    
    const btnPrevQuest = document.getElementById('btnPrevQuest');
    const btnNextQuest = document.getElementById('btnNextQuest');

    // Audio Synthesis context (Synthesizes sound chimes securely)
    let audioCtx = null;
    function playSound(type) {
        try {
            if (!audioCtx) {
                audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            }
            if (audioCtx.state === 'suspended') {
                audioCtx.resume();
            }
            
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            
            osc.connect(gain);
            gain.connect(audioCtx.destination);
            
            if (type === 'correct') {
                const now = audioCtx.currentTime;
                osc.type = 'triangle';
                osc.frequency.setValueAtTime(523.25, now); // C5
                osc.frequency.setValueAtTime(659.25, now + 0.12); // E5
                gain.gain.setValueAtTime(0.15, now);
                gain.gain.exponentialRampToValueAtTime(0.01, now + 0.35);
                osc.start(now);
                osc.stop(now + 0.4);
            } else if (type === 'wrong') {
                const now = audioCtx.currentTime;
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(140.00, now); // Low buzz
                gain.gain.setValueAtTime(0.18, now);
                gain.gain.exponentialRampToValueAtTime(0.01, now + 0.45);
                osc.start(now);
                osc.stop(now + 0.5);
            } else if (type === 'complete') {
                const now = audioCtx.currentTime;
                osc.type = 'sine';
                osc.frequency.setValueAtTime(523.25, now); // C5
                osc.frequency.setValueAtTime(659.25, now + 0.15); // E5
                osc.frequency.setValueAtTime(783.99, now + 0.3); // G5
                osc.frequency.setValueAtTime(1046.50, now + 0.45); // C6
                gain.gain.setValueAtTime(0.15, now);
                gain.gain.exponentialRampToValueAtTime(0.01, now + 0.9);
                osc.start(now);
                osc.stop(now + 1.0);
            }
        } catch (e) {
            // Audio context failed/blocked by browser sandbox
        }
    }

    function calculateCurrentScore() {
        let currentScore = 0;
        userAnswers.forEach((ans, idx) => {
            if (ans !== null && ans !== -1 && ans === questions[idx].answer) {
                currentScore++;
            }
        });
        return currentScore;
    }

    function startTimer() {
        timeLeft = 15;
        timerText.textContent = timeLeft;
        timerProgress.style.strokeDashoffset = "0";
        timerProgress.style.stroke = "#06b6d4"; // Cyan
        
        clearInterval(timer);
        timer = setInterval(() => {
            timeLeft--;
            timerText.textContent = timeLeft;
            
            const totalDash = 213.6;
            const fraction = (15 - timeLeft) / 15;
            timerProgress.style.strokeDashoffset = totalDash * fraction;
            
            if (timeLeft <= 4) {
                timerProgress.style.stroke = "#f43f5e"; // Flash Rose/Red when running low
            }

            if (timeLeft <= 0) {
                clearInterval(timer);
                handleTimeout();
            }
        }, 1000);
    }

    function stopTimer() {
        clearInterval(timer);
    }

    function loadQuestion() {
        const q = questions[currentIdx];
        
        // Update labels
        questionCounter.textContent = `Question ${currentIdx + 1} of 5`;
        scoreTracker.textContent = `Score: ${calculateCurrentScore()}`;
        progressBar.style.width = `${((currentIdx + 1) / 5) * 100}%`;
        
        // Set question text
        questionText.textContent = q.question;
        
        // Toggle Prev/Next buttons active states
        btnPrevQuest.disabled = (currentIdx === 0);
        btnPrevQuest.classList.toggle('opacity-50', currentIdx === 0);
        btnPrevQuest.classList.toggle('cursor-not-allowed', currentIdx === 0);
        
        if (currentIdx === 4) {
            btnNextQuest.innerHTML = 'Finish Quiz <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>';
        } else {
            btnNextQuest.innerHTML = 'Next <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>';
        }

        // Clear & render options
        optionsContainer.innerHTML = '';
        q.options.forEach((opt, oIdx) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'w-full rounded-2xl border border-white/10 bg-slate-950/40 px-6 py-4.5 text-sm sm:text-base text-slate-200 transition duration-300 hover:border-cyan-400/40 hover:bg-slate-900/40 outline-none select-none cursor-pointer flex items-start gap-4';
            btn.innerHTML = `<span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-white/5 text-slate-400 font-bold border border-white/5 shrink-0">${String.fromCharCode(65 + oIdx)}</span><span class="flex-1 text-left pt-0.5">${opt}</span>`;
            
            btn.addEventListener('click', () => selectOption(oIdx, btn));
            optionsContainer.appendChild(btn);
        });

        // Check if already answered
        const savedAnswer = userAnswers[currentIdx];
        if (savedAnswer !== null) {
            stopTimer();
            timerText.textContent = "-";
            timerProgress.style.strokeDashoffset = "213.6";
            
            const optionButtons = optionsContainer.querySelectorAll('button');
            optionButtons.forEach((btn, oIdx) => {
                btn.classList.add('cursor-not-allowed', 'opacity-60');
                btn.style.pointerEvents = 'none';

                const correctIdx = q.answer;
                if (oIdx === correctIdx) {
                    btn.classList.remove('opacity-60');
                    btn.className = 'w-full rounded-2xl border border-emerald-600 bg-emerald-600 px-6 py-4.5 text-sm sm:text-base text-white transition duration-300 shadow-[0_0_25px_rgba(16,185,129,0.4)] outline-none select-none cursor-not-allowed flex items-start gap-4';
                    btn.querySelector('span').className = 'inline-flex h-8 w-8 items-center justify-center rounded-xl bg-white/20 text-white font-bold border border-white/25 shrink-0';
                } else if (oIdx === savedAnswer) {
                    btn.classList.remove('opacity-60');
                    btn.className = 'w-full rounded-2xl border border-rose-600 bg-rose-600 px-6 py-4.5 text-sm sm:text-base text-white transition duration-300 shadow-[0_0_25px_rgba(244,63,94,0.4)] outline-none select-none cursor-not-allowed flex items-start gap-4';
                    btn.querySelector('span').className = 'inline-flex h-8 w-8 items-center justify-center rounded-xl bg-white/20 text-white font-bold border border-white/25 shrink-0';
                }
            });
        } else {
            startTimer();
        }
    }

    function selectOption(oIdx, btnElement) {
        if (userAnswers[currentIdx] !== null) return;
        stopTimer();

        userAnswers[currentIdx] = oIdx;

        const q = questions[currentIdx];
        const correctIdx = q.answer;
        const optionButtons = optionsContainer.querySelectorAll('button');

        optionButtons.forEach(btn => {
            btn.classList.add('cursor-not-allowed', 'opacity-60');
            btn.style.pointerEvents = 'none';
        });

        btnElement.classList.remove('opacity-60');

        if (oIdx === correctIdx) {
            btnElement.className = 'w-full rounded-2xl border border-emerald-600 bg-emerald-600 px-6 py-4.5 text-sm sm:text-base text-white transition duration-300 shadow-[0_0_25px_rgba(16,185,129,0.4)] outline-none select-none cursor-not-allowed flex items-start gap-4';
            btnElement.querySelector('span').className = 'inline-flex h-8 w-8 items-center justify-center rounded-xl bg-white/20 text-white font-bold border border-white/25 shrink-0';
            playSound('correct');
        } else {
            btnElement.className = 'w-full rounded-2xl border border-rose-600 bg-rose-600 px-6 py-4.5 text-sm sm:text-base text-white transition duration-300 shadow-[0_0_25px_rgba(244,63,94,0.4)] outline-none select-none cursor-not-allowed flex items-start gap-4';
            btnElement.querySelector('span').className = 'inline-flex h-8 w-8 items-center justify-center rounded-xl bg-white/20 text-white font-bold border border-white/25 shrink-0';
            
            const correctBtn = optionButtons[correctIdx];
            correctBtn.classList.remove('opacity-60');
            correctBtn.className = 'w-full rounded-2xl border border-emerald-600 bg-emerald-600 px-6 py-4.5 text-sm sm:text-base text-white transition duration-300 shadow-[0_0_25px_rgba(16,185,129,0.4)] outline-none select-none cursor-not-allowed flex items-start gap-4';
            correctBtn.querySelector('span').className = 'inline-flex h-8 w-8 items-center justify-center rounded-xl bg-white/20 text-white font-bold border border-white/25 shrink-0';
            playSound('wrong');
        }

        scoreTracker.textContent = `Score: ${calculateCurrentScore()}`;
    }

    function handleTimeout() {
        if (userAnswers[currentIdx] !== null) return;
        
        userAnswers[currentIdx] = -1; // -1 represents timed out
        
        const q = questions[currentIdx];
        const correctIdx = q.answer;
        const optionButtons = optionsContainer.querySelectorAll('button');

        optionButtons.forEach(btn => {
            btn.classList.add('cursor-not-allowed', 'opacity-60');
            btn.style.pointerEvents = 'none';
        });

        const correctBtn = optionButtons[correctIdx];
        correctBtn.classList.remove('opacity-60');
        correctBtn.className = 'w-full rounded-2xl border border-emerald-600 bg-emerald-600 px-6 py-4.5 text-sm sm:text-base text-white transition duration-300 shadow-[0_0_25px_rgba(16,185,129,0.4)] outline-none select-none cursor-not-allowed flex items-start gap-4';
        correctBtn.querySelector('span').className = 'inline-flex h-8 w-8 items-center justify-center rounded-xl bg-white/20 text-white font-bold border border-white/25 shrink-0';
        playSound('wrong');

        quizArena.classList.add('animate-shake');
        setTimeout(() => quizArena.classList.remove('animate-shake'), 400);
    }

    // Prev / Next button click handlers
    btnPrevQuest.addEventListener('click', () => {
        if (currentIdx > 0) {
            stopTimer();
            currentIdx--;
            loadQuestion();
        }
    });

    btnNextQuest.addEventListener('click', () => {
        stopTimer();
        if (currentIdx < 4) {
            currentIdx++;
            loadQuestion();
        } else {
            showFinalResults();
        }
    });

    function showFinalResults() {
        stopTimer();
        quizArena.classList.add('hidden');
        resultsArena.classList.remove('hidden');
        
        const finalScore = calculateCurrentScore();
        const finalScoreLabel = document.getElementById('finalScore');
        finalScoreLabel.textContent = `${finalScore}/5`;

        const appraisalTitle = document.getElementById('appraisalTitle');
        const appraisalDesc = document.getElementById('appraisalDesc');
        const finalProgressBar = document.getElementById('finalProgressBar');
        
        if (finalScore === 5) {
            appraisalTitle.textContent = "Genius Performance! 🌟";
            appraisalDesc.textContent = "Flawless score! You have achieved complete mastery of this AR STEM lesson.";
        } else if (finalScore === 4) {
            appraisalTitle.textContent = "Excellent Performance! 🚀";
            appraisalDesc.textContent = "Incredible work! You possess a highly detailed, accurate understanding of this topic.";
        } else if (finalScore === 3) {
            appraisalTitle.textContent = "Great Job! 👍";
            appraisalDesc.textContent = "A very solid effort. Review the core points to secure a perfect score next round.";
        } else {
            appraisalTitle.textContent = "Keep Practicing! 📚";
            appraisalDesc.textContent = "A good start, but there is room to improve. Re-read the key learning points and try again.";
        }

        const scorePercentage = (finalScore / 5) * 100;
        setTimeout(() => {
            finalProgressBar.style.width = `${scorePercentage}%`;
        }, 100);

        playSound('complete');
        saveQuizProgress(finalScore);
    }

    document.getElementById('btnRetry').addEventListener('click', () => {
        userAnswers.fill(null);
        currentIdx = 0;
        resultsArena.classList.add('hidden');
        quizArena.classList.remove('hidden');
        loadQuestion();
    });

    loadQuestion();
});
</script>
@endsection
