<script>
	$(document).ready(function() {
		//load the login first
		<?php if( (!isset($_GET['tab']) || $_GET['tab']!='register' ) || $_GET['tab']=='login'):?>
			
			activeTab('login');
			appendHtml('mylink/load_login','?tab=login','.login-tab-body',false);
			
			
		<?php elseif($_GET['tab']=='register'):?>
		
			activeTab('register');
			appendHtml('mylink/load_register','?tab=register','.login-tab-body',false);
			
		<?php endif?>
		
		$('.mylink-tab').on('click',function(e){
			e.preventDefault();
			var url = $(this).data('url');
			var href = $(this).attr('href');
			var text= $(this).text();
			//tab active and inactive
			activeTab(text)
			//form manipulation
			appendHtml(url,href,'.login-tab-body',true);

        });
		// Revert to a previously saved state
		window.addEventListener('popstate', function(e) {
			var tab=getQueryParam('tab');
			if(tab===false){
				tab='login';
			}
			activeTab(tab)
			appendHtml('mylink/load_'+tab,'?tab'+tab,'.login-tab-body',false);
			
		});
		
		$(document).on('submit','.login-form',function(event){
			event.preventDefault();
			
			var form=$(this).data('form');
			
			SubmitMylink('<?php echo base_url().'mylink/'; ?>'+form,$(this).serializeArray(),'btn-'+form,'Logging in..','Login');
		});
		
		$(document).on('submit','.register-form',function(event){
			event.preventDefault();
			
			var form=$(this).data('form');
			
			SubmitMylink('<?php echo base_url().'mylink/'; ?>'+form,$(this).serializeArray(),'btn-'+form,'Registering...','Register');
		});
	}); 
	
	function activeTab(tab){
		if(tab=='Log in' || tab=='login'){
			$('.login-tab').addClass('login-tab-active');
			$('.login-tab-active').removeClass('login-tab');
			$('.register-tab-active').addClass('register-tab');
			$('.register-tab').removeClass('register-tab-active');
		}
		if(tab=='Sign up' || tab=='register'){
			$('.register-tab').addClass('register-tab-active');
			$('.register-tab-active').removeClass('register-tab');
			$('.login-tab-active').addClass('login-tab');
			$('.login-tab').removeClass('login-tab-active');
			
		}
	}
	
	function appendHtml(url,href,appendTo,addEntry){
		$.ajax({
				url: url,
				type: 'GET',
				data: '',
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
				},
				complete: function(){
					$('[data-toggle="popover"]').popover({ trigger: 'focus',placement: 'auto', delay: {show: 100, hide: 100}});
					
					$('.form-control').on('keypress',function(){
						$(this).closest('.form-group').removeClass('has-error').removeClass('has-feedback');
						$(this).attr('data-content',null);
						$(this).popover('hide');
					});
				}
		});
	}
	
	function SubmitMylink(formAction,formData,btn,btnTextBefore,btnTextAfter){
		$.ajax({
				url: formAction,
				type: 'POST',
				data: formData,
				beforeSend: function(){
					disableBtn(btn,btnTextBefore);
				},
				success: function(html){
					var obj = $.parseJSON(html);
					$.each(obj, function(key,value){
						var elem=$("[name='"+ key +"']");//get every elem using their name
						var helpElem=$("[id='"+ key +"']");//get every elem using their id
						if(!value){//if error returns no value
							elem.closest('.form-group').removeClass('has-error has-feedback');//find the closest parent/elem and remove these classes
							elem.attr('data-toggle','popover').attr('data-content',null);
							helpElem.parent('div.help-container').removeClass('alert alert-danger');
							helpElem.text('');
						}else{
							elem.closest('.form-group').addClass('has-error has-feedback');//find the closest parent/elem and add these classes
							elem.attr('data-toggle','popover').attr('data-content',value);
							helpElem.parent('div.help-container').addClass('alert alert-danger');
							helpElem.text(value);
						}
						if(key==='refresh_form'){
							$('#'+value)[0].reset();   
						}
						if(key==='reload_page' && value===true){
							 window.location.reload(true);
						}
						if(key==='reload_page' && value!=true){
							 window.location.href = value;
						}
					});
				},
				complete: function() {
					resetBtn(btn,btnTextAfter);
				}
		});
	}
</script>