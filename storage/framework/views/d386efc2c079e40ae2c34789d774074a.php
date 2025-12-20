

<?php $__env->startSection('title', 'Achievements '); ?>

<?php $__env->startSection('content'); ?>
<div class="premium-achievements">
    <!-- Header -->
    <div class="achievements-header">
        <div>
            <h2 class="page-title">
                <i class="bi bi-award-fill"></i>
                Achievements
            </h2>
            <p class="page-subtitle">Unlock badges by completing eco-friendly milestones!</p>
        </div>
        <div class="progress-badge">
            <div class="progress-circle">
                <svg viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="45" class="progress-bg"></circle>
                    <circle cx="50" cy="50" r="45" class="progress-fill" style="stroke-dasharray: <?php echo e(($stats['earned'] / $stats['total']) * 283); ?> 283;"></circle>
                </svg>
                <div class="progress-text">
                    <span class="progress-value"><?php echo e($stats['earned']); ?></span>
                    <span class="progress-total">/<?php echo e($stats['total']); ?></span>
                </div>
            </div>
            <span class="progress-label">Unlocked</span>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="tier-stats-grid">
        <div class="tier-stat bronze">
            <div class="tier-icon">
                <i class="bi bi-award-fill"></i>
            </div>
            <div class="tier-info">
                <span class="tier-count"><?php echo e($stats['bronze']); ?></span>
                <span class="tier-label">Bronze</span>
            </div>
        </div>
        <div class="tier-stat silver">
            <div class="tier-icon">
                <i class="bi bi-award-fill"></i>
            </div>
            <div class="tier-info">
                <span class="tier-count"><?php echo e($stats['silver']); ?></span>
                <span class="tier-label">Silver</span>
            </div>
        </div>
        <div class="tier-stat gold">
            <div class="tier-icon">
                <i class="bi bi-award-fill"></i>
            </div>
            <div class="tier-info">
                <span class="tier-count"><?php echo e($stats['gold']); ?></span>
                <span class="tier-label">Gold</span>
            </div>
        </div>
        <div class="tier-stat platinum">
            <div class="tier-icon">
                <i class="bi bi-award-fill"></i>
            </div>
            <div class="tier-info">
                <span class="tier-count"><?php echo e($stats['platinum']); ?></span>
                <span class="tier-label">Platinum</span>
            </div>
        </div>
    </div>

    <!-- Earned Achievements -->
    <?php if($earnedAchievements->count() > 0): ?>
        <div class="section-divider">
            <div class="divider-line"></div>
            <h4 class="section-title">
                <i class="bi bi-star-fill"></i>
                Unlocked Achievements
            </h4>
            <div class="divider-line"></div>
        </div>

        <div class="achievements-grid">
            <?php $__currentLoopData = $earnedAchievements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $achievement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="achievement-card earned">
                    <div class="achievement-glow"></div>
                    <div class="achievement-content">
                        <div class="achievement-badge" style="background: <?php echo e($achievement->badge_gradient); ?>">
                            <span class="badge-icon"><?php echo e($achievement->badge_icon); ?></span>
                            <div class="badge-sparkle"></div>
                        </div>
                        <h5 class="achievement-name"><?php echo e($achievement->badge_name); ?></h5>
                        <p class="achievement-description"><?php echo e($achievement->badge_description); ?></p>
                        <div class="achievement-footer">
                            <span class="tier-badge <?php echo e($achievement->badge_type); ?>">
                                <?php echo e(strtoupper($achievement->badge_type)); ?>

                            </span>
                            <span class="unlock-time">
                                <i class="bi bi-check-circle-fill"></i>
                                <?php echo e($achievement->time_since); ?>

                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <!-- Locked Achievements -->
    <?php if(count($lockedAchievements) > 0): ?>
        <div class="section-divider">
            <div class="divider-line"></div>
            <h4 class="section-title locked-title">
                <i class="bi bi-lock-fill"></i>
                Locked Achievements
            </h4>
            <div class="divider-line"></div>
        </div>

        <div class="achievements-grid">
            <?php $__currentLoopData = $lockedAchievements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $achievement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="achievement-card locked">
                    <div class="achievement-content">
                        <div class="achievement-badge locked-badge">
                            <span class="badge-icon">🔒</span>
                        </div>
                        <h5 class="achievement-name"><?php echo e($achievement['name']); ?></h5>
                        <p class="achievement-description"><?php echo e($achievement['description']); ?></p>
                        <div class="achievement-footer">
                            <span class="tier-badge locked-tier">
                                <?php echo e(strtoupper($achievement['type'])); ?>

                            </span>
                            <span class="unlock-time locked-time">
                                <i class="bi bi-lock"></i>
                                Keep working!
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <!-- Empty State -->
    <?php if($earnedAchievements->count() == 0): ?>
        <div class="empty-achievements">
            <div class="empty-icon">
                <i class="bi bi-award"></i>
            </div>
            <h4>No Achievements Yet</h4>
            <p>Start logging activities to unlock your first badge!</p>
            <a href="<?php echo e(route('activities.create')); ?>" class="btn-start-earning">
                <i class="bi bi-plus-circle-fill"></i>
                Log Your First Activity
            </a>
        </div>
    <?php endif; ?>
