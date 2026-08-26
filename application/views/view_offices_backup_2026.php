<div class="offices">
	<div>
    	<img width="100%" src="<?php echo base_url().'assets/img/offices/offices.jpg' ?>" />
    </div>
    <div class="container">
    	<div class="offices-title">Satellite Offices</div>
        <div class="row" style="padding:0; margin:0">
        	<div class="col-md-2 visible-sm visible-xs">
            	<div class="form-group">
                	<select class="form-control map-opt">
                        <?php foreach($offices as $office): ?>
                        	<option value="<?php echo $office['ID'] ?>"><?php echo $office['name'] ?></option>
                    	<?php endforeach ?>
                    </select>
                </div>
            </div>
        	<div class="col-md-2 hidden-sm hidden-xs">
            	<?php foreach($offices as $office): ?>
                	<div class="form-group">
                        <a href="javascript:;" class="map-btn" id="<?php echo $office['ID'] ?>"><?php echo $office['name'] ?></a>
                	</div>
                <?php endforeach ?>
            </div>
            <div class="col-md-10">
            	<div class="map-container" style="text-decoration:none; overflow:hidden; height:415px; width:950px; max-width:100%;">
                </div>
            </div>
        </div>
    </div>
</div>
