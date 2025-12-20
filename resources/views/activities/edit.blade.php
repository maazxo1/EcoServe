@extends('layouts.app')

@section('title', 'Edit Activity')

@section('content')
<div class="premium-form-page">
    <div class="form-header">
        <div>
            <h2 class="page-title">
                <i class="bi bi-pencil-square"></i>
                Edit Activity
            </h2>
            <p class="page-subtitle">Update your activity details</p>
        </div>
        <a href="{{ route('activities.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i>
            Back
        </a>
    </div>

    <div class="form-card">
        <form action="{{ route('activities.update', $activity->id) }}" method="POST" id="activityForm">
            @csrf
            @method('PUT')

            <div class="form-section">
                <label class="form-label">
                    <i class="bi bi-calendar3"></i>
                    Activity Date
                </label>
                <input type="date" class="form-input" name="activity_date" value="{{ $activity->activity_date->format('Y-m-d') }}" max="{{ date('Y-m-d') }}" required>
            </div>

            <div class="category-section travel">
                <div class="category-header">
                    <i class="bi bi-car-front-fill"></i>
                    <span>Travel</span>
                </div>
                <div class="category-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Mode</label>
                            <select class="form-input" id="travel_mode" name="travel_mode" required>
                                <option value="walk" {{ $activity->travel_mode == 'walk' ? 'selected' : '' }}>🚶 Walk</option>
                                <option value="bike" {{ $activity->travel_mode == 'bike' ? 'selected' : '' }}>🚲 Bike</option>
                                <option value="public_transport" {{ $activity->travel_mode == 'public_transport' ? 'selected' : '' }}>🚌 Public</option>
                                <option value="motorcycle" {{ $activity->travel_mode == 'motorcycle' ? 'selected' : '' }}>🏍️ Motorcycle</option>
                                <option value="car" {{ $activity->travel_mode == 'car' ? 'selected' : '' }}>🚗 Car</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Distance (km)</label>
                            <input type="number" class="form-input" id="travel_distance" name="travel_distance" value="{{ $activity->travel_distance }}" min="0" max="1000" step="0.1" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="category-section electricity">
                <div class="category-header">
                    <i class="bi bi-lightning-charge-fill"></i>
                    <span>Electricity</span>
                </div>
                <div class="category-body">
                    <div class="form-group">
                        <label class="form-label">Usage (kWh)</label>
                        <input type="number" class="form-input" id="electricity_usage" name="electricity_usage" value="{{ $activity->electricity_usage }}" min="0" max="500" step="0.1" required>
                    </div>
                </div>
            </div>

            <div class="category-section diet">
                <div class="category-header">
                    <i class="bi bi-egg-fried"></i>
                    <span>Diet</span>
                </div>
                <div class="category-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Type</label>
                            <select class="form-input" id="diet_type" name="diet_type" required>
                                <option value="vegan" {{ $activity->diet_type == 'vegan' ? 'selected' : '' }}>🌱 Vegan</option>
                                <option value="vegetarian" {{ $activity->diet_type == 'vegetarian' ? 'selected' : '' }}>🥗 Vegetarian</option>
                                <option value="pescatarian" {{ $activity->diet_type == 'pescatarian' ? 'selected' : '' }}>🐟 Pescatarian</option>
                                <option value="meat_based" {{ $activity->diet_type == 'meat_based' ? 'selected' : '' }}>🍖 Meat</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Meals</label>
                            <input type="number" class="form-input" id="meals_count" name="meals_count" value="{{ $activity->meals_count }}" min="1" max="10" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="category-section waste">
                <div class="category-header">
                    <i class="bi bi-trash-fill"></i>
                    <span>Waste</span>
                </div>
                <div class="category-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Waste (kg)</label>
                            <input type="number" class="form-input" id="waste_generated" name="waste_generated" value="{{ $activity->waste_generated }}" min="0" max="100" step="0.1" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Recycling</label>
                            <label class="switch-label">
                                <input type="checkbox" class="switch-input" id="recycling_done" name="recycling_done" value="1" {{ $activity->recycling_done == 1 ? 'checked' : '' }}>
                                <span class="switch-slider"></span>
                                <span class="switch-text">Recycled?</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="category-section water">
                <div class="category-header">
                    <i class="bi bi-droplet-fill"></i>
                    <span>Water</span>
                </div>
                <div class="category-body">
                    <div class="form-group">
                        <label class="form-label">Usage (liters)</label>
                        <input type="number" class="form-input" id="water_usage" name="water_usage" value="{{ $activity->water_usage }}" min="0" max="1000" step="1" required>
                    </div>
                </div>
            </div>

            <div class="carbon-preview">
                <div class="carbon-preview-content">
                    <i class="bi bi-calculator"></i>
                    <div>
                        <span class="carbon-label">CARBON FOOTPRINT</span>
                        <h3 id="carbonPreview" class="carbon-value">{{ number_format($activity->carbon_footprint, 2) }} kg CO₂</h3>
                        <span class="carbon-hint">Updates in real-time</span>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">
                    <i class="bi bi-check-circle-fill"></i>
                    Update Activity
                </button>
                <a href="{{ route('activities.index') }}" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>

    <div class="danger-zone">
        <div class="danger-header">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>Danger Zone</span>
        </div>
        <div class="danger-body">
            <p>Delete this activity permanently. This action cannot be undone.</p>
            <form action="{{ route('activities.destroy', $activity->id) }}" method="POST" onsubmit="return confirm('Delete this activity?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete">
                    <i class="bi bi-trash-fill"></i>
                    Delete Activity
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('activityForm').addEventListener('input', function() {
    let co2 = 0;
    const travelMode = document.getElementById('travel_mode').value;
    const travelDistance = parseFloat(document.getElementById('travel_distance').value) || 0;
    const travelEmissions = {'car': 0.21, 'motorcycle': 0.15, 'public_transport': 0.05, 'bike': 0, 'walk': 0};
    co2 += travelDistance * (travelEmissions[travelMode] || 0);
    const electricity = parseFloat(document.getElementById('electricity_usage').value) || 0;
    co2 += electricity * 0.5;
    const dietType = document.getElementById('diet_type').value;
    const mealsCount = parseInt(document.getElementById('meals_count').value) || 0;
    const dietEmissions = {'vegan': 1.5, 'vegetarian': 2.5, 'pescatarian': 3.0, 'meat_based': 5.0};
    co2 += mealsCount * (dietEmissions[dietType] || 0);
    const waste = parseFloat(document.getElementById('waste_generated').value) || 0;
    const recycling = document.getElementById('recycling_done').checked;
    let wasteEmission = waste * 0.5;
    if (recycling) wasteEmission *= 0.5;
    co2 += wasteEmission;
    const water = parseFloat(document.getElementById('water_usage').value) || 0;
    co2 += water * 0.001;
    document.getElementById('carbonPreview').textContent = co2.toFixed(2) + ' kg CO₂';
});
</script>

