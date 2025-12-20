<div class="advanced-leaderboard-wrapper">
    <?php if($leaderboard->count() > 0): ?>
        <div class="leaderboard-list">
            <?php $__currentLoopData = $leaderboard; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $actualRank = $entry->current_rank; // Use the actual rank from database
                    $isTopThree = $actualRank <= 3;
                    $isCurrentUser = $entry->user_id == auth()->id();
                ?>
                
                <div class="leaderboard-entry <?php echo e($isCurrentUser ? 'current-user' : ''); ?> <?php echo e($isTopThree ? 'top-three' : ''); ?>">
                    <!-- Rank Column -->
                    <div class="entry-rank">
                        <?php if($actualRank == 1): ?>
                            <div class="medal-badge rank-1">
                                <div class="medal-glow"></div>
                                <span class="medal-icon">🥇</span>
                            </div>
                        <?php elseif($actualRank == 2): ?>
                            <div class="medal-badge rank-2">
                                <div class="medal-glow"></div>
                                <span class="medal-icon">🥈</span>
                            </div>
                        <?php elseif($actualRank == 3): ?>
                            <div class="medal-badge rank-3">
                                <div class="medal-glow"></div>
                                <span class="medal-icon">🥉</span>
                            </div>
                        <?php else: ?>
                            <div class="rank-number-badge">
                                <span class="rank-hash">#</span>
                                <span class="rank-num"><?php echo e($actualRank); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- User Info Column -->
                    <div class="entry-user">
                        <div class="user-avatar-container">
                            <?php if($entry->user->avatar): ?>
                                <img src="<?php echo e(asset('storage/' . $entry->user->avatar)); ?>" alt="<?php echo e($entry->user->name); ?>" class="user-avatar-img">
                            <?php else: ?>
                                <div class="user-avatar-initial">
                                    <?php echo e(strtoupper(substr($entry->user->name, 0, 1))); ?>

                                </div>
                            <?php endif; ?>
                            <?php if($isTopThree): ?>
                                <div class="rank-indicator rank-<?php echo e($actualRank); ?>"></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="user-details">
                            <div class="user-name-row">
                                <span class="user-name"><?php echo e($entry->user->name); ?></span>
                                <?php if($isCurrentUser): ?>
                                    <span class="you-badge">YOU</span>
                                <?php endif; ?>
                                <?php if($actualRank == 1): ?>
                                    <span class="champion-badge">👑 CHAMPION</span>
                                <?php endif; ?>
                            </div>
                            <div class="user-meta">
                                <span class="meta-item">
                                    <i class="bi bi-calendar-check"></i>
                                    <?php echo e($entry->user->days_tracked ?? 0); ?> days tracked
                                </span>
                                <span class="meta-divider">•</span>
                                <span class="meta-item">
                                    <i class="bi bi-fire"></i>
                                    <?php echo e($entry->user->current_streak ?? 0); ?> day streak
                                </span>
                                <?php if(($entry->user->achievements_count ?? 0) > 0): ?>
                                    <span class="meta-divider">•</span>
                                    <span class="meta-item">
                                        <i class="bi bi-award"></i>
                                        <?php echo e($entry->user->achievements_count); ?> badges
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Stats Grid -->
                    <div class="entry-stats-grid">
                        <div class="stat-item">
                            <span class="stat-label">Score</span>
                            <span class="stat-value primary"><?php echo e(number_format($entry->{$period.'_score'}, 1)); ?></span>
                            <span class="stat-unit">kg CO₂</span>
                        </div>
                        
                        <div class="stat-item">
                            <span class="stat-label">Trees Saved</span>
                            <span class="stat-value success"><?php echo e(number_format(($entry->{$period.'_score'} / 21), 1)); ?></span>
                            <span class="stat-unit">trees</span>
                        </div>
                        
                        <?php if($period != 'daily'): ?>
                            <div class="stat-item">
                                <span class="stat-label">Avg/Day</span>
                                <span class="stat-value info">
                                    <?php if($period == 'weekly'): ?>
                                        <?php echo e(number_format($entry->weekly_score / 7, 1)); ?>

                                    <?php elseif($period == 'monthly'): ?>
                                        <?php echo e(number_format($entry->monthly_score / 30, 1)); ?>

                                    <?php else: ?>
                                        <?php echo e(number_format($entry->all_time_score / max($entry->user->days_tracked ?? 1, 1), 1)); ?>

                                    <?php endif; ?>
                                </span>
                                <span class="stat-unit">kg</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Trend & Actions -->
                    <div class="entry-actions">
                        <div class="trend-indicator">
                            <?php if($entry->current_rank < $entry->previous_rank): ?>
                                <div class="trend-change up">
                                    <i class="bi bi-arrow-up-circle-fill"></i>
                                    <span class="trend-value">+<?php echo e($entry->previous_rank - $entry->current_rank); ?></span>
                                </div>
                                <span class="trend-label improving">Improving!</span>
                            <?php elseif($entry->current_rank > $entry->previous_rank): ?>
                                <div class="trend-change down">
                                    <i class="bi bi-arrow-down-circle-fill"></i>
                                    <span class="trend-value">-<?php echo e($entry->current_rank - $entry->previous_rank); ?></span>
                                </div>
                                <span class="trend-label declining">Keep going</span>
                            <?php else: ?>
                                <div class="trend-change stable">
                                    <i class="bi bi-dash-circle-fill"></i>
                                </div>
                                <span class="trend-label">Stable</span>
                            <?php endif; ?>
                        </div>
                        
                        <?php if(!$isCurrentUser): ?>
                            <button class="btn-compare" onclick="alert('Compare feature coming soon!')">
                                <i class="bi bi-arrow-left-right"></i>
                                Compare
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <!-- Leaderboard Footer Stats -->
        <div class="leaderboard-footer-stats">
            <div class="footer-stat">
                <i class="bi bi-people-fill"></i>
                <div>
                    <span class="footer-stat-value"><?php echo e($leaderboard->count()); ?></span>
                    <span class="footer-stat-label">Total Competitors</span>
                </div>
            </div>
            <div class="footer-stat">
                <i class="bi bi-graph-down-arrow"></i>
                <div>
                    <span class="footer-stat-value"><?php echo e(number_format($leaderboard->sum($period.'_score'), 0)); ?></span>
                    <span class="footer-stat-label">Total CO₂ (kg)</span>
                </div>
            </div>
            <div class="footer-stat">
                <i class="bi bi-tree-fill"></i>
                <div>
                    <span class="footer-stat-value"><?php echo e(number_format($leaderboard->sum($period.'_score') / 21, 0)); ?></span>
                    <span class="footer-stat-label">Trees Saved</span>
                </div>
            </div>
            <div class="footer-stat">
                <i class="bi bi-trophy-fill"></i>
                <div>
                    <span class="footer-stat-value"><?php echo e(number_format($leaderboard->first()->{$period.'_score'}, 1)); ?></span>
                    <span class="footer-stat-label">Best Score</span>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-leaderboard">
            <div class="empty-icon">
                <i class="bi bi-trophy"></i>
            </div>
            <h4>No Rankings Yet</h4>
            <p>Be the first to log activities and claim the top spot!</p>
            <a href="<?php echo e(route('activities.create')); ?>" class="btn-start">
                <i class="bi bi-plus-circle-fill"></i>
                Start Tracking Now
            </a>
        </div>
    <?php endif; ?>
