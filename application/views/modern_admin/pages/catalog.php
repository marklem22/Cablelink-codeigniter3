<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$packages = isset($packages) ? $packages : array();
$package_editing = isset($package_editing) ? $package_editing : null;
$package_tiers = isset($package_tiers) ? $package_tiers : array();
$package_duplicating = !empty($package_duplicating);
$new_plan_type = isset($new_plan_type) ? $new_plan_type : '';
$plan_template = isset($plan_template) ? $plan_template : '';
$bundle_templates = array(
  'super-iblaze' => array('label' => 'Supercharged I-Blaze', 'family' => 'supercharged', 'technology' => 'iblaze'),
  'super-fiberlink' => array('label' => 'Supercharged FiberLink', 'family' => 'supercharged', 'technology' => 'fiberlink'),
  'turbo-iblaze' => array('label' => 'Turbocharged I-Blaze', 'family' => 'turbocharged', 'technology' => 'iblaze'),
  'turbo-fiberlink' => array('label' => 'Turbocharged FiberLink', 'family' => 'turbocharged', 'technology' => 'fiberlink'),
);
$selected_template = isset($bundle_templates[$plan_template]) ? $bundle_templates[$plan_template] : null;
$package_is_new = !$package_editing || $package_duplicating || $new_plan_type !== '';
$is_cable_editor = $new_plan_type === 'cabletv' || ($package_editing && isset($package_editing->service_type) && $package_editing->service_type === 'cabletv');
$editor_service_type = $is_cable_editor ? 'cabletv' : ($package_editing && isset($package_editing->service_type) ? $package_editing->service_type : 'bundle');
$editor_family = $selected_template ? $selected_template['family'] : ($package_editing && isset($package_editing->plan_family) ? $package_editing->plan_family : '');
$editor_technology = $selected_template ? $selected_template['technology'] : ($package_editing && isset($package_editing->technology) ? $package_editing->technology : '');
$package_editor_title = $package_duplicating ? 'Duplicate plan' : ($package_editing ? 'Edit plan' : ($is_cable_editor ? 'Add Cable TV plan' : 'Add bundled Internet plan'));
$package_search = isset($package_search) ? $package_search : '';
$service_type_filter = isset($service_type_filter) ? $service_type_filter : '';
$status_filter = isset($status_filter) ? $status_filter : '';
$plan_dashboard_counts = isset($plan_dashboard_counts) ? $plan_dashboard_counts : array('all' => count($packages), 'bundle' => 0, 'cabletv' => 0, 'hidden' => 0);
?>
<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: packages</p><h2>Plan catalog</h2></div><span class="ma-count"><?php echo (int)$package_pagination['total']; ?> records</span></div>
  <div class="ma-plan-dashboard" aria-label="Plan catalog summary">
    <a class="ma-plan-dashboard-card<?php echo $service_type_filter === '' ? ' is-active' : ''; ?>" href="<?php echo site_url('admin/catalog'); ?>"><span>All plans</span><strong><?php echo (int)$plan_dashboard_counts['all']; ?></strong><small>Every published and draft offer</small></a>
    <a class="ma-plan-dashboard-card is-bundle<?php echo $service_type_filter === 'bundle' ? ' is-active' : ''; ?>" href="<?php echo site_url('admin/catalog') . '?service_type=bundle'; ?>"><span>Internet &amp; bundles</span><strong><?php echo (int)$plan_dashboard_counts['bundle']; ?></strong><small>Packages with speed and price tiers</small></a>
    <a class="ma-plan-dashboard-card is-cable<?php echo $service_type_filter === 'cabletv' ? ' is-active' : ''; ?>" href="<?php echo site_url('admin/catalog') . '?service_type=cabletv'; ?>"><span>Cable TV plans</span><strong><?php echo (int)$plan_dashboard_counts['cabletv']; ?></strong><small>Individual channel packages</small></a>
    <a class="ma-plan-dashboard-card is-muted<?php echo $status_filter === 'hidden' ? ' is-active' : ''; ?>" href="<?php echo site_url('admin/catalog') . '?status=hidden'; ?>"><span>Drafts / hidden</span><strong><?php echo (int)$plan_dashboard_counts['hidden']; ?></strong><small>Not visible on the website</small></a>
  </div>
  <nav class="ma-plan-dashboard-tabs" aria-label="Filter plan type"><a class="<?php echo $service_type_filter === '' ? 'is-active' : ''; ?>" href="<?php echo site_url('admin/catalog'); ?>">All plans</a><a class="<?php echo $service_type_filter === 'bundle' ? 'is-active' : ''; ?>" href="<?php echo site_url('admin/catalog') . '?service_type=bundle'; ?>">Internet &amp; bundles</a><a class="<?php echo $service_type_filter === 'cabletv' ? 'is-active' : ''; ?>" href="<?php echo site_url('admin/catalog') . '?service_type=cabletv'; ?>">Cable TV</a></nav>
  <form class="ma-toolbar" method="get" action="<?php echo site_url('admin/catalog'); ?>"><label class="ma-toolbar-field"><span class="sr-only">Search plans</span><input type="search" name="search" value="<?php echo html_escape($package_search); ?>" placeholder="Search plans, families, or technology..."></label><label class="ma-toolbar-field"><span class="sr-only">Filter service type</span><select name="service_type"><option value="">All service types</option><option value="cabletv"<?php echo $service_type_filter === 'cabletv' ? ' selected' : ''; ?>>Cable TV</option><option value="bundle"<?php echo $service_type_filter === 'bundle' ? ' selected' : ''; ?>>Bundle</option><option value="internet"<?php echo $service_type_filter === 'internet' ? ' selected' : ''; ?>>Internet</option></select></label><label class="ma-toolbar-field"><span class="sr-only">Filter status</span><select name="status"><option value="">All statuses</option><option value="live"<?php echo $status_filter === 'live' ? ' selected' : ''; ?>>Live</option><option value="hidden"<?php echo $status_filter === 'hidden' ? ' selected' : ''; ?>>Hidden</option></select></label><?php if ($package_search !== '' || $service_type_filter !== '' || $status_filter !== ''): ?><div class="ma-toolbar-actions"><a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/catalog'); ?>">Clear</a></div><?php endif; ?></form>
  <div class="ma-table-wrap"><table class="ma-table"><thead><tr><th>Plan</th><th>Family / Tech</th><th>Speed</th><th>Price</th><th>TV Package</th><th>Status</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($packages as $item): ?><tr><td><strong><?php echo html_escape(isset($item->display_name) && trim((string)$item->display_name) !== '' ? $item->display_name : $item->package_name); ?></strong><small class="ma-table-sub"><?php echo html_escape($item->package_name); ?> &middot; <?php echo html_escape(isset($item->service_type) && $item->service_type !== '' ? $item->service_type : 'unspecified'); ?></small></td><td><?php echo isset($item->plan_family) && trim((string)$item->plan_family) !== '' ? html_escape($item->plan_family) : '&mdash;'; ?><small class="ma-table-sub"><?php echo html_escape(isset($item->technology) ? $item->technology : ''); ?></small></td><td><?php echo isset($item->speed_mbps) && $item->speed_mbps !== null ? (int)$item->speed_mbps . ' Mbps' : '&mdash;'; ?></td><td><?php echo isset($item->monthly_price) && $item->monthly_price !== null ? '&#8369;' . number_format((float)$item->monthly_price, 2) : '&mdash;'; ?></td><td><?php echo isset($item->tv_package) && trim((string)$item->tv_package) !== '' ? html_escape($item->tv_package) : '&mdash;'; ?></td><td><?php if (isset($item->display)): ?><span class="ma-status <?php echo (int)$item->display === 1 ? 'on' : 'off'; ?>"><?php echo (int)$item->display === 1 ? 'Live' : 'Hidden'; ?></span><?php else: ?><span class="ma-status off">Legacy</span><?php endif; ?></td><td><div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/catalog') . '?edit_package=' . (int)$item->ID; ?>">Edit</a><a class="ma-btn ma-btn-small ma-btn-secondary" href="<?php echo site_url('admin/catalog') . '?edit_package=' . (int)$item->ID . '&duplicate=1'; ?>">Duplicate</a></div></td></tr><?php endforeach; ?>
    <?php if (!$packages): ?><tr><td colspan="7" class="ma-empty">No plans match this view.</td></tr><?php endif; ?>
  </tbody></table></div>
  <?php $this->load->view('modern_admin/partials/pagination', array('pagination' => $package_pagination)); ?>
  <div class="ma-note ma-note-top"><span class="ma-note-icon"><?php echo ma_icon('database', 'h-4 w-4'); ?></span><span>The optional modern plan fields use the existing <code>packages</code> table; legacy package records remain supported.</span></div>
