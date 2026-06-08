<div class="page-header">
    <h2><i class="fas fa-edit"></i> Edit Post</h2>
    <a href="<?php echo site_url('admin/posts'); ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Posts
    </a>
</div>

<?php echo form_open('admin/posts/edit/' . $post->id, array('class' => 'post-form', 'id' => 'postForm', 'onsubmit' => 'return validatePostForm();')); ?>
    <div class="form-row">
        <div class="form-group col-md-9">
            <label for="title">Title *</label>
            <?php echo form_input(array(
                'name' => 'title',
                'id' => 'title',
                'class' => 'form-control',
                'value' => set_value('title', $post->title),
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
            ), set_value('status', $post->status), 'class="form-control" id="status"'); ?>
            <?php echo form_error('status', '<span class="error">', '</span>'); ?>
        </div>
    </div>
    
    <div class="form-group">
        <label for="content">Content *</label>
        <?php echo form_textarea(array(
            'name' => 'content',
            'id' => 'content',
            'class' => 'form-control',
            'rows' => 15,
            // 'value' => set_value('content', $post->content)
            'value' => html_entity_decode(set_value('content', $post->content))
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
            'value' => set_value('excerpt', $post->excerpt)
        )); ?>
    </div>
    
    <div class="form-group">
        <label for="custom_tags">Custom Tags</label>
        <?php echo form_input(array(
            'name' => 'custom_tags',
            'id' => 'custom_tags',
            'class' => 'form-control',
            'value' => set_value('custom_tags', isset($post->custom_tags) ? $post->custom_tags : ''),
            'placeholder' => 'Enter tags separated by commas (e.g., tag1, tag2, tag3)'
        )); ?>
        <small class="text-muted">Enter custom tags separated by commas</small>
    </div>
    
    <div class="form-group">
        <label for="custom_script">Custom Script</label>
        <textarea name="custom_script" id="custom_script" class="form-control" rows="8" placeholder="Enter custom JavaScript or CSS code here (e.g., <script>...</script> or <style>...</style>)"><?php 
            if (isset($post->custom_script) && $post->custom_script !== '') {
                // Decode HTML entities if they exist, otherwise use as-is
                echo html_entity_decode($post->custom_script, ENT_QUOTES, 'UTF-8');
            } else {
                // For validation errors, get the raw value without encoding
                $val = set_value('custom_script', '');
                if ($val !== '') {
                    echo html_entity_decode($val, ENT_QUOTES, 'UTF-8');
                }
            }
        ?></textarea>
        <small class="text-muted">Add custom JavaScript or CSS code for this post. You can use &lt;script&gt; tags and &lt;style&gt; tags.</small>
    </div>
    
    <div class="form-group">
        <label for="featured_image">Featured Image URL</label>
        <?php echo form_input(array(
            'name' => 'featured_image',
            'id' => 'featured_image',
            'class' => 'form-control',
            'value' => set_value('featured_image', $post->featured_image)
        )); ?>
        <!-- <button type="button" class="btn btn-sm btn-secondary" id="openMediaBtn" onclick="return false">
            <i class="fas fa-images"></i> Choose from Media Library
        </button> -->
        <button type="button" class="btn btn-sm btn-secondary" onclick="openMediaForFeatured()">
    <i class="fas fa-images"></i> Choose from Media Library
