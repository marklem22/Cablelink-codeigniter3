<?php $items = isset($items) ? $items : array(); ?>
<section class="ma-panel">
  <div class="ma-panel-head">
    <div><p class="ma-kicker">Database: application_2</p><h2>Website applications</h2></div>
    <span class="ma-count"><?php echo count($items); ?> latest records</span>
  </div>
  <p class="ma-note ma-note-top">The Application Reference is website-generated after you run the included migration. Cablelink subscriber account numbers remain separate and are not generated here.</p>
  <?php if (!$items): ?><p class="ma-empty">No application records found.</p><?php else: ?>
  <div class="ma-table-wrap">
    <table class="ma-table">
      <thead><tr><th>Reference</th><th>Applicant</th><th>Service / plan</th><th>Contact</th><th>Location</th><th>Date</th><th>Status</th><th>Details</th></tr></thead>
      <tbody>
      <?php foreach ($items as $item):
        $name = trim((string)$item->first_name . ' ' . (string)$item->middle_name . ' ' . (string)$item->last_name);
        $ref = isset($item->application_ref_no) ? trim((string)$item->application_ref_no) : '';
        $location = trim(implode(', ', array_filter(array((string)$item->barangay, (string)$item->city, (string)$item->province))));
        $mobile = trim((string)$item->mobilenumber);
        $email = trim((string)$item->email_address);
      ?>
        <tr>
          <td><strong><?php echo html_escape($ref !== '' ? $ref : 'Pending / legacy'); ?></strong><small class="ma-table-sub">ID <?php echo (int)$item->ID; ?></small></td>
          <td><?php echo html_escape($name !== '' ? $name : 'Unnamed'); ?></td>
          <td><?php echo html_escape((string)$item->service_type); ?><small class="ma-table-sub"><?php echo html_escape((string)$item->package); ?></small></td>
          <td><?php echo html_escape($mobile); ?><small class="ma-table-sub"><?php echo html_escape($email); ?></small></td>
          <td><?php echo html_escape($location); ?></td>
          <td><?php echo html_escape((string)$item->date_updated); ?></td>
          <td>
            <?php echo form_open('admin/applications/status/' . (int)$item->ID, array('class' => 'ma-inline-status')); ?>
              <select name="status" aria-label="Application status">
                <?php foreach (array('New','Viewed','Contacted','For Verification','Approved','For Installation','Completed','Rejected','Cancelled') as $status): ?><option value="<?php echo $status; ?>" <?php echo strcasecmp((string)$item->status, $status) === 0 ? 'selected' : ''; ?>><?php echo $status; ?></option><?php endforeach; ?>
              </select>
              <button class="ma-btn ma-btn-small" type="submit">Save</button>
            <?php echo form_close(); ?>
          </td>
          <td>
            <details class="ma-details"><summary>View</summary>
              <dl>
                <dt>Resident type</dt><dd><?php echo html_escape((string)$item->resident_type); ?></dd>
                <dt>Address</dt><dd><?php echo html_escape(trim(implode(', ', array_filter(array((string)$item->bldg, (string)$item->street, (string)$item->address, (string)$item->barangay, (string)$item->city, (string)$item->province))))); ?></dd>
                <dt>Existing provider</dt><dd><?php echo html_escape((string)$item->existing_internet_provider); ?></dd>
                <dt>Preferred contact</dt><dd><?php echo html_escape((string)$item->preferred_contact); ?></dd>
                <dt>Landline</dt><dd><?php echo html_escape((string)$item->landline_number); ?></dd>
                <?php if (trim((string)$item->company) !== ''): ?><dt>Company</dt><dd><?php echo html_escape((string)$item->company); ?></dd><?php endif; ?>
                <?php if (trim((string)$item->industry_type) !== ''): ?><dt>Industry</dt><dd><?php echo html_escape((string)$item->industry_type); ?></dd><?php endif; ?>
                <?php if (isset($item->valid_id_file) && trim((string)$item->valid_id_file) !== ''): ?><dt>Valid ID</dt><dd><a class="ma-link" target="_blank" rel="noopener" href="<?php echo site_url('admin/applications/document/'.(int)$item->ID.'/valid-id'); ?>">Open uploaded file</a></dd><?php endif; ?>
                <?php if (isset($item->proof_of_billing_file) && trim((string)$item->proof_of_billing_file) !== ''): ?><dt>Proof of Billing</dt><dd><a class="ma-link" target="_blank" rel="noopener" href="<?php echo site_url('admin/applications/document/'.(int)$item->ID.'/proof-billing'); ?>">Open uploaded file</a></dd><?php endif; ?>
              </dl>
            </details>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</section>
