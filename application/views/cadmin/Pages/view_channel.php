<div style="height: 10%;"></div>
<form role="form" method="post" enctype="multipart/form-data" id="channel-form">
<fieldset>
 <legend>CHANNEL:</legend>
<div class="row eq-row">
 	<div class="col-lg-6 vertical-al">
 		<div class="container">
 			<div class="row eq-row">
	 			<div class="col-lg-2 vertical-al captiontextarea">Package:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea">
	 				<select class="form-control" id="package" name="package">
	 					<option value="1">BASIC</option>
	 					<option value="2">BASIC-PLUS</option>
						<option value="4">BASIC-LITE</option>
	 					<option value="3">PICK-ONE</option>
	 				</select>
	 			</div>
	 		</div>
 			<div class="row eq-row">
	 			<div class="col-lg-2 vertical-al captiontextarea">Category:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea">
	 				<select class="form-control" id="categ" name="categ">
	 				</select>
	 			</div>
	 		</div>
 			<div class="row eq-row">
	 			<!--div class="col-lg-2 vertical-al captiontextarea">Column:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea">
	 				<select class="form-control" id="column" name="column">
	 					<option value="1">Left column</option>
	 					<option value="2">Mid column</option>
	 					<option value="3">Right column</option>
	 				</select>
	 			</div-->
	 		</div>
 			<div class="row eq-row">
	 			<!-- <div class="col-lg-2 vertical-al captiontextarea">Channel name:</div> -->
				<!-- <div class="col-lg-4 vertical-al captiontextarea"><input id="name" type="text" data-toggle="popover" name="name" style="width: 300px;"/></div> -->
				<div class="col-lg-2 vertical-al captiontextarea"  style="display: flex; align-items: flex-start;">Channel name:</div>
				<div class="col-lg-10 vertical-al captiontextarea"> <textarea rows="2" cols="20" name="name" id="name" form="channel-form"></textarea></div>
	 		</div>
 			<div class="row eq-row">
	 			<div class="col-lg-2 vertical-al captiontextarea">Channel No.:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea"><input id="channelno" type="text" data-toggle="popover" name="channelno" /></div>
	 		</div>
 			<div class="row eq-row">
	 			<div class="col-lg-2 vertical-al captiontextarea">Area Availability:</div>
				<div class="col-lg-4 vertical-al captiontextarea">
					<input id="yes" type="radio" name="avail" value="0" checked="checked">Available &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<input id="no"  type="radio" name="avail" value="1">Not Available
				</div>
	 		</div>
 			<div class="row eq-row">
	 			<div class="col-lg-2 vertical-al captiontextarea">Price:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea"><input id="price" type="text" data-toggle="popover" name="price" /></div>
	 		</div>
			<div style="height: 70px;"></div>
 			<div class="row eq-row">
			 	<div class="col-lg-2 vertical-al captiontextarea">&nbsp;</div>
	 			<div class="col-lg-4 vertical-al captiontextarea" style="display:inline-block">
					<button type="button" class="btn btn-warning btnsize-sud" id="btn_cancel" style="float: left;">Cancel</button>&nbsp&nbsp
	 				<button type="submit" name="" class="btn btn-warning btnsize-sud" style="float: right;">Save</button>
				</div>
	 		</div>
 		</div>
 	</div>
 	<div class="col-lg-6 vertical-al">
 		<div class="container">
 			<div class="row eq-row" id="table-options">
	 			<div class="vertical-al captiontextarea justify-content-center"  id="Stext" style="width: 11% ">Show package:</div>
	 			<div class="vertical-al captiontextarea" style="width: 29.8% !important;">
	 				<select class="form-control" id="sel1" style="width: 200px; font-size: 12px">
	 					<option value="1">BASIC</option>
	 					<option value="2">BASIC-PLUS</option>
						<option value="4">BASIC-LITE</option>
	 					<option value="3">PICK-ONE</option>
	 				</select>
	 			</div>
	 			<div class="vertical-al captiontextarea justify-content-center"  id="Stext2" style="width: 10% !important;">Show Category:</div>
	 			<div class="vertical-al captiontextarea">
	 				<select class="form-control" id="selcat" style="width: 200px; font-size: 12px">

	 				</select>
	 			</div>
 			</div>
			<div class="row eq-row">
				<div class="col-lg-12 vertical-al">
					<table class="table table-condensed table-hover tblhead">
						<thead>
							<tr class="head">
								<td style="width: 150px;">Channel Name</td>
								<td style="width: 100px">Channel No.</td>
								<td style="width: 80px">Price</td>
								<td style="width: 130px">Availablity in some area</td>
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