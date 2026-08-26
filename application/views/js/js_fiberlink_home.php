<script>

$(function(){
		//load a map when page loads
		appendHtml('fiberlink/load_areas',null,{office_id:1},'.address-container',false);
		//appendHtml('load_areas',null,{office_id:1},'.address-container',false);
		//set the tab that actives
		activeAddress(1);

		$('.int-pkg').css('margin-top', 800)
     		$('.int-pkg').each(function(i) {
     			$(this).delay(300 * i).animate({
        			'marginTop' : "-=770px"		
        		}, 300);
		});


		


		var pkg = '<?php echo (!isset($_GET['pkg'])) ? 'standard': $_GET['pkg'] ?>';
		//alert(pkg );
			if(pkg=='standard'){
				$('.standard').removeClass('hidden');
				$('.best').addClass('hidden');
				$('.spp').addClass('test-active');
				$('.bvp').removeClass('test-active');
			}else{
				$('.best').removeClass('hidden');
				$('.standard').addClass('hidden');
				$('.bvp').addClass('test-active');
				$('.spp').removeClass('test-active');
			
			}		
		

			

		
		$('.area-btn').on('click',function(){
			var officeID=$(this).attr('id');
			appendHtml('internet/load_areas',null,{office_id:officeID},'.address-container',false);
			//appendHtml('load_areas',null,{office_id:officeID},'.address-container',false);
			activeAddress(officeID);
		});
		$('.area-opt').on('change',function(){
			var officeID=$(this).val();
			appendHtml('internet/load_areas',null,{office_id:officeID},'.address-container',false);
			//appendHtml('load_areas',null,{office_id:officeID},'.address-container',false);
			activeAddress(officeID);
		});
		$('.spp').on('click',function(){
			$('.standard').removeClass('hidden');
			$('.best').addClass('hidden');
			$('.spp').addClass('test-active');
			$('.bvp').removeClass('test-active');
		});
		$('.bvp').on('click',function(){
			$('.best').removeClass('hidden');
			$('.standard').addClass('hidden');
			$('.spp').removeClass('test-active');
			$('.bvp').addClass('test-active');
		});

		//from promo
		//$('html,body').animate({
		  //scrollTop: $(window.location.hash).offset().top
		//});
    });
	
	function activeAddress(tab){
		//remove active map
		$('.area-btn').removeClass('area-active');
		//then make this tab an active 
		$('#'+tab).addClass('area-active');
		$('.area-opt').find('option[value="'+tab+'"]').attr('selected', 'selected');
	}
	
	function appendHtml(url,href,formData,appendTo,addEntry){
		$.ajax({
			  url: url,
			  type: 'GET',
			  data: formData,
			  beforeSend: function(){
				  var spinner=$('<span>',{class:'icon-spinner icon-spin'})
				  var div=$('<div>',{class:'loading-container'}).append(spinner);
				  $(appendTo).html(div);
			  },
			  success: function(html){
				  $(appendTo).html(html);
				  
				  if(addEntry == true) {
					  // Add History Entry using pushState
					  history.pushState(null, null, href);
				  }
			  }
		});
	}

</script>