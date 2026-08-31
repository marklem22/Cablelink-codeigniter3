<?php
$items = isset($items) ? $items : array();
$editing = isset($editing) ? $editing : null;
$adding = !empty($adding);
$editing_sections = isset($editing_sections) && is_array($editing_sections) ? $editing_sections : array();
$search = isset($search) ? $search : '';
$category_filter = isset($category_filter) ? $category_filter : '';
$status_filter = isset($status_filter) ? $status_filter : '';
$categories = array('bank' => 'Bank', 'payment-center' => 'Payment Center', 'e-wallet' => 'E-Wallet', 'other' => 'Other');
$enabled_instruction_count = count($editing_sections);
$logo_url = $editing && !empty($editing->logo) ? base_url('assets/modern/' . ltrim($editing->logo, '/')) : '';
$can_reorder = $search === '' && $category_filter === '' && $status_filter === '' && count($items) === (int) $pagination['total'];
?>

<style>
.payment-admin-view{display:grid;gap:18px}
.payment-admin-view .ma-panel{overflow:visible}
.pfe-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(155px,1fr));gap:16px}
.pfe-card{position:relative;display:flex;flex-direction:column;min-width:0;border:1px solid #dce7f3;border-radius:15px;background:#fff;box-shadow:0 7px 24px rgba(28,55,90,.055);overflow:hidden;transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease}
.pfe-card:hover{transform:translateY(-2px);box-shadow:0 12px 30px rgba(28,55,90,.10);border-color:#b9d8f8}
.pfe-card[data-payment-partner-id]{cursor:grab}
.pfe-card.is-dragging{opacity:.28;transform:scale(.98)}
.pfe-card.is-drop-target{border-color:#0877e8;box-shadow:0 0 0 3px rgba(8,119,232,.14)}
.pfe-card.is-hidden{opacity:.68}
.pfe-card__main{cursor:grab}
.pfe-card__actions,.pfe-card__actions *{cursor:pointer}
.pfe-card__drag-ghost{position:fixed!important;top:-2000px!important;left:-2000px!important;margin:0!important;opacity:.96!important;transform:rotate(2deg) scale(.96)!important;box-shadow:0 20px 36px rgba(15,39,71,.28)!important;pointer-events:none!important}
.pfe-order-note{margin:.65rem 0 0;color:#64748b;font-size:.75rem;line-height:1.4}
.pfe-order-status{margin:.35rem 0 0;color:#167344;font-size:.75rem;font-weight:700;line-height:1.4}
.pfe-order-status.is-error{color:#c5221f}
.pfe-card__main{position:relative;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px;min-height:154px;padding:20px 14px 16px;color:#0d1b3e;text-align:center;text-decoration:none}
.pfe-card__logo{display:flex;align-items:center;justify-content:center;width:112px;height:58px;padding:7px;border-radius:11px;background:#f8fbff}
.pfe-card__logo img{display:block;max-width:100%;max-height:44px;object-fit:contain}
.pfe-card__logo-placeholder{font-size:12px;font-weight:800;color:#8aa0b8}
.pfe-card__name{display:block;max-width:100%;font-size:12px;line-height:1.28;font-weight:800;color:#071a3e}
.pfe-card__badge{position:absolute;top:9px;right:9px;padding:4px 7px;border-radius:999px;background:#eaf8ef;color:#167344;font-size:9px;font-weight:800;text-transform:uppercase;letter-spacing:.04em}
.pfe-card.is-hidden .pfe-card__badge{background:#eef2f6;color:#718096}
.pfe-card__actions{display:flex;align-items:center;justify-content:center;gap:6px;padding:9px;border-top:1px solid #edf2f7;background:#fbfdff}
.pfe-card__actions form{margin:0}
.pfe-card__actions .ma-btn{min-height:30px;padding:5px 9px;font-size:10px}
.pfe-empty{grid-column:1/-1;padding:40px 20px;border:1px dashed #cbd8e6;border-radius:15px;text-align:center;color:#6b7e95}

/* Wider visual editor drawer. */
.pfe-admin-drawer .ma-drawer-panel{width:min(1240px,calc(100vw - 34px));max-width:1240px}
.pfe-admin-drawer .ma-drawer-body{display:flex;min-height:0;padding:0;overflow:hidden;background:#eef4fa}
.pfe-admin-drawer .ma-drawer-head{border-bottom:1px solid #dce5ef}
.pfe-form{display:flex;flex:1 1 auto;min-height:0;margin:0}
.pfe-editor-layout{display:grid;flex:1 1 auto;grid-template-columns:minmax(0,1fr) 350px;min-height:0;overflow:hidden}
.pfe-preview-zone{min-height:0;padding:24px;overflow-y:auto;background:#eef4fa;overscroll-behavior:contain}
.pfe-preview-zone,.pfe-settings{scrollbar-width:none;-ms-overflow-style:none}
.pfe-preview-zone::-webkit-scrollbar,.pfe-settings::-webkit-scrollbar{display:none;width:0;height:0}
.pfe-preview-caption{max-width:650px;margin:0 auto 12px;font-size:11px;color:#718096;text-align:center}
.pfe-preview-card{width:min(650px,100%);margin:0 auto;padding:26px 30px 24px;border:1px solid #d8e5f1;border-radius:20px;background:#fff;box-shadow:0 16px 45px rgba(23,49,80,.13);color:#0d1b3e}
.pfe-preview-head{position:relative;text-align:center}
.pfe-preview-title{margin:0;font-size:28px;line-height:1.2;font-weight:800;color:#0d1b3e}
.pfe-preview-logo{position:relative;display:flex;align-items:center;justify-content:center;min-height:78px;margin:16px 0 15px;padding:8px}
.pfe-preview-logo-frame{display:flex;align-items:center;justify-content:center;box-sizing:border-box;width:110px;height:58px;padding:7px;overflow:hidden;border:1px dashed #bfd0e0;border-radius:10px;background:#f7fbff}
.pfe-preview-logo-frame img{display:block;width:100%;height:100%;max-width:100%;max-height:100%;object-fit:contain}
.pfe-preview-logo-placeholder{display:flex;align-items:center;justify-content:center;width:110px;height:58px;border:1px dashed #bfd0e0;border-radius:10px;background:#f7fbff;color:#8ba1b8;font-size:12px;font-weight:700}
.pfe-preview-logo-frame .pfe-preview-logo-placeholder{width:100%;height:100%;border:0;background:transparent}
.pfe-preview-logo-placeholder[hidden],.pfe-preview-logo-frame img[hidden]{display:none!important}
.pfe-preview-divider{height:1px;background:#cfe5fb;margin:0 0 7px}
.pfe-instruction-section{position:relative;padding:20px 0 21px;border-bottom:1px solid #cfe5fb}
.pfe-instruction-section[hidden]{display:none!important}
.pfe-instruction-section.is-active:before{content:"";position:absolute;inset:8px -12px;border:2px solid rgba(0,122,254,.30);border-radius:11px;pointer-events:none}
.pfe-instruction-head{position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;gap:12px;margin:0 0 11px}
.pfe-instruction-title-field{display:block;flex:1 1 auto;min-width:0}
.pfe-instruction-title-input{display:block;box-sizing:border-box;width:100%;margin:0;padding:2px 0;border:0;border-bottom:1px solid transparent;outline:0;background:transparent;color:#007afe;font:800 14px/1.35 inherit}
.pfe-instruction-title-input::placeholder{color:#8eabc7;opacity:1}
.pfe-instruction-title-input:focus{border-bottom-color:#007afe;box-shadow:0 2px 0 rgba(0,122,254,.12)}
.pfe-instruction-remove{flex:0 0 auto;padding:5px 8px;border:1px solid #ffc4c4;border-radius:7px;background:#fff7f7;color:#c5221f;font-size:10px;font-weight:800;cursor:pointer}
.pfe-instruction-remove:hover{border-color:#ef8181;background:#fff0f0}
.pfe-instruction-remove:focus-visible{outline:3px solid rgba(197,34,31,.16);outline-offset:2px}
.pfe-rich{position:relative;z-index:1;min-height:42px;outline:none;color:#61748f;font-size:13px;line-height:1.65}
.pfe-rich:focus{color:#364a66}
.pfe-rich.is-invalid{padding:8px;border:1px solid #e44d4d;border-radius:8px;background:#fff7f7}
.pfe-rich:empty:before{content:attr(data-placeholder);color:#91a3b8;pointer-events:none}
.pfe-rich p{margin:0 0 12px}
.pfe-rich p:last-child{margin-bottom:0}
.pfe-rich h3,.pfe-rich h4{margin:0 0 8px;color:#0d1b3e;font-size:14px;font-weight:800}
.pfe-rich ul,.pfe-rich ol{display:block!important;margin:8px 0 12px!important;padding-left:22px!important;list-style-position:outside!important}
.pfe-rich ul{list-style-type:disc!important}
.pfe-rich ol{list-style-type:decimal!important}
.pfe-rich ol.payment-instructions__list--lettered{list-style-type:upper-alpha!important}
.pfe-rich li{display:list-item!important;margin:0 0 7px!important;padding-left:2px!important}
.pfe-rich a{color:#007afe;font-weight:700;text-decoration:underline;text-underline-offset:2px}
.pfe-instruction-add-row{display:flex;flex-direction:column;align-items:center;gap:10px;padding:24px 0 2px}
.pfe-instruction-add{padding:10px 16px;border:1px dashed #8eb9d9;border-radius:10px;background:#f7fbff;color:#0b6fb8;font-size:12px;font-weight:900;cursor:pointer}
.pfe-instruction-add:hover:not(:disabled){background:#edf7ff}
.pfe-instruction-add:disabled{border-style:solid;border-color:#d6e1eb;background:#f5f7f9;color:#8a9aab;cursor:not-allowed}
.pfe-instruction-add-menu{display:flex;align-items:end;gap:10px;width:100%;padding:12px;border:1px solid #d9e7f4;border-radius:11px;background:#f8fbfe}
.pfe-instruction-add-menu[hidden]{display:none!important}
.pfe-instruction-add-field{display:grid;flex:1 1 auto;gap:5px;min-width:0;color:#526780;font-size:11px;font-weight:800}
.pfe-instruction-add-field input{box-sizing:border-box;width:100%;min-height:38px;padding:8px 10px;border:1px dashed #a9c9e9;border-radius:9px;background:#fff;color:#0d1b3e;font:600 12px/1.3 inherit}
.pfe-instruction-add-field input:focus{border-style:solid;border-color:#0878ef;outline:3px solid rgba(8,120,239,.12)}
.pfe-instruction-add-submit{flex:0 0 auto;min-height:38px;padding:8px 12px;border:1px solid #0878ef;border-radius:9px;background:#0878ef;color:#fff;font-size:11px;font-weight:800;cursor:pointer}
.pfe-instruction-add-submit:hover{background:#0669cf}
@media(max-width:520px){.pfe-instruction-add-menu{align-items:stretch;flex-direction:column}.pfe-instruction-add-submit{width:100%}}

.pfe-settings{display:flex;flex-direction:column;min-height:0;overflow-y:auto;border-left:1px solid #dce5ef;background:#fff;min-width:0;overscroll-behavior:contain}
.pfe-settings-card--format-top{margin:18px 18px 0}
.pfe-settings-card--facility{margin:16px 18px 0}
.pfe-settings-scroll{display:grid;flex:0 0 auto;gap:16px;padding:18px;overflow:visible}
.pfe-settings-card{display:grid;gap:12px;padding:15px;border:1px solid #dbe5ef;border-radius:13px;background:#fff}
.pfe-settings-card h3{margin:0;color:#162943;font-size:14px;font-weight:800}
.pfe-settings-card>p{margin:-5px 0 0;color:#73869d;font-size:11px;line-height:1.5}
.pfe-field{display:grid;gap:5px;color:#43566e;font-size:11px;font-weight:700}
.pfe-field input,.pfe-field select{width:100%;min-height:38px;padding:8px 10px;border:1px solid #cbd8e6;border-radius:8px;background:#fff;color:#30465f;font:inherit;font-size:12px;font-weight:500}
.pfe-field small{font-weight:500;color:#8293a7;line-height:1.35}
.pfe-inline-fields{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.pfe-visible{display:flex;align-items:center;gap:8px;color:#30465f;font-size:12px;font-weight:800}
.pfe-visible input{width:17px;height:17px;accent-color:#0878ef}
.pfe-formatbar{display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.pfe-formatbar-label{flex:0 0 100%;color:#5e7188;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.04em}
.pfe-formatbar button{flex:0 0 auto!important;width:auto!important;min-width:34px;height:34px;padding:0 9px;border:1px solid #d1dce8;border-radius:8px;background:#fff;color:#344b65;font-size:11px;font-weight:800;cursor:pointer}
.pfe-formatbar button:hover:not(:disabled){background:#edf6ff;border-color:#b9d8f8}
.pfe-formatbar button:disabled{opacity:.38;cursor:not-allowed}
.pfe-format-separator{flex:0 0 1px;width:1px;height:22px;background:#dde5ee;margin:0 1px}
.pfe-settings-actions{display:flex;flex:0 0 auto;align-items:center;justify-content:flex-end;gap:8px;padding:14px 18px;border-top:1px solid #dce5ef;background:#fff}
.pfe-settings-actions .ma-btn{white-space:nowrap}

@media(max-width:1050px){
  .pfe-admin-drawer .ma-drawer-body{display:block;overflow-y:auto}
  .pfe-form{display:block}
  .pfe-editor-layout{display:grid;overflow:visible;grid-template-columns:1fr}
  .pfe-preview-zone{display:block;overflow:visible}
  .pfe-settings{overflow:visible;border-left:0;border-top:1px solid #dce5ef}
  .pfe-settings-scroll{grid-template-columns:repeat(2,minmax(0,1fr));align-items:start}
  .pfe-settings-card--format{grid-column:1/-1}
}
@media(max-width:760px){
  .pfe-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
  .pfe-card__main{min-height:135px;padding:15px 8px}
  .pfe-card__logo{width:95px;height:52px}
  .pfe-admin-drawer .ma-drawer-panel{width:100vw;max-width:none;height:100vh;max-height:none;border-radius:0}
  .pfe-preview-zone{padding:14px 10px}
  .pfe-preview-card{padding:22px 18px;border-radius:16px}
  .pfe-preview-title{font-size:23px}
  .pfe-settings-scroll{grid-template-columns:1fr;padding:13px}
  .pfe-settings-card--format{grid-column:auto}
  .pfe-inline-fields{grid-template-columns:1fr}
}
@media(max-width:430px){.pfe-grid{grid-template-columns:1fr 1fr}.pfe-card__actions{flex-wrap:wrap}.pfe-preview-card{padding-left:15px;padding-right:15px}}
</style>

<div class="payment-admin-view">
<section class="ma-panel">
  <div class="ma-panel-head">
    <div><p class="ma-kicker">Payment Facilities CMS</p><h2>Payment facilities</h2><p class="ma-panel-description">The cards below mirror the public Payment Facilities page. Select a card to visually edit its instructions.</p><?php if ($can_reorder): ?><p class="pfe-order-note">Drag a card to set the order shown on the public website.</p><p class="pfe-order-status" id="payment-facility-order-status" aria-live="polite"></p><?php endif; ?></div>
    <span class="ma-count"><?php echo (int) $pagination['total']; ?> facilities</span>
  </div>
  <form class="ma-toolbar" method="get" action="<?php echo site_url('admin/payment-partners'); ?>">
    <label class="ma-toolbar-field"><span class="sr-only">Search facilities</span><input type="search" name="search" value="<?php echo html_escape($search); ?>" placeholder="Search payment facilities..."></label>
    <label class="ma-toolbar-field"><span class="sr-only">Filter category</span><select name="category"><option value="">All categories</option><?php foreach ($categories as $value => $label): ?><option value="<?php echo $value; ?>"<?php echo $category_filter === $value ? ' selected' : ''; ?>><?php echo $label; ?></option><?php endforeach; ?></select></label>
    <label class="ma-toolbar-field"><span class="sr-only">Filter status</span><select name="status"><option value="">All statuses</option><option value="live"<?php echo $status_filter === 'live' ? ' selected' : ''; ?>>Visible</option><option value="hidden"<?php echo $status_filter === 'hidden' ? ' selected' : ''; ?>>Hidden</option></select></label>
    <?php if ($search !== '' || $category_filter !== '' || $status_filter !== ''): ?><div class="ma-toolbar-actions"><a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/payment-partners'); ?>">Clear</a></div><?php endif; ?>
  </form>

  <div class="pfe-grid"<?php echo $can_reorder ? ' data-payment-facility-sortable data-reorder-url="' . html_escape(site_url('admin/payment-partners/reorder')) . '"' : ''; ?>>
    <?php if (!$items): ?>
      <div class="pfe-empty">No payment facilities match this view.</div>
    <?php else: foreach ($items as $item): ?>
      <?php $item_logo_url = !empty($item->logo) ? base_url('assets/modern/' . ltrim($item->logo, '/')) : ''; ?>
      <article class="pfe-card<?php echo (int) $item->display === 1 ? '' : ' is-hidden'; ?>" data-payment-partner-id="<?php echo (int) $item->ID; ?>"<?php echo $can_reorder ? ' draggable="true"' : ''; ?>>
        <a class="pfe-card__main" draggable="false" href="<?php echo site_url('admin/payment-partners') . '?edit=' . (int) $item->ID; ?>" aria-label="Edit <?php echo html_escape($item->name); ?> payment instructions">
          <span class="pfe-card__badge"><?php echo (int) $item->display === 1 ? 'Visible' : 'Hidden'; ?></span>
          <span class="pfe-card__logo"><?php if ($item_logo_url !== ''): ?><img src="<?php echo html_escape($item_logo_url); ?>" alt="<?php echo html_escape($item->name); ?>"><?php else: ?><span class="pfe-card__logo-placeholder">No logo</span><?php endif; ?></span>
          <span class="pfe-card__name"><?php echo html_escape($item->name); ?></span>
        </a>
        <div class="pfe-card__actions">
          <a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/payment-partners') . '?edit=' . (int) $item->ID; ?>">Edit</a>
          <form method="post" action="<?php echo site_url('admin/payment-partners/toggle/' . (int) $item->ID); ?>"><button class="ma-btn ma-btn-small" type="submit"><?php echo (int) $item->display === 1 ? 'Hide' : 'Show'; ?></button></form>
          <form method="post" data-confirm="Delete this payment facility?" action="<?php echo site_url('admin/payment-partners/delete/' . (int) $item->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-danger" type="submit">Delete</button></form>
        </div>
      </article>
    <?php endforeach; endif; ?>
  </div>
  <?php $this->load->view('modern_admin/partials/pagination', array('pagination' => $pagination)); ?>
</section>
</div>

<?php $this->load->view('modern_admin/partials/drawer_start', array(
  'drawer_id' => 'payment-partner-editor',
  'drawer_kicker' => 'Payment facility visual editor',
  'drawer_title' => $editing ? 'Edit ' . $editing->name : 'Add payment facility',
  'drawer_class' => 'pfe-admin-drawer',
  'drawer_open' => (bool) $editing || $adding,
)); ?>
<?php echo form_open_multipart('admin/payment-partners/save', array('class' => 'pfe-form', 'id' => 'payment-facility-editor-form')); ?>
<input type="hidden" name="id" value="<?php echo $editing ? (int) $editing->ID : 0; ?>">
<div class="pfe-editor-layout">
  <div class="pfe-preview-zone">
    <p class="pfe-preview-caption">Add or remove payment types below, then edit their instruction text directly in the preview.</p>
    <article class="pfe-preview-card" aria-label="Payment instructions preview">
      <div class="pfe-preview-head">
        <h2 class="pfe-preview-title">Payment instructions</h2>
        <div class="pfe-preview-logo">
          <span class="pfe-preview-logo-frame">
            <img id="pfe-logo-preview"<?php echo $logo_url !== '' ? ' src="' . html_escape($logo_url) . '"' : ''; ?> alt="<?php echo html_escape($editing ? $editing->name : 'Payment facility'); ?>"<?php echo $logo_url === '' ? ' hidden' : ''; ?>>
            <span class="pfe-preview-logo-placeholder" id="pfe-logo-placeholder" aria-hidden="true"<?php echo $logo_url !== '' ? ' hidden' : ''; ?>></span>
          </span>
        </div>
      </div>
      <div class="pfe-preview-divider"></div>

      <?php foreach ($editing_sections as $type => $section):
        $type = isset($section['type']) ? (string) $section['type'] : (string) $type;
        $content = isset($section['content']) ? (string) $section['content'] : '';
        $section_title = isset($section['title']) ? trim((string) $section['title']) : '';
      ?>
      <section class="pfe-instruction-section" data-payment-section="<?php echo html_escape($type); ?>">
        <input type="hidden" name="payment_sections[<?php echo html_escape($type); ?>][type]" value="<?php echo html_escape($type); ?>">
        <div class="pfe-instruction-head">
          <label class="pfe-instruction-title-field">
            <span class="sr-only">Instruction heading</span>
            <input class="pfe-instruction-title-input" type="text" name="payment_sections[<?php echo html_escape($type); ?>][title]" value="<?php echo html_escape($section_title); ?>" maxlength="100" placeholder="e.g. Over-the-Counter" required>
          </label>
          <button class="pfe-instruction-remove" type="button" data-payment-instruction-remove="<?php echo html_escape($type); ?>"<?php echo $enabled_instruction_count <= 1 ? ' hidden' : ''; ?>>Remove instruction</button>
        </div>
        <div class="pfe-rich" contenteditable="true" spellcheck="true" data-payment-rich="<?php echo html_escape($type); ?>" data-placeholder="Enter payment instructions here."><?php echo $content; ?></div>
        <textarea name="payment_sections[<?php echo html_escape($type); ?>][content]" data-payment-source="<?php echo html_escape($type); ?>" hidden><?php echo html_escape($content); ?></textarea>
      </section>
      <?php endforeach; ?>
      <div class="pfe-instruction-add-row">
        <button class="pfe-instruction-add" type="button" id="pfe-add-instruction" aria-expanded="false" aria-controls="pfe-add-instruction-menu">+ Add instruction</button>
        <div class="pfe-instruction-add-menu" id="pfe-add-instruction-menu" aria-label="Add an instruction" hidden>
          <label class="pfe-instruction-add-field" for="pfe-add-instruction-title">
            Instruction heading
            <input type="text" id="pfe-add-instruction-title" maxlength="100" placeholder="e.g. Over-the-Counter">
          </label>
          <button class="pfe-instruction-add-submit" type="button" id="pfe-add-instruction-submit">+ Add instruction</button>
        </div>
      </div>
    </article>
  </div>

  <aside class="pfe-settings" aria-label="Payment facility editor controls">
      <section class="pfe-settings-card pfe-settings-card--format pfe-settings-card--format-top">
        <h3>Text formatting</h3>
        <p id="pfe-active-editor-note">Select instruction text in the preview to format it.</p>
        <div class="pfe-formatbar" id="pfe-formatbar" aria-label="Payment instruction text formatting">
          <span class="pfe-formatbar-label">Formatting</span>
          <button type="button" data-format="undo" title="Undo">↶</button>
          <button type="button" data-format="redo" title="Redo">↷</button>
          <span class="pfe-format-separator"></span>
          <button type="button" data-format="bold" title="Bold"><strong>B</strong></button>
          <button type="button" data-format="italic" title="Italic"><em>I</em></button>
          <button type="button" data-format="underline" title="Underline"><u>U</u></button>
          <button type="button" data-format="formatBlock" data-format-value="h3" title="Subheading">H3</button>
          <span class="pfe-format-separator"></span>
          <button type="button" data-format="insertUnorderedList" title="Bullet list">• List</button>
          <button type="button" data-format="insertOrderedList" title="Numbered list">1. List</button>
          <button type="button" data-format="letteredList" title="Lettered list">A. List</button>
          <button type="button" data-format="createLink" title="Add hyperlink">Link</button>
          <button type="button" data-format="unlink" title="Remove link from selected text">Unlink</button>
          <button type="button" data-format="removeFormat" title="Clear formatting">Clear</button>
        </div>
      </section>
      <section class="pfe-settings-card pfe-settings-card--facility">
        <h3>Facility details</h3>
        <p>These details control the card shown on the public Payment Facilities page.</p>
        <label class="pfe-field">Name<input type="text" id="pfe-name" name="name" required maxlength="150" value="<?php echo html_escape($editing ? $editing->name : ''); ?>" placeholder="BDO"></label>
        <label class="pfe-field">Slug<input type="text" id="pfe-slug" name="slug" required maxlength="150" value="<?php echo html_escape($editing ? $editing->slug : ''); ?>" placeholder="bdo"><small>Used internally for the payment modal ID.</small></label>
        <label class="pfe-field">Category<select name="category"><?php foreach ($categories as $value => $label): ?><option value="<?php echo $value; ?>"<?php echo $editing && $editing->category === $value ? ' selected' : ''; ?>><?php echo $label; ?></option><?php endforeach; ?></select></label>
        <label class="pfe-field">Logo path<input type="text" id="pfe-logo-path" name="logo" value="<?php echo html_escape($editing ? $editing->logo : ''); ?>" placeholder="remittance/bdo.png"><small>Keep the existing path or upload a replacement below.</small></label>
        <label class="pfe-field">Upload logo<input type="file" id="pfe-logo-file" name="logo_file" accept="image/*"></label>
      </section>
    <div class="pfe-settings-scroll">
      <section class="pfe-settings-card">
        <h3>Publishing</h3>
        <label class="pfe-visible"><input type="checkbox" name="display" value="1"<?php echo !$editing || (int) $editing->display === 1 ? ' checked' : ''; ?>> Show this facility on the public website</label>
        <p>Display order is managed internally and is no longer exposed in this editor.</p>
      </section>
    </div>
    <div class="pfe-settings-actions">
      <button class="ma-btn ma-btn-secondary" type="button" data-admin-drawer-close>Cancel</button>
      <a class="ma-btn ma-btn-secondary" href="<?php echo site_url('payment'); ?>#partners" target="_blank" rel="noopener">View page</a>
      <button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing ? 'Save changes' : 'Add facility'; ?></button>
    </div>
  </aside>
</div>
<?php echo form_close(); ?>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>

<script>
window.CablelinkAdminSetupPaymentFacilityEditor=function(root){
  'use strict';
  root=root&&root.querySelector?root:document;
  var form=root.querySelector('#payment-facility-editor-form');
  if(!form)return;
  if(form.getAttribute('data-payment-editor-ready')==='1')return;
  form.setAttribute('data-payment-editor-ready','1');
  var formatbar=form.querySelector('#pfe-formatbar');
  var activeNote=form.querySelector('#pfe-active-editor-note');
  var logoFile=form.querySelector('#pfe-logo-file');
  var logoChoose=form.querySelector('#pfe-logo-choose');
  var logoPreview=form.querySelector('#pfe-logo-preview');
  var logoPlaceholder=form.querySelector('#pfe-logo-placeholder');
  var nameInput=form.querySelector('#pfe-name');
  var slugInput=form.querySelector('#pfe-slug');
  var addInstructionButton=form.querySelector('#pfe-add-instruction');
  var addInstructionMenu=form.querySelector('#pfe-add-instruction-menu');
  var addInstructionTitle=form.querySelector('#pfe-add-instruction-title');
  var addInstructionSubmit=form.querySelector('#pfe-add-instruction-submit');
  var currentEditor=null,currentSection=null,slugTouched=!!(slugInput&&slugInput.value);
  var typeLabels={otc:'Over-the-Counter',online:'Online payment',atm:'ATM Payment'};

  function sourceFor(type){return form.querySelector('[data-payment-source="'+type+'"]');}
  function sectionFor(type){return form.querySelector('[data-payment-section="'+type+'"]');}
  function editorFor(type){return form.querySelector('[data-payment-rich="'+type+'"]');}
  function syncEditor(editor){
    if(!editor)return;
    var type=editor.getAttribute('data-payment-rich'),source=sourceFor(type);
    if(source)source.value=editor.innerHTML.trim();
  }
  function syncAll(){
    var editors=form.querySelectorAll('[data-payment-rich]');
    for(var i=0;i<editors.length;i++)syncEditor(editors[i]);
  }
  function setCurrent(editor){
    var old=form.querySelectorAll('.pfe-instruction-section.is-active');
    for(var i=0;i<old.length;i++)old[i].classList.remove('is-active');
    currentEditor=editor||null;
    currentSection=currentEditor?currentEditor.closest('[data-payment-section]'):null;
    if(currentSection)currentSection.classList.add('is-active');
    var buttons=formatbar?formatbar.querySelectorAll('[data-format]'):[];
    for(var j=0;j<buttons.length;j++)buttons[j].disabled=!currentEditor;
    if(activeNote){
      var type=currentEditor?currentEditor.getAttribute('data-payment-rich'):'';
      activeNote.textContent=currentEditor?'Editing '+(typeLabels[type]||'payment instructions')+'. Select text, then choose a formatting control.':'Select instruction text in the preview to format it.';
    }
  }

  var editors=form.querySelectorAll('[data-payment-rich]');
  for(var i=0;i<editors.length;i++){
    (function(editor){
      editor.addEventListener('focus',function(){setCurrent(editor);});
      editor.addEventListener('input',function(){editor.classList.remove('is-invalid');editor.removeAttribute('aria-invalid');syncEditor(editor);});
      editor.addEventListener('paste',function(){setTimeout(function(){syncEditor(editor);},0);});
    })(editors[i]);
  }
  setCurrent(null);

  if(formatbar)formatbar.addEventListener('mousedown',function(ev){
    var button=ev.target.closest('[data-format]');
    if(!button)return;
    ev.preventDefault();
    if(!currentEditor)return;
    currentEditor.focus();
    var command=button.getAttribute('data-format'),value=button.getAttribute('data-format-value');
    if(command==='createLink'){
      var url=window.prompt('Enter link URL (https://, mailto:, tel:, or a site path):','https://');
      if(!url)return;
      document.execCommand('createLink',false,url);
    }else if(command==='formatBlock'){
      document.execCommand(command,false,value||'p');
    }else if(command==='letteredList'){
      document.execCommand('insertOrderedList',false,null);
      var selection=window.getSelection(),node=selection&&selection.anchorNode?selection.anchorNode:null;
      var element=node&&node.nodeType===1?node:(node?node.parentElement:null);
      var list=element&&element.closest?element.closest('ol'):null;
      if(list)list.classList.add('payment-instructions__list--lettered');
    }else{
      document.execCommand(command,false,null);
      if(command==='insertOrderedList'){
        var s=window.getSelection(),n=s&&s.anchorNode?s.anchorNode:null;
        var e=n&&n.nodeType===1?n:(n?n.parentElement:null);
        var ol=e&&e.closest?e.closest('ol'):null;
        if(ol)ol.classList.remove('payment-instructions__list--lettered');
      }
    }
    syncEditor(currentEditor);
  });

  function enabledInstructionCount(){
    return form.querySelectorAll('[data-payment-section]').length;
  }
  function updateRemovalControls(){
    var canRemove=enabledInstructionCount()>1;
    var buttons=form.querySelectorAll('[data-payment-instruction-remove]');
    for(var i=0;i<buttons.length;i++){
      buttons[i].hidden=!canRemove;
    }
  }
  function updateAddInstructionControl(){
    if(!addInstructionButton)return;
    addInstructionButton.disabled=false;
    addInstructionButton.textContent='+ Add instruction';
  }
  function escapeHtml(value){return String(value||'').replace(/[&<>"']/g,function(character){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[character];});}
  function bindEditor(editor){
    editor.addEventListener('focus',function(){setCurrent(editor);});
    editor.addEventListener('input',function(){editor.classList.remove('is-invalid');editor.removeAttribute('aria-invalid');syncEditor(editor);});
    editor.addEventListener('paste',function(){setTimeout(function(){syncEditor(editor);},0);});
  }
  function bindRemoveButton(button){
    button.addEventListener('click',function(){
      var section=button.closest('[data-payment-section]');
      var titleInput=section?section.querySelector('.pfe-instruction-title-input'):null;
      var title=titleInput&&titleInput.value.trim()?titleInput.value.trim():'this instruction';
      if(enabledInstructionCount()<=1){updateRemovalControls();return;}
      var removeInstruction=function(){if(currentSection===section)setCurrent(null);if(section)section.remove();updateRemovalControls();};
      var options={title:'Remove instruction?',message:'Remove the '+title+' instruction? The deletion becomes permanent after you save.',confirmLabel:'Remove instruction',danger:true};
      if(window.CablelinkAdminConfirm){window.CablelinkAdminConfirm(options).then(function(approved){if(approved)removeInstruction();});}else if(window.confirm(options.message)){removeInstruction();}
    });
  }
  function createInstructionSection(type,title){
    var section=document.createElement('section');
    section.className='pfe-instruction-section';section.setAttribute('data-payment-section',type);
    var key=escapeHtml(type),label=escapeHtml(title);
    section.innerHTML='<input type="hidden" name="payment_sections['+key+'][type]" value="'+key+'">'
      +'<div class="pfe-instruction-head"><label class="pfe-instruction-title-field"><span class="sr-only">Instruction heading</span><input class="pfe-instruction-title-input" type="text" name="payment_sections['+key+'][title]" value="'+label+'" maxlength="100" placeholder="e.g. Over-the-Counter" required></label><button class="pfe-instruction-remove" type="button" data-payment-instruction-remove="'+key+'">Remove instruction</button></div>'
      +'<div class="pfe-rich" contenteditable="true" spellcheck="true" data-payment-rich="'+key+'" data-placeholder="Enter payment instructions here."></div><textarea name="payment_sections['+key+'][content]" data-payment-source="'+key+'" hidden></textarea>';
    return section;
  }
  function addInstruction(){
    var title=addInstructionTitle?addInstructionTitle.value.trim():'';
    if(!title){if(addInstructionTitle){addInstructionTitle.setCustomValidity('Enter an instruction heading.');addInstructionTitle.reportValidity();addInstructionTitle.focus();}return;}
    if(addInstructionTitle)addInstructionTitle.setCustomValidity('');
    var type='custom_'+Date.now().toString(36)+'_'+Math.floor(Math.random()*1000000).toString(36);
    var section=createInstructionSection(type,title),row=form.querySelector('.pfe-instruction-add-row');
    if(row&&row.parentNode)row.parentNode.insertBefore(section,row);
    var editor=section.querySelector('[data-payment-rich]');
    if(editor)bindEditor(editor);
    var removeButton=section.querySelector('[data-payment-instruction-remove]');
    if(removeButton)bindRemoveButton(removeButton);
    if(addInstructionTitle)addInstructionTitle.value='';
    if(addInstructionMenu)addInstructionMenu.hidden=true;
    if(addInstructionButton)addInstructionButton.setAttribute('aria-expanded','false');
    updateRemovalControls();
    if(editor)editor.focus({preventScroll:true});
  }
  if(addInstructionSubmit)addInstructionSubmit.addEventListener('click',addInstruction);
  if(addInstructionTitle)addInstructionTitle.addEventListener('keydown',function(event){
    if(event.key==='Enter'){event.preventDefault();addInstruction();}
  });
  if(addInstructionTitle)addInstructionTitle.addEventListener('input',function(){addInstructionTitle.setCustomValidity('');});
  if(addInstructionButton&&addInstructionMenu)addInstructionButton.addEventListener('click',function(){
    if(addInstructionButton.disabled)return;
    var opening=addInstructionMenu.hidden;
    addInstructionMenu.hidden=!opening;
    addInstructionButton.setAttribute('aria-expanded',opening?'true':'false');
    if(opening&&addInstructionTitle)addInstructionTitle.focus({preventScroll:true});
  });
  var removeButtons=form.querySelectorAll('[data-payment-instruction-remove]');
  for(var d=0;d<removeButtons.length;d++)bindRemoveButton(removeButtons[d]);
  updateAddInstructionControl();
  updateRemovalControls();

  if(logoChoose&&logoFile)logoChoose.addEventListener('click',function(){logoFile.click();});
  if(logoPreview)logoPreview.addEventListener('error',function(){
    logoPreview.hidden=true;
    if(logoPlaceholder)logoPlaceholder.hidden=false;
  });
  if(logoFile)logoFile.addEventListener('change',function(){
    if(!logoFile.files||!logoFile.files[0])return;
    var file=logoFile.files[0];
    if(!/^image\//i.test(file.type)){window.alert('Please choose an image file.');logoFile.value='';return;}
    var url=URL.createObjectURL(file);
    if(logoPreview){logoPreview.src=url;logoPreview.hidden=false;}
    if(logoPlaceholder)logoPlaceholder.hidden=true;
  });

  function slugify(value){return (value||'').toLowerCase().trim().replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'').slice(0,150);}
  if(slugInput)slugInput.addEventListener('input',function(){slugTouched=true;});
  if(nameInput&&slugInput)nameInput.addEventListener('input',function(){if(!slugTouched||slugInput.value.trim()==='')slugInput.value=slugify(nameInput.value);});

  form.addEventListener('submit',function(event){
    syncAll();
    var editors=form.querySelectorAll('[data-payment-rich]');
    for(var i=0;i<editors.length;i++){
      var editor=editors[i],text=(editor.textContent||'').replace(/\u00a0/g,' ').trim();
      editor.classList.toggle('is-invalid',text==='');
      editor.setAttribute('aria-invalid',text===''?'true':'false');
      if(text===''){
        event.preventDefault();
        setCurrent(editor);
        editor.focus({preventScroll:true});
        window.alert('Enter instruction text before saving.');
        return;
      }
    }
  });
};
window.CablelinkAdminSetupPaymentFacilityEditor(document);
</script>
<script>
(function(){
  'use strict';
  var grid=document.querySelector('[data-payment-facility-sortable]');
  if(!grid)return;
  var status=document.getElementById('payment-facility-order-status');
  var dragged=null,changed=false,justDragged=false;

  function cards(){return Array.prototype.slice.call(grid.querySelectorAll('.pfe-card[data-payment-partner-id]'));}
  function setStatus(message,isError){
    if(!status)return;
    status.textContent=message||'';
    status.classList.toggle('is-error',!!isError);
  }
  function clearDropTargets(){cards().forEach(function(card){card.classList.remove('is-drop-target');});}
  function saveOrder(){
    var body=new URLSearchParams();
    cards().forEach(function(card){body.append('order[]',card.getAttribute('data-payment-partner-id'));});
    setStatus('Saving order…');
    fetch(grid.getAttribute('data-reorder-url'),{
      method:'POST',credentials:'same-origin',
      headers:{'Content-Type':'application/x-www-form-urlencoded; charset=UTF-8','Accept':'application/json'},
      body:body.toString()
    }).then(function(response){
      if(!response.ok)throw new Error('Request failed');
      return response.json();
    }).then(function(result){
      if(!result||!result.success)throw new Error(result&&result.message?result.message:'Unable to save order.');
      setStatus(result.message||'Payment facility order saved.');
    }).catch(function(error){
      setStatus(error&&error.message?error.message:'Unable to save order. Refresh and try again.',true);
      window.setTimeout(function(){window.location.reload();},1400);
    });
  }

  grid.addEventListener('dragstart',function(event){
    if(event.target.closest('.pfe-card__actions')){event.preventDefault();return;}
    var card=event.target.closest('.pfe-card[data-payment-partner-id]');
    if(!card){event.preventDefault();return;}
    dragged=card;changed=false;
    card.classList.add('is-dragging');
    var ghost=card.cloneNode(true),bounds=card.getBoundingClientRect();
    ghost.classList.remove('is-dragging','is-drop-target');
    ghost.classList.add('pfe-card__drag-ghost');
    ghost.style.width=bounds.width+'px';
    document.body.appendChild(ghost);
    event.dataTransfer.effectAllowed='move';
    event.dataTransfer.setData('text/plain',card.getAttribute('data-payment-partner-id'));
    event.dataTransfer.setDragImage(ghost,bounds.width/2,Math.min(42,bounds.height/2));
    window.setTimeout(function(){if(ghost.parentNode)ghost.parentNode.removeChild(ghost);},0);
  });
  grid.addEventListener('dragover',function(event){
    if(!dragged)return;
    var target=event.target.closest('.pfe-card[data-payment-partner-id]');
    if(!target||target===dragged)return;
    event.preventDefault();
    clearDropTargets();target.classList.add('is-drop-target');
    var bounds=target.getBoundingClientRect();
    var before=event.clientY<bounds.top+bounds.height/2 || (Math.abs(event.clientY-(bounds.top+bounds.height/2))<8&&event.clientX<bounds.left+bounds.width/2);
    if(before)grid.insertBefore(dragged,target);else grid.insertBefore(dragged,target.nextSibling);
    changed=true;
  });
  grid.addEventListener('drop',function(event){if(dragged)event.preventDefault();});
  grid.addEventListener('dragend',function(){
    if(!dragged)return;
    dragged.classList.remove('is-dragging');clearDropTargets();dragged=null;
    if(!changed)return;
    justDragged=true;window.setTimeout(function(){justDragged=false;},250);
    saveOrder();
  });
  grid.addEventListener('click',function(event){
    if(!justDragged)return;
    var link=event.target.closest('.pfe-card__main');
    if(link){event.preventDefault();event.stopPropagation();}
  },true);
}());
</script>
