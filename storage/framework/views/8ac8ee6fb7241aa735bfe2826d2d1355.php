

<?php $__env->startSection('title', 'Eco Footprint Tracker - Track Your Environmental Impact'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<div class="hero-section">
    <div class="hero-background"></div>
    <div class="container hero-container">
        <div class="hero-content">
            <div class="hero-badge">
                <span class="badge-dot"></span>
                <span>SUSTAINABILITY MADE SIMPLE</span>
            </div>
            <h1 class="hero-title">
                Track Your 
                <span class="gradient-text">Environmental Impact</span>
            </h1>
            <p class="hero-description">
                Join thousands of people making a real difference for our planet. 
                Monitor your carbon footprint, get AI-powered suggestions, and compete 
                with others to reduce your environmental impact.
            </p>
            <div class="hero-actions">
                <a href="<?php echo e(route('register')); ?>" class="btn-hero-primary">
                    <i class="bi bi-rocket-takeoff-fill"></i>
                    Get Started Free
                </a>
                <a href="#features" class="btn-hero-secondary">
                    <i class="bi bi-play-circle-fill"></i>
                    See How It Works
                </a>
            </div>
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-value">10K+</span>
                    <span class="stat-label">Active Users</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-value">500K kg</span>
                    <span class="stat-label">CO₂ Reduced</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-value">50+</span>
                    <span class="stat-label">Countries</span>
                </div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="floating-globe">
                <i class="bi bi-globe2"></i>
                <div class="orbit orbit-1"></div>
                <div class="orbit orbit-2"></div>
                <div class="orbit orbit-3"></div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon users">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h3 class="stat-number">10,000+</h3>
                <p class="stat-text">Active Users</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon co2">
                    <i class="bi bi-graph-down-arrow"></i>
                </div>
                <h3 class="stat-number">500K kg</h3>
                <p class="stat-text">CO₂ Reduced</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon trees">
                    <i class="bi bi-tree-fill"></i>
                </div>
                <h3 class="stat-number">25,000</h3>
                <p class="stat-text">Trees Equivalent</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon globe">
                    <i class="bi bi-globe-americas"></i>
                </div>
                <h3 class="stat-number">50+</h3>
                <p class="stat-text">Countries</p>
            </div>
        </div>
    </div>
</div>

<!-- How It Works -->
<div class="how-it-works-section" id="features">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">How It Works</h2>
            <p class="section-subtitle">Simple steps to reduce your carbon footprint</p>
        </div>

        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">01</div>
                <div class="step-icon step-1">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
                <h3 class="step-title">Track Daily Activities</h3>
                <p class="step-description">
                    Log your daily activities including travel, energy usage, diet, and waste. 
                    Our smart calculator automatically converts them to carbon emissions.
                </p>
            </div>

            <div class="step-card">
                <div class="step-number">02</div>
                <div class="step-icon step-2">
                    <i class="bi bi-stars"></i>
                </div>
                <h3 class="step-title">Get AI Suggestions</h3>
                <p class="step-description">
                    Receive personalized recommendations powered by AI to help you reduce 
                    your environmental impact in practical, achievable ways.
                </p>
            </div>

            <div class="step-card">
                <div class="step-number">03</div>
                <div class="step-icon step-3">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <h3 class="step-title">Compete & Achieve</h3>
                <p class="step-description">
                    Join the leaderboard, earn achievements, and compete with friends. 
                    Make sustainability fun and rewarding!
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="features-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Powerful Features</h2>
            <p class="section-subtitle">Everything you need to track and reduce your carbon footprint</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon calc">
                    <i class="bi bi-calculator-fill"></i>
                </div>
                <h3 class="feature-title">Carbon Calculator</h3>
                <p class="feature-description">
                    Accurate carbon footprint calculations based on scientific data and 
                    industry-standard emission factors.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon analytics">
                    <i class="bi bi-bar-chart-fill"></i>
                </div>
                <h3 class="feature-title">Visual Analytics</h3>
                <p class="feature-description">
                    Beautiful charts and graphs to visualize your progress and 
                    understand your environmental impact over time.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon trophy">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <h3 class="feature-title">Gamification</h3>
                <p class="feature-description">
                    Earn badges, maintain streaks, and climb the leaderboard as you 
                    reduce your carbon footprint.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon ai">
                    <i class="bi bi-lightbulb-fill"></i>
                </div>
                <h3 class="feature-title">Smart Suggestions</h3>
                <p class="feature-description">
                    AI-powered recommendations tailored to your lifestyle and habits 
                    for maximum environmental impact.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon mobile">
                    <i class="bi bi-phone-fill"></i>
                </div>
                <h3 class="feature-title">Mobile Friendly</h3>
                <p class="feature-description">
                    Track your impact on the go with our fully responsive design 
                    that works perfectly on all devices.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon security">
                    <i class="bi bi-shield-check-fill"></i>
                </div>
                <h3 class="feature-title">Secure & Private</h3>
                <p class="feature-description">
                    Your data is encrypted and secure. We respect your privacy always.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="cta-section">
    <div class="container">
        <div class="cta-card">
            <div class="cta-content">
                <h2 class="cta-title">Ready to Make a Difference?</h2>
                <p class="cta-description">Join our community of environmental champions today!</p>
                <a href="<?php echo e(route('register')); ?>" class="btn-cta">
                    Get Started Now
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="cta-visual">
                <div class="cta-icon">
                    <i class="bi bi-rocket-takeoff-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Hero Section */
.hero-section {
    position: relative;
    min-height: 90vh;
    display: flex;
    align-items: center;
    overflow: hidden;
    padding: 4rem 0;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: 
        radial-gradient(circle at 20% 50%, rgba(6, 182, 212, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(168, 85, 247, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 40% 10%, rgba(34, 211, 238, 0.1) 0%, transparent 40%);
    z-index: 0;
}

.hero-container {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1.5rem;
    background: rgba(6, 182, 212, 0.1);
    border: 1px solid rgba(6, 182, 212, 0.3);
    border-radius: 100px;
    color: #22d3ee;
    font-size: 0.8125rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    margin-bottom: 2rem;
}

.badge-dot {
    width: 8px;
    height: 8px;
    background: #22d3ee;
    border-radius: 50%;
    animation: pulse 2s ease-in-out infinite;
}

.hero-title {
    font-size: 4rem;
    font-weight: 900;
    color: #f1f5f9;
    line-height: 1.1;
    margin-bottom: 1.5rem;
    letter-spacing: -0.03em;
}

.gradient-text {
    background: linear-gradient(135deg, #06b6d4 0%, #a855f7 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-description {
    font-size: 1.25rem;
    color: #94a3b8;
    line-height: 1.8;
    margin-bottom: 2.5rem;
}

.hero-actions {
    display: flex;
    gap: 1rem;
    margin-bottom: 3rem;
}

.btn-hero-primary {
    padding: 1.125rem 2.5rem;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    border: none;
    border-radius: 14px;
    font-weight: 700;
    font-size: 1.0625rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    transition: all 0.3s ease;
    box-shadow: 0 8px 24px rgba(6, 182, 212, 0.4);
}

.btn-hero-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 32px rgba(6, 182, 212, 0.5);
    color: white;
}

.btn-hero-secondary {
    padding: 1.125rem 2.5rem;
    background: rgba(30, 41, 59, 0.8);
    border: 1px solid rgba(148, 163, 184, 0.3);
    color: #cbd5e1;
    border-radius: 14px;
    font-weight: 700;
    font-size: 1.0625rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    transition: all 0.3s ease;
}

.btn-hero-secondary:hover {
    background: rgba(30, 41, 59, 1);
    color: #06b6d4;
    border-color: rgba(6, 182, 212, 0.5);
}

.hero-stats {
    display: flex;
    align-items: center;
    gap: 2rem;
}

.stat-item {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.stat-value {
    font-size: 1.5rem;
    font-weight: 800;
    color: #f1f5f9;
}

.stat-label {
    font-size: 0.875rem;
    color: #64748b;
}

.stat-divider {
    width: 1px;
    height: 40px;
    background: rgba(148, 163, 184, 0.2);
}

.hero-visual {
    display: flex;
    justify-content: center;
    align-items: center;
}

.floating-globe {
    position: relative;
    width: 300px;
    height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.floating-globe > i {
    font-size: 120px;
    color: #06b6d4;
    animation: float 6s ease-in-out infinite;
    position: relative;
    z-index: 2;
}

.orbit {
    position: absolute;
    border: 2px dashed rgba(6, 182, 212, 0.3);
    border-radius: 50%;
    animation: rotate 20s linear infinite;
}

.orbit-1 {
    width: 200px;
    height: 200px;
}

.orbit-2 {
    width: 250px;
    height: 250px;
    animation-duration: 30s;
    animation-direction: reverse;
}

.orbit-3 {
    width: 300px;
    height: 300px;
    animation-duration: 40s;
}

/* Stats Section */
.stats-section {
    padding: 4rem 0;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 2rem;
}

.stat-card {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    padding: 2.5rem;
    text-align: center;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
}

.stat-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 1.5rem;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
}

.stat-icon.users {
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
}

.stat-icon.co2 {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.stat-icon.trees {
    background: linear-gradient(135deg, #34d399, #10b981);
    color: white;
}

.stat-icon.globe {
    background: linear-gradient(135deg, #a855f7, #9333ea);
    color: white;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 800;
    color: #f1f5f9;
    margin: 0 0 0.5rem 0;
}

.stat-text {
    color: #94a3b8;
    margin: 0;
    font-size: 1rem;
}

/* How It Works */
.how-it-works-section {
    padding: 6rem 0;
}

.section-header {
    text-align: center;
    margin-bottom: 4rem;
}

.section-title {
    font-size: 3rem;
    font-weight: 800;
    color: #f1f5f9;
    margin-bottom: 1rem;
}

.section-subtitle {
    font-size: 1.25rem;
    color: #94a3b8;
}

.steps-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2rem;
}

.step-card {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 24px;
    padding: 3rem 2rem;
    text-align: center;
    position: relative;
    transition: all 0.3s ease;
}

.step-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
}

.step-number {
    position: absolute;
    top: -20px;
    left: 50%;
    transform: translateX(-50%);
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 1.125rem;
}

.step-icon {
    width: 100px;
    height: 100px;
    margin: 0 auto 2rem;
    border-radius: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
}

.step-icon.step-1 {
    background: linear-gradient(135deg, rgba(6, 182, 212, 0.2), rgba(6, 182, 212, 0.1));
    color: #22d3ee;
}

.step-icon.step-2 {
    background: linear-gradient(135deg, rgba(168, 85, 247, 0.2), rgba(168, 85, 247, 0.1));
    color: #c084fc;
}

.step-icon.step-3 {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(245, 158, 11, 0.1));
    color: #fbbf24;
}

.step-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #f1f5f9;
    margin-bottom: 1rem;
}

.step-description {
    color: #94a3b8;
    line-height: 1.7;
    margin: 0;
}

/* Features Section */
.features-section {
    padding: 6rem 0;
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.3) 0%, rgba(15, 23, 42, 0.3) 100%);
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2rem;
}

.feature-card {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    padding: 2.5rem;
    text-align: center;
    transition: all 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    border-color: rgba(6, 182, 212, 0.3);
}

.feature-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 1.5rem;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
}

