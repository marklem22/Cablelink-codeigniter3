<div style="height: 10%;"></div>
<form role="form" method="post" enctype="multipart/form-data" id="faq-form">
<fieldset>
 <legend>FAQ CONTENT:</legend>
<div class="row eq-row">
 	<div class="col-lg-6 vertical-al">
 		<div class="container">
 			<div class="row eq-row">
	 			<div class="col-lg-2 vertical-al captiontextarea">Package:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea">
	 				<select class="form-control" id="package" name="package">
						<option value="subs">Subs</option>
	 					<option value="non_subs">Non-subs</option>
						<!-- <option value="4">BASIC-LITE</option>
	 					<option value="3">PICK-ONE</option> -->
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
	 			<div class="col-lg-2 vertical-al captiontextarea">FAQ:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea">
	 				<select class="form-control" id="column" name="column">
	 			
	 				</select>
				</div>
	 		</div>
 			<div class="row eq-row">
	 			<!-- <div class="col-lg-2 vertical-al captiontextarea">Channel name:</div> -->
				<!-- <div class="col-lg-4 vertical-al captiontextarea"><input id="name" type="text" data-toggle="popover" name="name" style="width: 300px;"/></div> -->
				<div class="col-lg-2 vertical-al captiontextarea">Question:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea"><input id="question" type="text" data-toggle="popover" name="question" style="width:300px;"/></div>
	 		</div>
 			<div class="row eq-row">
	 			<div class="col-lg-2 vertical-al captiontextarea">Answer:</div>
				<div class="col-lg-10 vertical-al captiontextarea"> <textarea rows="2" cols="20" name="answer" id="answer" form="faq-form" style="width:250px; "></textarea></div>	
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
 			<!-- <div class="row eq-row">
	 			<div class="col-lg-2 vertical-al captiontextarea">Price:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea"><input id="price" type="text" data-toggle="popover" name="price" /></div>
	 		</div> -->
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
	 					<option value="subs">Subs</option>
	 					<option value="non_subs">Non-subs</option>
						<!-- <option value="4">BASIC-LITE</option>
	 					<option value="3">PICK-ONE</option> -->
	 				</select>
	 			</div>
	 			<div class="vertical-al captiontextarea justify-content-center"  id="Stext2" style="width: 10% !important;">Show Category:</div>
	 			<div class="vertical-al captiontextarea">
	 				<select class="form-control" id="selcat" style="width: 200px; font-size: 12px">

	 				</select>
	 			</div>
				
 			</div>

			<div class="row eq-row">
				<div class="vertical-al captiontextarea justify-content-center"  id="Stext3" style="width: 10% !important;">Show questions</div>
	 			<div class="vertical-al captiontextarea">
	 				<select class="form-control" id="selcat2" style="width: 100%; font-size: 12px">

	 				</select>
	 			</div>
			</div>

			<div class="row eq-row">
				<div class="col-lg-12 vertical-al">
					<table class="table table-condensed table-hover tblhead" style="width:100%">
						<thead>
							<tr class="head">
								<td style="width: 300px;">Question</td>
								<td style="width: 100px">Answer</td>
								<!--<td style="width: 80px">Price</td>
								<td style="width: 130px">Availablity in some area</td>-->
								<td>&nbsp;</td>
							</tr>
						</thead>
					</table>
				</div>
			</div>
			<div class="row eq-row">
				<div class="col-lg-12 vertical-al">
					<div class="tbldivbody" style="width:100%">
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