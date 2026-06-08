<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Projects Admin Panel</title>
    <link rel="icon" type="image/svg+xml" href="/wisda-php/assets/logo.svg">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/admin.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <h1><i class="fas fa-blog"></i> Projects Admin</h1>
                <p>Sign in to your account</p>
            </div>
            
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
                </div>
            <?php endif; ?>
            
            <?php echo form_open('auth/login', array('class' => 'login-form')); ?>
                <div class="form-group">
                    <label for="username">
                        <i class="fas fa-user"></i> Username
                    </label>
                    <?php echo form_input(array(
                        'name' => 'username',
                        'id' => 'username',
                        'class' => 'form-control',
                        'placeholder' => 'Enter username',
                        'required' => TRUE
                    )); ?>
                    <?php echo form_error('username', '<span class="error">', '</span>'); ?>
                </div>
                
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <?php echo form_password(array(
                        'name' => 'password',
                        'id' => 'password',
                        'class' => 'form-control',
                        'placeholder' => 'Enter password',
                        'required' => TRUE
                    )); ?>
                    <?php echo form_error('password', '<span class="error">', '</span>'); ?>
                </div>
                
                <div class="form-group">
                    <?php echo form_submit('submit', 'Login', array('class' => 'btn btn-primary btn-block')); ?>
                </div>
            <?php echo form_close(); ?>
            
            <div class="login-footer">
                <!--<p>Default credentials: <strong>admin</strong> / <strong>admin123</strong></p>-->
            </div>
        </div>
    </div>
</body>
</html>
