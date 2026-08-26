<!-- tabcollapse js -->
<script type="text/javascript" src="<?php echo base_url()?>assets/tabcollapse-master/bootstrap-tabcollapse.js"></script>

<script>
	$(document).ready(function() {
		$('#ctv-pkgs-tab').tabCollapse();
		/*
			package selected
		*/
		$('.ctv-pkg').on('click',function(){
			var pkgName =$(this).data('pkg');
			window.history.pushState(null, null, '<?php echo base_url().'cabletv'?>'+'/?pkg='+pkgName);
		});
		/*
			package hovered
		*/
		$('#ctv-pkgs-tab').find('li').on('mouseover',function(){
			$(this).addClass('selected');
		});
		$('#ctv-pkgs-tab').find('li').on('mouseout',function(){
			$(this).removeClass('selected');
		});
		
		$('img.i-choose-plans').on('mousedown',function(){
			var imageFile = $(this).data('img');
			$(this).attr('src','<?php echo base_url().'assets/img/cabletv/'?>'+ imageFile +'2.png');
			$(this).removeClass("shadow");
		});
		$('img.i-choose-plans').on('mouseup',function(){
			var imageFile = $(this).data('img');
			$(this).attr('src','<?php echo base_url().'assets/img/cabletv/'?>'+ imageFile +'.png');
			$(this).addClass("shadow");
		});
			
	});
</script>
