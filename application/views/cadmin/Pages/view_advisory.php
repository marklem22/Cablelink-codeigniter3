<div style="height: 10%;"></div>
<form role="form" method="post" enctype="multipart/form-data" id="latest-advisory-form">
<fieldset>
<legend>ADVISORY:</legend>
<div class="row eq-row">								
	<div class="col-lg-6 vertical-al">
		<div class="container">
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Title:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="title" type="text" data-toggle="popover" name="title" style="width:215px"/></div>
				<!-- <div class="col-lg-4 vertical-al captiontextarea"> <textarea rows="2" cols="20" name="title" id="title" form="latest-advisory-form"></textarea></div> -->
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
			</div>
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Subheading:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="subheading" type="text" data-toggle="popover" name="subheading" style="width:215px"/></div>
				<!-- <div class="col-lg-4 vertical-al captiontextarea"> <textarea rows="2" cols="20" name="subheading" id="subheading" form="latest-advisory-form"></textarea></div> -->
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
			</div>
			<!-- <div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Column:</div>
				<div class="col-lg-4 vertical-al captiontextarea"> <input type="text" name="column" id="column" /></div>	
			</div> -->
			<div class="row eq-row">
	 			<div class="col-lg-2 vertical-al captiontextarea">Column:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea">
	 				<select class="form-control" id="column" name="column" style="width:215px">
	 					<option value="1">Left column</option>
	 					<option value="2">Mid column</option>
	 					<option value="3">Right column</option>
	 				</select>
	 			</div>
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
				<div class="col-lg-2 vertical-al captiontextarea">Expired:</div>
				<div class="col-lg-4 vertical-al captiontextarea">
					<input id="yes" type="radio" name="yesno"value="1">Yes &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<input id="no" type="radio" name="yesno"  checked="checked"  value="0">No
				</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
			</div> -->
			<!-- <div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Google form:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="google_form" type="text" data-toggle="popover" name="google_form" /></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
			</div>
			<div class="row eq-row">
				<div class="col-lg-2 vled shandon angacertical-al captiontextarea">Promo form:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="promo_form" type="text" data-toggle="popover" name="promo_form" /></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
			</div> -->
			<div style="height: 40px;"></div>
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Main IMG:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="mainimg" type="text" data-toggle="popover" name="mainimg" id="mainimg" readonly style="cursor: pointer; width:215px"> <input type="file" onchange="document.getElementById('mainimg').value=this.files[0].name;" style="display:none;" id="filebuttonmain" name="filebuttonmain" /></div>
				<div class="col-lg-3 vertical-al captiontextarea"><button type="button" class="btn btn-primary btn-xs" onclick="document.getElementById('filebuttonmain').click();">Choose file</button></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
			</div>	
			<!-- <div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">BG IMG:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="bgimg" type="text" data-toggle="popover" name="bgimg" id="bgimg" readonly style="cursor: pointer;"> <input type="file" onchange="document.getElementById('bgimg').value=this.files[0].name;" style="display:none;" id="filebuttonbg" name="filebuttonbg" /></div>
				<div class="col-lg-3 vertical-al captiontextarea"><button type="button" class="btn btn-primary btn-xs" onclick="document.getElementById('filebuttonbg').click();">Choose file</button></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
			</div> -->
			<div style="height: 70px;"></div>
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">&nbsp;</div>
				<!-- <div class="col-lg-6 vertical-al captiontextarea">&nbsp;</div> -->
				<div class="col-lg-4 vertical-al captiontextarea" style="display:inline-block;">
				<button type="button" class="btn btn-warning btnsize-sud" id="btn_cancel">Cancel</button>&nbsp;&nbsp;
				<!--button class="btn btn-warning btnsize-sud">Cancel</button-->
				<button  type="submit" name="" class="btn btn-warning btnsize-sud" style="float: right;">Save</button>
				</div>
			</div>	
		</div>	
	</div>
<!--///// table for clatest promos \\\\\-->
	<div class="col-lg-6 vertical-al captiontextarea">
		<div class="container">
			<div class="row eq-row">
				<div class="col-lg-12 vertical-al">

						  <select class="form-control" id="sel1" style="width: 200px; font-size: 12px">
							    <!--option>All</option-->
							    <option value="1">Displayed</option>
							    <option value="0">Hidden</option>
						  </select>

				</div>
			</div>
			<div class="row eq-row">
				<div class="col-lg-12 vertical-al">
					<table class="table table-condensed table-hover tblhead">
						<thead>
							<tr class="head">
								<td style="width: 15px">Title</td>
								<td style="width: 15px">Subheading</td>
								<td style="width: 15px">&nbsp;</td>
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