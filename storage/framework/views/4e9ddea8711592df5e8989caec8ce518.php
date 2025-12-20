<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Eco Footprint Tracker'); ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        body {
            background: #0f172a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Premium Navbar */
        .premium-navbar {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border-bottom: 1px solid rgba(148, 163, 184, 0.1);
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }
        
        .navbar-brand {
            font-size: 1.25rem;
            font-weight: 800;
            color: #f1f5f9 !important;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            letter-spacing: -0.02em;
        }
        
        .navbar-brand i {
            font-size: 1.5rem;
            color: #06b6d4;
        }
        
        .navbar-brand:hover {
            color: #06b6d4 !important;
        }
        
        .nav-link {
            color: #94a3b8 !important;
            font-weight: 600;
            font-size: 0.9375rem;
            padding: 0.5rem 1rem !important;
            border-radius: 10px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .nav-link:hover {
            color: #06b6d4 !important;
            background: rgba(6, 182, 212, 0.1);
        }
        
        .nav-link.active {
            color: #06b6d4 !important;
            background: rgba(6, 182, 212, 0.1);
        }
        
        .nav-link i {
            font-size: 1.125rem;
        }
        
        .dropdown-toggle {
            background: rgba(6, 182, 212, 0.1);
            border: 1px solid rgba(6, 182, 212, 0.2);
            color: #06b6d4 !important;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .dropdown-toggle:hover {
            background: rgba(6, 182, 212, 0.2);
            border-color: rgba(6, 182, 212, 0.3);
        }
        
        .dropdown-menu {
            background: #1e293b;
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 12px;
            padding: 0.5rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            margin-top: 0.5rem;
        }
        
        .dropdown-item {
            color: #cbd5e1;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .dropdown-item:hover {
            background: rgba(6, 182, 212, 0.1);
            color: #06b6d4;
        }
        
        .dropdown-divider {
            border-color: rgba(148, 163, 184, 0.1);
            margin: 0.5rem 0;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
        }
        
        /* Premium Footer */
        .premium-footer {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border-top: 1px solid rgba(148, 163, 184, 0.1);
            padding: 2rem 0;
            margin-top: 4rem;
        }
        
        .footer-content {
            color: #94a3b8;
            text-align: center;
            font-size: 0.9375rem;
        }
        
        .footer-content strong {
            background: linear-gradient(135deg, #06b6d4 0%, #a855f7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
        }
        
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 1rem;
            flex-wrap: wrap;
        }
        
        .footer-link {
            color: #64748b;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
            font-size: 0.875rem;
        }
        
        .footer-link:hover {
            color: #06b6d4;
        }
        
        /* Mobile Menu */
        .navbar-toggler {
            border: 1px solid rgba(148, 163, 184, 0.2);
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
        }
        
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(148, 163, 184, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
        @media (max-width: 991px) {
            .navbar-collapse {
                background: rgba(30, 41, 59, 0.95);
                padding: 1rem;
                border-radius: 12px;
                margin-top: 1rem;
                border: 1px solid rgba(148, 163, 184, 0.1);
            }
        }
    </style>
</head>
<body>
    <!-- Premium Navbar -->
    <nav class="navbar navbar-expand-lg premium-navbar">
        <div class="container-fluid px-4">
           <a class="navbar-brand" href="<?php echo e(route('home')); ?>">
    <i class="bi bi-globe2"></i>
    EcoServe
</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <?php if(auth()->guard()->check()): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                                <i class="bi bi-speedometer2"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('activities.*') ? 'active' : ''); ?>" href="<?php echo e(route('activities.index')); ?>">
                                <i class="bi bi-calendar-check"></i>
                                Activities
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('leaderboard') ? 'active' : ''); ?>" href="<?php echo e(route('leaderboard')); ?>">
                                <i class="bi bi-trophy"></i>
                                Leaderboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('suggestions') ? 'active' : ''); ?>" href="<?php echo e(route('suggestions')); ?>">
                                <i class="bi bi-lightbulb"></i>
                                Suggestions
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('achievements') ? 'active' : ''); ?>" href="<?php echo e(route('achievements')); ?>">
                                <i class="bi bi-award"></i>
                                Achievements
                            </a>
                        </li>
                        <li class="nav-item dropdown ms-2">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i>
                                <?php echo e(auth()->user()->name); ?>

                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="<?php echo e(route('profile')); ?>">
                                        <i class="bi bi-person"></i> Profile
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="dropdown-item">
                                            <i class="bi bi-box-arrow-right"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('login')); ?>">
                                <i class="bi bi-box-arrow-in-right"></i>
                                Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('register')); ?>">
                                <i class="bi bi-person-plus"></i>
                                Register
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Premium Footer -->
    <footer class="premium-footer">
        <div class="container">
            <div class="footer-content">
                <p class="mb-2">© <?php echo e(date('Y')); ?> <strong>Eco Footprint Tracker</strong>. Track your environmental impact. 🌱</p>
                <div class="footer-links">
                    <a href="#" class="footer-link">About</a>
                    <a href="#" class="footer-link">Privacy Policy</a>
                    <a href="#" class="footer-link">Terms of Service</a>
                    <a href="#" class="footer-link">Contact</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html><?php /**PATH C:\programming\web\eco-footprint-tracker\resources\views/layouts/app.blade.php ENDPATH**/ ?>