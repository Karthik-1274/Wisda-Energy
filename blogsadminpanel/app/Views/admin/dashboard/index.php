<div class="page-header">
    <h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-file-alt"></i>
        </div>
        <div class="stat-info">
            <h3><?= $total_posts ?? 0 ?></h3>
            <p>Total Posts</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3><?= $published_posts ?? 0 ?></h3>
            <p>Published Posts</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon orange">
            <i class="fas fa-edit"></i>
        </div>
        <div class="stat-info">
            <h3><?= $draft_posts ?? 0 ?></h3>
            <p>Draft Posts</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fas fa-images"></i>
        </div>
        <div class="stat-info">
            <h3><?= $total_media ?? 0 ?></h3>
            <p>Media Files</p>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="dashboard-card">
        <div class="card-header">
            <h3><i class="fas fa-file-alt"></i> Recent Posts</h3>
            <a href="<?= base_url('admin/posts') ?>" class="btn-link">View All</a>
        </div>
        <div class="card-body">
            <?php if (!empty($recent_posts)): ?>
                <ul class="list-items">
                    <?php foreach ($recent_posts as $post): ?>
                        <li>
                            <a href="<?= base_url('admin/posts/edit/' . $post->id) ?>">
                                <?= esc($post->title) ?>
                            </a>
                            <span class="badge badge-<?= esc($post->status) ?>"><?= esc(ucfirst($post->status)) ?></span>
                            <small><?= date('M d, Y', strtotime($post->created_at)) ?></small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted">No posts yet. <a href="<?= base_url('admin/posts/create') ?>">Create your first post</a></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="quick-actions">
    <h3>Quick Actions</h3>
    <div class="action-buttons">
        <a href="<?= base_url('admin/posts/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> New Post
        </a>
        <a href="<?= base_url('admin/media') ?>" class="btn btn-secondary">
            <i class="fas fa-images"></i> Media Library
        </a>
        <a href="<?= base_url('admin/posts') ?>" class="btn btn-secondary">
            <i class="fas fa-list"></i> All Posts
        </a>
    </div>
</div>
