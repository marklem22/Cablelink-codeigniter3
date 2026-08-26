<script>
//$.noConflict();
$(document).ready(function(){
    displaytable(1);

    //triggers when select option changed
    $('#sel1').change(function(){
    var tosort = this.value;
    displaytable(tosort);
    });



//------------------for selecting data to update--------------------  
    $(document).on('click','.glyphicon-wrench', function(){
        //alert("success");
        var rownum = this.id;
        $("#hid").val(rownum);
        $("#package").val($("#package-"+rownum).text());
        $("#name").val($("#name-"+rownum).text());
        $("#title").val($("#title-"+rownum).text());
        $("#displayorder").val($("#displayorder-"+rownum).text());
        $("#bannerlink").val($("#bannerlink-"+rownum).text());
        $("#bannerlinktarget").val($("#bannerlinktarget-"+rownum).text());
        $("#desktopimg").val($("#desktopimg-"+rownum).text());
        $("#mobileimg").val($("#mobileimg-"+rownum).text());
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
            //var show = $('#display-'+id_del).text(); // permanenlty delete vid from storage and database
            // alert(show);
            $.ajax({
                type: 'ajax',
                method: 'get',
                async: false,
                url: '<?php echo  base_url() ?>ctvc/delete_tvc_data',
                data: {id:id_del}, //,display:show
                dataType: 'json',
                success: function(output){
                    if(output== true){
                        var tempval  = $('#sel1').val();
                        displaytable(tempval);
                        $('#tvc-form').trigger("reset");
                        $('#sel1').val(tempval);
                    }
                }
            });
        }
    });
//------------------for selecting data to Delete-------------------- 

//------------------for cancel selection-------------------- 
$('#btn_cancel').click(function(){
    var tempval  = $('#sel1').val();
    displaytable(tempval);
    $('#tvc-form').trigger("reset");
    $('#sel1').val(tempval);
}); 
//------------------for cancel selection-------------------- 

//------------------for selecting Hiden and displayed---------------
    function displaytable(selected){
            if(selected==null){
            selected = 1;  
            }
            $.ajax({
                type: 'ajax',
                method: 'get',
                url: '<?php echo  base_url() ?>ctvc/get_tvc_data',
                data:{selected: selected},
                async: false,
                dataType: 'json',
                success: function(data){
                    // console.log(selected);
                    // console.log(type);
                    var html ='';
                    var i;
                    for(i=0; i<data.length; i++){
                        html +='<tr class="tbody">'+
                                        '<!--<td id="name-'+data[i].ID+'" class="md-td" title="'+data[i].name+'">'+data[i].name+'</td>-->'+
                                        '<!--<td id="title-'+data[i].ID+'" class="md-td" title="'+data[i].title+'">'+data[i].title+'</td>-->'+
                                        '<!--<td id="displayorder-'+data[i].ID+'" class="md-td" style="width: 84px">'+data[i].display_order+'</td>-->'+
                                        '<td id="display-'+data[i].ID+'" class="md-td" style="display:none; width: 86px">'+data[i].display+'</td>'+
                                        '<td id="desktopimg-'+data[i].ID+'" class="md-td" title="'+data[i].Path+'">'+data[i].Path+'</td>'+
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
    $("form#tvc-form").submit(function(e){
        e.preventDefault();
        //alert('nik');
        var datafromform = new FormData($(this)[0]);

        $.ajax({
            url: '<?php echo base_url().'ctvc/upload_now' ?>',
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
                // console.log(html);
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
                        $('#tvc-form').trigger("reset");
                        $('#sel1').val(tempval);
                    }
                    if(key==='save_update' && value===false){
                        var tempval = $('#sel1').val();
                        displaytable(tempval);
                        alert('Successfuly updated.');
                        $('#tvc-form').trigger("reset");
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