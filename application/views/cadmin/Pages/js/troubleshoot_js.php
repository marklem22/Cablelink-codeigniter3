<script>
//$.noConflict();
$(document).ready(function(){
    displaytable(1,"CABLE TV");//triggers onload

    //placeholders = 1 by default
    var display = 1; 
    var displayprodtype = 1;

    //triggers when select option changed
    $('#sel1').change(function(){
    var tosort = this.value;
    // displaytable(tosort);
    display = tosort; //put value to placeholder
    displaytable(display,displayprodtype) //get value of prodtype from placeholder //get the selected display value
    });

    //triggers when select option changed
    $('#sel2').change(function(){
    var prodtype = this.value;
    // displaytable(tosort);
    displayprodtype = prodtype; //put value to placeholder
    displaytable(display,displayprodtype) //get display value from placeholder //get the selected prodtype
    });

//------------------for selecting data to update--------------------  
    $(document).on('click','.glyphicon-wrench', function(){
        //alert("success");
        var rownum = this.id;
        $("#hid").val(rownum);
        $("#package").val($("#category-"+rownum).text());
        $("#name").val($("#name-"+rownum).text());
        $("#title").val($("#Youtube-"+rownum).text());
        // $("#displayorder").val($("#displayorder-"+rownum).text());
        // $("#bannerlink").val($("#bannerlink-"+rownum).text());
        // $("#bannerlinktarget").val($("#bannerlinktarget-"+rownum).text());
        $("#desktopimg").val($("#desktopimg-"+rownum).text());
        $("#pdf").val($("#pdf-"+rownum).text());
            if($("#display-"+rownum).text()==1){
                $("#show").prop('checked', true);   
            }
            else{
                $("#hide").prop('checked', true);
            }
        $('#filebuttondesktop').val(null);
        $('#filebuttonmobile').val(null);
        $('[data-content]' ).trigger('input');
        $('[type="file"]' ).trigger('.change');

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
                url: '<?php echo  base_url() ?>ccabletv/delete_cabletv_data',
                data: {id:id_del},
                dataType: 'json',
                success: function(output){
                    if(output== true){
                        var tempval  = $('#sel1').val();
                        var tempval2 = $('#sel2').val();
                        displaytable(tempval, tempval2);
                        $('#cabletv-form').trigger("reset");
                        $('#sel1').val(tempval);
                        $('#sel2').val(tempval2);
                    }
                }
            });
        }
    });
//------------------for selecting data to Delete-------------------- 

//------------------for cancel selection-------------------- 
$('#btn_cancel').click(function(){
    var tempval  = $('#sel1').val();
    var tempval2 = $('#sel2').val();
    displaytable(tempval, tempval2);
    $('#cabletv-form').trigger("reset");
    $('#sel1').val(tempval);
    $('#sel2').val(tempval2);
}); 
//------------------for cancel selection-------------------- 

//------------------for selecting Hiden and displayed---------------
    function displaytable(selected,type){
            if(selected==null){
            selected = "CABLE TV";  
            }
            $.ajax({
                type: 'ajax',
                method: 'get',
                url: '<?php echo  base_url() ?>ctroubleshoot/get_cabletv_data',
                data:{selected: selected, type: type},
                async: false,
                dataType: 'json',
                success: function(data){
                    // console.log(selected);
                    // console.log(type);
                    var html ='';
                    var i;
                    var pckg ='';
                    for(i=0; i<data.length; i++){
                        // if(data[i].Product_type==1){pckg='Basic';}
					    // else if(data[i].Product_type==2){pckg='Basic-Plus';}
					    // else if(data[i].Product_type==4){pckg='Basic-Lite';}
					    // else{pckg='Pick-one';}
                        html +='<tr class="tbody">'+
                                        // '<td class="md-td" title="'+pckg+'">'+pckg+'</td>'+
                                        '<!--<td id="name-'+data[i].ID+'" class="md-td" title="'+data[i].name+'">'+data[i].name+'</td>-->'+
                                        '<!--<td id="title-'+data[i].ID+'" class="md-td" title="'+data[i].title+'">'+data[i].title+'</td>-->'+
                                        '<!--<td id="displayorder-'+data[i].ID+'" class="md-td" style="width: 84px">'+data[i].display_order+'</td>-->'+
   
                                        '<td id="category-'+data[i].ID+'" class="md-td" title="'+data[i].Category+'">'+data[i].Category+'</td>'+
                                        '<td id="desktopimg-'+data[i].ID+'" class="md-td" title="'+data[i].Troubleshoot_img+'">'+data[i].Troubleshoot_img+'</td>'+
                                        '<td id="pdf-'+data[i].ID+'" class="md-td" title="'+data[i].PDF+'">'+data[i].PDF+'</td>'+
                                        '<td id="Youtube-'+data[i].ID+'" class="md-td" style="width: 86px">'+data[i].Youtube+'</td>'+
                                        '<td id="display-'+data[i].ID+'" class="md-td" style="width: 86px">'+data[i].display+'</td>'+

                                        '<!--<td id="mobileimg-'+data[i].ID+'" class="md-td" title="'+data[i].img_name_sm+'">'+data[i].img_name_sm+'</td>-->'+
                                        '<td class="md-td edidel">'+
                                        '<div id="'+data[i].ID+'" class="glyphicon glyphicon-wrench" style="color: #1a75ff;" title="Edit"></div>'+
                                        '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp'+
                                        '<div id="'+data[i].ID+'" class="glyphicon glyphicon-trash" style="color: #ff1a1a;" title="Delete"></div></td>'+
                                        '<!--Hidden td-->'+
                                        '<td style="display: none;">'+data[i].ID+'</td>'+
                                        '<td id="package-'+data[i].ID+'" style="display: none;">'+data[i].Product_type+'</td>'+
                                        '<td id="bannerlink-'+data[i].ID+'" style="display: none;">'+data[i].banner_link+'</td>'+
                                        '<td id="bannerlinktarget-'+data[i].ID+'" style="display: none;">'+data[i].banner_link_target+'</td>'+
                                        '<!--Hidin td-->'+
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
//------------------for selecting Hiden and displayed---------------

//-----------------------for uploading file-------------------------
    $("form#cabletv-form").submit(function(e){
        e.preventDefault();
        //alert('nik');
        var datafromform = new FormData($(this)[0]);

        $.ajax({
            url: '<?php echo base_url().'Ctroubleshoot/upload_now' ?>',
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
                        var tempval2 = $('#sel2').val();
                        displaytable(tempval, tempval2);
                        alert('Successfuly added');
                        $('#cabletv-form').trigger("reset");
                        $('#sel1').val(tempval);
                        $('#sel2').val(tempval2);
                    }
                    if(key==='save_update' && value===false){
                        var tempval = $('#sel1').val();
                        var tempval2 = $('#sel2').val();
                        displaytable(tempval, tempval2);
                        alert('Successfuly updated.');
                        $('#cabletv-form').trigger("reset");
                        $('#sel1').val(tempval);
                        $('#sel2').val(tempval2);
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
   //-----------------------------------form/input controls--------------------------------//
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
//-----------------------for uploading file-------------------------
});
</script>