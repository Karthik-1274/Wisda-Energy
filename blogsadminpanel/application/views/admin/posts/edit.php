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
            'name'     => 'title',
            'id'       => 'title',
            'class'    => 'form-control',
            'value'    => set_value('title', $post->title),
            'required' => TRUE
        )); ?>
        <?php echo form_error('title', '<span class="error">', '</span>'); ?>
    </div>

    <div class="form-group col-md-3">
        <label for="status">Status *</label>
        <?php echo form_dropdown('status', array(
            'draft'     => 'Draft',
            'published' => 'Published',
            'archived'  => 'Archived'
        ), set_value('status', $post->status), 'class="form-control" id="status"'); ?>
        <?php echo form_error('status', '<span class="error">', '</span>'); ?>
    </div>
</div>

<!-- ── Focus Keyphrase — directly under Title ── -->
<div class="form-group">
    <label for="focus_keyphrase">
        Focus Keyphrase
        <span style="display:inline-flex;align-items:center;justify-content:center;width:16px;height:16px;border-radius:50%;background:#646970;color:#fff;font-size:10px;font-weight:700;cursor:help;margin-left:4px;" title="Enter ONE keyphrase only — the main keyword you want this post to rank for.">?</span>
    </label>
    <?php echo form_input(array(
        'name'         => 'focus_keyphrase',
        'id'           => 'focus_keyphrase',
        'class'        => 'form-control',
        'placeholder'  => 'e.g. travel agencies in Hyderabad',
        'value'        => set_value('focus_keyphrase', isset($post->focus_keyphrase) ? $post->focus_keyphrase : ''),
        'maxlength'    => '100',
        'autocomplete' => 'off'
    )); ?>
    <small class="text-muted">
        Enter <strong>one keyphrase only</strong> — the main keyword you want this post to rank for in Google.
    </small>
    <div id="yseoKpWarning" style="display:none;color:#cc1818;font-size:12px;margin-top:4px;font-weight:600;">
        &#9888; Only one keyphrase allowed. Remove the comma or extra phrase.
    </div>
</div>

<div class="form-group">
    <label for="slug">Slug *</label>
    <?php echo form_input(array(
        'name'        => 'slug',
        'id'          => 'slug',
        'class'       => 'form-control',
        'value'       => set_value('slug', $post->slug),
        'placeholder' => 'Enter your custom slug (e.g., my-post-title)',
        'required'    => TRUE
    )); ?>
    <small class="text-muted">URL-friendly slug for this post — edit manually, it will NOT be auto-generated from the title.</small>
    <?php echo form_error('slug', '<span class="error">', '</span>'); ?>
</div>

<div class="form-group">
    <label for="content">Content *</label>
    <textarea name="content" id="content" class="form-control" rows="15"><?php echo html_entity_decode(set_value('content', $post->content)); ?></textarea>
    <?php echo form_error('content', '<span class="error">', '</span>'); ?>
</div>

<div class="form-group">
    <label for="excerpt">Excerpt</label>
    <?php echo form_textarea(array(
        'name'  => 'excerpt',
        'id'    => 'excerpt',
        'class' => 'form-control',
        'rows'  => 3,
        'value' => set_value('excerpt', $post->excerpt)
    )); ?>
</div>

<div class="form-group">
    <label for="custom_tags">Custom Tags</label>
    <?php echo form_input(array(
        'name'        => 'custom_tags',
        'id'          => 'custom_tags',
        'class'       => 'form-control',
        'value'       => set_value('custom_tags', isset($post->custom_tags) ? $post->custom_tags : ''),
        'placeholder' => 'Enter tags separated by commas (e.g., tag1, tag2, tag3)'
    )); ?>
    <small class="text-muted">Enter custom tags separated by commas</small>
</div>

<div class="form-group">
    <label for="custom_script">Custom Script</label>
    <textarea name="custom_script" id="custom_script" class="form-control" rows="8" placeholder="Enter custom JavaScript or CSS code here (e.g., <script>...</script> or <style>...</style>)"><?php
        if (isset($post->custom_script) && $post->custom_script !== '') {
            echo html_entity_decode($post->custom_script, ENT_QUOTES, 'UTF-8');
        } else {
            $val = set_value('custom_script', '');
            if ($val !== '') {
                echo html_entity_decode($val, ENT_QUOTES, 'UTF-8');
            }
        }
    ?></textarea>
    <small class="text-muted">Add custom JavaScript or CSS code for this post.</small>
