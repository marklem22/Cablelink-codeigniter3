<div class="promo-background" style="background-image: url('<?php echo base_url().'assets/img/promo/'.$promo['img_bg'] ?>')">
	<div class="container view-promo" >
        <div class="row">
            <div class="col-md-6">
                <img class="promo-img" src="<?php echo base_url().'assets/img/promo/'.$promo['img_home'] ?>" />
                <div style="padding:10px">
                    <div class="fb-share-button" 
                    	data-href="<?php echo base_url()?>promo/view_promo/<?php echo $promo['ID'] ?>" 
                        data-layout="button" data-mobile-iframe="true">
                        	<a class="fb-xfbml-parse-ignore" target="_blank" 
                            href="https://www.facebook.com/sharer/sharer.php?u=https%3A%2F%2Fcablelink.com.ph%2Fpromo%2Fview_promo%2F<?php echo $promo['ID'] ?>&amp;src=sdkpreparse">Share</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div style="padding:10px; text-align:justify">
		    <?php
		      if($promo['ID']!=22){
                	echo '<p class="mechanics-title">Mechanics</p>';
		      }else{
			echo '<p class="mechanics-title-viu">Claim your PREMIUM ACCESS by filling in your details below :</p>';
		      }
	  	    ?>
                    <ol>
                    <?php foreach($mechanics as $mechanic):?>
                    
                    	<?php switch ($mechanic['type']): case "text": ?>
                        
                        	<li class="li-mechanics"><?php echo $mechanic['mechanics'] ?></li>
                            
                        <?php break; case "img": ?>
                        
                        	<img width="600px" title="<?php echo $mechanic['mechanics'] ?>" src="<?php echo base_url().'assets/img/promo/'.$mechanic['url'] ?>" />
                            
                        <?php break; case "link": ?>
                        
                        	<a class="a-mechanics" href="<?php echo base_url().$mechanic['url']?>"><?php echo $mechanic['mechanics'] ?></a>
                            
                        <?php endswitch?>
                        
                    <?php endforeach?>
                    </ol>
		    <?php
		      if($promo['ID']==22){
			 echo '
 			     <form role="form" id="promo-form">
			     <div class="row">
                    	     <div class="col-sm-9">
                        	<div class="form-group">
					<label>Account Name</label>    
                             		<input type="text" name="account_name" class="form-control" data-toggle="popover" data-content=""/> 
                        	</div>
                       		<div class="form-group">  
					<label>Account Number</label>  
                             		<input type="text" name="account_number" class="form-control" data-toggle="popover" data-content=""/> 
                       		</div>
				<div class="form-group">
					<label>Contact Number</label>  
                        		<input type="text" name="contact" class="form-control" data-toggle="popover" data-content=""/> 
                        	</div>
				<div class="form-group">    
					<label>Email Address</label>
                       			<input type="text" name="email" class="form-control" data-toggle="popover" data-content=""/> 
                        	</div>
				
				<div class="form-group">
               		       		<button type="submit" class="btn btn-orange btn-submit" style="width:100%">SUBMIT</button>
				</div> 
               		    </div>
			    </div>
			    </form>';
		   }
		  ?>
                    <a class="btn btn-orange" style="margin-left:20px" href="<?php echo base_url().'promo' ?>"><span class="icon-backward"></span> View other promos</a>
                </div>
            </div> 
        </div>
    </div>
</div>
