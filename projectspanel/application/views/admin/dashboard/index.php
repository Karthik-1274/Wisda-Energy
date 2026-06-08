<div class="page-header">
    <h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-project-diagram"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $this->db->count_all('projects'); ?></h3>
            <p>Total Projects</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $this->db->where('status','active')->from('projects')->count_all_results(); ?></h3>
            <p>Active Projects</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">
            <i class="fas fa-edit"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $this->db->where('status','draft')->from('projects')->count_all_results(); ?></h3>
            <p>Draft Projects</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fas fa-flag-checkered"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $this->db->where('status','completed')->from('projects')->count_all_results(); ?></h3>
            <p>Completed</p>
        </div>
    </div>
</div>

<div class="quick-actions">
    <h3>Quick Actions</h3>
    <div class="action-buttons">
        <a href="<?php echo site_url('admin/projects/create'); ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> New Project
        </a>
        <a href="<?php echo site_url('admin/projects'); ?>" class="btn btn-secondary">
            <i class="fas fa-list"></i> All Projects
        </a>
    </div>
</div>