</div>

<div class="form-group">
    <label for="featured_image">Featured Image URL</label>
    <?php echo form_input(array(
        'name'  => 'featured_image',
        'id'    => 'featured_image',
        'class' => 'form-control',
        'value' => set_value('featured_image', $post->featured_image)
    )); ?>
    <button type="button" class="btn btn-sm btn-secondary" id="openMediaBtn" onclick="return false;">
        <i class="fas fa-images"></i> Choose from Media Library
    </button>
    <div id="imagePreview" style="margin-top: 10px;">
        <?php if (!empty($post->featured_image)): ?>
            <img src="<?php echo htmlspecialchars($post->featured_image); ?>" style="max-width:200px;max-height:200px;border:1px solid #ddd;border-radius:5px;margin-top:10px;">
        <?php endif; ?>
    </div>
</div>

<div class="form-group">
    <h4><i class="fas fa-search"></i> SEO Settings</h4>
</div>

<div class="form-group">
    <label for="meta_title">Meta Title</label>
    <?php echo form_input(array(
        'name'      => 'meta_title',
        'id'        => 'meta_title',
        'class'     => 'form-control',
        'value'     => set_value('meta_title', isset($post->meta_title) ? $post->meta_title : ''),
        'placeholder' => 'SEO title (recommended: 50-60 characters)',
        'maxlength' => '255',
        'onkeyup'   => 'updateCharCount("meta_title", "meta_title_count", 60)'
    )); ?>
    <small class="text-muted">Leave empty to use post title | <span id="meta_title_count"><?php echo isset($post->meta_title) ? strlen($post->meta_title) : 0; ?></span>/60 characters</small>
</div>

<div class="form-group">
    <label for="meta_description">Meta Description</label>
    <?php echo form_textarea(array(
        'name'        => 'meta_description',
        'id'          => 'meta_description',
        'class'       => 'form-control',
        'rows'        => '3',
        'value'       => set_value('meta_description', isset($post->meta_description) ? $post->meta_description : ''),
        'placeholder' => 'SEO description (recommended: 150-160 characters)',
        'onkeyup'     => 'updateCharCount("meta_description", "meta_description_count", 160)'
    )); ?>
    <small class="text-muted">Brief description for search engines | <span id="meta_description_count"><?php echo isset($post->meta_description) ? strlen($post->meta_description) : 0; ?></span>/160 characters</small>
</div>

<div class="form-group">
    <label for="canonical_tag">Canonical URL</label>
    <?php echo form_input(array(
        'name'        => 'canonical_tag',
        'id'          => 'canonical_tag',
        'class'       => 'form-control',
        'value'       => set_value('canonical_tag', isset($post->canonical_tag) ? $post->canonical_tag : ''),
        'placeholder' => 'https://example.com/post-url',
        'maxlength'   => '500'
    )); ?>
    <small class="text-muted">Canonical URL to prevent duplicate content issues</small>
</div>

<div class="form-actions">
    <?php echo form_submit('submit', 'Update Post', array('class' => 'btn btn-primary')); ?>
    <a href="<?php echo site_url('admin/posts'); ?>" class="btn btn-secondary">Cancel</a>
</div>

<?php $this->load->view('admin/posts/_seo_analyzer'); ?>
<?php echo form_close(); ?>

