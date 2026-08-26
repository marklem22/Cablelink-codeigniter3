<!--<script type="text/javascript" src="<?php echo base_url()?>/assets/PDFObject-master/pdfobject.js"></script>-->
<!--<script type="text/javascript" src="<?php echo base_url()?>/assets/zmagnifier/zmagnifier.js"></script>-->

<script>
$(document).ready(function(e) {
	
	zConfig({
	  // image wrapper
	  zclass: 'zwrap',
	  // width/height of the manifying glass
	  width: 150,
	  height: 150
	});
	
    var options = {
		height: "550px",
		pdfOpenParams: { view: 'FitV', }
	};
	PDFObject.embed("<?php echo base_url().'assets/pdf/Basic-Cable-TV-Troubleshooting.pdf' ?>", ".cabletv",options);
	PDFObject.embed("<?php echo base_url().'assets/pdf/Basic-Internet-Troubleshooting.pdf' ?>", ".internet",options);
});
	
</script>
