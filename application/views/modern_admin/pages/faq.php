<?php
$topics = isset($topics) ? $topics : array();
$answers = isset($answers) ? $answers : array();
$editing = isset($editing) ? $editing : null;
$answer_editing = isset($answer_editing) ? $answer_editing : null;
$answers_modal_open = $editing && ($answer_editing || $this->input->get('manage_answers') === '1' || $this->input->get('tab') === 'answers');
$answer_entry_modal_open = $editing && (bool) $answer_editing;
$search = isset($search) ? $search : '';
$audience_filter = isset($audience_filter) ? $audience_filter : '';
$topic_filter = isset($topic_filter) ? (int) $topic_filter : 0;
$topic_options = isset($topic_options) ? $topic_options : array();
$status_filter = isset($status_filter) ? $status_filter : '';
?>
<section class="ma-panel">
  <div class="ma-panel-head">
    <div><p class="ma-kicker">Database: faq</p><h2>FAQ topics</h2></div>
    <span class="ma-count"><?php echo (int) $pagination['total']; ?> topics</span>
  </div>
  <form class="ma-toolbar" method="get" action="<?php echo site_url('admin/faq'); ?>">
    <label class="ma-toolbar-field"><span class="ma-toolbar-filter-label">Search</span><input type="search" name="search" value="<?php echo html_escape($search); ?>" placeholder="Search topics, questions, or answers..."></label>
    <label class="ma-toolbar-field"><span class="ma-toolbar-filter-label">Audience</span><select name="audience"><option value="">All audiences</option><option value="subs"<?php echo $audience_filter === 'subs' ? ' selected' : ''; ?>>Subscribers</option><option value="non_subs"<?php echo $audience_filter === 'non_subs' ? ' selected' : ''; ?>>Non-subscribers</option></select></label>
    <label class="ma-toolbar-field"><span class="ma-toolbar-filter-label">Topic</span><select name="topic"><option value="">All topics</option><?php foreach ($topic_options as $topic_option): ?><option value="<?php echo (int) $topic_option->ID; ?>"<?php echo $topic_filter === (int) $topic_option->ID ? ' selected' : ''; ?>><?php echo html_escape(character_limiter(strip_tags((string) $topic_option->FAQ), 70, '…')); ?></option><?php endforeach; ?></select></label>
    <label class="ma-toolbar-field"><span class="ma-toolbar-filter-label">Status</span><select name="status"><option value="">All statuses</option><option value="live"<?php echo $status_filter === 'live' ? ' selected' : ''; ?>>Live</option><option value="hidden"<?php echo $status_filter === 'hidden' ? ' selected' : ''; ?>>Hidden</option></select></label>
    <?php if ($search !== '' || $audience_filter !== '' || $topic_filter || $status_filter !== ''): ?><div class="ma-toolbar-actions"><a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/faq'); ?>">Clear</a></div><?php endif; ?>
  </form>
  <?php if (!$topics): ?>
    <p class="ma-empty">No FAQ topics match this view.</p>
  <?php else: ?>
    <div class="ma-table-wrap"><table class="ma-table ma-table-compact">
      <thead><tr><th>Audience</th><th>Category</th><th>Topic</th><th>Answers</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody><?php foreach ($topics as $topic): ?><tr>
        <td><span class="ma-pill"><?php echo $topic->user_type === 'non_subs' ? 'Non-subscriber' : 'Subscriber'; ?></span></td>
        <td><?php echo html_escape($topic->category); ?></td>
        <td><strong><?php echo html_escape(character_limiter(strip_tags((string) $topic->FAQ), 78, '…')); ?></strong></td>
        <td><?php echo (int) $topic->answer_count; ?></td>
        <td><span class="ma-status <?php echo (int) $topic->display === 1 ? 'on' : 'off'; ?>"><?php echo (int) $topic->display === 1 ? 'Live' : 'Hidden'; ?></span></td>
        <td><div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/faq') . '?edit=' . (int) $topic->ID; ?>">Edit topic</a><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/faq') . '?edit=' . (int) $topic->ID . '&manage_answers=1'; ?>">Questions and Answers <span class="ma-career-tab-count"><?php echo (int) $topic->answer_count; ?></span></a><form method="post" action="<?php echo site_url('admin/faq/topic/toggle/' . (int) $topic->ID); ?>" data-confirm-title="<?php echo (int) $topic->display === 1 ? 'Hide this FAQ topic?' : 'Show this FAQ topic?'; ?>" data-confirm="<?php echo (int) $topic->display === 1 ? 'This topic and its questions will no longer appear on the public FAQ page.' : 'This topic and its visible questions will appear on the public FAQ page.'; ?>"><button class="ma-btn ma-btn-small" type="submit"><?php echo (int) $topic->display === 1 ? 'Hide' : 'Show'; ?></button></form></div></td>
      </tr><?php endforeach; ?></tbody>
    </table></div>
  <?php endif; ?>
  <?php $this->load->view('modern_admin/partials/pagination', array('pagination' => $pagination)); ?>
