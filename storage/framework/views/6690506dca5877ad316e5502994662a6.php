

<?php $__env->startSection('title', 'Dashboard '); ?>

<?php $__env->startSection('content'); ?>
<div class="premium-dashboard">
    <!-- Animated Background -->
    <div class="dashboard-bg"></div>
    
    <!-- Welcome Hero Section -->
    <div class="hero-banner">
        <div class="hero-content">
            <div class="hero-badge">
                <span class="pulse-dot"></span>
                <span>ACTIVE</span>
            </div>
            <h1 class="hero-title">Welcome back, <span class="gradient-text"><?php echo e(auth()->user()->name); ?></span></h1>
            <p class="hero-subtitle">Your eco journey continues • Track, improve, and inspire 🌱</p>
        </div>
        <div class="hero-visual">
            <div class="planet-container">
                <div class="planet">🌍</div>
                <div class="orbit orbit-1"></div>
                <div class="orbit orbit-2"></div>
            </div>
        </div>
    </div>

    <!-- Premium Stats Grid -->
    <div class="premium-stats">
        <!-- Streak Card -->
        <div class="stat-card-premium card-streak">
            <div class="card-glow"></div>
            <div class="stat-icon-premium">
                <i class="bi bi-fire"></i>
            </div>
            <div class="stat-content-premium">
                <span class="stat-label-premium">DAY STREAK</span>
                <h2 class="stat-number"><?php echo e($userStats->current_streak ?? 0); ?></h2>
                <div class="stat-badge success-badge">
                    <i class="bi bi-arrow-up"></i>
                    <span>Keep going!</span>
                </div>
            </div>
        </div>

        <!-- CO2 Saved Card -->
        <div class="stat-card-premium card-co2">
            <div class="card-glow"></div>
            <div class="stat-icon-premium">
                <i class="bi bi-cloud-check"></i>
            </div>
            <div class="stat-content-premium">
                <span class="stat-label-premium">CO₂ SAVED</span>
                <h2 class="stat-number"><?php echo e(number_format($userStats->total_co2_saved ?? 0, 1)); ?><span class="unit">kg</span></h2>
                <div class="stat-badge info-badge">
                    <i class="bi bi-graph-up"></i>
                    <span>Amazing!</span>
                </div>
            </div>
        </div>

        <!-- Trees Card -->
        <div class="stat-card-premium card-trees">
            <div class="card-glow"></div>
            <div class="stat-icon-premium">
                <i class="bi bi-tree"></i>
            </div>
            <div class="stat-content-premium">
                <span class="stat-label-premium">TREES SAVED</span>
                <h2 class="stat-number"><?php echo e(number_format($userStats->trees_equivalent ?? 0, 1)); ?></h2>
                <div class="stat-badge eco-badge">
                    <i class="bi bi-check-circle"></i>
                    <span>Equivalent</span>
                </div>
            </div>
        </div>

        <!-- Rank Card -->
        <div class="stat-card-premium card-rank">
            <div class="card-glow"></div>
            <div class="stat-icon-premium">
                <i class="bi bi-trophy"></i>
            </div>
            <div class="stat-content-premium">
                <span class="stat-label-premium">YOUR RANK</span>
                <h2 class="stat-number">#<?php echo e($userRank ?? '-'); ?></h2>
                <div class="stat-badge warning-badge">
                    <i class="bi bi-star"></i>
                    <span>Global</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Grid -->
    <div class="dashboard-grid">
        <!-- Left Column -->
        <div class="dashboard-main">
            <!-- Weekly & Monthly Stats -->
            <div class="time-stats-grid">
                <div class="time-card week-card-premium">
                    <div class="time-card-header">
                        <i class="bi bi-calendar-week"></i>
                        <span>THIS WEEK</span>
                    </div>
                    <div class="time-card-value">
                        <?php echo e(number_format($weeklyFootprint, 2)); ?>

                        <span class="time-card-unit">kg CO₂</span>
                    </div>
                    <div class="time-card-bar">
                        <div class="time-card-progress" style="width: <?php echo e(min(($weeklyFootprint / 100) * 100, 100)); ?>%"></div>
                    </div>
                </div>

                <div class="time-card month-card-premium">
                    <div class="time-card-header">
                        <i class="bi bi-calendar-month"></i>
                        <span>THIS MONTH</span>
                    </div>
                    <div class="time-card-value">
                        <?php echo e(number_format($monthlyFootprint, 2)); ?>

                        <span class="time-card-unit">kg CO₂</span>
                    </div>
                    <div class="time-card-bar">
                        <div class="time-card-progress month-progress" style="width: <?php echo e(min(($monthlyFootprint / 500) * 100, 100)); ?>%"></div>
                    </div>
                </div>
            </div>

            <!-- Chart Section -->
            <div class="chart-card-premium">
                <div class="chart-header-premium">
                    <div>
                        <h3 class="chart-title">Carbon Footprint Trend</h3>
                        <p class="chart-subtitle">Last 7 days performance</p>
                    </div>
                    <div class="chart-legend">
                        <span class="legend-item">
                            <span class="legend-dot"></span>
                            CO₂ Emissions
                        </span>
                    </div>
                </div>
                <div class="chart-wrapper">
                    <canvas id="carbonChart"></canvas>
                </div>
            </div>

            <!-- Today's Activities -->
            <div class="activities-card-premium">
                <div class="section-header-premium">
                    <div>
                        <h3 class="section-title">Today's Activities</h3>
                        <p class="section-subtitle"><?php echo e($todayActivities->count()); ?> activities logged</p>
                    </div>
                    <a href="<?php echo e(route('activities.create')); ?>" class="add-btn-premium">
                        <i class="bi bi-plus-lg"></i>
                    </a>
                </div>
                <div class="activities-list-premium">
                    <?php $__empty_1 = true; $__currentLoopData = $todayActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="activity-item-premium">
                            <div class="activity-icon-premium <?php echo e($activity->travel_mode); ?>">
                                <?php if($activity->travel_mode == 'bike' || $activity->travel_mode == 'walk'): ?>
                                    <i class="bi bi-bicycle"></i>
                                <?php elseif($activity->travel_mode == 'car'): ?>
                                    <i class="bi bi-car-front-fill"></i>
                                <?php else: ?>
                                    <i class="bi bi-bus-front-fill"></i>
                                <?php endif; ?>
                            </div>
                            <div class="activity-info-premium">
                                <span class="activity-name-premium"><?php echo e(ucfirst(str_replace('_', ' ', $activity->travel_mode))); ?></span>
                                <span class="activity-time-premium"><?php echo e($activity->created_at->format('h:i A')); ?></span>
                            </div>
                            <div class="activity-value-premium">
                                <?php echo e(number_format($activity->carbon_footprint, 2)); ?>

                                <span class="activity-unit">kg</span>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="empty-state-premium">
                            <i class="bi bi-inbox"></i>
                            <p>No activities today</p>
                            <a href="<?php echo e(route('activities.create')); ?>" class="empty-action">Log your first activity</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div class="dashboard-sidebar">
            <!-- Quick Actions -->
            <div class="quick-actions-premium">
                <h3 class="sidebar-title">Quick Actions</h3>
                <div class="action-grid-premium">
                    <a href="<?php echo e(route('activities.create')); ?>" class="action-btn-premium action-primary">
                        <i class="bi bi-plus-circle-fill"></i>
                        <span>Log Activity</span>
                    </a>
                    <a href="<?php echo e(route('suggestions')); ?>" class="action-btn-premium action-secondary">
                        <i class="bi bi-lightbulb-fill"></i>
                        <span>Suggestions</span>
                    </a>
                    <a href="<?php echo e(route('leaderboard')); ?>" class="action-btn-premium action-tertiary">
                        <i class="bi bi-trophy-fill"></i>
                        <span>Leaderboard</span>
                    </a>
                    <a href="<?php echo e(route('achievements')); ?>" class="action-btn-premium action-quaternary">
                        <i class="bi bi-award-fill"></i>
                        <span>Achievements</span>
                    </a>
                </div>
            </div>

            <!-- Recent Achievements -->
            <div class="achievements-card-premium">
                <div class="sidebar-header">
                    <h3 class="sidebar-title">Latest Unlocks</h3>
                    <a href="<?php echo e(route('achievements')); ?>" class="view-all-link">View all</a>
                </div>
                <div class="achievements-list-premium">
                    <?php $__empty_1 = true; $__currentLoopData = $recentAchievements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $achievement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="achievement-item-premium">
                            <div class="achievement-badge-premium <?php echo e($achievement->badge_type); ?>">
                                <?php echo e($achievement->badge_icon); ?>

                            </div>
                            <div class="achievement-details-premium">
                                <span class="achievement-name-premium"><?php echo e($achievement->badge_name); ?></span>
                                <span class="achievement-time-premium"><?php echo e($achievement->earned_at->diffForHumans()); ?></span>
                            </div>
                            <div class="achievement-type-badge">
                                <?php echo e(strtoupper(substr($achievement->badge_type, 0, 1))); ?>

                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="empty-state-small">
                            <i class="bi bi-trophy"></i>
                            <p>No achievements yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- AI Suggestions -->
            <div class="suggestions-card-premium">
                <div class="sidebar-header">
                    <h3 class="sidebar-title">Smart Tips</h3>
                    <span class="ai-badge">AI</span>
                </div>
                <div class="suggestions-list-premium">
                    <?php $__empty_1 = true; $__currentLoopData = $pendingSuggestions->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $suggestion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="suggestion-item-premium priority-<?php echo e($suggestion->priority); ?>">
                            <div class="suggestion-priority">
                                <span class="priority-dot"></span>
                                <?php echo e(strtoupper($suggestion->priority)); ?>

                            </div>
                            <p class="suggestion-text-premium"><?php echo e($suggestion->suggestion_text); ?></p>
                            <div class="suggestion-impact-premium">
                                <i class="bi bi-arrow-down-circle-fill"></i>
                                <span>Save <?php echo e($suggestion->estimated_reduction); ?> kg CO₂</span>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="empty-state-small">
                            <i class="bi bi-stars"></i>
                            <p>Log more activities for AI tips</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('carbonChart');
    
    if (ctx) {
        const labels = <?php echo json_encode($last7Days, 15, 512) ?>;
        const data = <?php echo json_encode($last7DaysData, 15, 512) ?>;
        
        const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(6, 182, 212, 0.3)');
        gradient.addColorStop(1, 'rgba(6, 182, 212, 0)');
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'CO₂ Emissions (kg)',
                    data: data,
                    borderColor: '#06b6d4',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#06b6d4',
                    pointBorderColor: '#1e293b',
                    pointBorderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    pointHoverBackgroundColor: '#22d3ee',
                    pointHoverBorderWidth: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                        titleColor: '#f1f5f9',
                        bodyColor: '#cbd5e1',
                        borderColor: '#334155',
                        borderWidth: 1,
                        padding: 12,
                        borderRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' kg CO₂';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(148, 163, 184, 0.1)',
                            drawBorder: false
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            color: '#64748b',
                            font: {
                                size: 12,
                                family: "'Inter', sans-serif"
                            },
                            padding: 8
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            color: '#64748b',
                            font: {
                                size: 12,
                                family: "'Inter', sans-serif"
                            },
                            padding: 8
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });
    }
});
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');

