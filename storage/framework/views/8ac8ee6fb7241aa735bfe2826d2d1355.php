

<?php $__env->startSection('title', 'Welcome - Eco Footprint Tracker'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <!-- Hero Section -->
    <div class="row align-items-center min-vh-50 py-5">
        <div class="col-lg-6">
            <h1 class="display-4 fw-bold text-success mb-4">
                Track Your Environmental Impact
            </h1>
            <p class="lead text-muted mb-4">
                Join thousands of eco-conscious individuals making a difference. Monitor your daily carbon footprint, compete with others, and get personalized AI suggestions to reduce your environmental impact.
            </p>
            <div class="d-grid gap-2 d-md-flex">
                <a href="<?php echo e(route('register')); ?>" class="btn btn-success btn-lg px-4">
                    Start Tracking Free <i class="bi bi-arrow-right"></i>
                </a>
                <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-success btn-lg px-4">
                    Login
                </a>
            </div>
        </div>
        <div class="col-lg-6 text-center">
            <i class="bi bi-globe2 text-success" style="font-size: 300px; opacity: 0.3;"></i>
        </div>
    </div>

    <!-- Features Section -->
    <div class="row py-5">
        <div class="col-12 text-center mb-5">
            <h2 class="display-6 fw-bold">Why Choose Eco Footprint Tracker?</h2>
            <p class="text-muted">Everything you need to monitor and reduce your carbon footprint</p>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <i class="bi bi-journal-text text-success" style="font-size: 48px;"></i>
                    <h5 class="card-title mt-3">Track Daily Activities</h5>
                    <p class="card-text text-muted">
                        Log your travel, electricity usage, and diet choices. Get instant carbon footprint calculations.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <i class="bi bi-trophy text-warning" style="font-size: 48px;"></i>
                    <h5 class="card-title mt-3">Compete on Leaderboard</h5>
                    <p class="card-text text-muted">
                        See how you rank against others. Compete daily, weekly, and monthly for the lowest footprint.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <i class="bi bi-lightbulb text-info" style="font-size: 48px;"></i>
                    <h5 class="card-title mt-3">AI-Powered Suggestions</h5>
                    <p class="card-text text-muted">
                        Get personalized recommendations based on your habits to reduce your environmental impact.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <i class="bi bi-graph-up text-primary" style="font-size: 48px;"></i>
                    <h5 class="card-title mt-3">Visual Analytics</h5>
                    <p class="card-text text-muted">
                        Beautiful charts and graphs to visualize your progress over time.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <i class="bi bi-award text-danger" style="font-size: 48px;"></i>
                    <h5 class="card-title mt-3">Earn Achievements</h5>
                    <p class="card-text text-muted">
                        Unlock badges and achievements as you reach environmental milestones.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <i class="bi bi-shield-check text-success" style="font-size: 48px;"></i>
                    <h5 class="card-title mt-3">Secure & Private</h5>
                    <p class="card-text text-muted">
                        Your data is encrypted and secure. We respect your privacy always.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="row py-5">
        <div class="col-12 text-center">
            <div class="bg-success text-white p-5 rounded-3">
                <h2 class="display-6 fw-bold mb-3">Ready to Make a Difference?</h2>
                <p class="lead mb-4">Join our community of environmental champions today!</p>
                <a href="<?php echo e(route('register')); ?>" class="btn btn-light btn-lg px-5">
                    Get Started Now <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\programming\web\eco-footprint-tracker\resources\views/home.blade.php ENDPATH**/ ?>