

<?php $__env->startSection('title', 'AI Suggestions'); ?>

<?php $__env->startSection('content'); ?>
<div class="premium-suggestions">
    <!-- Animated Background -->
    <div class="suggestions-bg"></div>
    
    <!-- Hero Section -->
    <div class="suggestions-hero">
        <div class="hero-content">
            <div class="hero-badge">
                <span class="ai-pulse"></span>
                <span>AI POWERED</span>
            </div>
            <h1 class="hero-title">
                Smart <span class="gradient-text">Suggestions</span>
            </h1>
            <p class="hero-subtitle">Personalized recommendations to reduce your environmental impact</p>
        </div>
        <div class="hero-action">
            <form action="<?php echo e(route('suggestions.generate')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn-generate">
                    <i class="bi bi-stars"></i>
                    Generate New Suggestions
                </button>
            </form>
        </div>
    </div>

    <!-- Success/Info Messages -->
    <?php if(session('success')): ?>
        <div class="alert-premium alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <span><?php echo e(session('success')); ?></span>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                <i class="bi bi-x"></i>
            </button>
        </div>
    <?php endif; ?>

    <?php if(session('info')): ?>
        <div class="alert-premium alert-info">
            <i class="bi bi-info-circle-fill"></i>
            <span><?php echo e(session('info')); ?></span>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                <i class="bi bi-x"></i>
            </button>
        </div>
    <?php endif; ?>

    <!-- Stats Grid -->
    <div class="stats-grid-premium">
        <div class="stat-card-mini card-total">
            <div class="stat-icon-mini">
                <i class="bi bi-lightbulb-fill"></i>
            </div>
            <div class="stat-info-mini">
                <span class="stat-label-mini">TOTAL SUGGESTIONS</span>
                <span class="stat-value-mini"><?php echo e($totalSuggestions); ?></span>
            </div>
        </div>

        <div class="stat-card-mini card-completed">
            <div class="stat-icon-mini">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div class="stat-info-mini">
                <span class="stat-label-mini">COMPLETED</span>
                <span class="stat-value-mini"><?php echo e($completedCount); ?></span>
            </div>
        </div>

        <div class="stat-card-mini card-potential">
            <div class="stat-icon-mini">
                <i class="bi bi-arrow-down-circle-fill"></i>
            </div>
            <div class="stat-info-mini">
                <span class="stat-label-mini">POTENTIAL REDUCTION</span>
                <span class="stat-value-mini"><?php echo e(number_format($potentialReduction, 1)); ?> <span class="unit">kg</span></span>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="suggestions-grid">
        <!-- Pending Suggestions -->
        <div class="suggestions-main">
            <div class="section-card">
                <div class="section-header">
                    <div>
                        <h2 class="section-title">
                            <i class="bi bi-hourglass-split"></i>
                            Pending Suggestions
                        </h2>
                        <p class="section-subtitle"><?php echo e($pendingSuggestions->count()); ?> recommendations waiting</p>
                    </div>
                    <div class="section-badge pending-badge">
                        <?php echo e($pendingSuggestions->count()); ?>

                    </div>
                </div>

                <div class="suggestions-list">
                    <?php if($pendingSuggestions->count() > 0): ?>
                        <?php $__currentLoopData = $pendingSuggestions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $suggestion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="suggestion-card priority-<?php echo e($suggestion->priority); ?>">
                                <div class="suggestion-header">
                                    <div class="suggestion-icon-wrapper">
                                        <div class="suggestion-icon <?php echo e($suggestion->priority); ?>-priority">
                                            <i class="bi bi-<?php echo e($suggestion->category_icon); ?>"></i>
                                        </div>
                                    </div>
                                    <div class="suggestion-badges">
                                        <span class="priority-badge <?php echo e($suggestion->priority); ?>-badge">
                                            <?php echo e(ucfirst($suggestion->priority)); ?> Priority
                                        </span>
                                        <span class="category-badge">
                                            <?php echo e(ucfirst($suggestion->category)); ?>

                                        </span>
                                    </div>
                                    <div class="suggestion-impact">
                                        <i class="bi bi-arrow-down-circle-fill"></i>
                                        <span>-<?php echo e(number_format($suggestion->estimated_reduction, 1)); ?> kg</span>
                                    </div>
                                </div>

                                <p class="suggestion-text"><?php echo e($suggestion->suggestion_text); ?></p>

                                <div class="suggestion-footer">
                                    <div class="suggestion-time">
                                        <i class="bi bi-clock"></i>
                                        <span><?php echo e($suggestion->created_at->diffForHumans()); ?></span>
                                    </div>
                                    <form action="<?php echo e(route('suggestions.complete', $suggestion->id)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn-complete">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Mark Complete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <h3>All Caught Up! 🎉</h3>
                            <p>You've completed all suggestions or don't have any yet.</p>
                            <form action="<?php echo e(route('suggestions.generate')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn-empty-action">
                                    <i class="bi bi-stars"></i>
                                    Generate New Suggestions
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Completed Suggestions -->
            <?php if($completedSuggestions->count() > 0): ?>
                <div class="section-card completed-section">
                    <div class="section-header">
                        <div>
                            <h2 class="section-title">
                                <i class="bi bi-check-circle-fill"></i>
                                Recently Completed
                            </h2>
                            <p class="section-subtitle"><?php echo e($completedCount); ?> suggestions implemented</p>
                        </div>
                        <div class="section-badge success-badge">
                            <?php echo e($completedCount); ?>

                        </div>
                    </div>

                    <div class="completed-list">
                        <?php $__currentLoopData = $completedSuggestions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $suggestion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="completed-card">
                                <div class="completed-icon">
                                    <i class="bi bi-<?php echo e($suggestion->category_icon); ?>"></i>
                                </div>
                                <div class="completed-content">
                                    <div class="completed-badges">
                                        <span class="category-badge-small"><?php echo e(ucfirst($suggestion->category)); ?></span>
                                        <span class="completed-tag">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Completed
                                        </span>
                                    </div>
                                    <p class="completed-text"><?php echo e($suggestion->suggestion_text); ?></p>
                                    <div class="completed-meta">
                                        <span class="completed-time">
                                            <i class="bi bi-calendar-check"></i>
                                            <?php echo e($suggestion->completed_at->diffForHumans()); ?>

                                        </span>
                                        <span class="completed-savings">
                                            <i class="bi bi-arrow-down-circle-fill"></i>
                                            Saved <?php echo e(number_format($suggestion->estimated_reduction, 1)); ?> kg CO₂
                                        </span>
                                    </div>
                                </div>
                                <div class="completed-check">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="suggestions-sidebar">
            <!-- How It Works -->
            <div class="info-card">
                <div class="info-header">
                    <i class="bi bi-info-circle-fill"></i>
                    <h3>How It Works</h3>
                </div>
                <div class="info-list">
                    <div class="info-item">
                        <div class="info-number">1</div>
                        <p>Suggestions are automatically generated based on your logged activities</p>
                    </div>
                    <div class="info-item">
                        <div class="info-number">2</div>
                        <p>High-priority suggestions offer the biggest CO₂ reduction potential</p>
                    </div>
                    <div class="info-item">
                        <div class="info-number">3</div>
                        <p>Mark suggestions as complete when you implement them</p>
                    </div>
                    <div class="info-item">
                        <div class="info-number">4</div>
                        <p>New suggestions are created as you log more activities</p>
                    </div>
                    <div class="info-item">
                        <div class="info-number">5</div>
                        <p>Click "Generate New Suggestions" to get fresh recommendations</p>
                    </div>
                </div>
            </div>

            <!-- Impact Summary -->
            <div class="impact-card">
                <h3 class="impact-title">Your Impact</h3>
                <div class="impact-visual">
                    <div class="impact-circle">
                        <span class="impact-value"><?php echo e(number_format($potentialReduction, 1)); ?></span>
                        <span class="impact-unit">kg CO₂</span>
                    </div>
                </div>
                <p class="impact-description">
                    By completing all pending suggestions, you could save this much CO₂
                </p>
            </div>
        </div>
    </div>
