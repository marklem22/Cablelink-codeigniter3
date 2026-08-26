<script>

	$(document).ready(function(){
		dispalycategory(1);
		displaylistcat(1);
		//displaytable(1);
//----------when data to show is change
		$('#sel1').change(function(){
			var listtosort=this.value;
			displaylistcat(listtosort);
		});
//----------when data to show is change
//----------when data to show is change
		$('#selcat').change(function(){
			var categtosort=this.value;
			displaytable(categtosort);
		});
//----------when data to show is change
//----------when category to show is change
		$('#package').change(function(){
			var pkgtosort=this.value;
			dispalycategory(pkgtosort);
		});
//----------when category to show is change
//----------function to show data table
		function displaylistcat(selectedcategory){
			if(selectedcategory==null){
				selectedcategory=1;
			}
			$.ajax({
				type: 'ajax',
				method:'get',
				url: '<?php echo base_url() ?>cchannel/get_category_data',
				data:{selectedcategory: selectedcategory},
				async: false,
				dataType: 'json',
				success: function(data){
					//console.log(data);
					var html ='';
					var i;
					var col;
					for(i=0; i<data.length; i++){
						if(data[i].Column_no==1){col='Left column';}
						else if(data[i].Column_no==2){col='Mid column';}
						else{col='Rigt column';}
                        html +='<option value="'+data[i].ID+'">'+data[i].name+'-'+col+'</option>';
					}
					$('#selcat').html(html);
					displaytable($('#selcat').val());
				},
                error: function(){
                    alert('Could not get Data from Database');
                }
			});
		}
//----------function to show data table
//----------function to show data table
		function displaytable(selected){
			$.ajax({
				type: 'ajax',
				method:'get',
				url: '<?php echo base_url() ?>cchannel/get_channel_data',
				data:{selected: selected},
				async: false,
				dataType: 'json',
				success: function(data){
					//console.log(data);
					var html ='';
					var i;
					var Avi;
					for(i=0; i<data.length; i++){

						if(data[i].NA_someArea==1){Avi='Not Avaialble';}
						else{Avi='Avaialable';}
                        html +='<tr class="tbody">'+
                                        '<td id="name-'+data[i].ID+'" class="md-td"  style="width: 150px; max-width: 150px;">'+data[i].name+'</td>'+ //title="'+data[i].name+'"
                                        '<td id="channelno-'+data[i].ID+'" class="md-td" title="'+data[i].channel_no+'"  style="width: 100px; max-width: 100px;">'+data[i].channel_no+'</td>'+
                                        '<td id="price-'+data[i].ID+'" class="md-td" title="'+data[i].price+'"  style="width: 80px; max-width: 80px;">'+data[i].price+'</td>'+
                                        '<td id="avi-'+data[i].ID+'" class="md-td"  style="width: 130px; max-width: 130px;">'+Avi+'</td>'+
                                        '<td class="md-td edidel">'+
                                        '<div id="'+data[i].ID+'" class="glyphicon glyphicon-wrench" style="color: #1a75ff;" title="Edit"></div>'+
                                        '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp'+
                                        '<div id="'+data[i].ID+'" class="glyphicon glyphicon-trash" style="color: #ff1a1a;" title="Delete"></div></td>'+
                                        '<!--Hidden td-->'+
                                        '<td style="display: none;">'+data[i].ID+'</td>'+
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
//----------function to show data table
//----------function to show category
		function dispalycategory(selectedcategory){
			if(selectedcategory==null){
				selectedcategory=1;
			}
			$.ajax({
				type: 'ajax',
				method:'get',
				url: '<?php echo base_url() ?>cchannel/get_category_data',
				data:{selectedcategory: selectedcategory},
				async: false,
				dataType: 'json',
				success: function(data){
					//console.log(data);
					var html ='';
					var i;
					var col,pckg;
					for(i=0; i<data.length; i++){
						if(data[i].Column_no==1){col='Left column';}
						else if(data[i].Column_no==2){col='Mid column';}
						else{col='Rigt column';}
                        html +='<option value="'+data[i].ID+'">'+data[i].name+'-'+col+'</option>';
					}
					$('#categ').html(html);
				},
                error: function(){
                    alert('Could not get Data from Database');
                }
			});
		}
//----------function to show category
//-----------------------for save-------------------------
	    $("form#channel-form").submit(function(e){
	        e.preventDefault();
	        //alert('nik');
	        var datafromform = new FormData($(this)[0]);
	        $.ajax({
	            url: '<?php echo base_url().'cchannel/save_channel' ?>',
	            type: 'POST',
	            data: datafromform,
	            mimeType: "multipart/form-data",
	            async: true,
	            cache: false,
	            contentType: false,
	            processData: false,
	            success: function(html){
	            	//console.log(data);
	                var obj = $.parseJSON(html);
	                ////alert(html);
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
	                        var tempval2 = $('#sel1').val();
	                        var tempval = $('#selcat').val();
	                        displaytable(tempval);
	                        alert('Successfuly added');
	                        $('#channel-form').trigger("reset");
							CKEDITOR.instances['name'].setData('');
	                        $('#sel1').val(tempval2);
	                        $('#selcat').val(tempval);
	                        dispalycategory(1);
	                    }
	                    if(key==='save_update' && value===false){
	                    	var tempval2 = $('#sel1').val();
	                        var tempval = $('#selcat').val();
	                        displaytable(tempval);
	                        alert('Success updated ');
	                        $('#channel-form').trigger("reset");
							CKEDITOR.instances['name'].setData('');
	                        $('#sel1').val(tempval2);
	                        $('#selcat').val(tempval);
	                        dispalycategory(1);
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
		    var tempval = $('#selcat').val();
		    displaytable(tempval);
		    $('#channel-form').trigger("reset");
		    $('#selcat').val(tempval);
			CKEDITOR.instances['name'].setData('');
		    dispalycategory(1);
		}); 
//------------------for cancel selection-------------------- 
//------------------for selecting data to update--------------------  
	    $(document).on('click','.glyphicon-wrench', function(){
	        //alert("success");
	        var rownum = this.id;
	        $("#hid").val(rownum);
	        // $("#name").val($("#name-"+rownum).text());
			CKEDITOR.instances['name'].setData($("#name-" + rownum).html());
	        $("#channelno").val($("#channelno-"+rownum).text());
	        $("#package").val($("#sel1").val());
	        dispalycategory($("#sel1").val());

	        $("#categ").val($("#selcat").val())
	            if($("#avi-"+rownum).text()=='Avaialable'){
	                $("#yes").prop('checked', true);   
	            }
	            else{
	                $("#no").prop('checked', true);
	            }
			$("#price").val($("#price-"+rownum).text());
	    });
//------------------for selecting data to update-------------------- 


//-----------------CKEDITOR--------------
		CKEDITOR.disableAutoInline = true;
		// var Details;
		jQuery( document ).ready( function() {
			CKEDITOR.replace( 'name', {
				toolbar: [	
					[ 'Bold', 'Italic','-', 'NumberedList', 'BulletedList', 'SpecialChar', 'Link', 'Unlink']	
				],		
				removePlugins: 'elementspath',
				allowedContent: true,
           		extraAllowedContent: 'a[href,target]',
				requiredContent: 'a[href]',
           		forcePasteAsPlainText: true,
				resize_dir: 'both',         // Enable resizing in both directions (width and height)
			});
			CKEDITOR.config.shiftEnterMode=2; //original value is 1, but it makes <p> tag instead of <br>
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
			// document.querySelector('.cke_chrome').style.borderColor = 'grey';
			// document.querySelector('.cke_chrome').style.boxShadow = 'none';
		});
		//---- ckeditor design--------------------------------------------------
//-----------------CKEDITOR--------------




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
                url: '<?php echo  base_url() ?>cchannel/delete_channel_data',
                data: {id:id_del},
                dataType: 'json',
                success: function(output){
                    if(output== true){
                        var tempval = $('#selcat').val();
                        displaytable(tempval);
                        $('#channel-form').trigger("reset");
						CKEDITOR.instances['name'].setData('');
                        $('#selcat').val(tempval);
                    }
                }
            });
        }
    });
//------------------for selecting data to Delete-------------------- 
	})
</script>