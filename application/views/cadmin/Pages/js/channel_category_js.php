<script>
//----------when data to show is change
	$(document).ready(function(){
		displaytable(1);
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
				url: '<?php echo base_url() ?>cchannel_category/get_channel_category_data',
				data:{selected: selected},
				async: false,
				dataType: 'json',
				success: function(data){
					//console.log(data);
					var html ='';
					var i;
					var col,pckg;
					for(i=0; i<data.length; i++){
						//alert(data[1].ID);
						if(data[i].Column_no==1){col='Left column';}
						else if(data[i].Column_no==2){col='Mid column';}
						else{col='Right column';}

						if(data[i].Product_type==1){pckg='Basic';}
						else if(data[i].Product_type==2){pckg='Basic-Plus';}
						else if(data[i].Product_type==4){pckg='Basic-Lite';}
						else{pckg='Pick-one';}
                        html +='<tr class="tbody">'+
                                        '<td id="name-'+data[i].ID+'" class="md-td" title="'+data[i].name+'" style="width: 150px; max-width: 150px;">'+data[i].name+'</td>'+
                                        '<td  class="md-td" title="'+col+'"  style="width: 150px; max-width: 150px;">'+col+'</td>'+
                                        '<td  class="md-td" title="'+pckg+'"  style="width: 150px; max-width: 150px;">'+pckg+'</td>'+
                                        '<td class="md-td edidel">'+
                                        '<div id="'+data[i].ID+'" class="glyphicon glyphicon-wrench" style="color: #1a75ff;" title="Edit"></div>'+
                                        '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp'+
                                        '<div id="'+data[i].ID+'" class="glyphicon glyphicon-trash" style="color: #ff1a1a;" title="Delete"></div></td>'+
                                        '<!--Hidden td-->'+
                                        '<td style="display: none;">'+data[i].ID+'</td>'+
                                        '<td id="column-'+data[i].ID+'" style="display: none;">'+data[i].Column_no+'</td>'+
                                        '<td id="producttype-'+data[i].ID+'" style="display: none;">'+data[i].Product_type+'</td>'+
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
//-----------------------for save-------------------------
	    $("form#channel-category-form").submit(function(e){
	        e.preventDefault();
	        //alert('nik');
	        var datafromform = new FormData($(this)[0]);
	        $.ajax({
	            url: '<?php echo base_url().'cchannel_category/save_category' ?>',
	            type: 'POST',
	            data: datafromform,
	            mimeType: "multipart/form-data",
	            async: true,
	            cache: false,
	            contentType: false,
	            processData: false,
	            success: function(html){
	                var obj = $.parseJSON(html);
	                //alert(html);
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
	                        $('#channel-category-form').trigger("reset");
	                        $('#sel1').val(tempval);
	                    }
	                    if(key==='save_update' && value===false){
	                        var tempval = $('#sel1').val();
	                        displaytable(tempval);
	                        alert('Success updated ');
	                        $('#channel-category-form').trigger("reset");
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
		    $('#channel-category-form').trigger("reset");
		    $('#sel1').val(tempval);
		}); 
//------------------for cancel selection-------------------- 
//------------------for selecting data to update--------------------  
	    $(document).on('click','.glyphicon-wrench', function(){
	        //alert("success");
	        var rownum = this.id;
	        $("#hid").val(rownum);
	        $("#name").val($("#name-"+rownum).text());
	        $("#package").val($("#producttype-"+rownum).text());
	        $("#column").val($("#column-"+rownum).text())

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
                url: '<?php echo  base_url() ?>cchannel_category/delete_channel_category_data',
                data: {id:id_del},
                dataType: 'json',
                success: function(output){
                    if(output== true){
                        var tempval = $('#sel1').val();
                        displaytable(tempval);
                        $('#channel-category-form').trigger("reset");
                        $('#sel1').val(tempval);
                    }
                }
            });
        }
    });
//------------------for selecting data to Delete-------------------- 
	})
</script>