* {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}

.premium-dashboard {
    min-height: 100vh;
    background: #0f172a;
    padding: 2rem;
    position: relative;
    overflow: hidden;
}

/* Animated Background */
.dashboard-bg {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: 
        radial-gradient(circle at 20% 50%, rgba(6, 182, 212, 0.08) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(168, 85, 247, 0.08) 0%, transparent 50%),
        radial-gradient(circle at 40% 10%, rgba(34, 211, 238, 0.06) 0%, transparent 40%);
    z-index: 0;
    pointer-events: none;
}

.premium-dashboard > * {
    position: relative;
    z-index: 1;
}

/* Hero Banner */
.hero-banner {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 24px;
    padding: 3rem;
    margin-bottom: 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 
        0 20px 60px -12px rgba(0, 0, 0, 0.4),
        0 0 40px rgba(6, 182, 212, 0.05);
    position: relative;
    overflow: hidden;
}

.hero-banner::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(6, 182, 212, 0.3), transparent);
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: rgba(6, 182, 212, 0.1);
    border: 1px solid rgba(6, 182, 212, 0.2);
    border-radius: 100px;
    color: #22d3ee;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 1rem;
}

.pulse-dot {
    width: 8px;
    height: 8px;
    background: #22d3ee;
    border-radius: 50%;
    animation: pulse 2s ease-in-out infinite;
    box-shadow: 0 0 0 0 rgba(34, 211, 238, 0.7);
}