</button>
        <div id="imagePreview" style="margin-top: 10px;">
            <?php if (!empty($post->featured_image)): ?>
                <img src="<?php echo htmlspecialchars($post->featured_image); ?>" style="max-width: 200px; max-height: 200px; border: 1px solid #ddd; border-radius: 5px; margin-top: 10px;">
            <?php endif; ?>
        </div>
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
            'value' => set_value('meta_title', isset($post->meta_title) ? $post->meta_title : ''),
            'placeholder' => 'SEO title (recommended: 50-60 characters)',
            'maxlength' => '255',
            'onkeyup' => 'updateCharCount("meta_title", "meta_title_count", 60)'
        )); ?>
        <small class="text-muted">Leave empty to use post title | <span id="meta_title_count"><?php echo isset($post->meta_title) ? strlen($post->meta_title) : 0; ?></span>/60 characters</small>
    </div>
    
    <div class="form-group">
        <label for="meta_description">Meta Description</label>
        <?php echo form_textarea(array(
            'name' => 'meta_description',
            'id' => 'meta_description',
            'class' => 'form-control',
            'rows' => '3',
            'value' => set_value('meta_description', isset($post->meta_description) ? $post->meta_description : ''),
            'placeholder' => 'SEO description (recommended: 150-160 characters)',
            'onkeyup' => 'updateCharCount("meta_description", "meta_description_count", 160)'
        )); ?>
        <small class="text-muted">Brief description for search engines | <span id="meta_description_count"><?php echo isset($post->meta_description) ? strlen($post->meta_description) : 0; ?></span>/160 characters</small>
    </div>
    
    <div class="form-group">
        <label for="meta_keywords">Meta Keywords</label>
        <?php echo form_input(array(
            'name' => 'meta_keywords',
            'id' => 'meta_keywords',
            'class' => 'form-control',
            'value' => set_value('meta_keywords', isset($post->meta_keywords) ? $post->meta_keywords : ''),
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
            'value' => set_value('canonical_tag', isset($post->canonical_tag) ? $post->canonical_tag : ''),
            'placeholder' => 'https://example.com/post-url',
            'maxlength' => '500'
        )); ?>
        <small class="text-muted">Canonical URL to prevent duplicate content issues</small>
    </div>
<!-- ----------------------------------------------------------------------- -->
    <div class="form-group">
    <label for="features_text">Project Features & Specifications</label>
    <?php echo form_textarea(array(
        'name' => 'features_text',
        'id' => 'features_text',
        'class' => 'form-control',
        'rows' => 3,
        'value' => set_value('features_text', isset($post->features_text) ? $post->features_text : ''),
        'placeholder' => 'System type: On-Grid, Capacity: 10kW, Panels: 25, Battery: No, Savings: 30%, Time: 2 Weeks'
    )); ?>
    <small class="text-muted">Format: <strong>Label: Value, Label: Value</strong> (separated by commas)</small>
</div>

<div class="form-group">
    <label>Project Gallery Images (Max 3)</label>
    <?php echo form_input(array(
        'name' => 'gallery_links',
        'id' => 'gallery_links',
        'class' => 'form-control',
        'readonly' => 'readonly',
        // 'value' => set_value('gallery_links', isset($post->gallery_links) ? $post->gallery_links : '[]'),
        'value' => html_entity_decode(set_value('gallery_links', isset($post->gallery_links) ? $post->gallery_links : '[]')),
        'placeholder' => 'Select images from media library'
    )); ?>

    <!-- <button type="button" class="btn btn-sm btn-secondary mt-2" onclick="openMediaLibrary()">
        <i class="fas fa-images"></i> Choose Images
    </button> -->
        <button type="button" class="btn btn-sm btn-secondary mt-2" onclick="openMediaForGallery()">
    <i class="fas fa-images"></i> Choose Images
</button>
    <div id="galleryPreview" style="margin-top: 10px; display:flex; gap:10px; flex-wrap:wrap;">
        <!-- Previews will be loaded here by JavaScript -->
    </div>
