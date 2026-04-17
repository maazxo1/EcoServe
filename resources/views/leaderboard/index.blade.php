@extends('layouts.app')

@section('title', 'Leaderboard ')

@section('content')
<div class="premium-leaderboard">
    <!-- Header -->
    <div class="leaderboard-header">
        <div>
            <h2 class="page-title">
                <i class="bi bi-trophy-fill"></i>
                Leaderboard
            </h2>
            <p class="page-subtitle">Compete with others for the lowest carbon footprint!</p>
        </div>
    </div>

    <!-- Your Rank Card -->
    @if($userLeaderboard)
        <div class="your-rank-card">
            <div class="rank-badge">
                <div class="rank-number">#{{ $userLeaderboard->rank }}</div>
                <div class="rank-label">Your Rank</div>
                @if($userLeaderboard->rank <= 3)
                    <div class="crown-icon">👑</div>
                @endif
            </div>
            <div class="rank-stats">
                <div class="rank-stat">
                    <span class="stat-label">Total Points</span>
                    <span class="stat-value">{{ number_format($userLeaderboard->total_points) }}</span>
                </div>
                <div class="rank-stat">
                    <span class="stat-label">CO₂ Saved</span>
                    <span class="stat-value">{{ number_format($userLeaderboard->total_co2_saved, 1) }} kg</span>
                </div>
                <div class="rank-stat">
                    <span class="stat-label">Streak</span>
                    <span class="stat-value">{{ $userLeaderboard->streak_days }} days</span>
                </div>
                <div class="rank-stat">
                    <span class="stat-label">Achievements</span>
                    <span class="stat-value">{{ $userLeaderboard->achievements_count }}</span>
                </div>
            </div>
        </div>
    @endif

    <!-- Leaderboard Table -->
    <div class="leaderboard-tabs-card">
        <div class="tabs-header">
            <h3 style="color: #f1f5f9; margin: 0; font-weight: 700;">
                <i class="bi bi-trophy-fill" style="color: #f59e0b;"></i>
                Top Eco Champions
            </h3>
        </div>

        <div class="tabs-content">
            @include('leaderboard.partials.table', ['leaderboard' => $topLeaderboard, 'period' => 'all_time'])
        </div>
    </div>

    <!-- Info Card -->
    <div class="info-card">
        <h5><i class="bi bi-info-circle-fill"></i> How Leaderboard Works</h5>
        <ul>
            <li><strong>Higher is better!</strong> Earn points by saving CO₂, maintaining streaks, and unlocking achievements</li>
            <li><strong>Total Points:</strong> Calculated from achievements (10 pts each) + streak days (5 pts each)</li>
            <li><strong>CO₂ Saved:</strong> How much CO₂ you've saved compared to the average person (50 kg/day)</li>
            <li><strong>Streak:</strong> Consecutive days you've logged activities</li>
            <li><strong>Achievements:</strong> Badges you've unlocked by completing eco-friendly challenges</li>
            <li>Log activities daily, maintain your streak, and unlock achievements to climb the ranks!</li>
        </ul>
    </div>
</div>

<style>
.premium-leaderboard {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
}

.leaderboard-header {
    margin-bottom: 2rem;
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
    color: #f59e0b;
}

.page-subtitle {
    color: #94a3b8;
    margin: 0;
}

/* Your Rank Card */
.your-rank-card {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    border-radius: 24px;
    padding: 2.5rem;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 3rem;
    box-shadow: 0 10px 40px rgba(245, 158, 11, 0.3);
    position: relative;
    overflow: hidden;
}

.your-rank-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

.rank-badge {
    position: relative;
    z-index: 2;
    text-align: center;
}

.rank-number {
    font-size: 4rem;
    font-weight: 900;
    color: white;
    line-height: 1;
    margin-bottom: 0.5rem;
}

.rank-label {
    font-size: 1.125rem;
    color: rgba(255, 255, 255, 0.9);
    font-weight: 600;
}

.crown-icon {
    font-size: 2.5rem;
    position: absolute;
    top: -40px;
    left: 50%;
    transform: translateX(-50%);
    animation: bounce 2s ease-in-out infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateX(-50%) translateY(0); }
    50% { transform: translateX(-50%) translateY(-10px); }
}

.rank-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 2rem;
    flex: 1;
    position: relative;
    z-index: 2;
}

.rank-stat {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.stat-label {
    font-size: 0.9375rem;
    color: rgba(255, 255, 255, 0.8);
    font-weight: 600;
}

.stat-value {
    font-size: 1.75rem;
    color: white;
    font-weight: 800;
}

/* Tabs Card */
.leaderboard-tabs-card {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    margin-bottom: 2rem;
}

.tabs-header {
    background: rgba(30, 41, 59, 0.5);
    border-bottom: 1px solid rgba(148, 163, 184, 0.1);
    padding: 1rem 1.5rem;
}

.premium-tabs {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    gap: 0.5rem;
}

.tab-item {
    flex: 1;
}

.tab-button {
    width: 100%;
    padding: 1rem 1.5rem;
    background: transparent;
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    color: #94a3b8;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.tab-button i {
    font-size: 1.25rem;
}

.tab-button:hover {
    background: rgba(30, 41, 59, 0.8);
    color: #06b6d4;
    border-color: rgba(6, 182, 212, 0.3);
}

.tab-button.active {
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    border-color: transparent;
    box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
}

.tabs-content {
    padding: 0;
}

/* Info Card */
.info-card {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 1px solid rgba(148, 163, 184, 0.1);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
}

.info-card h5 {
    color: #f1f5f9;
    margin: 0 0 1.5rem 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 700;
}

.info-card h5 i {
    color: #06b6d4;
}

.info-card ul {
    margin: 0;
    padding-left: 1.5rem;
    color: #cbd5e1;
    line-height: 2;
}

.info-card li {
    margin-bottom: 0.5rem;
}

.info-card strong {
    color: #f1f5f9;
}

/* Responsive */
@media (max-width: 768px) {
    .premium-leaderboard {
        padding: 1rem;
    }
    
    .your-rank-card {
        flex-direction: column;
        text-align: center;
    }
    
    .rank-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .premium-tabs {
        flex-direction: column;
    }
}
</style>
@endsection