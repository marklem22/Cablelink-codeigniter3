<script>
	$(document).ready(function(){
    		$("form#login-form").submit(function(e){
        		e.preventDefault();
        		var datafromform = new FormData($(this)[0]);
			        $.ajax({
		                type: 'ajax',
		                method: 'post',
		                url: '<?php echo  base_url() ?>index/login',
		                data:{logdata: datafromform},
		                async: true,
		                dataType: 'json',
		                success: function(html){
		                	alert('po?');
		                }
			        });	
        	});
    });
</script>