</div>

<style>
.premium-achievements {
    max-width: 1400px;
    margin: 0 auto;
    padding: 2rem;
}

/* Header */
.achievements-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 2rem;
    flex-wrap: wrap;
    gap: 2rem;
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

/* Progress Badge */
.progress-badge {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
}

.progress-circle {
    position: relative;
    width: 100px;
    height: 100px;
}

.progress-circle svg {
    width: 100%;
    height: 100%;
    transform: rotate(-90deg);
}

.progress-bg {
    fill: none;
    stroke: rgba(100, 116, 139, 0.2);
    stroke-width: 8;
}

.progress-fill {
    fill: none;
    stroke: url(#gradient);
    stroke-width: 8;
    stroke-linecap: round;
    transition: stroke-dasharray 0.5s ease;
}

.progress-circle::before {
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    border-radius: 50%;
    opacity: 0.1;
}

.progress-text {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
}

.progress-value {
    font-size: 2rem;
    font-weight: 800;
    color: #f59e0b;
    display: block;
    line-height: 1;
}

.progress-total {
    font-size: 1rem;
    color: #64748b;
}

.progress-label {
    font-size: 0.875rem;
    color: #94a3b8;
    font-weight: 600;
}

/* Tier Stats Grid */
.tier-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.5rem;
    margin-bottom: 3rem;
}

.tier-stat {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    padding: 2rem;
    display: flex;
    align-items: center;
    gap: 1.5rem;
    transition: all 0.3s ease;
}

.tier-stat:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
}

.tier-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
}

.tier-stat.bronze .tier-icon {
    background: linear-gradient(135deg, #CD7F32, #8B5A28);
    color: white;
}

.tier-stat.silver .tier-icon {
    background: linear-gradient(135deg, #C0C0C0, #808080);
    color: white;
}

.tier-stat.gold .tier-icon {
    background: linear-gradient(135deg, #FFD700, #FFA500);
    color: white;
}

.tier-stat.platinum .tier-icon {
    background: linear-gradient(135deg, #E5E4E2, #B8B8B8);
    color: white;
}

.tier-info {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.tier-count {
    font-size: 2rem;
    font-weight: 800;
    color: #f1f5f9;
}

.tier-label {
    font-size: 0.9375rem;
    color: #64748b;
    font-weight: 600;
}

/* Section Divider */
.section-divider {
    display: flex;
    align-items: center;
    gap: 2rem;
    margin: 3rem 0 2rem;
}

.divider-line {
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(148, 163, 184, 0.2), transparent);
}

.section-title {
    color: #f1f5f9;
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    white-space: nowrap;
}

.section-title i {
    color: #f59e0b;
}

.locked-title i {
    color: #64748b;
}

/* Achievements Grid */
.achievements-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.achievement-card {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 24px;
    overflow: hidden;
    transition: all 0.3s ease;
    position: relative;
}

.achievement-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.4);
}

.achievement-card.earned {
    border-color: rgba(245, 158, 11, 0.3);
}

.achievement-glow {
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(245, 158, 11, 0.1) 0%, transparent 70%);
    animation: rotate 10s linear infinite;
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.achievement-content {
    position: relative;
    padding: 2.5rem 2rem;
    text-align: center;
}

.achievement-badge {
    width: 120px;
    height: 120px;
    margin: 0 auto 1.5rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
}

.achievement-card.earned .achievement-badge {
    animation: glow 3s ease-in-out infinite;
}

@keyframes glow {
    0%, 100% { box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3); }
    50% { box-shadow: 0 8px 32px rgba(245, 158, 11, 0.6), 0 0 40px rgba(245, 158, 11, 0.3); }
}

.locked-badge {
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
    opacity: 0.5;
}

.badge-icon {
    font-size: 4rem;
}

.badge-sparkle {
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.3), transparent);
}

