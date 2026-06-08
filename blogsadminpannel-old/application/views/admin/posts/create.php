<div class="page-header">
    <h2><i class="fas fa-plus"></i> Create New Post</h2>
    <a href="<?php echo site_url('admin/posts'); ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Posts
    </a>
</div>

<?php echo form_open('admin/posts/create', array('class' => 'post-form', 'id' => 'postForm', 'onsubmit' => 'return validatePostForm();')); ?>
    <div class="form-row">
        <div class="form-group col-md-9">
            <label for="title">Title *</label>
            <?php echo form_input(array(
                'name' => 'title',
                'id' => 'title',
                'class' => 'form-control',
                'placeholder' => 'Enter post title',
                'required' => TRUE
            )); ?>
            <?php echo form_error('title', '<span class="error">', '</span>'); ?>
        </div>
        
        <div class="form-group col-md-3">
            <label for="status">Status *</label>
            <?php echo form_dropdown('status', array(
                'draft' => 'Draft',
                'published' => 'Published',
                'archived' => 'Archived'
            ), 'draft', 'class="form-control" id="status"'); ?>
            <?php echo form_error('status', '<span class="error">', '</span>'); ?>
        </div>
    </div>
    
    <div class="form-group">
        <label for="content">Content *</label>
        <?php echo form_textarea(array(
            'name' => 'content',
            'id' => 'content',
            'class' => 'form-control tinymce-editor',
            'rows' => 15
        )); ?>
        <?php echo form_error('content', '<span class="error">', '</span>'); ?>
    </div>
    
    <div class="form-group">
        <label for="excerpt">Excerpt</label>
        <?php echo form_textarea(array(
            'name' => 'excerpt',
            'id' => 'excerpt',
            'class' => 'form-control',
            'rows' => 3,
            'placeholder' => 'Brief description of the post'
        )); ?>
    </div>
    
    <div class="form-group">
        <label for="custom_tags">Custom Tags</label>
        <?php echo form_input(array(
            'name' => 'custom_tags',
            'id' => 'custom_tags',
            'class' => 'form-control',
            'placeholder' => 'Enter tags separated by commas (e.g., tag1, tag2, tag3)'
        )); ?>
        <small class="text-muted">Enter custom tags separated by commas</small>
    </div>
    
    <div class="form-group">
        <label for="custom_script">Custom Script</label>
        <?php echo form_textarea(array(
            'name' => 'custom_script',
            'id' => 'custom_script',
            'class' => 'form-control',
            'rows' => 8,
            'placeholder' => 'Enter custom JavaScript or CSS code here (e.g., <script>...</script> or <style>...</style>)'
        )); ?>
        <small class="text-muted">Add custom JavaScript or CSS code for this post. You can use &lt;script&gt; tags and &lt;style&gt; tags.</small>
    </div>
    
    <div class="form-group">
        <label for="featured_image">Featured Image URL</label>
        <?php echo form_input(array(
            'name' => 'featured_image',
            'id' => 'featured_image',
            'class' => 'form-control',
            'placeholder' => 'Enter image URL or upload from media library'
        )); ?>
        <button type="button" class="btn btn-sm btn-secondary" id="openMediaBtn" onclick="return false;">
            <i class="fas fa-images"></i> Choose from Media Library
        </button>
        <div id="imagePreview" style="margin-top: 10px;"></div>
    </div>
    
    <div class="form-group">
        <h4><i class="fas fa-search"></i> SEO Settings</h4>
    </div>
    
    <div class="form-group">
        <label for="meta_title">Meta Title</label>
        <?php echo form_input(array(
            'name' => 'meta_title',
            'id' => 'meta_title',
            'class' => 'form-control',
            'placeholder' => 'SEO title (recommended: 50-60 characters)',
            'maxlength' => '255',
            'onkeyup' => 'updateCharCount("meta_title", "meta_title_count", 60)'
        )); ?>
        <small class="text-muted">Leave empty to use post title | <span id="meta_title_count">0</span>/60 characters</small>
    </div>
    
    <div class="form-group">
        <label for="meta_description">Meta Description</label>
        <?php echo form_textarea(array(
            'name' => 'meta_description',
            'id' => 'meta_description',
            'class' => 'form-control',
            'rows' => '3',
            'placeholder' => 'SEO description (recommended: 150-160 characters)',
            'onkeyup' => 'updateCharCount("meta_description", "meta_description_count", 160)'
        )); ?>
        <small class="text-muted">Brief description for search engines | <span id="meta_description_count">0</span>/160 characters</small>
    </div>
    
    <div class="form-group">
        <label for="meta_keywords">Meta Keywords</label>
        <?php echo form_input(array(
            'name' => 'meta_keywords',
            'id' => 'meta_keywords',
            'class' => 'form-control',
            'placeholder' => 'keyword1, keyword2, keyword3',
            'maxlength' => '500'
        )); ?>
        <small class="text-muted">Comma-separated keywords</small>
    </div>
    
    <div class="form-group">
        <label for="canonical_tag">Canonical URL</label>
        <?php echo form_input(array(
            'name' => 'canonical_tag',
            'id' => 'canonical_tag',
            'class' => 'form-control',
            'placeholder' => 'https://example.com/post-url',
            'maxlength' => '500'
        )); ?>
        <small class="text-muted">Canonical URL to prevent duplicate content issues</small>
    </div>
    
    <div class="form-group">
        <h4>Custom Fields</h4>
        <div id="customFields">
            <div class="custom-field-row">
                <input type="text" name="custom_fields[key][]" placeholder="Field Key" class="form-control">
                <input type="text" name="custom_fields[value][]" placeholder="Field Value" class="form-control">
                <button type="button" class="btn btn-sm btn-danger" onclick="removeCustomField(this)">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-secondary" onclick="addCustomField()">
            <i class="fas fa-plus"></i> Add Custom Field
        </button>
    </div>
    
    <div class="form-actions">
        <?php echo form_submit('submit', 'Create Post', array('class' => 'btn btn-primary')); ?>
        <a href="<?php echo site_url('admin/posts'); ?>" class="btn btn-secondary">Cancel</a>
    </div>
