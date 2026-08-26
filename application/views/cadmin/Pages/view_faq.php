<div style="height: 10%;"></div>
<form role="form" method="post" enctype="multipart/form-data" id="channel-category-form">
<fieldset>
 <legend>FAQ CATEGORY:</legend>
<div class="row eq-row">
 	<div class="col-lg-6 vertical-al">
 		<div class="container">
 			<div class="row eq-row">
	 			<div class="col-lg-2 vertical-al captiontextarea">FAQ Category:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea">
	 				<select class="form-control" id="package" name="package" style="width: 241px">
	 					<option value="subs">Subs</option>
	 					<option value="non_subs">Non-subs</option>
						<!-- <option value="4">BASIC-LITE</option>
	 					<option value="3">PICK-ONE</option> -->
	 				</select>
	 			</div>
	 		</div>
 			<!-- <div class="row eq-row">
	 			<div class="col-lg-2 vertical-al captiontextarea">Column:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea">
	 				<select class="form-control" id="column" name="column" style=" width: 241px">
	 					<option value="1">Left column</option>
	 					<option value="2">Mid column</option>
	 					<option value="3">Right column</option>
	 				</select>
	 			</div>
	 		</div> -->
 			<div class="row eq-row">
	 			<div class="col-lg-2 vertical-al captiontextarea">Main Category:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea"><input id="category" type="text" data-toggle="popover" name="category" style="width: 241px;" /></div>
	 		</div>
			<div class="row eq-row">
	 			<div class="col-lg-2 vertical-al captiontextarea">Category/Questions</div>
	 			<div class="col-lg-4 vertical-al captiontextarea"><input id="FAQ" type="text" data-toggle="popover" name="FAQ" style="width: 241px;" /></div>
	 		</div>
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Display:</div>
				<div class="col-lg-4 vertical-al captiontextarea">
					<input id="show" type="radio" name="showhide"  checked="checked" value="1">Show &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<input id="hide" type="radio" name="showhide" value="0">Hide
				</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
			</div>
			 <div style="height: 70px;"></div>
 			<div class="row eq-row">
			 	<div class="col-lg-2 vertical-al captiontextarea">&nbsp;</div>
			 	<!-- <div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div> -->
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
			 	<!-- <div class="col-lg-4 vertical-al">
					<select class="form-control" id="dis" style="width: 200px; font-size: 12px">
						<option value="1">Displayed</option>
						<option value="0">Hidden</option>
					</select>
				</div> -->
	 			<div class="vertical-al captiontextarea justify-content-center" id="Stext" style="width: 11% ">Show FAQ Category:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea">
	 				<select class="form-control" id="sel1" style="width: 200px; font-size: 12px">
	 					<option value="subs">Subs</option>
	 					<option value="non_subs">Non-subs</option>
						<!-- <option value="4">BASIC-LITE</option>
	 					<option value="3">PICK-ONE</option> -->
	 				</select>
	 			</div>
 			</div>
			<div class="row eq-row">
				<div class="col-lg-12 vertical-al">
					<table class="table table-condensed table-hover tblhead">
						<thead>
							<tr class="head">
								<td style="width: 125px;">category</td>
								<td style="width: 80px">user type</td>
								<td style="width: 150px">FAQ category/ Questions</td>
								<!-- <td style="width: 150px">Package allocation</td> -->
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