</section>

<?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'plan-type-picker', 'drawer_kicker' => 'Plan builder', 'drawer_title' => 'What are you adding?', 'drawer_class' => 'ma-modal-plan-type-picker')); ?>
<div class="ma-plan-type-picker">
  <a class="ma-plan-type-choice is-bundle" href="<?php echo site_url('admin/catalog?add_plan=bundle'); ?>"><strong>Bundled Internet</strong><span>Internet with a Cable TV package</span><small>Choose Supercharged or Turbocharged, then I-Blaze or FiberLink.</small></a>
  <a class="ma-plan-type-choice is-cable" href="<?php echo site_url('admin/catalog?add_plan=cabletv'); ?>"><strong>Cable TV</strong><span>Cable plan only</span><small>Open the Cable Plan Editor with price or inquiry options.</small></a>
</div>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>

<?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'bundle-template-picker', 'drawer_kicker' => 'Bundled Internet', 'drawer_title' => 'Choose a package type', 'drawer_class' => 'ma-modal-plan-type-picker', 'drawer_open' => $new_plan_type === 'bundle' && !$selected_template)); ?>
<div class="ma-plan-type-picker ma-bundle-template-picker">
  <?php foreach ($bundle_templates as $template_key => $template): ?><a class="ma-plan-type-choice is-bundle" href="<?php echo site_url('admin/catalog?add_plan=bundle&plan_template=' . rawurlencode($template_key)); ?>"><strong><?php echo html_escape($template['label']); ?></strong><span><?php echo $template['technology'] === 'fiberlink' ? 'FiberLink / FTTH' : 'I-Blaze / DOCSIS'; ?></span><small><?php echo $template['family'] === 'supercharged' ? 'Includes Basic Plus Cable Package.' : 'Includes Basic Lite Cable Package.'; ?></small></a><?php endforeach; ?>
