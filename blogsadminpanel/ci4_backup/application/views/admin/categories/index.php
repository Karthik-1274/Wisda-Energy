<div class="page-header">
    <h2><i class="fas fa-folder"></i> Categories</h2>
    <button type="button" class="btn btn-primary" onclick="openCategoryModal()">
        <i class="fas fa-plus"></i> New Category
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
                <th>Description</th>
                <th>Posts</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($category->name); ?></strong></td>
                        <td><?php echo htmlspecialchars($category->slug); ?></td>
                        <td><?php echo htmlspecialchars($category->description); ?></td>
                        <td><span class="badge"><?php echo $category->post_count; ?></span></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-primary" onclick="editCategory(<?php echo $category->id; ?>, '<?php echo htmlspecialchars($category->name, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($category->description, ENT_QUOTES); ?>')">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <a href="<?php echo site_url('admin/categories/delete/' . $category->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">No categories found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Category Modal -->
<div id="categoryModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">New Category</h3>
            <span class="close" onclick="closeCategoryModal()">&times;</span>
        </div>
        <div class="modal-body">
            <?php echo form_open('', array('id' => 'categoryForm')); ?>
                <input type="hidden" id="categoryId" name="id">
                <div class="form-group">
                    <label for="categoryName">Name *</label>
                    <input type="text" id="categoryName" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="categoryDescription">Description</label>
                    <textarea id="categoryDescription" name="description" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-secondary" onclick="closeCategoryModal()">Cancel</button>
                </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<script>
function openCategoryModal() {
    document.getElementById('categoryForm').reset();
    document.getElementById('categoryId').value = '';
    document.getElementById('modalTitle').textContent = 'New Category';
    document.getElementById('categoryModal').style.display = 'block';
}

function closeCategoryModal() {
    document.getElementById('categoryModal').style.display = 'none';
}

function editCategory(id, name, description) {
    document.getElementById('categoryId').value = id;
    document.getElementById('categoryName').value = name;
    document.getElementById('categoryDescription').value = description;
    document.getElementById('modalTitle').textContent = 'Edit Category';
    document.getElementById('categoryModal').style.display = 'block';
}

document.getElementById('categoryForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    var categoryId = document.getElementById('categoryId').value;
    var url = categoryId ? '<?php echo site_url("admin/categories/update/"); ?>' + categoryId : '<?php echo site_url("admin/categories/create"); ?>';
    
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
    var modal = document.getElementById('categoryModal');
    if (event.target == modal) {
        closeCategoryModal();
    }
}
</script>
