

<?php $__env->startSection('title', 'Profile - Eco Footprint Tracker'); ?>

<?php $__env->startSection('content'); ?>
<div class="premium-profile">
    <!-- Animated Background -->
    <div class="profile-bg"></div>
    
    <!-- Hero Section -->
    <div class="profile-hero">
        <div class="hero-content">
            <div class="hero-badge">
                <span class="status-dot"></span>
                <span>ACCOUNT SETTINGS</span>
            </div>
            <h1 class="hero-title">
                My <span class="gradient-text">Profile</span>
            </h1>
            <p class="hero-subtitle">Manage your account settings and preferences</p>
        </div>
    </div>

    <!-- Success Message -->
    <?php if(session('success')): ?>
        <div class="alert-premium alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <span><?php echo e(session('success')); ?></span>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                <i class="bi bi-x"></i>
            </button>
        </div>
    <?php endif; ?>

    <!-- Profile Grid -->
    <div class="profile-grid">
        <!-- Left Column - Profile Info -->
        <div class="profile-sidebar">
            <!-- Avatar Card -->
            <div class="avatar-card">
                <div class="avatar-wrapper">
                    <?php if($user->profile_image): ?>
                        <img src="<?php echo e(asset('storage/' . $user->profile_image)); ?>" 
                             alt="Avatar" 
                             class="avatar-image">
                    <?php else: ?>
                        <div class="avatar-placeholder">
                            <span><?php echo e(strtoupper(substr($user->name, 0, 1))); ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="avatar-badge">
                        <i class="bi bi-patch-check-fill"></i>
                    </div>
                </div>
                
                <h3 class="user-name"><?php echo e($user->name); ?></h3>
                <p class="user-email"><?php echo e($user->email); ?></p>
                
                <!-- Upload Avatar -->
                <form action="<?php echo e(route('profile.avatar')); ?>" method="POST" enctype="multipart/form-data" class="avatar-form">
                    <?php echo csrf_field(); ?>
                    <div class="file-input-wrapper">
                        <input type="file" name="avatar" id="avatar" class="file-input" accept="image/*" required>
                        <label for="avatar" class="file-label">
                            <i class="bi bi-image"></i>
                            Choose Image
                        </label>
                    </div>
                    <?php $__errorArgs = ['avatar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <small class="error-text"><?php echo e($message); ?></small>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    
                    <div class="avatar-actions">
                        <button type="submit" class="btn-upload">
                            <i class="bi bi-upload"></i>
                            Upload Avatar
                        </button>
                        <?php if($user->profile_image): ?>
                            <button type="button" class="btn-remove" onclick="deleteAvatar()">
                                <i class="bi bi-trash"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Stats Card -->
            <div class="stats-card">
                <div class="stats-header">
                    <i class="bi bi-graph-up-arrow"></i>
                    <h3>Your Statistics</h3>
                </div>
                <div class="stats-list">
                    <div class="stat-item">
                        <div class="stat-icon calendar">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-value"><?php echo e($userStats->total_days_tracked ?? 0); ?></span>
                            <span class="stat-label">Days Tracked</span>
                        </div>
                    </div>

                    <div class="stat-item">
                        <div class="stat-icon streak">
                            <i class="bi bi-fire"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-value"><?php echo e($userStats->current_streak ?? 0); ?></span>
                            <span class="stat-label">Current Streak</span>
                        </div>
                    </div>

                    <div class="stat-item">
                        <div class="stat-icon trophy">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-value"><?php echo e($achievementCount); ?></span>
                            <span class="stat-label">Achievements</span>
                        </div>
                    </div>

                    <div class="stat-item">
                        <div class="stat-icon tree">
                            <i class="bi bi-tree-fill"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-value"><?php echo e(number_format($userStats->trees_equivalent ?? 0, 1)); ?></span>
                            <span class="stat-label">Trees Saved</span>
                        </div>
                    </div>

                    <div class="stat-item">
                        <div class="stat-icon member">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-value"><?php echo e($accountAge); ?></span>
                            <span class="stat-label">Days Member</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Edit Forms -->
        <div class="profile-main">
            <!-- Edit Profile Card -->
            <div class="form-card">
                <div class="form-header">
                    <div class="form-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <div>
                        <h3 class="form-title">Profile Information</h3>
                        <p class="form-subtitle">Update your personal details</p>
                    </div>
                </div>
                
                <form action="<?php echo e(route('profile.update')); ?>" method="POST" class="premium-form">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    
                    <div class="form-group">
                        <label for="name" class="form-label">
                            <i class="bi bi-person"></i>
                            Full Name
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               class="form-input <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               value="<?php echo e(old('name', $user->name)); ?>" 
                               placeholder="Enter your full name"
                               required>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="error-message"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope"></i>
                            Email Address
                        </label>
                        <input type="email" 
                               name="email" 
                               id="email" 
                               class="form-input <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               value="<?php echo e(old('email', $user->email)); ?>" 
                               placeholder="Enter your email"
                               required>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="error-message"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="bi bi-check-circle-fill"></i>
                        Update Profile
                    </button>
                </form>
            </div>

            <!-- Change Password Card -->
            <div class="form-card password-card">
                <div class="form-header">
                    <div class="form-icon security">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <div>
                        <h3 class="form-title">Security Settings</h3>
                        <p class="form-subtitle">Update your password</p>
                    </div>
                </div>
                
                <form action="<?php echo e(route('profile.password')); ?>" method="POST" class="premium-form">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    
                    <div class="form-group">
                        <label for="current_password" class="form-label">
                            <i class="bi bi-lock"></i>
                            Current Password
                        </label>
                        <input type="password" 
                               name="current_password" 
                               id="current_password" 
                               class="form-input <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               placeholder="Enter current password"
                               required>
                        <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="error-message"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-group">
                        <label for="new_password" class="form-label">
                            <i class="bi bi-key"></i>
                            New Password
                        </label>
                        <input type="password" 
                               name="new_password" 
                               id="new_password" 
                               class="form-input <?php $__errorArgs = ['new_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               placeholder="Enter new password"
                               required>
                        <?php $__errorArgs = ['new_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="error-message"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <small class="form-hint">Minimum 8 characters required</small>
                    </div>

                    <div class="form-group">
                        <label for="new_password_confirmation" class="form-label">
                            <i class="bi bi-key-fill"></i>
                            Confirm New Password
                        </label>
                        <input type="password" 
                               name="new_password_confirmation" 
                               id="new_password_confirmation" 
                               class="form-input" 
                               placeholder="Re-enter new password"
                               required>
                    </div>

                    <button type="submit" class="btn-submit security-btn">
                        <i class="bi bi-shield-check"></i>
                        Change Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Avatar Form (Hidden) -->
<form id="deleteAvatarForm" action="<?php echo e(route('profile.avatar.delete')); ?>" method="POST" style="display: none;">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
</form>

<script>
function deleteAvatar() {
    if (confirm('Are you sure you want to remove your avatar?')) {
        document.getElementById('deleteAvatarForm').submit();
    }
}
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');

* {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}

.premium-profile {
    min-height: 100vh;
    background: #0f172a;
    padding: 2rem;
    position: relative;
    overflow: hidden;
}

.profile-bg {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at 20% 50%, rgba(6, 182, 212, 0.08) 0%, transparent 50%), radial-gradient(circle at 80% 80%, rgba(168, 85, 247, 0.08) 0%, transparent 50%), radial-gradient(circle at 40% 10%, rgba(34, 211, 238, 0.06) 0%, transparent 40%);
    z-index: 0;
    pointer-events: none;
}

.premium-profile > * {
    position: relative;
    z-index: 1;
}

.profile-hero {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 24px;
    padding: 3rem;
    margin-bottom: 2rem;
    box-shadow: 0 20px 60px -12px rgba(0, 0, 0, 0.4);
    position: relative;
    overflow: hidden;
}

.profile-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(6, 182, 212, 0.3), transparent);
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: rgba(6, 182, 212, 0.1);
    border: 1px solid rgba(6, 182, 212, 0.2);
    border-radius: 100px;
    color: #22d3ee;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 1rem;
}