</div>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');

* {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}

.premium-suggestions {
    min-height: 100vh;
    background: #0f172a;
    padding: 2rem;
    position: relative;
    overflow: hidden;
}

/* Animated Background */
.suggestions-bg {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: 
        radial-gradient(circle at 20% 50%, rgba(168, 85, 247, 0.08) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(6, 182, 212, 0.08) 0%, transparent 50%),
        radial-gradient(circle at 40% 10%, rgba(34, 211, 238, 0.06) 0%, transparent 40%);
    z-index: 0;
    pointer-events: none;
}

.premium-suggestions > * {
    position: relative;
    z-index: 1;
}

/* Hero Section */
.suggestions-hero {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 24px;
    padding: 3rem;
    margin-bottom: 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 20px 60px -12px rgba(0, 0, 0, 0.4);
    position: relative;
    overflow: hidden;
}

.suggestions-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(168, 85, 247, 0.3), transparent);
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: rgba(168, 85, 247, 0.1);
    border: 1px solid rgba(168, 85, 247, 0.2);
    border-radius: 100px;
    color: #c084fc;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 1rem;
}

.ai-pulse {
    width: 8px;
    height: 8px;
    background: #c084fc;
    border-radius: 50%;
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% {
        box-shadow: 0 0 0 0 rgba(192, 132, 252, 0.7);
    }
    50% {
        box-shadow: 0 0 0 10px rgba(192, 132, 252, 0);
    }
}