<?php echo form_close(); ?>

<script>
// TinyMCE Configuration - FULL FEATURED VERSION
document.addEventListener('DOMContentLoaded', function() {
    // Check if TinyMCE is loaded
    if (typeof tinymce === 'undefined') {
        console.error('TinyMCE is not loaded! Please check if the script is included in header.');
        return;
    }
    
    // Initialize TinyMCE with comprehensive settings
    tinymce.init({
        selector: '#content',
        height: 500,
        menubar: 'file edit view insert format tools table',
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'help', 'wordcount'
        ],
        toolbar: 'undo redo | blocks | bold italic forecolor backcolor | ' +
                 'alignleft aligncenter alignright alignjustify | ' +
                 'bullist numlist outdent indent | link image | removeformat | code | help',
        
        // Block formats - THIS IS THE KEY FOR HEADINGS AND PARAGRAPHS
        block_formats: 'Paragraph=p; Heading 1=h1; Heading 2=h2; Heading 3=h3; Heading 4=h4; Heading 5=h5; Heading 6=h6',
        
        // Content styling
        content_style: 'body { font-family: Arial, sans-serif; font-size: 14px; line-height: 1.6; } h1 { font-size: 2em; } h2 { font-size: 1.5em; } h3 { font-size: 1.3em; }',
        
        // CRITICAL: These settings preserve HTML properly
        entity_encoding: 'raw',
        verify_html: false,
        valid_elements: '*[*]',
        extended_valid_elements: '*[*]',
        
        // Paste settings
        paste_as_text: false,
        paste_data_images: true,
        
        // Image upload configuration
        images_upload_url: '<?php echo site_url("admin/media/upload"); ?>',
        automatic_uploads: true,
        
        // File picker for images
        file_picker_types: 'image',
        file_picker_callback: function(callback, value, meta) {
            if (meta.filetype === 'image') {
                openMediaLibraryForTinyMCE(callback);
            }
        },
        
        // Mobile responsive
        mobile: {
            menubar: true
        },
        
        // Setup callback
        setup: function(editor) {
            editor.on('change', function() {
                editor.save();
            });
            editor.on('blur', function() {
                editor.save();
            });
            console.log('TinyMCE initialized successfully with full formatting!');
        }
    });
});