</div>
<!-- --------------------------------------------------------- -->
    <div class="form-group">
        <h4>Custom Fields</h4>
        <div id="customFields">
            <?php if (!empty($post->custom_fields)): ?>
                <?php foreach ($post->custom_fields as $key => $value): ?>
                    <div class="custom-field-row">
                        <input type="text" name="custom_fields[key][]" value="<?php echo htmlspecialchars($key); ?>" placeholder="Field Key" class="form-control">
                        <input type="text" name="custom_fields[value][]" value="<?php echo htmlspecialchars($value); ?>" placeholder="Field Value" class="form-control">
                        <button type="button" class="btn btn-sm btn-danger" onclick="removeCustomField(this)">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="custom-field-row">
                    <input type="text" name="custom_fields[key][]" placeholder="Field Key" class="form-control">
                    <input type="text" name="custom_fields[value][]" placeholder="Field Value" class="form-control">
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeCustomField(this)">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            <?php endif; ?>
        </div>
        <button type="button" class="btn btn-sm btn-secondary" onclick="addCustomField()">
            <i class="fas fa-plus"></i> Add Custom Field
        </button>
    </div>
    
    <div class="form-actions">
        <?php echo form_submit('submit', 'Update Post', array('class' => 'btn btn-primary')); ?>
        <a href="<?php echo site_url('admin/posts'); ?>" class="btn btn-secondary">Cancel</a>
    </div>
<?php echo form_close(); ?>

<script>
// Wait for DOM to be ready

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
// document.addEventListener('DOMContentLoaded', function() {
//     // Initialize TinyMCE
//     if (typeof tinymce !== 'undefined') {
//         tinymce.init({
//             selector: '#content',
//             height: 400,
//             plugins: 'lists link image table code',
//             toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist | link image | code',
//             setup: function(editor) {
//                 // Sync content before form submit
//                 editor.on('change', function() {
//                     editor.save();
//                 });
//             }
//         });
//     }
// });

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

// // Media Library Modal
// var selectedImageUrl = '';

// // Define function immediately and attach event listener
// function openMediaLibraryNew() {
//     console.log('openMediaLibrary called - NEW VERSION');
//     var mediaModal = document.getElementById('mediaModal');
//     if (mediaModal) {
//         mediaModal.style.display = 'block';
//         loadMediaLibrary();
//     } else {
//         console.error('Media modal not found in DOM');
//         alert('Media modal not found. Please refresh the page.');
//     }
// }

// // Override any existing function
// window.openMediaLibrary = openMediaLibraryNew;

// // Attach click event to button
// document.addEventListener('DOMContentLoaded', function() {
//     var btn = document.getElementById('openMediaBtn');
//     if (btn) {
//         btn.addEventListener('click', function(e) {
//             e.preventDefault();
//             openMediaLibraryNew();
//         });
//     }
    
//     // Initialize character counters
//     updateCharCount('meta_title', 'meta_title_count', 60);
//     updateCharCount('meta_description', 'meta_description_count', 160);
    
//     // Ensure TinyMCE content is synced on form submit
//     var form = document.getElementById('postForm');
//     if (form) {
//         form.addEventListener('submit', function(e) {
//             if (typeof tinymce !== 'undefined') {
//                 var editor = tinymce.get('content');
//                 if (editor) {
//                     editor.save();
//                 }
//             }
//         });
//     }
// });

// --- 1. Global Variables ---
let mediaTarget = 'featured'; 
let selectedImages = []; 

// --- 2. Initialization on Page Load ---
document.addEventListener('DOMContentLoaded', function() {
    // Sync existing Gallery data from the hidden input field
    const galleryInput = document.getElementById('gallery_links');
    if (galleryInput && galleryInput.value) {
        try {
            selectedImages = JSON.parse(galleryInput.value);
            renderGalleryPreview();
        } catch (e) {
            console.error("Error parsing gallery JSON:", e);
            selectedImages = [];
        }
    }
    
    // Setup standard UI features
    updateCharCount('meta_title', 'meta_title_count', 60);
    updateCharCount('meta_description', 'meta_description_count', 160);

    // Sync TinyMCE on form submit
    var form = document.getElementById('postForm');
    if (form) {
        form.addEventListener('submit', function() {
            if (typeof tinymce !== 'undefined') {
                var editor = tinymce.get('content');
                if (editor) editor.save();
            }
        });
    }
});

