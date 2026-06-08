<?php
/**
 * SEO Analyzer Panel
 * Save as: application/views/admin/posts/_seo_analyzer.php
 */
$site_name = isset($site_name) ? $site_name : 'Your Website';
$post_slug = isset($post) && isset($post->slug) ? $post->slug : '';
$post_url  = base_url($post_slug);

$saved_keyphrase  = isset($post->focus_keyphrase)  ? $post->focus_keyphrase  : '';
$saved_meta_title = isset($post->meta_title)        ? $post->meta_title        : '';
$saved_meta_desc  = isset($post->meta_description)  ? $post->meta_description  : '';
$saved_seo_score  = isset($post->seo_score)         ? (int)$post->seo_score    : 0;
?>

<!-- ★ Hidden field — JS writes the LIVE score here before form submit -->
<input type="hidden" name="seo_score" id="seo_score_hidden" value="<?php echo $saved_seo_score; ?>">

<div class="yseo-wrap" id="yseoWrap">

  <!-- Header -->
  <div class="yseo-header">
    <div class="yseo-header-left">
      <svg class="yseo-logo" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="16" cy="16" r="16" fill="#a4286a"/>
        <path d="M9 10h4l3 6 3-6h4l-5 9v5h-4v-5L9 10z" fill="white"/>
      </svg>
      <span class="yseo-header-title">SEO Analysis</span>
    </div>
    <div class="yseo-header-badges">
      <span class="yseo-badge yseo-badge-grey" id="yseoBadgeSEO">SEO</span>
    </div>
  </div>

  <!-- Search appearance / Preview -->
  <div class="yseo-field-group">
    <div class="yseo-section-toggle" onclick="yseoToggleSection('yseoPreviewSection',this)">
      <strong>Search appearance</strong><span class="yseo-arrow">&#9650;</span>
    </div>
    <div id="yseoPreviewSection">
      <p class="yseo-hint">How your post will look in Google search results.</p>
      <div class="yseo-preview-mode">
        <label><input type="radio" name="yseo_preview_mode" value="mobile" checked onchange="yseoPreviewMode('mobile')"> Mobile</label>
        <label><input type="radio" name="yseo_preview_mode" value="desktop" onchange="yseoPreviewMode('desktop')"> Desktop</label>
      </div>
      <div class="yseo-preview-mobile" id="yseoPreviewMobile">
        <div class="yseo-preview-site">
          <div class="yseo-favicon-circle"><?php echo strtoupper(substr($site_name,0,1)); ?></div>
          <div class="yseo-preview-site-info">
            <div class="yseo-preview-sitename"><?php echo htmlspecialchars($site_name); ?></div>
            <div class="yseo-preview-url" id="yseoPreviewUrl"><?php echo htmlspecialchars($post_url); ?></div>
          </div>
          <div class="yseo-preview-dots">&#8942;</div>
        </div>
        <div class="yseo-preview-title" id="yseoPreviewTitle"><?php echo htmlspecialchars($saved_meta_title ?: (isset($post->title) ? $post->title : 'Post title will appear here')); ?></div>
        <div class="yseo-preview-desc"  id="yseoPreviewDesc"><?php echo htmlspecialchars($saved_meta_desc ?: 'Meta description will appear here.'); ?></div>
      </div>
      <div class="yseo-preview-desktop" id="yseoPreviewDesktop" style="display:none;">
        <div class="yseo-desktop-url">
          <span class="yseo-desktop-sitename"><?php echo htmlspecialchars($site_name); ?></span>
          <span> &rsaquo; <span id="yseoDesktopSlug"><?php echo htmlspecialchars($post_slug); ?></span></span>
        </div>
        <div class="yseo-desktop-title" id="yseoDesktopTitle"><?php echo htmlspecialchars($saved_meta_title ?: (isset($post->title) ? $post->title : 'Post title will appear here')); ?></div>
        <div class="yseo-desktop-desc"  id="yseoDesktopDesc"><?php echo htmlspecialchars($saved_meta_desc ?: 'Meta description will appear here.'); ?></div>
      </div>
    </div>
  </div>

  <!-- Keyphrase Density Box -->
  <div class="yseo-field-group" id="yseoDensityBox" style="display:none;">
    <label class="yseo-label">Keyphrase Density Stats</label>
    <div class="yseo-density-grid">
      <div class="yseo-density-card">
        <div class="yseo-density-val" id="yseoDensityPct">0%</div>
        <div class="yseo-density-lbl">Density</div>
      </div>
      <div class="yseo-density-card">
        <div class="yseo-density-val" id="yseoDensityOccur">0</div>
        <div class="yseo-density-lbl">Times Used</div>
      </div>
      <div class="yseo-density-card">
        <div class="yseo-density-val" id="yseoDensityWords">0</div>
        <div class="yseo-density-lbl">Total Words</div>
      </div>
      <div class="yseo-density-card">
        <div class="yseo-density-val" id="yseoDensityStatus">—</div>
        <div class="yseo-density-lbl">Status</div>
      </div>
    </div>
    <small class="yseo-hint" id="yseoDensityTip">Ideal density: <strong>0.5% – 2.5%</strong></small>
  </div>

  <!-- Analysis results -->
  <div class="yseo-field-group" id="yseoAnalysisWrap">
    <div class="yseo-section-toggle" onclick="yseoToggleSection('yseoAnalysisBody',this)">
      <strong>Analysis results</strong>
      <span class="yseo-kp-label" id="yseoKpLabel"><?php echo htmlspecialchars($saved_keyphrase); ?></span>
      <span class="yseo-arrow">&#9650;</span>
    </div>
    <div id="yseoAnalysisBody">

      <div id="yseoProblemsGroup" style="display:none;">
        <div class="yseo-result-heading yseo-heading-red" onclick="yseoToggleSection('yseoProblemsBody',this)">
          <span>Problems (<span id="yseoProblemsCount">0</span>)</span>
          <span class="yseo-arrow">&#9650;</span>
        </div>
        <ul class="yseo-result-list" id="yseoProblemsBody"></ul>
      </div>

      <div id="yseoImprovementsGroup" style="display:none;">
        <div class="yseo-result-heading yseo-heading-orange" onclick="yseoToggleSection('yseoImprovementsBody',this)">
          <span>Improvements (<span id="yseoImprovementsCount">0</span>)</span>
          <span class="yseo-arrow">&#9650;</span>
        </div>
        <ul class="yseo-result-list" id="yseoImprovementsBody"></ul>
      </div>

      <div id="yseoGoodGroup" style="display:none;">
        <div class="yseo-result-heading yseo-heading-green" onclick="yseoToggleSection('yseoGoodBody',this)">
          <span>Good results (<span id="yseoGoodCount">0</span>)</span>
          <span class="yseo-arrow">&#9650;</span>
        </div>
        <ul class="yseo-result-list" id="yseoGoodBody"></ul>
      </div>

    </div>
  </div>

