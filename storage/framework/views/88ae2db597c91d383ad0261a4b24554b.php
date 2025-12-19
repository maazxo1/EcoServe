

<?php $__env->startSection('title', 'Welcome - Eco Footprint Tracker'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="hero py-5" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-3 fw-bold mb-4">Track Your Environmental Impact</h1>
                <p class="lead mb-4">Join thousands of eco-warriors making a difference. Monitor your carbon footprint, get personalized suggestions, and compete on the leaderboard!</p>
                <div class="d-flex gap-3">
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-light btn-lg px-5">
                        <i class="fas fa-rocket"></i> Start Free
                    </a>
                    <a href="#features" class="btn btn-outline-light btn-lg px-5">
                        Learn More
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-globe fa-10x opacity-75"></i>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-users fa-3x text-success mb-3"></i>
                        <h3 class="fw-bold">10,000+</h3>
                        <p class="text-muted">Active Users</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-cloud fa-3x text-success mb-3"></i>
                        <h3 class="fw-bold">500,000 kg</h3>
                        <p class="text-muted">CO2 Saved</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-tree fa-3x text-success mb-3"></i>
                        <h3 class="fw-bold">25,000</h3>
                        <p class="text-muted">Trees Equivalent</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-globe-americas fa-3x text-success mb-3"></i>
                        <h3 class="fw-bold">50+</h3>
                        <p class="text-muted">Countries</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Powerful Features</h2>
            <p class="lead text-muted">Everything you need to reduce your carbon footprint</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-calendar-check fa-3x text-success"></i>
                        </div>
                        <h5 class="card-title">Daily Activity Tracking</h5>
                        <p class="card-text">Track your travel, electricity, diet, waste, and water usage daily to understand your impact.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-calculator fa-3x text-success"></i>
                        </div>
                        <h5 class="card-title">Carbon Footprint Calculation</h5>
                        <p class="card-text">Automatic calculation of your CO2 emissions based on scientific factors and real data.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-trophy fa-3x text-success"></i>
                        </div>
                        <h5 class="card-title">Compete on Leaderboard</h5>
                        <p class="card-text">See how you rank against others. Daily, weekly, and monthly leaderboards to keep you motivated!</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-lightbulb fa-3x text-success"></i>
                        </div>
                        <h5 class="card-title">AI-Powered Suggestions</h5>
                        <p class="card-text">Get personalized recommendations to reduce your environmental impact based on your habits.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-medal fa-3x text-success"></i>
                        </div>
                        <h5 class="card-title">Earn Achievements</h5>
                        <p class="card-text">Unlock badges and rewards as you progress. Bronze, Silver, Gold, and Platinum achievements!</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-chart-line fa-3x text-success"></i>
                        </div>
                        <h5 class="card-title">Progress Charts</h5>
                        <p class="card-text">Visualize your journey with beautiful charts showing your carbon reduction over time.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">How It Works</h2>
            <p class="lead text-muted">Get started in 3 simple steps</p>
        </div>
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="position-relative">
                    <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <h2 class="mb-0">1</h2>
                    </div>
                    <h4>Sign Up Free</h4>
                    <p class="text-muted">Create your account in seconds. No credit card required.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="position-relative">
                    <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <h2 class="mb-0">2</h2>
                    </div>
                    <h4>Log Daily Activities</h4>
                    <p class="text-muted">Track your travel, energy use, diet, and more each day.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="position-relative">
                    <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <h2 class="mb-0">3</h2>
                    </div>
                    <h4>Reduce Your Footprint</h4>
                    <p class="text-muted">Follow AI suggestions and watch your carbon footprint decrease!</p>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="<?php echo e(route('register')); ?>" class="btn btn-success btn-lg px-5">
                <i class="fas fa-user-plus"></i> Join Now - It's Free!
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
    <div class="container text-center">
        <h2 class="display-5 fw-bold mb-4">Ready to Make a Difference?</h2>
        <p class="lead mb-4">Join our community of eco-conscious individuals working towards a sustainable future.</p>
        <a href="<?php echo e(route('register')); ?>" class="btn btn-light btn-lg px-5">
            <i class="fas fa-leaf"></i> Start Your Journey Today
        </a>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\programming\web\eco-footprint-tracker\resources\views/welcome.blade.php ENDPATH**/ ?>