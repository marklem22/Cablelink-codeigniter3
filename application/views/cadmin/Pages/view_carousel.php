<div style="height: 10%;"></div>
<form role="form" method="post" enctype="multipart/form-data" id="carousel-form">
<fieldset>
 <legend>CAROUSEL:</legend>
<div class="row eq-row">
	<div class="col-lg-6 vertical-al">
		<div class="container">
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Name:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="name" type="text" data-toggle="popover" name="name" style="width:250px"/></div>
				<div class="col-lg-1 vertical-al captiontextarea">&nbsp</div>
				<div class="col-lg-2 vertical-al captiontextarea">Banner link-target:</div>
				<div class="col-lg-3 vertical-al captiontextarea"><!--<input id="bannerlinktarget" type="text" data-toggle="popover" name="bannerlinktarget" style="width:250px"/>-->
					<select class="form-control" id="bannerlinktarget" name="bannerlinktarget"style="width: 250px; font-size: 12px">
						<option value=" "></option>
					    <option value="_blank">New Tab ( _blank )</option>
					    <option value="_self">Current Tab ( _self )</option>
					</select>
				</div>
			</div>	
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Title:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="title" type="text" data-toggle="popover" name="title" style="width:250px"/></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp</div>
			</div>
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Banner link:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="bannerlink" type="text" data-toggle="popover" name="bannerlink" style="width:250px"/></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp</div>
			</div>
			<div class="row eq-row">
				<div class="col-lg-2 vertical-al captiontextarea">Display Order:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="displayorder" type="number" min="0" data-toggle="popover"  name="displayorder" style="width: 50px" /><!--input id="displayorder" type="text" data-toggle="popover"  name="displayorder" onkeypress='return (event.charCode >= 48 && event.charCode <= 57) || event.which == 8 || event.which == 46' /--></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp</div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp</div>
			</div>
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
				<div class="col-lg-2 vertical-al captiontextarea">Mobile IMG:</div>
				<div class="col-lg-4 vertical-al captiontextarea"><input id="mobileimg" type="text" data-toggle="popover" name="mobileimg" id="mobileimg" readonly style="cursor: pointer; width:250px;"> <input type="file" onchange="document.getElementById('mobileimg').value=this.files[0].name;" style="display:none;" id="filebuttonmobile" name="filebuttonmobile" /></div>
				<div class="col-lg-3 vertical-al captiontextarea"><button type="button" class="btn btn-primary btn-xs" onclick="document.getElementById('filebuttonmobile').click();">Choose file</button></div>
				<div class="col-lg-3 vertical-al captiontextarea">&nbsp</div>
			</div>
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
				<div class="col-sm-12 vertical-al">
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
								<td style="width: 85px">Name</td>
								<td style="width: 120px">Title</td>
								<td style="width: 85px">Display Order</td>
								<td style="width: 90px">Display</td>
								<td style="width: 90px">Desktop IMG</td>
								<td style="width: 125px">Mobile IMG</td>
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