@keyframes pulse {
    0%, 100% {
        box-shadow: 0 0 0 0 rgba(34, 211, 238, 0.7);
    }
    50% {
        box-shadow: 0 0 0 10px rgba(34, 211, 238, 0);
    }
}

.hero-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: #f1f5f9;
    margin: 0 0 0.75rem 0;
    letter-spacing: -0.02em;
}

.gradient-text {
    background: linear-gradient(135deg, #06b6d4 0%, #a855f7 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-subtitle {
    font-size: 1.125rem;
    color: #94a3b8;
    margin: 0;
}

.planet-container {
    position: relative;
    width: 120px;
    height: 120px;
}

.planet {
    font-size: 60px;
    animation: float 6s ease-in-out infinite;
    position: relative;
    z-index: 2;
}

.orbit {
    position: absolute;
    border: 2px dashed rgba(6, 182, 212, 0.2);
    border-radius: 50%;
    animation: rotate 20s linear infinite;
}

.orbit-1 {
    width: 100px;
    height: 100px;
    top: 10px;
    left: 10px;
}

.orbit-2 {
    width: 120px;
    height: 120px;
    top: 0;
    left: 0;
    animation-duration: 30s;
    animation-direction: reverse;
}

@keyframes float {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(5deg); }
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Premium Stats Grid */
.premium-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card-premium {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    padding: 2rem;
    position: relative;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.stat-card-premium:hover {
    transform: translateY(-8px);
    border-color: rgba(6, 182, 212, 0.3);
    box-shadow: 
        0 20px 60px -12px rgba(0, 0, 0, 0.5),
        0 0 40px rgba(6, 182, 212, 0.15);
}

.card-glow {
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.1) 0%, transparent 70%);
    opacity: 0;
    transition: opacity 0.4s ease;
}

