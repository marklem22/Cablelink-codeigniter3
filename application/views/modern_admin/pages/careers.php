<?php
$editing = isset($editing) ? $editing : null;
$items = isset($items) ? $items : array();
$descriptions = isset($descriptions) ? $descriptions : array();
$search = isset($search) ? $search : '';
$status_filter = isset($status_filter) ? $status_filter : '';

$plain_text = function ($value) {
    $value = preg_replace('/<\s*br\s*\/?\s*>/i', "\n", (string) $value);
    $value = preg_replace('/<\s*\/\s*li\s*>/i', "\n", $value);
    $value = html_entity_decode(strip_tags($value), ENT_QUOTES, 'UTF-8');
    $value = str_replace("\xC2\xA0", ' ', $value);
    $lines = preg_split('/[\r\n]+/', $value);
    $clean = array();
    foreach ($lines as $line) {
        $line = trim(preg_replace('/^[\s•\-]+/u', '', (string) $line));
        if ($line !== '') $clean[] = $line;
    }
    return implode("\n", $clean);
};

$experience_items = array();
if ($editing) {
    $experience_text = $plain_text($editing->experience);
    if ($experience_text !== '') {
        foreach (preg_split('/[\r\n]+/', $experience_text) as $line) {
            $line = trim((string) $line);
            if ($line !== '') $experience_items[] = $line;
        }
    }
}
if (!$experience_items) $experience_items = array('');

$description_items = array();
if ($editing && $descriptions) {
    foreach ($descriptions as $description) {
        $detail = $plain_text($description->detail);
        if ($detail !== '') $description_items[] = $detail;
    }
}
if (!$description_items) $description_items = array('');
?>

<section class="ma-panel">
  <div class="ma-panel-head">
    <div>
      <p class="ma-kicker">Database: careers</p>
      <h2>Career records</h2>
    </div>
    <span class="ma-count"><?php echo (int)$pagination['total']; ?> records</span>
  </div>

  <form class="ma-toolbar" method="get" action="<?php echo site_url('admin/careers'); ?>">
    <label class="ma-toolbar-field">
      <span class="sr-only">Search careers</span>
      <input type="search" name="search" value="<?php echo html_escape($search); ?>" placeholder="Search title, department, or location...">
    </label>
    <label class="ma-toolbar-field">
      <span class="sr-only">Filter by visibility</span>
      <select name="status">
        <option value="">All visibility</option>
        <option value="featured"<?php echo $status_filter === 'featured' ? ' selected' : ''; ?>>Featured</option>
        <option value="hidden"<?php echo $status_filter === 'hidden' ? ' selected' : ''; ?>>Hidden</option>
      </select>
    </label>
    <div class="ma-toolbar-actions">
      <button class="ma-btn" type="submit">Filter</button>
      <?php if ($search !== '' || $status_filter !== ''): ?>
        <a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/careers'); ?>">Clear</a>
      <?php endif; ?>
    </div>
  </form>

  <?php if (!$items): ?>
    <p class="ma-empty">No career records match this view.</p>
  <?php else: ?>
    <div class="ma-table-wrap"><table class="ma-table"><thead><tr><th>Position</th><th>Department</th><th>Location</th><th>Vacancies</th><th>Applicant profile</th><th>Status</th><th>Action</th></tr></thead><tbody>
      <?php foreach ($items as $item): ?><tr><td><strong><?php echo html_escape($item->job_title); ?></strong></td><td><?php echo html_escape($item->department); ?></td><td><?php echo html_escape($item->location); ?></td><td><?php echo (int)$item->vacancies_available; ?></td><td><?php echo html_escape($item->gender); ?><?php if (trim((string)$item->age) !== ''): ?><small class="ma-table-sub"><?php echo html_escape($item->age); ?></small><?php endif; ?></td><td><span class="ma-status <?php echo (int)$item->featured === 1 ? 'on' : 'off'; ?>"><?php echo (int)$item->featured === 1 ? 'Featured' : 'Hidden'; ?></span></td><td><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/careers') . '?edit=' . (int)$item->ID; ?>">Edit</a></td></tr><?php endforeach; ?>
    </tbody></table></div>
  <?php endif; ?>

  <?php $this->load->view('modern_admin/partials/pagination', array('pagination' => $pagination)); ?>
</section>

