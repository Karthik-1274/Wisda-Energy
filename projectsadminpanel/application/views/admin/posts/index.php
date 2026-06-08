<div class="page-header">
    <h2><i class="fas fa-file-alt"></i> Posts</h2>
    <a href="<?php echo site_url('admin/posts/create'); ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> New Post
    </a>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<div class="filters">
    <?php echo form_open('admin/posts', array('method' => 'get', 'class' => 'filter-form')); ?>
        <select name="status" class="form-control">
            <option value="">All Status</option>
            <option value="draft" <?php echo (isset($filters['status']) && $filters['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
            <option value="published" <?php echo (isset($filters['status']) && $filters['status'] == 'published') ? 'selected' : ''; ?>>Published</option>
            <option value="archived" <?php echo (isset($filters['status']) && $filters['status'] == 'archived') ? 'selected' : ''; ?>>Archived</option>
        </select>
        <input type="text" name="search" placeholder="Search posts..." class="form-control" value="<?php echo isset($filters['search']) ? htmlspecialchars($filters['search']) : ''; ?>">
        <button type="submit" class="btn btn-secondary">Filter</button>
        <a href="<?php echo site_url('admin/posts'); ?>" class="btn btn-link">Clear</a>
    <?php echo form_close(); ?>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>Title</th>
                <!-- <th>Author</th> -->
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($posts)): ?>
                <?php foreach ($posts as $post): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($post->title); ?></strong>
                            <br><small><?php echo htmlspecialchars($post->slug); ?></small>
                        </td>
                        <!-- <td><?php echo $post->author_id; ?></td> -->
                        <td>
                            <span class="badge badge-<?php echo $post->status; ?>">
                                <?php echo ucfirst($post->status); ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($post->created_at)); ?></td>
                        <td>
                            <a href="<?php echo site_url('admin/posts/edit/' . $post->id); ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="<?php echo site_url('admin/posts/delete/' . $post->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">No posts found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if ($total_posts > $per_page): ?>
    <div class="pagination">
        <!-- Pagination links here -->
    </div>
<?php endif; ?>
