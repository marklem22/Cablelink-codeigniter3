<style>
.alert{
    position:fixed;
    top: 50px; 
    right: 0px; 
    width: auto;
    z-index:9999; 
    border-radius:2px;
}
</style>
<div class="alert alert-<?=$alert_type?> fade in" style="margin-bottom:-1px">
    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
    <span><?=$content?></span>&nbsp;
</div>
<script>
	window.setTimeout(function() {
		$(".alert").fadeOut(500, function() {
			$(".alert").remove();
		});
	}, 5000);
</script>