.feature-icon.calc {
    background: linear-gradient(135deg, rgba(6, 182, 212, 0.2), rgba(6, 182, 212, 0.1));
    color: #22d3ee;
}

.feature-icon.analytics {
    background: linear-gradient(135deg, rgba(168, 85, 247, 0.2), rgba(168, 85, 247, 0.1));
    color: #c084fc;
}

.feature-icon.trophy {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(245, 158, 11, 0.1));
    color: #fbbf24;
}

.feature-icon.ai {
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.2), rgba(34, 197, 94, 0.1));
    color: #4ade80;
}

.feature-icon.mobile {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(59, 130, 246, 0.1));
    color: #60a5fa;
}

.feature-icon.security {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(16, 185, 129, 0.1));
    color: #10b981;
}

.feature-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #f1f5f9;
    margin-bottom: 1rem;
}

.feature-description {
    color: #94a3b8;
    line-height: 1.7;
    margin: 0;
}

/* CTA Section */
.cta-section {
    padding: 6rem 0;
}

.cta-card {
    background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    border-radius: 32px;
    padding: 4rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 20px 60px rgba(6, 182, 212, 0.4);
    position: relative;
    overflow: hidden;
}

.cta-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 400px;
    height: 400px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

.cta-content {
    position: relative;
    z-index: 2;
}

