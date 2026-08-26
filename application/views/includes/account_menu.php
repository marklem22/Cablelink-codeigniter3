<div class="btn-group account-menu">
  <a href="<?=base_url()?>account" class="btn <?php echo ($class=='account') ? 'btn-primary' : 'btn-default' ?> acc-menu" title="Login Information">
  	<span class="icon-gear account_icon"></span> 
    <span class="account_caption">&nbsp;Login Information</span>
   </a>
  <a href="<?=base_url()?>profile" class="btn <?php echo ($class=='profile') ? 'btn-primary' : 'btn-default' ?> acc-menu" title="Profile">
  	<span class="icon-info-sign account_icon"></span>
    <span class="account_caption">&nbsp;Profile</span>
  </a>
  <a href="<?=base_url()?>account" class="btn btn-default acc-menu" title="My Account">
  	<span class="icon-lock"></span> 
    <span class="account_caption">&nbsp;My Account</span>
  </a>
  <a href="<?=base_url()?>profile" class="btn btn-default acc-menu" title="Subscription">
  	<span class="icon-rss account_icon"></span> 
    <span class="account_caption">&nbsp;Subscriptions</span>
  </a>
</div>