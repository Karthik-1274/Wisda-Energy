<div class="page-header">
    <h2><i class="fas fa-images"></i> Media Library</h2>
    <button type="button" class="btn btn-primary" onclick="document.getElementById('fileInput').click()">
        <i class="fas fa-upload"></i> Upload Media
    </button>
    <input type="file" id="fileInput" style="display:none" onchange="uploadFile()" multiple>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<div class="media-grid">
    <?php if (!empty($media)): ?>
        <?php foreach ($media as $item): ?>
            <div class="media-item">
                <?php if (strpos($item->file_type, 'image') !== FALSE): ?>
                    <img src="<?php echo base_url($item->upload_path); ?>" alt="<?php echo htmlspecialchars($item->original_name); ?>">
                <?php else: ?>
                    <div class="media-icon">
                        <i class="fas fa-file fa-3x"></i>
                    </div>
                <?php endif; ?>
                <div class="media-info">
                    <p class="media-name"><?php echo htmlspecialchars($item->original_name); ?></p>
                    <p class="media-meta">
                        <?php echo number_format($item->file_size / 1024, 2); ?> KB
                        <br><?php echo date('M d, Y', strtotime($item->created_at)); ?>
                    </p>
                    <div class="media-actions">
                        <a href="<?php echo base_url($item->upload_path); ?>" target="_blank" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="<?php echo site_url('admin/media/delete/' . $item->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-images fa-3x"></i>
            <p>No media files uploaded yet</p>
        </div>
    <?php endif; ?>
</div>

<script>
function uploadFile() {
    var files = document.getElementById('fileInput').files;
    if (files.length === 0) return;
    
    for (var i = 0; i < files.length; i++) {
        var formData = new FormData();
        formData.append('file', files[i]);
        
        fetch('<?php echo site_url("admin/media/upload"); ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        });
    }
}
</script>
