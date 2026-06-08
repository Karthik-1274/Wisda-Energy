        <div class="admin-container">
            <aside class="admin-sidebar">
                <nav class="sidebar-nav">
                    <ul>
                        <li>
                            <a href="<?php echo site_url('dashboard'); ?>" class="<?php echo (uri_string() == 'dashboard') ? 'active' : ''; ?>">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo site_url('admin/posts'); ?>" class="<?php echo (strpos(uri_string(), 'posts') !== FALSE) ? 'active' : ''; ?>">
                                <i class="fas fa-file-alt"></i> Posts
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo site_url('admin/media'); ?>" class="<?php echo (strpos(uri_string(), 'media') !== FALSE) ? 'active' : ''; ?>">
                                <i class="fas fa-images"></i> Media
                            </a>
                        </li>
                        <li>
    <a href="<?php echo site_url('admin/projects'); ?>" class="<?php echo (strpos(uri_string(), 'projects') !== FALSE) ? 'active' : ''; ?>">
        <i class="fas fa-project-diagram"></i> Projects
    </a>
</li>
                        <li>
                            <a href="<?php echo site_url('admin/settings'); ?>" class="<?php echo (strpos(uri_string(), 'settings') !== FALSE) ? 'active' : ''; ?>">
                                <i class="fas fa-cog"></i> Settings
                            </a>
                        </li>
                    </ul>
                </nav>
            </aside>
            <main class="admin-content">