</section>

<?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'faq-editor', 'drawer_kicker' => 'FAQ topic', 'drawer_title' => $editing ? 'Edit topic' : 'Add topic', 'drawer_open' => (bool) $editing && !$answers_modal_open)); ?>
<?php if ($editing): ?>
  <div class="ma-form-section-head"><div><p class="ma-kicker">FAQ topic</p><h3>Edit topic</h3><p>Update the audience, category, topic name, and public visibility.</p></div></div>
  <form class="ma-form" method="post" action="<?php echo site_url('admin/faq/topic/save'); ?>">
    <input type="hidden" name="id" value="<?php echo (int) $editing->ID; ?>">
    <label>Audience<select name="user_type"><option value="subs"<?php echo $editing->user_type === 'subs' ? ' selected' : ''; ?>>Subscribers</option><option value="non_subs"<?php echo $editing->user_type === 'non_subs' ? ' selected' : ''; ?>>Non-subscribers</option></select></label>
    <label>Main category<input type="text" name="category" maxlength="100" required value="<?php echo html_escape($editing->category); ?>" placeholder="e.g. Sales related concerns"></label>
    <label>FAQ topic<textarea name="FAQ" rows="4" required><?php echo html_escape($editing->FAQ); ?></textarea><small>Questions and answers are managed separately for this topic.</small></label>
    <label class="ma-check"><input type="checkbox" name="display" value="1"<?php echo (int) $editing->display === 1 ? ' checked' : ''; ?>>Visible on website</label>
    <button class="ma-btn ma-btn-primary" type="submit">Save topic</button>
  </form>
<?php else: ?>
  <form class="ma-form" method="post" action="<?php echo site_url('admin/faq/topic/save'); ?>">
    <input type="hidden" name="id" value="0">
    <label>Audience<select name="user_type"><option value="subs" selected>Subscribers</option><option value="non_subs">Non-subscribers</option></select></label>
    <label>Main category<input type="text" name="category" maxlength="100" required value="" placeholder="e.g. Sales related concerns"></label>
    <label>FAQ topic<textarea name="FAQ" rows="4" required></textarea><small>After adding the topic, use its Questions and Answers button to manage entries.</small></label>
    <label class="ma-check"><input type="checkbox" name="display" value="1" checked>Visible on website</label>
    <button class="ma-btn ma-btn-primary" type="submit">Add topic</button>
  </form>
<?php endif; ?>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>

