<div class="page-header">
    <h2><i class="fas fa-cog"></i> Settings</h2>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<?php echo form_open('admin/settings', array('class' => 'settings-form')); ?>
    <div class="settings-tabs">
        <button type="button" class="tab-btn active" onclick="showTab('general')">General</button>
        <button type="button" class="tab-btn" onclick="showTab('seo')">SEO</button>
    </div>
    
    <div id="generalTab" class="tab-content active">
        <h3>General Settings</h3>
        
        <div class="form-group">
            <label for="site_name">Site Name *</label>
            <?php echo form_input(array(
                'name' => 'site_name',
                'id' => 'site_name',
                'class' => 'form-control',
                'value' => set_value('site_name', isset($settings['site_name']) ? $settings['site_name'] : ''),
                'required' => TRUE
            )); ?>
            <?php echo form_error('site_name', '<span class="error">', '</span>'); ?>
        </div>
        
        <div class="form-group">
            <label for="site_description">Site Description</label>
            <?php echo form_textarea(array(
                'name' => 'site_description',
                'id' => 'site_description',
                'class' => 'form-control',
                'rows' => 3,
                'value' => set_value('site_description', isset($settings['site_description']) ? $settings['site_description'] : '')
            )); ?>
        </div>
        
        <div class="form-group">
            <label for="site_email">Site Email *</label>
            <?php echo form_input(array(
                'name' => 'site_email',
                'id' => 'site_email',
                'type' => 'email',
                'class' => 'form-control',
                'value' => set_value('site_email', isset($settings['site_email']) ? $settings['site_email'] : ''),
                'required' => TRUE
            )); ?>
            <?php echo form_error('site_email', '<span class="error">', '</span>'); ?>
        </div>
    </div>
    
    <div id="seoTab" class="tab-content">
        <h3>SEO Settings</h3>
        
        <div class="form-group">
            <label for="meta_title">Meta Title</label>
            <?php echo form_input(array(
                'name' => 'meta_title',
                'id' => 'meta_title',
                'class' => 'form-control',
                'value' => set_value('meta_title', isset($settings['meta_title']) ? $settings['meta_title'] : '')
            )); ?>
        </div>
        
        <div class="form-group">
            <label for="meta_description">Meta Description</label>
            <?php echo form_textarea(array(
                'name' => 'meta_description',
                'id' => 'meta_description',
                'class' => 'form-control',
                'rows' => 3,
                'value' => set_value('meta_description', isset($settings['meta_description']) ? $settings['meta_description'] : '')
            )); ?>
        </div>
        
        <div class="form-group">
            <label for="meta_keywords">Meta Keywords</label>
            <?php echo form_input(array(
                'name' => 'meta_keywords',
                'id' => 'meta_keywords',
                'class' => 'form-control',
                'value' => set_value('meta_keywords', isset($settings['meta_keywords']) ? $settings['meta_keywords'] : ''),
                'placeholder' => 'keyword1, keyword2, keyword3'
            )); ?>
        </div>
    </div>
    
    <div class="form-actions">
        <?php echo form_submit('submit', 'Save Settings', array('class' => 'btn btn-primary')); ?>
    </div>
<?php echo form_close(); ?>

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