</div>

<style>
.advanced-leaderboard-wrapper {
    padding: 1.5rem;
}

.leaderboard-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-bottom: 2rem;
}

/* Entry Card */
.leaderboard-entry {
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.6) 0%, rgba(15, 23, 42, 0.6) 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    padding: 1.75rem 2rem;
    display: grid;
    grid-template-columns: 100px 2fr 3fr 200px;
    align-items: center;
    gap: 2rem;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.leaderboard-entry::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: transparent;
    transition: all 0.3s ease;
}

.leaderboard-entry:hover {
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.8) 100%);
    border-color: rgba(6, 182, 212, 0.3);
    transform: translateX(8px);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}

.leaderboard-entry.top-three::before {
    background: linear-gradient(180deg, #f59e0b, #d97706);
}

.leaderboard-entry.current-user {
    background: linear-gradient(135deg, rgba(6, 182, 212, 0.15) 0%, rgba(8, 145, 178, 0.1) 100%);
    border-color: rgba(6, 182, 212, 0.4);
    box-shadow: 0 0 30px rgba(6, 182, 212, 0.2);
}

.leaderboard-entry.current-user::before {
    background: linear-gradient(180deg, #06b6d4, #0891b2);
}

/* Rank */
.entry-rank {
    display: flex;
    justify-content: center;
    align-items: center;
}

.medal-badge {
    position: relative;
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.medal-glow {
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    animation: pulse-glow 2s ease-in-out infinite;
}

.medal-badge.rank-1 .medal-glow {
    background: radial-gradient(circle, rgba(255, 215, 0, 0.3) 0%, transparent 70%);
}

.medal-badge.rank-2 .medal-glow {
    background: radial-gradient(circle, rgba(192, 192, 192, 0.3) 0%, transparent 70%);
}

.medal-badge.rank-3 .medal-glow {
    background: radial-gradient(circle, rgba(205, 127, 50, 0.3) 0%, transparent 70%);
}

.medal-icon {
    font-size: 4rem;
    animation: bounce-medal 2s ease-in-out infinite;
    position: relative;
    z-index: 2;
}

@keyframes pulse-glow {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.2); opacity: 0.7; }
}

@keyframes bounce-medal {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
}

.rank-number-badge {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.25rem;
}

.rank-hash {
    font-size: 1.25rem;
    color: #64748b;
    font-weight: 700;
}

.rank-num {
    font-size: 2.5rem;
    font-weight: 900;
    color: #94a3b8;
    line-height: 1;
}

/* User Info */
.entry-user {
    display: flex;
    align-items: center;
    gap: 1.25rem;
}

.user-avatar-container {
    position: relative;
    flex-shrink: 0;
}

.user-avatar-img,
.user-avatar-initial {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    object-fit: cover;
}

.user-avatar-initial {
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 1.75rem;
    border: 3px solid rgba(6, 182, 212, 0.3);
}

.rank-indicator {
    position: absolute;
    bottom: -4px;
    right: -4px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: 3px solid #0f172a;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
}

.rank-indicator.rank-1 {
    background: linear-gradient(135deg, #FFD700, #FFA500);
}

.rank-indicator.rank-2 {
    background: linear-gradient(135deg, #C0C0C0, #808080);
}

.rank-indicator.rank-3 {
    background: linear-gradient(135deg, #CD7F32, #8B5A28);
}

.user-details {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.user-name-row {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
}

.user-name {
    font-size: 1.125rem;
    font-weight: 700;
    color: #f1f5f9;
}

.you-badge {
    padding: 0.25rem 0.75rem;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    border-radius: 100px;
    font-size: 0.6875rem;
    font-weight: 800;
    letter-spacing: 1px;
}

.champion-badge {
    padding: 0.25rem 0.875rem;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    border-radius: 100px;
    font-size: 0.6875rem;
    font-weight: 800;
    letter-spacing: 0.5px;
    animation: shimmer 2s ease-in-out infinite;
}

@keyframes shimmer {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.85; }
}

.user-meta {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
}

.meta-item {
    font-size: 0.8125rem;
    color: #94a3b8;
    display: flex;
    align-items: center;
    gap: 0.375rem;
}

.meta-item i {
    color: #64748b;
    font-size: 0.875rem;
}

.meta-divider {
    color: #475569;
}

/* Stats Grid */
.entry-stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
}

.stat-item {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.stat-label {
    font-size: 0.75rem;
    color: #64748b;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-value {
    font-size: 1.5rem;
    font-weight: 800;
    line-height: 1;
}

.stat-value.primary {
    color: #f1f5f9;
}

.stat-value.success {
    color: #10b981;
}

.stat-value.info {
    color: #06b6d4;
}

.stat-unit {
    font-size: 0.75rem;
    color: #64748b;
}

/* Actions */
.entry-actions {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    align-items: center;
}

.trend-indicator {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
}

.trend-change {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 700;
}

.trend-change i {
    font-size: 2rem;
}

.trend-change.up {
    color: #10b981;
}

.trend-change.down {
    color: #ef4444;
}

.trend-change.stable {
    color: #64748b;
}

.trend-value {
    font-size: 1.125rem;
}

.trend-label {
    font-size: 0.75rem;
    padding: 0.25rem 0.75rem;
    border-radius: 100px;
    font-weight: 600;
}

.trend-label.improving {
    background: rgba(16, 185, 129, 0.2);
    color: #10b981;
}

.trend-label.declining {
    background: rgba(239, 68, 68, 0.2);
    color: #ef4444;
}

.btn-compare {
    padding: 0.5rem 1rem;
    background: rgba(30, 41, 59, 0.8);
    border: 1px solid rgba(148, 163, 184, 0.2);
    color: #cbd5e1;
    border-radius: 8px;
    font-size: 0.8125rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-compare:hover {
    background: rgba(6, 182, 212, 0.2);
    border-color: rgba(6, 182, 212, 0.4);
    color: #06b6d4;
}

/* Footer Stats */
.leaderboard-footer-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.5rem;
    padding: 2rem;
    background: rgba(30, 41, 59, 0.3);
    border-radius: 16px;
    border: 1px solid rgba(148, 163, 184, 0.1);
}

.footer-stat {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.footer-stat i {
    font-size: 2rem;
    color: #06b6d4;
}

.footer-stat-value {
    font-size: 1.5rem;
    font-weight: 800;
    color: #f1f5f9;
    display: block;
}

.footer-stat-label {
    font-size: 0.8125rem;
    color: #64748b;
}

/* Empty State */
.empty-leaderboard {
    text-align: center;
    padding: 5rem 2rem;
}

.empty-icon {
    font-size: 6rem;
    color: #64748b;
    opacity: 0.5;
    margin-bottom: 2rem;
}

.empty-leaderboard h4 {
    font-size: 1.75rem;
    font-weight: 700;
    color: #cbd5e1;
    margin-bottom: 1rem;
}

.empty-leaderboard p {
    font-size: 1.125rem;
    color: #64748b;
    margin-bottom: 2.5rem;
}

.btn-start {
    padding: 1rem 2.5rem;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
}

.btn-start:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
    color: white;
}

/* Responsive */
@media (max-width: 1200px) {
    .leaderboard-entry {
        grid-template-columns: 80px 1fr 2fr 160px;
        gap: 1.5rem;
    }
    
    .entry-stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
}

@media (max-width: 768px) {
    .leaderboard-entry {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        padding: 1.5rem;
    }
    
    .entry-stats-grid {
        grid-template-columns: repeat(3, 1fr);
    }
    
    .entry-actions {
        flex-direction: row;
        justify-content: space-between;
    }
    
    .leaderboard-footer-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .medal-icon {
        font-size: 3rem;
    }
}
</style><?php /**PATH C:\programming\web\eco-footprint-tracker\resources\views/leaderboard/partials/table.blade.php ENDPATH**/ ?>