

<?php $__env->startSection('title', 'Leaderboard '); ?>

<?php $__env->startSection('content'); ?>
<div class="premium-leaderboard">
    <!-- Header -->
    <div class="leaderboard-header">
        <div>
            <h2 class="page-title">
                <i class="bi bi-trophy-fill"></i>
                Leaderboard
            </h2>
            <p class="page-subtitle">Compete with others for the lowest carbon footprint!</p>
        </div>
    </div>

    <!-- Your Rank Card -->
    <?php if($userLeaderboard): ?>
        <div class="your-rank-card">
            <div class="rank-badge">
                <div class="rank-number">#<?php echo e($userLeaderboard->current_rank); ?></div>
                <div class="rank-label">Your Rank</div>
                <?php if($userLeaderboard->current_rank <= 3): ?>
                    <div class="crown-icon">👑</div>
                <?php endif; ?>
            </div>
            <div class="rank-stats">
                <div class="rank-stat">
                    <span class="stat-label">Daily</span>
                    <span class="stat-value"><?php echo e(number_format($userLeaderboard->daily_score, 1)); ?> kg</span>
                </div>
                <div class="rank-stat">
                    <span class="stat-label">Weekly</span>
                    <span class="stat-value"><?php echo e(number_format($userLeaderboard->weekly_score, 1)); ?> kg</span>
                </div>
                <div class="rank-stat">
                    <span class="stat-label">Monthly</span>
                    <span class="stat-value"><?php echo e(number_format($userLeaderboard->monthly_score, 1)); ?> kg</span>
                </div>
                <div class="rank-stat">
                    <span class="stat-label">All-Time</span>
                    <span class="stat-value"><?php echo e(number_format($userLeaderboard->all_time_score, 1)); ?> kg</span>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Leaderboard Tabs -->
    <div class="leaderboard-tabs-card">
        <div class="tabs-header">
            <ul class="premium-tabs" id="leaderboardTabs" role="tablist">
                <li class="tab-item" role="presentation">
                    <button class="tab-button active" id="daily-tab" data-bs-toggle="tab" data-bs-target="#daily" type="button">
                        <i class="bi bi-sun-fill"></i>
                        <span>Daily</span>
                    </button>
                </li>
                <li class="tab-item" role="presentation">
                    <button class="tab-button" id="weekly-tab" data-bs-toggle="tab" data-bs-target="#weekly" type="button">
                        <i class="bi bi-calendar-week-fill"></i>
                        <span>Weekly</span>
                    </button>
                </li>
                <li class="tab-item" role="presentation">
                    <button class="tab-button" id="monthly-tab" data-bs-toggle="tab" data-bs-target="#monthly" type="button">
                        <i class="bi bi-calendar-month-fill"></i>
                        <span>Monthly</span>
                    </button>
                </li>
                <li class="tab-item" role="presentation">
                    <button class="tab-button" id="alltime-tab" data-bs-toggle="tab" data-bs-target="#alltime" type="button">
                        <i class="bi bi-infinity"></i>
                        <span>All-Time</span>
                    </button>
                </li>
            </ul>
        </div>

        <div class="tabs-content">
            <div class="tab-content" id="leaderboardTabContent">
                <div class="tab-pane fade show active" id="daily" role="tabpanel">
                    <?php echo $__env->make('leaderboard.partials.table', ['leaderboard' => $dailyLeaderboard, 'period' => 'daily'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <div class="tab-pane fade" id="weekly" role="tabpanel">
                    <?php echo $__env->make('leaderboard.partials.table', ['leaderboard' => $weeklyLeaderboard, 'period' => 'weekly'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <div class="tab-pane fade" id="monthly" role="tabpanel">
                    <?php echo $__env->make('leaderboard.partials.table', ['leaderboard' => $monthlyLeaderboard, 'period' => 'monthly'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <div class="tab-pane fade" id="alltime" role="tabpanel">
                    <?php echo $__env->make('leaderboard.partials.table', ['leaderboard' => $allTimeLeaderboard, 'period' => 'all_time'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Card -->
    <div class="info-card">
        <h5><i class="bi bi-info-circle-fill"></i> How Leaderboard Works</h5>
        <ul>
            <li><strong>Lower is better!</strong> The goal is to have the lowest carbon footprint</li>
            <li><strong>Daily:</strong> Your CO₂ emissions for today</li>
            <li><strong>Weekly:</strong> Total CO₂ for the last 7 days</li>
            <li><strong>Monthly:</strong> Total CO₂ for the current month</li>
            <li><strong>All-Time:</strong> Your total CO₂ since joining</li>
            <li>Log activities daily to improve your ranking!</li>
        </ul>
    </div>
</div>

<style>
.premium-leaderboard {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
}

.leaderboard-header {
    margin-bottom: 2rem;
}

.page-title {
    font-size: 2rem;
    font-weight: 800;
    color: #f1f5f9;
    margin: 0 0 0.5rem 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.page-title i {
    color: #f59e0b;
}

.page-subtitle {
    color: #94a3b8;
    margin: 0;
}

/* Your Rank Card */
.your-rank-card {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    border-radius: 24px;
    padding: 2.5rem;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 3rem;
    box-shadow: 0 10px 40px rgba(245, 158, 11, 0.3);
    position: relative;
    overflow: hidden;
}

.your-rank-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

.rank-badge {
    position: relative;
    z-index: 2;
    text-align: center;
}

.rank-number {
    font-size: 4rem;
    font-weight: 900;
    color: white;
    line-height: 1;
    margin-bottom: 0.5rem;
}

.rank-label {
    font-size: 1.125rem;
    color: rgba(255, 255, 255, 0.9);
    font-weight: 600;
}

.crown-icon {
    font-size: 2.5rem;
    position: absolute;
    top: -40px;
    left: 50%;
    transform: translateX(-50%);
    animation: bounce 2s ease-in-out infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateX(-50%) translateY(0); }
    50% { transform: translateX(-50%) translateY(-10px); }
}

.rank-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 2rem;
    flex: 1;
    position: relative;
    z-index: 2;
}

.rank-stat {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.stat-label {
    font-size: 0.9375rem;
    color: rgba(255, 255, 255, 0.8);
    font-weight: 600;
}

.stat-value {
    font-size: 1.75rem;
    color: white;
    font-weight: 800;
}

/* Tabs Card */
.leaderboard-tabs-card {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    margin-bottom: 2rem;
}

.tabs-header {
    background: rgba(30, 41, 59, 0.5);
    border-bottom: 1px solid rgba(148, 163, 184, 0.1);
    padding: 1rem 1.5rem;
}

.premium-tabs {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    gap: 0.5rem;
}

.tab-item {
    flex: 1;
}

.tab-button {
    width: 100%;
    padding: 1rem 1.5rem;
    background: transparent;
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    color: #94a3b8;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.tab-button i {
    font-size: 1.25rem;
}

.tab-button:hover {
    background: rgba(30, 41, 59, 0.8);
    color: #06b6d4;
    border-color: rgba(6, 182, 212, 0.3);
}

.tab-button.active {
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    border-color: transparent;
    box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
}

.tabs-content {
    padding: 0;
}

/* Info Card */
.info-card {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
}

.info-card h5 {
    color: #f1f5f9;
    margin: 0 0 1.5rem 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 700;
}

.info-card h5 i {
    color: #06b6d4;
}

.info-card ul {
    margin: 0;
    padding-left: 1.5rem;
    color: #cbd5e1;
    line-height: 2;
}

.info-card li {
    margin-bottom: 0.5rem;
}

.info-card strong {
    color: #f1f5f9;
}

/* Responsive */
@media (max-width: 768px) {
    .premium-leaderboard {
        padding: 1rem;
    }
    
    .your-rank-card {
        flex-direction: column;
        text-align: center;
    }
    
    .rank-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .premium-tabs {
        flex-direction: column;
    }
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\programming\web\eco-footprint-tracker\resources\views/leaderboard/index.blade.php ENDPATH**/ ?>