.stat-card-premium:hover .card-glow {
    opacity: 1;
}

.stat-icon-premium {
    width: 64px;
    height: 64px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    margin-bottom: 1.5rem;
    position: relative;
}

.card-streak .stat-icon-premium {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
    box-shadow: 0 8px 24px rgba(239, 68, 68, 0.3);
}

.card-co2 .stat-icon-premium {
    background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    color: white;
    box-shadow: 0 8px 24px rgba(6, 182, 212, 0.3);
}

.card-trees .stat-icon-premium {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
}

.card-rank .stat-icon-premium {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    color: white;
    box-shadow: 0 8px 24px rgba(245, 158, 11, 0.3);
}

.stat-label-premium {
    font-size: 0.75rem;
    font-weight: 700;
    color: #64748b;
    letter-spacing: 1.5px;
    display: block;
    margin-bottom: 0.75rem;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 800;
    color: #f1f5f9;
    margin: 0 0 1rem 0;
    letter-spacing: -0.02em;
}

.stat-number .unit {
    font-size: 1.25rem;
    color: #64748b;
    font-weight: 600;
    margin-left: 0.25rem;
}

.stat-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.5rem 1rem;
    border-radius: 100px;
    font-size: 0.8125rem;
    font-weight: 600;
}

.success-badge {
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
    border: 1px solid rgba(16, 185, 129, 0.2);
}

.info-badge {
    background: rgba(6, 182, 212, 0.1);
    color: #06b6d4;
    border: 1px solid rgba(6, 182, 212, 0.2);
}

.eco-badge {
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.2);
}

.warning-badge {
    background: rgba(245, 158, 11, 0.1);
    color: #f59e0b;
    border: 1px solid rgba(245, 158, 11, 0.2);
}

/* Dashboard Grid */
.dashboard-grid {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 2rem;
}

@media (max-width: 1200px) {
    .dashboard-grid {
        grid-template-columns: 1fr;
    }
}

/* Time Stats */
.time-stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
    margin-bottom: 2rem;
}

@media (max-width: 768px) {
    .time-stats-grid {
        grid-template-columns: 1fr;
    }
}

