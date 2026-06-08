<div class="page-header">
    <h2><i class="fas fa-<?php echo $user ? 'edit' : 'plus'; ?>"></i> <?php echo $user ? 'Edit' : 'Create'; ?> User</h2>
    <a href="<?php echo site_url('admin/users'); ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Users
    </a>
</div>

<?php echo form_open($user ? 'admin/users/edit/' . $user->id : 'admin/users/create', array('class' => 'user-form')); ?>
    <div class="form-group">
        <label for="username">Username *</label>
        <?php echo form_input(array(
            'name' => 'username',
            'id' => 'username',
            'class' => 'form-control',
            'value' => set_value('username', $user ? $user->username : ''),
            'required' => TRUE
        )); ?>
        <?php echo form_error('username', '<span class="error">', '</span>'); ?>
    </div>
    
    <div class="form-group">
        <label for="email">Email *</label>
        <?php echo form_input(array(
            'name' => 'email',
            'id' => 'email',
            'type' => 'email',
            'class' => 'form-control',
            'value' => set_value('email', $user ? $user->email : ''),
            'required' => TRUE
        )); ?>
        <?php echo form_error('email', '<span class="error">', '</span>'); ?>
    </div>
    
    <div class="form-group">
        <label for="password">Password <?php echo $user ? '(leave blank to keep current)' : '*'; ?></label>
        <?php echo form_password(array(
            'name' => 'password',
            'id' => 'password',
            'class' => 'form-control',
            'placeholder' => $user ? 'Enter new password' : 'Enter password'
        )); ?>
        <?php echo form_error('password', '<span class="error">', '</span>'); ?>
    </div>
    
    <div class="form-group">
        <label for="role">Role *</label>
        <?php echo form_dropdown('role', array(
            'author' => 'Author',
            'editor' => 'Editor',
            'admin' => 'Admin'
        ), set_value('role', $user ? $user->role : 'author'), 'class="form-control" id="role"'); ?>
        <?php echo form_error('role', '<span class="error">', '</span>'); ?>
    </div>
    
    <div class="form-actions">
        <?php echo form_submit('submit', $user ? 'Update User' : 'Create User', array('class' => 'btn btn-primary')); ?>
        <a href="<?php echo site_url('admin/users'); ?>" class="btn btn-secondary">Cancel</a>
    </div>
<?php echo form_close(); ?>