.hero-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: #f1f5f9;
    margin: 0 0 0.5rem 0;
    letter-spacing: -0.02em;
}

.gradient-text {
    background: linear-gradient(135deg, #a855f7 0%, #06b6d4 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-subtitle {
    font-size: 1.125rem;
    color: #94a3b8;
    margin: 0;
}

.btn-generate {
    padding: 1rem 2rem;
    background: linear-gradient(135deg, #a855f7, #9333ea);
    color: white;
    border: none;
    border-radius: 14px;
    font-weight: 700;
    font-size: 1rem;
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 8px 24px rgba(168, 85, 247, 0.4);
}

.btn-generate:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 32px rgba(168, 85, 247, 0.5);
}

/* Alerts */
.alert-premium {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 1.5rem;
    border-radius: 16px;
    margin-bottom: 2rem;
    font-weight: 500;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.alert-success {
    background: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.2);
    color: #10b981;
}

.alert-info {
    background: rgba(6, 182, 212, 0.1);
    border: 1px solid rgba(6, 182, 212, 0.2);
    color: #06b6d4;
}

.alert-premium i {
    font-size: 1.5rem;
}

.alert-premium span {
    flex: 1;
}

.alert-close {
    background: none;
    border: none;
    color: inherit;
    font-size: 1.5rem;
    cursor: pointer;
    opacity: 0.7;
    transition: opacity 0.3s ease;
    padding: 0;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
}

.alert-close:hover {
    opacity: 1;
    background: rgba(255, 255, 255, 0.1);
}

/* Stats Grid */
.stats-grid-premium {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card-mini {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1.5rem;
    transition: all 0.3s ease;
}

.stat-card-mini:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
}

.stat-icon-mini {
    width: 64px;
    height: 64px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    flex-shrink: 0;
}

.card-total .stat-icon-mini {
    background: linear-gradient(135deg, #a855f7, #9333ea);
    color: white;
}

.card-completed .stat-icon-mini {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.card-potential .stat-icon-mini {
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
}

.stat-info-mini {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.stat-label-mini {
    font-size: 0.75rem;
    font-weight: 700;
    color: #64748b;
    letter-spacing: 1.5px;
}

.stat-value-mini {
    font-size: 2rem;
    font-weight: 800;
    color: #f1f5f9;
    letter-spacing: -0.02em;
}

.stat-value-mini .unit {
    font-size: 1rem;
    color: #64748b;
    font-weight: 600;
    margin-left: 0.25rem;
}

/* Main Content Grid */
.suggestions-grid {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 2rem;
}

@media (max-width: 1200px) {
    .suggestions-grid {
        grid-template-columns: 1fr;
    }
}

/* Section Card */
.section-card {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 24px;
    padding: 2rem;
    margin-bottom: 2rem;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid rgba(148, 163, 184, 0.1);
}

.section-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #f1f5f9;
    margin: 0 0 0.5rem 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.section-subtitle {
    font-size: 0.9375rem;
    color: #64748b;
    margin: 0;
}

.section-badge {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    font-weight: 800;
}

.pending-badge {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(245, 158, 11, 0.1));
    color: #fbbf24;
    border: 1px solid rgba(245, 158, 11, 0.2);
}

.success-badge {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(16, 185, 129, 0.1));
    color: #10b981;
    border: 1px solid rgba(16, 185, 129, 0.2);
}

/* Suggestions List */
.suggestions-list {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.suggestion-card {
    background: rgba(30, 41, 59, 0.5);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    padding: 1.5rem;
    transition: all 0.3s ease;
    position: relative;
}

.suggestion-card::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    border-radius: 20px 0 0 20px;
}

.suggestion-card.priority-high::before {
    background: linear-gradient(180deg, #ef4444, #dc2626);
}

.suggestion-card.priority-medium::before {
    background: linear-gradient(180deg, #f59e0b, #d97706);
}

.suggestion-card.priority-low::before {
    background: linear-gradient(180deg, #06b6d4, #0891b2);
}

.suggestion-card:hover {
    background: rgba(30, 41, 59, 0.7);
    border-color: rgba(168, 85, 247, 0.3);
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
}

.suggestion-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
}

.suggestion-icon-wrapper {
    flex-shrink: 0;
}

.suggestion-icon {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.high-priority {
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(239, 68, 68, 0.1));
    color: #ef4444;
}

.medium-priority {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(245, 158, 11, 0.1));
    color: #f59e0b;
}

.low-priority {
    background: linear-gradient(135deg, rgba(6, 182, 212, 0.2), rgba(6, 182, 212, 0.1));
    color: #06b6d4;
}

.suggestion-badges {
    flex: 1;
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.priority-badge,
.category-badge {
    padding: 0.5rem 1rem;
    border-radius: 100px;
    font-size: 0.8125rem;
    font-weight: 600;
    border: 1px solid;
}

.high-badge {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
    border-color: rgba(239, 68, 68, 0.2);
}

.medium-badge {
    background: rgba(245, 158, 11, 0.1);
    color: #f59e0b;
    border-color: rgba(245, 158, 11, 0.2);
}

.low-badge {
    background: rgba(6, 182, 212, 0.1);
    color: #06b6d4;
    border-color: rgba(6, 182, 212, 0.2);
}

.category-badge {
    background: rgba(148, 163, 184, 0.1);
    color: #94a3b8;
    border-color: rgba(148, 163, 184, 0.2);
}

.suggestion-impact {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.2);
    border-radius: 100px;
    color: #10b981;
    font-weight: 700;
    font-size: 0.9375rem;
    flex-shrink: 0;
}

.suggestion-text {
    color: #cbd5e1;
    font-size: 1rem;
    line-height: 1.7;
    margin: 0 0 1rem 0;
}

.suggestion-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1rem;
    border-top: 1px solid rgba(148, 163, 184, 0.1);
}

.suggestion-time {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #64748b;
    font-size: 0.875rem;
}

.btn-complete {
    padding: 0.75rem 1.5rem;
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.9375rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}

.btn-complete:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
}

.empty-icon {
    font-size: 5rem;
    color: #10b981;
    margin-bottom: 1.5rem;
}

.empty-state h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #f1f5f9;
    margin: 0 0 0.75rem 0;
}

