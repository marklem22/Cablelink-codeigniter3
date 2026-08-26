<script>
$(document).ready(function(){
    displaytable(1);

    $('#sel1').change(function(){
    var tosort = this.value;
    displaytable(tosort);
    });	
//------------------for selecting Hiden and displayed---------------
    function displaytable(selected){
            if(selected==null){
            selected = 1;  
            }
            $.ajax({
                type: 'ajax',
                method: 'get',
                url: '<?php echo  base_url() ?>clatest_promo/get_latest_promo_data',
                data:{selected: selected},
                async: false,
                dataType: 'json',
                success: function(data){
                    //console.log(data);
                    var html ='';
                    var i;
                    for(i=0; i<data.length; i++){
                    var gol=data[i].google_form;  
                    var prom=data[i].promo_form;
                        html +='<tr class="tbody">'+
                                        '<td id="name-'+data[i].ID+'" class="md-td" title="'+data[i].name+'">'+data[i].name+'</td>'+
                                        '<td id="title-'+data[i].ID+'" class="md-td" title="'+data[i].title+'">'+data[i].title+'</td>'+

                                        '<td class="md-td edidel">'+
                                        '<div id="'+data[i].ID+'" class="glyphicon glyphicon-wrench" style="color: #1a75ff;" title="Edit"></div>'+
                                        '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp'+
                                        '<div id="'+data[i].ID+'" class="glyphicon glyphicon-trash" style="color: #ff1a1a;" title="Delete"></div></td>'+
                                        '<!--Hidden td-->'+
                                        '<td style="display: none;">'+data[i].ID+'</td>'+
                                        '<td id="detail-'+data[i].ID+'" style="display: none;">'+data[i].detail+'</td>'+
                                        '<td id="img_home-'+data[i].ID+'" style="display: none;">'+data[i].img_home+'</td>'+
                                        '<td id="img_bg-'+data[i].ID+'" style="display: none;">'+data[i].img_bg+'</td>'+
                                        '<td id="google_form-'+data[i].ID+'" style="display: none;">'+escape(gol)+'</td>'+
                                        '<td id="promo_form-'+data[i].ID+'" style="display: none;">'+escape(prom)+'</td>'+                                        
                                        '<td id="display-'+data[i].ID+'" style="display: none;">'+data[i].display+'</td>'+
                                        '<td id="expired-'+data[i].ID+'" style="display: none;">'+data[i].expired+'</td>'+          
                                        '<!--Hidden td-->'+
                                '</tr>';
                    }
                    $('#showdata').html(html);
                },
                error: function(){
                    alert('Could not get Data from Database');
                }
            });
        //});
    }
    /*To prevent title to breaking other HTML entities*/
	// function escapeHtml(text) {
	// 	return text.replace(/&/g, "&amp;")
	// 	           .replace(/</g, "&lt;")
	// 	           .replace(/>/g, "&gt;")
	// 	           .replace(/"/g, "&quot;")
	// 	           .replace(/'/g, "&#039;");
	// }
//-----------------for selecting Hiden and displayed---------------

//------------------for selecting data to update--------------------  
    $(document).on('click','.glyphicon-wrench', function(){
        
        var rownum = this.id;
        $("#hid").val(rownum);
        $("#name").val($("#name-"+rownum).text());
        $("#title").val($("#title-"+rownum).text());
        // $("#detail").val($("#detail-"+rownum).text());
        $("#mainimg").val($("#img_home-"+rownum).text());
        $("#bgimg").val($("#img_bg-"+rownum).text());
        //alert($("#google_form-"+rownum).text());
        $("#google_form").val(unescape($("#google_form-"+rownum).text()));
        $("#promo_form").val(unescape($("#promo_form-"+rownum).text()));
            if($("#display-"+rownum).text()==1){
                $("#show").prop('checked', true);   
            }
            else{
                $("#hide").prop('checked', true);
            }
            if($("#expired-"+rownum).text()==1){
                $("#yes").prop('checked', true);   
            }
            else{
                $("#no").prop('checked', true);
            }
        CKEDITOR.instances['detail'].setData($("#detail-" + rownum).html());
        /*$('#filebuttondesktop').val(null);
        $('#filebuttonmobile').val(null);
        $('[data-content]' ).trigger('input');
        $('[type="file"]' ).trigger('.change');*/
//------------------for selecting mechanics--------------------
            $.ajax({
                type: 'ajax',
                method: 'get',
                url: '<?php echo  base_url() ?>clatest_promo/get_mechanics_data',
                data:{rownum: rownum},
                async: false,
                dataType: 'json',
                success: function(datamec){
                    console.log(datamec);
                    var html ='';
                    var i;
                    for(i=0; i<datamec.length; i++){
                        html +='<li id="numitem-"'+datamec[i].ID+'">'+datamec[i].mechanics+'&nbsp&nbsp<div class="glyphicon glyphicon-minus-sign"></div></li>';
                    }
                    $('#olbody').html(html);
                },
                error: function(){
                    alert('Could not get Data from Database');
                }
            });
//------------------for selecting mechanics--------------------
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
                url: '<?php echo  base_url() ?>clatest_promo/delete_latest_promo_data',
                data: {id:id_del},
                dataType: 'json',
                success: function(output){
                    if(output== true){
                        var tempval = $('#sel1').val();
                        displaytable(tempval);
                        $('#latest-promo-form').trigger("reset");
                        $('#sel1').val(tempval);
                    }
                }
            });
        }
    });
