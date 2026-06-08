<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <h2><i class="fas fa-edit"></i> Edit Project</h2>
    <a href="<?php echo site_url('admin/projects'); ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Projects
    </a>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?></div>
<?php endif; ?>

<?php echo form_open_multipart('admin/projects/update/' . $project->id); ?>

<!-- Title + Status Row -->
<div class="dashboard-card" style="margin-bottom:20px;">
    <div style="display:grid;grid-template-columns:1fr 300px;gap:20px;padding:24px;">
        <div class="form-group">
            <label><strong>Project Title *</strong></label>
            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($project->title); ?>" required>
        </div>
        <div class="form-group">
            <label><strong>Status *</strong></label>
            <select name="status" class="form-control" required>
                <option value="draft"     <?php echo ($project->status=='draft')     ? 'selected':''; ?>>Draft</option>
                <option value="active"    <?php echo ($project->status=='active')    ? 'selected':''; ?>>Active</option>
                <option value="completed" <?php echo ($project->status=='completed') ? 'selected':''; ?>>Completed</option>
            </select>
        </div>
    </div>
</div>

<!-- Description -->
<div class="dashboard-card" style="margin-bottom:20px;">
    <div style="padding:24px;">
        <div class="form-group">
            <label><strong>Description</strong></label>
            <textarea name="description" class="form-control" rows="6"><?php echo htmlspecialchars($project->description ?? ''); ?></textarea>
        </div>
    </div>
</div>

<!-- Category + Client Row -->
<div class="dashboard-card" style="margin-bottom:20px;">
    <div style="padding:24px;">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
            <div class="form-group">
                <label><strong>Category *</strong></label>
                <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($project->category ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label><strong>Client Name</strong></label>
                <input type="text" name="client_name" class="form-control" value="<?php echo htmlspecialchars($project->client_name ?? ''); ?>">
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:16px;">
            <div class="form-group">
                <label><strong>Project URL</strong></label>
                <input type="text" name="project_url" class="form-control" value="<?php echo htmlspecialchars($project->project_url ?? ''); ?>">
            </div>
            <div class="form-group">
                <label><strong>Tags</strong></label>
                <input type="text" name="tags" class="form-control" value="<?php echo htmlspecialchars($project->tags ?? ''); ?>">
                <small class="text-muted">Enter tags separated by commas</small>
            </div>
        </div>
    </div>
</div>

<!-- Featured Image -->
<div class="dashboard-card" style="margin-bottom:20px;">
    <div style="padding:24px;">
        <h3 style="margin-bottom:16px;font-size:16px;"><i class="fas fa-image"></i> Featured Image</h3>
        <div class="form-group">
            <label><strong>Image URL</strong></label>
            <input type="text" name="image_url" id="image_url" class="form-control"
                   value="<?php echo htmlspecialchars($project->image_url ?? ''); ?>"
                   oninput="previewImage(this.value)">
        </div>
        <?php if (!empty($project->image)): ?>
            <div style="margin-top:12px;">
                <img src="<?php echo base_url('uploads/projects/' . $project->image); ?>"
                     style="max-width:200px;border-radius:8px;border:1px solid #e2e8f0;" alt="Current">
                <br><small class="text-muted">Current image — upload new to replace</small>
            </div>
        <?php endif; ?>
        <div class="form-group" style="margin-top:12px;">
            <label><strong>Or Upload New Image</strong></label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        <div id="image_preview" style="margin-top:12px;<?php echo empty($project->image_url) ? 'display:none;' : ''; ?>">
            <img id="preview_img" src="<?php echo htmlspecialchars($project->image_url ?? ''); ?>"
                 style="max-width:300px;border-radius:8px;border:1px solid #e2e8f0;" alt="Preview">
        </div>
    </div>
</div>

<!-- SEO Settings -->
<div class="dashboard-card" style="margin-bottom:20px;">
    <div style="padding:24px;">
        <h3 style="margin-bottom:16px;font-size:16px;"><i class="fas fa-search"></i> SEO Settings</h3>
        <div class="form-group">
            <label><strong>Meta Title</strong></label>
            <input type="text" name="meta_title" class="form-control" id="meta_title_field"
                   value="<?php echo htmlspecialchars($project->meta_title ?? ''); ?>">
            <small class="text-muted">Leave empty to use project title | <span id="meta_title_count"><?php echo strlen($project->meta_title ?? ''); ?></span>/60 characters</small>
        </div>
        <div class="form-group" style="margin-top:16px;">
            <label><strong>Meta Description</strong></label>
            <textarea name="meta_description" class="form-control" rows="3" id="meta_desc_field"><?php echo htmlspecialchars($project->meta_description ?? ''); ?></textarea>
            <small class="text-muted">Brief description for search engines | <span id="meta_desc_count"><?php echo strlen($project->meta_description ?? ''); ?></span>/160 characters</small>
        </div>
        <div class="form-group" style="margin-top:16px;">
            <label><strong>Meta Keywords</strong></label>
            <input type="text" name="meta_keywords" class="form-control"
                   value="<?php echo htmlspecialchars($project->meta_keywords ?? ''); ?>"
                   placeholder="keyword1, keyword2, keyword3">
            <small class="text-muted">Comma-separated keywords</small>
        </div>
        <div class="form-group" style="margin-top:16px;">
            <label><strong>Canonical URL</strong></label>
            <input type="text" name="canonical_url" class="form-control"
                   value="<?php echo htmlspecialchars($project->canonical_url ?? ''); ?>"
                   placeholder="https://yoursite.com/projects/project-name">
            <small class="text-muted">Canonical URL to prevent duplicate content issues</small>
        </div>
    </div>
</div>

<!-- Custom Script -->
<div class="dashboard-card" style="margin-bottom:20px;">
    <div style="padding:24px;">
        <div class="form-group">
            <label><strong>Custom Script</strong></label>
            <textarea name="custom_script" class="form-control" rows="4"><?php echo htmlspecialchars($project->custom_script ?? ''); ?></textarea>
            <small class="text-muted">Add custom JavaScript or CSS code for this project.</small>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div style="margin-bottom:40px;display:flex;align-items:center;justify-content:space-between;">
    <div>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Update Project
        </button>
        <a href="<?php echo site_url('admin/projects'); ?>" class="btn btn-secondary" style="margin-left:10px;">Cancel</a>
    </div>
    <a href="<?php echo site_url('admin/projects/delete/' . $project->id); ?>"
       class="btn btn-danger"
       onclick="return confirm('Delete this project permanently?');">
        <i class="fas fa-trash"></i> Delete Project
    </a>
</div>

<?php echo form_close(); ?>

<script>
function previewImage(url) {
    if (url) {
        document.getElementById('image_preview').style.display = 'block';
        document.getElementById('preview_img').src = url;
    } else {
        document.getElementById('image_preview').style.display = 'none';
    }
}
document.getElementById('meta_title_field').addEventListener('input', function() {
    document.getElementById('meta_title_count').textContent = this.value.length;
});
document.getElementById('meta_desc_field').addEventListener('input', function() {
    document.getElementById('meta_desc_count').textContent = this.value.length;
});
</script>
