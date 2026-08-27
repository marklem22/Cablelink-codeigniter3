<?php
defined('BASEPATH') OR exit('No direct script access allowed');
if (empty($pagination) || !is_array($pagination)) return;
$total = max(0, (int) $pagination['total']);
$page = max(1, (int) $pagination['page']);
$per_page = max(1, (int) $pagination['per_page']);
$total_pages = max(1, (int) ceil($total / $per_page));
$page = min($page, $total_pages);
$page_param = isset($pagination['page_param']) ? $pagination['page_param'] : 'page';
$per_page_param = isset($pagination['per_page_param']) ? $pagination['per_page_param'] : 'per_page';
$base_url = $pagination['base_url'];
$query = isset($pagination['query']) && is_array($pagination['query']) ? $pagination['query'] : array();
$label = isset($pagination['label']) ? $pagination['label'] : 'records';
$url_for = function($target) use ($base_url, $query, $page_param) {
    $params = $query;
    $params[$page_param] = max(1, (int) $target);
    return $base_url . ($params ? '?' . http_build_query($params) : '');
};
$from = $total ? (($page - 1) * $per_page) + 1 : 0;
$to = min($total, $page * $per_page);
$start = max(1, $page - 2);
$end = min($total_pages, $page + 2);
?>
<nav class="ma-pagination" aria-label="Pagination">
  <p>Showing <?php echo $from; ?>&ndash;<?php echo $to; ?> of <?php echo $total; ?> <?php echo html_escape($label); ?></p>
  <div class="ma-pagination-controls">
    <div class="ma-pagination-links">
      <?php if ($page > 1): ?><a class="ma-pagination-link" href="<?php echo $url_for($page - 1); ?>"><?php echo ma_icon('chevron-left', 'h-4 w-4'); ?><span>Previous</span></a><?php else: ?><span class="ma-pagination-link is-disabled"><?php echo ma_icon('chevron-left', 'h-4 w-4'); ?><span>Previous</span></span><?php endif; ?>
      <?php if ($start > 1): ?><a class="ma-pagination-link ma-pagination-number" href="<?php echo $url_for(1); ?>">1</a><?php if ($start > 2): ?><span class="ma-pagination-ellipsis">&hellip;</span><?php endif; ?><?php endif; ?>
      <?php for ($number = $start; $number <= $end; $number++): ?><a class="ma-pagination-link ma-pagination-number <?php echo $number === $page ? 'is-current' : ''; ?>" href="<?php echo $url_for($number); ?>"<?php echo $number === $page ? ' aria-current="page"' : ''; ?>><?php echo $number; ?></a><?php endfor; ?>
      <?php if ($end < $total_pages): ?><?php if ($end < $total_pages - 1): ?><span class="ma-pagination-ellipsis">&hellip;</span><?php endif; ?><a class="ma-pagination-link ma-pagination-number" href="<?php echo $url_for($total_pages); ?>"><?php echo $total_pages; ?></a><?php endif; ?>
      <?php if ($page < $total_pages): ?><a class="ma-pagination-link" href="<?php echo $url_for($page + 1); ?>"><span>Next</span><?php echo ma_icon('chevron-right', 'h-4 w-4'); ?></a><?php else: ?><span class="ma-pagination-link is-disabled"><span>Next</span><?php echo ma_icon('chevron-right', 'h-4 w-4'); ?></span><?php endif; ?>
    </div>
    <form class="ma-pagination-size" method="get" action="<?php echo html_escape($base_url); ?>">
      <?php foreach ($query as $key => $value): if ($key === $page_param || $key === $per_page_param || $value === '') continue; ?><input type="hidden" name="<?php echo html_escape($key); ?>" value="<?php echo html_escape($value); ?>"><?php endforeach; ?>
      <label><span class="sr-only">Records per page</span><select name="<?php echo html_escape($per_page_param); ?>" data-admin-auto-submit><?php foreach (array(10,20,25,50) as $size): ?><option value="<?php echo $size; ?>" <?php echo $size === $per_page ? 'selected' : ''; ?>><?php echo $size; ?> / page</option><?php endforeach; ?></select></label>
    </form>
  </div>
</nav>