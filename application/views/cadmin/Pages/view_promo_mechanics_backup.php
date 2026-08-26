<div style="height: 10%;"></div>
<form role="form" method="post" enctype="multipart/form-data" id="promo-mechanics-form">
<fieldset>
 <legend>PROMO MECHANICS:</legend>
<div class="row eq-row">
 	<div class="col-lg-6 vertical-al">
 		<div class="container">
 			<div class="row eq-row">
	 			<div class="col-lg-2 vertical-al captiontextarea">Promo:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea">
	 				<select class="form-control" id="promo" name="promo">
	 					<?php foreach ($promo as $results): ?>
	 						<option value="<?php echo  $results['ID'] ?>" ><?php echo  $results['title'] ?></option>
	 					<?php endforeach ;?>
	 				</select>
	 			</div>
	 		</div>
 			<div class="row eq-row">
	 			<div class="col-lg-2 vertical-al captiontextarea">Type:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea">
	 				<select class="form-control" id="type" name="type">
						<option value="text">Text</option>
						<option value="img">Image</option>
						<option value="link">Link</option>
	 				</select>
	 			</div>
	 		</div>
 			<div class="row eq-row">
	 			<div class="col-lg-2 vertical-al captiontextarea">Mechanics:</div>
				<div class="col-lg-4 vertical-al captiontextarea"> <textarea rows="2" cols="20" name="mechanics" id="mechanics" form="promo-mechanics-form"></textarea></div>
	 		</div>
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Url:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="url" type="text" data-toggle="popover" name="url" /></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
			</div>
 			<div class="row eq-row">
	 			<div class="col-lg-4 vertical-al captiontextarea"><button type="button" class="btn btn-warning btnsize-sud" id="btn_cancel" style="float: right;">Cancel</button></div>
	 			<div class="col-lg-2 vertical-al captiontextarea"><button type="submit" name="" class="btn btn-warning btnsize-sud" style="float: left;">Save</button></div>
	 		</div>
 		</div>
 	</div>
 	<div class="col-lg-6 vertical-al">
 		<div class="container">
 			<div class="row eq-row">
	 			<div class="col-lg-2 vertical-al captiontextarea">Promo:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea">
	 				<select class="form-control" id="sel1" style="width: 200px; font-size: 12px">
	 					<?php foreach ($promo as $results): ?>
	 						<option value="<?php echo  $results['ID'] ?>" ><?php echo  $results['title'] ?></option>
	 					<?php endforeach; ?>
	 				</select>
	 			</div>
 			</div>
			<div class="row eq-row">
				<div class="col-lg-12 vertical-al">
					<table class="table table-condensed table-hover tblhead">
						<thead>
							<tr class="head">
								<td style="width: 30px;">Number</td>
								<td style="width: 150px">Mechanics</td>
								<td style="width: 80px">type</td>
								<td style="width: 150px">URL</td>
								<td>&nbsp;</td>
							</tr>
						</thead>
					</table>
				</div>
			</div>
			<div class="row eq-row">
				<div class="col-lg-12 vertical-al">
					<div class="tbldivbody">
						<table class="table table-condensed table-hover table-bordered tblbody">	
							<tbody id="showdata">
							<!--?php foreach($carouseldata as $banner): ?-->

							<!--?php endforeach; ?-->
							</tbody>
						</table>
					</div>
				</div>
			</div>
 		</div>
 	</div>
</div>
</fieldset>
<input type="text" name="hid" id="hid" hidden>
</form>