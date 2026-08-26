<?php
$topics = isset($topics) ? $topics : array();
$answers = isset($answers) ? $answers : array();
$editing = isset($editing) ? $editing : null;
$answer_editing = isset($answer_editing) ? $answer_editing : null;
?>
<section class="ma-grid-2">
  <aside class="ma-panel ma-form-panel">
    <div class="ma-panel-head"><div><p class="ma-kicker">FAQ topic</p><h2><?php echo $editing ? 'Edit topic' : 'Add topic'; ?></h2></div><?php if ($editing): ?><a class="ma-link" href="<?php echo site_url('admin/faq'); ?>">Cancel</a><?php endif; ?></div>
    <form class="ma-form" method="post" action="<?php echo site_url('admin/faq/topic/save'); ?>">
      <input type="hidden" name="id" value="<?php echo $editing ? (int)$editing->ID : 0; ?>">
      <label>Audience
        <select name="user_type"><option value="subs" <?php echo !$editing || $editing->user_type==='subs' ? 'selected' : ''; ?>>Subscribers</option><option value="non_subs" <?php echo $editing && $editing->user_type==='non_subs' ? 'selected' : ''; ?>>Non-subscribers</option></select>
      </label>
      <label>Main category<input type="text" name="category" maxlength="100" required value="<?php echo $editing ? html_escape($editing->category) : ''; ?>" placeholder="e.g. Sales related concerns"></label>
      <label>Topic / fallback question<textarea name="FAQ" rows="4" required placeholder="e.g. Plans & Upgrades"><?php echo $editing ? html_escape($editing->FAQ) : ''; ?></textarea><small>If an answer row has no question, the public FAQ uses this topic text as the question.</small></label>
      <label class="ma-check"><input type="checkbox" name="display" value="1" <?php echo !$editing || (int)$editing->display===1 ? 'checked' : ''; ?>>Visible on website</label>
      <button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing ? 'Save topic' : 'Add topic'; ?></button>
    </form>
  </aside>

  <section class="ma-panel">
    <div class="ma-panel-head"><div><p class="ma-kicker">Database: faq</p><h2>FAQ topics</h2></div><span class="ma-count"><?php echo count($topics); ?> topics</span></div>
    <?php if (!$topics): ?><p class="ma-empty">No FAQ topics found.</p><?php else: ?>
    <div class="ma-table-wrap"><table class="ma-table ma-table-compact"><thead><tr><th>Audience</th><th>Category</th><th>Topic</th><th>Answers</th><th>Status</th><th>Actions</th></tr></thead><tbody>
      <?php foreach ($topics as $topic): ?>
      <tr>
        <td><span class="ma-pill"><?php echo $topic->user_type==='non_subs' ? 'Non-subscriber' : 'Subscriber'; ?></span></td>
        <td><?php echo html_escape($topic->category); ?></td>
        <td><strong><?php echo html_escape(character_limiter(strip_tags((string)$topic->FAQ), 78)); ?></strong><span class="ma-table-sub">ID <?php echo (int)$topic->ID; ?></span></td>
        <td><?php echo (int)$topic->answer_count; ?></td>
        <td><span class="ma-status <?php echo (int)$topic->display===1 ? 'on' : 'off'; ?>"><?php echo (int)$topic->display===1 ? 'Live' : 'Hidden'; ?></span></td>
        <td><div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/faq') . '?edit=' . (int)$topic->ID; ?>">Edit &amp; answers</a><form method="post" action="<?php echo site_url('admin/faq/topic/toggle/'.(int)$topic->ID); ?>"><button class="ma-btn ma-btn-small" type="submit"><?php echo (int)$topic->display===1 ? 'Hide' : 'Show'; ?></button></form></div></td>
      </tr>
      <?php endforeach; ?>
    </tbody></table></div>
    <?php endif; ?>
  </section>
</section>

<?php if ($editing): ?>
<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: faq_answers</p><h2>Answers for “<?php echo html_escape(strip_tags((string)$editing->FAQ)); ?>”</h2></div><span class="ma-count"><?php echo count($answers); ?> answers</span></div>
  <div class="ma-mechanics-grid">
    <div>
      <?php if (!$answers): ?><p class="ma-empty">No answer rows yet. The public FAQ will show the topic as a fallback question with an empty answer.</p><?php else: ?>
      <div class="ma-mini-list">
      <?php foreach ($answers as $answer): ?>
        <article class="ma-answer-row">
          <div><div class="ma-row-title"><strong><?php echo html_escape(trim(strip_tags((string)$answer->question)) !== '' ? strip_tags((string)$answer->question) : strip_tags((string)$editing->FAQ)); ?></strong><span class="ma-status <?php echo (int)$answer->display===1?'on':'off'; ?>"><?php echo (int)$answer->display===1?'Live':'Hidden'; ?></span></div><p><?php echo html_escape(character_limiter(trim(strip_tags(html_entity_decode((string)$answer->answer, ENT_QUOTES, 'UTF-8'))), 180)); ?></p></div>
          <div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/faq').'?edit='.(int)$editing->ID.'&answer='.(int)$answer->ID; ?>">Edit</a><form method="post" action="<?php echo site_url('admin/faq/answers/toggle/'.(int)$editing->ID.'/'.(int)$answer->ID); ?>"><button class="ma-btn ma-btn-small" type="submit"><?php echo (int)$answer->display===1?'Hide':'Show'; ?></button></form><form method="post" data-confirm="Delete this FAQ answer?" action="<?php echo site_url('admin/faq/answers/delete/'.(int)$editing->ID.'/'.(int)$answer->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-danger" type="submit">Delete</button></form></div>
        </article>
      <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
    <aside class="ma-subform">
      <div class="ma-panel-head"><div><p class="ma-kicker">Answer</p><h2><?php echo $answer_editing ? 'Edit answer' : 'Add answer'; ?></h2></div><?php if ($answer_editing): ?><a class="ma-link" href="<?php echo site_url('admin/faq').'?edit='.(int)$editing->ID; ?>">Cancel</a><?php endif; ?></div>
      <form class="ma-form" method="post" action="<?php echo site_url('admin/faq/answers/save'); ?>">
        <input type="hidden" name="topic_id" value="<?php echo (int)$editing->ID; ?>"><input type="hidden" name="id" value="<?php echo $answer_editing ? (int)$answer_editing->ID : 0; ?>">
        <label>Question<textarea name="question" rows="3" placeholder="Leave empty to use the topic text"><?php echo $answer_editing ? html_escape($answer_editing->question) : ''; ?></textarea></label>
        <label>Answer<textarea name="answer" rows="9" required placeholder="Answer text. Existing HTML links are supported."><?php echo $answer_editing ? html_escape($answer_editing->answer) : ''; ?></textarea><small>This preserves the existing database behavior where some FAQ answers contain HTML links.</small></label>
        <label class="ma-check"><input type="checkbox" name="display" value="1" <?php echo !$answer_editing || (int)$answer_editing->display===1 ? 'checked' : ''; ?>>Visible on website</label>
        <button class="ma-btn ma-btn-primary" type="submit"><?php echo $answer_editing ? 'Save answer' : 'Add answer'; ?></button>
      </form>
    </aside>
  </div>
</section>
<?php endif; ?>
