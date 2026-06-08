<div class="page-header">
    <h2><i class="fas fa-tags"></i> Tags</h2>
    <button type="button" class="btn btn-primary" onclick="openTagModal()">
        <i class="fas fa-plus"></i> New Tag
    </button>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Slug</th>
                <th>Posts</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($tags)): ?>
                <?php foreach ($tags as $tag): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($tag->name); ?></strong></td>
                        <td><?php echo htmlspecialchars($tag->slug); ?></td>
                        <td><span class="badge"><?php echo $tag->post_count; ?></span></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-primary" onclick="editTag(<?php echo $tag->id; ?>, '<?php echo htmlspecialchars($tag->name, ENT_QUOTES); ?>')">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <a href="<?php echo site_url('admin/tags/delete/' . $tag->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">No tags found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Tag Modal -->
<div id="tagModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">New Tag</h3>
            <span class="close" onclick="closeTagModal()">&times;</span>
        </div>
        <div class="modal-body">
            <?php echo form_open('', array('id' => 'tagForm')); ?>
                <input type="hidden" id="tagId" name="id">
                <div class="form-group">
                    <label for="tagName">Name *</label>
                    <input type="text" id="tagName" name="name" class="form-control" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-secondary" onclick="closeTagModal()">Cancel</button>
                </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<script>
function openTagModal() {
    document.getElementById('tagForm').reset();
    document.getElementById('tagId').value = '';
    document.getElementById('modalTitle').textContent = 'New Tag';
    document.getElementById('tagModal').style.display = 'block';
}

function closeTagModal() {
    document.getElementById('tagModal').style.display = 'none';
}

function editTag(id, name) {
    document.getElementById('tagId').value = id;
    document.getElementById('tagName').value = name;
    document.getElementById('modalTitle').textContent = 'Edit Tag';
    document.getElementById('tagModal').style.display = 'block';
}

document.getElementById('tagForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    var tagId = document.getElementById('tagId').value;
    var url = tagId ? '<?php echo site_url("admin/tags/update/"); ?>' + tagId : '<?php echo site_url("admin/tags/create"); ?>';
    
    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + (data.message || 'Unknown error'));
        }
    });
});

window.onclick = function(event) {
    var modal = document.getElementById('tagModal');
    if (event.target == modal) {
        closeTagModal();
    }
}
</script>