<!-- Career editor uses the existing admin drawer trigger API but is rendered as a centered modal. -->
<div class="ma-drawer ma-modal" id="career-editor" data-admin-drawer aria-hidden="true" hidden<?php echo $editing ? ' data-admin-drawer-open-default' : ''; ?>>
  <button class="ma-drawer-backdrop ma-modal-backdrop" type="button" data-admin-drawer-close aria-label="Close vacancy editor"></button>
  <section class="ma-drawer-panel ma-modal-panel" role="dialog" aria-modal="true" aria-labelledby="career-editor-title">
    <?php echo form_open('admin/careers/save', array('class' => 'ma-modal-form')); ?>
      <header class="ma-drawer-head ma-modal-head">
        <div>
          <p class="ma-kicker">Career vacancy</p>
          <h2 id="career-editor-title"><?php echo $editing ? 'Edit vacancy' : 'Add vacancy'; ?></h2>
          <p class="ma-modal-subtitle">Manage the vacancy, experience requirements, and job descriptions in one place.</p>
        </div>
        <button class="ma-btn ma-btn-icon ma-btn-ghost ma-drawer-close" type="button" data-admin-drawer-close>
          <span class="sr-only">Close editor</span><?php echo ma_icon('close', 'h-5 w-5'); ?>
        </button>
      </header>

      <div class="ma-career-tabs" data-career-tabs>
        <div class="ma-career-tablist" role="tablist" aria-label="Vacancy editor sections">
          <button class="ma-career-tab is-active" type="button" role="tab" aria-selected="true" aria-controls="career-tab-details" id="career-tab-button-details" data-career-tab="details">
            <span>Details</span>
          </button>
          <button class="ma-career-tab" type="button" role="tab" aria-selected="false" aria-controls="career-tab-experience" id="career-tab-button-experience" data-career-tab="experience" tabindex="-1">
            <span>Experience &amp; requirements</span>
            <span class="ma-career-tab-count"><?php echo count(array_filter($experience_items, 'strlen')); ?></span>
          </button>
          <button class="ma-career-tab" type="button" role="tab" aria-selected="false" aria-controls="career-tab-descriptions" id="career-tab-button-descriptions" data-career-tab="descriptions" tabindex="-1">
            <span>Job descriptions</span>
            <span class="ma-career-tab-count"><?php echo count(array_filter($description_items, 'strlen')); ?></span>
          </button>
        </div>

        <div class="ma-modal-body ma-career-tab-body">
          <input type="hidden" name="id" value="<?php echo $editing ? (int)$editing->ID : 0; ?>">

          <section class="ma-career-tab-panel is-active" id="career-tab-details" role="tabpanel" aria-labelledby="career-tab-button-details" data-career-panel="details">
            <section class="ma-form-section">
              <div class="ma-form-section-head">
                <div>
                  <p class="ma-kicker">Vacancy details</p>
                  <h3>Basic information</h3>
                  <p>Core information shown for this vacancy.</p>
                </div>
              </div>
              <div class="ma-form ma-form-grid">
                <label class="ma-field ma-field-span-2">Job title<input type="text" name="job_title" required maxlength="100" value="<?php echo html_escape($editing ? $editing->job_title : ''); ?>"></label>
                <label class="ma-field">Vacancies available<input type="number" name="vacancies_available" required min="1" max="999" step="1" value="<?php echo $editing ? max(1, (int)$editing->vacancies_available) : 1; ?>"></label>
                <label class="ma-field">Location<input type="text" name="location" required maxlength="100" value="<?php echo html_escape($editing ? $editing->location : ''); ?>"></label>
                <label class="ma-field">Department<input type="text" name="department" required maxlength="100" value="<?php echo html_escape($editing ? $editing->department : ''); ?>"></label>
                <label class="ma-field">Gender<select name="gender"><?php foreach (array('Female / Male','Male','Female') as $gender): ?><option value="<?php echo html_escape($gender); ?>"<?php echo $editing && $editing->gender === $gender ? ' selected' : ''; ?>><?php echo html_escape($gender); ?></option><?php endforeach; ?></select></label>
                <label class="ma-field">Age / age range<input type="text" name="age" maxlength="50" value="<?php echo html_escape($editing ? $editing->age : ''); ?>"></label>
                <label class="ma-field ma-field-span-2">Course / education<textarea name="course" rows="3"><?php echo html_escape($editing ? $plain_text($editing->course) : ''); ?></textarea></label>
              </div>
            </section>

            <section class="ma-form-section ma-form-section-compact ma-career-visibility">
              <div>
                <strong>Careers page visibility</strong>
                <p>Control whether this vacancy appears on the modern public Careers page.</p>
              </div>
              <label class="ma-check"><input type="checkbox" name="featured" value="1"<?php echo !$editing || (int)$editing->featured === 1 ? ' checked' : ''; ?>> Show vacancy</label>
            </section>
          </section>

          <section class="ma-career-tab-panel" id="career-tab-experience" role="tabpanel" aria-labelledby="career-tab-button-experience" data-career-panel="experience" hidden>
            <section class="ma-form-section">
              <div class="ma-form-section-head">
                <div>
                  <p class="ma-kicker">Candidate requirements</p>
                  <h3>Experience &amp; requirements</h3>
                  <p>Add one requirement per item.</p>
                </div>
                <button class="ma-btn ma-btn-secondary ma-btn-small" type="button" data-repeat-add="experience-list" data-repeat-template="experience-template"><?php echo ma_icon('plus', 'h-4 w-4'); ?>Add experience</button>
              </div>
              <div class="ma-repeat-list" id="experience-list" data-repeat-list>
                <?php foreach ($experience_items as $experience): ?>
                  <div class="ma-repeat-row">
                    <textarea name="experience_items[]" rows="2" placeholder="e.g. With good communication skills"><?php echo html_escape($experience); ?></textarea>
                    <button class="ma-btn ma-btn-icon ma-btn-ghost ma-repeat-remove" type="button" data-repeat-remove aria-label="Remove experience requirement"><?php echo ma_icon('close', 'h-4 w-4'); ?></button>
                  </div>
                <?php endforeach; ?>
              </div>
              <template id="experience-template">
                <div class="ma-repeat-row">
                  <textarea name="experience_items[]" rows="2" placeholder="e.g. With good communication skills"></textarea>
                  <button class="ma-btn ma-btn-icon ma-btn-ghost ma-repeat-remove" type="button" data-repeat-remove aria-label="Remove experience requirement"><?php echo ma_icon('close', 'h-4 w-4'); ?></button>
                </div>
              </template>
            </section>
          </section>

          <section class="ma-career-tab-panel" id="career-tab-descriptions" role="tabpanel" aria-labelledby="career-tab-button-descriptions" data-career-panel="descriptions" hidden>
            <section class="ma-form-section">
              <div class="ma-form-section-head">
                <div>
                  <p class="ma-kicker">Responsibilities</p>
                  <h3>Job descriptions</h3>

                </div>
                <button class="ma-btn ma-btn-secondary ma-btn-small" type="button" data-repeat-add="job-description-list" data-repeat-template="job-description-template"><?php echo ma_icon('plus', 'h-4 w-4'); ?>Add description</button>
              </div>
              <div class="ma-repeat-list" id="job-description-list" data-repeat-list>
                <?php foreach ($description_items as $description): ?>
                  <div class="ma-repeat-row">
                    <textarea name="job_descriptions[]" rows="3" placeholder="Describe a responsibility or duty"><?php echo html_escape($description); ?></textarea>
                    <button class="ma-btn ma-btn-icon ma-btn-ghost ma-repeat-remove" type="button" data-repeat-remove aria-label="Remove job description"><?php echo ma_icon('close', 'h-4 w-4'); ?></button>
                  </div>
                <?php endforeach; ?>
              </div>
              <template id="job-description-template">
                <div class="ma-repeat-row">
                  <textarea name="job_descriptions[]" rows="3" placeholder="Describe a responsibility or duty"></textarea>
                  <button class="ma-btn ma-btn-icon ma-btn-ghost ma-repeat-remove" type="button" data-repeat-remove aria-label="Remove job description"><?php echo ma_icon('close', 'h-4 w-4'); ?></button>
                </div>
              </template>
            </section>
          </section>
        </div>
      </div>

      <footer class="ma-modal-footer">
        <button class="ma-btn ma-btn-secondary" type="button" data-admin-drawer-close>Cancel</button>
        <button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing ? 'Save vacancy' : 'Add vacancy'; ?></button>
      </footer>
    <?php echo form_close(); ?>
  </section>
</div>