.status-dot {
    width: 8px;
    height: 8px;
    background: #22d3ee;
    border-radius: 50%;
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% {
        box-shadow: 0 0 0 0 rgba(34, 211, 238, 0.7);
    }
    50% {
        box-shadow: 0 0 0 10px rgba(34, 211, 238, 0);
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
    background: linear-gradient(135deg, #06b6d4 0%, #a855f7 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-subtitle {
    font-size: 1.125rem;
    color: #94a3b8;
    margin: 0;
}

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

.profile-grid {
    display: grid;
    grid-template-columns: 380px 1fr;
    gap: 2rem;
}

.avatar-card {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 24px;
    padding: 2.5rem;
    text-align: center;
    margin-bottom: 1.5rem;
}

.avatar-wrapper {
    position: relative;
    width: 160px;
    height: 160px;
    margin: 0 auto 1.5rem;
}

.avatar-image {
    width: 160px;
    height: 160px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #06b6d4;
    box-shadow: 0 8px 32px rgba(6, 182, 212, 0.3);
}

.avatar-placeholder {
    width: 160px;
    height: 160px;
    border-radius: 50%;
    background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    border: 4px solid #06b6d4;
    box-shadow: 0 8px 32px rgba(6, 182, 212, 0.3);
}

.avatar-placeholder span {
    font-size: 4rem;
    color: white;
    font-weight: 800;
    letter-spacing: -0.02em;
}

.avatar-badge {
    position: absolute;
    bottom: 8px;
    right: 8px;
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #10b981, #059669);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
    border: 3px solid #0f172a;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
}

.user-name {
    font-size: 1.5rem;
    font-weight: 700;
    color: #f1f5f9;
    margin: 0 0 0.5rem 0;
}

.user-email {
    color: #64748b;
    font-size: 0.9375rem;
    margin: 0 0 2rem 0;
}

.avatar-form {
    margin-top: 2rem;
}

.file-input-wrapper {
    margin-bottom: 1rem;
}

.file-input {
    display: none;
}

.file-label {
    display: block;
    padding: 0.75rem 1.5rem;
    background: rgba(30, 41, 59, 0.5);
    border: 2px dashed rgba(148, 163, 184, 0.3);
    border-radius: 12px;
    color: #cbd5e1;
    font-weight: 600;
    font-size: 0.9375rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.file-label:hover {
    background: rgba(30, 41, 59, 0.7);
    border-color: rgba(6, 182, 212, 0.5);
    color: #06b6d4;
}

.error-text {
    display: block;
    color: #ef4444;
    font-size: 0.8125rem;
    margin-top: 0.5rem;
}

.avatar-actions {
    display: flex;
    gap: 0.75rem;
}

.btn-upload {
    flex: 1;
    padding: 0.875rem 1.5rem;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.9375rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
}

.btn-upload:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
}

.btn-remove {
    padding: 0.875rem 1.25rem;
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.2);
    border-radius: 12px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-remove:hover {
    background: rgba(239, 68, 68, 0.2);
    transform: translateY(-2px);
}

.stats-card {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 24px;
    padding: 2rem;
}

.stats-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid rgba(148, 163, 184, 0.1);
}

.stats-header i {
    font-size: 1.5rem;
    color: #06b6d4;
}

.stats-header h3 {
    font-size: 1.125rem;
    font-weight: 700;
    color: #f1f5f9;
    margin: 0;
}

.stats-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(30, 41, 59, 0.3);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 12px;
    transition: all 0.3s ease;
}

