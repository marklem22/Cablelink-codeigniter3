<!-- Carousel -->
<div id="myCarousel" class="carousel slide">
  <!-- Indicators -->
 <!-- <ol class="carousel-indicators">
  	<?php $ctr=0; ?>
  	<?php foreach($carousel as $banner): ?>
        <li data-target="#myCarousel" data-slide-to="<?php echo $ctr ?>" class="<?php echo ($banner['ID']==0)? 'active':NULL ?>"></li>
        <?php $ctr++; ?>
    <?php endforeach; ?>
  </ol>-->
  <div class="carousel-inner">


  <?php foreach($carousel as $banner): ?>
        <div class="item <?php echo ($banner['display_order']==1)? 'active':NULL ?>">
        <?php if($banner['banner_link_target'] == '_blank'): ?>
        	 <a href="<?php echo $banner['banner_link'] ?>" target="<?php echo $banner['banner_link_target'] ?>">
        <?php else: ?>
        	<a href="<?php echo base_url().$banner['banner_link'] ?>" target="<?php echo $banner['banner_link_target'] ?>">
        <?php endif ?>
          <img id="<?php echo $banner['name'] ?>" title="<?php echo $banner['title'] ?>" 
            src="<?php echo base_url().'assets/img/carousel/'.$banner['img_name_bg'];?>" class="img-responsive"/>
          </a>
        </div>
  <?php endforeach; ?>


  </div>
  <!-- Controls -->
  <a class="left carousel-control" href="#myCarousel" data-slide="prev">
    <span class="glyphicon glyphicon-menu-left"></span>
  </a>
  <a class="right carousel-control" href="#myCarousel" data-slide="next">
    <span class="glyphicon glyphicon-menu-right"></span>
  </a>  
</div>
<!-- /.carousel -->
