<?php
$items = isset($items) ? $items : array();
$search = isset($search) ? $search : '';
$status_filter = isset($status_filter) ? $status_filter : '';
$status_options = isset($status_options) ? $status_options : array();
?>
<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: application_2</p><h2>Website applications</h2></div><span class="ma-count"><?php echo (int)$pagination['total']; ?> records</span></div>
  <div class="ma-note">Application references are website-generated. Cablelink subscriber account numbers remain separate and are never generated here.</div>
  <form class="ma-toolbar" method="get" action="<?php echo site_url('admin/applications'); ?>"><label class="ma-toolbar-field"><span class="sr-only">Search applications</span><input type="search" name="search" value="<?php echo html_escape($search); ?>" placeholder="Search applicant, reference, email, or mobile..."></label><label class="ma-toolbar-field"><span class="sr-only">Filter by status</span><select name="status"><option value="">All statuses</option><?php foreach ($status_options as $option): ?><option value="<?php echo html_escape($option); ?>"<?php echo $status_filter === $option ? ' selected' : ''; ?>><?php echo html_escape($option); ?></option><?php endforeach; ?></select></label><div class="ma-toolbar-actions"><button class="ma-btn" type="submit">Filter</button><?php if ($search !== '' || $status_filter !== ''): ?><a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/applications'); ?>">Clear</a><?php endif; ?></div></form>
  <?php if (!$items): ?><p class="ma-empty">No applications match this view.</p><?php else: ?><div class="ma-table-wrap"><table class="ma-table">
    <thead><tr><th>Reference</th><th>Applicant</th><th>Service / plan</th><th>Contact</th><th>Location</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
    <tbody><?php foreach ($items as $item):
      $name = trim(preg_replace('/\s+/', ' ', (string)$item->first_name . ' ' . (string)$item->middle_name . ' ' . (string)$item->last_name));
      $ref = isset($item->application_ref_no) ? trim((string)$item->application_ref_no) : '';
      $location = trim(implode(', ', array_filter(array((string)$item->barangay, (string)$item->city, (string)$item->province))));
      $full_address = trim(implode(', ', array_filter(array((string)$item->bldg, (string)$item->street, (string)$item->address, (string)$item->barangay, (string)$item->city, (string)$item->province))));
      $valid_id_file = isset($item->valid_id_file) ? trim((string)$item->valid_id_file) : '';
      $proof_file = isset($item->proof_of_billing_file) ? trim((string)$item->proof_of_billing_file) : '';
      $valid_id_url = $valid_id_file !== '' ? site_url('admin/applications/document/' . (int)$item->ID . '/valid-id') : '';
      $proof_url = $proof_file !== '' ? site_url('admin/applications/document/' . (int)$item->ID . '/proof-billing') : '';
      $valid_id_ext = strtolower(pathinfo($valid_id_file, PATHINFO_EXTENSION));
      $proof_ext = strtolower(pathinfo($proof_file, PATHINFO_EXTENSION));
    ?>
      <tr>
        <td><strong><?php echo html_escape($ref !== '' ? $ref : 'Pending / legacy'); ?></strong></td>
        <td><?php echo html_escape($name !== '' ? $name : 'Unnamed'); ?></td>
        <td><?php echo html_escape((string)$item->service_type); ?><small class="ma-table-sub"><?php echo html_escape((string)$item->package); ?></small></td>
        <td><?php echo html_escape((string)$item->mobilenumber); ?><small class="ma-table-sub"><?php echo html_escape((string)$item->email_address); ?></small></td>
        <td><?php echo html_escape($location); ?></td><td><?php echo html_escape((string)$item->date_updated); ?></td>
        <td><?php echo form_open('admin/applications/status/' . (int)$item->ID, array('class' => 'ma-inline-status')); ?><select name="status" aria-label="Application status"><?php foreach ($status_options as $status): ?><option value="<?php echo html_escape($status); ?>"<?php echo strcasecmp((string)$item->status, $status) === 0 ? ' selected' : ''; ?>><?php echo html_escape($status); ?></option><?php endforeach; ?></select><button class="ma-btn ma-btn-small" type="submit">Save</button><?php echo form_close(); ?></td>
        <td>
          <button class="ma-btn ma-btn-small" type="button" data-application-view="application-details-<?php echo (int)$item->ID; ?>" aria-haspopup="dialog">View</button>
          <template id="application-details-<?php echo (int)$item->ID; ?>">
            <div class="ma-application-detail">
              <div class="ma-application-detail-head">
                <div><p class="ma-kicker">Application reference</p><h3><?php echo html_escape($ref !== '' ? $ref : 'Pending / legacy'); ?></h3><p><?php echo html_escape($name !== '' ? $name : 'Unnamed applicant'); ?></p></div>
                <span class="ma-status <?php echo strcasecmp((string)$item->status, 'Completed') === 0 || strcasecmp((string)$item->status, 'Approved') === 0 ? 'on' : 'off'; ?>"><?php echo html_escape((string)$item->status); ?></span>
              </div>
              <dl class="ma-application-detail-grid">
                <div><dt>Service</dt><dd><?php echo html_escape(trim((string)$item->service_type) !== '' ? (string)$item->service_type : '—'); ?></dd></div>
                <div><dt>Plan</dt><dd><?php echo html_escape(trim((string)$item->package) !== '' ? (string)$item->package : '—'); ?></dd></div>
                <div><dt>Mobile number</dt><dd><?php echo html_escape(trim((string)$item->mobilenumber) !== '' ? (string)$item->mobilenumber : '—'); ?></dd></div>
                <div><dt>Email address</dt><dd><?php echo html_escape(trim((string)$item->email_address) !== '' ? (string)$item->email_address : '—'); ?></dd></div>
                <div><dt>Resident type</dt><dd><?php echo html_escape(trim((string)$item->resident_type) !== '' ? (string)$item->resident_type : '—'); ?></dd></div>
                <div><dt>Preferred contact</dt><dd><?php echo html_escape(trim((string)$item->preferred_contact) !== '' ? (string)$item->preferred_contact : '—'); ?></dd></div>
                <div class="ma-application-detail-wide"><dt>Complete address</dt><dd><?php echo html_escape($full_address !== '' ? $full_address : '—'); ?></dd></div>
                <div><dt>Existing provider</dt><dd><?php echo html_escape(trim((string)$item->existing_internet_provider) !== '' ? (string)$item->existing_internet_provider : '—'); ?></dd></div>
                <div><dt>Landline</dt><dd><?php echo html_escape(trim((string)$item->landline_number) !== '' ? (string)$item->landline_number : '—'); ?></dd></div>
                <?php if (trim((string)$item->company) !== ''): ?><div><dt>Company</dt><dd><?php echo html_escape((string)$item->company); ?></dd></div><?php endif; ?>
                <?php if (trim((string)$item->industry_type) !== ''): ?><div><dt>Industry</dt><dd><?php echo html_escape((string)$item->industry_type); ?></dd></div><?php endif; ?>
                <div><dt>Submitted</dt><dd><?php echo html_escape((string)$item->date_updated); ?></dd></div>
              </dl>
              <section class="ma-application-documents" aria-label="Uploaded application documents">
                <article class="ma-application-document">
                  <div class="ma-application-document-head"><div><p class="ma-kicker">Customer upload</p><h4>Valid ID</h4></div><?php if ($valid_id_url !== ''): ?><a class="ma-btn ma-btn-small" href="<?php echo $valid_id_url; ?>" target="_blank" rel="noopener">Open file</a><?php endif; ?></div>
                  <?php if ($valid_id_url === ''): ?><p class="ma-application-document-empty">No Valid ID was uploaded for this legacy application.</p><?php elseif (in_array($valid_id_ext, array('jpg', 'jpeg', 'png'), true)): ?><img loading="lazy" decoding="async" src="<?php echo $valid_id_url; ?>" alt="Valid ID uploaded by <?php echo html_escape($name !== '' ? $name : 'the applicant'); ?>"><?php elseif ($valid_id_ext === 'pdf'): ?><iframe loading="lazy" src="<?php echo $valid_id_url; ?>" title="Valid ID PDF preview"></iframe><?php else: ?><p class="ma-application-document-empty">Preview unavailable. Open the uploaded file to review it.</p><?php endif; ?>
                </article>
                <article class="ma-application-document">
                  <div class="ma-application-document-head"><div><p class="ma-kicker">Customer upload</p><h4>Proof of Billing</h4></div><?php if ($proof_url !== ''): ?><a class="ma-btn ma-btn-small" href="<?php echo $proof_url; ?>" target="_blank" rel="noopener">Open file</a><?php endif; ?></div>
                  <?php if ($proof_url === ''): ?><p class="ma-application-document-empty">No Proof of Billing was uploaded for this legacy application.</p><?php elseif (in_array($proof_ext, array('jpg', 'jpeg', 'png'), true)): ?><img loading="lazy" decoding="async" src="<?php echo $proof_url; ?>" alt="Proof of Billing uploaded by <?php echo html_escape($name !== '' ? $name : 'the applicant'); ?>"><?php elseif ($proof_ext === 'pdf'): ?><iframe loading="lazy" src="<?php echo $proof_url; ?>" title="Proof of Billing PDF preview"></iframe><?php else: ?><p class="ma-application-document-empty">Preview unavailable. Open the uploaded file to review it.</p><?php endif; ?>
                </article>
              </section>
            </div>
          </template>
        </td>
      </tr>
    <?php endforeach; ?></tbody>
  </table></div><?php endif; ?>
  <?php $this->load->view('modern_admin/partials/pagination', array('pagination' => $pagination)); ?>
</section>

<?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'application-viewer', 'drawer_kicker' => 'Website application', 'drawer_title' => 'Application details', 'drawer_open' => false)); ?>
  <div data-application-viewer-body></div>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>
