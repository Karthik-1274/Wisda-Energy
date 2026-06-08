<div class="page-header">
    <h2><i class="fas fa-edit"></i> Edit Comment</h2>
    <a href="<?php echo site_url('admin/comments'); ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Comments
    </a>
</div>

<?php echo form_open('admin/comments/edit/' . $comment->id, array('class' => 'comment-form')); ?>
    <div class="form-group">
        <label>Author</label>
        <p class="form-control-static">
            <strong><?php echo htmlspecialchars($comment->author_name); ?></strong> 
            (<?php echo htmlspecialchars($comment->author_email); ?>)
        </p>
    </div>
    
    <div class="form-group">
        <label>Post</label>
        <p class="form-control-static">
            <?php if ($comment->post): ?>
                <a href="<?php echo site_url('admin/posts/edit/' . $comment->post->id); ?>">
                    <?php echo htmlspecialchars($comment->post->title); ?>
                </a>
            <?php else: ?>
                <span class="text-muted">Post deleted</span>
            <?php endif; ?>
        </p>
    </div>
    
    <div class="form-group">
        <label for="content">Comment *</label>
        <?php echo form_textarea(array(
            'name' => 'content',
            'id' => 'content',
            'class' => 'form-control',
            'rows' => 8,
            'value' => set_value('content', $comment->content),
            'required' => TRUE
        )); ?>
        <?php echo form_error('content', '<span class="error">', '</span>'); ?>
    </div>
    
    <div class="form-group">
        <label for="status">Status *</label>
        <?php echo form_dropdown('status', array(
            'pending' => 'Pending',
            'approved' => 'Approved',
            'rejected' => 'Rejected'
        ), set_value('status', $comment->status), 'class="form-control" id="status"'); ?>
        <?php echo form_error('status', '<span class="error">', '</span>'); ?>
    </div>
    
    <div class="form-actions">
        <?php echo form_submit('submit', 'Update Comment', array('class' => 'btn btn-primary')); ?>
        <a href="<?php echo site_url('admin/comments'); ?>" class="btn btn-secondary">Cancel</a>
    </div>
<?php echo form_close(); ?>