.time-card-premium {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    padding: 2rem;
    transition: all 0.3s ease;
}

.week-card-premium {
    border-top: 3px solid #a855f7;
}

.month-card-premium {
    border-top: 3px solid #ec4899;
}

.time-card-premium:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
}

.time-card-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    color: #94a3b8;
    font-size: 0.875rem;
    font-weight: 600;
    letter-spacing: 1px;
    margin-bottom: 1rem;
}

.time-card-header i {
    font-size: 1.25rem;
}

.time-card-value {
    font-size: 2.25rem;
    font-weight: 800;
    color: #f1f5f9;
    margin-bottom: 1rem;
}

.time-card-unit {
    font-size: 1rem;
    color: #64748b;
    font-weight: 600;
    margin-left: 0.5rem;
}

.time-card-bar {
    height: 6px;
    background: rgba(148, 163, 184, 0.1);
    border-radius: 100px;
    overflow: hidden;
}

.time-card-progress {
    height: 100%;
    background: linear-gradient(90deg, #a855f7, #c084fc);
    border-radius: 100px;
    transition: width 1s ease;
}

.month-progress {
    background: linear-gradient(90deg, #ec4899, #f472b6);
}

/* Chart Card */
.chart-card-premium {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
}

.chart-header-premium {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 2rem;
}

.chart-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #f1f5f9;
    margin: 0 0 0.25rem 0;
}

.chart-subtitle {
    font-size: 0.875rem;
    color: #64748b;
    margin: 0;
}

.chart-legend {
    display: flex;
    gap: 1rem;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    color: #94a3b8;
}

.legend-dot {
    width: 12px;
    height: 12px;
    background: #06b6d4;
    border-radius: 50%;
}

.chart-wrapper {
    height: 300px;
}

/* Activities Card */
.activities-card-premium {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    padding: 2rem;
}

.section-header-premium {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1.5rem;
}

.section-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: #f1f5f9;
    margin: 0 0 0.25rem 0;
}

.section-subtitle {
    font-size: 0.875rem;
    color: #64748b;
    margin: 0;
}

.add-btn-premium {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
}

.add-btn-premium:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
}