<style>
/* Import styles from create page */
.premium-form-page { max-width: 900px; margin: 0 auto; padding: 2rem; }
.form-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem; }
.page-title { font-size: 2rem; font-weight: 800; color: #f1f5f9; margin: 0 0 0.5rem 0; display: flex; align-items: center; gap: 0.75rem; }
.page-title i { color: #06b6d4; }
.page-subtitle { color: #94a3b8; margin: 0; }
.btn-back { padding: 0.75rem 1.5rem; background: rgba(30, 41, 59, 0.8); border: 1px solid rgba(148, 163, 184, 0.2); color: #cbd5e1; border-radius: 12px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.3s ease; }
.btn-back:hover { background: rgba(30, 41, 59, 1); color: #06b6d4; border-color: rgba(6, 182, 212, 0.3); }
.form-card { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); border: 1px solid rgba(148, 163, 184, 0.1); border-radius: 20px; padding: 2.5rem; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3); margin-bottom: 2rem; }
.form-section { margin-bottom: 2rem; }
.form-label { display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: #cbd5e1; margin-bottom: 0.75rem; font-size: 0.9375rem; }
.form-input { width: 100%; padding: 0.875rem 1.25rem; background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(148, 163, 184, 0.2); border-radius: 12px; color: #f1f5f9; font-size: 1rem; transition: all 0.3s ease; }
.form-input:focus { outline: none; border-color: #06b6d4; box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1); }
.category-section { background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(148, 163, 184, 0.1); border-radius: 16px; margin-bottom: 1.5rem; overflow: hidden; }
.category-header { padding: 1.25rem 1.5rem; display: flex; align-items: center; gap: 0.75rem; font-weight: 700; font-size: 1.125rem; border-bottom: 1px solid rgba(148, 163, 184, 0.1); }
.category-section.travel .category-header { background: linear-gradient(135deg, rgba(6, 182, 212, 0.2), rgba(6, 182, 212, 0.1)); color: #22d3ee; }
.category-section.electricity .category-header { background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(245, 158, 11, 0.1)); color: #fbbf24; }
.category-section.diet .category-header { background: linear-gradient(135deg, rgba(34, 197, 94, 0.2), rgba(34, 197, 94, 0.1)); color: #4ade80; }
.category-section.waste .category-header { background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(239, 68, 68, 0.1)); color: #f87171; }
.category-section.water .category-header { background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(59, 130, 246, 0.1)); color: #60a5fa; }
.category-body { padding: 1.5rem; }
.form-row { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
.form-group { display: flex; flex-direction: column; }
.switch-label { display: flex; align-items: center; gap: 1rem; cursor: pointer; margin-top: 0.5rem; }
.switch-input { display: none; }
.switch-slider { width: 52px; height: 28px; background: rgba(100, 116, 139, 0.3); border-radius: 100px; position: relative; transition: all 0.3s ease; }
.switch-slider::after { content: ''; position: absolute; width: 22px; height: 22px; background: #64748b; border-radius: 50%; top: 3px; left: 3px; transition: all 0.3s ease; }
.switch-input:checked + .switch-slider { background: linear-gradient(135deg, #10b981, #059669); }
.switch-input:checked + .switch-slider::after { transform: translateX(24px); background: white; }
.switch-text { color: #cbd5e1; font-size: 0.9375rem; }
.carbon-preview { background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(5, 150, 105, 0.05)); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 16px; padding: 2rem; margin-bottom: 2rem; }
.carbon-preview-content { display: flex; align-items: center; gap: 1.5rem; }
.carbon-preview-content > i { font-size: 3rem; color: #10b981; }
.carbon-label { font-size: 0.875rem; font-weight: 700; color: #10b981; letter-spacing: 1px; display: block; margin-bottom: 0.5rem; }
.carbon-value { font-size: 2rem; font-weight: 800; color: #10b981; margin: 0; }
.carbon-hint { font-size: 0.8125rem; color: #64748b; display: block; margin-top: 0.25rem; }
.form-actions { display: flex; gap: 1rem; }
.btn-submit { flex: 1; padding: 1rem; background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; border-radius: 12px; font-weight: 700; font-size: 1.0625rem; display: flex; align-items: center; justify-content: center; gap: 0.75rem; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }
.btn-submit:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4); }
.btn-cancel { padding: 1rem 2rem; background: rgba(30, 41, 59, 0.8); border: 1px solid rgba(148, 163, 184, 0.2); color: #cbd5e1; border-radius: 12px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; justify-content: center; transition: all 0.3s ease; }
.btn-cancel:hover { background: rgba(30, 41, 59, 1); color: #06b6d4; }

/* Danger Zone */
.danger-zone { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 20px; overflow: hidden; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3); }
.danger-header { padding: 1.25rem 1.5rem; background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(239, 68, 68, 0.1)); color: #f87171; font-weight: 700; font-size: 1.125rem; display: flex; align-items: center; gap: 0.75rem; border-bottom: 1px solid rgba(239, 68, 68, 0.2); }
.danger-body { padding: 1.5rem; }
.danger-body p { color: #cbd5e1; margin-bottom: 1rem; }
.btn-delete { padding: 0.875rem 1.75rem; background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border: none; border-radius: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3); }
.btn-delete:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4); }

@media (max-width: 768px) {
    .premium-form-page { padding: 1rem; }
    .form-card { padding: 1.5rem; }
    .form-row { grid-template-columns: 1fr; }
    .form-actions { flex-direction: column; }
}
</style>
@endsection