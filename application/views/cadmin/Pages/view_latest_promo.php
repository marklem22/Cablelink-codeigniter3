<div style="height: 10%;"></div>
<form role="form" method="post" enctype="multipart/form-data" id="latest-promo-form">
<fieldset>
<legend>LATEST PROMO:</legend>
<div class="row eq-row">								
	<div class="col-lg-6 vertical-al">
		<div class="container">
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Name:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="name" type="text" data-toggle="popover" name="name" style="width:250px;"/></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
			</div>
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Title:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="title" type="text" data-toggle="popover" name="title" style="width:250px;"/></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
			</div>
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea" style="display: flex; align-items: flex-start;">Details:</div>
				<div class="col-lg-10 vertical-al captiontextarea"> <textarea rows="2" cols="20" name="detail" id="detail" form="latest-promo-form" style="width:250px;"></textarea></div>	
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
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Expired:</div>
				<div class="col-lg-4 vertical-al captiontextarea">
					<input id="yes" type="radio" name="yesno"value="1">Yes &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<input id="no" type="radio" name="yesno"  checked="checked"  value="0">No
				</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
			</div>
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Google form:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="google_form" type="text" data-toggle="popover" name="google_form" style="width:250px;"/></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
			</div>
			<div class="row eq-row">
				<div class="col-lg-2 vled shandon angacertical-al captiontextarea">Promo form:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="promo_form" type="text" data-toggle="popover" name="promo_form" style="width:250px;"/></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
			</div>
			<div style="height: 40px;"></div>
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Main IMG:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="mainimg" type="text" data-toggle="popover" name="mainimg" id="mainimg" readonly style="cursor: pointer; width: 250px;"> <input type="file" onchange="document.getElementById('mainimg').value=this.files[0].name;" style="display:none;" id="filebuttonmain" name="filebuttonmain" /></div>
				<div class="col-lg-3 vertical-al captiontextarea"><button type="button" class="btn btn-primary btn-xs" onclick="document.getElementById('filebuttonmain').click();">Choose file</button></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
			</div>	
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">BG IMG:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="bgimg" type="text" data-toggle="popover" name="bgimg" id="bgimg" readonly style="cursor: pointer; width: 250px;"> <input type="file" onchange="document.getElementById('bgimg').value=this.files[0].name;" style="display:none;" id="filebuttonbg" name="filebuttonbg" /></div>
				<div class="col-lg-3 vertical-al captiontextarea"><button type="button" class="btn btn-primary btn-xs" onclick="document.getElementById('filebuttonbg').click();">Choose file</button></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp;</div>
			</div>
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
								<td style="width: 10px">Name</td>
								<td style="width: 10px">Title</td>
								<td style="width: 30px">&nbsp;</td>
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