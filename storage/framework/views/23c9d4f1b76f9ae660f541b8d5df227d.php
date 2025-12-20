

<?php $__env->startSection('title', 'My Activities '); ?>

<?php $__env->startSection('content'); ?>
<div class="premium-activities">
    <!-- Header -->
    <div class="activities-header">
        <div>
            <h2 class="page-title">
                <i class="bi bi-journal-text"></i>
                My Activities
            </h2>
            <p class="page-subtitle">Track and manage your daily environmental activities</p>
        </div>
        <a href="<?php echo e(route('activities.create')); ?>" class="btn-premium-primary">
            <i class="bi bi-plus-circle-fill"></i>
            Log New Activity
        </a>
    </div>

    <!-- Success Message -->
    <?php if(session('success')): ?>
        <div class="alert-premium success">
            <i class="bi bi-check-circle-fill"></i>
            <span><?php echo e(session('success')); ?></span>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                <i class="bi bi-x"></i>
            </button>
        </div>
    <?php endif; ?>

    <!-- Total Footprint Card -->
    <div class="total-footprint-card">
        <div class="footprint-content">
            <div class="footprint-info">
                <span class="footprint-label">TOTAL CARBON FOOTPRINT</span>
                <h2 class="footprint-value"><?php echo e(number_format($totalFootprint, 2)); ?> <span class="unit">kg CO₂</span></h2>
                <div class="footprint-meta">
                    <i class="bi bi-calendar3"></i>
                    <span><?php echo e($activities->total()); ?> activities logged</span>
                </div>
            </div>
            <div class="footprint-icon">
                <i class="bi bi-cloud-fill"></i>
            </div>
        </div>
    </div>

    <!-- Activities Table Card -->
    <div class="activities-table-card">
        <div class="table-card-header">
            <h5><i class="bi bi-list-ul"></i> Activity History</h5>
        </div>
        
        <?php if($activities->count() > 0): ?>
            <div class="table-container">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Travel</th>
                            <th>Electricity</th>
                            <th>Diet</th>
                            <th>Waste</th>
                            <th>Water</th>
                            <th>CO₂ Footprint</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <div class="date-cell">
                                        <strong><?php echo e($activity->activity_date->format('M d, Y')); ?></strong>
                                        <small><?php echo e($activity->activity_date->diffForHumans()); ?></small>
                                    </div>
                                </td>
                                <td>
                                    <div class="activity-cell">
                                        <i class="bi bi-<?php echo e($activity->travel_mode == 'car' ? 'car-front-fill' : ($activity->travel_mode == 'bike' ? 'bicycle' : 'bus-front-fill')); ?>"></i>
                                        <div>
                                            <span><?php echo e(ucfirst(str_replace('_', ' ', $activity->travel_mode))); ?></span>
                                            <small><?php echo e($activity->travel_distance); ?> km</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="activity-cell">
                                        <i class="bi bi-lightning-charge-fill text-warning"></i>
                                        <span><?php echo e($activity->electricity_usage); ?> kWh</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="activity-cell">
                                        <i class="bi bi-egg-fried"></i>
                                        <div>
                                            <span><?php echo e(ucfirst($activity->diet_type)); ?></span>
                                            <small><?php echo e($activity->meals_count); ?> meals</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="activity-cell">
                                        <i class="bi bi-trash-fill"></i>
                                        <div>
                                            <span><?php echo e($activity->waste_generated); ?> kg</span>
                                            <?php if($activity->recycling_done): ?>
                                                <small class="recycled"><i class="bi bi-recycle"></i> Recycled</small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="activity-cell">
                                        <i class="bi bi-droplet-fill text-info"></i>
                                        <span><?php echo e($activity->water_usage); ?> L</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="carbon-badge <?php echo e($activity->carbon_footprint > 30 ? 'high' : ($activity->carbon_footprint > 15 ? 'medium' : 'low')); ?>">
                                        <?php echo e(number_format($activity->carbon_footprint, 2)); ?> kg
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?php echo e(route('activities.edit', $activity->id)); ?>" class="btn-action edit" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <form action="<?php echo e(route('activities.destroy', $activity->id)); ?>" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Delete this activity?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn-action delete" title="Delete">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="table-footer">
                <?php echo e($activities->links()); ?>

            </div>
        <?php else: ?>
            <div class="empty-state-large">
                <i class="bi bi-inbox"></i>
                <h4>No Activities Yet</h4>
                <p>Start tracking your environmental impact today!</p>
                <a href="<?php echo e(route('activities.create')); ?>" class="btn-premium-primary">
                    <i class="bi bi-plus-circle-fill"></i>
                    Log Your First Activity
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Tips Card -->
    <div class="tips-card">
        <h5><i class="bi bi-lightbulb-fill"></i> Activity Logging Tips</h5>
        <ul>
            <li>Log your activities daily for accurate tracking</li>
            <li>Be honest with your inputs for better suggestions</li>
            <li>Check your dashboard for insights and trends</li>
            <li>Aim to reduce your carbon footprint over time</li>
        </ul>
    </div>
</div>

<style>
.premium-activities {
    max-width: 1400px;
    margin: 0 auto;
    padding: 2rem;
}

.activities-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 2rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.page-title {
    font-size: 2rem;
    font-weight: 800;
    color: #f1f5f9;
    margin: 0 0 0.5rem 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.page-title i {
    color: #06b6d4;
}

.page-subtitle {
    color: #94a3b8;
    margin: 0;
    font-size: 1rem;
}

.btn-premium-primary {
    padding: 0.875rem 1.75rem;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
}

.btn-premium-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
    color: white;
}

