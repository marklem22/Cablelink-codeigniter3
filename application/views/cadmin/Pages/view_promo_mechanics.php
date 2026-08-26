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
	 			<div class="col-lg-2 vertical-al captiontextarea"  style="display: flex; align-items: flex-start;">Mechanics:</div>
				<div class="col-lg-10 vertical-al captiontextarea"> <textarea rows="2" cols="20" name="mechanics" id="mechanics" form="promo-mechanics-form"></textarea></div>
	 		</div>
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Url:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="url" style="width:310px" type="text" data-toggle="popover" name="url" /></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
			</div>
			<div style="height: 70px;"></div>
 			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea" style="/!*width:16% !important*/">&nbsp;</div>
				<!-- <div class="col-lg-4 vertical-al captiontextarea">&nbsp;</div> -->
	 			<div class="col-lg-4 vertical-al captiontextarea" style="display:inline-block;">
					<button type="button" class="btn btn-warning btnsize-sud" id="btn_cancel" style="float: left;">Cancel</button>&nbsp&nbsp
	 				<button type="submit" name="" class="btn btn-warning btnsize-sud" style="float: right;">Save</button>
				</div>
	 		</div>
 		</div>
 	</div>
 	<div class="col-lg-6 vertical-al">
 		<div class="container">
 			<div class="row eq-row">
	 			<!-- <div class="col-lg-2 vertical-al captiontextarea">Promo:</div> -->
	 			<div class="vertical-al captiontextarea justify-content-center" id="Stext" style="width:7% ">Promo:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea">
	 				<select class="form-control" id="sel1" style="width: 200px; font-size: 12px;">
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
								<td style="width: 318px">Mechanics</td>
								<td style="width: 80px">type</td>
								<td style="width: 100px">URL</td>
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