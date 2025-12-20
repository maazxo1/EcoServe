

<?php $__env->startSection('title', 'Achievements - Eco Footprint Tracker'); ?>

<?php $__env->startSection('content'); ?>
<div class="ultra-premium-achievements">
    <!-- Hero Header with Animated Background -->
    <div class="achievements-hero">
        <div class="hero-background">
            <div class="floating-particle"></div>
            <div class="floating-particle"></div>
            <div class="floating-particle"></div>
            <div class="floating-particle"></div>
            <div class="floating-particle"></div>
        </div>
        
        <div class="hero-content">
            <div class="hero-left">
                <div class="hero-badge">
                    <i class="bi bi-award-fill"></i>
                </div>
                <div class="hero-text">
                    <h1 class="hero-title">Achievement Collection</h1>
                    <p class="hero-subtitle">Track your eco-journey milestones & unlock exclusive badges</p>
                </div>
            </div>
            
            <div class="hero-stats-row">
                <div class="hero-stat-card">
                    <div class="stat-icon gradient-gold">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-value"><?php echo e($stats['earned']); ?>/<?php echo e($stats['total']); ?></span>
                        <span class="stat-label">Unlocked</span>
                    </div>
                </div>
                
                <div class="hero-stat-card">
                    <div class="stat-icon gradient-purple">
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-value"><?php echo e(number_format($totalPoints)); ?></span>
                        <span class="stat-label">Total Points</span>
                    </div>
                </div>
                
                <div class="hero-stat-card">
                    <div class="stat-icon gradient-cyan">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-value"><?php echo e(round(($stats['earned'] / $stats['total']) * 100)); ?>%</span>
                        <span class="stat-label">Progress</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tier Progress Dashboard -->
    <div class="tier-dashboard">
        <div class="dashboard-title">
            <h3>Achievement Tiers</h3>
            <p>Collect badges across all difficulty tiers</p>
        </div>
        
        <div class="tier-grid">
            <div class="tier-card bronze-tier">
                <div class="tier-card-header">
                    <div class="tier-medal">🥉</div>
                    <h4>Bronze</h4>
                </div>
                <div class="tier-progress">
                    <div class="progress-circle-small">
                        <svg viewBox="0 0 36 36">
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" 
                                  fill="none" stroke="#2d3748" stroke-width="3"/>
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" 
                                  fill="none" stroke="#CD7F32" stroke-width="3" 
                                  stroke-dasharray="<?php echo e($stats['bronze'] * 10); ?>, 100"/>
                        </svg>
                        <span class="circle-value"><?php echo e($stats['bronze']); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="tier-card silver-tier">
                <div class="tier-card-header">
                    <div class="tier-medal">🥈</div>
                    <h4>Silver</h4>
                </div>
                <div class="tier-progress">
                    <div class="progress-circle-small">
                        <svg viewBox="0 0 36 36">
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" 
                                  fill="none" stroke="#2d3748" stroke-width="3"/>
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" 
                                  fill="none" stroke="#C0C0C0" stroke-width="3" 
                                  stroke-dasharray="<?php echo e($stats['silver'] * 10); ?>, 100"/>
                        </svg>
                        <span class="circle-value"><?php echo e($stats['silver']); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="tier-card gold-tier">
                <div class="tier-card-header">
                    <div class="tier-medal">🥇</div>
                    <h4>Gold</h4>
                </div>
                <div class="tier-progress">
                    <div class="progress-circle-small">
                        <svg viewBox="0 0 36 36">
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" 
                                  fill="none" stroke="#2d3748" stroke-width="3"/>
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" 
                                  fill="none" stroke="#FFD700" stroke-width="3" 
                                  stroke-dasharray="<?php echo e($stats['gold'] * 10); ?>, 100"/>
                        </svg>
                        <span class="circle-value"><?php echo e($stats['gold']); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="tier-card platinum-tier">
                <div class="tier-card-header">
                    <div class="tier-medal">💎</div>
                    <h4>Platinum</h4>
                </div>
                <div class="tier-progress">
                    <div class="progress-circle-small">
                        <svg viewBox="0 0 36 36">
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" 
                                  fill="none" stroke="#2d3748" stroke-width="3"/>
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" 
                                  fill="none" stroke="#E5E4E2" stroke-width="3" 
                                  stroke-dasharray="<?php echo e($stats['platinum'] * 10); ?>, 100"/>
                        </svg>
                        <span class="circle-value"><?php echo e($stats['platinum']); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Navigation -->
    <div class="category-navigation">
        <div class="category-scroll">
            <button class="category-pill active" data-category="all">
                <span class="pill-icon">🏆</span>
                <span class="pill-text">All Achievements</span>
                <span class="pill-count"><?php echo e($stats['total']); ?></span>
            </button>
            
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button class="category-pill" data-category="<?php echo e($key); ?>">
                    <span class="pill-text"><?php echo e($label); ?></span>
                    <span class="pill-count">
                        <?php echo e($earnedAchievements->where('category', $key)->count() + $lockedAchievements->where('category', $key)->count()); ?>

                    </span>
                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <!-- Unlocked Achievements Section -->
    <?php if($earnedAchievements->count() > 0): ?>
        <div class="achievements-section">
            <div class="section-header">
                <div class="section-title-group">
                    <div class="section-icon unlocked">✨</div>
                    <div>
                        <h2 class="section-title">Unlocked Achievements</h2>
                        <p class="section-subtitle"><?php echo e($earnedAchievements->count()); ?> badges earned</p>
                    </div>
                </div>
            </div>

            <div class="achievements-masonry">
                <?php $__currentLoopData = $earnedAchievements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $achievement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="achievement-card-pro earned" data-category="<?php echo e($achievement->category); ?>">
                        <!-- Rarity Corner -->
                        <div class="rarity-corner <?php echo e(strtolower($achievement->rarity)); ?>">
                            <span><?php echo e($achievement->rarity); ?></span>
                        </div>
                        
                        <!-- Glow Effect -->
                        <div class="card-glow-effect"></div>
                        
                        <!-- Card Content -->
                        <div class="achievement-visual">
                            <div class="badge-container" style="background: <?php echo e($achievement->badge_gradient); ?>">
                                <div class="badge-shine"></div>
                                <span class="badge-emoji"><?php echo e($achievement->badge_icon); ?></span>
                            </div>
                        </div>
                        
                        <div class="achievement-details">
                            <h3 class="achievement-title"><?php echo e($achievement->name); ?></h3>
                            <p class="achievement-desc"><?php echo e($achievement->description); ?></p>
                            
                            <div class="achievement-meta">
                                <div class="meta-item points">
                                    <i class="bi bi-star-fill"></i>
                                    <span><?php echo e($achievement->points_earned ?? $achievement->points); ?> pts</span>
                                </div>
                                <div class="meta-item time">
                                    <i class="bi bi-clock-fill"></i>
                                    <span><?php echo e($achievement->time_since); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Checkmark Badge -->
                        <div class="earned-checkmark">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Locked Achievements Section -->
    <?php if($lockedAchievements->count() > 0): ?>
        <div class="achievements-section locked-section">
            <div class="section-header">
                <div class="section-title-group">
                    <div class="section-icon locked">🔒</div>
                    <div>
                        <h2 class="section-title">Locked Challenges</h2>
                        <p class="section-subtitle"><?php echo e($lockedAchievements->count()); ?> badges to unlock</p>
                    </div>
                </div>
            </div>

            <div class="achievements-masonry">
                <?php $__currentLoopData = $lockedAchievements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $achievement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="achievement-card-pro locked" data-category="<?php echo e($achievement->category); ?>">
                        <!-- Rarity Corner -->
                        <div class="rarity-corner locked-rarity">
                            <span><?php echo e($achievement->rarity); ?></span>
                        </div>
                        
                        <!-- Card Content -->
                        <div class="achievement-visual">
                            <div class="badge-container locked-badge">
                                <span class="badge-emoji">🔒</span>
                            </div>
                        </div>
                        
                        <div class="achievement-details">
                            <h3 class="achievement-title"><?php echo e($achievement->name); ?></h3>
                            <p class="achievement-desc"><?php echo e($achievement->description); ?></p>
                            
                            <!-- Progress Bar -->
                            <div class="progress-tracker">
                                <div class="progress-header">
                                    <span class="progress-text">Progress</span>
                                    <span class="progress-numbers"><?php echo e($achievement->progress_current); ?>/<?php echo e($achievement->progress_required); ?></span>
                                </div>
                                <div class="progress-bar-modern">
                                    <div class="progress-fill-modern" style="width: <?php echo e($achievement->progress_percentage); ?>%">
                                        <div class="progress-shimmer"></div>
                                    </div>
                                </div>
                                <div class="progress-footer">
                                    <span class="progress-percent"><?php echo e($achievement->progress_percentage); ?>%</span>
                                    <?php if($achievement->progress_percentage >= 80): ?>
                                        <span class="almost-badge">🔥 Almost there!</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="achievement-meta">
                                <div class="meta-item points locked-points">
                                    <i class="bi bi-star"></i>
                                    <span><?php echo e($achievement->points); ?> pts</span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Empty State -->
    <?php if($earnedAchievements->count() == 0 && $lockedAchievements->count() == 0): ?>
        <div class="empty-state-pro">
            <div class="empty-animation">
                <div class="empty-circle pulse-1"></div>
                <div class="empty-circle pulse-2"></div>
                <div class="empty-circle pulse-3"></div>
                <div class="empty-icon">🏆</div>
            </div>
            <h3>Your Achievement Journey Begins</h3>
            <p>Start tracking your eco-activities to unlock amazing badges and rewards!</p>
            <a href="<?php echo e(route('activities.create')); ?>" class="cta-button-pro">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Log Your First Activity</span>
                <div class="button-shine"></div>
            </a>
        </div>
    <?php endif; ?>>