.activities-list-premium {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.activity-item-premium {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(30, 41, 59, 0.5);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 12px;
    transition: all 0.3s ease;
}

.activity-item-premium:hover {
    background: rgba(30, 41, 59, 0.7);
    border-color: rgba(6, 182, 212, 0.2);
}

.activity-icon-premium {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.activity-icon-premium.car {
    background: linear-gradient(135deg, #ef4444, #dc2626);
}

.activity-info-premium {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.activity-name-premium {
    font-weight: 600;
    color: #f1f5f9;
    font-size: 0.9375rem;
}

.activity-time-premium {
    font-size: 0.8125rem;
    color: #64748b;
}

.activity-value-premium {
    font-size: 1.125rem;
    font-weight: 700;
    color: #06b6d4;
}

.activity-unit {
    font-size: 0.75rem;
    color: #64748b;
    font-weight: 600;
    margin-left: 0.25rem;
}

/* Sidebar */
.dashboard-sidebar {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.quick-actions-premium,
.achievements-card-premium,
.suggestions-card-premium {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    padding: 1.5rem;
}

.sidebar-title {
    font-size: 1rem;
    font-weight: 700;
    color: #f1f5f9;
    margin: 0 0 1.5rem 0;
}

.sidebar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.view-all-link {
    font-size: 0.875rem;
    color: #06b6d4;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.view-all-link:hover {
    color: #22d3ee;
}

.ai-badge {
    padding: 0.25rem 0.75rem;
    background: linear-gradient(135deg, #a855f7, #c084fc);
    color: white;
    border-radius: 100px;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.5px;
}

/* Quick Actions */
.action-grid-premium {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.75rem;
}

.action-btn-premium {
    padding: 1.25rem 1rem;
    border-radius: 14px;
    text-decoration: none;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
    font-weight: 600;
    font-size: 0.875rem;
    transition: all 0.3s ease;
    border: 1px solid rgba(148, 163, 184, 0.1);
}

.action-btn-premium i {
    font-size: 1.5rem;
}

.action-primary {
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
}

.action-secondary {
    background: linear-gradient(135deg, #a855f7, #9333ea);
    color: white;
}

.action-tertiary {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
}

.action-quaternary {
    background: linear-gradient(135deg, #ec4899, #db2777);
    color: white;
}

.action-btn-premium:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(6, 182, 212, 0.3);
}

/* Achievements List */
.achievements-list-premium {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.achievement-item-premium {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(30, 41, 59, 0.5);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 12px;
    transition: all 0.3s ease;
}

.achievement-item-premium:hover {
    background: rgba(30, 41, 59, 0.7);
}

.achievement-badge-premium {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    flex-shrink: 0;
}

.achievement-badge-premium.bronze {
    background: linear-gradient(135deg, #f59e0b, #d97706);
}

.achievement-badge-premium.silver {
    background: linear-gradient(135deg, #94a3b8, #64748b);
}

.achievement-badge-premium.gold {
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
}

.achievement-badge-premium.platinum {
    background: linear-gradient(135deg, #e2e8f0, #cbd5e1);
}

.achievement-details-premium {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.achievement-name-premium {
    font-weight: 600;
    color: #f1f5f9;
    font-size: 0.9375rem;
}

.achievement-time-premium {
    font-size: 0.8125rem;
    color: #64748b;
}

.achievement-type-badge {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: rgba(6, 182, 212, 0.1);
    color: #06b6d4;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: 700;
    border: 1px solid rgba(6, 182, 212, 0.2);
}

/* Suggestions */
.suggestions-list-premium {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.suggestion-item-premium {
    padding: 1.25rem;
    background: rgba(30, 41, 59, 0.5);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 12px;
    border-left: 3px solid #06b6d4;
}

.suggestion-item-premium.priority-high {
    border-left-color: #ef4444;
    background: rgba(239, 68, 68, 0.05);
}

.suggestion-item-premium.priority-medium {
    border-left-color: #f59e0b;
    background: rgba(245, 158, 11, 0.05);
}

.suggestion-priority {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.75rem;
    font-weight: 700;
    color: #06b6d4;
    margin-bottom: 0.75rem;
    letter-spacing: 0.5px;
}

.priority-dot {
    width: 8px;
    height: 8px;
    background: #06b6d4;
    border-radius: 50%;
}

.priority-high .priority-dot {
    background: #ef4444;
}

.priority-high {
    color: #ef4444;
}

.priority-medium .priority-dot {
    background: #f59e0b;
}

.priority-medium {
    color: #f59e0b;
}

.suggestion-text-premium {
    color: #cbd5e1;
    font-size: 0.9375rem;
    line-height: 1.6;
    margin: 0 0 1rem 0;
}

.suggestion-impact-premium {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #10b981;
    font-size: 0.875rem;
    font-weight: 600;
}

/* Empty States */
.empty-state-premium, .empty-state-small {
    text-align: center;
    padding: 3rem 2rem;
    color: #64748b;
}

.empty-state-small {
    padding: 2rem 1rem;
}

.empty-state-premium i, .empty-state-small i {
    font-size: 3rem;
    margin-bottom: 1rem;
    display: block;
    opacity: 0.5;
}

.empty-state-small i {
    font-size: 2rem;
}

.empty-state-premium p, .empty-state-small p {
    margin: 0;
    font-size: 0.9375rem;
}

.empty-action {
    display: inline-block;
    margin-top: 1rem;
    padding: 0.75rem 1.5rem;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    text-decoration: none;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.875rem;
    transition: all 0.3s ease;
}

.empty-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(6, 182, 212, 0.3);
}

/* Responsive */
@media (max-width: 768px) {
    .premium-dashboard {
        padding: 1rem;
    }
    
    .hero-banner {
        flex-direction: column;
        text-align: center;
        padding: 2rem;
    }
    
    .hero-title {
        font-size: 2rem;
    }
    
    .premium-stats {
        grid-template-columns: 1fr;
    }
    
    .stat-number {
        font-size: 2rem;
    }
    
    .action-grid-premium {
        grid-template-columns: 1fr;
    }
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\programming\web\eco-footprint-tracker\resources\views/dashboard/index.blade.php ENDPATH**/ ?>