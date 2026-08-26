<?php $path = trim($this->uri->uri_string(), '/'); ?>
<aside class="ma-sidebar">
<a class="ma-brand" href="<?php echo site_url('admin'); ?>"><span class="ma-brand-mark">CL</span><span><strong>Cablelink</strong><small>Website Admin</small></span></a>
<nav class="ma-nav">
<p class="ma-nav-label">Overview</p>
<a class="<?php echo $path === 'admin' ? 'active' : ''; ?>" href="<?php echo site_url('admin'); ?>"><span class="ma-nav-icon">D</span>Dashboard</a>

<p class="ma-nav-label">Homepage</p>
<a class="<?php echo strpos($path, 'admin/carousel') === 0 ? 'active' : ''; ?>" href="<?php echo site_url('admin/carousel'); ?>"><span class="ma-nav-icon">C</span>Carousel</a>
<a class="<?php echo strpos($path, 'admin/promos') === 0 ? 'active' : ''; ?>" href="<?php echo site_url('admin/promos'); ?>"><span class="ma-nav-icon">P</span>Promotions</a>
<a class="<?php echo strpos($path, 'admin/tvc') === 0 ? 'active' : ''; ?>" href="<?php echo site_url('admin/tvc'); ?>"><span class="ma-nav-icon">V</span>TVC Library</a>

<p class="ma-nav-label">Website Content</p>
<a class="<?php echo strpos($path, 'admin/advisories') === 0 ? 'active' : ''; ?>" href="<?php echo site_url('admin/advisories'); ?>"><span class="ma-nav-icon">A</span>Advisories</a>
<a class="<?php echo strpos($path, 'admin/faq') === 0 ? 'active' : ''; ?>" href="<?php echo site_url('admin/faq'); ?>"><span class="ma-nav-icon">?</span>FAQ</a>
<a class="<?php echo strpos($path, 'admin/offices') === 0 ? 'active' : ''; ?>" href="<?php echo site_url('admin/offices'); ?>"><span class="ma-nav-icon">O</span>Offices</a>
<a class="<?php echo strpos($path, 'admin/careers') === 0 ? 'active' : ''; ?>" href="<?php echo site_url('admin/careers'); ?>"><span class="ma-nav-icon">J</span>Careers</a>
<a class="<?php echo strpos($path, 'admin/troubleshooting') === 0 ? 'active' : ''; ?>" href="<?php echo site_url('admin/troubleshooting'); ?>"><span class="ma-nav-icon">T</span>Troubleshooting</a>
<a class="<?php echo strpos($path, 'admin/payment-partners') === 0 ? 'active' : ''; ?>" href="<?php echo site_url('admin/payment-partners'); ?>"><span class="ma-nav-icon">P</span>Payment Partners</a>
<a class="<?php echo strpos($path, 'admin/service-areas') === 0 ? 'active' : ''; ?>" href="<?php echo site_url('admin/service-areas'); ?>"><span class="ma-nav-icon">S</span>Service Areas</a>
<a class="<?php echo strpos($path, 'admin/privacy') === 0 ? 'active' : ''; ?>" href="<?php echo site_url('admin/privacy'); ?>"><span class="ma-nav-icon">N</span>Privacy Notice</a>

<p class="ma-nav-label">Catalog</p>
<a class="<?php echo strpos($path, 'admin/channels') === 0 ? 'active' : ''; ?>" href="<?php echo site_url('admin/channels'); ?>"><span class="ma-nav-icon">#</span>Channel Lineup</a>
<a class="<?php echo strpos($path, 'admin/catalog') === 0 ? 'active' : ''; ?>" href="<?php echo site_url('admin/catalog'); ?>"><span class="ma-nav-icon">$</span>Plans &amp; Cable TV</a>

<p class="ma-nav-label">Customer Data</p>
<a class="<?php echo strpos($path, 'admin/applications') === 0 ? 'active' : ''; ?>" href="<?php echo site_url('admin/applications'); ?>"><span class="ma-nav-icon">R</span>Applications</a>
</nav>
<div class="ma-sidebar-note"><strong>Single admin UI</strong><br>These pages edit the same existing Cablelink tables used by the public modern website. The old admin editors are no longer linked from this dashboard.</div>
</aside>
