        <div class="admin-container">
            <aside class="admin-sidebar">
                <nav class="sidebar-nav">
                    <ul>
                        <li>
                            <a href="<?= base_url('dashboard') ?>" class="<?= (uri_string() == 'dashboard') ? 'active' : '' ?>">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('admin/posts') ?>" class="<?= (strpos(uri_string(), 'posts') !== false) ? 'active' : '' ?>">
                                <i class="fas fa-file-alt"></i> Posts
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('admin/media') ?>" class="<?= (strpos(uri_string(), 'media') !== false) ? 'active' : '' ?>">
                                <i class="fas fa-images"></i> Media
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('admin/settings') ?>" class="<?= (strpos(uri_string(), 'settings') !== false) ? 'active' : '' ?>">
                                <i class="fas fa-cog"></i> Settings
                            </a>
                        </li>
                    </ul>
                </nav>
            </aside>
            <main class="admin-content">
