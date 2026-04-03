<section class="dashboard">
    <h2>Dashboard Overview</h2>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Users</h3>
            <p class="stat-number"><?= $totalUsers ?? 0 ?></p>
        </div>
        <div class="stat-card">
            <h3>Active Sessions</h3>
            <p class="stat-number"><?= $activeSessions ?? 0 ?></p>
        </div>
        <div class="stat-card">
            <h3>Pending Tasks</h3>
            <p class="stat-number"><?= $pendingTasks ?? 0 ?></p>
        </div>
        <div class="stat-card">
            <h3>System Status</h3>
            <p class="stat-number status-ok">Online</p>
        </div>
    </div>
    
    <div class="dashboard-content">
        <h3>Recent Activity</h3>
        <p>No recent activity.</p>
    </div>
</section>
