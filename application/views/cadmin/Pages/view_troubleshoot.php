<div style="height: 10%;"></div>
<form role="form" method="post" enctype="multipart/form-data" id="cabletv-form">
<fieldset>
 <legend>CABLE TV FLYER:</legend>
<div class="row eq-row">
	<div class="col-lg-6 vertical-al">
		<div class="container">
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Troubleshoot:</div>
	 			<div class="col-lg-4 vertical-al captiontextarea">
	 				<select class="form-control" id="package" name="package" style="width:250px">
	 					<option value="CABLE TV">CABLE TV</option>
	 					<option value="INTERNET">INTERNET</option>
						<!-- <option value="4">BASIC-LITE</option>
	 					<option value="3">PICK-ONE</option> -->
	 				</select>
	 			</div>
				<!-- <div class="col-lg-1 vertical-al captiontextarea">&nbsp</div>
				<div class="col-lg-2 vertical-al captiontextarea">Banner link-target:</div>
				<div class="col-lg-3 vertical-al captiontextarea"><input id="bannerlinktarget" type="text" data-toggle="popover" name="bannerlinktarget" style="width:250px"/></div> -->
			</div>
			<!-- <div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Name:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="name" type="text" data-toggle="popover" name="name" style="width:250px"/></div>
			</div>	 -->
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">YOUTUBE LINK:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="title" type="text" data-toggle="popover" name="title" style="width:250px"/></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp</div>
			</div>
			<!-- <div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Banner link:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="bannerlink" type="text" data-toggle="popover" name="bannerlink" style="width:250px"/></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp</div>
			</div> -->
			<!-- <div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Display Order:</div> -->
				<!--<div class="col-lg-4 vertical-al captiontextarea"><input id="displayorder" type="number" min="0" data-toggle="popover"  name="displayorder" style="width: 50px" />--><!--input id="displayorder" type="text" data-toggle="popover"  name="displayorder" onkeypress='return (event.charCode >= 48 && event.charCode <= 57) || event.which == 8 || event.which == 46' /--><!--</div>-->
				<!-- <div class="col-lg-3 vertical-al captiontextarea">&nbsp</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp</div>
			</div> -->
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Display:</div>
				<div class="col-lg-4 vertical-al captiontextarea">
					<input id="show" type="radio" name="showhide"  checked="checked" value="1">Show &nbsp&nbsp&nbsp&nbsp&nbsp
					<input id="hide" type="radio" name="showhide" value="0">Hide
				</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp</div>
			</div>
			<div style="height: 50px;"></div>
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Desktop IMG:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="desktopimg" type="text" data-toggle="popover" name="desktopimg" id="desktopimg" readonly style="cursor: pointer; width:250px;" > <input type="file" onchange="document.getElementById('desktopimg').value=this.files[0].name;" style="display:none;" id="filebuttondesktop" name="filebuttondesktop" /></div>
				<div class="col-lg-3 vertical-al captiontextarea"><button type="button" class="btn btn-primary btn-xs" onclick="document.getElementById('filebuttondesktop').click();">Choose file</button></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp</div>
			</div>	
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">PDF:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="pdf" type="text" data-toggle="popover" name="pdf" id="pdf" readonly style="cursor: pointer; width:250px;" > <input type="file" onchange="document.getElementById('pdf').value=this.files[0].name;" style="display:none;" id="filebuttonpdf" name="filebuttonpdf" /></div>
				<div class="col-lg-3 vertical-al captiontextarea"><button type="button" class="btn btn-primary btn-xs" onclick="document.getElementById('filebuttonpdf').click();">Choose file</button></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp</div>
			</div>	
			<!-- <div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Mobile IMG:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="mobileimg" type="text" data-toggle="popover" name="mobileimg" id="mobileimg" readonly style="cursor: pointer; width:250px;"> <input type="file" onchange="document.getElementById('mobileimg').value=this.files[0].name;" style="display:none;" id="filebuttonmobile" name="filebuttonmobile" /></div>
				<div class="col-lg-3 vertical-al captiontextarea"><button type="button" class="btn btn-primary btn-xs" onclick="document.getElementById('filebuttonmobile').click();">Choose file</button></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp</div>
			</div> -->
			<div style="height: 70px;"></div>
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">&nbsp</div>
				<!-- <div class="col-lg-6 vertical-al captiontextarea">&nbsp</div> -->
				<div class="col-lg-4 vertical-al captiontextarea" style="display:inline-block;">
				<button type="button" class="btn btn-warning btnsize-sud" id="btn_cancel">Cancel</button>&nbsp&nbsp
				<!--button class="btn btn-warning btnsize-sud">Cancel</button-->
				<button  type="submit" name="" class="btn btn-warning btnsize-sud" style="float: right;">Save</button>
				</div>
			</div>		
		</div>		
	</div>
<!--///// table for carousel \\\\\-->
	<div class="col-lg-6 vertical-al captiontextarea">
		<div class="container">
			<div class="row eq-row">
				<div class="col-sm-4 vertical-al" id="Sopt">
						  <select class="form-control" id="sel1" style="width: 200px; font-size: 12px">
							    <!--option>All</option-->
							    <option value="1">Displayed</option>
							    <option value="0">Hidden</option>
						  </select>
				</div>
				<div class="vertical-al captiontextarea justify-content-center"  id="Stext" style="width: 11% ">Show package:</div>
	 			<div class="vertical-al captiontextarea" style="width: 29.8% !important;">
	 				<select class="form-control" id="sel2" style="width: 200px; font-size: 12px">
	 					<option value="CABLE TV">CABLE TV</option>
	 					<option value="INTERNET">INTERNET</option>
						<!-- <option value="4">BASIC-LITE</option>
	 					<option value="3">PICK-ONE</option> -->
	 				</select>
	 			</div>
			</div>
			<div class="row eq-row">
				<div class="col-lg-12 vertical-al">
					<table class="table table-condensed table-hover tblhead" border='0'>
						<thead>
							<tr class="head">
								<td style="width: 100px">Category</td>								
								<!-- <td style="width: 120px">Title</td> -->
								<!-- <td style="width: 85px">Display Order</td> -->
								<td style="width: 90px">IMG Name</td>
								<td style="width: 200px">Youtube link</td>
								<td style="width: 220px">Display</td>								
								<!-- <td style="width: 125px">Mobile IMG</td> -->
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
