<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<style>
.projects-page { padding: 0; }

.proj-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
}
.proj-header h2 {
    font-size: 22px;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}
.proj-header h2 i { color: #6366f1; margin-right: 8px; }

.btn-add-project {
    background: #6366f1;
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background 0.2s;
}
.btn-add-project:hover { background: #4f46e5; color: #fff; }

.proj-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 24px;
}
.proj-stat-card {
    background: #fff;
    border-radius: 12px;
    padding: 20px 24px;
    border: 1px solid #e8edf3;
    box-shadow: 0 1px 4px rgba(0,0,0,0.05);
}
.proj-stat-card .stat-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: #94a3b8;
    margin-bottom: 6px;
}
.proj-stat-card .stat-num {
    font-size: 32px;
    font-weight: 800;
    color: #1e293b;
    line-height: 1;
}
.proj-stat-card.active .stat-num   { color: #10b981; }
.proj-stat-card.draft .stat-num    { color: #f59e0b; }
.proj-stat-card.completed .stat-num { color: #6366f1; }

.proj-filter-bar {
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 12px;
    padding: 16px 20px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}
.proj-filter-bar select,
.proj-filter-bar input[type="text"] {
    border: 1px solid #d1d5db;
    border-radius: 8px;
    padding: 8px 14px;
    font-size: 14px;
    color: #374151;
    outline: none;
    background: #f9fafb;
    min-width: 160px;
}
.proj-filter-bar select:focus,
.proj-filter-bar input[type="text"]:focus {
    border-color: #6366f1;
    background: #fff;
}
.btn-filter {
    background: #6366f1;
    color: #fff;
    border: none;
    padding: 8px 18px;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
    font-weight: 600;
}
.btn-clear {
    color: #6b7280;
    background: none;
    border: 1px solid #d1d5db;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 14px;
    text-decoration: none;
}
.btn-clear:hover { background: #f3f4f6; color: #374151; }

.proj-table-wrap {
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(0,0,0,0.05);
}
.proj-table {
    width: 100%;
    border-collapse: collapse;
}
.proj-table thead {
    background: #f8fafc;
    border-bottom: 1px solid #e8edf3;
}
.proj-table thead th {
    padding: 12px 16px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #64748b;
    text-align: left;
}
.proj-table tbody tr {
    border-bottom: 1px solid #f1f5f9;
    transition: background 0.15s;
}
.proj-table tbody tr:last-child { border-bottom: none; }
.proj-table tbody tr:hover { background: #f8fafc; }
.proj-table td {
    padding: 14px 16px;
    font-size: 14px;
    color: #374151;
    vertical-align: middle;
}
.proj-table td .proj-num { color: #94a3b8; font-weight: 600; }
.proj-table td strong { font-weight: 600; color: #1e293b; display: block; }
.proj-table td .proj-desc { color: #94a3b8; font-size: 12px; }

.badge-status {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}
.badge-active    { background: #d1fae5; color: #059669; }
.badge-draft     { background: #fef3c7; color: #d97706; }
.badge-completed { background: #e0e7ff; color: #4f46e5; }

.btn-edit {
    background: #f1f5f9;
    color: #374151;
    border: 1px solid #e2e8f0;
    padding: 6px 14px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    margin-right: 6px;
    display: inline-block;
    transition: all 0.15s;
}
.btn-edit:hover { background: #6366f1; color: #fff; border-color: #6366f1; }

.btn-view {
    background: #f1f5f9;
    color: #374151;
    border: 1px solid #e2e8f0;
    padding: 6px 14px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    margin-right: 6px;
    display: inline-block;
    transition: all 0.15s;
}
.btn-view:hover { background: #10b981; color: #fff; border-color: #10b981; }

.btn-del {
    background: none;
    border: none;
    color: #ef4444;
    cursor: pointer;
    font-size: 16px;
    padding: 4px 6px;
    border-radius: 6px;
    transition: background 0.15s;
}
.btn-del:hover { background: #fee2e2; }

.proj-empty {
    text-align: center;
    padding: 60px 20px;
    color: #94a3b8;
}
.proj-empty i { font-size: 48px; margin-bottom: 16px; display: block; }
.proj-empty p { font-size: 15px; }
</style>

<div class="projects-page">

    <div class="proj-header">
        <h2><i class="fas fa-project-diagram"></i> All Projects</h2>
        <a href="<?php echo site_url('admin/projects/create'); ?>" class="btn-add-project">
            <i class="fas fa-plus"></i> Add Project
        </a>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success" style="margin-bottom:16px;">
            <i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <div class="proj-stats">
        <div class="proj-stat-card">
            <div class="stat-label">Total</div>
            <div class="stat-num"><?php echo $stats['total']; ?></div>
        </div>
        <div class="proj-stat-card active">
            <div class="stat-label">Active</div>
            <div class="stat-num"><?php echo $stats['active']; ?></div>
        </div>
        <div class="proj-stat-card draft">
            <div class="stat-label">Draft</div>
            <div class="stat-num"><?php echo $stats['draft']; ?></div>
        </div>
        <div class="proj-stat-card completed">
            <div class="stat-label">Completed</div>
            <div class="stat-num"><?php echo $stats['completed']; ?></div>
        </div>
    </div>

    <div class="proj-filter-bar">
        <?php echo form_open('admin/projects', ['method' => 'get', 'style' => 'display:contents']); ?>
            <select name="status">
                <option value="">All Status</option>
                <option value="active"    <?php echo ($filters['status'] == 'active')    ? 'selected' : ''; ?>>Active</option>
                <option value="draft"     <?php echo ($filters['status'] == 'draft')     ? 'selected' : ''; ?>>Draft</option>
                <option value="completed" <?php echo ($filters['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
            </select>
            <select name="category">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat->category; ?>"
                        <?php echo ($filters['category'] == $cat->category) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat->category); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="search" placeholder="Search projects..."
                   value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>">
            <button type="submit" class="btn-filter"><i class="fas fa-search"></i> Filter</button>
            <a href="<?php echo site_url('admin/projects'); ?>" class="btn-clear">Clear</a>
        <?php echo form_close(); ?>
    </div>

    <div class="proj-table-wrap">
        <table class="proj-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Project Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($projects)): ?>
                    <?php foreach ($projects as $i => $project): ?>
                        <tr>
                            <td><span class="proj-num"><?php echo $i + 1; ?></span></td>
                            <td>
                                <strong><?php echo htmlspecialchars($project->title); ?></strong>
                                <?php if (!empty($project->description)): ?>
                                    <span class="proj-desc"><?php echo htmlspecialchars(substr($project->description, 0, 50)) . '...'; ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($project->category); ?></td>
                            <td>
                                <span class="badge-status badge-<?php echo $project->status; ?>">
                                    <?php echo ucfirst($project->status); ?>
                                </span>
                            </td>
                            <td><?php echo date('d M Y', strtotime($project->created_at)); ?></td>
                            <td>
                                <a href="<?php echo site_url('admin/projects/edit/' . $project->id); ?>" class="btn-edit">Edit</a>
                                <a href="<?php echo site_url('projects/' . $project->id); ?>" class="btn-view" target="_blank">View</a>
                                <a href="<?php echo site_url('admin/projects/delete/' . $project->id); ?>"
                                   class="btn-del" title="Delete"
                                   onclick="return confirm('Delete this project?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">
                            <div class="proj-empty">
                                <i class="fas fa-folder-open"></i>
                                <p>No projects found. <a href="<?php echo site_url('admin/projects/create'); ?>">Add your first project</a></p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>