.achievement-name {
    font-size: 1.25rem;
    font-weight: 700;
    color: #f1f5f9;
    margin: 0 0 0.75rem 0;
}

.achievement-card.locked .achievement-name {
    color: #94a3b8;
}

.achievement-description {
    color: #94a3b8;
    font-size: 0.9375rem;
    line-height: 1.6;
    margin: 0 0 1.5rem 0;
}

.achievement-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1rem;
    border-top: 1px solid rgba(148, 163, 184, 0.1);
}

.tier-badge {
    padding: 0.375rem 0.875rem;
    border-radius: 100px;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.5px;
}

.tier-badge.bronze {
    background: linear-gradient(135deg, rgba(205, 127, 50, 0.2), rgba(139, 90, 40, 0.2));
    color: #CD7F32;
    border: 1px solid rgba(205, 127, 50, 0.3);
}

.tier-badge.silver {
    background: linear-gradient(135deg, rgba(192, 192, 192, 0.2), rgba(128, 128, 128, 0.2));
    color: #C0C0C0;
    border: 1px solid rgba(192, 192, 192, 0.3);
}

.tier-badge.gold {
    background: linear-gradient(135deg, rgba(255, 215, 0, 0.2), rgba(255, 165, 0, 0.2));
    color: #FFD700;
    border: 1px solid rgba(255, 215, 0, 0.3);
}

.tier-badge.platinum {
    background: linear-gradient(135deg, rgba(229, 228, 226, 0.2), rgba(184, 184, 184, 0.2));
    color: #E5E4E2;
    border: 1px solid rgba(229, 228, 226, 0.3);
}

.tier-badge.locked-tier {
    background: rgba(100, 116, 139, 0.2);
    color: #64748b;
    border: 1px solid rgba(100, 116, 139, 0.3);
}

.unlock-time {
    font-size: 0.8125rem;
    color: #10b981;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.locked-time {
    color: #64748b;
}

/* Empty State */
.empty-achievements {
    text-align: center;
    padding: 5rem 2rem;
}

.empty-icon {
    font-size: 6rem;
    color: #64748b;
    opacity: 0.5;
    margin-bottom: 2rem;
}

.empty-achievements h4 {
    color: #cbd5e1;
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.empty-achievements p {
    color: #64748b;
    font-size: 1.125rem;
    margin-bottom: 2.5rem;
}

.btn-start-earning {
    padding: 1rem 2.5rem;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 700;
    font-size: 1.0625rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
}

.btn-start-earning:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
    color: white;
}

/* Locked Cards */
.achievement-card.locked {
    opacity: 0.7;
}

.achievement-card.locked:hover {
    opacity: 0.85;
}

/* Responsive */
@media (max-width: 1200px) {
    .achievements-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    }
}

@media (max-width: 768px) {
    .premium-achievements {
        padding: 1rem;
    }
    
    .tier-stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .achievements-grid {
        grid-template-columns: 1fr;
    }
    
    .achievements-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .section-divider {
        flex-direction: column;
        text-align: center;
    }
}

/* SVG Gradient Definition */
svg defs {
    display: none;
}
</style>

<!-- SVG Gradient for Progress Circle -->
<svg width="0" height="0">
    <defs>
        <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="0%" style="stop-color:#f59e0b;stop-opacity:1" />
            <stop offset="100%" style="stop-color:#d97706;stop-opacity:1" />
        </linearGradient>
    </defs>
</svg>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\programming\web\eco-footprint-tracker\resources\views/achievements/index.blade.php ENDPATH**/ ?>