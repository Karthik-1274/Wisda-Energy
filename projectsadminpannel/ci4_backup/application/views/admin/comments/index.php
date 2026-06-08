<div class="page-header">
    <h2><i class="fas fa-comments"></i> Comments</h2>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<div class="filters">
    <?php echo form_open('admin/comments', array('method' => 'get', 'class' => 'filter-form')); ?>
        <select name="status" class="form-control">
            <option value="">All Status</option>
            <option value="pending" <?php echo (isset($filters['status']) && $filters['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
            <option value="approved" <?php echo (isset($filters['status']) && $filters['status'] == 'approved') ? 'selected' : ''; ?>>Approved</option>
            <option value="rejected" <?php echo (isset($filters['status']) && $filters['status'] == 'rejected') ? 'selected' : ''; ?>>Rejected</option>
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
        <a href="<?php echo site_url('admin/comments'); ?>" class="btn btn-link">Clear</a>
    <?php echo form_close(); ?>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>Author</th>
                <th>Comment</th>
                <th>Post</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($comments)): ?>
                <?php foreach ($comments as $comment): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($comment->author_name); ?></strong>
                            <br><small><?php echo htmlspecialchars($comment->author_email); ?></small>
                        </td>
                        <td><?php echo substr(htmlspecialchars($comment->content), 0, 100); ?>...</td>
                        <td>
                            <?php if ($comment->post): ?>
                                <a href="<?php echo site_url('admin/posts/edit/' . $comment->post->id); ?>">
                                    <?php echo htmlspecialchars($comment->post->title); ?>
                                </a>
                            <?php else: ?>
                                <span class="text-muted">Post deleted</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge badge-<?php echo $comment->status; ?>">
                                <?php echo ucfirst($comment->status); ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($comment->created_at)); ?></td>
                        <td>
                            <a href="<?php echo site_url('admin/comments/edit/' . $comment->id); ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <?php if ($comment->status != 'approved'): ?>
                                <a href="<?php echo site_url('admin/comments/approve/' . $comment->id); ?>" class="btn btn-sm btn-success">
                                    <i class="fas fa-check"></i> Approve
                                </a>
                            <?php endif; ?>
                            <?php if ($comment->status != 'rejected'): ?>
                                <a href="<?php echo site_url('admin/comments/reject/' . $comment->id); ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-times"></i> Reject
                                </a>
                            <?php endif; ?>
                            <a href="<?php echo site_url('admin/comments/delete/' . $comment->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">No comments found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
