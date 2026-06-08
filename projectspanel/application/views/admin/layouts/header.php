<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Projects Admin Panel</title>
    <link rel="icon" type="image/svg+xml" href="/wisda-php/assets/logo.svg">
    
    <!-- OPTIONAL: for better browser support -->
    <!-- <link rel="apple-touch-icon" 
          href="/wisda-php/assets/logo.svg"> -->

    <link rel="stylesheet" href="<?php echo base_url('assets/css/admin.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/b0yp08hsfm3ivlw7lgnpwmo3vqufzv87rf2lbszkv8hzfla5/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    
</head>
<body>
    <div class="admin-wrapper">
        <header class="admin-header">
            <div class="header-left">
                <h1><i class="fas fa-blog"></i> Projects Admin</h1>
            </div>
            <div class="header-right">
                <span class="user-info">
                    <!--<i class="fas fa-user"></i> <?php echo $current_user->username; ?> -->
                    <!--<span class="role-badge"><?php echo ucfirst($current_user->role); ?></span>-->
                    <i class="fas fa-user"></i> <?php echo $this->session->userdata('username'); ?>
<span class="role-badge"><?php echo ucfirst($this->session->userdata('role')); ?></span>
                </span>
                <a href="<?php echo site_url('auth/logout'); ?>" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </header>