//------------------for selecting data to Delete-------------------- 
//------------------for cancel selection-------------------- 
        $('#btn_cancel').click(function(){
            var tempval = $('#sel1').val();
            displaytable(tempval);
            $('#latest-promo-form').trigger("reset");
            CKEDITOR.instances['detail'].setData('');
            $('#sel1').val(tempval);
        }); 
//------------------for cancel selection-------------------- 

//-----------------CKEDITOR--------------
        CKEDITOR.disableAutoInline = true;
		// var Details;
		jQuery( document ).ready( function() {
			CKEDITOR.replace( 'detail', {
				toolbar: [	
					[ 'Bold', 'Italic','-', 'NumberedList', 'BulletedList', 'SpecialChar', 'Link', 'Unlink']	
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
            CKEDITOR.config.width = 248;
			CKEDITOR.config.skin='office2013';
			CKEDITOR.config.height = 40;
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

//-----------------------for uploading file-------------------------

function convertToEntities(str) {
  return [...str].map(char => {
    const code = char.codePointAt(0);
    return code > 127 ? `&#${code};` : char;
  }).join('');
}



    $("form#latest-promo-form").submit(function(e){
        e.preventDefault();
        //alert('nik'); 	
        var datafromform = new FormData($(this)[0]);

			//Convert emoji to html entity
			var replaceEmoji = CKEDITOR.instances['detail'].getData()
			// var replaceEmoji = $('#detail').val();
			// Convert emojis to HTML entities //old emoticon coverter uncomment three lines of code and comment the next line.
			//var encodedData = replaceEmoji.replace(/[\uD800-\uDBFF][\uDC00-\uDFFF]/g, function(match) {
			//     return '&#' + match.codePointAt(0);
			//});

			var encodedData = convertToEntities(replaceEmoji);
			//Convert emoji to html entity
			// datafromform.append("details", encodedData);
			datafromform.set('detail', encodedData);
			console.log(encodedData);

        $.ajax({
            url: '<?php echo base_url() ?>clatest_promo/upload_now',
            type: 'POST',
            data: datafromform,
            mimeType: "multipart/form-data",
            async: true,
            cache: false,
            contentType: false,
            processData: false,
            success: function(html){
            //alert(html);
            console.log(html);
                var obj = $.parseJSON(html);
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
                        $('#latest-promo-form').trigger("reset");
                        CKEDITOR.instances['detail'].setData('');
                        $('#sel1').val(tempval);
                    }
                    if(key==='save_update' && value===false){
                        var tempval = $('#sel1').val();
                        displaytable(tempval);
                        alert('Success updated ');
                        $('#latest-promo-form').trigger("reset");
                        CKEDITOR.instances['detail'].setData('');
                        $('#sel1').val(tempval);
                    }

                });
            }, complete: function(){
                //displaytable($('#sel1').val());
                //var hiddis = $('#sel1').val();
                //alert('hiddis');
                //displaytable(1);
            }
        });
    });
   //-----------------------------------form/input controls--------------------------------//
   $('[data-toggle="popover"]').popover({ trigger: 'focus',placement: 'auto', delay: {show: 100, hide: 100}});
   $(document).on('input','[data-content]', function(){
        $(this).removeClass('has-error').removeClass('has-feedback');
        $(this).attr('data-content',null);
        $(this).popover('hide');
   });
  $('[type="file"]').change(function(){
        $(this).siblings().removeClass('has-error').removeClass('has-feedback');
        $(this).siblings().attr('data-content',null);
        $(this).siblings().popover('hide');
   });
//-----------------------for uploading file-------------------------

//------------------for append ol list items--------------------
var con=0;
$('#add_list_item').click(function(){
con++;
	var itemlist = $('#mechanics').val();
	if(itemlist===''){
	}else{
		$('#olbody').append("<li id='numitem-"+con+"'>"+itemlist+"&nbsp&nbsp<div class='glyphicon glyphicon-minus-sign'></div></li>");
		$('#mechanics').val('');
	}
});
//------------------for append ol list items--------------------
//------------------for remove ol list items--------------------
    $(document).on('click','#olbody>li', function(){
    	$('#'+this.id).remove();
    });
//------------------for remove ol list items--------------------
});
</script>