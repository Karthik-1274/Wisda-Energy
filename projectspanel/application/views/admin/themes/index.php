<div class="page-header">
    <h2><i class="fas fa-palette"></i> Themes</h2>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<div class="themes-grid">
    <?php if (!empty($themes)): ?>
        <?php foreach ($themes as $theme): ?>
            <div class="theme-card <?php echo $theme->active ? 'active' : ''; ?>">
                <div class="theme-preview">
                    <i class="fas fa-image fa-3x"></i>
                </div>
                <div class="theme-info">
                    <h3><?php echo htmlspecialchars($theme->name); ?></h3>
                    <?php if ($theme->active): ?>
                        <span class="badge badge-success">Active</span>
                    <?php else: ?>
                        <a href="<?php echo site_url('admin/themes/activate/' . $theme->id); ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-check"></i> Activate
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-palette fa-3x"></i>
            <p>No themes available</p>
        </div>
    <?php endif; ?>
</div>