</div>

<style>
.yseo-wrap{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;font-size:13px;color:#1e1e1e;background:#fff;border:1px solid #dcdcde;border-radius:4px;margin-top:24px;overflow:hidden;}
.yseo-header{display:flex;align-items:center;justify-content:space-between;padding:12px 16px;background:#f6f7f7;border-bottom:1px solid #dcdcde;}
.yseo-header-left{display:flex;align-items:center;gap:8px;}
.yseo-logo{width:24px;height:24px;flex-shrink:0;}
.yseo-header-title{font-weight:600;font-size:14px;}
.yseo-header-badges{display:flex;gap:6px;}
.yseo-badge{padding:2px 10px;border-radius:2px;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.04em;}
.yseo-badge-grey{background:#dcdcde;color:#666;}
.yseo-badge-red{background:#cc1818;color:#fff;}
.yseo-badge-orange{background:#f0b849;color:#3c2a00;}
.yseo-badge-green{background:#008a00;color:#fff;}
.yseo-field-group{padding:14px 16px;border-bottom:1px solid #f0f0f1;}
.yseo-field-group:last-child{border-bottom:none;}
.yseo-label{display:block;font-weight:600;margin-bottom:6px;color:#1e1e1e;}
.yseo-input{width:100%;padding:8px 10px;border:1px solid #8c8f94;border-radius:3px;font-size:13px;color:#1e1e1e;background:#fff;box-sizing:border-box;transition:border-color .15s,box-shadow .15s;}
.yseo-input:focus{outline:none;border-color:#a4286a;box-shadow:0 0 0 1px #a4286a;}
.yseo-textarea{resize:vertical;min-height:70px;}
.yseo-hint{font-size:12px;color:#646970;margin:4px 0 0;line-height:1.7;}
.yseo-hint code{background:#f0f0f1;padding:1px 5px;border-radius:3px;font-family:monospace;font-size:11px;}
.yseo-charbar{height:4px;background:#dcdcde;border-radius:2px;margin-top:6px;overflow:hidden;}
.yseo-charbar-fill{height:100%;width:0%;border-radius:2px;background:#008a00;transition:width .3s,background .3s;}
.yseo-preview-mode{display:flex;gap:16px;margin:10px 0 12px;font-size:13px;}
.yseo-preview-mode label{cursor:pointer;display:flex;align-items:center;gap:5px;}
.yseo-preview-mobile{background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:12px 14px;max-width:400px;}
.yseo-preview-site{display:flex;align-items:center;gap:10px;margin-bottom:10px;}
.yseo-favicon-circle{width:28px;height:28px;border-radius:50%;background:#a4286a;color:#fff;font-size:12px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.yseo-preview-site-info{flex:1;overflow:hidden;}
.yseo-preview-sitename{font-size:12px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.yseo-preview-url{font-size:11px;color:#4d5156;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.yseo-preview-dots{color:#646970;font-size:16px;margin-left:auto;}
.yseo-preview-title{font-size:16px;color:#1a0dab;line-height:1.4;margin-bottom:4px;word-break:break-word;}
.yseo-preview-desc{font-size:13px;color:#4d5156;line-height:1.5;}
.yseo-preview-desktop{padding:8px 0;}
.yseo-desktop-url{font-size:12px;color:#4d5156;margin-bottom:3px;}
.yseo-desktop-sitename{font-weight:600;}
.yseo-desktop-title{font-size:18px;color:#1a0dab;line-height:1.3;margin-bottom:4px;}
.yseo-desktop-desc{font-size:13px;color:#4d5156;line-height:1.5;}
.yseo-section-toggle{display:flex;align-items:center;cursor:pointer;gap:6px;user-select:none;}
.yseo-section-toggle strong{flex:1;}
.yseo-kp-label{font-size:12px;color:#646970;font-style:italic;}
.yseo-arrow{font-size:10px;color:#646970;margin-left:4px;}
.yseo-result-heading{display:flex;align-items:center;justify-content:space-between;padding:8px 10px;cursor:pointer;font-weight:600;font-size:13px;border-radius:4px;margin-top:8px;}
.yseo-heading-red{background:#fff0f0;color:#cc1818;}
.yseo-heading-orange{background:#fff8ee;color:#b45309;}
.yseo-heading-green{background:#f0fff4;color:#166534;}
.yseo-result-list{list-style:none;margin:0;padding:0;}
.yseo-result-item{display:flex;align-items:flex-start;gap:8px;padding:8px 4px;font-size:13px;color:#1e1e1e;border-bottom:1px solid #f6f7f7;line-height:1.6;}
.yseo-result-item:last-child{border-bottom:none;}
.yseo-dot-red{color:#cc1818;flex-shrink:0;font-size:11px;margin-top:3px;}
.yseo-dot-orange{color:#e67e22;flex-shrink:0;font-size:11px;margin-top:3px;}
.yseo-dot-green{color:#008a00;flex-shrink:0;font-size:11px;margin-top:3px;}
.yseo-density-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin-bottom:12px;}
.yseo-density-card{background:#f6f7f7;border:1px solid #e0e0e0;border-radius:6px;padding:10px 8px;text-align:center;}
.yseo-density-val{font-size:20px;font-weight:700;color:#1e1e1e;line-height:1.2;}
.yseo-density-val.good{color:#008a00;}
.yseo-density-val.warn{color:#b45309;}
.yseo-density-val.bad{color:#cc1818;}
.yseo-density-lbl{font-size:11px;color:#646970;margin-top:3px;}
</style>

<script>
(function(){

window.syncUp = function(realId, mirrorId) {
    var r = document.getElementById(realId);
    var m = document.getElementById(mirrorId);
    if (r && m) r.value = m.value;
    if (realId === 'slug') {
        var sp = document.getElementById('yseoSlugPreviewText');
        if (sp) sp.textContent = m ? m.value : '';
    }
};

function syncDown(realId, mirrorId) {
    var r = document.getElementById(realId);
    var m = document.getElementById(mirrorId);
    if (r && m && r.value) m.value = r.value;
}

function bindReal(realId, mirrorId) {
    var r = document.getElementById(realId);
    if (!r) return;
    r.addEventListener('input', function(){
        var m = document.getElementById(mirrorId);
        if (m) m.value = this.value;
        if (realId === 'slug') {
            var sp = document.getElementById('yseoSlugPreviewText');
            if (sp) sp.textContent = this.value;
        }
        debounce();
    });
}

window.yseoToggleSection = function(bodyId, trigger) {
    var b = document.getElementById(bodyId);
    if (!b) return;
    var hidden = b.style.display === 'none';
    b.style.display = hidden ? '' : 'none';
    if (trigger) {
        var a = trigger.querySelector('.yseo-arrow');
        if (a) a.textContent = hidden ? '▲' : '▼';
    }
};

window.yseoPreviewMode = function(mode) {
    document.getElementById('yseoPreviewMobile').style.display  = mode === 'mobile'  ? '' : 'none';
    document.getElementById('yseoPreviewDesktop').style.display = mode === 'desktop' ? '' : 'none';
};

function getContent() {
    if (typeof tinymce !== 'undefined') {
        var ed = tinymce.get('content');
        if (ed) return ed.getContent();
    }
    return (document.getElementById('content') || {}).value || '';
}
function getPlain(html) { return html.replace(/<[^>]*>/g,' ').replace(/\s+/g,' ').trim(); }
function v(id) { var e = document.getElementById(id); return e ? e.value.trim() : ''; }

function updateDensityBox(kp, kpWords, occur, wc, dens) {
    var box = document.getElementById('yseoDensityBox');
    if (!box) return;
    if (!kp) { box.style.display = 'none'; return; }
    box.style.display = '';
    var densNum   = parseFloat(dens);
    var isGood    = densNum >= 0.5 && densNum <= 2.5;
    var cls       = isGood ? 'good' : densNum > 2.5 ? 'bad' : 'warn';
    var statusTxt = isGood ? '✔ Good' : densNum > 2.5 ? '✘ Too High' : '⚠ Too Low';
    var pctEl   = document.getElementById('yseoDensityPct');
    var occurEl = document.getElementById('yseoDensityOccur');
    var wordsEl = document.getElementById('yseoDensityWords');
    var statEl  = document.getElementById('yseoDensityStatus');
    var tipEl   = document.getElementById('yseoDensityTip');
    if (pctEl)   { pctEl.textContent = densNum+'%'; pctEl.className = 'yseo-density-val '+cls; }
    if (occurEl) occurEl.textContent = occur+'x';
    if (wordsEl) wordsEl.textContent = wc;
    if (statEl)  { statEl.textContent = statusTxt; statEl.className = 'yseo-density-val '+cls; }
    var tipMsg = 'Ideal density: <strong>0.5% – 2.5%</strong>';
    if (densNum > 2.5)          tipMsg = '⚠ <strong>'+dens+'%</strong> — too high! Reduce to avoid keyword stuffing.';
    else if (occur === 0)       tipMsg = '⚠ Keyphrase "<strong>'+kp+'</strong>" not found in content.';
    else if (densNum < 0.5)     tipMsg = '⚠ Only <strong>'+occur+' time(s)</strong> in <strong>'+wc+' words</strong> (<strong>'+dens+'%</strong>). Use it more.';
    else                        tipMsg = '✔ <strong>'+occur+' times</strong> in <strong>'+wc+' words</strong> (<strong>'+dens+'%</strong>). Perfect!';
    if (tipEl) tipEl.innerHTML = tipMsg;
}

function updatePreviews() {
    var title = v('yseo_title_mirror') || v('meta_title') || v('title') || 'Post title will appear here';
    var desc  = v('yseo_desc_mirror')  || v('meta_description') || 'Meta description will appear here.';
    var slug  = v('yseo_slug_mirror')  || v('slug') || '';
    function ge(id){ return document.getElementById(id); }
    if (ge('yseoPreviewTitle'))    ge('yseoPreviewTitle').textContent    = title;
    if (ge('yseoPreviewDesc'))     ge('yseoPreviewDesc').textContent     = desc;
    if (ge('yseoPreviewUrl'))      ge('yseoPreviewUrl').textContent      = '<?php echo rtrim(base_url(),"/"); ?>/'+slug;
    if (ge('yseoDesktopTitle'))    ge('yseoDesktopTitle').textContent    = title;
    if (ge('yseoDesktopDesc'))     ge('yseoDesktopDesc').textContent     = desc;
    if (ge('yseoDesktopSlug'))     ge('yseoDesktopSlug').textContent     = slug;
    if (ge('yseoSlugPreviewText')) ge('yseoSlugPreviewText').textContent = slug;
    var tLen = (v('yseo_title_mirror')||v('meta_title')).length;
    var dLen = (v('yseo_desc_mirror') ||v('meta_description')).length;
    var tb = ge('yseoTitleBar'), db = ge('yseoDescBar');
    if (tb){ tb.style.width=Math.min((tLen/60)*100,100)+'%'; tb.style.background=tLen>65?'#cc1818':tLen>40?'#008a00':'#f0b849'; }
    if (db){ db.style.width=Math.min((dLen/156)*100,100)+'%'; db.style.background=dLen>156?'#cc1818':dLen>=120?'#008a00':'#f0b849'; }
}

// =====================================================================
// ★ MAIN REFRESH
// =====================================================================
window.yseoRefresh = function() {
    updatePreviews();

    var kp      = v('focus_keyphrase').toLowerCase().trim();
    var kpWords = kp ? kp.split(/\s+/).filter(Boolean) : [];
    var titleRaw= v('yseo_title_mirror')||v('meta_title')||v('title');
    var title   = titleRaw.toLowerCase();
    var slug    = (v('yseo_slug_mirror')||v('slug')).toLowerCase();
    var mDesc   = (v('yseo_desc_mirror')||v('meta_description')).toLowerCase();
    var mdLen   = (v('yseo_desc_mirror')||v('meta_description')).length;
    var content = getContent();
    var cText   = getPlain(content);
    var cLow    = cText.toLowerCase();
    var wc      = cText.split(/\s+/).filter(Boolean).length;

    var densOccur=0, densVal='0.00';
    if (kp && wc>0) {
        var esc = kp.replace(/[-\/\\^$*+?.()|[\]{}]/g,'\\$&');
        densOccur = (cText.match(new RegExp(esc,'gi'))||[]).length;
        densVal   = ((densOccur*kpWords.length/wc)*100).toFixed(2);
    }
    updateDensityBox(kp, kpWords, densOccur, wc, densVal);

    var P=[], I=[], G=[];
    var kl = document.getElementById('yseoKpLabel');
    if (kl) kl.textContent = kp||'';

    if (kp) {
        cLow.substring(0,400).indexOf(kp)>-1
            ? G.push({dot:'green',label:'Keyphrase in introduction',text:'Keyphrase in first paragraph. Good job!'})
            : P.push({dot:'red',  label:'Keyphrase in introduction',text:'Keyphrase missing from first paragraph.'});

        if (title.indexOf(kp)>-1 && (title.startsWith(kp)||title.indexOf(kp)<10))
            G.push({dot:'green', label:'Keyphrase in SEO title',text:'Keyphrase at the beginning of SEO title. Well done!'});
        else if (title.indexOf(kp)>-1)
            I.push({dot:'orange',label:'Keyphrase in SEO title',text:'Keyphrase in title but not at the beginning. Move it to the start.'});
        else
            P.push({dot:'red',   label:'Keyphrase in SEO title',text:'Keyphrase "'+kp+'" not in SEO title. Add it.'});

        var headings=(content.match(/<h[23][^>]*>([\s\S]*?)<\/h[23]>/gi)||[]).map(function(h){return h.replace(/<[^>]+>/g,'').toLowerCase();});
        var kpInH=headings.filter(function(h){return h.indexOf(kp)>-1||kpWords.some(function(w){return h.indexOf(w)>-1;});}).length;
        if (!headings.length)   I.push({dot:'orange',label:'Keyphrase in subheadings',text:'No H2/H3 found. Add subheadings.'});
        else if (!kpInH)        P.push({dot:'red',   label:'Keyphrase in subheadings',text:'Add keyphrase/synonyms to H2/H3 subheadings.'});
        else                    G.push({dot:'green', label:'Keyphrase in subheadings',text:'Keyphrase in '+kpInH+' subheading(s). Good job!'});

        var anchors=(content.match(/<a[^>]*>([\s\S]*?)<\/a>/gi)||[]);
        var competing=anchors.filter(function(a){var t=a.replace(/<[^>]+>/g,'').toLowerCase().trim();return t===kp||kpWords.every(function(w){return t.indexOf(w)>-1;});}).length;
        competing>0
            ? P.push({dot:'red',  label:'Competing links',text:'A link uses your keyphrase as anchor text. Change it.'})
            : G.push({dot:'green',label:'Competing links',text:'No competing links. Good job!'});

        var imgs=(content.match(/<img[^>]*>/gi)||[]);
        var altsOk=imgs.filter(function(img){var a=img.match(/alt=["']([^"']*)["']/i);return a&&kpWords.filter(function(w){return a[1].toLowerCase().indexOf(w)>-1;}).length>=Math.ceil(kpWords.length/2);}).length;
        if (!imgs.length)   I.push({dot:'orange',label:'Keyphrase in image alt',text:'No images. Add images with keyphrase in alt text.'});
        else if (!altsOk)   I.push({dot:'orange',label:'Keyphrase in image alt',text:'No image alt text contains your keyphrase.'});
        else                G.push({dot:'green', label:'Keyphrase in image alt',text:altsOk+' image(s) have keyphrase in alt. Good job!'});

        var kpSlug=kp.replace(/\s+/g,'-');
        if (slug.indexOf(kpSlug)>-1||slug.replace(/-/g,' ').indexOf(kp)>-1)
            G.push({dot:'green', label:'Keyphrase in slug',text:'Keyphrase in slug. Good job!'});
        else if (kpWords.some(function(w){return slug.indexOf(w)>-1;}))
            I.push({dot:'orange',label:'Keyphrase in slug',text:'Partial keyphrase in slug. Try: '+kpSlug});
        else
            I.push({dot:'orange',label:'Keyphrase in slug',text:'Keyphrase not in slug. Suggested: '+kpSlug});

        if (mDesc.indexOf(kp)>-1)
            G.push({dot:'green', label:'Keyphrase in meta description',text:'Keyphrase in meta description. Well done!'});
        else if (kpWords.some(function(w){return mDesc.indexOf(w)>-1;}))
            I.push({dot:'orange',label:'Keyphrase in meta description',text:'Some keyphrase words in meta description but not exact phrase.'});
        else
            I.push({dot:'orange',label:'Keyphrase in meta description',text:'Add keyphrase to meta description.'});

        if (wc>0) {
            var dn=parseFloat(densVal);
            var dm='Keyphrase "<strong>'+kp+'</strong>" used <strong>'+densOccur+'x</strong> in <strong>'+wc+' words</strong> → <strong>'+densVal+'%</strong>.';
            if (dn>=0.5&&dn<=2.5) G.push({dot:'green', label:'Keyphrase density',text:dm+' Ideal!'});
            else if (dn<0.5)      I.push({dot:'orange',label:'Keyphrase density',text:dm+' Too low. Aim 0.5–2.5%.'});
            else                  P.push({dot:'red',   label:'Keyphrase density',text:dm+' Too high! Ideal: 0.5–2.5%.'});
        } else {
            I.push({dot:'orange',label:'Keyphrase density',text:'No content yet.'});
        }

        if (kpWords.length>=1&&kpWords.length<=4)
            G.push({dot:'green', label:'Keyphrase length',text:'Good length ('+kpWords.length+' word(s)).'});
        else if (kpWords.length>4)
            I.push({dot:'orange',label:'Keyphrase length',text:kpWords.length+' words — shorten to 1-4 words.'});

        G.push({dot:'green',label:'Previously used keyphrase',text:"Not used before. Very good!"});

    } else {
        I.push({dot:'orange',label:'Focus keyphrase',text:'No keyphrase set. Enter one to enable full analysis.'});
    }

    if (!mdLen)         P.push({dot:'red',   label:'Meta description',       text:'No meta description. Add one (120-156 chars).'});
    else if (mdLen>156) I.push({dot:'orange',label:'Meta description length', text:'Too long: '+mdLen+' chars. Keep under 156.'});
    else if (mdLen<120) I.push({dot:'orange',label:'Meta description length', text:'Too short: '+mdLen+' chars. Aim 120-156.'});
    else                G.push({dot:'green', label:'Meta description length', text:'Good length: '+mdLen+' chars. Well done!'});

    var allLinks=(content.match(/<a[^>]+href=["'][^"']*["'][^>]*>/gi)||[]);
    var out=allLinks.filter(function(a){var h=a.match(/href=["']([^"']*)["']/i);return h&&h[1].toLowerCase().indexOf('http')===0&&h[1].toLowerCase().indexOf(window.location.hostname)===-1;}).length;
    out>=1
        ? G.push({dot:'green', label:'Outbound links',text:out+' outbound link(s). Good job!'})
        : I.push({dot:'orange',label:'Outbound links',text:'No outbound links. Add links to external sources.'});

    var totalImgs=(content.match(/<img[^>]*>/gi)||[]).length+(v('featured_image')?1:0);
    totalImgs>=1
        ? G.push({dot:'green', label:'Images',text:totalImgs+' image(s) found. Good job!'})
        : I.push({dot:'orange',label:'Images',text:'No images. Add at least one relevant image.'});

    var internal=allLinks.filter(function(a){var h=a.match(/href=["']([^"']*)["']/i);return h&&(h[1].charAt(0)==='/'||(h[1].toLowerCase().indexOf('http')===0&&h[1].toLowerCase().indexOf(window.location.hostname)>-1));}).length;
    internal>=1
        ? G.push({dot:'green', label:'Internal links',text:'Enough internal links. Good job!'})
        : I.push({dot:'orange',label:'Internal links',text:'No internal links. Link to other posts.'});

    var h1ct=(content.match(/<h1[^>]*>/gi)||[]).length;
    h1ct<=1
        ? G.push({dot:'green',label:'Single title',text:"No multiple H1 headings. Well done!"})
        : P.push({dot:'red',  label:'Single title',text:h1ct+' H1 tags found. Use only one H1.'});

    if (wc>=900)      G.push({dot:'green', label:'Text length',text:wc+' words. Good job!'});
    else if (wc>=400) I.push({dot:'orange',label:'Text length',text:wc+' words. Aim for 900+.'});
    else              P.push({dot:'red',   label:'Text length',text:'Very short: '+wc+' words. Add more content.'});

    var tl=titleRaw.length;
    if (tl>=40&&tl<=65)  G.push({dot:'green', label:'SEO title width',text:'Good length: '+tl+' chars.'});
    else if (tl>65)      I.push({dot:'orange',label:'SEO title width',text:'Too long: '+tl+' chars. Keep under 65.'});
    else if (tl>0)       I.push({dot:'orange',label:'SEO title width',text:'Short: '+tl+' chars. Aim 40-65.'});
    else                 I.push({dot:'orange',label:'SEO title width',text:'No SEO title set.'});

    renderGroup('yseoProblemsBody',     P, 'yseoProblemsCount',     'yseoProblemsGroup');
    renderGroup('yseoImprovementsBody', I, 'yseoImprovementsCount', 'yseoImprovementsGroup');
    renderGroup('yseoGoodBody',         G, 'yseoGoodCount',         'yseoGoodGroup');

    var total   = P.length + I.length + G.length;
    var jsScore = total ? Math.round((G.length/total)*100) : 0;
    setBadge(jsScore);
    var h = document.getElementById('seo_score_hidden');
    if (h) h.value = jsScore;
    window._yseoLiveScore = jsScore;
};

function renderGroup(listId, items, countId, groupId) {
    var ul=document.getElementById(listId), ct=document.getElementById(countId), gr=document.getElementById(groupId);
    if (!ul) return;
    if (ct) ct.textContent=items.length;
    if (gr) gr.style.display=items.length?'':'none';
    ul.innerHTML='';
    items.forEach(function(item){
        var li=document.createElement('li');
        li.className='yseo-result-item';
        li.innerHTML='<span class="yseo-dot-'+item.dot+'">&#9679;</span><span><strong>'+item.label+':</strong> '+item.text+'</span>';
        ul.appendChild(li);
    });
}

function setBadge(score) {
    var bs=document.getElementById('yseoBadgeSEO');
    if (!bs) return;
    if (score>=70)      { bs.className='yseo-badge yseo-badge-green';  bs.textContent='SEO: '+score+'%'; }
    else if (score>=40) { bs.className='yseo-badge yseo-badge-orange'; bs.textContent='SEO: '+score+'%'; }
    else if (score>0)   { bs.className='yseo-badge yseo-badge-red';    bs.textContent='SEO: '+score+'%'; }
    else                { bs.className='yseo-badge yseo-badge-grey';   bs.textContent='SEO'; }
}

var timer;
function debounce(){ clearTimeout(timer); timer=setTimeout(window.yseoRefresh,400); }
window.debounce=debounce;

['focus_keyphrase','featured_image'].forEach(function(id){
    var el=document.getElementById(id);
    if (el) el.addEventListener('input',debounce);
});
bindReal('meta_title',       'yseo_title_mirror');
bindReal('slug',             'yseo_slug_mirror');
bindReal('meta_description', 'yseo_desc_mirror');
var titleEl=document.getElementById('title');
if (titleEl) titleEl.addEventListener('input',debounce);

function yseoBindEditor(ed) {
    ed.on('change keyup', debounce);
    ed.on('init', function(){
        syncDown('meta_title',       'yseo_title_mirror');
        syncDown('slug',             'yseo_slug_mirror');
        syncDown('meta_description', 'yseo_desc_mirror');
        window.yseoRefresh();
        setTimeout(window.yseoRefresh,1500);
    });
}

var yseoPoll=setInterval(function(){
    if (typeof tinymce!=='undefined') {
        clearInterval(yseoPoll);
        var ed=tinymce.get('content');
        if (ed) yseoBindEditor(ed);
        else tinymce.on('AddEditor',function(e){ yseoBindEditor(e.editor); });
    }
},300);

document.addEventListener('DOMContentLoaded', function() {
    syncDown('meta_title',       'yseo_title_mirror');
    syncDown('slug',             'yseo_slug_mirror');
    syncDown('meta_description', 'yseo_desc_mirror');

    window.yseoRefresh();
    setTimeout(window.yseoRefresh, 800);
    setTimeout(window.yseoRefresh, 2000);
    setTimeout(window.yseoRefresh, 4000);

    var form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function() {
            if (typeof tinymce !== 'undefined') {
                var ed = tinymce.get('content');
                if (ed) ed.save();
            }
            window.yseoRefresh();
        });
    }
});

})();
</script>