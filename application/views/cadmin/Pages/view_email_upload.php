<div style="height: 10%;"></div>
<form role="form" method="post" enctype="multipart/form-data" id="upload-email-form">
	<fieldset>
	<legend>Email Images:</legend>
	<div class="row eq-row">								
		<div class="col-lg-12 vertical-al">
			<div class="container">
				<div class="row eq-row">
					<div class="col-lg-1 vertical-al captiontextarea">Email IMG:</div>
					<div class="col-lg-2 vertical-al captiontextarea"><input type="text" data-toggle="popover" name="emailuploadimg" id="emailuploadimg" readonly style="cursor: pointer;"> <input type="file" onchange="document.getElementById('emailuploadimg').value=this.files[0].name;" style="display:none;" id="filebuttonemailupload" name="filebuttonemailupload" /></div>
					<div class="col-lg-1 vertical-al captiontextarea"><button type="button" class="btn btn-primary btn-xs" onclick="document.getElementById('filebuttonemailupload').click();">Choose file</button></div>
					<div class="col-lg-2 vertical-al captiontextarea"><button  type="submit" name="" class="btn btn-warning btnsize-sud" style="float: right;">Save</button></div>
					<div class="col-lg-6 vertical-al captiontextarea">&nbsp</div>
				</div>	
			</div>	
		</div>
<!---->
	</div>
	<div class="row eq-row">
		<div style="height: 50;"></div>
	</div>
<!---->
	<div class="row eq-row">	
		<div class="col-lg-12 vertical-al">
			<div class="container">
				<div class="row eq-row">
					<table class='table-bordered'>
						<?php
						$files = glob("assets/img/emailupload/*.*");
						$hideno=0;
						for ($i=0; $i<count($files); $i++)
						{
						$image = $files[$i];
						
						//echo '<a href="../'.$image.'" rel="prettyphoto[gallery1]">';
						if ($hideno==0){echo '<tr>';}
						$hideno++;
						echo '<td><img src="'.base_url($image).'" alt="Gallery #'.$hideno.'" height="200" width="380"  /></td>';
						if ($hideno==3){echo '</tr>'; $hideno=0;}
						//echo "</a>";
						}
						?>
					</table>
				</div>	
			</div>	
		</div>
	</div>
	</fieldset>
</form>