// Function to open media library for TinyMCE image insertion
var tinyMCEImageCallback = null;

function openMediaLibraryForTinyMCE(callback) {
    tinyMCEImageCallback = callback;
    var mediaModal = document.getElementById('mediaModal');
    if (mediaModal) {
        mediaModal.style.display = 'block';
        loadMediaLibrary();
    }
}

// Form validation function
function validatePostForm() {
    // Sync TinyMCE content to textarea before validation
    if (typeof tinymce !== 'undefined') {
        var editor = tinymce.get('content');
        if (editor) {
            editor.save();
        }
    }
    
    // Check if content is empty
    var content = document.getElementById('content').value;
    if (!content || content.trim() === '' || content === '<p></p>' || content === '<p><br></p>') {
        alert('Please enter post content.');
        if (typeof tinymce !== 'undefined') {
            var editor = tinymce.get('content');
            if (editor) {
                editor.focus();
            }
        }
        return false;
    }
    
    // Check title
    var title = document.getElementById('title').value;
    if (!title || title.trim() === '') {
        alert('Please enter a post title.');
        document.getElementById('title').focus();
        return false;
    }
    
    return true;
}

function addCustomField() {
    var html = '<div class="custom-field-row">' +
        '<input type="text" name="custom_fields[key][]" placeholder="Field Key" class="form-control">' +
        '<input type="text" name="custom_fields[value][]" placeholder="Field Value" class="form-control">' +
        '<button type="button" class="btn btn-sm btn-danger" onclick="removeCustomField(this)"><i class="fas fa-times"></i></button>' +
        '</div>';
    document.getElementById('customFields').insertAdjacentHTML('beforeend', html);
}

function removeCustomField(btn) {
    btn.closest('.custom-field-row').remove();
}

// Media Library Modal
var selectedImageUrl = '';

function openMediaLibraryNew() {
    console.log('openMediaLibrary called');
    var mediaModal = document.getElementById('mediaModal');
    if (mediaModal) {
        mediaModal.style.display = 'block';
        loadMediaLibrary();
    } else {
        console.error('Media modal not found in DOM');
        alert('Media modal not found. Please refresh the page.');
    }
}

window.openMediaLibrary = openMediaLibraryNew;

document.addEventListener('DOMContentLoaded', function() {
    var btn = document.getElementById('openMediaBtn');
    if (btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            openMediaLibraryNew();
        });
    }
    
    updateCharCount('meta_title', 'meta_title_count', 60);
    updateCharCount('meta_description', 'meta_description_count', 160);
    
    var form = document.getElementById('postForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            if (typeof tinymce !== 'undefined') {
                var editor = tinymce.get('content');
                if (editor) {
                    editor.save();
                }
            }
        });
    }
});

function updateCharCount(inputId, counterId, maxChars) {
    var input = document.getElementById(inputId);
    var counter = document.getElementById(counterId);
    if (input && counter) {
        var length = input.value.length;
        counter.textContent = length;
        if (length > maxChars) {
            counter.style.color = '#dc3545';
        } else if (length > maxChars * 0.9) {
            counter.style.color = '#ffc107';
        } else {
            counter.style.color = '#6c757d';
        }
    }
}

function closeMediaLibrary() {
    var mediaModal = document.getElementById('mediaModal');
    if (mediaModal) {
        mediaModal.style.display = 'none';
    }
    tinyMCEImageCallback = null;
}

