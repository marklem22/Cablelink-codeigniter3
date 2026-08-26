<script>
//----------when data to show is change
	$(document).ready(function(){
		displaytable($('#sel1').val());
		$('#sel1').change(function(){
			var tosort=this.value;
			displaytable(tosort);
		});
//----------when data to show is change
//----------function to show data table
		function displaytable(selected){
			if(selected==null){
				selected=1;
			}
			$.ajax({
				type: 'ajax',
				method:'get',
				url: '<?php echo base_url() ?>cadvisory_details/get_advisory_details_data_table',
				data:{selected: selected},
				async: false,
				dataType: 'json',
				success: function(data){
					//console.log(data);
					var html ='';
					var i;
					for(i=0; i<data.length; i++){
                        html +='<tr class="tbody">'+
                                        '<td id="number-'+data[i].ID+'" class="md-td" style="width: 60px; max-width: 60px;">'+(i+1)+'</td>'+
                                        '<td id="details-'+data[i].ID+'" class="md-td" title="'+escapeHtml(data[i].detail)+'"  style="width: 400px; max-width: 400px;">'+data[i].detail+'</td>'+
                                        '<td  class="md-td edidel">'+
                                        '<div id="'+data[i].ID+'" class="glyphicon glyphicon-wrench" style="color: #1a75ff;" title="Edit"></div>'+
                                        '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp'+
                                        '<div id="'+data[i].ID+'" class="glyphicon glyphicon-trash" style="color: #ff1a1a;" title="Delete"></div></td>'+
                                        '<!--Hidden td-->'+
                                        '<td style="display: none;">'+data[i].ID+'</td>'+
                                        '<td id="column-'+data[i].ID+'" style="display: none;">'+data[i].ID+'</td>'+
                                        '<td id="producttype-'+data[i].ID+'" style="display: none;">'+data[i].ID+'</td>'+
                                        '<!--Hidin td-->'+
                                '</tr>';
					}
					$('#showdata').html(html);
				},
                error: function(){
                    alert('Could not get Data from Database');
                }
			});
		}
		/*To prevent title to breaking other HTML entities*/
		function escapeHtml(text) {
			return text.replace(/&/g, "&amp;")
			           .replace(/</g, "&lt;")
			           .replace(/>/g, "&gt;")
			           .replace(/"/g, "&quot;")
			           .replace(/'/g, "&#039;");
		}
//----------function to show data table
//-----------------------for save-------------------------
	    $("form#advisory-details-form").submit(function(e){
	        e.preventDefault();
	        //alert('nik');
	        var datafromform = new FormData($(this)[0]);

			//Convert emoji to html entity
			var replaceEmoji = CKEDITOR.instances['details'].getData()
			// Convert emojis to HTML entities
			var encodedData = replaceEmoji.replace(/[\uD800-\uDBFF][\uDC00-\uDFFF]/g, function(match) {
			 return '&amp;#' + match.codePointAt(0);
			});
			//Convert emoji to html entity
			datafromform.append("details", encodedData);

			// datafromform.append("details", CKEDITOR.instances['details'].getData());//original
	        $.ajax({
	            url: '<?php echo base_url().'cadvisory_details/save_advisory_details' ?>',
	            type: 'POST',
	            data: datafromform,
	            mimeType: "multipart/form-data",
	            async: true,
	            cache: false,
	            contentType: false,
	            processData: false,
	            success: function(html){
	            // console.log(data);
	                var obj = $.parseJSON(html);
	                // alert(html);
	                $.each(obj, function(key,value){
	                  //alert(key+'-'+value);
	                    //alert(key);
	                    var elem=$("[name='"+ key +"']");// get every element using name
	                    if(!value){
	                        //alert(html);
	                    }else{
	                        //alert(key);
	                        $('#'+key).addClass('has-error has-feedback');//add these classes
	                        $('#'+key).attr('data-content',value);
	                    }

	                    if(key==='save_update' && value===true){
	                        var tempval = $('#sel1').val();
	                        displaytable(tempval);
	                        alert('Successfuly added');
	                        $('#advisory-details-form').trigger("reset");
							CKEDITOR.instances['details'].setData('');
	                        $('#sel1').val(tempval);
	                    }
	                    if(key==='save_update' && value===false){
	                        var tempval = $('#sel1').val();
	                        displaytable(tempval);
	                        alert('Success updated ');
	                        $('#advisory-details-form').trigger("reset");
							CKEDITOR.instances['details'].setData('');
	                        $('#sel1').val(tempval);
	                    }

	                });
	                //alert(obj);
	            }, complete: function(){
	                //displaytable($('#sel1').val());
	                //var hiddis = $('#sel1').val();
	                //alert('hiddis');
	                //displaytable(1);
	            }
	        });
	    });
//-----------------------for save-------------------------
//-----------------------------------form/input controls pop over--------------------------------//
	   $('[data-toggle="popover"]').popover({ trigger: 'focus',placement: 'auto', delay: {show: 100, hide: 100}});
	   $(document).on('input','[data-content]', function(){
	        $(this).removeClass('has-error').removeClass('has-feedback');
	        $(this).attr('data-content',null);
	        $(this).popover('hide');
	   });
	  $('[type="file"]').change(function(){
	       // alert('#'+this.id' ~ [type="text"]');
	        $(this).siblings().removeClass('has-error').removeClass('has-feedback');
	        $(this).siblings().attr('data-content',null);
	        $(this).siblings().popover('hide');
	   });
//-----------------------------------form/input controls pop over--------------------------------//
//------------------for cancel selection-------------------- 
		$('#btn_cancel').click(function(){
		    var tempval = $('#sel1').val();
		    displaytable(tempval);
		    $('#advisory-details-form').trigger("reset");
			CKEDITOR.instances['details'].setData('');
		    $('#sel1').val(tempval);
		}); 
//------------------for cancel selection-------------------- 

//-----------------CKEDITOR--------------
		CKEDITOR.disableAutoInline = true;
		// var Details;
		jQuery( document ).ready( function() {
			CKEDITOR.replace( 'details', {
				toolbar: [	
					[ 'SpecialChar', '-', 'Link', 'Unlink' ]	
				],			
				removePlugins: 'elementspath',
				allowedContent: true,
           		extraAllowedContent: 'a[href,target]',
				requiredContent: 'a[href]',
           		forcePasteAsPlainText: true,
			resize_dir: 'both',	
			});
			CKEDITOR.config.shiftEnterMode=1;
			CKEDITOR.config.enterMode=2;
			CKEDITOR.config.skin='office2013';
			CKEDITOR.config.height = 40;
			CKEDITOR.config.width = 293;
			CKEDITOR.config.resize_enabled = true;
			CKEDITOR.config.linkShowAdvancedTab = false;
		});
		//---- ckeditor design--------------------------------------------------
		CKEDITOR.on('instanceReady', function() {
    		document.querySelector('.cke_bottom').style.background = 'transparent';
			document.querySelector('.cke_bottom').style.border = '0';
			// document.querySelector('.cke_top').style.background = 'transparent';
			// document.querySelector('.cke_top').style.border = '0';
			document.querySelector('.cke_resizer').style.borderColor = 'transparent #2b579a transparent transparent';
		});
		//---- ckeditor design--------------------------------------------------
		// testing when a text pasted on ckeditor
		// CKEDITOR.on('instanceReady', function() {
		// CKEDITOR.instances['details'].on('submit', function(event) {
		//     var pastedData = event.data.dataValue;
			
		//   	// Convert emojis to HTML entities
		//   	var encodedData = pastedData.replace(/[\uD800-\uDBFF][\uDC00-\uDFFF]/g, function(match) {
        // 	return '&amp;#' + match.codePointAt(0);
    	// 	});
  		// 	// Set modified data back to the editor
		// 	CKEDITOR.instances['details'].setData(encodedData);
		// 	});
		// });
//-----------------CKEDITOR--------------

//------------------for selecting data to update--------------------  
	    $(document).on('click','.glyphicon-wrench', function(){
	        //alert("success");
	        var rownum = this.id;
	        $("#hid").val(rownum);
	        $("#title").val($("#sel1").val());
	        // $("#type").val($("#type-"+rownum).text());
	        // $("#mechanics").val($("#mechanics-"+rownum).text());

			/* //used to convert emoji to html entity
			// var pastedData = $("#details-" + rownum).html();
			// // console.log(pastedData);
		  	// // Convert emojis to HTML entities
		  	// var encodedData = pastedData.replace(/[\uD800-\uDBFF][\uDC00-\uDFFF]/g, function(match) {
        	// return '&amp;#' + match.codePointAt(0);
    		// });

			// CKEDITOR.instances['details'].setData(encodedData); //set data to ckeditor
			*/

			CKEDITOR.instances['details'].setData($("#details-" + rownum).html()); //set data to ckeditor// original code
	        //// $("#url").val($("#url-"+rownum).text());
	    });
//------------------for selecting data to update-------------------- 

//------------------for selecting data to Delete-------------------- 
    $(document).on('click','.glyphicon-trash', function(){
        var del_no = confirm("Are you sure you want to delete this?")
        if (del_no==false){
        }else{
            var id_del= this.id;
            //alert(id_del);
            $.ajax({
                type: 'ajax',
                method: 'get',
                async: false,
                url: '<?php echo  base_url() ?>cadvisory_details/delete_advisory_details_data',
                data: {id:id_del},
                dataType: 'json',
                success: function(output){
                    if(output== true){
                        var tempval = $('#sel1').val();
                        displaytable(tempval);
                        $('#advisory-details-form').trigger("reset");
						CKEDITOR.instances['details'].setData('');
                        $('#sel1').val(tempval);
                    }
                }
            });
        }
    });
//------------------for selecting data to Delete-------------------- 
	})
</script>