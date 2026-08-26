<!-- requied for daterangepicker -->
<script type="text/javascript" src="<?php echo base_url().'assets/icheck/icheck.js' ?>"></script>
<script type="text/javascript" src="<?php echo base_url().'assets/datepicker/moment.js' ?>"></script>
<script type="text/javascript" src="<?php echo base_url().'assets/datepicker/daterangepicker.js' ?>"></script>
<script>
	$(document).ready(function() {
		//datepicker
		$('input[name="birth_date"]').daterangepicker({
			locale: {
				format: 'YYYY-MM-DD'
			},
			showDropdowns: false,
			singleDatePicker: true,
			//startDate: moment(),
			showWeekNumbers:false
		});
		
		//popover for error
		$('[data-toggle="popover"]').popover({ trigger: 'focus',placement: 'auto', delay: {show: 100, hide: 100}});
		$('.form-control').on('input',function(){
			$(this).closest('.form-group').removeClass('has-error').removeClass('has-feedback');
			$(this).attr('data-content',null);
			$(this).popover('hide');
		});
		
		//when form submit
		$('#subscribe-form').on('submit',function(event){//when form submitted
			event.preventDefault();
			Submit('<?php echo base_url().'subscribe/apply'; ?>',$(this).serializeArray(),'btn-application','SUBMITTING...','SUBMIT');
		})
		
		//load the cabletv first
		var package = '<?php echo (!isset($_GET['package']) || $_GET['package']=='basic495' ) ? 'basic495': $_GET['package'] ?>';
		<?php if( (!isset($_GET['cat']) || ($_GET['cat']!='bundle' && $_GET['cat']!='internet') ) || $_GET['cat']=='cabletv'):?>
			appendHtml('subscribe/cabletv','?cat=cabletv','.form-content',package,false);
			selectSelect('cabletv');
		//load the other
		<?php else:?>
			appendHtml('subscribe/<?php echo $_GET['cat']?>','?cat=<?php echo $_GET['cat']?>','.form-content','<?php echo strtoupper($_GET['internet'])?>'+'-'+package,false);
			selectSelect('<?php echo $_GET['cat']?>');
			
		<?php endif?>
		
		//When changing the service type
		$('.prod-cat').on('change',function(e){
			//e.preventDefault();
			var url = $(this).data('url')+this.value;
			var href = '?cat='+this.value;
			
			//form manipulation
			appendHtml(url,href,'.form-content',null,true);

        });
		// Revert to a previously saved state
		window.addEventListener('popstate', function(e) {
			var cat=getQueryParam('cat');
			if(cat===false){
				cat='cabletv';
			}
			appendHtml('subscribe/'+ cat,'?cat'+ cat,'.form-content',null,false);
			selectSelect(cat);
		});
    });
	
	function selectSelect(val){
		$('.prod-cat option[value='+ val +']').prop('selected', true) 
	}
	
	function appendHtml(url,href,appendTo,package,addEntry){
		$.ajax({
			url: url,
			type: 'GET',
			dataType: 'HTML',
			beforeSend: function(){
				var spinner=$('<span>',{class:'icon-spinner icon-spin'})
				var div=$('<div>',{class:'loading-container'}).append(spinner);
				$(appendTo).html(div);
			},
			success: function(html){
				$(appendTo).html(html);
				$('#'+package).prop( "checked", true );
				
				if(addEntry == true) {
					// Add History Entry using pushState
					history.pushState(null, null, href);
				}
				$("label[name=packagee]").text(package);
			},
			complete: function(){
				//popover
				$('[data-toggle="popover"]').popover({ trigger: 'focus',placement: 'auto', delay: {show: 100, hide: 100}});
				$('.form-control').on('input',function(){
					$(this).closest('.form-group').removeClass('has-error').removeClass('has-feedback');
					$(this).attr('data-content',null);
					$(this).popover('hide');
				});
				
				//icheck
				$('input').iCheck({
					checkboxClass: 'icheckbox_flat-grey',
					radioClass: 'iradio_square-grey',
					increaseArea: '20%' // optional
				  });
			}
		});
	}
</script>