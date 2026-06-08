<div class="page-header">
    <h2><i class="fas fa-cog"></i> Settings</h2>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<?= form_open('admin/settings', ['class' => 'settings-form']) ?>
    <?= csrf_field() ?>
    
    <div class="settings-tabs">
        <button type="button" class="tab-btn active" onclick="showTab('general')">General</button>
        <button type="button" class="tab-btn" onclick="showTab('seo')">SEO</button>
    </div>
    
    <div id="generalTab" class="tab-content active">
        <h3>General Settings</h3>
        
        <div class="form-group">
            <label for="site_name">Site Name *</label>
            <input type="text" 
                   name="site_name" 
                   id="site_name" 
                   class="form-control" 
                   value="<?= old('site_name', $settings['site_name'] ?? '') ?>" 
                   required>
            <?php if (isset($validation) && $validation->hasError('site_name')): ?>
                <span class="error"><?= $validation->getError('site_name') ?></span>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="site_description">Site Description</label>
            <textarea name="site_description" 
                      id="site_description" 
                      class="form-control" 
                      rows="3"><?= old('site_description', $settings['site_description'] ?? '') ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="site_email">Site Email *</label>
            <input type="email" 
                   name="site_email" 
                   id="site_email" 
                   class="form-control" 
                   value="<?= old('site_email', $settings['site_email'] ?? '') ?>" 
                   required>
            <?php if (isset($validation) && $validation->hasError('site_email')): ?>
                <span class="error"><?= $validation->getError('site_email') ?></span>
            <?php endif; ?>
        </div>
    </div>
    
    <div id="seoTab" class="tab-content">
        <h3>SEO Settings</h3>
        
        <div class="form-group">
            <label for="meta_title">Meta Title</label>
            <input type="text" 
                   name="meta_title" 
                   id="meta_title" 
                   class="form-control" 
                   value="<?= old('meta_title', $settings['meta_title'] ?? '') ?>">
        </div>
        
        <div class="form-group">
            <label for="meta_description">Meta Description</label>
            <textarea name="meta_description" 
                      id="meta_description" 
                      class="form-control" 
                      rows="3"><?= old('meta_description', $settings['meta_description'] ?? '') ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="meta_keywords">Meta Keywords</label>
            <input type="text" 
                   name="meta_keywords" 
                   id="meta_keywords" 
                   class="form-control" 
                   value="<?= old('meta_keywords', $settings['meta_keywords'] ?? '') ?>"
                   placeholder="keyword1, keyword2, keyword3">
        </div>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Save Settings
        </button>
    </div>
<?= form_close() ?>

<script>
function showTab(tabName) {
    var tabs = document.querySelectorAll('.tab-content');
    var buttons = document.querySelectorAll('.tab-btn');
    
    tabs.forEach(tab => tab.classList.remove('active'));
    buttons.forEach(btn => btn.classList.remove('active'));
    
    document.getElementById(tabName + 'Tab').classList.add('active');
    event.target.classList.add('active');
}
</script>

<style>
.settings-tabs {
    display: flex;
    border-bottom: 2px solid #ddd;
    margin-bottom: 20px;
}

.tab-btn {
    padding: 10px 20px;
    background: none;
    border: none;
    border-bottom: 2px solid transparent;
    cursor: pointer;
    font-size: 16px;
    color: #666;
    transition: all 0.3s;
}

.tab-btn:hover {
    color: #333;
    background: #f5f5f5;
}

.tab-btn.active {
    color: #007bff;
    border-bottom-color: #007bff;
    font-weight: bold;
}

.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
}

.settings-form {
    background: #fff;
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.form-actions {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #ddd;
}
</style>
