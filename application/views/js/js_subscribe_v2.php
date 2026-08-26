<script>
	$(document).ready(function() {
		//load the login first
		<?php if( (!isset($_GET['cat']) || ($_GET['cat']!='bundle' && $_GET['cat']!='internet') ) || $_GET['cat']=='cabletv'):?>
			appendHtml('subscribe_v2/cabletv','?cat=login','.form-content',false);
			selectSelect('login');
			
		<?php else:?>
			appendHtml('subscribe_v2/<?php echo $_GET['cat']?>','?cat=<?php echo $_GET['cat']?>','.form-content',false);
			selectSelect('<?php echo $_GET['cat']?>');
			
		<?php endif?>
		
		$('.prod-cat').on('change',function(e){
			//e.preventDefault();
			var url = $(this).data('url')+this.value;
			var href = '?cat='+this.value;
			
			//form manipulation
			appendHtml(url,href,'.form-content',true);

        });
		// Revert to a previously saved state
		window.addEventListener('popstate', function(e) {
			var cat=getQueryParam('cat');
			if(cat===false){
				cat='cabletv';
			}
			appendHtml('subscribe_v2/'+ cat,'?cat'+ cat,'.form-content',false);
			selectSelect(cat);
		});
		
		$(document).on('click','.addl-addon',function(){
			var numItems = $('.addon-option').length;
			addlAddons('subscribe_v2/addons','.addons-section',numItems);
		});
		
		$(document).on('click','.remove-addon',function(){
			$(this).parents('.addl-container').remove();
		});
		
		$(document).on('change','.addon-option',function(){
			var addon=this.value;
			var optionID=$(this).attr('id');
			addonContent(addon,optionID);
			
		});
		/*
			limit checkbox for trio
		*/
		$(document).on('click','input.trio', function () {
			if ($('.trio:checked').length > 3) {
				this.checked = false;
			}
		});
		/*
			limit checkbox for sen
		*/
		$(document).on('click','input.sen', function () {
			if ($('.sen:checked').length > 6) {
				this.checked = false;
			}
		});
		/*
			limit checkbox for novo
		*/
		$(document).on('click','input.novo', function () {
			if ($('.novo:checked').length > 9) {
				this.checked = false;
			}
		});
		/*
			limit checkbox for dozen
		*/
		$(document).on('click','input.dozen', function () {
			if ($('.dozen:checked').length > 12) {
				this.checked = false;
			}
		});
		/*
			save pickone
		*/
		$(document).on('click','div.btn-save-pickone',function(){
			if($('.pick-one-channels').css('display') == 'block'){
				$('.pick-one-channels').hide("slow");
				$('div.btn-save-pickone').html($('<span></span>',{class:"icon-chevron-down"}));
			}else if($('.pick-one-channels').css('display') == 'none'){
				$('.pick-one-channels').show("slow");
				$('div.btn-save-pickone').html($('<span></span>',{class:"icon-chevron-up"}));
			}
			
		});
    });
	
	function selectSelect(val){
		$('.prod-cat option[value='+ val +']').prop('selected', true) 
	}
	
	function appendHtml(url,href,appendTo,addEntry){
		$.ajax({
			url: url,
			type: 'GET',
			data: '',
			success: function(html){
				$(appendTo).html(html);
				
				if(addEntry == true) {
					// Add History Entry using pushState
					history.pushState(null, null, href);
				}
			},
			complete: function(){
			}
		});
	}
	
	function addlAddons(url,appendTo,addlAddons){
		$.ajax({
			url: url,
			type: 'POST',
			data: {count:addlAddons},
			success: function(html){
				$(appendTo).append(html);
			},
			complete: function(){
			}
		});
	}
	function addonContent(addon,appendTo){
		var url='subscribe/load_addon';
		$.ajax({
			url: url,
			type: 'POST',
			data: {addonType:addon},
			success: function(html){
				$('#'+appendTo).parents('div.row').find('div.addon-content').html(html);
				//$('#'+appendTo).parent('div.form-group').next('div.addon-content').html(html);
			}
		});
	}
</script>