<script>
document.addEventListener('DOMContentLoaded', function () {

    if (typeof tinymce === 'undefined') {
        console.error('TinyMCE failed to load from CDN. Check your API key or network.');
        return;
    }

    tinymce.init({
        selector: '#content',
        height: 500,
        menubar: 'file edit view insert format tools table',
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'help', 'wordcount'
        ],
        toolbar:
            'undo redo | blocks | bold italic underline strikethrough | forecolor backcolor | ' +
            'alignleft aligncenter alignright alignjustify | ' +
            'bullist numlist outdent indent | link image media | ' +
            'table | removeformat | code fullscreen | help',
        block_formats:
            'Paragraph=p; Heading 1=h1; Heading 2=h2; Heading 3=h3; ' +
            'Heading 4=h4; Heading 5=h5; Heading 6=h6; Preformatted=pre',
        content_style:
            'body { font-family: Arial, sans-serif; font-size: 14px; line-height: 1.6; margin: 12px; }' +
            'b, strong { font-weight: bold !important; }' +
            'i, em { font-style: italic !important; }' +
            'u { text-decoration: underline !important; }' +
            's, strike, del { text-decoration: line-through !important; }' +
            'h1 { font-size: 2em;   font-weight: bold !important; margin: .4em 0; }' +
            'h2 { font-size: 1.5em; font-weight: bold !important; margin: .5em 0; }' +
            'h3 { font-size: 1.3em; font-weight: bold !important; margin: .6em 0; }' +
            'h4 { font-size: 1.1em; font-weight: bold !important; }' +
            'a  { color: #0066cc; }',
        formats: { bold: { inline: 'strong' }, italic: { inline: 'em' } },
        font_size_formats: '10px 12px 14px 16px 18px 20px 24px 28px 32px 36px 48px',
        entity_encoding: 'raw', verify_html: false,
        valid_elements: '*[*]', extended_valid_elements: '*[*]',
        forced_root_block: 'p',
        paste_as_text: false, paste_data_images: true,
        images_upload_url: '<?php echo site_url("admin/media/upload"); ?>',
        automatic_uploads: true,
        file_picker_types: 'image',
        file_picker_callback: function (callback, value, meta) {
            if (meta.filetype === 'image') { openMediaLibraryForTinyMCE(callback); }
        },
        mobile: { menubar: true },
        setup: function (editor) {
            editor.on('change', function () { editor.save(); });
            editor.on('blur',   function () { editor.save(); });
        }
    });

    // "Choose from Media Library" button
    var btn = document.getElementById('openMediaBtn');
    if (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            tinyMCEImageCallback = null;
            openMediaLibraryNew();
        });
    }

    // Character counters
    updateCharCount('meta_title',       'meta_title_count',       60);
    updateCharCount('meta_description', 'meta_description_count', 160);

    // ── Focus keyphrase: enforce single (no commas) ──
    var kpInput = document.getElementById('focus_keyphrase');
    if (kpInput) {
        kpInput.addEventListener('input', function () {
            var val  = this.value;
            var warn = document.getElementById('yseoKpWarning');
            if (val.indexOf(',') > -1) {
                this.value = val.split(',')[0].trim();
                if (warn) { warn.style.display = 'block'; setTimeout(function(){ warn.style.display='none'; }, 3000); }
            } else {
                if (warn) warn.style.display = 'none';
            }
            if (typeof debounce === 'function') debounce();
        });
    }

    // ── Slug is MANUAL ONLY — no auto-generation from title ──

    // Sync TinyMCE before submit
    var form = document.getElementById('postForm');
    if (form) {
        form.addEventListener('submit', function () {
            if (typeof tinymce !== 'undefined') {
                var editor = tinymce.get('content');
                if (editor) editor.save();
            }
        });
    }
});

// TinyMCE image-picker
var tinyMCEImageCallback = null;
function openMediaLibraryForTinyMCE(callback) {
    tinyMCEImageCallback = callback;
    var mediaModal = document.getElementById('mediaModal');
    if (mediaModal) { mediaModal.style.display = 'block'; loadMediaLibrary(); }
}

// Form validation
function validatePostForm() {
    if (typeof tinymce !== 'undefined') {
        var editor = tinymce.get('content');
        if (editor) editor.save();
    }
    var title = document.getElementById('title').value;
    if (!title || !title.trim()) {
        alert('Please enter a post title.');
        document.getElementById('title').focus();
        return false;
    }
    var slug = document.getElementById('slug').value;
    if (!slug || !slug.trim()) {
        alert('Please enter a slug.');
        document.getElementById('slug').focus();
        return false;
    }
    var content = document.getElementById('content').value;
    if (!content || !content.trim() || content === '<p></p>' || content === '<p><br></p>') {
        alert('Please enter post content.');
        if (typeof tinymce !== 'undefined') {
            var ed = tinymce.get('content');
            if (ed) ed.focus();
        }
        return false;
    }
    return true;
}

// Media library
function openMediaLibraryNew() {
    var m = document.getElementById('mediaModal');
    if (m) { m.style.display = 'block'; loadMediaLibrary(); }
    else   { alert('Media modal not found. Please refresh the page.'); }
}
window.openMediaLibrary = openMediaLibraryNew;

