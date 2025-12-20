<div class="leaderboard-table-wrapper">
    <?php if($leaderboard->count() > 0): ?>
        <div class="leaderboard-list">
            <?php $__currentLoopData = $leaderboard; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="leaderboard-entry <?php echo e($entry->user_id == auth()->id() ? 'current-user' : ''); ?>">
                    <div class="entry-rank">
                        <?php if($index < 3): ?>
                            <div class="medal-badge rank-<?php echo e($index + 1); ?>">
                                <?php echo e($index == 0 ? '🥇' : ($index == 1 ? '🥈' : '🥉')); ?>

                            </div>
                        <?php else: ?>
                            <div class="rank-number">#<?php echo e($index + 1); ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="entry-user">
                        <div class="user-avatar">
                            <?php echo e(strtoupper(substr($entry->user->name, 0, 1))); ?>

                        </div>
                        <div class="user-info">
                            <span class="user-name">
                                <?php echo e($entry->user->name); ?>

                                <?php if($entry->user_id == auth()->id()): ?>
                                    <span class="you-badge">YOU</span>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="entry-score">
                        <span class="score-value"><?php echo e(number_format($entry->{$period.'_score'}, 1)); ?></span>
                        <span class="score-unit">kg CO₂</span>
                    </div>
                    
                    <div class="entry-trend">
                        <?php if($entry->current_rank < $entry->previous_rank): ?>
                            <div class="trend-up">
                                <i class="bi bi-arrow-up-circle-fill"></i>
                                <span><?php echo e($entry->previous_rank - $entry->current_rank); ?></span>
                            </div>
                        <?php elseif($entry->current_rank > $entry->previous_rank): ?>
                            <div class="trend-down">
                                <i class="bi bi-arrow-down-circle-fill"></i>
                                <span><?php echo e($entry->current_rank - $entry->previous_rank); ?></span>
                            </div>
                        <?php else: ?>
                            <div class="trend-same">
                                <i class="bi bi-dash-circle-fill"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php else: ?>
        <div class="empty-leaderboard">
            <i class="bi bi-trophy"></i>
            <p>No rankings yet. Be the first to log activities!</p>
            <a href="<?php echo e(route('activities.create')); ?>" class="btn-start">
                <i class="bi bi-plus-circle-fill"></i>
                Start Tracking
            </a>
        </div>
    <?php endif; ?>
</div>

<style>
.leaderboard-table-wrapper {
    padding: 1.5rem;
}

.leaderboard-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.leaderboard-entry {
    background: rgba(30, 41, 59, 0.5);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 16px;
    padding: 1.25rem 1.5rem;
    display: grid;
    grid-template-columns: 80px 1fr 180px 100px;
    align-items: center;
    gap: 1.5rem;
    transition: all 0.3s ease;
}

.leaderboard-entry:hover {
    background: rgba(30, 41, 59, 0.7);
    border-color: rgba(6, 182, 212, 0.3);
    transform: translateX(5px);
}

.leaderboard-entry.current-user {
    background: rgba(6, 182, 212, 0.1);
    border-color: rgba(6, 182, 212, 0.3);
    box-shadow: 0 0 20px rgba(6, 182, 212, 0.2);
}

/* Rank */
.entry-rank {
    display: flex;
    justify-content: center;
}

.medal-badge {
    font-size: 3rem;
    animation: shine 2s ease-in-out infinite;
}

@keyframes shine {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.8; transform: scale(1.1); }
}

.rank-number {
    font-size: 2rem;
    font-weight: 800;
    color: #64748b;
}

/* User */
.entry-user {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.user-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.user-info {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.user-name {
    font-size: 1.0625rem;
    font-weight: 600;
    color: #f1f5f9;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.you-badge {
    padding: 0.25rem 0.75rem;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    border-radius: 100px;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.5px;
}

/* Score */
.entry-score {
    text-align: right;
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.score-value {
    font-size: 1.75rem;
    font-weight: 800;
    color: #f1f5f9;
}

.score-unit {
    font-size: 0.875rem;
    color: #64748b;
}

/* Trend */
.entry-trend {
    display: flex;
    justify-content: center;
}

.trend-up, .trend-down, .trend-same {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1rem;
    font-weight: 600;
}

.trend-up {
    color: #10b981;
}

.trend-down {
    color: #ef4444;
}

.trend-same {
    color: #64748b;
}

.trend-up i, .trend-down i, .trend-same i {
    font-size: 1.5rem;
}

/* Empty State */
.empty-leaderboard {
    text-align: center;
    padding: 5rem 2rem;
    color: #64748b;
}

.empty-leaderboard i {
    font-size: 5rem;
    margin-bottom: 1.5rem;
    display: block;
    opacity: 0.5;
}

.empty-leaderboard p {
    font-size: 1.125rem;
    margin-bottom: 2rem;
}

.btn-start {
    padding: 0.875rem 2rem;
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
}

.btn-start:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
    color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .leaderboard-entry {
        grid-template-columns: 60px 1fr 120px 80px;
        gap: 1rem;
        padding: 1rem;
    }
    
    .medal-badge {
        font-size: 2rem;
    }
    
    .rank-number {
        font-size: 1.5rem;
    }
    
    .user-avatar {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
    
    .score-value {
        font-size: 1.25rem;
    }
}
</style><?php /**PATH C:\programming\web\eco-footprint-tracker\resources\views/leaderboard/partials/table.blade.php ENDPATH**/ ?>