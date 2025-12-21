

<?php $__env->startSection('title', 'Login '); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-container">
    <div class="auth-bg"></div>

    <div class="auth-wrapper">
        <!-- 🌍 HERO / EARTH -->
        <div class="auth-hero">
            <div class="hero-visual">
                <div class="planet-large">🌍</div>
                <div class="orbit-large orbit-1"></div>
                <div class="orbit-large orbit-2"></div>
            </div>
            <h1 class="auth-title gradient-text">Welcome Back!</h1>
            <p class="auth-subtitle">Log in to continue your eco journey 🌱</p>
        </div>

        <!-- LOGIN CARD -->
        <div class="auth-card">
            <h2 class="card-title">Login to Your Account</h2>
            <p class="card-subtitle">
                Track your environmental impact and make a difference
            </p>

            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>

                <!-- EMAIL -->
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input
                            type="email"
                            name="email"
                            value="<?php echo e(old('email')); ?>"
                            class="form-input <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            placeholder="your.email@example.com"
                            required
                        >
                    </div>
                </div>

                <!-- PASSWORD -->
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input
                            type="password"
                            name="password"
                            class="form-input <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            placeholder="Enter your password"
                            required
                        >
                    </div>
                </div>

                <!-- REMEMBER -->
                <div class="remember-row">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember me</label>
                </div>

                <!-- BUTTON -->
                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </button>
            </form>

            <div class="auth-links">
                
                <p>
                    Don’t have an account?
                    <a href="<?php echo e(route('register')); ?>">Register now</a>
                </p>
            </div>
        </div>
    </div>
</div>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');

* {
    font-family: 'Inter', sans-serif;
}

.auth-container {
    min-height: 100vh;
    background: #020617;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    position: relative;
    overflow: hidden;
}

.auth-bg {
    position: absolute;
    inset: 0;
    background:
        radial-gradient(circle at 20% 40%, rgba(14,165,233,.12), transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(168,85,247,.12), transparent 50%);
}

.auth-wrapper {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    max-width: 1100px;
    width: 100%;
    align-items: center;
}

/* 🌍 HERO */
.auth-hero {
    text-align: center;
}

.hero-visual {
    position: relative;
    width: 200px;
    height: 200px;
    margin: 0 auto 2rem;
}

.planet-large {
    font-size: 120px;
    animation: float 6s ease-in-out infinite;
}

.orbit-large {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    border: 2px dashed rgba(14,165,233,.25);
    animation: rotate 20s linear infinite;
}

.orbit-2 {
    animation-duration: 30s;
    animation-direction: reverse;
}

@keyframes float {
    50% { transform: translateY(-18px); }
}

@keyframes rotate {
    to { transform: rotate(360deg); }
}

.auth-title {
    font-size: 3rem;
    font-weight: 800;
}

.gradient-text {
    background: linear-gradient(135deg, #06b6d4, #a855f7);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.auth-subtitle {
    color: #94a3b8;
    font-size: 1.2rem;
}

/* CARD */
.auth-card {
    background: rgba(15,23,42,.85);
    border-radius: 22px;
    padding: 3rem;
    box-shadow: 0 25px 70px rgba(0,0,0,.55);
    color: #e5e7eb;
}

.card-title {
    font-size: 1.8rem;
    font-weight: 700;
}

.card-subtitle {
    color: #94a3b8;
    margin-bottom: 2rem;
}

.form-group {
    margin-bottom: 1.3rem;
}

.form-label {
    font-weight: 600;
    font-size: .9rem;
    margin-bottom: .4rem;
}

.input-wrapper {
    display: flex;
    align-items: center;
    background: rgba(30,41,59,.6);
    border: 1px solid rgba(148,163,184,.25);
    border-radius: 12px;
    padding: 0 .75rem;
}

.input-icon {
    width: 36px;
    display: flex;
    justify-content: center;
    color: #94a3b8;
}

.form-input {
    flex: 1;
    background: transparent;
    border: none;
    outline: none;
    color: #f8fafc;
    padding: .75rem 0;
}

.form-input::placeholder {
    color: #64748b;
}

/* Override browser autofill styles */
.form-input:-webkit-autofill,
.form-input:-webkit-autofill:hover,
.form-input:-webkit-autofill:focus,
.form-input:-webkit-autofill:active {
    -webkit-box-shadow: 0 0 0 30px rgba(30,41,59,.6) inset !important;
    -webkit-text-fill-color: #f8fafc !important;
    caret-color: #f8fafc !important;
    transition: background-color 5000s ease-in-out 0s;
}

/* For Firefox */
.form-input:-moz-autofill,
.form-input:-moz-autofill:hover,
.form-input:-moz-autofill:focus {
    box-shadow: 0 0 0 30px rgba(30,41,59,.6) inset !important;
    color: #f8fafc !important;
}

.remember-row {
    display: flex;
    align-items: center;
    gap: .5rem;
    margin: 1rem 0 1.6rem;
    font-size: .9rem;
    color: #cbd5e1;
}

.btn-login {
    width: 100%;
    padding: .9rem;
    border-radius: 12px;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    border: none;
    color: white;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
}

.auth-links {
    margin-top: 1.8rem;
    text-align: center;
    font-size: .9rem;
}

.auth-links a {
    color: #22d3ee;
    font-weight: 600;
    text-decoration: none;
}

/* 📱 MOBILE */
@media (max-width: 900px) {
    .auth-wrapper {
        grid-template-columns: 1fr;
    }

    .auth-hero {
        display: none;
    }
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\programming\web\eco-footprint-tracker\resources\views/auth/login.blade.php ENDPATH**/ ?>