// --- 3. Modal Controls ---
function openMediaForFeatured() {
    mediaTarget = 'featured';
    openMediaLibraryNew();
}

function openMediaForGallery() {
    mediaTarget = 'gallery';
    openMediaLibraryNew();
}

function openMediaLibraryNew() {
    var mediaModal = document.getElementById('mediaModal');
    if (mediaModal) {
        mediaModal.style.display = 'block';
        loadMediaLibrary();
    }
}

// --- 4. The Selection Logic (The Critical Part) ---
window.selectMedia = function(url) {
    if (mediaTarget === 'featured') {
        // Update Featured Image field and its specific preview
        document.getElementById('featured_image').value = url;
        var preview = document.getElementById('imagePreview');
        if (preview) {
            preview.innerHTML = `<img src="${url}" style="max-width: 200px; max-height: 200px; border: 1px solid #ddd; border-radius: 5px; margin-top: 10px;">`;
        }
    } else {
        // Add to Gallery array and update gallery preview
        if (selectedImages.length >= 3) {
            alert("Max 3 images allowed");
            return;
        }
        if (!selectedImages.includes(url)) {
            selectedImages.push(url);
            renderGalleryPreview();
        }
    }
    closeMediaLibrary(); 
};

// --- 5. Gallery Helper Functions ---
function renderGalleryPreview() {
    let preview = document.getElementById('galleryPreview');
    let input = document.getElementById('gallery_links');
    if (!preview || !input) return;
    
    preview.innerHTML = '';
    selectedImages.forEach((img, index) => {
        preview.innerHTML += `
            <div style="position:relative; width:100px; height:100px;">
                <img src="${img}" style="width:100%; height:100%; object-fit:cover; border-radius:5px; border:1px solid #ddd;">
                <button type="button" onclick="removeImage(${index})" 
                    style="position:absolute; top:-5px; right:-5px; background:red; color:white; border:none; border-radius:50%; width:20px; height:20px; cursor:pointer; line-height:15px; text-align:center;">
                    &times;
                </button>
            </div>
        `;
    });
    // Write the current array back to the hidden input for the POST request
    input.value = JSON.stringify(selectedImages);
}

function removeImage(index) {
    selectedImages.splice(index, 1);
    renderGalleryPreview();
}


// Character counter function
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

// function selectMedia(url) {
//     document.getElementById('featured_image').value = url;
//     closeMediaLibrary();
// }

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

// Close modal when clicking outside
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
<!-- <script>
    // Initialize the gallery array with existing data from the hidden input
let selectedImages = [];

document.addEventListener('DOMContentLoaded', function() {
    const galleryInput = document.getElementById('gallery_links');
    
    if (galleryInput && galleryInput.value) {
        try {
            // Parse the existing JSON data from the database
            selectedImages = JSON.parse(galleryInput.value);
            renderGalleryPreview();
        } catch (e) {
            console.error("Error parsing gallery JSON:", e);
            selectedImages = [];
        }
    }
});

// Update your existing renderGalleryPreview function to match the Edit logic
function renderGalleryPreview() {
    let preview = document.getElementById('galleryPreview');
    if (!preview) return;
    
    preview.innerHTML = '';

    selectedImages.forEach((img, index) => {
        preview.innerHTML += `
            <div style="position:relative; width:100px; height:100px;">
                <img src="${img}" style="width:100% ; height:100%; object-fit:cover; border-radius:5px; border:1px solid #ddd;">
                <button type="button" onclick="removeImage(${index})" 
                    style="position:absolute; top:-5px; right:-5px; background:red; color:white; border:none; border-radius:50%; cursor:pointer; width:20px; height:20px; font-size:12px; line-height:1;">
                    &times;
                </button>
            </div>
        `;
    });
    
    // Sync the array back to the hidden input field
    document.getElementById('gallery_links').value = JSON.stringify(selectedImages);
}

function removeImage(index) {
    selectedImages.splice(index, 1);
    renderGalleryPreview();
}
</script> -->