.stat-item:hover {
    background: rgba(30, 41, 59, 0.5);
    transform: translateX(4px);
}

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.stat-icon.calendar {
    background: linear-gradient(135deg, rgba(6, 182, 212, 0.2), rgba(6, 182, 212, 0.1));
    color: #06b6d4;
}

.stat-icon.streak {
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(239, 68, 68, 0.1));
    color: #ef4444;
}

.stat-icon.trophy {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(245, 158, 11, 0.1));
    color: #f59e0b;
}

.stat-icon.tree {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(16, 185, 129, 0.1));
    color: #10b981;
}

.stat-icon.member {
    background: linear-gradient(135deg, rgba(168, 85, 247, 0.2), rgba(168, 85, 247, 0.1));
    color: #a855f7;
}

.stat-info {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.stat-value {
    font-size: 1.5rem;
    font-weight: 800;
    color: #f1f5f9;
    letter-spacing: -0.02em;
}

.stat-label {
    font-size: 0.8125rem;
    color: #64748b;
    font-weight: 500;
}

.form-card {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 24px;
    padding: 2.5rem;
    margin-bottom: 2rem;
}

.form-header {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid rgba(148, 163, 184, 0.1);
}

.form-icon {
    width: 64px;
    height: 64px;
    border-radius: 16px;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    flex-shrink: 0;
    box-shadow: 0 8px 24px rgba(6, 182, 212, 0.3);
}

.form-icon.security {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    box-shadow: 0 8px 24px rgba(245, 158, 11, 0.3);
}

.form-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #f1f5f9;
    margin: 0 0 0.25rem 0;
}

.form-subtitle {
    font-size: 0.9375rem;
    color: #64748b;
    margin: 0;
}

.premium-form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.form-label {
    font-size: 0.9375rem;
    font-weight: 600;
    color: #cbd5e1;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.form-label i {
    color: #64748b;
}

.form-input {
    padding: 1rem 1.25rem;
    background: rgba(30, 41, 59, 0.5);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    color: #f1f5f9;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.form-input:focus {
    outline: none;
    background: rgba(30, 41, 59, 0.7);
    border-color: #06b6d4;
    box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
}

.form-input::placeholder {
    color: #475569;
}

.form-input.is-invalid {
    border-color: #ef4444;
}

.error-message {
    color: #ef4444;
    font-size: 0.8125rem;
    font-weight: 500;
}

.form-hint {
    color: #64748b;
    font-size: 0.8125rem;
}

.btn-submit {
    padding: 1rem 2rem;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    box-shadow: 0 8px 24px rgba(6, 182, 212, 0.3);
    margin-top: 0.5rem;
}

.btn-submit:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 32px rgba(6, 182, 212, 0.4);
}

.security-btn {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    box-shadow: 0 8px 24px rgba(245, 158, 11, 0.3);
}

.security-btn:hover {
    box-shadow: 0 12px 32px rgba(245, 158, 11, 0.4);
}

@media (max-width: 1200px) {
    .profile-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .premium-profile {
        padding: 1rem;
    }
    
    .profile-hero {
        padding: 2rem;
    }
    
    .hero-title {
        font-size: 2rem;
    }
    
    .avatar-wrapper,
    .avatar-image,
    .avatar-placeholder {
        width: 120px;
        height: 120px;
    }
    
    .avatar-placeholder span {
        font-size: 3rem;
    }
    
    .form-card {
        padding: 1.5rem;
    }
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\programming\web\eco-footprint-tracker\resources\views/profile/index.blade.php ENDPATH**/ ?>