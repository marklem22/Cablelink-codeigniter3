<script>
	$(function(){
		//load a map when page loads
		appendHtml('offices/load_map',null,{map_id:2},'.map-container',false);
		//set the tab that actives
		activeMap(2);
		
		$('.map-btn').on('click',function(){
			var mapID=$(this).attr('id');
			appendHtml('offices/load_map',null,{map_id:mapID},'.map-container',false);
			activeMap(mapID);
		});
		$('.map-opt').on('change',function(){
			var mapID=$(this).val();
			appendHtml('offices/load_map',null,{map_id:mapID},'.map-container',false);
			activeMap(mapID);
		});
    });
	
	function activeMap(tab){
		//remove active map
		$('.map-btn').removeClass('map-active');
		//then make this tab an active 
		$('#'+tab).addClass('map-active');
		$('.map-opt').find('option[value="'+tab+'"]').attr('selected', 'selected');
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