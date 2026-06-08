<div class="page-header">
    <h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?>
    </div>
<?php endif; ?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-file-alt"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $total_posts; ?></h3>
            <p>Total Posts</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $published_posts; ?></h3>
            <p>Published Posts</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon orange">
            <i class="fas fa-edit"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $draft_posts; ?></h3>
            <p>Draft Posts</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fas fa-images"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $total_media; ?></h3>
            <p>Media Files</p>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="dashboard-card">
        <div class="card-header">
            <h3><i class="fas fa-file-alt"></i> Recent Posts</h3>
            <a href="<?php echo site_url('admin/posts'); ?>" class="btn-link">View All</a>
        </div>
        <div class="card-body">
            <?php if (!empty($recent_posts)): ?>
                <ul class="list-items">
                    <?php foreach ($recent_posts as $post): ?>
                        <li style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                            <a href="<?php echo site_url('admin/posts/edit/' . $post->id); ?>" style="flex:1;min-width:0;">
                                <?php echo htmlspecialchars($post->title); ?>
                            </a>
                            <span class="badge badge-<?php echo $post->status; ?>"><?php echo ucfirst($post->status); ?></span>
                            <?php
                                $seo = isset($post->seo_score) ? (int)$post->seo_score : 0;
                                if ($seo > 0):
                                    if ($seo >= 70)      $seo_color = '#008a00';
                                    elseif ($seo >= 40)  $seo_color = '#b45309';
                                    else                 $seo_color = '#cc1818';
                            ?>
                            <span style="display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:3px;background:<?php echo $seo_color; ?>;color:#fff;font-size:11px;font-weight:700;white-space:nowrap;">
                                <i class="fas fa-search" style="font-size:10px;"></i> SEO: <?php echo $seo; ?>%
                            </span>
                            <?php endif; ?>
                            <small style="white-space:nowrap;"><?php echo date('M d, Y', strtotime($post->created_at)); ?></small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted">No posts yet. <a href="<?php echo site_url('admin/posts/create'); ?>">Create your first post</a></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="quick-actions">
    <h3>Quick Actions</h3>
    <div class="action-buttons">
        <a href="<?php echo site_url('admin/posts/create'); ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> New Post
        </a>
        <a href="<?php echo site_url('admin/media'); ?>" class="btn btn-secondary">
            <i class="fas fa-images"></i> Media Library
        </a>
        <a href="<?php echo site_url('admin/posts'); ?>" class="btn btn-secondary">
            <i class="fas fa-list"></i> All Posts
        </a>
    </div>
</div>