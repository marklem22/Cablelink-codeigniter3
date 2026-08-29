<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$drawer_id = isset($drawer_id) ? (string) $drawer_id : 'admin-editor';
$drawer_title = isset($drawer_title) ? (string) $drawer_title : 'Editor';
$drawer_kicker = isset($drawer_kicker) ? (string) $drawer_kicker : 'Content editor';
$drawer_class = isset($drawer_class) ? trim((string) $drawer_class) : '';
$drawer_return = isset($drawer_return) ? trim((string) $drawer_return) : '';
$drawer_open = !empty($drawer_open);
?>
<div class="ma-drawer ma-modal<?php echo $drawer_class !== '' ? ' ' . html_escape($drawer_class) : ''; ?>" id="<?php echo html_escape($drawer_id); ?>" data-admin-drawer<?php echo $drawer_return !== '' ? ' data-admin-drawer-return="' . html_escape($drawer_return) . '"' : ''; ?> aria-hidden="true" hidden<?php echo $drawer_open ? ' data-admin-drawer-open-default' : ''; ?>>
  <button class="ma-drawer-backdrop ma-modal-backdrop" type="button" data-admin-drawer-close aria-label="Close editor"></button>
  <section class="ma-drawer-panel ma-modal-panel" role="dialog" aria-modal="true" aria-labelledby="<?php echo html_escape($drawer_id); ?>-title">
    <header class="ma-drawer-head ma-modal-head"><div><p class="ma-kicker"><?php echo html_escape($drawer_kicker); ?></p><h2 id="<?php echo html_escape($drawer_id); ?>-title"><?php echo html_escape($drawer_title); ?></h2></div><button class="ma-btn ma-btn-icon ma-btn-ghost ma-drawer-close" type="button" data-admin-drawer-close><span class="sr-only">Close editor</span><?php echo ma_icon('close', 'h-5 w-5'); ?></button></header>
    <div class="ma-drawer-body ma-modal-body">
