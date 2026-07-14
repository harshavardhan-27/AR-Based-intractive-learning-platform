<aside class="w-full lg:w-80 lg:flex-shrink-0 lg:sticky lg:top-24">
    <div class="glass-card p-5 lg:p-6 space-y-6">
        <nav class="flex flex-row lg:flex-col gap-3 flex-wrap lg:flex-nowrap overflow-x-auto scrollbar-hide py-1">
            <button type="button" onclick="switchTab('tab-overview')" data-tab="tab-overview" class="tab-btn sidebar-link flex-1 lg:flex-none justify-center lg:justify-start cursor-pointer gap-2.5 shrink-0 transition-all duration-300">
                <span class="text-base">📊</span> Dashboard
            </button>
            <button type="button" onclick="switchTab('tab-courses')" data-tab="tab-courses" class="tab-btn sidebar-link flex-1 lg:flex-none justify-center lg:justify-start cursor-pointer gap-2.5 shrink-0 transition-all duration-300">
                <span class="text-base">📚</span> Courses
            </button>
            <button type="button" onclick="switchTab('tab-identity')" data-tab="tab-identity" class="tab-btn sidebar-link flex-1 lg:flex-none justify-center lg:justify-start cursor-pointer gap-2.5 shrink-0 transition-all duration-300">
                <span class="text-base">🆔</span> Student Identity
            </button>
            <button type="button" onclick="switchTab('tab-progress')" data-tab="tab-progress" class="tab-btn sidebar-link flex-1 lg:flex-none justify-center lg:justify-start cursor-pointer gap-2.5 shrink-0 transition-all duration-300">
                <span class="text-base">📈</span> Progress
            </button>
            <button type="button" onclick="switchTab('tab-achievements')" data-tab="tab-achievements" class="tab-btn sidebar-link flex-1 lg:flex-none justify-center lg:justify-start cursor-pointer gap-2.5 shrink-0 transition-all duration-300">
                <span class="text-base">🏆</span> Achievements
            </button>
            <button type="button" onclick="switchTab('tab-activity')" data-tab="tab-activity" class="tab-btn sidebar-link flex-1 lg:flex-none justify-center lg:justify-start cursor-pointer gap-2.5 shrink-0 transition-all duration-300">
                <span class="text-base">🕒</span> Recent Activity
            </button>
        </nav>
    </div>
</aside>