function loadMediaLibrary() {
    var mediaGrid = document.getElementById('mediaGrid');
    mediaGrid.innerHTML = '<p>Loading...</p>';
    
    fetch('<?php echo site_url("admin/media/get_media"); ?>')
        .then(response => response.json())
        .then(data => {
            if (data.length === 0) {
                mediaGrid.innerHTML = '<div class="empty-state"><p>No media files found. Upload some first!</p></div>';
                return;
            }
            
            var html = '';
            data.forEach(function(item) {
                if (item.is_image) {
                    html += '<div class="media-select-item" onclick="selectMedia(\'' + item.url + '\')">';
                    html += '<img src="' + item.url + '" alt="' + item.original_name + '">';
                    html += '<div class="media-select-overlay"><i class="fas fa-check"></i></div>';
                    html += '</div>';
                }
            });
            mediaGrid.innerHTML = html;
        })
        .catch(error => {
            mediaGrid.innerHTML = '<div class="empty-state"><p>Error loading media</p></div>';
        });
}

function selectMedia(url) {
    if (tinyMCEImageCallback) {
        tinyMCEImageCallback(url, { alt: '' });
        tinyMCEImageCallback = null;
    } else {
        var featuredImageInput = document.getElementById('featured_image');
        if (featuredImageInput) {
            featuredImageInput.value = url;
            var preview = document.getElementById('imagePreview');
            if (preview) {
                preview.innerHTML = '<img src="' + url + '" style="max-width: 200px; max-height: 200px; border: 1px solid #ddd; border-radius: 5px; margin-top: 10px;">';
            }
        }
    }
    closeMediaLibrary();
}

function uploadMediaFile() {
    var fileInput = document.getElementById('mediaFileInput');
    var files = fileInput.files;
    
    if (files.length === 0) {
        alert('Please select a file');
        return;
    }
    
    var formData = new FormData();
    formData.append('file', files[0]);
    
    var uploadBtn = document.getElementById('uploadMediaBtn');
    uploadBtn.disabled = true;
    uploadBtn.textContent = 'Uploading...';
    
    fetch('<?php echo site_url("admin/media/upload"); ?>', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        uploadBtn.disabled = false;
        uploadBtn.textContent = 'Upload';
        fileInput.value = '';
        
        if (data.success) {
            loadMediaLibrary();
            alert('File uploaded successfully!');
        } else {
            alert('Error: ' + (data.message || 'Upload failed. Please check file size and type.'));
        }
    })
    .catch(error => {
        uploadBtn.disabled = false;
        uploadBtn.textContent = 'Upload';
        console.error('Upload error:', error);
        alert('Upload failed: ' + error.message + '. Please check console for details.');
    });
}

document.addEventListener('click', function(event) {
    var mediaModal = document.getElementById('mediaModal');
    if (mediaModal && event.target == mediaModal) {
        closeMediaLibrary();
    }
});
</script>

<!-- Media Library Modal -->
<div id="mediaModal" class="modal" style="display:none;">
    <div class="modal-content" style="max-width: 900px;">
        <div class="modal-header">
            <h3><i class="fas fa-images"></i> Media Library</h3>
            <span class="close" onclick="closeMediaLibrary()">&times;</span>
        </div>
        <div class="modal-body">
            <div class="media-upload-section" style="margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                <h4>Upload New Image</h4>
                <input type="file" id="mediaFileInput" accept="image/*" style="margin-bottom: 10px;">
                <button type="button" id="uploadMediaBtn" class="btn btn-primary" onclick="uploadMediaFile()">
                    <i class="fas fa-upload"></i> Upload
                </button>
            </div>
            <div id="mediaGrid" class="media-select-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px; max-height: 500px; overflow-y: auto;">
                <!-- Media items will be loaded here -->
            </div>
        </div>
        <div class="modal-footer" style="padding: 15px; border-top: 1px solid #eee;">
            <button type="button" class="btn btn-secondary" onclick="closeMediaLibrary()">Close</button>
        </div>
    </div>
</div>