.empty-state p {
    color: #94a3b8;
    font-size: 1rem;
    margin: 0 0 2rem 0;
}

.btn-empty-action {
    padding: 1rem 2rem;
    background: linear-gradient(135deg, #a855f7, #9333ea);
    color: white;
    border: none;
    border-radius: 14px;
    font-weight: 700;
    font-size: 1rem;
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 8px 24px rgba(168, 85, 247, 0.3);
}

.btn-empty-action:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 32px rgba(168, 85, 247, 0.4);
}

/* Completed List */
.completed-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.completed-card {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    padding: 1.5rem;
    background: rgba(30, 41, 59, 0.3);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 16px;
    transition: all 0.3s ease;
}

.completed-card:hover {
    background: rgba(30, 41, 59, 0.5);
}

.completed-icon {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(16, 185, 129, 0.1));
    color: #10b981;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    flex-shrink: 0;
}

.completed-content {
    flex: 1;
}

.completed-badges {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.75rem;
}

.category-badge-small {
    padding: 0.375rem 0.875rem;
    background: rgba(148, 163, 184, 0.1);
    color: #94a3b8;
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 100px;
    font-size: 0.8125rem;
    font-weight: 600;
}

.completed-tag {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    color: #10b981;
    font-size: 0.875rem;
    font-weight: 600;
}