</div>

<!-- Achievement Unlock Modal -->
<?php if(session('achievement_unlocked')): ?>
    <div class="unlock-modal-overlay" id="unlockModal">
        <div class="unlock-modal-content">
            <div class="modal-particles">
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
            </div>
            
            <div class="unlock-header">
                <h2>🎉 Achievement Unlocked!</h2>
            </div>
            
            <?php $__currentLoopData = session('achievement_unlocked'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $newAchievement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="unlocked-showcase">
                    <div class="showcase-badge" style="background: <?php echo e($newAchievement->badge_gradient); ?>">
                        <div class="badge-rays"></div>
                        <span class="showcase-icon"><?php echo e($newAchievement->badge_icon); ?></span>
                    </div>
                    
                    <h3 class="unlock-name"><?php echo e($newAchievement->name); ?></h3>
                    <p class="unlock-desc"><?php echo e($newAchievement->description); ?></p>
                    
                    <div class="unlock-reward">
                        <div class="reward-badge">
                            <i class="bi bi-star-fill"></i>
                            <span>+<?php echo e($newAchievement->points); ?> Points</span>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
            <button class="modal-close-btn" onclick="closeUnlockModal()">
                <span>Continue</span>
                <i class="bi bi-arrow-right"></i>
            </button>
        </div>
    </div>
<?php endif; ?>

<style>
/* Base Styles */
.ultra-premium-achievements {
    max-width: 1600px;
    margin: 0 auto;
    padding: 0;
    background: #0a0e1a;
    min-height: 100vh;
}

/* Hero Section */
.achievements-hero {
    position: relative;
    background: linear-gradient(135deg, #1a1f35 0%, #0f1419 100%);
    border-bottom: 1px solid rgba(99, 102, 241, 0.1);
    overflow: hidden;
    padding: 4rem 3rem;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    opacity: 0.4;
}

.floating-particle {
    position: absolute;
    width: 4px;
    height: 4px;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    border-radius: 50%;
    animation: float 15s infinite ease-in-out;
}

.floating-particle:nth-child(1) {
    top: 20%;
    left: 10%;
    animation-delay: 0s;
}

.floating-particle:nth-child(2) {
    top: 60%;
    left: 80%;
    animation-delay: 2s;
}

.floating-particle:nth-child(3) {
    top: 40%;
    left: 50%;
    animation-delay: 4s;
}

.floating-particle:nth-child(4) {
    top: 80%;
    left: 30%;
    animation-delay: 6s;
}

.floating-particle:nth-child(5) {
    top: 10%;
    left: 70%;
    animation-delay: 8s;
}

@keyframes float {
    0%, 100% { transform: translateY(0) translateX(0); }
    25% { transform: translateY(-20px) translateX(10px); }
    50% { transform: translateY(-40px) translateX(-10px); }
    75% { transform: translateY(-20px) translateX(5px); }
}

.hero-content {
    position: relative;
    z-index: 2;
}

.hero-left {
    display: flex;
    align-items: center;
    gap: 2rem;
    margin-bottom: 3rem;
}

.hero-badge {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    box-shadow: 0 10px 40px rgba(245, 158, 11, 0.3);
    animation: pulse-hero 3s ease-in-out infinite;
}

@keyframes pulse-hero {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.hero-title {
    font-size: 3rem;
    font-weight: 900;
    background: linear-gradient(135deg, #f1f5f9, #cbd5e1);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 0;
    letter-spacing: -0.02em;
}

.hero-subtitle {
    font-size: 1.125rem;
    color: #94a3b8;
    margin: 0.5rem 0 0 0;
}

.hero-stats-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2rem;
}

.hero-stat-card {
    background: rgba(30, 41, 59, 0.4);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    padding: 2rem;
    display: flex;
    align-items: center;
    gap: 1.5rem;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.hero-stat-card:hover {
    transform: translateY(-5px);
    border-color: rgba(99, 102, 241, 0.3);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
}

.gradient-gold {
    background: linear-gradient(135deg, #f59e0b, #d97706);
}

.gradient-purple {
    background: linear-gradient(135deg, #8b5cf6, #6366f1);
}

.gradient-cyan {
    background: linear-gradient(135deg, #06b6d4, #0891b2);
}

.stat-info {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.stat-value {
    font-size: 2rem;
    font-weight: 900;
    color: #f1f5f9;
    line-height: 1;
}

.stat-label {
    font-size: 0.875rem;
    color: #64748b;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Tier Dashboard */
.tier-dashboard {
    padding: 3rem;
    background: rgba(15, 23, 42, 0.6);
    border-bottom: 1px solid rgba(148, 163, 184, 0.1);
}

.dashboard-title {
    text-align: center;
    margin-bottom: 3rem;
}

.dashboard-title h3 {
    font-size: 2rem;
    font-weight: 800;
    color: #f1f5f9;
    margin: 0 0 0.5rem 0;
}

.dashboard-title p {
    color: #64748b;
    margin: 0;
}

.tier-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 2rem;
}

.tier-card {
    background: rgba(30, 41, 59, 0.6);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    padding: 2.5rem 2rem;
    text-align: center;
    transition: all 0.3s ease;
}

.tier-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
}

.tier-card-header {
    margin-bottom: 2rem;
}

.tier-medal {
    font-size: 4rem;
    margin-bottom: 1rem;
    display: block;
}

.tier-card h4 {
    font-size: 1.25rem;
    font-weight: 700;
    color: #f1f5f9;
    margin: 0;
}

.progress-circle-small {
    width: 100px;
    height: 100px;
    margin: 0 auto;
    position: relative;
}

.progress-circle-small svg {
    width: 100%;
    height: 100%;
    transform: rotate(-90deg);
}

.circle-value {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 2rem;
    font-weight: 900;
    color: #f1f5f9;
}

/* Category Navigation */
.category-navigation {
    padding: 2rem 3rem;
    background: rgba(10, 14, 26, 0.8);
    border-bottom: 1px solid rgba(148, 163, 184, 0.1);
    overflow-x: auto;
}

.category-scroll {
    display: flex;
    gap: 1rem;
    min-width: min-content;
}

.category-pill {
    padding: 0.875rem 1.75rem;
    background: rgba(30, 41, 59, 0.6);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 100px;
    color: #94a3b8;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    white-space: nowrap;
}

.category-pill:hover {
    background: rgba(99, 102, 241, 0.2);
    border-color: rgba(99, 102, 241, 0.4);
    color: #a5b4fc;
    transform: translateY(-2px);
}

.category-pill.active {
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    border-color: transparent;
    color: white;
    box-shadow: 0 4px 20px rgba(99, 102, 241, 0.4);
}

.pill-icon {
    font-size: 1.25rem;
}

.pill-count {
    padding: 0.25rem 0.75rem;
    background: rgba(0, 0, 0, 0.3);
    border-radius: 100px;
    font-size: 0.75rem;
    font-weight: 800;
}

/* Achievements Section */
.achievements-section {
    padding: 4rem 3rem;
}

.locked-section {
    background: rgba(15, 23, 42, 0.3);
}

.section-header {
    margin-bottom: 3rem;
}

.section-title-group {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.section-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
}

.section-icon.unlocked {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    box-shadow: 0 8px 24px rgba(245, 158, 11, 0.3);
}

.section-icon.locked {
    background: linear-gradient(135deg, #64748b, #475569);
    box-shadow: 0 8px 24px rgba(100, 116, 139, 0.3);
}

.section-title {
    font-size: 2rem;
    font-weight: 800;
    color: #f1f5f9;
    margin: 0;
}

.section-subtitle {
    color: #64748b;
    margin: 0.25rem 0 0 0;
}

/* Achievement Cards - Masonry Grid */
.achievements-masonry {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
    gap: 2rem;
}

.achievement-card-pro {
    background: rgba(30, 41, 59, 0.6);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 24px;
    padding: 2.5rem;
    position: relative;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.achievement-card-pro:hover {
    transform: translateY(-10px) scale(1.02);
    border-color: rgba(99, 102, 241, 0.3);
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.6);
}

.achievement-card-pro.earned {
    border-color: rgba(245, 158, 11, 0.3);
}

.card-glow-effect {
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(245, 158, 11, 0.1) 0%, transparent 70%);
    animation: rotate-glow 15s linear infinite;
}

@keyframes rotate-glow {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Rarity Corner */
.rarity-corner {
    position: absolute;
    top: 1.5rem;
    right: 1.5rem;
    padding: 0.5rem 1rem;
    border-radius: 100px;
    font-size: 0.75rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    z-index: 3;
}

.rarity-corner.common {
    background: linear-gradient(135deg, rgba(148, 163, 184, 0.3), rgba(100, 116, 139, 0.3));
    color: #cbd5e1;
    border: 1px solid rgba(148, 163, 184, 0.4);
}

.rarity-corner.rare {
    background: linear-gradient(135deg, rgba(6, 182, 212, 0.3), rgba(8, 145, 178, 0.3));
    color: #67e8f9;
    border: 1px solid rgba(6, 182, 212, 0.4);
    box-shadow: 0 0 20px rgba(6, 182, 212, 0.3);
}

.rarity-corner.epic {
    background: linear-gradient(135deg, rgba(168, 85, 247, 0.3), rgba(139, 92, 246, 0.3));
    color: #c4b5fd;
    border: 1px solid rgba(168, 85, 247, 0.4);
    box-shadow: 0 0 20px rgba(168, 85, 247, 0.3);
}

.rarity-corner.legendary {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.3), rgba(217, 119, 6, 0.3));
    color: #fde047;
    border: 1px solid rgba(245, 158, 11, 0.4);
    box-shadow: 0 0 20px rgba(245, 158, 11, 0.3);
    animation: shimmer-rarity 2s ease-in-out infinite;
}

@keyframes shimmer-rarity {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.8; }
}

.locked-rarity {
    background: rgba(100, 116, 139, 0.2);
    color: #64748b;
    border: 1px solid rgba(100, 116, 139, 0.3);
}

/* Achievement Visual */
.achievement-visual {
    margin-bottom: 2rem;
    position: relative;
    z-index: 2;
}

.badge-container {
    width: 140px;
    height: 140px;
    margin: 0 auto;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.4);
    overflow: hidden;
}

.achievement-card-pro.earned .badge-container {
    animation: pulse-badge 3s ease-in-out infinite;
}

@keyframes pulse-badge {
    0%, 100% { 
        transform: scale(1); 
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.4);
    }
    50% { 
        transform: scale(1.05); 
        box-shadow: 0 20px 60px rgba(245, 158, 11, 0.6);
    }
}

.badge-shine {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    animation: shine-sweep 3s infinite;
}

@keyframes shine-sweep {
    0% { left: -100%; }
    100% { left: 200%; }
}

.badge-emoji {
    font-size: 5rem;
    position: relative;
    z-index: 2;
}

.locked-badge {
    background: linear-gradient(135deg, #4b5563, #374151);
    opacity: 0.6;
}

.earned-checkmark {
    position: absolute;
    bottom: 1.5rem;
    right: 1.5rem;
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #10b981, #059669);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
    z-index: 3;
}

/* Achievement Details */
.achievement-details {
    position: relative;
    z-index: 2;
}

.achievement-title {
    font-size: 1.5rem;
    font-weight: 800;
    color: #f1f5f9;
    margin: 0 0 1rem 0;
    line-height: 1.3;
}

.achievement-card-pro.locked .achievement-title {
    color: #cbd5e1;
}

.achievement-desc {
    color: #94a3b8;
    font-size: 1rem;
    line-height: 1.6;
    margin: 0 0 1.5rem 0;
}

/* Progress Tracker */
.progress-tracker {
    background: rgba(15, 23, 42, 0.6);
    border-radius: 16px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}

.progress-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 1rem;
}

.progress-text {
    font-size: 0.875rem;
    color: #64748b;
    font-weight: 600;
    text-transform: uppercase;
}

.progress-numbers {
    font-size: 0.875rem;
    color: #f1f5f9;
    font-weight: 800;
}

.progress-bar-modern {
    height: 12px;
    background: rgba(30, 41, 59, 0.8);
    border-radius: 100px;
    overflow: hidden;
    margin-bottom: 1rem;
    position: relative;
}

.progress-fill-modern {
    height: 100%;
    background: linear-gradient(90deg, #06b6d4, #8b5cf6);
    border-radius: 100px;
    position: relative;
    transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.progress-shimmer {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    animation: shimmer-progress 2s infinite;
}

@keyframes shimmer-progress {
    0% { left: -100%; }
    100% { left: 200%; }
}

.progress-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.progress-percent {
    font-size: 0.875rem;
    color: #06b6d4;
    font-weight: 800;
}

.almost-badge {
    padding: 0.25rem 0.75rem;
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(217, 119, 6, 0.2));
    color: #fbbf24;
    border-radius: 100px;
    font-size: 0.75rem;
    font-weight: 700;
    border: 1px solid rgba(245, 158, 11, 0.3);
}

/* Achievement Meta */
.achievement-meta {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.meta-item {
    padding: 0.625rem 1.25rem;
    border-radius: 100px;
    font-size: 0.875rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.meta-item.points {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(217, 119, 6, 0.2));
    color: #fbbf24;
    border: 1px solid rgba(245, 158, 11, 0.3);
}

.meta-item.time {
    background: rgba(16, 185, 129, 0.2);
    color: #34d399;
    border: 1px solid rgba(16, 185, 129, 0.3);
}

.locked-points {
    background: rgba(100, 116, 139, 0.2);
    color: #94a3b8;
    border: 1px solid rgba(100, 116, 139, 0.3);
}

/* Empty State */
.empty-state-pro {
    padding: 8rem 3rem;
    text-align: center;
}

.empty-animation {
    position: relative;
    width: 200px;
    height: 200px;
    margin: 0 auto 3rem;
}

.empty-circle {
    position: absolute;
    width: 100%;
    height: 100%;
    border: 2px solid rgba(99, 102, 241, 0.2);
    border-radius: 50%;
}

.pulse-1 {
    animation: pulse-empty 3s infinite;
}

.pulse-2 {
    animation: pulse-empty 3s 1s infinite;
}

.pulse-3 {
    animation: pulse-empty 3s 2s infinite;
}

@keyframes pulse-empty {
    0% {
        transform: scale(0.5);
        opacity: 1;
    }
    100% {
        transform: scale(1);
        opacity: 0;
    }
}

.empty-icon {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 6rem;
    filter: grayscale(1);
    opacity: 0.3;
}

.empty-state-pro h3 {
    font-size: 2.5rem;
    font-weight: 800;
    color: #f1f5f9;
    margin-bottom: 1rem;
}

.empty-state-pro p {
    font-size: 1.25rem;
    color: #64748b;
    margin-bottom: 3rem;
}

.cta-button-pro {
    padding: 1.25rem 3rem;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: white;
    border: none;
    border-radius: 16px;
    font-size: 1.125rem;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 1rem;
    transition: all 0.3s ease;
    box-shadow: 0 10px 40px rgba(99, 102, 241, 0.4);
    position: relative;
    overflow: hidden;
}

.cta-button-pro:hover {
    transform: translateY(-4px);
    box-shadow: 0 15px 50px rgba(99, 102, 241, 0.5);
    color: white;
}

.button-shine {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    animation: button-shine 3s infinite;
}

@keyframes button-shine {
    0% { left: -100%; }
    100% { left: 200%; }
}

/* Unlock Modal */
.unlock-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.9);
    backdrop-filter: blur(20px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10000;
    animation: fade-in-modal 0.3s ease;
}

@keyframes fade-in-modal {
    from { opacity: 0; }
    to { opacity: 1; }
}

.unlock-modal-content {
    background: linear-gradient(135deg, #1e293b, #0f172a);
    border: 2px solid rgba(245, 158, 11, 0.3);
    border-radius: 32px;
    padding: 4rem;
    max-width: 600px;
    text-align: center;
    position: relative;
    overflow: hidden;
    animation: slide-up-modal 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 30px 100px rgba(0, 0, 0, 0.8);
}

@keyframes slide-up-modal {
    from {
        transform: translateY(100px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.modal-particles {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    overflow: hidden;
}

.particle {
    position: absolute;
    width: 8px;
    height: 8px;
    background: linear-gradient(135deg, #f59e0b, #fbbf24);
    border-radius: 50%;
    animation: particle-float 5s infinite ease-in-out;
}

.particle:nth-child(1) { top: 10%; left: 10%; animation-delay: 0s; }
.particle:nth-child(2) { top: 20%; left: 80%; animation-delay: 1s; }
.particle:nth-child(3) { top: 70%; left: 20%; animation-delay: 2s; }
.particle:nth-child(4) { top: 80%; left: 70%; animation-delay: 3s; }
.particle:nth-child(5) { top: 40%; left: 50%; animation-delay: 4s; }
.particle:nth-child(6) { top: 60%; left: 90%; animation-delay: 5s; }

@keyframes particle-float {
    0%, 100% { transform: translateY(0) scale(1); opacity: 0; }
    50% { transform: translateY(-50px) scale(1.5); opacity: 1; }
}

.unlock-header h2 {
    font-size: 2.5rem;
    font-weight: 900;
    background: linear-gradient(135deg, #f59e0b, #fbbf24);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 3rem;
}

.unlocked-showcase {
    margin-bottom: 3rem;
    position: relative;
    z-index: 2;
}

.showcase-badge {
    width: 180px;
    height: 180px;
    margin: 0 auto 2rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    box-shadow: 0 0 80px rgba(245, 158, 11, 0.5);
    animation: bounce-in-badge 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

@keyframes bounce-in-badge {
    0% { transform: scale(0) rotate(0deg); }
    50% { transform: scale(1.2) rotate(180deg); }
    100% { transform: scale(1) rotate(360deg); }
}

.badge-rays {
    position: absolute;
    width: 100%;
    height: 100%;
    background: conic-gradient(
        from 0deg,
        transparent 0deg,
        rgba(255, 255, 255, 0.2) 10deg,
        transparent 20deg,
        transparent 40deg
    );
    animation: rotate-rays 10s linear infinite;
}

@keyframes rotate-rays {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.showcase-icon {
    font-size: 6rem;
    position: relative;
    z-index: 2;
}

.unlock-name {
    font-size: 2rem;
    font-weight: 800;
    color: #f1f5f9;
    margin-bottom: 1rem;
}

.unlock-desc {
    font-size: 1.125rem;
    color: #94a3b8;
    margin-bottom: 2rem;
}

.unlock-reward {
    margin-top: 2rem;
}

.reward-badge {
    padding: 1rem 2rem;
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(217, 119, 6, 0.2));
    border: 2px solid rgba(245, 158, 11, 0.4);
    border-radius: 100px;
    color: #fbbf24;
    font-size: 1.25rem;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    box-shadow: 0 0 30px rgba(245, 158, 11, 0.3);
}

.modal-close-btn {
    padding: 1.25rem 3rem;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    border: none;
    border-radius: 16px;
    font-size: 1.125rem;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 1rem;
    transition: all 0.3s ease;
    box-shadow: 0 8px 24px rgba(245, 158, 11, 0.4);
}

.modal-close-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 32px rgba(245, 158, 11, 0.5);
}

/* Responsive */
@media (max-width: 1400px) {
    .achievements-masonry {
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    }
}

@media (max-width: 1024px) {
    .tier-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .hero-stats-row {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .ultra-premium-achievements {
        padding: 0;
    }
    
    .achievements-hero {
        padding: 2rem 1.5rem;
    }
    
    .hero-left {
        flex-direction: column;
        text-align: center;
    }
    
    .hero-title {
        font-size: 2rem;
    }
    
    .tier-dashboard,
    .achievements-section {
        padding: 2rem 1.5rem;
    }
    
    .tier-grid {
        grid-template-columns: 1fr;
    }
    
    .achievements-masonry {
        grid-template-columns: 1fr;
    }
    
    .category-scroll {
        flex-wrap: nowrap;
        overflow-x: auto;
    }
}
</style>

<script>
// Category Filter
document.querySelectorAll('.category-pill').forEach(pill => {
    pill.addEventListener('click', function() {
        document.querySelectorAll('.category-pill').forEach(p => p.classList.remove('active'));
        this.classList.add('active');
        
        const category = this.dataset.category;
        
        document.querySelectorAll('.achievement-card-pro').forEach(card => {
            if (category === 'all' || card.dataset.category === category) {
                card.style.display = 'block';
                setTimeout(() => card.style.opacity = '1', 10);
            } else {
                card.style.opacity = '0';
                setTimeout(() => card.style.display = 'none', 300);
            }
        });
    });
});

// Close unlock modal
function closeUnlockModal() {
    const modal = document.getElementById('unlockModal');
    if (modal) {
        modal.style.animation = 'fade-in-modal 0.3s ease reverse';
        setTimeout(() => modal.remove(), 300);
    }
}

// Auto-close modal after 6 seconds
setTimeout(() => {
    closeUnlockModal();
}, 6000);

// Add smooth scroll behavior
document.documentElement.style.scrollBehavior = 'smooth';
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\programming\web\eco-footprint-tracker\resources\views/achievements/index.blade.php ENDPATH**/ ?>