.cta-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: white;
    margin-bottom: 1rem;
}

.cta-description {
    font-size: 1.25rem;
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 2rem;
}

.btn-cta {
    padding: 1.125rem 2.5rem;
    background: white;
    color: #0891b2;
    border: none;
    border-radius: 14px;
    font-weight: 700;
    font-size: 1.0625rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    transition: all 0.3s ease;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
}

.btn-cta:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.3);
    color: #0891b2;
}

.cta-visual {
    position: relative;
    z-index: 2;
}

.cta-icon {
    font-size: 120px;
    color: rgba(255, 255, 255, 0.2);
    animation: float 4s ease-in-out infinite;
}

/* Responsive */
@media (max-width: 1200px) {
    .hero-container {
        grid-template-columns: 1fr;
    }
    
    .features-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .steps-grid {
        grid-template-columns: 1fr;
    }
    
    .features-grid {
        grid-template-columns: 1fr;
    }
    
    .cta-card {
        flex-direction: column;
        text-align: center;
    }
    
    .hero-stats {
        flex-wrap: wrap;
        justify-content: center;
    }
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@keyframes pulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(34, 211, 238, 0.7); }
    50% { box-shadow: 0 0 0 10px rgba(34, 211, 238, 0); }
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\programming\web\eco-footprint-tracker\resources\views/home.blade.php ENDPATH**/ ?>