.completed-text {
    color: #94a3b8;
    font-size: 0.9375rem;
    line-height: 1.6;
    margin: 0 0 0.75rem 0;
    text-decoration: line-through;
    opacity: 0.8;
}

.completed-meta {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    font-size: 0.875rem;
}

.completed-time {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #64748b;
}

.completed-savings {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #10b981;
    font-weight: 600;
}

.completed-check {
    font-size: 2rem;
    color: #10b981;
    opacity: 0.5;
}

/* Sidebar */
.suggestions-sidebar {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.info-card {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    padding: 2rem;
}

.info-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
    color: #06b6d4;
}

.info-header i {
    font-size: 1.5rem;
}

.info-header h3 {
    font-size: 1.125rem;
    font-weight: 700;
    color: #f1f5f9;
    margin: 0;
}

.info-list {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.info-item {
    display: flex;
    gap: 1rem;
    align-items: flex-start;
}

.info-number {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.875rem;
    flex-shrink: 0;
}

.info-item p {
    color: #cbd5e1;
    font-size: 0.9375rem;
    line-height: 1.6;
    margin: 0;
    padding-top: 0.25rem;
}

/* Impact Card */
.impact-card {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    padding: 2rem;
    text-align: center;
}

.impact-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: #f1f5f9;
    margin: 0 0 2rem 0;
}

.impact-visual {
    margin-bottom: 1.5rem;
}

.impact-circle {
    width: 180px;
    height: 180px;
    margin: 0 auto;
    border-radius: 50%;
    background: 
        radial-gradient(circle at center, rgba(16, 185, 129, 0.1) 0%, transparent 70%),
        linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(16, 185, 129, 0.1));
    border: 4px solid rgba(16, 185, 129, 0.3);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    position: relative;
}

.impact-circle::before {
    content: '';
    position: absolute;
    inset: -4px;
    border-radius: 50%;
    padding: 4px;
    background: linear-gradient(135deg, #10b981, #059669);
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    opacity: 0.5;
}

.impact-value {
    font-size: 2.5rem;
    font-weight: 800;
    color: #10b981;
    display: block;
    letter-spacing: -0.02em;
}

.impact-unit {
    font-size: 1rem;
    color: #64748b;
    font-weight: 600;
    display: block;
    margin-top: 0.25rem;
}

.impact-description {
    color: #94a3b8;
    font-size: 0.9375rem;
    line-height: 1.6;
    margin: 0;
}

/* Responsive */
@media (max-width: 768px) {
    .premium-suggestions {
        padding: 1rem;
    }
    
    .suggestions-hero {
        flex-direction: column;
        text-align: center;
        padding: 2rem;
        gap: 1.5rem;
    }
    
    .hero-title {
        font-size: 2rem;
    }
    
    .stats-grid-premium {
        grid-template-columns: 1fr;
    }
    
    .suggestion-header {
        flex-wrap: wrap;
    }
    
    .suggestion-footer {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .completed-card {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\programming\web\eco-footprint-tracker\resources\views/suggestions/index.blade.php ENDPATH**/ ?>