function closeMediaLibrary() {
    var m = document.getElementById('mediaModal');
    if (m) m.style.display = 'none';
    tinyMCEImageCallback = null;
}

function loadMediaLibrary() {
    var grid = document.getElementById('mediaGrid');
    grid.innerHTML = '<p>Loading...</p>';
    fetch('<?php echo site_url("admin/media/get_media"); ?>')
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (!data.length) {
                grid.innerHTML = '<div class="empty-state"><p>No media files found. Upload some first!</p></div>';
                return;
            }
            var html = '';
            data.forEach(function (item) {
                if (item.is_image) {
                    html += '<div class="media-select-item" onclick="selectMedia(\'' + item.url + '\')">' +
                            '<img src="' + item.url + '" alt="' + item.original_name + '">' +
                            '<div class="media-select-overlay"><i class="fas fa-check"></i></div></div>';
                }
            });
            grid.innerHTML = html;
        })
        .catch(function () { grid.innerHTML = '<div class="empty-state"><p>Error loading media</p></div>'; });
}

function selectMedia(url) {
    if (tinyMCEImageCallback) {
        tinyMCEImageCallback(url, { alt: '' });
        tinyMCEImageCallback = null;
    } else {
        var input   = document.getElementById('featured_image');
        var preview = document.getElementById('imagePreview');
        if (input)   input.value = url;
        if (preview) preview.innerHTML =
            '<img src="' + url + '" style="max-width:200px;max-height:200px;border:1px solid #ddd;border-radius:5px;margin-top:10px;">';
    }
    closeMediaLibrary();
}

function uploadMediaFile() {
    var fi  = document.getElementById('mediaFileInput');
    var btn = document.getElementById('uploadMediaBtn');
    if (!fi.files.length) { alert('Please select a file'); return; }
    var fd = new FormData();
    fd.append('file', fi.files[0]);
    btn.disabled = true; btn.textContent = 'Uploading...';
    fetch('<?php echo site_url("admin/media/upload"); ?>', {
        method: 'POST', body: fd,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function (r) { if (!r.ok) throw new Error('Network error'); return r.json(); })
    .then(function (data) {
        btn.disabled = false; btn.textContent = 'Upload'; fi.value = '';
        if (data.success) { loadMediaLibrary(); alert('File uploaded successfully!'); }
        else { alert('Error: ' + (data.message || 'Upload failed.')); }
    })
    .catch(function (err) { btn.disabled = false; btn.textContent = 'Upload'; alert('Upload failed: ' + err.message); });
}

function updateCharCount(inputId, counterId, maxChars) {
    var input = document.getElementById(inputId);
    var counter = document.getElementById(counterId);
    if (!input || !counter) return;
    var len = input.value.length;
    counter.textContent = len;
    counter.style.color = len > maxChars ? '#dc3545' : len > maxChars * 0.9 ? '#ffc107' : '#6c757d';
}

document.addEventListener('click', function (e) {
    var m = document.getElementById('mediaModal');
    if (m && e.target === m) closeMediaLibrary();
});
</script>

<!-- Media Library Modal -->
<div id="mediaModal" class="modal" style="display:none;">
    <div class="modal-content" style="max-width:900px;">
        <div class="modal-header">
            <h3><i class="fas fa-images"></i> Media Library</h3>
            <span class="close" onclick="closeMediaLibrary()">&times;</span>
        </div>
        <div class="modal-body">
            <div class="media-upload-section" style="margin-bottom:20px;padding:15px;background:#f8f9fa;border-radius:5px;">
                <h4>Upload New Image</h4>
                <input type="file" id="mediaFileInput" accept="image/*" style="margin-bottom:10px;display:block;">
                <button type="button" id="uploadMediaBtn" class="btn btn-primary" onclick="uploadMediaFile()">
                    <i class="fas fa-upload"></i> Upload
                </button>
            </div>
            <div id="mediaGrid" class="media-select-grid"
                 style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:15px;max-height:500px;overflow-y:auto;">
            </div>
        </div>
        <div class="modal-footer" style="padding:15px;border-top:1px solid #eee;">
            <button type="button" class="btn btn-secondary" onclick="closeMediaLibrary()">Close</button>
        </div>
    </div>
</div>