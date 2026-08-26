<!-- jquery.fitvids -->
<script type="text/javascript" src="<?php echo base_url()?>assets/bxslider/plugins/jquery.fitvids.js"></script>
<!-- bxslider js -->
<script type="text/javascript" src="<?php echo base_url()?>assets/bxslider-4-master/dist/jquery.bxslider.js"></script>
<!-- JQInstapics -->
<script type="text/javascript" src="<?php echo base_url()?>assets/jQInstaPics/js/jqinstapics.js"></script>

<script>
	$(document).ready(function(){
		var x = 0;
		var images = new Array("<?php echo base_url().'assets/img/publish/fiberlink2.jpg' ?>","<?php echo base_url().'assets/img/publish/fiberlink_enterprise.jpg' ?>","<?php echo base_url().'assets/img/publish/fiberlink_premium.jpg' ?>","<?php echo base_url().'assets/img/publish/prepaid_home.jpg' ?>");
		var i = setInterval(auto, 6000);
		
		function auto()
  			{
				x++;
				if (x == images.length)
       				x=0;
    				//$("#bigImage").fadeOut(700, function() {
            			//	$("#bigImage").attr('src',images[x]);
				//	$("#bigImage").fadeIn(700);
        			//});
				document.getElementById('bigImage').src=images[x]; 
		 	}


		var smx = 0;
		var smimages = new Array("<?php echo base_url().'assets/img/publish/fiberlink_sm.jpg' ?>","<?php echo base_url().'assets/img/publish/fiberlink_enterprise_sm.jpg' ?>","<?php echo base_url().'assets/img/publish/fiberlink_premium_sm.jpg' ?>","<?php echo base_url().'assets/img/publish/prepaid_home_sm.jpg' ?>");
		var smi = setInterval(smauto, 6000);

		function smauto()
  			{
    				smx++;
    				if (smx == smimages.length)
       				smx=0;
    				//$("#smallImage").fadeOut(700, function() {
            			//	$("#smallImage").attr('src',smimages[smx]);
				//	$("#smallImage").fadeIn(700);
        			//});

    				document.getElementById('smallImage').src=smimages[smx];      
  			}




		/*
			JQInstapics
		*/		
		$("#instagram").jqinstapics({
		  "user_id": "1569186701",
		  "access_token": "1569186701.674061d.e7498b0b962d45d1b6cc341eaee57a15",
		  "count": 6
		});
		
		$(".insta").popover({ trigger: "hover focus" });
		/*
		  popup
		*/
		if (sessionStorage.getItem('advertOnce') !== 'true') {
			plainModal('<?php echo base_url().'index/show_popup';?>');
			sessionStorage.setItem('advertOnce','true');
		}
			 
		$('#advert-once .advert-button').on('click',function(){
			$('#advert-once').hide();
		});
			  
		$('#reset-session').on('click',function(){
			sessionStorage.setItem('advertOnce','');
		});

		
		/*
		  time interval for carousel
		*/
		 $('#myCarousel').carousel({
             		interval: 5000
         	});

		
		 
		/*
		  define carousel size on page loads
		*/
		if ($(window).width() <= 750){
				<?php foreach($carousel as $banner): ?>
				$('#<?php echo $banner['name'] ?>').attr('src','<?php echo base_url().'assets/img/carousel/'.$banner['img_name_sm'] ?>');
				<?php endforeach;?>
			}else{
				<?php foreach($carousel as $banner): ?>
				$('#<?php echo $banner['name'] ?>').attr('src','<?php echo base_url().'assets/img/carousel/'.$banner['img_name_bg'] ?>');
				<?php endforeach;?>
		};
		/*
		  define carousel size on page resize
		*/
		$(window).resize(function(){
			if ($(window).width() <= 750){
				<?php foreach($carousel as $banner): ?>
				$('#<?php echo $banner['name'] ?>').attr('src','<?php echo base_url().'assets/img/carousel/'.$banner['img_name_sm'] ?>');
				<?php endforeach;?>
			}else{
				<?php foreach($carousel as $banner): ?>
				$('#<?php echo $banner['name'] ?>').attr('src','<?php echo base_url().'assets/img/carousel/'.$banner['img_name_bg'] ?>');
				<?php endforeach;?>
			}
		});
		/*
		 	services
		 */
		$('img.service').on('mouseover',function(){
		   var serv=$(this).data('service');
		   $(this).attr('src','<?php echo base_url().'assets/img/icons/'?>'+ serv +'2.png');
		});
		$('img.service').on('mouseout',function(){
		   var serv=$(this).data('service');
		   $(this).attr('src','<?php echo base_url().'assets/img/icons/'?>'+ serv +'.png');
		});
		 /*
		 	bxslider
		 */
		<?php
			$portionName=array('promo','highlights','featured','tvc');
			foreach($portionName as $portion): ?>
			$('div.<?php echo $portion ?>').bxSlider({
			<?php if($portion=='featured' || $portion=='tvc'):?>
				auto:false,
			<?php else:?>
				auto:true,
			<?php endif?>
			autoHover:true,
			pager: false,
			minSlides: 1,
			<?php if($portion=='tvc'):?>
				slideWidth: 800,
				maxSlides: 1,
			<?php else:?>
				slideWidth: 375,
			maxSlides: 3,
			<?php endif?>
			moveSlides: 1,
			slideMargin: 15,
			infiniteLoop: true,
			nextSelector: '#<?php echo $portion ?>-next',
 			prevSelector: '#<?php echo $portion ?>-prev',
			nextText: '<span id="<?php echo $portion ?>-icon-prev" class="icon-prev icon-chevron-sign-right" width="100%"></span>',
       		prevText: '<span id="<?php echo $portion ?>-icon-next" class="icon-prev icon-chevron-sign-left" width="100%"></span>'
			});
			$('.<?php echo $portion ?>-container').on('mouseover',function(){
				$('#<?php echo $portion ?>-next').addClass("slider-hover");
				$('#<?php echo $portion ?>-prev').addClass("slider-hover");
				$('#<?php echo $portion ?>-icon-next').addClass("icon-hover");
				$('#<?php echo $portion ?>-icon-prev').addClass("icon-hover");
			});
			$('.<?php echo $portion ?>-container').on('mouseout',function(){
				$('#<?php echo $portion ?>-next').removeClass("slider-hover");
				$('#<?php echo $portion ?>-prev').removeClass("slider-hover");
				$('#<?php echo $portion ?>-icon-next').removeClass("icon-hover");
				$('#<?php echo $portion ?>-icon-prev').removeClass("icon-hover");
			});
		 <?php endforeach;?>

		
		
	});
</script>