<?php if ($editing): ?>
  <?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'faq-answers-editor', 'drawer_kicker' => 'Database: faq_answers', 'drawer_title' => 'Questions and Answers', 'drawer_open' => $answers_modal_open)); ?>
    <div class="ma-form-section-head ma-faq-answer-section-head">
      <div><p class="ma-kicker">FAQ topic</p><h3><?php echo html_escape(strip_tags((string) $editing->FAQ)); ?></h3><p>Manage the questions and answers shown beneath this topic.</p></div>
      <span class="ma-count"><?php echo count($answers); ?> answers</span>
      <button class="ma-btn ma-btn-primary ma-faq-answer-add" type="button" data-faq-answer-add>Add entry</button>
    </div>
    <?php if (!$answers): ?>
      <p class="ma-empty">No question and answer rows yet.</p>
    <?php else: ?>
      <div class="ma-mini-list"><?php foreach ($answers as $answer): ?><article class="ma-answer-row">
        <div><div class="ma-row-title"><strong><?php echo html_escape(trim(strip_tags((string) $answer->question)) !== '' ? strip_tags((string) $answer->question) : strip_tags((string) $editing->FAQ)); ?></strong><span class="ma-status <?php echo (int) $answer->display === 1 ? 'on' : 'off'; ?>"><?php echo (int) $answer->display === 1 ? 'Live' : 'Hidden'; ?></span></div><p><?php echo html_escape(character_limiter(trim(strip_tags(html_entity_decode((string) $answer->answer, ENT_QUOTES, 'UTF-8'))), 180, '…')); ?></p></div>
        <div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/faq') . '?edit=' . (int) $editing->ID . '&answer=' . (int) $answer->ID . '&manage_answers=1'; ?>">Edit</a><form method="post" action="<?php echo site_url('admin/faq/answers/toggle/' . (int) $editing->ID . '/' . (int) $answer->ID); ?>"><button class="ma-btn ma-btn-small" type="submit"><?php echo (int) $answer->display === 1 ? 'Hide' : 'Show'; ?></button></form><form method="post" data-confirm="Delete this FAQ answer?" action="<?php echo site_url('admin/faq/answers/delete/' . (int) $editing->ID . '/' . (int) $answer->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-danger" type="submit">Delete</button></form></div>
      </article><?php endforeach; ?></div>
    <?php endif; ?>
  <?php $this->load->view('modern_admin/partials/drawer_end'); ?>

  <?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'faq-answer-entry-editor', 'drawer_kicker' => 'Question and answer', 'drawer_title' => $answer_editing ? 'Edit entry' : 'Add entry', 'drawer_class' => 'ma-modal-sidecar', 'drawer_open' => $answer_entry_modal_open)); ?>
    <form class="ma-form" method="post" action="<?php echo site_url('admin/faq/answers/save'); ?>" data-faq-answer-entry-form>
      <input type="hidden" name="topic_id" value="<?php echo (int) $editing->ID; ?>">
      <input type="hidden" name="id" value="<?php echo $answer_editing ? (int) $answer_editing->ID : 0; ?>">
      <label>Question<textarea name="question" rows="3" placeholder="Leave empty to use the FAQ topic"><?php echo $answer_editing ? html_escape($answer_editing->question) : ''; ?></textarea></label>
      <div class="ma-answer-editor-field"><label>Answer<textarea name="answer" rows="7" required data-faq-answer-content><?php echo $answer_editing ? html_escape($answer_editing->answer) : ''; ?></textarea></label><small>Existing HTML links are preserved.</small><div class="ma-answer-link-tools"><label>Link URL<input type="url" inputmode="url" data-faq-answer-link-url placeholder="/contact or https://example.com"></label><button class="ma-btn ma-btn-small ma-btn-secondary" type="button" data-faq-answer-link>Link selected text</button></div><small>Select words in the answer, enter a page path or URL, then choose Link selected text.</small></div>
      <label class="ma-check"><input type="checkbox" name="display" value="1"<?php echo !$answer_editing || (int) $answer_editing->display === 1 ? ' checked' : ''; ?>>Visible on website</label>
      <div class="ma-row-actions"><button class="ma-btn ma-btn-secondary" type="button" data-admin-drawer-close>Cancel</button><button class="ma-btn ma-btn-primary" type="submit" data-faq-answer-entry-submit><?php echo $answer_editing ? 'Save entry' : 'Add entry'; ?></button></div>
    </form>
  <?php $this->load->view('modern_admin/partials/drawer_end'); ?>
<?php endif; ?>