</div>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>

<?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'package-editor', 'drawer_kicker' => 'Plan builder', 'drawer_title' => $package_editor_title, 'drawer_class' => 'ma-modal-plan-editor', 'drawer_open' => (bool)$package_editing || $is_cable_editor || (bool)$selected_template)); ?>
<form class="ma-form" method="post" action="<?php echo site_url('admin/catalog/packages/save'); ?>">
  <input type="hidden" name="id" value="<?php echo $package_is_new ? 0 : (int)$package_editing->ID; ?>">
  <input type="hidden" name="service_type" value="<?php echo html_escape($editor_service_type); ?>">
  <input type="hidden" name="plan_family" value="<?php echo html_escape($editor_family); ?>">
  <input type="hidden" name="technology" value="<?php echo html_escape($editor_technology); ?>">
  <div class="ma-plan-editor-layout" data-plan-editor-preview data-plan-template-default="<?php echo html_escape($selected_template ? $plan_template : ''); ?>" data-plan-badge="<?php echo $package_editing && isset($package_editing->badge) ? html_escape($package_editing->badge) : ''; ?>">
    <div class="ma-plan-editor-controls">
  <div class="ma-editor-tabs" data-admin-tabs>
    <div class="ma-career-tablist ma-editor-tablist" role="tablist" aria-label="Plan editor sections">
      <button class="ma-career-tab is-active" type="button" role="tab" aria-selected="true" aria-controls="package-panel-details" data-admin-tab="details">Plan details</button>
      <button class="ma-career-tab" type="button" role="tab" aria-selected="false" aria-controls="package-panel-publishing" data-admin-tab="publishing" tabindex="-1">Content &amp; publishing</button>
    </div>
    <section class="ma-editor-tab-panel is-active" id="package-panel-details" role="tabpanel" data-admin-panel="details">
      <label>Plan name<input type="text" name="display_name" maxlength="120" required value="<?php echo $package_editing && isset($package_editing->display_name) ? html_escape($package_editing->display_name) : ''; ?>" placeholder="e.g. FiberLink@Home 50 Mbps"><small>This is the name customers see on the website.</small></label>
      <?php if (!$is_cable_editor && $editor_family !== ''): ?><p class="ma-plan-editor-selection">Package type: <strong><?php echo html_escape($editor_family === 'supercharged' ? 'Supercharged' : 'Turbocharged'); ?> <?php echo html_escape($editor_technology === 'fiberlink' ? 'FiberLink' : 'I-Blaze'); ?></strong></p><?php endif; ?>
      <div class="ma-plan-key-field"><label>Internal plan key<input type="text" name="package_name" maxlength="100" required readonly value="<?php echo $package_is_new ? '' : html_escape($package_editing->package_key); ?>" placeholder="Generated automatically"></label><?php if ($package_is_new): ?><label class="ma-check"><input type="checkbox" data-plan-key-manual> Edit key manually</label><?php else: ?><small>This existing key is locked to protect linked applications.</small><?php endif; ?></div>
  <?php if ($is_cable_editor): ?><div class="ma-cable-price-control" data-cable-price-control><label class="ma-check"><input type="checkbox" data-cable-price-enabled<?php echo $package_editing && isset($package_editing->monthly_price) && (float)$package_editing->monthly_price > 0 ? ' checked' : ''; ?>>Set a monthly price</label><label>Monthly price (PHP)<input type="number" min="0" step=".01" name="cable_price" data-cable-price value="<?php echo $package_editing && isset($package_editing->monthly_price) && $package_editing->monthly_price !== null ? html_escape($package_editing->monthly_price) : ''; ?>" placeholder="Leave off for Inquire for Price"></label><small>Without a price, the public card shows “Inquire for Price” and “Contact for Price.”</small></div><?php endif; ?>
  <?php if (!$is_cable_editor): ?><div class="ma-plan-tier-editor"><div><strong>Speed and price tiers *</strong><small>Add one row per speed offered for this package type.</small></div><div data-plan-tier-list><?php foreach ($package_tiers as $tier): ?><div class="ma-plan-tier-row"><label>Speed<input type="number" min="1" name="tier_speed[]" value="<?php echo (int)$tier->speed_mbps; ?>" placeholder="Mbps"></label><label>Price<input type="number" min="0" step=".01" name="tier_price[]" value="<?php echo html_escape($tier->monthly_price); ?>" placeholder="PHP"></label><label class="ma-check"><input type="checkbox" name="tier_popular[]" value="1"<?php echo stripos((string)$tier->badge, 'popular') !== false ? ' checked' : ''; ?>>Mark as most popular</label><label class="ma-check"><input type="checkbox" name="tier_display[]" value="1"<?php echo (int)$tier->display === 1 ? ' checked' : ''; ?>>Live</label><button type="button" class="ma-btn ma-btn-small ma-btn-danger" data-plan-tier-remove>Remove</button></div><?php endforeach; ?></div><button type="button" class="ma-btn ma-btn-small ma-btn-secondary" data-plan-tier-add>Add speed &amp; price</button></div><?php endif; ?>
    </section>
    <section class="ma-editor-tab-panel" id="package-panel-publishing" role="tabpanel" data-admin-panel="publishing" hidden>
  <?php if ($is_cable_editor): ?><input type="hidden" name="description" value="<?php echo $package_editing && isset($package_editing->description) ? html_escape($package_editing->description) : ''; ?>"><?php else: ?><label>Description<textarea name="description" rows="3"><?php echo $package_editing && isset($package_editing->description) ? html_escape($package_editing->description) : ''; ?></textarea><small>This description appears on the Internet Plans page.</small></label><?php endif; ?>
  <div class="ma-plan-feature-editor"><div><strong>Included features *</strong><small>Add the exact items customers should see on the card. Drag rows to reorder them.</small></div><textarea class="sr-only" name="features" data-plan-features-source><?php echo $package_editing && isset($package_editing->features) ? html_escape($package_editing->features) : ''; ?></textarea><div class="ma-plan-feature-list" data-plan-feature-list></div><button type="button" class="ma-btn ma-btn-small ma-btn-secondary" data-plan-feature-add>Add feature</button></div>
    </section>
  </div>
    </div>
    <aside class="ma-plan-preview" aria-label="Public plan card preview">
      <div class="ma-plan-preview-head"><p class="ma-kicker">Website preview</p><h3>Plan card</h3><p>Updates while you edit.</p></div>
      <article class="ma-plan-preview-card" data-plan-preview-card>
        <span class="ma-plan-preview-badge" data-plan-preview-badge hidden></span>
        <div class="ma-plan-preview-top" data-plan-preview-top>
          <span class="ma-plan-preview-family" data-plan-preview-family>Plan family</span>
          <div class="ma-plan-preview-speed"><strong data-plan-preview-speed>&mdash;</strong><span>Mbps</span></div>
          <strong class="ma-plan-preview-cable-name" data-plan-preview-cable-name hidden>Basic Cable</strong>
          <img class="ma-plan-preview-brand" data-plan-preview-brand data-iblaze-src="<?php echo base_url('assets/modern/icons/Iblaze.png'); ?>" data-fiberlink-src="<?php echo base_url('assets/modern/icons/Fiberlink_Home.png'); ?>" alt="" hidden>
        </div>
        <div class="ma-plan-preview-body">
          <p class="ma-plan-preview-name" data-plan-preview-name>Plan name</p>
          <div class="ma-plan-preview-price"><span>&#8369;</span><strong data-plan-preview-price>&mdash;</strong><small>/mo</small></div>
          <p class="ma-plan-preview-inquire" data-plan-preview-inquire hidden>Inquire for Price</p>
          <ul data-plan-preview-features><li>Add plan features to see them here.</li></ul>
          <span class="ma-plan-preview-cta">Get Connected</span>
        </div>
      </article>
      <article class="ma-cable-card-preview" data-cable-preview-card hidden>
        <span class="ma-cable-card-preview-badge" data-cable-preview-badge hidden></span>
        <div class="ma-cable-card-preview-top"><span class="ma-cable-card-preview-type">&#128250; Cable TV</span><strong data-cable-preview-name>Basic Cable</strong><small data-cable-preview-channels>Live Channels</small></div>
        <div class="ma-cable-card-preview-body"><div class="ma-cable-card-preview-price" data-cable-preview-price><span>&#8369;</span><strong data-cable-preview-price-value>&mdash;</strong><small>/mo</small></div><p class="ma-cable-card-preview-inquire" data-cable-preview-inquire>Inquire for Price</p><ul data-cable-preview-features></ul><span class="ma-cable-card-preview-cta" data-cable-preview-cta>Contact for Price</span></div>
      </article>
    </aside>
  </div>
  <div class="ma-editor-actions">
    <button class="ma-btn ma-btn-secondary" type="button" data-admin-drawer-close>Cancel</button>
    <button class="ma-btn ma-btn-primary" type="submit" name="publish_action" value="publish"><?php echo $package_is_new ? 'Publish plan' : 'Save & publish'; ?></button>
  </div>
</form>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>