/* Alert */
.alert-premium {
    background: rgba(30, 41, 59, 0.8);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    padding: 1rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 2rem;
}

.alert-premium.success {
    background: rgba(16, 185, 129, 0.1);
    border-color: rgba(16, 185, 129, 0.3);
    color: #10b981;
}

.alert-premium i {
    font-size: 1.25rem;
}

.alert-close {
    margin-left: auto;
    background: none;
    border: none;
    color: inherit;
    font-size: 1.25rem;
    cursor: pointer;
    opacity: 0.7;
    transition: opacity 0.3s ease;
}

.alert-close:hover {
    opacity: 1;
}

/* Total Footprint Card */
.total-footprint-card {
    background: linear-gradient(135deg, #a855f7 0%, #7c3aed 100%);
    border-radius: 20px;
    padding: 2.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 40px rgba(168, 85, 247, 0.3);
}

.footprint-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.footprint-label {
    font-size: 0.875rem;
    font-weight: 700;
    color: rgba(255, 255, 255, 0.8);
    letter-spacing: 1.5px;
    display: block;
    margin-bottom: 1rem;
}

.footprint-value {
    font-size: 3rem;
    font-weight: 800;
    color: white;
    margin: 0 0 1rem 0;
}

.footprint-value .unit {
    font-size: 1.5rem;
    opacity: 0.9;
}

.footprint-meta {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: rgba(255, 255, 255, 0.9);
    font-size: 1rem;
}

.footprint-icon {
    font-size: 6rem;
    color: rgba(255, 255, 255, 0.2);
}

/* Table Card */
.activities-table-card {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    margin-bottom: 2rem;
}

.table-card-header {
    padding: 1.5rem 2rem;
    border-bottom: 1px solid rgba(148, 163, 184, 0.1);
}

.table-card-header h5 {
    margin: 0;
    color: #f1f5f9;
    font-weight: 700;
    font-size: 1.125rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.table-container {
    overflow-x: auto;
}

.premium-table {
    width: 100%;
    border-collapse: collapse;
}

.premium-table thead {
    background: rgba(30, 41, 59, 0.5);
}

.premium-table th {
    padding: 1rem 1.5rem;
    text-align: left;
    font-weight: 600;
    color: #94a3b8;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 1px solid rgba(148, 163, 184, 0.1);
}

.premium-table tbody tr {
    border-bottom: 1px solid rgba(148, 163, 184, 0.05);
    transition: all 0.2s ease;
}

.premium-table tbody tr:hover {
    background: rgba(30, 41, 59, 0.3);
}

.premium-table td {
    padding: 1.25rem 1.5rem;
    color: #cbd5e1;
}

.date-cell {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.date-cell strong {
    color: #f1f5f9;
    font-size: 0.9375rem;
}

.date-cell small {
    color: #64748b;
    font-size: 0.8125rem;
}

.activity-cell {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.activity-cell i {
    font-size: 1.25rem;
    color: #06b6d4;
}

.activity-cell > div {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.activity-cell small {
    color: #64748b;
    font-size: 0.8125rem;
}

.activity-cell small.recycled {
    color: #10b981;
}

.carbon-badge {
    padding: 0.5rem 1rem;
    border-radius: 100px;
    font-weight: 600;
    font-size: 0.875rem;
    display: inline-block;
}

.carbon-badge.low {
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
    border: 1px solid rgba(16, 185, 129, 0.3);
}

.carbon-badge.medium {
    background: rgba(245, 158, 11, 0.1);
    color: #f59e0b;
    border: 1px solid rgba(245, 158, 11, 0.3);
}

.carbon-badge.high {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.3);
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.btn-action {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
}

.btn-action.edit {
    background: rgba(6, 182, 212, 0.1);
    color: #06b6d4;
    border: 1px solid rgba(6, 182, 212, 0.2);
}

.btn-action.edit:hover {
    background: rgba(6, 182, 212, 0.2);
    transform: scale(1.1);
}

.btn-action.delete {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.2);
}

.btn-action.delete:hover {
    background: rgba(239, 68, 68, 0.2);
    transform: scale(1.1);
}

/* Empty State */
.empty-state-large {
    text-align: center;
    padding: 5rem 2rem;
    color: #64748b;
}

.empty-state-large i {
    font-size: 5rem;
    margin-bottom: 1.5rem;
    display: block;
    opacity: 0.5;
}

.empty-state-large h4 {
    color: #cbd5e1;
    margin-bottom: 0.75rem;
}

.empty-state-large p {
    margin-bottom: 2rem;
}

/* Table Footer */
.table-footer {
    padding: 1.5rem 2rem;
    border-top: 1px solid rgba(148, 163, 184, 0.1);
}

/* Tips Card */
.tips-card {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
}

.tips-card h5 {
    color: #f1f5f9;
    margin: 0 0 1.5rem 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 700;
}

.tips-card h5 i {
    color: #f59e0b;
}

.tips-card ul {
    margin: 0;
    padding-left: 1.5rem;
    color: #cbd5e1;
    line-height: 2;
}

.tips-card li {
    margin-bottom: 0.5rem;
}

/* Responsive */
@media (max-width: 768px) {
    .premium-activities {
        padding: 1rem;
    }
    
    .activities-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .page-title {
        font-size: 1.5rem;
    }
    
    .total-footprint-card {
        padding: 2rem;
    }
    
    .footprint-content {
        flex-direction: column;
        text-align: center;
    }
    
    .footprint-value {
        font-size: 2.5rem;
    }
    
    .footprint-icon {
        font-size: 4rem;
    }
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\programming\web\eco-footprint-tracker\resources\views/activities/index.blade.php ENDPATH**/ ?>